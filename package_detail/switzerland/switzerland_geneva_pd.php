<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lake Geneva Discovery - Lake Geneva, Switzerland | TravelNest</title>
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
                        url('../../images/countries/switzerland/LakeGeneva.jpg') center/cover;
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
            <h1>Lake Geneva Discovery</h1>
            <p><i class="fas fa-map-marker-alt"></i> Lake Geneva, Switzerland • 4 Days / 3 Nights</p>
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
                            <h3>Geneva Arrival & City Discovery</h3>
                            <p>Welcome to Switzerland's International Capital</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Geneva Airport Arrival</h4>
                                <p>Private transfer from Geneva Airport to your lakefront hotel. Welcome with Swiss chocolate and local welcome drink.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Hotel Check-in & Swiss Lunch</h4>
                                <p>Check into your comfortable lakeside accommodation and enjoy a traditional Swiss lunch featuring rösti and local cheese specialties.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Geneva City Walking Tour</h4>
                                <p>Guided tour of Geneva's Old Town including St. Pierre Cathedral, Maison Tavel, and the famous Jet d'Eau fountain.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>United Nations Office Visit</h4>
                                <p>Tour the European headquarters of the UN, including the Assembly Hall and Council Chamber with multilingual guided tour.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:30</div>
                            <div class="activity-details">
                                <h4>Lake Geneva Promenade</h4>
                                <p>Leisurely stroll along the beautiful Lake Geneva promenade with views of the Alps and the iconic Jet d'Eau water fountain.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Welcome Dinner</h4>
                                <p>Traditional Swiss dinner at a lakeside restaurant featuring fondue, raclette, and Swiss wine with panoramic lake views.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">2</div>
                        <div>
                            <h3>Lavaux Wine Region & Lake Cruise</h3>
                            <p>UNESCO Vineyards & Scenic Lake Journey</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">08:30</div>
                            <div class="activity-details">
                                <h4>Departure to Lavaux</h4>
                                <p>Scenic drive along Lake Geneva to the famous Lavaux wine region, a UNESCO World Heritage site with terraced vineyards.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>Lavaux Vineyard Walking Tour</h4>
                                <p>Guided walk through the ancient terraced vineyards with breathtaking views of Lake Geneva and the Alps backdrop.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>Swiss Wine Tasting Experience</h4>
                                <p>Visit a family-owned winery for guided tasting of local Swiss wines including Chasselas and Pinot Noir varieties.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Vineyard Lunch</h4>
                                <p>Gourmet lunch at a vineyard restaurant with wine pairings, featuring seasonal Swiss ingredients and lake fish.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:30</div>
                            <div class="activity-details">
                                <h4>Lake Geneva Cruise</h4>
                                <p>Relaxing cruise on Lake Geneva aboard a Belle Époque paddle steamer, enjoying stunning Alpine scenery and lakeside villages.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:30</div>
                            <div class="activity-details">
                                <h4>Vevey & Charlie Chaplin Museum</h4>
                                <p>Brief stop in charming Vevey town and visit to the Charlie Chaplin Museum celebrating the life of the famous comedian.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Return to Geneva</h4>
                                <p>Scenic return journey to Geneva with stops for photography at picturesque lakeside viewpoints.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">3</div>
                        <div>
                            <h3>Montreux & Chillon Castle</h3>
                            <p>Jazz Capital & Medieval Fortress</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Journey to Montreux</h4>
                                <p>Scenic train journey along Lake Geneva to Montreux, famous for its annual Jazz Festival and beautiful lakeside setting.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:30</div>
                            <div class="activity-details">
                                <h4>Montreux Lakefront Promenade</h4>
                                <p>Walk along the famous flower-lined promenade with sculptures, including the Freddie Mercury statue and stunning lake views.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Chillon Castle Visit</h4>
                                <p>Explore Switzerland's most visited castle on Lake Geneva, featuring medieval rooms, dungeons, and Byron's famous prisoner poem.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:30</div>
                            <div class="activity-details">
                                <h4>Lakeside Lunch in Montreux</h4>
                                <p>Delicious lunch at a lakeside restaurant with views of the lake and surrounding mountains, featuring Swiss and French cuisine.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Rochers-de-Naye Mountain Railway</h4>
                                <p>Scenic cogwheel train ride to Rochers-de-Naye summit (2,042m) for panoramic views of Lake Geneva and the Alps.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>Alpine Marmot Park</h4>
                                <p>Visit the charming marmot park at the summit and enjoy Swiss alpine atmosphere with hot chocolate and mountain views.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:30</div>
                            <div class="activity-details">
                                <h4>Return to Geneva</h4>
                                <p>Comfortable train journey back to Geneva with time for evening exploration or relaxation at the hotel.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">4</div>
                        <div>
                            <h3>Geneva Museums & Departure</h3>
                            <p>Cultural Treasures & Swiss Shopping</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Swiss National Museum Visit</h4>
                                <p>Explore Switzerland's cultural history through fascinating exhibits of traditional crafts, costumes, and historical artifacts.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:30</div>
                            <div class="activity-details">
                                <h4>Patek Philippe Museum</h4>
                                <p>Discover the world of Swiss watchmaking excellence with displays of historical timepieces and contemporary masterpieces.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Swiss Shopping Experience</h4>
                                <p>Shopping tour including famous Swiss chocolate shops, watch boutiques, and Rue du Rhône for luxury Swiss products.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:30</div>
                            <div class="activity-details">
                                <h4>Farewell Lunch</h4>
                                <p>Final Swiss meal featuring regional specialties and a selection of Swiss wines, celebrating your Lake Geneva experience.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Hotel Check-out & Last-Minute Shopping</h4>
                                <p>Check out from hotel with luggage storage, final opportunity to purchase Swiss souvenirs including chocolate and watches.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>Private Airport Transfer</h4>
                                <p>Comfortable private transfer to Geneva Airport for your departure flight with assistance for check-in procedures.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Room Types Tab -->
            <div id="rooms" class="tab-content">
                <div class="section-header">
                    <h2>Choose Your Lake Geneva Accommodation</h2>
                    <p>Select from our premium lakefront hotels with stunning Alpine and lake views</p>
                </div>
                <div class="room-types-grid">
                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 0</div>
                        </div>
                        <div class="room-content">
                            <h3>Superior Lake View Room</h3>
                            <p>Comfortable room with panoramic views of Lake Geneva and the Jet d'Eau, featuring Swiss alpine décor and modern amenities.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>Twin or Double Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-water"></i>
                                    <span>Lake Geneva View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-wifi"></i>
                                    <span>Free WiFi</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-snowflake"></i>
                                    <span>Climate Control</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Marble Bathroom</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-coffee"></i>
                                    <span>Swiss Coffee/Tea Set</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 35 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 800</div>
                        </div>
                        <div class="room-content">
                            <h3>Deluxe Alpine Suite</h3>
                            <p>Spacious suite with separate living area and private balcony overlooking Lake Geneva and the majestic Swiss Alps.</p>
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
                                    <i class="fas fa-mountain"></i>
                                    <span>Alps & Lake View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-door-open"></i>
                                    <span>Private Balcony</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-glass-cheers"></i>
                                    <span>Welcome Swiss Wine</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-concierge-bell"></i>
                                    <span>Concierge Service</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 55 sqm | <strong>Occupancy:</strong> 2 Adults + 1 Child</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 1500</div>
                        </div>
                        <div class="room-content">
                            <h3>Presidential Swiss Suite</h3>
                            <p>Ultimate luxury suite with panoramic lake and mountain views, featuring premium Swiss amenities and personalized service.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>Master Suite + Guest Room</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-utensils"></i>
                                    <span>Dining Area & Kitchenette</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-hot-tub"></i>
                                    <span>Jacuzzi with Lake View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-car"></i>
                                    <span>Private Car Service</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-concierge-bell"></i>
                                    <span>Personal Butler</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-champagne-glasses"></i>
                                    <span>Premium Swiss Champagne</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 90 sqm | <strong>Occupancy:</strong> 4 Adults</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Tab -->
            <div id="booking" class="tab-content">
                <div class="booking-section">
                    <div class="booking-header">
                        <div class="booking-price">RM 4,299</div>
                        <div class="booking-price-note">per person (twin sharing)</div>
                    </div>
                    <div class="booking-content">
                        <h3>Select Your Departure Date</h3>
                        <div class="departure-dates">
                            <div class="date-option" data-date="2025-04-18" data-price="4299">
                                <div class="date-month">April</div>
                                <div class="date-day">18-21</div>
                                <div class="date-availability">8 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-05-16" data-price="4599">
                                <div class="date-month">May</div>
                                <div class="date-day">16-19</div>
                                <div class="date-availability">10 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-06-20" data-price="4899">
                                <div class="date-month">June</div>
                                <div class="date-day">20-23</div>
                                <div class="date-availability">6 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-07-18" data-price="5199">
                                <div class="date-month">July</div>
                                <div class="date-day">18-21</div>
                                <div class="date-availability">4 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-08-15" data-price="4999">
                                <div class="date-month">August</div>
                                <div class="date-day">15-18</div>
                                <div class="date-availability">8 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-09-19" data-price="4499">
                                <div class="date-month">September</div>
                                <div class="date-day">19-22</div>
                                <div class="date-availability">12 seats available</div>
                            </div>
                        </div>

                        <h3>Booking Details</h3>
                        <div class="booking-form">
                            <div class="form-group">
                                <select id="room-type">
                                    <option value="superior">Superior Lake View Room (+RM 0)</option>
                                    <option value="deluxe">Deluxe Alpine Suite (+RM 800)</option>
                                    <option value="presidential">Presidential Swiss Suite (+RM 1500)</option>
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
                                <input type="text" placeholder="Special Requests (Dietary requirements, wine preferences, celebration, etc.)" id="special-requests">
                            </div>
                        </div>

                        <div class="booking-summary">
                            <div class="summary-row">
                                <span>Base Package (2 Adults)</span>
                                <span id="base-price">RM 8,598</span>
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
                                <span id="service-tax">RM 516</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total Amount</span>
                                <span id="total-price">RM 9,114</span>
                            </div>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Package Includes:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>3 nights accommodation at premium lakefront hotel with breakfast</li>
                                <li>Private airport transfers in luxury vehicles</li>
                                <li>Geneva city walking tour with professional guide</li>
                                <li>United Nations Office guided tour</li>
                                <li>Full-day Lavaux wine region excursion with tastings</li>
                                <li>Scenic Lake Geneva cruise on Belle Époque steamer</li>
                                <li>Montreux and Chillon Castle visit</li>
                                <li>Rochers-de-Naye cogwheel train experience</li>
                                <li>Swiss National Museum and Patek Philippe Museum entries</li>
                                <li>Charlie Chaplin Museum visit</li>
                                <li>All transportation for scheduled activities</li>
                                <li>Welcome Swiss chocolate and wine</li>
                                <li>Professional English-speaking guide throughout</li>
                                <li>Comprehensive travel insurance coverage</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Not Included:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>International flights to/from Geneva</li>
                                <li>Lunches and dinners not specified in itinerary</li>
                                <li>Personal expenses and luxury shopping</li>
                                <li>Additional wine purchases beyond tastings</li>
                                <li>Optional activities and spa treatments</li>
                                <li>Travel insurance for personal items</li>
                                <li>Tips for guides and drivers (recommended: CHF 5-10/day)</li>
                                <li>Swiss city transport passes (available for purchase)</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Swiss Experience Highlights:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>Best time to visit: May-October for perfect Alpine weather</li>
                                <li>Currency: Swiss Franc (CHF) - credit cards widely accepted</li>
                                <li>Lake Geneva offers year-round stunning scenery</li>
                                <li>Swiss trains are punctual and scenic - included in package</li>
                                <li>Taste exclusive Swiss wines rarely exported internationally</li>
                                <li>Experience Swiss precision in watchmaking museums</li>
                                <li>Lavaux vineyards are UNESCO World Heritage sites</li>
                                <li>Geneva is truly international - multiple languages spoken</li>
                                <li>Swiss chocolate and cheese experiences included</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>What Makes This Experience Special:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>UNESCO Lavaux vineyards with wine tastings</li>
                                <li>Historic Belle Époque steamboat cruise</li>
                                <li>Medieval Chillon Castle on Lake Geneva</li>
                                <li>Panoramic mountain railway to 2,042m summit</li>
                                <li>Swiss watchmaking heritage at Patek Philippe Museum</li>
                                <li>International diplomacy at UN headquarters</li>
                                <li>Alpine marmot encounters in natural habitat</li>
                            </ul>
                        </div>

                        <button class="btn-book" onclick="handleBooking()">
                            <i class="fas fa-plane"></i> Book This Swiss Experience
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        window.packageDetailConfig = {
            packageName: 'Lake Geneva Discovery',
            defaultPrice: 4299,
            roomUpgrades: {
                'superior': 0,
                'deluxe': 800,
                'presidential': 1500
            },
            paymentPageUrl: '../../payment.php'
        };
    </script>
    <?php
        include '../../Include/footer.php';
    ?>
</body>
</html>