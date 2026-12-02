import Alpine from 'alpinejs';

// Alpine.js Store: Theme Controller
Alpine.store('theme', {
    current: 'cipetir-theme',

    init() {
        this.current = 'cipetir-theme';
    },

    toggle() {
        this.current = 'cipetir-theme';
    },

    isDark() {
        return false;
    }
});

window.Alpine = Alpine;
Alpine.start();
