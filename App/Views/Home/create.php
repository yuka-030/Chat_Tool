<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chatterly - 新規登録</title>
    <link rel="icon" type="image/png" href="/chatTool/Public/images/Chatterly_icon.png">
    <link rel="stylesheet" href="/chatTool/Public/css/common.css">
    <link rel="stylesheet" href="/chatTool/Public/css/auth.css">
</head>
<body class="auth-body auth-register">
    <div class="auth-page">
        <h1 class="auth-title">新規登録</h1>

        <?php if (isset($_SESSION['flash']['error'])): ?>
            <div class="error-message">
                <?php echo htmlspecialchars($_SESSION['flash']['error'], ENT_QUOTES, 'UTF-8'); ?>
            </div>
            <?php unset($_SESSION['flash']['error']); ?>
        <?php endif; ?>

        <form action="/chatTool/Public/Home/store" method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">

            <div class="icon-upload">
                <label for="icon-input" class="icon-upload-label" id="icon-preview">画像を選択</label>
                <input type="file" name="icon" id="icon-input" accept="image/png, image/jpeg, image/gif">
            </div>

            <div class="field">
                <label for="name">名前</label>
                <input type="text" name="name" id="name"  placeholder="山田 太郎"required>
            </div>

            <div class="field">
                <label for="email">メールアドレス</label>
                <input type="email" name="email" id="email" placeholder="example@mail.com" required>
            </div>

            <div class="field">
                <label for="password">パスワード</label>
                <input type="password" name="password" id="password" minlength="8" placeholder="8文字以上のパスワードを入力してください" required>
            </div>

            <button type="submit" class="btn-submit">登録</button>
        </form>

        <p class="auth-switch">
            登録がお済みの方は<a href="/chatTool/Public/User/login">こちら</a>
        </p>

        <a href="/chatTool/Public/" class="back-link">≪ Topに戻る</a>

        <p class="footer-note">Chatterly <span class="heart">♥</span></p>
    </div>

    <script>
        // 選択した画像をその場でプレビュー表示する
        const iconInput = document.getElementById('icon-input');
        const iconPreview = document.getElementById('icon-preview');

        iconInput.addEventListener('change', () => {
            const file = iconInput.files[0];
            if (!file) {
                return;
            }

            const reader = new FileReader();
            reader.onload = (e) => {
                iconPreview.style.backgroundImage = `url(${e.target.result})`;
                iconPreview.textContent = '';
            };
            reader.readAsDataURL(file);
        });
    </script>
</body>
</html>