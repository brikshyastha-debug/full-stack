
<?php

require __DIR__ . '/connect.php';

$errors = [];

$title = '';
$description = '';
$resourceType = '';
$resourceUrl = '';
$courseId = '';


// GET ALL COURSES FOR THE DROPDOWN
$courseStmt = $pdo->prepare(
    'SELECT course_id, title FROM wp_courses ORDER BY title'
);

$courseStmt->execute();
$courses = $courseStmt->fetchAll();


// CHECK IF FORM WAS SUBMITTED
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $resourceType = trim($_POST['recource_type'] ?? '');
    $resourceUrl = trim($_POST['resource_url'] ?? '');

    $courseId = filter_var(
        $_POST['course_id'] ?? '',
        FILTER_VALIDATE_INT
    );


    // VALIDATE TITLE
    if ($title === '') {
        $errors[] = 'Resource title is required.';
    }


    // VALIDATE RESOURCE TYPE
    if ($resourceType === '') {
        $errors[] = 'Resource type is required.';
    }


    // VALIDATE COURSE
    if ($courseId === false || $courseId < 1) {

        $errors[] = 'Please select a valid course.';

    } else {

        $check = $pdo->prepare(
            'SELECT COUNT(*) FROM wp_courses WHERE course_id = :id'
        );

        $check->execute(['id' => $courseId]);

        if (!$check->fetchColumn()) {
            $errors[] = 'Please select an existing course.';
        }
    }


    // VALIDATE URL IF PROVIDED
    if (
        $resourceUrl !== '' &&
        !filter_var($resourceUrl, FILTER_VALIDATE_URL)
    ) {
        $errors[] = 'Please enter a valid resource URL.';
    }


    // IMAGE UPLOAD VALIDATION
    $maxSize = 2 * 1024 * 1024; // 2 MB

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $thumbnailFile = null;
    $uploadedPath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;


    // CHECK IF IMAGE WAS SELECTED
    if ($file === null) {

        $errors[] = 'Image upload information was not received. Please try again.';

    } elseif ($file['error'] !== UPLOAD_ERR_NO_FILE) {

        // CHECK UPLOAD ERRORS
        if ($file['error'] !== UPLOAD_ERR_OK) {

            if ($file['error'] === UPLOAD_ERR_INI_SIZE ||
                $file['error'] === UPLOAD_ERR_FORM_SIZE) {

                $errors[] = 'The image is too large. Maximum size is 2 MB.';

            } elseif ($file['error'] === UPLOAD_ERR_PARTIAL) {

                $errors[] = 'The image was only partially uploaded. Please try again.';

            } else {

                $errors[] = 'The image upload failed. Error code: ' . $file['error'];
            }

        }

        // CHECK FILE SIZE
        elseif ($file['size'] > $maxSize) {

            $errors[] = 'File is too large. Maximum size is 2 MB.';

        }

        // CHECK ACTUAL FILE TYPE
        else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);

            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {

                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';

                $mime = null;
            }
        }
    }


    // SAVE IMAGE TO UPLOADS FOLDER
    if (!$errors && $mime !== null) {

        $uploadFolder = __DIR__ . '/uploads/';

        // CHECK IF UPLOADS FOLDER EXISTS
        if (!is_dir($uploadFolder)) {

            $errors[] = 'The uploads folder does not exist. Please create it.';

        } elseif (!is_writable($uploadFolder)) {

            $errors[] = 'The uploads folder is not writable.';

        } else {

            $thumbnailFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

            $uploadedPath = $uploadFolder . $thumbnailFile;

            if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {

                $errors[] = 'The image could not be saved. Check your uploads folder permissions.';

                $thumbnailFile = null;
                $uploadedPath = null;
            }
        }
    }


    // INSERT INTO DATABASE IF THERE ARE NO ERRORS
    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                'INSERT INTO wp_resources
                (title, description, recource_type, resource_url, course_id, thumbnail_file)
                VALUES
                (:title, :description, :type, :url, :course, :thumbnail)'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'type' => $resourceType,
                'url' => $resourceUrl !== '' ? $resourceUrl : null,
                'course' => $courseId,
                'thumbnail' => $thumbnailFile
            ]);


            // RETURN TO HOMEPAGE AFTER SUCCESS
            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            // REMOVE UPLOADED IMAGE IF DATABASE INSERT FAILS
            if ($uploadedPath !== null && is_file($uploadedPath)) {

                unlink($uploadedPath);
            }

            error_log($e->getMessage());

            $errors[] = 'The resource could not be saved. Please check your database column names.';
        }
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Resource - StudyNest</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <header>

        <div class="logo">StudyNest<span>.</span></div>

        <nav>
            <a href="index.php">Home</a>
            <a href="index.php#courses">Courses</a>
            <a href="index.php#resources">Resources</a>
            <a href="index.php#tutorials">Tutorials</a>
            <a href="index.php#about">About</a>
        </nav>

    </header>


    <main>

        <section class="section">

            <div class="section-title">

                <h2>Add New Learning Resource</h2>

                <p>
                    Enter the details below to add a new resource
                    to StudyNest.
                </p>

            </div>


            <!-- DISPLAY ERRORS -->
            <?php if (!empty($errors)): ?>

                <div class="error-messages">

                    <?php foreach ($errors as $error): ?>

                        <p>
                            <?= htmlspecialchars($error) ?>
                        </p>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>


            <!-- RESOURCE FORM -->
            <form method="POST" enctype="multipart/form-data">

                <p>

                    <label for="title">Resource Title:</label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="<?= htmlspecialchars($title) ?>"
                        required>

                </p>


                <p>

                    <label for="description">Description:</label>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"><?= htmlspecialchars($description) ?></textarea>

                </p>


                <p>

                    <label for="recource_type">Resource Type:</label>

                    <input
                        type="text"
                        id="recource_type"
                        name="recource_type"
                        value="<?= htmlspecialchars($resourceType) ?>"
                        placeholder="PDF, Video, Notes..."
                        required>

                </p>


                <p>

                    <label for="resource_url">Resource URL:</label>

                    <input
                        type="url"
                        id="resource_url"
                        name="resource_url"
                        value="<?= htmlspecialchars($resourceUrl) ?>"
                        placeholder="https://example.com">

                </p>


                <p>

                    <label for="course_id">Select Course:</label>

                    <select id="course_id" name="course_id" required>

                        <option value="">-- Select a Course --</option>

                        <?php foreach ($courses as $course): ?>

                            <option
                                value="<?= (int) $course['course_id'] ?>"
                                <?= (string) $courseId === (string) $course['course_id'] ? 'selected' : '' ?>>

                                <?= htmlspecialchars($course['title']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </p>


                <!-- IMAGE UPLOAD FIELD -->
                <p>

                    <label for="file">
                        Upload Resource Image (JPG, PNG or WEBP, maximum 2 MB):
                    </label>

                    <input
                        type="file"
                        id="file"
                        name="file"
                        accept="image/jpeg,image/png,image/webp">

                </p>


                <button type="submit" class="button">
                    Save Resource
                </button>

                <a href="index.php" class="button">
                    Cancel
                </a>

            </form>

        </section>

    </main>


    <footer>

        <p>© 2026 StudyNest. All rights reserved.</p>

    </footer>

</body>

</html>
