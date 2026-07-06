<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spain Packages | TravelNest</title>
    <link rel="stylesheet" href="../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <style>
        /* Hero styles specific to this page */
        .destination-hero {
            position: relative;
            height: 50vh;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                        url('../images/countries/pic.spain.jpg') center/cover no-repeat;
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
            <h1>Spain</h1>
            <p>Passionate culture, stunning architecture & vibrant traditions await</p>
        </div>
    </section>

    <!-- Spain Packages -->
    <section class="packages">
        <div class="container">
            <div class="section-header">
                <h2>Popular Packages in Spain</h2>
                <p>Select a region below to view package details</p>
            </div>
            <div class="packages-grid">
                <!-- Madrid -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/spain/Madrid.jpg" alt="Madrid, Spain">
                        <div class="package-price">RM 6599</div>
                    </div>
                    <div class="package-content">
                        <h3>Madrid Royal Experience</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Madrid, Spain</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 6 Days / 5 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-hotel"></i> 4-Star Hotel</span>
                            <span><i class="fas fa-crown"></i> Royal Palace</span>
                            <span><i class="fas fa-palette"></i> Prado Museum</span>
                        </div>
                        <a href="../package_detail/spain/spain_madrid_pd.php" class="btn btn-outline">View Details</a>
                    </div>
                </div>

                <!-- Barcelona -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/spain/Barcelona.jpg" alt="Barcelona, Spain">
                        <div class="package-price">RM 7299</div>
                    </div>
                    <div class="package-content">
                        <h3>Barcelona Gaudí Discovery</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Barcelona, Spain</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 7 Days / 6 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-church"></i> Sagrada Familia</span>
                            <span><i class="fas fa-tree"></i> Park Güell</span>
                            <span><i class="fas fa-utensils"></i> Tapas Tours</span>
                        </div>
                        <a href="../package_detail/spain/spain_barcelona_pd.php" class="btn btn-outline">View Details</a>
                    </div>
                </div>

                <!-- Seville -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/spain/Seville.jpg" alt="Seville, Spain">
                        <div class="package-price">RM 5899</div>
                    </div>
                    <div class="package-content">
                        <h3>Seville Flamenco Heritage</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Seville, Spain</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 5 Days / 4 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-music"></i> Flamenco Shows</span>
                            <span><i class="fas fa-mosque"></i> Alcázar Palace</span>
                            <span><i class="fas fa-landmark"></i> Gothic Cathedral</span>
                        </div>
                        <a href="../package_detail/spain/spain_seville_pd.php" class="btn btn-outline">View Details</a>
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