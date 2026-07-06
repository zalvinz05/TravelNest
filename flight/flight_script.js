document.addEventListener("DOMContentLoaded", () => {
  let chosenFrom = "";
  let chosenTo = "";

  // --- FROM Dropdown ---
  const fromDropdown = document.getElementById("fromDropdown");
  const fromSelected = fromDropdown.querySelector(".selected");
  const fromOptions = fromDropdown.querySelectorAll(".options div");

  fromSelected.addEventListener("click", () => {
    fromDropdown.classList.toggle("open");
  });

  fromOptions.forEach(option => {
    option.addEventListener("click", () => {
      fromSelected.textContent = option.textContent;
      chosenFrom = option.dataset.value;
      fromDropdown.classList.remove("open");
    });
  });

  document.addEventListener("click", e => {
    if (!fromDropdown.contains(e.target)) fromDropdown.classList.remove("open");
  });

  // --- TO Dropdown ---
  const toDropdown = document.getElementById("toDropdown");
  const toSelected = toDropdown.querySelector(".selected");
  const toOptions = toDropdown.querySelectorAll(".options div");

  toSelected.addEventListener("click", () => {
    toDropdown.classList.toggle("open");
  });

  toOptions.forEach(option => {
    option.addEventListener("click", () => {
      toSelected.textContent = option.textContent;
      chosenTo = option.dataset.value;
      toDropdown.classList.remove("open");
    });
  });

  document.addEventListener("click", e => {
    if (!toDropdown.contains(e.target)) toDropdown.classList.remove("open");
  });

  //date

  // --- Send values to PHP ---
  document.getElementById("sendBtn").addEventListener("click", () => {
  const departInput = document.getElementById("start");
  const returnInput = document.getElementById("return");
  const departDate = departInput.value;
  const returnDate = returnInput.value;

  // Check if destinations are selected
  if (!chosenFrom || !chosenTo) {
    alert("Please select both departure and destination!");
    return;
  }

  if (chosenFrom == chosenTo) {
    alert("Destination cannot be the same as departure.");
    return;
  }

  // Date validation
  if (!departDate || !returnDate) {
    alert("Please select your flight dates.");
    return;
  }

  // Convert to Date objects for comparison
  const departDateTime = new Date(departDate);
  const returnDateTime = new Date(returnDate);
  const today = new Date();
  today.setHours(0, 0, 0, 0); // Reset time for accurate comparison

  // Check if dates are in the past
  if (departDateTime < today) {
    alert("Departure date cannot be in the past.");
    return;
  }

  // Check if return date is before departure date
  if (returnDateTime < departDateTime) {
    alert("Return date cannot be before departure date.");
    return;
  }

  // Check if dates are the same (optional - remove if same-day returns are allowed)
  if (departDate === returnDate) {
    alert("Departure and return dates cannot be the same.");
    return;
  }

  // Continue with your fetch request...
  fetch("flight.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: "from=" + encodeURIComponent(chosenFrom) + 
          "&to=" + encodeURIComponent(chosenTo) +
          "&depart=" + encodeURIComponent(departDate) +
          "&return=" + encodeURIComponent(returnDate)
  })
  .then(res => res.text())
  .then(data => {
    document.querySelector(".results").style.display = "block";
  });
});

  // --- Flight detail buttons ---
  document.querySelectorAll(".details-btn").forEach(btn => {
  btn.addEventListener("click", (e) => {
    // find the card that was clicked
    const card = e.target.closest(".flight-result-card");

    // extract details from that card
    const airline = card.querySelector(".airline").textContent;
    const depart  = card.querySelector(".depart").textContent;
    const arrive  = card.querySelector(".arrive").textContent;
    const price   = card.querySelector(".price").textContent;

    // update sidebar
    const airlineLogos={
      "Japan Airline":"flight_img/Japan-AirLine.png",
      "Qatar Airline":"flight_img/Qatar.png",
      "AirAsia":"flight_img/AirAsia-Logo.jpg"
    }
     
    const desPics={
      "malaysia":["flight_img/pic.malaysia.jpg","flight_img/pic.malaysia1.jpg","flight_img/pic.malaysia2.jpg"],
      "maldives":["pic.maldives.jpg","flight_img/pic.maldives1.jpg","flight_img/pic.maldives2.jpg"],
      "japan":["../pic.mountfuji.jpg","flight_img/pic.japan1.jpg","flight_img/pic.japan2.jpg"],
      "bangkok":["flight_img/pic.bangkok.jpg","flight_img/pic.bangkok1.jpg","flight_img/pic.bangkok2.jpg"],
      "singapore":["flight_img/pic.singapore.jpg","flight_img/pic.singapore1.jpg","flight_img/pic.singapore2.jpg"]
    }
    const airlineLogo = airlineLogos[airline]; 
    const desPic1=desPics[chosenTo][0];
    const desPic2=desPics[chosenTo][1];
    const desPic3=desPics[chosenTo][2];

    document.querySelector(".detail-content").innerHTML = `
     
<div class="detail-airline">
  <img class="logo" src="${airlineLogo}" alt="${airline} Logo">
  <strong>${airline}</strong>
</div>

<div class="detail-content-grid">
  <div class="route-info-container">
    <div class="route-line">
      <div class="pointFrom">${chosenFrom} (${depart})</div>
      <div class="line"></div>
      <div class="pointTo">${chosenTo} (${arrive})</div>
    </div>
    <div class="route-info">
      <p><i class="fas fa-wifi"></i>Wi-Fi onboard</p>
      <p><i class="fas fa-utensils"></i>Meals provided</p>
      <p><i class="fas fa-shield-alt"></i>Safety certified</p>
      
    </div>
  </div>

  <div class="des-img-container" >
    <div class="slider-wrapper">
      <div class="slider">
        <img id="slide1" src=${desPic1} alt="Processing picture"/>
        <img id="slide2" src=${desPic2} alt="Processing picture"/>
        <img id="slide3" src=${desPic3} alt="Processing picture"/>
      </div>
      <div class="slider-nav">
        <a href="#slide1"></a>
        <a href="#slide2"></a>
        <a href="#slide3"></a>
      </div>
    </div>
    
  </div>
</div>

<p class="detail-price">Price: ${price}</p>
    `;

    // open sidebar
    document.querySelector(".details-bar").classList.add("open");
  });
});

  // --- Close sidebar ---
  const closeBtn = document.getElementById("close-btn");
  closeBtn.addEventListener("click", () => {
    document.querySelector(".details-bar").classList.remove("open");
  });


const flightBookingBtn = document.querySelectorAll(".book-btn");
flightBookingBtn.forEach(btn => {
  btn.addEventListener("click", (e) => {
    const card = e.target.closest(".flight-result-card");

    const airline = card.querySelector(".airline").textContent;
    const depart  = card.querySelector(".depart").textContent;
    const arrive  = card.querySelector(".arrive").textContent;
    const price   = card.querySelector(".price").textContent;

    // redirect with query string
    window.location.href = "flight-payment.php?airline=" + encodeURIComponent(airline) +
                           "&from=" + encodeURIComponent(chosenFrom) +
                           "&to=" + encodeURIComponent(chosenTo) +
                           "&depart=" + encodeURIComponent(depart) +
                           "&arrive=" + encodeURIComponent(arrive) +
                           "&price=" + encodeURIComponent(price);
  });
});

});