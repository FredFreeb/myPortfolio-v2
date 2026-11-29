import { Controller } from '@hotwired/stimulus';

/**
 * Graphiques du Socle Vital Garanti (exemple de la France).
 * Chart.js chargé en CDN UMD → window.Chart disponible, sinon rendu Canvas.
 *
 * Fig. 1 (fig3) — SVG sans ressources et seuil de sortie par composition de foyer
 * Fig. 2 (fig4) — SVG et total du foyer selon le revenu du travail
 */

// ── Constantes de calibration France ─────────────────────────────────────────
const LW0_FR   = 1530;   // Panier vital France, adulte seul
const FRANCHISE = 306;   // 20 % du panier national (€/mois, par foyer)
const TAPER     = 0.70;  // τ — taux de retrait au-delà de la franchise (gain net garanti)

// ── Palette ──────────────────────────────────────────────────────────────────
const C = {
    navy:    '#003399',
    navy2:   '#4266b8',
    navyA:   'rgba(0,51,153,0.70)',
    navyB:   'rgba(0,51,153,0.12)',
    gold:    '#ffcc00',
    goldA:   'rgba(255,204,0,0.20)',
    green:   '#1a7a5e',
    greenA:  'rgba(26,122,94,0.70)',
    red:     '#c0392b',
    redA:    'rgba(192,57,43,0.70)',
    grey:    '#9faee5',
    greyA:   'rgba(159,174,229,0.20)',
    white:   '#ffffff',
};

// ── Fig. 3 — Plafond SVG par ménage ──────────────────────────────────────────
// Echelle OCDE modifiée : 1er adulte = 1.0, adulte supp. = +0.5, enfant = +0.3
// Seuil de sortie (SVG = 0) = FRANCHISE×n_actifs + (LW₀×Eq) / τ
const HOUSEHOLDS = [
    { label: 'Personne seule',            eq: 1.0, nActifs: 1 },
    { label: 'Couple sans enfant',        eq: 1.5, nActifs: 2 },
    { label: 'Couple + 1 enfant',         eq: 1.8, nActifs: 2 },
    { label: 'Couple + 2 enfants',        eq: 2.1, nActifs: 2 },
    { label: 'Couple + 3 enfants',        eq: 2.4, nActifs: 2 },
    { label: 'Parent isolé + 1 enfant',   eq: 1.3, nActifs: 1 },
    { label: 'Parent isolé + 2 enfants',  eq: 1.6, nActifs: 1 },
];

// ─────────────────────────────────────────────────────────────────────────────

export default class extends Controller {
    static targets = ['fig3', 'fig4'];

    connect() {
        const Chart = window.Chart;
        if (!Chart) {
            console.warn('[svg-charts] Chart.js non disponible — fallback Canvas.');
            this._initFallbacks();
            return;
        }
        this._initAll(Chart);
    }

    disconnect() {
        this._charts?.forEach(c => c.destroy());
        this._charts = [];
        if (this._resizeHandler) window.removeEventListener('resize', this._resizeHandler);
    }

    _initAll(Chart) {
        this._charts = [];
        if (this.hasFig3Target) this._charts.push(this._buildFig3(Chart));
        if (this.hasFig4Target) this._charts.push(this._buildFig4(Chart));
    }

    // ── Helpers ────────────────────────────────────────────────────────────────
    _baseTitle(text) {
        return {
            display: true,
            text,
            color: C.navy,
            font: { size: 13, weight: '600', family: 'Inter, sans-serif' },
            padding: { bottom: 14 },
        };
    }

    _baseTooltip(fmtFn) {
        return { callbacks: { label: ctx => ` ${fmtFn(ctx)}` } };
    }

