<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>European Adventure - Paris, France | TravelNest</title>
    <link rel="stylesheet" href="../../styles/pd_style.css">
    <link rel="stylesheet" href="../../styles/styles.css">
    <script src="../../script.js"></script>
    <style>
        /* Package Hero Section */
        .package-hero {
            height: 60vh;
            margin-bottom: 0;
            position: relative;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                        url('../../images/package/pic.paris.jpg') center/cover;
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
            <h1>European Adventure</h1>
            <p><i class="fas fa-map-marker-alt"></i> Paris, France • 10 Days / 9 Nights</p>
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
                            <h3>Arrival in Paris</h3>
                            <p>Welcome to the City of Light - First Impressions</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Charles de Gaulle Airport Arrival</h4>
                                <p>Arrive at CDG Airport. Meet your local representative and private transfer to your centrally located hotel in the heart of Paris.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Hotel Check-in & Orientation</h4>
                                <p>Check into your boutique Parisian hotel. Receive city maps, metro passes, and orientation briefing from your tour guide.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Seine River Evening Cruise</h4>
                                <p>Gentle introduction to Paris with a scenic Seine river cruise. See Notre-Dame, Louvre, and Eiffel Tower illuminated at sunset.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">20:00</div>
                            <div class="activity-details">
                                <h4>Welcome Dinner at Traditional Bistro</h4>
                                <p>Authentic French dining experience at a classic Parisian bistro in Saint-Germain-des-Prés with wine pairing.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">2</div>
                        <div>
                            <h3>Classic Paris Landmarks</h3>
                            <p>Eiffel Tower, Champs-Élysées & Arc de Triomphe</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Eiffel Tower Summit Access</h4>
                                <p>Skip-the-line access to the Eiffel Tower summit. Learn about Gustave Eiffel's masterpiece and enjoy panoramic views of Paris.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Trocadéro Gardens Photo Session</h4>
                                <p>Professional photo opportunities at the iconic Trocadéro viewpoint with the Eiffel Tower backdrop.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Champs-Élysées Promenade</h4>
                                <p>Stroll down the world's most beautiful avenue. Free time for shopping at luxury boutiques and Parisian department stores.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Arc de Triomphe Ascent</h4>
                                <p>Climb Napoleon's victory arch for spectacular 360-degree views down the Champs-Élysées and across Paris.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:30</div>
                            <div class="activity-details">
                                <h4>Moulin Rouge Cabaret Show</h4>
                                <p>Iconic Parisian entertainment with champagne at the world-famous Moulin Rouge in Montmartre.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">3</div>
                        <div>
                            <h3>Art & Culture Immersion</h3>
                            <p>Louvre Museum & Montmartre Artists Quarter</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Louvre Museum Private Tour</h4>
                                <p>Expert-guided tour of the world's largest art museum. See Mona Lisa, Venus de Milo, and masterpiece highlights with skip-the-line access.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">12:30</div>
                            <div class="activity-details">
                                <h4>Lunch at Louvre Café</h4>
                                <p>Refined lunch break within the museum's elegant Café Richelieu overlooking the pyramid courtyard.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:30</div>
                            <div class="activity-details">
                                <h4>Montmartre Village Walk</h4>
                                <p>Explore the bohemian hilltop village where Picasso and Renoir lived. Visit artists' squares and traditional windmills.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Sacré-Cœur Basilica</h4>
                                <p>Visit the stunning white-domed basilica with breathtaking views over Paris. Learn about its unique Romano-Byzantine architecture.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Portrait by Montmartre Artist</h4>
                                <p>Have your portrait drawn by a local street artist in Place du Tertre, continuing the area's artistic tradition.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">4</div>
                        <div>
                            <h3>Royal Versailles Day Trip</h3>
                            <p>Palace of Versailles & Marie Antoinette's Estate</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">08:30</div>
                            <div class="activity-details">
                                <h4>Private Coach to Versailles</h4>
                                <p>Luxury coach transfer to the magnificent Palace of Versailles with expert commentary en route about French royal history.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:00</div>
                            <div class="activity-details">
                                <h4>Palace of Versailles Tour</h4>
                                <p>Skip-the-line guided tour of Louis XIV's opulent palace. See the Hall of Mirrors, Royal Apartments, and stunning baroque chambers.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Royal Lunch at La Petite Venise</h4>
                                <p>Elegant lunch at the palace restaurant with traditional French cuisine in regal surroundings.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:30</div>
                            <div class="activity-details">
                                <h4>Versailles Gardens & Grand Trianon</h4>
                                <p>Explore the magnificent formal gardens, fountains, and Marie Antoinette's private estate including the petit Trianon palace.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:30</div>
                            <div class="activity-details">
                                <h4>Return to Paris</h4>
                                <p>Return journey to Paris with time to rest and freshen up at the hotel.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">5</div>
                        <div>
                            <h3>Gothic Treasures & Latin Quarter</h3>
                            <p>Notre-Dame, Sainte-Chapelle & Intellectual Paris</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>Notre-Dame Cathedral Area</h4>
                                <p>Visit the restoration site of Notre-Dame Cathedral. Explore Île de la Cité and learn about the cathedral's reconstruction after the 2019 fire.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>Sainte-Chapelle Royal Chapel</h4>
                                <p>Marvel at the breathtaking 13th-century stained glass windows depicting Biblical scenes in this Gothic masterpiece.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Latin Quarter Walking Tour</h4>
                                <p>Explore the intellectual heart of Paris around the Sorbonne University with narrow medieval streets and student bistros.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">15:00</div>
                            <div class="activity-details">
                                <h4>Panthéon Mausoleum</h4>
                                <p>Visit the final resting place of Voltaire, Marie Curie, and other French luminaries in this neoclassical monument.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">17:00</div>
                            <div class="activity-details">
                                <h4>Luxembourg Gardens</h4>
                                <p>Stroll through the beautiful palace gardens, watch model boats sail in the octagonal pond, and enjoy Parisian park life.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Wine Tasting & French Cuisine Class</h4>
                                <p>Learn to cook classic French dishes and pair them with regional wines in a hands-on culinary experience.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">6</div>
                        <div>
                            <h3>Loire Valley Castle Excursion</h3>
                            <p>Château de Chambord & Renaissance Splendor</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">07:30</div>
                            <div class="activity-details">
                                <h4>Departure to Loire Valley</h4>
                                <p>Early morning luxury coach departure to the Loire Valley, France's garden region famous for Renaissance châteaux.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:30</div>
                            <div class="activity-details">
                                <h4>Château de Chambord</h4>
                                <p>Tour the magnificent royal castle with its distinctive French Renaissance architecture and double-helix staircase attributed to Leonardo da Vinci.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Traditional French Château Lunch</h4>
                                <p>Gourmet lunch featuring Loire Valley specialties and local wines in an elegant château dining room.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:30</div>
                            <div class="activity-details">
                                <h4>Château de Chenonceau</h4>
                                <p>Visit the "Ladies' Castle" built over the Cher River, famous for its arched bridge and beautiful Renaissance gardens.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:30</div>
                            <div class="activity-details">
                                <h4>Loire Valley Wine Tasting</h4>
                                <p>Sample renowned Loire Valley wines including Sancerre and Muscadet at a local vineyard with the winemaker.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Return to Paris</h4>
                                <p>Evening return to Paris with dinner en route featuring regional specialties.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">7</div>
                        <div>
                            <h3>Normandy D-Day Beaches</h3>
                            <p>World War II History & Coastal Beauty</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">07:00</div>
                            <div class="activity-details">
                                <h4>Early Departure to Normandy</h4>
                                <p>Early morning departure for Normandy region, traveling through the French countryside to the historic D-Day landing beaches.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">10:30</div>
                            <div class="activity-details">
                                <h4>Omaha Beach & American Cemetery</h4>
                                <p>Visit the iconic D-Day landing site and pay respects at the American Cemetery overlooking the beach where history was made.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Lunch in Bayeux</h4>
                                <p>Traditional Norman lunch in the historic town of Bayeux, famous for its medieval cathedral and tapestry.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:30</div>
                            <div class="activity-details">
                                <h4>Bayeux Tapestry Museum</h4>
                                <p>View the remarkable 11th-century embroidered cloth depicting the Norman conquest of England in 1066.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Mont Saint-Michel (Optional)</h4>
                                <p>Optional visit to the magnificent abbey rising from the tidal flats, one of France's most iconic landmarks.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:30</div>
                            <div class="activity-details">
                                <h4>Return to Paris</h4>
                                <p>Return journey to Paris with dinner stop in Rouen, the historic Norman capital.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">8</div>
                        <div>
                            <h3>Parisian Lifestyle & Shopping</h3>
                            <p>Markets, Fashion & Culinary Delights</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Le Marché des Enfants Rouges</h4>
                                <p>Visit Paris's oldest covered market in the Marais district. Sample fresh produce, artisanal cheeses, and local delicacies.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>Marais District Walking Tour</h4>
                                <p>Explore the trendy Marais neighborhood with its Jewish quarter, vintage boutiques, and historic architecture.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Perfume Making Workshop</h4>
                                <p>Create your own signature fragrance at a traditional Parisian perfumery with expert guidance from a master perfumer.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:30</div>
                            <div class="activity-details">
                                <h4>Galeries Lafayette & Printemps</h4>
                                <p>Shopping at iconic Parisian department stores with their stunning Belle Époque architecture and luxury brands.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">19:00</div>
                            <div class="activity-details">
                                <h4>Seine Dinner Cruise</h4>
                                <p>Elegant dinner cruise along the illuminated Seine River, passing by Paris's most beautiful monuments at night.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">9</div>
                        <div>
                            <h3>Hidden Paris & Local Experiences</h3>
                            <p>Secret Gardens, Artisan Workshops & Neighborhoods</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:30</div>
                            <div class="activity-details">
                                <h4>Père Lachaise Cemetery</h4>
                                <p>Visit the world's most famous cemetery, final resting place of Jim Morrison, Oscar Wilde, and Édith Piaf among others.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:30</div>
                            <div class="activity-details">
                                <h4>Belleville Street Art Tour</h4>
                                <p>Explore the multicultural Belleville neighborhood known for its vibrant street art, artists' studios, and panoramic city views.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">14:00</div>
                            <div class="activity-details">
                                <h4>Traditional Boulangerie Workshop</h4>
                                <p>Learn to make authentic French croissants and baguettes with a master baker in a working Parisian bakery.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Promenade Plantée (High Line)</h4>
                                <p>Walk along Paris's elevated park, the inspiration for New York's High Line, built on a former railway viaduct.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">18:00</div>
                            <div class="activity-details">
                                <h4>Wine Bar in Saint-Germain</h4>
                                <p>Farewell wine tasting at a cozy wine bar in Saint-Germain-des-Prés, discussing your Parisian adventures.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">20:00</div>
                            <div class="activity-details">
                                <h4>Farewell Dinner at Michelin Restaurant</h4>
                                <p>Memorable farewell dinner at a Michelin-starred restaurant celebrating modern French cuisine and your Paris experience.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="itinerary-day">
                    <div class="itinerary-header">
                        <div class="day-number">10</div>
                        <div>
                            <h3>Departure Day</h3>
                            <p>Last Morning in Paris & Departure</p>
                        </div>
                    </div>
                    <div class="itinerary-content">
                        <div class="activity">
                            <div class="activity-time">09:00</div>
                            <div class="activity-details">
                                <h4>Last-minute Souvenir Shopping</h4>
                                <p>Final opportunity for souvenir shopping at local boutiques or the hotel gift shop. Check-out assistance provided.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">11:00</div>
                            <div class="activity-details">
                                <h4>Hotel Check-out & Luggage Assistance</h4>
                                <p>Check-out from your hotel with full luggage assistance and storage if needed before departure transfer.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">13:00</div>
                            <div class="activity-details">
                                <h4>Private Transfer to CDG Airport</h4>
                                <p>Comfortable private transfer to Charles de Gaulle Airport with sufficient time for international departure procedures.</p>
                            </div>
                        </div>
                        <div class="activity">
                            <div class="activity-time">16:00</div>
                            <div class="activity-details">
                                <h4>Departure Flight to Kuala Lumpur</h4>
                                <p>Depart Paris Charles de Gaulle Airport with wonderful memories of your European adventure. Arrive in KL the following day.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="rooms" class="tab-content">
                <div class="room-types-grid">
                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=400&h=200&fit=crop');">
                            <div class="room-price">Included</div>
                        </div>
                        <div class="room-content">
                            <h3>Classic Parisian Hotel</h3>
                            <p>Charming 4-star boutique hotel in central Paris with authentic French décor and modern amenities.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-bed"></i>
                                    <span>Queen/Twin Beds</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-wifi"></i>
                                    <span>Free WiFi</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-bath"></i>
                                    <span>Private Bathroom</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-coffee"></i>
                                    <span>Daily Breakfast</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-concierge-bell"></i>
                                    <span>Concierge Service</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>Central Location</span>
                                </div>
                            </div>
                            <p style="color: #666; font-size: 0.9rem; margin-top: 1rem;">Located in the heart of Paris, within walking distance of major attractions. Traditional Parisian architecture with modern comfort.</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=400&h=200&fit=crop');">
                            <div class="room-price">+RM 1,200</div>
                        </div>
                        <div class="room-content">
                            <h3>Luxury Hotel with Eiffel View</h3>
                            <p>5-star luxury hotel offering stunning Eiffel Tower views from select rooms with premium amenities and services.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-eye"></i>
                                    <span>Eiffel Tower View</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-spa"></i>
                                    <span>Spa & Fitness</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-utensils"></i>
                                    <span>Fine Dining</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-glass-cheers"></i>
                                    <span>Rooftop Bar</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-car"></i>
                                    <span>Valet Parking</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-crown"></i>
                                    <span>Premium Service</span>
                                </div>
                            </div>
                            <p style="color: #666; font-size: 0.9rem; margin-top: 1rem;">Luxurious accommodations with breathtaking Eiffel Tower views, marble bathrooms, and world-class amenities in prestigious 7th arrondissement.</p>
                        </div>
                    </div>

                    <div class="room-card">
                        <div class="room-image" style="background-image: url('https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=400&h=200&fit=crop');">
                            <div class="room-price">+RM 2,500</div>
                        </div>
                        <div class="room-content">
                            <h3>Palace Hotel Presidential Suite</h3>
                            <p>Ultra-luxury palace hotel suite with panoramic Paris views, butler service, and opulent French palace-style accommodations.</p>
                            <div class="room-features">
                                <div class="room-feature">
                                    <i class="fas fa-crown"></i>
                                    <span>Presidential Suite</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-user-tie"></i>
                                    <span>Personal Butler</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-champagne-glasses"></i>
                                    <span>Champagne Service</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-couch"></i>
                                    <span>Separate Living Area</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-car-side"></i>
                                    <span>Limousine Service</span>
                                </div>
                                <div class="room-feature">
                                    <i class="fas fa-gem"></i>
                                    <span>VIP Treatment</span>
                                </div>
                            </div>
                            <p style="color: #666; font-size: 0.9rem; margin-top: 1rem;">The ultimate in Parisian luxury with spacious suite, private terrace, marble bathroom with Jacuzzi, and unparalleled personalized service.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div id="booking" class="tab-content">
                <div class="booking-section">
                    <div class="booking-header">
                        <div class="booking-price">RM 12,099</div>
                        <div class="booking-price-note">per person (twin sharing)</div>
                    </div>
                    <div class="booking-content">
                        <h3>Select Your Departure Date</h3>
                        <div class="departure-dates">
                            <div class="date-option" data-date="2025-03-08" data-price="12099">
                                <div class="date-month">March</div>
                                <div class="date-day">8-17</div>
                                <div class="date-availability">6 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-04-19" data-price="12599">
                                <div class="date-month">April</div>
                                <div class="date-day">19-28</div>
                                <div class="date-availability">8 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-05-17" data-price="13299">
                                <div class="date-month">May</div>
                                <div class="date-day">17-26</div>
                                <div class="date-availability">4 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-06-14" data-price="13799">
                                <div class="date-month">June</div>
                                <div class="date-day">14-23</div>
                                <div class="date-availability">10 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-07-12" data-price="14499">
                                <div class="date-month">July</div>
                                <div class="date-day">12-21</div>
                                <div class="date-availability">3 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-09-06" data-price="13599">
                                <div class="date-month">September</div>
                                <div class="date-day">6-15</div>
                                <div class="date-availability">12 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-10-11" data-price="12799">
                                <div class="date-month">October</div>
                                <div class="date-day">11-20</div>
                                <div class="date-availability">7 seats available</div>
                            </div>
                            <div class="date-option" data-date="2025-11-08" data-price="12299">
                                <div class="date-month">November</div>
                                <div class="date-day">8-17</div>
                                <div class="date-availability">9 seats available</div>
                            </div>
                        </div>

                        <h3>Booking Details</h3>
                        <div class="booking-form">
                            <div class="form-group">
                                <select id="room-type">
                                    <option value="classic">Classic Parisian Hotel (+RM 0)</option>
                                    <option value="luxury">Luxury Hotel with Eiffel View (+RM 1,200)</option>
                                    <option value="palace">Palace Hotel Presidential Suite (+RM 2,500)</option>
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
                                <span id="base-price">RM 24,198</span>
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
                                <span id="service-tax">RM 1,452</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total Amount</span>
                                <span id="total-price">RM 25,650</span>
                            </div>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Package Includes:</h4>
                            <ul>
                                <li>Return flights from Kuala Lumpur to Paris (CDG)</li>
                                <li>9 nights accommodation with daily breakfast</li>
                                <li>Airport transfers and all transportation during tours</li>
                                <li>English-speaking professional tour guides</li>
                                <li>All entrance fees to museums and attractions</li>
                                <li>Loire Valley and Normandy day trips with lunch</li>
                                <li>Seine river cruise with dinner</li>
                                <li>Moulin Rouge cabaret show</li>
                                <li>Wine tasting and perfume making workshops</li>
                                <li>Comprehensive travel insurance</li>
                            </ul>
                        </div>

                        <div style="margin-bottom: 2rem;">
                            <h4>Not Included:</h4>
                            <ul>
                                <li>Meals not specified in the itinerary</li>
                                <li>Personal shopping and souvenirs</li>
                                <li>Optional activities and tours</li>
                                <li>Tips for guides and drivers</li>
                                <li>Travel visa fees (if applicable)</li>
                                <li>Personal travel insurance extensions</li>
                                <li>Any services not explicitly mentioned</li>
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
            packageName: 'European Adventure - Paris',
            defaultPrice: 2199,
            roomUpgrades: {
                'classic': 0,
                'luxury': 1200,
                'palace': 2500
            },
            paymentPageUrl: '../../payment.php'
        };
    </script>
    <?php
        include '../../Include/footer.php';
    ?>
</body>
</html>