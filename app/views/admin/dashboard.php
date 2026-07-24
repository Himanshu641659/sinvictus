<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.css">
  <title>Admin Dashboard</title>
  <style>
    :root { --primary: #34DE79; --bg: #0b0b0b; --surface: #121212; --text: #eee; }
    body { font-family: system-ui; background: var(--bg); color: var(--text); margin: 0; padding: 20px; }
    .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    .btn { padding: 8px 16px; background: #1a1a1a; color: #fff; text-decoration: none; border-radius: 6px; border: 1px solid #333; }
    .btn:hover { background: var(--primary); color: #000; }
    table { width: 100%; border-collapse: collapse; background: var(--surface); border-radius: 8px; overflow: hidden; margin-bottom: 30px; }
    th, td { padding: 12px; border-bottom: 1px solid #333; text-align: left; }
    th { background: #1a1a1a; color: var(--primary); }
    h2 { margin-top: 0; }
  </style>
</head>
<body>
  <div class="header">
    <h1>Admin Dashboard</h1>
    <a href="<?= defined('BASE_URL') ? BASE_URL : '/victus' ?>/admin/logout" class="btn">Logout</a>
  </div>

  <div class="header">
    <h2>Case Studies</h2>
    <a href="<?= defined('BASE_URL') ? BASE_URL : '/victus' ?>/admin/cases/create" class="btn">Add New Case</a>
  </div>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Client</th>
        <th>Short Desc</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($cases as $case): ?>
      <tr>
        <td><?= $case['id'] ?></td>
        <td><?= htmlspecialchars($case['client']) ?></td>
        <td><?= htmlspecialchars($case['short_desc']) ?></td>
        <td>
          <a href="<?= defined('BASE_URL') ? BASE_URL : '/victus' ?>/admin/cases/edit?id=<?= $case['id'] ?>" class="btn">Edit</a>
          <a href="<?= defined('BASE_URL') ? BASE_URL : '/victus' ?>/admin/cases/delete?id=<?= $case['id'] ?>" class="btn" onclick="return confirm('Are you sure?')">Delete</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <h2>Contact Submissions</h2>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Contact</th>
        <th>Project</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($contacts as $contact): ?>
      <tr>
        <td><?= $contact['id'] ?></td>
        <td><?= htmlspecialchars($contact['name']) ?></td>
        <td><?= htmlspecialchars($contact['contact']) ?></td>
        <td><?= htmlspecialchars($contact['project']) ?></td>
        <td><?= $contact['created_at'] ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
