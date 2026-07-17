(function () {
    const header = document.querySelector("[data-site-header]");
    const backToTop = document.querySelector(".back-to-top");
    const cartCountNodes = document.querySelectorAll("[data-cart-count]");
    const CART_STORAGE_KEY = "client_cart";
    let cartCount = 0;
    let lastScrollY = window.scrollY;

    function formatCurrency(value) {
        return `${Number(value || 0).toLocaleString("vi-VN")}đ`;
    }

    function updateHeaderState() {
        const currentScrollY = window.scrollY;
        const isScrolled = currentScrollY > 80;
        const isScrollingDown = currentScrollY > lastScrollY && currentScrollY > 120;

        header?.classList.toggle("is-scrolled", isScrolled);
        header?.classList.toggle("is-header-hidden", isScrollingDown);
        backToTop?.classList.toggle("is-visible", isScrolled);

        lastScrollY = currentScrollY <= 0 ? 0 : currentScrollY;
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
                const nextValue = Math.max(1, Number(input.value || 1) - 1);
                input.value = nextValue;
                input.dispatchEvent(new Event("change"));
            });
            control.querySelector("[data-quantity-plus]")?.addEventListener("click", () => {
                const nextValue = Number(input.value || 1) + 1;
                input.value = nextValue;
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

    function getCartItems() {
        try {
            return JSON.parse(localStorage.getItem(CART_STORAGE_KEY) || "[]");
        } catch {
            return [];
        }
    }

    function saveCartItems(items) {
        localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(items));
    }

    function getEffectivePrice(product) {
        const price = Number(product.price || 0);
        const discount = Number(product.discount || 0);
        if (discount > 0 && discount < price) {
            return discount;
        }
        return price;
    }

    function updateCartCount() {
        const items = getCartItems();
        const count = items.reduce((total, item) => total + Number(item.quantity || 1), 0);
        cartCount = count;
        cartCountNodes.forEach((node) => {
            node.textContent = count;
        });
    }

    function updateCartTotals() {
        const table = document.querySelector("[data-cart-table]");
        if (!table) return;

        let subtotal = 0;
        table.querySelectorAll("[data-cart-row]").forEach((row) => {
            const quantity = Number(row.querySelector("input")?.value || 1);
            const price = Number(row.dataset.price || 0);
            const rowTotal = price * quantity;
            subtotal += rowTotal;
            row.querySelector("[data-row-total]").textContent = formatCurrency(rowTotal);
        });

        const subtotalNode = document.querySelector("[data-cart-subtotal]");
        const totalNode = document.querySelector("[data-cart-total]");

        if (subtotalNode) {
            subtotalNode.textContent = formatCurrency(subtotal);
        }

        if (totalNode) {
            totalNode.textContent = formatCurrency(subtotal);
        }
    }

    function renderCheckoutSummary() {
        const container = document.querySelector("[data-checkout-items]");
        const totalNode = document.querySelector("[data-checkout-total]");
        const hiddenInput = document.querySelector("[data-cart-items-input]");
        const items = getCartItems();

        if (!container) return;

        if (!items.length) {
            container.innerHTML = '<p class="empty-state">Giỏ hàng đang trống.</p>';
            if (totalNode) totalNode.textContent = formatCurrency(0);
            if (hiddenInput) hiddenInput.value = "";
            return;
        }

        const subtotal = items.reduce((sum, item) => sum + Number(item.price || 0) * Number(item.quantity || 1), 0);
        container.innerHTML = items.map((item) => `
            <div class="checkout-item">
                <span>${item.name || ''}</span>
                <strong>${formatCurrency(Number(item.price || 0) * Number(item.quantity || 1))}</strong>
            </div>
        `).join("");

        if (totalNode) totalNode.textContent = formatCurrency(subtotal);
        if (hiddenInput) hiddenInput.value = JSON.stringify(items);
    }

    function renderCartPage() {
        const table = document.querySelector("[data-cart-table]");
        if (!table) return;

        const items = getCartItems();
        if (!items.length) {
            table.innerHTML = '<p class="empty-state" data-cart-empty>Giỏ hàng đang trống.</p>';
            return;
        }

        table.innerHTML = items.map((item) => `
            <article class="cart-row" data-cart-row data-price="${Number(item.price || 0)}" data-slug="${item.slug || item.id}">
                <img src="${item.image || ''}" alt="${item.name || ''}">
                <div>
                    <h2>${item.name || ''}</h2>
                    <p>${item.code || ''}</p>
                </div>
                <div class="quantity-control compact" data-quantity>
                    <button type="button" data-quantity-minus>-</button>
                    <input type="number" value="${Number(item.quantity || 1)}" min="1" aria-label="Số lượng ${item.name || ''}">
                    <button type="button" data-quantity-plus>+</button>
                </div>
                <strong data-row-total>${formatCurrency((Number(item.price || 0)) * Number(item.quantity || 1))}</strong>
                <button class="remove-row" type="button" data-remove-row aria-label="Xóa ${item.name || ''}"><i class="bi bi-trash"></i></button>
            </article>
        `).join("");

        setupQuantityControls();
        updateCartTotals();
    }

    function addProductToCart(product, quantity = 1) {
        const price = getEffectivePrice(product);
        const items = getCartItems();
        const existingItem = items.find((item) => item.slug === product.slug || item.id === product.id);
        const normalizedQuantity = Math.max(1, Number(quantity || 1));

        if (existingItem) {
            existingItem.quantity = Number(existingItem.quantity || 1) + normalizedQuantity;
            existingItem.price = price;
        } else {
            items.push({
                id: product.id || '',
                slug: product.slug || '',
                name: product.name || '',
                code: product.code || '',
                image: product.image || '',
                price,
                quantity: normalizedQuantity,
            });
        }

        saveCartItems(items);
        updateCartCount();
        renderCartPage();
    }

    function showToast(message) {
        const existingToast = document.querySelector("[data-cart-toast]");
        if (existingToast) {
            existingToast.remove();
        }

        const toast = document.createElement("div");
        toast.setAttribute("data-cart-toast", "");
        toast.className = "cart-toast";
        toast.textContent = message;
        document.body.appendChild(toast);

        setTimeout(() => toast.classList.add("is-visible"), 10);
        setTimeout(() => {
            toast.classList.remove("is-visible");
            setTimeout(() => toast.remove(), 250);
        }, 2200);
    }

    function setupCartButtons() {
        document.querySelectorAll("[data-add-cart]").forEach((button) => {
            button.addEventListener("click", () => {
                const product = {
                    id: button.dataset.productId || '',
                    slug: button.dataset.productSlug || '',
                    name: button.dataset.productName || '',
                    code: button.dataset.productCode || '',
                    image: button.dataset.productImage || '',
                    price: Number(button.dataset.productPrice || 0),
                    discount: Number(button.dataset.productDiscount || 0),
                };

                const quantityControl = button.closest(".product-summary__actions")?.previousElementSibling;
                const quantityInput = quantityControl?.querySelector("input[type='number']");
                const quantity = quantityInput ? Number(quantityInput.value || 1) : 1;

                addProductToCart(product, quantity);
                showToast(`Đã thêm ${product.name} vào giỏ hàng`);
                button.classList.add("is-added");
                setTimeout(() => button.classList.remove("is-added"), 700);
            });
        });
    }

    function setupCartTable() {
        const table = document.querySelector("[data-cart-table]");
        if (!table) return;

        table.addEventListener("change", (event) => {
            if (!event.target.matches("input[type='number']")) return;

            const row = event.target.closest("[data-cart-row]");
            if (!row) return;

            const slug = row.dataset.slug;
            const items = getCartItems().map((item) => {
                if ((item.slug || item.id) === slug) {
                    return {
                        ...item,
                        quantity: Math.max(1, Number(event.target.value || 1)),
                    };
                }
                return item;
            });

            saveCartItems(items);
            updateCartCount();
            updateCartTotals();
        });

        table.addEventListener("click", (event) => {
            const quantityControl = event.target.closest("[data-quantity]");
            if (!quantityControl) return;

            const input = quantityControl.querySelector("input[type='number']");
            if (!input) return;

            const row = quantityControl.closest("[data-cart-row]");
            if (!row) return;

            const slug = row.dataset.slug;
            const items = getCartItems().map((item) => {
                if ((item.slug || item.id) === slug) {
                    return {
                        ...item,
                        quantity: Math.max(1, Number(input.value || 1)),
                    };
                }
                return item;
            });

            saveCartItems(items);
            updateCartCount();
            updateCartTotals();
        });

        table.addEventListener("click", (event) => {
            const removeButton = event.target.closest("[data-remove-row]");
            if (!removeButton) return;

            const row = removeButton.closest("[data-cart-row]");
            if (!row) return;

            const slug = row.dataset.slug;
            const items = getCartItems().filter((item) => (item.slug || item.id) !== slug);
            saveCartItems(items);
            updateCartCount();
            renderCartPage();
        });

        renderCartPage();
    }

    function setupForms() {
        document.querySelectorAll("[data-consult-form]").forEach((form) => {
            form.addEventListener("submit", (event) => {
                event.preventDefault();
                form.reset();
                alert("Cảm ơn bạn. Thông tin đã được ghi nhận.");
            });
        });

        const checkoutForm = document.querySelector(".checkout-form");
        if (checkoutForm) {
            checkoutForm.addEventListener("submit", () => {
                const hiddenInput = checkoutForm.querySelector("[data-cart-items-input]");
                if (hiddenInput) {
                    hiddenInput.value = JSON.stringify(getCartItems());
                }
            });
        }
    }

    window.addEventListener("scroll", updateHeaderState, { passive: true });
    backToTop?.addEventListener("click", () => window.scrollTo({ top: 0, behavior: "smooth" }));

    updateHeaderState();
    setupMobileMenu();
    setupSlider();
    setupGallery();
    setupQuantityControls();
    setupTabs();
    updateCartCount();
    setupCartButtons();
    setupCartTable();
    renderCheckoutSummary();
    setupForms();
})();
