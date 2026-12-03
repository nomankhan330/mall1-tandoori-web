// ============================================================================
// MALL1 TANDOORI — LARAVEL + MYSQL REAL-TIME BACKEND BRIDGE
// Connects the exact Executive Command Center UI to Laravel REST APIs
// ============================================================================
(function () {
  const csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

  async function apiFetch(url, options = {}) {
    const headers = Object.assign(
      {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfToken(),
        'X-Requested-With': 'XMLHttpRequest',
      },
      options.body && !(options.body instanceof FormData) ? { 'Content-Type': 'application/json' } : {},
      options.headers || {}
    );
    const res = await fetch(url, {
      credentials: 'same-origin',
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
  let isHydratingFromServer = false;

  function pushCoreStateToMySQL() {
    if (isHydratingFromServer || !appState.currentSession) return;
    clearTimeout(syncCoreTimer);
    syncCoreTimer = setTimeout(async () => {
      try {
        await apiFetch('/api/state/sync', {
          method: 'POST',
          body: JSON.stringify({
            employees: appState.employees,
            resigned: appState.resigned,
            recycledIds: appState.recycledIds,
            waLogs: appState.waLogs,
            sections: appState.sections,
            designations: appState.designations,
            portalUsers: appState.portalUsers,
            adminNumbers: appState.adminNumbers,
            settings: appState.settings,
          }),
        });
      } catch (err) {
        console.warn('MySQL core sync warning:', err.message);
      }
    }, 250);
  }

  function pushLeaveOvertimeToMySQL() {
    if (isHydratingFromServer || !appState.currentSession || typeof loState === 'undefined') return;
    clearTimeout(syncLoTimer);
    syncLoTimer = setTimeout(async () => {
      try {
        await apiFetch('/api/leave-overtime/sync', {
          method: 'POST',
          body: JSON.stringify({
            leaveRequests: loState.leaveRequests || [],
            overtimeLogs: loState.overtimeLogs || [],
          }),
        });
      } catch (err) {
        console.warn('MySQL leave/OT sync warning:', err.message);
      }
    }, 200);
  }

  function pushTasksCalendarToMySQL() {
    if (isHydratingFromServer || !appState.currentSession) return;
    clearTimeout(syncTmTimer);
    syncTmTimer = setTimeout(async () => {
      try {
        const payload = {};
        if (typeof tmState !== 'undefined' && Array.isArray(tmState.tasks)) payload.tasks = tmState.tasks;
        if (typeof attCalState !== 'undefined') payload.attCalState = attCalState;
        try {
          const ma = JSON.parse(localStorage.getItem('m1t_month_calendar_approvals_v1') || '{}');
          payload.monthApprovals = ma;
        } catch (e) {}
        try {
          const tr = JSON.parse(localStorage.getItem('m1t_task_transfers_v1') || '{}');
          payload.taskTransfers = tr;
        } catch (e) {}

        await apiFetch('/api/tasks-calendar/sync', {
          method: 'POST',
          body: JSON.stringify(payload),
        });
      } catch (err) {
        console.warn('MySQL tasks/calendar sync warning:', err.message);
      }
    }, 250);
  }

  function hydrateLocalFromServer(data) {
    isHydratingFromServer = true;
    try {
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
      }
      if (typeof attCalState !== 'undefined' && data.attCalState && typeof data.attCalState === 'object') {
        Object.keys(attCalState).forEach(k => delete attCalState[k]);
        Object.assign(attCalState, data.attCalState);
      }
      if (data.monthApprovals && typeof data.monthApprovals === 'object') {
        localStorage.setItem('m1t_month_calendar_approvals_v1', JSON.stringify(data.monthApprovals));
      }
      if (data.taskTransfers && typeof data.taskTransfers === 'object') {
        localStorage.setItem('m1t_task_transfers_v1', JSON.stringify(data.taskTransfers));
      }

      // Mirror to localStorage as warm cache
      localStorage.setItem(STORAGE_KEYS.EMPLOYEES, JSON.stringify(appState.employees));
      localStorage.setItem(STORAGE_KEYS.RESIGNED, JSON.stringify(appState.resigned));
      localStorage.setItem(STORAGE_KEYS.RECYCLED_IDS, JSON.stringify(appState.recycledIds));
      localStorage.setItem(STORAGE_KEYS.WA_LOGS, JSON.stringify(appState.waLogs));
      localStorage.setItem(STORAGE_KEYS.SETTINGS, JSON.stringify(appState.settings));
      localStorage.setItem(STORAGE_KEYS.SECTIONS, JSON.stringify(appState.sections));
      localStorage.setItem(STORAGE_KEYS.DESIGNATIONS, JSON.stringify(appState.designations));
      localStorage.setItem(STORAGE_KEYS.PORTAL_USERS, JSON.stringify(appState.portalUsers));
      localStorage.setItem(STORAGE_KEYS.ADMIN_NUMBERS, JSON.stringify(appState.adminNumbers));
    } finally {
      isHydratingFromServer = false;
    }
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

  if (typeof saveTaskManagerAndCalendarData === 'function') {
    const _origSaveTm = saveTaskManagerAndCalendarData;
    window.saveTaskManagerAndCalendarData = function () {
      _origSaveTm();
      pushTasksCalendarToMySQL();
    };
  }

  // Intercept IIFE-scoped Month Calendar Approvals & Task Transfer writes for instant MySQL sync
  const _origLsSetItem = Storage.prototype.setItem;
  Storage.prototype.setItem = function (key, value) {
    _origLsSetItem.call(this, key, value);
    if (this === window.localStorage && !isHydratingFromServer) {
      if (key === 'm1t_month_calendar_approvals_v1' || key === 'm1t_task_transfers_v1') {
        pushTasksCalendarToMySQL();
      }
    }
  };

  // Override Auth handlers to authenticate securely against Laravel + MySQL (bcrypt)
  window.handleMasterSetupSubmit = async function (e) {
    e.preventDefault();
    const fullName = document.getElementById('setup-admin-name').value.trim();
    const username = document.getElementById('setup-admin-username').value.trim();
    const password = document.getElementById('setup-admin-password').value;
    const confirmPw = document.getElementById('setup-admin-confirm').value;
    if (password !== confirmPw) {
      showToast('Passwords do not match!', 'error');
      return;
    }
    try {
      const res = await apiFetch('/api/auth/setup-admin', {
        method: 'POST',
        body: JSON.stringify({ fullName, username, password }),
      });
      localStorage.setItem(STORAGE_KEYS.SESSION, JSON.stringify(res.session));
      await bootstrapFromLaravel(true);
      showToast('Master Admin account saved to MySQL database!', 'success');
    } catch (err) {
      showToast(err.message || 'Admin setup failed.', 'error');
    }
  };

  window.handleAdminLogin = async function (e) {
    e.preventDefault();
    const username = document.getElementById('admin-login-username').value.trim();
    const password = document.getElementById('admin-login-password').value;
    try {
      const res = await apiFetch('/api/auth/login-admin', {
        method: 'POST',
        body: JSON.stringify({ username, password }),
      });
      localStorage.setItem(STORAGE_KEYS.SESSION, JSON.stringify(res.session));
      await bootstrapFromLaravel(true);
      showToast('Logged in via Laravel MySQL Server!', 'success');
    } catch (err) {
      showToast(err.message || 'Invalid Master Admin credentials!', 'error');
    }
  };

  window.handleStaffLogin = async function (e) {
    e.preventDefault();
    const designation = document.getElementById('login-designation-select')?.value || '';
    let section = document.getElementById('login-section-select')?.value || 'ALL';
    if (section === '__MANUAL__') {
      section = document.getElementById('login-manual-section-input')?.value.trim() || 'ALL';
    }
    const username = document.getElementById('staff-login-username').value.trim();
    const password = document.getElementById('staff-login-password').value;
    try {
      const res = await apiFetch('/api/auth/login-staff', {
        method: 'POST',
        body: JSON.stringify({ username, password, designation, section }),
      });
      localStorage.setItem(STORAGE_KEYS.SESSION, JSON.stringify(res.session));
      await bootstrapFromLaravel(true);
      showToast(`Welcome, ${res.session.name}!`, 'success');
    } catch (err) {
      showToast(err.message || 'Invalid staff credentials!', 'error');
    }
  };

  window.handleLogout = async function () {
    try {
      await apiFetch('/api/auth/logout', { method: 'POST' });
    } catch (e) {}
    localStorage.removeItem(STORAGE_KEYS.SESSION);
    appState.currentSession = null;
    document.getElementById('dashboard-screen')?.classList.add('hidden');
    document.getElementById('auth-screen')?.classList.remove('hidden');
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

  // Multi-device silent polling every 20 seconds (skips while user is typing or modal is open)
  setInterval(() => {
    if (!appState.currentSession) return;
    const tag = document.activeElement?.tagName;
    if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT') return;
    const openModal = document.querySelector('[id$="-modal"]:not(.hidden)');
    if (openModal) return;
    bootstrapFromLaravel(false);
  }, 20000);

  // Initial server hydration on load
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => bootstrapFromLaravel(true));
  } else {
    bootstrapFromLaravel(true);
  }
})();
