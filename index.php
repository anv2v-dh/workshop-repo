<?php

require_once 'functions.php';
$courses = [
    [
        "title"       => "CS101 - Web Development Fundamentals",
        "description" => "Build your first responsive pages with HTML, CSS and a little JavaScript.",
        "image"       => "images/course-web-dev.jpg",
        "alt"         => "A laptop showing a code editor with an HTML page open",
        "category"    => [
            "Level"  => "Beginner",
            "Length" => 6,
            "Topic"  => "Web Development"
        ]
    ],
    [
        "title"       => "MA204 - Statistics for Research",
        "description" => "Make sense of data with descriptive statistics, sampling and hypothesis tests.",
        "image"       => "images/course-stats.jpg",
        "alt"         => "A bar chart and a calculator on a desk",
        "category"    => [
            "Level"  => "Intermediate",
            "Length" => 9,
            "Topic"  => "Mathematics"
        ]
    ],
    [
        "title"       => "EN110 - Academic Writing",
        "description" => "Plan, draft and reference essays that meet university marking criteria.",
        "image"       => "images/course-writing.jpg",
        "alt"         => "An open notebook with an essay plan and a pen",
        "category"    => [
            "Level"  => "All levels",
            "Length" => 8,
            "Topic"  => "Academic Skills"
        ]
    ],
    [
        "title"       => "CS205 - Databases and SQL Basics",
        "description" => "Design simple tables and write queries that answer real questions.",
        "image"       => "images/course-databases.jpg",
        "alt"         => "A database schema diagram drawn on a whiteboard",
        "category"    => [
            "Level"  => "Beginner",
            "Length" => 4,
            "Topic"  => "Databases"
        ]
    ],
];
$beginnerCourses = getCoursesByLevel($courses, "Beginner"); 
$courseSummaries = getCourseSummaries($courses);            
$totalWeeks      = getTotalWeeks($courses);                 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="StudySphere – a student learning resource platform with notes, tutorials, courses, multimedia and academic announcements." />
  <title>StudySphere | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>

  <a class="skip-link" href="#main">Skip to main content</a>

  <header class="site-header" id="top">
    <div class="header-inner">
      <div class="brand">
        <span class="brand-mark" aria-hidden="true">SS</span>
        <div class="brand-text">
          <h1>StudySphere</h1>
          <p>Your student learning resource platform</p>
        </div>
      </div>

      <nav class="main-nav" aria-label="Main navigation">
        <ul>
          <li><a href="#home">Home</a></li>
          <li><a href="#resources">Resources</a></li>
          <li><a href="#courses">Courses</a></li>
          <li><a href="#beginner">Beginner Courses</a></li>
          <li><a href="#media">Media Library</a></li>
          <li><a href="#announcements">Announcements</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main id="main">
    <section id="home" class="hero">
      <div class="hero-text">
        <h2>Learn smarter, not harder</h2>
        <p>
          StudySphere brings lecture notes, past papers, video tutorials and peer
          study sessions together in one place, so you spend less time searching
          and more time actually learning.
        </p>
        <a class="btn" href="#resources">Browse resources</a>
        <a class="btn btn-outline" href="#courses">Explore courses</a>
      </div>

      <figure class="hero-figure">
        <img src="images/hero-students.jpg"
             alt="Three students studying together at a table with laptops and notebooks" />
        <figcaption>Peer study sessions run every Wednesday in the Learning Commons.</figcaption>
      </figure>
    </section>
    <div class="layout">

      <div class="layout-main">
        <section id="resources" class="section">
          <h2>Learning Resources</h2>
          <p class="section-intro">
            Curated materials organised by topic. Every resource is reviewed by a
            student tutor before it is published.
          </p>

          <div class="card-grid">

            <article class="card card--wide">
              <img src="images/exam-prep.jpg"
                   alt="Open revision timetable and textbooks laid out on a desk" />
              <div class="card-body">
                <h3>Featured: Exam Preparation Toolkit</h3>
                <p>A complete revision pack to help you plan, practise and stay calm.</p>
                <ul>
                  <li>Printable weekly revision planner</li>
                  <li>Active-recall question banks</li>
                  <li>Checklists for every module</li>
                </ul>
                <a class="card-link" href="#">Open the toolkit &rarr;</a>
              </div>
            </article>

            <article class="card">
              <img src="images/notes.jpg"
                   alt="Handwritten lecture notes in a spiral notebook beside a pencil" />
              <h3>Lecture Notes Library</h3>
              <p>Notes from first and second year modules, sorted by week.</p>
              <ul>
                <li>Computer Science</li>
                <li>Business Studies</li>
                <li>Mathematics</li>
              </ul>
              <a class="card-link" href="#">Browse notes &rarr;</a>
            </article>

            <article class="card">
              <img src="images/tutorials.jpg"
                   alt="A laptop screen showing a programming tutorial with code" />
              <h3>Video Tutorials</h3>
              <p>Short, focused walkthroughs recorded by tutors and senior students.</p>
              <ul>
                <li>HTML and CSS fundamentals</li>
                <li>Study skills and note taking</li>
                <li>Referencing and academic writing</li>
              </ul>
              <a class="card-link" href="#media">Watch tutorials &rarr;</a>
            </article>

            <article class="card">
              <img src="images/past-papers.jpg"
                   alt="Stack of past examination papers with a calculator on top" />
              <h3>Past Papers and Solutions</h3>
              <p>Five years of past papers with worked solutions and mark schemes.</p>
              <ul>
                <li>Semester 1 and 2 papers</li>
                <li>Mock exams with timers</li>
                <li>Common mistakes explained</li>
              </ul>
              <a class="card-link" href="#">Download papers &rarr;</a>
            </article>

          </div>
        </section>
        <section id="courses" class="section">
          <h2>Popular Courses This Semester</h2>
          <p class="section-intro">
            Each course includes readings, weekly tasks and a discussion forum.
          </p>

          <div class="card-grid">
            <?php foreach ($courses as $course): ?>
              <article class="card">
                <img src="<?= htmlspecialchars($course["image"]) ?>"
                     alt="<?= htmlspecialchars($course["alt"]) ?>" />
                <h3><?= htmlspecialchars($course["title"]) ?></h3>
                <p><?= htmlspecialchars($course["description"]) ?></p>
                <div class="course-meta">
                  <span class="badge"><?= htmlspecialchars($course["category"]["Level"]) ?></span>
                  <span><?= formatDuration($course["category"]["Length"]) ?></span>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
          <div class="course-glance">
            <h3>Course at a glance</h3>
            <ul>
              <?php foreach ($courseSummaries as $summary): ?>
                <li><?= htmlspecialchars($summary) ?></li>
              <?php endforeach; ?>
            </ul>
            <p class="total-weeks">
              Total study time: <?= formatDuration($totalWeeks) ?>
            </p>
          </div>
        </section>
        <section id="beginner" class="section">
          <h2>Beginner Courses</h2>
          <p class="section-intro">
            Only the courses at <code>Beginner</code> level
          </p>

          <div class="card-grid">
            <?php foreach ($beginnerCourses as $course): ?>
              <article class="card">
                <img src="<?= htmlspecialchars($course["image"]) ?>"
                     alt="<?= htmlspecialchars($course["alt"]) ?>" />
                <h3><?= htmlspecialchars($course["title"]) ?></h3>
                <p><?= htmlspecialchars($course["description"]) ?></p>
                <div class="course-meta">
                  <span class="badge"><?= htmlspecialchars($course["category"]["Level"]) ?></span>
                  <span><?= formatDuration($course["category"]["Length"]) ?></span>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </section>
        <section id="media" class="section">
          <h2>Media Library</h2>
          <p class="section-intro">
            Watch and listen on any device. Both players below work with keyboard controls.
          </p>

          <div class="media-row">

            <figure class="media-item">
              <video controls preload="metadata">
                <source src="media/study-tips.mp4" type="video/mp4" />
                Your browser does not support the video element.
                <a href="media/study-tips.mp4">Download the video</a> instead.
              </video>
              <figcaption>
                Video: five evidence based study techniques explained in four minutes.
              </figcaption>
            </figure>

            <div class="media-item">
              <h3>StudySphere Welcome Audio</h3>
              <p>A quick audio message for new students.</p>
              <audio controls preload="metadata">
                <source src="media/podcast-ep1.mp3" type="audio/mpeg" />
              </audio>
            </div>

          </div>
        </section>
        <section id="announcements" class="section">
          <h2>Announcements</h2>

          <article class="announcement">
            <time datetime="2025-02-10">10 February</time>
            <h3>Revision workshops start next Monday</h3>
            <p>Book a free seat at the exam preparation workshop in Room B2.</p>
          </article>

          <article class="announcement">
            <time datetime="2025-02-04">4 February</time>
            <h3>New past papers uploaded</h3>
            <p>Semester 2 papers for all first year modules are now in the library.</p>
          </article>

          <article class="announcement">
            <time datetime="2025-01-28">28 January</time>
            <h3>Peer tutoring applications open</h3>
            <p>Second and third year students can apply to become a StudySphere tutor.</p>
          </article>
        </section>

      </div>
      <aside class="sidebar" aria-label="Secondary information">
        <h2>Study Toolkit</h2>

        <div class="side-card">
          <h3>This week's focus</h3>
          <ul>
            <li>Finish the CS101 flexbox exercises</li>
            <li>Review lecture notes for week 3</li>
            <li>Attempt one timed mock exam</li>
          </ul>
        </div>

        <div class="side-card">
          <h3>Quick links</h3>
          <ul>
            <li><a href="#resources">All learning resources</a></li>
            <li><a href="#beginner">Beginner courses</a></li>
            <li><a href="#media">Video and audio library</a></li>
            <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs (external)</a></li>
            <li><a href="https://www.freecodecamp.org/" target="_blank" rel="noopener">freeCodeCamp (external)</a></li>
          </ul>
        </div>

        <div class="side-card">
          <h3>Need help?</h3>
          <p>Email the student support team at
            <a href="mailto:support@studysphere.edu.np">support@studysphere.edu.np</a>
            and we will reply within one working day.
          </p>
        </div>
      </aside>

    </div>
  </main>
  <footer class="site-footer">
    <div class="footer-inner">
      <div>
        <h3>StudySphere</h3>
        <p>A student built learning resource platform for notes, tutorials and academic support.</p>
      </div>

      <div>
        <h3>Explore</h3>
        <ul>
          <li><a href="#resources">Resources</a></li>
          <li><a href="#courses">Courses</a></li>
          <li><a href="#beginner">Beginner Courses</a></li>
          <li><a href="#media">Media Library</a></li>
          <li><a href="#announcements">Announcements</a></li>
        </ul>
      </div>

      <div>
        <h3>Support</h3>
        <ul>
          <li><a href="#">Accessibility statement</a></li>
          <li><a href="#">How to contribute</a></li>
          <li><a href="#">Report a broken link</a></li>
        </ul>
      </div>

      <div>
        <h3>Contact</h3>
        <ul>
          <li><a href="mailto:support@studysphere.edu.np">support@studysphere.edu.np</a></li>
          <li>Learning Commons, Block C</li>
          <li>Mon to Fri, 9am to 5pm</li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; 2025 StudySphere. Built for the Week 2 Workshop.</p>
      <a href="#top">Back to top</a>
    </div>
  </footer>

</body>
</html>