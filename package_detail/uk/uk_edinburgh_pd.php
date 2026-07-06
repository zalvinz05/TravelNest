<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edinburgh Highland Adventure | TravelNest</title>
    <link rel="stylesheet" href="../../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <script src="../../script.js"></script> 
    <style>
        .package-hero {
            height: 60vh;
            margin-bottom: 0;
            position: relative;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                        url('../../images/countries/uk/Edinburgh.jpg') center/cover;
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
            <h1>Edinburgh Highland Adventure</h1>
            <p><i class="fas fa-map-marker-alt"></i> Edinburgh, Scotland • 6 Days / 5 Nights</p>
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
                            <h3>Arrival & Royal Mile Discovery</h3>
                            <p>Welcome to Scotland's Ancient Capital</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Airport Transfer & Hotel Check-in</h4>
                                <p>Arrive at Edinburgh Airport. Take a comfortable transfer to your hotel in the historic Old Town, heart of Scotland's capital.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:30</div>
                            <div class="activity-details">
                                <h4>Royal Mile Walking Tour</h4>
                                <p>Explore Edinburgh's famous Royal Mile from Edinburgh Castle to Holyrood Palace, discovering closes, wynds, and centuries of Scottish history.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Welcome Scottish Dinner</h4>
                                <p>Experience traditional Scottish cuisine including haggis, neeps and tatties at a historic tavern with live bagpipe music.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">2</div>
                        <div>
                            <h3>Edinburgh Castle & Old Town</h3>
                            <p>Crown Jewels and Medieval Streets</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Edinburgh Castle Tour</h4>
                                <p>Explore Scotland's most famous castle, home to the Crown Jewels, Stone of Destiny, and the One O'Clock Gun. Enjoy panoramic views over the city.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>St. Giles' Cathedral</h4>
                                <p>Visit the High Kirk of Edinburgh, Scotland's principal church, and see the beautiful Thistle Chapel dedicated to the Order of the Thistle.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Real Mary King's Close</h4>
                                <p>Descend into Edinburgh's underground streets and discover how people lived and worked in the 16th and 17th centuries in this preserved medieval close.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:30</div>
                            <div class="activity-details">
                                <h4>Scotch Whisky Experience</h4>
                                <p>Learn about Scotland's national drink with an immersive whisky journey, including tastings of regional single malts and blended whiskies.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">3</div>
                        <div>
                            <h3>Stirling Castle & Loch Katrine</h3>
                            <p>Ancient Battlefields and Scenic Lochs</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">08:30</div>
                            <div class="activity-details">
                                <h4>Journey to Stirling</h4>
                                <p>Travel through the beautiful Scottish countryside to Stirling, passing historic battlefields and rolling hills of the Lowlands.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Stirling Castle & Wallace Monument</h4>
                                <p>Explore one of Scotland's grandest castles and see the Wallace Monument dedicated to William Wallace, hero of Scottish independence.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Loch Katrine Cruise</h4>
                                <p>Enjoy a scenic steamship cruise on the beautiful Loch Katrine in the heart of the Trossachs, inspiration for Sir Walter Scott's poetry.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Return to Edinburgh</h4>
                                <p>Journey back to Edinburgh through the Scottish countryside with time for dinner at leisure in the city center.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">4</div>
                        <div>
                            <h3>Highland Adventure - Glencoe & Lochs</h3>
                            <p>Journey into Scotland's Wild Highlands</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">07:30</div>
                            <div class="activity-details">
                                <h4>Highland Departure</h4>
                                <p>Early departure for the Scottish Highlands via luxury coach with expert Highland guide sharing stories of clans, battles, and legends.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:30</div>
                            <div class="activity-details">
                                <h4>Loch Lomond & The Trossachs</h4>
                                <p>Stop at Britain's largest freshwater loch, surrounded by majestic mountains. Photo opportunities and short walk along the bonnie banks.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Glencoe - Valley of Weeping</h4>
                                <p>Experience the dramatic landscape of Glencoe, site of the infamous 1692 massacre, with towering peaks and haunting beauty.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Highland Whisky Distillery</h4>
                                <p>Visit a traditional Highland whisky distillery to learn the craft of single malt production and enjoy tastings of aged whiskies.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">5</div>
                        <div>
                            <h3>St. Andrews & Fife Coastal Route</h3>
                            <p>Home of Golf and Ancient University</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Journey to St. Andrews</h4>
                                <p>Travel across the Forth Road Bridge to the Kingdom of Fife, passing through charming fishing villages along the coastal route.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:30</div>
                            <div class="activity-details">
                                <h4>St. Andrews Cathedral & Castle</h4>
                                <p>Explore the ruins of Scotland's largest cathedral and the castle where religious reformers were imprisoned, steeped in medieval history.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Old Course St. Andrews</h4>
                                <p>Walk across the world's most famous golf course, the Old Course, and visit the clubhouse where golf legends have played for centuries.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Fife Coastal Villages</h4>
                                <p>Visit picturesque fishing villages including Anstruther and Crail, sampling fresh seafood and browsing local craft shops.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">6</div>
                        <div>
                            <h3>Holyrood Palace & Farewell</h3>
                            <p>Royal Residence and Highland Memories</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>Palace of Holyroodhouse</h4>
                                <p>Tour the official residence of the British Royal Family in Scotland, including the State Apartments and Mary Queen of Scots' chambers.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Arthur's Seat Hike (Optional)</h4>
                                <p>Climb Edinburgh's ancient volcano for spectacular panoramic views over the city and surrounding countryside (or explore Princes Street shopping).</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Transfer to Edinburgh Airport</h4>
                                <p>Depart for Edinburgh Airport with memories of Highland adventures, ancient castles, and the warm hospitality of Scotland.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="rooms" class="tab-content">
                <div class="section-header">
                    <h2>Choose Your Perfect Accommodation</h2>
                    <p>Select from our carefully curated room types for the ultimate Scottish experience</p>
                </div>
                <div class="room-types-grid">
                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://barcaldinecastle.co.uk/wp-content/uploads/2023/09/breadalbane_01-1-1000x550_c.jpg')">
                            <div class="room-price">+RM 0</div>
                        </div>
                        <div class="room-content">
                            <h3>Classic Scottish Room</h3>
                            <p>A comfortable and traditionally decorated room in the heart of Edinburgh's Old Town.</p>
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
                                    <span>Castle/City View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-fire"></i>
                                    <span>Central Heating</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Scottish Toiletries</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-coffee"></i>
                                    <span>Tea/Coffee Station</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 26 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://dynamic-media-cdn.tripadvisor.com/media/photo-o/2c/09/b9/5c/headline-suite.jpg?w=300&h=-1&s=1')">
                            <div class="room-price">+RM 650</div>
                        </div>
                        <div class="room-content">
                            <h3>Highland Superior Room</h3>
                            <p>An upgraded room with Scottish Highland décor and premium amenities overlooking Edinburgh's historic skyline.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-eye"></i>
                                    <span>Edinburgh Castle View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-chair"></i>
                                    <span>Seating Area</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-glass-whiskey"></i>
                                    <span>Welcome Whisky</span>
                                </div>
                                 <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Rain Shower</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-newspaper"></i>
                                    <span>Daily Newspaper</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 38 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://www.thewitchery.com/media/5oancrkk/guard-3.jpg?width=596&height=596&v=1db88687b46b790')">
                            <div class="room-price">+RM 1,200</div>
                        </div>
                        <div class="room-content">
                            <h3>Clan Chief Suite</h3>
                            <p>The ultimate Scottish luxury with tartan furnishings, separate living area, and exclusive Highland experiences.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King Bed + Sofa Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-couch"></i>
                                    <span>Separate Living Area</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-chess-rook"></i>
                                    <span>Castle & Royal Mile View</span>
                                </div>
                                 <div class="room-feature">
                                    <i class="fas fa-glass-cheers"></i>
                                    <span>Premium Whisky Selection</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-concierge-bell"></i>
                                    <span>Butler Service</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-car"></i>
                                    <span>Private Transfers</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 60 sqm | <strong>Occupancy:</strong> 2 Adults + 2 Children</p>
                        </div>
                    </div>
                </div>
            </div>

            <div id="booking" class="tab-content">
                <div class="booking-section">
                    <div class="booking-header">
                        <div class="booking-price">RM 5,799</div>
                        <div class="booking-price-note">per person (twin sharing)</div>
                    </div>
                    <div class="booking-content">
                        <h3>Select Your Departure Date</h3>
                        <div class="departure-dates">
                            <div class="date-option" data-date="2025-05-12" data-price="6199">
                                <div class="date-month">May</div>
                                <div class="date-day">12-17</div>
                                <div class="date-availability">8 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-07-08" data-price="5799">
                                <div class="date-month">July</div>
                                <div class="date-day">8-13</div>
                                <div class="date-availability">12 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-08-15" data-price="6299">
                                <div class="date-month">Aug</div>
                                <div class="date-day">15-20</div>
                                <div class="date-availability">6 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-10-20" data-price="5999">
                                <div class="date-month">Oct</div>
                                <div class="date-day">20-25</div>
                                <div class="date-availability">10 seats available</div>
                            </div>
                             <div class="date-option" data-date="2025-12-01" data-price="5799">
                                <div class="date-month">Dec</div>
                                <div class="date-day">1-6</div>
                                <div class="date-availability">14 seats available</div>
                            </div>
                        </div>

                        <h3>Booking Details</h3>
                        <div class="booking-form">
                            <div class="form-group">
                                <select id="room-type">
                                    <option value="classic">Classic Scottish Room (+RM 0)</option>
                                    <option value="highland">Highland Superior Room (+RM 650)</option>
                                    <option value="clan">Clan Chief Suite (+RM 1,200)</option>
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
                                <input type="text" placeholder="Special Requests (Dietary, Accessibility, etc.)" id="special-requests">
                            </div>
                        </div>

                        <div class="booking-summary">
                            <div class="summary-row">
                                <span>Base Package (2 Adults)</span>
                                <span id="base-price">RM 11,598</span>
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
                                <span id="service-tax">RM 696</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total Amount</span>
                                <span id="total-price">RM 12,294</span>
                            </div>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Package Includes:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>5 nights accommodation with full Scottish breakfast</li>
                                <li>Return Edinburgh Airport transfers</li>
                                <li>Professional Highland guide for all tours</li>
                                <li>Luxury coach transport for all excursions</li>
                                <li>Edinburgh Castle and all attraction entrance fees</li>
                                <li>Scotch Whisky Experience with tastings</li>
                                <li>Highland whisky distillery tour and tasting</li>
                                <li>Loch Katrine steamship cruise</li>
                                <li>St. Andrews and Stirling Castle visits</li>
                                <li>Traditional Scottish welcome dinner</li>
                                <li>Comprehensive travel insurance</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Not Included:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>International flights to/from Edinburgh</li>
                                <li>Lunches and dinners (except welcome dinner)</li>
                                <li>Personal expenses and souvenirs</li>
                                <li>Optional activities and golf green fees</li>
                                <li>Additional whisky purchases</li>
                                <li>Tips for guides and drivers</li>
                                <li>UK visa fees (if applicable)</li>
                                <li>Travel insurance excess</li>
                            </ul>
                        </div>

                        <button class="btn-book" onclick="handleBooking()">
                            <i class="fas fa-mountain"></i> Book This Highland Adventure
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        window.packageDetailConfig = {
            packageName: 'Edinburgh Highland Adventure',
            defaultPrice: 5799,
            roomUpgrades: {
                'classic': 0,
                'highland': 650,
                'clan': 1200
            },
            paymentPageUrl: '../../payment.php'
        };
    </script>
    <?php
        include '../../Include/footer.php';
    ?>
</body>
</html>