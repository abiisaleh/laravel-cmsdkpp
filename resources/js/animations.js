import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';
import { animate, inView, spring, stagger } from 'motion';

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

function splitWords(element) {
    const walker = document.createTreeWalker(element, NodeFilter.SHOW_TEXT);
    const textNodes = [];

    while (walker.nextNode()) {
        if (walker.currentNode.textContent.trim()) {
            textNodes.push(walker.currentNode);
        }
    }

    textNodes.forEach((textNode) => {
        const fragment = document.createDocumentFragment();

        textNode.textContent.split(/(\s+)/u).forEach((part) => {
            if (!part) {
                return;
            }

            if (/^\s+$/u.test(part)) {
                fragment.append(document.createTextNode(part));
                return;
            }

            const mask = document.createElement('span');
            const word = document.createElement('span');
            mask.className = 'dkpp-word-mask';
            word.className = 'dkpp-word';
            word.textContent = part;
            mask.append(word);
            fragment.append(mask);
        });

        textNode.replaceWith(fragment);
    });

    return Array.from(element.querySelectorAll('.dkpp-word'));
}

function initializeWordReveals() {
    document.querySelectorAll('[data-animate="word-reveal"]').forEach((heading) => {
        const words = splitWords(heading);

        if (words.length === 0) {
            return;
        }

        gsap.from(words, {
            y: 25,
            opacity: 0,
            duration: 0.72,
            stagger: 0.04,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: heading,
                start: 'top 85%',
                once: true,
            },
        });
    });
}

function initializeCardAnimations() {
    const cards = Array.from(document.querySelectorAll('[data-animate="card"]'));
    const animatedCards = new Set();
    const entrance = (elements) => animate(elements, {
        opacity: [0, 1],
        y: [30, 0],
        scale: [0.97, 1],
    }, {
        duration: 0.6,
        delay: stagger(0.08),
        ease: 'easeOut',
    });

    document.querySelectorAll('[data-animate="card-group"]').forEach((group) => {
        const groupCards = cards.filter((card) => (
            card.closest('[data-animate="card-group"]') === group
        ));

        if (groupCards.length === 0) {
            return;
        }

        groupCards.forEach((card) => animatedCards.add(card));
        let hasAnimated = false;

        inView(group, () => {
            if (hasAnimated) {
                return;
            }

            hasAnimated = true;
            entrance(groupCards);
        });
    });

    cards.filter((card) => !animatedCards.has(card)).forEach((card) => {
        let hasAnimated = false;

        inView(card, () => {
            if (hasAnimated) {
                return;
            }

            hasAnimated = true;
            entrance(card);
        });
    });

    cards.forEach((card) => {
        const icons = Array.from(card.querySelectorAll('[data-card-icon], svg'));
        const animateHover = (hovered) => {
            animate(card, {
                y: hovered ? -6 : 0,
                scale: hovered ? 1.015 : 1,
                boxShadow: hovered
                    ? '0 18px 35px rgba(30, 36, 33, 0.14)'
                    : '0 1px 3px rgba(30, 36, 33, 0.08)',
            }, {
                type: spring,
                stiffness: 300,
                damping: 22,
            });

            icons.forEach((icon) => {
                animate(icon, {
                    rotate: hovered ? 4 : 0,
                    scale: hovered ? 1.08 : 1,
                }, {
                    type: spring,
                    stiffness: 300,
                    damping: 22,
                });
            });
        };

        card.addEventListener('pointerenter', (event) => {
            if (event.pointerType !== 'touch') {
                animateHover(true);
            }
        });
        card.addEventListener('pointerleave', (event) => {
            if (event.pointerType !== 'touch') {
                animateHover(false);
            }
        });
        card.addEventListener('focusin', () => animateHover(true));
        card.addEventListener('focusout', (event) => {
            if (!(event.relatedTarget instanceof Node) || !card.contains(event.relatedTarget)) {
                animateHover(false);
            }
        });
    });
}

function initializeLenis() {
    gsap.registerPlugin(ScrollTrigger);

    const lenis = new Lenis({
        lerp: 0.08,
        smoothWheel: true,
        autoRaf: false,
    });
    const scrollLocks = new Set();

    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);

    window.dkppLenis = lenis;
    window.dkppScrollControl = {
        pause(reason) {
            scrollLocks.add(reason);
            lenis.stop();
        },
        resume(reason) {
            scrollLocks.delete(reason);

            if (scrollLocks.size === 0) {
                lenis.start();
            }
        },
    };

    if (document.querySelector('[data-ticket-dialog][open]')) {
        window.dkppScrollControl.pause('ticket-dialog');
    }

    document.addEventListener('click', (event) => {
        if (
            event.defaultPrevented
            || event.button !== 0
            || event.metaKey
            || event.ctrlKey
            || event.shiftKey
            || event.altKey
        ) {
            return;
        }

        const link = event.target instanceof Element ? event.target.closest('a[href]') : null;

        if (!link || link.target === '_blank' || link.hasAttribute('download')) {
            return;
        }

        const destination = new URL(link.href, window.location.href);

        if (
            destination.origin !== window.location.origin
            || destination.pathname !== window.location.pathname
            || destination.search !== window.location.search
            || !destination.hash
        ) {
            return;
        }

        let target;

        try {
            target = document.getElementById(decodeURIComponent(destination.hash.slice(1)));
        } catch (error) {
            console.error('Tautan jangkar memiliki fragmen yang tidak valid.', error);
            return;
        }

        if (!target) {
            return;
        }

        event.preventDefault();
        window.history.pushState(null, '', destination.hash);
        lenis.scrollTo(target, { offset: -((document.getElementById('dkpp-site-header')?.offsetHeight ?? 0) + 12) });
    });

    window.addEventListener('popstate', () => {
        if (!window.location.hash) {
            return;
        }

        let target;

        try {
            target = document.getElementById(decodeURIComponent(window.location.hash.slice(1)));
        } catch (error) {
            console.error('Fragmen riwayat halaman tidak valid.', error);
            return;
        }

        if (target) {
            lenis.scrollTo(target, { offset: -((document.getElementById('dkpp-site-header')?.offsetHeight ?? 0) + 12) });
        }
    });
}

export function initializeAnimations() {
    if (reducedMotion.matches) {
        return;
    }

    initializeLenis();
    initializeWordReveals();
    initializeCardAnimations();
}
