<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Honeymoon Paradise | TravelNest</title>
    <link rel="stylesheet" href="../../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <script src="../../script.js"></script> 
    <style>
        .package-hero {
            height: 60vh;
            margin-bottom: 0;
            position: relative;
            background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), 
                        url('../../images/countries/maldives/NorthMaleAtoll.jpg') center/cover;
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
            <h1>Honeymoon Paradise</h1>
            <p><i class="fas fa-map-marker-alt"></i> North Male Atoll, Maldives 5 Days / 4 Nights</p>
        </div>
    </section>

    <nav class="package-nav">
        <div class="package-nav-container">
            <div class="package-nav-tabs">
                <button class="package-nav-tab active" data-tab="itinerary">
                    <i class="fas fa-route"></i> Itinerary
                </button>
                <button class="package-nav-tab" data-tab="rooms">
                    <i class="fas fa-bed"></i> Villa Types Available
                </button>
                <button class="package-nav-tab" data-tab="booking">
                    <i class="fas fa="calendar-check"></i> Book Now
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
                            <h3>Arrival & Romantic Welcome</h3>
                            <p>Paradise Awaits Your Love Story</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Seaplane Transfer & Check-in</h4>
                                <p>Arrive at Malé International Airport and enjoy a breathtaking 25-minute seaplane journey over crystal-clear lagoons to your luxury resort. Check into your overwater villa with direct lagoon access.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Welcome Champagne & Villa Tour</h4>
                                <p>Receive a warm Maldivian welcome with champagne service on your private deck. Your villa host will provide a personalized tour of your overwater sanctuary and explain all amenities.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:30</div>
                            <div class="activity-details">
                                <h4>Sunset Dinner at Overwater Restaurant</h4>
                                <p>Enjoy your first romantic dinner at the resort's signature overwater restaurant, featuring fresh seafood and international cuisine while watching the spectacular Maldivian sunset paint the sky.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">2</div>
                        <div>
                            <h3>Underwater Adventures & Spa Bliss</h3>
                            <p>Explore Marine Wonders Together</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Snorkeling Excursion</h4>
                                <p>Discover the vibrant coral reefs and tropical marine life with a guided snorkeling trip. Equipment provided, suitable for all experience levels. Spot colorful fish, rays, and maybe even reef sharks.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Dolphin Watching Cruise</h4>
                                <p>Embark on a romantic dolphin watching cruise aboard a traditional Maldivian dhoni boat. Watch playful dolphins in their natural habitat while sipping tropical refreshments.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Couple's Spa Treatment</h4>
                                <p>Indulge in a 90-minute couple's spa session at the overwater spa pavilion. Enjoy synchronized massages using traditional Maldivian techniques and natural ingredients with ocean views.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Beach Barbecue Dinner</h4>
                                <p>Experience a romantic beach barbecue dinner under the stars. Fresh grilled seafood, tropical fruits, and local delicacies served on the pristine white sand beach with private table service.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">3</div>
                        <div>
                            <h3>Island Hopping & Cultural Discovery</h3>
                            <p>Explore Local Life and Hidden Gems</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>Local Island Visit</h4>
                                <p>Visit a traditional Maldivian fishing village to experience authentic local culture. Meet friendly locals, learn about traditional crafts, and understand the unique island way of life.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>Sandbank Picnic</h4>
                                <p>Enjoy a private picnic lunch on a secluded sandbank surrounded by turquoise waters. Your own slice of paradise with gourmet lunch, champagne, and uninterrupted ocean views.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:30</div>
                            <div class="activity-details">
                                <h4>Water Sports Adventure</h4>
                                <p>Try exciting water sports including kayaking, stand-up paddleboarding, and windsurfing. All equipment and instruction included for a fun-filled afternoon on the crystal-clear lagoon.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Sunset Fishing Trip</h4>
                                <p>Experience traditional Maldivian line fishing at sunset. Learn local fishing techniques and enjoy the peaceful evening atmosphere. Your catch can be prepared for dinner if successful!</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">4</div>
                        <div>
                            <h3>Luxury & Relaxation Day</h3>
                            <p>Ultimate Indulgence and Romance</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Floating Breakfast</h4>
                                <p>Wake up to a magical floating breakfast delivered to your villa's lagoon. Enjoy fresh tropical fruits, pastries, and coffee while floating in your private section of the Indian Ocean.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Underwater Restaurant Experience</h4>
                                <p>Dine at the world's first all-glass undersea restaurant, surrounded by vibrant marine life. Enjoy a multi-course tasting menu while reef sharks and colorful fish swim overhead.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Private Yoga Session</h4>
                                <p>Enjoy a private couples yoga session on your villa deck with a certified instructor. Practice mindfulness and connection while surrounded by the serene sounds of the ocean.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:30</div>
                            <div class="activity-details">
                                <h4>Romantic Candlelit Dinner</h4>
                                <p>Celebrate your love with an intimate candlelit dinner on your private villa deck. Personal chef service, premium wine pairing, and personalized menu based on your preferences.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">5</div>
                        <div>
                            <h3>Final Moments & Departure</h3>
                            <p>Cherished Memories to Last Forever</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">08:00</div>
                            <div class="activity-details">
                                <h4>Sunrise Photography Session</h4>
                                <p>Capture your honeymoon memories with a professional sunrise photography session. Beautiful golden hour shots on the beach and your overwater villa with the stunning Maldivian backdrop.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Final Spa Treatment</h4>
                                <p>Enjoy one last relaxing treatment at the spa - a rejuvenating facial or massage to prepare you for your journey home, feeling refreshed and renewed.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Farewell Lunch & Souvenir Shopping</h4>
                                <p>Savor your final meal at the resort with a special farewell lunch. Visit the resort boutique for unique Maldivian souvenirs, pearls, and handcrafted items to remember your honeymoon.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:30</div>
                            <div class="activity-details">
                                <h4>Seaplane Transfer to Malé</h4>
                                <p>Take one last scenic seaplane flight over the atolls back to Malé International Airport, carrying unforgettable memories of your perfect honeymoon paradise in the Maldives.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="rooms" class="tab-content">
                <div class="section-header">
                    <h2>Choose Your Perfect Honeymoon Villa</h2>
                    <p>Select from our luxurious overwater and beachfront villas designed for romance</p>
                </div>
                <div class="room-types-grid">
                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1540206395-68808572332f?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 0</div>
                        </div>
                        <div class="room-content">
                            <h3>Overwater Villa</h3>
                            <p>Romantic overwater villa with direct lagoon access and stunning ocean views.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-water"></i>
                                    <span>Glass Floor Panels</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-swimming-pool"></i>
                                    <span>Lagoon Access</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-door-open"></i>
                                    <span>Private Deck</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-hot-tub"></i>
                                    <span>Outdoor Bathtub</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-glass-cheers"></i>
                                    <span>Mini Bar</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 85 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 1500</div>
                        </div>
                        <div class="room-content">
                            <h3>Sunset Overwater Suite</h3>
                            <p>Luxurious overwater suite positioned for perfect sunset views with expanded amenities.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King Bed + Daybed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-sun"></i>
                                    <span>Sunset Views</span>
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
                                    <i class="fas fa-coffee"></i>
                                    <span>Espresso Machine</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-concierge-bell"></i>
                                    <span>Butler Service</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 110 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://www.traveltrademaldives.com/assets/2021/11/f7a005d9-a61a-4120-ac20-01e1afd6d7d9-672x428.jpg')">
                            <div class="room-price">+RM 3000</div>
                        </div>
                        <div class="room-content">
                            <h3>Presidential Overwater Residence</h3>
                            <p>Ultimate luxury overwater residence with private spa, infinity pool, and dedicated service team.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>Master Suite + Guest Room</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-infinity"></i>
                                    <span>Private Infinity Pool</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-spa"></i>
                                    <span>Private Spa Room</span>
                                </div>
                                 <div class="room-feature">
                                    <i class="fas fa-ship"></i>
                                    <span>Private Yacht Access</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-utensils"></i>
                                    <span>Private Chef Service</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-user-tie"></i>
                                    <span>Personal Butler</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 250 sqm | <strong>Occupancy:</strong> 2 Adults + 2 Guests</p>
                        </div>
                    </div>
                </div>
            </div>

            <div id="booking" class="tab-content">
                <div class="booking-section">
                    <div class="booking-header">
                        <div class="booking-price">RM 8,999</div>
                        <div class="booking-price-note">per person (couple package)</div>
                    </div>
                    <div class="booking-content">
                        <h3>Select Your Departure Date</h3>
                        <div class="departure-dates">
                            <div class="date-option" data-date="2025-03-01" data-price="8999">
                                <div class="date-month">March</div>
                                <div class="date-day">1-5</div>
                                <div class="date-availability">6 villas available</div>
                            </div>
                            <div class="date-option" data-date="2025-05-15" data-price="9499">
                                <div class="date-month">May</div>
                                <div class="date-day">15-19</div>
                                <div class="date-availability">4 villas available</div>
                            </div>
                            <div class="date-option" data-date="2025-07-20" data-price="9999">
                                <div class="date-month">July</div>
                                <div class="date-day">20-24</div>
                                <div class="date-availability">3 villas available</div>
                            </div>
                            <div class="date-option" data-date="2025-09-10" data-price="8999">
                                <div class="date-month">Sep</div>
                                <div class="date-day">10-14</div>
                                <div class="date-availability">8 villas available</div>
                            </div>
                             <div class="date-option" data-date="2025-12-20" data-price="10999">
                                <div class="date-month">Dec</div>
                                <div class="date-day">20-24</div>
                                <div class="date-availability">2 villas available</div>
                            </div>
                        </div>

                        <h3>Booking Details</h3>
                        <div class="booking-form">
                            <div class="form-group">
                                <select id="room-type">
                                    <option value="overwater">Overwater Villa (+RM 0)</option>
                                    <option value="sunset">Sunset Overwater Suite (+RM 1500)</option>
                                    <option value="presidential">Presidential Overwater Residence (+RM 3000)</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Number of Adults (Max: 4)</label>
                                <div class="quantity-input">
                                    <button type="button" onclick="changeQuantity('adults', -1)">-</button>
                                    <input type="number" id="adults" value="2" min="2" max="4" readonly>
                                    <button type="button" onclick="changeQuantity('adults', 1)">+</button>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Number of Children (Max: 2)</label>
                                <div class="quantity-input">
                                    <button type="button" onclick="changeQuantity('children', -1)">-</button>
                                    <input type="number" id="children" value="0" min="0" max="2" readonly>
                                    <button type="button" onclick="changeQuantity('children', 1)">+</button>
                                </div>
                            </div>
                            <div class="form-group">
                                <input type="text" placeholder="Special Requests (anniversary celebration, dietary preferences, etc.)" id="special-requests">
                            </div>
                        </div>

                        <div class="booking-summary">
                            <div class="summary-row">
                                <span>Base Package (2 Adults)</span>
                                <span id="base-price">RM 17,998</span>
                            </div>
                            <div class="summary-row">
                                <span>Villa Upgrade</span>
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
                                <span id="service-tax">RM 1,080</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total Amount</span>
                                <span id="total-price">RM 19,078</span>
                            </div>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>All-Inclusive Package Includes:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>4 nights luxury overwater villa accommodation</li>
                                <li>All meals and premium beverages (alcoholic & non-alcoholic)</li>
                                <li>Return seaplane transfers from Malé Airport</li>
                                <li>Daily floating breakfast service</li>
                                <li>Couple's spa treatment (90 minutes)</li>
                                <li>Snorkeling equipment and guided reef tours</li>
                                <li>Dolphin watching cruise</li>
                                <li>Private sandbank picnic</li>
                                <li>Sunset fishing trip</li>
                                <li>Professional photography session</li>
                                <li>All water sports activities</li>
                                <li>24/7 villa host service</li>
                                <li>Travel insurance coverage</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Not Included:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>International flights to/from Malé (MLE)</li>
                                <li>Visa fees (if applicable)</li>
                                <li>Personal shopping and souvenirs</li>
                                <li>Additional spa treatments beyond included package</li>
                                <li>Scuba diving excursions</li>
                                <li>Tips for resort staff (discretionary)</li>
                            </ul>
                        </div>

                        <button class="btn-book" onclick="handleBooking()">
                            <i class="fas fa-heart"></i> Book This Honeymoon Package
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
            window.packageDetailConfig = {
            packageName: 'Honeymoon Paradise',
            defaultPrice: 8999,
            roomUpgrades: {
                'overwater': 0,
                'sunset': 1500,
                'presidential': 3000
            },
            paymentPageUrl: '../../payment.php'
        };
    </script>
    <?php
        include '../../Include/footer.php';
    ?>
</body>
</html>