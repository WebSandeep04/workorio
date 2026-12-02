/* ==========================================================================
   Workorio — Unified LMS Workspace Hub Controller (JS)
   ========================================================================== */
(function ($) {
  'use strict';

  var CFG = window.LMS_HUB_CONFIG || {};
  var STATE = {
    activeTab: CFG.initialTab || 'leads',
    scope: CFG.initialScope || 'all',
    kpi: CFG.initialKpi || 'all',
    statusId: '',
    search: '',
    sortBy: '',
    sortDir: 'asc',
    page: 1,
    selectedIds: new Set(),
    filterOpts: null,
    extMode: 'active',
    extLoaded: false,
    extPage: 1,
    quoteLoaded: false,
    quotePage: 1,
    payLoaded: false,
    payPage: 1,
  };

  var KPI_LABELS = {
    today_followups: "Today's Followups",
    under_process: 'Under Process',
    today_completed: 'Today Completed',
    today_pending: 'Today Pending',
    today_new: 'Today New',
    all: 'Total Leads',
  };

  var STATUS_DOT_COLORS = ['#1D74F9', '#10B981', '#F59E0B', '#7C3AED', '#EC4899', '#EF4444', '#0EA5E9'];

  function getStatusMeta(statusName) {
    var s = (statusName || '').trim().toLowerCase();
    if (s.includes('close won') || s === 'won') {
      return { key: 'close-won', color: '#10B981', bg: '#ECFDF5', border: '#A7F3D0', text: '#065F46' };
    }
    if (s.includes('close lost') || s === 'lost') {
      return { key: 'close-lost', color: '#EF4444', bg: '#FEF2F2', border: '#FECACA', text: '#991B1B' };
    }
    if (s.includes('not interested')) {
      return { key: 'not-interested', color: '#F43F5E', bg: '#FFF1F2', border: '#FECDD3', text: '#9F1239' };
    }
    if (s.includes('interested')) {
      return { key: 'interested', color: '#8B5CF6', bg: '#F5F3FF', border: '#DDD6FE', text: '#5B21B6' };
    }
    if (s.includes('qualified')) {
      return { key: 'qualified', color: '#1D74F9', bg: '#EFF6FF', border: '#BFDBFE', text: '#1E40AF' };
    }
    if (s.includes('cold')) {
      return { key: 'cold', color: '#F59E0B', bg: '#FFFBEB', border: '#FDE68A', text: '#92400E' };
    }
    if (s.includes('engage later') || s.includes('later')) {
      return { key: 'engage-later', color: '#6366F1', bg: '#EEF2FF', border: '#C7D2FE', text: '#3730A3' };
    }
    if (s.includes('process') || s.includes('progress') || s.includes('pipeline')) {
      return { key: 'in-progress', color: '#0D9488', bg: '#F0FDFA', border: '#99F6E4', text: '#115E59' };
    }
    if (s.includes('new') || s.includes('fresh')) {
      return { key: 'new', color: '#0284C7', bg: '#F0F9FF', border: '#BAE6FD', text: '#075985' };
    }
    return { key: 'default', color: '#64748B', bg: '#F1F5F9', border: '#CBD5E1', text: '#334155' };
  }

  function esc(v) {
    if (v === null || v === undefined) return '';
    return String(v)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function toast(msg, type) {
    var wrap = document.getElementById('lmsToastWrap');
    if (!wrap) return;
    var el = document.createElement('div');
    el.className = 'lms-toast ' + (type === 'error' ? 'is-error' : 'is-success');
    el.innerHTML = '<i class="bi ' + (type === 'error' ? 'bi-exclamation-circle' : 'bi-check-circle') + '"></i><span>' + esc(msg) + '</span>';
    wrap.appendChild(el);
    setTimeout(function () {
      el.style.opacity = '0';
      el.style.transition = 'opacity 0.25s';
      setTimeout(function () { el.remove(); }, 260);
    }, 2800);
  }

  function fmtDate(val) {
    if (!val) return '—';
    var s = String(val).slice(0, 10);
    return s;
  }

  function fmtDateBadge(val, tone) {
    var formatted = fmtDate(val);
    if (!formatted || formatted === '—') {
      return '<span class="text-muted">—</span>';
    }
    var bg = '#EFF6FF', color = '#1D4ED8', border = '#BFDBFE';
    if (tone === 'amber') { bg = '#FFFBEB'; color = '#B45309'; border = '#FDE68A'; }
    else if (tone === 'slate') { bg = '#F1F5F9'; color = '#1E293B'; border = '#CBD5E1'; }
    return '<span style="display:inline-flex; align-items:center; gap:5px; padding:3px 9px; border-radius:7px; background:' + bg + '; color:' + color + '; border:1px solid ' + border + '; font-size:12px; font-weight:700; font-variant-numeric:tabular-nums; white-space:nowrap;">'
      + '<i class="bi bi-calendar3" style="font-size:11px; opacity:0.85;"></i>'
      + '<span>' + esc(formatted) + '</span>'
      + '</span>';
  }

  function renderPagination($ul, current, last, onClickFn) {
    if (!last || last <= 1) {
      $ul.html('');
      return;
    }
    var html = '';
    html += '<li class="page-item ' + (current <= 1 ? 'disabled' : '') + '"><a class="page-link" href="#" data-p="' + (current - 1) + '">‹</a></li>';
    var start = Math.max(1, current - 2);
    var end = Math.min(last, current + 2);
    for (var p = start; p <= end; p++) {
      html += '<li class="page-item ' + (p === current ? 'active' : '') + '"><a class="page-link" href="#" data-p="' + p + '">' + p + '</a></li>';
    }
    html += '<li class="page-item ' + (current >= last ? 'disabled' : '') + '"><a class="page-link" href="#" data-p="' + (current + 1) + '">›</a></li>';
    $ul.html(html);
    $ul.off('click', 'a.page-link').on('click', 'a.page-link', function (e) {
      e.preventDefault();
      var target = parseInt($(this).data('p'), 10);
      if (target >= 1 && target <= last && target !== current) {
        onClickFn(target);
      }
    });
  }

  /* ── Sync Active Highlight in Left Sidebar ── */
  function syncLmsSidebarActive() {
    var $crmMenu = $('#menu_crm');
    if (!$crmMenu.length) return;

    var targetRoute = 'alldata';
    if (STATE.activeTab === 'external') {
      targetRoute = (STATE.extMode === 'junk') ? 'indiamart.junk.index' : 'indiamart.index';
    } else if (STATE.activeTab === 'quotations') {
      targetRoute = 'quotation';
    } else if (STATE.activeTab === 'payments') {
      targetRoute = 'payment-followup';
    } else {
      if (STATE.kpi === 'today_followups') {
        targetRoute = 'followup';
      } else if (STATE.scope === 'my') {
        targetRoute = 'myleads';
      } else if (STATE.scope === 'team') {
        targetRoute = 'teamleads';
      } else if (STATE.scope === 'assigned') {
        targetRoute = 'assignedleads';
      } else {
        targetRoute = 'alldata';
      }
    }

    $crmMenu.find('.sub-nav-item').removeClass('active');
    $crmMenu.find('.sub-nav-item[data-nav-route="' + targetRoute + '"]').addClass('active');
  }

  /* ── Top Workspace Tab Switching ── */
  window.lmsSwitchTab = function (tab) {
    STATE.activeTab = tab;
    $('.lms-ws-tab').removeClass('active');
    $('.lms-ws-tab[data-tab="' + tab + '"]').addClass('active');
    $('.lms-tab-pane').removeClass('active');
    $('#lms-pane-' + tab).addClass('active');
    syncLmsSidebarActive();

    if (tab === 'external' && !STATE.extLoaded) {
      STATE.extLoaded = true;
      window.lmsLoadExternal(1);
    } else if (tab === 'quotations' && !STATE.quoteLoaded) {
      STATE.quoteLoaded = true;
      window.lmsLoadQuotations(1);
    } else if (tab === 'payments' && !STATE.payLoaded) {
      STATE.payLoaded = true;
      window.lmsLoadPayments(1);
    }
  };

  /* ── Leads Scope & KPI Filtering ── */
  window.lmsSwitchScope = function (scope) {
    STATE.scope = scope;
    STATE.page = 1;
    STATE.selectedIds.clear();
    updateBulkBar();
    $('.lms-scope-pill[data-scope]').removeClass('active');
    $('.lms-scope-pill[data-scope="' + scope + '"]').addClass('active');
    syncLmsSidebarActive();
    loadLeadsSummary();
    loadLeads(1);
  };

  window.lmsToggleKpi = function (kpi) {
    STATE.kpi = (STATE.kpi === kpi && kpi !== 'all') ? 'all' : kpi;
    STATE.page = 1;
    $('.lms-kpi-card[data-kpi]').removeClass('is-active');
    $('.lms-kpi-card[data-kpi="' + STATE.kpi + '"]').addClass('is-active');
    syncLmsSidebarActive();
    renderActiveChips();
    loadLeads(1);
  };

  window.lmsFilterByStatusChip = function (statusId) {
    var next = String(STATE.statusId) === String(statusId) ? '' : String(statusId);
    STATE.statusId = next;
    $('#lmsFStatus').val(next);
    STATE.page = 1;
    $('.lms-status-chip').removeClass('is-active').removeAttr('style').each(function () {
      var sid = $(this).data('sid');
      if (next && String(sid) === String(next)) {
        var text = $(this).find('span:nth-child(2)').text();
        var meta = getStatusMeta(text);
        $(this).addClass('is-active is-' + meta.key)
          .attr('style', 'background:' + meta.bg + ' !important; color:' + meta.text + ' !important; border-color:' + meta.border + ' !important; box-shadow: 0 0 0 2px ' + meta.color + '33 !important;');
      }
    });
    renderActiveChips();
    loadLeads(1);
  };

  window.lmsSortByStatus = function (dir) {
    if (STATE.sortBy === 'status' && (!dir || STATE.sortDir === dir)) {
      STATE.sortDir = (STATE.sortDir === 'asc') ? 'desc' : 'asc';
    } else {
      STATE.sortBy = 'status';
      STATE.sortDir = dir || 'asc';
    }
    STATE.page = 1;
    updateStatusSortHeader();
    renderActiveChips();
    loadLeads(1);
  };

  window.lmsClearStatusSort = function () {
    STATE.sortBy = '';
    STATE.sortDir = 'asc';
    STATE.page = 1;
    updateStatusSortHeader();
    renderActiveChips();
    loadLeads(1);
  };

  function updateStatusSortHeader() {
    var $btn = $('.lms-col-filter-btn');
    var $icon = $('#statusSortIcon');
    if (STATE.sortBy === 'status') {
      $btn.addClass('is-sorted');
      if (STATE.sortDir === 'asc') {
        $icon.html('<i class="bi bi-sort-alpha-down text-primary"></i>');
      } else {
        $icon.html('<i class="bi bi-sort-alpha-up text-primary"></i>');
      }
    } else {
      $btn.removeClass('is-sorted');
      $icon.html('<i class="bi bi-chevron-down"></i>');
    }
  }

  window.lmsToggleFilters = function () {
    $('#lmsFilterDrawer').toggleClass('open');
  };

  window.lmsApplyFilters = function () {
    STATE.statusId = $('#lmsFStatus').val() || '';
    STATE.page = 1;
    $('.lms-status-chip').removeClass('is-active').removeAttr('style').each(function () {
      var sid = $(this).data('sid');
      if (STATE.statusId && String(sid) === String(STATE.statusId)) {
        var text = $(this).find('span:nth-child(2)').text();
        var meta = getStatusMeta(text);
        $(this).addClass('is-active is-' + meta.key)
          .attr('style', 'background:' + meta.bg + ' !important; color:' + meta.text + ' !important; border-color:' + meta.border + ' !important; box-shadow: 0 0 0 2px ' + meta.color + '33 !important;');
      }
    });
    renderActiveChips();
    loadLeads(1);
    $('#lmsFilterDrawer').removeClass('open');
  };

  window.lmsClearAllFilters = function () {
    STATE.kpi = 'all';
    STATE.statusId = '';
    STATE.search = '';
    STATE.sortBy = '';
    STATE.sortDir = 'asc';
    updateStatusSortHeader();
    $('#lmsLeadSearch').val('');
    $('#lmsFStatus, #lmsFUser, #lmsFSource, #lmsFProduct, #lmsFState, #lmsFCity, #lmsFFrom, #lmsFTo').val('');
    $('.lms-kpi-card[data-kpi]').removeClass('is-active');
    $('.lms-kpi-card[data-kpi="all"]').addClass('is-active');
    $('.lms-status-chip').removeClass('is-active').removeAttr('style');
    renderActiveChips();
    loadLeads(1);
  };

  function getActiveFilterCount() {
    var cnt = 0;
    ['#lmsFStatus', '#lmsFUser', '#lmsFSource', '#lmsFProduct', '#lmsFState', '#lmsFCity', '#lmsFFrom', '#lmsFTo'].forEach(function (sel) {
      if ($(sel).val()) cnt++;
    });
    return cnt;
  }

  function renderActiveChips() {
    var chips = [];
    if (STATE.kpi && STATE.kpi !== 'all') {
      chips.push({ label: 'KPI: ' + (KPI_LABELS[STATE.kpi] || STATE.kpi), clear: "lmsToggleKpi('all')" });
    }
    if (STATE.sortBy === 'status') {
      chips.push({ label: 'Grouped by Status (' + (STATE.sortDir === 'asc' ? 'A→Z' : 'Z→A') + ')', clear: 'lmsClearStatusSort()' });
    }
    if (STATE.statusId) {
      var stText = $('#lmsFStatus option:selected').text();
      if (!stText || stText === 'All Statuses' || stText === '') {
        var chip = $('.lms-status-chip[data-sid="' + STATE.statusId + '"]');
        if (chip.length) stText = chip.find('span:nth-child(2)').text();
      }
      chips.push({ label: 'Status: ' + (stText || 'Filtered'), clear: "lmsFilterByStatusChip('')" });
    }
    if ($('#lmsFUser').val()) {
      chips.push({ label: 'Owner: ' + $('#lmsFUser option:selected').text(), clear: "$('#lmsFUser').val('');lmsApplyFilters()" });
    }
    if ($('#lmsFSource').val()) {
      chips.push({ label: 'Source: ' + $('#lmsFSource option:selected').text(), clear: "$('#lmsFSource').val('');lmsApplyFilters()" });
    }
    if ($('#lmsFProduct').val()) {
      chips.push({ label: 'Product: ' + $('#lmsFProduct option:selected').text(), clear: "$('#lmsFProduct').val('');lmsApplyFilters()" });
    }
    if ($('#lmsFFrom').val() || $('#lmsFTo').val()) {
      chips.push({ label: 'Dates: ' + ($('#lmsFFrom').val() || '…') + ' → ' + ($('#lmsFTo').val() || '…'), clear: "$('#lmsFFrom,#lmsFTo').val('');lmsApplyFilters()" });
    }

    var fCnt = getActiveFilterCount();
    if (fCnt > 0) {
      $('#lmsFilterCountBadge').text(fCnt).show();
      $('#lmsFilterToggleBtn').addClass('has-filters');
    } else {
      $('#lmsFilterCountBadge').hide();
      $('#lmsFilterToggleBtn').removeClass('has-filters');
    }

    var $bar = $('#lmsActiveChips');
    if (!chips.length) {
      $bar.hide().html('');
      return;
    }
    var html = chips.map(function (c) {
      return '<span class="lms-filter-chip">' + esc(c.label) + ' <button type="button" onclick="' + c.clear + '">×</button></span>';
    }).join('');
    html += '<button type="button" class="btn btn-sm btn-link text-decoration-none p-0 ms-1" style="font-size:12px;" onclick="lmsClearAllFilters()">Clear all</button>';
    $bar.html(html).show();
  }

  /* ── Load Filter Options & Dropdowns ── */
  function loadFilterOptions() {
    $.get(CFG.routes.filterOptions, function (res) {
      STATE.filterOpts = res;

      var statusHtml = '<option value="">All Statuses</option>';
      var statusReqHtml = '<option value="">Select Status</option>';
      (res.statuses || []).forEach(function (s) {
        statusHtml += '<option value="' + s.id + '">' + esc(s.status_name) + '</option>';
        statusReqHtml += '<option value="' + s.id + '">' + esc(s.status_name) + '</option>';
      });
      $('#lmsFStatus').html(statusHtml);
      $('#drawerStatusId').html(statusReqHtml);
      $('#addLeadStatus').html(statusReqHtml);

      var userHtml = '<option value="">All Executives</option>';
      var assignHtml = '<option value="">Assign selected to...</option>';
      var keepHtml = '<option value="">Keep Current</option>';
      var extAssignHtml = '<option value="">Select Executive</option>';
      (res.team_members || []).forEach(function (u) {
        var opt = '<option value="' + u.id + '">' + esc(u.name) + '</option>';
        userHtml += opt;
        assignHtml += opt;
        keepHtml += opt;
        extAssignHtml += opt;
      });
      $('#lmsFUser').html(userHtml);
      $('#lmsBulkUserSelect').html(assignHtml);
      $('#drawerReassignUser').html(keepHtml);
      $('#extAssignUserId').html(extAssignHtml);

      var srcHtml = '<option value="">All Sources</option>';
      (res.lead_sources || []).forEach(function (s) {
        srcHtml += '<option value="' + s.id + '">' + esc(s.source_name) + '</option>';
      });
      $('#lmsFSource, #addLeadSource').html(srcHtml);

      var prodHtml = '<option value="">All Products</option>';
      (res.products || []).forEach(function (p) {
        prodHtml += '<option value="' + p.id + '">' + esc(p.product_name) + '</option>';
      });
      $('#lmsFProduct, #addLeadProduct').html(prodHtml);

      var stateHtml = '<option value="">All States</option>';
      (res.states || []).forEach(function (st) {
        stateHtml += '<option value="' + st.id + '">' + esc(st.state_name) + '</option>';
      });
      $('#lmsFState').html(stateHtml);
    });
  }

  function loadProspectusList(selectedId) {
    $.get(CFG.routes.getProspectus, function (list) {
      var arr = Array.isArray(list) ? list : (list.data || []);
      var html = '<option value="">Select Prospect</option>';
      arr.forEach(function (p) {
        var sel = selectedId && String(p.id) === String(selectedId) ? ' selected' : '';
        html += '<option value="' + p.id + '"' + sel + '>' + esc(p.prospectus_name) + '</option>';
      });
      $('#addLeadProspectus').html(html);
      if (selectedId) {
        $('#addLeadProspectus').val(selectedId).trigger('change');
      }
    });
  }

  /* ── Load Leads Summary (KPIs + Status Chips) ── */
  function loadLeadsSummary() {
    $.get(CFG.routes.leadsSummary, { scope: STATE.scope }, function (res) {
      var k = res.kpi || {};
      $('#kpiTodayFollowups').text(k.today_followups || 0);
      $('#kpiUnderProcess').text(k.under_process || 0);
      $('#kpiTodayCompleted').text(k.today_completed || 0);
      $('#kpiTodayPending').text(k.today_pending || 0);
      $('#kpiTodayNew').text(k.today_new || 0);
      $('#kpiTotalLeads').text(k.total_leads || 0);
      $('#tabBadgeLeads').text(k.total_leads || 0);

      var chipsHtml = '';
      var colListHtml = '';
      $('#colStatusAllCnt').text(k.total_leads || 0);

      (res.status_counts || []).forEach(function (st) {
        if (!st.count) return;
        var meta = getStatusMeta(st.status_name);
        var isAct = String(STATE.statusId) === String(st.id);
        var actClass = isAct ? ' is-active is-' + meta.key : '';
        var actStyle = isAct ? 'style="background:' + meta.bg + ' !important; color:' + meta.text + ' !important; border-color:' + meta.border + ' !important; box-shadow:0 0 0 2px ' + meta.color + '33 !important;"' : '';
        chipsHtml += '<button type="button" class="lms-status-chip' + actClass + '" ' + actStyle + ' data-sid="' + st.id + '" onclick="lmsFilterByStatusChip(' + st.id + ')" title="Filter by ' + esc(st.status_name) + '">'
          + '<span class="st-dot" style="background:' + meta.color + ';"></span>'
          + '<span>' + esc(st.status_name) + '</span>'
          + '<span class="st-cnt">' + st.count + '</span>'
          + '</button>';

        colListHtml += '<li>'
          + '<a class="dropdown-item py-1.5 px-3 d-flex align-items-center justify-content-between' + (isAct ? ' fw-bold bg-light' : '') + '" href="javascript:void(0)" onclick="lmsFilterByStatusChip(' + st.id + ')">'
          + '<span><span class="st-dot me-2" style="background:' + meta.color + ';"></span>' + esc(st.status_name) + '</span>'
          + '<span class="badge rounded-pill bg-light text-dark border">' + st.count + '</span>'
          + '</a>'
          + '</li>';
      });
      $('#lmsStatusStrip').html(chipsHtml);
      $('#colStatusFilterList').html(colListHtml);
    });
  }

  /* ── Load Unified Leads Table ── */
  function loadLeads(page) {
    STATE.page = page || 1;
    var params = {
      page: STATE.page,
      per_page: 20,
      scope: STATE.scope,
      kpi: STATE.kpi,
      search: STATE.search,
      sort_by: STATE.sortBy,
      sort_dir: STATE.sortDir,
      status_id: $('#lmsFStatus').val() || STATE.statusId || '',
      user_id: $('#lmsFUser').val() || '',
      lead_source_id: $('#lmsFSource').val() || '',
      products_id: $('#lmsFProduct').val() || '',
      state_id: $('#lmsFState').val() || '',
      city_id: $('#lmsFCity').val() || '',
      from_date: $('#lmsFFrom').val() || '',
      to_date: $('#lmsFTo').val() || '',
    };

    $('#lmsLeadsBody').html('<tr><td colspan="10" class="text-center py-4 text-muted">Loading leads...</td></tr>');

    $.get(CFG.routes.leadsData, params, function (res) {
      var rows = res.data || [];
      var canReassign = !!(CFG.caps && CFG.caps.can_reassign);

      if (!rows.length) {
        $('#lmsLeadsBody').html('<tr><td colspan="10" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-4 d-block mb-1"></i>No leads match this filter.</td></tr>');
        $('#lmsLeadsMeta').text('Showing 0 leads');
        $('#lmsLeadsPagination').html('');
        return;
      }

      var html = rows.map(function (r) {
        var statusName = (r.status && r.status.status_name) ? r.status.status_name : 'Open';
        var statusId = r.status_id || (r.status && r.status.id) || '';
        var meta = getStatusMeta(statusName);
        var prospectName = (r.prospectus && r.prospectus.prospectus_name) ? r.prospectus.prospectus_name : (r.leads_name || '—');
        var leadTitle = r.leads_name && r.leads_name !== prospectName ? r.leads_name : '';
        var remarkText = (r.latest_remark && r.latest_remark.remark) ? r.latest_remark.remark : '';
        var shortRemark = remarkText.length > 36 ? remarkText.slice(0, 36) + '…' : (remarkText || 'Add remark');
        var ownerName = (r.user && r.user.name) ? r.user.name : 'Unassigned';
        var sourceName = (r.lead_source && r.lead_source.source_name) ? r.lead_source.source_name : '';
        var prodName = (r.product && r.product.product_name) ? r.product.product_name : '';
        var checked = STATE.selectedIds.has(r.id) ? ' checked' : '';
        var phoneClean = (r.contact_number || '').replace(/[^\d+]/g, '');

        return '<tr>'
          + (canReassign ? '<td><input type="checkbox" class="lms-lead-chk" value="' + r.id + '"' + checked + ' onchange="lmsToggleRowSelect(' + r.id + ', this.checked)"></td>' : '')
          + '<td>'
          + '<button type="button" class="lms-table-status-pill is-' + meta.key + '" style="background:' + meta.bg + ' !important; color:' + meta.text + ' !important; border-color:' + meta.border + ' !important;" onclick="lmsFilterByStatusChip(' + (statusId ? "'" + statusId + "'" : "''") + ')" title="Filter leads by ' + esc(statusName) + '">'
          + '<span class="st-dot" style="background:' + meta.color + ';"></span>'
          + '<span>' + esc(statusName) + '</span>'
          + '</button>'
          + '</td>'
          + '<td>'
          + '<a href="javascript:void(0)" onclick="lmsOpenDrawer(' + r.id + ')" class="fw-semibold text-decoration-none" style="color:#1D1E20;">' + esc(prospectName) + '</a>'
          + (leadTitle ? '<div class="small text-muted">' + esc(leadTitle) + '</div>' : '')
          + '</td>'
          + '<td><a href="javascript:void(0)" class="remark-link text-decoration-none" onclick="lmsOpenDrawer(' + r.id + ')" title="' + esc(remarkText) + '">' + esc(shortRemark) + '</a></td>'
          + '<td>' + fmtDateBadge(r.next_follow_up_date, 'amber') + '</td>'
          + '<td>'
          + '<div>' + esc(r.contact_person || '—') + '</div>'
          + (r.contact_number ? '<div class="small text-muted">' + esc(r.contact_number) + '</div>' : '')
          + '</td>'
          + '<td><span class="badge bg-light text-dark border fw-medium">' + esc(ownerName) + '</span></td>'
          + '<td>'
          + '<div class="small">' + esc(sourceName || '—') + '</div>'
          + (prodName ? '<div class="small text-muted">' + esc(prodName) + '</div>' : '')
          + '</td>'
          + '<td class="fw-semibold">' + (r.ticket_value ? '₹' + Number(r.ticket_value).toLocaleString('en-IN') : '—') + '</td>'
          + '<td style="text-align:right;">'
          + '<div class="lms-row-actions">'
          + '<button type="button" class="lms-ico-btn is-blue" onclick="lmsOpenDrawer(' + r.id + ')" title="Follow-up & Details"><i class="bi bi-chat-left-text"></i></button>'
          + (phoneClean ? '<a href="tel:' + esc(phoneClean) + '" class="lms-ico-btn is-green" title="Call"><i class="bi bi-telephone"></i></a>' : '')
          + (CFG.caps && CFG.caps.quotation ? '<a href="' + CFG.routes.quotePage + '?open_create=1&prospectus_id=' + (r.prospectus_id || '') + '" class="lms-ico-btn is-violet" title="Create Quotation"><i class="bi bi-file-earmark-plus"></i></a>' : '')
          + '</div>'
          + '</td>'
          + '</tr>';
      }).join('');

      $('#lmsLeadsBody').html(html);
      var from = res.from || 0;
      var to = res.to || 0;
      var total = res.total || 0;
      $('#lmsLeadsMeta').text('Showing ' + from + '–' + to + ' of ' + total + ' leads');
      renderPagination($('#lmsLeadsPagination'), res.current_page, res.last_page, loadLeads);
    }).fail(function () {
      $('#lmsLeadsBody').html('<tr><td colspan="10" class="text-center py-4 text-danger">Failed to load leads.</td></tr>');
    });
  }

  /* ── Bulk Selection & Reassign ── */
  window.lmsToggleRowSelect = function (id, checked) {
    if (checked) STATE.selectedIds.add(id);
    else STATE.selectedIds.delete(id);
    updateBulkBar();
  };

  window.lmsToggleSelectAll = function (el) {
    $('.lms-lead-chk').each(function () {
      var id = parseInt($(this).val(), 10);
      $(this).prop('checked', el.checked);
      if (el.checked) STATE.selectedIds.add(id);
      else STATE.selectedIds.delete(id);
    });
    updateBulkBar();
  };

  window.lmsClearSelection = function () {
    STATE.selectedIds.clear();
    $('#lmsSelectAll, .lms-lead-chk').prop('checked', false);
    updateBulkBar();
  };

  function updateBulkBar() {
    var count = STATE.selectedIds.size;
    $('#lmsSelectedCount').text(count);
    $('#lmsBulkBar').toggleClass('show', count > 0);
  }

  window.lmsExecuteBulkAssign = function () {
    var newUserId = $('#lmsBulkUserSelect').val();
    if (!newUserId) {
      toast('Please select an executive first.', 'error');
      return;
    }
    var ids = Array.from(STATE.selectedIds);
    $.post(CFG.routes.bulkReassign, {
      _token: CFG.csrfToken,
      lead_ids: ids,
      new_user_id: newUserId,
    }).done(function (res) {
      toast(res.message || 'Leads reassigned.');
      window.lmsClearSelection();
      loadLeadsSummary();
      loadLeads(STATE.page);
    }).fail(function (xhr) {
      toast((xhr.responseJSON && xhr.responseJSON.error) || 'Failed to reassign leads.', 'error');
    });
  };

  /* ── Right-Side Lead Action Drawer ── */
  window.lmsOpenDrawer = function (leadId) {
    $('#lmsDrawerBackdrop, #lmsLeadDrawer').addClass('open');
    $('#drawerLeadTitle').text('Loading...');
    $('#drawerLeadSub').text('');
    $('#drawerTimeline').html('<div class="text-muted small">Loading history...</div>');
    $('#drawerRemarkText').val('');

    $.get(CFG.routes.leadDetail + '/' + leadId + '/detail', function (res) {
      renderDrawer(res.record, res.quotations || []);
    }).fail(function () {
      toast('Could not load lead details.', 'error');
      window.lmsCloseDrawer();
    });
  };

  window.lmsCloseDrawer = function () {
    $('#lmsDrawerBackdrop, #lmsLeadDrawer').removeClass('open');
  };

  function renderDrawer(r, quotes) {
    if (!r) return;
    var title = (r.prospectus && r.prospectus.prospectus_name) ? r.prospectus.prospectus_name : (r.leads_name || 'Lead #' + r.id);
    var pid = r.prospectus_id || (r.prospectus && r.prospectus.id) || null;
    $('#drawerLeadTitle').text(title).data('prospectus-id', pid);
    var subParts = [];
    if (r.contact_person) subParts.push(r.contact_person);
    if (r.city && r.city.city_name) subParts.push(r.city.city_name);
    if (r.product && r.product.product_name) subParts.push(r.product.product_name);
    $('#drawerLeadSub').text(subParts.join(' • ') || 'Sales Lead');

    $('#drawerLeadId').val(r.id);
    $('#drawerStatusId').val(r.status_id || '');
    $('#drawerNextDate').val(r.next_follow_up_date ? String(r.next_follow_up_date).slice(0, 10) : '');
    $('#drawerTicketVal').val(r.ticket_value || '');
    $('#drawerOwnerBadge').text((r.user && r.user.name) ? r.user.name : 'Unassigned');
    $('#drawerReassignUser').val('');

    $('#drawerCreateQuoteBtn').attr('href', CFG.routes.quotePage + '?open_create=1&prospectus_id=' + (r.prospectus_id || ''));

    // Quick contact pills
    var pills = '';
    if (r.contact_number) {
      var clean = String(r.contact_number).replace(/[^\d+]/g, '');
      pills += '<a class="lms-contact-pill" href="tel:' + esc(clean) + '"><i class="bi bi-telephone-fill text-success"></i>' + esc(r.contact_number) + '</a>';
      pills += '<a class="lms-contact-pill" target="_blank" href="https://wa.me/' + esc(clean.replace(/^\+/, '')) + '"><i class="bi bi-whatsapp text-success"></i>WhatsApp</a>';
    }
    if (r.email) {
      pills += '<a class="lms-contact-pill" href="mailto:' + esc(r.email) + '"><i class="bi bi-envelope-fill text-primary"></i>' + esc(r.email) + '</a>';
    }
    $('#drawerQuickContacts').html(pills);

    // Linked Quotations
    if (quotes && quotes.length) {
      var qHtml = quotes.map(function (q) {
        return '<div class="d-flex align-items-center justify-content-between py-1 border-bottom">'
          + '<div><strong style="font-size:12.5px;">' + esc(q.quotation_number) + '</strong> <span class="badge bg-light text-dark border">v' + esc(q.version || 1) + '</span></div>'
          + '<div class="d-flex align-items-center gap-2">'
          + '<span class="small fw-semibold">₹' + Number(q.total_amount || 0).toLocaleString('en-IN') + '</span>'
          + '<a href="' + CFG.routes.quoteDownload + '/' + q.id + '/download" target="_blank" class="lms-ico-btn is-red" style="width:26px;height:26px;" title="PDF"><i class="bi bi-file-earmark-pdf"></i></a>'
          + '</div>'
          + '</div>';
      }).join('');
      $('#drawerQuotesList').html(qHtml);
      $('#drawerQuotesCard').show();
    } else {
      $('#drawerQuotesCard').hide();
    }

    // Remark Timeline
    var remarks = r.remarks || [];
    $('#drawerRemarksCount').text(remarks.length);
    if (!remarks.length) {
      $('#drawerTimeline').html('<div class="text-muted small">No remarks logged yet. Add the first one above!</div>');
    } else {
      var tHtml = remarks.map(function (rm) {
        return '<div class="lms-timeline-item">'
          + '<div class="lms-timeline-date"><i class="bi bi-calendar3 me-1"></i>' + esc(fmtDate(rm.remark_date)) + '</div>'
          + '<div class="lms-timeline-text">' + esc(rm.remark) + '</div>'
          + '</div>';
      }).join('');
      $('#drawerTimeline').html(tHtml);
    }
  }

  window.lmsSaveQuickFollowup = function (e) {
    e.preventDefault();
    var btn = $('#drawerSaveBtn');
    btn.prop('disabled', true);
    $.post(CFG.routes.quickFollowup, {
      _token: CFG.csrfToken,
      sales_record_id: $('#drawerLeadId').val(),
      status_id: $('#drawerStatusId').val(),
      next_follow_up_date: $('#drawerNextDate').val(),
      ticket_value: $('#drawerTicketVal').val(),
      remark: $('#drawerRemarkText').val(),
    }).done(function (res) {
      toast(res.message || 'Follow-up saved!');
      $('#drawerRemarkText').val('');
      if (res.record) renderDrawer(res.record, []);
      loadLeadsSummary();
      loadLeads(STATE.page);
    }).fail(function (xhr) {
      toast((xhr.responseJSON && xhr.responseJSON.message) || 'Failed to save follow-up.', 'error');
    }).always(function () {
      btn.prop('disabled', false);
    });
  };

  window.lmsDrawerReassign = function () {
    var newUserId = $('#drawerReassignUser').val();
    var leadId = $('#drawerLeadId').val();
    if (!newUserId || !leadId) return;
    $.post(CFG.routes.reassignSingle, {
      _token: CFG.csrfToken,
      lead_id: leadId,
      new_user_id: newUserId,
    }).done(function (res) {
      toast(res.message || 'Lead reassigned.');
      if (res.new_user_name) $('#drawerOwnerBadge').text(res.new_user_name);
      loadLeadsSummary();
      loadLeads(STATE.page);
    }).fail(function (xhr) {
      toast((xhr.responseJSON && xhr.responseJSON.error) || 'Reassign failed.', 'error');
    });
  };

  /* ── Add Lead & Add Prospectus (With Glossy Blur Stacking) ── */
  window.lmsOpenProspectusModal = function () {
    $('#lmsAddProspectusForm')[0].reset();
    $('#lmsAddLeadModal .blur-target').addClass('blur-active');

    // Auto-fill from Add Lead form if entered
    var leadName = $('#addLeadName').val();
    var contact = $('#addLeadContactPerson').val();
    var phone = $('#addLeadContactNumber').val();
    var email = $('#addLeadEmail').val();
    if (leadName && !$('#lmsAddProspectusForm input[name="prospectus_name"]').val()) {
      $('#lmsAddProspectusForm input[name="prospectus_name"]').val(leadName);
    }
    if (contact && !$('#lmsAddProspectusForm input[name="contact_person"]').val()) {
      $('#lmsAddProspectusForm input[name="contact_person"]').val(contact);
    }
    if (phone && !$('#lmsAddProspectusForm input[name="contact_number"]').val()) {
      $('#lmsAddProspectusForm input[name="contact_number"]').val(phone);
    }
    if (email && !$('#lmsAddProspectusForm input[name="email"]').val()) {
      $('#lmsAddProspectusForm input[name="email"]').val(email);
    }

    var modalEl = document.getElementById('lmsAddProspectusModal');
    var modalInst = bootstrap.Modal.getOrCreateInstance(modalEl);
    modalInst.show();
  };

  // Restore blur & body scroll on hide
  $(document).on('hidden.bs.modal', '#lmsAddProspectusModal', function () {
    $('#lmsAddLeadModal .blur-target').removeClass('blur-active');
    if ($('#lmsAddLeadModal').hasClass('show')) {
      $('body').addClass('modal-open');
    }
  });

  window.lmsSubmitProspectus = function (e) {
    e.preventDefault();
    var btn = $('#lmsSaveProspectBtn');
    btn.prop('disabled', true);
    var data = $('#lmsAddProspectusForm').serialize() + '&_token=' + encodeURIComponent(CFG.csrfToken);
    $.post(CFG.routes.saveProspectus, data).done(function (res) {
      toast('Prospect created successfully!');
      var modalInst = bootstrap.Modal.getInstance(document.getElementById('lmsAddProspectusModal'));
      if (modalInst) modalInst.hide();
      $('#lmsAddLeadModal .blur-target').removeClass('blur-active');
      var newId = (res && res.data && res.data.id) ? res.data.id : (res && res.id ? res.id : null);
      loadProspectusList(newId);
    }).fail(function (xhr) {
      toast((xhr.responseJSON && xhr.responseJSON.message) || 'Failed to create prospect.', 'error');
    }).always(function () {
      btn.prop('disabled', false);
    });
  };

  window.lmsSubmitAddLead = function (e) {
    e.preventDefault();
    var btn = $('#lmsAddLeadSubmitBtn');
    btn.prop('disabled', true);
    var data = $('#lmsAddLeadForm').serialize() + '&_token=' + encodeURIComponent(CFG.csrfToken);
    $.post(CFG.routes.saveLead, data).done(function () {
      toast('New lead added!');
      bootstrap.Modal.getInstance(document.getElementById('lmsAddLeadModal')).hide();
      $('#lmsAddLeadForm')[0].reset();
      loadLeadsSummary();
      loadLeads(1);
    }).fail(function (xhr) {
      toast((xhr.responseJSON && xhr.responseJSON.message) || 'Could not save lead. Please check required fields.', 'error');
    }).always(function () {
      btn.prop('disabled', false);
    });
  };

  /* ── TAB 2: EXTERNAL LEADS (Active + Junk) ── */
  window.lmsSwitchExtMode = function (mode) {
    STATE.extMode = mode;
    $('.lms-scope-pill[data-ext-mode]').removeClass('active');
    $('.lms-scope-pill[data-ext-mode="' + mode + '"]').addClass('active');
    syncLmsSidebarActive();
    window.lmsLoadExternal(1);
  };

  window.lmsCopyWebhook = function () {
    if (!CFG.webhookUrl) return;
    navigator.clipboard.writeText(CFG.webhookUrl).then(function () {
      toast('IndiaMART Webhook URL copied!');
    });
  };

  window.lmsLoadExternal = function (page) {
    STATE.extPage = page || 1;
    var url = STATE.extMode === 'junk' ? CFG.routes.extJunkFetch : CFG.routes.extFetch;
    var search = $('#lmsExtSearch').val() || '';
    $('#lmsExtBody').html('<tr><td colspan="7" class="text-center py-4 text-muted">Loading...</td></tr>');

    $.get(url, { page: STATE.extPage, per_page: 15, search: search }, function (res) {
      var rows = res.data || [];
      if (STATE.extMode === 'active') {
        $('#tabBadgeExternal').text(res.total || 0).show();
      }
      if (!rows.length) {
        $('#lmsExtBody').html('<tr><td colspan="7" class="text-center py-5 text-muted">No ' + STATE.extMode + ' inquiries found.</td></tr>');
        $('#lmsExtMeta').text('Showing 0 inquiries');
        $('#lmsExtPagination').html('');
        return;
      }

      var html = rows.map(function (r) {
        var actions = '';
        if (STATE.extMode === 'active') {
          actions = '<button type="button" class="lms-ico-btn is-blue" onclick="lmsOpenExtAssign(' + r.id + ')" title="Assign & Convert"><i class="bi bi-person-plus"></i></button>'
            + '<button type="button" class="lms-ico-btn is-red" onclick="lmsOpenExtJunk(' + r.id + ')" title="Mark Junk"><i class="bi bi-trash"></i></button>';
        } else {
          actions = '<button type="button" class="lms-ico-btn is-green" onclick="lmsExtRestore(' + r.id + ')" title="Restore to Active"><i class="bi bi-arrow-counterclockwise"></i></button>'
            + '<button type="button" class="lms-ico-btn is-red" onclick="lmsExtDelete(' + r.id + ')" title="Delete Permanently"><i class="bi bi-x-lg"></i></button>';
        }
        return '<tr>'
          + '<td>' + fmtDateBadge(r.query_time || r.created_at, 'blue') + '</td>'
          + '<td><div class="fw-semibold">' + esc(r.sender_name || '—') + '</div><div class="small text-muted">' + esc(r.sender_company || '') + '</div></td>'
          + '<td><div>' + esc(r.sender_mobile || '—') + '</div><div class="small text-muted">' + esc(r.sender_email || '') + '</div></td>'
          + '<td><div>' + esc(r.query_product_name || r.subject || '—') + '</div></td>'
          + '<td class="small" style="max-width:220px; overflow:hidden; text-overflow:ellipsis;">' + esc(r.latest_remark || r.junk_reason || r.query_message || '—') + '</td>'
          + '<td>' + esc(r.sender_city || '—') + '</td>'
          + '<td style="text-align:right;"><div class="lms-row-actions">' + actions + '</div></td>'
          + '</tr>';
      }).join('');

      $('#lmsExtBody').html(html);
      $('#lmsExtMeta').text('Showing ' + rows.length + ' of ' + (res.total || rows.length) + ' inquiries');
      renderPagination($('#lmsExtPagination'), res.current_page, res.last_page, window.lmsLoadExternal);
    });
  };

  window.lmsOpenExtAssign = function (id) {
    $('#extAssignLeadId').val(id);
    new bootstrap.Modal(document.getElementById('lmsExtAssignModal')).show();
  };

  window.lmsConfirmExtAssign = function () {
    var userId = $('#extAssignUserId').val();
    if (!userId) { toast('Select an executive first.', 'error'); return; }
    $.post(CFG.routes.extAssign, {
      _token: CFG.csrfToken,
      lead_id: $('#extAssignLeadId').val(),
      user_id: userId,
    }).done(function () {
      toast('External lead assigned & converted to Sales Lead!');
      bootstrap.Modal.getInstance(document.getElementById('lmsExtAssignModal')).hide();
      window.lmsLoadExternal(STATE.extPage);
      loadLeadsSummary();
    }).fail(function () { toast('Failed to assign lead.', 'error'); });
  };

  window.lmsOpenExtJunk = function (id) {
    $('#extJunkLeadId').val(id);
    $('#extJunkReason').val('');
    new bootstrap.Modal(document.getElementById('lmsExtJunkModal')).show();
  };

  window.lmsConfirmExtJunk = function () {
    $.post(CFG.routes.extJunk, {
      _token: CFG.csrfToken,
      lead_id: $('#extJunkLeadId').val(),
      reason: $('#extJunkReason').val() || 'Marked as junk',
    }).done(function () {
      toast('Moved to Junk.');
      bootstrap.Modal.getInstance(document.getElementById('lmsExtJunkModal')).hide();
      window.lmsLoadExternal(STATE.extPage);
    }).fail(function () { toast('Failed to mark junk.', 'error'); });
  };

  window.lmsExtRestore = function (id) {
    $.post(CFG.routes.extRestore, { _token: CFG.csrfToken, lead_id: id }).done(function () {
      toast('Lead restored to Active!');
      window.lmsLoadExternal(STATE.extPage);
    });
  };

  window.lmsExtDelete = function (id) {
    if (!confirm('Permanently delete this junk lead?')) return;
    $.post(CFG.routes.extDelete, { _token: CFG.csrfToken, lead_id: id }).done(function () {
      toast('Deleted permanently.');
      window.lmsLoadExternal(STATE.extPage);
    });
  };

  /* ── TAB 3: QUOTATIONS ── */
  window.lmsLoadQuotations = function (page) {
    STATE.quotePage = page || 1;
    var search = $('#lmsQuoteSearch').val() || '';
    $('#lmsQuoteBody').html('<tr><td colspan="7" class="text-center py-4 text-muted">Loading quotations...</td></tr>');

    $.get(CFG.routes.quoteList, { page: STATE.quotePage, search: search }, function (res) {
      var rows = res.data || [];
      var total = res.total || rows.length;
      $('#lmsQuoteTotalCount').text(total);
      $('#tabBadgeQuotations').text(total).show();
      $('#lmsQuotePageCount').text(rows.length);

      var sum = rows.reduce(function (acc, q) { return acc + (Number(q.total_amount) || 0); }, 0);
      $('#lmsQuoteTotalVal').text('₹' + Math.round(sum).toLocaleString('en-IN'));

      if (!rows.length) {
        $('#lmsQuoteBody').html('<tr><td colspan="7" class="text-center py-5 text-muted">No quotations found.</td></tr>');
        $('#lmsQuoteMeta').text('Showing 0 quotations');
        $('#lmsQuotePagination').html('');
        return;
      }

      var html = rows.map(function (q) {
        var party = q.customer_name || (q.customer && q.customer.name) || (q.prospectus && q.prospectus.prospectus_name) || '—';
        var exec = (q.user && q.user.name) || q.executive_name || '—';
        var pdfUrl = q.file_url || (CFG.routes.quoteDownload + '/' + q.id + '/download');
        var qNo = esc(q.quotation_number || '');
        return '<tr>'
          + '<td class="fw-semibold" style="color:#1D74F9;">' + qNo + '</td>'
          + '<td>' + esc(party) + '</td>'
          + '<td>' + esc(exec) + '</td>'
          + '<td class="fw-semibold">₹' + Number(q.total_amount || 0).toLocaleString('en-IN') + '</td>'
          + '<td><span class="badge bg-light text-dark border">v' + esc(q.version || 1) + '</span></td>'
          + '<td>' + fmtDateBadge(q.created_at, 'slate') + '</td>'
          + '<td style="text-align:right;">'
          + '<div class="lms-row-actions">'
          + '<a href="' + esc(pdfUrl) + '" target="_blank" class="lms-ico-btn is-red" title="Download PDF"><i class="bi bi-file-earmark-pdf"></i></a>'
          + '<button type="button" class="lms-ico-btn is-blue" onclick="openReviseQuotationModal(\'' + qNo + '\')" title="Revise"><i class="bi bi-pencil-square"></i></button>'
          + '<button type="button" class="lms-ico-btn is-violet" onclick="openRevisionHistoryModal(' + q.id + ', \'' + qNo + '\')" title="Revision History"><i class="bi bi-clock-history"></i></button>'
          + '</div>'
          + '</td>'
          + '</tr>';
      }).join('');

      $('#lmsQuoteBody').html(html);
      $('#lmsQuoteMeta').text('Showing ' + rows.length + ' of ' + total + ' quotations');
      renderPagination($('#lmsQuotePagination'), res.current_page, res.last_page, window.lmsLoadQuotations);
    });
  };

  /* ── Quotation Modal & Calculator Engine ── */
  var qModalCustomers = null;
  var qModalProspects = null;
  var qModalProducts = null;
  var qModalTerms = '';
  var qActiveRevisionNo = null;
  var qGlobalDiscType = 'percentage';
  var qRowSeq = 0;

  function qRound2(num) {
    return Math.round((Number(num) || 0) * 100) / 100;
  }

  function ensureModalResources() {
    var def = $.Deferred();
    var calls = [];
    if (!qModalCustomers) {
      calls.push($.get(CFG.routes.quoteCustomers, function (res) { qModalCustomers = res || []; }));
    }
    if (!qModalProspects) {
      calls.push($.get(CFG.routes.quoteProspects, function (res) { qModalProspects = res || []; }));
    }
    if (!qModalProducts) {
      calls.push($.get(CFG.routes.quoteProducts, function (res) { qModalProducts = res || []; }));
    }
    if (!qModalTerms && CFG.routes.quotePaymentTerms) {
      calls.push($.get(CFG.routes.quotePaymentTerms, function (res) {
        if (typeof res === 'string') qModalTerms = res;
        else if (res && res.terms) qModalTerms = res.terms;
      }));
    }
    if (calls.length) {
      $.when.apply($, calls).always(function () { def.resolve(); });
    } else {
      def.resolve();
    }
    return def.promise();
  }

  function syncCustomerDropdown(type, preselectId) {
    var list = (type === 'customer') ? (qModalCustomers || []) : (qModalProspects || []);
    var lbl = (type === 'customer') ? 'Customer' : 'Prospect';
    $('#q_customer_lbl').html(lbl + ' <span class="text-danger">*</span>');
    var opts = '<option value="">Select ' + lbl + '</option>';
    list.forEach(function (item) {
      var id = item.id;
      var name = (type === 'customer') ? (item.name || item.customer_name || 'Customer #' + id) : (item.prospectus_name || item.name || 'Prospect #' + id);
      var sel = (preselectId && String(preselectId) === String(id)) ? ' selected' : '';
      opts += '<option value="' + id + '"' + sel + '>' + esc(name) + '</option>';
    });
    $('#q_customer_id').html(opts);
  }

  $('#q_customer_type').on('change', function () {
    syncCustomerDropdown($(this).val());
  });

  window.addModalProductRow = function (prefill) {
    var rowId = 'qm_prod_' + (++qRowSeq);
    var opts = '<option value="">Select Product</option>';
    (qModalProducts || []).forEach(function (p) {
      var sel = (prefill && String(prefill.product_id) === String(p.id)) ? ' selected' : '';
      opts += '<option value="' + p.id + '"' + sel + ' data-price="' + (p.price || 0) + '">' + esc(p.product_name) + '</option>';
    });

    var qty = (prefill && prefill.quantity !== undefined) ? prefill.quantity : 1;
    var unit = (prefill && prefill.unit) ? prefill.unit : 'Nos';
    var price = (prefill && prefill.price !== undefined) ? prefill.price : 0;
    var disc = (prefill && prefill.discount !== undefined) ? prefill.discount : 0;
    var discType = (prefill && prefill.discount_type) ? prefill.discount_type : 'percentage';
    var remark = (prefill && prefill.remark) ? prefill.remark : '';

    var html = '<div class="q-product-card p-3 mb-2" id="' + rowId + '" style="background:#FFFFFF; border:1px solid #DCE4F5; border-radius:10px;">'
      + '<div class="row g-2 align-items-end">'
      + '<div class="col-md-4">'
      + '<label class="form-label-modern mb-1" style="font-size:11.5px;">Product <span class="text-danger">*</span></label>'
      + '<select class="form-select form-control-modern q-product-select" onchange="onProductSelectChange(this)">' + opts + '</select>'
      + '</div>'
      + '<div class="col-md-2 col-6">'
      + '<label class="form-label-modern mb-1" style="font-size:11.5px;">Qty</label>'
      + '<input type="number" class="form-control form-control-modern text-center q-row-qty" step="0.01" min="0" value="' + esc(qty) + '" oninput="updateModalTotals()">'
      + '</div>'
      + '<div class="col-md-2 col-6">'
      + '<label class="form-label-modern mb-1" style="font-size:11.5px;">Unit</label>'
      + '<input type="text" class="form-control form-control-modern q-row-unit" value="' + esc(unit) + '">'
      + '</div>'
      + '<div class="col-md-3 col-6">'
      + '<label class="form-label-modern mb-1" style="font-size:11.5px;">Rate (₹)</label>'
      + '<input type="number" class="form-control form-control-modern text-end q-row-price" step="0.01" min="0" value="' + esc(price) + '" oninput="updateModalTotals()">'
      + '</div>'
      + '<div class="col-md-1 col-6 d-flex justify-content-end">'
      + '<button type="button" class="btn btn-outline-danger btn-sm" onclick="removeModalProductRow(this)" title="Remove item" style="height:36px; width:36px; border-radius:8px;"><i class="bi bi-trash"></i></button>'
      + '</div>'
      + '</div>'
      + '<div class="row g-2 mt-1">'
      + '<div class="col-md-8">'
      + '<input type="text" class="form-control form-control-modern q-row-remark" placeholder="Item description / specification (optional)" value="' + esc(remark) + '" style="font-size:12px;">'
      + '</div>'
      + '<div class="col-md-4">'
      + '<div class="input-group input-group-sm">'
      + '<span class="input-group-text bg-light border-end-0" style="font-size:11px;">Total ₹</span>'
      + '<input type="text" class="form-control form-control-modern text-end fw-semibold q-row-amount" readonly value="0.00" style="background:#F8FAFD;">'
      + '</div>'
      + '</div>'
      + '</div>'
      + '</div>';

    $('#qProductsContainer').append(html);
    window.updateModalTotals();
  };

  window.onProductSelectChange = function (sel) {
    var $opt = $(sel).find(':selected');
    var price = parseFloat($opt.data('price')) || 0;
    var $card = $(sel).closest('.q-product-card');
    if (price && (!parseFloat($card.find('.q-row-price').val()) || parseFloat($card.find('.q-row-price').val()) === 0)) {
      $card.find('.q-row-price').val(price);
    }
    window.updateModalTotals();
  };

  window.removeModalProductRow = function (btn) {
    $(btn).closest('.q-product-card').remove();
    if ($('#qProductsContainer .q-product-card').length === 0) {
      window.addModalProductRow();
    }
    window.updateModalTotals();
  };

  window.computeModalTotals = function () {
    var products = [];
    var subtotal = 0;

    $('#qProductsContainer .q-product-card').each(function () {
      var $row = $(this);
      var productId = $row.find('.q-product-select').val();
      var price = parseFloat($row.find('.q-row-price').val() || 0) || 0;
      var qty = parseFloat($row.find('.q-row-qty').val() || 0) || 0;
      var unit = ($row.find('.q-row-unit').val() || 'Nos').trim();
      var remark = $row.find('.q-row-remark').val() || '';

      var rowTotal = qRound2(price * qty);
      $row.find('.q-row-amount').val(rowTotal.toFixed(2));

      if (productId) {
        subtotal = qRound2(subtotal + rowTotal);
        products.push({
          product_id: productId,
          price: price,
          quantity: qty,
          unit: unit || 'Nos',
          remark: remark,
          discount: 0,
          discount_type: 'percentage',
          total: rowTotal
        });
      }
    });

    var discInput = parseFloat($('#q_discount').val() || 0) || 0;
    var discount = (qGlobalDiscType === 'percentage') ? qRound2(subtotal * (discInput / 100)) : qRound2(discInput);
    if (discount > subtotal) discount = subtotal;

    var taxable = qRound2(subtotal - discount);
    var gst = qRound2(taxable * 0.18);
    var grandTotal = qRound2(taxable + gst);

    return {
      products: products,
      subtotal: subtotal,
      discount: discount,
      globalDiscInput: discInput,
      taxable: taxable,
      gst: gst,
      total: grandTotal
    };
  };

  window.updateModalTotals = function () {
    var t = window.computeModalTotals();
    $('#q-preview-subtotal').text('₹ ' + t.subtotal.toFixed(2));
    $('#q-preview-discount').text('₹ ' + t.discount.toFixed(2));
    $('#q-preview-taxable').text('₹ ' + t.taxable.toFixed(2));
    $('#q-preview-gst').text('₹ ' + t.gst.toFixed(2));
    $('#q-preview-total').text('₹ ' + t.total.toFixed(2));
  };

  window.setGlobalDiscType = function (type, btn) {
    qGlobalDiscType = type;
    $('#qGlobalDiscToggle button').removeClass('active btn-primary').addClass('btn-outline-primary');
    $(btn).addClass('active btn-primary').removeClass('btn-outline-primary');
    window.updateModalTotals();
  };

  function resetQuotationModalForm() {
    qActiveRevisionNo = null;
    qGlobalDiscType = 'percentage';
    $('#qModalAlert').addClass('d-none').empty();
    $('#quotationModalTitle').text('Create Quotation');
    $('#quotationRevBadge').hide();
    $('#qSaveBtn').prop('disabled', false).html('<i class="bi bi-check2-circle"></i> Save Quotation');
    $('#q_customer_type').val('');
    $('#q_customer_id').html('<option value="">Select Customer / Prospect</option>');
    $('#q_subject').val('');
    $('#qProductsContainer').empty();
    $('#q_discount').val('0');
    $('#qGlobalDiscToggle button[data-disc-type="percentage"]').addClass('active btn-primary').removeClass('btn-outline-primary');
    $('#qGlobalDiscToggle button[data-disc-type="fixed"]').removeClass('active btn-primary').addClass('btn-outline-primary');
    $('#q_payment_terms').val(qModalTerms || '');
    window.updateModalTotals();
  }

  window.openCreateQuotationModal = function (preselectedId, preselectedType) {
    ensureModalResources().always(function () {
      resetQuotationModalForm();
      if (preselectedType && preselectedId) {
        $('#q_customer_type').val(preselectedType);
        syncCustomerDropdown(preselectedType, preselectedId);
      }
      window.addModalProductRow();
      bootstrap.Modal.getOrCreateInstance(document.getElementById('quotationModal')).show();
    });
  };

  window.openReviseQuotationModal = function (quoteNo) {
    ensureModalResources().always(function () {
      resetQuotationModalForm();
      qActiveRevisionNo = quoteNo;
      $('#quotationModalTitle').text('Revise Quotation');
      $('#quotationRevBadge').text('Revision • ' + quoteNo).show();
      $('#qSaveBtn').html('<i class="bi bi-check2-circle"></i> Save Revision');

      bootstrap.Modal.getOrCreateInstance(document.getElementById('quotationModal')).show();

      $.get(CFG.routes.quoteShow + '/' + encodeURIComponent(quoteNo), function (resp) {
        if (!resp || !resp.quotation) {
          toast('Quotation data not found.', 'error');
          return;
        }
        var q = resp.quotation;
        var custType = q.customer_id ? 'customer' : 'prospect';
        var entityId = q.customer_id || q.prospectus_id;
        $('#q_customer_type').val(custType);
        syncCustomerDropdown(custType, entityId);

        $('#q_subject').val(q.subject || '');
        if (q.discount !== undefined && q.discount !== null) {
          $('#q_discount').val(q.discount);
        }
        if (q.global_discount_type) {
          window.setGlobalDiscType(q.global_discount_type, $('#qGlobalDiscToggle button[data-disc-type="' + q.global_discount_type + '"]')[0]);
        }
        if (q.payment_terms) {
          $('#q_payment_terms').val(q.payment_terms);
        }

        $('#qProductsContainer').empty();
        var prods = resp.products || (q.details && q.details.products) || [];
        if (prods.length) {
          prods.forEach(function (p) { window.addModalProductRow(p); });
        } else {
          window.addModalProductRow();
        }
        window.updateModalTotals();
      }).fail(function () {
        toast('Failed to load quotation details.', 'error');
      });
    });
  };

  window.openRevisionHistoryModal = function (quoteId, quoteNo) {
    $('#revQuoteNo').text(quoteNo);
    $('#revBody').html('<tr><td colspan="4" class="text-center py-4 text-muted">Loading revisions...</td></tr>');
    bootstrap.Modal.getOrCreateInstance(document.getElementById('revisionModal')).show();

    $.get(CFG.routes.quoteRevisions + '/' + quoteId + '/revisions', function (resp) {
      var rows = (resp && resp.data) ? resp.data : (resp || []);
      if (!rows.length) {
        $('#revBody').html('<tr><td colspan="4" class="text-center py-4 text-muted">No revisions found.</td></tr>');
        return;
      }
      var html = rows.map(function (r, idx) {
        var v = r.version_number || (idx + 1);
        var previewUrl = CFG.routes.quoteRevisionPreview + '/' + r.id;
        var downloadUrl = CFG.routes.quoteDownload + '/' + r.quotation_id + '/download';
        return '<tr>'
          + '<td style="padding:10px 16px;">' + (idx + 1) + '</td>'
          + '<td style="padding:10px 16px;"><span class="badge bg-light text-dark border">v' + v + '</span></td>'
          + '<td style="padding:10px 16px;">' + fmtDateBadge(r.created_at, 'slate') + '</td>'
          + '<td style="padding:10px 16px; text-align:right;">'
          + '<div class="d-inline-flex gap-2">'
          + '<a href="' + previewUrl + '" target="_blank" class="lms-btn-outline" style="height:28px; padding:0 10px; font-size:11.5px;"><i class="bi bi-eye"></i> Preview</a>'
          + '<a href="' + downloadUrl + '" target="_blank" class="lms-btn-gradient" style="height:28px; padding:0 10px; font-size:11.5px;"><i class="bi bi-download"></i> PDF</a>'
          + '</div>'
          + '</td>'
          + '</tr>';
      }).join('');
      $('#revBody').html(html);
    }).fail(function () {
      $('#revBody').html('<tr><td colspan="4" class="text-center py-4 text-danger">Failed to load revisions.</td></tr>');
    });
  };

  window.saveModalQuotation = function () {
    $('#qModalAlert').addClass('d-none').empty();
    var custType = $('#q_customer_type').val();
    var custId = $('#q_customer_id').val();
    var totals = window.computeModalTotals();

    if (!custType || !custId) {
      $('#qModalAlert').removeClass('d-none').text('Please select Customer Type and Customer / Prospect.');
      return;
    }
    if (!totals.products.length) {
      $('#qModalAlert').removeClass('d-none').text('Please add at least one product.');
      return;
    }

    var $btn = $('#qSaveBtn');
    $btn.prop('disabled', true).html('<i class="bi bi-arrow-repeat spin"></i> Saving...');

    var submitPayload = function (quoteNo) {
      var payload = {
        quotation_number: quoteNo,
        customer_type: custType,
        customer_id: custId,
        subject: $('#q_subject').val(),
        products: totals.products,
        discount: totals.globalDiscInput,
        global_discount_type: qGlobalDiscType,
        total_amount: totals.total,
        payment_terms: $('#q_payment_terms').val(),
        show_payment_terms: true,
        status: 'Draft'
      };

      $.ajax({
        url: CFG.routes.quoteStore,
        type: 'POST',
        data: JSON.stringify(payload),
        contentType: 'application/json',
        headers: { 'X-CSRF-TOKEN': CFG.csrfToken },
        success: function (res) {
          var modalInst = bootstrap.Modal.getInstance(document.getElementById('quotationModal'));
          if (modalInst) modalInst.hide();
          toast(qActiveRevisionNo ? 'Quotation revised successfully!' : 'Quotation created successfully!');
          if (res && res.data && res.data.file_url) {
            window.open(res.data.file_url, '_blank');
          }
          window.lmsLoadQuotations(1);
        },
        error: function (xhr) {
          var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to save quotation.';
          $('#qModalAlert').removeClass('d-none').text(msg);
        },
        complete: function () {
          $btn.prop('disabled', false).html('<i class="bi bi-check2-circle"></i> ' + (qActiveRevisionNo ? 'Save Revision' : 'Save Quotation'));
        }
      });
    };

    if (qActiveRevisionNo) {
      submitPayload(qActiveRevisionNo);
    } else {
      $.get(CFG.routes.quoteGenNumber, function (res) {
        var num = (res && res.quotation_number) ? res.quotation_number : ('QTN-' + Date.now());
        submitPayload(num);
      }).fail(function () {
        submitPayload('QTN-' + Date.now());
      });
    }
  };

  window.lmsDrawerCreateQuote = function (e) {
    if (e) e.preventDefault();
    var prospectId = $('#drawerLeadTitle').data('prospectus-id') || null;
    window.lmsCloseDrawer();
    window.lmsSwitchTab('quotations');
    window.openCreateQuotationModal(prospectId, 'prospect');
  };

  /* ── Add Invoice Modal Engine ── */
  var invCustomersLoaded = false;
  function loadInvoiceResources() {
    if (invCustomersLoaded) return;
    invCustomersLoaded = true;

    // Load customers with pre-joined details
    $.get(CFG.routes.quoteCustomers, function (list) {
      var opts = '<option value="">Select Customer</option>';
      (list || []).forEach(function (c) {
        var name = c.name || c.customer_name || 'Customer #' + c.id;
        var co = c.company_name || c.company || '';
        opts += '<option value="' + c.id + '"'
          + ' data-name="' + esc(name) + '"'
          + ' data-company="' + esc(co) + '"'
          + ' data-email="' + esc(c.email || '') + '"'
          + ' data-phone="' + esc(c.phone || c.contact_number || '') + '"'
          + ' data-address="' + esc(c.address || '') + '">'
          + esc(name) + (co ? ' (' + esc(co) + ')' : '')
          + '</option>';
      });
      $('#invoice_customer_id').html(opts);
    });

    // Load products
    $.get(CFG.routes.payProducts || CFG.routes.quoteProducts, function (list) {
      var opts = '<option value="">Select Product</option>';
      (list || []).forEach(function (p) {
        opts += '<option value="' + p.id + '">' + esc(p.product_name) + '</option>';
      });
      $('#invoice_product_id').html(opts);
    });
  }

  $(document).on('show.bs.modal', '#addInvoiceModal', function () {
    loadInvoiceResources();
  });

  $('#invoice_customer_id').on('change', function () {
    var $opt = $(this).find(':selected');
    if ($opt.val()) {
      $('#invoice_lead_name').val($opt.data('name') || '');
      $('#invoice_company_name').val($opt.data('company') || '');
      $('#invoice_email').val($opt.data('email') || '');
      $('#invoice_phone').val($opt.data('phone') || '');
      $('#invoice_address').val($opt.data('address') || '');
    } else {
      $('#invoice_lead_name, #invoice_company_name, #invoice_email, #invoice_phone, #invoice_address').val('');
    }
  });

  window.lmsSubmitAddInvoice = function (e) {
    e.preventDefault();
    var btn = $('#invoiceSubmitBtn');
    btn.prop('disabled', true).text('Creating...');

    var payload = {
      _token: CFG.csrfToken,
      invoice_number: $('#invoice_number').val(),
      customer_id: $('#invoice_customer_id').val(),
      product_id: $('#invoice_product_id').val(),
      sales_record_id: null,
      amount: $('#invoice_amount').val(),
      due_date: $('#invoice_due_date').val(),
      notes: $('#invoice_notes').val()
    };

    $.post(CFG.routes.invoicesStore, payload).done(function (res) {
      bootstrap.Modal.getInstance(document.getElementById('addInvoiceModal')).hide();
      $('#addInvoiceForm')[0].reset();
      toast('Invoice created successfully! #' + (res.invoice_number || ''));
      window.lmsLoadPayments(1);
    }).fail(function (xhr) {
      var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Error creating invoice';
      toast(msg, 'error');
    }).always(function () {
      btn.prop('disabled', false).html('<i class="bi bi-check2"></i> Add Invoice');
    });
  };

  /* ── TAB 4: PAYMENT FOLLOWUP ── */
  window.lmsLoadPayments = function (page) {
    STATE.payPage = page || 1;
    var search = $('#lmsPaySearch').val() || '';

    $.get(CFG.routes.payStats, function (st) {
      $('#lmsPayTotalInv').text(st.total_invoices || 0);
      $('#lmsPayPendingInv').text(st.pending_invoices || 0);
      $('#lmsPayPaidInv').text(st.paid_invoices || 0);
    });

    $('#lmsPayBody').html('<tr><td colspan="5" class="text-center py-4 text-muted">Loading payment followups...</td></tr>');
    $.post(CFG.routes.payFilter + '?page=' + STATE.payPage, {
      _token: CFG.csrfToken,
      search: search,
    }, function (res) {
      var rows = res.data || [];
      if (!rows.length) {
        $('#lmsPayBody').html('<tr><td colspan="5" class="text-center py-5 text-muted">No payment followups found.</td></tr>');
        $('#lmsPayMeta').text('Showing 0 customers');
        $('#lmsPayPagination').html('');
        return;
      }

      var html = rows.map(function (r) {
        return '<tr>'
          + '<td>' + fmtDateBadge(r.next_followup_date, 'amber') + '</td>'
          + '<td><div class="fw-semibold">' + esc(r.name || r.company_name || '—') + '</div><div class="small text-muted">' + esc(r.company_name || '') + '</div></td>'
          + '<td><div>' + esc(r.phone || '—') + '</div><div class="small text-muted">' + esc(r.email || '') + '</div></td>'
          + '<td><span class="badge bg-light text-dark border">' + esc(r.total_invoices_count || 0) + ' invoices</span></td>'
          + '<td style="text-align:right;">'
          + '<a href="' + CFG.routes.invoicesBase + '/' + r.id + '" class="lms-btn-outline" style="height:30px; padding:0 12px; font-size:12px;">'
          + '<i class="bi bi-receipt"></i> View Invoices'
          + '</a>'
          + '</td>'
          + '</tr>';
      }).join('');

      $('#lmsPayBody').html(html);
      $('#lmsPayMeta').text('Showing ' + rows.length + ' of ' + (res.total || rows.length) + ' customers');
      renderPagination($('#lmsPayPagination'), res.current_page, res.last_page, window.lmsLoadPayments);
    });
  };

  /* ── Init & Event Bindings ── */
  $(function () {
    loadFilterOptions();
    loadProspectusList();
    loadLeadsSummary();
    loadLeads(1);
    syncLmsSidebarActive();

    if (STATE.activeTab !== 'leads') {
      window.lmsSwitchTab(STATE.activeTab);
    }

    // Debounced searches
    var leadTimer, extTimer, quoteTimer, payTimer;
    $('#lmsLeadSearch').on('input', function () {
      clearTimeout(leadTimer);
      STATE.search = $(this).val().trim();
      leadTimer = setTimeout(function () { loadLeads(1); }, 300);
    });

    $('#lmsExtSearch').on('input', function () {
      clearTimeout(extTimer);
      extTimer = setTimeout(function () { window.lmsLoadExternal(1); }, 300);
    });

    $('#lmsQuoteSearch').on('input', function () {
      clearTimeout(quoteTimer);
      quoteTimer = setTimeout(function () { window.lmsLoadQuotations(1); }, 300);
    });

    $('#lmsPaySearch').on('input', function () {
      clearTimeout(payTimer);
      payTimer = setTimeout(function () { window.lmsLoadPayments(1); }, 300);
    });

    // Dependent State -> City dropdown
    $('#lmsFState').on('change', function () {
      var sid = $(this).val();
      if (!sid) {
        $('#lmsFCity').html('<option value="">All Cities</option>');
        return;
      }
      $.get(CFG.routes.citiesByState + '/' + sid, function (cities) {
        var html = '<option value="">All Cities</option>';
        (cities || []).forEach(function (c) {
          html += '<option value="' + c.id + '">' + esc(c.city_name) + '</option>';
        });
        $('#lmsFCity').html(html);
      });
    });

    // Auto-fill contact details when Prospect selected in Add Lead modal
    $('#addLeadProspectus').on('change', function () {
      var pid = $(this).val();
      if (!pid) return;
      $.get(CFG.routes.fillProspectus + '/' + pid, function (p) {
        if (!p) return;
        if (p.prospectus_name && !$('#addLeadName').val()) $('#addLeadName').val(p.prospectus_name);
        if (p.contact_person) $('#addLeadContactPerson').val(p.contact_person);
        if (p.contact_number) $('#addLeadContactNumber').val(p.contact_number);
        if (p.email) $('#addLeadEmail').val(p.email);
      });
    });

    // Initialize Status Column Dropdown with fixed Popper strategy to float over scrollbars
    var statusBtn = document.getElementById('lmsStatusFilterBtn');
    if (statusBtn && typeof bootstrap !== 'undefined' && bootstrap.Dropdown) {
      new bootstrap.Dropdown(statusBtn, {
        popperConfig: function (defaultConfig) {
          return Object.assign({}, defaultConfig, {
            strategy: 'fixed',
            placement: 'bottom-start'
          });
        }
      });
    }

    // Close status column dropdown immediately when table or page scrolls
    $('.lms-table-wrap .table-responsive').on('scroll', function () {
      if (statusBtn && typeof bootstrap !== 'undefined' && bootstrap.Dropdown) {
        var inst = bootstrap.Dropdown.getInstance(statusBtn);
        if (inst) inst.hide();
      }
    });

    // ESC closes drawer
    $(document).on('keydown', function (e) {
      if (e.key === 'Escape') window.lmsCloseDrawer();
    });
  });

})(jQuery);
