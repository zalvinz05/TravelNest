<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cardiff Welsh Discovery | TravelNest</title>
    <link rel="stylesheet" href="../../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <script src="../../script.js"></script> 
    <style>
        .package-hero {
            height: 60vh;
            margin-bottom: 0;
            position: relative;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                        url('../../images/countries/uk/Cardiff.jpg') center/cover;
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
            <h1>Cardiff Welsh Discovery</h1>
            <p><i class="fas fa-map-marker-alt"></i> Cardiff, Wales • 5 Days / 4 Nights</p>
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
                            <h3>Arrival & Cardiff City Discovery</h3>
                            <p>Welcome to the Capital of Wales</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">13:30</div>
                            <div class="activity-details">
                                <h4>Airport Transfer & Hotel Check-in</h4>
                                <p>Arrive at Cardiff Airport. Transfer to your hotel in Cardiff city center, gateway to exploring Wales' rich heritage and culture.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:30</div>
                            <div class="activity-details">
                                <h4>Cardiff Bay Waterfront Tour</h4>
                                <p>Explore the revitalized Cardiff Bay with its iconic Millennium Centre, Welsh Assembly building, and historic Pierhead Building.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:30</div>
                            <div class="activity-details">
                                <h4>Mermaid Quay & Torchwood</h4>
                                <p>Walk along the waterfront promenade, visit the Doctor Who Experience location, and enjoy views across Cardiff Bay.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Welcome Welsh Dinner</h4>
                                <p>Experience traditional Welsh cuisine including cawl (lamb stew), Welsh rarebit, and bara brith at a local restaurant with Welsh folk music.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">2</div>
                        <div>
                            <h3>Cardiff Castle & City Centre</h3>
                            <p>2000 Years of Welsh History</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>Cardiff Castle Tour</h4>
                                <p>Explore 2000 years of history from Roman fort to Norman castle to Victorian Gothic mansion, including the opulent State Apartments.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>National Museum Cardiff</h4>
                                <p>Discover Wales' natural history, archaeology, and art collections, including the world's largest collection of Impressionist paintings outside Paris.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Cardiff Market & Welsh Crafts</h4>
                                <p>Browse the Victorian Cardiff Market for local produce, Welsh crafts, and traditional lovespoons - symbols of Welsh romantic tradition.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Principality Stadium Tour</h4>
                                <p>Tour Wales' national stadium, home of Welsh rugby, including the players' tunnel, royal box, and pitch-side experience.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">3</div>
                        <div>
                            <h3>Caerphilly Castle & Welsh Valleys</h3>
                            <p>Medieval Fortress and Mining Heritage</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Journey to Caerphilly</h4>
                                <p>Travel through the scenic Welsh Valleys to Caerphilly, passing former mining communities and rolling green hills.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Caerphilly Castle</h4>
                                <p>Explore Britain's second-largest castle with its impressive water defenses, famous leaning tower, and medieval siege engines.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:30</div>
                            <div class="activity-details">
                                <h4>Traditional Welsh Lunch</h4>
                                <p>Enjoy authentic Welsh dishes including Welsh lamb, leek soup, and Caerphilly cheese at a historic coaching inn.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:30</div>
                            <div class="activity-details">
                                <h4>Rhondda Heritage Park</h4>
                                <p>Experience Wales' coal mining heritage with underground tours, mining exhibitions, and stories of Welsh valley communities.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:30</div>
                            <div class="activity-details">
                                <h4>Welsh Male Voice Choir</h4>
                                <p>Attend a performance by a traditional Welsh male voice choir, experiencing the renowned Welsh musical heritage.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">4</div>
                        <div>
                            <h3>Gower Peninsula & Welsh Coast</h3>
                            <p>Britain's First Area of Outstanding Natural Beauty</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">08:30</div>
                            <div class="activity-details">
                                <h4>Journey to Gower Peninsula</h4>
                                <p>Travel to the stunning Gower Peninsula, designated as Britain's first Area of Outstanding Natural Beauty in 1956.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:30</div>
                            <div class="activity-details">
                                <h4>Rhossili Bay & Worm's Head</h4>
                                <p>Visit one of the world's best beaches with spectacular views over Rhossili Bay and the iconic Worm's Head tidal island.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Oxwich Bay & Three Cliffs Bay</h4>
                                <p>Explore the dramatic limestone cliffs and golden sand beaches, perfect for coastal walks and photography.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:30</div>
                            <div class="activity-details">
                                <h4>Swansea & Dylan Thomas Centre</h4>
                                <p>Visit Wales' second city and learn about famous Welsh poet Dylan Thomas at the dedicated cultural center.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:30</div>
                            <div class="activity-details">
                                <h4>Welsh Coastal Path Walk</h4>
                                <p>Enjoy a guided walk along part of the 870-mile Wales Coast Path, the world's first coastal path around an entire country.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">5</div>
                        <div>
                            <h3>St. Fagans & Welsh Culture</h3>
                            <p>Living History and Celtic Traditions</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>St. Fagans National Museum</h4>
                                <p>Explore Europe's largest open-air museum with over 40 historic buildings showcasing 500 years of Welsh life and culture.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Traditional Welsh Crafts Workshop</h4>
                                <p>Participate in hands-on workshops including lovespoon carving, traditional weaving, or Welsh language lessons.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:30</div>
                            <div class="activity-details">
                                <h4>Cardiff Central Shopping</h4>
                                <p>Final shopping opportunity in Cardiff's Queen Street and St. David's Centre for Welsh souvenirs, local crafts, and gifts.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Transfer to Cardiff Airport</h4>
                                <p>Depart for Cardiff Airport with memories of Welsh castles, stunning coastlines, and warm Welsh hospitality. Hwyl fawr! (Goodbye!)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="rooms" class="tab-content">
                <div class="section-header">
                    <h2>Choose Your Perfect Accommodation</h2>
                    <p>Select from our carefully curated room types for the ultimate Welsh experience</p>
                </div>
                <div class="room-types-grid">
                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://cadw.gov.wales/sites/default/files/styles/image_gallery_full_size/public/2023-07/NCX-EQ51-1314-0018.jpg?itok=1pYAYAjt')">
                            <div class="room-price">+RM 0</div>
                        </div>
                        <div class="room-content">
                            <h3>Welsh Heritage Room</h3>
                            <p>A comfortable room decorated with Welsh themes in the heart of Cardiff, perfect for exploring the capital.</p>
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
                                    <span>City Centre View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-fire"></i>
                                    <span>Central Heating</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Welsh Spa Products</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-coffee"></i>
                                    <span>Welsh Tea Selection</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 24 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1590490360182-c33d57733427?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 500</div>
                        </div>
                        <div class="room-content">
                            <h3>Cardiff Castle View Room</h3>
                            <p>An upgraded room with views of Cardiff Castle and premium Welsh-inspired amenities and décor.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-chess-rook"></i>
                                    <span>Cardiff Castle View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-chair"></i>
                                    <span>Comfortable Seating Area</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-glass-cheers"></i>
                                    <span>Welcome Welsh Cider</span>
                                </div>
                                 <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Rain Shower & Bathtub</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-book"></i>
                                    <span>Welsh Poetry Collection</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 35 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 950</div>
                        </div>
                        <div class="room-content">
                            <h3>Dragon Prince Suite</h3>
                            <p>The ultimate Welsh luxury with separate living area, Welsh dragon motifs, and exclusive cultural experiences.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King Bed + Sofa Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-couch"></i>
                                    <span>Separate Living Room</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-water"></i>
                                    <span>Cardiff Bay & Castle View</span>
                                </div>
                                 <div class="room-feature">
                                    <i class="fas fa-dragon"></i>
                                    <span>Welsh Dragon Themed Décor</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-concierge-bell"></i>
                                    <span>Personal Concierge</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-car"></i>
                                    <span>Private Welsh Guide</span>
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
                            <div class="date-option" data-date="2025-04-08" data-price="5599">
                                <div class="date-month">April</div>
                                <div class="date-day">8-12</div>
                                <div class="date-availability">10 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-06-15" data-price="5299">
                                <div class="date-month">June</div>
                                <div class="date-day">15-19</div>
                                <div class="date-availability">14 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-08-05" data-price="5699">
                                <div class="date-month">Aug</div>
                                <div class="date-day">5-9</div>
                                <div class="date-availability">8 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-09-22" data-price="5399">
                                <div class="date-month">Sep</div>
                                <div class="date-day">22-26</div>
                                <div class="date-availability">12 seats available</div>
                            </div>
                             <div class="date-option" data-date="2025-11-10" data-price="5299">
                                <div class="date-month">Nov</div>
                                <div class="date-day">10-14</div>
                                <div class="date-availability">16 seats available</div>
                            </div>
                        </div>

                        <h3>Booking Details</h3>
                        <div class="booking-form">
                            <div class="form-group">
                                <select id="room-type">
                                    <option value="heritage">Welsh Heritage Room (+RM 0)</option>
                                    <option value="castle">Cardiff Castle View Room (+RM 500)</option>
                                    <option value="dragon">Dragon Prince Suite (+RM 950)</option>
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
                                <input type="text" placeholder="Special Requests (Welsh language preferences, dietary requirements)" id="special-requests">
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
                                <li>4 nights accommodation with full Welsh breakfast</li>
                                <li>Return Cardiff Airport transfers</li>
                                <li>Professional Welsh cultural guide for all tours</li>
                                <li>Cardiff Castle and all attraction entrance fees</li>
                                <li>Caerphilly Castle and Principality Stadium tours</li>
                                <li>St. Fagans National Museum entry</li>
                                <li>Gower Peninsula coastal tour with transport</li>
                                <li>Welsh Male Voice Choir performance</li>
                                <li>Traditional Welsh crafts workshop</li>
                                <li>Welcome Welsh dinner with folk music</li>
                                <li>Rhondda Heritage Park mining experience</li>
                                <li>Comprehensive travel insurance</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Not Included:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>International flights to/from Cardiff</li>
                                <li>Lunches and dinners (except welcome dinner)</li>
                                <li>Personal expenses and Welsh souvenirs</li>
                                <li>Optional coastal activities and water sports</li>
                                <li>Additional craft workshop materials</li>
                                <li>Tips for guides and drivers</li>
                                <li>UK visa fees (if applicable)</li>
                                <li>Travel insurance excess</li>
                            </ul>
                        </div>

                        <button class="btn-book" onclick="handleBooking()">
                            <i class="fas fa-dragon"></i> Book This Welsh Adventure
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        window.packageDetailConfig = {
            packageName: 'Cardiff Welsh Discovery',
            defaultPrice: 5299,
            roomUpgrades: {
                'heritage': 0,
                'castle': 500,
                'dragon': 950
            },
            paymentPageUrl: '../../payment.php'
        };
    </script>
    <?php
        include '../../Include/footer.php';
    ?>
</body>
</html>