<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matterhorn Classic | TravelNest</title>
    <link rel="stylesheet" href="../../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <script src="../../script.js"></script> 
    <style>
        .package-hero {
            height: 60vh;
            margin-bottom: 0;
            position: relative;
            background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), 
                        url('../../images/countries/switzerland/zermatt.jpg') center/cover;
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
            <h1>Matterhorn Classic</h1>
            <p><i class="fas fa-map-marker-alt"></i> Zermatt, Switzerland • 6 Days / 5 Nights</p>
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
                            <h3>Arrival in Zermatt & Matterhorn First Views</h3>
                            <p>Welcome to the Heart of the Swiss Alps</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Zurich Airport to Zermatt Journey</h4>
                                <p>Take the scenic train journey via Visp to Zermatt (approximately 3.5 hours). Experience Switzerland's efficient railway system through stunning Alpine landscapes.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Hotel Check-in & Zermatt Orientation</h4>
                                <p>Check into your Alpine resort hotel and take a leisurely walk through car-free Zermatt village, admiring traditional chalets and mountain atmosphere.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:30</div>
                            <div class="activity-details">
                                <h4>First Matterhorn Viewing</h4>
                                <p>Head to one of Zermatt's best viewpoints for your first glimpse of the iconic Matterhorn pyramid, weather permitting. Perfect for sunset photography.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:30</div>
                            <div class="activity-details">
                                <h4>Welcome Swiss Dinner</h4>
                                <p>Traditional Swiss dinner featuring local specialties like raclette, fondue, or Valais-style lamb, accompanied by regional wines in a cozy mountain restaurant.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">2</div>
                        <div>
                            <h3>Gornergrat Railway & Glacier Paradise</h3>
                            <p>Journey to Europe's Highest Train Station</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">08:30</div>
                            <div class="activity-details">
                                <h4>Gornergrat Railway Journey</h4>
                                <p>Board the historic cogwheel train for a spectacular 33-minute journey to Gornergrat at 3,089m, offering breathtaking views of 29 peaks over 4,000m high.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Gornergrat Summit Experience</h4>
                                <p>Enjoy panoramic views of the Matterhorn, Monte Rosa massif, and Gorner Glacier. Visit the observatory and take memorable photos at Switzerland's most famous viewpoint.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Alpine Restaurant Lunch</h4>
                                <p>Lunch at Europe's highest open-air restaurant with stunning mountain views, featuring Swiss Alpine cuisine and regional specialties.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Hiking or Leisurely Walk</h4>
                                <p>Choose between a moderate Alpine hike to Riffelberg or a leisurely walk around the Gornergrat area, both offering spectacular Matterhorn views.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:30</div>
                            <div class="activity-details">
                                <h4>Return to Zermatt</h4>
                                <p>Descent by cogwheel train with opportunities for photos at various stops. Evening free to explore Zermatt's shops, bars, or relax at the hotel spa.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">3</div>
                        <div>
                            <h3>Klein Matterhorn & Glacier Paradise</h3>
                            <p>Europe's Highest Cable Car Station</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">08:00</div>
                            <div class="activity-details">
                                <h4>Cable Car to Klein Matterhorn</h4>
                                <p>Take the spectacular cable car journey to Klein Matterhorn at 3,883m - the highest cable car station in Europe, passing through Furi and Trockener Steg.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Glacier Paradise Experience</h4>
                                <p>Explore the Glacier Paradise with its ice palace, glacier crevasse walk, and observation deck offering 360-degree Alpine panoramas including the Italian and French Alps.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Year-Round Skiing (Optional)</h4>
                                <p>Experience summer skiing on the Theodul Glacier (equipment rental available) or enjoy snow activities regardless of the season at this permanent snow field.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Schwarzsee Cable Car Stop</h4>
                                <p>Descend with a stop at Schwarzsee (Black Lake), offering the classic postcard view of the Matterhorn reflected in the alpine lake, perfect for photography.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Hike to Zermatt</h4>
                                <p>Optional scenic hike from Schwarzsee back to Zermatt (2 hours) through Alpine meadows, or return by cable car for a relaxing afternoon in the village.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">4</div>
                        <div>
                            <h3>Sunnegga Paradise & Alpine Adventures</h3>
                            <p>Family-Friendly Mountain Experience</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Sunnegga Funicular Railway</h4>
                                <p>Take the underground funicular to Sunnegga at 2,288m in just 4 minutes, known as Zermatt's sunny terrace with excellent Matterhorn views.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Leisspitz Cable Car Extension</h4>
                                <p>Continue to Blauherd and optionally to Unterrothorn (3,103m) for more spectacular Alpine panoramas and hiking opportunities.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Alpine Lake Experience</h4>
                                <p>Visit the beautiful Stellisee lake with its perfect Matterhorn reflection, one of the most photographed spots in the Alps. Easy walk suitable for all fitness levels.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Mountain Restaurant Lunch</h4>
                                <p>Traditional Swiss mountain lunch at Sunnegga with sun terrace dining and panoramic views, featuring local Alpine specialties and Swiss wines.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:30</div>
                            <div class="activity-details">
                                <h4>Adventure Activities</h4>
                                <p>Choose from mountain biking, paragliding (weather permitting), Alpine slide, or simply relaxing on the sunny terrace with mountain views and Swiss hospitality.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Return & Evening Free</h4>
                                <p>Return to Zermatt village. Evening at leisure to explore local boutiques, visit the Matterhorn Museum, or enjoy Swiss nightlife and mountain bars.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">5</div>
                        <div>
                            <h3>Rothorn Paradise & Alpine Villages</h3>
                            <p>Hidden Gems and Mountain Culture</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Rothorn Cable Car Journey</h4>
                                <p>Take the cable car system to Rothorn at 3,103m via Sunnegga and Blauherd, offering different perspectives of the Matterhorn and surrounding peaks.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>Alpine Hiking Experience</h4>
                                <p>Guided Alpine hike suitable for various fitness levels, exploring the high-altitude landscape, Alpine flora, and dramatic mountain scenery with expert local guide.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Traditional Mountain Hut Lunch</h4>
                                <p>Authentic Swiss mountain hut experience with hearty Alpine cuisine, local cheeses, and traditional mountain hospitality in a rustic setting.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Findeln Village Visit</h4>
                                <p>Explore the charming traditional village of Findeln with its historic wooden chalets, small chapel, and spectacular Matterhorn views from this peaceful Alpine settlement.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>Swiss Cultural Experience</h4>
                                <p>Visit local artisan workshops, learn about traditional Alpine life, and perhaps enjoy an Alphorn demonstration showcasing authentic Swiss mountain culture.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:30</div>
                            <div class="activity-details">
                                <h4>Farewell Swiss Dinner</h4>
                                <p>Special farewell dinner at a renowned Zermatt restaurant, celebrating Swiss cuisine with local wines and traditional music, creating lasting memories of your Alpine adventure.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">6</div>
                        <div>
                            <h3>Final Matterhorn Views & Departure</h3>
                            <p>Auf Wiedersehen, Switzerland</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">08:00</div>
                            <div class="activity-details">
                                <h4>Final Morning in Zermatt</h4>
                                <p>Last opportunity for Matterhorn photography, souvenir shopping on Bahnhofstrasse, or visiting the Matterhorn Museum to learn about climbing history and local culture.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:30</div>
                            <div class="activity-details">
                                <h4>Check-out & Departure Preparations</h4>
                                <p>Hotel check-out and final preparations. Store luggage if needed to enjoy final hours in Zermatt before departure.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Scenic Train Journey to Zurich</h4>
                                <p>Begin the scenic return journey to Zurich Airport via the Glacier Express route (if available) or standard train route through the beautiful Swiss countryside.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Zurich Airport Arrival</h4>
                                <p>Arrive at Zurich Airport for international departure, carrying unforgettable memories of the majestic Matterhorn and Swiss Alpine hospitality.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="rooms" class="tab-content">
                <div class="section-header">
                    <h2>Choose Your Perfect Alpine Accommodation</h2>
                    <p>Select from our carefully curated mountain resorts for the ultimate Matterhorn experience</p>
                </div>
                <div class="room-types-grid">
                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 0</div>
                        </div>
                        <div class="room-content">
                            <h3>Alpine Twin Room</h3>
                            <p>Comfortable Alpine-style accommodations with traditional Swiss décor and modern mountain amenities.</p>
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
                                    <i class="fas fa-mountain"></i>
                                    <span>Mountain View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-fire"></i>
                                    <span>Heated Floors</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Alpine Bathroom</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-coffee"></i>
                                    <span>Swiss Coffee Station</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 30 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://www.riffelalp.com/fileadmin/documents/riffelalp.ch/images/chambres-suites/Chambre_MATTERHORN_SUPERIOR/MATTERHORN_SUPERIOR_vue_hiver.jpg')">
                            <div class="room-price">+RM 850</div>
                        </div>
                        <div class="room-content">
                            <h3>Superior Matterhorn View Room</h3>
                            <p>Upgraded room with direct Matterhorn views from a private balcony, enhanced Alpine luxury amenities.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>Queen Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-mountain"></i>
                                    <span>Direct Matterhorn View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-door-open"></i>
                                    <span>Private Balcony</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-glass-cheers"></i>
                                    <span>Swiss Mini Bar</span>
                                </div>
                                 <div class="room-feature">
                                    <i class="fas fa-hot-tub"></i>
                                    <span>Alpine Spa Bath</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-robe"></i>
                                    <span>Luxury Amenities</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 40 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1591088398332-8a7791972843?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 1,650</div>
                        </div>
                        <div class="room-content">
                            <h3>Matterhorn Penthouse Suite</h3>
                            <p>Luxurious penthouse suite with panoramic Matterhorn views, fireplace, and exclusive Alpine resort services.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-couch"></i>
                                    <span>Separate Living Area</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-fire"></i>
                                    <span>Private Fireplace</span>
                                </div>
                                 <div class="room-feature">
                                    <i class="fas fa-hot-tub"></i>
                                    <span>Private Jacuzzi</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-concierge-bell"></i>
                                    <span>Butler Service</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-champagne-glasses"></i>
                                    <span>Welcome Champagne</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 75 sqm | <strong>Occupancy:</strong> 2 Adults + 1 Child</p>
                        </div>
                    </div>
                </div>
            </div>

            <div id="booking" class="tab-content">
                <div class="booking-section">
                    <div class="booking-header">
                        <div class="booking-price">RM 5,999</div>
                        <div class="booking-price-note">per person (twin sharing)</div>
                    </div>
                    <div class="booking-content">
                        <h3>Select Your Departure Date</h3>
                        <div class="departure-dates">
                            <div class="date-option" data-date="2025-03-08" data-price="5799">
                                <div class="date-month">March</div>
                                <div class="date-day">8-13</div>
                                <div class="date-availability">8 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-06-21" data-price="5999">
                                <div class="date-month">June</div>
                                <div class="date-day">21-26</div>
                                <div class="date-availability">6 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-07-19" data-price="6299">
                                <div class="date-month">July</div>
                                <div class="date-day">19-24</div>
                                <div class="date-availability">4 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-09-13" data-price="6199">
                                <div class="date-month">Sep</div>
                                <div class="date-day">13-18</div>
                                <div class="date-availability">10 seats available</div>
                            </div>
                             <div class="date-option" data-date="2025-12-06" data-price="5999">
                                <div class="date-month">Dec</div>
                                <div class="date-day">6-11</div>
                                <div class="date-availability">12 seats available</div>
                            </div>
                        </div>

                        <h3>Booking Details</h3>
                        <div class="booking-form">
                            <div class="form-group">
                                <select id="room-type">
                                    <option value="alpine">Alpine Twin Room (+RM 0)</option>
                                    <option value="superior">Superior Matterhorn View Room (+RM 850)</option>
                                    <option value="penthouse">Matterhorn Penthouse Suite (+RM 1,650)</option>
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
                                <input type="text" placeholder="Ski Equipment / Special Requests" id="special-requests">
                            </div>
                        </div>

                        <div class="booking-summary">
                            <div class="summary-row">
                                <span>Base Package (2 Adults)</span>
                                <span id="base-price">RM 11,998</span>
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
                                <span id="service-tax">RM 720</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total Amount</span>
                                <span id="total-price">RM 12,718</span>
                            </div>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Package Includes:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>5 nights accommodation in Alpine resort with daily breakfast</li>
                                <li>Return train transfers Zurich Airport - Zermatt</li>
                                <li>All mountain railway and cable car passes (6-day peak pass)</li>
                                <li>Gornergrat Railway round trip</li>
                                <li>Klein Matterhorn cable car access</li>
                                <li>Sunnegga and Rothorn cable car access</li>
                                <li>Professional English-speaking Alpine guide</li>
                                <li>Swiss Travel Pass for local transportation</li>
                                <li>Comprehensive travel insurance</li>
                                <li>Emergency mountain rescue coverage</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Not Included:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>International flights to/from Zurich</li>
                                <li>Ski equipment rental and lift passes (winter season)</li>
                                <li>Lunches and dinners (unless specified)</li>
                                <li>Personal expenses and optional activities</li>
                                <li>Paragliding and adventure sports</li>
                                <li>Spa and wellness treatments</li>
                                <li>Tips for guides and service staff</li>
                                <li>Additional excursions outside Zermatt</li>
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
            packageName: 'Matterhorn Classic',
            defaultPrice: 5999,
            roomUpgrades: {
                'alpine': 0,
                'superior': 850,
                'penthouse': 1650
            },  
            paymentPageUrl: '../../payment.php'
        };
    </script>
    <?php
        include '../../Include/footer.php';
    ?>
</body>
</html>