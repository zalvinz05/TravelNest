<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peru Packages | TravelNest</title>
    <link rel="stylesheet" href="../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <style>
        /* Hero styles specific to this page */
        .destination-hero {
            position: relative;
            height: 50vh;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                        url('../images/countries/pic.peru.jpg') center/cover no-repeat;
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
            <h1>Peru</h1>
            <p>Uncover ancient mysteries and breathtaking landscapes of the Andes</p>
        </div>
    </section>

    <!-- Peru Packages -->
    <section class="packages">
        <div class="container">
            <div class="section-header">
                <h2>Popular Packages in Peru</h2>
                <p>Select a region below to view package details</p>
            </div>
            <div class="packages-grid">
                <!-- Cusco/Machu Picchu -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/peru/Cusco.jpg" alt="Cusco, Peru">
                        <div class="package-price">RM 7299</div>
                    </div>
                    <div class="package-content">
                        <h3>Cusco & Machu Picchu Adventure</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Cusco, Peru</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 8 Days / 7 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-mountain"></i> Machu Picchu</span>
                            <span><i class="fas fa-train"></i> Sacred Valley</span>
                            <span><i class="fas fa-hiking"></i> Inca Trail</span>
                        </div>
                        <a href="../package_detail/peru/peru_cusco_pd.php" class="btn btn-outline">View Details</a>
                    </div>
                </div>

                <!-- Lima -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/peru/Lima.jpg" alt="Lima, Peru">
                        <div class="package-price">RM 5499</div>
                    </div>
                    <div class="package-content">
                        <h3>Lima Culinary & Culture</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Lima, Peru</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 5 Days / 4 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-utensils"></i> Food Tours</span>
                            <span><i class="fas fa-landmark"></i> Historic Center</span>
                            <span><i class="fas fa-water"></i> Coastal Views</span>
                        </div>
                        <a href="../package_detail/peru/peru_lima_pd.php" class="btn btn-outline">View Details</a>
                    </div>
                </div>

                <!-- Arequipa -->
                <div class="package-card">
                    <div class="package-image">
                        <img src="../images/countries/peru/Arequipa.jpg" alt="Arequipa, Peru">
                        <div class="package-price">RM 6199</div>
                    </div>
                    <div class="package-content">
                        <h3>Arequipa & Colca Canyon</h3>
                        <p class="package-location"><i class="fas fa-map-marker-alt"></i> Arequipa, Peru</p>
                        <p class="package-duration"><i class="fas fa-clock"></i> 6 Days / 5 Nights</p>
                        <div class="package-features">
                            <span><i class="fas fa-mountain"></i> Colca Canyon</span>
                            <span><i class="fas fa-feather-alt"></i> Condor Viewing</span>
                            <span><i class="fas fa-city"></i> White City</span>
                        </div>
                        <a href="../package_detail/peru/peru_arequipa_pd.php" class="btn btn-outline">View Details</a>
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