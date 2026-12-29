import './bootstrap';
import 'flowbite';

document.querySelectorAll('[data-card-selector]').forEach((group) => {
    const cards = Array.from(group.querySelectorAll('[data-selection-card]'));
    const initialCard = cards.find((card) => card.classList.contains('is-active')) ?? cards[0];

    const activateCard = (activeCard) => {
        cards.forEach((card) => card.classList.toggle('is-active', card === activeCard));
    };

    cards.forEach((card) => {
        card.addEventListener('pointerenter', () => activateCard(card));
        card.addEventListener('focus', () => activateCard(card));
    });

    group.addEventListener('pointerleave', () => {
        if (initialCard && !group.contains(document.activeElement)) {
            activateCard(initialCard);
        }
    });
});

const revealElements = document.querySelectorAll('[data-reveal]');
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (!prefersReducedMotion && 'IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    revealElements.forEach((element, index) => {
        element.style.setProperty('--reveal-delay', `${Math.min(index * 70, 280)}ms`);
        element.classList.add('reveal-pending');
        revealObserver.observe(element);
    });
}
