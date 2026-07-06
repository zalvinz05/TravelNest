<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maldives Packages | TravelNest</title>
    <link rel="stylesheet" href="../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <style>
        /* Hero styles specific to this page */
        .destination-hero {
            position: relative;
            height: 50vh;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                        url('../images/countries/pic.maldives.jpg') center/cover no-repeat;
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
            <h1>Maldives</h1>
            <p>Tropical paradise – crystal waters, pristine beaches & luxury resorts</p>
        </div>
    </section>

    <!-- Maldives Packages -->
    <section class="packages">
        <div class="container">
            <div class="section-header">
                <h2>Popular Packages in Maldives</h2>
                <p>Select a resort below to view package details</p>
            </div>
            <div class="packages-grid">
                <!-- North Male Atoll -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/maldives/NorthMaleAtoll.jpg" alt="North Male Atoll, Maldives">
                        <div class="package-price">RM 8999</div>
                    </div>
                    <div class="package-content">
                        <h3>Honeymoon Paradise</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> North Male Atoll, Maldives</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 5 Days / 4 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-water"></i> Overwater Villa</span>
                            <span><i class="fas fa-utensils"></i> All Inclusive</span>
                            <span><i class="fas fa-heart"></i> Couple's Spa</span>
                        </div>
                        <a href="../package_detail/maldives/maldives_northmale_pd.php" class="btn btn-outline">View Details</a>
                    </div>
                </div>

                <!-- Baa Atoll -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/maldives/BaaAtoll.jpg" alt="Baa Atoll, Maldives">
                        <div class="package-price">RM 12999</div>
                    </div>
                    <div class="package-content">
                        <h3>UNESCO Biosphere Escape</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Baa Atoll, Maldives</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 7 Days / 6 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-fish"></i> Manta Ray Diving</span>
                            <span><i class="fas fa-spa"></i> Luxury Resort</span>
                            <span><i class="fas fa-leaf"></i> Eco-Friendly</span>
                        </div>
                        <a href="../package_detail/maldives/maldives_baa_pd.php" class="btn btn-outline">View Details</a>
                    </div>
                </div>

                <!-- Noonu Atoll -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/maldives/NoonuAtoll.jpg" alt="Noonu Atoll, Maldives">
                        <div class="package-price">RM 15999</div>
                    </div>
                    <div class="package-content">
                        <h3>Private Island Luxury</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Noonu Atoll, Maldives</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 6 Days / 5 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-island-tropical"></i> Private Island</span>
                            <span><i class="fas fa-wine-glass-alt"></i> Butler Service</span>
                            <span><i class="fas fa-swimmer"></i> Pristine Beaches</span>
                        </div>
                        <a href="../package_detail/maldives/maldives_noonu_pd.php" class="btn btn-outline">View Details</a>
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