import { Controller } from '@hotwired/stimulus';

/*
 * Hero de l'accueil : faisceau de projecteur et poussière en suspension (canvas),
 * lettres du nom qui s'élargissent près du pointeur, effacement au défilement.
 * Tout s'arrête si l'utilisateur demande moins d'animations.
 */
export default class extends Controller {
    static targets = ['canvas', 'char'];

    connect() {
        this.still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        this.fine = window.matchMedia('(pointer: fine)').matches;
        this.element.classList.add('is-ready');
        if (this.still) return;

        this.ctx = this.canvasTarget.getContext('2d');
        this.pointer = null;
        this.aim = { x: 0.35, y: 0.55 };
        this.visible = true;
        this.resize = this.resize.bind(this);
        this.onScroll = this.onScroll.bind(this);
        this.frame = this.frame.bind(this);

        this.resize();
        window.addEventListener('resize', this.resize);
        window.addEventListener('scroll', this.onScroll, { passive: true });
        this.observer = new IntersectionObserver(([entry]) => {
            this.visible = entry.isIntersecting;
            if (this.visible && !this.raf) this.raf = requestAnimationFrame(this.frame);
        });
        this.observer.observe(this.element);
        this.raf = requestAnimationFrame(this.frame);
    }

    disconnect() {
        cancelAnimationFrame(this.raf);
        window.removeEventListener('resize', this.resize);
        window.removeEventListener('scroll', this.onScroll);
        this.observer?.disconnect();
    }

    move(event) {
        if (this.still || event.pointerType === 'touch') return;
        const box = this.element.getBoundingClientRect();
        this.pointer = { x: (event.clientX - box.left) / box.width, y: (event.clientY - box.top) / box.height, cx: event.clientX, cy: event.clientY };
    }

    leave() {
        this.pointer = null;
    }

    // Easter egg : la poussière du faisceau se rassemble pour dessiner « </> », puis se disperse.
    egg() {
        if (this.still || !this.dust || this.formUntil > performance.now()) return;
        const points = this.glyphPoints('</>');
        if (!points.length) return;
        // Un essaim de grains part de la poussière existante et dessine le glyphe.
        this.swarm = points.map((point, i) => {
            const from = this.dust[i % this.dust.length];
            return { x: from.x, y: from.y, tx: point.x, ty: point.y, r: 0.7 + Math.random() * 1.3, phase: Math.random() * 6.28, vx: 0, vy: 0, life: 1, speed: 0.05 + Math.random() * 0.05 };
        });
        this.formUntil = performance.now() + 3400;
    }

    drawSwarm(time, t) {
        if (!this.swarm) return;
        const { ctx } = this;
        const holding = time < this.formUntil;
        for (const p of this.swarm) {
            if (holding) {
                p.x += (p.tx - p.x) * p.speed;
                p.y += (p.ty - p.y) * p.speed;
            } else {
                if (!p.vx && !p.vy) { p.vx = (Math.random() - 0.5) * 1.6; p.vy = -0.3 - Math.random() * 1.2; }
                p.x += p.vx; p.y += p.vy; p.vy += 0.004; p.life -= 0.012;
            }
            if (p.life <= 0) continue;
            const settle = Math.max(0, 1 - Math.hypot(p.tx - p.x, p.ty - p.y) / 60);
            const glow = (0.25 + settle * 0.7) * p.life * (0.8 + 0.2 * Math.sin(t * 4 + p.phase));
            ctx.fillStyle = `rgba(255, 216, 150, ${glow.toFixed(3)})`;
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fill();
        }
        if (!holding && this.swarm.every((p) => p.life <= 0)) this.swarm = null;
    }

    glyphPoints(text) {
        const off = document.createElement('canvas');
        const size = this.w > 860 ? Math.min(this.w * 0.34, this.h * 0.42) : Math.min(this.w * 0.28, this.h * 0.14);
        off.width = Math.ceil(size * 2.2);
        off.height = Math.ceil(size * 1.1);
        const g = off.getContext('2d');
        g.fillStyle = '#000';
        g.textAlign = 'center';
        g.textBaseline = 'middle';
        g.font = `800 ${size}px "Bricolage Grotesque", system-ui, sans-serif`;
        g.fillText(text, off.width / 2, off.height / 2);
        const data = g.getImageData(0, 0, off.width, off.height).data;
        const step = Math.max(3, Math.round(Math.sqrt((off.width * off.height) / 3400)));
        const cx = this.w * (this.w > 860 ? 0.72 : 0.5) - off.width / 2;
        const cy = this.h * (this.w > 860 ? 0.36 : 0.12) - off.height / 2;
        const points = [];
        for (let y = 0; y < off.height; y += step) {
            for (let x = 0; x < off.width; x += step) {
                if (data[(y * off.width + x) * 4 + 3] > 128) points.push({ x: cx + x, y: cy + y });
            }
        }
        return points.sort(() => Math.random() - 0.5);
    }

