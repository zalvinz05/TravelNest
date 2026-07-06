<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuala Lumpur City Break | TravelNest</title>
    <link rel="stylesheet" href="../../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <script src="../../script.js"></script> 
    <style>
        .package-hero {
            height: 60vh;
            margin-bottom: 0;
            position: relative;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                        url('../../images/countries/malaysia/kualalumpur.jpg') center/cover;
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
            <h1>Kuala Lumpur City Break</h1>
            <p><i class="fas fa-map-marker-alt"></i> Kuala Lumpur, Malaysia • 4 Days / 3 Nights</p>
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
                            <h3>Arrival & KLCC Discovery</h3>
                            <p>Welcome to Malaysia's Vibrant Capital</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Airport Transfer & Hotel Check-in</h4>
                                <p>Arrive at Kuala Lumpur International Airport (KLIA). Take the KLIA Express to KL Sentral and transfer to your hotel in the city center.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Petronas Twin Towers & Skybridge</h4>
                                <p>Visit the iconic 88-story twin towers, once the world's tallest buildings. Experience the Skybridge on level 41 and observation deck on level 86.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>KLCC Park & Suria KLCC</h4>
                                <p>Stroll through the beautifully landscaped park with its musical fountain and explore Suria KLCC shopping mall for international brands.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">20:00</div>
                            <div class="activity-details">
                                <h4>Welcome Malaysian Dinner</h4>
                                <p>Experience authentic Malaysian cuisine including nasi lemak, rendang, and satay at a renowned local restaurant with cultural performances.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">2</div>
                        <div>
                            <h3>Heritage & Cultural Kuala Lumpur</h3>
                            <p>Colonial History and Multicultural Harmony</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Merdeka Square & Sultan Abdul Samad Building</h4>
                                <p>Explore the historic heart of KL where Malaysia's independence was declared, admiring the iconic Moorish architecture.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:30</div>
                            <div class="activity-details">
                                <h4>National Mosque & Islamic Arts Museum</h4>
                                <p>Visit the beautiful Masjid Negara with its distinctive blue dome and explore one of Southeast Asia's finest Islamic art collections.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Central Market & Petaling Street</h4>
                                <p>Browse Malaysian handicrafts at the colorful Central Market and experience the bustling atmosphere of Chinatown's Petaling Street.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:30</div>
                            <div class="activity-details">
                                <h4>Batu Caves Temple</h4>
                                <p>Climb 272 colorful steps to reach the famous Hindu temple inside limestone caves, featuring the towering golden statue of Lord Murugan.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Jalan Alor Street Food Tour</h4>
                                <p>Experience KL's famous street food scene with guided tastings of char kway teow, hokkien mee, cendol, and local fruits.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">3</div>
                        <div>
                            <h3>Modern KL & Shopping Extravaganza</h3>
                            <p>Sky-high Views and Retail Therapy</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>KL Tower & Sky Deck</h4>
                                <p>Ascend the 421-meter KL Tower for panoramic city views and experience the thrilling Sky Deck with glass floor panels.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Bukit Bintang Shopping District</h4>
                                <p>Explore Malaysia's premier shopping destination including Pavilion KL, Fahrenheit88, and Lot 10 for fashion, electronics, and local brands.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:30</div>
                            <div class="activity-details">
                                <h4>Changkat Bukit Bintang & Lunch</h4>
                                <p>Enjoy fusion cuisine and local specialties along this trendy street known for its diverse dining and nightlife options.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Mid Valley Megamall & The Gardens</h4>
                                <p>Continue shopping at one of Southeast Asia's largest malls, featuring over 430 shops, cinema, and dining options.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">20:00</div>
                            <div class="activity-details">
                                <h4>SkyBar Kuala Lumpur</h4>
                                <p>End the day with cocktails and spectacular city views from one of KL's most famous rooftop bars overlooking the Petronas Towers.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">4</div>
                        <div>
                            <h3>Little India & Farewell</h3>
                            <p>Cultural Immersion and Last-Minute Shopping</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>Brickfields Little India</h4>
                                <p>Explore KL's vibrant Indian quarter with colorful sari shops, spice markets, and the beautiful Vivekananda Ashram temple.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>Traditional Indian Breakfast</h4>
                                <p>Experience authentic South Indian cuisine with dosa, idli, and masala tea at a traditional banana leaf restaurant.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:30</div>
                            <div class="activity-details">
                                <h4">Last-Minute Shopping & Souvenirs</h4>
                                <p>Final shopping opportunity for Malaysian souvenirs, local snacks, and gifts at Nu Sentral or KL Sentral shopping areas.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Transfer to KLIA</h4>
                                <p>Take the KLIA Express from KL Sentral for your departure flight, carrying memories of Malaysia's multicultural capital city.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="rooms" class="tab-content">
                <div class="section-header">
                    <h2>Choose Your Perfect Accommodation</h2>
                    <p>Select from our carefully curated room types for the ultimate KL city experience</p>
                </div>
                <div class="room-types-grid">
                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://www.ahstatic.com/photos/8732_roqec_00_p_1024x768.jpg')">
                            <div class="room-price">+RM 0</div>
                        </div>
                        <div class="room-content">
                            <h3>City Center Room</h3>
                            <p>A modern and comfortable room in the heart of KL, perfect for exploring the city's attractions.</p>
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
                                    <span>Modern Bathroom</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-coffee"></i>
                                    <span>Local Tea/Coffee</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 28 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 300</div>
                        </div>
                        <div class="room-content">
                            <h3>Petronas Towers View Room</h3>
                            <p>An upgraded room with stunning views of the iconic Petronas Twin Towers and premium city amenities.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-building"></i>
                                    <span>Petronas Towers View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-chair"></i>
                                    <span>Work Desk & Seating</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-glass-cheers"></i>
                                    <span>Welcome Local Drinks</span>
                                </div>
                                 <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Rain Shower</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-swimming-pool"></i>
                                    <span>Pool Access</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 40 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1590490360182-c33d57733427?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 700</div>
                        </div>
                        <div class="room-content">
                            <h3>Malaysia Truly Asia Suite</h3>
                            <p>The ultimate KL luxury with panoramic city views, separate living area, and exclusive cultural experiences.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King Bed + Sofa Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-couch"></i>
                                    <span>Separate Living Area</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-eye"></i>
                                    <span>360° City Views</span>
                                </div>
                                 <div class="room-feature">
                                    <i class="fas fa-utensils"></i>
                                    <span>Kitchenette</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-concierge-bell"></i>
                                    <span>24h Butler Service</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-car"></i>
                                    <span>Airport Transfers Included</span>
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
                        <div class="booking-price">RM 1,899</div>
                        <div class="booking-price-note">per person (twin sharing)</div>
                    </div>
                    <div class="booking-content">
                        <h3>Select Your Departure Date</h3>
                        <div class="departure-dates">
                            <div class="date-option" data-date="2025-04-10" data-price="2099">
                                <div class="date-month">April</div>
                                <div class="date-day">10-13</div>
                                <div class="date-availability">15 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-06-05" data-price="1899">
                                <div class="date-month">June</div>
                                <div class="date-day">5-8</div>
                                <div class="date-availability">20 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-08-12" data-price="1999">
                                <div class="date-month">Aug</div>
                                <div class="date-day">12-15</div>
                                <div class="date-availability">12 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-10-15" data-price="1899">
                                <div class="date-month">Oct</div>
                                <div class="date-day">15-18</div>
                                <div class="date-availability">18 seats available</div>
                            </div>
                             <div class="date-option" data-date="2025-12-20" data-price="2299">
                                <div class="date-month">Dec</div>
                                <div class="date-day">20-23</div>
                                <div class="date-availability">8 seats available</div>
                            </div>
                        </div>

                        <h3>Booking Details</h3>
                        <div class="booking-form">
                            <div class="form-group">
                                <select id="room-type">
                                    <option value="city">City Center Room (+RM 0)</option>
                                    <option value="petronas">Petronas Towers View Room (+RM 300)</option>
                                    <option value="suite">Malaysia Truly Asia Suite (+RM 700)</option>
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
                                <input type="text" placeholder="Special Requests (Dietary, Halal requirements, etc.)" id="special-requests">
                            </div>
                        </div>

                        <div class="booking-summary">
                            <div class="summary-row">
                                <span>Base Package (2 Adults)</span>
                                <span id="base-price">RM 3,798</span>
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
                                <span id="service-tax">RM 228</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total Amount</span>
                                <span id="total-price">RM 4,026</span>
                            </div>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Package Includes:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>3 nights accommodation with daily breakfast</li>
                                <li>Return KLIA Express tickets (Airport-KL Sentral)</li>
                                <li>Petronas Twin Towers Skybridge & Observation Deck tickets</li>
                                <li>KL Tower Sky Deck admission</li>
                                <li>Batu Caves temple visit with transport</li>
                                <li>Guided street food tour in Jalan Alor</li>
                                <li>Professional local guide for cultural sites</li>
                                <li>Welcome Malaysian dinner with cultural show</li>
                                <li>All mentioned attraction entrance fees</li>
                                <li>Comprehensive travel insurance</li>
                                <li>Local SIM card with data for navigation</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Not Included:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>Domestic flights to/from KL (for non-KL residents)</li>
                                <li>Lunches and dinners (except welcome dinner and street food tour)</li>
                                <li>Personal shopping expenses and souvenirs</li>
                                <li>Optional spa treatments and wellness activities</li>
                                <li>Alcoholic beverages at SkyBar (pay separately)</li>
                                <li>Tips for guides and drivers</li>
                                <li>Additional shopping mall activities and entertainment</li>
                                <li>Travel insurance excess</li>
                            </ul>
                        </div>

                        <button class="btn-book" onclick="handleBooking()">
                            <i class="fas fa-building"></i> Book This City Adventure
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        window.packageDetailConfig = {
            packageName: 'Kuala Lumpur City Break',
            defaultPrice: 1899,
            roomUpgrades: {
                'city': 0,
                'petronas': 300,
                'suite': 700
            },
            paymentPageUrl: '../../payment.php'
        };
    </script>
    <?php
        include '../../Include/footer.php';
    ?>
</body>
</html>