// Hotel Reservation System JavaScript - Updated for new header

document.addEventListener("DOMContentLoaded", function () {
    // Date picker restrictions
    const today = new Date().toISOString().split("T")[0];
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    const tomorrowStr = tomorrow.toISOString().split("T")[0];

    // Set min dates for check-in/check-out
    const checkInInputs = document.querySelectorAll('input[name="check_in"]');
    const checkOutInputs = document.querySelectorAll('input[name="check_out"]');

    checkInInputs.forEach((input) => {
        if (input) {
            input.min = today;
            input.value = today;

            input.addEventListener("change", function () {
                const checkOut = document.querySelector(
                    'input[name="check_out"]'
                );
                if (checkOut) {
                    const nextDay = new Date(this.value);
                    nextDay.setDate(nextDay.getDate() + 1);
                    checkOut.min = nextDay.toISOString().split("T")[0];

                    if (new Date(checkOut.value) < nextDay) {
                        checkOut.value = nextDay.toISOString().split("T")[0];
                    }
                }
            });
        }
    });

    checkOutInputs.forEach((input) => {
        if (input) {
            input.min = tomorrowStr;
            input.value = tomorrowStr;
        }
    });

    // Image gallery functionality
    const mainImage = document.getElementById("mainRoomImage");
    const thumbnails = document.querySelectorAll(".room-thumbnail");

    if (mainImage && thumbnails.length > 0) {
        thumbnails.forEach((thumb) => {
            thumb.addEventListener("click", function () {
                mainImage.src = this.src;
                mainImage.alt = this.alt;

                // Update active thumbnail
                thumbnails.forEach((t) =>
                    t.classList.remove("active-thumbnail")
                );
                this.classList.add("active-thumbnail");
            });
        });
    }

    // Form validation
    const reservationForm = document.querySelector(
        'form[action*="reservation"]'
    );
    if (reservationForm) {
        reservationForm.addEventListener("submit", function (e) {
            const checkIn = document.querySelector('input[name="check_in"]');
            const checkOut = document.querySelector('input[name="check_out"]');

            if (checkIn && checkOut) {
                const checkInDate = new Date(checkIn.value);
                const checkOutDate = new Date(checkOut.value);

                if (checkOutDate <= checkInDate) {
                    e.preventDefault();
                    showNotification(
                        "Check-out date must be after check-in date.",
                        "error"
                    );
                    checkOut.focus();
                }
            }
        });
    }

    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(
        document.querySelectorAll('[data-bs-toggle="tooltip"]')
    );
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Calculate stay duration
    function calculateStayDuration() {
        const checkIn = document.querySelector('input[name="check_in"]');
        const checkOut = document.querySelector('input[name="check_out"]');
        const durationDisplay = document.getElementById("stayDuration");

        if (checkIn && checkOut && durationDisplay) {
            const updateDuration = () => {
                if (checkIn.value && checkOut.value) {
                    const start = new Date(checkIn.value);
                    const end = new Date(checkOut.value);
                    const nights = Math.ceil(
                        (end - start) / (1000 * 60 * 60 * 24)
                    );
                    durationDisplay.textContent = `${nights} night${
                        nights !== 1 ? "s" : ""
                    }`;
                }
            };

            checkIn.addEventListener("change", updateDuration);
            checkOut.addEventListener("change", updateDuration);
            updateDuration();
        }
    }

    calculateStayDuration();

    // Notification system
    function showNotification(message, type = "info") {
        // Remove existing notifications
        const existingNotifications = document.querySelectorAll(
            ".custom-notification"
        );
        existingNotifications.forEach((notification) => {
            notification.remove();
        });

        // Create notification element
        const notification = document.createElement("div");
        notification.className = `custom-notification alert alert-${
            type === "error" ? "danger" : type
        }`;
        notification.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas fa-${
                    type === "error" ? "exclamation-circle" : "info-circle"
                } me-2"></i>
                <span>${message}</span>
                <button type="button" class="btn-close ms-auto" onclick="this.parentElement.parentElement.remove()"></button>
            </div>
        `;

        // Style notification
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            border-radius: 8px;
            animation: slideIn 0.3s ease-out;
        `;

        document.body.appendChild(notification);

        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.style.animation = "slideOut 0.3s ease-out";
                setTimeout(() => notification.remove(), 300);
            }
        }, 5000);
    }

    // Add CSS for animations
    const style = document.createElement("style");
    style.textContent = `
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
        
        .active-thumbnail {
            border: 3px solid #f8b400 !important;
            transform: scale(0.95);
        }
        
        .dropdown-menu {
            animation: fadeIn 0.2s ease-out;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    `;
    document.head.appendChild(style);

    // Search functionality
    const searchModal = document.getElementById("searchModal");
    if (searchModal) {
        searchModal.addEventListener("shown.bs.modal", function () {
            const searchInput = this.querySelector('input[name="search"]');
            if (searchInput) {
                searchInput.focus();
            }
        });
    }

    // Header scroll effect
    let lastScrollTop = 0;
    const header = document.querySelector(".main-header");

    if (header) {
        window.addEventListener("scroll", function () {
            const scrollTop =
                window.pageYOffset || document.documentElement.scrollTop;

            if (scrollTop > 100) {
                header.style.boxShadow = "0 2px 10px rgba(0,0,0,0.1)";
                header.style.background = "rgba(255, 255, 255, 0.95)";
                header.style.backdropFilter = "blur(10px)";
            } else {
                header.style.boxShadow = "0 2px 10px rgba(0,0,0,0.1)";
                header.style.background = "#fff";
                header.style.backdropFilter = "none";
            }

            lastScrollTop = scrollTop;
        });
    }

    // Make notification function globally available
    window.showNotification = showNotification;

    // Example: Show welcome notification for new users
    if (!localStorage.getItem("welcomeShown")) {
        setTimeout(() => {
            showNotification(
                "Welcome to Travolo Hotel! Enjoy 10% off your first booking.",
                "info"
            );
            localStorage.setItem("welcomeShown", "true");
        }, 2000);
    }
});
