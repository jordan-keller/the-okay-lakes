// main.js
import Alpine from 'alpinejs';
import Fuse from 'fuse.js';
import './bg-music.js';

window.Fuse = Fuse;
window.Alpine = Alpine;

// Start Alpine
Alpine.start();

// Progress bar code
const progressBar = document.getElementById('progress-bar');

if (progressBar) {
  progressBar.style.position = 'fixed';
  progressBar.style.bottom = '0';
  progressBar.style.left = '0';
  progressBar.style.height = '2px';
  progressBar.style.zIndex = '9999';
  progressBar.style.pointerEvents = 'none';
  progressBar.style.mixBlendMode = 'screen';

  window.addEventListener('scroll', () => {
    const windowHeight = window.innerHeight;
    const documentHeight = document.documentElement.scrollHeight;
    const scrollTop = window.scrollY;

    const scrollableHeight = documentHeight - windowHeight;
    const scrollPercent = (scrollTop / scrollableHeight) * 100;

    let opacity = 0.8;
    let featherWidth = 10;

    if (scrollPercent >= 90) {
      const finalPercent = (scrollPercent - 90) / 10;
      featherWidth = 10 * (1 - finalPercent);
      opacity = 0.8 + 0.2 * finalPercent;
    }

    const featherStart = Math.max(0, 100 - featherWidth);
    const featherMid = (100 + featherStart) / 2;

    progressBar.style.background = `linear-gradient(to right, 
      rgba(255, 255, 255, ${opacity}) 0%, 
      rgba(255, 255, 255, ${opacity}) ${featherStart}%, 
      rgba(255, 255, 255, ${opacity * 0.5}) ${featherMid}%, 
      rgba(255, 255, 255, 0) 100%)`;
    progressBar.style.width = scrollPercent + '%';
  });
}

{
  (function () {
    const img = document.querySelector('[data-parallax]');
    if (!img) return;

    let cx = window.innerWidth / 2;
    let cy = window.innerHeight / 2;
    let current = { x: 0, y: 0 };
    let target = { x: 0, y: 0 };
    let raf;

    window.addEventListener('resize', () => {
      cx = window.innerWidth / 2;
      cy = window.innerHeight / 2;
    });

    window.addEventListener('mousemove', (e) => {
      // Normalize -1 to +1 from center
      const nx = (e.clientX - cx) / cx;
      const ny = (e.clientY - cy) / cy;

      // Repel: image moves opposite to mouse, max ±5px
      target.x = nx * -5;
      target.y = ny * -5;
    });

    function lerp(a, b, t) {
      return a + (b - a) * t;
    }

    function tick() {
      current.x = lerp(current.x, target.x, 0.06);
      current.y = lerp(current.y, target.y, 0.06);
      img.style.transform = `translate(${current.x.toFixed(2)}px, ${current.y.toFixed(2)}px)`;
      raf = requestAnimationFrame(tick);
    }

    tick();
  })();
}
