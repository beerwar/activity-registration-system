<?php
require_once 'config.php';

$id = validId($_GET['id'] ?? null);

if ($id === false) {
    notFound();
}

$stmt = $pdo->prepare('SELECT * FROM registrations WHERE id = :id');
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
    <title>Record Details | Activity Registration Information System</title>
</head>
<body>
    <h1>Record Details</h1>
    <dl>
        <dt>ID</dt>
        <dd><?= e($record['id']) ?></dd>
        <dt>Registration Number</dt>
        <dd><?= e($record['registration_number']) ?></dd>
        <dt>Participant Name</dt>
        <dd><?= e($record['participant_name']) ?></dd>
        <dt>Activity Name</dt>
        <dd><?= e($record['activity_name']) ?></dd>
        <dt>Event Period</dt>
        <dd><?= e($record['event_period']) ?></dd>
        <dt>Status</dt>
        <dd><?= e($record['status']) ?></dd>
    </dl>
    <p><a href="index.php">Back</a></p>
</body>
</html>
