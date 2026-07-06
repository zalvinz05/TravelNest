<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Japan Packages | TravelNest</title>
    <link rel="stylesheet" href="../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <style>
        /* Hero styles specific to this page */
        .destination-hero {
            position: relative;
            height: 50vh;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                        url('../images/countries/pic.tokyo.jpg') center/cover no-repeat;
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
            <h1>Japan</h1>
            <p>Discover the perfect blend of ancient tradition and modern innovation</p>
        </div>
    </section>

    <!-- Japan Packages -->
    <section class="packages">
        <div class="container">
            <div class="section-header">
                <h2>Popular Packages in Japan</h2>
                <p>Select a region below to view package details</p>
            </div>
            <div class="packages-grid">
                <!-- Tokyo -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/japan/Tokyo.jpg" alt="Tokyo, Japan">
                        <div class="package-price">RM 5299</div>
                    </div>
                    <div class="package-content">
                        <h3>Tokyo Metropolitan Adventure</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Tokyo, Japan</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 6 Days / 5 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-hotel"></i> 4-Star Hotel</span>
                            <span><i class="fas fa-utensils"></i> Breakfast</span>
                            <span><i class="fas fa-city"></i> City Tours</span>
                        </div>
                        <a href="../package_detail/japan/japan_tokyo_pd.php" class="btn btn-outline">View Details</a>
                    </div>
                </div>

                <!-- Kyoto -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/japan/Kyoto.jpg" alt="Kyoto, Japan">
                        <div class="package-price">RM 4899</div>
                    </div>
                    <div class="package-content">
                        <h3>Kyoto Cultural Heritage</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Kyoto, Japan</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 5 Days / 4 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-torii-gate"></i> Temple Tours</span>
                            <span><i class="fas fa-leaf"></i> Gardens</span>
                            <span><i class="fas fa-walking"></i> Walking Tours</span>
                        </div>
                        <a href="../package_detail/japan/japan_kyoto_pd.php" class="btn btn-outline">View Details</a>
                    </div>
                </div>

                <!-- Osaka -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/japan/Osaka.jpg" alt="Osaka, Japan">
                        <div class="package-price">RM 4699</div>
                    </div>
                    <div class="package-content">
                        <h3>Osaka Food & Fun</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Osaka, Japan</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 4 Days / 3 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-utensils"></i> Food Tours</span>
                            <span><i class="fas fa-gamepad"></i> Universal Studios</span>
                            <span><i class="fas fa-building"></i> Osaka Castle</span>
                        </div>
                        <a href="../package_detail/japan/japan_osaka_pd.php" class="btn btn-outline">View Details</a>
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