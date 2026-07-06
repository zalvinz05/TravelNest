<?php
require_once '../config.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['user_id'])) {
  header('Location: Home\login.php');  // adjust path if your login page differs
  exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    try {
        $pdo = get_db_connection();

        $userId        = (int) $_SESSION['user_id'];
        $flightName    = $_POST['flight_name'] ?? 'Flight';
        $origin        = $_POST['origin'] ?? null;
        $destination   = $_POST['destination'] ?? null;
        $departDate    = !empty($_POST['depart_date']) ? $_POST['depart_date'] : null;
        $returnDate    = !empty($_POST['return_date']) ? $_POST['return_date'] : null;
        $totalPrice    = isset($_POST['total_price']) ? (float) $_POST['total_price'] : 0.00;
        $paymentMethod = $_POST['payment_method'] ?? null;
        $specialReq    = !empty($_POST['special_requests']) ? $_POST['special_requests'] : null;

        // basic clamps/sanitization
        $flightName    = substr(trim($flightName), 0, 120);
        $origin        = $origin ? substr(trim($origin), 0, 80) : null;
        $destination   = $destination ? substr(trim($destination), 0, 80) : null;
        $totalPrice    = max(0, $totalPrice);

        $stmt = $pdo->prepare("
            INSERT INTO flight_payments
              (user_id, flight_name, origin, destination, depart_date, return_date,
               total_price, payment_method, payment_status, special_requests)
            VALUES
              (:user_id, :flight_name, :origin, :destination, :depart_date, :return_date,
               :total_price, :payment_method, 'completed', :special_requests)
        ");
        $stmt->execute([
            ':user_id'         => $userId,
            ':flight_name'     => $flightName,
            ':origin'          => $origin,
            ':destination'     => $destination,
            ':depart_date'     => $departDate,
            ':return_date'     => $returnDate,
            ':total_price'     => $totalPrice,
            ':payment_method'  => $paymentMethod,
            ':special_requests'=> $specialReq
        ]);

        header("Location: ../index.php?payment=success");
        exit;
    } catch (Throwable $e) {
        // error_log('[flight-payment] '.$e->getMessage());
        header("Location: ../index.php?payment=failed");
        exit;
    }
}
?>

<?php
// flight-payment.php

