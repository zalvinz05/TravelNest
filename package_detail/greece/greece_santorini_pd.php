<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Santorini Escape - Santorini, Greece | TravelNest</title>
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
                        url('../../images/countries/greece/Santorini.jpg') center/cover;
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
            <h1>Santorini Escape</h1>
            <p><i class="fas fa-map-marker-alt"></i> Santorini, Greece • 5 Days / 4 Nights</p>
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
                            <h3>Arrival & Fira Town</h3>
                            <p>Welcome to the Aegean - Settling into island life</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Airport Pickup & Hotel Check-in</h4>
                                <p>Arrive at Santorini (Thira) Airport. Private transfer to your 4-star hotel in Fira. Check-in and refresh.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>Leisurely Stroll in Fira</h4>
                                <p>Wander through the narrow streets of Fira town, browse local boutiques and enjoy views over the caldera.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:30</div>
                            <div class="activity-details">
                                <h4>Welcome Dinner</h4>
                                <p>Sample traditional Greek cuisine at a rooftop restaurant overlooking the Aegean sunset.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">2</div>
                        <div>
                            <h3>Oia Exploration & Sunset</h3>
                            <p>Discover iconic blue domes and breathtaking vistas</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Scenic Drive to Oia</h4>
                                <p>Travel to the picturesque village of Oia with stops at charming viewpoints along the way.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>Explore Oia Town</h4>
                                <p>Wander through cobblestone lanes, visit art galleries and sample local delicacies.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Sunset Viewing at Oia Castle</h4>
                                <p>Experience the world-famous Santorini sunset from the ruins of Oia Castle.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Dinner in Oia</h4>
                                <p>Dine at a cliffside tavern, savouring fresh seafood and local wines.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">3</div>
                        <div>
                            <h3>Caldera Cruise & Hot Springs</h3>
                            <p>Set sail on the Aegean and discover volcanic wonders</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Catamaran Cruise</h4>
                                <p>Board a luxury catamaran for a daytime cruise around the caldera, passing by Red Beach and White Beach.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Volcano & Hot Springs</h4>
                                <p>Stop at the volcanic island of Nea Kameni for a guided hike, then swim in the warm waters of the hot springs.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Sunset Dinner on Board</h4>
                                <p>Enjoy a fresh barbeque dinner on deck while watching the sun dip below the horizon.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">4</div>
                        <div>
                            <h3>Ancient Akrotiri & Wine Tasting</h3>
                            <p>History and flavours of Santorini</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>Akrotiri Archaeological Site</h4>
                                <p>Guided tour of the Bronze Age settlement preserved in volcanic ash, often called the "Greek Pompeii".</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Perissa Beach Leisure</h4>
                                <p>Relax on the black sand beach of Perissa, swim in the Aegean and enjoy lunch at a beachfront café.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Wine Tasting Tour</h4>
                                <p>Visit a local winery to taste Santorini's unique Assyrtiko wines and learn about centuries-old viniculture.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Dinner at Pyrgos</h4>
                                <p>Enjoy a final island dinner in the medieval village of Pyrgos with panoramic night views.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">5</div>
                        <div>
                            <h3>Departure</h3>
                            <p>Farewell to Santorini</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Hotel Check-out</h4>
                                <p>Relaxed morning and check-out from the hotel. Free time for last-minute shopping.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Transfer to Airport</h4>
                                <p>Private transfer to Santorini Airport for your onward journey.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Room Types Tab -->
            <div id="rooms" class="tab-content">
                <div class="section-header">
                    <h2>Choose Your Perfect Accommodation</h2>
                    <p>Select from our carefully curated room types for the ultimate Santorini experience</p>
                </div>
                <div class="room-types-grid">
                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://imerovigli-hotels.com/imagebank/santorini-imerovigli-honeymoon-caldera0249_b.jpg')">
                            <div class="room-price">+RM 0</div>
                        </div>
                        <div class="room-content">
                            <h3>Classic Caldera View</h3>
                            <p>Elegant room with panoramic caldera views and modern amenities.</p>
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
                                    <span>Flat-screen TV</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-snowflake"></i>
                                    <span>Air Conditioning</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Rain Shower</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-mug-hot"></i>
                                    <span>Coffee/Tea</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 28 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 450</div>
                        </div>
                        <div class="room-content">
                            <h3>Superior Sea View</h3>
                            <p>Spacious room with private balcony and sweeping sea vistas.</p>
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
                                    <span>Sea View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-door-open"></i>
                                    <span>Private Balcony</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Bathtub</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-glass-cheers"></i>
                                    <span>Mini Bar</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 38 sqm | <strong>Occupancy:</strong> 2 Adults + 1 Child</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://www.weseektravel.com/wp-content/uploads/2023/02/Athina-Luxury-Suites.jpeg')">
                            <div class="room-price">+RM 900</div>
                        </div>
                        <div class="room-content">
                            <h3>Honeymoon Suite</h3>
                            <p>Luxurious suite with private plunge pool and romantic touches.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-swimming-pool"></i>
                                    <span>Private Pool</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-utensils"></i>
                                    <span>Kitchenette</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-spa"></i>
                                    <span>Outdoor Shower</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-heart"></i>
                                    <span>Romantic Decor</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-car"></i>
                                    <span>Airport Transfer</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 52 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Tab -->
            <div id="booking" class="tab-content">
                <div class="booking-section">
                    <div class="booking-header">
                        <div class="booking-price">RM 3,499</div>
                        <div class="booking-price-note">per person (twin sharing)</div>
                    </div>
                    <div class="booking-content">
                        <h3>Select Your Departure Date</h3>
                        <div class="departure-dates">
                            <div class="date-option" data-date="2025-04-05" data-price="3499">
                                <div class="date-month">April</div>
                                <div class="date-day">5‑9</div>
                                <div class="date-availability">8 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-05-10" data-price="3599">
                                <div class="date-month">May</div>
                                <div class="date-day">10‑14</div>
                                <div class="date-availability">12 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-06-14" data-price="3699">
                                <div class="date-month">June</div>
                                <div class="date-day">14‑18</div>
                                <div class="date-availability">6 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-07-19" data-price="3799">
                                <div class="date-month">July</div>
                                <div class="date-day">19‑23</div>
                                <div class="date-availability">10 seats available</div>
                            </div>
                        </div>
                        <h3>Booking Details</h3>
                        <div class="booking-form">
                            <div class="form-group">
                                <select id="room-type">
                                    <option value="classic">Classic Caldera View (+RM 0)</option>
                                    <option value="superior">Superior Sea View (+RM 450)</option>
                                    <option value="honeymoon">Honeymoon Suite (+RM 900)</option>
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
                                <span id="base-price">RM 6,998</span>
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
                                <span id="service-tax">RM 420</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total Amount</span>
                                <span id="total-price">RM 7,418</span>
                            </div>
                        </div>
                        <div style="margin-bottom: 2rem;">
                            <h4>Package Includes:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>4 nights accommodation at 4‑star hotel with daily breakfast</li>
                                <li>Return airport transfers</li>
                                <li>Guided tours and entrance fees for all listed attractions</li>
                                <li>Luxury caldera cruise with onboard dinner</li>
                                <li>Wine tasting session at a local vineyard</li>
                                <li>All transportation during excursions</li>
                                <li>Travel insurance coverage</li>
                            </ul>
                        </div>
                        <div style="margin-bottom: 2rem;">
                            <h4>Not Included:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>International flights to/from Santorini</li>
                                <li>Meals not specified in itinerary</li>
                                <li>Personal expenses and shopping</li>
                                <li>Optional activities and excursions</li>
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
            packageName: 'Santorini Escape',
            defaultPrice: 3499,
            roomUpgrades: {
                'classic': 0,
                'superior': 450,
                'honeymoon': 900
            },
            paymentPageUrl: '../../payment.php'
        };
    </script>
    <?php
        include '../../Include/footer.php';
    ?>
</body>
</html>
