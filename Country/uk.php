<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>United Kingdom Packages | TravelNest</title>
    <link rel="stylesheet" href="../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <style>
        /* Hero styles specific to this page */
        .destination-hero {
            position: relative;
            height: 50vh;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                        url('../images/countries/pic.uk.jpg') center/cover no-repeat;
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
            <h1>United Kingdom</h1>
            <p>Experience royal heritage, stunning landscapes, and vibrant culture</p>
        </div>
    </section>

    <!-- UK Packages -->
    <section class="packages">
        <div class="container">
            <div class="section-header">
                <h2>Popular Packages in United Kingdom</h2>
                <p>Select a region below to view package details</p>
            </div>
            <div class="packages-grid">
                <!-- London, England -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/uk/London.jpg" alt="London, England">
                        <div class="package-price">RM 6299</div>
                    </div>
                    <div class="package-content">
                        <h3>London Royal Experience</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> London, England</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 7 Days / 6 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-crown"></i> Royal Palaces</span>
                            <span><i class="fas fa-theater-masks"></i> West End Shows</span>
                            <span><i class="fas fa-landmark"></i> City Tours</span>
                        </div>
                        <a href="../package_detail/uk/uk_london_pd.php" class="btn btn-outline">View Details</a>
                    </div>
                </div>

                <!-- Edinburgh, Scotland -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/uk/Edinburgh.jpg" alt="Edinburgh, Scotland">
                        <div class="package-price">RM 5799</div>
                    </div>
                    <div class="package-content">
                        <h3>Edinburgh Highland Adventure</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Edinburgh, Scotland</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 6 Days / 5 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-mountain"></i> Highlands Tour</span>
                            <span><i class="fas fa-chess-rook"></i> Edinburgh Castle</span>
                            <span><i class="fas fa-glass-whiskey"></i> Whisky Tasting</span>
                        </div>
                        <a href="../package_detail/uk/uk_edinburgh_pd.php" class="btn btn-outline">View Details</a>
                    </div>
                </div>

                <!-- Cardiff, Wales -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/uk/Cardiff.jpg" alt="Cardiff, Wales">
                        <div class="package-price">RM 5299</div>
                    </div>
                    <div class="package-content">
                        <h3>Cardiff Welsh Discovery</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Cardiff, Wales</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 5 Days / 4 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-chess-rook"></i> Cardiff Castle</span>
                            <span><i class="fas fa-water"></i> Welsh Coast</span>
                            <span><i class="fas fa-music"></i> Welsh Culture</span>
                        </div>
                        <a href="../package_detail/uk/uk_cardiff_pd.php" class="btn btn-outline">View Details</a>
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