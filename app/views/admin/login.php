<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Login</title>
  <style>
    body { font-family: system-ui; background: #0b0b0b; color: #eee; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
    form { background: #121212; padding: 30px; border-radius: 8px; width: 300px; border: 1px solid #333; }
    input { width: 100%; padding: 10px; margin-bottom: 15px; background: #1a1a1a; border: 1px solid #333; color: #fff; border-radius: 4px; box-sizing: border-box; }
    button { width: 100%; padding: 10px; background: #34DE79; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
    .error { color: #ff4444; margin-bottom: 15px; text-align: center; }
  </style>
</head>
<body>
  <form method="post" action="<?= defined('BASE_URL') ? BASE_URL : '/victus' ?>/admin/login">
    <h2 style="text-align:center; margin-top:0">Login</h2>
    <?php if (isset($error)): ?>
      <div class="error"><?= $error ?></div>
    <?php endif; ?>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
  </form>
</body>
</html>
