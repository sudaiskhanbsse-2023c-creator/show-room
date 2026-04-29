/**
 * Vehicle Showroom - JavaScript Functionality
 * Handles filtering, search, and interactive features
 * @author Vehicle Showroom Team
 * @version 1.0
 */

// DOM Elements
const vehiclesContainer = document.getElementById("vehicles-container");
const searchInput = document.getElementById("search-input");
const priceFilterMin = document.getElementById("price-min");
const priceFilterMax = document.getElementById("price-max");
const statusFilter = document.getElementById("status-filter");
const filterBtn = document.getElementById("filter-btn");
const resetBtn = document.getElementById("reset-btn");

// State
let allVehicles = [];

/**
 * Initialize the application
 * Load vehicles and setup event listeners
 */
document.addEventListener("DOMContentLoaded", function () {
  console.log("🚗 Vehicle Showroom App Initialized");
  loadVehicles();
  setupEventListeners();
  observeElements(); // For animation on scroll
});

/**
 * Load vehicles from the server
 */
function loadVehicles() {
  // Data is injected from PHP via data attribute
  const vehiclesData = document.getElementById("vehicles-data");
  if (vehiclesData) {
    try {
      allVehicles = JSON.parse(vehiclesData.textContent);
      renderVehicles(allVehicles);
    } catch (error) {
      console.error("Error parsing vehicles data:", error);
      showAlert("Error loading vehicles. Please refresh the page.", "danger");
    }
  }
}

/**
 * Setup event listeners for filters and search
 */
function setupEventListeners() {
  if (searchInput) {
    searchInput.addEventListener("input", handleSearch);
  }

  if (filterBtn) {
    filterBtn.addEventListener("click", applyFilters);
  }

  if (resetBtn) {
    resetBtn.addEventListener("click", resetFilters);
  }

  // Real-time filtering
  if (statusFilter) {
    statusFilter.addEventListener("change", applyFilters);
  }
}

/**
 * Handle search functionality
 */
function handleSearch(e) {
  const query = e.target.value.toLowerCase().trim();

  if (!query) {
    renderVehicles(allVehicles);
    return;
  }

  const filtered = allVehicles.filter((vehicle) => {
    return (
      vehicle.name.toLowerCase().includes(query) ||
      vehicle.brand.toLowerCase().includes(query)
    );
  });

  renderVehicles(filtered);
}

/**
 * Apply all filters
 */
function applyFilters() {
  const minPrice = parseFloat(priceFilterMin?.value) || 0;
  const maxPrice = parseFloat(priceFilterMax?.value) || Infinity;
  const status = statusFilter?.value || "all";

  let filtered = allVehicles.filter((vehicle) => {
    const priceMatch =
      vehicle.demand_price >= minPrice && vehicle.demand_price <= maxPrice;
    const statusMatch = status === "all" || vehicle.status === status;
    return priceMatch && statusMatch;
  });

  renderVehicles(filtered);

  // Show results count
  const count = filtered.length;
  if (count === 0) {
    showAlert(
      "No vehicles match your criteria. Try adjusting your filters.",
      "info",
    );
  }
}

/**
 * Reset all filters
 */
function resetFilters() {
  if (searchInput) searchInput.value = "";
  if (priceFilterMin) priceFilterMin.value = "";
  if (priceFilterMax) priceFilterMax.value = "";
  if (statusFilter) statusFilter.value = "all";

  renderVehicles(allVehicles);
  showAlert("Filters have been reset.", "success");
}

/**
 * Render vehicles to the DOM
 * @param {Array} vehicles - Array of vehicle objects
 */
function renderVehicles(vehicles) {
  if (!vehiclesContainer) return;

  // Clear container
  vehiclesContainer.innerHTML = "";

  if (vehicles.length === 0) {
    vehiclesContainer.innerHTML = `
            <div class="col-12 text-center py-5">
                <p class="text-light fs-5">No vehicles available at the moment.</p>
            </div>
        `;
    return;
  }

  // Create vehicle cards
  const cardsHTML = vehicles
    .map((vehicle) => createVehicleCard(vehicle))
    .join("");

  vehiclesContainer.innerHTML = cardsHTML;

  // Add animation class to each card
  const cards = vehiclesContainer.querySelectorAll(".vehicle-card");
  cards.forEach((card, index) => {
    setTimeout(() => {
      card.classList.add("fade-in");
    }, index * 100);
  });
}

