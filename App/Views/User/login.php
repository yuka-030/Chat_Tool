<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chatterly - ログイン</title>
    <link rel="icon" type="image/png" href="/chatTool/Public/images/Chatterly_icon.png">
    <link rel="stylesheet" href="/chatTool/Public/css/common.css">
    <link rel="stylesheet" href="/chatTool/Public/css/auth.css">
</head>
<body class="auth-body">
    <div class="auth-page">
        <h1 class="auth-title">ログイン</h1>

        <?php if (isset($_SESSION['flash']['error'])): ?>
            <div class="error-message">
                <?php echo htmlspecialchars($_SESSION['flash']['error'], ENT_QUOTES, 'UTF-8'); ?>
            </div>
            <?php unset($_SESSION['flash']['error']); ?>
        <?php endif; ?>

        <form action="/chatTool/Public/User/authenticate" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">

            <div class="field">
                <label for="email">メールアドレス</label>
                <input type="email" name="email" id="email" placeholder="example@mail.com" required>
            </div>

            <div class="field">
                <label for="password">パスワード</label>
                <input type="password" name="password" id="password" placeholder="password" required>
            </div>

            <button type="submit" class="btn-submit">ログイン</button>
        </form>

        <p class="auth-switch">
            登録がお済みでない方は<a href="/chatTool/Public/Home/create">こちら</a>
        </p>

        <a href="/chatTool/Public/" class="back-link">≪ Topに戻る</a>

        <p class="footer-note">Chatterly <span class="heart">♥</span></p>
    </div>
</body>
</html>