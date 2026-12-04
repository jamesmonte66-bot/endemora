
<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*
|--------------------------------------------------------------------------
| PAGE SETTINGS
|--------------------------------------------------------------------------
*/

$page_title = 'Contact Us';
$asset_prefix = '';

/*
|--------------------------------------------------------------------------
| CSRF TOKEN
|--------------------------------------------------------------------------
*/

if (empty($_SESSION['contact_csrf'])) {
    $_SESSION['contact_csrf'] = bin2hex(random_bytes(32));
}

/*
|--------------------------------------------------------------------------
| FORM VARIABLES
|--------------------------------------------------------------------------
*/

$success = '';
$error = '';

$name = '';
$email = '';
$subject = '';
$message = '';

/*
|--------------------------------------------------------------------------
| HANDLE FORM SUBMISSION
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['contact_csrf'], $token)
    ) {
        $error = 'Invalid request. Please refresh the page and try again.';

    } elseif (
        $name === '' ||
        $email === '' ||
        $subject === '' ||
        $message === ''
    ) {
        $error = 'Please complete all fields.';

    } elseif (
        strlen($name) > 100 ||
        strlen($email) > 150 ||
        strlen($subject) > 200
    ) {
        $error = 'One or more fields exceed the allowed length.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';

    } elseif (strlen($message) > 5000) {
        $error = 'Your message must not exceed 5,000 characters.';

    } else {

        $allowed_subjects = [
            'General Inquiry',
            'Species Information Correction',
            'Website Feedback',
            'Suggestion',
            'Other'
        ];

        if (!in_array($subject, $allowed_subjects, true)) {
            $error = 'Please select a valid subject.';

        } else {

            try {

                $stmt = $pdo->prepare("
                    INSERT INTO contact_messages
                    (name, email, subject, message)
                    VALUES (?, ?, ?, ?)
                ");

                $stmt->execute([
                    $name,
                    $email,
                    $subject,
                    $message
                ]);

                $success = 'Your message has been sent successfully. Thank you for contacting ENDEMORA!';

                $name = '';
                $email = '';
                $subject = '';
                $message = '';

                // Generate a new CSRF token after successful submission.
                $_SESSION['contact_csrf'] = bin2hex(random_bytes(32));

            } catch (PDOException $e) {

                $error = 'Unable to send your message right now. Please try again later.';

            }
        }
    }
}

/*
|--------------------------------------------------------------------------
| INCLUDE HEADER ONCE
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/includes/header.php';
?>

<style>
.contact-hero {
    min-height: 340px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 65px 20px;
    color: #fff;
    background:
        linear-gradient(rgba(12, 35, 24, .78), rgba(12, 35, 24, .78)),
        url('https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=1800&q=85')
        center / cover no-repeat;
}

.contact-hero h1 {
    font-family: Georgia, serif;
    font-size: clamp(38px, 6vw, 58px);
    margin-bottom: 14px;
}

.contact-hero p {
    max-width: 650px;
    font-size: 16px;
    line-height: 1.8;
    margin: auto;
}

.contact-container {
    max-width: 1150px;
    margin: auto;
    padding: 70px 25px;
}

.contact-grid {
    display: grid;
    grid-template-columns: .85fr 1.4fr;
    gap: 35px;
    align-items: start;
}

.contact-info h2,
.contact-form h2 {
    color: #244c36;
    font-family: Georgia, serif;
    font-size: 29px;
    margin-bottom: 15px;
}

.contact-info > p {
    color: #68736a;
    line-height: 1.8;
    margin-bottom: 28px;
}

.contact-info-card {
    display: flex;
    gap: 15px;
    align-items: flex-start;
    margin-bottom: 20px;
    padding: 18px;
    background: #f0f5ef;
    border-radius: 13px;
}

.contact-info-card .icon {
    font-size: 25px;
}

.contact-info-card h3 {
    color: #244c36;
    font-size: 16px;
    margin-bottom: 5px;
}

.contact-info-card p {
    color: #68736a;
    font-size: 14px;
    line-height: 1.6;
    margin: 0;
}

.contact-form {
    background: #fff;
    border: 1px solid #e5eae5;
    padding: 35px;
    border-radius: 18px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, .06);
}

.contact-form > p {
    color: #68736a;
    margin-bottom: 25px;
}

.contact-form label {
    display: block;
    color: #344c3b;
    font-weight: 600;
    font-size: 14px;
    margin-bottom: 8px;
}

.contact-form input,
.contact-form textarea,
.contact-form select {
    width: 100%;
    padding: 13px 15px;
    border: 1px solid #dce4dc;
    border-radius: 9px;
    font-size: 14px;
    margin-bottom: 20px;
    background: #fff;
    outline: none;
    box-sizing: border-box;
    font-family: inherit;
}

.contact-form input:focus,
.contact-form textarea:focus,
.contact-form select:focus {
    border-color: #477c54;
    box-shadow: 0 0 0 3px rgba(71, 124, 84, .10);
}

.contact-form textarea {
    min-height: 150px;
    resize: vertical;
}

.contact-submit {
    background: #28563b;
    color: white;
    border: none;
    padding: 14px 25px;
    border-radius: 9px;
    font-weight: 600;
    cursor: pointer;
    transition: .3s;
}

.contact-submit:hover {
    background: #193d29;
    transform: translateY(-2px);
}

.contact-alert {
    padding: 15px 18px;
    border-radius: 9px;
    margin-bottom: 22px;
    line-height: 1.5;
}

.contact-success {
    background: #e9f7ed;
    color: #23633a;
    border: 1px solid #bce2c6;
}

.contact-error {
    background: #fff0ef;
    color: #a32d2d;
    border: 1px solid #f0c2bf;
}

@media (max-width: 750px) {
    .contact-grid {
        grid-template-columns: 1fr;
    }

    .contact-container {
        padding: 45px 18px;
    }

    .contact-form {
        padding: 24px;
    }
}
</style>

<section class="contact-hero">
    <div>
        <h1>Contact Us</h1>
        <p>
            Have a question, suggestion, or correction?
            We would love to hear from you. Help us improve
            ENDEMORA and promote Philippine mammal biodiversity.
        </p>
    </div>
</section>

<main class="contact-container">

    <div class="contact-grid">

        <section class="contact-info">

            <h2>Get in Touch</h2>

            <p>
                Your feedback helps us improve the information
                and experience provided by ENDEMORA. Send us
                your questions or report information that may
                need correction.
            </p>

            <div class="contact-info-card">
                <div class="icon">🐾</div>
                <div>
                    <h3>Species Information</h3>
                    <p>
                        Report incorrect species names,
                        descriptions, or other information.
                    </p>
                </div>
            </div>

            <div class="contact-info-card">
                <div class="icon">🌿</div>
                <div>
                    <h3>Suggestions</h3>
                    <p>
                        Share ideas that can help improve
                        the ENDEMORA platform.
                    </p>
                </div>
            </div>

            <div class="contact-info-card">
                <div class="icon">✉️</div>
                <div>
                    <h3>Questions and Feedback</h3>
                    <p>
                        Send us your questions, comments,
                        and general feedback.
                    </p>
                </div>
            </div>

        </section>

        <section class="contact-form">

            <h2>Send Us a Message</h2>

            <p>Fill out the form below to contact ENDEMORA.</p>

            <?php if ($success): ?>
                <div class="contact-alert contact-success">
                    <?= e($success) ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="contact-alert contact-error">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="contact.php">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e($_SESSION['contact_csrf']) ?>"
                >

                <label for="name">Full Name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    maxlength="100"
                    placeholder="Enter your full name"
                    value="<?= e($name) ?>"
                    required
                >

                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    maxlength="150"
                    placeholder="Enter your email address"
                    value="<?= e($email) ?>"
                    required
                >

                <label for="subject">Subject</label>

                <select id="subject" name="subject" required>
                    <option value="">Select a subject</option>

                    <?php
                    $subjects = [
                        'General Inquiry',
                        'Species Information Correction',
                        'Website Feedback',
                        'Suggestion',
                        'Other'
                    ];

                    foreach ($subjects as $option):
                    ?>
                        <option
                            value="<?= e($option) ?>"
                            <?= $subject === $option ? 'selected' : '' ?>
                        >
                            <?= e($option) ?>
                        </option>
                    <?php endforeach; ?>

                </select>

                <label for="message">Your Message</label>

                <textarea
                    id="message"
                    name="message"
                    maxlength="5000"
                    placeholder="Write your message here..."
                    required
                ><?= e($message) ?></textarea>

                <button type="submit" class="contact-submit">
                    Send Message →
                </button>

            </form>

        </section>

    </div>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
