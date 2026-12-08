<?php
require_once 'config.php';

$records = $pdo->query('SELECT * FROM equipment ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Equipment Information System</title>
</head>
<body>
    <h1>Equipment Information System</h1>
    <p><a href="create.php">Add New</a></p>

    <?php if (!$records): ?>
        <p>No records found.</p>
    <?php else: ?>
        <table border="1" cellpadding="6">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Equipment Name</th>
                    <th>Brand</th>
                    <th>Storage Location</th>
                    <th>Quantity</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($records as $record): ?>
                    <tr>
                        <td><?= e($record['id']) ?></td>
                        <td><?= e($record['equipment_name']) ?></td>
                        <td><?= e($record['brand']) ?></td>
                        <td><?= e($record['storage_location']) ?></td>
                        <td><?= e($record['quantity']) ?></td>
                        <td>
                            <a href="view.php?id=<?= e($record['id']) ?>">View</a>
                            <a href="edit.php?id=<?= e($record['id']) ?>">Edit</a>
                            <a href="delete.php?id=<?= e($record['id']) ?>">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
