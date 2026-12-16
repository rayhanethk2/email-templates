import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

Alpine.plugin(collapse);

window.Alpine = Alpine;

const normalize = (value) =>
    value
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '');

// Filtre des villes : onglets par province + recherche texte (accents ignorés).
// `cities` : [{ province, label }]
Alpine.data('cityFilter', (cities = []) => ({
    province: 'all',
    query: '',

    visible(province, label) {
        const q = normalize(this.query.trim());

        return (this.province === 'all' || this.province === province) && (q === '' || normalize(label).includes(q));
    },

    get count() {
        return cities.filter((city) => this.visible(city.province, city.label)).length;
    },

    reset() {
        this.province = 'all';
        this.query = '';
    },
}));

Alpine.start();
