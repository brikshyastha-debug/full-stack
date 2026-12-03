<?php
require_once 'functions.php';

// Store course details in one PHP array.
$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn the basics of HTML, CSS and website development.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=500",
        "alt" => "Laptop displaying a programming workspace",
        "category" => [
            "Name" => "Technology",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Business Studies",
        "description" => "Understand business planning, management and marketing.",
        "image" => "https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=500",
        "alt" => "Business documents and a laptop on a desk",
        "category" => [
            "Name" => "Business",
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ],
    [
        "title" => "UI/UX Design",
        "description" => "Discover the basics of user interface and user experience design.",
        "image" => "https://images.unsplash.com/photo-1516321497487-e288fb19713f?w=500",
        "alt" => "Student working on a laptop",
        "category" => [
            "Name" => "Design",
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ]
];

// Use the reusable function to get beginner courses.
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

// Create a list of course titles and lengths.
$courseSummaries = getCourseSummaries($featuredCourses);

// Calculate the total study time.
$totalWeeks = getTotalWeeks($featuredCourses);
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
                <figcaption>Your journey to knowledge starts here.</figcaption>
            </figure>
        </section>

        <!-- POPULAR COURSES: CARDS ARE CREATED USING FOREACH -->
        <section class="section" id="courses">
            <div class="section-title">
                <h2>Popular Courses</h2>
                <p>Explore some of our most popular learning courses.</p>
            </div>

            <div class="course-grid">
                <?php foreach ($featuredCourses as $course): ?>
                    <article class="course-card">
                        <img
                            src="<?= htmlspecialchars($course["image"]) ?>"
                            alt="<?= htmlspecialchars($course["alt"]) ?>">

                        <div class="course-content">
                            <span class="category">
                                <?= htmlspecialchars($course["category"]["Name"]) ?>
                            </span>

                            <h3><?= htmlspecialchars($course["title"]) ?></h3>

                            <p><?= htmlspecialchars($course["description"]) ?></p>

                            <a href="https://developer.mozilla.org/en-US/docs/Learn_web_development"
                               target="_blank" rel="noopener noreferrer">
                                Learn More
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- BEGINNER COURSES: ARRAY_FILTER -->
        <section class="section">
            <div class="section-title">
                <h2>Beginner Courses</h2>
                <p>Courses that are suitable for beginners.</p>
            </div>

            <div class="course-grid">
                <?php foreach ($beginnerCourses as $course): ?>
                    <article class="course-card">
                        <img
                            src="<?= htmlspecialchars($course["image"]) ?>"
                            alt="<?= htmlspecialchars($course["alt"]) ?>">

                        <div class="course-content">
                            <span class="category">
                                <?= htmlspecialchars($course["category"]["Name"]) ?>
                            </span>
                            <h3><?= htmlspecialchars($course["title"]) ?></h3>
                            <p><?= htmlspecialchars($course["description"]) ?></p>
                            <p><strong>Level:</strong>
                                <?= htmlspecialchars($course["category"]["Level"]) ?>
                            </p>
                            <p><strong>Length:</strong>
                                <?= htmlspecialchars($course["category"]["Length"]) ?>
                            </p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- COURSE SUMMARIES: ARRAY_MAP -->
        <section class="section">
            <div class="section-title">
                <h2>Course at a Glance</h2>
                <p>A quick look at each course and its length.</p>
            </div>

            <ul>
                <?php foreach ($courseSummaries as $summary): ?>
                    <li><?= htmlspecialchars($summary) ?></li>
                <?php endforeach; ?>
            </ul>

            <!-- TOTAL STUDY TIME: ARRAY_REDUCE -->
            <p><strong>Total study time: <?= $totalWeeks ?> weeks</strong></p>
        </section>

        <!-- LEARNING RESOURCES -->
        <section class="section resources" id="resources">
            <div class="section-title">
                <h2>Learning Resources</h2>
                <p>Everything you need to support your studies.</p>
            </div>

            <div class="resource-grid">
                <article class="resource-card">
                    <div class="resource-icon">📚</div>
                    <h3>Study Notes</h3>
                    <p>Read helpful notes for different subjects.</p>
                </article>

                <article class="resource-card">
                    <div class="resource-icon">📄</div>
                    <h3>PDF Materials</h3>
                    <p>Find useful documents and study guides.</p>
                </article>

                <article class="resource-card">
                    <div class="resource-icon">🎥</div>
                    <h3>Video Lessons</h3>
                    <p>Learn through educational videos.</p>
                </article>

                <article class="resource-card">
                    <div class="resource-icon">✏️</div>
                    <h3>Practice Tests</h3>
                    <p>Test your knowledge with practice questions.</p>
                </article>
            </div>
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
                <p>Listen to audio while studying or relaxing.</p>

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
                        <a href="https://www.w3schools.com/"
                           target="_blank" rel="noopener noreferrer">W3Schools</a>
                    </li>
                    <li>
                        <a href="https://www.khanacademy.org/"
                           target="_blank" rel="noopener noreferrer">Khan Academy</a>
                    </li>
                    <li>
                        <a href="https://www.coursera.org/"
                           target="_blank" rel="noopener noreferrer">Coursera</a>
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
