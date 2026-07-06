<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Madrid Royal Experience | TravelNest</title>
    <link rel="stylesheet" href="../../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <script src="../../script.js"></script> 
    <style>
        .package-hero {
            height: 60vh;
            margin-bottom: 0;
            position: relative;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                        url('../../images/countries/spain/Madrid.jpg') center/cover;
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
            <h1>Madrid Royal Experience</h1>
            <p><i class="fas fa-map-marker-alt"></i> Madrid, Spain • 6 Days / 5 Nights</p>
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
                            <h3>Arrival & Royal Madrid Introduction</h3>
                            <p>Welcome to the Capital of Spain</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Arrival at Barajas Airport (MAD)</h4>
                                <p>Land in Madrid and transfer to your centrally located 4-star hotel via luxury coach with panoramic city views along the way.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Hotel Check-in & Welcome Briefing</h4>
                                <p>Check into your comfortable hotel and receive a comprehensive orientation about Madrid's royal heritage and your upcoming experiences.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Puerta del Sol & Plaza Mayor Walking Tour</h4>
                                <p>Explore Madrid's historic heart, including the famous Puerta del Sol (Kilometer Zero) and the magnificent Plaza Mayor with its royal architecture.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Traditional Tapas Experience</h4>
                                <p>Discover authentic Spanish cuisine with a guided tapas tour through historic neighborhoods, learning about culinary traditions.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">20:30</div>
                            <div class="activity-details">
                                <h4>Flamenco Show at Café Central</h4>
                                <p>Experience passionate flamenco performance at one of Madrid's most prestigious venues, with traditional Spanish dinner included.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">2</div>
                        <div>
                            <h3>Royal Palace & Habsburg Madrid</h3>
                            <p>Journey Through Spanish Royal History</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Royal Palace of Madrid (Palacio Real)</h4>
                                <p>Skip-the-line access to Europe's largest royal palace with over 3,000 rooms, including the Throne Room, Royal Armory, and stunning state apartments.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Almudena Cathedral Visit</h4>
                                <p>Explore Madrid's magnificent cathedral, completed in 1993, featuring stunning neo-Gothic architecture and breathtaking city views from its dome.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Royal Gardens & Sabatini Gardens</h4>
                                <p>Stroll through the beautifully manicured gardens surrounding the Royal Palace, designed in French baroque style with stunning palace views.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Habsburg Madrid Walking Tour</h4>
                                <p>Discover the historic Habsburg quarter, including Plaza de la Villa, Mercado de San Miguel, and the ancient streets of old Madrid.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Royal Opera House (Teatro Real)</h4>
                                <p>Enjoy a guided tour of Madrid's premier opera house or attend a world-class performance (subject to schedule and availability).</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">3</div>
                        <div>
                            <h3>Prado Museum & Art Triangle</h3>
                            <p>World-Class Art and Cultural Treasures</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Prado Museum Private Tour</h4>
                                <p>Exclusive guided tour of the world's finest collection of Spanish art, featuring masterpieces by Velázquez, Goya, and El Greco with skip-the-line access.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Retiro Park & Crystal Palace</h4>
                                <p>Relax in Madrid's most beautiful park, visit the stunning Crystal Palace, and enjoy a leisurely stroll around the Monument to Alfonso XII.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Traditional Spanish Lunch</h4>
                                <p>Savor authentic Madrileño cuisine at a traditional restaurant near the Prado, featuring specialties like cocido madrileño and churros con chocolate.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Thyssen-Bornemisza Museum</h4>
                                <p>Complete your art triangle experience with a visit to this exceptional museum, featuring works from the 13th to 20th centuries.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:30</div>
                            <div class="activity-details">
                                <h4>Gran Vía Evening Stroll</h4>
                                <p>Walk along Madrid's most famous street, admiring the architecture, shopping, and vibrant atmosphere as the city comes alive for the evening.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">4</div>
                        <div>
                            <h3>Royal Escorial & Valley of the Fallen</h3>
                            <p>UNESCO World Heritage Royal Monastery</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">08:30</div>
                            <div class="activity-details">
                                <h4>Departure to El Escorial</h4>
                                <p>Journey by luxury coach to the magnificent Royal Monastery of San Lorenzo de El Escorial, 45 minutes from Madrid.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Royal Monastery El Escorial Tour</h4>
                                <p>Explore Philip II's massive palace-monastery complex, including the Royal Apartments, Pantheon of Kings, Library, and stunning Basilica.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:30</div>
                            <div class="activity-details">
                                <h4>Valley of the Fallen (Valle de los Caídos)</h4>
                                <p>Visit this monumental memorial site carved into a mountainside, featuring one of the world's largest stone crosses and impressive underground basilica.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:30</div>
                            <div class="activity-details">
                                <h4>Traditional Lunch in San Lorenzo</h4>
                                <p>Enjoy a hearty Spanish lunch at a local restaurant in the charming town of San Lorenzo de El Escorial.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>Return to Madrid</h4>
                                <p>Comfortable coach journey back to Madrid with scenic views of the Guadarrama Mountains and Spanish countryside.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">5</div>
                        <div>
                            <h3>Toledo Day Trip & Royal Connections</h3>
                            <p>The Imperial City of Three Cultures</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">08:00</div>
                            <div class="activity-details">
                                <h4>High-Speed Train to Toledo</h4>
                                <p>Travel in comfort on Spain's AVE high-speed rail to the ancient imperial capital, enjoying panoramic countryside views.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>Toledo Cathedral & Alcázar</h4>
                                <p>Marvel at one of Spain's most magnificent Gothic cathedrals and explore the imposing Alcázar fortress with panoramic city views.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>El Greco Museum & Synagogue del Tránsito</h4>
                                <p>Discover the works of Toledo's most famous artist and explore the city's rich Jewish heritage in the former Jewish Quarter.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Traditional Marzipan & Sword Making Demo</h4>
                                <p>Learn about Toledo's famous crafts: watch master sword smiths at work and taste the city's renowned marzipan sweets.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:30</div>
                            <div class="activity-details">
                                <h4>Panoramic Views & Return to Madrid</h4>
                                <p>Capture stunning views of Toledo from the Mirador del Valle before returning to Madrid by high-speed train.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">6</div>
                        <div>
                            <h3>Final Royal Discoveries & Departure</h3>
                            <p>Last Glimpses of Royal Madrid</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Reina Sofía Museum</h4>
                                <p>Complete your art education with Spain's premier modern art museum, home to Picasso's famous "Guernica" and works by Dalí and Miró.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Rastro Flea Market (Sundays) or Malasaña District</h4>
                                <p>Experience Madrid's largest flea market on Sundays, or explore the trendy Malasaña neighborhood with its vintage shops and artisan boutiques.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Farewell Spanish Lunch</h4>
                                <p>Enjoy your final Spanish meal at a traditional taberna, savoring regional specialties and raising a toast to your royal Madrid experience.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Last-Minute Shopping & Check-out</h4>
                                <p>Pick up Spanish souvenirs, check out of your hotel, and prepare for your departure transfer to Barajas Airport.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>Airport Transfer & Departure</h4>
                                <p>Luxury coach transfer to Madrid-Barajas Airport for your departure flight, taking with you unforgettable memories of royal Spain.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="rooms" class="tab-content">
                <div class="section-header">
                    <h2>Choose Your Madrid Accommodation</h2>
                    <p>Select from our carefully chosen 4-star hotels in prime Madrid locations</p>
                </div>
                <div class="room-types-grid">
                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 0</div>
                        </div>
                        <div class="room-content">
                            <h3>Superior Double Room</h3>
                            <p>Elegant and comfortable room with modern amenities in the heart of Madrid.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>Double Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-wifi"></i>
                                    <span>Free WiFi</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-city"></i>
                                    <span>City Views</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-snowflake"></i>
                                    <span>Air Conditioning</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Private Bathroom</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-coffee"></i>
                                    <span>Minibar</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 25 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 450</div>
                        </div>
                        <div class="room-content">
                            <h3>Deluxe Room with Balcony</h3>
                            <p>Spacious room with private balcony overlooking Madrid's vibrant streets.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-door-open"></i>
                                    <span>Private Balcony</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-couch"></i>
                                    <span>Seating Area</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-glass-cheers"></i>
                                    <span>Welcome Champagne</span>
                                </div>
                                 <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Marble Bathroom</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-concierge-bell"></i>
                                    <span>Room Service</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 35 sqm | <strong>Occupancy:</strong> 2 Adults + 1 Child</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1590490360182-c33d57733427?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 950</div>
                        </div>
                        <div class="room-content">
                            <h3>Junior Suite with Royal Palace View</h3>
                            <p>Luxurious suite offering stunning views of the Royal Palace and premium amenities.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-crown"></i>
                                    <span>Royal Palace Views</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-couch"></i>
                                    <span>Separate Living Room</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-glass-cheers"></i>
                                    <span>Premium Bar</span>
                                </div>
                                 <div class="room-feature">
                                    <i class="fas fa-concierge-bell"></i>
                                    <span>Butler Service</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-spa"></i>
                                    <span>Marble Bathroom with Jacuzzi</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-utensils"></i>
                                    <span>VIP Breakfast</span>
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
                        <div class="booking-price">RM 6,599</div>
                        <div class="booking-price-note">per person (twin sharing)</div>
                    </div>
                    <div class="booking-content">
                        <h3>Select Your Departure Date</h3>
                        <div class="departure-dates">
                            <div class="date-option" data-date="2025-03-20" data-price="6599">
                                <div class="date-month">March</div>
                                <div class="date-day">20-25</div>
                                <div class="date-availability">15 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-05-15" data-price="6999">
                                <div class="date-month">May</div>
                                <div class="date-day">15-20</div>
                                <div class="date-availability">12 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-07-10" data-price="7499">
                                <div class="date-month">July</div>
                                <div class="date-day">10-15</div>
                                <div class="date-availability">8 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-09-25" data-price="6599">
                                <div class="date-month">Sep</div>
                                <div class="date-day">25-30</div>
                                <div class="date-availability">18 seats available</div>
                            </div>
                             <div class="date-option" data-date="2025-11-12" data-price="6299">
                                <div class="date-month">Nov</div>
                                <div class="date-day">12-17</div>
                                <div class="date-availability">20 seats available</div>
                            </div>
                        </div>

                        <h3>Booking Details</h3>
                        <div class="booking-form">
                            <div class="form-group">
                                <select id="room-type">
                                    <option value="superior">Superior Double Room (+RM 0)</option>
                                    <option value="deluxe">Deluxe Room with Balcony (+RM 450)</option>
                                    <option value="suite">Junior Suite with Royal Palace View (+RM 950)</option>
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
                                <input type="text" placeholder="Dietary requirements or special requests" id="special-requests">
                            </div>
                        </div>

                        <div class="booking-summary">
                            <div class="summary-row">
                                <span>Base Package (2 Adults)</span>
                                <span id="base-price">RM 13,198</span>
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
                                <span id="service-tax">RM 792</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total Amount</span>
                                <span id="total-price">RM 13,990</span>
                            </div>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Package Includes:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>5 nights accommodation in 4-star hotel with daily breakfast</li>
                                <li>Return airport transfers in Madrid</li>
                                <li>Skip-the-line entrance to Royal Palace and Prado Museum</li>
                                <li>Professional English-speaking guide for all tours</li>
                                <li>High-speed train tickets to Toledo (round trip)</li>
                                <li>All entrance fees to museums and attractions</li>
                                <li>Traditional flamenco show with dinner</li>
                                <li>Comprehensive travel insurance</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Not Included:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>International flights to/from Madrid (MAD)</li>
                                <li>Lunches and dinners (unless specified)</li>
                                <li>Personal expenses and optional activities</li>
                                <li>Travel insurance upgrades</li>
                                <li>Tips for guides and drivers</li>
                                <li>Opera tickets (subject to availability)</li>
                                <li>Visa fees (if applicable)</li>
                            </ul>
                        </div>

                        <button class="btn-book" onclick="handleBooking()">
                            <i class="fas fa-crown"></i> Book Royal Experience
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
            window.packageDetailConfig = {
            packageName: 'Madrid Royal Experience',
            defaultPrice: 6599,
            roomUpgrades: {
                'superior': 0,
                'deluxe': 450,
                'suite': 950
            },
            paymentPageUrl: '../../payment.php'
        };
    </script>
    <?php
        include '../../Include/footer.php';
    ?>
</body>
</html>