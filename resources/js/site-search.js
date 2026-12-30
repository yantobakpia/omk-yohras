export default function siteSearch({ endpoint, shortcuts = [], action = null, initial = '', scope = null }) {
    return {
        query: initial,
        open: false,
        loading: false,
        groups: [],
        active: 0,
        fallbackUrl: '',
        shortcuts,
        action,
        controller: null,

        init() {
            this.fallbackUrl = document.querySelector('meta[name="search-fallback"]')?.content ?? '/berita';
        },

        openPalette() {
            this.open = true;
            this.$nextTick(() => this.$refs?.input?.focus?.());
        },

        close() {
            this.open = false;
            this.active = 0;
        },

        refresh() {
            const term = this.query.trim();
            this.active = 0;

            if (term.length < 2) {
                this.groups = [];
                this.loading = false;

                return;
            }

            this.controller?.abort();
            this.controller = new AbortController();
            this.loading = true;

            const params = new URLSearchParams({ q: term });

            if (this.scope) {
                params.set('scope', this.scope);
            }

            fetch(`${endpoint}?${params}`, {
                signal: this.controller.signal,
                headers: { Accept: 'application/json' },
            })
                .then((response) => (response.ok ? response.json() : { groups: [] }))
                .then((data) => {
                    this.groups = (data.groups ?? []).map((group) => ({ label: group.label, items: group.items ?? [] }));
                    this.reindex();
                    this.loading = false;
                })
                .catch((error) => {
                    if (error.name !== 'AbortError') {
                        this.groups = [];
                        this.loading = false;
                    }
                });
        },

        items() {
            if (this.query.trim().length === 0) {
                return this.scope ? [] : this.shortcuts;
            }

            return this.groups.flatMap((group) => group.items);
        },

        reindex() {
            let flat = 0;

            this.groups.forEach((group) => {
                group.items.forEach((item) => {
                    item.flatIndex = flat++;
                });
            });
        },

        move(step) {
            const total = this.items().length;

            if (total === 0) {
                return;
            }

            this.active = (this.active + step + total) % total;
        },

        choose() {
            const item = this.items()[this.active];

            if (item?.url) {
                window.location.href = item.url;

                return;
            }

            this.submit();
        },

        submit() {
            const term = this.query.trim();

            if (term === '') {
                return;
            }

            window.location.href = `${this.action ?? this.fallbackUrl}?q=${encodeURIComponent(term)}`;
        },
    };
}
