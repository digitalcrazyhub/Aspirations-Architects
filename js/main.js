/**
 * ==============================================================================
 * ARTECH DESIGN WEBSITE (Aspirations Architects Engineers)
 * MAIN APPLICATION & HOMEPAGE ORCHESTRATION (js/main.js)
 * Manages dynamic year, smooth scrolling, and homepage initialization.
 * ==============================================================================
 */

(function () {
  'use strict';

  /**
   * Sets dynamic copyright year in footer.
   */
  function initDynamicYear() {
    const yearEl = document.getElementById('current-year');
    if (yearEl) {
      yearEl.textContent = String(new Date().getFullYear());
    }
  }

  let heroVideoInitialized = false;

  /**
   * Initializes hero background video playback with reduced-motion respect
   * and safe autoplay-rejection handling.
   */
  function initHeroVideo() {
    if (heroVideoInitialized) return;
    const video = document.querySelector('.hero-background-video');
    if (!video) return;
    heroVideoInitialized = true;

    const prefersReducedMotion =
      window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (prefersReducedMotion) {
      video.pause();
      return;
    }

    video.muted = true;
    video.playsInline = true;

    const attemptPlay = () => {
      if (!video.paused) return;
      const playPromise = video.play();
      if (playPromise && typeof playPromise.catch === 'function') {
        playPromise.catch(() => {
          // Autoplay blocked by browser policy; keep static fallback without console noise
        });
      }
    };

    if (video.readyState >= 2) {
      attemptPlay();
    } else {
      video.addEventListener('canplay', attemptPlay, { once: true });
    }
  }

  // Lifecycle Initialization
  function init() {
    initDynamicYear();
    initHeroVideo();
  }

  document.addEventListener('componentsLoaded', initDynamicYear);

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
