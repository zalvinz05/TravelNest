<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Australia Packages | TravelNest</title>
    <link rel="stylesheet" href="../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <style>
        /* Hero styles specific to this page */
        .destination-hero {
            position: relative;
            height: 50vh;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                        url('../images/countries/pic.australia.jpg') center/cover no-repeat;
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
            <h1>Australia</h1>
            <p>Down Under adventures – vibrant cities, unique wildlife & stunning landscapes</p>
        </div>
    </section>

    <!-- Australia Packages -->
    <section class="packages">
        <div class="container">
            <div class="section-header">
                <h2>Popular Packages in Australia</h2>
                <p>Select a region below to view package details</p>
            </div>
            <div class="packages-grid">
                <!-- Sydney -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/australia/Sydney.jpg" alt="Sydney, Australia">
                        <div class="package-price">RM 5899</div>
                    </div>
                    <div class="package-content">
                        <h3>Sydney Harbour Explorer</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Sydney, Australia</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 7 Days / 6 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-hotel"></i> 4-Star Hotel</span>
                            <span><i class="fas fa-utensils"></i> Breakfast</span>
                            <span><i class="fas fa-landmark"></i> Opera House Tour</span>
                        </div>
                        <a href="../package_detail/australia/australia_sydney_pd.php" class="btn btn-outline">View Details</a>
                    </div>
                </div>

                <!-- Melbourne -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/australia/Melbourne.jpg" alt="Melbourne, Australia">
                        <div class="package-price">RM 5499</div>
                    </div>
                    <div class="package-content">
                        <h3>Melbourne Cultural Journey</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Melbourne, Australia</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 6 Days / 5 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-coffee"></i> Laneway Tours</span>
                            <span><i class="fas fa-route"></i> Great Ocean Road</span>
                            <span><i class="fas fa-wine-glass-alt"></i> Wine Tasting</span>
                        </div>
                        <a href="../package_detail/australia/australia_melbourne_pd.php" class="btn btn-outline">View Details</a>
                    </div>
                </div>

                <!-- Gold Coast -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/australia/GoldCoast.jpg" alt="Gold Coast, Australia">
                        <div class="package-price">RM 4999</div>
                    </div>
                    <div class="package-content">
                        <h3>Gold Coast Beach Paradise</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Gold Coast, Australia</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 5 Days / 4 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-umbrella-beach"></i> Beach Resort</span>
                            <span><i class="fas fa-roller-coaster"></i> Theme Parks</span>
                            <span><i class="fas fa-surfing"></i> Surfing Lessons</span>
                        </div>
                        <a href="../package_detail/australia/australia_goldcoast_pd.php" class="btn btn-outline">View Details</a>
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