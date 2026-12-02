// Motion (vanilla). Hormati prefers-reduced-motion; elemen tetap terlihat bila CDN gagal.
import { animate, inView } from 'https://cdn.jsdelivr.net/npm/motion@11/dist/motion.mjs';

const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (!reduce) {
  // hero entrance
  const hero = document.querySelector('.hero');
  if (hero) animate(hero, { opacity: [0, 1], y: [18, 0] }, { duration: 0.6, ease: [0.22, 0.61, 0.36, 1] });

  // scroll reveal
  document.querySelectorAll('[data-animate]').forEach((el) => {
    inView(el, () => {
      animate(el, { opacity: [0, 1], y: [20, 0] }, { duration: 0.5, ease: 'easeOut' });
    }, { margin: '0px 0px -10% 0px' });
  });
}
