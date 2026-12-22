import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

const programShortlistKey = 'study-abroad-program-shortlist-v1';

Alpine.store('programShortlist', {
    items: [],
    status: '',

    init() {
        this.load();
        window.addEventListener('storage', (event) => {
            if (event.key === programShortlistKey) this.load();
        });
    },

    load() {
        try {
            const saved = JSON.parse(window.localStorage.getItem(programShortlistKey) || '[]');
            this.items = Array.isArray(saved)
                ? saved.filter((program) => program && Number.isInteger(Number(program.id))).slice(0, 3)
                : [];
        } catch (error) {
            this.items = [];
            this.status = 'Saved shortlist is unavailable in this browser.';
        }
    },

    persist() {
        try {
            window.localStorage.setItem(programShortlistKey, JSON.stringify(this.items));
        } catch (error) {
            this.status = 'This browser could not save your shortlist.';
        }
    },

    has(id) {
        return this.items.some((program) => Number(program.id) === Number(id));
    },

    toggle(program) {
        const id = Number(program?.id);
        if (!Number.isInteger(id)) return;

        if (this.has(id)) {
            this.items = this.items.filter((item) => Number(item.id) !== id);
            this.status = 'Program removed from your shortlist.';
        } else if (this.items.length >= 3) {
            this.status = 'You can compare up to three programs. Remove one to add another.';
            return;
        } else {
            this.items = [...this.items, { ...program, id }];
            this.status = 'Program added to your shortlist.';
        }

        this.persist();
    },

    clear() {
        this.items = [];
        this.status = 'Your shortlist was cleared from this device.';
        this.persist();
    },

    compareUrl(basePath = '/compare-programs') {
        const params = new URLSearchParams();
        this.items.forEach((program) => params.append('programs[]', String(program.id)));
        return this.items.length ? `${basePath}?${params.toString()}` : basePath;
    },
});

Alpine.start();
