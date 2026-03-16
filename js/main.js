// Initialize everything on DOM ready
$(document).ready(function() {
    loadFeaturedCars();
    initScrollReveal();
    initNavbarScroll();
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
    let html = '<div class="row g-4">';
    cars.forEach(function(car, index) {
        const delay = ['stagger-1', 'stagger-2', 'stagger-3'][index % 3];
        html += `
            <div class="col-md-6 col-lg-4">
                <div class="car-card reveal ${delay}">
                    <div style="position:relative;overflow:hidden;">
                        <img src="${car.image_url || getFakeCarImage(car.id)}" class="card-img-top" alt="${car.make} ${car.model}" style="height:220px;object-fit:cover;">
                        <div style="position:absolute;top:12px;right:12px;background:var(--red);color:#fff;font-family:'Barlow Condensed',sans-serif;font-weight:800;font-size:0.72rem;letter-spacing:0.12em;text-transform:uppercase;padding:4px 10px;border-radius:4px;box-shadow:0 0 12px var(--red-glow);">Featured</div>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">${car.make} ${car.model} <span style="color:var(--text-muted);font-weight:500;font-size:1rem;">(${car.year})</span></h5>
                        <p class="card-text">
                            <i class="fas fa-dollar-sign me-1" style="color:var(--gold);"></i><strong>$${Number(car.price).toLocaleString()}</strong>&nbsp;&nbsp;
                            <i class="fas fa-tachometer-alt me-1 ms-2" style="color:var(--text-muted);"></i>${Number(car.mileage).toLocaleString()} mi
                        </p>
                        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:1rem;">
                            <span style="background:var(--panel);border:1px solid var(--border);border-radius:6px;padding:3px 10px;font-size:0.75rem;color:var(--text-muted);"><i class="fas fa-cog me-1"></i>${car.transmission}</span>
                            <span style="background:var(--panel);border:1px solid var(--border);border-radius:6px;padding:3px 10px;font-size:0.75rem;color:var(--text-muted);"><i class="fas fa-gas-pump me-1"></i>${car.fuel_type}</span>
                        </div>
                        <div class="card-actions">
                            <a href="car_details.php?id=${car.id}" class="btn btn-primary btn-sm"><i class="fas fa-eye me-1"></i>View Details</a>
                            <a href="book_car.php?id=${car.id}" class="btn btn-secondary btn-sm"><i class="fas fa-calendar-check me-1"></i>Book</a>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });
    html += '</div>';
    $('#featuredCars').html(html);
    // Trigger scroll reveal for dynamically added cards
    setTimeout(function() {
        document.querySelectorAll('#featuredCars .reveal').forEach(function(el) {
            el.classList.add('active');
        });
    }, 100);
}

function getFakeCarImage(seed) {
    return `https://picsum.photos/seed/featuredcar${seed}/640/360`;
}

function displayNoFeaturedCars() {
    $('#featuredCars').html(`
        <div class="text-center w-100 py-5">
            <i class="fas fa-car" style="font-size:3rem;color:var(--border);margin-bottom:1rem;display:block;"></i>
            <p class="no-data" style="font-size:1rem;">No featured cars available right now.</p>
            <a href="cars.php" class="btn btn-primary mt-2"><i class="fas fa-search me-2"></i>Browse All Cars</a>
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
    const params = new URLSearchParams();
    if (make) params.append('make', make);
    if (priceMin) params.append('price_min', priceMin);
    if (priceMax) params.append('price_max', priceMax);
    if (year) params.append('year', year);
    window.location.href = `cars.php?${params.toString()}`;
}

// Handle appointment scheduling
function scheduleAppointment(carId) {
    if (!confirm('Would you like to schedule an appointment to view this car?')) return;
    window.location.href = `book_car.php?id=${carId}`;
}

// Smooth scrolling for anchor links
$('a[href^="#"]').on('click', function(e) {
    e.preventDefault();
    const target = $(this.getAttribute('href'));
    if (target.length) {
        $('html, body').animate({ scrollTop: target.offset().top - 80 }, 800);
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

// Initialize Bootstrap tooltips & popovers
$(function () {
    $('[data-bs-toggle="tooltip"]').tooltip();
    $('[data-bs-toggle="popover"]').popover();
});

// ── Scroll Reveal via Intersection Observer ─────────────────────
function initScrollReveal() {
    if (!('IntersectionObserver' in window)) {
        // Fallback: just show everything
        document.querySelectorAll('.reveal').forEach(el => el.classList.add('active'));
        return;
    }
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
}

// ── Navbar scroll effect ────────────────────────────────────────
function initNavbarScroll() {
    const navbar = document.querySelector('.navbar');
    if (!navbar) return;
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            navbar.style.background = 'rgba(5, 7, 10, 0.98)';
            navbar.style.boxShadow = '0 4px 40px rgba(0, 0, 0, 0.7)';
        } else {
            navbar.style.background = '';
            navbar.style.boxShadow = '';
        }
    }, { passive: true });
}