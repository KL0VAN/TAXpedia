(() => {
  'use strict';

  // Approved cumulative figures; no analytics requests or live data.
  const counters = Array.from(document.querySelectorAll('[data-counter-target]'));
  if (!counters.length) return;

  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
  if (motion.matches || !window.IntersectionObserver || !window.requestAnimationFrame) return;

  const duration = 3000;
  const visibilityThreshold = 0.15;
  const locale = document.documentElement.lang === 'en' ? 'en-US' : 'it-IT';
  const formatter = new Intl.NumberFormat(locale, { useGrouping: 'always' });
  const states = counters.map(element => {
    const value = element.querySelector('.impact-counter-value');
    const finalText = value.textContent;
    return {
      card: element.closest('.impact-card'),
      value,
      target: Number(element.dataset.counterTarget),
      finalText,
      suffix: finalText.endsWith('+') ? '+' : '',
      started: false,
      visible: false,
      startTime: null,
      complete: false
    };
  });
  let frame = null;
  let observer;

  const finish = () => {
    if (frame !== null) window.cancelAnimationFrame(frame);
    frame = null;
    if (observer) observer.disconnect();
    states.forEach(state => {
      state.value.textContent = state.finalText;
      state.complete = true;
    });
  };

  const update = timestamp => {
    frame = null;
    try {
      states.forEach(state => {
        if (!state.started || state.complete) return;
        if (state.startTime === null) state.startTime = timestamp;
        const progress = Math.min((timestamp - state.startTime) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        const text = progress === 1 ? state.finalText : formatter.format(Math.floor(state.target * eased)) + state.suffix;
        if (state.value.textContent !== text) state.value.textContent = text;
        state.complete = progress === 1;
      });
      if (states.some(state => state.started && !state.complete)) {
        frame = window.requestAnimationFrame(update);
      }
    } catch (error) {
      // Restore the server-rendered final numbers if animation cannot continue.
      finish();
    }
  };

  const startVisible = () => {
    if (document.hidden || motion.matches) return;
    states.forEach(state => {
      if (!state.visible || state.started || state.complete) return;
      state.started = true;
      state.value.textContent = '0' + state.suffix;
      observer.unobserve(state.card);
    });
    if (frame === null && states.some(state => state.started && !state.complete)) {
      frame = window.requestAnimationFrame(update);
    }
  };

  try {
    observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        const state = states.find(candidate => candidate.card === entry.target);
        if (state) state.visible = entry.intersectionRatio >= visibilityThreshold;
      });
      startVisible();
    }, { threshold: visibilityThreshold });

    states.forEach(state => observer.observe(state.card));
    document.addEventListener('visibilitychange', startVisible);
    motion.addEventListener('change', event => {
      if (event.matches) finish();
    });
  } catch (error) {
    finish();
  }
})();
