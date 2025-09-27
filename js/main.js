// Load featured cars on page load
$(document).ready(function() {
    loadFeaturedCars();
});

// Function to load featured cars
function loadFeaturedCars() {
    $.ajax({
        url: 'api/featured-cars.php',
        method: 'GET',
        success: function(response) {
            if (response.success && response.cars.length > 0) {
                displayFeaturedCars(response.cars);
            } else {
                displayNoFeaturedCars();
            }
        },
        error: function() {
            displayNoFeaturedCars();
        }
    });
}

// Function to display featured cars
function displayFeaturedCars(cars) {
    let html = '<div class="row">';
    
    cars.forEach(function(car) {
        html += `
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="car-card">
                    <img src="${car.image_url || ''}" class="card-img-top" alt="${car.make} ${car.model}">
                    <div class="card-body">
                        <h5 class="card-title">${car.make} ${car.model} (${car.year})</h5>
                        <p class="card-text">
                            <strong>Price:</strong> $${car.price.toLocaleString()}<br>
                            <strong>Mileage:</strong> ${car.mileage.toLocaleString()} km<br>
                            <strong>Transmission:</strong> ${car.transmission}<br>
                            <strong>Fuel Type:</strong> ${car.fuel_type}
                        </p>
                        <div class="card-actions">
                            <a href="car_details.php?id=${car.id}" class="btn btn-primary">View Details</a>
                            <a href="book_car.php?id=${car.id}" class="btn btn-outline-primary">Book Appointment</a>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });
    
    html += '</div>';
    $('#featuredCars').html(html);
}

// Function to display no featured cars message
function displayNoFeaturedCars() {
    $('#featuredCars').html(`
        <div class="text-center w-100">
            <p class="no-data">No featured cars available right now.</p>
        </div>
    `);
}

// Handle search form submission
$('#searchForm').on('submit', function(e) {
    e.preventDefault();
    const searchTerm = $('#searchInput').val().trim();
    if (searchTerm) {
        window.location.href = `cars.php?search=${encodeURIComponent(searchTerm)}`;
    }
});

// Handle car filtering
function filterCars() {
    const make = $('#makeFilter').val();
    const priceMin = $('#priceMin').val();
    const priceMax = $('#priceMax').val();
    const year = $('#yearFilter').val();
    
    // Build query string
    const params = new URLSearchParams();
    if (make) params.append('make', make);
    if (priceMin) params.append('price_min', priceMin);
    if (priceMax) params.append('price_max', priceMax);
    if (year) params.append('year', year);
    
    // Redirect to cars page with filters
    window.location.href = `cars.php?${params.toString()}`;
}

// Handle appointment scheduling
function scheduleAppointment(carId) {
    if (!confirm('Would you like to schedule an appointment to view this car?')) {
        return;
    }
    
    window.location.href = `book_car.php?id=${carId}`;
}

// Smooth scrolling for anchor links
$('a[href^="#"]').on('click', function(e) {
    e.preventDefault();
    const target = $(this.getAttribute('href'));
    if (target.length) {
        $('html, body').animate({
            scrollTop: target.offset().top - 80
        }, 800);
    }
});

// Add loading states to forms
$('form').on('submit', function() {
    const submitBtn = $(this).find('button[type="submit"]');
    if (submitBtn.length) {
        submitBtn.prop('disabled', true).addClass('loading');
        submitBtn.html('<span class="spinner-border spinner-border-sm me-2"></span>Processing...');
    }
});

// Initialize tooltips
$(function () {
    $('[data-bs-toggle="tooltip"]').tooltip();
});

// Initialize popovers
$(function () {
    $('[data-bs-toggle="popover"]').popover();
}); 