(function () {
    const header = document.querySelector("[data-site-header]");
    const backToTop = document.querySelector(".back-to-top");
    const cartCountNodes = document.querySelectorAll("[data-cart-count]");
    let cartCount = 0;

    function formatCurrency(value) {
        return `${Number(value || 0).toLocaleString("vi-VN")}đ`;
    }

    function updateHeaderState() {
        const isScrolled = window.scrollY > 80;
        header?.classList.toggle("is-scrolled", isScrolled);
        backToTop?.classList.toggle("is-visible", isScrolled);
    }

    function setupMobileMenu() {
        const drawer = document.querySelector("[data-menu-drawer]");
        document.querySelector("[data-menu-open]")?.addEventListener("click", () => drawer?.classList.add("is-open"));
        document.querySelector("[data-menu-close]")?.addEventListener("click", () => drawer?.classList.remove("is-open"));
        drawer?.addEventListener("click", (event) => {
            if (event.target === drawer) drawer.classList.remove("is-open");
        });
    }

    function setupSlider() {
        const slider = document.querySelector("[data-slider]");
        if (!slider) return;

        const slides = [...slider.querySelectorAll(".hero-slide")];
        let activeIndex = 0;

        const showSlide = (nextIndex) => {
            slides[activeIndex].classList.remove("is-active");
            activeIndex = (nextIndex + slides.length) % slides.length;
            slides[activeIndex].classList.add("is-active");
        };

        slider.querySelector("[data-slider-prev]")?.addEventListener("click", () => showSlide(activeIndex - 1));
        slider.querySelector("[data-slider-next]")?.addEventListener("click", () => showSlide(activeIndex + 1));
        setInterval(() => showSlide(activeIndex + 1), 5200);
    }

    function setupGallery() {
        document.querySelectorAll("[data-gallery]").forEach((gallery) => {
            const mainImage = gallery.querySelector("[data-gallery-main]");
            gallery.querySelectorAll("[data-gallery-thumb]").forEach((thumb) => {
                thumb.addEventListener("click", () => {
                    mainImage.src = thumb.dataset.galleryThumb;
                });
            });
        });
    }

    function setupQuantityControls() {
        document.querySelectorAll("[data-quantity]").forEach((control) => {
            const input = control.querySelector("input");
            control.querySelector("[data-quantity-minus]")?.addEventListener("click", () => {
                input.value = Math.max(1, Number(input.value || 1) - 1);
                input.dispatchEvent(new Event("change"));
            });
            control.querySelector("[data-quantity-plus]")?.addEventListener("click", () => {
                input.value = Number(input.value || 1) + 1;
                input.dispatchEvent(new Event("change"));
            });
        });
    }

    function setupTabs() {
        document.querySelectorAll("[data-tab-button]").forEach((button) => {
            button.addEventListener("click", () => {
                const tabName = button.dataset.tabButton;
                document.querySelectorAll("[data-tab-button]").forEach((item) => item.classList.toggle("active", item === button));
                document.querySelectorAll("[data-tab-panel]").forEach((panel) => panel.classList.toggle("active", panel.dataset.tabPanel === tabName));
            });
        });
    }

    function setupCartButtons() {
        document.querySelectorAll("[data-add-cart]").forEach((button) => {
            button.addEventListener("click", () => {
                cartCount += 1;
                cartCountNodes.forEach((node) => {
                    node.textContent = cartCount;
                });
                button.classList.add("is-added");
                setTimeout(() => button.classList.remove("is-added"), 700);
            });
        });
    }

    function setupCartTable() {
        const table = document.querySelector("[data-cart-table]");
        if (!table) return;

        const updateTotals = () => {
            let subtotal = 0;
            table.querySelectorAll("[data-cart-row]").forEach((row) => {
                const quantity = Number(row.querySelector("input")?.value || 1);
                const price = Number(row.dataset.price || 0);
                const rowTotal = price * quantity;
                subtotal += rowTotal;
                row.querySelector("[data-row-total]").textContent = formatCurrency(rowTotal);
            });
            document.querySelector("[data-cart-subtotal]").textContent = formatCurrency(subtotal);
            document.querySelector("[data-cart-total]").textContent = formatCurrency(subtotal);
        };

        table.addEventListener("change", updateTotals);
        table.addEventListener("click", (event) => {
            const removeButton = event.target.closest("[data-remove-row]");
            if (removeButton) {
                removeButton.closest("[data-cart-row]")?.remove();
                updateTotals();
            }
        });
        updateTotals();
    }

    function setupForms() {
        document.querySelectorAll("[data-consult-form]").forEach((form) => {
            form.addEventListener("submit", (event) => {
                event.preventDefault();
                form.reset();
                alert("Cảm ơn bạn. Thông tin đã được ghi nhận.");
            });
        });
    }

    window.addEventListener("scroll", updateHeaderState, { passive: true });
    backToTop?.addEventListener("click", () => window.scrollTo({ top: 0, behavior: "smooth" }));

    updateHeaderState();
    setupMobileMenu();
    setupSlider();
    setupGallery();
    setupQuantityControls();
    setupTabs();
    setupCartButtons();
    setupCartTable();
    setupForms();
})();
