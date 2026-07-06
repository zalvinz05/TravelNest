<link rel="stylesheet" href="../styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <?php
        include '../Include/header.php';
    ?>

<section id="flight" class="services">
  <div class="container">
    <!-- Flight booking form -->
    <div class="search-flight-grid">
      <form method="post" class="flight-form" id="flightSearchForm">
        <h2>Flight Booking</h2>
        
        
        <div class="from-to">
          <div class="from">
            <label for="from">From:</label><br>
            <div class="custom-dropdown" id="fromDropdown">
              <div class="selected">Departure</div>
              <div class="options">
                <div data-value="malaysia">Malaysia</div>
                <div data-value="maldives">Maldives</div>
                <div data-value="japan">Japan</div>
                <div data-value="singapore">Singapore</div>
                <div data-value="bangkok">Thailand</div>
              </div>
            </div>
          </div>

          <div class="to">
            <label for="destination">To:</label><br>
            <div class="custom-dropdown" id="toDropdown">
              <div class="selected">Return</div>
              <div class="options">
                <div data-value="malaysia">Malaysia</div>
                <div data-value="maldives">Maldives</div>
                <div data-value="japan">Japan</div>
                <div data-value="singapore">Singapore</div>
                <div data-value="bangkok">Thailand</div>
              </div>
            </div>
          </div>
        </div>

        <div class="date-inputs">
          <div class="date-group">
            <label for="start">Depart:</label>
            <input type="date" id="start" name="start" required min="<?= date('Y-m-d') ?>" >
          </div>

          <div class="date-group">
            <label for="return">Return:</label>
            <input type="date" id="return" name="return" required min="<?= date('Y-m-d') ?>" >
          </div>
        </div>

        <input type="button" value="Search Flights" class="btn-primary" id="sendBtn">
      </form>

      

      <div class="results" >
        <div class="results-card">
          <div class="flight-result-card">
            <div class="flight-info">
              <img src="flight_img/AirAsia-Logo.jpg" alt="AirAsia Logo" class="airline-logo">
              <div class="times">
                <span class="depart">02:10</span> ↓ <span class="arrive">09:50</span>
                <div class="airline">AirAsia</div>
              </div>
              <div class="duration">6h 40m</div>
            </div>

            <div class="flight-price">
              <div class="price">RM 1,494</div>
              <button class="details-btn" id="details-btn">Flight details</button>
              <button class="book-btn">Book Now</button>
            </div>
          </div>

          <div class="flight-result-card">
            <div class="flight-info">
              <img src="flight_img/Qatar.png" alt="QatarAirLine Logo" class="airline-logo">
              <div class="times">
                <span class="depart">14:25</span> ↓ <span class="arrive">21:05</span>
                <div class="airline">Qatar Airline</div>
              </div>
              <div class="duration">6h 40m</div>
            </div>

            <div class="flight-price">
              <div class="price">RM 1,694</div>
              <button class="details-btn" id="details-btn">Flight details</button>
              <button class="book-btn">Book Now</button>
            </div>
          </div>

          <div class="flight-result-card">
            <div class="flight-info">
              <img src="flight_img/Japan-AirLine.png" alt="Japan AirLine" class="airline-logo">
              <div class="times">
                <span class="depart">08:30</span> ↓ <span class="arrive">15:10</span>
                <div class="airline">Japan Airline</div>
              </div>
              <div class="duration">6h 40m</div>
            </div>

            <div class="flight-price">
              <div class="price">RM 1,894</div>
              <button class="details-btn" id="details-btn">Flight details</button>
              <button class="book-btn">Book Now</button>
            </div>
          </div>
        </div>

       
      </div>
    </div>
    


   
</section>
 <div class="details-bar" id="details-bar">
  <button id="close-btn" onclick="closeDetailSideBar()">X</button>
  <div class="detail-title" id="detail-title">Flight Detail
  
    
</div>
  
  <div class="detail-content">
     
  </div>
          
 </div>




<?php include '../Include/footer.php'; ?>
<script src="flight_script.js"></script>