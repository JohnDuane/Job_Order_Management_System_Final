export default function servicePicker(services, selectedIds) {
    const byName = new Intl.Collator('en', { sensitivity: 'base', numeric: true });
    const catalog = [...services].sort((a, b) => byName.compare(a.service_name, b.service_name));
    const prices = new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP' });
    const selected = new Set(selectedIds.map(String));

    return {
        search: '',
        sort: 'az',
        page: 1,
        perPage: 5,
        selectedIds: catalog.map(service => String(service.service_id)).filter(id => selected.has(id)),

        get results() {
            const term = this.search.trim().toLowerCase();
            const matches = catalog.filter(service => service.service_name.toLowerCase().includes(term));

            return this.sort === 'za' ? matches.reverse() : matches;
        },

        get pageCount() {
            return Math.ceil(this.results.length / this.perPage);
        },

        get visibleServices() {
            const start = (this.page - 1) * this.perPage;

            return this.results.slice(start, start + this.perPage);
        },

        formatPrice(price) {
            return prices.format(price);
        },

        changePage(page) {
            if (page >= 1 && page <= this.pageCount) {
                this.page = page;
                this.$refs.serviceList.scrollIntoView({ block: 'nearest' });
            }
        },
    };
}
