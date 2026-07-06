<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crete Discovery - Crete (Chania), Greece | TravelNest</title>
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <link rel="stylesheet" href="../../styles/styles.css">
    <script src="../../script.js"></script>
    <style>
        /* Additional styles for package details page */
        .package-hero {
            height: 60vh;
            margin-bottom: 0;
            position: relative;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                        url('../../images/countries/greece/Crete.jpg') center/cover;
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

    <!-- Back Button -->
    <button class="back-btn" onclick="window.history.back()" title="Go Back">
        <i class="fas fa-arrow-left"></i>
    </button>

    <!-- Package Hero Section -->
    <section class="package-hero">
        <div class="package-hero-content">
            <h1>Crete Discovery</h1>
            <p><i class="fas fa-map-marker-alt"></i> Crete (Chania), Greece • 6 Days / 5 Nights</p>
        </div>
    </section>

    <!-- Package Navigation Tabs -->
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

    <!-- Package Content -->
    <section class="package-content">
        <div class="container">
            <!-- Itinerary Tab -->
            <div id="itinerary" class="tab-content active">
                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">1</div>
                        <div>
                            <h3>Arrival & Chania Old Town</h3>
                            <p>Welcome to Crete - Venetian Harbor & Turkish Quarter</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Airport Pickup & Hotel Check-in</h4>
                                <p>Arrive at Chania Airport. Private transfer to your hotel in the historic old town. Check-in and welcome refreshment.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Venetian Harbor Walk</h4>
                                <p>Stroll around the picturesque Venetian harbor with its iconic lighthouse and traditional fishing boats.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:30</div>
                            <div class="activity-details">
                                <h4>Old Town Exploration</h4>
                                <p>Wander through the narrow cobblestone streets, visit the Turkish Quarter and admire Ottoman architecture.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:30</div>
                            <div class="activity-details">
                                <h4>Sunset Dinner at Harbor</h4>
                                <p>Traditional Cretan dinner at a waterfront taverna with fresh seafood and local wines.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">2</div>
                        <div>
                            <h3>Samaria Gorge Adventure</h3>
                            <p>Europe's Longest Gorge Hiking Experience</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">06:00</div>
                            <div class="activity-details">
                                <h4>Early Morning Departure</h4>
                                <p>Transfer to Omalos Plateau, starting point of the famous Samaria Gorge hike. Breakfast at mountain café.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">08:30</div>
                            <div class="activity-details">
                                <h4>Samaria Gorge Hike</h4>
                                <p>16km hike through the National Park, passing through the narrowest point called "Iron Gates" and ancient ruins.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Agia Roumeli Village</h4>
                                <p>Reach the coastal village at the end of the gorge. Lunch and relaxation at the black pebble beach.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Boat to Hora Sfakion</h4>
                                <p>Scenic boat ride along the southern coast to Hora Sfakion village, enjoying Mediterranean views.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:30</div>
                            <div class="activity-details">
                                <h4>Return to Chania</h4>
                                <p>Bus transfer back to Chania. Rest and recovery after the adventurous day.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">3</div>
                        <div>
                            <h3>Balos Lagoon & Gramvousa</h3>
                            <p>Paradise Lagoon & Pirate Island Adventure</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">07:30</div>
                            <div class="activity-details">
                                <h4>Departure to Kissamos</h4>
                                <p>Transfer to Kissamos port for the boat excursion to one of the world's most beautiful lagoons.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Boat to Gramvousa Island</h4>
                                <p>Cruise to the historic pirate island with its Venetian fortress perched on a rocky cliff.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:30</div>
                            <div class="activity-details">
                                <h4>Gramvousa Fortress Exploration</h4>
                                <p>Hike up to the 16th-century fortress ruins and enjoy panoramic views of the Aegean Sea.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Balos Lagoon</h4>
                                <p>Visit the world-famous lagoon with its turquoise waters, pink sand beaches, and exotic landscape.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Swimming & Beach Time</h4>
                                <p>Free time for swimming, snorkeling, and relaxing in this tropical paradise setting.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>Return to Chania</h4>
                                <p>Boat return to Kissamos and transfer back to Chania. Evening at leisure.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">4</div>
                        <div>
                            <h3>Minoan Palace & Wine Tasting</h3>
                            <p>Ancient Civilizations & Local Flavors</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Knossos Palace Tour</h4>
                                <p>Visit Europe's oldest city and the center of Minoan civilization. Explore the reconstructed palace with frescoes and throne room.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Heraklion Archaeological Museum</h4>
                                <p>Discover Minoan artifacts including the famous Snake Goddess figurine and intricate pottery.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Traditional Cretan Lunch</h4>
                                <p>Authentic meal at a local taverna featuring lamb, dakos, and other Cretan specialties.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Boutari Winery Visit</h4>
                                <p>Tour the vineyards and wine cellars, learning about indigenous grape varieties and wine-making traditions.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:30</div>
                            <div class="activity-details">
                                <h4>Wine Tasting Session</h4>
                                <p>Taste premium Cretan wines including Vidiano, Kotsifali, and Mandilaria paired with local cheeses.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Return to Chania</h4>
                                <p>Drive back to Chania through the scenic countryside and mountain villages.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">5</div>
                        <div>
                            <h3>Traditional Villages & Crafts</h3>
                            <p>Mountain Villages & Artisan Workshops</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>Archanes Village</h4>
                                <p>Visit this award-winning traditional village known for its preserved architecture and wine production.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>Pottery Workshop</h4>
                                <p>Hands-on experience creating traditional Cretan ceramics with local artisans using ancient techniques.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Mountain Village Lunch</h4>
                                <p>Homemade meal at a family-run taverna with ingredients from their own garden and farm.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Olive Oil Mill Tour</h4>
                                <p>Learn about traditional olive oil production and taste different varieties of extra virgin olive oil.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:30</div>
                            <div class="activity-details">
                                <h4>Rethymno Old Town</h4>
                                <p>Explore the well-preserved Venetian and Ottoman architecture in this UNESCO World Heritage candidate city.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Farewell Dinner</h4>
                                <p>Celebration dinner at a rooftop restaurant overlooking Rethymno harbor with live traditional music.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">6</div>
                        <div>
                            <h3>Departure</h3>
                            <p>Last Morning & Airport Transfer</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Hotel Check-out</h4>
                                <p>Late check-out and final packing. Store luggage at hotel if needed.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>Souvenir Shopping</h4>
                                <p>Last-minute shopping for Cretan products, olive oil, herbs, and traditional crafts.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Airport Transfer</h4>
                                <p>Private transfer to Chania Airport for your departure flight.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Room Types Tab -->
            <div id="rooms" class="tab-content">
                <div class="section-header">
                    <h2>Choose Your Perfect Accommodation</h2>
                    <p>Select from our carefully curated room types for the ultimate Crete experience</p>
                </div>
                <div class="room-types-grid">
                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 0</div>
                        </div>
                        <div class="room-content">
                            <h3>Traditional Stone Room</h3>
                            <p>Authentic Cretan accommodation in a restored stone building with traditional décor and modern comfort.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>Queen Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-wifi"></i>
                                    <span>Free WiFi</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-tv"></i>
                                    <span>Cable TV</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-snowflake"></i>
                                    <span>Air Conditioning</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Stone Bathroom</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-coffee"></i>
                                    <span>Greek Coffee Set</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 32 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1590490360182-c33d57733427?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 600</div>
                        </div>
                        <div class="room-content">
                            <h3>Harbor View Suite</h3>
                            <p>Elegant suite overlooking the historic Venetian harbor with luxury amenities and spacious terrace.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-couch"></i>
                                    <span>Seating Area</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-water"></i>
                                    <span>Harbor View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-door-open"></i>
                                    <span>Private Terrace</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-glass-cheers"></i>
                                    <span>Welcome Drinks</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Marble Bathroom</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 55 sqm | <strong>Occupancy:</strong> 2 Adults + 1 Child</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 1000</div>
                        </div>
                        <div class="room-content">
                            <h3>Venetian Mansion Suite</h3>
                            <p>Luxurious suite in a restored Venetian mansion with period furniture and panoramic sea views.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-home"></i>
                                    <span>Separate Living Room</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-utensils"></i>
                                    <span>Kitchenette</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-hot-tub"></i>
                                    <span>Jacuzzi</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-concierge-bell"></i>
                                    <span>Butler Service</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-car"></i>
                                    <span>Private Transfers</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 85 sqm | <strong>Occupancy:</strong> 4 Adults</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Tab -->
            <div id="booking" class="tab-content">
                <div class="booking-section">
                    <div class="booking-header">
                        <div class="booking-price">RM 4,599</div>
                        <div class="booking-price-note">per person (twin sharing)</div>
                    </div>
                    <div class="booking-content">
                        <h3>Select Your Departure Date</h3>
                        <div class="departure-dates">
                            <div class="date-option" data-date="2025-04-20" data-price="4599">
                                <div class="date-month">April</div>
                                <div class="date-day">20-25</div>
                                <div class="date-availability">8 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-05-18" data-price="4899">
                                <div class="date-month">May</div>
                                <div class="date-day">18-23</div>
                                <div class="date-availability">10 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-06-15" data-price="5199">
                                <div class="date-month">June</div>
                                <div class="date-day">15-20</div>
                                <div class="date-availability">12 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-07-13" data-price="5499">
                                <div class="date-month">July</div>
                                <div class="date-day">13-18</div>
                                <div class="date-availability">6 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-08-10" data-price="5299">
                                <div class="date-month">August</div>
                                <div class="date-day">10-15</div>
                                <div class="date-availability">8 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-09-14" data-price="4799">
                                <div class="date-month">September</div>
                                <div class="date-day">14-19</div>
                                <div class="date-availability">14 seats available</div>
                            </div>
                        </div>

                        <h3>Booking Details</h3>
                        <div class="booking-form">
                            <div class="form-group">
                                <select id="room-type">
                                    <option value="stone">Traditional Stone Room (+RM 0)</option>
                                    <option value="harbor">Harbor View Suite (+RM 600)</option>
                                    <option value="mansion">Venetian Mansion Suite (+RM 1000)</option>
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
                                <span id="base-price">RM 9,198</span>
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
                                <span id="service-tax">RM 552</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total Amount</span>
                                <span id="total-price">RM 9,750</span>
                            </div>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Package Includes:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>5 nights accommodation with daily breakfast</li>
                                <li>Return airport transfers and all transportation</li>
                                <li>Samaria Gorge hiking excursion with guide</li>
                                <li>Balos Lagoon and Gramvousa boat trip</li>
                                <li>Knossos Palace and Archaeological Museum tours</li>
                                <li>Wine tasting at Boutari Winery</li>
                                <li>Traditional pottery workshop experience</li>
                                <li>All entrance fees and guided tours</li>
                                <li>Travel insurance coverage</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Not Included:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>International flights to/from Athens/Crete</li>
                                <li>Lunches and dinners not specified</li>
                                <li>Personal expenses and shopping</li>
                                <li>Optional activities and excursions</li>
                                <li>Tips for guides and drivers</li>
                                <li>Drinks during meals (unless specified)</li>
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
            packageName: 'Crete Discovery (Chania)',
            defaultPrice: 4599,
            roomUpgrades: {
                'stone': 0,
                'harbor': 600,
                'mansion': 1000
            },
            paymentPageUrl: '../../payment.php'
        };
    </script>
    <?php
        include '../../Include/footer.php';
    ?>
</body>
</html>
