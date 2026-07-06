<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tropical Paradise - Bali, Indonesia | TravelNest</title>
    <link rel="stylesheet" href="/Assignment/styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <script src="../../script.js"></script>
    <style>
        .package-hero {
            height: 60vh;
            margin-bottom: 0;
            position: relative;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                        url('../../images/package/pic.bali.jpg') center/cover;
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
            <h1>Tropical Paradise</h1>
            <p><i class="fas fa-map-marker-alt"></i> Bali, Indonesia • 5 Days / 4 Nights</p>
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
                            <h3>Arrival & Uluwatu Temple</h3>
                            <p>Welcome to Bali - Southern Peninsula Exploration</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Airport Pickup & Hotel Check-in</h4>
                                <p>Arrive at Ngurah Rai International Airport. Private transfer to your beach resort in Nusa Dua. Check-in and freshen up.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:30</div>
                            <div class="activity-details">
                                <h4>Uluwatu Temple Visit</h4>
                                <p>Visit the iconic clifftop temple with stunning ocean views. Explore the ancient Hindu temple and meet the resident monkeys.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Kecak Fire Dance Performance</h4>
                                <p>Watch the traditional Balinese Kecak dance performance at sunset with the temple as backdrop.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:30</div>
                            <div class="activity-details">
                                <h4>Seafood Dinner at Jimbaran Bay</h4>
                                <p>Romantic beachfront dinner with fresh grilled seafood while watching the sunset over the ocean.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">2</div>
                        <div>
                            <h3>Water Activities & Beach Relaxation</h3>
                            <p>Nusa Penida Island Adventure</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">07:00</div>
                            <div class="activity-details">
                                <h4>Fast Boat to Nusa Penida</h4>
                                <p>Early morning departure to the stunning Nusa Penida island. Enjoy the scenic boat ride across the crystal-clear waters.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Kelingking Beach (T-Rex Bay)</h4>
                                <p>Visit the famous T-Rex shaped cliff and take Instagram-worthy photos at one of Bali's most iconic viewpoints.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Angel's Billabong & Broken Beach</h4>
                                <p>Explore the natural rock pools and the unique archway formation of Broken Beach.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Local Lunch & Snorkeling</h4>
                                <p>Enjoy traditional Indonesian lunch and optional snorkeling at Crystal Bay with tropical fish.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>Return to Bali</h4>
                                <p>Return boat to Sanur, then transfer back to your hotel. Evening at leisure.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">3</div>
                        <div>
                            <h3>Ubud Cultural Experience</h3>
                            <p>Art, Culture & Nature in the Heart of Bali</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">08:00</div>
                            <div class="activity-details">
                                <h4>Sacred Monkey Forest Sanctuary</h4>
                                <p>Visit the lush monkey forest in Ubud center and observe the playful long-tailed macaques in their natural habitat.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Tegallalang Rice Terraces</h4>
                                <p>Walk through the stunning UNESCO-heritage rice paddies and learn about traditional Balinese irrigation systems.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Traditional Balinese Lunch</h4>
                                <p>Authentic Balinese cuisine at a local warung with views over the rice fields.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Tirta Empul Holy Spring Temple</h4>
                                <p>Experience spiritual cleansing at the sacred water temple and learn about Hindu purification rituals.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:30</div>
                            <div class="activity-details">
                                <h4>Traditional Batik Workshop</h4>
                                <p>Hands-on experience creating your own batik art piece with local artisans.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:30</div>
                            <div class="activity-details">
                                <h4>Ubud Traditional Market</h4>
                                <p>Shopping for souvenirs, local handicrafts, and spices at the bustling Ubud market.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">4</div>
                        <div>
                            <h3>Adventure & Relaxation</h3>
                            <p>Mount Batur Sunrise & Spa Experience</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">03:30</div>
                            <div class="activity-details">
                                <h4>Mount Batur Sunrise Trek</h4>
                                <p>Early morning hike to the summit of active volcano Mount Batur. Watch the spectacular sunrise over Lake Batur and surrounding mountains.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">08:00</div>
                            <div class="activity-details">
                                <h4>Volcanic Breakfast</h4>
                                <p>Unique breakfast cooked using natural volcanic steam at the summit while enjoying panoramic views.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>Coffee Plantation Tour</h4>
                                <p>Learn about Balinese coffee culture and taste the famous Luwak coffee and various local teas.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Traditional Balinese Spa</h4>
                                <p>Relaxing 2-hour spa treatment with traditional Balinese massage, body scrub, and flower bath.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Farewell Beach Dinner</h4>
                                <p>Final dinner at a beachfront restaurant with live acoustic music and ocean views.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">5</div>
                        <div>
                            <h3>Departure</h3>
                            <p>Last-minute Shopping & Airport Transfer</p>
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
                                <p>Visit local markets for any last-minute souvenirs and gifts to bring home.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Airport Transfer</h4>
                                <p>Private transfer to Ngurah Rai International Airport for your departure flight.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Room Types Tab -->
            <div id="rooms" class="tab-content">
                <div class="section-header">
                    <h2>Choose Your Perfect Accommodation</h2>
                    <p>Select from our carefully curated room types for the ultimate Bali experience</p>
                </div>
                <div class="room-types-grid">
                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 0</div>
                        </div>
                        <div class="room-content">
                            <h3>Deluxe Garden View</h3>
                            <p>Comfortable room with lush tropical garden views and modern amenities.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-wifi"></i>
                                    <span>Free WiFi</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-tv"></i>
                                    <span>Smart TV</span>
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
                                    <i class="fas fa-coffee"></i>
                                    <span>Coffee/Tea</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 42 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1590490360182-c33d57733427?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 400</div>
                        </div>
                        <div class="room-content">
                            <h3>Ocean View Suite</h3>
                            <p>Spacious suite with breathtaking ocean views and private balcony.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-couch"></i>
                                    <span>Living Area</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-water"></i>
                                    <span>Ocean View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-door-open"></i>
                                    <span>Private Balcony</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Jacuzzi Tub</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-glass-cheers"></i>
                                    <span>Mini Bar</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 65 sqm | <strong>Occupancy:</strong> 2 Adults + 1 Child</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 800</div>
                        </div>
                        <div class="room-content">
                            <h3>Pool Villa</h3>
                            <p>Luxury private villa with your own infinity pool and outdoor pavilion.</p>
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
                                    <i class="fas fa-concierge-bell"></i>
                                    <span>Butler Service</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-car"></i>
                                    <span>Airport Transfer</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 85 sqm | <strong>Occupancy:</strong> 2 Adults + 2 Children</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Tab -->
            <div id="booking" class="tab-content">
                <div class="booking-section">
                    <div class="booking-header">
                        <div class="booking-price">RM 2,199</div>
                        <div class="booking-price-note">per person (twin sharing)</div>
                    </div>
                    <div class="booking-content">
                        <h3>Select Your Departure Date</h3>
                        <div class="departure-dates">
                            <div class="date-option" data-date="2025-03-15" data-price="2199">
                                <div class="date-month">March</div>
                                <div class="date-day">15-19</div>
                                <div class="date-availability">8 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-04-12" data-price="2299">
                                <div class="date-month">April</div>
                                <div class="date-day">12-16</div>
                                <div class="date-availability">12 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-05-10" data-price="2399">
                                <div class="date-month">May</div>
                                <div class="date-day">10-14</div>
                                <div class="date-availability">6 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-06-07" data-price="2499">
                                <div class="date-month">June</div>
                                <div class="date-day">7-11</div>
                                <div class="date-availability">15 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-07-05" data-price="2699">
                                <div class="date-month">July</div>
                                <div class="date-day">5-9</div>
                                <div class="date-availability">4 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-08-09" data-price="2599">
                                <div class="date-month">August</div>
                                <div class="date-day">9-13</div>
                                <div class="date-availability">10 seats available</div>
                            </div>
                        </div>

                        <h3>Booking Details</h3>
                        <div class="booking-form">
                            <div class="form-group">
                                <select id="room-type">
                                    <option value="deluxe">Deluxe Garden View (+RM 0)</option>
                                    <option value="ocean">Ocean View Suite (+RM 400)</option>
                                    <option value="villa">Pool Villa (+RM 800)</option>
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
                                <span id="base-price">RM 4,398</span>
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
                                <span id="service-tax">RM 264</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total Amount</span>
                                <span id="total-price">RM 4,662</span>
                            </div>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Package Includes:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>4 nights accommodation with daily breakfast</li>
                                <li>Return airport transfers</li>
                                <li>All sightseeing tours with English-speaking guide</li>
                                <li>Entrance fees to all mentioned attractions</li>
                                <li>Fast boat transfers to Nusa Penida</li>
                                <li>Traditional lunch and dinner experiences</li>
                                <li>Balinese spa treatment session</li>
                                <li>Travel insurance coverage</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Not Included:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>International flights to/from Bali</li>
                                <li>Meals not specified in itinerary</li>
                                <li>Personal expenses and shopping</li>
                                <li>Optional activities and tours</li>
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
            packageName: 'Tropical Paradise - Bali',
            defaultPrice: 13299,
            roomUpgrades: {
                'classic': 0,
                'luxury': 1200,
                'palace': 2500
            },
            paymentPageUrl: '../../payment.php'
        };
    </script>
    <?php
        include '../../Include/footer.php';
    ?>
</body>
</html>