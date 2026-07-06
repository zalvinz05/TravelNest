<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Melbourne Cultural Journey - Melbourne, Australia | TravelNest</title>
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
                        url('../../images/countries/australia/Melbourne.jpg') center/cover;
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
            <h1>Melbourne Cultural Journey</h1>
            <p><i class="fas fa-map-marker-alt"></i> Melbourne, Australia • 6 Days / 5 Nights</p>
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
                            <h3>Arrival & City Center Discovery</h3>
                            <p>Welcome to Melbourne - Laneways & Coffee Culture</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Airport Pickup & Hotel Check-in</h4>
                                <p>Arrive at Melbourne Airport. Private transfer to your hotel in the CBD. Check-in and welcome coffee at a renowned local café.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Iconic Laneways Walking Tour</h4>
                                <p>Explore Melbourne's famous street art scene through Hosier Lane, AC/DC Lane, and Centre Place with expert local guide.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:30</div>
                            <div class="activity-details">
                                <h4>Federation Square & Cultural Hub</h4>
                                <p>Visit Australia's premier cultural destination with contemporary architecture and riverside location.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:30</div>
                            <div class="activity-details">
                                <h4>Rooftop Dinner at Eureka Skydeck</h4>
                                <p>Welcome dinner with panoramic city views from the Southern Hemisphere's highest observation deck.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">2</div>
                        <div>
                            <h3>Great Ocean Road Adventure</h3>
                            <p>Coastal Scenic Drive & Twelve Apostles</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">07:00</div>
                            <div class="activity-details">
                                <h4>Early Departure & Breakfast Stop</h4>
                                <p>Begin the scenic Great Ocean Road journey with breakfast at Torquay, surf capital of Australia.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>Surf Coast & Bells Beach</h4>
                                <p>Visit the legendary surf break and learn about Australian surf culture at the Surf World Museum.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>Lorne Coastal Town</h4>
                                <p>Stroll along the pristine beach and explore the charming seaside town with its cafés and galleries.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Apollo Bay Lunch</h4>
                                <p>Fresh seafood lunch overlooking the dramatic coastline and Southern Ocean waves.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:30</div>
                            <div class="activity-details">
                                <h4>Twelve Apostles & Port Campbell</h4>
                                <p>Marvel at these iconic limestone stacks rising from the ocean, one of Australia's most photographed landmarks.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Return to Melbourne</h4>
                                <p>Scenic drive back through the Otway Ranges with stops at koala spotting locations.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">3</div>
                        <div>
                            <h3>Yarra Valley Wine Experience</h3>
                            <p>Premium Wineries & Gourmet Food Tasting</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Departure to Yarra Valley</h4>
                                <p>Scenic drive through Melbourne's eastern suburbs to the renowned Yarra Valley wine region.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:30</div>
                            <div class="activity-details">
                                <h4>Domaine Chandon Winery</h4>
                                <p>Tour the premium sparkling wine facility and learn about traditional méthode champenoise production.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Sparkling Wine Tasting</h4>
                                <p>Guided tasting of award-winning sparkling wines paired with local cheeses and charcuterie.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:30</div>
                            <div class="activity-details">
                                <h4>Gourmet Lunch at Rochford Wines</h4>
                                <p>Farm-to-table dining experience with vineyard views featuring seasonal Australian cuisine.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:30</div>
                            <div class="activity-details">
                                <h4>De Bortoli Estate Visit</h4>
                                <p>Family-owned winery tour with tastings of their premium Pinot Noir and Chardonnay varieties.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>Healesville Sanctuary</h4>
                                <p>Optional visit to see native Australian animals including kangaroos, koalas, and Tasmanian devils.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Return to Melbourne</h4>
                                <p>Evening return with wine purchases and memories of the valley. Dinner at leisure in the city.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">4</div>
                        <div>
                            <h3>Arts & Culture Immersion</h3>
                            <p>Museums, Galleries & Theater District</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>Royal Botanic Gardens Melbourne</h4>
                                <p>Guided walk through one of the world's finest botanic gardens with rare plants and lake views.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>National Gallery of Victoria</h4>
                                <p>Explore Australia's premier art museum featuring international masterpieces and Indigenous Australian art.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Lunch at Southbank Promenade</h4>
                                <p>Riverside dining with views of the Yarra River and city skyline at a contemporary Australian restaurant.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Queen Victoria Market</h4>
                                <p>Historic market exploration with local produce, artisan goods, and multicultural food experiences.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:30</div>
                            <div class="activity-details">
                                <h4>Block Arcade & Royal Arcade</h4>
                                <p>Discover Melbourne's elegant Victorian-era shopping arcades with boutique stores and cafés.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:30</div>
                            <div class="activity-details">
                                <h4>Theater Performance</h4>
                                <p>Evening show at Princess Theatre or Her Majesty's Theatre in Melbourne's famous theater district.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">5</div>
                        <div>
                            <h3>Brighton Beach & St. Kilda</h3>
                            <p>Coastal Suburbs & Penguin Colony</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Brighton Beach Bathing Boxes</h4>
                                <p>Visit Melbourne's iconic colorful beach huts, perfect for photography and coastal walks.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:30</div>
                            <div class="activity-details">
                                <h4>Half Moon Bay & Black Rock</h4>
                                <p>Explore the historic sea baths and learn about Melbourne's beach culture and swimming traditions.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>St. Kilda Esplanade</h4>
                                <p>Stroll along the famous waterfront promenade with palm trees and amusement park attractions.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Lunch at Acland Street</h4>
                                <p>Multicultural dining experience on the famous cake shop street with European-style patisseries.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Luna Park Melbourne</h4>
                                <p>Optional visit to the historic amusement park with its iconic grinning face entrance.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>St. Kilda Pier Penguins</h4>
                                <p>Evening penguin viewing at the breakwater where little penguins return to their nests at sunset.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:30</div>
                            <div class="activity-details">
                                <h4>Farewell Dinner Cruise</h4>
                                <p>Celebration dinner aboard a Yarra River cruise with city lights and three-course Australian cuisine.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">6</div>
                        <div>
                            <h3>Departure</h3>
                            <p>Last Morning Shopping & Airport Transfer</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Hotel Check-out</h4>
                                <p>Late check-out and final packing. Store luggage at hotel if needed for last-minute activities.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>Collins Street Shopping</h4>
                                <p>Last-minute shopping for Australian souvenirs, Tim Tams, wine, and designer goods along the Paris End.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Airport Transfer</h4>
                                <p>Private transfer to Melbourne Airport for your departure flight with complimentary bottled water.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Room Types Tab -->
            <div id="rooms" class="tab-content">
                <div class="section-header">
                    <h2>Choose Your Perfect Accommodation</h2>
                    <p>Select from our carefully curated room types for the ultimate Melbourne experience</p>
                </div>
                <div class="room-types-grid">
                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 0</div>
                        </div>
                        <div class="room-content">
                            <h3>City View Standard Room</h3>
                            <p>Modern accommodation in the heart of Melbourne CBD with contemporary amenities and city skyline views.</p>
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
                                    <span>Smart TV</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-snowflake"></i>
                                    <span>Climate Control</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Rain Shower</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-coffee"></i>
                                    <span>Coffee Machine</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 35 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 800</div>
                        </div>
                        <div class="room-content">
                            <h3>Southbank River Suite</h3>
                            <p>Premium suite overlooking the Yarra River with separate living area and premium amenities.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-couch"></i>
                                    <span>Separate Lounge</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-water"></i>
                                    <span>River Views</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-door-open"></i>
                                    <span>Private Balcony</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-glass-cheers"></i>
                                    <span>Welcome Wine</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-concierge-bell"></i>
                                    <span>Concierge Access</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 65 sqm | <strong>Occupancy:</strong> 2 Adults + 1 Child</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 1200</div>
                        </div>
                        <div class="room-content">
                            <h3>Collins Street Penthouse</h3>
                            <p>Luxury penthouse suite with panoramic city views, premium furnishings, and exclusive services.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-home"></i>
                                    <span>Full Living Area</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-utensils"></i>
                                    <span>Full Kitchen</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-spa"></i>
                                    <span>Spa Bath</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-car"></i>
                                    <span>Chauffeur Service</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-crown"></i>
                                    <span>VIP Treatment</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 120 sqm | <strong>Occupancy:</strong> 4 Adults</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Tab -->
            <div id="booking" class="tab-content">
                <div class="booking-section">
                    <div class="booking-header">
                        <div class="booking-price">RM 5,499</div>
                        <div class="booking-price-note">per person (twin sharing)</div>
                    </div>
                    <div class="booking-content">
                        <h3>Select Your Departure Date</h3>
                        <div class="departure-dates">
                            <div class="date-option" data-date="2025-04-12" data-price="5499">
                                <div class="date-month">April</div>
                                <div class="date-day">12-17</div>
                                <div class="date-availability">10 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-05-10" data-price="5799">
                                <div class="date-month">May</div>
                                <div class="date-day">10-15</div>
                                <div class="date-availability">8 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-06-14" data-price="6199">
                                <div class="date-month">June</div>
                                <div class="date-day">14-19</div>
                                <div class="date-availability">12 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-07-19" data-price="6599">
                                <div class="date-month">July</div>
                                <div class="date-day">19-24</div>
                                <div class="date-availability">6 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-08-16" data-price="6399">
                                <div class="date-month">August</div>
                                <div class="date-day">16-21</div>
                                <div class="date-availability">9 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-09-13" data-price="5899">
                                <div class="date-month">September</div>
                                <div class="date-day">13-18</div>
                                <div class="date-availability">15 seats available</div>
                            </div>
                        </div>

                        <h3>Booking Details</h3>
                        <div class="booking-form">
                            <div class="form-group">
                                <select id="room-type">
                                    <option value="city">City View Standard Room (+RM 0)</option>
                                    <option value="river">Southbank River Suite (+RM 800)</option>
                                    <option value="penthouse">Collins Street Penthouse (+RM 1200)</option>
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
                                <span id="base-price">RM 10,998</span>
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
                                <span id="service-tax">RM 660</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total Amount</span>
                                <span id="total-price">RM 11,658</span>
                            </div>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Package Includes:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>5 nights accommodation with daily breakfast</li>
                                <li>Return airport transfers and all transportation</li>
                                <li>Great Ocean Road full-day scenic tour</li>
                                <li>Yarra Valley wine tasting experience with lunch</li>
                                <li>Melbourne laneways and street art guided tour</li>
                                <li>National Gallery of Victoria admission</li>
                                <li>Theater show tickets in Melbourne's theater district</li>
                                <li>St. Kilda penguin viewing experience</li>
                                <li>Yarra River farewell dinner cruise</li>
                                <li>Travel insurance coverage</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Not Included:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>International flights to/from Melbourne</li>
                                <li>Lunches and dinners not specified</li>
                                <li>Personal expenses and shopping</li>
                                <li>Optional activities and attractions</li>
                                <li>Tips for guides and drivers</li>
                                <li>Alcoholic beverages during meals (unless specified)</li>
                                <li>Luna Park admission (optional activity)</li>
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
            packageName: 'Melbourne Cultural Journey',
            defaultPrice: 5499,
            roomUpgrades: {
                'city': 0,
                'river': 800,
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