
<?php
require __DIR__ . '/connect.php';

// Get resource ID from URL
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

// Check whether ID is valid
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// Find the resource
$stmt = $pdo->prepare(
    'SELECT * FROM wp_resources WHERE resources_id = :id'
);
$stmt->execute(['id' => $id]);

$resource = $stmt->fetch();

// Check whether resource exists
if (!$resource) {
    exit('Resource not found.');
}

$error = '';

// Delete only after form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        $del = $pdo->prepare(
            'DELETE FROM wp_resources WHERE resources_id = :id'
        );

      $del->execute(['id' => $id]);

// DELETE RESOURCE IMAGE FROM UPLOADS FOLDER
if (!empty($resource['thumbnail_file'])) {

    $path = __DIR__ . '/uploads/' .
        basename($resource['thumbnail_file']);

    if (is_file($path)) {
        unlink($path);
    }
}

// RETURN TO HOMEPAGE
header('Location: index.php');
exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This resource could not be deleted.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Resource - StudyNest</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>StudyNest - Learning Platform</h1>
</header>

<main>

    <h2>Delete Resource</h2>

    <?php if ($error): ?>
        <p style="color: red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <p>
        Are you sure you want to delete
        <strong><?= htmlspecialchars($resource['title']) ?></strong>?
    </p>

    <form method="POST">

        <button type="submit">Yes, Delete</button>

        <a href="index.php">Cancel</a>

    </form>

</main>

</body>
</html>