// --- Get flight details from query string ---
$airline = $_GET['airline'] ?? '';
$from    = $_GET['from'] ?? '';
$to      = $_GET['to'] ?? '';
$depart  = $_GET['depart'] ?? '';
$arrive  = $_GET['arrive'] ?? '';
$price   = $_GET['price'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment | TravelNest</title>
    <link rel="stylesheet" href="../styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Payment page specific styles */
        body {
            background: #f8f9fa;
        }

        .payment-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .payment-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-top: 2rem;
        }

        .booking-summary {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            height: fit-content;
        }

        .payment-form {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: #333;
        }

        .booking-detail {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid #eee;
        }

        .booking-detail:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 500;
            color: #555;
        }

        .detail-value {
            font-weight: 600;
            color: #333;
        }

        .total-amount {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
        }

        .total-amount .detail-value {
            font-size: 1.25rem;
            color: #007bff;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #333;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 2px rgba(0,123,255,0.25);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .payment-methods {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 1rem;
            margin: 1rem 0;
        }

        .payment-method {
            border: 2px solid #ddd;
            border-radius: 8px;
            padding: 1rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .payment-method:hover {
            border-color: #007bff;
        }

        .payment-method.selected {
            border-color: #007bff;
            background: #f8f9ff;
        }

        .payment-method img {
            width: 40px;
            height: 40px;
            margin-bottom: 0.5rem;
        }

        .payment-method span {
            display: block;
            font-size: 12px;
            font-weight: 500;
            color: #333;
        }

        .terms-checkbox {
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
            margin: 1.5rem 0;
        }

        .terms-checkbox input[type="checkbox"] {
            width: auto;
            margin-top: 0.25rem;
        }

        .terms-checkbox label {
            font-size: 14px;
            color: #555;
            cursor: pointer;
        }

        .terms-checkbox a {
            color: #007bff;
            text-decoration: none;
        }

        .terms-checkbox a:hover {
            text-decoration: underline;
        }

        .btn-pay {
            width: 100%;
            background: linear-gradient(45deg, #007bff, #0056b3);
            color: white;
            border: none;
            padding: 1rem 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-pay:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,123,255,0.3);
        }

        .btn-pay:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .back-to-package {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #007bff;
            text-decoration: none;
            font-weight: 500;
            margin-bottom: 1rem;
        }

        .back-to-package:hover {
            text-decoration: underline;
        }

        /* Success Modal */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 10000;
        }

        .modal {
            background: white;
            padding: 3rem;
            border-radius: 12px;
            text-align: center;
            max-width: 500px;
            width: 90%;
            animation: modalAppear 0.3s ease;
        }

        @keyframes modalAppear {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal .success-icon {
            font-size: 4rem;
            color: #28a745;
            margin-bottom: 1rem;
        }

        .modal h2 {
            color: #333;
            margin-bottom: 1rem;
        }

        .modal p {
            color: #666;
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .modal .btn {
            background: #007bff;
            color: white;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 6px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .price-breakdown {
            margin: 1rem 0;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .price-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
            color: #666;
        }

        .price-item:last-child {
            margin-bottom: 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .payment-wrapper {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .payment-methods {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <?php include '../Include/header.php'; ?>

    <div class="payment-container">
        <a href="javascript:history.back()" class="back-to-package" style="margin-top:100px;">
            <i class="fas fa-arrow-left"></i> Back to Package
        </a>

        <h1 style="text-align: center; color: #333; margin-bottom: 2rem;">Complete Your Booking</h1>

        <div class="payment-wrapper">
            <!-- Booking Summary -->
            <div class="booking-summary">
                <h2 class="section-title">Booking Summary</h2>
                <div id="booking-details">
                    <div class="booking-detail">
                        <span class="detail-label">Airline:</span>
                        <span class="detail-value" id="airline-name"><?=  strtoupper(htmlspecialchars($airline)) ?></span>
                    </div>
                    <div class="booking-detail">
                        <span class="detail-label">From:</span>
                        <span class="detail-value" id="f-from"><?=  strtoupper(htmlspecialchars($from)) ?></span>
                    </div>
                    <div class="booking-detail">
                        <span class="detail-label">To:</span>
                        <span class="detail-value" id="f-to"><?=  strtoupper(htmlspecialchars($to)) ?></span>
                    </div>
                    <div class="booking-detail">
                        <span class="detail-label">Departure Time:</span>
                        <span class="detail-value" id="f-departure"><?= strtoupper(htmlspecialchars($depart)) ?></span>
                    </div>
                    <div class="booking-detail">
                        <span class="detail-label">Arrive Time:</span>
                        <span class="detail-value" id="f-arrive"><?= strtoupper(htmlspecialchars($arrive)) ?></span>
                    </div>

                </div>

                
                <div class="total-amount">
                    <div class="booking-detail">
                        <span class="detail-label">Total Amount:</span>
                        <span class="detail-value" id="f-total-price"><?= strtoupper(htmlspecialchars($price)) ?></span>
                    </div>
                </div>
            </div>

            <!-- Payment Form -->
            <div class="payment-form">
                <h2 class="section-title">Payment Details</h2>
                
                <form id="payment-form" method="POST" action="flight-payment.php">
                    <div class="form-group">
                        <label>Select Payment Method</label>
                        <div class="payment-methods">
                            <div class="payment-method" data-method="tng">
                                <i class="fas fa-mobile-alt" style="font-size: 40px; color: #00b4d8; margin-bottom: 0.5rem;"></i>
                                <span>Touch 'n Go</span>
                            </div>
                            <div class="payment-method" data-method="visa">
                                <i class="fab fa-cc-visa" style="font-size: 40px; color: #1a1f71; margin-bottom: 0.5rem;"></i>
                                <span>Visa</span>
                            </div>
                            <div class="payment-method" data-method="mastercard">
                                <i class="fab fa-cc-mastercard" style="font-size: 40px; color: #eb001b; margin-bottom: 0.5rem;"></i>
                                <span>Mastercard</span>
                            </div>
                            <div class="payment-method" data-method="amex">
                                <i class="fab fa-cc-amex" style="font-size: 40px; color: #006fcf; margin-bottom: 0.5rem;"></i>
                                <span>Amex</span>
                            </div>
                        </div>
                        <input type="hidden" name="flight_name"    id="flight_name">
                        <input type="hidden" name="origin"         id="origin">
                        <input type="hidden" name="destination"    id="destination">
                        <input type="hidden" name="depart_date"    id="depart_date">
                        <input type="hidden" name="return_date"    id="return_date">   <!-- optional -->
                        <input type="hidden" name="total_price"    id="total_price">
                        <input type="hidden" name="payment_method" id="payment_method">
                        <input type="hidden" name="special_requests" id="special_requests"> <!-- optional -->
                    </div>

                    <!-- Card Details (hidden by default) -->
                    <div id="card-details" style="display: none;">
                        <div class="form-group">
                            <label>Cardholder Name</label>
                            <input type="text" id="cardholder-name" placeholder="Full name as shown on card">
                        </div>
                        <div class="form-group">
                            <label>Card Number</label>
                            <input type="text" id="card-number" placeholder="1234 5678 9012 3456" maxlength="19">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Expiry Date</label>
                                <input type="text" id="expiry-date" placeholder="MM/YY" maxlength="5">
                            </div>
                            <div class="form-group">
                                <label>CVV</label>
                                <input type="text" id="cvv" placeholder="123" maxlength="4">
                            </div>
                        </div>
                    </div>

                    <!-- TnG Details (hidden by default) -->
                    <div id="tng-details" style="display: none;">
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="text" id="tng-phone" placeholder="+60 12-345 6789">
                        </div>
                    </div>

                    <!-- Billing Information -->
                    <h3 style="margin: 2rem 0 1rem 0; color: #333;">Billing Information</h3>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" id="email" placeholder="your@email.com" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>First Name</label>
                            <input type="text" id="first-name" placeholder="John" required>
                        </div>
                        <div class="form-group">
                            <label>Last Name</label>
                            <input type="text" id="last-name" placeholder="Doe" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text" id="phone" placeholder="+60 12-345 6789" required>
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" id="address" placeholder="123 Main Street" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>City</label>
                            <input type="text" id="city" placeholder="Kuala Lumpur" required>
                        </div>
                        <div class="form-group">
                            <label>Postal Code</label>
                            <input type="text" id="postal-code" placeholder="50000" required>
                        </div>
                    </div>

                    <div class="terms-checkbox">
                        <input type="checkbox" id="terms" required>
                        <label for="terms">
                            I agree to the <a href="#" target="_blank">Terms and Conditions</a> and 
                            <a href="#" target="_blank">Privacy Policy</a>
                        </label>
                    </div>

                    <button type="submit" class="btn-pay" id="pay-button" disabled>
                        <i class="fas fa-credit-card"></i> Complete Payment
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="modal-overlay" id="success-modal">
        <div class="modal">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2>Payment Successful!</h2>
            <p>Thank you for your booking. Your payment has been processed successfully. You will receive a confirmation email shortly with your booking details and travel information.</p>
            <a href="../index.php" class="btn">Return to Home</a>
        </div>
    </div>

    <script>

        // Helper function to get room type name
        function getRoomTypeName(roomType) {
            const roomTypeMap = {
                'room-0': 'Inside Cabin',
                'room-1': 'Balcony Cabin',
                'room-2': 'Luxury Suite'
            };
            return roomTypeMap[roomType] || 'Standard Room';
        }

        // Payment method selection
        document.querySelectorAll('.payment-method').forEach(method => {
            method.addEventListener('click', () => {
                // Remove selected class from all methods
                document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('selected'));
                
                // Add selected class to clicked method
                method.classList.add('selected');
                
                const selectedMethod = method.getAttribute('data-method');
                
                // Show/hide relevant input fields
                const cardDetails = document.getElementById('card-details');
                const tngDetails = document.getElementById('tng-details');
                
                if (selectedMethod === 'tng') {
                    cardDetails.style.display = 'none';
                    tngDetails.style.display = 'block';
                } else {
                    cardDetails.style.display = 'block';
                    tngDetails.style.display = 'none';
                }
                
                validateForm();
            });
        });

        // Form validation
        function validateForm() {
            const selectedPaymentMethod = document.querySelector('.payment-method.selected');
            const termsAccepted = document.getElementById('terms').checked;
            const email = document.getElementById('email').value.trim();
            const firstName = document.getElementById('first-name').value.trim();
            const lastName = document.getElementById('last-name').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const address = document.getElementById('address').value.trim();
            const city = document.getElementById('city').value.trim();
            const postalCode = document.getElementById('postal-code').value.trim();
            
            let isValid = selectedPaymentMethod && termsAccepted && email && firstName && lastName && phone && address && city && postalCode;
            
            if (selectedPaymentMethod) {
                const method = selectedPaymentMethod.getAttribute('data-method');
                if (method === 'tng') {
                    const tngPhone = document.getElementById('tng-phone').value.trim();
                    isValid = isValid && tngPhone;
                } else {
                    const cardholderName = document.getElementById('cardholder-name').value.trim();
                    const cardNumber = document.getElementById('card-number').value.trim();
                    const expiryDate = document.getElementById('expiry-date').value.trim();
                    const cvv = document.getElementById('cvv').value.trim();
                    isValid = isValid && cardholderName && cardNumber.length >= 15 && expiryDate.length === 5 && cvv.length >= 3;
                }
            }
            
            document.getElementById('pay-button').disabled = !isValid;
        }

        // Add event listeners for form validation
        document.querySelectorAll('input, select').forEach(input => {
            input.addEventListener('input', validateForm);
            input.addEventListener('change', validateForm);
        });

        // Card number formatting
        document.getElementById('card-number').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s/g, '').replace(/[^0-9]/gi, '');
            let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
            if (formattedValue.length > 19) formattedValue = formattedValue.substring(0, 19);
            e.target.value = formattedValue;
            validateForm();
        });

        // Expiry date formatting
        document.getElementById('expiry-date').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value;
            validateForm();
        });

        // CVV validation
        document.getElementById('cvv').addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/[^0-9]/gi, '');
            validateForm();
        });

        // Phone number formatting
        document.getElementById('phone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/[^\d+\-\s()]/g, '');
            e.target.value = value;
            validateForm();
        });

        document.getElementById('tng-phone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/[^\d+\-\s()]/g, '');
            e.target.value = value;
            validateForm();
        });

        // Form submission
        document.getElementById('payment-form').addEventListener('submit', function(){
        // spinner UX
        const btn = document.getElementById('pay-button');
        if (btn){ btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...'; btn.disabled = true; }

        // make sure payment method is set
        if (!document.getElementById('payment_method').value) {
            const sel = document.querySelector('.payment-method.selected');
            if (sel) document.getElementById('payment_method').value = sel.getAttribute('data-method');
        }
        // no e.preventDefault(); => let it POST to PHP
        });

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            loadBookingData();
            validateForm();
        });
        
        // Mobile Navigation Toggle
        const hamburger = document.querySelector('.hamburger');
        const navMenu = document.querySelector('.nav-menu');

        if (hamburger && navMenu) {
            hamburger.addEventListener('click', () => {
                hamburger.classList.toggle('active');
                navMenu.classList.toggle('active');
            });

            document.querySelectorAll('.nav-link').forEach(link => {
                link.addEventListener('click', () => {
                    hamburger.classList.remove('active');
                    navMenu.classList.remove('active');
                });
            });
        }
        (function(){
        function setVal(id,v){ const el=document.getElementById(id); if(el) el.value = v ?? ''; }
        function normalizeDate(d){
            if(!d) return '';
            if(/^\d{4}-\d{2}-\d{2}$/.test(d)) return d;
            const m = d.match(/^(\d{1,2})[\/-](\d{1,2})[\/-](\d{4})$/);
            if(m){ const [_,dd,mm,yyyy]=m, pad=x=>String(x).padStart(2,'0'); return `${yyyy}-${pad(mm)}-${pad(dd)}`; }
            return d;
        }

        document.addEventListener('DOMContentLoaded', function(){
            const q = new URLSearchParams(location.search);
            setVal('flight_name', q.get('airline') || 'Flight');
            setVal('origin',      q.get('from') || '');
            setVal('destination', q.get('to')   || '');
            setVal('depart_date', normalizeDate(q.get('depart') || ''));
            setVal('return_date', normalizeDate(q.get('return') || ''));  // ok if blank
            const amt = parseFloat((q.get('price') || '0').replace(/[^\d.]/g,'') || '0');
            setVal('total_price', amt.toFixed(2));
            setVal('special_requests', '');
        });

        // write chosen payment method to hidden field
        document.querySelectorAll('.payment-method').forEach(el=>{
            el.addEventListener('click', ()=>{
            document.querySelectorAll('.payment-method').forEach(x=>x.classList.remove('selected'));
            el.classList.add('selected');
            const pm = document.getElementById('payment_method');
            if (pm) pm.value = el.getAttribute('data-method'); // 'tng'|'visa'|'mastercard'|'amex'
            });
        });
        })();


    </script>

    <?php include '../Include/footer.php'; ?>
</body>
</html>