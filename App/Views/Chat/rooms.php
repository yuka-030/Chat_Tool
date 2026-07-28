<?php $this->extends('layouts/app'); ?>

<?php $this->section('content'); ?>

    <h1>チャットルーム一覧</h1>

    <ul class="room-list">
        <?php foreach ($rooms as $room): ?>
            <li>
                <a href="/chatTool/Public/Chat/room/<?php echo urlencode((string)$room['id']); ?>">
                    <?php echo htmlspecialchars($room['name'], ENT_QUOTES, 'UTF-8'); ?> ≫
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

<?php $this->endSection(); ?>