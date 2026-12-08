<?php
require_once 'config.php';

$id = validId($_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['id'] ?? null) : ($_GET['id'] ?? null));

if ($id === false) {
    notFound();
}

$stmt = $pdo->prepare('SELECT * FROM registrations WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    notFound();
}

$values = [
    'registration_number' => (string) $record['registration_number'],
    'participant_name' => (string) $record['participant_name'],
    'activity_name' => (string) $record['activity_name'],
    'event_period' => (string) $record['event_period'],
    'status' => (string) $record['status']
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();

    $values['registration_number'] = input('registration_number');
    $values['participant_name'] = input('participant_name');
    $values['activity_name'] = input('activity_name');
    $values['event_period'] = input('event_period');
    $values['status'] = input('status');

    $errors = validateInput($values);

    if (!$errors) {
        $values['id'] = $id;
        $stmt = $pdo->prepare('UPDATE registrations SET registration_number = :registration_number, participant_name = :participant_name, activity_name = :activity_name, event_period = :event_period, status = :status WHERE id = :id');
        $stmt->execute($values);
        redirectToList();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Record | Activity Registration Information System</title>
</head>
<body>
    <h1>Edit Record</h1>

    <?php if ($errors): ?>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="edit.php">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
        <input type="hidden" name="id" value="<?= e($id) ?>">
        <p>
            <label for="registration_number">Registration Number</label><br>
            <input id="registration_number" name="registration_number" type="text" maxlength="30" required
                value="<?= e($values['registration_number']) ?>">
        </p>

        <p>
            <label for="participant_name">Participant Name</label><br>
            <input id="participant_name" name="participant_name" type="text" maxlength="100" required
                value="<?= e($values['participant_name']) ?>">
        </p>

        <p>
            <label for="activity_name">Activity Name</label><br>
            <input id="activity_name" name="activity_name" type="text" maxlength="100" required
                value="<?= e($values['activity_name']) ?>">
        </p>

        <p>
            <label for="event_period">Event Period</label><br>
            <input id="event_period" name="event_period" type="text" maxlength="50" required
                value="<?= e($values['event_period']) ?>">
        </p>

        <p>
            <label for="status">Status</label><br>
            <select id="status" name="status" required>
                <option value="">Choose status</option>
                <option value="Registered" <?= $values['status'] === 'Registered' ? 'selected' : '' ?>>Registered</option>
                <option value="Withdrawn" <?= $values['status'] === 'Withdrawn' ? 'selected' : '' ?>>Withdrawn</option>
            </select>
        </p>

        <button type="submit">Save Changes</button>
    </form>

    <p><a href="index.php">Cancel</a></p>
</body>
</html>
