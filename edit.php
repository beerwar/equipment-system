<?php
require_once 'config.php';

$id = validId($_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['id'] ?? null) : ($_GET['id'] ?? null));

if ($id === false) {
    notFound();
}

$stmt = $pdo->prepare('SELECT * FROM equipment WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    notFound();
}

$values = [
    'equipment_name' => (string) $record['equipment_name'],
    'brand' => (string) $record['brand'],
    'storage_location' => (string) $record['storage_location'],
    'quantity' => (string) $record['quantity']
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();

    $values['equipment_name'] = input('equipment_name');
    $values['brand'] = input('brand');
    $values['storage_location'] = input('storage_location');
    $values['quantity'] = input('quantity');

    $errors = validateInput($values);

    if (!$errors) {
        $values['id'] = $id;
        $stmt = $pdo->prepare('UPDATE equipment SET equipment_name = :equipment_name, brand = :brand, storage_location = :storage_location, quantity = :quantity WHERE id = :id');
        $stmt->execute($values);
        $_SESSION['notice'] = 'Record updated.';
        redirectToList();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Record | Equipment Information System</title>
    <link rel="stylesheet" href="vendor/bootstrap-5.3.3.min.css">
    <link rel="stylesheet" href="css/style.css?v=portfolio-20261209">
    <script src="js/main.js" defer></script>
</head>
<body>
    <header class="topbar">
        <div class="shell">
            <a class="brand" href="https://2450121.techxp.me/"><span>AB.</span> Web Systems Archive</a>
            <nav aria-label="System navigation">
                <a href="https://2450121.techxp.me/#case-studies">All case studies</a>
                <a href="index.php">Records</a>
                <a href="create.php">Add record</a>
            </nav>
        </div>
    </header>

    <main class="shell">
        <p class="eyebrow">Equipment Information System</p>
        <div class="page-heading">
            <h1>Edit Record</h1>
        </div>
        <div class="form-panel">

            <?php if ($errors): ?>
                <ul class="errors" role="alert">
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <p class="hint">Enter a whole-number quantity of zero or more.</p>
            <form method="post" action="edit.php">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="id" value="<?= e($id) ?>">
                <p>
                    <label class="form-label" for="equipment_name">Equipment Name</label>
                    <input class="form-control" id="equipment_name" name="equipment_name" type="text" maxlength="150" required
                        value="<?= e($values['equipment_name']) ?>">
                </p>

                <p>
                    <label class="form-label" for="brand">Brand</label>
                    <input class="form-control" id="brand" name="brand" type="text" maxlength="100" required
                        value="<?= e($values['brand']) ?>">
                </p>

                <p>
                    <label class="form-label" for="storage_location">Storage Location</label>
                    <input class="form-control" id="storage_location" name="storage_location" type="text" maxlength="50" required
                        value="<?= e($values['storage_location']) ?>">
                </p>

                <p>
                    <label class="form-label" for="quantity">Quantity</label>
                    <input class="form-control" id="quantity" name="quantity" type="number" min="0" max="2147483647" step="1" required
                        value="<?= e($values['quantity']) ?>">
                </p>

                <button class="btn" type="submit">Save Changes</button>
            </form>

            <p><a class="btn btn-outline-secondary" href="index.php">Cancel</a></p>
        </div>
        <details class="switcher">
            <summary>Switch case study</summary>
            <ul>
                <li><span aria-current="page">Equipment</span></li>
                <li><a href="https://2450121.techxp.me/case-studies/activity-registration-system/index.php">Activities</a></li>
                <li><a href="https://2450121.techxp.me/case-studies/employee-system/index.php">Employees</a></li>
                <li><a href="https://2450121.techxp.me/case-studies/vehicle-rental-system/index.php">Vehicle rentals</a></li>
                <li><a href="https://2450121.techxp.me/case-studies/service-system/index.php">Services</a></li>
            </ul>
        </details>
    </main>

    <footer>
        <div class="shell">Coursework demo &middot; <a href="https://2450121.techxp.me/">My website</a> &middot; <a href="https://github.com/beerwar/equipment-system">Source repository</a> &middot; <a href="https://github.com/beerwar">GitHub profile</a></div>
    </footer>
</body>
</html>
