<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Turkey Packages | TravelNest</title>
    <link rel="stylesheet" href="../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <style>
        /* Hero styles specific to this page */
        .destination-hero {
            position: relative;
            height: 50vh;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                        url('../images/countries/pic.turkey.jpg') center/cover no-repeat;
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
            <h1>Turkey</h1>
            <p>Where East meets West – rich culture, stunning landscapes & timeless history</p>
        </div>
    </section>

    <!-- Turkey Packages -->
    <section class="packages">
        <div class="container">
            <div class="section-header">
                <h2>Popular Packages in Turkey</h2>
                <p>Select a region below to view package details</p>
            </div>
            <div class="packages-grid">
                <!-- Istanbul -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/turkey/Istanbul.jpg" alt="Istanbul, Turkey">
                        <div class="package-price">RM 3799</div>
                    </div>
                    <div class="package-content">
                        <h3>Istanbul Explorer</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Istanbul, Turkey</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 5 Days / 4 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-hotel"></i> 4-Star Hotel</span>
                            <span><i class="fas fa-utensils"></i> Breakfast</span>
                            <span><i class="fas fa-mosque"></i> Hagia Sophia</span>
                        </div>
                        <a href="../package_detail/turkey/turkey_istanbul_pd.php" class="btn btn-outline">View Details</a>
                    </div>
                </div>

                <!-- Cappadocia -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/turkey/Cappadocia.jpg" alt="Cappadocia, Turkey">
                        <div class="package-price">RM 4299</div>
                    </div>
                    <div class="package-content">
                        <h3>Cappadocia Magic</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Cappadocia, Turkey</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 4 Days / 3 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-hotel"></i> Cave Hotel</span>
                            <span><i class="fas fa-hot-air-balloon"></i> Balloon Ride</span>
                            <span><i class="fas fa-mountain"></i> Valley Tours</span>
                        </div>
                        <a href="../package_detail/turkey/turkey_cappadocia_pd.php" class="btn btn-outline">View Details</a>
                    </div>
                </div>

                <!-- Pamukkale -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/turkey/Pamukkale.jpg" alt="Pamukkale, Turkey">
                        <div class="package-price">RM 3999</div>
                    </div>
                    <div class="package-content">
                        <h3>Pamukkale Wonder</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Pamukkale, Turkey</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 3 Days / 2 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-snowflake"></i> White Terraces</span>
                            <span><i class="fas fa-hot-tub"></i> Thermal Pools</span>
                            <span><i class="fas fa="fas fa-landmark"></i> Ancient Ruins</span>
                        </div>
                        <a href="../package_detail/turkey/turkey_pamukkale_pd.php" class="btn btn-outline">View Details</a>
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