# Chatterly

> 気軽なひとことから、誰かとのおしゃべりをはじめよう。

PHP の学習用に、**フレームワークを使わず MVC 構成を自作**したチャットアプリケーションです。

Laravel などの既製フレームワークやComposerに頼らず、ルーティング・オートローダー・テンプレート機構をすべて自前で実装しています。

## デモ
| 画面 | 雑談ルーム |
| --- | --- |
| ![トップページ](docs/images/Chatterly-Top.png) | ![雑談ルーム](docs/images/Chatterly-room1.png) |
| ![ルーム一覧](docs/images/Chatterly-rooms.png) | ![雑談ルーム](docs/images/Chatterly-room2.png) |

## 主な機能

### 認証
- ユーザー登録（プロフィール画像のアップロード対応）
- ログイン / ログアウト
- パスワードは `password_hash()` でハッシュ化して保存
- 全フォームで CSRF トークンを検証
- ログイン時にセッションIDを再発行（セッション固定攻撃対策）

### チャット
- 複数のチャットルーム
- テキストメッセージの投稿
- スタンプの投稿（21種類）
- メッセージへのスタンプリアクション（誰が押したかを集計して表示）
- お気に入り登録と、お気に入り一覧ページ
- キーワード検索・日付検索によるメッセージの絞り込み
- 一定間隔で新着だけを取得するポーリング（JSON API）

### マイページ
- 名前・メールアドレス・パスワード・アイコンの変更
- アカウント削除（確認モーダル付き）

### ログ
- エラー・警告・例外・致命的エラーをファイルに記録
- ログイン成功／失敗、ログアウト、登録、退会などの監査ログ
- 保持期間を過ぎた古いログの自動削除

## 使用技術

| 区分 | 技術 |
| --- | --- |
| 言語 | PHP 8.2 |
| アーキテクチャ | MVC（自作フレームワーク） |
| オートローダー | 自作（Composer 不使用） |
| データベース | MySQL（PDO / プリペアドステートメント） |
| フロント | 素の HTML / CSS / JavaScript |
| 開発環境 | XAMPP（Apache + MySQL） |

## 自作フレームワークの構成

`Core/` に最小限のフレームワークを実装しています。

| ファイル | 役割 |
| --- | --- |
| `App.php` | アプリケーションの起動処理 |
| `Router.php` | URL を解析してコントローラとアクションに振り分ける |
| `Controller.php` | コントローラの基底クラス（レンダリング、リダイレクト、フラッシュメッセージ、CSRF） |
| `Model.php` | モデルの基底クラス（PDO 接続の管理） |
| `View.php` | テンプレートの読み込みとレイアウト継承 |
| `Logger.php` | エラーログ・監査ログの記録 |

### オートローダー

`Vendor/autoload.php` に、名前空間とディレクトリを対応させる仕組みを自作しています。`Core\Logger` なら `Core/Logger.php`、`App\Models\User` なら `App/Models/User.php` を読み込みます。

### ルーティング

`.htaccess` ですべてのリクエストを `Public/index.php` に集約し、`Router` が URL からコントローラ名とアクション名を決定します。

```
/chatTool/Public/Chat/room/1
                 ↓
ChatController の room() に 1 を渡して実行
```

### テンプレートのレイアウト継承

ビューでは、Blade に似た書き方でレイアウトを継承できます。

```php
<?php $this->extends('layouts/app'); ?>
<?php $this->section('content'); ?>
    <h1>ページの中身</h1>
<?php $this->endSection(); ?>
```

## 動作環境

- XAMPP（Apache / MySQL / PHP 8.2 以上）

## セットアップ

### 1. リポジトリを配置

XAMPP の `htdocs` 直下に、**`chatTool` という名前で**配置します。ルーティングがこのパスを前提にしているためです。

```bash
cd C:\xampp\htdocs
git clone https://github.com/<your-account>/chatTool.git
```

### 2. データベースを作成

XAMPP コントロールパネルで **Apache と MySQL を起動**し、phpMyAdmin（<http://localhost/phpmyadmin>）で `chat_tool` という名前のデータベースを作成します。

作成したら「SQL」タブを開き、`schema.sql` の中身を貼り付けて実行します。テーブル6つと初期データ（ルーム・スタンプ）が作成されます。

### 3. 接続設定ファイルを用意

`config.example.php` をコピーして `config.php` を作成し、自分の環境に合わせて書き換えます。

```bash
copy config.example.php config.php
```

```php
return [
    'dsn' => 'mysql:host=localhost;dbname=chat_tool;charset=utf8',
    'dbname' => 'chat_tool',
    'user' => 'root',
    'password' => '',
];
```

> `config.php` は接続情報を含むため `.gitignore` で除外しています。

### 4. ブラウザでアクセス

```
http://localhost/chatTool/Public/
```

## ディレクトリ構成

```
chatTool/
├── App/
│   ├── Controllers/
│   │   ├── HomeController.php   # トップ・ユーザー登録
│   │   ├── UserController.php   # ログイン・マイページ
│   │   └── ChatController.php   # ルーム・投稿・リアクション・お気に入り
│   ├── Models/
│   │   ├── User.php
│   │   ├── Room.php
│   │   ├── Chat.php
│   │   ├── Stamp.php
│   │   ├── Favorite.php
│   │   └── Reaction.php
│   └── Views/
│       ├── layouts/app.php      # 共通レイアウト
│       ├── Home/                # トップ・新規登録
│       ├── User/                # ログイン・マイページ
│       └── Chat/                # ルーム一覧・チャット・お気に入り
├── Core/                        # 自作フレームワーク
├── Routes/web.php               # ルート定義
├── Vendor/autoload.php          # 自作オートローダー
├── Public/                      # ドキュメントルート
│   ├── css/
│   │   ├── common.css           # 全ページ共通
│   │   ├── auth.css             # トップ・ログイン・登録
│   │   ├── layout.css           # ヘッダー・サイドバー
│   │   └── room.css             # チャット・一覧・お気に入り・マイページ
│   ├── js/room.js
│   ├── images/                  # ロゴ・スタンプ・ユーザーアイコン
│   ├── index.php                # フロントコントローラ
│   └── .htaccess
├── logs/                        # 実行時に自動生成（Git管理外）
├── config.php                   # DB接続設定（Git管理外）
├── config.example.php
├── schema.sql
└── .htaccess
```

