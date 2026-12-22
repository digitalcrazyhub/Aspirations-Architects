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

  // Lifecycle Initialization
  function init() {
    initDynamicYear();
  }

  document.addEventListener('componentsLoaded', initDynamicYear);

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
