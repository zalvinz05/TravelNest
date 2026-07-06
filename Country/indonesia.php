<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Indonesia Packages | TravelNest</title>
    <link rel="stylesheet" href="../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <style>
        /* Hero styles specific to this page */
        .destination-hero {
            position: relative;
            height: 50vh;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                        url('../images/countries/pic.indonesia.jpg') center/cover no-repeat;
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
            <h1>Indonesia</h1>
            <p>Discover paradise islands, vibrant culture & breathtaking natural wonders</p>
        </div>
    </section>

    <!-- Indonesia Packages -->
    <section class="packages">
        <div class="container">
            <div class="section-header">
                <h2>Popular Packages in Indonesia</h2>
                <p>Select a region below to view package details</p>
            </div>
            <div class="packages-grid">
                <!-- Bali -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/indonesia/Bali.jpg" alt="Bali, Indonesia">
                        <div class="package-price">RM 2199</div>
                    </div>
                    <div class="package-content">
                        <h3>Tropical Paradise</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Bali, Indonesia</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 5 Days / 4 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-hotel"></i> 5-Star Hotel</span>
                            <span><i class="fas fa-utensils"></i> All Meals</span>
                            <span><i class="fas fa-plane"></i> Flight Included</span>
                        </div>
                        <a href="../package_detail/indonesia/indonesia_bali_pd.php" class="btn btn-outline">View Details</a>
                    </div>
                </div>

                <!-- Jakarta -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/indonesia/Jakarta.jpg" alt="Jakarta, Indonesia">
                        <div class="package-price">RM 1899</div>
                    </div>
                    <div class="package-content">
                        <h3>Jakarta City Break</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Jakarta, Indonesia</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 4 Days / 3 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-hotel"></i> 4-Star Hotel</span>
                            <span><i class="fas fa-utensils"></i> Breakfast</span>
                            <span><i class="fas fa-building"></i> City Tours</span>
                        </div>
                        <a href="../package_detail/indonesia/indonesia_jakarta_pd.php" class="btn btn-outline">View Details</a>
                    </div>
                </div>

                <!-- Java -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/indonesia/Java.jpg" alt="Java, Indonesia">
                        <div class="package-price">RM 2599</div>
                    </div>
                    <div class="package-content">
                        <h3>Java Cultural Journey</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Java, Indonesia</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 6 Days / 5 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-landmark"></i> Borobudur Temple</span>
                            <span><i class="fas fa-mountain"></i> Mt. Bromo</span>
                            <span><i class="fas fa-bus"></i> Guided Tours</span>
                        </div>
                        <a href="../package_detail/indonesia/indonesia_java_pd.php" class="btn btn-outline">View Details</a>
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