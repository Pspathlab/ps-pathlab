document.addEventListener("DOMContentLoaded", function() {
    // 1. Mobile Menu / Hamburger Toggle
    const hamburger = document.querySelector('.hamburger');
    const menu = document.querySelector('#menu');

    if (hamburger && menu) {
        hamburger.addEventListener('click', () => {
            menu.classList.toggle('show');
        });
    }

    // 2. Dropdown toggles
    function initDropdownToggle(buttonId, menuId) {
        const button = document.getElementById(buttonId);
        const menuEl = document.getElementById(menuId);
        if (button && menuEl) {
            button.addEventListener('click', function(e) {
                e.stopPropagation();
                menuEl.classList.toggle('show');
            });
        }
    }

    initDropdownToggle('locationBtn', 'locationDropdown');
    initDropdownToggle('locationBtnMobile', 'locationDropdownMobile');

    // Close dropdown panels on background click
    window.addEventListener('click', function() {
        const d1 = document.getElementById('locationDropdown');
        const d2 = document.getElementById('locationDropdownMobile');
        if (d1) d1.classList.remove('show');
        if (d2) d2.classList.remove('show');
    });

    const stopDropdownBubble = (elementId) => {
        const container = document.getElementById(elementId);
        if (container) {
            container.addEventListener('click', (e) => e.stopPropagation());
        }
    }
    stopDropdownBubble('locationDropdown');
    stopDropdownBubble('locationDropdownMobile');

    // 3. Sync city parameter from URL or localStorage
    const urlParams = new URLSearchParams(window.location.search);
    let city = urlParams.get('city');

    if (city) {
        localStorage.setItem('selectedCity', city);
    } else {
        city = localStorage.getItem('selectedCity');
    }

    // Default to Delhi if none is set
    if (!city) {
        city = 'Delhi';
        localStorage.setItem('selectedCity', city);
    }

    // Show location popup once per browser session
    if (!sessionStorage.getItem('city_popup_shown')) {
        sessionStorage.setItem('city_popup_shown', 'true');
        const locationModal = document.getElementById('locationModal');
        if (locationModal && typeof bootstrap !== 'undefined') {
            const bsModal = new bootstrap.Modal(locationModal);
            bsModal.show();
        }
    }

    // Update UI elements
    const headerCity = document.getElementById('headerCityName');
    if (headerCity) headerCity.textContent = city;

    const heroCity = document.getElementById('heroCityName');
    if (heroCity) heroCity.textContent = city;

    // 4. Implement filtering in the location popup
    const popupSearch = document.getElementById('popupLocationSearch');
    if (popupSearch) {
        popupSearch.addEventListener('input', function() {
            const filter = this.value.toLowerCase().trim();
            const items = document.querySelectorAll('.city-popup-item');
            items.forEach(item => {
                const name = item.getAttribute('data-name') || '';
                if (name.toLowerCase().includes(filter)) {
                    item.style.setProperty('display', '', 'important');
                } else {
                    item.style.setProperty('display', 'none', 'important');
                }
            });
        });
    }

    // 5. Handle city item click
    const cityItems = document.querySelectorAll('.city-popup-item');
    cityItems.forEach(item => {
        item.addEventListener('click', function() {
            const cityName = this.getAttribute('data-name');
            if (cityName) {
                localStorage.setItem('selectedCity', cityName);
                
                // Update UI text immediately
                if (headerCity) headerCity.textContent = cityName;
                if (heroCity) heroCity.textContent = cityName;

                // Redirect to the same URL with updated city query param
                const url = new URL(window.location.href);
                url.searchParams.set('city', cityName);
                window.location.href = url.toString();
            }
        });
    });
});



// document.addEventListener("click", function (e) {
//     document.querySelectorAll(".dropdown-menu.show").forEach(function (menu) {
//         if (!menu.parentElement.contains(e.target)) {
//             bootstrap.Dropdown.getOrCreateInstance(
//                 menu.previousElementSibling
//             ).hide();
//         }
//     });
// }); 

document.addEventListener("DOMContentLoaded", function () {

    const collapse = document.getElementById("desktopAccountDropdown");
    const arrow = document.querySelector(".desktop-account .account-arrow");

    if (!collapse || !arrow) return;

    collapse.addEventListener("show.bs.collapse", function () {
        arrow.style.transform = "rotate(180deg)";
        arrow.style.transition = "0.3s";
    });

    collapse.addEventListener("hide.bs.collapse", function () {
        arrow.style.transform = "rotate(0deg)";
    });

});