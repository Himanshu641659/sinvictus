<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= isset($case) ? 'Edit' : 'Add' ?> Case Study</title>
  <style>
    body { font-family: system-ui; background: #0b0b0b; color: #eee; padding: 20px; }
    form { max-width: 600px; margin: 0 auto; background: #121212; padding: 30px; border-radius: 8px; border: 1px solid #333; }
    label { display: block; margin-bottom: 5px; color: #aaa; }
    input, textarea { width: 100%; padding: 10px; margin-bottom: 15px; background: #1a1a1a; border: 1px solid #333; color: #fff; border-radius: 4px; box-sizing: border-box; }
    button { padding: 10px 20px; background: #34DE79; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
    .row { display: flex; gap: 10px; }
    .row > div { flex: 1; }
  </style>
</head>
<body>
  <form method="post" action="<?= defined('BASE_URL') ? BASE_URL : '/victus' ?>/admin/cases/<?= isset($case) ? 'update' : 'store' ?>" enctype="multipart/form-data">
    <h2><?= isset($case) ? 'Edit' : 'Add New' ?> Case Study</h2>
    
    <?php if (isset($case)): ?>
      <input type="hidden" name="id" value="<?= $case['id'] ?>">
      <input type="hidden" name="existing_image" value="<?= $case['image'] ?>">
    <?php endif; ?>

    <label>Client Name</label>
    <input type="text" name="client" value="<?= $case['client'] ?? '' ?>" required>

    <label>Short Description</label>
    <input type="text" name="short_desc" value="<?= $case['short_desc'] ?? '' ?>" required>

    <label>Image (Leave empty to keep existing)</label>
    <input type="file" name="image" <?= isset($case) ? '' : 'required' ?>>

    <label>Challenge</label>
    <textarea name="challenge" rows="3" required><?= $case['challenge'] ?? '' ?></textarea>

    <label>Solution</label>
    <textarea name="solution" rows="3" required><?= $case['solution'] ?? '' ?></textarea>

    <label>Impact</label>
    <textarea name="impact" rows="3" required><?= $case['impact'] ?? '' ?></textarea>

    <div class="row">
      <div>
        <label>Metric Label</label>
        <input type="text" name="metric_label" value="<?= $case['metric_label'] ?? '' ?>">
      </div>
      <div>
        <label>Metric Value</label>
        <input type="number" name="metric_value" value="<?= $case['metric_value'] ?? '' ?>">
      </div>
      <div>
        <label>Currency Symbol</label>
        <input type="text" name="currency" value="<?= $case['currency'] ?? '' ?>">
      </div>
    </div>

    <button type="submit">Save Case Study</button>
    <a href="<?= defined('BASE_URL') ? BASE_URL : '/victus' ?>/admin" style="color:#aaa; text-decoration:none; margin-left:10px">Cancel</a>
  </form>
</body>
</html>
