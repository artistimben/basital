<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('catalogFilter', (categorySlug, apiUrl) => ({
        categorySlug: categorySlug,
        apiUrl: apiUrl,
        products: [],
        filters: {},
        subcategories: [],
        priceRange: null,
        pagination: null,
        loading: true,
        selectedFilters: [],
        altKategori: '',
        minFiyat: null,
        maxFiyat: null,
        stokta: false,
        sira: '',

        get paginationLinks() {
            if (!this.pagination || this.pagination.last_page <= 1) return [];
            const p = this.pagination;
            const links = [];
            if (p.current_page > 1) {
                links.push({ label: '«', page: 1, url: '#', active: false });
                links.push({ label: '‹', page: p.current_page - 1, url: '#', active: false });
            }
            const start = Math.max(1, p.current_page - 2);
            const end = Math.min(p.last_page, p.current_page + 2);
            for (let i = start; i <= end; i++) {
                links.push({ label: String(i), page: i, url: '#', active: i === p.current_page });
            }
            if (p.current_page < p.last_page) {
                links.push({ label: '›', page: p.current_page + 1, url: '#', active: false });
                links.push({ label: '»', page: p.last_page, url: '#', active: false });
            }
            return links;
        },

        buildParams(page) {
            const params = new URLSearchParams();
            if (this.categorySlug || this.altKategori) params.set('category', this.categorySlug || this.altKategori);
            if (this.categorySlug && this.altKategori) params.set('alt_kategori', this.altKategori);
            this.selectedFilters.forEach(id => params.append('filters[]', id));
            if (this.minFiyat != null && this.minFiyat !== '') params.set('min_fiyat', this.minFiyat);
            if (this.maxFiyat != null && this.maxFiyat !== '') params.set('max_fiyat', this.maxFiyat);
            if (this.stokta) params.set('stokta', '1');
            if (this.sira) params.set('sira', this.sira);
            params.set('page', String(page || 1));
            return params;
        },

        async fetchData(page) {
            this.loading = true;
            const params = this.buildParams(page || 1);
            try {
                const res = await fetch(this.apiUrl + '?' + params.toString(), { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
                const data = await res.json();
                this.products = data.products || [];
                this.filters = data.filters || {};
                this.subcategories = data.subcategories || [];
                this.priceRange = data.price_range || null;
                this.pagination = data.pagination || null;
            } catch (e) {
                this.products = [];
                this.filters = {};
                this.subcategories = [];
                this.pagination = null;
            }
            this.loading = false;
        },

        toggleFilter(id) {
            const i = this.selectedFilters.indexOf(id);
            if (i === -1) this.selectedFilters.push(id);
            else this.selectedFilters.splice(i, 1);
            this.fetchData(1);
        },

        clearFilters() {
            this.selectedFilters = [];
            this.altKategori = '';
            this.minFiyat = null;
            this.maxFiyat = null;
            this.stokta = false;
            this.sira = '';
            this.fetchData(1);
        },

        goToPage(page) {
            this.fetchData(page);
        }
    }));
});
</script>
