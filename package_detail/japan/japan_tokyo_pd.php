<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tokyo Metropolitan Adventure | TravelNest</title>
    <link rel="stylesheet" href="../../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <script src="../../script.js"></script>
    <style>
        .package-hero {
            height: 60vh;
            margin-bottom: 0;
            position: relative;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                        url('../../images/countries/japan/tokyo.jpg') center/cover;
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
            <h1>Tokyo Metropolitan Adventure</h1>
            <p><i class="fas fa-map-marker-alt"></i> Tokyo, Japan • 6 Days / 5 Nights</p>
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
                            <h3>Arrival & Shinjuku Exploration</h3>
                            <p>Welcome to the Neon City</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Airport Pickup & Hotel Check-in</h4>
                                <p>Arrive at Narita (NRT) or Haneda (HND) Airport. Private transfer to your hotel in Shinjuku.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Shinjuku Gyoen National Garden</h4>
                                <p>A relaxing stroll through one of Tokyo's most beautiful and serene gardens.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">20:00</div>
                            <div class="activity-details">
                                <h4>Dinner at Omoide Yokocho</h4>
                                <p>Experience authentic yakitori and ramen in the nostalgic "Memory Lane".</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">21:30</div>
                            <div class="activity-details">
                                <h4>Tokyo Metropolitan Government Building</h4>
                                <p>Ascend for breathtaking panoramic night views of the city skyline from the free observation deck.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">2</div>
                        <div>
                            <h3>Asakusa's History & Akihabara's Future</h3>
                            <p>A Tale of Two Tokyos</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Senso-ji Temple</h4>
                                <p>Visit Tokyo's oldest and most significant temple in the historic Asakusa district.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>Nakamise-dori Shopping Street</h4>
                                <p>Explore the traditional market street leading to Senso-ji, perfect for souvenirs and local snacks.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Sumida River Cruise</h4>
                                <p>Enjoy a scenic boat ride from Asakusa, offering unique views of the city skyline and bridges.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Akihabara Exploration</h4>
                                <p>Dive into the heart of anime, manga, and electronics culture in the vibrant "Electric Town".</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">3</div>
                        <div>
                            <h3>Imperial Grandeur & Modern Luxury</h3>
                            <p>Palaces, Parks, and Premium Shopping</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>Imperial Palace East Garden</h4>
                                <p>Walk the historic grounds of the former Edo Castle, now the residence of Japan's Imperial Family.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Lunch at Tokyo Station</h4>
                                <p>Explore the vast underground "Ramen Street" for a delicious and authentic lunch experience.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Ginza Shopping District</h4>
                                <p>Stroll through Tokyo's most famous upmarket shopping, dining, and entertainment district.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>Kabuki-za Theatre</h4>
                                <p>Admire the stunning architecture and perhaps catch a single act of a traditional Kabuki performance.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">4</div>
                        <div>
                            <h3>Youth Culture & Iconic Crossings</h3>
                            <p>The Pulse of Modern Tokyo</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Meiji Jingu Shrine</h4>
                                <p>Find tranquility at the beautiful shrine dedicated to the deified spirits of Emperor Meiji and Empress Shoken.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Takeshita Street, Harajuku</h4>
                                <p>Witness cutting-edge youth fashion, quirky cafes, and trendy shops on this iconic street.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:30</div>
                            <div class="activity-details">
                                <h4>Omotesando Avenue</h4>
                                <p>Walk down the "Champs-Élysées of Tokyo," known for its high-end boutiques and stunning architecture.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>Shibuya Scramble Crossing</h4>
                                <p>Experience the world's busiest intersection from a prime viewing spot and feel the energy of Tokyo.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">5</div>
                        <div>
                            <h3>Day Trip to Odaiba Island</h3>
                            <p>Futuristic Fun Across the Rainbow Bridge</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Yurikamome Line to Odaiba</h4>
                                <p>Enjoy the scenic, automated train ride across the iconic Rainbow Bridge with fantastic city views.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>teamLab Planets Digital Art Museum</h4>
                                <p>Immerse yourself in a stunning, interactive world of digital art where you become part of the artwork.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Lunch & Fuji TV Building</h4>
                                <p>Enjoy lunch with a view and visit the iconic Fuji TV headquarters with its sphere observatory.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>DiverCity Tokyo Plaza</h4>
                                <p>See the impressive life-sized Unicorn Gundam statue, a must-see for anime fans.</p>
                            </div>
                        </div>
                         <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Farewell Dinner in Odaiba</h4>
                                <p>Relax on the beach, enjoy stunning views of the Rainbow Bridge, and have a final dinner.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">6</div>
                        <div>
                            <h3>Departure</h3>
                            <p>Souvenirs & Sayonara</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                         <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Last-minute Shopping</h4>
                                <p>Visit a department store's basement food hall (depachika) for unique Japanese snacks and souvenirs.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Hotel Check-out</h4>
                                <p>Final packing and check-out from your hotel.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Airport Transfer</h4>
                                <p>Private transfer to Narita (NRT) or Haneda (HND) Airport for your departure flight.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="rooms" class="tab-content">
                <div class="section-header">
                    <h2>Choose Your Perfect Accommodation</h2>
                    <p>Select from our carefully curated room types for the ultimate Tokyo experience</p>
                </div>
                <div class="room-types-grid">
                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1563298723-dcfebaa392e3?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 0</div>
                        </div>
                        <div class="room-content">
                            <h3>Standard Twin Room</h3>
                            <p>A comfortable and modern room with all the essential amenities for your stay.</p>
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
                                    <i class="fas fa-tv"></i>
                                    <span>Smart TV</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-snowflake"></i>
                                    <span>Air Conditioning</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-city"></i>
                                    <span>City View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-coffee"></i>
                                    <span>Coffee/Tea</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 28 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 600</div>
                        </div>
                        <div class="room-content">
                            <h3>Superior Queen Room</h3>
                            <p>A more spacious room on a higher floor with enhanced city views.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>Queen Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-building"></i>
                                    <span>High Floor</span>
                                </div>
                                 <div class="room-feature">
                                    <i class="fas fa-city"></i>
                                    <span>City View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-couch"></i>
                                    <span>Living Area</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-glass-cheers"></i>
                                    <span>Mini Bar</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Rain Shower</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 35 sqm | <strong>Occupancy:</strong> 2 Adults + 1 Child</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 1,200</div>
                        </div>
                        <div class="room-content">
                            <h3>Executive Suite</h3>
                            <p>Ultimate luxury with a separate living room and panoramic city views.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-couch"></i>
                                    <span>Separate Living Room</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-eye"></i>
                                    <span>Panoramic View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-utensils"></i>
                                    <span>Kitchenette</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Jacuzzi Tub</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-concierge-bell"></i>
                                    <span>Lounge Access</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 55 sqm | <strong>Occupancy:</strong> 2 Adults + 2 Children</p>
                        </div>
                    </div>
                </div>
            </div>

            <div id="booking" class="tab-content">
                <div class="booking-section">
                    <div class="booking-header">
                        <div class="booking-price">RM 5,299</div>
                        <div class="booking-price-note">per person (twin sharing)</div>
                    </div>
                    <div class="booking-content">
                        <h3>Select Your Departure Date</h3>
                        <div class="departure-dates">
                            <div class="date-option" data-date="2025-04-05" data-price="5299">
                                <div class="date-month">April</div>
                                <div class="date-day">5-10</div>
                                <div class="date-availability">10 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-05-20" data-price="5399">
                                <div class="date-month">May</div>
                                <div class="date-day">20-25</div>
                                <div class="date-availability">8 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-09-12" data-price="5499">
                                <div class="date-month">Sep</div>
                                <div class="date-day">12-17</div>
                                <div class="date-availability">12 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-10-25" data-price="5699">
                                <div class="date-month">Oct</div>
                                <div class="date-day">25-30</div>
                                <div class="date-availability">6 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-11-15" data-price="5599">
                                <div class="date-month">Nov</div>
                                <div class="date-day">15-20</div>
                                <div class="date-availability">14 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-12-20" data-price="5899">
                                <div class="date-month">Dec</div>
                                <div class="date-day">20-25</div>
                                <div class="date-availability">5 seats available</div>
                            </div>
                        </div>

                        <h3>Booking Details</h3>
                        <div class="booking-form">
                            <div class="form-group">
                                <select id="room-type">
                                    <option value="standard">Standard Twin Room (+RM 0)</option>
                                    <option value="superior">Superior Queen Room (+RM 600)</option>
                                    <option value="suite">Executive Suite (+RM 1,200)</option>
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
                                <span id="base-price">RM 10,598</span>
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
                                <span id="service-tax">RM 636</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total Amount</span>
                                <span id="total-price">RM 11,234</span>
                            </div>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Package Includes:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>5 nights accommodation with daily breakfast</li>
                                <li>Return airport transfers</li>
                                <li>All sightseeing tours with English-speaking guide</li>
                                <li>Entrance fees to all mentioned attractions</li>
                                <li>Tokyo Metro Pass for unlimited travel</li>
                                <li>Travel insurance coverage</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Not Included:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>International flights to/from Tokyo</li>
                                <li>Meals not specified in itinerary</li>
                                <li>Personal expenses and shopping</li>
                                <li>Optional activities (e.g., Robot Restaurant ticket)</li>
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
            packageName: 'Tokyo Metropolitan Adventure',
            defaultPrice: 5299,
            roomUpgrades: {
                'standard': 0,
                'superior': 600,
                'ryokan': 1200
            },
            paymentPageUrl: '../../payment.php'
        };
    </script>
    <?php
        include '../../Include/footer.php';
    ?>
</body>
</html>