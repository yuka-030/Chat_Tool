<?php

declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;
use Core\Logger;
use App\Models\User;

class HomeController extends Controller
{
    public function index(): void
    {
        $userModel = new User();
        $users = $userModel->findAll();

        $this->render('Home/index', ['users' => $users]);
    }

    public function create(): void
    {
        $csrfToken = $this->csrfToken();

        $this->render('Home/create', compact('csrfToken'));
    }

    public function store()
    {
        $this->verifyCsrfToken();

        $userModel = new User();

        $name = trim((string)($_POST['name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        // 簡易バリデーション
        if ($name === '' || $email === '' || $password === '') {
            $this->with('error', 'すべての項目を入力してください。');
            $this->redirect('/Home/create');
            return;
        }

        // パスワードの文字数チェック
        if (mb_strlen($password) < 8) {
            $this->with('error', 'パスワードは8文字以上で入力してください。');
            $this->redirect('/Home/create');
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->with('error', 'メールアドレスの形式が正しくありません。');
            $this->redirect('/Home/create');
            return;
        }

        // メールアドレスの重複チェック
        if ($userModel->findByEmail($email)) {
            $this->with('error', 'このメールアドレスはすでに登録されています。');
            $this->redirect('/Home/create');
            return;
        }

        // アイコン画像のアップロード処理(未指定ならデフォルト画像を使う)
        $iconFileName = 'default.png';

        if (!empty($_FILES['icon']['name']) && $_FILES['icon']['error'] === UPLOAD_ERR_OK) {
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
            $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif'];
            $maxSize = 2 * 1024 * 1024; // 2MB

            $originalName = $_FILES['icon']['name'];
            $tmpPath = $_FILES['icon']['tmp_name'];
            $fileSize = $_FILES['icon']['size'];

            $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

            // finfo で実際のMIMEタイプを確認(拡張子偽装対策)
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $tmpPath);
            finfo_close($finfo);

            if (!in_array($extension, $allowedExtensions, true) || !in_array($mimeType, $allowedMimeTypes, true)) {
                $this->with('error', '画像はjpg・png・gif形式のみアップロードできます。');
                $this->redirect('/Home/create');
                return;
            }

            if ($fileSize > $maxSize) {
                $this->with('error', '画像サイズは2MB以内にしてください。');
                $this->redirect('/Home/create');
                return;
            }

            // 元のファイル名を使わず、ランダムな名前で保存(パストラバーサル・上書き対策)
            $iconFileName = uniqid('icon_', true) . '.' . $extension;
            $destination = __DIR__ . '/../../Public/images/' . $iconFileName;

            if (!move_uploaded_file($tmpPath, $destination)) {
                $this->with('error', '画像のアップロードに失敗しました。');
                $this->redirect('/Home/create');
                return;
            }
        }

        // パスワードは必ずハッシュ化してから保存する(平文保存は絶対にしない)
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $result = $userModel->insert([
            'name' => $name,
            'email' => $email,
            'password' => $hashedPassword,
            'icon' => $iconFileName,
        ]);

        if (!$result) {
            $this->with('error', 'ユーザーの作成に失敗しました。');
            $this->redirect('/Home/create');
            return;
        }

        // 登録が成功したら、そのまま自動ログインさせる
        $newUser = $userModel->findByEmail($email);

        // セッション固定攻撃対策として、ログイン成功時にセッションIDを再発行
        session_regenerate_id(true);

        $_SESSION['user_id'] = $newUser['id'];
        $_SESSION['user_name'] = $newUser['name'];

        // 【監査ログ】新規ユーザー登録
        Logger::audit('USER_REGISTERED', 'email=' . $email);

        $this->with('status', 'ようこそ、' . $newUser['name'] . 'さん!');
        $this->redirect('/Chat/index');
    }

    public function edit(): void
    {
        $userModel = new User();
        $id = $this->params[3];

        $user = $userModel->find($id);


        $this->render('Home/edit', ['user' => $user]);
    }


    public function update(): void
    {
        $userModel = new User();
        $id = $this->params[3];

        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        $result = $userModel->update($id, [
            'name' => $name,
            'email' => $email,
            'password' => $password
        ]);

        if ($result) {
            // echo "ユーザーが正常に更新されました。";
            header('Location: ../Home/index');
        } else {
            echo "ユーザーの更新に失敗しました。";
        }
    }

    public function delete(): void
    {
        $userModel = new User();
        $id = $this->params[3];

        $result = $userModel->delete($id);

        if ($result) {
            header('Location: ../../Home/index');
        } else {
            echo "ユーザーの削除に失敗しました。";
        }
    }

    public function search_result_name(): void
    {
        $userModel = new User();
        $search_name = $_POST['search_name'];

        $users = $userModel->findByName($search_name);

        $this->render('Home/result_name', ['users' => $users, 'search_name' => $search_name]);
    }

    public function search_result(): void
    {
        $userModel = new User();
        $search_email = $_POST['search_email'];

        $user = $userModel->findByEmail($search_email);

        $this->render('Home/result', ['user' => $user, 'search_email' => $search_email]);
    }
}
