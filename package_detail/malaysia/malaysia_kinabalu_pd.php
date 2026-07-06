<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mount Kinabalu Adventure - Kota Kinabalu, Sabah | TravelNest</title>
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
                        url('../../images/countries/malaysia/mountkinabalu.jpg') center/cover;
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
            <h1>Mount Kinabalu Adventure</h1>
            <p><i class="fas fa-map-marker-alt"></i> Kota Kinabalu, Sabah • 5 Days / 4 Nights</p>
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
                            <h3>Arrival & Kinabalu Park</h3>
                            <p>Welcome to Sabah - UNESCO World Heritage Site</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Airport Pickup & Transfer</h4>
                                <p>Arrive at Kota Kinabalu Airport. Meet your guide and transfer to Mount Kinabalu National Park (2-hour scenic drive).</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:30</div>
                            <div class="activity-details">
                                <h4>Hotel Check-in & Lunch</h4>
                                <p>Check into your mountain lodge and enjoy a hearty lunch with views of Mount Kinabalu.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Nature Walk & Botanical Garden</h4>
                                <p>Explore the park's botanical garden featuring over 4,500 plant species including rare orchids and pitcher plants.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:30</div>
                            <div class="activity-details">
                                <h4>Climber Briefing</h4>
                                <p>Essential briefing session with certified mountain guides about tomorrow's summit attempt and safety procedures.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Traditional Sabahan Dinner</h4>
                                <p>Welcome dinner featuring local Kadazan-Dusun cuisine with fresh mountain vegetables and grilled fish.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">2</div>
                        <div>
                            <h3>Summit Day - Timpohon Gate to Laban Rata</h3>
                            <p>First Stage of Mount Kinabalu Climb</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">06:00</div>
                            <div class="activity-details">
                                <h4>Early Breakfast & Final Preparations</h4>
                                <p>Energy-packed breakfast and final gear check. Receive climbing permits and meet your assigned mountain guide.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">08:30</div>
                            <div class="activity-details">
                                <h4>Start Climb at Timpohon Gate</h4>
                                <p>Begin the challenging 6km ascent through tropical rainforest, gaining 1,400m elevation to Laban Rata rest house.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Rest Stop at Layang Layang</h4>
                                <p>Midway rest stop for lunch and hydration. Enjoy spectacular views of the surrounding valleys and cloud forest.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Arrive at Laban Rata</h4>
                                <p>Reach the mountain hut at 3,272m above sea level. Check-in, rest, and acclimatize to the altitude.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Mountain Hut Dinner & Early Rest</h4>
                                <p>Hot meal and early bedtime to prepare for the pre-dawn summit push. Final briefing for Low's Peak attempt.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">3</div>
                        <div>
                            <h3>Summit Day - Low's Peak & Descent</h3>
                            <p>Conquer Southeast Asia's Highest Peak</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">02:00</div>
                            <div class="activity-details">
                                <h4>Pre-Dawn Summit Attempt</h4>
                                <p>Start the final 2.7km ascent to Low's Peak (4,095m) in darkness, using headlamps to navigate the granite slopes.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">05:30</div>
                            <div class="activity-details">
                                <h4>Sunrise at Low's Peak Summit</h4>
                                <p>Reach the summit of Mount Kinabalu and witness the magnificent sunrise over Borneo. Certificate presentation and photos.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">07:00</div>
                            <div class="activity-details">
                                <h4>Descent to Laban Rata</h4>
                                <p>Careful descent back to the rest house for breakfast and to collect your belongings before continuing down.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Continue Descent to Timpohon Gate</h4>
                                <p>Complete the descent through changing vegetation zones back to the park headquarters.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Celebration Lunch</h4>
                                <p>Well-deserved celebration meal and rest. Receive your Mount Kinabalu climbing certificate from park authorities.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Recovery Dinner & Rest</h4>
                                <p>Nutritious dinner and early rest to recover from the challenging climb. Share stories with fellow climbers.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">4</div>
                        <div>
                            <h3>Poring Hot Springs & Canopy Walk</h3>
                            <p>Relaxation & Rainforest Adventure</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Transfer to Poring Hot Springs</h4>
                                <p>Short drive to the famous Poring Hot Springs, discovered by the Japanese during World War II.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Therapeutic Hot Springs Bath</h4>
                                <p>Relax tired muscles in the natural sulphur hot springs with different temperature pools and private bath options.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Rainforest Lunch</h4>
                                <p>Local lunch surrounded by pristine tropical rainforest with sounds of exotic birds and insects.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Canopy Walkway Adventure</h4>
                                <p>Experience the world's longest tree-based canopy walkway, 41 meters above ground through the forest canopy.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:30</div>
                            <div class="activity-details">
                                <h4>Butterfly Farm Visit</h4>
                                <p>Explore the tropical butterfly garden housing various species of Bornean butterflies and insects.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>Return to Kota Kinabalu</h4>
                                <p>Transfer back to Kota Kinabalu city. Check into hotel and evening at leisure for city exploration.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">5</div>
                        <div>
                            <h3>Cultural Experience & Departure</h3>
                            <p>Last Day Adventures & Airport Transfer</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Mari Mari Cultural Village</h4>
                                <p>Experience traditional lifestyle of Sabah's ethnic tribes including Bajau, Lundayeh, Murut, Rungus, and Dusun communities.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:30</div>
                            <div class="activity-details">
                                <h4>Traditional Craft Demonstrations</h4>
                                <p>Watch authentic demonstrations of fire-making, traditional cooking, handicraft making, and blow pipe shooting.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Traditional Lunch Buffet</h4>
                                <p>Feast on traditional Sabahan dishes cooked using ancient methods and served in bamboo containers.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Souvenir Shopping</h4>
                                <p>Visit local markets for Sabahan souvenirs, pearls, handicrafts, and local delicacies like amplang and tenom coffee.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Airport Transfer</h4>
                                <p>Transfer to Kota Kinabalu International Airport for your departure flight with unforgettable mountain memories.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Room Types Tab -->
            <div id="rooms" class="tab-content">
                <div class="section-header">
                    <h2>Choose Your Perfect Accommodation</h2>
                    <p>Select from our mountain lodges and city hotels for the ultimate Kinabalu experience</p>
                </div>
                <div class="room-types-grid">
                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 0</div>
                        </div>
                        <div class="room-content">
                            <h3>Standard Mountain Lodge</h3>
                            <p>Comfortable accommodation in the heart of Kinabalu Park with mountain views and basic amenities.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>Twin Beds</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-shower"></i>
                                    <span>Hot Shower</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-mountain"></i>
                                    <span>Mountain View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-coffee"></i>
                                    <span>Tea/Coffee Set</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-thermometer-half"></i>
                                    <span>Heater</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-wifi"></i>
                                    <span>Basic WiFi</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 28 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 400</div>
                        </div>
                        <div class="room-content">
                            <h3>Deluxe Mountain Suite</h3>
                            <p>Spacious suite with panoramic mountain views, premium amenities and comfortable living area.</p>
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
                                    <i class="fas fa-door-open"></i>
                                    <span>Private Balcony</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Bathtub</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-tv"></i>
                                    <span>Satellite TV</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-concierge-bell"></i>
                                    <span>Room Service</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 45 sqm | <strong>Occupancy:</strong> 2 Adults + 1 Child</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1590490360182-c33d57733427?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 800</div>
                        </div>
                        <div class="room-content">
                            <h3>VIP Mountain Chalet</h3>
                            <p>Luxury private chalet with exclusive mountain vistas, fireplace, and premium climbing gear storage.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King Bed + Sofa Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-fire"></i>
                                    <span>Fireplace</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-utensils"></i>
                                    <span>Kitchenette</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-hiking"></i>
                                    <span>Gear Storage</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-user-tie"></i>
                                    <span>Personal Guide</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-car"></i>
                                    <span>Private Transfer</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 65 sqm | <strong>Occupancy:</strong> 4 Adults</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Tab -->
            <div id="booking" class="tab-content">
                <div class="booking-section">
                    <div class="booking-header">
                        <div class="booking-price">RM 2,299</div>
                        <div class="booking-price-note">per person (twin sharing)</div>
                    </div>
                    <div class="booking-content">
                        <h3>Select Your Departure Date</h3>
                        <div class="departure-dates">
                            <div class="date-option" data-date="2025-04-15" data-price="2299">
                                <div class="date-month">April</div>
                                <div class="date-day">15-19</div>
                                <div class="date-availability">6 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-05-20" data-price="2499">
                                <div class="date-month">May</div>
                                <div class="date-day">20-24</div>
                                <div class="date-availability">8 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-06-10" data-price="2599">
                                <div class="date-month">June</div>
                                <div class="date-day">10-14</div>
                                <div class="date-availability">4 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-07-08" data-price="2799">
                                <div class="date-month">July</div>
                                <div class="date-day">08-12</div>
                                <div class="date-availability">6 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-08-12" data-price="2699">
                                <div class="date-month">August</div>
                                <div class="date-day">12-16</div>
                                <div class="date-availability">8 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-09-16" data-price="2399">
                                <div class="date-month">September</div>
                                <div class="date-day">16-20</div>
                                <div class="date-availability">10 seats available</div>
                            </div>
                        </div>

                        <h3>Booking Details</h3>
                        <div class="booking-form">
                            <div class="form-group">
                                <select id="room-type">
                                    <option value="standard">Standard Mountain Lodge (+RM 0)</option>
                                    <option value="deluxe">Deluxe Mountain Suite (+RM 400)</option>
                                    <option value="vip">VIP Mountain Chalet (+RM 800)</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Number of Adults (Max: 8)</label>
                                <div class="quantity-input">
                                    <button type="button" onclick="changeQuantity('adults', -1)">-</button>
                                    <input type="number" id="adults" value="2" min="1" max="8" readonly>
                                    <button type="button" onclick="changeQuantity('adults', 1)">+</button>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Number of Children (Max: 6)</label>
                                <div class="quantity-input">
                                    <button type="button" onclick="changeQuantity('children', -1)">-</button>
                                    <input type="number" id="children" value="0" min="0" max="6" readonly>
                                    <button type="button" onclick="changeQuantity('children', 1)">+</button>
                                </div>
                            </div>
                            <div class="form-group">
                                <input type="text" placeholder="Special Requests (Dietary, Medical)" id="special-requests">
                            </div>
                        </div>

                        <div class="booking-summary">
                            <div class="summary-row">
                                <span>Base Package (2 Adults)</span>
                                <span id="base-price">RM 4,598</span>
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
                                <span id="service-tax">RM 276</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total Amount</span>
                                <span id="total-price">RM 4,874</span>
                            </div>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Package Includes:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>4 nights accommodation (2 nights mountain lodge + 2 nights city hotel)</li>
                                <li>All meals during the climb and selected meals</li>
                                <li>Certified mountain guide and climbing permits</li>
                                <li>Return airport transfers and park transportation</li>
                                <li>Mount Kinabalu summit climbing certificate</li>
                                <li>Poring Hot Springs and Canopy Walk entrance</li>
                                <li>Mari Mari Cultural Village experience</li>
                                <li>All park entrance fees and taxes</li>
                                <li>Comprehensive travel insurance</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Not Included:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>Domestic flights to/from Kota Kinabalu</li>
                                <li>Personal climbing equipment rental</li>
                                <li>Porter services for personal luggage</li>
                                <li>Additional meals not specified</li>
                                <li>Personal expenses and souvenirs</li>
                                <li>Tips for guides and drivers</li>
                                <li>Optional activities and spa treatments</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem; background: #fff3cd; padding: 1rem; border-radius: 8px; border-left: 4px solid #ffc107;">
                            <h4 style="color: #856404; margin-bottom: 0.5rem;"><i class="fas fa-exclamation-triangle"></i> Important Climbing Requirements:</h4>
                            <ul style="color: #856404; margin-left: 1rem;">
                                <li>Minimum age: 10 years old</li>
                                <li>Good physical fitness required</li>
                                <li>Medical clearance recommended</li>
                                <li>Warm clothing essential (temperatures can drop to 0°C)</li>
                                <li>Climbing boots and rain gear mandatory</li>
                            </ul>
                        </div>

                        <button class="btn-book" onclick="handleBooking()">
                            <i class="fas fa-mountain"></i> Book This Adventure
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        window.packageDetailConfig = {
            packageName: 'Mount Kinabalu Adventure',
            defaultPrice: 2299,
            roomUpgrades: {
                'standard': 0,
                'deluxe': 400,
                'vip': 800
            },
            paymentPageUrl: '../../payment.php'
        };
    </script>
    <?php
        include '../../Include/footer.php';
    ?>
</body>
</html>