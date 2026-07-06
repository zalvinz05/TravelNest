<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mountain Escape - Swiss Alps, Switzerland | TravelNest</title>
    <!-- Include shared styles -->
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <link rel="stylesheet" href="../../styles/styles.css">
    <script src="../../script.js"></script>
    <style>
        /* Package Hero Section */
        .package-hero {
            height: 60vh;
            margin-bottom: 0;
            position: relative;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                        url('../../images/package/pic.swissalps.jpg') center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
        }

        /* Quantity input styles */
        .quantity-input {
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            border: 1px solid #ddd;
            border-radius: 6px;
            overflow: hidden;
            width: 150px;
            margin: 0 auto;
        }

        .quantity-input button {
            background: #f8f9fa;
            border: none;
            padding: 8px 12px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
            min-width: 40px;
        }

        .quantity-input button:hover {
            background: #e9ecef;
        }

        .quantity-input button:disabled {
            background: #f8f9fa;
            color: #ccc;
            cursor: not-allowed;
        }

        .quantity-input input {
            border: none;
            text-align: center;
            width: 60px;
            padding: 8px;
            font-size: 14px;
            background: white;
        }

        .quantity-input input:focus {
            outline: none;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #333;
            text-align: left;
        }
    </style>
</head>
<body>
    <?php
        // Include the header from the shared includes directory
        include '../../Include/header.php';
    ?>

    <!-- Back Button -->
    <button class="back-btn" onclick="window.history.back()" title="Go Back">
        <i class="fas fa-arrow-left"></i>
    </button>

    <!-- Package Hero Section -->
    <section class="package-hero">
        <div class="package-hero-content">
            <h1>Mountain Escape</h1>
            <p><i class="fas fa-map-marker-alt"></i> Swiss Alps, Switzerland • 5 Days / 4 Nights</p>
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
                <!-- Day 1 -->
                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">1</div>
                        <div>
                            <h3>Arrival & Lucerne Orientation</h3>
                            <p>Welcome to the Swiss Alps</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Arrival at Zurich Airport</h4>
                                <p>Meet your guide and enjoy a scenic transfer to Lucerne. Check into your mountain lodge.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Orientation Walk</h4>
                                <p>Stroll through charming Lucerne, visiting Chapel Bridge and the Old Town.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Welcome Dinner</h4>
                                <p>Enjoy a traditional Swiss dinner with views of Lake Lucerne.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Day 2 -->
                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">2</div>
                        <div>
                            <h3>Jungfraujoch Adventure</h3>
                            <p>Interlaken & the Top of Europe</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">07:00</div>
                            <div class="activity-details">
                                <h4>Breakfast & Transfer</h4>
                                <p>Depart early for Interlaken and board the train to Jungfraujoch.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Jungfraujoch Summit</h4>
                                <p>Ascend to the Top of Europe and marvel at spectacular alpine vistas.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Alpine Lunch</h4>
                                <p>Dine at a mountain restaurant with breathtaking views.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Snow Fun Park</h4>
                                <p>Try sledging or snow tubing at the glacier park.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Evening at Leisure</h4>
                                <p>Return to Interlaken and enjoy free time to explore the town.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Day 3 -->
                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">3</div>
                        <div>
                            <h3>Zermatt & Gornergrat</h3>
                            <p>Panoramic Views & Village Charm</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">08:00</div>
                            <div class="activity-details">
                                <h4>Travel to Zermatt</h4>
                                <p>Journey to the car-free village of Zermatt at the foot of the Matterhorn.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Gornergrat Excursion</h4>
                                <p>Ride the cogwheel train to Gornergrat for awe-inspiring mountain panoramas.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Mountain Hut Lunch</h4>
                                <p>Savour hearty alpine cuisine at a cosy hut with stunning views.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Explore Zermatt</h4>
                                <p>Wander the charming streets of Zermatt and shop for souvenirs.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Swiss Fondue Dinner</h4>
                                <p>Enjoy a traditional fondue dinner in a warm chalet ambiance.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Day 4 -->
                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">4</div>
                        <div>
                            <h3>Glacier Express & St. Moritz</h3>
                            <p>Scenic Rail Journey</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">08:30</div>
                            <div class="activity-details">
                                <h4>Board Glacier Express</h4>
                                <p>Embark on the world-famous panoramic train for an unforgettable ride.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Lunch on Board</h4>
                                <p>Enjoy a gourmet lunch while taking in the alpine scenery.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>St. Moritz Lake Walk</h4>
                                <p>Arrive in St. Moritz and stroll along the shimmering lake.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Relaxation & Spa</h4>
                                <p>Unwind at your hotel's spa facilities.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Day 5 -->
                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">5</div>
                        <div>
                            <h3>Departure</h3>
                            <p>Farewell to Switzerland</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Free Morning</h4>
                                <p>Enjoy free time or an optional morning hike in the mountains.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Checkout & Transfer</h4>
                                <p>Check out from your lodge and transfer to Zurich Airport for your onward flight.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            ---<!-- Room Types Tab -->
