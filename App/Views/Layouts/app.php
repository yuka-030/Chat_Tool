<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chatterly</title>
    <link rel="icon" type="image/png" href="/chatTool/Public/images/Chatterly_icon.png">
    <link rel="stylesheet" href="/chatTool/Public/css/common.css">
    <link rel="stylesheet" href="/chatTool/Public/css/layout.css">
    <link rel="stylesheet" href="/chatTool/Public/css/room.css">
</head>
<body>

    <header class="app-header">
        <?php if (isset($_SESSION['user_id'])): ?>
            <button type="button" class="hamburger-btn" id="hamburger-btn" aria-label="メニュー">
                <span></span><span></span><span></span>
            </button>
        <?php endif; ?>

        <a href="/chatTool/Public/Chat/index">
            <img src="/chatTool/Public/images/Chatterly_logo.png" alt="Chatterly" class="app-header-logo">
        </a>

        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="/chatTool/Public/User/logout" class="btn-logout">ログアウト</a>
        <?php endif; ?>
    </header>

    <?php if (isset($_SESSION['user_id'])): ?>
        <div class="sidebar-overlay" id="sidebar-overlay"></div>
        <nav class="sidebar" id="sidebar">
            <p class="sidebar-heading">ルーム</p>
            <ul class="sidebar-list">
                <?php foreach (($rooms ?? []) as $room): ?>
                    <li>
                        <a href="/chatTool/Public/Chat/room/<?php echo urlencode((string)$room['id']); ?>" class="sidebar-link">
                            <?php echo htmlspecialchars($room['name'], ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <p class="sidebar-heading">メニュー</p>
            <ul class="sidebar-list">
                <li><a href="/chatTool/Public/Chat/favorites" class="sidebar-link">お気に入り ♥</a></li>
                <li><a href="/chatTool/Public/User/edit" class="sidebar-link">マイページ(編集・削除)</a></li>
            </ul>
        </nav>
    <?php endif; ?>

    <?php if (isset($_SESSION['flash']['status'])): ?>
        <div class="flash-status">
            <?php echo htmlspecialchars($_SESSION['flash']['status'], ENT_QUOTES, 'UTF-8'); ?>
        </div>
        <?php unset($_SESSION['flash']['status']); ?>
    <?php endif; ?>

    <main>
        <?php $this->yield('content'); ?>
    </main>

    <footer>
        <p class="footer-note">Chatterly <span class="heart">♥</span></p>
    </footer>

    <?php if (isset($_SESSION['user_id'])): ?>
    <script>
        // ハンバーガーボタンでサイドバーの開閉を切り替える
        const hamburgerBtn = document.getElementById('hamburger-btn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');

        function openSidebar() {
            sidebar.classList.add('open');
            overlay.classList.add('open');
        }
        function closeSidebar() {
            sidebar.classList.remove('open');
            overlay.classList.remove('open');
        }

        hamburgerBtn.addEventListener('click', openSidebar);
        overlay.addEventListener('click', closeSidebar);
    </script>
    <?php endif; ?>

</body>
</html>