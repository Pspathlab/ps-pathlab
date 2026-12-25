        // For Tests and packages sliders 
        function ensureLoopSlides(selector, minSlides = 8) {
            const wrapper = document.querySelector(`${selector} .swiper-wrapper`);
            if (!wrapper) return;

            let slides = wrapper.children.length;

            while (slides < minSlides) {
                Array.from(wrapper.children).forEach(slide => {
                    wrapper.appendChild(slide.cloneNode(true));
                });
                slides = wrapper.children.length;
            }
        }

         // Packages slider
        document.addEventListener("DOMContentLoaded", function () {
            ensureLoopSlides('.mySwiperPackages', 8);

            new Swiper('.mySwiperPackages', {
                loop: true,
                slidesPerView: 4,
                spaceBetween: 18,

                autoplay: {
                    delay: 3500,
                    disableOnInteraction: false,
                },

                navigation: {
                    nextEl: '.pkg-next',
                    prevEl: '.pkg-prev',
                },
                breakpoints: { 0: { slidesPerView: 1 }, 576: { slidesPerView: 1.2 }, 768: { slidesPerView: 2 }, 992: { slidesPerView: 4 }, },
            });
        });


           // Tests slider
        document.addEventListener("DOMContentLoaded", function () {
            ensureLoopSlides('.mySwiperTests', 8);

            new Swiper('.mySwiperTests', {
                loop: true,
                slidesPerView: 4,
                spaceBetween: 18,

                autoplay: {
                    delay: 3000,
                    disableOnInteraction: false,
                },

                navigation: {
                    nextEl: '.test-next',
                    prevEl: '.test-prev',
                },
                breakpoints: { 0: { slidesPerView: 1 }, 576: { slidesPerView: 1.2 }, 768: { slidesPerView: 2 }, 992: { slidesPerView: 4 }, },
            });
        });


        // Reviews slider
        new Swiper('.mySwiperReviews', {
            loop: true,
            slidesPerView: 3,
            autoplay: { delay: 4200, disableOnInteraction: false },
            pagination: { el: '.swiper-pagination', clickable: true },
            breakpoints: { 0: { slidesPerView: 1 }, 576: { slidesPerView: 1 }, 768: { slidesPerView: 2 }, 992: { slidesPerView: 3 } },
            effect: "slide",
        });

        // Partners slider
        new Swiper('.mySwiperPartners', {
            loop: true,
            slidesPerView: 4,
            spaceBetween: 30,
            autoplay: { delay: 1000, disableOnInteraction: false },
            breakpoints: { 0: { slidesPerView: 2 }, 576: { slidesPerView: 3 }, 768: { slidesPerView: 4 }, 992: { slidesPerView: 4 } },
            pagination: { el: '.swiper-paginations', clickable: true },
            effect: "slide",
        });

        const swiper = new Swiper(".myHeroSwiper", {
            loop: true,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            pagination: {
                el: ".swiper-pagination-hero",
                clickable: true,
            },
            effect: "slide",
            speed: 800,
        });

        // articles slider
        var blogSwiper = new Swiper(".blogSwiper", {
            slidesPerView: "auto", // ✅ dynamic sizing fixes the loop bug
            spaceBetween: 30,
            loop: true,
            centeredSlides: false,
            grabCursor: true,
            speed: 600,
            autoplay: {
                delay: 3500,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            pagination: {
                el: ".blog-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".blog-next",
                prevEl: ".blog-prev",
            },
            breakpoints: {
                0: {
                    slidesPerView: 1,
                    spaceBetween: 20,
                },
                768: {
                    slidesPerView: 2,
                    spaceBetween: 25,
                },
                992: {
                    slidesPerView: 3,
                    spaceBetween: 30,
                },
            },
            on: {
                resize: function (swiper) {
                    swiper.update(); // ✅ recheck layout and clones
                },
            },
        });


        //Header Location icon js 
        document.addEventListener("DOMContentLoaded", () => {

            function updateCityName(city) {
                // Update UI
                let desktop = document.getElementById("selectedCity");
                let mobile = document.getElementById("selectedCityMobile");

                if (desktop) desktop.textContent = city;
                if (mobile) mobile.textContent = city;

                // Save
                localStorage.setItem("selectedCity", city);
            }

            // Load saved city
            let savedCity = localStorage.getItem("selectedCity");
            if (savedCity) updateCityName(savedCity);

            // Toggle desktop dropdown
            const locationBtn = document.getElementById("locationBtn");
            if (locationBtn) {
                locationBtn.addEventListener("click", () => {
                    document.getElementById("locationDropdown").classList.toggle("show");
                });
            }

            // Toggle mobile dropdown
            const locationBtnMobile = document.getElementById("locationBtnMobile");
            if (locationBtnMobile) {
                locationBtnMobile.addEventListener("click", () => {
                    document.getElementById("locationDropdownMobile").classList.toggle("show");
                });
            }

            // Filter desktop
            const locationSearch = document.getElementById("locationSearch");
            if (locationSearch) {
                locationSearch.addEventListener("keyup", function () {
                    let filter = this.value.toLowerCase();
                    document.querySelectorAll(".city-item").forEach(item => {
                        item.style.display = item.dataset.name.toLowerCase().includes(filter) ? "" : "none";
                    });
                });
            }

            // Filter desktop
            const locationSearchMobile = document.getElementById("locationSearchMobile");
            if (locationSearchMobile) {
                locationSearchMobile.addEventListener("keyup", function () {
                    let filter = this.value.toLowerCase();
                    document.querySelectorAll(".city-item").forEach(item => {
                        item.style.display = item.dataset.name.toLowerCase().includes(filter) ? "" : "none";
                    });
                });
            }

            // Select city (desktop + mobile)
            document.querySelectorAll(".city-item").forEach(item => {
                item.addEventListener("click", function () {

                    let city = this.dataset.name;

                    updateCityName(city);

                    // Redirect to the same page instead of dashboard
                    let currentUrl = window.location.pathname;
                    window.location.href = currentUrl + "?city=" + encodeURIComponent(city);
                });
            });


  });


        