/**
 * Create a vehicle card HTML
 * @param {Object} vehicle - Vehicle object
 * @returns {String} - HTML string
 */
function createVehicleCard(vehicle) {
  const {
    id,
    name,
    brand,
    model_year,
    mileage,
    fuel_type,
    transmission,
    demand_price,
    sold_price,
    description,
    image,
    status,
  } = vehicle;

  const isSold = status === "sold";
  const badgeClass = isSold ? "badge-sold" : "badge-available";
  const badgeText = isSold ? "SOLD" : "AVAILABLE";
  const cardClass = isSold ? "vehicle-card sold" : "vehicle-card";

  const formatCurrency = (amount) => `PKR ${Number(amount).toLocaleString()}`;
  const imagePath =
    image && image !== "null"
      ? image
      : 'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" width="400" height="250"%3E%3Crect fill="%232d2d2d" width="400" height="250"/%3E%3Ctext x="50%" y="50%" font-size="24" fill="%23777" text-anchor="middle" dy=".3em"%3ENo Image%3C/text%3E%3C/svg%3E';

  // WhatsApp message
  const whatsappMessage = encodeURIComponent(
    `Hi, I'm interested in the ${name} (${model_year}). Can you provide more details?`,
  );
  const whatsappLink = `https://wa.me/923001234567?text=${whatsappMessage}`;

  // Construct price HTML
  let priceHTML = `<div class="price-section">
        <div class="price-label">Demand Price</div>
        <div class="price-value">${formatCurrency(demand_price)}</div>`;

  if (isSold && sold_price) {
    priceHTML += `<div class="sold-price">💰 Sold For: ${formatCurrency(sold_price)}</div>`;
  }

  priceHTML += `</div>`;

  return `
        <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="${cardClass}">
                <div style="position: relative;">
                    <img src="${imagePath}" alt="${name}" class="vehicle-image" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22250%22%3E%3Crect fill=%22%232d2d2d%22 width=%22400%22 height=%22250%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 font-size=%2224%22 fill=%22%23777%22 text-anchor=%22middle%22 dy=%22.3em%22%3EImage Not Found%3C/text%3E%3C/svg%3E'">
                    <div class="status-badge ${badgeClass}">${badgeText}</div>
                </div>
                
                <div class="card-body">
                    <div class="vehicle-brand">${brand}</div>
                    <h3 class="vehicle-name">${name}</h3>
                    
                    <div class="vehicle-specs">
                        <div class="spec-item">
                            <div class="spec-label">Year</div>
                            <div class="spec-value">${model_year}</div>
                        </div>
                        <div class="spec-item">
                            <div class="spec-label">Mileage</div>
                            <div class="spec-value">${mileage.toLocaleString()} km</div>
                        </div>
                        <div class="spec-item">
                            <div class="spec-label">Fuel</div>
                            <div class="spec-value">${fuel_type}</div>
                        </div>
                        <div class="spec-item">
                            <div class="spec-label">Transmission</div>
                            <div class="spec-value">${transmission}</div>
                        </div>
                    </div>
                    
                    ${priceHTML}
                    
                    <p class="vehicle-description">${description}</p>
                    
                    <div class="card-actions">
                        <a href="${whatsappLink}" target="_blank" class="btn-whatsapp">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </a>
                        <a href="tel:923001234567" class="btn-details">📞 Call Now</a>
                    </div>
                </div>
            </div>
        </div>
    `;
}

/**
 * Show alert message
 * @param {String} message - Alert message
 * @param {String} type - Alert type (success, danger, warning, info)
 */
function showAlert(message, type = "info") {
  const alertContainer = document.getElementById("alert-container");
  if (!alertContainer) return;

  const alertId = "alert-" + Date.now();
  const alertHTML = `
        <div class="alert alert-${type} alert-dismissible fade show" id="${alertId}" role="alert">
            ${message}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    `;

  alertContainer.insertAdjacentHTML("beforeend", alertHTML);

  // Auto remove after 5 seconds
  setTimeout(() => {
    const alertElement = document.getElementById(alertId);
    if (alertElement) {
      alertElement.remove();
    }
  }, 5000);
}

