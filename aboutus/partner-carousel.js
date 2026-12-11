(() => {
  'use strict';

  const carousel = document.querySelector('.collaborations[data-partner-carousel]');
  if (!carousel) return;

  const viewport = carousel.querySelector('.partner-viewport');
  const track = carousel.querySelector('.partner-track');
  const original = track.querySelector('.partner-group');
  const toggle = carousel.querySelector('.partner-toggle');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const pixelsPerSecond = 30;
  let distance = 0;

  function updateLoop() {
    if (reducedMotion.matches) {
      carousel.classList.remove('is-looping');
      toggle.hidden = true;
      return;
    }

    // The original group's trailing padding supplies the gap at each seam.
    const width = original.getBoundingClientRect().width;
    if (width <= 0 || viewport.clientWidth <= 0) return;
    const groupCount = Math.ceil(viewport.clientWidth / width) + 1;
    while (track.children.length < groupCount) {
      const copy = original.cloneNode(true);
      copy.setAttribute('aria-hidden', 'true');
      copy.querySelectorAll('a').forEach(link => { link.tabIndex = -1; });
      copy.querySelectorAll('img').forEach(image => {
        image.alt = '';
        image.loading = 'eager';
      });
      track.append(copy);
    }
    while (track.children.length > groupCount) track.lastElementChild.remove();

    if (!carousel.classList.contains('is-looping') && !carousel.classList.contains('is-keyboard')) {
      viewport.scrollLeft = 0;
    }
    if (width !== distance) {
      const animation = track.getAnimations?.()[0];
      const duration = width / pixelsPerSecond;
      const previousDuration = distance / pixelsPerSecond * 1000;
      track.style.setProperty('--partner-duration', `${duration}s`);
      track.style.setProperty('--partner-distance', `${width}px`);
      if (animation && distance > 0) {
        const phase = ((animation.currentTime ?? 0) % previousDuration) / previousDuration;
        animation.currentTime = phase * duration * 1000;
      }
      distance = width;
    }
    carousel.classList.add('is-looping');
    toggle.hidden = false;
  }

  toggle.addEventListener('click', () => {
    const paused = carousel.classList.toggle('is-paused');
    toggle.textContent = paused ? toggle.dataset.resumeLabel : toggle.dataset.pauseLabel;
  });

  viewport.addEventListener('focusin', event => {
    if (!event.target.matches(':focus-visible')) return;
    carousel.classList.add('is-keyboard');
    if (event.target !== viewport) event.target.scrollIntoView({ block: 'nearest', inline: 'nearest' });
  });
  viewport.addEventListener('focusout', event => {
    if (viewport.contains(event.relatedTarget) || !carousel.classList.contains('is-keyboard')) return;
    if (!reducedMotion.matches) viewport.scrollLeft = 0;
    carousel.classList.remove('is-keyboard');
  });

  reducedMotion.addEventListener('change', updateLoop);
  if ('ResizeObserver' in window) {
    const observer = new ResizeObserver(updateLoop);
    observer.observe(viewport);
    observer.observe(original);
  } else {
    window.addEventListener('resize', updateLoop);
  }
  updateLoop();
})();