## データベース設計

### ER図

```mermaid
erDiagram
    users ||--o{ chats : "投稿する"
    rooms ||--o{ chats : "所属する"
    stamps ||--o{ chats : "スタンプ投稿"
    chats ||--o{ chats : ""
    users ||--o{ favorites : "登録する"
    chats ||--o{ favorites : "登録される"
    users ||--o{ message_reactions : "リアクションする"
    chats ||--o{ message_reactions : "される"
    stamps ||--o{ message_reactions : "使われる"
```

### users

| カラム | 型 | 説明 |
| --- | --- | --- |
| id | int | 主キー |
| name | varchar(255) | ユーザー名 |
| email | varchar(255) | メールアドレス（一意） |
| password | varchar(255) | ハッシュ化されたパスワード |
| icon | varchar(255) | プロフィール画像のファイル名 |
| created_at / updated_at | datetime | 作成・更新日時 |

### rooms

| カラム | 型 | 説明 |
| --- | --- | --- |
| id | int | 主キー |
| name | varchar(255) | ルーム名 |
| created_at | datetime | 作成日時 |

### stamps

| カラム | 型 | 説明 |
| --- | --- | --- |
| id | int | 主キー |
| name | varchar(50) | スタンプ名（alt属性に使用） |
| image_path | varchar(255) | 画像のファイル名 |
| created_at | datetime | 作成日時 |

### chats

メッセージ本体。`stamp_id` が入っていればスタンプ投稿、`NULL` なら通常のテキスト投稿です。

| カラム | 型 | 説明 |
| --- | --- | --- |
| id | int | 主キー |
| room_id | int | ルーム（rooms.id） |
| user_id | int | 投稿者（users.id） |
| chat | text | 本文 |
| stamp_id | int | スタンプ（stamps.id / null許可） |
| created_at | datetime | 投稿日時 |

### favorites

`user_id` と `chat_id` の組み合わせにユニーク制約を設定し、重複登録を防いでいます。

| カラム | 型 | 説明 |
| --- | --- | --- |
| id | int | 主キー |
| user_id | int | users.id |
| chat_id | int | chats.id |
| created_at | datetime | 登録日時 |

### message_reactions

`chat_id` `user_id` `stamp_id` の3つでユニーク制約を設定し、同じスタンプの重複を防いでいます。

| カラム | 型 | 説明 |
| --- | --- | --- |
| id | int | 主キー |
| chat_id | int | 対象メッセージ（chats.id） |
| user_id | int | リアクションしたユーザー（users.id） |
| stamp_id | int | 使用したスタンプ（stamps.id） |
| created_at | datetime | 登録日時 |

すべての外部キーに `ON DELETE CASCADE` を設定し、ユーザーやメッセージを削除したときに関連データが残らないようにしています。

## セキュリティ対策

- **SQLインジェクション** … すべてのクエリで PDO のプリペアドステートメントを使用
- **XSS** … 出力時に `htmlspecialchars()` でエスケープ
- **CSRF** … トークンを発行し、`hash_equals()` でタイミング攻撃に配慮した比較
- **パスワード** … `password_hash()` / `password_verify()` を使用。平文では保存しない
- **セッション固定攻撃** … ログイン時に `session_regenerate_id(true)` を実行
- **ファイルアップロード** … 拡張子と `finfo` による実MIMEタイプの二重チェック、サイズ制限、ランダムなファイル名で保存
- **ディレクトリ一覧** … `.htaccess` の `Options -Indexes` で禁止

## ログ

`logs/` に日付ごとのファイルとして出力されます（Git管理外）。

```
logs/error-2026-07-28.log   # 警告・例外・致命的エラー
logs/audit-2026-07-28.log   # ログイン成功/失敗、登録、退会など
```

保持期間は `Core/Logger.php` の `RETENTION_DAYS`（初期値30日）で変更できます。期間を過ぎたファイルは自動的に削除されます。

公開環境では `Public/index.php` の `$isDebug` を `false` にしてください。エラー内容が画面に表示されなくなります。

## 工夫した点

- **フレームワークを自作**することで、ルーティング・DI・テンプレート継承といった仕組みの内部動作を理解しながら実装
- サイドバーのルーム一覧を基底クラスの `render()` でまとめて渡すことで、各コントローラの記述を削減
- リアクションの集計を `GROUP BY` と `SUM(CASE WHEN ...)` の1クエリで取得し、N+1問題を回避
- ポーリングでは全件ではなく、最後に取得したID以降の差分だけを返すことで通信量を削減
- CSS を役割ごとに4ファイルへ分割し、CSS変数でテーマカラーを一元管理

## 今後の課題

- WebSocket によるリアルタイム通信への移行（現在はポーリング）
- ルームの作成・削除機能
- メッセージの編集・削除機能
- 未読件数の表示
- 単体テストの導入

## ライセンス

MIT License