<?php $this->extends('layouts/app'); ?>

<?php $this->section('content'); ?>

    <h1 class="page-title">マイページ</h1>

    <?php if (isset($_SESSION['flash']['status'])): ?>
        <div class="success-message"><?php echo htmlspecialchars($_SESSION['flash']['status'], ENT_QUOTES, 'UTF-8'); ?></div>
        <?php unset($_SESSION['flash']['status']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['flash']['error'])): ?>
        <div class="error-message"><?php echo htmlspecialchars($_SESSION['flash']['error'], ENT_QUOTES, 'UTF-8'); ?></div>
        <?php unset($_SESSION['flash']['error']); ?>
    <?php endif; ?>

    <div class="icon-preview">
        <img src="/chatTool/Public/images/<?php echo htmlspecialchars($user['icon'] ?? 'default.png', ENT_QUOTES, 'UTF-8'); ?>" alt="アイコン">
    </div>

    <form action="/chatTool/Public/User/update" method="post" enctype="multipart/form-data" class="edit-form">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">

        <div class="field">
            <label>アイコンを変更</label>
            <input type="file" name="icon" accept="image/png, image/jpeg, image/gif">
        </div>

        <div class="field">
            <label>名前</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <div class="field">
            <label>メールアドレス</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>

        <div class="field">
            <label>新しいパスワード(変更する場合のみ入力)</label>
            <input type="password" name="password" minlength="8" placeholder="変更しない場合は空欄のまま">
        </div>

        <button type="submit" class="btn-submit">更新する</button>
    </form>

    <button type="button" class="btn-delete" onclick="openDeleteModal()">アカウントを削除する</button>

    <a href="/chatTool/Public/Chat/index" class="back-link">≪ チャット一覧に戻る</a>

    <!-- カスタム削除確認モーダル -->
    <div class="modal-overlay" id="delete-modal-overlay">
        <div class="modal-box">
            <p class="modal-text">本当にアカウントを削除しますか?<br>この操作は取り消せません。</p>
            <div class="modal-actions">
                <button type="button" class="modal-cancel" onclick="closeDeleteModal()">キャンセル</button>
                <form action="/chatTool/Public/User/delete" method="post">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                    <button type="submit" class="modal-confirm">削除する</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openDeleteModal() {
            document.getElementById('delete-modal-overlay').classList.add('open');
        }
        function closeDeleteModal() {
            document.getElementById('delete-modal-overlay').classList.remove('open');
        }
    </script>

<?php $this->endSection(); ?>