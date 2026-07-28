<?php

declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;
use Core\Logger;
use App\Models\User;

class UserController extends Controller
{
    // ユーザー一覧表示
    public function list(): void
    {
        $userModel = new User();
        $users = $userModel->findAll();

        $this->render('User/list', ['users' => $users]);
    }

    // ユーザー詳細表示
    public function detail(): void
    {
        $id = $this->params[0];

        if ($id <= 0) {
            http_response_code(400);
            echo 'Bad Request';
            return;
        }

        $userModel = new User();
        $user = $userModel->find($id);
        if (!$user) {
            http_response_code(404);
            echo 'Not Found';
            return;
        }

        $this->render('User/detail', ['user' => $user]);
    }

    // ログインフォーム表示
    public function login(): void
    {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('/Chat/index');
            return;
        }

        $csrfToken = $this->csrfToken();

        $this->render('User/login', compact('csrfToken'));
    }

    // ログイン処理
    public function authenticate(): void
    {
        $this->verifyCsrfToken();

        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            $this->with('error', 'メールアドレスとパスワードを入力してください。');
            $this->redirect('/User/login');
            return;
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            // 【監査ログ】ログイン失敗
            Logger::audit('LOGIN_FAILED', 'email=' . $email);

            $this->with('error', 'メールアドレスまたはパスワードが違います。');
            $this->redirect('/User/login');
            return;
        }

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        // 【監査ログ】ログイン成功
        Logger::audit('LOGIN_SUCCESS', 'email=' . $email);

        $this->redirect('/Chat/index');
    }

    // ログアウト処理
    public function logout(): void
    {
        // 【監査ログ】ログアウト（セッションを破棄する前に記録する）
        Logger::audit('LOGOUT');

        $_SESSION = [];
        session_destroy();

        $this->redirect('/User/login');
    }

    // 自分のプロフィール編集画面
    public function edit(): void
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/User/login');
            return;
        }

        $userModel = new User();
        $user = $userModel->findById((int)$_SESSION['user_id']);
        $csrfToken = $this->csrfToken();

        $this->view('User/edit', compact('user', 'csrfToken'));
    }

    // プロフィール更新(パスワード・アイコンは未指定なら現状維持)
    public function update(): void
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/User/login');
            return;
        }

        $this->verifyCsrfToken();

        $userId = (int)$_SESSION['user_id'];
        $userModel = new User();

        $name = trim((string)($_POST['name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        if ($name === '' || $email === '') {
            $this->with('error', '名前とメールアドレスは必須です。');
            $this->redirect('/User/edit');
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->with('error', 'メールアドレスの形式が正しくありません。');
            $this->redirect('/User/edit');
            return;
        }

        // 自分以外のユーザーが同じメールアドレスを使っていないか確認
        $existing = $userModel->findByEmail($email);
        if ($existing && (int)$existing['id'] !== $userId) {
            $this->with('error', 'このメールアドレスは他のユーザーが使用しています。');
            $this->redirect('/User/edit');
            return;
        }

        $fields = [
            'name' => $name,
            'email' => $email,
        ];

        // パスワードが入力されている時だけ更新する
        if ($password !== '') {
            if (mb_strlen($password) < 8) {
                $this->with('error', 'パスワードは8文字以上で入力してください。');
                $this->redirect('/User/edit');
                return;
            }

            $fields['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        // アイコンが選択されている時だけアップロードして更新する
        if (!empty($_FILES['icon']['name']) && $_FILES['icon']['error'] === UPLOAD_ERR_OK) {
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
            $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif'];
            $maxSize = 2 * 1024 * 1024;

            $originalName = $_FILES['icon']['name'];
            $tmpPath = $_FILES['icon']['tmp_name'];
            $fileSize = $_FILES['icon']['size'];
            $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $tmpPath);
            finfo_close($finfo);

            if (!in_array($extension, $allowedExtensions, true) || !in_array($mimeType, $allowedMimeTypes, true)) {
                $this->with('error', '画像はjpg・png・gif形式のみアップロードできます。');
                $this->redirect('/User/edit');
                return;
            }

            if ($fileSize > $maxSize) {
                $this->with('error', '画像サイズは2MB以内にしてください。');
                $this->redirect('/User/edit');
                return;
            }

            $iconFileName = uniqid('icon_', true) . '.' . $extension;
            $destination = __DIR__ . '/../../Public/images/' . $iconFileName;

            if (!move_uploaded_file($tmpPath, $destination)) {
                // 【エラーログ】アップロード失敗の原因を追えるように記録
                Logger::error('アイコンのアップロードに失敗しました user_id=' . $userId);

                $this->with('error', '画像のアップロードに失敗しました。');
                $this->redirect('/User/edit');
                return;
            }

            $fields['icon'] = $iconFileName;
        }

        $userModel->updateProfile($userId, $fields);

        // 表示名が変わった場合に備えてセッションも更新
        $_SESSION['user_name'] = $name;

        // 【監査ログ】プロフィール更新（パスワードを変更したかどうかも残す）
        Logger::audit('PROFILE_UPDATED', 'password_changed=' . ($password !== '' ? 'yes' : 'no'));

        $this->with('status', 'プロフィールを更新しました。');
        $this->redirect('/User/edit');
    }

    // アカウント削除(モーダルでの確認後にPOSTされる)
    public function delete(): void
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/User/login');
            return;
        }

        $this->verifyCsrfToken();

        $userId = (int)$_SESSION['user_id'];
        $userModel = new User();
        $userModel->delete($userId);

        // 【監査ログ】アカウント削除（セッションを破棄する前に記録する）
        Logger::audit('ACCOUNT_DELETED', 'user_id=' . $userId);

        $_SESSION = [];
        session_destroy();

        $this->redirect('/');
    }
}
