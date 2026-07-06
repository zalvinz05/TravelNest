<?php
require_once '../config.php';

$error = '';
$success = '';

// Flash messages
if (isset($_SESSION['registration_success'])) {
    $success = $_SESSION['registration_success'];
    unset($_SESSION['registration_success']);
}
if (isset($_SESSION['logout_success'])) {
    $success = $_SESSION['logout_success'];
    unset($_SESSION['logout_success']);
}

// Already logged in? Go home.
if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

// Capture intended redirect (but do NOT redirect yet)
$redirect_url = $_GET['redirect'] ?? ($_SESSION['redirect_after_login'] ?? '../index.php');

/**
 * Keep redirects local and safe.
 * - Disallow full http(s) URLs (prevents open redirect).
 * - Allow absolute paths (/Assignment/..., /index.php) or safe relatives like ../index.php
 */
function safe_redirect_target(string $url): string {
    $url = trim($url);
    if ($url === '') return '../index.php';
    if (preg_match('~^https?://~i', $url)) return '../index.php'; // block external
    // prefer absolute-path or "../index.php"
    return $url;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Please enter both email and password.';
    } else {
        try {
            $pdo = get_db_connection();
            $stmt = $pdo->prepare("SELECT id, username, email, password FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                // Success: set session
                $_SESSION['user_id']  = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email']    = $user['email'];
                $_SESSION['login_success'] = 'Welcome back! You have been logged in successfully.';

                // Final redirect (safe)
                $target = safe_redirect_target($redirect_url);
                header('Location: ' . $target);
                exit;
            } else {
                $error = 'Invalid email or password. Please try again.';
            }
        } catch (Exception $e) {
            $error = 'Database error. Please try again later.';
            if (defined('DEBUG_MODE') && DEBUG_MODE) {
                $error .= ' Debug: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TravelNest</title>
    <link rel="stylesheet" href="../styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<?php include '../Include/header.php'; ?>

<div class="auth-container">
    <div class="auth-card">
        <h2>Welcome Back</h2>

        <?php if ($success): ?>
            <div class="message message-success">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="message message-error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form class="auth-form" method="POST" action="">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary">Login</button>
        </form>

        <div class="auth-links">
            <p>Don't have an account? <a href="register.php">Create one here</a></p>
        </div>
    </div>
</div>

<script>
const hamburger = document.querySelector('.hamburger');
const navMenu = document.querySelector('.nav-menu');
if (hamburger && navMenu) {
  hamburger.addEventListener('click', () => navMenu.classList.toggle('active'));
  document.querySelectorAll('.nav-link').forEach(n =>
    n.addEventListener('click', () => navMenu.classList.remove('active')));
}
</script>
</body>
</html>
