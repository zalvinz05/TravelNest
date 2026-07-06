<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sydney Harbour Explorer | TravelNest</title>
    <link rel="stylesheet" href="../../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <script src="../../script.js"></script> 
    <style>
        .package-hero {
            height: 60vh;
            margin-bottom: 0;
            position: relative;
            background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), 
                        url('../../images/countries/australia/Sydney.jpg') center/cover;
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
            <h1>Sydney Harbour Explorer</h1>
            <p><i class="fas fa-map-marker-alt"></i> Sydney, Australia • 7 Days / 6 Nights</p>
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
                            <h3>Arrival in Sydney & The Rocks Discovery</h3>
                            <p>Welcome to the Harbour City</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Sydney Airport Transfer & Hotel Check-in</h4>
                                <p>Arrive at Kingsford Smith Airport and take the convenient Airport Link train to Circular Quay area. Check into your 4-star harbour-view hotel.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:30</div>
                            <div class="activity-details">
                                <h4>The Rocks Historic Walking Tour</h4>
                                <p>Explore Sydney's birthplace with its cobblestone streets, heritage buildings, and weekend markets. Learn about the city's convict origins and colonial history.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>First Harbour Bridge & Opera House Views</h4>
                                <p>Walk to Circular Quay for your first spectacular views of Sydney's iconic landmarks - the Opera House and Harbour Bridge at golden hour.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:30</div>
                            <div class="activity-details">
                                <h4>Welcome Dinner at Harbour Restaurant</h4>
                                <p>Enjoy modern Australian cuisine at a waterfront restaurant with stunning harbour views, featuring fresh seafood and local wines.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">2</div>
                        <div>
                            <h3>Opera House Tour & Harbour Bridge Experience</h3>
                            <p>Iconic Sydney Landmarks Up Close</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Sydney Opera House Guided Tour</h4>
                                <p>Comprehensive guided tour inside this UNESCO World Heritage architectural masterpiece, exploring the Concert Hall, Joan Sutherland Theatre, and learning about its fascinating construction history.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Royal Botanic Gardens Walk</h4>
                                <p>Stroll through Sydney's premier green space with spectacular harbour views, diverse plant collections, and the perfect vantage point for Opera House photography.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Harbour Bridge Experience</h4>
                                <p>Choose between the famous BridgeClimb adventure or walk across the pedestrian walkway, both offering unparalleled 360-degree views of Sydney Harbour.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>Sunset Harbour Cruise</h4>
                                <p>Relaxing harbour cruise with commentary, passing under the Harbour Bridge, around the Opera House, and to exclusive harbour coves while enjoying sunset views.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Evening at Leisure</h4>
                                <p>Free evening to explore Circular Quay's restaurants and bars, or attend an optional performance at the Opera House (tickets can be arranged).</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">3</div>
                        <div>
                            <h3>Bondi Beach & Eastern Suburbs</h3>
                            <p>Sydney's Famous Beach Culture</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>Journey to Bondi Beach</h4>
                                <p>Take the scenic bus ride to world-famous Bondi Beach, experiencing Sydney's beach culture and coastal lifestyle along the way.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:30</div>
                            <div class="activity-details">
                                <h4>Bondi to Coogee Coastal Walk</h4>
                                <p>Spectacular 6km clifftop walk along some of Australia's most beautiful beaches, passing Tamarama, Bronte, and Clovelly beaches with stunning Pacific Ocean views.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Beach Lunch & Swimming</h4>
                                <p>Enjoy fish and chips or modern Australian cuisine at a beachfront café, followed by swimming, sunbathing, or surfing lessons at iconic Bondi Beach.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:30</div>
                            <div class="activity-details">
                                <h4>Paddington Markets & Oxford Street</h4>
                                <p>Explore trendy Paddington with its Victorian terraces, boutique shopping, and weekend markets featuring local designers, artists, and gourmet food stalls.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Double Bay & Rose Bay</h4>
                                <p>Visit Sydney's affluent eastern suburbs, enjoying harbour views and upscale shopping before returning to the city center.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">4</div>
                        <div>
                            <h3>Blue Mountains Day Trip</h3>
                            <p>UNESCO World Heritage Natural Wonder</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">08:00</div>
                            <div class="activity-details">
                                <h4>Blue Mountains Express Journey</h4>
                                <p>Scenic train ride through Sydney's western suburbs to the UNESCO World Heritage Blue Mountains region, famous for its eucalyptus forests and dramatic valleys.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:30</div>
                            <div class="activity-details">
                                <h4>Three Sisters Rock Formation</h4>
                                <p>Visit the iconic Three Sisters at Echo Point, Katoomba, learning about Aboriginal Dreamtime legends and enjoying panoramic views over Jamison Valley.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Scenic World Experience</h4>
                                <p>Experience the Scenic Railway (world's steepest), Skyway, and Walkway through ancient rainforest, offering unique perspectives of the Blue Mountains landscape.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Leura Village & High Tea</h4>
                                <p>Explore charming Leura village with its boutique shops, galleries, and enjoy traditional Devonshire tea in a heritage setting with mountain views.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Wildlife Park Visit</h4>
                                <p>Close encounters with native Australian animals including kangaroos, koalas, echidnas, and colorful birds in a natural bushland setting.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:30</div>
                            <div class="activity-details">
                                <h4>Return to Sydney</h4>
                                <p>Evening return journey to Sydney with stunning sunset views over the Blue Mountains and city lights as you approach the harbor city.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">5</div>
                        <div>
                            <h3>Darling Harbour & Inner West Culture</h3>
                            <p>Modern Sydney Entertainment & Culture</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>SEA LIFE Sydney Aquarium</h4>
                                <p>Explore one of the world's largest aquariums featuring Australian marine life, including the Great Barrier Reef exhibit, shark walk-through tunnel, and dugong sanctuary.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Australian National Maritime Museum</h4>
                                <p>Discover Australia's maritime heritage with historic vessels, interactive exhibits, and the story of migration, naval history, and ocean exploration.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Darling Harbour Precinct</h4>
                                <p>Explore this entertainment district with waterfront dining, shopping, and the iconic Pyrmont Bridge, plus time for lunch at one of many international restaurants.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Newtown Street Art & Culture Tour</h4>
                                <p>Explore Sydney's bohemian inner west, famous for street art, vintage shopping, multicultural food scene, and alternative culture along King Street.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:30</div>
                            <div class="activity-details">
                                <h4>Barangaroo Reserve Sunset</h4>
                                <p>Visit Sydney's newest harbourside park with native gardens, walking trails, and spectacular harbour and bridge views, perfect for sunset photography.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:30</div>
                            <div class="activity-details">
                                <h4>Crown Sydney Tower Dinner</h4>
                                <p>Optional fine dining experience at one of Sydney's newest skyscrapers with panoramic city and harbour views from the highest vantage point.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">6</div>
                        <div>
                            <h3>Northern Beaches & Manly Adventure</h3>
                            <p>Sydney's Northern Paradise</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Ferry to Manly Beach</h4>
                                <p>Scenic 30-minute ferry ride across Sydney Harbour to Manly, offering spectacular views of the Opera House, Harbour Bridge, and exclusive waterfront homes.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Manly Beach & The Corso</h4>
                                <p>Explore Manly's famous beach culture, surf shops, and the pedestrian mall connecting the harbour to the ocean beach, with time for swimming or surfing lessons.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:30</div>
                            <div class="activity-details">
                                <h4>Manly to Spit Bridge Walk</h4>
                                <p>Spectacular 10km harbour walking track through native bushland with stunning harbour views, secluded beaches, and historic Aboriginal shell middens.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Northern Beaches Tour</h4>
                                <p>Bus tour to pristine northern beaches including Dee Why, Collaroy, and Avalon, experiencing Sydney's surf culture and beachside communities.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>Pittwater & Palm Beach</h4>
                                <p>Visit upscale Palm Beach, famous as a filming location for "Home and Away," with lighthouse views and exclusive waterfront dining options.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Return Ferry Journey</h4>
                                <p>Evening ferry return to Circular Quay with Sydney Harbour lit up, providing magical night views of the illuminated Opera House and Harbour Bridge.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">7</div>
                        <div>
                            <h3>Final Sydney Experiences & Departure</h3>
                            <p>Farewell to the Harbour City</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Sydney Tower Eye Experience</h4>
                                <p>Visit Sydney's tallest structure for 360-degree views over the city, harbour, and coastline, with interactive displays about Australian landmarks and culture.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>Queen Victoria Building Shopping</h4>
                                <p>Explore this magnificent Victorian-era shopping arcade with high-end boutiques, Australian souvenirs, and beautiful Romanesque architecture and stained glass.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Farewell Harbour Lunch</h4>
                                <p>Final meal with harbour views, celebrating your Sydney adventure with fresh seafood, Australian wines, and panoramic views of the Opera House and bridge.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Airport Transfer & Departure</h4>
                                <p>Check out and transfer to Kingsford Smith Airport via Airport Link train, carrying memories of Sydney's stunning harbour, beaches, and vibrant culture.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="rooms" class="tab-content">
                <div class="section-header">
                    <h2>Choose Your Perfect Sydney Accommodation</h2>
                    <p>Select from our carefully curated 4-star hotels for the ultimate Sydney harbour experience</p>
                </div>
                <div class="room-types-grid">
                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 0</div>
                        </div>
                        <div class="room-content">
                            <h3>Standard City View Room</h3>
                            <p>Modern 4-star accommodations with city skyline views and contemporary Australian design elements.</p>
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
                                    <span>City Skyline View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-snowflake"></i>
                                    <span>Climate Control</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Modern Bathroom</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-tv"></i>
                                    <span>Smart TV</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 28 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://i0.wp.com/seeingtheworldinsteps.com/wp-content/uploads/2024/03/img_6037.jpg?ssl=1')">
                            <div class="room-price">+RM 420</div>
                        </div>
                        <div class="room-content">
                            <h3>Partial Harbour View Room</h3>
                            <p>Enhanced room with glimpses of Sydney Harbour and upgraded amenities for a more luxurious stay.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>Queen Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-water"></i>
                                    <span>Partial Harbour View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-door-open"></i>
                                    <span>Private Balcony</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-glass-cheers"></i>
                                    <span>Australian Wine Mini Bar</span>
                                </div>
                                 <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Rainfall Shower</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-robe"></i>
                                    <span>Premium Amenities</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 35 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1591088398332-8a7791972843?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 890</div>
                        </div>
                        <div class="room-content">
                            <h3>Premium Harbour View Suite</h3>
                            <p>Luxurious suite with panoramic Sydney Harbour views including Opera House and Harbour Bridge.</p>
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
                                    <i class="fas fa-water"></i>
                                    <span>Full Harbour View</span>
                                </div>
                                 <div class="room-feature">
                                    <i class="fas fa-hot-tub"></i>
                                    <span>Spa Bath</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-concierge-bell"></i>
                                    <span>Concierge Service</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-champagne-glasses"></i>
                                    <span>Welcome Champagne</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 55 sqm | <strong>Occupancy:</strong> 2 Adults + 1 Child</p>
                        </div>
                    </div>
                </div>
            </div>

            <div id="booking" class="tab-content">
                <div class="booking-section">
                    <div class="booking-header">
                        <div class="booking-price">RM 5,899</div>
                        <div class="booking-price-note">per person (twin sharing)</div>
                    </div>
                    <div class="booking-content">
                        <h3>Select Your Departure Date</h3>
                        <div class="departure-dates">
                            <div class="date-option" data-date="2025-03-16" data-price="5699">
                                <div class="date-month">March</div>
                                <div class="date-day">16-22</div>
                                <div class="date-availability">12 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-05-11" data-price="5899">
                                <div class="date-month">May</div>
                                <div class="date-day">11-17</div>
                                <div class="date-availability">8 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-07-06" data-price="6199">
                                <div class="date-month">July</div>
                                <div class="date-day">6-12</div>
                                <div class="date-availability">6 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-09-14" data-price="5999">
                                <div class="date-month">Sep</div>
                                <div class="date-day">14-20</div>
                                <div class="date-availability">14 seats available</div>
                            </div>
                             <div class="date-option" data-date="2025-11-23" data-price="5899">
                                <div class="date-month">Nov</div>
                                <div class="date-day">23-29</div>
                                <div class="date-availability">10 seats available</div>
                            </div>
                        </div>

                        <h3>Booking Details</h3>
                        <div class="booking-form">
                            <div class="form-group">
                                <select id="room-type">
                                    <option value="standard">Standard City View Room (+RM 0)</option>
                                    <option value="partial">Partial Harbour View Room (+RM 420)</option>
                                    <option value="premium">Premium Harbour View Suite (+RM 890)</option>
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
                                <input type="text" placeholder="Opera Show Preference / Special Requests" id="special-requests">
                            </div>
                        </div>

                        <div class="booking-summary">
                            <div class="summary-row total">
                                <span>Base Package (2 Adults)</span>
                                <span id="base-price">RM 11,798</span>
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
                                <span id="service-tax">RM 708</span>
                            </div>
                            <div class="summary-row total">
                            <span>Total Amount</span>
                                <span id="total-price">RM 12,506</span>
                            </div>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Package Includes:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>6 nights accommodation in 4-star hotel with daily breakfast</li>
                                <li>Airport transfers via Airport Link train</li>
                                <li>Sydney Opera House guided tour</li>
                                <li>Harbour Bridge experience (BridgeClimb or walking)</li>
                                <li>Blue Mountains full-day excursion with Scenic World</li>
                                <li>Sunset harbour cruise with commentary</li>
                                <li>SEA LIFE Sydney Aquarium admission</li>
                                <li>Australian National Maritime Museum entry</li>
                                <li>Ferry passes for harbour transport</li>
                                <li>Professional English-speaking guide</li>
                                <li>Sydney Tower Eye experience</li>
                                <li>All entrance fees to listed attractions</li>
                                <li>Comprehensive travel insurance</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Not Included:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>International flights to/from Sydney</li>
                                <li>Opera House show tickets (can be arranged separately)</li>
                                <li>Lunches and dinners (unless specified)</li>
                                <li>Personal shopping and souvenirs</li>
                                <li>Optional activities and excursions</li>
                                <li>Surfing lessons and equipment rental</li>
                                <li>Tips for guides and service staff</li>
                                <li>Travel visa fees (if applicable)</li>
                                <li>Additional harbour cruises or tours</li>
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
            packageName: 'Sydney Harbour Explorer',
            defaultPrice: 5899,
            roomUpgrades: {
                'standard': 0,
                'partial': 420,
                'premium': 890
            },
            paymentPageUrl: '../../payment.php'
        };
    </script>
    <?php
        include '../../Include/footer.php';
    ?>
</body>
</html>">
                                