document.addEventListener("DOMContentLoaded", function() {
    // --- Cruise Page Pagination ---
    const page1 = document.getElementById("cruise-page1");
    const page2 = document.getElementById("cruise-page2");
    const nextBtn = document.getElementById("next-cruise-page");
    const prevBtn = document.getElementById("previous-cruise-page");

    // Tab Navigation
    const tabButtons = document.querySelectorAll(".cruise-nav-tab");
    const tabContents = document.querySelectorAll(".tab-content");

    tabButtons.forEach(button => {
        button.addEventListener("click", () => {
            const targetTab = button.getAttribute("data-tab");

            tabButtons.forEach(btn => btn.classList.remove("active"));
            tabContents.forEach(content => content.classList.remove("active"));

            button.classList.add("active");
            const targetContent = document.getElementById(targetTab);
            if (targetContent) targetContent.classList.add("active");
        });
    });

    // Pagination functions
    function showPage(pageToShow) {
        if (page1 && page2) {
            page1.classList.remove("active");
            page2.classList.remove("active");
            pageToShow.classList.add("active");
        }
    }

    if (nextBtn) {
        nextBtn.addEventListener("click", () => {
            showPage(page1.classList.contains("active") ? page2 : page1);
        });
    }

    if (prevBtn) {
        prevBtn.addEventListener("click", () => {
            showPage(page2.classList.contains("active") ? page1 : page2);
        });
    }

    // --- Booking Form Functionality ---
    
    // Form elements
    const adultsInput = document.getElementById("adults");
    const childrenInput = document.getElementById("children");
    const roomSelect = document.getElementById("room-type");
    const totalPriceDiv = document.querySelector(".c-total-price strong");
    const departCards = document.querySelectorAll(".c-depart-card");
    const bookingForm = document.querySelector(".cruise-booking-form");

    // Fixed cabin prices mapping
    const cabinPrices = {
        'room-0': 0,        // Inside Cabin
        'room-1': 666,      // Balcony Cabin  
        'room-2': 1999      // Luxury Suite
    };

    // Selected departure date
    let selectedDate = null;

    // Date selection functionality
    departCards.forEach(card => {
        card.addEventListener("click", function() {
            // Remove selected class from all cards
            departCards.forEach(c => c.classList.remove("selected"));
            // Add selected class to clicked card
            this.classList.add("selected");
            selectedDate = this.querySelector("h3").textContent;
            calculateTotal();
        });
    });

    // Quantity change function
    window.changeQuantity = function(type, delta) {
        const input = type === "adults" ? adultsInput : childrenInput;
        if (!input) return;
        
        let value = parseInt(input.value) + delta;
        
        if (value >= parseInt(input.min) && value <= parseInt(input.max)) {
            input.value = value;
            calculateTotal();
        }
    };

    // Fixed calculate total price function
    function calculateTotal() {
        if (!adultsInput || !childrenInput || !roomSelect || !totalPriceDiv) return;
        
        const adults = parseInt(adultsInput.value) || 0;
        const children = parseInt(childrenInput.value) || 0;
        const roomType = roomSelect.value;

        // Get cabin price from the mapping
        const cabinPrice = cabinPrices[roomType] || 0;
        
        // Calculate total: (passengers * base price) + cabin upgrade fee
        const total = (adults + children) * c_basePrice + cabinPrice;

        totalPriceDiv.textContent = `Total: RM${total.toLocaleString()}`;
    }

    // Room type change listener
    if (roomSelect) {
        roomSelect.addEventListener("change", calculateTotal);
    }

    // Initial calculation
    calculateTotal();

    // Enhanced form submission with payment integration
    if (bookingForm) {
        bookingForm.addEventListener("submit", function(e) {
            e.preventDefault();
            
            // Validation
            const name = document.getElementById("customer-name").value.trim();
            const email = document.getElementById("customer-email").value.trim();
            const phone = document.getElementById("customer-phone").value.trim();
            
            if (!selectedDate) {
                alert("Please select a departure date.");
                return;
            }
            
            if (!name) {
                alert("Please enter your full name.");
                return;
            }
            
            if (!email) {
                alert("Please enter your email address.");
                return;
            }
            
            if (!phone) {
                alert("Please enter your phone number.");
                return;
            }
            
            // Email validation
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(email)) {
                alert("Please enter a valid email address.");
                return;
            }
            
            // Phone validation (basic)
            const phonePattern = /^[0-9+\-\s()]+$/;
            if (!phonePattern.test(phone)) {
                alert("Please enter a valid phone number.");
                return;
            }
            
            // Prepare booking data for payment page
            const adults = parseInt(adultsInput.value);
            const children = parseInt(childrenInput.value);
            const roomTypeValue = roomSelect.value;
            const roomTypeName = roomSelect.options[roomSelect.selectedIndex].text;
            const total = calculateTotalAmount();
            
            // Get cruise information from the page
            const cruiseTitle = document.querySelector('.cruise-detail-hero-content h1')?.textContent || 'Unknown Cruise';
            const cruiseRoute = document.querySelector('.cruise-detail-hero-content p')?.textContent || 'Unknown Route';
            
            const bookingData = {
                packageName: cruiseTitle,
                route: cruiseRoute,
                departureDate: selectedDate,
                adults: adults,
                children: children,
                roomType: roomTypeValue,
                roomTypeName: roomTypeName,
                customerName: name,
                customerEmail: email,
                customerPhone: phone,
                totalPrice: `RM${total.toLocaleString()}`,
                totalAmount: total,
                basePrice: c_basePrice,
                duration: c_duration,
                cabinUpgrade: cabinPrices[roomTypeValue] || 0,
                bookingType: 'cruise'
            };
            
            // Store booking data in sessionStorage
            sessionStorage.setItem('bookingData', JSON.stringify(bookingData));
            
            // Show loading state
            const submitBtn = this.querySelector('.btn');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Preparing Payment...';
            submitBtn.disabled = true;
            
            // Redirect to payment page after short delay
            setTimeout(() => {
                window.location.href = 'cruise-payment.php';
            }, 1500);
        });
    }
    
    // Helper function to calculate total amount
    function calculateTotalAmount() {
        if (!adultsInput || !childrenInput || !roomSelect) return 0;
        
        const adults = parseInt(adultsInput.value) || 0;
        const children = parseInt(childrenInput.value) || 0;
        const roomType = roomSelect.value;
        const cabinPrice = cabinPrices[roomType] || 0;
        
        return (adults + children) * c_basePrice + cabinPrice;
    }

    // --- Book buttons on cruise cards ---
 
    /*document.querySelectorAll(".cruise-book-btn").forEach(btn => {
    btn.addEventListener("click", () => {
        // Example: "cruise-book-btn5" → "5"
        let btnId = btn.id.replace("cruise-book-btn", "");

        // Redirect with the number
        window.location.href = "cruise_detail.php?id=" + btnId;
    });
    });*/


    // Check if we need to show booking tab on page load
    function checkForBookingTab() {
        if (window.location.hash === "#booking") {
            const bookingTab = document.querySelector('[data-tab="booking"]');
            const bookingContent = document.getElementById("booking");
            
            if (bookingTab && bookingContent) {
                // Remove active from all tabs and contents
                tabButtons.forEach(btn => btn.classList.remove("active"));
                tabContents.forEach(content => content.classList.remove("active"));
                
                // Activate booking tab
                bookingTab.classList.add("active");
                bookingContent.classList.add("active");
                
                // Optional: Scroll to booking section after a short delay
               
            }
        }
    }
    
    // Call the function on page load
    checkForBookingTab();

    // Mobile navigation toggle (if exists)
    const hamburger = document.querySelector(".hamburger");
    const navMenu = document.querySelector(".nav-menu");

    if (hamburger && navMenu) {
        hamburger.addEventListener("click", () => {
            hamburger.classList.toggle("active");
            navMenu.classList.toggle("active");
        });

        // Close menu when clicking on nav links
        document.querySelectorAll(".nav-link").forEach(n => n.addEventListener("click", () => {
            hamburger.classList.remove("active");
            navMenu.classList.remove("active");
        }));
    }

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Enhanced form validation with real-time feedback
    const formInputs = document.querySelectorAll('.cruise-booking-form input, .cruise-booking-form select');
    
    formInputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });
        
        input.addEventListener('input', function() {
            if (this.classList.contains('error')) {
                validateField(this);
            }
        });
    });

    function validateField(field) {
        const value = field.value.trim();
        let isValid = true;
        
        // Remove existing error styling
        field.classList.remove('error');
        const existingError = field.parentNode.querySelector('.error-message');
        if (existingError) {
            existingError.remove();
        }
        
        // Validate based on field type
        switch (field.id) {
            case 'customer-name':
                isValid = value.length >= 2;
                if (!isValid) showFieldError(field, 'Name must be at least 2 characters long');
                break;
            case 'customer-email':
                const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                isValid = emailPattern.test(value);
                if (!isValid) showFieldError(field, 'Please enter a valid email address');
                break;
            case 'customer-phone':
                const phonePattern = /^[0-9+\-\s()]{8,}$/;
                isValid = phonePattern.test(value);
                if (!isValid) showFieldError(field, 'Please enter a valid phone number');
                break;
        }
        
        return isValid;
    }

    function showFieldError(field, message) {
        field.classList.add('error');
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.textContent = message;
        errorDiv.style.color = '#dc3545';
        errorDiv.style.fontSize = '0.875rem';
        errorDiv.style.marginTop = '0.25rem';
        field.parentNode.appendChild(errorDiv);
    }

    // Add CSS for error states
    const style = document.createElement('style');
    style.textContent = `
        .form-group input.error,
        .form-group select.error,
        .c-form-group input.error,
        .c-form-group select.error {
            border-color: #dc3545 !important;
            box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1) !important;
        }
        
        .error-message {
            animation: fadeInError 0.3s ease-in;
        }
        
        @keyframes fadeInError {
            from { opacity: 0; transform: translateY(-5px); }
            to { opacity: 1; transform: translateY(0); }
        }
    `;
    document.head.appendChild(style);
});