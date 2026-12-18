document.documentElement.classList.add('has-js');
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
let motionEnabled = !reducedMotion;
const gift = document.querySelector('#gift');
const openGiftButton = document.querySelector('#open-gift');
const backgroundMusic = document.querySelector('#background-music');
const musicToggle = document.querySelector('#music-toggle');

function celebrate() {
    if (!motionEnabled) return;
    const container = document.querySelector('#confetti');
    const colors = ['#b83b69', '#f7c5d5', '#d4af77', '#ec8eaf', '#fffcf7'];
    for (let index = 0; index < 140; index++) {
        const piece = document.createElement('span');
        piece.className = 'confetti-piece';
        if (index % 4 === 0) { piece.classList.add('confetti-heart'); piece.textContent = '♥'; }
        piece.style.cssText = `left:${Math.random() * 100}%;background:${colors[index % colors.length]};--drift:${Math.random() * 250 - 125}px;--spin:${Math.random() * 1000}deg;animation-delay:${Math.random() * .5}s;border-radius:${index % 3 === 0 ? '50%' : '0'}`;
        container.append(piece);
        piece.addEventListener('animationend', () => piece.remove(), { once: true });
    }
}
function showGift() {
    if (!gift) { window.scrollTo({ top: 0, behavior: reducedMotion ? 'instant' : 'smooth' }); return; }
    gift.classList.remove('leaving');
    document.body.classList.remove('experience-ready');
    gift.querySelector('.envelope').classList.remove('is-open');
    openGiftButton.disabled = false;
    gift.showModal();
    document.body.style.overflow = 'hidden';
}
async function unwrapGift() {
    gift.querySelector('.envelope').classList.add('is-open');
    openGiftButton.disabled = true;
    gift.classList.add('unwrapping');
    if (motionEnabled) await new Promise(resolve => setTimeout(resolve, 950));
    gift.classList.add('leaving');
    if (motionEnabled) await new Promise(resolve => setTimeout(resolve, 700));
    gift.close();
    gift.classList.remove('unwrapping');
    document.body.classList.add('experience-ready');
    celebrate();
    document.body.style.overflow = '';
    document.querySelector('h1').setAttribute('tabindex', '-1');
    document.querySelector('h1').focus({ preventScroll: true });
}
if (gift) {
    showGift();
    openGiftButton.addEventListener('click', unwrapGift);
    gift.addEventListener('close', () => { document.body.style.overflow = ''; document.body.classList.add('experience-ready'); });
}
else document.body.classList.add('experience-ready');
document.querySelector('#replay')?.addEventListener('click', () => {
    resetCake();
    const letter = document.querySelector('#personal-letter');
    if (letter) {
        letter.hidden = true;
        document.querySelector('#read-letter').setAttribute('aria-expanded', 'false');
        document.querySelector('#read-letter').textContent = 'Read my letter ♡';
        document.querySelector('.letter-envelope').classList.remove('is-open');
    }
    window.scrollTo({ top: 0, behavior: 'instant' });
    showGift();
});
const revealObserver = new IntersectionObserver(entries => {
    for (const entry of entries) {
        if (entry.isIntersecting) { entry.target.classList.add('visible'); revealObserver.unobserve(entry.target); }
    }
}, { threshold: .04 });
document.querySelectorAll('.reveal').forEach(section => revealObserver.observe(section));
document.querySelector('#read-letter')?.addEventListener('click', event => {
    const letter = document.querySelector('#personal-letter');
    const opening = letter.hidden;
    letter.hidden = !opening;
    event.currentTarget.setAttribute('aria-expanded', String(opening));
    event.currentTarget.textContent = opening ? 'Fold my letter ♡' : 'Read my letter ♡';
    document.querySelector('.letter-envelope').classList.toggle('is-open', opening);
    if (opening) {
        letter.classList.add('opening');
        letter.focus({ preventScroll: true });
        letter.scrollIntoView({ behavior: reducedMotion ? 'instant' : 'smooth', block: 'start' });
    }
});
function resetCake() {
    document.querySelector('.cake')?.classList.remove('blown');
    document.querySelector('.cake')?.setAttribute('aria-label', 'A pink birthday cake with three glowing candles');
    const message = document.querySelector('#wish-message');
    if (message) message.textContent = '';
    const button = document.querySelector('#blow-candles');
    if (button) button.textContent = 'Blow out the candles ♡';
}
document.querySelector('#blow-candles')?.addEventListener('click', event => {
    const cake = document.querySelector('.cake');
    if (cake.classList.contains('blown')) { resetCake(); return; }
    cake.classList.add('blown');
    cake.setAttribute('aria-label', 'A pink birthday cake with its candles blown out');
    document.querySelector('#wish-message').textContent = document.querySelector('#wish-text').content.textContent;
    event.currentTarget.textContent = 'Make another wish ↺';
    celebrate();
});
const photoButtons = [...document.querySelectorAll('[data-photo]')];
const lightbox = document.querySelector('#lightbox');
let currentPhoto = 0;
let photoTrigger;
function displayPhoto(index) {
    currentPhoto = (index + photoButtons.length) % photoButtons.length;
    const photo = photoButtons[currentPhoto];
    const image = lightbox.querySelector('img');
    image.src = photo.dataset.photo;
    image.alt = photo.dataset.caption;
    image.style.setProperty('--photo-rotation', `${photo.dataset.rotate}deg`);
    lightbox.querySelector('.lightbox-image').classList.toggle('sideways', Number(photo.dataset.rotate) !== 0);
    lightbox.querySelector('figcaption').textContent = photo.dataset.caption;
    lightbox.querySelector('figure').classList.remove('photo-changing');
    requestAnimationFrame(() => lightbox.querySelector('figure').classList.add('photo-changing'));
}
photoButtons.forEach((button, index) => button.addEventListener('click', () => {
    photoTrigger = button;
    displayPhoto(index);
    lightbox.showModal();
    document.body.style.overflow = 'hidden';
}));
document.querySelector('#close-lightbox').addEventListener('click', () => lightbox.close());
document.querySelector('#previous-photo').addEventListener('click', () => displayPhoto(currentPhoto - 1));
document.querySelector('#next-photo').addEventListener('click', () => displayPhoto(currentPhoto + 1));
lightbox.addEventListener('keydown', event => {
    if (event.key === 'ArrowRight') { event.preventDefault(); displayPhoto(currentPhoto + 1); }
    if (event.key === 'ArrowLeft') { event.preventDefault(); displayPhoto(currentPhoto - 1); }
});
lightbox.addEventListener('click', event => { if (event.target === lightbox) lightbox.close(); });
lightbox.addEventListener('close', () => { document.body.style.overflow = ''; photoTrigger?.focus({ preventScroll: true }); });
const videos = [...document.querySelectorAll('video')];
videos.forEach(video => video.addEventListener('play', () => {
    videos.forEach(other => { if (other !== video) other.pause(); });
    backgroundMusic?.pause();
}));
function updateMusicControl() {
    if (!backgroundMusic) return;
    musicToggle.textContent = backgroundMusic.paused ? '♫ Play music' : '♫ Pause music';
    musicToggle.setAttribute('aria-pressed', String(!backgroundMusic.paused));
}
musicToggle?.addEventListener('click', async () => {
    if (backgroundMusic.paused) {
        videos.forEach(video => video.pause());
        try { await backgroundMusic.play(); } catch { musicToggle.textContent = 'Music unavailable'; }
    } else backgroundMusic.pause();
});
backgroundMusic?.addEventListener('play', updateMusicControl);
backgroundMusic?.addEventListener('pause', updateMusicControl);

