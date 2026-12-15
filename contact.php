<?php

$pageTitle = 'Contact';

require_once __DIR__ . '/includes/header.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $content = trim($_POST['message'] ?? '');

    if (
        $name === '' ||
        $email === '' ||
        $subject === '' ||
        $content === ''
    ) {

        $message = 'Please complete all fields.';
        $messageType = 'error';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = 'Please enter a valid email address.';
        $messageType = 'error';

    } else {

        $message = 'Thank you! Your form has been validated successfully. Email delivery will be added in a later lesson.';
        $messageType = 'success';

    }
}

?>

<section class="page-banner">

    <div class="container">

        <span class="eyebrow">GET IN TOUCH</span>

        <h1>Contact Us</h1>

        <p>
            Have a question about web development or deployment?
            Send us a message.
        </p>

    </div>

</section>


<section class="section">

    <div class="container contact-container">

        <div class="contact-info">

            <h2>Let's connect.</h2>

            <p>
                This contact form is currently a demonstration
                of PHP form processing and validation.
            </p>

            <div class="contact-detail">
                <strong>Project:</strong>
                DevDeploy
            </div>

            <div class="contact-detail">
                <strong>Focus:</strong>
                Web Development & Deployment
            </div>

        </div>


        <div class="contact-form-wrapper">

            <h2>Send a message</h2>

            <?php if ($message !== ''): ?>

                <div class="alert <?= e($messageType) ?>">
                    <?= e($message) ?>
                </div>

            <?php endif; ?>


            <form method="POST" action="">

                <div class="form-group">

                    <label for="name">Full Name</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        maxlength="100"
                        value="<?= e($_POST['name'] ?? '') ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        maxlength="150"
                        value="<?= e($_POST['email'] ?? '') ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="subject">Subject</label>

                    <input
                        type="text"
                        id="subject"
                        name="subject"
                        maxlength="150"
                        value="<?= e($_POST['subject'] ?? '') ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="message">Message</label>

                    <textarea
                        id="message"
                        name="message"
                        rows="5"
                        maxlength="3000"
                        required
                    ><?= e($_POST['message'] ?? '') ?></textarea>

                </div>


                <button type="submit" class="btn btn-primary">
                    Submit Message
                </button>

            </form>

        </div>

    </div>

</section>


<?php require_once __DIR__ . '/includes/footer.php'; ?>
