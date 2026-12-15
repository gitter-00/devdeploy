<?php

$pageTitle = 'Home';

require_once __DIR__ . '/includes/header.php';

?>

<section class="hero">

    <div class="container hero-content">

        <div class="hero-text">

            <span class="eyebrow">
                LEARN. BUILD. DEPLOY.
            </span>

            <h1>
                From local development
                to the <span>live web.</span>
            </h1>

            <p>
                DevDeploy is a practical learning project exploring
                web development, version control, Linux servers,
                Apache, Nginx and modern deployment workflows.
            </p>

            <div class="hero-actions">

                <a href="<?= BASE_URL ?>/projects.php"
                   class="btn btn-primary">
                    Explore Projects
                </a>

                <a href="<?= BASE_URL ?>/about.php"
                   class="btn btn-outline">
                    Learn More
                </a>

            </div>

        </div>

        <div class="hero-visual">

            <div class="code-card">

                <div class="code-header">
                    <span></span>
                    <span></span>
                    <span></span>

                    <small>deployment.php</small>
                </div>

                <div class="code-content">

                    <p><span class="code-purple">const</span>
                        project = <span class="code-green">'DevDeploy'</span>;
                    </p>

                    <p><span class="code-purple">const</span>
                        server = <span class="code-green">'Linux'</span>;
                    </p>

                    <p><span class="code-purple">const</span>
                        webServer = <span class="code-green">'Nginx / Apache'</span>;
                    </p>

                    <br>

                    <p class="code-comment">// Deployment workflow</p>

                    <p>git add .</p>

                    <p>git commit -m <span class="code-green">'Initial commit'</span></p>

                    <p>git push origin main</p>

                    <br>

                    <p class="code-success">
                        Deployment journey started!
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<section class="section">

    <div class="container">

        <div class="section-heading">

            <span class="eyebrow">WHAT WE WILL EXPLORE</span>

            <h2>Technologies behind the web</h2>

            <p>
                Understand the tools used to build, manage
                and deploy modern web applications.
            </p>

        </div>

        <div class="feature-grid">

            <article class="feature-card">

                <div class="feature-icon">⌨</div>

                <h3>Web Development</h3>

                <p>
                    Build applications using PHP, HTML, CSS
                    and other web technologies.
                </p>

            </article>


            <article class="feature-card">

                <div class="feature-icon">⑂</div>

                <h3>Git & GitHub</h3>

                <p>
                    Track code changes, manage repositories
                    and collaborate through GitHub.
                </p>

            </article>


            <article class="feature-card">

                <div class="feature-icon">▣</div>

                <h3>Linux Servers</h3>

                <p>
                    Learn server administration, permissions,
                    services and networking.
                </p>

            </article>


            <article class="feature-card">

                <div class="feature-icon">↗</div>

                <h3>Deployment</h3>

                <p>
                    Configure Apache and Nginx to host
                    applications on real servers.
                </p>

            </article>

        </div>

    </div>

</section>


<section class="cta-section">

    <div class="container cta-content">

        <h2>Build it locally. Deploy it globally.</h2>

        <p>
            The best way to understand deployment is to do it yourself.
        </p>

        <a href="<?= BASE_URL ?>/projects.php"
           class="btn btn-light">
            View Learning Projects
        </a>

    </div>

</section>


<?php require_once __DIR__ . '/includes/footer.php'; ?>
