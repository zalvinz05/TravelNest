<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>French Riviera Escape | TravelNest</title>
    <link rel="stylesheet" href="../../styles/styles.css">
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <script src="../../script.js"></script> 
    <style>
        .package-hero {
            height: 60vh;
            margin-bottom: 0;
            position: relative;
            background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), 
                        url('../../images/countries/france/Nice.jpg') center/cover;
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
            <h1>French Riviera Escape</h1>
            <p><i class="fas fa-map-marker-alt"></i> Nice, France • 7 Days / 6 Nights</p>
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
                            <h3>Arrival & Côte d'Azur Welcome</h3>
                            <p>Bienvenue to the French Riviera</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>Arrival at Nice Côte d'Azur Airport (NCE)</h4>
                                <p>Land in Nice and enjoy a luxury private transfer to your beachfront resort with stunning Mediterranean views along the Baie des Anges.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Resort Check-in & Welcome Champagne</h4>
                                <p>Check into your elegant sea-view room and receive a welcome champagne service while your concierge briefs you on exclusive Riviera experiences.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Promenade des Anglais Stroll</h4>
                                <p>Take your first walk along the world-famous 7km seaside promenade, lined with palm trees and Belle Époque architecture.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>Old Town Nice (Vieux Nice) Exploration</h4>
                                <p>Discover the charming narrow streets of the historic quarter with colorful buildings, local markets, and authentic Niçois atmosphere.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:30</div>
                            <div class="activity-details">
                                <h4>Sunset Aperitif at Hotel Negresco</h4>
                                <p>Experience quintessential French Riviera elegance with cocktails at this iconic palace hotel overlooking the Mediterranean.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">2</div>
                        <div>
                            <h3>Monaco & Monte Carlo Glamour</h3>
                            <p>Luxury and Legends of the Principality</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Scenic Drive to Monaco</h4>
                                <p>Luxury coach journey along the spectacular coastal corniche roads with breathtaking views of the Mediterranean and dramatic cliffs.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:30</div>
                            <div class="activity-details">
                                <h4>Monaco-Ville & Prince's Palace</h4>
                                <p>Explore the medieval old town of Monaco perched on a rocky promontory, including the Prince's Palace and changing of the guard ceremony.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Monte Carlo Casino & Grand Prix Circuit</h4>
                                <p>Visit the legendary Casino de Monte-Carlo and walk the famous Formula 1 Grand Prix circuit through the streets of this glamorous principality.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Luxury Shopping at Casino Square</h4>
                                <p>Browse exclusive boutiques around Place du Casino, featuring the world's most prestigious brands in this playground of the rich and famous.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Oceanographic Museum of Monaco</h4>
                                <p>Marvel at one of the world's finest marine science museums, dramatically positioned on a cliff with stunning ocean views.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:30</div>
                            <div class="activity-details">
                                <h4>Return to Nice via Èze Village</h4>
                                <p>Stop at the medieval hilltop village of Èze with its exotic garden and panoramic views stretching across the entire French Riviera.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">3</div>
                        <div>
                            <h3>Cannes & Antibes Luxury</h3>
                            <p>Film Festival Glamour & Ancient Charm</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>Journey to Cannes</h4>
                                <p>Travel along the stunning coastline to Cannes, passing luxury villas, pristine beaches, and Mediterranean pine forests.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:30</div>
                            <div class="activity-details">
                                <h4>La Croisette & Palais des Festivals</h4>
                                <p>Walk the famous boulevard where the Cannes Film Festival takes place, lined with luxury hotels, designer boutiques, and prestigious beaches.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Le Suquet Old Town Cannes</h4>
                                <p>Climb to the historic quarter of Cannes with its cobblestone streets, panoramic views, and the 12th-century church of Notre-Dame de l'Espérance.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Luxury Beach Club Experience</h4>
                                <p>Relax at an exclusive beach club on La Croisette, enjoying gourmet lunch, premium service, and private beach access with Mediterranean views.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:30</div>
                            <div class="activity-details">
                                <h4>Antibes & Cap d'Antibes</h4>
                                <p>Explore the charming old town of Antibes with its famous flower market, ancient ramparts, and visit the exclusive Cap d'Antibes peninsula.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Picasso Museum Antibes</h4>
                                <p>Visit the museum housed in the Château Grimaldi where Picasso worked, featuring works created during his time on the French Riviera.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">4</div>
                        <div>
                            <h3>Saint-Tropez & Port Grimaud</h3>
                            <p>Jet-Set Paradise & Venetian Dreams</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">08:00</div>
                            <div class="activity-details">
                                <h4>Early Departure to Saint-Tropez</h4>
                                <p>Journey through the stunning Massif des Maures mountains to reach the legendary Saint-Tropez, playground of international celebrities.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Saint-Tropez Old Port & Village</h4>
                                <p>Stroll around the picturesque harbor filled with luxury yachts, colorful houses, and waterfront cafés that epitomize Riviera chic.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Place des Lices Market & Shopping</h4>
                                <p>Experience the famous Provençal market and browse luxury boutiques along the charming streets where Brigitte Bardot made this town famous.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:30</div>
                            <div class="activity-details">
                                <h4>Lunch at Pampelonne Beach</h4>
                                <p>Dine at an exclusive beach club on Saint-Tropez's most famous beach, featured in countless films and the epicenter of Riviera beach culture.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:30</div>
                            <div class="activity-details">
                                <h4>Port Grimaud "Venice of the Riviera"</h4>
                                <p>Explore this unique modern marina city built in Venetian style with canals, bridges, and colorful houses reflecting in the water.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>Grimaud Village & Château</h4>
                                <p>Visit this authentic medieval Provençal village perched in the hills, offering spectacular panoramic views over the Gulf of Saint-Tropez.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">5</div>
                        <div>
                            <h3>Nice Luxury & Cultural Immersion</h3>
                            <p>Art, Gardens, and Riviera Sophistication</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Chagall Museum Nice</h4>
                                <p>Immerse yourself in the world's largest collection of Marc Chagall's works in this specially designed museum surrounded by Mediterranean gardens.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:30</div>
                            <div class="activity-details">
                                <h4>Matisse Museum & Cimiez District</h4>
                                <p>Explore Henri Matisse's artistic legacy in this 17th-century villa, then walk through the elegant Cimiez neighborhood with Roman ruins.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Villa Ephrussi de Rothschild</h4>
                                <p>Visit this magnificent Belle Époque palace on Cap Ferrat with its nine themed gardens overlooking the Mediterranean from both sides.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:30</div>
                            <div class="activity-details">
                                <h4>Saint-Jean-Cap-Ferrat</h4>
                                <p>Explore this exclusive peninsula known for its luxury villas, pristine beaches, and the scenic coastal walking trail around the cape.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:30</div>
                            <div class="activity-details">
                                <h4>Luxury Spa Treatment</h4>
                                <p>Indulge in a rejuvenating spa session at your resort, featuring Mediterranean-inspired treatments with sea salt, lavender, and olive oil.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Michelin-Starred Dining Experience</h4>
                                <p>Savor exquisite French cuisine at a renowned restaurant, experiencing the culinary artistry that makes the French Riviera a gastronomic destination.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">6</div>
                        <div>
                            <h3>Perfume & Hilltop Villages</h3>
                            <p>Grasse Fragrances & Medieval Charms</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Journey to Grasse - Perfume Capital</h4>
                                <p>Travel to the world perfume capital nestled in the hills above Cannes, surrounded by jasmine, rose, and lavender fields.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Fragonard Perfume Factory Tour</h4>
                                <p>Discover the art of perfume making at this historic perfumery, learning about fragrance creation and the region's perfume heritage.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Create Your Personal Perfume</h4>
                                <p>Work with a master perfumer to create your own unique fragrance using essential oils from local flowers and plants.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:30</div>
                            <div class="activity-details">
                                <h4>Gourde Village & Traditional Lunch</h4>
                                <p>Visit this authentic hilltop village with stone houses and narrow streets, enjoying traditional Provençal cuisine with panoramic valley views.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:30</div>
                            <div class="activity-details">
                                <h4>Saint-Paul-de-Vence</h4>
                                <p>Explore this fortified medieval village, one of France's most beautiful, known for its art galleries, ancient ramparts, and celebrity visitors.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>Fondation Maeght Modern Art</h4>
                                <p>Visit this world-renowned modern art museum featuring works by Miró, Giacometti, and other masters in a stunning architectural setting.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">7</div>
                        <div>
                            <h3>Final Riviera Moments</h3>
                            <p>Au Revoir Côte d'Azur</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Castle Hill (Colline du Château)</h4>
                                <p>Climb to Nice's historic castle ruins for breathtaking 360-degree views over the Baie des Anges, old town, and the Alps beyond.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:30</div>
                            <div class="activity-details">
                                <h4>Cours Saleya Market</h4>
                                <p>Browse the famous flower and food market in Old Town Nice, purchasing local specialties like lavender, olive oil, and Provençal herbs.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:00</div>
                            <div class="activity-details">
                                <h4>Final Beach Relaxation</h4>
                                <p>Enjoy your last hours on the French Riviera at your resort's private beach, soaking up the Mediterranean sun and azure waters.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Farewell Lunch & Shopping</h4>
                                <p>Savor a final meal of bouillabaisse or salade niçoise, then enjoy last-minute shopping for French luxuries and local souvenirs.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>Airport Transfer & Departure</h4>
                                <p>Luxury transfer to Nice Côte d'Azur Airport for your departure flight, carrying unforgettable memories of French Riviera elegance.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="rooms" class="tab-content">
                <div class="section-header">
                    <h2>Choose Your Riviera Luxury</h2>
                    <p>Select from our exclusive beachfront accommodations on the Mediterranean</p>
                </div>
                <div class="room-types-grid">
                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 0</div>
                        </div>
                        <div class="room-content">
                            <h3>Superior Sea View Room</h3>
                            <p>Elegant room with panoramic Mediterranean views and French Riviera sophistication.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>King Bed</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-water"></i>
                                    <span>Sea Views</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-door-open"></i>
                                    <span>Private Balcony</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-wifi"></i>
                                    <span>Free WiFi</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-snowflake"></i>
                                    <span>Climate Control</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-glass-cheers"></i>
                                    <span>Minibar</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 35 sqm | <strong>Occupancy:</strong> 2 Adults</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=500&h=300&fit=crop')">
                            <div class="room-price">+RM 950</div>
                        </div>
                        <div class="room-content">
                            <h3>Deluxe Beachfront Suite</h3>
                            <p>Luxurious suite with direct beach access and premium French amenities.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-couch"></i>
                                    <span>Separate Living Room</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-umbrella-beach"></i>
                                    <span>Direct Beach Access</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-hot-tub"></i>
                                    <span>Marble Bathroom</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-glass-cheers"></i>
                                    <span>Premium Champagne Bar</span>
                                </div>
                                 <div class="room-feature">
                                    <i class="fas fa-concierge-bell"></i>
                                    <span>Concierge Service</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-leaf"></i>
                                    <span>Private Terrace</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 65 sqm | <strong>Occupancy:</strong> 2 Adults + 1 Child</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://i.ytimg.com/vi/s_a4X1YhL-o/maxresdefault.jpg')">
                            <div class="room-price">+RM 1,850</div>
                        </div>
                        <div class="room-content">
                            <h3>Presidential Riviera Villa</h3>
                            <p>Ultimate luxury with private pool, butler service, and exclusive Mediterranean privileges.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-swimming-pool"></i>
                                    <span>Private Pool</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-user-tie"></i>
                                    <span>Butler Service</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-utensils"></i>
                                    <span>Private Chef Available</span>
                                </div>
                                 <div class="room-feature">
                                    <i class="fas fa-car"></i>
                                    <span>Chauffeur Service</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-spa"></i>
                                    <span>Private Spa Room</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-ship"></i>
                                    <span>Yacht Access</span>
                                </div>
                            </div>
                            <p><strong>Size:</strong> 120 sqm | <strong>Occupancy:</strong> 4 Adults + 2 Children</p>
                        </div>
                    </div>
                </div>
            </div>

            <div id="booking" class="tab-content">
                <div class="booking-section">
                    <div class="booking-header">
                        <div class="booking-price">RM 8,499</div>
                        <div class="booking-price-note">per person (twin sharing)</div>
                    </div>
                    <div class="booking-content">
                        <h3>Select Your Departure Date</h3>
                        <div class="departure-dates">
                            <div class="date-option" data-date="2025-04-15" data-price="8499">
                                <div class="date-month">April</div>
                                <div class="date-day">15-21</div>
                                <div class="date-availability">8 rooms available</div>
                            </div>
                            <div class="date-option" data-date="2025-05-20" data-price="8999">
                                <div class="date-month">May</div>
                                <div class="date-day">20-26</div>
                                <div class="date-availability">6 rooms available</div>
                            </div>
                            <div class="date-option" data-date="2025-07-08" data-price="9999">
                                <div class="date-month">July</div>
                                <div class="date-day">8-14</div>
                                <div class="date-availability">4 rooms available</div>
                            </div>
                            <div class="date-option" data-date="2025-09-12" data-price="8499">
                                <div class="date-month">Sep</div>
                                <div class="date-day">12-18</div>
                                <div class="date-availability">12 rooms available</div>
                            </div>
                             <div class="date-option" data-date="2025-10-25" data-price="7999">
                                <div class="date-month">Oct</div>
                                <div class="date-day">25-31</div>
                                <div class="date-availability">15 rooms available</div>
                            </div>
                        </div>

                        <h3>Booking Details</h3>
                        <div class="booking-form">
                            <div class="form-group">
                                <select id="room-type">
                                    <option value="superior">Superior Sea View Room (+RM 0)</option>
                                    <option value="deluxe">Deluxe Beachfront Suite (+RM 950)</option>
                                    <option value="presidential">Presidential Riviera Villa (+RM 1,850)</option>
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
                                <input type="text" placeholder="Dietary preferences or special requests" id="special-requests">
                            </div>
                        </div>

                        <div class="booking-summary">
                            <div class="summary-row">
                                <span>Base Package (2 Adults)</span>
                                <span id="base-price">RM 16,998</span>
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
                                <span id="service-tax">RM 1,020</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total Amount</span>
                                <span id="total-price">RM 18,018</span>
                            </div>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>French Riviera Luxury Package Includes:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>6 nights in luxury beachfront resort with daily breakfast</li>
                                <li>Private airport transfers in luxury vehicles</li>
                                <li>Full-day guided tours to Monaco, Cannes, and Saint-Tropez</li>
                                <li>Professional English-speaking guides and drivers</li>
                                <li>Entrance fees to museums and attractions</li>
                                <li>Exclusive beach club access and spa treatment</li>
                                <li>Perfume workshop and personal fragrance creation</li>
                                <li>Michelin-starred dining experience</li>
                                <li>Premium wine tasting and aperitif sessions</li>
                                <li>Comprehensive luxury travel insurance</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Not Included:</h4>
                            <ul style="color: #666; margin-left: 2rem;">
                                <li>International flights to/from Nice (NCE)</li>
                                <li>Some lunches and dinners (unless specified)</li>
                                <li>Personal shopping and luxury boutique purchases</li>
                                <li>Casino gaming and additional yacht charters</li>
                                <li>Premium spa treatments beyond included package</li>
                                <li>Tips for guides, drivers, and service staff</li>
                                <li>Visa fees (if applicable)</li>
                            </ul>
                        </div>

                        <button class="btn-book" onclick="handleBooking()">
                            <i class="fas fa-crown"></i> Book Riviera Luxury
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
            window.packageDetailConfig = {
            packageName: 'French Riviera Escape',
            defaultPrice: 8499,
            roomUpgrades: {
                'superior': 0,
                'deluxe': 950,
                'presidential': 1850
            },
            paymentPageUrl: '../../payment.php'
        };
    </script>
    <?php
        include '../../Include/footer.php';
    ?>
</body>
</html>