<div id="rooms" class="tab-content">
    <div class="room-types-grid">
        <div class="room-card">
            <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=400&h=200&fit=crop');">
                <div class="room-price">Included</div>
            </div>
            <div class="room-content">
                <h3>Standard Mountain Lodge</h3>
                <p>Charming 4-star boutique hotel in central Paris with authentic French décor and modern amenities.</p>
                <div class="room-features">
                    <div class="room-feature">
                        <i class="fas fa-bed"></i>
                        <span>Queen/Twin Beds</span>
                    </div>
                    <div class="room-feature">
                        <i class="fas fa-wifi"></i>
                        <span>Free WiFi</span>
                    </div>
                    <div class="room-feature">
                        <i class="fas fa-bath"></i>
                        <span>Private Bathroom</span>
                    </div>
                    <div class="room-feature">
                        <i class="fas fa-coffee"></i>
                        <span>Daily Breakfast</span>
                    </div>
                    <div class="room-feature">
                        <i class="fas fa-concierge-bell"></i>
                        <span>Concierge Service</span>
                    </div>
                    <div class="room-feature">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Central Location</span>
                    </div>
                </div>
                <p style="color: #666; font-size: 0.9rem; margin-top: 1rem;">Located in the heart of Paris, within walking distance of major attractions. Traditional Parisian architecture with modern comfort.</p>
            </div>
        </div>

        <div class="room-card">
            <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=400&h=200&fit=crop');">
                <div class="room-price">+RM 1,200</div>
            </div>
            <div class="room-content">
                <h3>Deluxe Chalet</h3>
                <p>5-star luxury hotel offering stunning Eiffel Tower views from select rooms with premium amenities and services.</p>
                <div class="room-features">
                    <div class="room-feature">
                        <i class="fas fa-eye"></i>
                        <span>Eiffel Tower View</span>
                    </div>
                    <div class="room-feature">
                        <i class="fas fa-spa"></i>
                        <span>Spa & Fitness</span>
                    </div>
                    <div class="room-feature">
                        <i class="fas fa-utensils"></i>
                        <span>Fine Dining</span>
                    </div>
                    <div class="room-feature">
                        <i class="fas fa-glass-cheers"></i>
                        <span>Rooftop Bar</span>
                    </div>
                    <div class="room-feature">
                        <i class="fas fa-car"></i>
                        <span>Valet Parking</span>
                    </div>
                    <div class="room-feature">
                        <i class="fas fa-crown"></i>
                        <span>Premium Service</span>
                    </div>
                </div>
                <p style="color: #666; font-size: 0.9rem; margin-top: 1rem;">Luxurious accommodations with breathtaking Eiffel Tower views, marble bathrooms, and world-class amenities in prestigious 7th arrondissement.</p>
            </div>
        </div>

        <div class="room-card">
            <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=400&h=200&fit=crop');">
                <div class="room-price">+RM 2,500</div>
            </div>
            <div class="room-content">
                <h3>Luxury Suite</h3>
                <p>Ultra-luxury palace hotel suite with panoramic Paris views, butler service, and opulent French palace-style accommodations.</p>
                <div class="room-features">
                    <div class="room-feature">
                        <i class="fas fa-crown"></i>
                        <span>Presidential Suite</span>
                    </div>
                    <div class="room-feature">
                        <i class="fas fa-user-tie"></i>
                        <span>Personal Butler</span>
                    </div>
                    <div class="room-feature">
                        <i class="fas fa-champagne-glasses"></i>
                        <span>Champagne Service</span>
                    </div>
                    <div class="room-feature">
                        <i class="fas fa-couch"></i>
                        <span>Separate Living Area</span>
                    </div>
                    <div class="room-feature">
                        <i class="fas fa-car-side"></i>
                        <span>Limousine Service</span>
                    </div>
                    <div class="room-feature">
                        <i class="fas fa-gem"></i>
                        <span>VIP Treatment</span>
                    </div>
                </div>
                <p style="color: #666; font-size: 0.9rem; margin-top: 1rem;">The ultimate in Parisian luxury with spacious suite, private terrace, marble bathroom with Jacuzzi, and unparalleled personalized service.</p>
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
                            <div class="date-option" data-date="2025-02-15" data-price="4599">
                                <div class="date-month">February</div>
                                <div class="date-day">15-19</div>
                                <div class="date-availability">10 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-04-05" data-price="4799">
                                <div class="date-month">April</div>
                                <div class="date-day">5-9</div>
                                <div class="date-availability">8 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-06-20" data-price="4999">
                                <div class="date-month">June</div>
                                <div class="date-day">20-24</div>
                                <div class="date-availability">6 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-07-15" data-price="5299">
                                <div class="date-month">July</div>
                                <div class="date-day">15-19</div>
                                <div class="date-availability">12 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-09-10" data-price="4899">
                                <div class="date-month">September</div>
                                <div class="date-day">10-14</div>
                                <div class="date-availability">5 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-10-25" data-price="4599">
                                <div class="date-month">October</div>
                                <div class="date-day">25-29</div>
                                <div class="date-availability">9 seats available</div>
                            </div>
                        </div>

                        <h3>Booking Details</h3>
                        <div class="booking-form">
                            <div class="form-group">
                                <select id="room-type">
                                    <option value="standard">Standard Mountain Lodge (+RM 0)</option>
                                    <option value="deluxe">Deluxe Chalet (+RM 1,200)</option>
                                    <option value="luxury">Luxury Suite (+RM 2,500)</option>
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
                                <li>4 nights accommodation in selected room type</li>
                                <li>Daily breakfast and dinner (Half Board)</li>
                                <li>All guided excursions and adventure activities</li>
                                <li>Rail tickets for Jungfraujoch, Gornergrat & Glacier Express</li>
                                <li>Private airport transfers</li>
                                <li>Entrance fees to attractions and parks</li>
                                <li>Travel insurance coverage</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Not Included:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>International flights to/from Switzerland</li>
                                <li>Lunch (except where specified)</li>
                                <li>Personal expenses and souvenirs</li>
                                <li>Optional excursions and activities</li>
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
            packageName: 'Mountain Escape - Swiss Alps',
            defaultPrice: 2199,
            roomUpgrades: {
                'standard': 0,
                'deluxe': 1200,
                'luxury': 2500
            },
            paymentPageUrl: '../../payment.php'
        };
    </script>

    <?php
        // Include the footer from the shared includes directory
        include '../../Include/footer.php';
    ?>
</body>
</html>