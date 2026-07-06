<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Popular Countries</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Additional styles for Others functionality */
        .btn-secondary.clicked {
            background: linear-gradient(135deg, #95a5a6, #7f8c8d) !important;
            color: white !important;
            border: 2px solid #95a5a6 !important;
            cursor: not-allowed !important;
            transform: none !important;
            box-shadow: 0 5px 15px rgba(149, 165, 166, 0.3) !important;
        }

        .btn-secondary.clicked:hover {
            background: linear-gradient(135deg, #95a5a6, #7f8c8d) !important;
            color: white !important;
            transform: none !important;
            box-shadow: 0 5px 15px rgba(149, 165, 166, 0.3) !important;
        }

        .additional-countries {
            display: none;
        }

        .additional-countries.show {
            display: contents;
            animation: fadeInUp 0.8s ease;
        }

        .additional-countries .destination-link {
            animation: slideInUp 0.6s ease forwards;
            opacity: 0;
        }

        .additional-countries .destination-link:nth-child(1) { animation-delay: 0.1s; }
        .additional-countries .destination-link:nth-child(2) { animation-delay: 0.2s; }
        .additional-countries .destination-link:nth-child(3) { animation-delay: 0.3s; }
        .additional-countries .destination-link:nth-child(4) { animation-delay: 0.4s; }
        .additional-countries .destination-link:nth-child(5) { animation-delay: 0.5s; }
        .additional-countries .destination-link:nth-child(6) { animation-delay: 0.6s; }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Fix grid layout for main destinations */
        .destinations-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin-bottom: 2rem;
        }

        /* Make destination cards consistent height */
        .destination-card {
            height: 300px;
        }

        @media (max-width: 1024px) {
            .destinations-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .destinations-grid {
                grid-template-columns: 1fr;
            }
            
            .others-header h3 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Destinations -->
    <section id="destinations" class="destinations">
        <div class="container">
            <div class="section-header">
                <h2>Popular Countries</h2>
                <p>Explore the world's most beautiful places</p>
            </div>
            
            <div class="destinations-grid">
                <a href="Country/greece.php" class="destination-link">
                    <div class="destination-card">
                        <img src="images/countries/pic.greece.jpg" alt="Santorini">
                        <div class="destination-overlay">
                            <h3>Greece</h3>
                            <p>White-washed buildings and stunning sunsets</p>
                        </div>
                    </div>
                </a>
                
                <a href="Country/japan.php" class="destination-link">
                    <div class="destination-card">
                        <img src="images/countries/pic.tokyo.jpg" alt="Tokyo">
                        <div class="destination-overlay">
                            <h3>Japan</h3>
                            <p>Modern city with rich cultural heritage</p>
                        </div>
                    </div>
                </a>
                
                <a href="Country/uk.php" class="destination-link">
                    <div class="destination-card">
                        <img src="images/countries/pic.uk.jpg" alt="London">
                        <div class="destination-overlay">
                            <h3>UK</h3>
                            <p>The city with great history</p>
                        </div>
                    </div>
                </a>
                
                <a href="Country/peru.php" class="destination-link">
                    <div class="destination-card">
                        <img src="images/countries/pic.peru.jpg" alt="Machu Picchu">
                        <div class="destination-overlay">
                            <h3>Peru</h3>
                            <p>Ancient Incan citadel in the clouds</p>
                        </div>
                    </div>
                </a>
                
                <a href="Country/malaysia.php" class="destination-link">
                    <div class="destination-card">
                        <img src="images/countries/pic.malaysia.jpg" alt="Malaysia">
                        <div class="destination-overlay">
                            <h3>Malaysia</h3>
                            <p>A feast for the souls</p>
                        </div>
                    </div>
                </a>
                
                <a href="Country/turkey.php" class="destination-link">
                    <div class="destination-card">
                        <img src="images/countries/pic.turkey.jpg" alt="Turkey">
                        <div class="destination-overlay">
                            <h3>Turkey</h3>
                            <p>The centre of the world</p>
                        </div>
                    </div>
                </a>
                
                <!-- Additional Countries (hidden initially) -->
                <div class="additional-countries" id="additionalCountries">
                    <a href="Country/indonesia.php" class="destination-link">
                        <div class="destination-card">
                            <img src="images/countries/pic.indonesia.jpg" alt="Indonesia">
                            <div class="destination-overlay">
                                <h3>Indonesia</h3>
                                <p>Tropical paradise with diverse culture</p>
                            </div>
                        </div>
                    </a>
                    
                    <a href="Country/france.php" class="destination-link">
                        <div class="destination-card">
                            <img src="images/countries/pic.france.jpg" alt="France">
                            <div class="destination-overlay">
                                <h3>France</h3>
                                <p>City of lights and romance</p>
                            </div>
                        </div>
                    </a>
                    
                    <a href="Country/switzerland.php" class="destination-link">
                        <div class="destination-card">
                            <img src="images/countries/pic.switzerland.jpg" alt="Switzerland">
                            <div class="destination-overlay">
                                <h3>Switzerland</h3>
                                <p>Alpine beauty and pristine lakes</p>
                            </div>
                        </div>
                    </a>
                    
                    <a href="Country/australia.php" class="destination-link">
                        <div class="destination-card">
                            <img src="images/countries/pic.australia.jpg" alt="Australia">
                            <div class="destination-overlay">
                                <h3>Australia</h3>
                                <p>Vibrant harbor city with iconic landmarks</p>
                            </div>
                        </div>
                    </a>
                    
                    <a href="Country/maldives.php" class="destination-link">
                        <div class="destination-card">
                            <img src="images/countries/pic.maldives.jpg" alt="Maldives">
                            <div class="destination-overlay">
                                <h3>Maldives</h3>
                                <p>Tropical luxury and crystal waters</p>
                            </div>
                        </div>
                    </a>
                    
                    <a href="Country/spain.php" class="destination-link">
                        <div class="destination-card">
                            <img src="images/countries/pic.spain.jpg" alt="Spain">
                            <div class="destination-overlay">
                                <h3>Spain</h3>
                                <p>Royal elegance and vibrant culture</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            
            <div class="text-center">
                <button class="btn btn-secondary" id="othersBtn" onclick="showOthers()">Others</button>
            </div>
        </div>
    </section>

    <script>
        function showOthers() {
            const othersBtn = document.getElementById('othersBtn');
            const additionalCountries = document.getElementById('additionalCountries');
            
            // Show the additional countries
            additionalCountries.classList.add('show');
            
            // Change button to silver/disabled state
            othersBtn.classList.add('clicked');
            othersBtn.textContent = 'All Countries Shown';
            othersBtn.disabled = true;
        }
    </script>
</body>
</html>