
<?php

require __DIR__ . '/connect.php';


// GET ALL COURSES FROM DATABASE
$courseStmt = $pdo->prepare(
    'SELECT course_id, title
     FROM wp_courses
     ORDER BY course_id DESC'
);

$courseStmt->execute();
$courses = $courseStmt->fetchAll();


// GET SEARCH AND FILTER VALUES
$search = trim($_GET['search'] ?? '');
$selectedCourse = $_GET['course'] ?? '';


// VALIDATE COURSE FILTER
if (
    $selectedCourse !== '' &&
    (!ctype_digit((string) $selectedCourse) || (int) $selectedCourse < 1)
) {
    $selectedCourse = '';
}


// PAGINATION SETTINGS
$limit = 6;

$page = filter_var(
    $_GET['page'] ?? 1,
    FILTER_VALIDATE_INT
);

if ($page === false || $page < 1) {
    $page = 1;
}


// BUILD SEARCH AND FILTER CONDITIONS
$where = ' WHERE 1 = 1 ';

$params = [];


// SEARCH BY TITLE, DESCRIPTION OR RESOURCE TYPE
if ($search !== '') {

    $where .= '
        AND (
            r.title LIKE :search1
            OR r.description LIKE :search2
            OR r.recource_type LIKE :search3
        )
    ';

    $searchValue = '%' . $search . '%';

    $params['search1'] = $searchValue;
    $params['search2'] = $searchValue;
    $params['search3'] = $searchValue;
}


// FILTER BY COURSE
if ($selectedCourse !== '') {

    $where .= ' AND r.course_id = :course';

    $params['course'] = (int) $selectedCourse;
}


// COUNT TOTAL MATCHING RESOURCES
$countSql = '
    SELECT COUNT(*)
    FROM wp_resources r
    INNER JOIN wp_courses c
        ON r.course_id = c.course_id
' . $where;

$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);

$totalResources = (int) $countStmt->fetchColumn();


// CALCULATE TOTAL PAGES
$totalPages = (int) ceil($totalResources / $limit);


