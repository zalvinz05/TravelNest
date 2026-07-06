<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Colca Canyon Adventure - Arequipa, Peru | TravelNest</title>
    <link rel="stylesheet" href="../../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <script src="../../script.js"></script>
    <style>
       
        .package-hero {
            height: 60vh;
            margin-bottom: 0;
            position: relative;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                        url('../../images/countries/peru/Arequipa.jpg') center/cover;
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
            <h1>Colca Canyon Adventure</h1>
            <p><i class="fas fa-map-marker-alt"></i> Arequipa, Peru • 6 Days / 5 Nights</p>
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
                            <h3>Arrival in the White City</h3>
                            <p>Welcome to Arequipa - UNESCO World Heritage Exploration</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Airport Pickup & Hotel Check-in</h4>
                                <p>Arrive at Rodríguez Ballón International Airport. Private transfer to your colonial-style hotel in Arequipa's historic center. Check-in and acclimatization time.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Historic Center Walking Tour</h4>
                                <p>Explore Arequipa's stunning colonial architecture made from white volcanic sillar stone. Visit the main cathedral and surrounding plazas.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>Santa Catalina Monastery</h4>
                                <p>Tour the colorful 16th-century monastery, a city within a city, featuring vibrant patios, chapels, and living quarters.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:30</div>
                            <div class="activity-details">
                                <h4>Welcome Dinner & Folklore Show</h4>
                                <p>Traditional Peruvian cuisine dinner featuring local specialties like rocoto relleno, accompanied by Andean music and dance performance.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">2</div>
                        <div>
                            <h3>Journey to Colca Canyon</h3>
                            <p>Scenic Drive Through the Andes</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">07:00</div>
                            <div class="activity-details">
                                <h4>Departure to Colca Valley</h4>
                                <p>Early morning departure through the Andes mountains. Pass through the National Reserve of Salinas and Aguada Blanca.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>Vicuña Observation Stop</h4>
                                <p>Wildlife viewing stop to observe vicuñas (wild relatives of llamas) and other high-altitude fauna in their natural habitat.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Lunch at Patapampa Pass</h4>
                                <p>Traditional Andean lunch at 4,910 meters above sea level with spectacular views of volcanic peaks including Misti and Chachani.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:30</div>
                            <div class="activity-details">
                                <h4>Chivay Arrival & Hot Springs</h4>
                                <p>Arrive in Chivay town, check-in to local accommodation. Optional visit to La Calera hot springs for relaxation after the mountain journey.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Local Dinner</h4>
                                <p>Traditional dinner at a local restaurant featuring quinoa soup, alpaca meat, and other regional specialties.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">3</div>
                        <div>
                            <h3>Condor Viewing & Canyon Exploration</h3>
                            <p>The World's Deepest Canyon Adventure</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">06:00</div>
                            <div class="activity-details">
                                <h4>Cruz del Condor Viewpoint</h4>
                                <p>Early departure to the famous Cruz del Condor viewpoint. Witness the majestic Andean condors soaring on thermal currents above the canyon.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">08:30</div>
                            <div class="activity-details">
                                <h4>Traditional Villages Tour</h4>
                                <p>Visit the picturesque villages of Pinchollo, Maca, and Achoma, known for their colonial churches and traditional way of life.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Agricultural Terraces Walk</h4>
                                <p>Explore the ancient pre-Inca agricultural terraces still in use today, learning about traditional farming methods in the Andes.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:30</div>
                            <div class="activity-details">
                                <h4>Local Handicraft Workshop</h4>
                                <p>Visit a local family to learn about traditional textile weaving using alpaca wool and natural dyes from local plants.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Stargazing Experience</h4>
                                <p>Evening astronomy session in the clear mountain air, learning about Andean constellations and Inca astronomy.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">4</div>
                        <div>
                            <h3>Canyon Trekking Adventure</h3>
                            <p>Deep Canyon Exploration & Oasis Discovery</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">07:00</div>
                            <div class="activity-details">
                                <h4>Canyon Descent Trek</h4>
                                <p>Challenging but rewarding trek down into the Colca Canyon, descending 1,200 meters through dramatic landscapes and changing ecosystems.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>Sangalle Oasis</h4>
                                <p>Arrive at the green oasis of Sangalle at the canyon bottom. Rest, swim in natural pools, and enjoy the contrast of tropical vegetation.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Riverside Lunch</h4>
                                <p>Fresh lunch by the Colca River, featuring local trout and organic vegetables grown in the oasis gardens.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Canyon Floor Exploration</h4>
                                <p>Explore the canyon floor, visit local families, and learn about life in one of the world's most remote settlements.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Overnight at Oasis Lodge</h4>
                                <p>Unique overnight experience at a rustic eco-lodge in the canyon, with basic but comfortable accommodations under the stars.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">5</div>
                        <div>
                            <h3>Canyon Ascent & Return Journey</h3>
                            <p>Sunrise Trek & Cultural Immersion</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">05:00</div>
                            <div class="activity-details">
                                <h4>Sunrise Canyon Ascent</h4>
                                <p>Early morning trek back up the canyon walls, climbing 1,200 meters with spectacular sunrise views over the Andes mountains.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Victory Breakfast</h4>
                                <p>Well-deserved breakfast at the canyon rim after completing the challenging ascent, with panoramic views of your achievement.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>Yanque Village & Hot Springs</h4>
                                <p>Visit the charming colonial village of Yanque with its beautiful church, then relax in therapeutic hot springs.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Return Journey to Arequipa</h4>
                                <p>Scenic drive back to Arequipa through different route, stopping at viewpoints and local markets along the way.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:30</div>
                            <div class="activity-details">
                                <h4>Farewell Dinner</h4>
                                <p>Celebration dinner at a rooftop restaurant with views of Misti volcano, featuring gourmet interpretations of Peruvian classics.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">6</div>
                        <div>
                            <h3>Departure</h3>
                            <p>Final Explorations & Airport Transfer</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Hotel Check-out</h4>
                                <p>Late check-out and final packing. Store luggage at hotel if needed for last-minute activities.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>San Camilo Market</h4>
                                <p>Visit the vibrant local market for last-minute souvenirs, local textiles, and taste exotic Amazonian fruits.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Optional Museum Visit</h4>
                                <p>Optional visit to the Museum of Andean Sanctuaries to see Juanita, the famous Inca ice maiden mummy.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Airport Transfer</h4>
                                <p>Private transfer to Rodríguez Ballón International Airport for your departure flight.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Room Types Tab -->
            <div id="rooms" class="tab-content">
                <div class="section-header">
                    <h2>Choose Your Perfect Accommodation</h2>
                    <p>Experience authentic Andean hospitality with our carefully selected accommodations</p>
                </div>
                <div class="room-types-grid">
                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://cdn.pixabay.com/photo/2016/11/18/17/20/living-room-1835923_1280.jpg')">
                            <div class="room-price">+RM 0</div>
                        </div>
                        <div class="room-content">
                            <h3>Colonial Standard Room</h3>
                            <p>Comfortable room in historic colonial building with traditional Peruvian décor and modern amenities.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>Twin/Double Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-wifi"></i>
                                    <span>Free WiFi</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-snowflake"></i>
                                    <span>Heating</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Private Bathroom</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-coffee"></i>
                                    <span>Coca Tea</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-mountain"></i>
                                    <span>City Views</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 25 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1590490360182-c33d57733427?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 300</div>
                        </div>
                        <div class="room-content">
                            <h3>Deluxe Volcano View</h3>
                            <p>Superior room with stunning views of Misti volcano and luxurious Andean-inspired furnishings.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-couch"></i>
                                    <span>Seating Area</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-mountain"></i>
                                    <span>Volcano View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-door-open"></i>
                                    <span>Private Balcony</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Rain Shower</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-glass-cheers"></i>
                                    <span>Welcome Pisco</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 35 sqm | <strong>Occupancy:</strong> 2 Adults + 1 Child</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 600</div>
                        </div>
                        <div class="room-content">
                            <h3>Presidential Suite</h3>
                            <p>Luxurious suite with panoramic views, separate living area, and exclusive concierge service.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-couch"></i>
                                    <span>Living Room</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-utensils"></i>
                                    <span>Kitchenette</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-spa"></i>
                                    <span>Jacuzzi Tub</span>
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
                            <p><strong>Size:</strong> 65 sqm | <strong>Occupancy:</strong> 2 Adults + 2 Children</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Tab -->
            <div id="booking" class="tab-content">
                <div class="booking-section">
                    <div class="booking-header">
                        <div class="booking-price">RM 2,699</div>
                        <div class="booking-price-note">per person (twin sharing)</div>
                    </div>
                    <div class="booking-content">
                        <h3>Select Your Departure Date</h3>
                        <div class="departure-dates">
                            <div class="date-option" data-date="2025-04-15" data-price="2699">
                                <div class="date-month">April</div>
                                <div class="date-day">15-20</div>
                                <div class="date-availability">6 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-05-20" data-price="2799">
                                <div class="date-month">May</div>
                                <div class="date-day">20-25</div>
                                <div class="date-availability">8 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-06-10" data-price="2899">
                                <div class="date-month">June</div>
                                <div class="date-day">10-15</div>
                                <div class="date-availability">4 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-07-08" data-price="3199">
                                <div class="date-month">July</div>
                                <div class="date-day">8-13</div>
                                <div class="date-availability">12 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-08-19" data-price="2999">
                                <div class="date-month">August</div>
                                <div class="date-day">19-24</div>
                                <div class="date-availability">10 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-09-16" data-price="2799">
                                <div class="date-month">September</div>
                                <div class="date-day">16-21</div>
                                <div class="date-availability">14 seats available</div>
                            </div>
                        </div>

                        <h3>Booking Details</h3>
                        <div class="booking-form">
                            <div class="form-group">
                                <select id="room-type">
                                    <option value="standard">Colonial Standard Room (+RM 0)</option>
                                    <option value="deluxe">Deluxe Volcano View (+RM 300)</option>
                                    <option value="suite">Presidential Suite (+RM 600)</option>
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
                                <input type="text" placeholder="Special Requests (dietary requirements, mobility needs, etc.)" id="special-requests">
                            </div>
                        </div>

                        <div class="booking-summary">
                            <div class="summary-row">
                                <span>Base Package (2 Adults)</span>
                                <span id="base-price">RM 5,398</span>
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
                                <span id="service-tax">RM 324</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total Amount</span>
                                <span id="total-price">RM 5,722</span>
                            </div>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Package Includes:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>5 nights accommodation with daily breakfast</li>
                                <li>Return airport transfers</li>
                                <li>All sightseeing tours with English-speaking guide</li>
                                <li>Entrance fees to all mentioned attractions</li>
                                <li>Colca Canyon trekking with overnight at oasis</li>
                                <li>All meals during canyon trek</li>
                                <li>Traditional cultural experiences and workshops</li>
                                <li>Hot springs entrance fees</li>
                                <li>Professional trekking equipment</li>
                                <li>Travel insurance coverage</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Not Included:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>International flights to/from Peru</li>
                                <li>Domestic flights within Peru</li>
                                <li>Meals not specified in itinerary</li>
                                <li>Personal expenses and shopping</li>
                                <li>Optional activities and excursions</li>
                                <li>Tips for guides and drivers</li>
                                <li>Tourist tax and entrance fees not mentioned</li>
                                <li>Altitude sickness medication</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Important Notes:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>Moderate to challenging physical fitness required for canyon trekking</li>
                                <li>Altitude ranges from 2,300m to 4,910m - acclimatization recommended</li>
                                <li>Weather can vary significantly - pack layers</li>
                                <li>Canyon trek includes basic accommodation at oasis</li>
                                <li>Coca tea provided to help with altitude adjustment</li>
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
            packageName: 'Colca Canyon Adventure - Arequipa',
            defaultPrice: 2699,
            roomUpgrades: {
                'standard': 0,
                'deluxe': 300,
                'suite': 600
            },
            paymentPageUrl: '../../payment.php'
        };
    </script>
    <?php
        include '../../Include/footer.php';
    ?>
</body>
</html>