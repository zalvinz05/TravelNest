<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>France Packages | TravelNest</title>
    <link rel="stylesheet" href="../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <style>
        /* Hero styles specific to this page */
        .destination-hero {
            position: relative;
            height: 50vh;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                        url('../images/countries/pic.france.jpg') center/cover no-repeat;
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
            <h1>France</h1>
            <p>Experience romance, elegance & timeless beauty in the heart of Europe</p>
        </div>
    </section>

    <!-- France Packages -->
    <section class="packages">
        <div class="container">
            <div class="section-header">
                <h2>Popular Packages in France</h2>
                <p>Select a region below to view package details</p>
            </div>
            <div class="packages-grid">
                <!-- Paris -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/france/Paris.jpg" alt="Paris, France">
                        <div class="package-price">RM 12099</div>
                    </div>
                    <div class="package-content">
                        <h3>European Adventure</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Paris, France</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 10 Days / 9 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-hotel"></i> 4-Star Hotel</span>
                            <span><i class="fas fa-utensils"></i> Breakfast</span>
                            <span><i class="fas fa-route"></i> Guided Tour</span>
                        </div>
                        <a href="../package_detail/france/france_paris_pd.php" class="btn btn-outline">View Details</a>
                    </div>
                </div>

                <!-- Nice (French Riviera) -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/france/Nice.jpg" alt="Nice, France">
                        <div class="package-price">RM 8499</div>
                    </div>
                    <div class="package-content">
                        <h3>French Riviera Escape</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Nice, France</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 7 Days / 6 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-hotel"></i> Luxury Resort</span>
                            <span><i class="fas fa-umbrella-beach"></i> Beach Access</span>
                            <span><i class="fas fa-car"></i> Monaco Day Trip</span>
                        </div>
                        <a href="../package_detail/france/france_nice_pd.php" class="btn btn-outline">View Details</a>
                    </div>
                </div>

                <!-- Lyon -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/france/Lyon.jpg" alt="Lyon, France">
                        <div class="package-price">RM 6999</div>
                    </div>
                    <div class="package-content">
                        <h3>Lyon Culinary Journey</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Lyon, France</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 5 Days / 4 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-wine-glass-alt"></i> Wine Tasting</span>
                            <span><i class="fas fa-utensils"></i> Food Tours</span>
                            <span><i class="fas fa-landmark"></i> Old Town</span>
                        </div>
                        <a href="../package_detail/france/france_lyon_pd.php" class="btn btn-outline">View Details</a>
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