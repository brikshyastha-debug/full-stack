
<?php
require __DIR__ . '/connect.php';

// Get the resource ID from the URL
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

// Check whether the ID is valid
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// Get the existing resource from the database
$stmt = $pdo->prepare(
    'SELECT * FROM wp_resources WHERE resources_id = :id'
);
$stmt->execute(['id' => $id]);

$resource = $stmt->fetch();

// If resource does not exist
if (!$resource) {
    exit('Resource not found.');
}

// Store existing values
$title = $resource['title'];
$description = $resource['description'];
$resourceType = $resource['recource_type'];
$resourceUrl = $resource['resource_url'];
$courseId = (int) $resource['course_id'];

$errors = [];

// Update resource when form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $resourceType = trim($_POST['recource_type'] ?? '');
    $resourceUrl = trim($_POST['resource_url'] ?? '');
    $courseId = filter_var(
        $_POST['course_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    // Validate title
    if ($title === '') {
        $errors[] = 'Title is required.';
    }

    // Validate resource type
    if ($resourceType === '') {
        $errors[] = 'Resource type is required.';
    }

    // Validate course
    if ($courseId === false || $courseId < 1) {
        $errors[] = 'Please select a valid course.';
    } else {
        $check = $pdo->prepare(
            'SELECT COUNT(*) FROM wp_courses WHERE course_id = :id'
        );
        $check->execute(['id' => $courseId]);

        if (!$check->fetchColumn()) {
            $errors[] = 'Selected course does not exist.';
        }
    }

    // Validate URL if provided
    if ($resourceUrl !== '' && !filter_var($resourceUrl, FILTER_VALIDATE_URL)) {
        $errors[] = 'Please enter a valid URL.';
    }

    // Update database if there are no errors
    if (!$errors) {

        $update = $pdo->prepare(
            'UPDATE wp_resources
             SET title = :title,
                 description = :description,
                 recource_type = :type,
                 resource_url = :url,
                 course_id = :course
             WHERE resources_id = :id'
        );

        $update->execute([
            'title' => $title,
            'description' => $description,
            'type' => $resourceType,
            'url' => $resourceUrl,
            'course' => $courseId,
            'id' => $id
        ]);

        header('Location: index.php');
        exit;
    }
}

// Get courses for dropdown
$courses = $pdo->query(
    'SELECT course_id, title FROM wp_courses ORDER BY title'
)->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Resource - StudyNest</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>StudyNest - Learning Platform</h1>
</header>

<main>

    <h2>Edit Resource</h2>

    <?php foreach ($errors as $error): ?>
        <p style="color: red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endforeach; ?>

    <form method="POST">

        <label for="title">Resource Title:</label>
        <input
            type="text"
            id="title"
            name="title"
            value="<?= htmlspecialchars($title) ?>"
            required
        >

        <br><br>

        <label for="description">Description:</label>
        <textarea
            id="description"
            name="description"
        ><?= htmlspecialchars($description ?? '') ?></textarea>

        <br><br>

        <label for="recource_type">Resource Type:</label>
        <input
            type="text"
            id="recource_type"
            name="recource_type"
            value="<?= htmlspecialchars($resourceType) ?>"
            required
        >

        <br><br>

        <label for="resource_url">Resource URL:</label>
        <input
            type="url"
            id="resource_url"
            name="resource_url"
            value="<?= htmlspecialchars($resourceUrl ?? '') ?>"
        >

        <br><br>

        <label for="course_id">Select Course:</label>

        <select id="course_id" name="course_id" required>

            <?php foreach ($courses as $course): ?>
                <option
                    value="<?= (int) $course['course_id'] ?>"
                    <?= ((int) $course['course_id'] === (int) $courseId) ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($course['title']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <br><br>

        <button type="submit">Save Changes</button>

        <a href="index.php">Cancel</a>

    </form>

</main>

</body>
</html>
