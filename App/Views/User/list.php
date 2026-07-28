<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MVC Framework</title>
</head>
<body>
  <h1>ユーザー一覧</h1>

  <form action="../Home/search_result_name" method="post">
    名前で検索：<input type="text" name="search_name">
    <input type="submit" value="検索">
  </form>

  <form action="../Home/search_result" method="post">
    Emailで検索：<input type="text" name="search_email">
    <input type="submit" value="検索">
  </form>
  <br>  
  <a href="../Home/create">新規登録</a>
  <ul>
    <li>
      id | 名前 | メールアドレス | 登録日 | 操作
    </li>
    <?php foreach ($users as $user): ?>
    <li>
      <?php echo $user['id']; ?> |
      <a href="../User/detail/<?php echo (int)$user['id']; ?>">
      <?php echo htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8'); ?> |
      <?php echo $user['email']; ?> |
      <?php echo $user['updated_at']; ?> 
      | <a href="../Home/edit/<?php echo $user['id']; ?>">編集</a> <a href="../Home/delete/<?php echo $user['id']; ?>" onclick="return confirm('削除してもよろしいですか？');">削除</a>
    </li>
    <?php endforeach; ?>
  </ul>
</body>
</html>