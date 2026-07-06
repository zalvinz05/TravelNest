<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Switzerland Packages | TravelNest</title>
    <link rel="stylesheet" href="../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <style>
        /* Hero styles specific to this page */
        .destination-hero {
            position: relative;
            height: 50vh;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                        url('../images/countries/pic.switzerland.jpg') center/cover no-repeat;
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
            <h1>Switzerland</h1>
            <p>Alpine adventures, pristine lakes & breathtaking mountain peaks await</p>
        </div>
    </section>

    <!-- Switzerland Packages -->
    <section class="packages">
        <div class="container">
            <div class="section-header">
                <h2>Popular Packages in Switzerland</h2>
                <p>Select a region below to view package details</p>
            </div>
            <div class="packages-grid">
                <!-- Swiss Alps -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/switzerland/pic.swissalps.jpg" alt="Swiss Alps, Switzerland">
                        <div class="package-price">RM 4599</div>
                    </div>
                    <div class="package-content">
                        <h3>Mountain Escape</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Swiss Alps, Switzerland</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 5 Days / 4 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-home"></i> Mountain Lodge</span>
                            <span><i class="fas fa-utensils"></i> Half Board</span>
                            <span><i class="fas fa-hiking"></i> Adventure Activities</span>
                        </div>
                        <a href="../package_detail/switzerland/switzerland_swissAlps_pd.php" class="btn btn-outline">View Details</a>
                    </div>
                </div>

                <!-- Zermatt/Matterhorn -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/switzerland/Zermatt.jpg" alt="Zermatt, Switzerland">
                        <div class="package-price">RM 5999</div>
                    </div>
                    <div class="package-content">
                        <h3>Matterhorn Classic</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Zermatt, Switzerland</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 6 Days / 5 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-hotel"></i> Alpine Resort</span>
                            <span><i class="fas fa-tram"></i> Gornergrat Train</span>
                            <span><i class="fas fa-skiing"></i> Ski Access</span>
                        </div>
                        <a href="../package_detail/switzerland/switzerland_zermatt_pd.php" class="btn btn-outline">View Details</a>
                    </div>
                </div>

                <!-- Lake Geneva -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/switzerland/LakeGeneva.jpg" alt="Lake Geneva, Switzerland">
                        <div class="package-price">RM 4299</div>
                    </div>
                    <div class="package-content">
                        <h3>Lake Geneva Discovery</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Lake Geneva, Switzerland</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 4 Days / 3 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-water"></i> Lake Cruise</span>
                            <span><i class="fas fa-wine-glass-alt"></i> Wine Region</span>
                            <span><i class="fas fa-city"></i> Geneva & Montreux</span>
                        </div>
                        <a href="../package_detail/switzerland/switzerland_geneva_pd.php" class="btn btn-outline">View Details</a>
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