// ============================================================================
// MALL1 TANDOORI — LARAVEL + MYSQL REAL-TIME BACKEND BRIDGE (OPTIMIZED v2)
// - 1-Roundtrip Fast Login with Executive Spinner & Loading Overlay
// - Instant Warm-Cache Boot + Background Revalidation
// - Deduplicated Debounced MySQL Sync & Visibility-Aware Polling
// ============================================================================
(function () {
  const csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

  // Inject lightweight login loader overlay & sync status pill
  function ensureLoaderUI() {
    if (!document.getElementById('m1t-auth-loader-overlay')) {
      const overlay = document.createElement('div');
      overlay.id = 'm1t-auth-loader-overlay';
      overlay.className = 'fixed inset-0 z-[220] hidden items-center justify-center bg-slate-950/75 backdrop-blur-sm p-4';
      overlay.innerHTML = `
        <div class="glass-card rounded-3xl px-7 py-6 border border-amber-500/35 flex flex-col items-center gap-3 text-center max-w-xs w-full shadow-2xl">
          <div class="relative w-14 h-14 flex items-center justify-center">
            <div class="absolute inset-0 rounded-full border-4 border-amber-500/20"></div>
            <div class="absolute inset-0 rounded-full border-4 border-transparent border-t-amber-400 border-r-orange-500 animate-spin"></div>
            <i class="fa-solid fa-crown text-amber-400 text-lg"></i>
          </div>
          <div>
            <div id="m1t-loader-title" class="font-display font-extrabold text-sm text-white">Authenticating...</div>
            <div id="m1t-loader-sub" class="text-[11px] text-slate-400 mt-0.5">Connecting to Mall1 Tandoori Cloud</div>
          </div>
        </div>
      `;
      document.body.appendChild(overlay);
    }

    if (!document.getElementById('m1t-cloud-sync-pill')) {
      const pill = document.createElement('div');
      pill.id = 'm1t-cloud-sync-pill';
      pill.className = 'fixed bottom-4 right-4 z-[160] hidden items-center gap-1.5 px-3 py-1.5 rounded-full glass-card border border-emerald-500/35 text-[11px] font-bold text-emerald-300 shadow-lg pointer-events-none transition-opacity duration-300';
      document.body.appendChild(pill);
    }
  }

  let syncPillTimer = null;
  function showSyncPill(state) {
    ensureLoaderUI();
    const pill = document.getElementById('m1t-cloud-sync-pill');
    if (!pill) return;
    clearTimeout(syncPillTimer);
    pill.classList.remove('hidden');
    pill.classList.add('flex');
    if (state === 'syncing') {
      pill.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin text-amber-400"></i><span>Saving...</span>';
    } else if (state === 'saved') {
      pill.innerHTML = '<i class="fa-solid fa-cloud-check text-emerald-400"></i><span>Synced</span>';
      syncPillTimer = setTimeout(() => {
        pill.classList.add('hidden');
        pill.classList.remove('flex');
      }, 1500);
    } else if (state === 'live') {
      pill.innerHTML = '<i class="fa-solid fa-bolt text-sky-400"></i><span>Live Updated</span>';
      syncPillTimer = setTimeout(() => {
        pill.classList.add('hidden');
        pill.classList.remove('flex');
      }, 1800);
    } else {
      pill.classList.add('hidden');
      pill.classList.remove('flex');
    }
  }

  // Unified button loading state (spinner + "Loading..." while request / sync is in flight)
  const nativeFetch = window.fetch.bind(window);
  let pendingClickButton = null;
  let pendingClickClearTimer = null;

  function setPendingClickButton(btn) {
    if (!btn || !(btn instanceof HTMLElement)) return;
    if (btn.dataset.m1tBtnLoading === '1') return;
    pendingClickButton = btn;
    clearTimeout(pendingClickClearTimer);
    pendingClickClearTimer = setTimeout(() => {
      pendingClickButton = null;
    }, 0);
  }

  function restoreButtonVisual(btn) {
    if (!btn) return;
    clearTimeout(btn._m1tSafetyTimer);
    btn._m1tSafetyTimer = null;
    btn._m1tLoadingCount = 0;
    delete btn.dataset.m1tBtnLoading;
    if (btn.isConnected && btn._m1tOrigHtml !== undefined) {
      btn.innerHTML = btn._m1tOrigHtml;
      btn.disabled = !!btn._m1tOrigDisabled;
      btn.classList.remove('opacity-75', 'cursor-wait');
    }
    delete btn._m1tOrigHtml;
    delete btn._m1tOrigDisabled;
  }

  function acquireButtonLoading(targetBtn) {
    const btn = targetBtn || pendingClickButton;
    if (!btn || !(btn instanceof HTMLElement)) return () => {};

    const prevCount = Number(btn._m1tLoadingCount || 0);
    btn._m1tLoadingCount = prevCount + 1;

    if (prevCount === 0) {
      btn._m1tOrigHtml = btn.innerHTML;
      btn._m1tOrigDisabled = !!btn.disabled;
      btn.dataset.m1tBtnLoading = '1';

      const rawText = (btn.textContent || '').replace(/\s+/g, ' ').trim();
      const width = btn.getBoundingClientRect ? btn.getBoundingClientRect().width : 0;
      const isCompact = rawText.length <= 2 || (width > 0 && width < 58);

      btn.disabled = true;
      btn.classList.add('opacity-75', 'cursor-wait');
      btn.innerHTML = isCompact
        ? '<i class="fa-solid fa-circle-notch fa-spin"></i>'
        : '<i class="fa-solid fa-circle-notch fa-spin mr-1.5"></i><span>Loading...</span>';

      clearTimeout(btn._m1tSafetyTimer);
      btn._m1tSafetyTimer = setTimeout(() => restoreButtonVisual(btn), 25000);
    }

    let released = false;
    return function releaseButtonLoading() {
      if (released) return;
      released = true;
      const nextCount = Math.max(0, Number(btn._m1tLoadingCount || 1) - 1);
      btn._m1tLoadingCount = nextCount;
      if (nextCount === 0) {
        restoreButtonVisual(btn);
      }
    };
  }

  function flushReleaseQueue(queue) {
    while (queue.length) {
      const fn = queue.shift();
      try { if (typeof fn === 'function') fn(); } catch (e) {}
    }
  }

  document.addEventListener('click', (e) => {
    const btn = e.target && e.target.closest ? e.target.closest('button, [role="button"]') : null;
    if (btn) setPendingClickButton(btn);
  }, true);

  document.addEventListener('submit', (e) => {
    const btn = e.submitter || (e.target && e.target.querySelector
      ? e.target.querySelector('button[type="submit"], button:not([type])')
      : null);
    if (btn) setPendingClickButton(btn);
  }, true);

  window.fetch = function (input, init) {
    const url = typeof input === 'string' ? input : (input && input.url) || '';
    const isBackgroundCheck = url.includes('/api/state/version');
    const release = (!isBackgroundCheck && pendingClickButton)
      ? acquireButtonLoading(pendingClickButton)
      : null;
    try {
      const p = nativeFetch(input, init);
      return release ? Promise.resolve(p).finally(release) : p;
    } catch (err) {
      if (release) release();
      throw err;
    }
  };

  function setAuthLoading(isLoading, _formEl, titleText, subText) {
    ensureLoaderUI();
    const overlay = document.getElementById('m1t-auth-loader-overlay');
    const titleEl = document.getElementById('m1t-loader-title');
    const subEl = document.getElementById('m1t-loader-sub');

    if (overlay) {
      if (isLoading) {
        if (titleEl && titleText) titleEl.textContent = titleText;
        if (subEl && subText) subEl.textContent = subText;
        overlay.classList.remove('hidden');
        overlay.classList.add('flex');
      } else {
        overlay.classList.add('hidden');
        overlay.classList.remove('flex');
      }
    }
  }

  async function apiFetch(url, options = {}) {
    const method = (options.method || 'GET').toUpperCase();
    const finalUrl = method === 'GET'
      ? url + (url.includes('?') ? '&' : '?') + '_t=' + Date.now()
      : url;
    const headers = Object.assign(
      {
        'Accept': 'application/json',
        'Cache-Control': 'no-cache',
        'X-CSRF-TOKEN': csrfToken(),
        'X-Requested-With': 'XMLHttpRequest',
      },
      options.body && !(options.body instanceof FormData) ? { 'Content-Type': 'application/json' } : {},
      options.headers || {}
    );
    const res = await window.fetch(finalUrl, {
      credentials: 'same-origin',
      cache: 'no-store',
      ...options,
      headers,
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
      const err = new Error(data.message || `Request failed (${res.status})`);
      err.status = res.status;
      err.data = data;
      throw err;
    }
    return data;
  }

  let syncCoreTimer = null;
  let syncLoTimer = null;
  let syncTmTimer = null;
  let hasInitialHydrated = false;
  let isHydratingFromServer = false;
  let isCheckingVersion = false;
  let coreDirty = false;
  let loDirty = false;
  let tmDirty = false;
  let inFlightWrites = 0;
  let localSyncVersion = 0;
  let lastCoreJson = '';
  let lastLoJson = '';
  const pendingCoreReleases = [];
  const pendingLoReleases = [];
  const pendingTmReleases = [];

  function hasPendingWrites() {
    return coreDirty || loDirty || tmDirty || inFlightWrites > 0;
  }

  function handleSyncAuthError(err) {
    if (err && (err.status === 401 || err.status === 419)) {
      if (typeof showToast === 'function') {
        showToast('Session expired — please refresh & login again to sync.', 'error');
      }
    }
  }

  function pushCoreStateToMySQL() {
    if (!hasInitialHydrated || isHydratingFromServer || !appState.currentSession) return;
    if (pendingClickButton) pendingCoreReleases.push(acquireButtonLoading(pendingClickButton));
    clearTimeout(syncCoreTimer);
    coreDirty = true;
    syncCoreTimer = setTimeout(async () => {
      coreDirty = false;
      const bodyStr = JSON.stringify({
        employees: appState.employees,
        resigned: appState.resigned,
        recycledIds: appState.recycledIds,
        waLogs: (appState.waLogs || []).slice(0, 50),
        sections: appState.sections,
        designations: appState.designations,
        portalUsers: appState.portalUsers,
        adminNumbers: appState.adminNumbers,
        settings: appState.settings,
      });
      if (bodyStr === lastCoreJson) {
        flushReleaseQueue(pendingCoreReleases);
        return;
      }
      lastCoreJson = bodyStr;
      inFlightWrites++;
      showSyncPill('syncing');
      try {
        const res = await apiFetch('/api/state/sync', { method: 'POST', body: bodyStr });
        if (res && typeof res.syncVersion === 'number') {
          localSyncVersion = Math.max(localSyncVersion, res.syncVersion);
        }
        showSyncPill('saved');
      } catch (err) {
        lastCoreJson = '';
        showSyncPill('hide');
        handleSyncAuthError(err);
        console.warn('MySQL core sync warning:', err.message);
      } finally {
        inFlightWrites = Math.max(0, inFlightWrites - 1);
        flushReleaseQueue(pendingCoreReleases);
      }
    }, 350);
  }

  function pushLeaveOvertimeToMySQL() {
    if (!hasInitialHydrated || isHydratingFromServer || !appState.currentSession || typeof loState === 'undefined') return;
    if (pendingClickButton) pendingLoReleases.push(acquireButtonLoading(pendingClickButton));
    clearTimeout(syncLoTimer);
    loDirty = true;
    syncLoTimer = setTimeout(async () => {
      loDirty = false;
      const bodyStr = JSON.stringify({
        leaveRequests: loState.leaveRequests || [],
        overtimeLogs: loState.overtimeLogs || [],
      });
      if (bodyStr === lastLoJson) {
        flushReleaseQueue(pendingLoReleases);
        return;
      }
      lastLoJson = bodyStr;
      inFlightWrites++;
      showSyncPill('syncing');
      try {
        const res = await apiFetch('/api/leave-overtime/sync', { method: 'POST', body: bodyStr });
        if (res && typeof res.syncVersion === 'number') {
          localSyncVersion = Math.max(localSyncVersion, res.syncVersion);
        }
        showSyncPill('saved');
      } catch (err) {
        lastLoJson = '';
        showSyncPill('hide');
        handleSyncAuthError(err);
        console.warn('MySQL leave/OT sync warning:', err.message);
      } finally {
        inFlightWrites = Math.max(0, inFlightWrites - 1);
        flushReleaseQueue(pendingLoReleases);
      }
    }, 250);
  }

  function pushTasksCalendarToMySQL() {
    if (!hasInitialHydrated || isHydratingFromServer || !appState.currentSession) return;
    if (pendingClickButton) pendingTmReleases.push(acquireButtonLoading(pendingClickButton));
    clearTimeout(syncTmTimer);
    tmDirty = true;
    syncTmTimer = setTimeout(async () => {
      tmDirty = false;
      inFlightWrites++;
      showSyncPill('syncing');
      try {
        const payload = {};
        if (typeof tmState !== 'undefined' && Array.isArray(tmState.tasks)) payload.tasks = tmState.tasks;
        if (typeof attCalState !== 'undefined') payload.attCalState = attCalState;
        try {
          payload.monthApprovals = JSON.parse(localStorage.getItem('m1t_month_calendar_approvals_v1') || '{}');
        } catch (e) {}
        try {
          payload.taskTransfers = JSON.parse(localStorage.getItem('m1t_task_transfers_v1') || '{}');
        } catch (e) {}

        const res = await apiFetch('/api/tasks-calendar/sync', {
          method: 'POST',
          body: JSON.stringify(payload),
        });
        if (res && typeof res.syncVersion === 'number') {
          localSyncVersion = Math.max(localSyncVersion, res.syncVersion);
        }
        showSyncPill('saved');
      } catch (err) {
        showSyncPill('hide');
        handleSyncAuthError(err);
        console.warn('MySQL tasks/calendar sync warning:', err.message);
      } finally {
        inFlightWrites = Math.max(0, inFlightWrites - 1);
        flushReleaseQueue(pendingTmReleases);
      }
    }, 300);
  }

  function hydrateLocalFromServer(data) {
    if (!data || typeof data !== 'object') return;
    isHydratingFromServer = true;
    try {
      if (typeof data.syncVersion === 'number') {
        localSyncVersion = Math.max(localSyncVersion, data.syncVersion);
      }
      if (Array.isArray(data.employees)) appState.employees = data.employees;
      if (Array.isArray(data.resigned)) appState.resigned = data.resigned;
      if (Array.isArray(data.recycledIds)) appState.recycledIds = data.recycledIds;
      if (Array.isArray(data.waLogs)) appState.waLogs = data.waLogs;
      if (Array.isArray(data.sections) && data.sections.length) appState.sections = data.sections;
      if (Array.isArray(data.designations) && data.designations.length) appState.designations = data.designations;
      if (Array.isArray(data.portalUsers)) appState.portalUsers = data.portalUsers;
      if (Array.isArray(data.adminNumbers)) appState.adminNumbers = data.adminNumbers;
      if (data.settings && typeof data.settings === 'object') {
        appState.settings = Object.assign({}, appState.settings, data.settings);
      }

      if (data.leaveOvertime && typeof loState !== 'undefined') {
        loState.leaveRequests = Array.isArray(data.leaveOvertime.leaveRequests) ? data.leaveOvertime.leaveRequests : [];
        loState.overtimeLogs = Array.isArray(data.leaveOvertime.overtimeLogs) ? data.leaveOvertime.overtimeLogs : [];
        localStorage.setItem('m1t_leave_overtime_v1', JSON.stringify(data.leaveOvertime));
      }

      if (typeof tmState !== 'undefined' && Array.isArray(data.tasks)) {
        tmState.tasks = data.tasks;
        localStorage.setItem('m1t_task_manager_v1', JSON.stringify(tmState));
      }
      if (typeof attCalState !== 'undefined' && data.attCalState && typeof data.attCalState === 'object') {
        Object.keys(attCalState).forEach(k => delete attCalState[k]);
        Object.assign(attCalState, data.attCalState);
        localStorage.setItem('m1t_editable_att_calendar_v1', JSON.stringify(attCalState));
      }
      if (data.monthApprovals && typeof data.monthApprovals === 'object') {
        localStorage.setItem('m1t_month_calendar_approvals_v1', JSON.stringify(data.monthApprovals));
      }
      if (data.taskTransfers && typeof data.taskTransfers === 'object') {
        localStorage.setItem('m1t_task_transfers_v1', JSON.stringify(data.taskTransfers));
      }

      // Mirror to localStorage as instant warm cache
      localStorage.setItem(STORAGE_KEYS.EMPLOYEES, JSON.stringify(appState.employees));
      localStorage.setItem(STORAGE_KEYS.RESIGNED, JSON.stringify(appState.resigned));
      localStorage.setItem(STORAGE_KEYS.RECYCLED_IDS, JSON.stringify(appState.recycledIds));
      localStorage.setItem(STORAGE_KEYS.WA_LOGS, JSON.stringify(appState.waLogs));
      localStorage.setItem(STORAGE_KEYS.SETTINGS, JSON.stringify(appState.settings));
      localStorage.setItem(STORAGE_KEYS.SECTIONS, JSON.stringify(appState.sections));
      localStorage.setItem(STORAGE_KEYS.DESIGNATIONS, JSON.stringify(appState.designations));
      localStorage.setItem(STORAGE_KEYS.PORTAL_USERS, JSON.stringify(appState.portalUsers));
      localStorage.setItem(STORAGE_KEYS.ADMIN_NUMBERS, JSON.stringify(appState.adminNumbers));

      lastCoreJson = JSON.stringify({
        employees: appState.employees,
        resigned: appState.resigned,
        recycledIds: appState.recycledIds,
        waLogs: (appState.waLogs || []).slice(0, 50),
        sections: appState.sections,
        designations: appState.designations,
        portalUsers: appState.portalUsers,
        adminNumbers: appState.adminNumbers,
        settings: appState.settings,
      });
      if (typeof loState !== 'undefined') {
        lastLoJson = JSON.stringify({
          leaveRequests: loState.leaveRequests || [],
          overtimeLogs: loState.overtimeLogs || [],
        });
      }
      hasInitialHydrated = true;
    } finally {
      isHydratingFromServer = false;
    }
  }

  function finishLoginAndEnter(res, successMsg) {
    localStorage.setItem(STORAGE_KEYS.SESSION, JSON.stringify(res.session));
    if (res.bootstrap) {
      hydrateLocalFromServer(res.bootstrap);
      if (typeof populateDynamicDropdowns === 'function') populateDynamicDropdowns();
      if (typeof enterDashboard === 'function') enterDashboard(res.session);
    } else {
      bootstrapFromLaravel(true);
    }
    if (successMsg) showToast(successMsg, 'success');
  }

  // Wrap persistence hooks so every UI mutation writes to MySQL
  if (typeof saveAllData === 'function') {
    const _origSaveAll = saveAllData;
    window.saveAllData = function () {
      _origSaveAll();
      pushCoreStateToMySQL();
    };
  }

  if (typeof saveLeaveOvertimeData === 'function') {
    const _origSaveLo = saveLeaveOvertimeData;
    window.saveLeaveOvertimeData = function () {
      _origSaveLo();
      pushLeaveOvertimeToMySQL();
    };
  }

  if (typeof saveTaskManagerData === 'function') {
    const _origSaveTm = saveTaskManagerData;
    window.saveTaskManagerData = function () {
      _origSaveTm();
      pushTasksCalendarToMySQL();
    };
  }

  // Intercept Task Manager, Editable Attendance Calendar, Month Approvals & Task Transfer writes for instant MySQL sync
  const _origLsSetItem = Storage.prototype.setItem;
  Storage.prototype.setItem = function (key, value) {
    _origLsSetItem.call(this, key, value);
    if (this === window.localStorage && !isHydratingFromServer) {
      if (
        key === 'm1t_task_manager_v1' ||
        key === 'm1t_editable_att_calendar_v1' ||
        key === 'm1t_month_calendar_approvals_v1' ||
        key === 'm1t_task_transfers_v1'
      ) {
        pushTasksCalendarToMySQL();
      }
    }
  };

  // Override Auth handlers with Instant 1-Roundtrip Login + Loader
  window.handleMasterSetupSubmit = async function (e) {
    e.preventDefault();
    const form = e.target;
    const fullName = document.getElementById('setup-admin-name').value.trim();
    const username = document.getElementById('setup-admin-username').value.trim();
    const password = document.getElementById('setup-admin-password').value;
    const confirmPw = document.getElementById('setup-admin-confirm').value;
    if (password !== confirmPw) {
      showToast('Passwords do not match!', 'error');
      return;
    }
    setAuthLoading(true, form, 'Creating Master Admin...', 'Setting up your cloud account');
    try {
      const res = await apiFetch('/api/auth/setup-admin', {
        method: 'POST',
        body: JSON.stringify({ fullName, username, password }),
      });
      finishLoginAndEnter(res, 'Master Admin account saved to Cloud MySQL!');
    } catch (err) {
      showToast(err.message || 'Admin setup failed.', 'error');
    } finally {
      setAuthLoading(false, form);
    }
  };

  window.handleAdminLogin = async function (e) {
    e.preventDefault();
    const form = e.target;
    const username = document.getElementById('admin-login-username').value.trim();
    const password = document.getElementById('admin-login-password').value;
    setAuthLoading(true, form, 'Signing in as Master Admin...', 'Loading live staff & attendance data');
    try {
      const res = await apiFetch('/api/auth/login-admin', {
        method: 'POST',
        body: JSON.stringify({ username, password }),
      });
      finishLoginAndEnter(res, 'Welcome back, Master Admin!');
    } catch (err) {
      showToast(err.message || 'Invalid Master Admin credentials!', 'error');
    } finally {
      setAuthLoading(false, form);
    }
  };

  window.handleStaffLogin = async function (e) {
    e.preventDefault();
    const form = e.target;
    const designation = document.getElementById('login-designation-select')?.value || '';
    let section = document.getElementById('login-section-select')?.value || 'ALL';
    if (section === '__MANUAL__') {
      section = document.getElementById('login-manual-section-input')?.value.trim() || 'ALL';
    }
    const username = document.getElementById('staff-login-username').value.trim();
    const password = document.getElementById('staff-login-password').value;
    setAuthLoading(true, form, 'Signing in...', 'Loading your portal & live attendance');
    try {
      const res = await apiFetch('/api/auth/login-staff', {
        method: 'POST',
        body: JSON.stringify({ username, password, designation, section }),
      });
      finishLoginAndEnter(res, `Welcome, ${res.session.name}!`);
    } catch (err) {
      showToast(err.message || 'Invalid staff credentials!', 'error');
    } finally {
      setAuthLoading(false, form);
    }
  };

  window.handleLogout = async function () {
    setAuthLoading(true, null, 'Signing out...', 'Saving session safely');
    try {
      await apiFetch('/api/auth/logout', { method: 'POST' });
    } catch (e) {}
    localStorage.removeItem(STORAGE_KEYS.SESSION);
    appState.currentSession = null;
    document.getElementById('dashboard-screen')?.classList.add('hidden');
    document.getElementById('auth-screen')?.classList.remove('hidden');
    setAuthLoading(false, null);
    showToast('Logged out safely.', 'info');
  };

  async function bootstrapFromLaravel(enterIfAuthed = true) {
    try {
      const data = await apiFetch('/api/state/bootstrap');
      hydrateLocalFromServer(data);
      if (typeof populateDynamicDropdowns === 'function') populateDynamicDropdowns();

      if (data.session) {
        localStorage.setItem(STORAGE_KEYS.SESSION, JSON.stringify(data.session));
        if (enterIfAuthed && typeof enterDashboard === 'function') {
          enterDashboard(data.session);
        } else if (typeof refreshAllViews === 'function') {
          refreshAllViews();
        }
      } else {
        localStorage.removeItem(STORAGE_KEYS.SESSION);
        appState.currentSession = null;
        document.getElementById('dashboard-screen')?.classList.add('hidden');
        document.getElementById('auth-screen')?.classList.remove('hidden');
        document.getElementById('first-time-setup-panel')?.classList.add('hidden');
        document.getElementById('login-panel')?.classList.remove('hidden');
      }
    } catch (err) {
      console.error('Laravel bootstrap error:', err);
    }
  }

  // Smart Version-Check Real-Time Sync every 3 seconds (Web <-> Android APK, ~20 bytes per check)
  async function checkForRemoteUpdates() {
    if (!hasInitialHydrated || document.hidden || !appState.currentSession || isCheckingVersion || hasPendingWrites()) return;
    const tag = document.activeElement?.tagName;
    if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT') return;
    const openModal = document.querySelector('[id$="-modal"]:not(.hidden)');
    if (openModal) return;

    isCheckingVersion = true;
    try {
      const res = await apiFetch('/api/state/version');
      const remoteV = Number(res?.v || 0);
      if (remoteV > localSyncVersion && !hasPendingWrites()) {
        await bootstrapFromLaravel(false);
        showSyncPill('live');
      }
    } catch (e) {
      // Silent retry on next tick
    } finally {
      isCheckingVersion = false;
    }
  }

  setInterval(checkForRemoteUpdates, 3000);
  document.addEventListener('visibilitychange', () => {
    if (!document.hidden) checkForRemoteUpdates();
  });
  window.addEventListener('focus', () => checkForRemoteUpdates());

  // Instant warm-cache boot + background server revalidation
  function startBridge() {
    ensureLoaderUI();
    try {
      const cachedSession = JSON.parse(localStorage.getItem(STORAGE_KEYS.SESSION) || 'null');
      if (cachedSession && typeof enterDashboard === 'function') {
        enterDashboard(cachedSession);
      }
    } catch (e) {}
    bootstrapFromLaravel(true);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', startBridge);
  } else {
    startBridge();
  }
})();
