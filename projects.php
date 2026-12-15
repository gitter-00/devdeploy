<?php

$pageTitle = 'Projects';

require_once __DIR__ . '/includes/header.php';

$projects = [
    [
        'number' => '01',
        'name' => 'PHP Website Development',
        'description' => 'Building dynamic websites using PHP, HTML and CSS.',
        'technology' => 'PHP / HTML / CSS',
        'status' => 'In Progress'
    ],
    [
        'number' => '02',
        'name' => 'Git and GitHub',
        'description' => 'Managing source code using version control and remote repositories.',
        'technology' => 'Git / GitHub',
        'status' => 'Upcoming'
    ],
    [
        'number' => '03',
        'name' => 'Apache Deployment',
        'description' => 'Hosting PHP applications using Apache Virtual Hosts.',
        'technology' => 'Linux / Apache / PHP',
        'status' => 'Upcoming'
    ],
    [
        'number' => '04',
        'name' => 'Nginx Deployment',
        'description' => 'Configuring Nginx and PHP-FPM to serve web applications.',
        'technology' => 'Linux / Nginx / PHP-FPM',
        'status' => 'Upcoming'
    ],
    [
        'number' => '05',
        'name' => 'Cloud Deployment',
        'description' => 'Deploying applications to remote Linux servers.',
        'technology' => 'Ubuntu / SSH / Git',
        'status' => 'Upcoming'
    ],
    [
        'number' => '06',
        'name' => 'Automated Deployment',
        'description' => 'Exploring continuous integration and continuous deployment.',
        'technology' => 'GitHub Actions',
        'status' => 'Upcoming'
    ]
];

?>

<section class="page-banner">

    <div class="container">

        <span class="eyebrow">OUR LEARNING ROADMAP</span>

        <h1>Projects & Experiments</h1>

        <p>
            Practical exercises designed to develop real-world
            web development and deployment skills.
        </p>

    </div>

</section>


<section class="section">

    <div class="container">

        <div class="project-grid">

            <?php foreach ($projects as $project): ?>

                <article class="project-card">

                    <span class="project-number">
                        <?= e($project['number']) ?>
                    </span>

                    <span class="status">
                        <?= e($project['status']) ?>
                    </span>

                    <h3><?= e($project['name']) ?></h3>

                    <p><?= e($project['description']) ?></p>

                    <div class="technology">
                        <?= e($project['technology']) ?>
                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </div>

</section>


<?php require_once __DIR__ . '/includes/footer.php'; ?>
