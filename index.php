<?php
$json = file_get_contents('profile.json');
$data = json_decode($json, true) ?: [];
?>

<!doctype html>
<html lang="cs">
<head
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>IT profile</title>
  <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        h1, h2 { color: #49a08a; }
        ul { padding-left: 20px; }
    </style>
</head>
<body>
  <h1><?= htmlspecialchars($data['jmeno'] ?? 'Neznámé jméno') ?></h1>
  <ul>
    <?php if (!empty($data['zajmy']) && is_array($data['zajmy'])): ?>
        <h2>Zájmy</h2>
        <ul>
            <?php foreach ($data['zajmy'] as $zajem): ?>
                <li><?= htmlspecialchars($zajem) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
  </ul>
</body>
</html>