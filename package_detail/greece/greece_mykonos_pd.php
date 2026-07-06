<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mykonos Getaway - Mykonos, Greece | TravelNest</title>
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <link rel="stylesheet" href="../../styles/styles.css">
    <script src="../../script.js"></script>
    <style>
        
        .package-hero {
            height: 60vh;
            margin-bottom: 0;
            position: relative;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                        url('../../images/countries/greece/Mykonos.jpg') center/cover;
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
            <h1>Mykonos Getaway</h1>
            <p><i class="fas fa-map-marker-alt"></i> Mykonos, Greece • 4 Days / 3 Nights</p>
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
                            <h3>Arrival & Mykonos Town</h3>
                            <p>Welcome to the Cyclades - Windmills & Little Venice</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Airport Pickup & Hotel Check-in</h4>
                                <p>Arrive at Mykonos Airport. Private transfer to your boutique hotel in Mykonos Town (Chora). Check-in and welcome drink.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Famous Windmills Tour</h4>
                                <p>Visit the iconic 16th-century windmills overlooking the town and harbor. Perfect photo opportunity with sunset views.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:30</div>
                            <div class="activity-details">
                                <h4>Little Venice Stroll</h4>
                                <p>Walk through the charming district where colorful houses are built right on the water's edge, resembling Venice.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:30</div>
                            <div class="activity-details">
                                <h4>Traditional Greek Dinner</h4>
                                <p>Authentic Greek cuisine at a seaside taverna with fresh seafood, ouzo, and traditional music.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">2</div>
                        <div>
                            <h3>Beach Day & Delos Island</h3>
                            <p>Ancient History & Paradise Beaches</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Delos Island Excursion</h4>
                                <p>Ferry to UNESCO World Heritage Delos Island, birthplace of Apollo and Artemis in Greek mythology.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:30</div>
                            <div class="activity-details">
                                <h4>Ancient Ruins Tour</h4>
                                <p>Guided tour of the archaeological site including the Terrace of Lions, ancient theater, and residential quarters.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Return & Psarou Beach</h4>
                                <p>Return to Mykonos and head to famous Psarou Beach for swimming and sunbathing on golden sands.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Beach Club Experience</h4>
                                <p>Relax at an upscale beach club with cocktails, DJ music, and Mediterranean atmosphere.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">20:00</div>
                            <div class="activity-details">
                                <h4>Sunset Dinner</h4>
                            <p>Romantic dinner at a clifftop restaurant overlooking the Aegean Sea.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">3</div>
                        <div>
                            <h3>Island Exploration & Culture</h3>
                            <p>Hidden Beaches & Local Traditions</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>Ano Mera Village Visit</h4>
                                <p>Explore the traditional inland village, visit Panagia Tourliani Monastery with its beautiful marble bell tower.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Elia Beach</h4>
                                <p>Relax at one of Mykonos' largest and most organized beaches with crystal-clear waters and water sports.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Traditional Lunch</h4>
                                <p>Authentic Greek meal at a family-run taverna with homemade specialties and local wines.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Armenistis Lighthouse</h4>
                                <p>Visit the historic lighthouse with panoramic views over the Aegean and neighboring islands.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Shopping in Chora</h4>
                                <p>Browse designer boutiques and local craft shops in the winding streets of Mykonos Town.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">21:00</div>
                            <div class="activity-details">
                                <h4>Farewell Beach Party</h4>
                                <p>Experience Mykonos nightlife at a famous beach bar with cocktails and music under the stars.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">4</div>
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
                                <h4>Last-minute Shopping</h4>
                                <p>Final shopping for souvenirs, local products, and gifts in Mykonos Town.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Airport Transfer</h4>
                                <p>Private transfer to Mykonos Airport for your departure flight.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Room Types Tab -->
            <div id="rooms" class="tab-content">
                <div class="section-header">
                    <h2>Choose Your Perfect Accommodation</h2>
                    <p>Select from our carefully curated room types for the ultimate Mykonos experience</p>
                </div>
                <div class="room-types-grid">
                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 0</div>
                        </div>
                        <div class="room-content">
                            <h3>Classic Boutique Room</h3>
                            <p>Charming Cycladic-style room with traditional white and blue décor and modern amenities.</p>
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
                                    <span>Satellite TV</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-snowflake"></i>
                                    <span>Air Conditioning</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Marble Bathroom</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-door-open"></i>
                                    <span>Private Balcony</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 28 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1590490360182-c33d57733427?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 500</div>
                        </div>
                        <div class="room-content">
                            <h3>Sea View Suite</h3>
                            <p>Spacious suite with panoramic Aegean Sea views and elegant Greek island furnishings.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-couch"></i>
                                    <span>Sitting Area</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-water"></i>
                                    <span>Sea View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-door-open"></i>
                                    <span>Large Terrace</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-glass-cheers"></i>
                                    <span>Mini Bar</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-hot-tub"></i>
                                    <span>Jacuzzi Tub</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 45 sqm | <strong>Occupancy:</strong> 2 Adults + 1 Child</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 900</div>
                        </div>
                        <div class="room-content">
                            <h3>Luxury Villa</h3>
                            <p>Private villa with infinity pool, outdoor dining area, and breathtaking sunset views.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-swimming-pool"></i>
                                    <span>Infinity Pool</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-utensils"></i>
                                    <span>Full Kitchen</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-spa"></i>
                                    <span>Outdoor Shower</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-concierge-bell"></i>
                                    <span>Concierge Service</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-car"></i>
                                    <span>Private Transfer</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 75 sqm | <strong>Occupancy:</strong> 4 Adults</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Tab -->
            <div id="booking" class="tab-content">
                <div class="booking-section">
                    <div class="booking-header">
                        <div class="booking-price">RM 3,199</div>
                        <div class="booking-price-note">per person (twin sharing)</div>
                    </div>
                    <div class="booking-content">
                        <h3>Select Your Departure Date</h3>
                        <div class="departure-dates">
                            <div class="date-option" data-date="2025-05-20" data-price="3199">
                                <div class="date-month">May</div>
                                <div class="date-day">20-23</div>
                                <div class="date-availability">8 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-06-17" data-price="3499">
                                <div class="date-month">June</div>
                                <div class="date-day">17-20</div>
                                <div class="date-availability">12 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-07-15" data-price="3799">
                                <div class="date-month">July</div>
                                <div class="date-day">15-18</div>
                                <div class="date-availability">6 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-08-12" data-price="3599">
                                <div class="date-month">August</div>
                                <div class="date-day">12-15</div>
                                <div class="date-availability">9 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-09-16" data-price="3099">
                                <div class="date-month">September</div>
                                <div class="date-day">16-19</div>
                                <div class="date-availability">14 seats available</div>
                            </div>
                        </div>

                        <h3>Booking Details</h3>
                        <div class="booking-form">
                            <div class="form-group">
                                <select id="room-type">
                                    <option value="classic">Classic Boutique Room (+RM 0)</option>
                                    <option value="seaview">Sea View Suite (+RM 500)</option>
                                    <option value="villa">Luxury Villa (+RM 900)</option>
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
                                <span id="base-price">RM 6,398</span>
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
                                <span id="service-tax">RM 384</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total Amount</span>
                                <span id="total-price">RM 6,782</span>
                            </div>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Package Includes:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>3 nights accommodation with daily breakfast</li>
                                <li>Return airport transfers</li>
                                <li>Delos Island excursion with guided tour</li>
                                <li>Traditional windmills and Little Venice tour</li>
                                <li>All entrance fees to attractions</li>
                                <li>Welcome dinner and farewell beach party</li>
                                <li>Professional English-speaking guide</li>
                                <li>Travel insurance coverage</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Not Included:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>International flights to/from Athens/Mykonos</li>
                                <li>Meals not specified in itinerary</li>
                                <li>Personal expenses and shopping</li>
                                <li>Optional water sports and activities</li>
                                <li>Tips for guides and drivers</li>
                                <li>Beach club entrance fees</li>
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
            packageName: 'Mykonos Getaway',
            defaultPrice: 3199,
            roomUpgrades: {
                'classic': 0,
                'seaview': 500,
                'villa': 900
            },
            paymentPageUrl: '../../payment.php'
        };
    </script>
    <?php
        include '../../Include/footer.php';
    ?>
</body>
</html>
