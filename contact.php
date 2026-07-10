<?php
session_start();
require_once 'config/db.php';
require_once 'includes/functions.php';

$pageTitle = 'Contact Us';
$success   = false;
$errors    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name))    $errors[] = 'Name is required.';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';
    if (empty($subject)) $errors[] = 'Subject is required.';
    if (empty($message)) $errors[] = 'Message is required.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO contacts (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $subject, $message]);
        $success = true;
    }
}

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-4 mb-4">
            <h5 class="section-heading">Get In Touch</h5>
            <p style="font-size:14px;color:#666;line-height:1.8">
                Have a news tip? Want to advertise? Or just have a question? We would love to hear from you.
            </p>

            <div class="contact-info-item">
                <div class="icon"><i class="bi bi-geo-alt-fill"></i></div>
                <div>
                    <strong style="font-size:14px">Address</strong>
                    <p style="font-size:13px;color:#666;margin:0">123 Media Street, Press Row<br>Colombo 03, Sri Lanka</p>
                </div>
            </div>

            <div class="contact-info-item">
                <div class="icon"><i class="bi bi-envelope-fill"></i></div>
                <div>
                    <strong style="font-size:14px">Email</strong>
                    <p style="font-size:13px;color:#666;margin:0">editorial@newsportal.com<br>ads@newsportal.com</p>
                </div>
            </div>

            <div class="contact-info-item">
                <div class="icon"><i class="bi bi-telephone-fill"></i></div>
                <div>
                    <strong style="font-size:14px">Phone</strong>
                    <p style="font-size:13px;color:#666;margin:0">+94 11 234 5678<br>Mon–Fri, 9am–6pm</p>
                </div>
            </div>

            <div class="contact-info-item">
                <div class="icon"><i class="bi bi-clock-fill"></i></div>
                <div>
                    <strong style="font-size:14px">Working Hours</strong>
                    <p style="font-size:13px;color:#666;margin:0">Monday – Friday: 9am – 6pm<br>Weekend: Closed</p>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header" style="background:var(--primary);color:#fff;font-weight:600">
                    Send Us a Message
                </div>
                <div class="card-body p-4">
                    <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        Thank you for reaching out! We will get back to you within 24 hours.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <ul class="mb-0">
                            <?php foreach ($errors as $err): ?>
                            <li><?= sanitize($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label form-label-sm fw-semibold">Full Name *</label>
                                <input type="text" name="name" class="form-control form-control-sm"
                                    value="<?= isset($_POST['name']) ? sanitize($_POST['name']) : '' ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label form-label-sm fw-semibold">Email Address *</label>
                                <input type="email" name="email" class="form-control form-control-sm"
                                    value="<?= isset($_POST['email']) ? sanitize($_POST['email']) : '' ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label form-label-sm fw-semibold">Subject *</label>
                                <input type="text" name="subject" class="form-control form-control-sm"
                                    value="<?= isset($_POST['subject']) ? sanitize($_POST['subject']) : '' ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label form-label-sm fw-semibold">Message *</label>
                                <textarea name="message" class="form-control form-control-sm" rows="6" required><?= isset($_POST['message']) ? sanitize($_POST['message']) : '' ?></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-send-fill me-1"></i> Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
