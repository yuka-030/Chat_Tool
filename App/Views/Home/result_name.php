<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My MVC Framework</title>
</head>
<body>
  <h1>名前での検索結果</h1>
  <p>検索条件：<?php echo $search_name; ?></p>

  <a href="../Home/index">一覧に戻る</a>
  <?php if (empty($users)): ?>
    <p>該当するユーザーが見つかりませんでした。</p>
  <?php else: ?>
  <ul>
    <li>
      id | 名前 | メールアドレス | 登録日 | 操作
    </li>
    <?php foreach ($users as $user): ?>
      <li>
        <?php echo $user['id']; ?> |
        <?php echo $user['name']; ?> |
        <?php echo $user['email']; ?> |
        <?php echo $user['updated_at']; ?> 
        | <a href="../Home/edit/<?php echo $user['id']; ?>">編集</a> <a href="../Home/delete/<?php echo $user['id']; ?>" onclick="return confirm('削除してもよろしいですか？');">削除</a>
      </li>
    <?php endforeach; ?>
  </ul>
  <?php endif; ?>
</body>
</html>