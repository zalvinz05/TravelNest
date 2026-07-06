<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Greece Packages | TravelNest</title>
    <link rel="stylesheet" href="../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <style>
        /* Hero styles specific to this page */
        .destination-hero {
            position: relative;
            height: 50vh;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                        url('../images/countries/pic.greece.jpg') center/cover no-repeat;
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
            <h1>Greece</h1>
            <p>Pick your island adventure – sun, sea & ancient history</p>
        </div>
    </section>

    <!-- Greece Packages -->
    <section class="packages">
        <div class="container">
            <div class="section-header">
                <h2>Popular Packages in Greece</h2>
                <p>Select a region below to view package details</p>
            </div>
            <div class="packages-grid">
                <!-- Santorini -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/greece/Santorini.jpg" alt="Santorini, Greece">
                        <div class="package-price">RM 4299</div>
                    </div>
                    <div class="package-content">
                        <h3>Santorini Escape</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Santorini, Greece</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 5 Days / 4 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-hotel"></i> 4-Star Hotel</span>
                            <span><i class="fas fa-utensils"></i> Breakfast</span>
                            <span><i class="fas fa-ship"></i> Sunset Cruise</span>
                        </div>
                        <a href="../package_detail/greece/greece_santorini_pd.php" class="btn btn-outline">View Details</a>
                    </div>
                </div>

                <!-- Mykonos -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/greece/Mykonos.jpg" alt="Mykonos, Greece">
                        <div class="package-price">RM 3999</div>
                    </div>
                    <div class="package-content">
                        <h3>Mykonos Getaway</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Mykonos, Greece</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 4 Days / 3 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-hotel"></i> Boutique Stay</span>
                            <span><i class="fas fa-umbrella-beach"></i> Beach Time</span>
                            <span><i class="fas fa-wind"></i> Windmills Tour</span>
                        </div>
                        <a href="../package_detail/greece/greece_mykonos_pd.php" class="btn btn-outline">View Details</a>
                    </div>
                </div>

                <!-- Crete -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/greece/Crete.jpg" alt="Crete, Greece">
                        <div class="package-price">RM 4599</div>
                    </div>
                    <div class="package-content">
                        <h3>Crete Discovery (Chania)</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Crete (Chania), Greece</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 6 Days / 5 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-landmark"></i> Minoan Sites</span>
                            <span><i class="fas fa-water"></i> Lagoon Day</span>
                            <span><i class="fas fa-bus"></i> Guided Tours</span>
                        </div>
                        <a href="../package_detail/greece/greece_crete_pd.php" class="btn btn-outline">View Details</a>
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