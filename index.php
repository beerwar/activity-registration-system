<?php
require_once 'config.php';

$records = $pdo->query('SELECT * FROM registrations ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Registration Information System</title>
</head>
<body>
    <h1>Activity Registration Information System</h1>
    <p><a href="create.php">Add New</a></p>

    <?php if (!$records): ?>
        <p>No records found.</p>
    <?php else: ?>
        <table border="1" cellpadding="6">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Registration Number</th>
                    <th>Participant Name</th>
                    <th>Activity Name</th>
                    <th>Event Period</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($records as $record): ?>
                    <tr>
                        <td><?= e($record['id']) ?></td>
                        <td><?= e($record['registration_number']) ?></td>
                        <td><?= e($record['participant_name']) ?></td>
                        <td><?= e($record['activity_name']) ?></td>
                        <td><?= e($record['event_period']) ?></td>
                        <td><?= e($record['status']) ?></td>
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
