<?php
require_once '../config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$message = '';

// Handle logout
if (isset($_POST['logout'])) {
    session_destroy();
    session_start();
    $_SESSION['logout_success'] = 'You have been logged out successfully.';
    header('Location: ../index.php');
    exit;
}

// Handle booking cancellation
if (isset($_POST['cancel_booking'])) {
    $bookingId = intval($_POST['booking_id']);
    
    try {
        $pdo = get_db_connection();
        
        // Verify booking belongs to user
        $stmt = $pdo->prepare("SELECT id FROM bookings WHERE id = ? AND user_id = ?");
        $stmt->execute([$bookingId, $_SESSION['user_id']]);
        
        if ($stmt->fetch()) {
            // Update booking status
            $updateStmt = $pdo->prepare("UPDATE bookings SET booking_status = 'Cancelled', updated_at = NOW() WHERE id = ?");
            if ($updateStmt->execute([$bookingId])) {
                $message = 'Booking cancelled successfully.';
            } else {
                $message = 'Failed to cancel booking. Please try again.';
            }
        } else {
            $message = 'Booking not found.';
        }
    } catch (Exception $e) {
        $message = 'Database error. Please try again later.';
    }
}

// Get user data
$username = $_SESSION['username'];
$email = $_SESSION['email'];

// Get user bookings
$bookings = [];
try {
    $pdo = get_db_connection();
    
    // Get bookings with payment information
    $stmt = $pdo->prepare("
        SELECT 
            b.*,
            p.transaction_id,
            p.payment_method,
            p.payment_status,
            p.payment_date
        FROM bookings b
        LEFT JOIN payments p ON b.id = p.booking_id
        WHERE b.user_id = ?
        ORDER BY b.created_at DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $bookings = $stmt->fetchAll();
    
} catch (Exception $e) {
    // Handle error silently or show error message
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - TravelNest</title>
    <link rel="stylesheet" href="../styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .profile-container {
            max-width: 1200px;
            margin: 120px auto 2rem;
            padding: 0 1rem;
        }

        .profile-tabs {
            display: flex;
            background: white;
            border-radius: 8px 8px 0 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .profile-tab {
            flex: 1;
            padding: 1rem 2rem;
            background: #f8f9fa;
            border: none;
            cursor: pointer;
            font-weight: 500;
            color: #666;
            transition: all 0.3s;
        }

        .profile-tab.active {
            background: white;
            color: #007bff;
            border-bottom: 3px solid #007bff;
        }

        .profile-content {
            background: white;
            border-radius: 0 0 8px 8px;
            padding: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            min-height: 400px;
        }

        .tab-pane {
            display: none;
        }

        .tab-pane.active {
            display: block;
        }

        .profile-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .profile-info-item {
            display: flex;
            align-items: center;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .profile-info-item i {
            margin-right: 1rem;
            color: #007bff;
            font-size: 1.2rem;
        }

        .booking-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            overflow: hidden;
            transition: box-shadow 0.3s;
        }

        .booking-card:hover {
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .booking-header {
            padding: 1.5rem;
            background: #f8f9fa;
            border-bottom: 1px solid #ddd;
        }

        .booking-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .booking-status {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .status-confirmed {
            background: #d4edda;
            color: #155724;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .status-completed {
            background: #cce7ff;
            color: #004085;
        }

        .booking-details {
            padding: 1.5rem;
        }

        .booking-detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .booking-detail {
            display: flex;
            flex-direction: column;
        }

        .booking-detail-label {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 0.25rem;
        }

        .booking-detail-value {
            font-weight: 500;
            color: #333;
        }

        .booking-actions {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #eee;
        }

        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s;
            margin-right: 0.5rem;
        }

        .btn-cancel {
            background: #dc3545;
            color: white;
        }

        .btn-cancel:hover {
            background: #c82333;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #545b62;
        }

        .no-bookings {
            text-align: center;
            color: #666;
            padding: 3rem 1rem;
        }

        .no-bookings i {
            font-size: 3rem;
            color: #ccc;
            margin-bottom: 1rem;
        }

        .message {
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
        }

        .message-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        @media (max-width: 768px) {
            .profile-tabs {
                flex-direction: column;
            }

            .booking-detail-grid {
                grid-template-columns: 1fr;
            }

            .profile-info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="../index.php#home" class="nav-logo">
                <i class="fas fa-globe-americas"></i>
                <span>TravelNest</span>
            </a>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="../index.php#home" class="nav-link">Home</a>
                </li>
                <li class="nav-item">
                    <a href="../index.php#packages" class="nav-link">Packages</a>
                </li>
                <li class="nav-item">
                    <a href="../index.php#destinations" class="nav-link">Destinations</a>
                </li>
                <li class="nav-item">   
                    <a href="../index.php#services" class="nav-link">Services</a>
                </li>
                <li class="nav-item">
                    <a href="../index.php#contact" class="nav-link">Contact</a>
                </li>
                <li class="nav-item">
                    <a href="profile.php" class="nav-user-link"><?php echo htmlspecialchars($username); ?></a>
                </li>
            </ul>
            <div class="hamburger">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </div>
    </nav>

    <!-- Profile Content -->
    <div class="profile-container">
        <?php if ($message): ?>
            <div class="message message-success">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <div class="profile-tabs">
            <button class="profile-tab active" onclick="showTab('profile')">
                <i class="fas fa-user"></i> Profile Info
            </button>
            <button class="profile-tab" onclick="showTab('bookings')">
                <i class="fas fa-suitcase-rolling"></i> My Bookings
            </button>
            <button class="profile-tab" onclick="showTab('payments')">
                <i class="fas fa-credit-card"></i> Payment History
            </button>
        </div>

        <div class="profile-content">
            <!-- Profile Info Tab -->
            <div id="profile" class="tab-pane active">
                <h2><i class="fas fa-user-circle" style="color: #007bff; margin-right: 10px;"></i>My Profile</h2>
                <p style="color: #666; margin-bottom: 2rem;">Manage your account information and preferences</p>
                
                <div class="profile-info-grid">
                    <div class="profile-info-item">
                        <i class="fas fa-user"></i>
                        <div>
                            <div class="booking-detail-label">Username</div>
                            <div class="booking-detail-value"><?php echo htmlspecialchars($username); ?></div>
                        </div>
                    </div>
                    
                    <div class="profile-info-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <div class="booking-detail-label">Email Address</div>
                            <div class="booking-detail-value"><?php echo htmlspecialchars($email); ?></div>
                        </div>
                    </div>
                    
                    <div class="profile-info-item">
                        <i class="fas fa-calendar-alt"></i>
                        <div>
                            <div class="booking-detail-label">Member Since</div>
                            <div class="booking-detail-value">
                                <?php
                                try {
                                    $pdo = get_db_connection();
                                    $stmt = $pdo->prepare("SELECT created_at FROM users WHERE id = ?");
                                    $stmt->execute([$_SESSION['user_id']]);
                                    $user = $stmt->fetch();
                                    if ($user && $user['created_at']) {
                                        echo date('F j, Y', strtotime($user['created_at']));
                                    } else {
                                        echo 'Recently';
                                    }
                                } catch (Exception $e) {
                                    echo 'Recently';
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                    
                </div>
                
                <div class="booking-actions">
                    <form method="POST" action="" style="display: inline;">
                        <button type="submit" name="logout" class="btn btn-secondary" onclick="return confirm('Are you sure you want to logout?')">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>

            <!-- Bookings Tab -->
            <div id="bookings" class="tab-pane">
                <h2><i class="fas fa-suitcase-rolling" style="color: #007bff; margin-right: 10px;"></i>My Bookings</h2>
                <p style="color: #666; margin-bottom: 2rem;">View and manage your travel bookings</p>

                <?php if (empty($bookings)): ?>
                    <div class="no-bookings">
                        <i class="fas fa-suitcase"></i>
                        <h3>No Bookings Yet</h3>
                        <p>You haven't made any bookings yet. <a href="../index.php#packages">Browse our packages</a> to start your next adventure!</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($bookings as $booking): ?>
                        <div class="booking-card">
                            <div class="booking-header">
                                <div class="booking-title"><?php echo htmlspecialchars($booking['package_name']); ?></div>
                                <span class="booking-status status-<?php echo strtolower(str_replace(' ', '-', $booking['booking_status'])); ?>">
                                    <?php echo htmlspecialchars($booking['booking_status']); ?>
                                </span>
                            </div>
                            <div class="booking-details">
                                <div class="booking-detail-grid">
                                    <div class="booking-detail">
                                        <span class="booking-detail-label">Departure Date</span>
                                        <span class="booking-detail-value"><?php echo date('F j, Y', strtotime($booking['departure_date'])); ?></span>
                                    </div>
                                    <div class="booking-detail">
                                        <span class="booking-detail-label">Room Type</span>
                                        <span class="booking-detail-value"><?php echo htmlspecialchars($booking['room_type']); ?></span>
                                    </div>
                                    <div class="booking-detail">
                                        <span class="booking-detail-label">Guests</span>
                                        <span class="booking-detail-value"><?php echo $booking['adults']; ?> Adults, <?php echo $booking['children']; ?> Children</span>
                                    </div>
                                    <div class="booking-detail">
                                        <span class="booking-detail-label">Total Amount</span>
                                        <span class="booking-detail-value">RM <?php echo number_format($booking['total_price'], 2); ?></span>
                                    </div>
                                    <div class="booking-detail">
                                        <span class="booking-detail-label">Booking Date</span>
                                        <span class="booking-detail-value"><?php echo date('F j, Y', strtotime($booking['created_at'])); ?></span>
                                    </div>
                                    <?php if ($booking['special_requests']): ?>
                                    <div class="booking-detail">
                                        <span class="booking-detail-label">Special Requests</span>
                                        <span class="booking-detail-value"><?php echo htmlspecialchars($booking['special_requests']); ?></span>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                
                                <?php if ($booking['booking_status'] === 'Confirmed'): ?>
                                <div class="booking-actions">
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                        <button type="submit" name="cancel_booking" class="btn btn-cancel" onclick="return confirm('Are you sure you want to cancel this booking? This action cannot be undone.')">
                                            <i class="fas fa-times"></i> Cancel Booking
                                        </button>
                                    </form>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Payments Tab -->
            <div id="payments" class="tab-pane">
                <h2><i class="fas fa-credit-card" style="color: #007bff; margin-right: 10px;"></i>Payment History</h2>
                <p style="color: #666; margin-bottom: 2rem;">View your payment transactions and receipts</p>

                <?php 
                $paymentsExist = false;
                foreach ($bookings as $booking) {
                    if ($booking['transaction_id']) {
                        $paymentsExist = true;
                        break;
                    }
                }
                ?>

                <?php if (!$paymentsExist): ?>
                    <div class="no-bookings">
                        <i class="fas fa-credit-card"></i>
                        <h3>No Payments Yet</h3>
                        <p>You haven't made any payments yet.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($bookings as $booking): ?>
                        <?php if ($booking['transaction_id']): ?>
                        <div class="booking-card">
                            <div class="booking-header">
                                <div class="booking-title">Payment for <?php echo htmlspecialchars($booking['package_name']); ?></div>
                                <span class="booking-status status-<?php echo strtolower($booking['payment_status']); ?>">
                                    <?php echo htmlspecialchars($booking['payment_status']); ?>
                                </span>
                            </div>
                            <div class="booking-details">
                                <div class="booking-detail-grid">
                                    <div class="booking-detail">
                                        <span class="booking-detail-label">Transaction ID</span>
                                        <span class="booking-detail-value"><?php echo htmlspecialchars($booking['transaction_id']); ?></span>
                                    </div>
                                    <div class="booking-detail">
                                        <span class="booking-detail-label">Payment Method</span>
                                        <span class="booking-detail-value"><?php echo strtoupper($booking['payment_method']); ?></span>
                                    </div>
                                    <div class="booking-detail">
                                        <span class="booking-detail-label">Amount</span>
                                        <span class="booking-detail-value">RM <?php echo number_format($booking['total_price'], 2); ?></span>
                                    </div>
                                    <div class="booking-detail">
                                        <span class="booking-detail-label">Payment Date</span>
                                        <span class="booking-detail-value"><?php echo date('F j, Y g:i A', strtotime($booking['payment_date'])); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            // Hide all tab panes
            document.querySelectorAll('.tab-pane').forEach(pane => {
                pane.classList.remove('active');
            });
            
            // Remove active class from all tabs
            document.querySelectorAll('.profile-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Show selected tab pane
            document.getElementById(tabName).classList.add('active');
            
            // Add active class to clicked tab
            event.target.classList.add('active');
        }

        // Mobile hamburger menu functionality
        const hamburger = document.querySelector('.hamburger');
        const navMenu = document.querySelector('.nav-menu');

        hamburger.addEventListener('click', () => {
            navMenu.classList.toggle('active');
        });

        document.querySelectorAll('.nav-link').forEach(n => n.addEventListener('click', () => {
            navMenu.classList.remove('active');
        }));
    </script>
</body>
</html>