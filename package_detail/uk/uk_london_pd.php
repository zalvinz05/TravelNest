<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>London Royal Experience | TravelNest</title>
    <link rel="stylesheet" href="../../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <script src="../../script.js"></script> 
    <style>
        .package-hero {
            height: 60vh;
            margin-bottom: 0;
            position: relative;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                        url('../../images/countries/uk/London.jpg') center/cover;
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
            <h1>London Royal Experience</h1>
            <p><i class="fas fa-map-marker-alt"></i> London, England • 7 Days / 6 Nights</p>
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
                            <h3>Arrival & Westminster Royal Tour</h3>
                            <p>Welcome to the Heart of the British Empire</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Airport Transfer & Hotel Check-in</h4>
                                <p>Arrive at Heathrow Airport. Take the Heathrow Express to Paddington Station and transfer to your luxury hotel in central London.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Westminster Abbey Tour</h4>
                                <p>Explore the coronation church of British monarchs for over 900 years. See Poets' Corner and the tomb of Queen Elizabeth I.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:30</div>
                            <div class="activity-details">
                                <h4>Traditional British Pub Dinner</h4>
                                <p>Experience authentic British cuisine at a historic London pub, complete with fish & chips and a pint of local ale.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">2</div>
                        <div>
                            <h3>Buckingham Palace & Royal Parks</h3>
                            <p>In the Footsteps of Royalty</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Changing of the Guard Ceremony</h4>
                                <p>Witness the iconic ceremony at Buckingham Palace, one of London's most famous traditions featuring the Queen's Guard.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Buckingham Palace State Rooms</h4>
                                <p>Tour the lavishly furnished State Rooms where the Royal Family receives guests on official occasions.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>St. James's Park & Royal Picnic</h4>
                                <p>Enjoy a traditional British picnic lunch in the beautiful royal park with views of the palace and pelicans on the lake.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Churchill War Rooms</h4>
                                <p>Explore the secret underground headquarters where Winston Churchill and his war cabinet directed WWII operations.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">3</div>
                        <div>
                            <h3>Tower of London & Thames River</h3>
                            <p>Crown Jewels and Ancient Fortress</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>Tower of London & Crown Jewels</h4>
                                <p>Discover 1,000 years of history at this UNESCO World Heritage site. Marvel at the Crown Jewels and hear tales from the Yeoman Warders.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Tower Bridge Exhibition</h4>
                                <p>Walk across the glass floor of the high-level walkways and learn about the bridge's Victorian engineering in the Engine Rooms.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:30</div>
                            <div class="activity-details">
                                <h4>Thames River Cruise</h4>
                                <p>Enjoy a leisurely cruise along the Thames, passing iconic landmarks including the London Eye, St. Paul's Cathedral, and Houses of Parliament.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>West End Show</h4>
                                <p>Experience the magic of London's theatre district with premium seats to a world-class musical or play (show varies by season).</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">4</div>
                        <div>
                            <h3>Windsor Castle & Royal Windsor</h3>
                            <p>A Day Trip to the Queen's Weekend Residence</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">08:30</div>
                            <div class="activity-details">
                                <h4>Journey to Windsor</h4>
                                <p>Travel by luxury coach to Windsor, passing through the beautiful English countryside. Enjoy complimentary refreshments on board.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Windsor Castle Tour</h4>
                                <p>Explore the world's oldest occupied castle, including St. George's Chapel where Prince Harry married Meghan Markle, and the State Apartments.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Royal Windsor Walk</h4>
                                <p>Stroll through the charming town of Windsor, visiting the historic streets and perhaps shopping for royal souvenirs.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Return to London</h4>
                                <p>Relax on the journey back to London with time to freshen up before an optional evening at leisure exploring Covent Garden.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">5</div>
                        <div>
                            <h3>British Museum & Royal London</h3>
                            <p>Treasures of the British Empire</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>British Museum Private Tour</h4>
                                <p>Enjoy exclusive access to world-famous artifacts including the Rosetta Stone, Egyptian mummies, and the Elgin Marbles with an expert guide.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:30</div>
                            <div class="activity-details">
                                <h4>Traditional Afternoon Tea</h4>
                                <p>Indulge in the quintessentially British tradition of afternoon tea at a luxury hotel, complete with finger sandwiches, scones, and fine teas.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Regent Street & Oxford Street Shopping</h4>
                                <p>Explore London's premier shopping districts, from luxury department stores like Selfridges to iconic British brands.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:30</div>
                            <div class="activity-details">
                                <h4>Fine Dining Experience</h4>
                                <p>Enjoy a gourmet dinner at a Michelin-starred restaurant, experiencing modern British cuisine at its finest.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">6</div>
                        <div>
                            <h3>Greenwich & Maritime Heritage</h3>
                            <p>Royal Naval College and Prime Meridian</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Greenwich Royal Naval College</h4>
                                <p>Visit the magnificent baroque buildings designed by Sir Christopher Wren, now a UNESCO World Heritage site.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Royal Observatory & Prime Meridian</h4>
                                <p>Stand on the line that divides the eastern and western hemispheres and explore the history of timekeeping and astronomy.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Cutty Sark & Maritime Museum</h4>
                                <p>Board the world's last surviving tea clipper and discover Britain's maritime heritage at the National Maritime Museum.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>Thames Clipper Return Journey</h4>
                                <p>Enjoy a scenic river journey back to central London, passing the Tower of London and modern skyscrapers of the City.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">7</div>
                        <div>
                            <h3>Kensington Palace & Departure</h3>
                            <p>Final Royal Memories and Farewell</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>Kensington Palace</h4>
                                <p>Explore the childhood home of Queen Victoria and former residence of Princess Diana, with exhibitions on royal life and fashion.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Hyde Park & Speakers' Corner</h4>
                            <p>Take a final stroll through London's most famous park, visit the Diana Memorial, and see the historic Speakers' Corner.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Transfer to Heathrow Airport</h4>
                                <p>Take the Heathrow Express for your departure flight, carrying memories of royal London and British heritage.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="rooms" class="tab-content">
                <div class="section-header">
                    <h2>Choose Your Perfect Accommodation</h2>
                    <p>Select from our carefully curated room types for the ultimate London experience</p>
                </div>
                <div class="room-types-grid">
                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 0</div>
                        </div>
                        <div class="room-content">
                            <h3>Standard Superior Room</h3>
                            <p>A comfortable and elegant room in the heart of London, perfect for exploring the royal capital.</p>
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
                                    <span>Tea/Coffee Making</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 28 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcScZde9BoSQin_dRbs7fJhOol4dVqCOrBfbOg&s')">
                            <div class="room-price">+RM 750</div>
                        </div>
                        <div class="room-content">
                            <h3>Deluxe Room with Park View</h3>
                            <p>An upgraded room overlooking one of London's beautiful royal parks with premium amenities.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-tree"></i>
                                    <span>Park View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-door-open"></i>
                                    <span>French Balcony</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-glass-cheers"></i>
                                    <span>Mini Bar</span>
                                </div>
                                 <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Rain Shower & Bathtub</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-concierge-bell"></i>
                                    <span>24h Room Service</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 40 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1590490360182-c33d57733427?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 1,500</div>
                        </div>
                        <div class="room-content">
                            <h3>Royal Suite</h3>
                            <p>The ultimate luxury experience with separate living area and exclusive club lounge access.</p>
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
                                    <i class="fas fa-crown"></i>
                                    <span>Club Lounge Access</span>
                                </div>
                                 <div class="room-feature">
                                    <i class="fas fa-champagne-glasses"></i>
                                    <span>Welcome Champagne</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-spa"></i>
                                    <span>Luxury Toiletries</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-car"></i>
                                    <span>Airport Transfer Included</span>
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
                        <div class="booking-price">RM 6,299</div>
                        <div class="booking-price-note">per person (twin sharing)</div>
                    </div>
                    <div class="booking-content">
                        <h3>Select Your Departure Date</h3>
                        <div class="departure-dates">
                            <div class="date-option" data-date="2025-04-15" data-price="6899">
                                <div class="date-month">April</div>
                                <div class="date-day">15-21</div>
                                <div class="date-availability">6 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-06-10" data-price="6299">
                                <div class="date-month">June</div>
                                <div class="date-day">10-16</div>
                                <div class="date-availability">10 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-08-25" data-price="6799">
                                <div class="date-month">Aug</div>
                                <div class="date-day">25-31</div>
                                <div class="date-availability">8 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-10-05" data-price="6499">
                                <div class="date-month">Oct</div>
                                <div class="date-day">5-11</div>
                                <div class="date-availability">12 seats available</div>
                            </div>
                             <div class="date-option" data-date="2025-12-15" data-price="7299">
                                <div class="date-month">Dec</div>
                                <div class="date-day">15-21</div>
                                <div class="date-availability">4 seats available</div>
                            </div>
                        </div>

                        <h3>Booking Details</h3>
                        <div class="booking-form">
                            <div class="form-group">
                                <select id="room-type">
                                    <option value="standard">Standard Superior Room (+RM 0)</option>
                                    <option value="deluxe">Deluxe Room with Park View (+RM 750)</option>
                                    <option value="royal">Royal Suite (+RM 1,500)</option>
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
                                <span id="base-price">RM 12,598</span>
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
                                <span id="service-tax">RM 756</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total Amount</span>
                                <span id="total-price">RM 13,354</span>
                            </div>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Package Includes:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>6 nights accommodation with daily English breakfast</li>
                                <li>Return Heathrow Airport transfers (Heathrow Express)</li>
                                <li>London Oyster Card for unlimited public transport</li>
                                <li>English-speaking professional guide for scheduled tours</li>
                                <li>Entrance fees to all royal palaces, castles and attractions</li>
                                <li>Premium West End show tickets</li>
                                <li>Traditional afternoon tea experience</li>
                                <li>Windsor Castle day trip with luxury coach</li>
                                <li>Comprehensive travel insurance coverage</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Not Included:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>International flights to/from London Heathrow</li>
                                <li>Lunches and dinners (unless specified)</li>
                                <li>Personal expenses and shopping</li>
                                <li>Optional activities and excursions</li>
                                <li>Tips for guides and drivers</li>
                                <li>UK visa fees (if applicable)</li>
                                <li>Alcoholic beverages (except welcome champagne in Royal Suite)</li>
                            </ul>
                        </div>

                        <button class="btn-book" onclick="handleBooking()">
                            <i class="fas fa-crown"></i> Book This Royal Experience
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        window.packageDetailConfig = {
            packageName: 'London Royal Experience',
            defaultPrice: 6299,
            roomUpgrades: {
                'standard': 0,
                'deluxe': 750,
                'royal': 1500
            },
            paymentPageUrl: '../../payment.php'
        };
    </script>
    <?php
        include '../../Include/footer.php';
    ?>
</body>
</html>