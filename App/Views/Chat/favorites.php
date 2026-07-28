<?php $this->extends('layouts/app'); ?>

<?php $this->section('content'); ?>

    <h1 class="page-title">お気に入り</h1>

    <?php if (empty($favoriteMessages)): ?>
        <p>お気に入りに登録したメッセージはまだありません。</p>
    <?php else: ?>
        <ul class="favorite-list">
            <?php foreach ($favoriteMessages as $fav): ?>
                <li class="favorite-item">
                    <a href="/chatTool/Public/Chat/room/<?php echo (int)$fav['room_id']; ?>" class="favorite-link">
                        <div class="favorite-room-name"><?php echo htmlspecialchars($fav['room_name'], ENT_QUOTES, 'UTF-8'); ?></div>
                        <div class="favorite-body">
                            <strong><?php echo htmlspecialchars($fav['user_name'], ENT_QUOTES, 'UTF-8'); ?>:</strong>
                            <?php if (!empty($fav['stamp_image'])): ?>
                                <img src="/chatTool/Public/images/<?php echo htmlspecialchars($fav['stamp_image'], ENT_QUOTES, 'UTF-8'); ?>" alt="スタンプ" width="40">
                            <?php else: ?>
                                <?php echo htmlspecialchars($fav['chat'], ENT_QUOTES, 'UTF-8'); ?>
                            <?php endif; ?>
                        </div>
                        <div class="favorite-time"><?php echo htmlspecialchars($fav['created_at'], ENT_QUOTES, 'UTF-8'); ?></div>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

<?php $this->endSection(); ?>