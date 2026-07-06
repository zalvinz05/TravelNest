<?php
require_once __DIR__ . '/../config.php';     // absolute path from /Home/
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $pdo = get_db_connection();              // uses your config.php

    // Pull fields
    $uid     = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($subject === '' || $message === '') {
      throw new Exception('Missing fields');
    }

    // Keep it tidy
    if (function_exists('mb_substr')) $subject = mb_substr($subject, 0, 150);
    else                              $subject = substr($subject, 0, 150);

    // Insert
    $sql = "INSERT INTO feedback (user_id, name, email, subject, message)
            VALUES (:uid, :name, :email, :subject, :message)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
      ':uid'     => $uid ?: null,
      ':name'    => $name ?: null,
      ':email'   => $email ?: null,
      ':subject' => $subject,
      ':message' => $message,
    ]);

    // Redirect to home with success banner
    header('Location: /Assignment/index.php?feedback=sent');
    exit;

  } catch (Throwable $e) {
    // Uncomment to debug: error_log('[feedback] '.$e->getMessage());
    header('Location: /Assignment/index.php?feedback=failed');
    exit;
  }
}
?>
<!-- Contact Section -->
<section id="contact" class="contact">
  <div class="container">
    <div class="section-header">
      <h2>Feedback</h2>
      <p>Provide your feedback to improve our service!</p>
    </div>

    <div class="contact-content">
      <form class="contact-form" method="POST" action="/Assignment/Home/contact.php">
        <div class="form-group">
          <input type="text" id="fb-name" name="name" placeholder="Your Name">
        </div>
        <div class="form-group">
          <input type="email" id="fb-email" name="email" placeholder="Your Email">
        </div>
        <div class="form-group">
          <input type="text" id="fb-subject" name="subject" placeholder="Subject" required pattern=".*">
        </div>
        <div class="form-group">
          <textarea id="fb-message" name="message" placeholder="Your Message" rows="5" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Send Message</button>
      </form>

            <div class="contact-promo">
                <div class="promo-text">
                    <h3>Go further with the TravelNest</h3>
                    <p>For any inquiries, please contact our customer service for further assistance.</p>
                    <p><strong>Scan the QR code</strong> to connect to our Whatsapp Chat.</p>
                </div>
                <div class="qr-box">
                    <img
                        src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=https%3A%2F%2Fwa.me%2F6012-3456789%2F%3Ftext%3DTravelNest"
                        alt="Whatsapp Chat">
                </div>
            </div>
        </div>
    </div>
</section>
