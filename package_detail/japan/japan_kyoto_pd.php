
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kyoto Cultural Heritage | TravelNest</title>
    <link rel="stylesheet" href="../../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <script src="../../script.js"></script> 
    <style>
        .package-hero {
            height: 60vh;
            margin-bottom: 0;
            position: relative;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                        url('../../images/countries/japan/kyoto.jpg') center/cover;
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
            <h1>Kyoto Cultural Heritage</h1>
            <p><i class="fas fa-map-marker-alt"></i> Kyoto, Japan • 5 Days / 4 Nights</p>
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
                            <h3>Arrival in Ancient Kyoto & Geisha District</h3>
                            <p>Welcome to the Cultural Heart of Japan</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Airport Transfer & Hotel Check-in</h4>
                                <p>Arrive at Kansai International Airport (KIX). Take the convenient Haruka Express train to Kyoto Station and check into your hotel.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>Gion District Exploration</h4>
                                <p>Take a stroll through Gion, Kyoto's most famous geisha district. Admire the preserved wooden machiya houses and perhaps spot a geiko or maiko.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Traditional Kyoto Dinner</h4>
                                <p>Experience a Kaiseki dinner, a traditional multi-course Japanese meal that is a true art form, at a local restaurant in Gion.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">2</div>
                        <div>
                            <h3>Golden Pavilion & Zen Gardens</h3>
                            <p>Exploring the Serenity of Northern Kyoto</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Kinkaku-ji (Golden Pavilion)</h4>
                                <p>Visit the stunning Zen Buddhist temple completely covered in gold leaf, reflecting beautifully in the surrounding pond.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>Ryōan-ji Temple</h4>
                                <p>Contemplate the enigmatic and world-famous rock garden, a masterpiece of Japanese Zen culture that invites quiet reflection.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Lunch in Northern Kyoto</h4>
                                <p>Enjoy a local lunch at a restaurant near the temple district, sampling Kyoto-style specialties.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:30</div>
                            <div class="activity-details">
                                <h4>Kitano Tenmangu Shrine</h4>
                                <p>Explore this important shrine dedicated to Sugawara no Michizane, the god of scholarship, popular with students praying for success.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">3</div>
                        <div>
                            <h3>Arashiyama's Natural Beauty</h3>
                            <p>Bamboo Forests and Scenic River Views</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>Arashiyama Bamboo Grove</h4>
                                <p>Walk through the enchanting and otherworldly path lined with towering bamboo stalks, one of Kyoto's most photographed sights.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>Tenryū-ji Temple</h4>
                                <p>Visit the head temple of its own school within the Rinzai Zen sect, known for its magnificent and historic garden design.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:30</div>
                            <div class="activity-details">
                                <h4>Togetsukyo Bridge</h4>
                                <p>Cross the iconic "Moon Crossing Bridge" over the Hozugawa River, offering beautiful views of the forested mountainside.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Iwatayama Monkey Park</h4>
                                <p>Enjoy a short hike up to see wild Japanese macaques and be rewarded with a spectacular panoramic view over Kyoto city.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">4</div>
                        <div>
                            <h3>Thousand Torii Gates & Sake District</h3>
                            <p>A Journey Through Southern Kyoto</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Fushimi Inari Shrine</h4>
                                <p>Hike through the iconic tunnels of thousands of vibrant red torii gates that wind their way up a mountain, dedicated to the Shinto god of rice.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:30</div>
                            <div class="activity-details">
                                <h4>Lunch at Nishiki Market</h4>
                                <p>Explore "Kyoto's Kitchen," a bustling five-block long market street with a huge variety of local foods, from fresh seafood to Japanese sweets.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Gekkeikan Okura Sake Museum</h4>
                                <p>Learn about the history of sake brewing in the Fushimi district, one of Japan's most famous sake-producing regions, and enjoy a tasting session.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Dinner in Pontocho Alley</h4>
                                <p>Explore this narrow, atmospheric dining alley that runs parallel to the Kamo River, choosing from a wide range of restaurants for dinner.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">5</div>
                        <div>
                            <h3>Historic Higashiyama & Departure</h3>
                            <p>Lasting Impressions and Sayonara</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Kiyomizu-dera Temple</h4>
                                <p>Visit the famous "Pure Water Temple" with its wooden stage that juts out from the hillside, offering spectacular views of the city.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>Sannenzaka & Ninenzaka</h4>
                                <p>Walk down the beautifully preserved historic stone-paved streets leading from Kiyomizu-dera, filled with traditional shops and teahouses.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Transfer to Kansai Airport (KIX)</h4>
                                <p>Take the Haruka Express from Kyoto Station for your departure flight, filled with memories of ancient Japan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="rooms" class="tab-content">
                <div class="section-header">
                    <h2>Choose Your Perfect Accommodation</h2>
                    <p>Select from our carefully curated room types for the ultimate Kyoto experience</p>
                </div>
                <div class="room-types-grid">
                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 0</div>
                        </div>
                        <div class="room-content">
                            <h3>Standard Twin Room</h3>
                            <p>A comfortable and modern room offering a relaxing space after a day of exploring.</p>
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
                                    <span>Ensuite Bathroom</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-tv"></i>
                                    <span>Smart TV</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 25 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1594563703937-fdc640497dcd?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 550</div>
                        </div>
                        <div class="room-content">
                            <h3>Superior Room with Garden View</h3>
                            <p>An upgraded room with serene views of a traditional Japanese garden.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>Queen Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-leaf"></i>
                                    <span>Garden View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-door-open"></i>
                                    <span>Balcony</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-glass-cheers"></i>
                                    <span>Mini Bar</span>
                                </div>
                                 <div class="room-feature">
                                    <i class="fas fa-tshirt"></i>
                                    <span>Japanese Yukata</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Rain Shower</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 35 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://onsenmoncham.com/wp-content/uploads/2025/05/Imperial-Tatami-Onsen-Suite-03-1-1920x1261.webp')">
                            <div class="room-price">+RM 1,100</div>
                        </div>
                        <div class="room-content">
                            <h3>Ryokan Suite with Tatami</h3>
                            <p>An authentic Japanese experience with tatami floors and a private onsen bath.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>Futon Beds</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-hot-tub"></i>
                                    <span>Private Onsen Bath</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fab fa-dyalog"></i>
                                    <span>Tatami Flooring</span>
                                </div>
                                 <div class="room-feature">
                                    <i class="fas fa-tree"></i>
                                    <span>Garden Access</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-coffee"></i>
                                    <span>Traditional Tea Set</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-utensils"></i>
                                    <span>Kaiseki Dinner Option</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 50 sqm | <strong>Occupancy:</strong> 2 Adults + 1 Child</p>
                        </div>
                    </div>
                </div>
            </div>

            <div id="booking" class="tab-content">
                <div class="booking-section">
                    <div class="booking-header">
                        <div class="booking-price">RM 4,899</div>
                        <div class="booking-price-note">per person (twin sharing)</div>
                    </div>
                    <div class="booking-content">
                        <h3>Select Your Departure Date</h3>
                        <div class="departure-dates">
                            <div class="date-option" data-date="2025-04-02" data-price="5299">
                                <div class="date-month">April</div>
                                <div class="date-day">2-6</div>
                                <div class="date-availability">8 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-05-18" data-price="4899">
                                <div class="date-month">May</div>
                                <div class="date-day">18-22</div>
                                <div class="date-availability">12 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-09-20" data-price="4999">
                                <div class="date-month">Sep</div>
                                <div class="date-day">20-24</div>
                                <div class="date-availability">10 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-11-15" data-price="5499">
                                <div class="date-month">Nov</div>
                                <div class="date-day">15-19</div>
                                <div class="date-availability">6 seats available</div>
                            </div>
                             <div class="date-option" data-date="2025-12-10" data-price="4899">
                                <div class="date-month">Dec</div>
                                <div class="date-day">10-14</div>
                                <div class="date-availability">15 seats available</div>
                            </div>
                        </div>

                        <h3>Booking Details</h3>
                        <div class="booking-form">
                            <div class="form-group">
                                <select id="room-type">
                                    <option value="standard">Standard Twin Room (+RM 0)</option>
                                    <option value="superior">Superior Room (+RM 550)</option>
                                    <option value="ryokan">Ryokan Suite with Tatami (+RM 1,100)</option>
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
                                <span id="base-price">RM 9,798</span>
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
                                <span id="service-tax">RM 588</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total Amount</span>
                                <span id="total-price">RM 10,386</span>
                            </div>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Package Includes:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>4 nights accommodation with daily breakfast</li>
                                <li>Return Kansai Airport transfers (Haruka Express)</li>
                                <li>Kyoto City Bus & Subway Pass</li>
                                <li>English-speaking guide for scheduled tours</li>
                                <li>Entrance fees to all mentioned temples and shrines</li>
                                <li>Travel insurance coverage</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Not Included:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>International flights to/from Osaka (KIX)</li>
                                <li>Lunches and dinners (unless specified)</li>
                                <li>Personal expenses and optional activities</li>
                                <li>Sake tasting fees</li>
                                <li>Tips for guides and drivers</li>
                                <li>Visa fees (if applicable)</li>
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
            packageName: 'Kyoto Cultural Heritage',
            defaultPrice: 4899,
            roomUpgrades: {
                'standard': 0,
                'superior': 550,
                'ryokan': 1100
            },
            paymentPageUrl: '../../payment.php'
        };
    </script>
    <?php
        include '../../Include/footer.php';
    ?>
</body>
</html>