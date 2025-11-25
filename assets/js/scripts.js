/* scripts.js
   - Mobile nav toggle
   - Intersection reveal
   - Counters
   - Progress animation
   - Simple particle animation using canvas
*/

document.addEventListener('DOMContentLoaded', () => {
  // years
  document.getElementById('year')?.appendChild(document.createTextNode(new Date().getFullYear()));
  document.getElementById('year2')?.appendChild(document.createTextNode(new Date().getFullYear()));
  document.getElementById('year3')?.appendChild(document.createTextNode(new Date().getFullYear()));

  // NAV toggle (mobile)
  const toggles = document.querySelectorAll('.nav-toggle');
  toggles.forEach(btn => {
    btn.addEventListener('click', () => {
      const nav = document.querySelector('.nav');
      if (!nav) return;
      if (nav.style.display === 'flex') {
        nav.style.display = '';
      } else {
        nav.style.display = 'flex';
        nav.style.flexDirection = 'column';
        nav.style.position = 'absolute';
        nav.style.right = '28px';
        nav.style.top = '64px';
        nav.style.background = 'rgba(11,17,32,0.85)';
        nav.style.padding = '12px';
        nav.style.borderRadius = '10px';
      }
    });
  });

  // Intersection Observer for reveal
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('visible');
      }
    });
  }, { threshold: 0.15 });

  document.querySelectorAll('.animate-up').forEach((el) => {
    observer.observe(el);
    // optional delay if data-delay present
    const delay = parseInt(el.dataset.delay || 0, 10);
    if (delay) el.style.transitionDelay = (delay/1000)+'s';
  });

  // Counters
  const counters = document.querySelectorAll('.counter');
  counters.forEach(c => {
    const target = parseInt(c.dataset.target || c.textContent || 0, 10);
    let current = 0;
    const step = Math.max(1, Math.round(target / 80));
    const run = () => {
      current += step;
      if (current >= target) {
        c.textContent = target + (c.textContent.includes('%') ? '%' : '');
      } else {
        c.textContent = current;
        requestAnimationFrame(run);
      }
    };
    // animate when visible
    const inObs = new IntersectionObserver((entries) => {
      entries.forEach(en => {
        if (en.isIntersecting) {
          run();
          inObs.disconnect();
        }
      });
    }, { threshold: 0.5 });
    inObs.observe(c);
  });

  // Progress bars (animate when in view)
  document.querySelectorAll('.progress-bar').forEach(pb => {
    const width = pb.style.width || '0%';
    pb.style.width = '0%';
    const pObs = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          pb.style.width = width;
          pObs.disconnect();
        }
      });
    }, { threshold: 0.4 });
    pObs.observe(pb);
  });

  // Simple particle background (canvas)
  initParticles();

  // small accessible focus outlines
  document.body.addEventListener('keyup', (e) => {
    if (e.key === 'Tab') document.body.classList.add('show-focus');
  });

}); // DOMContentLoaded

/* Particle background - lightweight canvas */
function initParticles() {
  const container = document.getElementById('particles');
  if (!container) return;
  const canvas = document.createElement('canvas');
  canvas.style.width = '100%';
  canvas.style.height = '100%';
  canvas.width = innerWidth;
  canvas.height = innerHeight;
  canvas.style.position = 'fixed';
  canvas.style.left = 0;
  canvas.style.top = 0;
  canvas.style.zIndex = 0;
  container.appendChild(canvas);
  const ctx = canvas.getContext('2d');
  let particles = [];
  const count = Math.max(24, Math.round((canvas.width * canvas.height) / 120000)); // adaptive count

  function rand(min, max){ return Math.random()*(max-min)+min; }

  for (let i=0;i<count;i++){
    particles.push({
      x: rand(0, canvas.width),
      y: rand(0, canvas.height),
      r: rand(0.6, 2.4),
      vx: rand(-0.2, 0.2),
      vy: rand(-0.1, 0.2),
      alpha: rand(0.06, 0.18),
      hue: rand(200, 260)
    });
  }

  function resize(){
    canvas.width = innerWidth;
    canvas.height = innerHeight;
  }
  window.addEventListener('resize', resize);

  function draw(){
    ctx.clearRect(0,0,canvas.width, canvas.height);
    particles.forEach(p => {
      p.x += p.vx;
      p.y += p.vy;
      if (p.x < -10) p.x = canvas.width + 10;
      if (p.x > canvas.width + 10) p.x = -10;
      if (p.y < -10) p.y = canvas.height + 10;
      if (p.y > canvas.height + 10) p.y = -10;
      ctx.beginPath();
      ctx.fillStyle = `hsla(${p.hue}, 80%, 60%, ${p.alpha})`;
      ctx.arc(p.x, p.y, p.r, 0, Math.PI*2);
      ctx.fill();
    });
    requestAnimationFrame(draw);
  }
  requestAnimationFrame(draw);
}
