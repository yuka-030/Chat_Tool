<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MVC Framework</title>
</head>
<body>
  <h1>ユーザー詳細</h1>

  <p>id：<?php echo $user['id'] ?></p>
  <p>名前：<?php echo htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></p>
  <p>メールアドレス：<?php echo htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></p>
  <p>更新日：<?php echo $user['updated_at']; ?></p>

<a href="../../User/list">一覧に戻る</a>
</body>
</html>