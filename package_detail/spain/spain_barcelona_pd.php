<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barcelona Gaudí Discovery | TravelNest</title>
    <link rel="stylesheet" href="../../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <script src="../../script.js"></script> 
    <style>
        .package-hero {
            height: 60vh;
            margin-bottom: 0;
            position: relative;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                        url('../../images/countries/spain/barcelona.jpg') center/cover;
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
            <h1>Barcelona Gaudí Discovery</h1>
            <p><i class="fas fa-map-marker-alt"></i> Barcelona, Spain 7 Days / 6 Nights</p>
        </div>
    </section>

    <nav class="package-nav">
        <div class="package-nav-container">
            <div class="package-nav-tabs">
                <button class="package-nav-tab active" data-tab="itinerary">
                    <i class="fas fa-route"></i> Itinerary
                </button>
                <button class="package-nav-tab" data-tab="rooms">
                    <i class="fas fa-bed"></i> Hotel Options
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
                            <h3>Arrival & Gothic Quarter</h3>
                            <p>Welcome to Catalonia's Cultural Capital</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Airport Transfer & Hotel Check-in</h4>
                                <p>Arrive at Barcelona-El Prat Airport and enjoy comfortable transfer to your centrally located hotel in the heart of Barcelona. Check in and receive your Barcelona tourist information pack.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Gothic Quarter Walking Tour</h4>
                                <p>Explore Barcelona's historic Gothic Quarter with an expert local guide. Discover medieval streets, hidden squares, Barcelona Cathedral, and remnants of ancient Roman walls dating back 2,000 years.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:30</div>
                            <div class="activity-details">
                                <h4>Las Ramblas Promenade</h4>
                                <p>Stroll down Barcelona's famous Las Ramblas boulevard. Experience street performers, flower markets, and the vibrant atmosphere of this iconic pedestrian street leading to the Mediterranean.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">20:00</div>
                            <div class="activity-details">
                                <h4>Welcome Tapas Dinner</h4>
                                <p>Enjoy your first authentic Spanish tapas experience at a traditional taverna in the Gothic Quarter. Sample jamón ibérico, patatas bravas, and local Catalonian specialties paired with sangria.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">2</div>
                        <div>
                            <h3>Sagrada Família & Gaudí's Masterpieces</h3>
                            <p>Architecture Beyond Imagination</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Sagrada Família Basilica</h4>
                                <p>Explore Gaudí's unfinished masterpiece with skip-the-line tickets and expert audio guide. Discover the intricate facades, symbolism, and innovative architecture of this UNESCO World Heritage site.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Sagrada Família Museum & Towers</h4>
                                <p>Visit the museum showcasing Gaudí's original designs and construction techniques. Optional tower climb for panoramic views of Barcelona and close-up views of the basilica's intricate details.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Casa Batlló</h4>
                                <p>Tour Gaudí's whimsical Casa Batlló on Passeig de Gràcia. Experience the "House of Bones" with its organic forms, colorful mosaics, and innovative use of light through an immersive audio-visual tour.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:30</div>
                            <div class="activity-details">
                                <h4>Casa Milà (La Pedrera)</h4>
                                <p>Explore another Gaudí masterpiece, Casa Milà, known as "The Stone Quarry." Visit the unique rooftop with its chimney sculptures and learn about Gaudí's revolutionary architectural concepts.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Catalonian Dinner & Flamenco Show</h4>
                                <p>Enjoy traditional Catalonian cuisine featuring paella, crema catalana, and local wines, followed by an authentic flamenco performance showcasing Spain's passionate dance tradition.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">3</div>
                        <div>
                            <h3>Park Güell & Gràcia District</h3>
                            <p>Gaudí's Colorful Garden City</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>Park Güell</h4>
                                <p>Discover Gaudí's magical park with its colorful mosaic benches, gingerbread-like houses, and stunning city views. Explore the monumental zone with skip-the-line access and guided explanations.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Gaudí House Museum</h4>
                                <p>Visit Gaudí's former residence within Park Güell, now a museum displaying personal belongings, furniture designs, and insights into the architect's daily life and creative process.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Gràcia District Exploration</h4>
                                <p>Wander through the bohemian Gràcia neighborhood with its artistic squares, vintage shops, and local cafés. Experience authentic Barcelona life away from tourist crowds in this former independent village.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:30</div>
                            <div class="activity-details">
                                <h4>Casa Vicens</h4>
                                <p>Explore Gaudí's first major work, Casa Vicens, recently opened to the public. Discover the architect's early Orientalist influences and the evolution of his unique architectural style.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Tapas Cooking Class</h4>
                                <p>Learn to prepare authentic Spanish tapas with a professional chef. Master techniques for classic dishes like tortilla española, gambas al ajillo, and pan con tomate, then enjoy your creations.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">4</div>
                        <div>
                            <h3>Art & Culture Immersion</h3>
                            <p>Picasso, Miró, and Catalonian Heritage</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Picasso Museum</h4>
                                <p>Explore the world's most comprehensive collection of Pablo Picasso's early works, housed in beautiful medieval palaces. Discover the artist's formative years in Barcelona and his Blue Period masterpieces.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:30</div>
                            <div class="activity-details">
                                <h4>Born Cultural Center</h4>
                                <p>Visit this archaeological site revealing Barcelona's 18th-century remains and learn about the city's complex history during the War of Spanish Succession through interactive exhibits.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:30</div>
                            <div class="activity-details">
                                <h4>Joan Miró Foundation</h4>
                                <p>Discover the works of Joan Miró at the foundation dedicated to this Catalonian surrealist artist. Located on Montjuïc Hill with beautiful views and gardens surrounding the modern building.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:30</div>
                            <div class="activity-details">
                                <h4>Montjuïc Castle</h4>
                                <p>Explore this historic fortress offering panoramic views of Barcelona and the Mediterranean. Learn about the castle's role in the city's defense and its complex political history.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:30</div>
                            <div class="activity-details">
                                <h4>Magic Fountain Show</h4>
                                <p>Watch the spectacular light and music show at the Magic Fountain of Montjuïc. Enjoy this free evening entertainment featuring synchronized water choreography with classical and popular music.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">5</div>
                        <div>
                            <h3>Modernisme & Eixample District</h3>
                            <p>The Golden Square of Architecture</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Palau Sant Jordi & Olympic Ring</h4>
                                <p>Visit the 1992 Olympic facilities on Montjuïc Hill, including the Olympic Stadium and Palau de la Música Catalana. Learn about Barcelona's transformation during the Olympic Games.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>Casa Amatller & Casa Lleó Morera</h4>
                                <p>Explore other Modernisme masterpieces on the "Block of Discord" along Passeig de Gràcia. Compare different architectural styles by Puig i Cadafalch and Domènech i Montaner.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:30</div>
                            <div class="activity-details">
                                <h4>Palau de la Música Catalana</h4>
                                <p>Take a guided tour of this UNESCO World Heritage concert hall, a masterpiece of Catalanian Modernisme. Admire the stunning stained glass ceiling and intricate decorative elements.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:30</div>
                            <div class="activity-details">
                                <h4>Hospital de Sant Pau</h4>
                                <p>Visit Domènech i Montaner's Art Nouveau hospital complex, another UNESCO site. Explore the beautifully decorated pavilions and gardens of this revolutionary healthcare facility design.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Progressive Tapas Tour</h4>
                                <p>Experience modern Spanish gastronomy with a progressive tapas tour through trendy Eixample bars. Sample innovative takes on classic dishes paired with premium Spanish wines and cavas.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">6</div>
                        <div>
                            <h3>Mediterranean Coast & Markets</h3>
                            <p>Sea, Sand, and Culinary Treasures</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>Barceloneta Beach</h4>
                                <p>Relax at Barcelona's most famous urban beach. Enjoy the Mediterranean sun, take a refreshing swim, or participate in beach volleyball with locals in this vibrant seaside neighborhood.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Port Olímpic & Marina</h4>
                                <p>Explore the modern Olympic Port with its twin towers and luxury yachts. Walk along the waterfront promenade and enjoy views of the Mediterranean and city skyline.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Boquería Market Food Tour</h4>
                                <p>Discover La Boquería, one of Europe's most famous markets. Taste fresh seafood, artisanal cheeses, Iberian hams, and tropical fruits while learning about Catalonian food culture from expert guides.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:30</div>
                            <div class="activity-details">
                                <h4>Santa María del Mar</h4>
                                <p>Visit this stunning example of Catalonian Gothic architecture in the trendy El Born district. Admire the pure Gothic lines and learn about its connection to Barcelona's maritime history.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>Cable Car to Montjuïc</h4>
                                <p>Take the scenic cable car from Barceloneta to Montjuïc Hill, enjoying spectacular aerial views of the city, port, and Mediterranean coastline during this memorable ride.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">20:00</div>
                            <div class="activity-details">
                                <h4>Farewell Paella Dinner</h4>
                                <p>Enjoy an authentic paella dinner at a traditional restaurant overlooking the Mediterranean. Savor different varieties of Spain's national dish paired with local wines and live Spanish guitar music.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">7</div>
                        <div>
                            <h3>Final Discoveries & Departure</h3>
                            <p>Last Taste of Barcelona</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Tibidabo Amusement Park</h4>
                                <p>Visit Barcelona's historic amusement park on Tibidabo mountain for panoramic city views. Enjoy vintage rides and attractions while taking in 360-degree views of Barcelona and the Mediterranean.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:30</div>
                            <div class="activity-details">
                                <h4>Last-Minute Shopping</h4>
                                <p>Explore Portal de l'Àngel and Passeig de Gràcia for souvenir shopping. Find unique Catalonian products, local crafts, fashion items, and gourmet foods to take home as memories.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Final Lunch & Coffee Culture</h4>
                                <p>Enjoy your last meal in Barcelona at a traditional café, experiencing the local coffee culture. Savor cortado, ensaimada, and observe the relaxed Spanish approach to dining and socializing.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Transfer to Barcelona Airport</h4>
                                <p>Comfortable transfer to Barcelona-El Prat Airport for your departure flight, carrying unforgettable memories of Gaudí's architectural wonders and Barcelona's vibrant culture.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="rooms" class="tab-content">
                <div class="section-header">
                    <h2>Choose Your Barcelona Accommodation</h2>
                    <p>Select from our carefully chosen hotels in prime Barcelona locations</p>
                </div>
                <div class="room-types-grid">
                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 0</div>
                        </div>
                        <div class="room-content">
                            <h3>Gothic Quarter Boutique Hotel</h3>
                            <p>Charming boutique hotel in the heart of Barcelona's historic Gothic Quarter with modern amenities.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>Twin/Double Beds</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-wifi"></i>
                                    <span>Free WiFi</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-city"></i>
                                    <span>Historic Quarter</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-snowflake"></i>
                                    <span>Air Conditioning</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-coffee"></i>
                                    <span>Continental Breakfast</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-concierge-bell"></i>
                                    <span>24h Reception</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 22 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 800</div>
                        </div>
                        <div class="room-content">
                            <h3>Eixample Design Hotel</h3>
                            <p>Contemporary 4-star hotel on Passeig de Gràcia with views of Gaudí's architectural masterpieces.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King/Queen Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-building"></i>
                                    <span>Gaudí Views</span>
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
                                    <i class="fas fa-spa"></i>
                                    <span>Spa Access</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-utensils"></i>
                                    <span>Rooftop Restaurant</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 35 sqm | <strong>Occupancy:</strong> 2 Adults + 1 Child</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 1500</div>
                        </div>
                        <div class="room-content">
                            <h3>Luxury Barcelona Suite</h3>
                            <p>5-star luxury suite with panoramic city views, premium amenities, and exclusive concierge service.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>Master Suite + Living Room</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-city"></i>
                                    <span>Panoramic City Views</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-couch"></i>
                                    <span>Separate Living Area</span>
                                </div>
                                 <div class="room-feature">
                                    <i class="fas fa-hot-tub"></i>
                                    <span>Marble Jacuzzi</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-champagne-glasses"></i>
                                    <span>Champagne Service</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-user-tie"></i>
                                    <span>Personal Concierge</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 65 sqm | <strong>Occupancy:</strong> 2 Adults + 2 Children</p>
                        </div>
                    </div>
                </div>
            </div>

            <div id="booking" class="tab-content">
                <div class="booking-section">
                    <div class="booking-header">
                        <div class="booking-price">RM 7,299</div>
                        <div class="booking-price-note">per person (twin sharing)</div>
                    </div>
                    <div class="booking-content">
                        <h3>Select Your Departure Date</h3>
                        <div class="departure-dates">
                            <div class="date-option" data-date="2025-03-20" data-price="7299">
                                <div class="date-month">March</div>
                                <div class="date-day">20-26</div>
                                <div class="date-availability">15 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-05-08" data-price="7799">
                                <div class="date-month">May</div>
                                <div class="date-day">8-14</div>
                                <div class="date-availability">12 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-07-15" data-price="8299">
                                <div class="date-month">July</div>
                                <div class="date-day">15-21</div>
                                <div class="date-availability">8 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-09-12" data-price="7599">
                                <div class="date-month">Sep</div>
                                <div class="date-day">12-18</div>
                                <div class="date-availability">18 seats available</div>
                            </div>
                             <div class="date-option" data-date="2025-11-20" data-price="7299">
                                <div class="date-month">Nov</div>
                                <div class="date-day">20-26</div>
                                <div class="date-availability">20 seats available</div>
                            </div>
                        </div>

                        <h3>Booking Details</h3>
                        <div class="booking-form">
                            <div class="form-group">
                                <select id="room-type">
                                    <option value="gothic">Gothic Quarter Boutique Hotel (+RM 0)</option>
                                    <option value="eixample">Eixample Design Hotel (+RM 800)</option>
                                    <option value="luxury">Luxury Barcelona Suite (+RM 1500)</option>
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
                                <input type="text" placeholder="Special Requests (dietary preferences, mobility assistance, etc.)" id="special-requests">
                            </div>
                        </div>

                        <div class="booking-summary">
                            <div class="summary-row">
                                <span>Base Package (2 Adults)</span>
                                <span id="base-price">RM 14,598</span>
                            </div>
                            <div class="summary-row">
                                <span>Hotel Upgrade</span>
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
                                <span id="service-tax">RM 876</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total Amount</span>
                                <span id="total-price">RM 15,474</span>
                            </div>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Package Includes:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>6 nights accommodation in a 4-star hotel with daily breakfast</li>
                                <li>Return airport transfers in Barcelona</li>
                                <li>Skip-the-line entrance to Sagrada Família and Park Güell</li>
                                <li>Professional English-speaking guide for all tours</li>
                                <li>All entrance fees to museums and attractions</li>
                                <li>Traditional Catalonian dinner with flamenco show</li>
                                <li>Tapas cooking class experience</li>
                                <li>Comprehensive travel insurance</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Not Included:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>International flights to/from Barcelona (BCN)</li>
                                <li>Lunches and dinners (unless specified)</li>
                                <li>Personal expenses and optional activities</li>
                                <li>Travel insurance upgrades</li>
                                <li>Tips for guides and drivers</li>
                                <li>Sagrada Família tower climb (optional)</li>
                                <li>Visa fees (if applicable)</li>
                            </ul>
                        </div>

                        <button class="btn-book" onclick="handleBooking()">
                            <i class="fas fa-bed"></i> Book Barcelona Discovery
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
            window.packageDetailConfig = {
            packageName: 'Barcelona Gaudí Discovery',
            defaultPrice: 7299,
            roomUpgrades: {
                'gothic': 0,
                'eixample': 800,
                'luxury': 1500
            },
            paymentPageUrl: '../../payment.php'
        };
    </script>
    <?php
        include '../../Include/footer.php';
    ?>
</body>
</html>