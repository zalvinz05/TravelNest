<?php
// Include session start if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TravelNest - Embark in Comfort.</title>
    <link rel="stylesheet" href="styles/styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<!-- Success message for login/logout -->
<?php if (isset($_SESSION['login_success'])): ?>
    <div class="message message-success" style="position: fixed; top: 80px; left: 50%; transform: translateX(-50%); z-index: 2000; max-width: 500px;">
        <?php echo htmlspecialchars($_SESSION['login_success']); unset($_SESSION['login_success']); ?>
    </div>
    <script>
        // Auto-hide success message after 4 seconds
        setTimeout(function() {
            const successMsg = document.querySelector('.message-success');
            if (successMsg) {
                successMsg.style.opacity = '0';
                successMsg.style.transform = 'translate(-50%, -20px)';
                setTimeout(() => successMsg.remove(), 300);
            }
        }, 4000);
    </script>
<?php endif; ?>

<?php if (isset($_SESSION['logout_success'])): ?>
    <div class="message message-success" style="position: fixed; top: 80px; left: 50%; transform: translateX(-50%); z-index: 2000; max-width: 500px;">
        <?php echo htmlspecialchars($_SESSION['logout_success']); unset($_SESSION['logout_success']); ?>
    </div>
    <script>
        // Auto-hide logout success message after 4 seconds
        setTimeout(function() {
            const successMsg = document.querySelector('.message-success');
            if (successMsg) {
                successMsg.style.opacity = '0';
                successMsg.style.transform = 'translate(-50%, -20px)';
                setTimeout(() => successMsg.remove(), 300);
            }
        }, 4000);
    </script>
<?php endif; ?>

<!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="/Assignment/index.php#home" class="nav-logo">
                <i class="fas fa-globe-americas"></i>
                <span>TravelNest</span>
            </a>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="/Assignment/index.php#home" class="nav-link">Home</a>
                </li>
                <li class="nav-item">
                    <a href="/Assignment/index.php#packages" class="nav-link">Packages</a>
                </li>
                <li class="nav-item">
                    <a href="/Assignment/index.php#destinations" class="nav-link">Destinations</a>
                </li>
                <li class="nav-item">   
                    <a href="/Assignment/index.php#services" class="nav-link">Services</a>
                </li>
                <li class="nav-item">
                    <a href="/Assignment/index.php#contact" class="nav-link">Contact</a>
                </li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- Show username if logged in -->
                    <li class="nav-item">
                        <a href="/Assignment/Home/profile.php" class="nav-user-link"><?php echo htmlspecialchars($_SESSION['username']); ?></a>
                    </li>
                <?php else: ?>
                    <!-- Show Login/Register if not logged in -->
                    <li class="nav-item">
                        <a href="/Assignment/Home/login.php" class="nav-link">Login/Register</a>
                    </li>
                <?php endif; ?>
            </ul>
            <div class="hamburger">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </div>
    </nav>