    // ── Fig. 3 ─────────────────────────────────────────────────────────────────
    _buildFig3(Chart) {
        const labels  = HOUSEHOLDS.map(h => h.label);
        const plafond = HOUSEHOLDS.map(h => Math.round(LW0_FR * h.eq));
        const seuil   = HOUSEHOLDS.map(h => Math.round((LW0_FR * h.eq) / TAPER) + FRANCHISE);

        return new Chart(this.fig3Target, {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Plafond SVG (€/mois)',
                        data: plafond,
                        backgroundColor: C.navyA,
                        borderColor: C.navy,
                        borderWidth: 1.5,
                        borderRadius: 5,
                        borderSkipped: false,
                    },
                    {
                        label: 'Seuil de sortie — revenu où SVG = 0 (€/mois)',
                        data: seuil,
                        backgroundColor: C.goldA,
                        borderColor: C.gold,
                        borderWidth: 1.5,
                        borderRadius: 5,
                        borderSkipped: false,
                    },
                ],
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: C.navy, font: { size: 11 }, padding: 12 },
                    },
                    tooltip: this._baseTooltip(ctx => `${ctx.raw.toLocaleString('fr-FR')} €/mois`),
                    title: this._baseTitle([
                        'De 1 530 € à 3 672 €/mois selon la composition du foyer',
                        'SVG sans ressources · France · échelle 1 / 0,5 / 0,3 · taux de retrait 70 %',
                    ]),
                },
                scales: {
                    x: {
                        grid: { color: C.greyA },
                        ticks: { color: C.navy2, callback: v => `${(v/1000).toFixed(1)}k €` },
                    },
                    y: {
                        grid: { display: false },
                        ticks: { color: C.navy, font: { size: 11 } },
                    },
                },
            },
        });
    }

    // ── Fig. 4 ─────────────────────────────────────────────────────────────────
    _buildFig4(Chart) {
        // Personne seule, zone médiane France, n=1 actif
        // SVG = max(0, LW₀ − τ × max(0, Revenu − FRANCHISE))
        // Phase 1 [0-306 €] : franchise active → SVG = LW₀_FR = 1 530 €
        // Phase 2 [306-2 492 €] : dégressivité τ = 0,70 → chaque euro gagné laisse 30 centimes de gain net
        // Phase 3 [> 2 492 €] : SVG = 0 (seuil de sortie = 300 + 1 350/0,70)
        const incomes = Array.from({ length: 31 }, (_, i) => i * 100); // 0…3000
        const svgVals = incomes.map(rev => {
            const deduit = TAPER * Math.max(0, rev - FRANCHISE);
            return Math.max(0, LW0_FR - deduit);
        });
        const totalVals = incomes.map((rev, i) => rev + svgVals[i]);

        return new Chart(this.fig4Target, {
            type: 'line',
            data: {
                labels: incomes.map(v => `${v}`),
                datasets: [
                    {
                        label: `SVG France (€/mois)`,
                        data: svgVals,
                        borderColor: C.navy,
                        backgroundColor: 'rgba(0,51,153,0.08)',
                        fill: true,
                        tension: 0,
                        pointRadius: 0,
                        borderWidth: 2.5,
                    },
                    {
                        label: 'Revenu total net (salaire + SVG)',
                        data: totalVals,
                        borderColor: C.gold,
                        backgroundColor: 'rgba(255,204,0,0.10)',
                        fill: true,
                        tension: 0,
                        pointRadius: 0,
                        borderWidth: 2.5,
                        borderDash: [],
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: C.navy, font: { size: 11 }, padding: 12 },
                    },
                    tooltip: this._baseTooltip(ctx => `${ctx.dataset.label} : ${ctx.raw.toLocaleString('fr-FR')} €`),
                    title: this._baseTitle([
                        'Chaque euro gagné augmente toujours le revenu total',
                        '1 adulte seul · France · franchise 306 € puis retrait de 70 %',
                    ]),
                },
                scales: {
                    x: {
                        grid: { color: C.greyA },
                        ticks: {
                            color: C.navy2,
                            maxRotation: 0,
                            maxTicksLimit: 11,
                            font: { size: 11 },
                            callback(v) { return `${this.getLabelForValue(v)} €`; },
                        },
                        title: { display: true, text: 'Revenu actif (€/mois)', color: C.navy2, font: { size: 11 } },
                    },
                    y: {
                        grid: { color: C.greyA },
                        max: 3000,
                        ticks: { color: C.navy, callback: v => `${v} €` },
                        title: { display: true, text: '€/mois', color: C.navy2, font: { size: 11 } },
                    },
                },
            },
        });
    }

    _initFallbacks() {
        this._drawFallbacks();
        this._resizeHandler = () => {
            clearTimeout(this._resizeTimer);
            this._resizeTimer = setTimeout(() => this._drawFallbacks(), 120);
        };
        window.addEventListener('resize', this._resizeHandler);
    }

    _drawFallbacks() {
        if (this.hasFig3Target) this._fallbackBars(this.fig3Target, 'SVG maximal par foyer (France)',
            HOUSEHOLDS.map(h => h.label),
            HOUSEHOLDS.map(h => Math.round(LW0_FR * h.eq)),
            v => `${v.toLocaleString('fr-FR')} €`);
        if (this.hasFig4Target) this._fallbackLine(this.fig4Target);
    }

    _prepareCanvas(canvas) {
        const wrap   = canvas.parentElement;
        const width  = Math.max(320, wrap?.clientWidth ?? 640);
        const height = Math.max(260, wrap?.clientHeight ?? 320);
        const dpr    = window.devicePixelRatio || 1;
        canvas.width  = Math.floor(width * dpr);
        canvas.height = Math.floor(height * dpr);
        canvas.style.width  = `${width}px`;
        canvas.style.height = `${height}px`;
        const ctx = canvas.getContext('2d');
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        ctx.clearRect(0, 0, width, height);
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, width, height);
        return { ctx, w: width, h: height };
    }

    _fallbackBars(canvas, title, labels, values, fmt) {
        const { ctx, w, h } = this._prepareCanvas(canvas);
        const left = w < 500 ? 120 : 170;
        const top = 50; const row = Math.max(22, (h - top - 20) / labels.length);
        const max = Math.max(...values);
        ctx.fillStyle = C.navy; ctx.font = '600 12px Inter,sans-serif';
        ctx.textAlign = 'center'; ctx.fillText(title, w / 2, 22);
        labels.forEach((lbl, i) => {
            const y = top + i * row;
            const bw = ((w - left - 20) * values[i]) / max;
            ctx.fillStyle = C.greyA; ctx.fillRect(left, y + 6, w - left - 20, 14);
            ctx.fillStyle = i % 2 ? C.navy2 : C.navy; ctx.fillRect(left, y + 6, bw, 14);
            ctx.fillStyle = C.navy; ctx.textAlign = 'right'; ctx.font = '11px Inter,sans-serif';
            ctx.fillText(lbl, left - 8, y + 13);
            ctx.textAlign = 'left'; ctx.fillText(fmt(values[i]), left + bw + 6, y + 13);
        });
    }

    _fallbackLine(canvas) {
        const { ctx, w, h } = this._prepareCanvas(canvas);
        const incomes = Array.from({ length: 31 }, (_, i) => i * 100);
        const svgVals = incomes.map(r => Math.max(0, LW0_FR - TAPER * Math.max(0, r - FRANCHISE)));
        const totals  = incomes.map((r, i) => r + svgVals[i]);
        const left = 44; const right = 20; const top = 46; const bot = 40;
        const cW = w - left - right; const cH = h - top - bot;
        const maxV = Math.max(...totals);
        const X = i => left + (i / (incomes.length - 1)) * cW;
        const Y = v => top + cH - (v / maxV) * cH;
        ctx.fillStyle = C.navy; ctx.font = '600 12px Inter,sans-serif'; ctx.textAlign = 'center';
        ctx.fillText('Revenu du travail et SVG', w / 2, 22);
        [[svgVals, C.navy], [totals, '#b38f00']].forEach(([vals, col]) => {
            ctx.strokeStyle = col; ctx.lineWidth = 2.5; ctx.beginPath();
            vals.forEach((v, i) => i ? ctx.lineTo(X(i), Y(v)) : ctx.moveTo(X(i), Y(v)));
            ctx.stroke();
        });
    }

}
