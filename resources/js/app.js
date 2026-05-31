import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Dark Mode Toggle
Alpine.store('darkMode', {
    on: localStorage.getItem('darkMode') === 'true',

    toggle() {
        this.on = !this.on;
        localStorage.setItem('darkMode', this.on);
        this.apply();
    },

    apply() {
        if (this.on) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    },

    init() {
        this.apply();
    }
});

// Cart Count
Alpine.store('cart', {
    count: 0,

    init() {
        this.updateCount();
    },

    updateCount() {
        const cartBadge = document.querySelector('[data-cart-count]');
        if (cartBadge) {
            this.count = parseInt(cartBadge.dataset.cartCount) || 0;
        }
    }
});

// Mobile Menu
Alpine.data('mobileMenu', () => ({
    open: false,

    toggle() {
        this.open = !this.open;
        if (this.open) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }
    },

    close() {
        this.open = false;
        document.body.style.overflow = '';
    }
}));

// Flash Messages
Alpine.data('flashMessage', () => ({
    show: true,

    init() {
        setTimeout(() => {
            this.show = false;
        }, 5000);
    }
}));

// Product Gallery
Alpine.data('productGallery', (images = []) => ({
    images: images,
    currentIndex: 0,

    get currentImage() {
        return this.images[this.currentIndex] || '';
    },

    selectImage(index) {
        this.currentIndex = index;
    },

    next() {
        this.currentIndex = (this.currentIndex + 1) % this.images.length;
    },

    prev() {
        this.currentIndex = (this.currentIndex - 1 + this.images.length) % this.images.length;
    }
}));

// Quantity Selector
Alpine.data('quantitySelector', (initial = 1, max = 10) => ({
    quantity: initial,
    max: max,

    increment() {
        if (this.quantity < this.max) this.quantity++;
    },

    decrement() {
        if (this.quantity > 1) this.quantity--;
    }
}));

Alpine.start();

// Apply dark mode on load
if (localStorage.getItem('darkMode') === 'true') {
    document.documentElement.classList.add('dark');
}