    resize() {
        const box = this.element.getBoundingClientRect();
        const ratio = Math.min(window.devicePixelRatio || 1, 1.5);
        this.w = box.width;
        this.h = box.height;
        this.canvasTarget.width = Math.round(this.w * ratio);
        this.canvasTarget.height = Math.round(this.h * ratio);
        this.ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
        const count = Math.round(Math.min(260, (this.w * this.h) / 5200));
        this.dust = Array.from({ length: count }, () => ({
            x: Math.random() * this.w,
            y: Math.random() * this.h,
            r: 0.4 + Math.random() * 1.9,
            vx: (Math.random() - 0.5) * 0.12,
            vy: -0.03 - Math.random() * 0.12,
            phase: Math.random() * Math.PI * 2,
        }));
    }

    onScroll() {
        const progress = Math.min(1, Math.max(0, window.scrollY / (this.h || 1)));
        this.element.style.setProperty('--scroll', progress.toFixed(3));
    }

    frame(time) {
        this.raf = null;
        if (!this.visible || document.hidden) {
            if (!document.hidden) return;
            this.raf = requestAnimationFrame(this.frame);
            return;
        }
        const t = time / 1000;
        const { ctx, w, h } = this;

        // Cible du faisceau : le pointeur, sinon un lent balayage.
        const target = this.pointer ?? { x: 0.38 + Math.sin(t * 0.35) * 0.18, y: 0.55 + Math.cos(t * 0.27) * 0.12 };
        this.aim.x += (target.x - this.aim.x) * 0.06;
        this.aim.y += (target.y - this.aim.y) * 0.06;

        const ox = w * 1.02;
        const oy = -h * 0.12;
        const tx = this.aim.x * w;
        const ty = this.aim.y * h;
        const angle = Math.atan2(ty - oy, tx - ox);
        const spread = 0.17;
        const reach = Math.hypot(w, h) * 1.3;
        const flicker = 0.9 + Math.sin(t * 23) * 0.03 + Math.sin(t * 7.3) * 0.04 + (Math.random() < 0.02 ? -0.12 : 0);

        ctx.clearRect(0, 0, w, h);
        ctx.globalCompositeOperation = 'lighter';

        // Cône de lumière
        const cone = ctx.createLinearGradient(ox, oy, ox + Math.cos(angle) * reach, oy + Math.sin(angle) * reach);
        cone.addColorStop(0, `rgba(255, 236, 190, ${0.30 * flicker})`);
        cone.addColorStop(0.45, `rgba(255, 226, 160, ${0.10 * flicker})`);
        cone.addColorStop(1, 'rgba(255, 220, 150, 0)');
        ctx.fillStyle = cone;
        ctx.beginPath();
        ctx.moveTo(ox, oy);
        ctx.lineTo(ox + Math.cos(angle - spread) * reach, oy + Math.sin(angle - spread) * reach);
        ctx.lineTo(ox + Math.cos(angle + spread) * reach, oy + Math.sin(angle + spread) * reach);
        ctx.closePath();
        ctx.fill();

        // Halo où le faisceau touche l'écran
        const spot = ctx.createRadialGradient(tx, ty, 0, tx, ty, Math.min(w, h) * 0.42);
        spot.addColorStop(0, `rgba(255, 214, 140, ${0.20 * flicker})`);
        spot.addColorStop(1, 'rgba(255, 214, 140, 0)');
        ctx.fillStyle = spot;
        ctx.fillRect(0, 0, w, h);

        // Poussière : presque invisible dans le noir, scintillante dans le faisceau
        for (const p of this.dust) {
            p.vx *= 0.985;
            p.vy = p.vy * 0.985 + (-0.06) * 0.015;
            p.x += p.vx + Math.sin(t * 0.6 + p.phase) * 0.08;
            p.y += p.vy;
            if (p.y < -4) { p.y = h + 4; p.x = Math.random() * w; }
            if (p.x < -4) p.x = w + 4;
            if (p.x > w + 4) p.x = -4;
            let diff = Math.atan2(p.y - oy, p.x - ox) - angle;
            diff = Math.atan2(Math.sin(diff), Math.cos(diff));
            const inBeam = Math.max(0, 1 - Math.abs(diff) / spread);
            const alpha = 0.05 + inBeam * inBeam * 0.85 * flicker * (0.6 + 0.4 * Math.sin(t * 2 + p.phase));
            ctx.fillStyle = `rgba(255, 244, 220, ${alpha.toFixed(3)})`;
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r * (1 + inBeam * 0.6), 0, Math.PI * 2);
            ctx.fill();
        }
        this.drawSwarm(time, t);
        ctx.globalCompositeOperation = 'source-over';

        this.stretchLetters();
        this.raf = requestAnimationFrame(this.frame);
    }

    // Les lettres proches du pointeur s'élargissent (axe de largeur de la police variable).
    stretchLetters() {
        if (!this.fine || !this.hasCharTarget) return;
        for (const char of this.charTargets) {
            let target = 0;
            if (this.pointer) {
                const box = char.getBoundingClientRect();
                const d = Math.hypot(this.pointer.cx - (box.left + box.width / 2), this.pointer.cy - (box.top + box.height / 2));
                target = Math.max(0, 1 - d / 260);
            }
            const current = Number(char.dataset.k || 0);
            const next = current + (target - current) * 0.15;
            if (Math.abs(next - current) > 0.002) {
                char.dataset.k = next.toFixed(3);
                char.style.setProperty('--k', next.toFixed(3));
            }
        }
    }
}