/**
 * Intersection Observer for scroll animations
 */
function observeElements() {
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = "1";
          entry.target.style.transform = "translateY(0)";
        }
      });
    },
    {
      threshold: 0.1,
      rootMargin: "0px 0px -50px 0px",
    },
  );

  document.querySelectorAll(".vehicle-card, .section-title").forEach((el) => {
    observer.observe(el);
  });
}

/**
 * Contact Form Handler
 */
const contactForm = document.getElementById("contact-form");
if (contactForm) {
  contactForm.addEventListener("submit", async function (e) {
    e.preventDefault();

    const formData = new FormData(this);

    try {
      const response = await fetch("api/contact.php", {
        method: "POST",
        body: formData,
      });

      const data = await response.json();

      if (data.success) {
        showAlert("Thank you! We will contact you soon.", "success");
        contactForm.reset();
      } else {
        showAlert(
          data.message || "Error sending message. Please try again.",
          "danger",
        );
      }
    } catch (error) {
      console.error("Contact form error:", error);
      showAlert("Error sending message. Please try again.", "danger");
    }
  });
}

/**
 * Admin Functions (for admin.php)
 */

/**
 * Delete vehicle with confirmation
 * @param {Number} vehicleId - Vehicle ID to delete
 */
function deleteVehicle(vehicleId) {
  if (
    !confirm(
      "Are you sure you want to delete this vehicle? This action cannot be undone.",
    )
  ) {
    return;
  }

  const formData = new FormData();
  formData.append("action", "delete");
  formData.append("id", vehicleId);

  fetch("api/admin-vehicle.php", {
    method: "POST",
    body: formData,
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        showAlert("Vehicle deleted successfully!", "success");
        setTimeout(() => location.reload(), 1500);
      } else {
        showAlert(data.message || "Error deleting vehicle.", "danger");
      }
    })
    .catch((error) => {
      console.error("Delete error:", error);
      showAlert("Error deleting vehicle.", "danger");
    });
}

/**
 * Mark vehicle as sold
 * @param {Number} vehicleId - Vehicle ID
 */
function markAsSold(vehicleId) {
  const soldPrice = prompt("Enter the sold price (in PKR):");
  if (soldPrice === null) return;

  if (isNaN(soldPrice) || soldPrice <= 0) {
    showAlert("Please enter a valid price.", "warning");
    return;
  }

  const formData = new FormData();
  formData.append("action", "mark_sold");
  formData.append("id", vehicleId);
  formData.append("sold_price", soldPrice);

  fetch("api/admin-vehicle.php", {
    method: "POST",
    body: formData,
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        showAlert("Vehicle marked as sold!", "success");
        setTimeout(() => location.reload(), 1500);
      } else {
        showAlert(data.message || "Error marking vehicle as sold.", "danger");
      }
    })
    .catch((error) => {
      console.error("Mark sold error:", error);
      showAlert("Error marking vehicle as sold.", "danger");
    });
}

/**
 * Preview image before upload
 * @param {Event} e - Input change event
 */
function previewImage(e) {
  const file = e.target.files[0];
  const preview = document.getElementById("image-preview");

  if (!file || !preview) return;

  const reader = new FileReader();
  reader.onload = function (event) {
    preview.src = event.target.result;
    preview.style.display = "block";
  };
  reader.readAsDataURL(file);
}

/**
 * Format currency input
 * @param {HTMLElement} element - Input element
 */
function formatCurrencyInput(element) {
  let value = element.value.replace(/\D/g, "");
  if (value) {
    value = parseInt(value).toLocaleString();
  }
  element.value = value;
}

// Utility: Smooth scroll to element
function smoothScroll(elementId) {
  const element = document.getElementById(elementId);
  if (element) {
    element.scrollIntoView({ behavior: "smooth", block: "start" });
  }
}

// Console greeting
console.log(
  "%c🚗 Premium Motors Showroom System",
  "font-size: 16px; color: #ffc107; font-weight: bold;",
);
console.log(
  "%cVersion 1.0 - Production Ready",
  "font-size: 12px; color: #fff;",
);