// CHECK VALID PAGE NUMBER
if ($totalPages > 0 && $page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $limit;


// GET RESOURCES FOR CURRENT PAGE
$resourceSql = '
    SELECT
        r.resources_id,
        r.title,
        r.description,
        r.recource_type,
        r.resource_url,
        r.thumbnail_file,
        c.title AS CourseName
    FROM wp_resources r
    INNER JOIN wp_courses c
        ON r.course_id = c.course_id
' . $where . '
    ORDER BY r.resources_id DESC
    LIMIT :limit OFFSET :offset
';

$resourceStmt = $pdo->prepare($resourceSql);


// BIND SEARCH AND FILTER VALUES
foreach ($params as $key => $value) {

    $type = $key === 'course'
        ? PDO::PARAM_INT
        : PDO::PARAM_STR;

    $resourceStmt->bindValue(
        ':' . $key,
        $value,
        $type
    );
}


// BIND PAGINATION VALUES
$resourceStmt->bindValue(
    ':limit',
    $limit,
    PDO::PARAM_INT
);

$resourceStmt->bindValue(
    ':offset',
    $offset,
    PDO::PARAM_INT
);


// EXECUTE QUERY
$resourceStmt->execute();

$resources = $resourceStmt->fetchAll();

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StudyNest - Learning Platform</title>

    <link rel="stylesheet" href="style.css">

</head>


<body>

    <!-- HEADER -->
    <header>

        <div class="logo">StudyNest<span>.</span></div>

        <nav>
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
            <a href="#tutorials">Tutorials</a>
            <a href="#about">About</a>
            <a href="add.php">Add Resource</a>
        </nav>

    </header>


    <!-- MAIN CONTENT -->
    <main>

        <!-- WELCOME SECTION -->
        <section class="welcome" id="home">

            <div class="welcome-text">

                <p class="small-heading">WELCOME TO STUDYNEST</p>

                <h1>Learn Today,<br>Lead Tomorrow.</h1>

                <p>
                    Explore new subjects, improve your skills
                    and discover learning resources all in one place.
                </p>

                <a href="#courses" class="button">Explore Courses</a>

            </div>

            <figure>

                <img
                    src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=600"
                    alt="Books, notebook and study materials on a desk">

                <figcaption>
                    Your journey to knowledge starts here.
                </figcaption>

            </figure>

        </section>


        <!-- POPULAR COURSES -->
        <section class="section" id="courses">

            <div class="section-title">

                <h2>Popular Courses</h2>

                <p>
                    Explore some of our most popular learning courses.
                </p>

            </div>

            <div class="course-grid">

                <?php if (empty($courses)): ?>

                    <p>No courses available yet.</p>

                <?php else: ?>

                    <?php foreach ($courses as $course): ?>

                        <article class="course-card">

                            <div class="course-content">

                                <span class="category">
                                    StudyNest Course
                                </span>

                                <h3>
                                    <?= htmlspecialchars($course['title']) ?>
                                </h3>

                                <p>
                                    Explore this course and discover
                                    new learning opportunities.
                                </p>

                                <a href="#resources">
                                    View Resources
                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

        </section>


        <!-- COURSE AT A GLANCE -->
        <section class="section">

            <div class="section-title">

                <h2>Course at a Glance</h2>

                <p>
                    A quick look at the courses available on StudyNest.
                </p>

            </div>

            <ul>

                <?php if (empty($courses)): ?>

                    <li>No courses available.</li>

                <?php else: ?>

                    <?php foreach ($courses as $course): ?>

                        <li>
                            <?= htmlspecialchars($course['title']) ?>
                        </li>

                    <?php endforeach; ?>

                <?php endif; ?>

            </ul>

            <p>
                <strong>
                    Total courses:
                    <?= count($courses) ?>
                </strong>
            </p>

        </section>


        <!-- LEARNING RESOURCES -->
        <section class="section resources" id="resources">

            <div class="section-title">

                <h2>Learning Resources</h2>

                <p>
                    Everything you need to support your studies.
                </p>

            </div>


            <!-- SEARCH AND FILTER FORM -->
            <form method="GET" action="index.php">

                <p>

                    <label for="search">
                        Search Resources:
                    </label>

                    <input
                        type="text"
                        id="search"
                        name="search"
                        placeholder="Search by title, description or type..."
                        value="<?= htmlspecialchars($search) ?>">

                </p>


                <p>

                    <label for="course">
                        Filter by Course:
                    </label>

                    <select id="course" name="course">

                        <option value="">All Courses</option>

                        <?php foreach ($courses as $course): ?>

                            <option
                                value="<?= (int) $course['course_id'] ?>"
                                <?= (string) $selectedCourse === (string) $course['course_id'] ? 'selected' : '' ?>>

                                <?= htmlspecialchars($course['title']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </p>


                <button type="submit" class="button">
                    Search and Filter
                </button>

                <a href="index.php" class="button">
                    Clear
                </a>

            </form>


            <!-- RESOURCE CARDS -->
            <div class="resource-grid">

                <?php if (empty($resources)): ?>

                    <p>No learning resources found.</p>

                <?php else: ?>

                    <?php foreach ($resources as $row): ?>

                        <article class="resource-card">


                            <!-- DISPLAY UPLOADED IMAGE -->
                            <?php if (!empty($row['thumbnail_file'])): ?>

                                <img
                                    src="uploads/<?= htmlspecialchars(basename($row['thumbnail_file'])) ?>"
                                    alt="<?= htmlspecialchars($row['title']) ?>"
                                    style="max-width: 200px; height: auto;">

                            <?php endif; ?>


                            <div class="resource-icon">
                                📚
                            </div>


                            <h3>
                                <?= htmlspecialchars($row['title']) ?>
                            </h3>


                            <p>
                                <?= htmlspecialchars($row['description'] ?? '') ?>
                            </p>


                            <p>
                                <strong>Type:</strong>

                                <?= htmlspecialchars($row['recource_type'] ?? '') ?>
                            </p>


                            <p>
                                <strong>Course:</strong>

                                <?= htmlspecialchars($row['CourseName']) ?>
                            </p>


                            <!-- EDIT RESOURCE -->
                            <a href="edit.php?id=<?= (int) $row['resources_id'] ?>">
                                Edit
                            </a>


                            <!-- DELETE RESOURCE -->
                            <a href="delete.php?id=<?= (int) $row['resources_id'] ?>">
                                Delete
                            </a>


                            <!-- VIEW RESOURCE LINK -->
                            <?php if (!empty($row['resource_url'])): ?>

                                <a
                                    href="<?= htmlspecialchars($row['resource_url']) ?>"
                                    target="_blank"
                                    rel="noopener noreferrer">

                                    View Resource

                                </a>

                            <?php endif; ?>


                        </article>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>


            <!-- PAGINATION -->
            <?php if ($totalPages > 1): ?>

                <div class="pagination">


                    <!-- PREVIOUS BUTTON -->
                    <?php if ($page > 1): ?>

                        <a href="?<?= htmlspecialchars(http_build_query([
                            'search' => $search,
                            'course' => $selectedCourse,
                            'page' => $page - 1
                        ])) ?>">

                            Previous

                        </a>

                    <?php endif; ?>


                    <!-- PAGE NUMBERS -->
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                        <a
                            href="?<?= htmlspecialchars(http_build_query([
                                'search' => $search,
                                'course' => $selectedCourse,
                                'page' => $i
                            ])) ?>"
                            class="<?= $page === $i ? 'active' : '' ?>">

                            <?= $i ?>

                        </a>

                    <?php endfor; ?>


                    <!-- NEXT BUTTON -->
                    <?php if ($page < $totalPages): ?>

                        <a href="?<?= htmlspecialchars(http_build_query([
                            'search' => $search,
                            'course' => $selectedCourse,
                            'page' => $page + 1
                        ])) ?>">

                            Next

                        </a>

                    <?php endif; ?>


                </div>

            <?php endif; ?>


            <!-- RESOURCE COUNT -->
            <p style="text-align: center; margin-top: 20px;">

                Showing
                <?= count($resources) ?>
                of
                <?= $totalResources ?>
                resources.

            </p>


        </section>


        <!-- TUTORIAL AND SIDEBAR -->
        <section class="section learning-area" id="tutorials">

            <div class="tutorial-content">

                <h2>Featured Tutorial</h2>

                <p>
                    Watch this short video to explore
                    an educational multimedia example.
                </p>

                <video controls width="100%">

                    <source src="study-video.mp4" type="video/mp4">

                    Your browser does not support video.

                </video>


                <h3>Study and Focus Audio</h3>

                <p>
                    Listen to audio while studying or relaxing.
                </p>

                <audio controls>

                    <source src="study-music.mp3" type="audio/mpeg">

                    Your browser does not support audio.

                </audio>

            </div>


            <aside>

                <div class="sidebar-card">

                    <h3>Announcements</h3>

                    <ul>

                        <li>
                            <strong>November 24</strong>
                            <p>New study materials are available.</p>
                        </li>

                        <li>
                            <strong>November 26</strong>
                            <p>Web development assignment deadline.</p>
                        </li>

                        <li>
                            <strong>November 29</strong>
                            <p>Upcoming online learning workshop.</p>
                        </li>

                    </ul>

                </div>


                <div class="sidebar-card">

                    <h3>Study Tips</h3>

                    <ul>
                        <li>Make a daily study schedule.</li>
                        <li>Take regular short breaks.</li>
                        <li>Review your notes every day.</li>
                        <li>Practice what you learn.</li>
                    </ul>

                </div>

            </aside>

        </section>


        <!-- ABOUT SECTION -->
        <section class="about section" id="about">

            <h2>About StudyNest</h2>

            <p>
                StudyNest is a simple learning platform designed
                to help students discover educational resources,
                explore different subjects and develop new skills.
                Our goal is to make learning accessible and enjoyable.
            </p>

        </section>

    </main>


    <!-- FOOTER -->
    <footer>

        <div class="footer-content">

            <div>

                <h2>StudyNest<span>.</span></h2>

                <p>
                    Learn something new every day.
                    Build your knowledge and achieve your goals.
                </p>

            </div>


            <div>

                <h3>Quick Links</h3>

                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#courses">Courses</a></li>
                    <li><a href="#resources">Resources</a></li>
                    <li><a href="#tutorials">Tutorials</a></li>
                </ul>

            </div>


            <div>

                <h3>Useful Websites</h3>

                <ul>

                    <li>
                        <a
                            href="https://www.w3schools.com/"
                            target="_blank"
                            rel="noopener noreferrer">

                            W3Schools

                        </a>
                    </li>

                    <li>
                        <a
                            href="https://www.khanacademy.org/"
                            target="_blank"
                            rel="noopener noreferrer">

                            Khan Academy

                        </a>
                    </li>

                    <li>
                        <a
                            href="https://www.coursera.org/"
                            target="_blank"
                            rel="noopener noreferrer">

                            Coursera

                        </a>
                    </li>

                </ul>

            </div>

        </div>


        <div class="copyright">

            <p>© 2026 StudyNest. All rights reserved.</p>

        </div>

    </footer>

</body>

</html>
