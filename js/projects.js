/**
 * Project gallery rendering, filtering, pagination, and lightbox behavior.
 */
(function () {
  'use strict';

  const pageSize = 12;
  const categories = {
    healthcare: 'Healthcare',
    residential: 'Residential',
    commercial: 'Commercial',
    hospitality: 'Hospitality',
    industrial: 'Industrial',
    institutional: 'Institutional'
  };
  let initialized = false;

  function initProjects() {
    if (initialized) return;

    const galleryGrid = document.getElementById('projects-grid');
    if (!galleryGrid) return;
    initialized = true;

    if (!Array.isArray(projectData)) {
      throw new Error('[ProjectGallery] projectData must load before projects.js.');
    }

    const filterButtons = Array.from(document.querySelectorAll('.project-filter-btn'));
    const paginationContainer = document.getElementById('project-pagination');
    const resultsIndicator = document.getElementById('project-results-indicator');
    const emptyState = document.getElementById('project-empty-state');
    const lightbox = document.getElementById('project-lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxTitle = document.getElementById('lightbox-title');
    const lightboxCategory = document.getElementById('lightbox-category');
    const lightboxDesc = document.getElementById('lightbox-desc');
    const lightboxCloseBtn = document.getElementById('lightbox-close-btn');
    const lightboxPrevBtn = document.getElementById('lightbox-prev-btn');
    const lightboxNextBtn = document.getElementById('lightbox-next-btn');

    const ids = new Set();
    projectData.forEach((project) => {
      if (!project || !Number.isInteger(project.id) || ids.has(project.id)) {
        throw new Error('[ProjectGallery] Project IDs must be unique integers.');
      }
      if (
        typeof project.title !== 'string' ||
        typeof project.type !== 'string' ||
        typeof project.alt !== 'string' ||
        typeof project.image !== 'string' ||
        !Object.prototype.hasOwnProperty.call(categories, project.category)
      ) {
        throw new Error(`[ProjectGallery] Project ${project.id} has invalid gallery data.`);
      }
      ids.add(project.id);
    });

    let selectedFilter = 'all';
    let currentPage = 1;
    let filteredProjects = projectData.slice();
    let currentPageProjects = [];
    let currentLightboxIndex = 0;
    let lastActiveElement = null;

    function getPageNumbers(totalPages, activePage) {
      if (totalPages <= 7) {
        return Array.from({ length: totalPages }, (_, index) => index + 1);
      }

      const pages = [1];
      if (activePage > 4) pages.push('ellipsis-start');
      const start = Math.max(2, activePage - 1);
      const end = Math.min(totalPages - 1, activePage + 1);

      for (let page = start; page <= end; page += 1) pages.push(page);
      if (activePage < totalPages - 3) pages.push('ellipsis-end');
      pages.push(totalPages);
      return pages;
    }

    function createPageButton(label, page, isActive, isDisabled, ariaLabel) {
      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'project-page-btn';
      button.textContent = label;
      button.setAttribute('aria-label', ariaLabel);
      button.disabled = isDisabled;

      if (isActive) {
        button.classList.add('active');
        button.setAttribute('aria-current', 'page');
      }

      if (!isDisabled) {
        button.addEventListener('click', () => goToPage(page));
      }
      return button;
    }

    function renderPagination(totalPages) {
      if (!paginationContainer) return;
      paginationContainer.replaceChildren();
      paginationContainer.hidden = totalPages === 0;
      if (!totalPages) return;

      paginationContainer.appendChild(
        createPageButton(
          'Previous',
          currentPage - 1,
          false,
          currentPage === 1,
          'Go to previous project page'
        )
      );

      getPageNumbers(totalPages, currentPage).forEach((page) => {
        if (typeof page === 'string') {
          const ellipsis = document.createElement('span');
          ellipsis.className = 'project-page-ellipsis';
          ellipsis.setAttribute('aria-hidden', 'true');
          ellipsis.textContent = '…';
          paginationContainer.appendChild(ellipsis);
          return;
        }

        paginationContainer.appendChild(
          createPageButton(
            String(page),
            page,
            page === currentPage,
            false,
            `Go to project page ${page}`
          )
        );
      });

      paginationContainer.appendChild(
        createPageButton(
          'Next',
          currentPage + 1,
          false,
          currentPage === totalPages,
          'Go to next project page'
        )
      );
    }

    function addTiltEffect(card) {
      const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      const coarsePointer = window.matchMedia('(pointer: coarse)').matches;
      if (reducedMotion || coarsePointer) return;

      const glare = card.querySelector('.project-card-glare');
      const maxTilt = 11;

      card.addEventListener('pointerenter', () => {
        card.style.transition = 'transform 0.12s ease-out, box-shadow 0.3s ease, border-color 0.3s ease';
        if (glare) glare.style.opacity = '1';
      });

      card.addEventListener('pointermove', (event) => {
        if (event.pointerType !== 'mouse') return;

        const rect = card.getBoundingClientRect();
        const x = event.clientX - rect.left;
        const y = event.clientY - rect.top;
        const normX = (x / rect.width) * 2 - 1;
        const normY = (y / rect.height) * 2 - 1;
        const rotateX = (-normY * maxTilt).toFixed(2);
        const rotateY = (normX * maxTilt).toFixed(2);

        card.style.transform =
          `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.025, 1.025, 1.025)`;

        if (glare) {
          const percentX = Math.round((x / rect.width) * 100);
          const percentY = Math.round((y / rect.height) * 100);
          glare.style.background =
            `radial-gradient(circle at ${percentX}% ${percentY}%, rgba(255, 255, 255, 0.32) 0%, rgba(255, 255, 255, 0) 70%)`;
        }
      });

      card.addEventListener('pointerleave', () => {
        card.style.transition =
          'transform 0.6s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.5s ease, border-color 0.3s ease';
        card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)';
        if (glare) glare.style.opacity = '0';
      });
    }

    function createProjectCard(project, index) {
      const card = document.createElement('article');
      card.className = 'project-card card-lift reveal-up stagger-item';
      if (
        document.documentElement.classList.contains('animations-ready') ||
        document.documentElement.classList.contains('js-reveal-active')
      ) {
        card.classList.add('is-revealed');
      }
      card.setAttribute('data-project-id', String(project.id));
      card.setAttribute('data-category', project.category);
      card.setAttribute('data-type', project.type);
      card.setAttribute('tabindex', '0');
      card.setAttribute('role', 'button');
      card.setAttribute('aria-label', `View project: ${project.title}`);

      const media = document.createElement('div');
      media.className = 'project-card-media';

      const image = document.createElement('img');
      image.className = 'project-card-img';
      image.setAttribute('src', project.image);
      image.setAttribute('alt', project.alt);
      image.setAttribute('loading', index < 3 ? 'eager' : 'lazy');
      media.appendChild(image);

      const body = document.createElement('div');
      body.className = 'project-card-body';

      const title = document.createElement('h3');
      title.className = 'project-card-title';
      title.textContent = project.title;
      body.appendChild(title);

      const description = document.createElement('p');
      description.className = 'project-card-desc';
      description.textContent = `${project.type} image`;
      body.appendChild(description);

      const glare = document.createElement('div');
      glare.className = 'project-card-glare';
      glare.setAttribute('aria-hidden', 'true');

      card.append(media, body, glare);
      addTiltEffect(card);
      return card;
    }

    function renderGallery() {
      const totalItems = filteredProjects.length;
      const totalPages = Math.ceil(totalItems / pageSize);
      const startIndex = (currentPage - 1) * pageSize;
      currentPageProjects = filteredProjects.slice(startIndex, startIndex + pageSize);

      const fragment = document.createDocumentFragment();
      currentPageProjects.forEach((project, index) => {
        fragment.appendChild(createProjectCard(project, index));
      });
      galleryGrid.replaceChildren(fragment);
      galleryGrid.style.opacity = '1';
      galleryGrid.setAttribute('aria-busy', 'false');

      if (resultsIndicator) {
        resultsIndicator.textContent = totalItems
          ? `Showing ${startIndex + 1}–${Math.min(startIndex + pageSize, totalItems)} of ${totalItems} projects`
          : 'Showing 0 projects';
      }
      if (emptyState) emptyState.hidden = totalItems !== 0;
      renderPagination(totalPages);
    }

    function closeLightbox(restoreFocus) {
      if (!lightbox || !lightbox.classList.contains('active')) return;

      lightbox.classList.remove('active');
      lightbox.setAttribute('aria-hidden', 'true');
      document.body.classList.remove('lightbox-open');

      if (restoreFocus !== false && lastActiveElement && lastActiveElement.isConnected) {
        lastActiveElement.focus();
      }
      lastActiveElement = null;
    }

    function updateLightboxContent(index) {
      if (!currentPageProjects.length) return;
      currentLightboxIndex = (index + currentPageProjects.length) % currentPageProjects.length;
      const project = currentPageProjects[currentLightboxIndex];

      if (lightboxImg) {
        lightboxImg.setAttribute('src', project.image);
        lightboxImg.setAttribute('alt', project.alt);
      }
      if (lightboxTitle) lightboxTitle.textContent = project.title;
      if (lightboxCategory) lightboxCategory.textContent = project.type;
      if (lightboxDesc) lightboxDesc.textContent = project.alt;
    }

    function openLightbox(card) {
      if (!lightbox) return;
      const index = currentPageProjects.findIndex(
        (project) => String(project.id) === card.getAttribute('data-project-id')
      );
      if (index < 0) return;

      lastActiveElement = card;
      updateLightboxContent(index);
      lightbox.classList.add('active');
      lightbox.setAttribute('aria-hidden', 'false');
      document.body.classList.add('lightbox-open');
      if (lightboxCloseBtn) lightboxCloseBtn.focus();
    }

    function goToPage(page) {
      const totalPages = Math.ceil(filteredProjects.length / pageSize);
      if (page < 1 || page > totalPages || page === currentPage) return;

      if (lightbox && lightbox.classList.contains('active')) {
        closeLightbox(false);
      }
      currentPage = page;
      galleryGrid.style.opacity = '0.5';
      window.requestAnimationFrame(() => {
        renderGallery();
        const firstCard = galleryGrid.querySelector('.project-card');
        if (firstCard) firstCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
    }

    function applyFilter(filter) {
      selectedFilter = filter;
      currentPage = 1;
      filteredProjects = filter === 'all'
        ? projectData.slice()
        : projectData.filter((project) => project.category === filter);
      renderGallery();
    }

    function updateFilterCounts() {
      filterButtons.forEach((button) => {
        const filter = button.getAttribute('data-filter') || 'all';
        const badge = button.querySelector('.filter-count-badge');
        if (badge) {
          const count = filter === 'all'
            ? projectData.length
            : projectData.filter((project) => project.category === filter).length;
          badge.textContent = String(count);
        }
      });
    }

    updateFilterCounts();

    filterButtons.forEach((button) => {
      button.addEventListener('click', () => {
        const filter = button.getAttribute('data-filter') || 'all';
        if (filter !== 'all' && !Object.prototype.hasOwnProperty.call(categories, filter)) return;

        filterButtons.forEach((filterButton) => {
          const isActive = filterButton === button;
          filterButton.classList.toggle('active', isActive);
          filterButton.setAttribute('aria-selected', String(isActive));
          filterButton.setAttribute('aria-pressed', String(isActive));
        });
        applyFilter(filter);
      });
    });

    galleryGrid.addEventListener('click', (event) => {
      const card = event.target.closest('.project-card');
      if (card && galleryGrid.contains(card)) openLightbox(card);
    });

    galleryGrid.addEventListener('keydown', (event) => {
      const card = event.target.closest('.project-card');
      if (!card || !galleryGrid.contains(card)) return;
      if (event.key === 'Enter' || event.key === ' ') {
        event.preventDefault();
        openLightbox(card);
      }
    });

    if (lightboxCloseBtn) {
      lightboxCloseBtn.addEventListener('click', () => closeLightbox());
    }
    if (lightboxPrevBtn) {
      lightboxPrevBtn.addEventListener('click', () => {
        updateLightboxContent(currentLightboxIndex - 1);
      });
    }
    if (lightboxNextBtn) {
      lightboxNextBtn.addEventListener('click', () => {
        updateLightboxContent(currentLightboxIndex + 1);
      });
    }

    if (lightbox) {
      const backdrop = lightbox.querySelector('.lightbox-backdrop');
      if (backdrop) backdrop.addEventListener('click', () => closeLightbox());

      document.addEventListener('keydown', (event) => {
        if (!lightbox.classList.contains('active')) return;

        if (event.key === 'Escape') {
          event.preventDefault();
          closeLightbox();
        } else if (event.key === 'ArrowLeft') {
          event.preventDefault();
          updateLightboxContent(currentLightboxIndex - 1);
        } else if (event.key === 'ArrowRight') {
          event.preventDefault();
          updateLightboxContent(currentLightboxIndex + 1);
        } else if (event.key === 'Tab') {
          const focusableElements = lightbox.querySelectorAll(
            'button:not([disabled]), [tabindex]:not([tabindex="-1"])'
          );
          if (!focusableElements.length) return;

          const firstElement = focusableElements[0];
          const lastElement = focusableElements[focusableElements.length - 1];
          if (event.shiftKey && document.activeElement === firstElement) {
            event.preventDefault();
            lastElement.focus();
          } else if (!event.shiftKey && document.activeElement === lastElement) {
            event.preventDefault();
            firstElement.focus();
          }
        }
      });
    }

    if (!filterButtons.some((button) => button.getAttribute('data-filter') === selectedFilter)) {
      selectedFilter = 'all';
    }
    renderGallery();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initProjects, { once: true });
  } else {
    initProjects();
  }
})();
