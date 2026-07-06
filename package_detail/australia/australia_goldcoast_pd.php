<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gold Coast Beach Paradise | TravelNest</title>
    <link rel="stylesheet" href="../../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <script src="../../script.js"></script> 
    <style>
        .package-hero {
            height: 60vh;
            margin-bottom: 0;
            position: relative;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                        url('../../images/countries/australia/GoldCoast.jpg') center/cover;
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
            <h1>Gold Coast Beach Paradise</h1>
            <p><i class="fas fa-map-marker-alt"></i> Gold Coast, Australia 5 Days / 4 Nights</p>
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
                            <h3>Arrival & Surfers Paradise</h3>
                            <p>Welcome to Australia's Playground</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Airport Transfer & Hotel Check-in</h4>
                                <p>Arrive at Gold Coast Airport (OOL). Take the convenient shuttle transfer to your beachfront resort in Surfers Paradise and check in to your ocean-view accommodation.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Surfers Paradise Beach</h4>
                                <p>Take your first stroll along the iconic Surfers Paradise Beach. Feel the golden sand between your toes and enjoy the famous Australian sun while getting acquainted with the area.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:30</div>
                            <div class="activity-details">
                                <h4>Welcome Dinner at SkyPoint</h4>
                                <p>Enjoy a welcome dinner at SkyPoint Observation Deck, the tallest building in the Southern Hemisphere, with panoramic 360-degree views of the Gold Coast skyline and coastline.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">2</div>
                        <div>
                            <h3>Theme Park Thrills - Sea World</h3>
                            <p>Marine Adventures and Exciting Rides</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Sea World Gold Coast</h4>
                                <p>Start your day at Sea World, Australia's premier marine theme park. Experience thrilling rides, watch amazing dolphin and seal shows, and learn about marine conservation efforts.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>Dolphin & Whale Shows</h4>
                                <p>Don't miss the spectacular dolphin presentations and seasonal whale shows. Get up close with marine life and learn about these incredible ocean creatures.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Storm Coaster & Jet Rescue</h4>
                                <p>Experience heart-pumping rides including the Storm Coaster through a shipwreck and the high-speed Jet Rescue coaster that simulates a jet ski adventure.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>Polar Bear Shores</h4>
                                <p>End your Sea World adventure by visiting the amazing Polar Bear habitat, one of the most advanced polar environments in the world, before heading back to your hotel.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">3</div>
                        <div>
                            <h3>Surfing Lessons & Currumbin Wildlife</h3>
                            <p>Ride the Waves and Meet Native Animals</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">08:00</div>
                            <div class="activity-details">
                                <h4>Professional Surfing Lessons</h4>
                                <p>Learn to surf with professional instructors at Main Beach. Whether you're a beginner or looking to improve your skills, enjoy 2 hours of expert tuition on Australia's famous waves.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Beachside Lunch</h4>
                                <p>Refuel with a fresh Australian lunch at a beachside café, featuring local seafood, tropical fruits, and refreshing drinks while enjoying ocean views.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:30</div>
                            <div class="activity-details">
                                <h4>Currumbin Wildlife Sanctuary</h4>
                                <p>Visit Australia's premier wildlife sanctuary. Hand-feed kangaroos, cuddle koalas, watch crocodile feeding, and learn about native Australian animals in their natural habitats.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>TreeTop Challenge</h4>
                                <p>Experience the elevated rope courses and zip-lines through the treetops, offering an adventurous way to explore the Australian rainforest canopy.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">4</div>
                        <div>
                            <h3>Movie World & Casino Night</h3>
                            <p>Hollywood Magic and Entertainment</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>Warner Bros. Movie World</h4>
                                <p>Experience the magic of movies at Australia's Movie World. Enjoy thrilling rides based on DC Comics superheroes, Looney Tunes characters, and blockbuster films.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>DC Rivals HyperCoaster</h4>
                                <p>Challenge yourself on the Southern Hemisphere's longest, tallest, and fastest HyperCoaster. Experience backwards and forwards rides for double the thrills!</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:30</div>
                            <div class="activity-details">
                                <h4>Hollywood Stunt Show</h4>
                                <p>Watch professional stunt performers recreate spectacular movie scenes with explosions, car chases, and death-defying stunts in this action-packed live show.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>The Star Casino & Dining</h4>
                                <p>Try your luck at The Star Casino, followed by dinner at one of the premium restaurants. Enjoy world-class entertainment, gaming, and fine dining experiences.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">5</div>
                        <div>
                            <h3>Hinterland Adventure & Departure</h3>
                            <p>Natural Wonders and Fond Farewells</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">08:30</div>
                            <div class="activity-details">
                                <h4>Springbrook National Park</h4>
                                <p>Explore the UNESCO World Heritage-listed Springbrook National Park. Discover ancient rainforests, crystal-clear pools, and breathtaking waterfalls in this natural paradise.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:30</div>
                            <div class="activity-details">
                                <h4>Natural Bridge Waterfall</h4>
                                <p>Hike to the famous Natural Bridge waterfall formed by a waterfall flowing over a basalt cave. Take photos of this unique geological formation surrounded by subtropical rainforest.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:30</div>
                            <div class="activity-details">
                                <h4>Hinterland Lunch & Shopping</h4>
                                <p>Enjoy a farewell lunch at a local hinterland café featuring fresh Australian produce. Browse local artisan shops for unique souvenirs and handcrafted goods.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Transfer to Gold Coast Airport</h4>
                                <p>Take the comfortable shuttle transfer to Gold Coast Airport for your departure flight, carrying unforgettable memories of Australia's beach paradise.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="rooms" class="tab-content">
                <div class="section-header">
                    <h2>Choose Your Perfect Beachfront Accommodation</h2>
                    <p>Select from our luxury beachfront resort rooms with stunning ocean views</p>
                </div>
                <div class="room-types-grid">
                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 0</div>
                        </div>
                        <div class="room-content">
                            <h3>Ocean View Twin Room</h3>
                            <p>A comfortable modern room with partial ocean views and contemporary amenities.</p>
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
                                    <i class="fas fa-water"></i>
                                    <span>Partial Ocean View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-snowflake"></i>
                                    <span>Air Conditioning</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-swimming-pool"></i>
                                    <span>Pool Access</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-tv"></i>
                                    <span>Smart TV</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 30 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 650</div>
                        </div>
                        <div class="room-content">
                            <h3>Deluxe Beachfront Suite</h3>
                            <p>Spacious suite with direct beach access and unobstructed ocean views.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-water"></i>
                                    <span>Full Ocean View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-door-open"></i>
                                    <span>Private Balcony</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-glass-cheers"></i>
                                    <span>Mini Bar</span>
                                </div>
                                 <div class="room-feature">
                                    <i class="fas fa-coffee"></i>
                                    <span>Coffee Machine</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Spa Bathtub</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 45 sqm | <strong>Occupancy:</strong> 2 Adults + 1 Child</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 1200</div>
                        </div>
                        <div class="room-content">
                            <h3>Presidential Penthouse</h3>
                            <p>Luxurious penthouse with panoramic ocean and skyline views, private pool access.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>Master Suite + Sofa Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-city"></i>
                                    <span>360° Views</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-couch"></i>
                                    <span>Separate Living Area</span>
                                </div>
                                 <div class="room-feature">
                                    <i class="fas fa-swimming-pool"></i>
                                    <span>Private Pool</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-utensils"></i>
                                    <span>Full Kitchen</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-concierge-bell"></i>
                                    <span>Concierge Service</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 120 sqm | <strong>Occupancy:</strong> 4 Adults + 2 Children</p>
                        </div>
                    </div>
                </div>
            </div>

            <div id="booking" class="tab-content">
                <div class="booking-section">
                    <div class="booking-header">
                        <div class="booking-price">RM 4,999</div>
                        <div class="booking-price-note">per person (twin sharing)</div>
                    </div>
                    <div class="booking-content">
                        <h3>Select Your Departure Date</h3>
                        <div class="departure-dates">
                            <div class="date-option" data-date="2025-02-20" data-price="5299">
                                <div class="date-month">Feb</div>
                                <div class="date-day">20-24</div>
                                <div class="date-availability">8 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-04-15" data-price="4999">
                                <div class="date-month">April</div>
                                <div class="date-day">15-19</div>
                                <div class="date-availability">12 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-06-10" data-price="5499">
                                <div class="date-month">June</div>
                                <div class="date-day">10-14</div>
                                <div class="date-availability">6 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-08-25" data-price="5799">
                                <div class="date-month">Aug</div>
                                <div class="date-day">25-29</div>
                                <div class="date-availability">4 seats available</div>
                            </div>
                             <div class="date-option" data-date="2025-11-12" data-price="4999">
                                <div class="date-month">Nov</div>
                                <div class="date-day">12-16</div>
                                <div class="date-availability">14 seats available</div>
                            </div>
                        </div>

                        <h3>Booking Details</h3>
                        <div class="booking-form">
                            <div class="form-group">
                                <select id="room-type">
                                    <option value="ocean">Ocean View Twin Room (+RM 0)</option>
                                    <option value="deluxe">Deluxe Beachfront Suite (+RM 650)</option>
                                    <option value="penthouse">Presidential Penthouse (+RM 1200)</option>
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
                                <input type="text" placeholder="Special Requests (dietary requirements, mobility assistance, etc.)" id="special-requests">
                            </div>
                        </div>

                        <div class="booking-summary">
                            <div class="summary-row">
                                <span>Base Package (2 Adults)</span>
                                <span id="base-price">RM 9,998</span>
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
                                <span id="service-tax">RM 600</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total Amount</span>
                                <span id="total-price">RM 10,598</span>
                            </div>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Package Includes:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>4 nights beachfront resort accommodation with daily breakfast</li>
                                <li>Return Gold Coast Airport transfers</li>
                                <li>Sea World 1-Day Pass</li>
                                <li>Warner Bros. Movie World 1-Day Pass</li>
                                <li>2-hour professional surfing lessons with equipment</li>
                                <li>Currumbin Wildlife Sanctuary entry</li>
                                <li>Springbrook National Park guided tour</li>
                                <li>Welcome dinner at SkyPoint Observation Deck</li>
                                <li>Travel insurance coverage</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Not Included:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>International flights to/from Gold Coast (OOL)</li>
                                <li>Lunches and dinners (except welcome dinner)</li>
                                <li>Personal expenses and optional activities</li>
                                <li>Theme park fast passes</li>
                                <li>Casino gaming chips</li>
                                <li>Tips for guides and drivers</li>
                                <li>Visa fees (if applicable)</li>
                            </ul>
                        </div>

                        <button class="btn-book" onclick="handleBooking()">
                            <i class="fas fa-umbrella-beach"></i> Book This Package
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
            window.packageDetailConfig = {
            packageName: 'Gold Coast Beach Paradise',
            defaultPrice: 4999,
            roomUpgrades: {
                'ocean': 0,
                'deluxe': 650,
                'penthouse': 1200
            },
            paymentPageUrl: '../../payment.php'
        };
    </script>
    <?php
        include '../../Include/footer.php';
    ?>
</body>
</html>