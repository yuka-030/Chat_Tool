<?php $this->extends('layouts/app'); ?>

<?php $this->section('content'); ?>
    <link rel="stylesheet" href="/chatTool/Public/css/room.css">

    <h1 class="room-title"><?php echo htmlspecialchars($room['name'], ENT_QUOTES, 'UTF-8'); ?></h1>

    <div class="search-box">
        <form action="/chatTool/Public/Chat/room/<?php echo (int)$room['id']; ?>" method="get" class="search-form">
            <input type="text" name="keyword" placeholder="単語で検索" value="<?php echo htmlspecialchars($keyword ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            <button type="submit">検索</button>
        </form>
        <form action="/chatTool/Public/Chat/room/<?php echo (int)$room['id']; ?>" method="get" class="search-form">
            <input type="date" name="date" value="<?php echo htmlspecialchars($date ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            <button type="submit">検索</button>
        </form>
        <?php if (!empty($keyword) || !empty($date)): ?>
            <a href="/chatTool/Public/Chat/room/<?php echo (int)$room['id']; ?>" class="search-clear">絞り込み解除</a>
        <?php endif; ?>
    </div>

    <div id="chat-log" class="messages">
        <?php foreach ($messages as $message): ?>
            <?php
                $isMine = ((int)$message['user_id'] === (int)$currentUser['id']);
            $isFavorited = in_array($message['id'], $favoriteChatIds, true);
            $messageReactions = $reactions[$message['id']] ?? [];
            $dateOnly = date('n/j', strtotime($message['created_at']));
            $timeOnly = date('H:i', strtotime($message['created_at']));
            ?>
            <div class="chat-block <?php echo $isMine ? 'chat-block-mine' : 'chat-block-theirs'; ?>" data-id="<?php echo (int)$message['id']; ?>">

                <?php if ($isMine): ?>
                    <!-- 自分: 1段目=(日時+♡を縦積み) / 吹き出し / アイコン -->
                    <div class="chat-main-row">
                        <div class="chat-side-column">
                            <span class="chat-datetime">
                                <span class="chat-date"><?php echo $dateOnly; ?></span>
                                <span class="chat-time"><?php echo $timeOnly; ?></span>
                            </span>
                            <form action="/chatTool/Public/Chat/favorite/<?php echo (int)$message['id']; ?>" method="post" class="favorite-form">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                                <button type="submit" class="favorite-btn <?php echo $isFavorited ? 'is-favorited' : ''; ?>"><?php echo $isFavorited ? '♥' : '♡'; ?></button>
                            </form>
                        </div>

                        <?php if (!empty($message['stamp_image'])): ?>
                            <img src="/chatTool/Public/images/<?php echo htmlspecialchars($message['stamp_image'], ENT_QUOTES, 'UTF-8'); ?>" alt="スタンプ" class="stamp-only">
                        <?php else: ?>
                            <div class="chat-bubble">
                                <?php echo nl2br(htmlspecialchars($message['chat'], ENT_QUOTES, 'UTF-8')); ?>
                            </div>
                        <?php endif; ?>

                        <img src="/chatTool/Public/images/<?php echo htmlspecialchars($message['user_icon'] ?? 'default.png', ENT_QUOTES, 'UTF-8'); ?>" alt="アイコン" class="chat-icon">
                    </div>

                    <!-- 自分: 2段目=リアクション(右寄せ) -->
                    <div class="chat-reaction-line chat-reaction-line-mine">
                        <?php foreach ($messageReactions as $r): ?>
                            <form action="/chatTool/Public/Chat/reaction/<?php echo (int)$message['id']; ?>_<?php echo (int)$r['stamp_id']; ?>" method="post" class="reaction-badge-form">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                                <button type="submit" class="reaction-badge <?php echo $r['reacted_by_me'] ? 'reaction-mine' : ''; ?>">
                                    <img src="/chatTool/Public/images/<?php echo htmlspecialchars($r['image_path'], ENT_QUOTES, 'UTF-8'); ?>" alt="">
                                    <span class="reaction-count"><?php echo (int)$r['count']; ?></span>
                                </button>
                            </form>
                        <?php endforeach; ?>
                        <button type="button" class="reaction-add-btn" onclick="toggleReactionPicker(<?php echo (int)$message['id']; ?>)">+</button>
                    </div>

                    <div class="reaction-picker reaction-picker-mine" id="reaction-picker-<?php echo (int)$message['id']; ?>">
                        <?php foreach ($stamps as $stamp): ?>
                            <form action="/chatTool/Public/Chat/reaction/<?php echo (int)$message['id']; ?>_<?php echo (int)$stamp['id']; ?>" method="post">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                                <button type="submit" class="reaction-picker-item">
                                    <img src="/chatTool/Public/images/<?php echo htmlspecialchars($stamp['image_path'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($stamp['name'], ENT_QUOTES, 'UTF-8'); ?>">
                                </button>
                            </form>
                        <?php endforeach; ?>
                    </div>

                    <!-- 自分: 3段目=名前(右寄せ) -->
                    <span class="chat-name chat-name-mine"><?php echo htmlspecialchars($message['user_name'], ENT_QUOTES, 'UTF-8'); ?></span>

                <?php else: ?>
                    <!-- 他ユーザー: 1段目=名前のみ -->
                    <span class="chat-name chat-name-theirs"><?php echo htmlspecialchars($message['user_name'], ENT_QUOTES, 'UTF-8'); ?></span>

                    <!-- 他ユーザー: 2段目=アイコン / 吹き出し / (日時+♡を縦積み) -->
                    <div class="chat-main-row">
                        <img src="/chatTool/Public/images/<?php echo htmlspecialchars($message['user_icon'] ?? 'default.png', ENT_QUOTES, 'UTF-8'); ?>" alt="アイコン" class="chat-icon">

                        <?php if (!empty($message['stamp_image'])): ?>
                            <img src="/chatTool/Public/images/<?php echo htmlspecialchars($message['stamp_image'], ENT_QUOTES, 'UTF-8'); ?>" alt="スタンプ" class="stamp-only">
                        <?php else: ?>
                            <div class="chat-bubble">
                                <?php echo nl2br(htmlspecialchars($message['chat'], ENT_QUOTES, 'UTF-8')); ?>
                            </div>
                        <?php endif; ?>

                        <div class="chat-side-column">
                            <span class="chat-datetime">
                                <span class="chat-date"><?php echo $dateOnly; ?></span>
                                <span class="chat-time"><?php echo $timeOnly; ?></span>
                            </span>
                            <form action="/chatTool/Public/Chat/favorite/<?php echo (int)$message['id']; ?>" method="post" class="favorite-form">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                                <button type="submit" class="favorite-btn <?php echo $isFavorited ? 'is-favorited' : ''; ?>"><?php echo $isFavorited ? '♥' : '♡'; ?></button>
                            </form>
                        </div>
                    </div>

                    <!-- 他ユーザー: 3段目=リアクション -->
                    <div class="chat-reaction-line">
                        <?php foreach ($messageReactions as $r): ?>
                            <form action="/chatTool/Public/Chat/reaction/<?php echo (int)$message['id']; ?>_<?php echo (int)$r['stamp_id']; ?>" method="post" class="reaction-badge-form">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                                <button type="submit" class="reaction-badge <?php echo $r['reacted_by_me'] ? 'reaction-mine' : ''; ?>">
                                    <img src="/chatTool/Public/images/<?php echo htmlspecialchars($r['image_path'], ENT_QUOTES, 'UTF-8'); ?>" alt="">
                                    <span class="reaction-count"><?php echo (int)$r['count']; ?></span>
                                </button>
                            </form>
                        <?php endforeach; ?>
                        <button type="button" class="reaction-add-btn" onclick="toggleReactionPicker(<?php echo (int)$message['id']; ?>)">+</button>
                    </div>

                    <div class="reaction-picker" id="reaction-picker-<?php echo (int)$message['id']; ?>">
                        <?php foreach ($stamps as $stamp): ?>
                            <form action="/chatTool/Public/Chat/reaction/<?php echo (int)$message['id']; ?>_<?php echo (int)$stamp['id']; ?>" method="post">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                                <button type="submit" class="reaction-picker-item">
                                    <img src="/chatTool/Public/images/<?php echo htmlspecialchars($stamp['image_path'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($stamp['name'], ENT_QUOTES, 'UTF-8'); ?>">
                                </button>
                            </form>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <form action="/chatTool/Public/Chat/post/<?php echo urlencode((string)$room['id']); ?>" method="POST" class="compose-form">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">

        <div class="compose-row">
            <textarea name="chat" rows="2" placeholder="メッセージを入力してください" maxlength="1000"></textarea>
            <button type="submit" class="send-icon-btn">
                <img src="/chatTool/Public/images/Submit.png" alt="送信" class="send-icon-img">
            </button>
        </div>

        <button type="button" class="stamp-picker-toggle" onclick="toggleStampPicker()">スタンプ</button>
    </form>

    <div class="stamp-send-picker" id="stamp-send-picker">
        <?php foreach ($stamps as $stamp): ?>
            <form action="/chatTool/Public/Chat/post/<?php echo urlencode((string)$room['id']); ?>" method="POST" class="stamp-send-form">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="stamp_id" value="<?php echo (int)$stamp['id']; ?>">
                <button type="submit" class="stamp-send-item">
                    <img src="/chatTool/Public/images/<?php echo htmlspecialchars($stamp['image_path'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($stamp['name'], ENT_QUOTES, 'UTF-8'); ?>">
                </button>
            </form>
        <?php endforeach; ?>
    </div>

    <a href="/chatTool/Public/Chat/index" class="back-link">≪ ルーム一覧に戻る</a>

    <script>
        window.CHATTERLY_ROOM_ID = <?php echo (int)$room['id']; ?>;
        window.CHATTERLY_IS_FILTERING = <?php echo (!empty($keyword) || !empty($date)) ? 'true' : 'false'; ?>;
    </script>
    <script src="/chatTool/Public/js/room.js"></script>
<?php $this->endSection(); ?>