<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Create</title>
</head>
<body>
  <h1>ユーザー作成 </h1>
  <form action="../../Home/update/<?php echo $user['id']; ?>" method="post">  
  名前：<input type="text" name="name" value="<?php echo $user['name']; ?>"><br>
    メールアドレス：<input type="text" name="email" value="<?php echo $user['email']; ?>"><br>
    パスワード：<input type="password" name="password" value="<?php echo $user['password']; ?>"><br>
    <input type="submit" value="登録">
  </form>
  <p class="footer-note">Chatterly <span class="heart">♥</span></p>
</body>
</html>