const motionToggle = document.querySelector('#motion-toggle');
function updateMotion() {
    document.body.classList.toggle('motion-off', !motionEnabled);
    motionToggle.setAttribute('aria-pressed', String(motionEnabled));
    motionToggle.setAttribute('aria-label', motionEnabled ? 'Pause decorative animations' : 'Enable decorative animations');
    motionToggle.textContent = motionEnabled ? '✧ Motion on' : '✧ Motion paused';
}
updateMotion();
motionToggle.addEventListener('click', () => { motionEnabled = !motionEnabled; updateMotion(); });
window.matchMedia('(prefers-reduced-motion: reduce)').addEventListener('change', event => {
    motionEnabled = !event.matches;
    updateMotion();
});

function fillAtmosphere(container, count) {
    if (!container) return;
    for (let index = 0; index < count; index++) {
        const particle = document.createElement('span');
        particle.className = `floating-decoration ${index % 3 === 0 ? 'floating-heart' : 'floating-sparkle'}`;
        particle.textContent = ['♡', '✧', '✦', '♥', '·'][index % 5];
        particle.style.cssText = `--left:${Math.random() * 100}%;--size:${12 + Math.random() * 20}px;--duration:${12 + Math.random() * 16}s;--delay:${-Math.random() * 30}s;--sway:${Math.random() * 110 - 55}px;--turn:${Math.random() * 100 - 50}deg`;
        container.append(particle);
    }
}
fillAtmosphere(document.querySelector('.birthday-atmosphere'), innerWidth < 700 ? 19 : 34);
fillAtmosphere(document.querySelector('.gift-sparkles'), 24);

