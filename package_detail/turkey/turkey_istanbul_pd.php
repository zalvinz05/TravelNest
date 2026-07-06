<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Istanbul Explorer - Istanbul, Turkey | TravelNest</title>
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
                        url('../../images/countries/turkey/Istanbul.jpg') center/cover;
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
            <h1>Istanbul Explorer</h1>
            <p><i class="fas fa-map-marker-alt"></i> Istanbul, Turkey • 5 Days / 4 Nights</p>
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
                            <h3>Arrival & Old City Introduction</h3>
                            <p>Welcome to Istanbul - The Bridge Between Continents</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Airport Pickup & Hotel Check-in</h4>
                                <p>Arrive at Istanbul Airport. Private transfer to your hotel in Sultanahmet district. Check-in and welcome Turkish delight.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>Sultanahmet Square Walk</h4>
                                <p>First glimpse of the historic peninsula, admiring the silhouettes of Hagia Sophia and Blue Mosque from the outside.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Arasta Bazaar Exploration</h4>
                                <p>Browse traditional Turkish handicrafts, carpets, and souvenirs in this charming covered bazaar behind the Blue Mosque.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:30</div>
                            <div class="activity-details">
                                <h4>Traditional Ottoman Dinner</h4>
                                <p>Welcome dinner at a historic Ottoman mansion with kebabs, mezes, and Turkish wines while enjoying folk music.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">2</div>
                        <div>
                            <h3>Byzantine & Ottoman Treasures</h3>
                            <p>Hagia Sophia, Blue Mosque & Topkapi Palace</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Hagia Sophia Museum</h4>
                                <p>Explore this architectural marvel that served as cathedral, mosque, and museum. Marvel at Byzantine mosaics and Ottoman calligraphy.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:30</div>
                            <div class="activity-details">
                                <h4>Blue Mosque (Sultan Ahmed Mosque)</h4>
                                <p>Visit the only mosque in the world with six minarets, famous for its blue Iznik tiles and magnificent dome.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Basilica Cistern</h4>
                                <p>Descend into the mysterious underground cistern with its 336 columns, including the famous Medusa head columns.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:30</div>
                            <div class="activity-details">
                                <h4>Turkish Lunch Break</h4>
                                <p>Traditional lunch at a local restaurant featuring döner kebab, pilaf, and fresh Turkish salad.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Topkapi Palace & Harem</h4>
                                <p>Tour the former Ottoman imperial palace, including the Treasury, Sacred Relics, and the intricate Harem quarters.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:30</div>
                            <div class="activity-details">
                                <h4>Gulhane Park Sunset</h4>
                                <p>Relaxing walk through the historic park with panoramic views of the Bosphorus and Golden Horn.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">3</div>
                        <div>
                            <h3>Bosphorus & Asian Side</h3>
                            <p>Two Continents Cruise & Üsküdar District</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>Bosphorus Cruise</h4>
                                <p>Full Bosphorus cruise from Europe to Asia, passing under suspension bridges and viewing waterfront palaces and fortresses.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Dolmabahçe Palace</h4>
                                <p>Visit the 19th-century palace with its crystal staircase, throne room, and the largest chandelier in the world.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:30</div>
                            <div class="activity-details">
                                <h4>Ferry to Asian Side</h4>
                                <p>Cross to the Asian continent via public ferry, enjoying tea and simit (Turkish bagel) with locals.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-details">
                                <h4>Üsküdar District Tour</h4>
                                <p>Explore the traditional Asian side of Istanbul, visiting Maiden's Tower area and enjoying authentic street food.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Çamlıca Hill</h4>
                                <p>Panoramic views of both European and Asian sides of Istanbul from the highest hill in the city.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Return to European Side</h4>
                                <p>Evening ferry return to Eminönü, experiencing the city lights reflecting on the Bosphorus waters.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">4</div>
                        <div>
                            <h3>Grand Bazaar & Galata</h3>
                            <p>Shopping Paradise & Modern Istanbul</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Grand Bazaar Adventure</h4>
                                <p>Navigate through 4,000 shops in one of the world's oldest covered markets. Learn bargaining techniques from local guides.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Turkish Carpet Workshop</h4>
                                <p>Hands-on experience learning traditional carpet weaving techniques and understanding different regional patterns.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Spice Bazaar (Egyptian Bazaar)</h4>
                                <p>Sensory journey through exotic spices, Turkish delight, dried fruits, and traditional Ottoman sweets.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:30</div>
                            <div class="activity-details">
                                <h4>Turkish Bath Experience</h4>
                                <p>Authentic hammam experience in a historic Ottoman bathhouse with traditional massage and relaxation.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>Galata Tower District</h4>
                                <p>Explore the trendy Beyoğlu district and climb the medieval Galata Tower for 360-degree city views.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Istiklal Street & Taksim</h4>
                                <p>Evening stroll down the famous pedestrian avenue with its historic tram, cafes, and vibrant nightlife.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">5</div>
                        <div>
                            <h3>Departure</h3>
                            <p>Final Discoveries & Airport Transfer</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Hotel Check-out</h4>
                                <p>Late check-out and luggage storage. Final packing and preparation for departure.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>Last-minute Shopping</h4>
                                <p>Final shopping opportunities for Turkish souvenirs, spices, Turkish coffee, and traditional handicrafts.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:30</div>
                            <div class="activity-details">
                                <h4>Farewell Turkish Coffee</h4>
                                <p>Traditional Turkish coffee experience at a historic coffeehouse with fortune telling from coffee grounds.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Airport Transfer</h4>
                                <p>Private transfer to Istanbul Airport for your departure flight with memories of this magical city.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Room Types Tab -->
            <div id="rooms" class="tab-content">
                <div class="section-header">
                    <h2>Choose Your Perfect Accommodation</h2>
                    <p>Select from our carefully curated room types for the ultimate Istanbul experience</p>
                </div>
                <div class="room-types-grid">
                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://www.wyndhamhotels.com/content/dam/property-images/en-us/hr/tr/others/istanbul/58103/58103_standard_double_5.jpg?downsize=630:*')">
                            <div class="room-price">+RM 0</div>
                        </div>
                        <div class="room-content">
                            <h3>Historic City Room</h3>
                            <p>Comfortable accommodation in the heart of Sultanahmet with traditional Turkish décor and modern amenities.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>Twin/Queen Beds</span>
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
                                    <span>Private Bathroom</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-coffee"></i>
                                    <span>Tea/Coffee Maker</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 28 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1590490360182-c33d57733427?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 400</div>
                        </div>
                        <div class="room-content">
                            <h3>Bosphorus View Suite</h3>
                            <p>Elegant suite with stunning views of the Bosphorus strait and luxury amenities for a memorable stay.</p>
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
                                    <span>Bosphorus View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-door-open"></i>
                                    <span>Private Balcony</span>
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
                            <p><strong>Size:</strong> 45 sqm | <strong>Occupancy:</strong> 2 Adults + 1 Child</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 800</div>
                        </div>
                        <div class="room-content">
                            <h3>Ottoman Palace Suite</h3>
                            <p>Luxurious suite decorated in Ottoman style with premium amenities and panoramic city views.</p>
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
                            <p><strong>Size:</strong> 75 sqm | <strong>Occupancy:</strong> 4 Adults</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Tab -->
            <div id="booking" class="tab-content">
                <div class="booking-section">
                    <div class="booking-header">
                        <div class="booking-price">RM 3,799</div>
                        <div class="booking-price-note">per person (twin sharing)</div>
                    </div>
                    <div class="booking-content">
                        <h3>Select Your Departure Date</h3>
                        <div class="departure-dates">
                            <div class="date-option" data-date="2025-03-15" data-price="3799">
                                <div class="date-month">March</div>
                                <div class="date-day">15-19</div>
                                <div class="date-availability">12 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-04-12" data-price="3999">
                                <div class="date-month">April</div>
                                <div class="date-day">12-16</div>
                                <div class="date-availability">8 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-05-10" data-price="4299">
                                <div class="date-month">May</div>
                                <div class="date-day">10-14</div>
                                <div class="date-availability">10 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-06-14" data-price="4499">
                                <div class="date-month">June</div>
                                <div class="date-day">14-18</div>
                                <div class="date-availability">6 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-09-13" data-price="4199">
                                <div class="date-month">September</div>
                                <div class="date-day">13-17</div>
                                <div class="date-availability">14 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-10-11" data-price="3899">
                                <div class="date-month">October</div>
                                <div class="date-day">11-15</div>
                                <div class="date-availability">16 seats available</div>
                            </div>
                        </div>

                        <h3>Booking Details</h3>
                        <div class="booking-form">
                            <div class="form-group">
                                <select id="room-type">
                                    <option value="historic">Historic City Room (+RM 0)</option>
                                    <option value="bosphorus">Bosphorus View Suite (+RM 400)</option>
                                    <option value="ottoman">Ottoman Palace Suite (+RM 800)</option>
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
                                <span id="base-price">RM 7,598</span>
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
                                <span id="service-tax">RM 456</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total Amount</span>
                                <span id="total-price">RM 8,054</span>
                            </div>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Package Includes:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>4 nights accommodation with daily breakfast</li>
                                <li>Return airport transfers and all transportation</li>
                                <li>Hagia Sophia and Blue Mosque guided tours</li>
                                <li>Topkapi Palace and Harem entrance with guide</li>
                                <li>Full Bosphorus cruise experience</li>
                                <li>Dolmabahçe Palace tour</li>
                                <li>Traditional Turkish bath (hammam) experience</li>
                                <li>Carpet weaving workshop</li>
                                <li>All entrance fees and guided tours</li>
                                <li>Travel insurance coverage</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Not Included:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>International flights to/from Istanbul</li>
                                <li>Lunches and dinners not specified</li>
                                <li>Personal expenses and shopping</li>
                                <li>Optional activities and excursions</li>
                                <li>Tips for guides and drivers</li>
                                <li>Drinks during meals (unless specified)</li>
                                <li>Visa fees (if required)</li>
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
            packageName: 'Istanbul Explorer',
            defaultPrice: 3799,
            roomUpgrades: {
                'historic': 0,
                'bosphorus': 400,
                'ottoman': 800
            },
            paymentPageUrl: '../../payment.php'
        };
    </script>
    <?php
        include '../../Include/footer.php';
    ?>
</body>
</html>