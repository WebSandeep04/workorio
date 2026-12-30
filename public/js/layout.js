document.addEventListener('DOMContentLoaded', function () {
  const toggleBtn = document.getElementById('toggleSidebar');
  const sidebar = document.querySelector('.sidebar');
  const content = document.querySelector('.content');

  const isDesktop = () => window.matchMedia('(min-width: 768px)').matches;

  // Default: sidebar stays OPEN on load. Only toggle via button.

  const syncToggleState = () => {
    if (!toggleBtn || !sidebar) return;
    const isCollapsed = sidebar.classList.contains('collapsed');
    toggleBtn.classList.toggle('collapsed', isCollapsed);
    document.documentElement.classList.toggle('wk-sb-collapsed', isCollapsed);
    try {
      sessionStorage.setItem('wk_sb_collapsed', isCollapsed ? '1' : '0');
    } catch (e) {}
  };

  if (sidebar && content && document.documentElement.classList.contains('wk-sb-collapsed') && isDesktop()) {
    sidebar.classList.add('collapsed');
    content.classList.add('expanded');
  }

  let toggleAnimTimer = null;
  const setSidebarCollapsedWithTransition = (shouldCollapse) => {
    if (!sidebar || !content) return;
    sidebar.classList.add('is-toggling');
    content.classList.add('is-toggling');
    sidebar.classList.toggle('collapsed', shouldCollapse);
    content.classList.toggle('expanded', shouldCollapse);
    syncToggleState();
    clearTimeout(toggleAnimTimer);
    toggleAnimTimer = setTimeout(() => {
      sidebar.classList.remove('is-toggling');
      content.classList.remove('is-toggling');
    }, 210);
  };

  const toggleSidebar = () => {
    if (!sidebar || !content) return;
    if (!isDesktop()) return; // ignore toggle on mobile where sidebar is hidden
    setSidebarCollapsedWithTransition(!sidebar.classList.contains('collapsed'));
  };

  if (toggleBtn && sidebar && content) {
    toggleBtn.addEventListener('click', toggleSidebar);
  }

  // Collapsed-rail UX: clicking a collapsed hub/section icon expands the sidebar and opens that group
  if (sidebar && content) {
    sidebar.addEventListener('click', function (e) {
      if (!sidebar.classList.contains('collapsed') || !isDesktop()) return;

      const trigger = e.target.closest('[data-bs-toggle="collapse"]');
      if (!trigger || !sidebar.contains(trigger)) return;

      e.preventDefault();
      e.stopPropagation();

      setSidebarCollapsedWithTransition(false);

      const targetSel = trigger.getAttribute('data-bs-target') || trigger.getAttribute('href');
      const target = targetSel ? document.querySelector(targetSel) : null;

      setTimeout(function () {
        if (target && window.bootstrap && window.bootstrap.Collapse) {
          window.bootstrap.Collapse.getOrCreateInstance(target, { toggle: false }).show();
          trigger.classList.remove('collapsed');
          trigger.setAttribute('aria-expanded', 'true');
        }
      }, 220);
    }, true);
  }


  // Adjust classes on resize to keep mobile view clean
  window.addEventListener('resize', function () {
    if (!sidebar || !content) return;
    if (!isDesktop()) {
      // On mobile, always show full-width content and non-collapsed sidebar state
      sidebar.classList.remove('collapsed');
      content.classList.remove('expanded');
      syncToggleState();
    }
    // On desktop, keep current state as-is (no auto-collapse/expand)
    checkScrollable(); // Recheck scrollable state on resize
  });

  // Function to check if sidebar content is scrollable
  function checkScrollable() {
    const sideItems = document.querySelector('.side-items');
    if (sideItems && sidebar) {
      if (sideItems.scrollHeight > sideItems.clientHeight) {
        sidebar.classList.add('has-scroll');
      } else {
        sidebar.classList.remove('has-scroll');
      }
    }
  }

  // Check scrollable state on load and when content changes
  checkScrollable();
  syncToggleState();
  
  // Optional: Recheck when menu items are dynamically added/removed
  const observer = new MutationObserver(checkScrollable);
  const sideItems = document.querySelector('.side-items');
  if (sideItems) {
    observer.observe(sideItems, { childList: true, subtree: true });
  }

  const dropdownLinkMap = {};
  document.querySelectorAll('.sidebar-link.sidebar-dropdown, .sidebar-nav-item.sidebar-collapse-trigger').forEach(link => {
    const key = link.dataset.sectionKey;
    if (key) {
      dropdownLinkMap[key] = link;
    }
  });

  document.querySelectorAll('[data-open-section]').forEach(trigger => {
    trigger.addEventListener('click', () => {
      const sectionKey = trigger.dataset.openSection;
      if (!sectionKey || !dropdownLinkMap[sectionKey]) return;

      const link = dropdownLinkMap[sectionKey];
      const targetSelector = link.getAttribute('data-bs-target') || link.getAttribute('href');
      if (!targetSelector) return;

      const targetEl = document.querySelector(targetSelector);
      if (!targetEl) return;

      const parentHub = targetEl.closest('.hub-collapse-body');
      if (parentHub && window.bootstrap && window.bootstrap.Collapse) {
        window.bootstrap.Collapse.getOrCreateInstance(parentHub, { toggle: false }).show();
      }

      if (window.bootstrap && window.bootstrap.Collapse) {
        const collapseInstance = window.bootstrap.Collapse.getOrCreateInstance(targetEl, { toggle: false });
        collapseInstance.show();
      }

      link.classList.remove('collapsed');
      link.setAttribute('aria-expanded', 'true');
      targetEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });
  });

  // Persist exact sidebar scroll position across page navigations (zero jump)
  const sidebarScrollContainer = document.getElementById('sidebarNavAccordion');
  if (sidebarScrollContainer) {
    let hadSavedScroll = false;
    try {
      const savedScroll = sessionStorage.getItem('wk_sb_scroll');
      if (savedScroll !== null) {
        sidebarScrollContainer.scrollTop = parseInt(savedScroll, 10) || 0;
        hadSavedScroll = true;
      }
    } catch (e) {}

    const activeItem = document.querySelector('.sidebar .sidebar-nav-item.active, .sidebar .sub-nav-item.active');
    if (activeItem) {
      const cRect = sidebarScrollContainer.getBoundingClientRect();
      const iRect = activeItem.getBoundingClientRect();
      if (!hadSavedScroll || iRect.top < cRect.top || iRect.bottom > cRect.bottom) {
        activeItem.scrollIntoView({ behavior: 'auto', block: 'nearest' });
      }
    }

    const saveSidebarScroll = () => {
      try {
        sessionStorage.setItem('wk_sb_scroll', String(sidebarScrollContainer.scrollTop));
      } catch (e) {}
    };
    sidebarScrollContainer.addEventListener('scroll', saveSidebarScroll, { passive: true });
    sidebarScrollContainer.addEventListener('click', function (e) {
      if (e.target.closest('a[href]')) saveSidebarScroll();
    });
  }

  // Hostinger-Style Live Sidebar Menu Search
  const sidebarSearchInput = document.getElementById('sidebarMenuSearch');
  const sidebarSearchClear = document.getElementById('sidebarSearchClear');
  const sidebarSearchExpandBtn = document.getElementById('sidebarSearchExpandBtn');
  const sidebarSearchEmpty = document.getElementById('sidebarSearchEmpty');
  const sidebarNav = document.getElementById('sidebarNavAccordion');

  if (sidebarSearchExpandBtn && sidebar && content && sidebarSearchInput) {
    sidebarSearchExpandBtn.addEventListener('click', function () {
      if (sidebar.classList.contains('collapsed') && isDesktop()) {
        setSidebarCollapsedWithTransition(false);
        setTimeout(() => sidebarSearchInput.focus(), 210);
      } else {
        sidebarSearchInput.focus();
      }
    });
  }

  if (sidebarSearchInput && sidebarNav) {
    let savedOpenState = null;

    const snapshotCollapseState = () => {
      const state = new Map();
      sidebarNav.querySelectorAll('.hub-collapse-body, .sub-nav-collapse').forEach(el => {
        state.set(el.id, el.classList.contains('show'));
      });
      return state;
    };

    const setCollapseVisual = (collapseEl, triggerEl, open) => {
      if (!collapseEl) return;
      collapseEl.classList.toggle('show', open);
      collapseEl.style.height = '';
      if (triggerEl) {
        triggerEl.classList.toggle('collapsed', !open);
        triggerEl.setAttribute('aria-expanded', open ? 'true' : 'false');
      }
    };

    const restoreSidebarSearch = () => {
      sidebarNav.querySelectorAll('.sidebar-primary-group, .sidebar-primary-group > a, .hub-group-accordion, .hub-nav-list > a, .menu-accordion, .sub-nav-item').forEach(el => {
        el.style.display = '';
      });
      if (savedOpenState) {
        sidebarNav.querySelectorAll('.hub-collapse-body, .sub-nav-collapse').forEach(el => {
          const wasOpen = !!savedOpenState.get(el.id);
          const trigger = sidebarNav.querySelector('[data-bs-target="#' + el.id + '"]');
          setCollapseVisual(el, trigger, wasOpen);
        });
        savedOpenState = null;
      }
      if (sidebarSearchEmpty) sidebarSearchEmpty.style.display = 'none';
      if (sidebarSearchClear) sidebarSearchClear.style.display = 'none';
      checkScrollable();
    };

    const applySidebarSearch = () => {
      const q = (sidebarSearchInput.value || '').trim().toLowerCase();
      if (!q) {
        restoreSidebarSearch();
        return;
      }

      if (!savedOpenState) {
        savedOpenState = snapshotCollapseState();
      }
      if (sidebarSearchClear) sidebarSearchClear.style.display = 'inline-flex';

      let totalMatches = 0;

      const primaryGroup = sidebarNav.querySelector('.sidebar-primary-group');
      if (primaryGroup) {
        let primaryHasMatch = false;
        primaryGroup.querySelectorAll(':scope > a').forEach(link => {
          const text = ((link.dataset.navLabel || '') + ' ' + (link.textContent || '')).toLowerCase();
          const match = text.includes(q);
          link.style.display = match ? '' : 'none';
          if (match) {
            primaryHasMatch = true;
            totalMatches++;
          }
        });
        primaryGroup.style.display = primaryHasMatch ? '' : 'none';
      }

      sidebarNav.querySelectorAll('.hub-group-accordion').forEach(hubEl => {
        const hubLabel = (hubEl.dataset.hubLabel || '').toLowerCase();
        const hubTrigger = hubEl.querySelector(':scope > .hub-header-trigger');
        const hubCollapse = hubEl.querySelector(':scope > .hub-collapse-body');
        const hubMatchesDirectly = hubLabel.includes(q);

        let hubHasVisibleChild = false;

        hubEl.querySelectorAll('.hub-nav-list > a.sidebar-nav-item').forEach(link => {
          const text = ((link.dataset.navLabel || '') + ' ' + (link.textContent || '')).toLowerCase();
          const match = hubMatchesDirectly || text.includes(q);
          link.style.display = match ? '' : 'none';
          if (match) {
            hubHasVisibleChild = true;
            totalMatches++;
          }
        });

        hubEl.querySelectorAll('.menu-accordion').forEach(secEl => {
          const secLabel = (secEl.dataset.sectionLabel || '').toLowerCase();
          const secTrigger = secEl.querySelector(':scope > .sidebar-collapse-trigger');
          const secCollapse = secEl.querySelector(':scope > .sub-nav-collapse');
          const secMatchesDirectly = hubMatchesDirectly || secLabel.includes(q);

          let secHasVisibleItem = false;
          secEl.querySelectorAll('.sub-nav-item').forEach(item => {
            const text = ((item.dataset.navLabel || '') + ' ' + (item.textContent || '')).toLowerCase();
            const match = secMatchesDirectly || text.includes(q);
            item.style.display = match ? '' : 'none';
            if (match) {
              secHasVisibleItem = true;
              totalMatches++;
            }
          });

          if (secHasVisibleItem) {
            secEl.style.display = '';
            setCollapseVisual(secCollapse, secTrigger, true);
            hubHasVisibleChild = true;
          } else {
            secEl.style.display = 'none';
          }
        });

        if (hubHasVisibleChild) {
          hubEl.style.display = '';
          setCollapseVisual(hubCollapse, hubTrigger, true);
        } else {
          hubEl.style.display = 'none';
        }
      });

      if (sidebarSearchEmpty) {
        sidebarSearchEmpty.style.display = totalMatches === 0 ? 'flex' : 'none';
      }
      checkScrollable();
    };

    sidebarSearchInput.addEventListener('input', applySidebarSearch);
    sidebarSearchInput.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        sidebarSearchInput.value = '';
        restoreSidebarSearch();
        sidebarSearchInput.blur();
      }
    });

    if (sidebarSearchClear) {
      sidebarSearchClear.addEventListener('click', function () {
        sidebarSearchInput.value = '';
        restoreSidebarSearch();
        sidebarSearchInput.focus();
      });
    }
  }

  // Shared UI-only pill renderer for LMS status badges
  window.renderLmsStatusPill = function (name) {
    const label = name || 'N/A';
    const slug = String(label).toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') || 'default';
    return `<span class="lms-table-status-pill ${slug}"><span class="st-dot"></span><span>${label}</span></span>`;
  };

  window.renderLmsDatePill = function (dateStr) {
    if (!dateStr || dateStr === 'N/A' || dateStr === '-') return dateStr || '-';
    return `<span class="lms-date-pill"><i class="bi bi-calendar3"></i> ${dateStr}</span>`;
  };

  window.renderLmsOwnerPill = function (ownerName) {
    if (!ownerName || ownerName === 'N/A' || ownerName === '-') return '<span class="text-muted">-</span>';
    return `<span class="lms-owner-pill">${ownerName}</span>`;
  };

  // Shared UI-only collapsible filter drawer, clickable status pills & active filter chips
  document.querySelectorAll('[data-lms-filter-toggle]').forEach(btn => {
    const targetSel = btn.getAttribute('data-lms-filter-toggle');
    const drawer = targetSel ? document.querySelector(targetSel) : null;
    if (!drawer) return;

    btn.addEventListener('click', function () {
      drawer.classList.toggle('is-open');
    });

    const badge = btn.querySelector('.lms-filter-badge');
    const controls = Array.from(drawer.querySelectorAll('select, input[type="date"], input[type="text"]'));
    const scope = drawer.closest('.lms-content, .main-content, main, .container-fluid') || document;
    const statusSelect = drawer.querySelector('#sales_status') || document.getElementById('sales_status');
    const statusContainer = scope.querySelector('#statusCardsContainer') || document.getElementById('statusCardsContainer');

    let chipsBar = scope.querySelector('.lms-active-chips');
    if (!chipsBar) {
      const searchBar = scope.querySelector('.table-search');
      chipsBar = document.createElement('div');
      chipsBar.className = 'lms-active-chips d-none';
      chipsBar.setAttribute('aria-live', 'polite');
      if (searchBar) {
        searchBar.insertAdjacentElement('afterend', chipsBar);
      } else {
        drawer.insertAdjacentElement('afterend', chipsBar);
      }
    }

    const normalizeLabel = (str) => String(str || '').trim().toLowerCase().replace(/\s+/g, ' ');

    const triggerChange = (ctrl) => {
      if (!ctrl) return;
      if (window.jQuery) {
        window.jQuery(ctrl).trigger('change');
      } else {
        ctrl.dispatchEvent(new Event('change', { bubbles: true }));
      }
    };

    const syncControlUi = (ctrl) => {
      if (!ctrl) return;
      if (window.NexoraSelect && typeof window.NexoraSelect.sync === 'function' && ctrl.tagName === 'SELECT') {
        window.NexoraSelect.sync(ctrl);
      }
      if (window.NexoraDate && typeof window.NexoraDate.sync === 'function' && ctrl.type === 'date') {
        window.NexoraDate.sync(ctrl);
      }
    };

    const syncStatusCards = () => {
      if (!statusContainer || !statusSelect) return;
      const hasVal = String(statusSelect.value || '').trim() !== '';
      const opt = hasVal && statusSelect.selectedIndex >= 0 ? statusSelect.options[statusSelect.selectedIndex] : null;
      const activeName = opt ? normalizeLabel(opt.textContent) : '';
      const activeVal = hasVal ? normalizeLabel(statusSelect.value) : '';

      statusContainer.querySelectorAll('.status-card').forEach(card => {
        const labelEl = card.querySelector('.status-card-label');
        const cardName = labelEl ? normalizeLabel(labelEl.textContent) : '';
        const matched = Boolean(hasVal && cardName && (cardName === activeName || cardName === activeVal));
        card.classList.toggle('is-active', matched);
      });
    };

    const getControlLabel = (ctrl) => {
      const group = ctrl.closest('.filter-group');
      const labelEl = group ? group.querySelector('label') : null;
      const raw = labelEl ? labelEl.textContent : (ctrl.getAttribute('aria-label') || ctrl.id || 'Filter');
      return String(raw).replace(/[:*]+/g, '').trim();
    };

    const getControlDisplayValue = (ctrl) => {
      if (ctrl.tagName === 'SELECT' && ctrl.selectedIndex >= 0) {
        return String(ctrl.options[ctrl.selectedIndex].textContent || ctrl.value).trim();
      }
      return String(ctrl.value || '').trim();
    };

    const syncFilters = () => {
      let active = 0;
      chipsBar.innerHTML = '';

      controls.forEach(ctrl => {
        const val = String(ctrl.value || '').trim();
        if (val === '') return;
        active++;

        const chip = document.createElement('span');
        chip.className = 'lms-filter-chip';

        const textSpan = document.createElement('span');
        textSpan.textContent = getControlLabel(ctrl) + ': ' + getControlDisplayValue(ctrl);

        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'lms-filter-chip-close';
        closeBtn.setAttribute('aria-label', 'Remove filter');
        closeBtn.innerHTML = '&times;';
        closeBtn.addEventListener('click', function () {
          ctrl.value = '';
          syncControlUi(ctrl);
          triggerChange(ctrl);
          syncFilters();
        });

        chip.appendChild(textSpan);
        chip.appendChild(closeBtn);
        chipsBar.appendChild(chip);
      });

      if (active > 0) {
        const clearBtn = document.createElement('button');
        clearBtn.type = 'button';
        clearBtn.className = 'lms-clear-all-btn';
        clearBtn.textContent = 'Clear all';
        clearBtn.addEventListener('click', function () {
          let activeSelect = null;
          let activeDate = null;
          controls.forEach(ctrl => {
            if (String(ctrl.value || '').trim() !== '') {
              if (ctrl.tagName === 'SELECT' && !activeSelect) activeSelect = ctrl;
              if (ctrl.type === 'date' && !activeDate) activeDate = ctrl;
            }
            ctrl.value = '';
            syncControlUi(ctrl);
          });
          triggerChange(activeSelect || activeDate);
          syncFilters();
        });
        chipsBar.appendChild(clearBtn);
      }

      chipsBar.classList.toggle('d-none', active === 0);

      if (badge) {
        badge.textContent = active;
        badge.classList.toggle('d-none', active === 0);
      }
      btn.classList.toggle('has-filters', active > 0);
      syncStatusCards();
    };

    controls.forEach(ctrl => {
      if (window.jQuery) {
        window.jQuery(ctrl).on('change', syncFilters);
      } else {
        ctrl.addEventListener('change', syncFilters);
      }
    });

    if (statusContainer && statusSelect) {
      statusContainer.addEventListener('click', function (e) {
        const card = e.target.closest('.status-card');
        if (!card) return;
        const labelEl = card.querySelector('.status-card-label');
        const targetName = labelEl ? normalizeLabel(labelEl.textContent) : '';
        if (!targetName) return;

        const matchOpt = Array.from(statusSelect.options).find(opt => {
          const optText = normalizeLabel(opt.textContent);
          const optVal = normalizeLabel(opt.value);
          return opt.value !== '' && (optText === targetName || optVal === targetName);
        });
        if (!matchOpt) return;

        const nextVal = statusSelect.value === matchOpt.value ? '' : matchOpt.value;
        statusSelect.value = nextVal;
        syncControlUi(statusSelect);
        triggerChange(statusSelect);
        syncFilters();
      });

      const observer = new MutationObserver(syncStatusCards);
      observer.observe(statusContainer, { childList: true });
    }

    syncFilters();
  });

  // Shared UI-only numbered pagination (1 2 3 4 ... N) + Jump-to-page across data-page, onclick & URL paginators
  (function initEnhancedPagination() {
    const extractOnclickParts = (onclickStr) => {
      if (!onclickStr) return null;
      const m = String(onclickStr).match(/([A-Za-z_$][\w$]*\s*\(\s*)(\d+)(\s*\))/);
      if (!m) return null;
      return {
        page: parseInt(m[2], 10),
        template: String(onclickStr).replace(m[0], m[1] + '__PAGE__' + m[3])
      };
    };

    const parsePageBounds = (ul) => {
      const items = Array.from(ul.querySelectorAll(':scope > li:not([data-nx-generated="1"])'));
      if (!items.length) return null;

      let mode = 'data-page';
      let urlTemplate = '';
      let onclickTemplate = '';

      const activeLink = ul.querySelector(':scope > li:not([data-nx-generated="1"]).active .page-link');
      if (activeLink) {
        const slashMatch = String(activeLink.textContent || '').trim().match(/^(\d+)\s*\/\s*(\d+)$/);
        if (slashMatch) {
          return {
            current: parseInt(slashMatch[1], 10),
            last: parseInt(slashMatch[2], 10),
            mode,
            urlTemplate,
            onclickTemplate
          };
        }
      }

      let current = activeLink ? parseInt(String(activeLink.textContent || '').trim(), 10) : NaN;
      let maxPage = 0;

      items.forEach(li => {
        const link = li.querySelector('.page-link');
        if (!link) return;

        const dpAttr = link.getAttribute('data-page');
        const dp = dpAttr ? parseInt(dpAttr, 10) : NaN;
        if (!isNaN(dp) && dp > maxPage) maxPage = dp;

        const onclickAttr = link.getAttribute('onclick');
        if (onclickAttr) {
          const parsedOc = extractOnclickParts(onclickAttr);
          if (parsedOc) {
            if (!onclickTemplate) onclickTemplate = parsedOc.template;
            if (!isNaN(parsedOc.page) && parsedOc.page > maxPage) maxPage = parsedOc.page;
          }
        }

        const hrefAttr = link.getAttribute('href') || '';
        if (hrefAttr && hrefAttr !== '#' && !hrefAttr.startsWith('javascript:')) {
          const pm = hrefAttr.match(/([?&]page=)(\d+)/);
          if (pm) {
            if (!urlTemplate) urlTemplate = hrefAttr.replace(/([?&]page=)\d+/, '$1__PAGE__');
            const hp = parseInt(pm[2], 10);
            if (!isNaN(hp) && hp > maxPage) maxPage = hp;
          }
        }

        const txt = String(link.textContent || '').trim();
        if (/^\d+$/.test(txt)) {
          const num = parseInt(txt, 10);
          if (num > maxPage) maxPage = num;
        }
      });

      if (onclickTemplate && !ul.querySelector('[data-page]')) {
        mode = 'onclick';
      } else if (urlTemplate && !ul.querySelector('[data-page]')) {
        mode = 'url';
      }

      if (isNaN(current) || current < 1) current = 1;
      if (maxPage < 1) return null;
      return {
        current: Math.min(current, maxPage),
        last: maxPage,
        mode,
        urlTemplate,
        onclickTemplate
      };
    };

    const buildPageWindow = (current, last) => {
      if (last <= 6) {
        return Array.from({ length: last }, (_, i) => i + 1);
      }
      if (current <= 3) {
        return [1, 2, 3, 4, '...', last];
      }
      if (current === 4) {
        return [1, 2, 3, 4, 5, '...', last];
      }
      if (current >= last - 2) {
        return [1, '...', last - 3, last - 2, last - 1, last];
      }
      if (current === last - 3) {
        return [1, '...', last - 4, last - 3, last - 2, last - 1, last];
      }
      return [1, '...', current - 1, current, current + 1, '...', last];
    };

    const dispatchPageClick = (ul, targetPage) => {
      if (!ul || !targetPage || targetPage < 1) return;
      const mode = ul.dataset.nxMode || 'data-page';
      const urlTpl = ul.dataset.nxUrlTpl || '';
      const ocTpl = ul.dataset.nxOcTpl || '';

      if (mode === 'url' && urlTpl) {
        window.location.href = urlTpl.replace('__PAGE__', String(targetPage));
        return;
      }

      if (mode === 'onclick' && ocTpl) {
        const li = document.createElement('li');
        li.className = 'page-item d-none';
        li.setAttribute('data-nx-generated', '1');
        const a = document.createElement('a');
        a.className = 'page-link';
        a.href = '#';
        a.setAttribute('onclick', ocTpl.replace('__PAGE__', String(targetPage)));
        li.appendChild(a);
        ul.appendChild(li);
        a.click();
        li.remove();
        return;
      }

      const existing = ul.querySelector(`a.page-link[data-page="${targetPage}"]`);
      if (existing) {
        if (window.jQuery) {
          window.jQuery(existing).trigger('click');
        } else {
          existing.click();
        }
        return;
      }

      const li = document.createElement('li');
      li.className = 'page-item d-none';
      li.setAttribute('data-nx-generated', '1');
      const a = document.createElement('a');
      a.className = 'page-link';
      a.href = '#';
      a.setAttribute('data-page', String(targetPage));
      li.appendChild(a);
      ul.appendChild(li);

      if (window.jQuery) {
        window.jQuery(a).trigger('click');
      } else {
        a.click();
      }
      li.remove();
    };

    const ensureJumpBox = (container) => {
      if (!container) return null;
      let jump = container.querySelector(':scope > .lms-page-jump');
      if (jump) return jump;

      jump = document.createElement('div');
      jump.className = 'lms-page-jump d-none';
      jump.innerHTML = `
        <span class="lms-page-jump-label">Jump to</span>
        <input type="number" min="1" class="lms-page-jump-input" placeholder="Page" aria-label="Jump to page">
        <button type="button" class="lms-page-jump-btn">Go</button>
      `;

      const input = jump.querySelector('.lms-page-jump-input');
      const goBtn = jump.querySelector('.lms-page-jump-btn');

      const submitJump = () => {
        const last = parseInt(jump.dataset.nxLast || '1', 10);
        const raw = parseInt(String(input.value || '').trim(), 10);
        if (isNaN(raw)) {
          input.focus();
          return;
        }
        const targetPage = Math.max(1, Math.min(last, raw));
        const activeId = jump.dataset.nxUlId;
        const uls = Array.from(container.querySelectorAll(':scope > ul.pagination'));
        const activeUl = (activeId && document.getElementById(activeId)) ||
          uls.find(el => el.children.length > 0 && window.getComputedStyle(el).display !== 'none');
        if (activeUl) {
          input.value = '';
          dispatchPageClick(activeUl, targetPage);
        }
      };

      goBtn.addEventListener('click', submitJump);
      input.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
          e.preventDefault();
          submitJump();
        }
      });

      container.appendChild(jump);
      return jump;
    };

    const syncJumpForContainer = (container) => {
      if (!container) return;
      const uls = Array.from(container.querySelectorAll(':scope > ul.pagination'));
      const activeUl = uls.find(el => el.children.length > 0 && window.getComputedStyle(el).display !== 'none');
      const jump = container.querySelector(':scope > .lms-page-jump') || ensureJumpBox(container);
      if (!jump) return;

      const last = activeUl ? parseInt(activeUl.dataset.nxLast || '0', 10) : 0;
      if (!activeUl || last <= 1) {
        jump.classList.add('d-none');
        return;
      }

      const input = jump.querySelector('.lms-page-jump-input');
      if (input) {
        input.max = String(last);
        input.placeholder = `1-${last}`;
      }
      jump.dataset.nxLast = String(last);
      jump.dataset.nxUlId = activeUl.id || '';
      jump.classList.remove('d-none');
    };

    const renderEnhancedUl = (ul) => {
      const hasRaw = ul.querySelector(':scope > li:not([data-nx-generated="1"])');
      if (!hasRaw) {
        if (!ul.children.length) {
          delete ul.dataset.nxCurrent;
          delete ul.dataset.nxLast;
        }
        syncJumpForContainer(ul.parentElement);
        return;
      }

      const bounds = parsePageBounds(ul);
      if (!bounds) {
        syncJumpForContainer(ul.parentElement);
        return;
      }

      const { current, last, mode, urlTemplate, onclickTemplate } = bounds;
      const pages = buildPageWindow(current, last);
      const frag = document.createDocumentFragment();

      const createLi = (html, classes, pageNum) => {
        const li = document.createElement('li');
        li.className = 'page-item' + (classes ? ' ' + classes : '');
        li.setAttribute('data-nx-generated', '1');
        if (pageNum !== null && pageNum !== undefined) {
          const a = document.createElement('a');
          a.className = 'page-link';
          if (mode === 'url' && urlTemplate) {
            a.href = urlTemplate.replace('__PAGE__', String(pageNum));
          } else if (mode === 'onclick' && onclickTemplate) {
            a.href = '#';
            a.setAttribute('onclick', onclickTemplate.replace('__PAGE__', String(pageNum)));
          } else {
            a.href = '#';
            a.setAttribute('data-page', String(pageNum));
          }
          a.innerHTML = html;
          li.appendChild(a);
        } else {
          const span = document.createElement('span');
          span.className = 'page-link';
          span.innerHTML = html;
          li.appendChild(span);
        }
        return li;
      };

      // Previous arrow
      frag.appendChild(
        createLi(
          '<i class="bi bi-chevron-left"></i>',
          current <= 1 ? 'disabled' : '',
          current <= 1 ? null : current - 1
        )
      );

      // Numbered page pills & ellipsis
      pages.forEach(item => {
        if (item === '...') {
          frag.appendChild(createLi('&hellip;', 'disabled nx-ellipsis', null));
        } else if (item === current) {
          frag.appendChild(createLi(String(item), 'active', null));
        } else {
          frag.appendChild(createLi(String(item), '', item));
        }
      });

      // Next arrow
      frag.appendChild(
        createLi(
          '<i class="bi bi-chevron-right"></i>',
          current >= last ? 'disabled' : '',
          current >= last ? null : current + 1
        )
      );

      ul.dataset.nxCurrent = String(current);
      ul.dataset.nxLast = String(last);
      ul.dataset.nxMode = mode;
      ul.dataset.nxUrlTpl = urlTemplate;
      ul.dataset.nxOcTpl = onclickTemplate;
      ul.innerHTML = '';
      ul.appendChild(frag);
      syncJumpForContainer(ul.parentElement);
    };

    const observeUl = (ul) => {
      if (ul.dataset.nxObserved === '1') return;
      ul.dataset.nxObserved = '1';

      const mo = new MutationObserver((mutations) => {
        const touchedStyle = mutations.some(m => m.type === 'attributes');
        const touchedList = mutations.some(m => m.type === 'childList');
        if (touchedList) {
          renderEnhancedUl(ul);
        } else if (touchedStyle) {
          syncJumpForContainer(ul.parentElement);
        }
      });
      mo.observe(ul, {
        childList: true,
        attributes: true,
        attributeFilter: ['style', 'class']
      });
      renderEnhancedUl(ul);
    };

    document.querySelectorAll('ul.pagination').forEach(observeUl);
  })();

  // Excel-like column drag & double-click auto-fit resize + truncated cell hover tooltip
  (function initExcelTableColumns() {
    let uidCounter = 0;

    const getOrCreateTableStyle = (table) => {
      if (!table.dataset.nxColId) {
        uidCounter++;
        table.dataset.nxColId = 'nx-tbl-' + uidCounter;
        table.classList.add(table.dataset.nxColId);
      }
      const tblClass = table.dataset.nxColId;
      let styleEl = document.getElementById('style-' + tblClass);
      if (!styleEl) {
        styleEl = document.createElement('style');
        styleEl.id = 'style-' + tblClass;
        document.head.appendChild(styleEl);
      }
      if (!table._nxColWidths) table._nxColWidths = {};
      return { tblClass, styleEl, widths: table._nxColWidths };
    };

    const syncTableColCss = (table) => {
      const { tblClass, styleEl, widths } = getOrCreateTableStyle(table);
      let css = '';
      Object.keys(widths).forEach(colIdx => {
        const w = widths[colIdx];
        if (!w) return;
        const nth = parseInt(colIdx, 10) + 1;
        if (w === 'auto') {
          css += `.${tblClass} thead th:nth-child(${nth}), .${tblClass} tbody td:not([colspan]):nth-child(${nth}) { width: auto !important; min-width: 0 !important; max-width: none !important; }\n`;
          css += `.${tblClass} tbody td:not([colspan]):nth-child(${nth}) > * { max-width: none !important; }\n`;
        } else {
          css += `.${tblClass} thead th:nth-child(${nth}), .${tblClass} tbody td:not([colspan]):nth-child(${nth}) { width: ${w}px !important; min-width: ${w}px !important; max-width: ${w}px !important; }\n`;
          css += `.${tblClass} tbody td:not([colspan]):nth-child(${nth}) > * { max-width: 100% !important; }\n`;
        }
      });
      styleEl.textContent = css;
    };

    function attachResizersToTable(table) {
      const headerRow = table.querySelector('thead tr');
      if (!headerRow) return;
      const ths = Array.from(headerRow.children);

      ths.forEach((th, colIdx) => {
        if (th.querySelector('input[type="checkbox"]') || th.querySelector('.nx-col-resizer')) return;
        const handle = document.createElement('span');
        handle.className = 'nx-col-resizer';
        handle.title = 'Drag to resize • Double-click to fit';
        th.appendChild(handle);

        handle.addEventListener('mousedown', function (e) {
          if (e.button !== 0) return;
          e.preventDefault();
          e.stopPropagation();

          const startX = e.clientX;
          const startW = Math.round(th.getBoundingClientRect().width);
          const { widths } = getOrCreateTableStyle(table);
          handle.classList.add('is-resizing');
          document.body.style.cursor = 'col-resize';
          document.body.style.userSelect = 'none';

          const onMove = (ev) => {
            const nextW = Math.max(70, Math.min(680, startW + (ev.clientX - startX)));
            widths[colIdx] = nextW;
            syncTableColCss(table);
          };

          const onUp = () => {
            handle.classList.remove('is-resizing');
            document.body.style.cursor = '';
            document.body.style.userSelect = '';
            document.removeEventListener('mousemove', onMove);
            document.removeEventListener('mouseup', onUp);
          };

          document.addEventListener('mousemove', onMove);
          document.addEventListener('mouseup', onUp);
        });

        handle.addEventListener('dblclick', function (e) {
          e.preventDefault();
          e.stopPropagation();
          const { widths } = getOrCreateTableStyle(table);
          if (widths[colIdx] && widths[colIdx] > 185) {
            delete widths[colIdx];
            syncTableColCss(table);
            return;
          }

          // Temporarily uncap column to measure natural content width
          widths[colIdx] = 'auto';
          syncTableColCss(table);
          const nth = colIdx + 1;
          const cells = Array.from(table.querySelectorAll(`thead th:nth-child(${nth}), tbody td:not([colspan]):nth-child(${nth})`));
          let needed = Math.ceil(th.scrollWidth) + 10;
          cells.forEach(cell => {
            needed = Math.max(needed, Math.ceil(cell.scrollWidth) + 8);
          });
          widths[colIdx] = Math.max(90, Math.min(560, needed));
          syncTableColCss(table);
        });
      });
    }

    document.querySelectorAll('.data-table-card .custom-table').forEach(table => {
      attachResizersToTable(table);
      const thead = table.querySelector('thead');
      if (thead && !thead.dataset.nxResizerObserved) {
        thead.dataset.nxResizerObserved = '1';
        const obs = new MutationObserver(() => attachResizersToTable(table));
        obs.observe(thead, { childList: true, subtree: true });
      }
    });

    // Sleek hover tooltip for truncated table cells
    const tip = document.createElement('div');
    tip.className = 'nx-cell-tooltip';
    document.body.appendChild(tip);

    let activeTd = null;
    document.addEventListener('mouseover', function (e) {
      const td = e.target.closest('.data-table-card .custom-table tbody td:not([colspan]):not(.loading-state):not(.empty-state)');
      if (!td || td.querySelector('select, .nx-auto-select, button, input')) return;
      if (td.scrollWidth <= td.clientWidth + 2) return;
      const text = (td.textContent || '').trim();
      if (!text) return;

      activeTd = td;
      tip.textContent = text;
      tip.classList.add('show');

      const rect = td.getBoundingClientRect();
      const left = Math.min(window.innerWidth - tip.offsetWidth - 12, Math.max(12, rect.left));
      const top = rect.top > tip.offsetHeight + 16 ? rect.top - tip.offsetHeight - 6 : rect.bottom + 6;
      tip.style.left = Math.round(left) + 'px';
      tip.style.top = Math.round(top) + 'px';
    });

    document.addEventListener('mouseout', function (e) {
      if (!activeTd) return;
      if (!e.relatedTarget || !activeTd.contains(e.relatedTarget)) {
        tip.classList.remove('show');
        activeTd = null;
      }
    });
  })();
});






