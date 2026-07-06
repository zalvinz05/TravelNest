<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lima Culinary & Culture | TravelNest</title>
    <link rel="stylesheet" href="../../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <script src="../../script.js"></script> 
    <style>
        .package-hero {
            height: 60vh;
            margin-bottom: 0;
            position: relative;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                        url('../../images/countries/peru/Lima.jpg') center/cover;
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
            <h1>Lima Culinary & Culture</h1>
            <p><i class="fas fa-map-marker-alt"></i> Lima, Peru 5 Days / 4 Nights</p>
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
                            <h3>Arrival in Lima & Historic Center</h3>
                            <p>Welcome to South America's Gastronomic Capital</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Airport Transfer & Hotel Check-in</h4>
                                <p>Arrive at Jorge Chávez International Airport. Transfer to your boutique hotel in the upscale Miraflores district with views of the Pacific Ocean.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Lima Historic Center UNESCO Tour</h4>
                                <p>Explore Lima's colonial heart including Plaza de Armas, Government Palace, Cathedral of Lima, and the stunning San Francisco Monastery with its catacombs.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Sunset at El Malecón</h4>
                                <p>Stroll along Lima's beautiful coastal cliffs in Miraflores, watching the Pacific sunset while learning about the district's modern development.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">20:00</div>
                            <div class="activity-details">
                                <h4>Welcome Dinner at Central Restaurant</h4>
                                <p>Begin your culinary journey at one of the World's 50 Best Restaurants, experiencing innovative Peruvian cuisine that showcases ingredients from different altitudes.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">2</div>
                        <div>
                            <h3>Market Tour & Cooking Class</h3>
                            <p>From Market to Plate</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">08:30</div>
                            <div class="activity-details">
                                <h4>Mercado de Surquillo Food Market</h4>
                                <p>Early morning visit to Lima's most authentic market with a local chef. Learn about exotic Peruvian ingredients, tropical fruits, and traditional spices.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:30</div>
                            <div class="activity-details">
                                <h4>Hands-on Peruvian Cooking Class</h4>
                                <p>Learn to prepare classic dishes including ceviche, lomo saltado, and ají de gallina in a professional cooking studio with expert instruction.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Enjoy Your Culinary Creations</h4>
                                <p>Savor the dishes you've prepared paired with traditional Peruvian beverages including pisco sour and chicha morada.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:30</div>
                            <div class="activity-details">
                                <h4>Larco Museum & Pre-Columbian Art</h4>
                                <p>Discover Peru's rich history at the Larco Museum, home to the world's largest collection of pre-Columbian art, including gold and silver artifacts.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Barranco Bohemian District</h4>
                                <p>Explore Lima's artistic quarter with its colorful street art, galleries, and colonial architecture. Visit the famous Bridge of Sighs and enjoy craft cocktails.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">3</div>
                        <div>
                            <h3>Gastronomic Adventure & Local Neighborhoods</h3>
                            <p>Street Food and Hidden Gems</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Lima Street Food Tour</h4>
                                <p>Guided tour through local neighborhoods trying authentic street food: anticuchos (grilled beef heart), tamales, picarones, and churros filled with manjar blanco.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Huacas Pucllana Archaeological Site</h4>
                                <p>Visit this impressive pre-Inca pyramid built by the Lima culture between 200-700 AD, right in the heart of modern Miraflores.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:30</div>
                            <div class="activity-details">
                                <h4>Pisco Distillery & Tasting</h4>
                                <p>Learn about Peru's national spirit at a traditional pisco distillery. Master the art of making the perfect pisco sour and try different pisco varieties.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>San Isidro El Olivar Park</h4>
                                <p>Relax in Lima's elegant financial district, walking through the beautiful olive grove park dating back to colonial times.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">20:00</div>
                            <div class="activity-details">
                                <h4>Dinner at Maido (Nikkei Cuisine)</h4>
                                <p>Experience the unique fusion of Japanese and Peruvian cuisines at this world-renowned restaurant, showcasing Lima's diverse culinary influences.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">4</div>
                        <div>
                            <h3>Callao Port & Cultural Immersion</h3>
                            <p>Maritime Heritage and Modern Art</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>Real Felipe Fortress</h4>
                                <p>Visit the historic fortress that defended Lima's port from pirates and foreign invasions. Learn about Peru's colonial military history.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>La Punta Seafood Market</h4>
                                <p>Experience Lima's freshest seafood market where local fishermen bring their daily catch. Watch ceviche being prepared with fish caught hours earlier.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Traditional Cevicheria Lunch</h4>
                                <p>Enjoy the freshest ceviche at a local family-run restaurant in Callao, accompanied by sweet potato, corn, and traditional Peruvian sides.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:30</div>
                            <div class="activity-details">
                                <h4>MATE Museum (Mario Testino)</h4>
                                <p>Explore the photography museum dedicated to famous Peruvian photographer Mario Testino, showcasing contemporary Peruvian culture and fashion.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:30</div>
                            <div class="activity-details">
                                <h4>Miraflores Boardwalk & Shopping</h4>
                                <p>Stroll the scenic malecón with panoramic ocean views, visit Larcomar shopping center built into the cliffs, and enjoy artisan craft shopping.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">20:30</div>
                            <div class="activity-details">
                                <h4>Peña Folkloric Show & Dinner</h4>
                                <p>Experience traditional Peruvian music and dance from different regions while enjoying classic criolla cuisine and regional specialties.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">5</div>
                        <div>
                            <h3>Final Culinary Experience & Departure</h3>
                            <p>Last Taste of Lima</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Chocolate & Coffee Workshop</h4>
                                <p>Learn about Peru's finest cacao and coffee beans. Participate in chocolate making and coffee cupping sessions with local artisan chocolatiers.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Pueblo Libre & National Museum</h4>
                                <p>Visit the National Museum of Archaeology to understand Peru's ancient civilizations and their culinary traditions dating back thousands of years.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:30</div>
                            <div class="activity-details">
                                <h4>Farewell Lunch at Astrid y Gastón</h4>
                                <p>Conclude your culinary journey at Gastón Acurio's flagship restaurant, celebrating the evolution of modern Peruvian cuisine with a tasting menu.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Last-Minute Shopping</h4>
                                <p>Final opportunity to purchase Peruvian gourmet products, pisco, chocolate, coffee, and traditional crafts at specialized boutiques in Miraflores.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Transfer to Jorge Chávez Airport</h4>
                                <p>Transfer to Lima's international airport for departure flights, taking with you new culinary skills and unforgettable flavors of Peru.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="rooms" class="tab-content">
                <div class="section-header">
                    <h2>Choose Your Perfect Accommodation</h2>
                    <p>Select from our carefully curated room types for the ultimate Lima culinary experience</p>
                </div>
                <div class="room-types-grid">
                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 0</div>
                        </div>
                        <div class="room-content">
                            <h3>Superior Ocean View Room</h3>
                            <p>Modern comfortable rooms with stunning Pacific Ocean views from your private balcony in the heart of Miraflores.</p>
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
                                    <span>Ocean View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-door-open"></i>
                                    <span>Private Balcony</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Marble Bathroom</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-tv"></i>
                                    <span>Smart TV</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 32 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 580</div>
                        </div>
                        <div class="room-content">
                            <h3>Deluxe Suite with Kitchenette</h3>
                            <p>Spacious suite with a fully equipped kitchenette perfect for practicing your newly learned Peruvian cooking skills.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>Queen Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-utensils"></i>
                                    <span>Full Kitchenette</span>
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
                                    <i class="fas fa-coffee"></i>
                                    <span>Coffee Station</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-concierge-bell"></i>
                                    <span>Room Service</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 45 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://cdn.pixabay.com/photo/2017/07/09/03/19/home-2486092_1280.jpg')">
                            <div class="room-price">+RM 950</div>
                        </div>
                        <div class="room-content">
                            <h3>Presidential Suite with Chef's Kitchen</h3>
                            <p>Luxurious suite with professional-grade kitchen equipment and panoramic views of both ocean and city skyline.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-city"></i>
                                    <span>Panoramic Views</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-utensils"></i>
                                    <span>Chef's Kitchen</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-wine-glass"></i>
                                    <span>Wine Cellar</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-hot-tub"></i>
                                    <span>Jacuzzi Tub</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-user-tie"></i>
                                    <span>Butler Service</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 85 sqm | <strong>Occupancy:</strong> 2 Adults + 2 Children</p>
                        </div>
                    </div>
                </div>
            </div>

            <div id="booking" class="tab-content">
                <div class="booking-section">
                    <div class="booking-header">
                        <div class="booking-price">RM 5,499</div>
                        <div class="booking-price-note">per person (twin sharing)</div>
                    </div>
                    <div class="booking-content">
                        <h3>Select Your Departure Date</h3>
                        <div class="departure-dates">
                            <div class="date-option" data-date="2025-03-20" data-price="5699">
                                <div class="date-month">March</div>
                                <div class="date-day">20-24</div>
                                <div class="date-availability">12 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-05-15" data-price="5499">
                                <div class="date-month">May</div>
                                <div class="date-day">15-19</div>
                                <div class="date-availability">16 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-07-10" data-price="5799">
                                <div class="date-month">July</div>
                                <div class="date-day">10-14</div>
                                <div class="date-availability">10 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-09-18" data-price="5499">
                                <div class="date-month">Sep</div>
                                <div class="date-day">18-22</div>
                                <div class="date-availability">14 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-11-28" data-price="5899">
                                <div class="date-month">Nov</div>
                                <div class="date-day">28-Dec 2</div>
                                <div class="date-availability">8 seats available</div>
                            </div>
                        </div>

                        <h3>Booking Details</h3>
                        <div class="booking-form">
                            <div class="form-group">
                                <select id="room-type">
                                    <option value="superior">Superior Ocean View Room (+RM 0)</option>
                                    <option value="deluxe">Deluxe Suite with Kitchenette (+RM 580)</option>
                                    <option value="presidential">Presidential Suite with Chef's Kitchen (+RM 950)</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Number of Adults (Max: 12)</label>
                                <div class="quantity-input">
                                    <button type="button" onclick="changeQuantity('adults', -1)">-</button>
                                    <input type="number" id="adults" value="2" min="1" max="12" readonly>
                                    <button type="button" onclick="changeQuantity('adults', 1)">+</button>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Number of Children (Max: 8)</label>
                                <div class="quantity-input">
                                    <button type="button" onclick="changeQuantity('children', -1)">-</button>
                                    <input type="number" id="children" value="0" min="0" max="8" readonly>
                                    <button type="button" onclick="changeQuantity('children', 1)">+</button>
                                </div>
                            </div>
                            <div class="form-group">
                                <input type="text" placeholder="Special Requests (dietary restrictions, allergies, etc.)" id="special-requests">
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
                                <li>4 nights accommodation with daily breakfast</li>
                                <li>Airport transfers in Lima</li>
                                <li>Professional culinary guide throughout the program</li>
                                <li>Hands-on Peruvian cooking class with market tour</li>
                                <li>Street food tour with local guide</li>
                                <li>Pisco distillery visit and tasting session</li>
                                <li>Chocolate and coffee workshop</li>
                                <li>All entrance fees to museums and attractions</li>
                                <li>5 premium restaurant meals (Central, Maido, Astrid y Gastón)</li>
                                <li>Traditional folkloric show with dinner</li>
                                <li>Historic center UNESCO site guided tour</li>
                                <li>Transportation to all activities</li>
                                <li>Travel insurance coverage</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Not Included:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>International flights to/from Lima</li>
                                <li>Lunches and dinners not specified in itinerary</li>
                                <li>Alcoholic beverages (except during tastings)</li>
                                <li>Personal expenses and optional activities</li>
                                <li>Tips for guides and drivers</li>
                                <li>Visa fees (if applicable)</li>
                                <li>Additional cooking classes or food tours</li>
                                <li>Room service and minibar charges</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Perfect For:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>Food enthusiasts and culinary adventurers</li>
                                <li>Those interested in learning traditional cooking techniques</li>
                                <li>Travelers wanting to experience authentic local culture</li>
                                <li>Anyone looking to explore Peru's gastronomic heritage</li>
                                <li>Couples seeking a romantic culinary getaway</li>
                            </ul>
                        </div>

                        <button class="btn-book" onclick="handleBooking()">
                            <i class="fas fa-utensils"></i> Book This Culinary Journey
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        window.packageDetailConfig = {
            packageName: 'Lima Culinary & Culture',
            defaultPrice: 5499,
            roomUpgrades: {
                'superior': 0,
                'deluxe': 580,
                'presidential': 950
            },
            paymentPageUrl: '../../payment.php'
        };
    </script>
    <?php
        include '../../Include/footer.php';
    ?>
</body>
</html>