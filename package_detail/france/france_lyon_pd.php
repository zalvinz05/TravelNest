<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lyon Culinary Journey | TravelNest</title>
    <link rel="stylesheet" href="../../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <script src="../../script.js"></script> 
    <style>
        .package-hero {
            height: 60vh;
            margin-bottom: 0;
            position: relative;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                        url('../../images/countries/france/Lyon.jpg') center/cover;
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
            <h1>Lyon Culinary Journey</h1>
            <p><i class="fas fa-map-marker-alt"></i> Lyon, France • 5 Days / 4 Nights</p>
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
                            <h3>Arrival in Lyon & Vieux Lyon Discovery</h3>
                            <p>Welcome to the Gastronomic Capital of the World</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Lyon-Saint Exupéry Airport Transfer</h4>
                                <p>Arrive at Lyon-Saint Exupéry Airport. Take the Rhônexpress tram to Lyon Part-Dieu station, then transfer to your boutique hotel in the city center.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:30</div>
                            <div class="activity-details">
                                <h4>Vieux Lyon (Old Town) Walking Tour</h4>
                                <p>Explore the UNESCO World Heritage Renaissance district with its famous traboules (hidden passageways), cobblestone streets, and medieval architecture.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:30</div>
                            <div class="activity-details">
                                <h4>Welcome Apéritif at Traboule Bar</h4>
                                <p>Experience a traditional French apéritif hour in a historic traboule, sampling local wines and regional specialties while learning about Lyon's culinary heritage.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">20:00</div>
                            <div class="activity-details">
                                <h4>Traditional Bouchon Dinner</h4>
                                <p>Dine at an authentic Lyonnais bouchon restaurant, experiencing the heart of Lyon's culinary tradition with dishes like coq au vin and quenelles de brochet.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">2</div>
                        <div>
                            <h3>Les Halles Market & Cooking Masterclass</h3>
                            <p>Immerse Yourself in French Culinary Arts</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">08:00</div>
                            <div class="activity-details">
                                <h4>Breakfast at Local Patisserie</h4>
                                <p>Start your day with fresh croissants, pain au chocolat, and expertly brewed coffee at one of Lyon's renowned neighborhood patisseries.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>Les Halles de Lyon Paul Bocuse Market Tour</h4>
                                <p>Guided tour of Lyon's premier indoor market, meeting local producers, cheese makers, and charcutiers. Learn about regional specialties and select ingredients for your cooking class.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>French Cooking Masterclass</h4>
                                <p>Hands-on cooking class with a professional chef, learning to prepare classic Lyonnais dishes using market-fresh ingredients. Master techniques like making perfect sauces.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:30</div>
                            <div class="activity-details">
                                <h4>Wine Pairing Session</h4>
                                <p>Learn the art of food and wine pairing with a sommelier, tasting wines from the Rhône Valley and Beaujolais regions alongside your prepared dishes.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Enjoy Your Culinary Creations</h4>
                                <p>Savor the dishes you've prepared in a convivial dining atmosphere, accompanied by perfectly paired local wines and good conversation.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">3</div>
                        <div>
                            <h3>Beaujolais Wine Country Excursion</h3>
                            <p>Vineyard Tours and Wine Tastings</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">08:30</div>
                            <div class="activity-details">
                                <h4>Departure to Beaujolais Region</h4>
                                <p>Scenic drive through the rolling hills of Beaujolais wine country, passing picturesque villages and terraced vineyards (approximately 45 minutes from Lyon).</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>First Vineyard Visit - Fleurie</h4>
                                <p>Tour a family-owned domaine in Fleurie, one of the ten Beaujolais Crus. Learn about Gamay grape cultivation and traditional winemaking methods with tastings.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:30</div>
                            <div class="activity-details">
                                <h4>Wine Estate Lunch</h4>
                                <p>Gourmet lunch at a château overlooking the vineyards, featuring regional specialties perfectly paired with estate wines and local cheeses.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Moulin-à-Vent Vineyard Experience</h4>
                                <p>Visit the prestigious Moulin-à-Vent appellation, known as the "King of Beaujolais." Tour the vineyards and cellars with expert-guided tastings.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>Village of Oingt</h4>
                                <p>Explore this charming medieval hilltop village, one of France's "Most Beautiful Villages," with stunning panoramic views over the wine region.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:30</div>
                            <div class="activity-details">
                                <h4>Return to Lyon</h4>
                                <p>Evening return to Lyon with time to rest or explore the city's vibrant nightlife and wine bars.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">4</div>
                        <div>
                            <h3>Michelin-Starred Dining & Silk District</h3>
                            <p>Haute Cuisine and Cultural Heritage</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Croix-Rousse District Tour</h4>
                                <p>Explore the historic silk-weaving district with its unique urban landscape, street art, and panoramic city views from the slopes of Croix-Rousse hill.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>Maison des Canuts (Silk Museum)</h4>
                                <p>Discover Lyon's silk-weaving heritage with live demonstrations on traditional Jacquard looms and learn about the city's textile industry history.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Artisan Food Workshop</h4>
                                <p>Visit local artisan producers - a chocolatier, fromagerie, and charcuterie - learning about traditional French food craftsmanship and sampling specialties.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Presqu'île Shopping & Coffee Culture</h4>
                                <p>Stroll through Lyon's elegant shopping peninsula, visiting gourmet food shops and experiencing Lyon's sophisticated café culture.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:30</div>
                            <div class="activity-details">
                                <h4>Michelin-Starred Restaurant Experience</h4>
                                <p>Exceptional dining experience at a Michelin-starred restaurant, showcasing modern French cuisine with innovative interpretations of regional classics.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">5</div>
                        <div>
                            <h3>Basilique & Farewell Culinary Tour</h3>
                            <p>Final Tastes and Au Revoir</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Basilique Notre-Dame de Fourvière</h4>
                                <p>Visit Lyon's iconic hilltop basilica with breathtaking panoramic views over the city and Rhône Valley. Explore the sacred art and stunning mosaics.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>Gallo-Roman Museums</h4>
                                <p>Discover Lyon's ancient Roman heritage at the archaeological site and museum complex, including well-preserved Roman theaters and artifacts.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:30</div>
                            <div class="activity-details">
                                <h4>Final Culinary Walking Tour</h4>
                                <p>Guided food walking tour through different neighborhoods, sampling Lyon's best street food, pralines, and regional specialties while visiting hidden culinary gems.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Airport Transfer & Departure</h4>
                                <p>Transfer to Lyon-Saint Exupéry Airport for your departure flight, carrying unforgettable memories and perhaps some French culinary souvenirs.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="rooms" class="tab-content">
                <div class="section-header">
                    <h2>Choose Your Perfect Accommodation</h2>
                    <p>Select from our carefully curated French hospitality options for the ultimate Lyon experience</p>
                </div>
                <div class="room-types-grid">
                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 0</div>
                        </div>
                        <div class="room-content">
                            <h3>Classic French Room</h3>
                            <p>Elegant accommodations in the heart of Lyon with traditional French décor and modern comforts.</p>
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
                                    <span>Marble Bathroom</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-coffee"></i>
                                    <span>Nespresso Machine</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 28 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://webbox.imgix.net/images/aouelvnywnetsvfw/0f8641f7-d1cc-4f93-837b-2adbcd4762cb.jpg?auto=format,compress&fit=crop&crop=entropy')">
                            <div class="room-price">+RM 650</div>
                        </div>
                        <div class="room-content">
                            <h3>Superior Room with Rhône View</h3>
                            <p>Upgraded accommodations overlooking the Rhône River with enhanced amenities and French elegance.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>Queen Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-water"></i>
                                    <span>River View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-door-open"></i>
                                    <span>French Balcony</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-glass-cheers"></i>
                                    <span>Champagne Mini Bar</span>
                                </div>
                                 <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Rainfall Shower</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-robe"></i>
                                    <span>Luxury Amenities</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 35 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1591088398332-8a7791972843?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 1,250</div>
                        </div>
                        <div class="room-content">
                            <h3>Prestige Suite with Terrace</h3>
                            <p>Luxurious suite featuring a private terrace with panoramic city views and premium French hospitality.</p>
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
                                    <i class="fas fa-tree"></i>
                                    <span>Private Terrace</span>
                                </div>
                                 <div class="room-feature">
                                    <i class="fas fa-hot-tub"></i>
                                    <span>Jacuzzi Bath</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-concierge-bell"></i>
                                    <span>Concierge Service</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-wine-glass"></i>
                                    <span>Welcome Champagne</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 60 sqm | <strong>Occupancy:</strong> 2 Adults + 1 Child</p>
                        </div>
                    </div>
                </div>
            </div>

            <div id="booking" class="tab-content">
                <div class="booking-section">
                    <div class="booking-header">
                        <div class="booking-price">RM 6,999</div>
                        <div class="booking-price-note">per person (twin sharing)</div>
                    </div>
                    <div class="booking-content">
                        <h3>Select Your Departure Date</h3>
                        <div class="departure-dates">
                            <div class="date-option" data-date="2025-04-20" data-price="7299">
                                <div class="date-month">April</div>
                                <div class="date-day">20-24</div>
                                <div class="date-availability">6 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-05-25" data-price="6999">
                                <div class="date-month">May</div>
                                <div class="date-day">25-29</div>
                                <div class="date-availability">8 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-07-13" data-price="7499">
                                <div class="date-month">July</div>
                                <div class="date-day">13-17</div>
                                <div class="date-availability">4 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-09-21" data-price="7199">
                                <div class="date-month">Sep</div>
                                <div class="date-day">21-25</div>
                                <div class="date-availability">10 seats available</div>
                            </div>
                             <div class="date-option" data-date="2025-11-16" data-price="6999">
                                <div class="date-month">Nov</div>
                                <div class="date-day">16-20</div>
                                <div class="date-availability">12 seats available</div>
                            </div>
                        </div>

                        <h3>Booking Details</h3>
                        <div class="booking-form">
                            <div class="form-group">
                                <select id="room-type">
                                    <option value="classic">Classic French Room (+RM 0)</option>
                                    <option value="superior">Superior Room with Rhône View (+RM 650)</option>
                                    <option value="prestige">Prestige Suite with Terrace (+RM 1,250)</option>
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
                                <input type="text" placeholder="Dietary Restrictions / Special Requests" id="special-requests">
                            </div>
                        </div>

                        <div class="booking-summary">
                            <div class="summary-row">
                                <span>Base Package (2 Adults)</span>
                                <span id="base-price">RM 13,998</span>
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
                                <span id="service-tax">RM 840</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total Amount</span>
                                <span id="total-price">RM 14,838</span>
                            </div>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Package Includes:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>4 nights accommodation in boutique hotel with daily breakfast</li>
                                <li>Airport transfers via Rhônexpress and metro passes</li>
                                <li>Professional English-speaking culinary guide</li>
                                <li>All cooking classes and food workshops</li>
                                <li>Beaujolais wine country full-day excursion</li>
                                <li>Wine tastings at 3 premium vineyards</li>
                                <li>Michelin-starred restaurant dinner (drinks not included)</li>
                                <li>Market tours and artisan visits</li>
                                <li>All entrance fees to museums and attractions</li>
                                <li>Travel insurance coverage</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Not Included:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>International flights to/from Lyon</li>
                                <li>Alcoholic beverages at Michelin restaurant</li>
                                <li>Personal shopping and souvenirs</li>
                                <li>Additional meals not specified in itinerary</li>
                                <li>Tips for guides and restaurant staff</li>
                                <li>Travel visa fees (if applicable)</li>
                                <li>Optional activities and excursions</li>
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
            packageName: 'Lyon Culinary Journey',
            defaultPrice: 6999,
            roomUpgrades: {
                'classic': 0,
                'superior': 650,
                'prestige': 1250
            },
            paymentPageUrl: '../../payment.php'
        };
    </script>
    <?php
        include '../../Include/footer.php';
    ?>
</body>
</html>