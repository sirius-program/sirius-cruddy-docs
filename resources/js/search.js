const historyKey = 'cruddy-docs-recent';
let destination;

function revealHeading() {
    const url = new URL(location.href);
    const tab = url.searchParams.get('tab');
    if (['package', 'documentation'].includes(tab)) {
        document.getElementById('cruddy-changelog-tab-' + tab)?.click();
    }

    if (!destination && !tab) return;
    const heading = url.hash ? document.getElementById(url.hash.slice(1)) : document.querySelector('.docs-content h1');
    destination = null;
    if (!heading) return;

    requestAnimationFrame(() => {
        heading.tabIndex = -1;
        heading.scrollIntoView({ block: 'start' });
        heading.focus({ preventScroll: true });
        heading.classList.add('docs-search-target');
        setTimeout(() => heading.classList.remove('docs-search-target'), 1800);
    });
}

document.addEventListener('livewire:navigated', revealHeading);

window.docsSearch = (links, search) => ({
    shortcutLabel: /Mac|iPhone|iPad/.test(navigator.platform) ? '⌘ K' : 'Ctrl K',
    query: '',
    recent: [],
    results: [],
    active: 0,
    suggestion: null,
    loading: false,
    unavailable: false,
    sequence: 0,
    timer: null,

    get items() {
        if (this.query.trim()) return this.results;
        return [...this.recent.map(label => ({ label })), ...links];
    },

    get status() {
        if (!this.query.trim()) return 'Choose a recent search or quick link.';
        if (this.query.trim().length < 2) return 'Enter at least two characters.';
        if (this.loading) return 'Searching…';
        if (this.unavailable) return 'Search is temporarily unavailable. Browse the guides using the navigation menu.';
        if (!this.results.length) return 'No results found.';
        return this.results.length + (this.results.length === 1 ? ' result' : ' results');
    },

    shortcut(event) {
        if (!(event.ctrlKey || event.metaKey) || event.key.toLowerCase() !== 'k') return;
        event.preventDefault();
        this.$dispatch('dialog:show', { id: 'docs-search' });
        document.getElementById('docs-query').select();
    },

    open() {
        try {
            const recent = JSON.parse(localStorage.getItem(historyKey) || '[]');
            this.recent = recent.filter(item => typeof item === 'string' && item.length <= 120).slice(0, 5);
        } catch {
            this.recent = [];
        }
        this.change('');
    },

    close() {
        this.change('');
        if (!destination) return;
        const url = new URL(destination, location.origin);
        if (url.pathname === location.pathname && url.search === location.search) {
            if (url.hash !== location.hash) location.hash = url.hash;
            revealHeading();
        } else {
            window.Livewire.navigate(destination);
        }
    },

    saveHistory(queries) {
        this.active = 0;
        this.recent = queries;
        try {
            if (queries.length) localStorage.setItem(historyKey, JSON.stringify(queries));
            else localStorage.removeItem(historyKey);
        } catch {
            // Browsing still works when storage is disabled.
        }
    },

    change(value) {
        clearTimeout(this.timer);
        const request = ++this.sequence;
        this.query = value;
        this.results = [];
        this.active = 0;
        this.suggestion = null;
        this.unavailable = false;
        const query = value.trim();
        this.loading = query.length >= 2;
        if (!this.loading) return;

        this.timer = setTimeout(async () => {
            try {
                const response = await search(query);
                if (request !== this.sequence) return;
                this.unavailable = !response;
                this.results = response?.results || [];
                this.suggestion = response?.suggestion;
            } catch {
                if (request === this.sequence) this.unavailable = true;
            } finally {
                if (request === this.sequence) this.loading = false;
            }
        }, 250);
    },

    repeat(term) {
        this.change(term);
        document.getElementById('docs-query').focus();
    },

    move(delta) {
        const count = this.items.length;
        if (!count) return;
        this.active = (this.active + delta + count) % count;
        document.getElementById('docs-option-' + this.active)?.scrollIntoView({ block: 'nearest' });
    },

    choose(item) {
        if (!item) return;
        if (!item.path) return this.repeat(item.label);
        const query = this.query.trim();
        if (query) this.saveHistory([query, ...this.recent.filter(term => term !== query)].slice(0, 5));
        destination = item.path;
        this.$dispatch('dialog:hide', { id: 'docs-search' });
    },
});
