<?php
require_once 'config.php';

$id = validId($_GET['id'] ?? null);

if ($id === false) {
    notFound();
}

$stmt = $pdo->prepare('SELECT * FROM equipment WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    notFound();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Record Details | Equipment Information System</title>
</head>
<body>
    <h1>Record Details</h1>
    <dl>
        <dt>ID</dt>
        <dd><?= e($record['id']) ?></dd>
        <dt>Equipment Name</dt>
        <dd><?= e($record['equipment_name']) ?></dd>
        <dt>Brand</dt>
        <dd><?= e($record['brand']) ?></dd>
        <dt>Storage Location</dt>
        <dd><?= e($record['storage_location']) ?></dd>
        <dt>Quantity</dt>
        <dd><?= e($record['quantity']) ?></dd>
    </dl>
    <p><a href="index.php">Back</a></p>
</body>
</html>
