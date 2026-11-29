import { Controller } from '@hotwired/stimulus';

/**
 * Simulateur du Socle Vital Garanti (SVG).
 *
 *   SVG = max{ 0 ; Panier × Eq(foyer) − 70 % × max(0 ; Ressources − Franchise) }
 *
 * Panier : 120 % du seuil de pauvreté national, adulte seul (montants arrondis).
 * Franchise : 20 % de ce panier, identique quelle que soit la taille du foyer.
 */
const BASKETS = { de: 1660, fr: 1530, cz: 935, bg: 530 };
const ALLOWANCE_RATE = 0.20;
const TAPER = 0.70;

export default class extends Controller {
    static targets = ['adults', 'children', 'country', 'income', 'incomeOutput', 'result', 'totalResult', 'breakdown', 'bar'];

    connect() {
        this.compute();
    }

    compute() {
        const adults = Math.max(1, parseInt(this.adultsTarget.value, 10) || 1);
        const children = Math.max(0, parseInt(this.childrenTarget.value, 10) || 0);
        const income = Math.max(0, parseFloat(this.incomeTarget.value) || 0);
        const single = BASKETS[this.countryTarget.value] ?? BASKETS.fr;
        const eq = 1 + (adults - 1) * 0.5 + children * 0.3;
        const basket = single * eq;
        const allowance = single * ALLOWANCE_RATE;
        const deduction = TAPER * Math.max(0, income - allowance);
        const svg = Math.max(0, basket - deduction);
        const total = income + svg;

        this.incomeOutputTarget.textContent = this._fmt(income);
        this.resultTarget.textContent = this._fmt(svg);
        this.resultTarget.classList.toggle('is-zero', svg === 0);
        this.totalResultTarget.textContent = this._fmt(total);

        const rows = [
            ['Panier vital, adulte seul', this._fmt(single)],
            ['Échelle du foyer', `× ${eq.toLocaleString('fr-FR')}`],
            ['= Panier du foyer', this._fmt(basket)],
            ['Franchise (20 % du panier national)', this._fmt(allowance)],
            ['− 70 % des ressources au-delà de la franchise', `− ${this._fmt(deduction)}`],
            ['= SVG mensuel (EuroE)', this._fmt(svg), 'total'],
            ['+ Ressources', `+ ${this._fmt(income)}`],
            ['= Total du foyer', this._fmt(total), 'grand-total'],
        ];
        this.breakdownTarget.innerHTML = rows.map(([label, value, kind]) => `<div class="sim-breakdown__row${kind ? ` sim-breakdown__row--${kind}` : ''}">
            <span>${label}</span><strong>${value}</strong>
        </div>`).join('');

        const max = Math.max(total, basket);
        const pctSvg = (svg / max) * 100;
        this.barTarget.innerHTML =
            `<div class="sim-bar__fill sim-bar__fill--svg" style="width:${pctSvg}%"></div>` +
            `<div class="sim-bar__fill sim-bar__fill--work" style="width:${(income / max) * 100}%;left:${pctSvg}%"></div>`;
    }

    _fmt(n) {
        return n.toLocaleString('fr-FR', { style: 'currency', currency: 'EUR', maximumFractionDigits: 0 });
    }
}
