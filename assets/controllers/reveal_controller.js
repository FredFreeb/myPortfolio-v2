import { Controller } from '@hotwired/stimulus';

/*
 * Animations de l'accueil au défilement : les éléments [data-reveal] apparaissent,
 * les captures de projets s'inclinent sous le pointeur, les boutons sont aimantés.
 */
export default class extends Controller {
    connect() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        this.element.classList.add('has-reveal');

        this.observer = new IntersectionObserver((entries) => {
            for (const entry of entries) {
                if (!entry.isIntersecting) continue;
                entry.target.classList.add('is-in');
                this.observer.unobserve(entry.target);
            }
        }, { rootMargin: '0px 0px -12% 0px', threshold: 0.05 });
        this.element.querySelectorAll('[data-reveal]').forEach((el) => this.observer.observe(el));

        if (!window.matchMedia('(pointer: fine)').matches) return;
        this.cleanups = [];
        this.element.querySelectorAll('.af-work--feature .af-work__shot').forEach((shot) => this.tilt(shot));
        this.element.querySelectorAll('.page-main .button').forEach((button) => this.magnet(button));
    }

    disconnect() {
        this.observer?.disconnect();
        this.cleanups?.forEach((fn) => fn());
    }

    tilt(shot) {
        const move = (event) => {
            const box = shot.getBoundingClientRect();
            const x = (event.clientX - box.left) / box.width - 0.5;
            const y = (event.clientY - box.top) / box.height - 0.5;
            shot.style.setProperty('--rx', `${(-y * 7).toFixed(2)}deg`);
            shot.style.setProperty('--ry', `${(x * 9).toFixed(2)}deg`);
            shot.style.setProperty('--mx', `${(x * -14).toFixed(1)}px`);
            shot.style.setProperty('--my', `${(y * -14).toFixed(1)}px`);
        };
        const leave = () => ['--rx', '--ry', '--mx', '--my'].forEach((p) => shot.style.removeProperty(p));
        shot.addEventListener('pointermove', move);
        shot.addEventListener('pointerleave', leave);
        this.cleanups.push(() => { shot.removeEventListener('pointermove', move); shot.removeEventListener('pointerleave', leave); });
    }

    magnet(button) {
        const move = (event) => {
            const box = button.getBoundingClientRect();
            const x = event.clientX - (box.left + box.width / 2);
            const y = event.clientY - (box.top + box.height / 2);
            button.style.transform = `translate(${(x * 0.22).toFixed(1)}px, ${(y * 0.3).toFixed(1)}px)`;
        };
        const leave = () => { button.style.transform = ''; };
        button.addEventListener('pointermove', move);
        button.addEventListener('pointerleave', leave);
        this.cleanups.push(() => { button.removeEventListener('pointermove', move); button.removeEventListener('pointerleave', leave); });
    }
}