const entranceObserver = new IntersectionObserver(entries => {
    for (const entry of entries) {
        if (entry.isIntersecting) {
            entry.target.classList.add('arrived');
            entranceObserver.unobserve(entry.target);
        }
    }
}, { threshold: .12 });
document.querySelectorAll('.chapter, .scrapbook .photo-card, .editorial-entry, .video-card, .together-strip .photo-card, .section-heading, .closing > div').forEach((element, index) => {
    element.classList.add('motion-item');
    element.style.setProperty('--entrance-delay', `${index % 3 * 110}ms`);
    entranceObserver.observe(element);
});
const photoObserver = new IntersectionObserver(entries => {
    for (const entry of entries) entry.target.classList.toggle('is-in-view', entry.isIntersecting);
});
document.querySelectorAll('.photo-card').forEach((card, index) => {
    card.style.setProperty('--float-delay', `${index * -.8}s`);
    photoObserver.observe(card);
});

const ribbon = document.querySelector('.ribbon-strip');
if (ribbon) {
    const track = document.createElement('div');
    track.className = 'ribbon-track';
    const group = document.createElement('div');
    group.className = 'ribbon-group';
    while (ribbon.firstChild) group.append(ribbon.firstChild);
    track.append(group, group.cloneNode(true));
    ribbon.append(track);
}

let scrollFrame;
function updateScroll() {
    scrollFrame = null;
    const maximum = document.documentElement.scrollHeight - innerHeight;
    document.querySelector('.reading-progress').style.scale = `${maximum > 0 ? scrollY / maximum : 0} 1`;
    if (motionEnabled) {
        const collage = document.querySelector('.hero-collage');
        if (collage && scrollY < innerHeight * 1.5) collage.style.setProperty('--parallax', `${Math.min(scrollY * .07, 48)}px`);
    }
}
window.addEventListener('scroll', () => { if (!scrollFrame) scrollFrame = requestAnimationFrame(updateScroll); }, { passive: true });
updateScroll();

function sparkleBurst(x, y) {
    if (!motionEnabled) return;
    const container = document.querySelector('#confetti');
    for (let index = 0; index < 9; index++) {
        const sparkle = document.createElement('span');
        sparkle.className = 'tap-spark';
        sparkle.textContent = index % 2 ? '✦' : '♡';
        const angle = index / 9 * Math.PI * 2;
        const distance = 35 + Math.random() * 65;
        sparkle.style.cssText = `left:${x}px;top:${y}px;--burst-x:${Math.cos(angle) * distance}px;--burst-y:${Math.sin(angle) * distance}px;--burst-turn:${Math.random() * 90 - 45}deg`;
        container.append(sparkle);
        sparkle.addEventListener('animationend', () => sparkle.remove(), { once: true });
    }
}
document.addEventListener('click', event => {
    if (event.target.closest('.button, .photo-button, .text-button') && event.clientX && event.clientY) sparkleBurst(event.clientX, event.clientY);
});
if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
    document.querySelectorAll('.photo-button').forEach(button => {
        button.addEventListener('pointermove', event => {
            if (!motionEnabled) return;
            const bounds = button.getBoundingClientRect();
            button.style.setProperty('--tilt-y', `${(event.clientX - bounds.left - bounds.width / 2) / bounds.width * 14}deg`);
            button.style.setProperty('--tilt-x', `${-(event.clientY - bounds.top - bounds.height / 2) / bounds.height * 12}deg`);
        });
        button.addEventListener('pointerleave', () => {
            button.style.setProperty('--tilt-x', '0deg');
            button.style.setProperty('--tilt-y', '0deg');
        });
    });
    let lastSparkle = 0;
    document.addEventListener('pointermove', event => {
        if (!motionEnabled || performance.now() - lastSparkle < 110 || gift?.open || lightbox.open) return;
        lastSparkle = performance.now();
        const sparkle = document.createElement('span');
        sparkle.className = 'cursor-spark';
        sparkle.textContent = '✧';
        sparkle.style.cssText = `left:${event.clientX}px;top:${event.clientY}px`;
        document.querySelector('#confetti').append(sparkle);
        sparkle.addEventListener('animationend', () => sparkle.remove(), { once: true });
    }, { passive: true });
}
document.addEventListener('visibilitychange', () => document.body.classList.toggle('tab-resting', document.hidden));
