<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Malaysia Packages | TravelNest</title>
    <link rel="stylesheet" href="../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <style>
        /* Hero styles specific to this page */
        .destination-hero {
            position: relative;
            height: 50vh;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                        url('../images/countries/pic.malaysia.jpg') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            text-align: center;
        }
        
        .destination-hero h1,
        .destination-hero p,
        .destination-hero * {
            color: #fff !important;
        }

        /* Back button styles */
        .back-btn {
            position: fixed;
            top: 100px;
            left: 20px;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .back-btn:hover {
            background: white;
            transform: translateX(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        .back-btn i {
            font-size: 18px;
            color: #333;
        }
    </style>
</head>
<body>
    <?php
        include '../Include/header.php';
    ?>
    
    <!-- Back Button -->
    <button class="back-btn" onclick="window.history.back()" title="Go Back">
        <i class="fas fa-arrow-left"></i>
    </button>

    <!-- Hero -->
    <section class="destination-hero">
        <div>
            <h1>Malaysia</h1>
            <p>Experience the harmony of cultures, nature, and modern wonders</p>
        </div>
    </section>

    <!-- Malaysia Packages -->
    <section class="packages">
        <div class="container">
            <div class="section-header">
                <h2>Popular Packages in Malaysia</h2>
                <p>Select a region below to view package details</p>
            </div>
            <div class="packages-grid">
                <!-- Mount Kinabalu -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/malaysia/mountkinabalu.jpg" alt="Mount Kinabalu, Sabah">
                        <div class="package-price">RM 2299</div>
                    </div>
                    <div class="package-content">
                        <h3>Mount Kinabalu Adventure</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Kota Kinabalu, Sabah</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 5 Days / 4 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-mountain"></i> Summit Climb</span>
                            <span><i class="fas fa-tree"></i> National Park</span>
                            <span><i class="fas fa-hot-tub"></i> Hot Springs</span>
                        </div>
                        <a href="../package_detail/malaysia/malaysia_kinabalu_pd.php" class="btn btn-outline">View Details</a>
                    </div>
                </div>

                <!-- Kuala Lumpur -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/malaysia/KualaLumpur.jpg" alt="Kuala Lumpur, Malaysia">
                        <div class="package-price">RM 1899</div>
                    </div>
                    <div class="package-content">
                        <h3>Kuala Lumpur City Break</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Kuala Lumpur, Malaysia</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 4 Days / 3 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-building"></i> Petronas Towers</span>
                            <span><i class="fas fa-shopping-bag"></i> Shopping</span>
                            <span><i class="fas fa-utensils"></i> Street Food</span>
                        </div>
                        <a href="../package_detail/malaysia/malaysia_kl_pd.php" class="btn btn-outline">View Details</a>
                    </div>
                </div>

                <!-- Penang -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/malaysia/penang.jpg" alt="Penang, Malaysia">
                        <div class="package-price">RM 1699</div>
                    </div>
                    <div class="package-content">
                        <h3>Penang Heritage & Food</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> George Town, Penang</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 3 Days / 2 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-palette"></i> Street Art</span>
                            <span><i class="fas fa-landmark"></i> UNESCO Sites</span>
                            <span><i class="fas fa-bowl-food"></i> Hawker Food</span>
                        </div>
                        <a href="../package_detail/malaysia/malaysia_penang_pd.php" class="btn btn-outline">View Details</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="../script.js" defer></script>
    
    <?php
        include '../Include/footer.php';
    ?>
</body>
</html>