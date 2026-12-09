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
    <title>Edit Record | Activity Registration Information System</title>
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
        <p class="eyebrow">Activity Registration Information System</p>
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

            <p class="hint">Choose Registered or Withdrawn. Withdrawal keeps the registration record.</p>
            <form method="post" action="edit.php">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="id" value="<?= e($id) ?>">
                <p>
                    <label class="form-label" for="registration_number">Registration Number</label>
                    <input class="form-control" id="registration_number" name="registration_number" type="text" maxlength="30" required
                        value="<?= e($values['registration_number']) ?>">
                </p>

                <p>
                    <label class="form-label" for="participant_name">Participant Name</label>
                    <input class="form-control" id="participant_name" name="participant_name" type="text" maxlength="100" required
                        value="<?= e($values['participant_name']) ?>">
                </p>

                <p>
                    <label class="form-label" for="activity_name">Activity Name</label>
                    <input class="form-control" id="activity_name" name="activity_name" type="text" maxlength="100" required
                        value="<?= e($values['activity_name']) ?>">
                </p>

                <p>
                    <label class="form-label" for="event_period">Event Period</label>
                    <input class="form-control" id="event_period" name="event_period" type="text" maxlength="50" required
                        value="<?= e($values['event_period']) ?>">
                </p>

                <p>
                    <label class="form-label" for="status">Status</label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="">Choose status</option>
                        <option value="Registered" <?= $values['status'] === 'Registered' ? 'selected' : '' ?>>Registered</option>
                        <option value="Withdrawn" <?= $values['status'] === 'Withdrawn' ? 'selected' : '' ?>>Withdrawn</option>
                    </select>
                </p>

                <button class="btn" type="submit">Save Changes</button>
            </form>

            <p><a class="btn btn-outline-secondary" href="index.php">Cancel</a></p>
        </div>
        <details class="switcher">
            <summary>Switch case study</summary>
            <ul>
                <li><a href="https://2450121.techxp.me/case-studies/equipment-system/index.php">Equipment</a></li>
                <li><span aria-current="page">Activities</span></li>
                <li><a href="https://2450121.techxp.me/case-studies/employee-system/index.php">Employees</a></li>
                <li><a href="https://2450121.techxp.me/case-studies/vehicle-rental-system/index.php">Vehicle rentals</a></li>
                <li><a href="https://2450121.techxp.me/case-studies/service-system/index.php">Services</a></li>
            </ul>
        </details>
    </main>

    <footer>
        <div class="shell">Coursework demo &middot; <a href="https://2450121.techxp.me/">My website</a> &middot; <a href="https://github.com/beerwar/activity-registration-system">Source repository</a> &middot; <a href="https://github.com/beerwar">GitHub profile</a></div>
    </footer>
</body>
</html>
