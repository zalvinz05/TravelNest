<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Osaka Food & Fun | TravelNest</title>
    <link rel="stylesheet" href="../../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <script src="../../script.js"></script> 
    <style>
        .package-hero {
            height: 60vh;
            margin-bottom: 0;
            position: relative;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                        url('../../images/countries/japan/osaka.jpg') center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
        }
    </style>
</head>
<body>
    <?php
        include '../../Include/header.php';
    ?>

    <button class="back-btn" onclick="window.history.back()" title="Go Back">
        <i class="fas fa-arrow-left"></i>
    </button>

    <section class="package-hero">
        <div class="package-hero-content">
            <h1>Osaka Food & Fun</h1>
            <p><i class="fas fa-map-marker-alt"></i> Osaka, Japan 4 Days / 3 Nights</p>
        </div>
    </section>

    <nav class="package-nav">
        <div class="package-nav-container">
            <div class="package-nav-tabs">
                <button class="package-nav-tab active" data-tab="itinerary">
                    <i class="fas fa-route"></i> Itinerary
                </button>
                <button class="package-nav-tab" data-tab="rooms">
                    <i class="fas fa-bed"></i> Room Types Available
                </button>
                <button class="package-nav-tab" data-tab="booking">
                    <i class="fas fa-calendar-check"></i> Book Now
                </button>
            </div>
        </div>
    </nav>

    <section class="package-content">
        <div class="container">
            <div id="itinerary" class="tab-content active">
                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">1</div>
                        <div>
                            <h3>Arrival in Osaka & Castle District</h3>
                            <p>Welcome to Japan's Kitchen</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Airport Transfer & Hotel Check-in</h4>
                                <p>Arrive at Kansai International Airport (KIX). Take the Nankai Express to Osaka and check into your hotel in the vibrant city center.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:30</div>
                            <div class="activity-details">
                                <h4>Osaka Castle</h4>
                                <p>Visit the iconic Osaka Castle, one of Japan's most famous landmarks, and explore its museum showcasing the history of the city and samurai culture.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Dotonbori Food Street</h4>
                                <p>Experience Osaka's famous food scene at Dotonbori. Try local specialties like takoyaki (octopus balls), okonomiyaki (savory pancakes), and kushikatsu (fried skewers).</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">2</div>
                        <div>
                            <h3>Universal Studios Japan Adventure</h3>
                            <p>Thrills, Magic, and Movie Magic</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Universal Studios Japan</h4>
                                <p>Spend the full day at Universal Studios Japan. Experience the Wizarding World of Harry Potter, Super Nintendo World, and exciting rides based on popular movies.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:30</div>
                            <div class="activity-details">
                                <h4>Theme Park Lunch</h4>
                                <p>Enjoy lunch at one of the themed restaurants inside Universal Studios, featuring character-themed meals and unique Japanese fusion cuisine.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Super Nintendo World</h4>
                                <p>Explore the colorful world of Mario and friends with interactive attractions, collect coins using your Power-Up Band, and enjoy the immersive Nintendo experience.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Dinner at CityWalk</h4>
                                <p>End your day with dinner at Universal CityWalk, featuring a variety of restaurants and entertainment options just outside the park.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">3</div>
                        <div>
                            <h3>Kuromon Market & Traditional Districts</h3>
                            <p>Culinary Adventures and Cultural Exploration</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>Kuromon Ichiba Market</h4>
                                <p>Start your day at "Osaka's Kitchen" - explore this 600-meter long market street filled with fresh seafood, wagyu beef, tropical fruits, and local delicacies.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Sumiyoshi Taisha Shrine</h4>
                                <p>Visit one of Japan's oldest shrines, known for its unique architectural style and beautiful vermillion-lacquered buildings set in peaceful surroundings.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:30</div>
                            <div class="activity-details">
                                <h4>Shinsekai District</h4>
                                <p>Explore the retro district of Shinsekai with its iconic Tsutenkaku Tower. Experience the old-school Osaka atmosphere and try kushikatsu at traditional establishments.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Osaka Bay Area</h4>
                                <p>Visit the modern waterfront area, take a ride on the Tempozan Ferris Wheel, and enjoy dinner with views of Osaka Bay at one of the bayside restaurants.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">4</div>
                        <div>
                            <h3>Shopping & Departure</h3>
                            <p>Last-Minute Souvenirs and Sayonara</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Shinsaibashi Shopping District</h4>
                                <p>Explore Osaka's premier shopping area with everything from high-end boutiques to quirky local stores. Don't miss the covered Shinsaibashi-suji shopping street.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Amerikamura (American Village)</h4>
                                <p>Discover Osaka's youth culture hub filled with vintage shops, trendy cafes, street art, and unique fashion boutiques popular with young locals.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:30</div>
                            <div class="activity-details">
                                <h4>Final Food Experience</h4>
                                <p>Enjoy one last authentic Osaka meal, perhaps trying Osaka-style sushi or visiting a traditional kissaten (coffee shop) for a nostalgic Japanese coffee experience.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:30</div>
                            <div class="activity-details">
                                <h4>Transfer to Kansai Airport (KIX)</h4>
                                <p>Take the Nankai Express from Osaka to Kansai Airport for your departure flight, carrying unforgettable memories of Japan's food capital.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="rooms" class="tab-content">
                <div class="section-header">
                    <h2>Choose Your Perfect Accommodation</h2>
                    <p>Select from our carefully curated room types for the ultimate Osaka experience</p>
                </div>
                <div class="room-types-grid">
                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 0</div>
                        </div>
                        <div class="room-content">
                            <h3>Standard Twin Room</h3>
                            <p>A comfortable and modern room perfectly located for exploring Osaka's attractions.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>Twin Beds</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-wifi"></i>
                                    <span>Free WiFi</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-city"></i>
                                    <span>City View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-snowflake"></i>
                                    <span>Air Conditioning</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Ensuite Bathroom</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-tv"></i>
                                    <span>Smart TV</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 25 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1594563703937-fdc640497dcd?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 450</div>
                        </div>
                        <div class="room-content">
                            <h3>Superior Room with Osaka Castle View</h3>
                            <p>An upgraded room with stunning views of Osaka Castle and the city skyline.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>Queen Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-eye"></i>
                                    <span>Castle View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-door-open"></i>
                                    <span>Balcony</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-glass-cheers"></i>
                                    <span>Mini Bar</span>
                                </div>
                                 <div class="room-feature">
                                    <i class="fas fa-tshirt"></i>
                                    <span>Japanese Yukata</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Rain Shower</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 35 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.squarespace-cdn.com/content/v1/52ccee75e4b00bc0dba03f46/1526300985834-9XKOR05BGMMHKQ5P1S3Y/image-asset.jpeg')">
                            <div class="room-price">+RM 950</div>
                        </div>
                        <div class="room-content">
                            <h3>Executive Suite with Bay View</h3>
                            <p>A luxurious suite with panoramic views of Osaka Bay and premium amenities.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-water"></i>
                                    <span>Bay View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-couch"></i>
                                    <span>Separate Living Area</span>
                                </div>
                                 <div class="room-feature">
                                    <i class="fas fa-hot-tub"></i>
                                    <span>Jetted Bathtub</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-coffee"></i>
                                    <span>Nespresso Machine</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-concierge-bell"></i>
                                    <span>Butler Service</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 65 sqm | <strong>Occupancy:</strong> 2 Adults + 2 Children</p>
                        </div>
                    </div>
                </div>
            </div>

            <div id="booking" class="tab-content">
                <div class="booking-section">
                    <div class="booking-header">
                        <div class="booking-price">RM 4,699</div>
                        <div class="booking-price-note">per person (twin sharing)</div>
                    </div>
                    <div class="booking-content">
                        <h3>Select Your Departure Date</h3>
                        <div class="departure-dates">
                            <div class="date-option" data-date="2025-03-15" data-price="4999">
                                <div class="date-month">March</div>
                                <div class="date-day">15-18</div>
                                <div class="date-availability">10 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-05-10" data-price="4699">
                                <div class="date-month">May</div>
                                <div class="date-day">10-13</div>
                                <div class="date-availability">14 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-07-22" data-price="5199">
                                <div class="date-month">July</div>
                                <div class="date-day">22-25</div>
                                <div class="date-availability">8 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-10-05" data-price="4899">
                                <div class="date-month">Oct</div>
                                <div class="date-day">5-8</div>
                                <div class="date-availability">12 seats available</div>
                            </div>
                             <div class="date-option" data-date="2025-12-18" data-price="4699">
                                <div class="date-month">Dec</div>
                                <div class="date-day">18-21</div>
                                <div class="date-availability">16 seats available</div>
                            </div>
                        </div>

                        <h3>Booking Details</h3>
                        <div class="booking-form">
                            <div class="form-group">
                                <select id="room-type">
                                    <option value="standard">Standard Twin Room (+RM 0)</option>
                                    <option value="superior">Superior Room (+RM 450)</option>
                                    <option value="executive">Executive Suite with Bay View (+RM 950)</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Number of Adults (Max: 10)</label>
                                <div class="quantity-input">
                                    <button type="button" onclick="changeQuantity('adults', -1)">-</button>
                                    <input type="number" id="adults" value="2" min="1" max="10" readonly>
                                    <button type="button" onclick="changeQuantity('adults', 1)">+</button>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Number of Children (Max: 10)</label>
                                <div class="quantity-input">
                                    <button type="button" onclick="changeQuantity('children', -1)">-</button>
                                    <input type="number" id="children" value="0" min="0" max="10" readonly>
                                    <button type="button" onclick="changeQuantity('children', 1)">+</button>
                                </div>
                            </div>
                            <div class="form-group">
                                <input type="text" placeholder="Special Requests" id="special-requests">
                            </div>
                        </div>

                        <div class="booking-summary">
                            <div class="summary-row">
                                <span>Base Package (2 Adults)</span>
                                <span id="base-price">RM 9,398</span>
                            </div>
                            <div class="summary-row">
                                <span>Room Upgrade</span>
                                <span id="room-upgrade">RM 0</span>
                            </div>
                            <div class="summary-row">
                                <span>Additional Adults</span>
                                <span id="adult-fee">RM 0</span>
                            </div>
                            <div class="summary-row">
                                <span>Children</span>
                                <span id="child-fee">RM 0</span>
                            </div>
                            <div class="summary-row">
                                <span>Service Tax (6%)</span>
                                <span id="service-tax">RM 564</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total Amount</span>
                                <span id="total-price">RM 9,962</span>
                            </div>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Package Includes:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>3 nights accommodation with daily breakfast</li>
                                <li>Return Kansai Airport transfers (Nankai Express)</li>
                                <li>Universal Studios Japan 1-Day Pass</li>
                                <li>Osaka Metro 3-Day Pass</li>
                                <li>English-speaking guide for food tours</li>
                                <li>Dotonbori food walking tour</li>
                                <li>Travel insurance coverage</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Not Included:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>International flights to/from Osaka (KIX)</li>
                                <li>Lunches and dinners (unless specified)</li>
                                <li>Personal expenses and optional activities</li>
                                <li>Universal Studios Express Passes</li>
                                <li>Tips for guides and drivers</li>
                                <li>Visa fees (if applicable)</li>
                            </ul>
                        </div>

                        <button class="btn-book" onclick="handleBooking()">
                            <i class="fas fa-plane"></i> Book This Package
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
            window.packageDetailConfig = {
            packageName: 'Osaka Food & Fun',
            defaultPrice: 4699,
            roomUpgrades: {
                'standard': 0,
                'superior': 450,
                'executive': 950
            },
            paymentPageUrl: '../../payment.php'
        };
    </script>
    <?php
        include '../../Include/footer.php';
    ?>
</body>
</html>