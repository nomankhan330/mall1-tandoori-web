<!DOCTYPE html>
<html lang="en" class="dark">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Mall1 Tandoori - Executive Attendance, AI WhatsApp & Staff Command Center</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
<!-- SheetJS for Real Excel Export & jsPDF for PDF Export -->
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
<style>
.kpi-card-btn { transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease; cursor: pointer; }
.kpi-card-btn:hover { transform: translateY(-2px); box-shadow: 0 12px 28px rgba(245, 158, 11, 0.16); }
.kpi-card-active { box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.75) !important; }
</style>

<script>
tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      fontFamily: {
        sans: ['Inter', 'sans-serif'],
        display: ['Plus Jakarta Sans', 'sans-serif'],
      },
    },
  },
};
</script>

<style>
:root {
  --bg-obsidian: #060911;
  --gold-primary: #f59e0b;
  --ember-primary: #ea580c;
  --whatsapp-green: #25D366;
}
body {
  background-color: var(--bg-obsidian);
  color: #f8fafc;
  font-family: 'Inter', sans-serif;
  overflow-x: hidden;
}
#ambient-canvas {
  position: fixed;
  inset: 0;
  z-index: 1;
  pointer-events: none;
  opacity: 0.65;
}
.glass-card {
  background: rgba(14, 20, 34, 0.82);
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
  border: 1px solid rgba(255, 255, 255, 0.08);
  box-shadow: 0 20px 50px rgba(0, 0, 0, 0.55);
}
.glass-subcard {
  background: rgba(20, 28, 46, 0.72);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border: 1px solid rgba(255, 255, 255, 0.07);
}
.ember-gradient {
  background: linear-gradient(135deg, #ea580c 0%, #d97706 52%, #b45309 100%);
}
.ember-gradient-hover:hover {
  background: linear-gradient(135deg, #f97316 0%, #f59e0b 52%, #d97706 100%);
}
.wa-gradient {
  background: linear-gradient(135deg, #128C7E 0%, #25D366 100%);
}
.wa-gradient:hover {
  background: linear-gradient(135deg, #075E54 0%, #128C7E 100%);
}

@keyframes crestFloat {
  0%, 100% { transform: translateY(0px) scale(1); }
  50% { transform: translateY(-6px) scale(1.025); }
}
@keyframes auraSpin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}
@keyframes auraSpinReverse {
  0% { transform: rotate(360deg); }
  100% { transform: rotate(0deg); }
}
@keyframes goldFoilShimmer {
  0% { background-position: -220% center; }
  100% { background-position: 220% center; }
}
@keyframes livePulse {
  0%, 100% { transform: scale(1); opacity: 1; }
  50% { transform: scale(1.45); opacity: 0.4; }
}
.pulse-dot { animation: livePulse 2s infinite ease-in-out; }
.crest-animate { animation: crestFloat 4.2s ease-in-out infinite; }
.crest-ring-outer { animation: auraSpin 14s linear infinite; }
.crest-ring-inner { animation: auraSpinReverse 9s linear infinite; }
.gold-foil-text {
  background: linear-gradient(110deg, #b45309 0%, #fde68a 24%, #f59e0b 45%, #fffbeb 52%, #d97706 74%, #fbbf24 100%);
  background-size: 220% auto;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  animation: goldFoilShimmer 4.5s linear infinite;
}
.logo-watermark-bg {
  pointer-events: none;
  user-select: none;
  opacity: 0.035;
}
::-webkit-scrollbar { width: 7px; height: 7px; }
::-webkit-scrollbar-track { background: rgba(15, 23, 42, 0.6); }
::-webkit-scrollbar-thumb { background: rgba(245, 158, 11, 0.35); border-radius: 999px; }
::-webkit-scrollbar-thumb:hover { background: rgba(245, 158, 11, 0.6); }

/* Mobile & Desktop Responsive Polish */
.mobile-view-frame {
  max-width: 430px !important;
  margin: 16px auto !important;
  border-radius: 36px !important;
  border: 6px solid #1e293b !important;
  box-shadow: 0 25px 70px rgba(0,0,0,0.85) !important;
  overflow-x: hidden;
}

/* Single-Click Locked State Visual */
.btn-locked {
  opacity: 0.45 !important;
  cursor: not-allowed !important;
  pointer-events: none !important;
  filter: grayscale(45%);
}

/* Circular Time Ring Gauge */
.time-circle-ring {
  position: relative;
  width: 66px;
  height: 66px;
  border-radius: 9999px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: background 0.4s ease;
}
.time-circle-inner {
  width: 52px;
  height: 52px;
  border-radius: 9999px;
  background: #080d1a;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
}
input[type="date"] {
  color-scheme: dark;
}
#lo-leave-from::-webkit-calendar-picker-indicator,
#lo-leave-to::-webkit-calendar-picker-indicator,
#lo-ot-date::-webkit-calendar-picker-indicator,
#self-leave-from::-webkit-calendar-picker-indicator,
#self-leave-to::-webkit-calendar-picker-indicator {
  opacity: 0;
  pointer-events: none;
}

/* ===================================================================== */
/* EXECUTIVE LIGHT MODE THEME (ALL CONTROLS & COMPONENTS)                */
/* ===================================================================== */
html.light body {
  background-color: #f3f6fb;
  color: #0f172a;
}
html.light #ambient-canvas {
  opacity: 0.25;
}
html.light .logo-watermark-bg {
  opacity: 0.05;
}
html.light .glass-card {
  background: rgba(255, 255, 255, 0.94);
  border-color: rgba(15, 23, 42, 0.11) !important;
  box-shadow: 0 12px 32px rgba(15, 23, 42, 0.07);
}
html.light .glass-subcard {
  background: rgba(248, 250, 252, 0.96);
  border-color: rgba(15, 23, 42, 0.1) !important;
  box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
}
html.light .mobile-view-frame {
  border-color: #cbd5e1 !important;
  box-shadow: 0 20px 55px rgba(15, 23, 42, 0.18) !important;
}
html.light .time-circle-inner {
  background: #ffffff;
  border: 1px solid rgba(15, 23, 42, 0.08);
}

/* Light Mode: Auth Brand Panel & Right Form Panel */
html.light #auth-screen .bg-gradient-to-br {
  background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 52%, #ffedd5 100%) !important;
}
html.light [class*="bg-[#0b101d]"] {
  background-color: #ffffff !important;
}
html.light [class*="bg-[#080d1a]"] {
  background-color: #ffffff !important;
  border: 1px solid rgba(15, 23, 42, 0.1);
}

/* Light Mode: Dark Slate Surfaces -> Crisp Light Surfaces */
html.light [class*="bg-slate-950"],
html.light [class*="bg-slate-900"] {
  background-color: #f1f5f9 !important;
}
html.light [class*="bg-slate-800"] {
  background-color: #e2e8f0 !important;
}
html.light [class*="bg-white/5"],
html.light [class*="bg-white/10"],
html.light [class*="bg-white/20"],
html.light [class*="bg-white/[0.02]"],
html.light [class*="bg-white/[0.03]"] {
  background-color: rgba(15, 23, 42, 0.045) !important;
}
html.light [class*="hover:bg-white/"]:hover {
  background-color: rgba(15, 23, 42, 0.09) !important;
}

/* Light Mode: Borders & Dividers */
html.light [class*="border-white/5"],
html.light [class*="border-white/10"],
html.light [class*="border-white/15"],
html.light [class*="border-white/20"] {
  border-color: rgba(15, 23, 42, 0.12) !important;
}
html.light [class*="divide-white/"] > :not([hidden]) ~ :not([hidden]) {
  border-color: rgba(15, 23, 42, 0.09) !important;
}

/* Light Mode: Typography Contrast */
html.light .text-white {
  color: #0f172a !important;
}
html.light .text-slate-200,
html.light .text-slate-300 {
  color: #334155 !important;
}
html.light .text-slate-400,
html.light .text-slate-500 {
  color: #475569 !important;
}
html.light .hover\:text-white:hover {
  color: #0f172a !important;
}

/* Keep White Text on Solid / Gradient Buttons & Badges */
html.light .ember-gradient,
html.light .ember-gradient *,
html.light .wa-gradient,
html.light .wa-gradient *,
html.light .bg-emerald-600,
html.light .bg-emerald-600 *,
html.light [class*="bg-emerald-600/"],
html.light [class*="bg-emerald-600/"] *,
html.light .bg-rose-600,
html.light .bg-rose-600 *,
html.light [class*="bg-rose-600/"],
html.light [class*="bg-rose-600/"] *,
html.light .bg-sky-600,
html.light .bg-sky-600 *,
html.light .bg-purple-600,
html.light .bg-purple-600 *,
html.light .bg-orange-600,
html.light .bg-orange-600 *,
html.light .bg-amber-600,
html.light .bg-amber-600 *,
html.light .bg-blue-600,
html.light .bg-blue-600 *,
html.light .bg-red-600,
html.light .bg-red-600 * {
  color: #ffffff !important;
}

/* Light Mode: Accent Colors Deepened for High Readability */
html.light .text-amber-200,
html.light .text-amber-300,
html.light .text-amber-400 {
  color: #b45309 !important;
}
html.light .text-emerald-200,
html.light .text-emerald-300,
html.light .text-emerald-400 {
  color: #047857 !important;
}
html.light .text-sky-200,
html.light .text-sky-300,
html.light .text-sky-400 {
  color: #0369a1 !important;
}
html.light .text-purple-200,
html.light .text-purple-300,
html.light .text-purple-400 {
  color: #6d28d9 !important;
}
html.light .text-rose-200,
html.light .text-rose-300,
html.light .text-rose-400 {
  color: #be123c !important;
}
html.light .text-orange-200,
html.light .text-orange-300,
html.light .text-orange-400 {
  color: #c2410c !important;
}

/* Light Mode: Form Controls (Inputs, Selects, Textareas, Date/Time Pickers) */
html.light input:not([type="checkbox"]):not([type="radio"]),
html.light select,
html.light textarea {
  background-color: #ffffff !important;
  color: #0f172a !important;
  border-color: #cbd5e1 !important;
}
html.light input::placeholder,
html.light textarea::placeholder {
  color: #64748b !important;
}
html.light input[type="date"],
html.light input[type="time"] {
  color-scheme: light !important;
}
html.light select option {
  background-color: #ffffff;
  color: #0f172a;
}
html.light input[type="checkbox"],
html.light input[type="radio"] {
  accent-color: #d97706;
}

/* Light Mode: Tables & Modals */
html.light table thead {
  background-color: #e2e8f0 !important;
  color: #1e293b !important;
}
html.light table tbody tr:hover {
  background-color: rgba(245, 158, 11, 0.08) !important;
}
html.light [class*="bg-black/80"],
html.light [class*="bg-black/85"] {
  background-color: rgba(15, 23, 42, 0.45) !important;
}

/* Light Mode: Scrollbars */
html.light ::-webkit-scrollbar-track {
  background: #e2e8f0;
}
html.light ::-webkit-scrollbar-thumb {
  background: rgba(217, 119, 6, 0.45);
}
html.light ::-webkit-scrollbar-thumb:hover {
  background: rgba(217, 119, 6, 0.7);
}

/* ===================================================================== */
/* EXECUTIVE NAVIGATION TAB BAR (ATTRACTIVE PILLS — DARK & LIGHT MODE)   */
/* ===================================================================== */
.main-nav-btn {
  background: rgba(15, 23, 42, 0.55);
  border: 1px solid rgba(255, 255, 255, 0.08);
  color: #cbd5e1;
  transition: transform 0.18s ease, box-shadow 0.2s ease, background 0.2s ease, border-color 0.2s ease, color 0.2s ease;
}
.main-nav-btn:hover {
  transform: translateY(-1.5px);
  background: rgba(30, 41, 59, 0.85);
  border-color: rgba(245, 158, 11, 0.45);
  color: #ffffff;
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.28);
}
.main-nav-btn.main-nav-active {
  background: linear-gradient(135deg, #ea580c 0%, #d97706 55%, #f59e0b 100%) !important;
  border-color: rgba(253, 224, 71, 0.55) !important;
  color: #ffffff !important;
  box-shadow: 0 8px 22px rgba(234, 88, 12, 0.36);
  transform: translateY(-1px);
}
.main-nav-btn.main-nav-active i {
  color: #ffffff !important;
}
.main-nav-btn.main-nav-active #wa-badge-count {
  background-color: #ffffff !important;
  color: #b45309 !important;
}

/* Light Mode Nav Pills */
html.light .main-nav-btn {
  background: #f8fafc !important;
  border: 1px solid rgba(15, 23, 42, 0.1) !important;
  color: #334155 !important;
  box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
}
html.light .main-nav-btn:hover {
  background: #fffbeb !important;
  border-color: rgba(217, 119, 6, 0.45) !important;
  color: #0f172a !important;
  box-shadow: 0 6px 14px rgba(217, 119, 6, 0.12);
}
html.light .main-nav-btn.main-nav-active {
  background: linear-gradient(135deg, #ea580c 0%, #d97706 55%, #f59e0b 100%) !important;
  border-color: #d97706 !important;
  color: #ffffff !important;
  box-shadow: 0 8px 20px rgba(234, 88, 12, 0.28) !important;
}
html.light .main-nav-btn.main-nav-active,
html.light .main-nav-btn.main-nav-active * {
  color: #ffffff !important;
}
html.light .main-nav-btn.main-nav-active #wa-badge-count {
  background-color: #ffffff !important;
  color: #b45309 !important;
}

/* ===================================================================== */
/* MOBILE / ANDROID APK RESPONSIVE POLISH (ONLY <= 640px — DESKTOP SAFE) */
/* ===================================================================== */
@media (max-width: 640px) {
  html, body {
    overflow-x: hidden !important;
    max-width: 100vw !important;
  }

  /* Prevent tall modals from clipping above top edge on mobile screens */
  [id$="-modal"].flex {
    align-items: flex-start !important;
    padding: 12px 10px 24px 10px !important;
  }
  [id$="-modal"] > .glass-card {
    margin-top: 8px !important;
    margin-bottom: 24px !important;
    padding: 16px !important;
    width: 100% !important;
    max-width: 100% !important;
    overflow-x: hidden !important;
  }

  /* Prevent any input / select / flex row inside modals or cards from overflowing right edge */
  [id$="-modal"] input:not([type="checkbox"]):not([type="radio"]),
  [id$="-modal"] select,
  [id$="-modal"] textarea,
  .glass-card input:not([type="checkbox"]):not([type="radio"]),
  .glass-card select {
    max-width: 100% !important;
    min-width: 0 !important;
    box-sizing: border-box !important;
  }

  /* Wrap tight horizontal form rows inside modals cleanly on small phones */
  [id$="-modal"] .flex.gap-2 {
    flex-wrap: wrap !important;
  }
  [id$="-modal"] .flex.gap-2 > select,
  [id$="-modal"] .flex.gap-2 > input {
    min-width: 0 !important;
  }

  /* Compact header & nav padding for mobile APK */
  #app-viewport-container {
    padding-left: 10px !important;
    padding-right: 10px !important;
  }
  #main-navigation-bar {
    padding: 10px !important;
  }
  .main-nav-btn {
    padding: 7px 10px !important;
    font-size: 11px !important;
  }
}
</style>
<meta name="csrf-token" content="{{ csrf_token() }}" />
<link rel="manifest" href="/manifest.json" />
<meta name="theme-color" content="#ea580c" />
</head>
<body class="min-h-screen antialiased selection:bg-amber-500/30 selection:text-amber-200">

<canvas id="ambient-canvas"></canvas>

<!-- Subtle Watermark Gold Crest -->
<div class="fixed inset-0 z-[1] flex items-center justify-center logo-watermark-bg no-print">
  <div class="w-96 h-96 rounded-full border-4 border-amber-400 flex items-center justify-center">
    <span class="font-display font-black text-6xl text-amber-400 tracking-widest">M1T</span>
  </div>
</div>

<!-- Toast Notification Stack -->
<div id="toast-container" class="fixed top-5 right-5 z-[150] flex flex-col gap-3 max-w-sm w-full pointer-events-none"></div>

<!-- ===================================================================== -->
<!-- 1. AUTHENTICATION & MASTER ADMIN SETUP PORTAL                         -->
<!-- ===================================================================== -->
<div id="auth-screen" class="relative z-10 min-h-screen flex items-center justify-center p-4 sm:p-6">
  <button type="button" id="btn-auth-theme-toggle" onclick="toggleThemeMode()" title="Switch Light / Dark Mode"
    class="fixed top-4 right-4 z-30 px-3.5 py-2 rounded-xl glass-card border border-amber-500/35 text-amber-300 text-xs font-bold flex items-center gap-1.5 cursor-pointer transition hover:scale-[1.02]">
    <i class="fa-solid fa-sun theme-toggle-icon"></i>
    <span class="theme-toggle-label">Light Mode</span>
  </button>
  <div class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-12 glass-card rounded-3xl overflow-hidden border border-white/10">
    <!-- Left Executive Brand Showcase -->
    <div class="lg:col-span-5 p-8 sm:p-10 flex flex-col justify-between relative overflow-hidden bg-gradient-to-br from-slate-900 via-[#141824] to-[#1f120b] border-b lg:border-b-0 lg:border-r border-white/10">
      <div class="absolute -top-24 -left-24 w-64 h-64 rounded-full bg-orange-600/20 blur-3xl pointer-events-none"></div>
      <div class="absolute -bottom-24 -right-24 w-64 h-64 rounded-full bg-amber-500/15 blur-3xl pointer-events-none"></div>
      <div>
        <div class="flex items-center justify-between gap-2 mb-5">
          <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/25 text-amber-400 text-[11px] font-semibold tracking-wider uppercase">
            <i class="fa-solid fa-fire-flame-curved"></i> Mall-1 Burewala
          </div>
          <span class="px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-[10px] font-bold">
            <i class="fa-brands fa-whatsapp mr-1"></i> AI Linked
          </span>
        </div>

        <div class="flex flex-col items-center text-center my-4">
          <div class="relative w-28 h-28 flex items-center justify-center crest-animate mb-3">
            <div class="absolute inset-0 rounded-full border-2 border-dashed border-amber-400/50 crest-ring-outer"></div>
            <div class="absolute inset-2 rounded-full border border-orange-500/40 crest-ring-inner"></div>
            <div class="w-20 h-20 rounded-full ember-gradient flex flex-col items-center justify-center shadow-lg shadow-amber-500/30 border border-amber-200/40">
              <i class="fa-solid fa-crown text-amber-100 text-xl mb-0.5"></i>
              <span class="font-display font-extrabold text-white text-sm tracking-wider">M1T</span>
            </div>
          </div>
          <h1 class="font-display text-2xl sm:text-3xl font-extrabold tracking-tight gold-foil-text">
            MALL1 TANDOORI
          </h1>
          <p class="text-[11px] font-bold text-amber-300/90 tracking-[0.26em] uppercase mt-0.5">
            Executive Command Portal
          </p>
        </div>

        <p class="text-slate-300 text-xs sm:text-sm leading-relaxed mt-4 text-center sm:text-left">
          AI-powered WhatsApp Duty Alerts, Leave Notifications, Live Out/Break Timers, Voice Callouts, Employee ID Recycling & Daily/Weekly/Monthly Success Analytics.
        </p>
      </div>

      <div class="mt-6 space-y-2.5 text-xs text-slate-300">
        <div class="flex items-center gap-3 p-3 rounded-2xl bg-emerald-500/10 border border-emerald-500/20">
          <i class="fa-brands fa-whatsapp text-emerald-400 text-lg"></i>
          <div>
            <p class="font-semibold text-white">Irfan Pitafi AI WhatsApp Dispatch</p>
            <p class="text-[11px] text-emerald-300">Official Admin • Instant Leave & Late Alerts</p>
          </div>
        </div>
        <div class="flex items-center gap-3 p-3 rounded-2xl bg-white/[0.03] border border-white/5">
          <i class="fa-solid fa-volume-high text-amber-400 text-base"></i>
          <div>
            <p class="font-semibold text-white">Live Voice Floor Announcements</p>
            <p class="text-[11px] text-slate-400">Real-time speech synthesis on Break / Out punches.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Authentication Forms -->
    <div class="lg:col-span-7 p-8 sm:p-10 flex flex-col justify-center bg-[#0b101d]/90">
      <!-- MODE A: FIRST-TIME MASTER ADMIN SETUP -->
      <div id="first-time-setup-panel" class="hidden">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-xs font-bold mb-3">
          <i class="fa-solid fa-wand-magic-sparkles"></i> Initial System Provisioning
        </div>
        <h2 class="font-display text-2xl font-extrabold text-white">Create Master Admin Account</h2>
        <p class="text-xs sm:text-sm text-slate-400 mt-1">
          Set up your private Master Owner credentials to control staff profiles, WhatsApp AI triggers, and attendance records.
        </p>
        <form onsubmit="handleMasterSetupSubmit(event)" class="mt-6 space-y-4">
          <div>
            <label class="block text-xs font-semibold text-slate-300 mb-1.5">Master Admin Full Name</label>
            <input type="text" id="setup-admin-fullname" required placeholder="e.g., Irfan Pitafi / Executive Owner"
              class="w-full px-4 py-3 rounded-xl bg-slate-950/80 border border-white/10 text-sm text-white focus:outline-none focus:border-amber-400" />
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-semibold text-slate-300 mb-1.5">Master Admin Username</label>
              <input type="text" id="setup-admin-username" required minlength="3" autocomplete="off" placeholder="admin"
                class="w-full px-4 py-3 rounded-xl bg-slate-950/80 border border-white/10 text-sm text-white focus:outline-none focus:border-amber-400" />
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-300 mb-1.5">Master Admin Password</label>
              <input type="password" id="setup-admin-password" required minlength="4" placeholder="Create password"
                class="w-full px-4 py-3 rounded-xl bg-slate-950/80 border border-white/10 text-sm text-white focus:outline-none focus:border-amber-400" />
            </div>
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-300 mb-1.5">Confirm Password</label>
            <input type="password" id="setup-admin-confirm" required minlength="4" placeholder="Re-enter password"
              class="w-full px-4 py-3 rounded-xl bg-slate-950/80 border border-white/10 text-sm text-white focus:outline-none focus:border-amber-400" />
          </div>
          <button type="submit"
            class="w-full py-3.5 rounded-xl ember-gradient ember-gradient-hover text-white font-bold text-sm shadow-lg shadow-orange-600/25 transition flex items-center justify-center gap-2 cursor-pointer">
            <i class="fa-solid fa-crown"></i> Initialize Master Admin & Enter System
          </button>
        </form>
      </div>

      <!-- MODE B: LOGIN PANEL (DUAL SEPARATE PORTALS ON SAME PAGE) -->
      <div id="login-panel" class="hidden">
        <div class="flex items-center justify-between gap-2 mb-5">
          <div>
            <h2 class="font-display text-2xl font-extrabold text-white">Authorized Sign In</h2>
            <p class="text-xs text-slate-400 mt-0.5">Select Master Admin Portal or Staff / Designation Portal.</p>
          </div>
          <button type="button" onclick="resetMasterSetupPrompt()" title="Reset Master Credentials" class="text-[11px] text-slate-400 hover:text-amber-400 underline cursor-pointer">
            Reset Setup
          </button>
        </div>

        <!-- Portal Switcher -->
        <div class="grid grid-cols-2 gap-2 p-1.5 rounded-2xl bg-slate-950/90 border border-white/10 mb-5">
          <button type="button" id="tab-admin-login" onclick="switchAuthTab('admin')"
            class="py-2.5 px-3 rounded-xl text-xs font-bold transition flex items-center justify-center gap-2 cursor-pointer bg-amber-500/20 text-amber-300 border border-amber-500/35">
            <i class="fa-solid fa-user-shield"></i> Admin Login Portal
          </button>
          <button type="button" id="tab-staff-login" onclick="switchAuthTab('staff')"
            class="py-2.5 px-3 rounded-xl text-xs font-bold transition flex items-center justify-center gap-2 cursor-pointer text-slate-400 hover:text-white">
            <i class="fa-solid fa-id-badge"></i> Staff / Employee Login Portal
          </button>
        </div>

        <!-- PORTAL 1: ADMIN LOGIN PORTAL -->
        <div id="admin-portal-box" class="p-5 rounded-2xl bg-amber-500/[0.04] border border-amber-500/25">
          <div class="flex items-center gap-2 mb-3 text-amber-300 text-xs font-bold">
            <i class="fa-solid fa-crown"></i> MASTER ADMIN & EXECUTIVE OWNER PORTAL
          </div>
          <form id="admin-login-form" onsubmit="handleAdminLogin(event)" class="space-y-4">
            <div>
              <label class="block text-xs font-semibold text-slate-300 mb-1.5">Admin Username</label>
              <div class="relative">
                <i class="fa-solid fa-crown absolute left-4 top-1/2 -translate-y-1/2 text-amber-400 text-xs"></i>
                <input type="text" id="admin-login-username" required autocomplete="off" placeholder="Enter Master Admin username"
                  class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-950/90 border border-white/10 text-sm text-white focus:outline-none focus:border-amber-400" />
              </div>
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-300 mb-1.5">Admin Password</label>
              <div class="relative">
                <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-amber-400 text-xs"></i>
                <input type="password" id="admin-login-password" required placeholder="Enter Master Admin password"
                  class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-950/90 border border-white/10 text-sm text-white focus:outline-none focus:border-amber-400" />
              </div>
            </div>
            <button type="submit"
              class="w-full py-3.5 rounded-xl ember-gradient ember-gradient-hover text-white font-bold text-sm shadow-lg shadow-orange-600/25 transition flex items-center justify-center gap-2 cursor-pointer">
              <i class="fa-solid fa-shield-halved"></i> Enter Master Command Center
            </button>
          </form>
        </div>

        <!-- PORTAL 2: STAFF & EMPLOYEE LOGIN PORTAL (SECTION WISE + MANUAL SECTION) -->
        <div id="staff-portal-box" class="hidden p-5 rounded-2xl bg-sky-500/[0.04] border border-sky-500/25">
          <div class="flex items-center gap-2 mb-3 text-sky-300 text-xs font-bold">
            <i class="fa-solid fa-users-gear"></i> STAFF, EMPLOYEE & SECTION-WISE ACCESS PORTAL
          </div>
          <form id="staff-login-form" onsubmit="handleStaffLogin(event)" class="space-y-3.5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1">Authorized Designation</label>
                <select id="login-designation-select"
                  class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950/90 border border-white/10 text-xs text-white focus:outline-none focus:border-amber-400">
                </select>
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1">Section Wise Access</label>
                <select id="login-section-select" onchange="toggleManualLoginSection(this.value)"
                  class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950/90 border border-white/10 text-xs text-white focus:outline-none focus:border-amber-400">
                </select>
              </div>
            </div>

            <!-- Manual Section Input when "Add Manual Section..." is selected -->
            <div id="login-manual-section-wrap" class="hidden">
              <label class="block text-xs font-semibold text-amber-300 mb-1">Enter New Manual Section Name</label>
              <div class="flex gap-2">
                <input type="text" id="login-manual-section-input" placeholder="e.g., Bakery, Delivery, VIP Lounge..."
                  class="flex-1 px-3.5 py-2.5 rounded-xl bg-slate-950/90 border border-amber-500/40 text-xs text-white focus:outline-none focus:border-amber-400" />
                <button type="button" onclick="saveManualSectionFromLogin()"
                  class="px-3.5 py-2.5 rounded-xl bg-amber-500/20 hover:bg-amber-500/30 border border-amber-500/40 text-amber-300 text-xs font-bold cursor-pointer">
                  + Add Section
                </button>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1">Username or Employee ID</label>
                <input type="text" id="staff-login-username" required autocomplete="off" placeholder="e.g., opmanager or M1T-101"
                  class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950/90 border border-white/10 text-xs text-white focus:outline-none focus:border-amber-400" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1">Assigned Password</label>
                <input type="password" id="staff-login-password" required placeholder="Enter password"
                  class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950/90 border border-white/10 text-xs text-white focus:outline-none focus:border-amber-400" />
              </div>
            </div>

            <button type="submit"
              class="w-full py-3.5 rounded-xl ember-gradient ember-gradient-hover text-white font-bold text-sm shadow-lg shadow-orange-600/20 transition flex items-center justify-center gap-2 cursor-pointer">
              <i class="fa-solid fa-right-to-bracket"></i> Sign In to Staff / Employee Portal
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ===================================================================== -->
<!-- 2. MAIN EXECUTIVE COMMAND DASHBOARD                                   -->
<!-- ===================================================================== -->
<div id="dashboard-screen" class="hidden relative z-10 min-h-screen pb-16">
  <div id="app-viewport-container" class="max-w-[1560px] mx-auto px-3 sm:px-6 pt-4 transition-all duration-300">

    <!-- Top Executive Command Header -->
    <header class="glass-card rounded-3xl p-4 sm:p-5 mb-5 border border-white/10 flex flex-wrap items-center justify-between gap-4">
      <div class="flex items-center gap-3.5">
        <div class="w-12 h-12 rounded-2xl ember-gradient flex items-center justify-center shadow-lg shadow-amber-500/25 border border-amber-200/30">
          <i class="fa-solid fa-crown text-white text-xl"></i>
        </div>
        <div>
          <div class="flex items-center gap-2">
            <h1 class="font-display text-lg sm:text-xl font-extrabold gold-foil-text tracking-tight">MALL1 TANDOORI</h1>
            <span class="px-2 py-0.5 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-[10px] font-bold flex items-center gap-1">
              <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 pulse-dot"></span> LIVE
            </span>
          </div>
          <p class="text-[11px] text-slate-400">
            Logged in as <span id="header-user-name" class="text-amber-300 font-semibold">Master Admin</span>
            (<span id="header-user-role">Owner</span>) •
            <span id="header-user-access-badge" class="text-emerald-300 font-bold">Full Access</span>
          </p>
        </div>
      </div>

      <!-- Live Digital Clock & 12-Hour Attendance Window Indicator (12:00 AM to Next 12:00 AM PKT) -->
      <div class="flex flex-wrap items-center gap-3 bg-slate-950/70 px-4 py-2 rounded-2xl border border-white/10">
        <div class="text-right">
          <div class="flex items-center justify-end gap-1.5">
            <div id="live-clock" class="font-display font-extrabold text-base sm:text-lg text-white tracking-wider"></div>
          </div>
          <div id="live-date" class="text-[10px] text-amber-300 font-medium"></div>
          <div class="flex items-center justify-end gap-1.5 mt-0.5">
            <button type="button" onclick="triggerManualMidnightResetTest()" title="Simulate 12:00 AM Midnight Reset"
              class="px-1.5 py-0.5 rounded bg-sky-500/20 hover:bg-sky-500/35 border border-sky-400/40 text-sky-200 text-[9px] font-extrabold cursor-pointer transition">
              <i class="fa-solid fa-clock-rotate-left mr-0.5"></i>12:00 AM Reset
            </button>
          </div>
        </div>
        <div class="h-9 w-px bg-white/10"></div>
        <div>
          <label class="block text-[9px] uppercase tracking-wider text-slate-400 font-bold">Time Zone (12H)</label>
          <select id="global-timezone-select" onchange="saveTimezoneSetting()"
            class="bg-slate-900/90 border border-white/10 rounded-lg px-2 py-1 text-[11px] font-bold text-amber-300 focus:outline-none cursor-pointer mb-1">
            <option value="Asia/Karachi">Pakistan / Karachi (PKT)</option>
            <option value="Asia/Islamabad">Pakistan / Islamabad (PKT)</option>
          </select>
          <div class="flex items-center gap-1.5">
            <span class="text-[9px] uppercase tracking-wider text-slate-400 font-bold">Duty Start:</span>
            <input type="time" id="global-duty-start-time" value="13:00" onchange="saveDutyStartTime()"
              class="bg-transparent text-xs font-bold text-emerald-400 focus:outline-none cursor-pointer" />
            <span id="duty-start-12h-badge" class="text-[10px] font-extrabold text-emerald-300">(01:00 PM)</span>
          </div>
        </div>
      </div>

      <!-- Executive Quick Controls (Android/Desktop Mode, Sound Toggle, Direct WhatsApp Irfan Pitafi, Logout) -->
      <div class="flex flex-wrap items-center gap-2">
        <!-- Android / Desktop View Switcher -->
        <div class="flex items-center bg-slate-950/80 p-1 rounded-xl border border-white/10">
          <button type="button" id="btn-mode-desktop" onclick="setViewportMode('desktop')"
            class="px-2.5 py-1.5 rounded-lg text-xs font-bold bg-amber-500/20 text-amber-300 transition cursor-pointer flex items-center gap-1.5">
            <i class="fa-solid fa-desktop"></i> <span class="hidden sm:inline">Desktop</span>
          </button>
          <button type="button" id="btn-mode-android" onclick="setViewportMode('android')"
            class="px-2.5 py-1.5 rounded-lg text-xs font-bold text-slate-400 hover:text-white transition cursor-pointer flex items-center gap-1.5">
            <i class="fa-brands fa-android text-emerald-400"></i> <span class="hidden sm:inline">Android App</span>
          </button>
        </div>

        <!-- Light / Dark Theme Toggle -->
        <button type="button" id="btn-theme-toggle" onclick="toggleThemeMode()" title="Switch Light / Dark Mode"
          class="px-3 py-2 rounded-xl bg-amber-500/15 border border-amber-500/35 text-amber-300 text-xs font-bold flex items-center gap-1.5 cursor-pointer transition hover:bg-amber-500/25">
          <i class="fa-solid fa-sun theme-toggle-icon"></i>
          <span class="theme-toggle-label">Light Mode</span>
        </button>

        <!-- Voice Announcement Toggle -->
        <button type="button" id="btn-sound-toggle" onclick="toggleVoiceAnnouncements()"
          class="px-3 py-2 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-xs font-bold flex items-center gap-1.5 cursor-pointer transition">
          <i id="sound-icon" class="fa-solid fa-volume-high"></i>
          <span id="sound-label">Voice ON</span>
        </button>

        <!-- Direct WhatsApp Link to Irfan Pitafi (Number Hidden for Privacy) -->
        <a href="https://wa.me/message/SKPDUNCDFSRIO1" target="_blank" rel="noopener noreferrer"
          class="px-3.5 py-2 rounded-xl wa-gradient text-white text-xs font-bold shadow-lg shadow-emerald-600/25 flex items-center gap-1.5 transition">
          <i class="fa-brands fa-whatsapp text-sm"></i>
          <span>Irfan Pitafi • WhatsApp</span>
        </a>

        <!-- Logout -->
        <button type="button" onclick="handleLogout()" title="Sign Out"
          class="p-2.5 rounded-xl bg-rose-500/15 hover:bg-rose-500/25 border border-rose-500/30 text-rose-300 text-xs font-bold cursor-pointer transition">
          <i class="fa-solid fa-right-from-bracket"></i>
        </button>
      </div>
    </header>

    <!-- Quick Role & Employee View Access Mode Switcher Bar (Admin Controls) -->
    <section id="role-view-switcher-bar" class="glass-card rounded-2xl p-3 mb-4 border border-amber-500/25 flex flex-wrap items-center justify-between gap-3">
      <div class="flex flex-wrap items-center gap-2">
        <span class="text-[11px] font-extrabold uppercase tracking-wider text-amber-300 flex items-center gap-1.5">
          <i class="fa-solid fa-user-shield"></i> Active Role & View Mode:
        </span>
        <div class="inline-flex rounded-xl bg-slate-950/90 p-1 border border-white/10 gap-1">
          <button type="button" onclick="quickSwitchRoleMode('Admin')" id="role-pill-Admin"
            class="role-pill-btn px-2.5 py-1 rounded-lg text-[11px] font-bold bg-amber-500/25 text-amber-300 border border-amber-500/40 cursor-pointer">Admin</button>
          <button type="button" onclick="quickSwitchRoleMode('GM')" id="role-pill-GM"
            class="role-pill-btn px-2.5 py-1 rounded-lg text-[11px] font-bold text-slate-400 hover:text-white cursor-pointer">GM</button>
          <button type="button" onclick="quickSwitchRoleMode('OM')" id="role-pill-OM"
            class="role-pill-btn px-2.5 py-1 rounded-lg text-[11px] font-bold text-slate-400 hover:text-white cursor-pointer">OM</button>
          <button type="button" onclick="quickSwitchRoleMode('Employee')" id="role-pill-Employee"
            class="role-pill-btn px-2.5 py-1 rounded-lg text-[11px] font-bold text-slate-400 hover:text-white cursor-pointer">Employee</button>
        </div>
      </div>

      <div class="flex flex-wrap items-center gap-2">
        <span class="text-[11px] font-bold text-amber-300 flex items-center gap-1">
          <i class="fa-solid fa-code-branch"></i> Branch:
        </span>
        <select id="global-branch-filter" onchange="setActiveBranchFilter(this.value)"
          class="px-3 py-1.5 rounded-xl bg-slate-950/90 border border-amber-500/35 text-xs font-bold text-amber-300 focus:outline-none cursor-pointer">
          <option value="ALL">All Branches</option>
        </select>

        <span class="text-[11px] font-bold text-slate-400">Employee View Access:</span>
        <select id="employee-view-mode-select" onchange="changeEmployeeViewMode(this.value)"
          class="px-3 py-1.5 rounded-xl bg-slate-950/90 border border-sky-500/35 text-xs font-bold text-sky-300 focus:outline-none cursor-pointer">
          <option value="ALL_VIEW">All View (Full Roster Visible)</option>
          <option value="LIMITED_VIEW">Limited View (Section / Permitted Staff)</option>
          <option value="OWN_PROFILE_ONLY">Own Profile Only</option>
        </select>
        <select id="own-profile-employee-select" onchange="selectOwnProfileEmployee(this.value)"
          class="hidden px-3 py-1.5 rounded-xl bg-slate-950/90 border border-emerald-500/35 text-xs font-bold text-emerald-300 focus:outline-none cursor-pointer">
        </select>
      </div>
    </section>

    <!-- KPI Telemetry Summary Strip (Clickable Interactive Cards) -->
    <section id="kpi-telemetry-strip" class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-3 mb-5">
      <div onclick="handleKpiCardClick('ALL')" id="kpi-card-ALL" class="kpi-card-btn glass-subcard rounded-2xl p-3.5 border-l-4 border-amber-400">
        <div class="flex items-center justify-between text-slate-400 text-[11px] font-semibold">
          <span>Roster Active</span>
          <i class="fa-solid fa-users text-amber-400"></i>
        </div>
        <div id="kpi-total-staff" class="font-display text-2xl font-extrabold text-white mt-1">0</div>
        <div class="text-[10px] text-slate-400 mt-0.5"><span id="kpi-recycled-ids" class="text-amber-300 font-bold">0</span> recycled IDs • Click</div>
      </div>

      <div onclick="handleKpiCardClick('IN')" id="kpi-card-IN" class="kpi-card-btn glass-subcard rounded-2xl p-3.5 border-l-4 border-emerald-400">
        <div class="flex items-center justify-between text-slate-400 text-[11px] font-semibold">
          <span>Present / On Floor</span>
          <i class="fa-solid fa-user-check text-emerald-400"></i>
        </div>
        <div id="kpi-present-count" class="font-display text-2xl font-extrabold text-emerald-400 mt-1">0</div>
        <div class="text-[10px] text-slate-400 mt-0.5">Marked IN • Click</div>
      </div>

      <div onclick="handleKpiCardClick('OUT')" id="kpi-card-OUT" class="kpi-card-btn glass-subcard rounded-2xl p-3.5 border-l-4 border-orange-500">
        <div class="flex items-center justify-between text-slate-400 text-[11px] font-semibold">
          <span>Out / Break</span>
          <i class="fa-solid fa-person-walking-arrow-right text-orange-400"></i>
        </div>
        <div id="kpi-out-count" class="font-display text-2xl font-extrabold text-orange-400 mt-1">0</div>
        <div class="text-[10px] text-slate-400 mt-0.5">Live break timer • Click</div>
      </div>

      <div onclick="handleKpiCardClick('DUTY_OFF')" id="kpi-card-DUTY_OFF" class="kpi-card-btn glass-subcard rounded-2xl p-3.5 border-l-4 border-teal-400">
        <div class="flex items-center justify-between text-slate-400 text-[11px] font-semibold">
          <span>Duty Completed</span>
          <i class="fa-solid fa-award text-teal-400"></i>
        </div>
        <div id="kpi-dutyoff-count" class="font-display text-2xl font-extrabold text-teal-300 mt-1">0</div>
        <div class="text-[10px] text-teal-300/80 mt-0.5">Shift Verified • Click</div>
      </div>

      <div onclick="handleKpiCardClick('LATE')" id="kpi-card-LATE" class="kpi-card-btn glass-subcard rounded-2xl p-3.5 border-l-4 border-amber-500">
        <div class="flex items-center justify-between text-slate-400 text-[11px] font-semibold">
          <span>Late Present</span>
          <i class="fa-solid fa-clock text-amber-400"></i>
        </div>
        <div id="kpi-late-count" class="font-display text-2xl font-extrabold text-amber-400 mt-1">0</div>
        <div class="text-[10px] text-amber-300 mt-0.5">Marked Late • Click</div>
      </div>

      <div onclick="handleKpiCardClick('ABSENT')" id="kpi-card-ABSENT" class="kpi-card-btn glass-subcard rounded-2xl p-3.5 border-l-4 border-red-600">
        <div class="flex items-center justify-between text-slate-400 text-[11px] font-semibold">
          <span>Absent Marks</span>
          <i class="fa-solid fa-user-xmark text-red-400"></i>
        </div>
        <div id="kpi-absent-count" class="font-display text-2xl font-extrabold text-red-400 mt-1">0</div>
        <div class="text-[10px] text-red-300 mt-0.5">Manual Absent • Click</div>
      </div>

      <div onclick="handleKpiCardClick('LEAVE')" id="kpi-card-LEAVE" class="kpi-card-btn glass-subcard rounded-2xl p-3.5 border-l-4 border-purple-400">
        <div class="flex items-center justify-between text-slate-400 text-[11px] font-semibold">
          <span>On Leave / Off</span>
          <i class="fa-solid fa-calendar-xmark text-purple-400"></i>
        </div>
        <div id="kpi-leave-count" class="font-display text-2xl font-extrabold text-purple-300 mt-1">0</div>
        <div class="text-[10px] text-slate-400 mt-0.5">Notified to Admin</div>
      </div>

      <div onclick="handleKpiCardClick('UNMARKED')" id="kpi-card-UNMARKED" class="kpi-card-btn glass-subcard rounded-2xl p-3.5 border-l-4 border-sky-400">
        <div class="flex items-center justify-between text-slate-400 text-[11px] font-semibold">
          <span>Unmark</span>
          <i class="fa-solid fa-bell text-sky-400"></i>
        </div>
        <div id="kpi-unmarked-count" class="font-display text-2xl font-extrabold text-sky-300 mt-1">0</div>
        <div class="text-[10px] text-sky-300 mt-0.5">12:00 AM Window</div>
      </div>
    </section>

    <!-- Navigation Tabs Bar -->
    <nav id="main-navigation-bar" class="glass-card rounded-3xl p-3 mb-5 border border-white/10 flex flex-col xl:flex-row xl:items-center justify-between gap-3">
      <div id="main-nav-tabs-group" class="flex-1 flex flex-wrap items-center gap-2">
        <button type="button" onclick="switchMainTab('attendance')" id="nav-attendance"
          class="main-nav-btn main-nav-active px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-2 cursor-pointer">
          <i class="fa-solid fa-fingerprint text-amber-400"></i> Live Attendance & Floor Monitor
        </button>
        <button type="button" onclick="switchMainTab('profiles')" id="nav-profiles"
          class="main-nav-btn px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-2 cursor-pointer">
          <i class="fa-solid fa-id-card-clip text-indigo-400"></i> Staff Profiles & Success Rates
        </button>
        <button type="button" onclick="switchMainTab('whatsapp')" id="nav-whatsapp"
          class="main-nav-btn px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-2 cursor-pointer">
          <i class="fa-brands fa-whatsapp text-emerald-400"></i> WhatsApp AI Automation Hub
          <span id="wa-badge-count" class="px-1.5 py-0.5 rounded-full bg-emerald-500 text-slate-950 text-[10px] font-extrabold">0</span>
        </button>
        <button type="button" onclick="switchMainTab('reports')" id="nav-reports"
          class="main-nav-btn px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-2 cursor-pointer">
          <i class="fa-solid fa-file-export text-sky-400"></i> Excel & PDF Reports
        </button>
        <button type="button" onclick="switchMainTab('archive')" id="nav-archive"
          class="main-nav-btn px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-2 cursor-pointer">
          <i class="fa-solid fa-box-archive text-rose-400"></i> Resigned & Recycled IDs
        </button>
        <button type="button" onclick="switchMainTab('lifecycle')" id="nav-lifecycle"
          class="main-nav-btn px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-2 cursor-pointer">
          <i class="fa-solid fa-chart-line text-purple-400"></i> Lifecycle, Leaves & Comparisons
        </button>
        <!-- ADMIN ACCESS & DESIGNATION CONTROL TAB -->
        <button type="button" onclick="switchMainTab('access')" id="nav-access"
          class="main-nav-btn px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-2 cursor-pointer">
          <i class="fa-solid fa-user-lock text-amber-400"></i> Access Control & Admin Numbers
        </button>
      </div>

      <div class="xl:pl-3 xl:border-l xl:border-white/10 shrink-0 flex items-center">
        <button type="button" id="btn-top-enroll" onclick="openEnrollModal()"
          class="px-4 py-2.5 rounded-xl ember-gradient ember-gradient-hover text-white text-xs font-extrabold shadow-lg shadow-orange-600/25 flex items-center gap-2 cursor-pointer transition hover:-translate-y-0.5 whitespace-nowrap">
          <i class="fa-solid fa-user-plus"></i> + Enroll / Add Employee
        </button>
      </div>
    </nav>

    <!-- ================================================================= -->
    <!-- EMPLOYEE SELF-SERVICE PORTAL (WHEN LOGGED IN AS EMPLOYEE)         -->
    <!-- ================================================================= -->
    <div id="employee-self-portal" class="hidden space-y-5"></div>

    <!-- ================================================================= -->
    <!-- TAB 1: LIVE ATTENDANCE & FLOOR DEPARTURE MONITOR                  -->
    <!-- ================================================================= -->
    <div id="tab-view-attendance" class="space-y-5">
      <!-- Filter & Quick Broadcast Strip -->
      <div class="glass-card rounded-2xl p-4 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
          <div class="relative">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            <input type="text" id="attendance-search" oninput="renderAttendanceGrid()" placeholder="Search name, ID, role..."
              class="pl-9 pr-4 py-2 rounded-xl bg-slate-950/80 border border-white/10 text-xs text-white focus:outline-none focus:border-amber-400" />
          </div>
          <select id="attendance-section-filter" onchange="renderAttendanceGrid()"
            class="px-3.5 py-2 rounded-xl bg-slate-950/80 border border-white/10 text-xs text-white focus:outline-none focus:border-amber-400">
          </select>
          <select id="attendance-status-filter" onchange="renderAttendanceGrid()"
            class="px-3.5 py-2 rounded-xl bg-slate-950/80 border border-white/10 text-xs text-white focus:outline-none focus:border-amber-400">
            <option value="ALL">All Statuses</option>
            <option value="IN">Present / On Floor (IN)</option>
            <option value="LATE">Late Present</option>
            <option value="OUT">Out / On Break</option>
            <option value="ABSENT">Absent</option>
            <option value="DUTY_OFF">Duty Completed</option>
            <option value="LEAVE">On Leave / Day Off</option>
            <option value="UNMARKED">Unmark (12:00 AM Window)</option>
          </select>
        </div>

        <div class="flex flex-wrap items-center gap-2">
          <button type="button" id="btn-reset-daily-locks" onclick="resetDailyActionLocks()"
            class="hidden px-3 py-2 rounded-xl bg-amber-500/15 hover:bg-amber-500/25 border border-amber-500/35 text-amber-300 text-xs font-bold flex items-center gap-1.5 cursor-pointer transition">
            <i class="fa-solid fa-rotate-left"></i> Admin Unlock Daily Punches
          </button>
          <button type="button" onclick="broadcastUnmarkedReminder()"
            class="px-3.5 py-2 rounded-xl bg-emerald-500/15 hover:bg-emerald-500/25 border border-emerald-500/35 text-emerald-300 text-xs font-bold flex items-center gap-1.5 cursor-pointer transition">
            <i class="fa-brands fa-whatsapp"></i> AI WhatsApp Summary to Admin
          </button>
        </div>
      </div>

      <!-- Active Late Arrival & Forget-to-Mark Monitor Banner (No Auto-Absent) -->
      <div id="live-late-countdown-box" class="hidden glass-card rounded-2xl p-4 border border-amber-500/40 bg-amber-950/20">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
          <h3 class="text-xs font-extrabold uppercase tracking-wider text-amber-300 flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-amber-400 pulse-dot"></span>
            12:00 AM Window — Late & Unmark Attendance Monitor (PKT 12-Hour)
          </h3>
          <span class="text-[11px] text-amber-200/80 font-semibold">Remains Unmark until marked • Late arrivals can still mark Present (Late)</span>
        </div>
        <div id="live-late-cards" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3"></div>
      </div>

      <!-- Active Out / Break Live Floor Countdown Monitor Banner -->
      <div id="live-out-monitor-box" class="hidden glass-card rounded-2xl p-4 border border-orange-500/35 bg-orange-950/20">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
          <h3 class="text-xs font-extrabold uppercase tracking-wider text-orange-300 flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-orange-400 pulse-dot"></span>
            Live Out / Break Countdown & Return Timer
          </h3>
          <span class="text-[11px] text-slate-400">Live Break Countdown & Elapsed Duration (00h 00m 00s Format)</span>
        </div>
        <div id="live-out-cards" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3"></div>
      </div>

      <!-- Employee Attendance Cards Grid -->
      <div id="attendance-grid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4"></div>
    </div>

    <!-- ================================================================= -->
    <!-- TAB 2: STAFF PROFILES & DAILY/WEEKLY/MONTHLY JOB SUCCESS RATES    -->
    <!-- ================================================================= -->
    <div id="tab-view-profiles" class="hidden space-y-5">
      <div class="glass-card rounded-2xl p-4 flex flex-wrap items-center justify-between gap-3">
        <div>
          <h2 class="font-display text-base font-extrabold text-white">Employee Profiles, Photo IDs & Success Performance Ranking</h2>
          <p class="text-xs text-slate-400">Upload photos, edit profiles, resign or permanently delete records, and rank Success Progress Bars.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
          <label class="text-xs font-bold text-amber-300"><i class="fa-solid fa-arrow-down-wide-short mr-1"></i>Performance Sort:</label>
          <select id="profiles-performance-sort" onchange="renderProfilesGrid()"
            class="px-3.5 py-2 rounded-xl bg-slate-950/90 border border-amber-500/35 text-xs font-bold text-white focus:outline-none focus:border-amber-400 cursor-pointer">
            <option value="HIGH_TO_LOW">High to Low Performance (Top Performers First)</option>
            <option value="LOW_TO_HIGH">Low to High Performance (Needs Attention First)</option>
            <option value="DEFAULT">Default Roster Order</option>
          </select>
        </div>
      </div>
      <div id="profiles-grid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4"></div>
    </div>

    <!-- ================================================================= -->
    <!-- TAB 3: WHATSAPP AI AUTOMATION HUB (IRFAN PITAFI & ADMIN NUMBERS)  -->
    <!-- ================================================================= -->
    <div id="tab-view-whatsapp" class="hidden space-y-5">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <!-- Left Config & Direct Link Card -->
        <div class="lg:col-span-5 glass-card rounded-3xl p-6 border border-emerald-500/25 space-y-4">
          <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl wa-gradient flex items-center justify-center text-white text-2xl shadow-lg">
              <i class="fa-brands fa-whatsapp"></i>
            </div>
            <div>
              <h2 class="font-display text-lg font-extrabold text-white">WhatsApp AI Automation</h2>
              <p class="text-xs text-emerald-300 font-semibold">Primary: Irfan Pitafi • Official Admin (+ Multi-Admin)</p>
            </div>
          </div>

          <div class="p-3.5 rounded-2xl bg-slate-950/80 border border-white/10 space-y-2 text-xs">
            <div class="flex items-center justify-between">
              <span class="text-slate-400">Executive WhatsApp Number:</span>
              <span class="font-bold text-emerald-300"><i class="fa-solid fa-shield-halved mr-1"></i>Private (Hidden)</span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-slate-400">Direct Business Link:</span>
              <a href="https://wa.me/message/SKPDUNCDFSRIO1" target="_blank" class="text-emerald-400 hover:underline font-bold">
                wa.me/message/SKPDUNCDFSRIO1 <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
              </a>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-slate-400">Scheduled Duty Start Time:</span>
              <span id="wa-panel-duty-time" class="font-bold text-amber-300">01:00 PM</span>
            </div>
          </div>

          <!-- Active Admin WhatsApp Recipients Box -->
          <div class="p-3.5 rounded-2xl bg-emerald-500/10 border border-emerald-500/25 space-y-2">
            <div class="flex items-center justify-between">
              <span class="text-xs font-bold text-emerald-300"><i class="fa-solid fa-bell mr-1"></i> Active Admin Alert Numbers</span>
              <button type="button" onclick="switchMainTab('access')" class="text-[10px] text-amber-300 underline cursor-pointer">
                + Add/Manage Numbers
              </button>
            </div>
            <div id="wa-hub-admin-numbers-list" class="space-y-1.5 text-xs"></div>
          </div>

          <!-- Automation Rules Toggles -->
          <div class="space-y-2.5">
            <label class="flex items-center justify-between p-3 rounded-xl bg-white/[0.03] border border-white/10 cursor-pointer">
              <div>
                <p class="text-xs font-bold text-white">Auto-Alert on Leave / Day Off Marking</p>
                <p class="text-[11px] text-slate-400">Generates instant WhatsApp alert when staff marks Leave or Day Off</p>
              </div>
              <input type="checkbox" id="wa-rule-leave" checked class="w-4 h-4 accent-emerald-500" />
            </label>

            <label class="flex items-center justify-between p-3 rounded-xl bg-white/[0.03] border border-white/10 cursor-pointer">
              <div>
                <p class="text-xs font-bold text-white">Auto-Alert on Late Duty IN</p>
                <p class="text-[11px] text-slate-400">Triggers if Duty IN is marked after Duty Start Time</p>
              </div>
              <input type="checkbox" id="wa-rule-delay" checked class="w-4 h-4 accent-emerald-500" />
            </label>

            <label class="flex items-center justify-between p-3 rounded-xl bg-white/[0.03] border border-white/10 cursor-pointer">
              <div>
                <p class="text-xs font-bold text-white">Auto-Open WhatsApp on Trigger</p>
                <p class="text-[11px] text-slate-400">Automatically opens WhatsApp dispatch window on alert</p>
              </div>
              <input type="checkbox" id="wa-rule-autoopen" class="w-4 h-4 accent-emerald-500" />
            </label>
          </div>

          <div class="pt-2 flex flex-col sm:flex-row gap-2">
            <a href="https://wa.me/message/SKPDUNCDFSRIO1" target="_blank"
              class="flex-1 py-3 px-4 rounded-xl wa-gradient text-white text-xs font-bold text-center shadow-lg flex items-center justify-center gap-2">
              <i class="fa-brands fa-whatsapp text-base"></i> Message Irfan Pitafi Now
            </a>
            <button type="button" onclick="sendFullShiftReportToIrfan()"
              class="flex-1 py-3 px-4 rounded-xl bg-amber-500/20 hover:bg-amber-500/30 border border-amber-500/40 text-amber-300 text-xs font-bold cursor-pointer">
              <i class="fa-solid fa-paper-plane mr-1"></i> Dispatch Live Shift Digest
            </button>
          </div>
        </div>

        <!-- Right AI Automation Event Feed & Unmarked Staff Quick Ping -->
        <div class="lg:col-span-7 glass-card rounded-3xl p-6 space-y-4">
          <div class="flex items-center justify-between">
            <div>
              <h3 class="font-display text-base font-extrabold text-white">AI Automation Dispatch Log & Unmark Staff Follow-Up</h3>
              <p class="text-xs text-slate-400">One-click send to all configured Admin WhatsApp numbers or ping unmark staff directly.</p>
            </div>
            <button type="button" onclick="clearWaLogs()" class="text-xs text-slate-400 hover:text-rose-400 cursor-pointer">
              Clear Log
            </button>
          </div>

          <!-- Unmarked Staff Direct Contact Strip -->
          <div class="p-3.5 rounded-2xl bg-sky-500/10 border border-sky-500/25">
            <p class="text-xs font-bold text-sky-300 mb-2">
              <i class="fa-solid fa-user-clock mr-1"></i> Unmark / Missing Info Staff — Direct WhatsApp Follow-Up
            </p>
            <div id="wa-unmarked-list" class="flex flex-wrap gap-2"></div>
          </div>

          <!-- Automated WhatsApp Dispatches -->
          <div id="wa-automation-feed" class="space-y-2.5 max-h-[420px] overflow-y-auto pr-1"></div>
        </div>
      </div>
    </div>

    <!-- ================================================================= -->
    <!-- TAB 4: EXCEL & PDF EXPORT CENTER (DAILY / WEEKLY / MONTHLY)       -->
    <!-- ================================================================= -->
    <div id="tab-view-reports" class="hidden space-y-5">
      <div class="glass-card rounded-3xl p-6">
        <div class="flex flex-wrap items-center justify-between gap-4 pb-5 border-b border-white/10">
          <div>
            <h2 class="font-display text-lg font-extrabold text-white">Executive Attendance & Performance Export Suite</h2>
            <p class="text-xs text-slate-400">Export All Sections, Specific Section, or Limited Selected Employees in Excel (.xlsx) or PDF (.pdf) across Daily, Weekly, or Monthly periods.</p>
          </div>
          <div class="flex flex-wrap gap-2">
            <button type="button" onclick="exportAttendanceReport('excel')"
              class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-lg flex items-center gap-2 cursor-pointer">
              <i class="fa-solid fa-file-excel"></i> Export Excel (.xlsx)
            </button>
            <button type="button" onclick="exportAttendanceReport('pdf')"
              class="px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold shadow-lg flex items-center gap-2 cursor-pointer">
              <i class="fa-solid fa-file-pdf"></i> Export PDF Report
            </button>
          </div>
        </div>

        <!-- Export Filters -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 my-5">
          <div>
            <label class="block text-xs font-semibold text-slate-300 mb-1.5">1. Timeframe Period</label>
            <select id="export-timeframe" onchange="renderReportPreview()"
              class="w-full px-4 py-2.5 rounded-xl bg-slate-950/90 border border-white/10 text-xs text-white focus:outline-none focus:border-amber-400">
              <option value="daily">Daily Report (Today's Shift)</option>
              <option value="weekly">Weekly Summary (Last 7 Days)</option>
              <option value="monthly">Monthly Summary (30-Day Telemetry)</option>
            </select>
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-300 mb-1.5">2. Scope / Section Filter</label>
            <select id="export-scope" onchange="toggleLimitedEmployeeSelector(); renderReportPreview();"
              class="w-full px-4 py-2.5 rounded-xl bg-slate-950/90 border border-white/10 text-xs text-white focus:outline-none focus:border-amber-400">
            </select>
          </div>

          <div id="limited-employees-box" class="hidden">
            <label class="block text-xs font-semibold text-amber-300 mb-1.5">3. Select Specific Employees</label>
            <div id="limited-employees-checkboxes" class="max-h-28 overflow-y-auto p-2.5 rounded-xl bg-slate-950/90 border border-amber-500/30 space-y-1.5 text-xs"></div>
          </div>
        </div>

        <!-- Live Report Preview Table -->
        <div class="overflow-x-auto rounded-2xl border border-white/10">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-slate-950/90 text-[11px] uppercase tracking-wider text-amber-300 border-b border-white/10">
                <th class="p-3">Emp ID</th>
                <th class="p-3">Employee Name</th>
                <th class="p-3">Section</th>
                <th class="p-3">Status</th>
                <th class="p-3">Duty IN</th>
                <th class="p-3">Out / Break Logs</th>
                <th class="p-3">Worked Hours</th>
                <th class="p-3">Success Rate</th>
              </tr>
            </thead>
            <tbody id="report-preview-tbody" class="divide-y divide-white/5 text-xs"></tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- ================================================================= -->
    <!-- TAB 5: RESIGNED STAFF ARCHIVE & RECYCLED ID POOL                  -->
    <!-- ================================================================= -->
    <div id="tab-view-archive" class="hidden space-y-5">
      <div class="glass-card rounded-3xl p-6">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
          <div>
            <h2 class="font-display text-lg font-extrabold text-white">Resigned Staff Permanent Archive & Recycled ID Pool</h2>
            <p class="text-xs text-slate-400">Resigned employees are permanently saved with a RESIGNED tag. You can rejoin them, hide them from panel view, or permanently delete records if needed.</p>
          </div>
          <div class="flex flex-wrap items-center gap-2">
            <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-950/80 border border-white/10 text-xs text-slate-300 cursor-pointer">
              <input type="checkbox" id="toggle-show-hidden-resigned" onchange="renderResignedArchive()" class="accent-amber-500" />
              <span>Show Hidden Resigned Records</span>
            </label>
            <div id="recycled-ids-badges" class="flex flex-wrap items-center gap-2"></div>
          </div>
        </div>

        <div id="resigned-archive-list" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4"></div>
      </div>
    </div>

    <!-- ================================================================= -->
    <!-- TAB: LIFECYCLE, LEAVES, ABSENT TRACKER & EMPLOYEE COMPARISONS     -->
    <!-- ================================================================= -->
    <div id="tab-view-lifecycle" class="hidden space-y-5">
      <div class="glass-card rounded-2xl p-3 flex flex-wrap items-center justify-between gap-2 border border-purple-500/25">
        <div class="flex flex-wrap gap-1.5">
          <button type="button" onclick="switchLifecycleSubTab('reg-resign')" id="lc-subbtn-reg-resign"
            class="lc-subbtn px-3.5 py-2 rounded-xl text-xs font-bold bg-amber-500/20 text-amber-300 border border-amber-500/35 cursor-pointer">
            <i class="fa-solid fa-user-plus mr-1"></i> Registrations vs. Resignations
          </button>
          <button type="button" onclick="switchLifecycleSubTab('leaves-absent')" id="lc-subbtn-leaves-absent"
            class="lc-subbtn px-3.5 py-2 rounded-xl text-xs font-bold text-slate-400 hover:text-white cursor-pointer">
            <i class="fa-solid fa-calendar-check mr-1"></i> Sequential Absents & Yearly Leaves
          </button>
          <button type="button" onclick="switchLifecycleSubTab('comparisons')" id="lc-subbtn-comparisons"
            class="lc-subbtn px-3.5 py-2 rounded-xl text-xs font-bold text-slate-400 hover:text-white cursor-pointer">
            <i class="fa-solid fa-code-compare mr-1"></i> Success Timeline & Employee vs. Employee
          </button>
          <button type="button" onclick="switchLifecycleSubTab('rejoin-records')" id="lc-subbtn-rejoin-records"
            class="lc-subbtn px-3.5 py-2 rounded-xl text-xs font-bold text-slate-400 hover:text-white cursor-pointer">
            <i class="fa-solid fa-rotate mr-1"></i> Rejoin Duration & Designation History
          </button>
        </div>

        <!-- Single / Selected / All PDF & Excel Export Controls -->
        <div class="flex flex-wrap items-center gap-2">
          <select id="lc-export-selection-mode" onchange="toggleLcEmployeeSelector()"
            class="px-3 py-1.5 rounded-xl bg-slate-950/90 border border-white/10 text-xs text-white">
            <option value="ALL">Export: All Employees</option>
            <option value="SELECTED">Export: Selected Employees</option>
            <option value="SINGLE">Export: Single Employee</option>
          </select>
          <select id="lc-export-single-emp" class="hidden px-3 py-1.5 rounded-xl bg-slate-950/90 border border-amber-500/35 text-xs text-amber-300"></select>
          <button type="button" onclick="exportLifecycleReport('excel')"
            class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold cursor-pointer">
            <i class="fa-solid fa-file-excel mr-1"></i> Excel
          </button>
          <button type="button" onclick="exportLifecycleReport('pdf')"
            class="px-3 py-1.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold cursor-pointer">
            <i class="fa-solid fa-file-pdf mr-1"></i> PDF
          </button>
        </div>
      </div>

      <div id="lc-selected-employees-box" class="hidden glass-card rounded-2xl p-3 border border-amber-500/30">
        <p class="text-xs font-bold text-amber-300 mb-2">Select Employees for Combined Lifecycle & Leave Export:</p>
        <div id="lc-selected-checkboxes" class="flex flex-wrap gap-3 text-xs"></div>
      </div>

      <!-- SUB-VIEW 1: DAY / WEEK / MONTH / YEAR REGISTRATIONS VS RESIGNATIONS -->
      <div id="lc-view-reg-resign" class="glass-card rounded-3xl p-6 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 pb-4">
          <div>
            <h3 class="font-display text-lg font-extrabold text-white">Registrations vs. Resignations Analytics</h3>
            <p class="text-xs text-slate-400">Track Day, Week, Month, and Year staff onboarding vs. departures with instant Excel & PDF export.</p>
          </div>
          <div class="flex items-center gap-2">
            <select id="reg-resign-period" onchange="renderLifecycleAnalytics()"
              class="px-3.5 py-2 rounded-xl bg-slate-950/90 border border-amber-500/35 text-xs font-bold text-amber-300">
              <option value="DAY">Today (Day View)</option>
              <option value="WEEK">This Week (7 Days)</option>
              <option value="MONTH" selected>This Month (30 Days)</option>
              <option value="YEAR">This Year (365 Days)</option>
            </select>
            <button type="button" onclick="exportRegResignReport('excel')" class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold cursor-pointer">
              <i class="fa-solid fa-file-excel mr-1"></i> Export Excel
            </button>
            <button type="button" onclick="exportRegResignReport('pdf')" class="px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold cursor-pointer">
              <i class="fa-solid fa-file-pdf mr-1"></i> Export PDF
            </button>
          </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3" id="reg-resign-kpi-cards"></div>
        <div class="overflow-x-auto rounded-2xl border border-white/10">
          <table class="w-full text-left border-collapse text-xs">
            <thead>
              <tr class="bg-slate-950/90 text-[10px] uppercase tracking-wider text-amber-300 border-b border-white/10">
                <th class="p-3">Period</th>
                <th class="p-3">New Registrations</th>
                <th class="p-3">Resignations</th>
                <th class="p-3">Rejoins</th>
                <th class="p-3">Net Headcount Change</th>
                <th class="p-3">Retention Rate</th>
              </tr>
            </thead>
            <tbody id="reg-resign-tbody" class="divide-y divide-white/5"></tbody>
          </table>
        </div>
      </div>

      <!-- SUB-VIEW 2: SEQUENTIAL ABSENT DAYS TRACKER, >4 LEAVE HIGHLIGHTS & YEARLY COUNTERS -->
      <div id="lc-view-leaves-absent" class="hidden glass-card rounded-3xl p-6 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 pb-4">
          <div>
            <h3 class="font-display text-lg font-extrabold text-white">Sequential Absent Days, >4 Leave Alerts & Yearly Leave Quotas</h3>
            <p class="text-xs text-slate-400">Automatically highlights staff exceeding 4 monthly/weekly leaves, tracks consecutive absent streaks, and logs Yearly Sick, Tour, and Wife Pregnancy leaves.</p>
          </div>
          <button type="button" onclick="openSpecialLeaveModal()" class="px-4 py-2 rounded-xl ember-gradient text-white text-xs font-bold cursor-pointer">
            + Log Yearly Leave / Absent Streak
          </button>
        </div>

        <div id="leaves-absent-grid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4"></div>
      </div>

      <!-- SUB-VIEW 3: SUCCESS RATE TIMELINE & EMPLOYEE-VS-EMPLOYEE COMPARISONS -->
      <div id="lc-view-comparisons" class="hidden glass-card rounded-3xl p-6 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 pb-4">
          <div>
            <h3 class="font-display text-lg font-extrabold text-white">Success Rate Timeline & Employee-vs-Employee Comparison</h3>
            <p class="text-xs text-slate-400">Compare two employees side-by-side across Daily, Weekly, Monthly, and Yearly punctuality, breaks, leaves, and job success trajectory.</p>
          </div>
          <div class="flex flex-wrap items-center gap-2">
            <select id="compare-emp-a" onchange="renderEmployeeComparison()"
              class="px-3.5 py-2 rounded-xl bg-slate-950/90 border border-emerald-500/40 text-xs font-bold text-emerald-300"></select>
            <span class="text-xs font-extrabold text-amber-400">VS</span>
            <select id="compare-emp-b" onchange="renderEmployeeComparison()"
              class="px-3.5 py-2 rounded-xl bg-slate-950/90 border border-sky-500/40 text-xs font-bold text-sky-300"></select>
          </div>
        </div>

        <div id="employee-comparison-stage" class="space-y-4"></div>
      </div>

      <!-- SUB-VIEW 4: REJOIN ELAPSED DURATION & DESIGNATION COMPARISON -->
      <div id="lc-view-rejoin-records" class="hidden glass-card rounded-3xl p-6 space-y-4">
        <div class="border-b border-white/10 pb-3">
          <h3 class="font-display text-lg font-extrabold text-white">Rejoined Employees: Elapsed Gap Duration & Designation Comparison</h3>
          <p class="text-xs text-slate-400">Tracks former resigned employees who rejoined Mall1 Tandoori, comparing previous vs. current designation and total time away.</p>
        </div>
        <div id="rejoin-history-grid" class="grid grid-cols-1 md:grid-cols-2 gap-4"></div>
      </div>
    </div>

    <!-- ================================================================= -->
    <!-- TAB 6: ACCESS CONTROL, DESIGNATIONS, SECTIONS & ADMIN NUMBERS     -->
    <!-- ================================================================= -->
    <div id="tab-view-access" class="hidden space-y-5">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

        <!-- Left Column: User Access Management (Operation Manager, GM Sb, RM Sb, Supervisors, Guards, Employees, etc.) -->
        <div class="lg:col-span-7 glass-card rounded-3xl p-6 space-y-5 border border-amber-500/20">
          <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 pb-4">
            <div>
              <h2 class="font-display text-lg font-extrabold text-white">Allowed Users Login Panel & Access Control</h2>
              <p class="text-xs text-slate-400">Grant, edit, or delete user credentials, designations, section permissions, and employee IDs.</p>
            </div>
            <span id="access-mode-indicator" class="px-3 py-1 rounded-full bg-amber-500/20 text-amber-300 text-xs font-bold">
              Admin Control Panel
            </span>
          </div>

          <!-- Admin Toggle for Employee IDs Visibility & Live Location Share -->
          <div class="p-4 rounded-2xl bg-emerald-500/[0.06] border border-emerald-500/25 flex flex-wrap items-center justify-between gap-3">
            <div>
              <p class="text-xs font-extrabold text-emerald-300 flex items-center gap-1.5">
                <i class="fa-solid fa-id-badge"></i> Employee IDs & Live Location Share Switch (Admin Control)
              </p>
              <p class="text-[11px] text-slate-400 mt-0.5">Toggle ON/OFF to enable or disable Employee ID badges and Employee Live Tracking Location sharing across all panels.</p>
            </div>
            <label class="inline-flex items-center gap-2.5 cursor-pointer bg-slate-950/90 px-3.5 py-2 rounded-xl border border-white/10">
              <input type="checkbox" id="toggle-employee-ids-enabled" onchange="toggleEmployeeIdsFeature(this.checked)" checked class="w-4 h-4 accent-emerald-500 cursor-pointer" />
              <span id="toggle-employee-ids-label" class="text-xs font-extrabold text-emerald-300">ON (Active)</span>
            </label>
          </div>

          <!-- Create / Edit User Access Form (Visible to Admin / Full Access) -->
          <form id="user-access-form" onsubmit="handleSavePortalUser(event)" class="p-4 rounded-2xl bg-slate-950/70 border border-white/10 space-y-3">
            <input type="hidden" id="portal-user-edit-id" />
            <p id="portal-user-form-title" class="text-xs font-bold text-amber-300 uppercase tracking-wider">
              + Grant New User Access / Edit Login Credentials
            </p>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
              <div>
                <label class="block text-[11px] text-slate-300 mb-1">Full Name / Display Name</label>
                <input type="text" id="pu-fullname" required placeholder="e.g., Tariq Mahmood"
                  class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-white/10 text-xs text-white focus:outline-none focus:border-amber-400" />
              </div>
              <div>
                <label class="block text-[11px] text-slate-300 mb-1">Login Username / Emp ID</label>
                <input type="text" id="pu-username" required placeholder="e.g., gm_tariq or M1T-101"
                  class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-white/10 text-xs text-white focus:outline-none focus:border-amber-400" />
              </div>
              <div>
                <label class="block text-[11px] text-slate-300 mb-1">Login Password</label>
                <input type="text" id="pu-password" required placeholder="Set password"
                  class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-white/10 text-xs text-white focus:outline-none focus:border-amber-400" />
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
              <div>
                <label class="block text-[11px] text-slate-300 mb-1">Designation</label>
                <select id="pu-designation"
                  class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-white/10 text-xs text-white focus:outline-none focus:border-amber-400">
                </select>
              </div>
              <div>
                <label class="block text-[11px] text-slate-300 mb-1">Branch Assignment</label>
                <select id="pu-branch"
                  class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-amber-500/30 text-xs font-bold text-amber-300 focus:outline-none focus:border-amber-400">
                  <option value="ALL">All Branches</option>
                </select>
              </div>
              <div>
                <label class="block text-[11px] text-slate-300 mb-1">Section Assignment</label>
                <select id="pu-section"
                  class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-white/10 text-xs text-white focus:outline-none focus:border-amber-400">
                </select>
              </div>
              <div>
                <label class="block text-[11px] text-slate-300 mb-1">Access Permission Level</label>
                <select id="pu-permission"
                  class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-amber-500/30 text-xs font-bold text-amber-300 focus:outline-none focus:border-amber-400">
                  <option value="FULL">Full Access (All Controls)</option>
                  <option value="LIMITED">Limited Access (Mark Attendance Only)</option>
                  <option value="VIEW_ONLY">Only View Access (Read Only)</option>
                  <option value="EMPLOYEE_SELF">Employee Self-View + Live Location Share</option>
                </select>
              </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
              <label class="inline-flex items-center gap-2 text-xs text-rose-300 font-semibold cursor-pointer">
                <input type="checkbox" id="pu-can-delete" class="accent-rose-500 w-4 h-4" />
                <span>Admin Permission: Allow Deleting Employee Profiles</span>
              </label>
              <div class="flex gap-2">
                <button type="button" id="pu-cancel-edit-btn" onclick="resetPortalUserForm()" class="hidden px-3 py-2 rounded-xl bg-white/5 text-xs text-slate-300 cursor-pointer">
                  Cancel Edit
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl ember-gradient text-white text-xs font-bold cursor-pointer">
                  <i class="fa-solid fa-key mr-1"></i> Save User Credentials & Access
                </button>
              </div>
            </div>
          </form>

          <!-- Per-Employee View & Access Settings -->
          <div class="p-4 rounded-2xl bg-slate-950/75 border border-sky-500/25 space-y-3">
            <div class="flex items-center justify-between">
              <div>
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-sky-300">Per-Employee View & Access Settings</h3>
                <p class="text-[11px] text-slate-400">Configure each employee's individual view permission and employee login password.</p>
              </div>
            </div>
            <div id="per-employee-access-list" class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 max-h-60 overflow-y-auto pr-1"></div>
          </div>

          <!-- Active Portal Users Table -->
          <div class="overflow-x-auto rounded-2xl border border-white/10">
            <table class="w-full text-left border-collapse text-xs">
              <thead>
                <tr class="bg-slate-950/90 text-[10px] uppercase tracking-wider text-amber-300 border-b border-white/10">
                  <th class="p-3">User / Login</th>
                  <th class="p-3">Designation & Section</th>
                  <th class="p-3">Password</th>
                  <th class="p-3">Access Level</th>
                  <th class="p-3 text-right">Admin Actions</th>
                </tr>
              </thead>
              <tbody id="portal-users-tbody" class="divide-y divide-white/5"></tbody>
            </table>
          </div>
        </div>

        <!-- Right Column: Admin WhatsApp Numbers + Manual Sections & Designations -->
        <div class="lg:col-span-5 space-y-5">

          <!-- Admin WhatsApp Numbers Manager -->
          <div class="glass-card rounded-3xl p-6 space-y-4 border border-emerald-500/25">
            <div>
              <h3 class="font-display text-base font-extrabold text-white flex items-center gap-2">
                <i class="fa-brands fa-whatsapp text-emerald-400"></i> Admin & Relevant Person Numbers
              </h3>
              <p class="text-xs text-slate-400">Add Admin or relevant numbers to receive Leave, Late, and Employee Live Location shares.</p>
            </div>

            <form id="admin-number-form" onsubmit="handleAddAdminNumber(event)" class="grid grid-cols-1 sm:grid-cols-12 gap-2">
              <input type="text" id="admin-num-name" required placeholder="Admin Name (e.g. GM Sb)"
                class="sm:col-span-5 px-3 py-2 rounded-xl bg-slate-950/90 border border-white/10 text-xs text-white focus:outline-none focus:border-emerald-400" />
              <input type="tel" id="admin-num-phone" required placeholder="03XXXXXXXXX"
                class="sm:col-span-4 px-3 py-2 rounded-xl bg-slate-950/90 border border-white/10 text-xs text-white focus:outline-none focus:border-emerald-400" />
              <button type="submit" class="sm:col-span-3 py-2 px-3 rounded-xl wa-gradient text-white text-xs font-bold cursor-pointer">
                + Add
              </button>
            </form>

            <div id="admin-numbers-list" class="space-y-2 max-h-48 overflow-y-auto"></div>
          </div>

          <!-- Multi-Branch & Gmail Notifications Manager -->
          <div class="glass-card rounded-3xl p-6 space-y-4 border border-amber-500/25">
            <div>
              <h3 class="font-display text-base font-extrabold text-white flex items-center gap-2">
                <i class="fa-solid fa-code-branch text-amber-400"></i> Restaurant Branches Manager
              </h3>
              <p class="text-xs text-slate-400">Add or remove restaurant branches across cities (e.g., Burewala, Lahore, Multan).</p>
            </div>
            <form onsubmit="handleAddBranch(event)" class="flex gap-2">
              <input type="text" id="new-branch-name" required placeholder="New Branch (e.g., Lahore Branch)"
                class="flex-1 px-3 py-2 rounded-xl bg-slate-950/90 border border-white/10 text-xs text-white focus:outline-none focus:border-amber-400" />
              <button type="submit" class="px-3.5 py-2 rounded-xl ember-gradient text-white text-xs font-bold cursor-pointer">
                + Branch
              </button>
            </form>
            <div id="branches-tags-list" class="flex flex-wrap gap-1.5"></div>

            <div class="h-px bg-white/10 my-2"></div>

            <div>
              <h3 class="font-display text-base font-extrabold text-white flex items-center gap-2">
                <i class="fa-solid fa-envelope text-emerald-400"></i> Gmail Notification Alerts (Free SMTP)
              </h3>
              <p class="text-xs text-slate-400">Receive instant Gmail alerts on Leave Requests, Approvals & Overtime without needing a custom domain.</p>
            </div>
            <form onsubmit="handleSaveGmailSettings(event)" class="space-y-2.5 text-xs">
              <div>
                <label class="block text-[11px] font-semibold text-slate-300 mb-1">Admin Notification Gmail(s) (comma-separated)</label>
                <input type="text" id="gmail-notify-to-input" placeholder="e.g., owner@gmail.com, manager@gmail.com"
                  class="w-full px-3 py-2 rounded-xl bg-slate-950/90 border border-white/10 text-white focus:outline-none focus:border-emerald-400" />
              </div>
              <div class="flex flex-wrap items-center justify-between gap-2">
                <label class="inline-flex items-center gap-2 text-slate-300 cursor-pointer">
                  <input type="checkbox" id="gmail-notify-enabled-checkbox" class="rounded bg-slate-900 border-white/20 text-emerald-500" />
                  <span>Auto-Send Gmail Alerts</span>
                </label>
                <div class="flex items-center gap-2">
                  <button type="submit" class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold cursor-pointer">
                    Save Gmail
                  </button>
                  <button type="button" onclick="sendTestGmailNotification()" class="px-3.5 py-2 rounded-xl bg-sky-600/80 hover:bg-sky-500 text-white text-xs font-bold cursor-pointer">
                    <i class="fa-solid fa-paper-plane mr-1"></i> Test Email
                  </button>
                </div>
              </div>
            </form>
          </div>

          <!-- Manual Sections & Manual Designations Manager -->
          <div class="glass-card rounded-3xl p-6 space-y-4 border border-white/10">
            <div>
              <h3 class="font-display text-base font-extrabold text-white">Manual Sections & Designations</h3>
              <p class="text-xs text-slate-400">Add custom sections or custom designations anytime.</p>
            </div>

            <!-- Add Manual Section -->
            <form onsubmit="handleAddManualSection(event)" class="flex gap-2">
              <input type="text" id="new-manual-section-name" required placeholder="New Section (e.g., Bakery, Delivery)"
                class="flex-1 px-3 py-2 rounded-xl bg-slate-950/90 border border-white/10 text-xs text-white focus:outline-none focus:border-amber-400" />
              <button type="submit" class="px-3.5 py-2 rounded-xl bg-amber-500/20 hover:bg-amber-500/30 border border-amber-500/40 text-amber-300 text-xs font-bold cursor-pointer">
                + Section
              </button>
            </form>
            <div id="sections-tags-list" class="flex flex-wrap gap-1.5"></div>

            <div class="h-px bg-white/10 my-2"></div>

            <!-- Add Manual Designation -->
            <form onsubmit="handleAddManualDesignation(event)" class="flex gap-2">
              <input type="text" id="new-manual-designation-name" required placeholder="New Designation (e.g., Cash Officer)"
                class="flex-1 px-3 py-2 rounded-xl bg-slate-950/90 border border-white/10 text-xs text-white focus:outline-none focus:border-sky-400" />
              <button type="submit" class="px-3.5 py-2 rounded-xl bg-sky-500/20 hover:bg-sky-500/30 border border-sky-500/40 text-sky-300 text-xs font-bold cursor-pointer">
                + Role
              </button>
            </form>
            <div id="designations-tags-list" class="flex flex-wrap gap-1.5"></div>
          </div>


          <!-- Permanent Data Backup & Update Protection Vault -->
          <div class="glass-card rounded-3xl p-6 space-y-4 border border-sky-500/30">
            <div class="flex items-center justify-between">
              <div>
                <h3 class="font-display text-base font-extrabold text-white flex items-center gap-2">
                  <i class="fa-solid fa-database text-sky-400"></i> Permanent Backup & Update Vault
                </h3>
                <p class="text-xs text-slate-400">All employee profiles, attendance history & logs are auto-backed up so future app updates never erase previous data.</p>
              </div>
              <span id="backup-vault-status" class="px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-[10px] font-bold">
                Auto-Protected
              </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
              <button type="button" onclick="downloadFullBackupFile()"
                class="py-2.5 px-3.5 rounded-xl bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold flex items-center justify-center gap-1.5 cursor-pointer shadow-lg">
                <i class="fa-solid fa-download"></i> Download Full Backup (.json)
              </button>
              <label class="py-2.5 px-3.5 rounded-xl bg-amber-500/20 hover:bg-amber-500/30 border border-amber-500/40 text-amber-300 text-xs font-bold flex items-center justify-center gap-1.5 cursor-pointer">
                <i class="fa-solid fa-upload"></i> Restore / Merge Backup
                <input type="file" accept=".json" onchange="handleRestoreBackupFile(event)" class="hidden" />
              </label>
            </div>
            <div id="backup-vault-info" class="text-[11px] text-slate-400 bg-slate-950/70 p-2.5 rounded-xl border border-white/5">
              Last Auto-Snapshot: Active & Synced
            </div>
          </div>

        </div>
      </div>
    </div>

    <div id="tab-view-taskmanager" class="hidden space-y-5">
      <div class="glass-card rounded-3xl p-5 border border-amber-500/30 flex flex-wrap items-center justify-between gap-4">
        <div>
          <h2 class="font-display text-lg font-extrabold text-white flex items-center gap-2">
            <i class="fa-solid fa-list-check text-amber-400"></i> Mall1 Tandoori Task Manager & 100% Reputation Engine
          </h2>
          <p class="text-xs text-slate-400 mt-0.5">
            Sequential Multi-Senior Queue • 5-Star Rating • Submit / Retask / Cancel • 100% Reputation Score
          </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
          <select id="tm-filter-employee" onchange="renderTaskManager()"
            class="px-3 py-2 rounded-xl bg-slate-950/90 border border-white/10 text-xs text-white">
            <option value="ALL">All Employees</option>
          </select>
          <select id="tm-filter-status" onchange="renderTaskManager()"
            class="px-3 py-2 rounded-xl bg-slate-950/90 border border-white/10 text-xs text-white">
            <option value="ALL">All Task Statuses</option>
            <option value="Pending Task">Pending Task</option>
            <option value="Working Task">Working Task</option>
            <option value="Completed (Waiting for Approval)">Waiting for Approval</option>
            <option value="Completed Task">Done (Approved)</option>
            <option value="Retask">Retask</option>
            <option value="Cancelled">Cancelled</option>
          </select>
          <button type="button" onclick="exportTaskManager('excel')"
            class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold cursor-pointer">
            <i class="fa-solid fa-file-excel mr-1"></i> Excel
          </button>
          <button type="button" onclick="exportTaskManager('pdf')"
            class="px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold cursor-pointer">
            <i class="fa-solid fa-file-pdf mr-1"></i> PDF
          </button>
        </div>
      </div>

      <form id="tm-task-form" onsubmit="handleSaveTaskItem(event)" class="glass-card rounded-3xl p-5 border border-white/10 space-y-3">
        <input type="hidden" id="tm-edit-task-id" />
        <div class="flex items-center justify-between">
          <h3 id="tm-form-title" class="text-xs font-extrabold uppercase tracking-wider text-amber-300">
            + Assign / Add New Task (Admin / CEO / GM / OM / RM)
          </h3>
          <button type="button" id="tm-cancel-edit-btn" onclick="resetTaskForm()" class="hidden text-xs text-slate-400 hover:text-white cursor-pointer">
            Cancel Edit
          </button>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 text-xs">
          <div>
            <label class="block text-[11px] text-slate-300 mb-1">Senior / Assigner Role</label>
            <select id="tm-assigned-by-role" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-white/10 text-white">
              <option value="Admin">Admin</option>
              <option value="CEO">CEO</option>
              <option value="GM">GM</option>
              <option value="OM">OM</option>
              <option value="RM">RM</option>
            </select>
          </div>
          <div>
            <label class="block text-[11px] text-slate-300 mb-1">Assigned To (Employee)</label>
            <select id="tm-assigned-to" required class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-white/10 text-white"></select>
          </div>
          <div>
            <label class="block text-[11px] text-slate-300 mb-1">Handover To (Optional)</label>
            <select id="tm-handover-to" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-white/10 text-white">
              <option value="">None</option>
            </select>
          </div>
          <div>
            <label class="block text-[11px] text-slate-300 mb-1">Task Details</label>
            <input type="text" id="tm-details" required placeholder="e.g., Tandoor prep & inventory"
              class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-white/10 text-white" />
          </div>
          <div>
            <label class="block text-[11px] text-slate-300 mb-1">Qty</label>
            <input type="number" id="tm-qty" min="1" value="1" required
              class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-white/10 text-white" />
          </div>
          <div>
            <label class="block text-[11px] text-slate-300 mb-1">Deadline (Date & Time)</label>
            <input type="hidden" id="tm-deadline" />
            <button type="button" id="tm-deadline-trigger"
              onclick="openCustomDatetimePicker('tm-deadline', 'tm-deadline-label')"
              class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-white/15 hover:border-amber-400/60 text-left flex items-center justify-between gap-2 cursor-pointer transition">
              <span id="tm-deadline-label" class="text-white font-semibold truncate">Select Date & Time...</span>
              <i class="fa-regular fa-calendar-days text-amber-400 shrink-0"></i>
            </button>
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs pt-1">
          <div>
            <label class="block text-[11px] text-emerald-300 mb-1">Relevant Reviewer</label>
            <input type="text" id="tm-reviewer" placeholder="e.g., GM Sb / OM / Admin"
              class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-emerald-500/30 text-white" />
          </div>
          <div class="flex items-end">
            <button type="submit" id="tm-submit-btn" class="w-full py-2.5 px-4 rounded-xl ember-gradient text-white font-bold cursor-pointer">
              <i class="fa-solid fa-paper-plane mr-1"></i> Assign Task
            </button>
          </div>
        </div>
      </form>

      <div class="glass-card rounded-3xl p-5 overflow-x-auto border border-white/10">
        <h3 class="text-xs font-extrabold uppercase tracking-wider text-sky-300 mb-3">
          Sequential Task Queue (Multi-Senior & Overdue Tracking)
        </h3>
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-slate-950/90 text-[10px] uppercase tracking-wider text-amber-300 border-b border-white/10">
              <th class="p-3">Sr. No.</th>
              <th class="p-3">Name & Senior</th>
              <th class="p-3">Task Details</th>
              <th class="p-3">Qty</th>
              <th class="p-3">Assigned / Handover</th>
              <th class="p-3">Start & Deadline / Overdue</th>
              <th class="p-3">5-Star</th>
              <th class="p-3">Status & Actions</th>
            </tr>
          </thead>
          <tbody id="tm-tasks-tbody" class="divide-y divide-white/5"></tbody>
        </table>
      </div>

      <div class="glass-card rounded-3xl p-5 border border-white/10 space-y-4">
        <div>
          <h3 class="font-display text-base font-extrabold text-white">Employee Reputation (Out of 100%), Ratings & Task Progress</h3>
          <p class="text-xs text-slate-400">Click any employee card or circle counter (e.g., 8/10) to open their Task Manager Profile & Calendar.</p>
        </div>
        <div id="tm-employee-reputation-grid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4"></div>
      </div>
    </div>

    <!-- ================================================================= -->
    <!-- TAB 9: LEAVE & OVERTIME MANAGEMENT HUB                            -->
    <!-- ================================================================= -->
    <div id="tab-view-leaveovertime" class="hidden space-y-5">
      <!-- Header & Export Bar -->
      <div class="glass-card rounded-3xl p-5 border border-amber-500/25 flex flex-wrap items-center justify-between gap-3">
        <div>
          <h2 class="font-display text-lg sm:text-xl font-extrabold text-white flex items-center gap-2">
            <i class="fa-solid fa-calendar-check text-amber-400"></i> Leave & Overtime Command Center
          </h2>
          <p class="text-xs text-slate-400 mt-0.5">Manage staff leave requests, approvals, shift overtime hours, live OT capture & instant WhatsApp/Excel/PDF reports.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
          <button type="button" onclick="captureLiveOvertimeEntries()"
            class="px-3.5 py-2 rounded-xl bg-amber-500/20 hover:bg-amber-500/35 border border-amber-400/50 text-amber-200 text-xs font-extrabold cursor-pointer transition flex items-center gap-1.5">
            <i class="fa-solid fa-bolt"></i> Capture Live OT
          </button>
          <button type="button" onclick="exportLeaveOvertimeReport('excel')"
            class="px-3.5 py-2 rounded-xl bg-emerald-500/20 hover:bg-emerald-500/35 border border-emerald-400/50 text-emerald-200 text-xs font-extrabold cursor-pointer transition flex items-center gap-1.5">
            <i class="fa-solid fa-file-excel"></i> Export Excel
          </button>
          <button type="button" onclick="exportLeaveOvertimeReport('pdf')"
            class="px-3.5 py-2 rounded-xl bg-rose-500/20 hover:bg-rose-500/35 border border-rose-400/50 text-rose-200 text-xs font-extrabold cursor-pointer transition flex items-center gap-1.5">
            <i class="fa-solid fa-file-pdf"></i> Export PDF
          </button>
          <button type="button" onclick="sendLeaveOvertimeSummaryWhatsApp()"
            class="px-3.5 py-2 rounded-xl wa-gradient text-white text-xs font-extrabold cursor-pointer transition flex items-center gap-1.5">
            <i class="fa-brands fa-whatsapp"></i> WhatsApp Summary
          </button>
        </div>
      </div>

      <!-- KPI Summary Strip -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="glass-subcard rounded-2xl p-4 border-l-4 border-amber-400">
          <div class="flex items-center justify-between text-slate-400 text-[11px] font-semibold">
            <span>Pending Leave Requests</span>
            <i class="fa-solid fa-hourglass-half text-amber-400"></i>
          </div>
          <div id="lo-kpi-pending-leaves" class="font-display text-2xl font-extrabold text-amber-300 mt-1">0</div>
          <div class="text-[10px] text-slate-400 mt-0.5">Awaiting Admin Action</div>
        </div>
        <div class="glass-subcard rounded-2xl p-4 border-l-4 border-emerald-400">
          <div class="flex items-center justify-between text-slate-400 text-[11px] font-semibold">
            <span>Approved Leaves</span>
            <i class="fa-solid fa-calendar-check text-emerald-400"></i>
          </div>
          <div id="lo-kpi-approved-leaves" class="font-display text-2xl font-extrabold text-emerald-400 mt-1">0</div>
          <div id="lo-kpi-approved-days" class="text-[10px] text-emerald-300 mt-0.5">0 total days</div>
        </div>
        <div class="glass-subcard rounded-2xl p-4 border-l-4 border-sky-400">
          <div class="flex items-center justify-between text-slate-400 text-[11px] font-semibold">
            <span>Approved Overtime</span>
            <i class="fa-solid fa-clock text-sky-400"></i>
          </div>
          <div id="lo-kpi-approved-ot" class="font-display text-2xl font-extrabold text-sky-300 mt-1">0.0h</div>
          <div id="lo-kpi-pending-ot" class="text-[10px] text-slate-400 mt-0.5">0 pending entries</div>
        </div>
        <div class="glass-subcard rounded-2xl p-4 border-l-4 border-orange-500">
          <div class="flex items-center justify-between text-slate-400 text-[11px] font-semibold">
            <span>Live Overtime On Floor</span>
            <i class="fa-solid fa-fire-flame-curved text-orange-400"></i>
          </div>
          <div id="lo-kpi-live-ot" class="font-display text-2xl font-extrabold text-orange-400 mt-1">0</div>
          <div class="text-[10px] text-orange-300 mt-0.5">Active past shift hours</div>
        </div>
      </div>

      <!-- Dual Forms: Apply Leave & Log Overtime -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <!-- Leave Request Form -->
        <form id="lo-leave-form" onsubmit="handleSaveLeaveRequest(event)" class="glass-card rounded-3xl p-5 border border-purple-500/25 space-y-3.5">
          <div class="flex items-center justify-between border-b border-white/10 pb-2.5">
            <h3 class="font-display text-sm sm:text-base font-extrabold text-white flex items-center gap-2">
              <i class="fa-solid fa-calendar-plus text-purple-400"></i> New Leave Request / Record
            </h3>
            <span class="text-[10px] px-2.5 py-0.5 rounded-full bg-purple-500/15 border border-purple-400/30 text-purple-300 font-bold">Leave Desk</span>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
            <div>
              <label class="block text-[11px] font-semibold text-slate-300 mb-1">Select Employee</label>
              <select id="lo-leave-emp" required class="w-full px-3 py-2 rounded-xl bg-slate-950/90 border border-white/15 text-white"></select>
            </div>
            <div>
              <label class="block text-[11px] font-semibold text-slate-300 mb-1">Leave Type</label>
              <select id="lo-leave-type" required onchange="updateLeaveDaysPreview()" class="w-full px-3 py-2 rounded-xl bg-slate-950/90 border border-white/15 text-white">
                <option value="Casual Leave">Casual Leave</option>
                <option value="Sick Leave">Sick Leave</option>
                <option value="Emergency Leave">Emergency Leave</option>
                <option value="Half Day Leave">Half Day Leave</option>
                <option value="Annual / Tour Leave">Annual / Tour Leave</option>
                <option value="Weekly Off">Weekly Off</option>
                <option value="Unpaid Leave">Unpaid Leave</option>
              </select>
            </div>
            <div>
              <label for="lo-leave-from" class="block text-[11px] font-semibold text-slate-300 mb-1">From Date</label>
              <div class="relative flex items-center">
                <input type="date" id="lo-leave-from" required onclick="openLoDatePicker('lo-leave-from')" onchange="syncLeaveDateRange('from')"
                  class="w-full pl-3 pr-9 py-2 rounded-xl bg-slate-950/90 border border-white/15 focus:border-amber-400/70 focus:outline-none text-white cursor-pointer" />
                <button type="button" onclick="openLoDatePicker('lo-leave-from')" title="Pick From Date"
                  class="absolute right-2.5 text-amber-400 hover:text-amber-300 cursor-pointer">
                  <i class="fa-regular fa-calendar-days"></i>
                </button>
              </div>
            </div>
            <div>
              <label for="lo-leave-to" class="block text-[11px] font-semibold text-slate-300 mb-1">To Date</label>
              <div class="relative flex items-center">
                <input type="date" id="lo-leave-to" required onclick="openLoDatePicker('lo-leave-to')" onchange="syncLeaveDateRange('to')"
                  class="w-full pl-3 pr-9 py-2 rounded-xl bg-slate-950/90 border border-white/15 focus:border-amber-400/70 focus:outline-none text-white cursor-pointer" />
                <button type="button" onclick="openLoDatePicker('lo-leave-to')" title="Pick To Date"
                  class="absolute right-2.5 text-amber-400 hover:text-amber-300 cursor-pointer">
                  <i class="fa-regular fa-calendar-days"></i>
                </button>
              </div>
            </div>
          </div>
          <div class="text-xs">
            <div class="flex items-center justify-between mb-1">
              <label class="text-[11px] font-semibold text-slate-300">Reason / Remarks</label>
              <span id="lo-leave-days-badge" class="text-[11px] font-bold text-amber-300">1 Day</span>
            </div>
            <input type="text" id="lo-leave-reason" required placeholder="e.g., Family emergency, medical rest, personal work..."
              class="w-full px-3 py-2 rounded-xl bg-slate-950/90 border border-white/15 text-white" />
          </div>
          <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
            <label class="inline-flex items-center gap-2 text-xs text-slate-300 cursor-pointer">
              <input type="checkbox" id="lo-leave-auto-approve" class="rounded bg-slate-900 border-white/20 text-amber-500" />
              <span>Approve Immediately (Admin)</span>
            </label>
            <button type="submit" class="px-4 py-2 rounded-xl ember-gradient ember-gradient-hover text-white text-xs font-extrabold cursor-pointer shadow-lg shadow-orange-600/20">
              <i class="fa-solid fa-paper-plane mr-1"></i> Submit Leave Request
            </button>
          </div>
        </form>

        <!-- Overtime Entry Form -->
        <form id="lo-ot-form" onsubmit="handleSaveOvertimeEntry(event)" class="glass-card rounded-3xl p-5 border border-sky-500/25 space-y-3.5">
          <div class="flex items-center justify-between border-b border-white/10 pb-2.5">
            <h3 class="font-display text-sm sm:text-base font-extrabold text-white flex items-center gap-2">
              <i class="fa-solid fa-stopwatch text-sky-400"></i> Log Overtime Entry
            </h3>
            <span class="text-[10px] px-2.5 py-0.5 rounded-full bg-sky-500/15 border border-sky-400/30 text-sky-300 font-bold">OT Tracker</span>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
            <div>
              <label class="block text-[11px] font-semibold text-slate-300 mb-1">Select Employee</label>
              <select id="lo-ot-emp" required class="w-full px-3 py-2 rounded-xl bg-slate-950/90 border border-white/15 text-white"></select>
            </div>
            <div>
              <label for="lo-ot-date" class="block text-[11px] font-semibold text-slate-300 mb-1">Overtime Date</label>
              <div class="relative flex items-center">
                <input type="date" id="lo-ot-date" required onclick="openLoDatePicker('lo-ot-date')"
                  class="w-full pl-3 pr-9 py-2 rounded-xl bg-slate-950/90 border border-white/15 focus:border-sky-400/70 focus:outline-none text-white cursor-pointer" />
                <button type="button" onclick="openLoDatePicker('lo-ot-date')" title="Pick Overtime Date"
                  class="absolute right-2.5 text-sky-400 hover:text-sky-300 cursor-pointer">
                  <i class="fa-regular fa-calendar-days"></i>
                </button>
              </div>
            </div>
            <div>
              <label class="block text-[11px] font-semibold text-slate-300 mb-1">Overtime Hours (e.g., 2.5)</label>
              <input type="number" id="lo-ot-hours" required min="0.25" max="24" step="0.25" value="2"
                class="w-full px-3 py-2 rounded-xl bg-slate-950/90 border border-white/15 text-white" />
            </div>
            <div>
              <label class="block text-[11px] font-semibold text-slate-300 mb-1">Overtime Rate / Category</label>
              <select id="lo-ot-rate" required class="w-full px-3 py-2 rounded-xl bg-slate-950/90 border border-white/15 text-white">
                <option value="Standard (1.5x)">Standard (1.5x)</option>
                <option value="Weekend / Holiday (2.0x)">Weekend / Holiday (2.0x)</option>
                <option value="Night Shift OT">Night Shift OT</option>
                <option value="Fixed Bonus">Fixed Bonus</option>
                <option value="Compensatory Off">Compensatory Off</option>
              </select>
            </div>
          </div>
          <div class="text-xs">
            <label class="block text-[11px] font-semibold text-slate-300 mb-1">Shift / Work Reason</label>
            <input type="text" id="lo-ot-reason" required placeholder="e.g., Dinner rush coverage, tandoor extra shift, event catering..."
              class="w-full px-3 py-2 rounded-xl bg-slate-950/90 border border-white/15 text-white" />
          </div>
          <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
            <label class="inline-flex items-center gap-2 text-xs text-slate-300 cursor-pointer">
              <input type="checkbox" id="lo-ot-auto-approve" class="rounded bg-slate-900 border-white/20 text-sky-500" />
              <span>Approve Immediately (Admin)</span>
            </label>
            <button type="submit" class="px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-500 text-white text-xs font-extrabold cursor-pointer shadow-lg shadow-sky-600/20">
              <i class="fa-solid fa-plus-circle mr-1"></i> Save Overtime Entry
            </button>
          </div>
        </form>
      </div>

      <!-- Filter Strip for Records -->
      <div class="glass-card rounded-2xl p-3.5 border border-white/10 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-2">
          <button type="button" onclick="setLeaveOvertimeSubView('ALL')" data-lo-sub="ALL"
            class="lo-sub-btn px-3.5 py-1.5 rounded-xl font-bold border bg-amber-500 text-slate-950 border-amber-400 cursor-pointer">All Records</button>
          <button type="button" onclick="setLeaveOvertimeSubView('LEAVES')" data-lo-sub="LEAVES"
            class="lo-sub-btn px-3.5 py-1.5 rounded-xl font-bold border bg-slate-950/70 text-slate-300 border-white/10 hover:border-amber-400/50 cursor-pointer">Leave Requests</button>
          <button type="button" onclick="setLeaveOvertimeSubView('OVERTIME')" data-lo-sub="OVERTIME"
            class="lo-sub-btn px-3.5 py-1.5 rounded-xl font-bold border bg-slate-950/70 text-slate-300 border-white/10 hover:border-amber-400/50 cursor-pointer">Overtime Logs</button>
          <button type="button" onclick="setLeaveOvertimeSubView('SUMMARY')" data-lo-sub="SUMMARY"
            class="lo-sub-btn px-3.5 py-1.5 rounded-xl font-bold border bg-slate-950/70 text-slate-300 border-white/10 hover:border-amber-400/50 cursor-pointer">Staff Quotas & Summary</button>
        </div>
        <div class="flex flex-wrap items-center gap-2">
          <select id="lo-filter-emp" onchange="renderLeaveOvertimeTab()" class="px-3 py-1.5 rounded-xl bg-slate-950/90 border border-white/15 text-white">
            <option value="ALL">All Employees</option>
          </select>
          <select id="lo-filter-status" onchange="renderLeaveOvertimeTab()" class="px-3 py-1.5 rounded-xl bg-slate-950/90 border border-white/15 text-white">
            <option value="ALL">All Statuses</option>
            <option value="PENDING">Pending</option>
            <option value="APPROVED">Approved</option>
            <option value="REJECTED">Rejected</option>
          </select>
        </div>
      </div>

      <!-- Leave Requests Table -->
      <div id="lo-section-leaves" class="glass-card rounded-3xl p-5 border border-white/10 space-y-3">
        <div class="flex items-center justify-between">
          <h3 class="font-display text-base font-extrabold text-white flex items-center gap-2">
            <i class="fa-solid fa-calendar-days text-purple-400"></i> Leave Requests & Approvals
          </h3>
          <span id="lo-leaves-count-badge" class="text-[11px] font-bold text-slate-400">0 records</span>
        </div>
        <div class="overflow-x-auto rounded-2xl border border-white/10 bg-slate-950/60">
          <table class="w-full text-left text-xs">
            <thead class="bg-slate-900/90 text-slate-300 uppercase text-[10px] tracking-wider">
              <tr>
                <th class="p-3">Employee</th>
                <th class="p-3">Leave Type</th>
                <th class="p-3">Dates & Days</th>
                <th class="p-3">Reason</th>
                <th class="p-3">Status</th>
                <th class="p-3 text-right">Actions</th>
              </tr>
            </thead>
            <tbody id="lo-leaves-tbody" class="divide-y divide-white/5"></tbody>
          </table>
        </div>
      </div>

      <!-- Overtime Logs Table -->
      <div id="lo-section-overtime" class="glass-card rounded-3xl p-5 border border-white/10 space-y-3">
        <div class="flex items-center justify-between">
          <h3 class="font-display text-base font-extrabold text-white flex items-center gap-2">
            <i class="fa-solid fa-bolt text-sky-400"></i> Overtime Logs & Approvals
          </h3>
          <span id="lo-ot-count-badge" class="text-[11px] font-bold text-slate-400">0 records</span>
        </div>
        <div class="overflow-x-auto rounded-2xl border border-white/10 bg-slate-950/60">
          <table class="w-full text-left text-xs">
            <thead class="bg-slate-900/90 text-slate-300 uppercase text-[10px] tracking-wider">
              <tr>
                <th class="p-3">Employee</th>
                <th class="p-3">Date</th>
                <th class="p-3">Duration</th>
                <th class="p-3">Category / Rate</th>
                <th class="p-3">Reason</th>
                <th class="p-3">Status</th>
                <th class="p-3 text-right">Actions</th>
              </tr>
            </thead>
            <tbody id="lo-ot-tbody" class="divide-y divide-white/5"></tbody>
          </table>
        </div>
      </div>

      <!-- Staff Leave & Overtime Summary Grid -->
      <div id="lo-section-summary" class="glass-card rounded-3xl p-5 border border-white/10 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <div>
            <h3 class="font-display text-base font-extrabold text-white flex items-center gap-2">
              <i class="fa-solid fa-users-gear text-amber-400"></i> Staff Leave Balance & Overtime Summary
            </h3>
            <p class="text-xs text-slate-400">Per-employee shift hours, live overtime status, leave counters & direct calendar access.</p>
          </div>
        </div>
        <div id="lo-staff-summary-grid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4"></div>
      </div>
    </div>

    <!-- ================================================================= -->
    <!-- TAB 10: UPWORK-STYLE PUBLIC STAFF PROFILE FEED & CROSS-BRANCH SEARCH -->
    <!-- ================================================================= -->
    <div id="tab-view-stafffeed" class="hidden space-y-5">
      <!-- Top Search & Discovery Hero Bar -->
      <div class="glass-card rounded-3xl p-5 border border-sky-500/30 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
          <div>
            <h2 class="font-display text-lg sm:text-xl font-extrabold text-white flex items-center gap-2">
              <i class="fa-solid fa-compass text-sky-400"></i> Public Staff Profile Feed & Cross-Branch Directory
            </h2>
            <p class="text-xs text-slate-400 mt-0.5">Search employees across all branches by Designation (e.g., Electrician, Tandoor Master, Guard), Restaurant/Branch, Star Rating & Task Success Score.</p>
          </div>
          <span id="sf-result-count" class="px-3 py-1 rounded-full bg-sky-500/15 border border-sky-400/35 text-sky-300 text-xs font-extrabold">0 Profiles</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 text-xs">
          <div class="md:col-span-6 relative flex items-center">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 text-slate-400"></i>
            <input type="text" id="sf-search-input" oninput="renderStaffFeedTab()"
              placeholder="Search by designation (e.g. Electrician, Guard, Master), name, or branch..."
              class="w-full pl-10 pr-3.5 py-2.5 rounded-xl bg-slate-950/90 border border-white/15 focus:border-sky-400 focus:outline-none text-white" />
          </div>
          <div class="md:col-span-3">
            <select id="sf-branch-filter" onchange="renderStaffFeedTab()"
              class="w-full px-3 py-2.5 rounded-xl bg-slate-950/90 border border-amber-500/30 text-amber-300 font-bold focus:outline-none">
              <option value="ALL">All Branches</option>
            </select>
          </div>
          <div class="md:col-span-3">
            <select id="sf-sort-select" onchange="renderStaffFeedTab()"
              class="w-full px-3 py-2.5 rounded-xl bg-slate-950/90 border border-white/15 text-white font-bold focus:outline-none">
              <option value="SCORE">Sort: Top Success Score</option>
              <option value="RATING">Sort: Highest Rating</option>
              <option value="TASKS">Sort: Most Completed Tasks</option>
              <option value="NEWEST">Sort: Newest Joined</option>
            </select>
          </div>
        </div>

        <div id="sf-section-chips" class="flex flex-wrap items-center gap-1.5 text-[11px]"></div>
      </div>

      <!-- Upwork-Style Talent Profile Cards Grid -->
      <div id="sf-cards-grid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4"></div>
    </div>

    <!-- UPWORK-STYLE PUBLIC PROFILE PREVIEW MODAL -->
    <div id="sf-profile-modal" class="fixed inset-0 z-[180] hidden items-center justify-center bg-black/80 backdrop-blur-sm p-4 overflow-y-auto">
      <div class="glass-card rounded-3xl max-w-xl w-full p-6 border border-sky-500/40 my-6 space-y-4">
        <div class="flex items-center justify-between border-b border-white/10 pb-3">
          <h3 class="font-display text-base sm:text-lg font-extrabold text-white flex items-center gap-2">
            <i class="fa-solid fa-award text-amber-400"></i> Public Employee Profile
          </h3>
          <button type="button" onclick="closePublicProfileModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer">&times;</button>
        </div>
        <div id="sf-profile-modal-body" class="space-y-4 text-xs"></div>
      </div>
    </div>

  </div>
</div>

    <!-- SEPARATE EDITABLE ATTENDANCE CALENDAR MODAL (OPENED ONLY IN ATTENDANCE PANEL) -->
    <div id="editable-att-calendar-modal" class="fixed inset-0 z-[175] hidden items-center justify-center bg-black/85 backdrop-blur-sm p-4 overflow-y-auto">
      <div class="glass-card rounded-3xl max-w-2xl w-full p-6 border border-emerald-500/40 my-6 space-y-4">
        <div class="flex items-center justify-between border-b border-white/10 pb-3">
          <div>
            <h3 id="eac-modal-title" class="font-display text-lg font-extrabold text-white">Editable Attendance Calendar</h3>
            <p id="eac-modal-sub" class="text-xs text-slate-400"></p>
          </div>
          <button type="button" onclick="closeEditableAttendanceCalendarModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer">&times;</button>
        </div>

        <div id="eac-summary-strip" class="grid grid-cols-3 sm:grid-cols-6 gap-2 text-xs"></div>

        <div class="flex flex-wrap items-center justify-between gap-3 p-3 rounded-2xl bg-slate-950/80 border border-white/10">
          <div class="flex items-center gap-2">
            <button type="button" onclick="openEditableAttendanceCalendarModal(activeCalendarEmpUuid, activeCalMonthOffset - 1)"
              class="px-2.5 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-xs font-bold text-white cursor-pointer">
              <i class="fa-solid fa-chevron-left"></i>
            </button>
            <span id="eac-month-label" class="font-display font-extrabold text-sm text-amber-300 min-w-[130px] text-center"></span>
            <button type="button" onclick="openEditableAttendanceCalendarModal(activeCalendarEmpUuid, activeCalMonthOffset + 1)"
              class="px-2.5 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-xs font-bold text-white cursor-pointer">
              <i class="fa-solid fa-chevron-right"></i>
            </button>
          </div>

          <div class="flex items-center gap-2">
            <label class="text-xs font-bold text-slate-300">Select Status to Mark:</label>
            <select id="eac-status-picker" class="bg-slate-900 border border-amber-500/40 rounded-xl px-3 py-2 text-xs font-bold text-amber-300">
          <option value="Present">Present</option>
          <option value="Absent">Absent</option>
          <option value="Sick">Sick</option>
          <option value="Leave">Leave</option>
          <option value="Late">Late</option>
          <option value="Off Day">Off Day</option>
          <option value="CLEAR">Clear Mark</option>
        </select>
          </div>
        </div>

        <div class="grid grid-cols-7 gap-1.5 text-center text-[10px] font-extrabold text-slate-400 uppercase px-1">
          <div>Sun</div><div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div>
        </div>
        <div id="eac-calendar-grid" class="grid grid-cols-7 gap-1.5 max-h-[340px] overflow-y-auto p-1"></div>
      </div>
    </div>

    <!-- SEPARATE EMPLOYEE TASK WORKFLOW MODAL (OPENED BY CIRCULAR TASK BAR BELOW HIDE/UNHIDE) -->
    <div id="tm-calendar-modal" class="fixed inset-0 z-[170] hidden items-center justify-center bg-black/85 backdrop-blur-sm p-4 overflow-y-auto">
      <div class="glass-card rounded-3xl max-w-2xl w-full p-6 border border-amber-500/40 my-6 space-y-4">
        <div class="flex items-center justify-between border-b border-white/10 pb-3">
          <div>
            <h3 id="tm-cal-modal-title" class="font-display text-lg font-extrabold text-white">Employee Task Manager Profile</h3>
            <p id="tm-cal-modal-sub" class="text-xs text-slate-400"></p>
          </div>
          <button type="button" onclick="closeTmCalendarModal()" class="w-8 h-8 rounded-full bg-white/10 text-white flex items-center justify-center cursor-pointer">&times;</button>
        </div>
        <div id="tm-cal-profile-summary" class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-xs"></div>
        <div id="tm-cal-emp-tasks" class="space-y-2.5 max-h-[380px] overflow-y-auto pt-1 text-xs"></div>
      </div>
    </div>

<!-- ===================================================================== -->
<!-- MODAL 1: ENROLL / EDIT EMPLOYEE (WITH OPTIONAL FIELDS, PHOTO & ID)    -->
<!-- ===================================================================== -->
<div id="enroll-modal" class="fixed inset-0 z-[140] hidden items-center justify-center bg-black/80 backdrop-blur-sm p-4 overflow-y-auto">
  <div class="glass-card rounded-3xl max-w-2xl w-full p-6 sm:p-8 border border-amber-500/30 my-8">
    <div class="flex items-center justify-between pb-4 border-b border-white/10">
      <div>
        <h3 id="enroll-modal-title" class="font-display text-xl font-extrabold text-white">Enroll / Register Employee</h3>
        <p class="text-xs text-slate-400">All fields are flexible/optional except Name — missing info saves cleanly & can be updated later.</p>
      </div>
      <button type="button" onclick="closeEnrollModal()" class="w-8 h-8 rounded-full bg-white/5 hover:bg-white/10 text-slate-300 flex items-center justify-center cursor-pointer">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <form onsubmit="handleSaveEmployee(event)" class="mt-5 space-y-4">
      <input type="hidden" id="emp-edit-uuid" />

      <!-- Profile Photo Upload & Employee ID Selection -->
      <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-center bg-slate-950/60 p-4 rounded-2xl border border-white/10">
        <div class="sm:col-span-4 flex flex-col items-center text-center">
          <img id="emp-photo-preview" src="https://ui-avatars.com/api/?name=Staff+Member&background=d97706&color=fff&size=128"
            class="w-20 h-20 rounded-2xl object-cover border-2 border-amber-400 shadow-lg mb-2" />
          <label class="px-3 py-1.5 rounded-xl bg-amber-500/20 hover:bg-amber-500/30 border border-amber-500/40 text-amber-300 text-[11px] font-bold cursor-pointer transition">
            <i class="fa-solid fa-camera mr-1"></i> Upload Photo
            <input type="file" id="emp-photo-input" accept="image/*" onchange="handlePhotoUpload(event)" class="hidden" />
          </label>
        </div>

        <div class="sm:col-span-8 space-y-3">
          <div>
            <label class="block text-xs font-semibold text-amber-300 mb-1">
              Employee ID Number <span class="text-slate-400 font-normal">(Auto-assigned or pick Recycled Resigned ID)</span>
            </label>
            <div class="flex flex-col sm:flex-row gap-2">
              <input type="text" id="emp-id-input" placeholder="e.g. M1T-101"
                class="w-full sm:flex-1 min-w-0 px-3.5 py-2.5 rounded-xl bg-slate-900 border border-white/15 text-xs font-bold text-amber-300 focus:outline-none focus:border-amber-400" />
              <select id="emp-recycled-id-select" onchange="applyRecycledId(this.value)"
                class="w-full sm:w-auto min-w-0 px-3 py-2.5 rounded-xl bg-slate-900 border border-emerald-500/30 text-xs text-emerald-300 focus:outline-none">
                <option value="">-- Recycled IDs --</option>
              </select>
            </div>
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-300 mb-1">Full Name <span class="text-rose-400">*</span></label>
            <input type="text" id="emp-name-input" required placeholder="Enter employee full name"
              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-white/15 text-xs text-white focus:outline-none focus:border-amber-400" />
          </div>
        </div>
      </div>

      <!-- Optional Details Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-semibold text-amber-300 mb-1"><i class="fa-solid fa-code-branch mr-1"></i>Restaurant Branch</label>
          <select id="emp-branch-input"
            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950/90 border border-amber-500/30 text-xs text-white focus:outline-none focus:border-amber-400">
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-300 mb-1">Restaurant Section <span class="text-slate-500">(Optional)</span></label>
          <select id="emp-section-input"
            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950/90 border border-white/10 text-xs text-white focus:outline-none focus:border-amber-400">
          </select>
        </div>

        <div>
          <label class="block text-xs font-semibold text-slate-300 mb-1">Designation / Role <span class="text-slate-500">(Optional)</span></label>
          <input type="text" id="emp-role-input" placeholder="e.g., Operation Manager, Supervisor, Guard"
            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950/90 border border-white/10 text-xs text-white focus:outline-none focus:border-amber-400" />
        </div>

        <div>
          <label class="block text-xs font-semibold text-emerald-300 mb-1">
            <i class="fa-brands fa-whatsapp mr-1"></i> Personal WhatsApp Number <span class="text-slate-500">(Optional)</span>
          </label>
          <input type="tel" id="emp-whatsapp-input" placeholder="e.g., 03001234567"
            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950/90 border border-emerald-500/30 text-xs text-white focus:outline-none focus:border-emerald-400" />
        </div>

        <div>
          <label class="block text-xs font-semibold text-slate-300 mb-1">CNIC Number & Optional CNIC Scan <span class="text-slate-500">(Optional)</span></label>
          <div class="flex gap-2">
            <input type="text" id="emp-cnic-input" placeholder="e.g., 36601-1234567-1"
              class="flex-1 px-3.5 py-2.5 rounded-xl bg-slate-950/90 border border-white/10 text-xs text-white focus:outline-none focus:border-amber-400" />
            <label class="px-2.5 py-2 rounded-xl bg-sky-500/20 hover:bg-sky-500/30 border border-sky-500/40 text-sky-300 text-[10px] font-bold cursor-pointer flex items-center gap-1 shrink-0">
              <i class="fa-solid fa-id-card"></i> <span id="cnic-upload-label">CNIC Doc</span>
              <input type="file" id="emp-cnic-doc-input" accept="image/*" onchange="handleCnicDocUpload(event)" class="hidden" />
            </label>
          </div>
        </div>

        <div>
          <label class="block text-xs font-semibold text-emerald-300 mb-1">Fixed Duty Start Time (12H PKT) & Break Limit</label>
          <div class="flex gap-2">
            <input type="time" id="emp-duty-start-input" value="13:00"
              class="w-1/2 px-3 py-2.5 rounded-xl bg-slate-950/90 border border-emerald-500/35 text-xs font-bold text-emerald-300 focus:outline-none focus:border-emerald-400" />
            <input type="number" id="emp-break-limit-input" value="30" min="5" max="180" title="Allowed Break Countdown Minutes"
              class="w-1/2 px-3 py-2.5 rounded-xl bg-slate-950/90 border border-orange-500/35 text-xs font-bold text-orange-300 focus:outline-none focus:border-orange-400" placeholder="Break mins" />
          </div>
          <input type="hidden" id="emp-shift-input" value="01:00 PM - 01:00 AM" />
        </div>

        <div>
          <label class="block text-xs font-semibold text-sky-300 mb-1">Employee Portal Login Password</label>
          <input type="text" id="emp-login-password-input" placeholder="Default: 123 (Used with Emp ID)"
            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950/90 border border-sky-500/30 text-xs text-white focus:outline-none focus:border-sky-400" />
        </div>

        <div class="sm:col-span-2">
          <label class="block text-xs font-semibold text-slate-300 mb-1">Emergency Contact / Notes <span class="text-slate-500">(Optional)</span></label>
          <input type="text" id="emp-notes-input" placeholder="Address, guardian phone, or notes (Optional)"
            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950/90 border border-white/10 text-xs text-white focus:outline-none focus:border-amber-400" />
        </div>
      </div>

      <div class="flex items-center justify-end gap-3 pt-4 border-t border-white/10">
        <button type="button" onclick="closeEnrollModal()" class="px-4 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 text-xs font-bold text-slate-300 cursor-pointer">
          Cancel
        </button>
        <button type="submit" class="px-6 py-2.5 rounded-xl ember-gradient ember-gradient-hover text-white text-xs font-bold shadow-lg cursor-pointer">
          <i class="fa-solid fa-check mr-1.5"></i> Save Employee Profile
        </button>
      </div>
    </form>
  </div>
</div>

<!-- ===================================================================== -->
<!-- MODAL 2: MARK OUT / BREAK WITH REASON & VOICE ANNOUNCEMENT            -->
<!-- ===================================================================== -->
<div id="out-reason-modal" class="fixed inset-0 z-[140] hidden items-center justify-center bg-black/80 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
  <div class="glass-card rounded-3xl max-w-md w-full p-5 sm:p-6 border border-orange-500/35 my-auto shadow-2xl">
    <div class="flex items-start justify-between gap-3">
      <div>
        <h3 class="font-display text-base sm:text-lg font-extrabold text-white flex items-center gap-2">
          <i class="fa-solid fa-person-walking-arrow-right text-orange-400"></i> Mark Staff Out / Break / Off Duty
        </h3>
        <p id="out-modal-subtitle" class="text-xs text-slate-400 mt-1">Select departure reason to start live timer & voice announcement.</p>
      </div>
      <button type="button" onclick="closeOutModal()"
        class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-slate-300 hover:text-white flex items-center justify-center cursor-pointer shrink-0">&times;</button>
    </div>

    <form onsubmit="confirmMarkOut(event)" class="mt-4 space-y-4">
      <input type="hidden" id="out-emp-uuid" />
      <input type="hidden" id="out-reason-select" value="Meal / Tea Break" />
      <input type="hidden" id="out-countdown-mins" value="30" />

      <div>
        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-300 mb-2">
          Departure / Break / Off Duty Reason
        </label>
        <div id="out-reason-cards" class="grid grid-cols-2 gap-2">
          <button type="button" data-reason="Meal / Tea Break" onclick="selectOutReason('Meal / Tea Break')"
            class="out-reason-card p-2.5 rounded-2xl border border-white/15 bg-slate-950/80 text-left flex items-center gap-2 cursor-pointer transition">
            <span class="w-7 h-7 rounded-xl bg-amber-500/15 text-amber-400 flex items-center justify-center shrink-0 text-xs">
              <i class="fa-solid fa-utensils"></i>
            </span>
            <span class="text-[11px] font-bold text-white leading-tight">Meal / Tea Break</span>
          </button>

          <button type="button" data-reason="Namaz / Prayer Break" onclick="selectOutReason('Namaz / Prayer Break')"
            class="out-reason-card p-2.5 rounded-2xl border border-white/15 bg-slate-950/80 text-left flex items-center gap-2 cursor-pointer transition">
            <span class="w-7 h-7 rounded-xl bg-sky-500/15 text-sky-400 flex items-center justify-center shrink-0 text-xs">
              <i class="fa-solid fa-mosque"></i>
            </span>
            <span class="text-[11px] font-bold text-white leading-tight">Namaz / Prayer Break</span>
          </button>

          <button type="button" data-reason="Market / Kitchen Supply Run" onclick="selectOutReason('Market / Kitchen Supply Run')"
            class="out-reason-card p-2.5 rounded-2xl border border-white/15 bg-slate-950/80 text-left flex items-center gap-2 cursor-pointer transition">
            <span class="w-7 h-7 rounded-xl bg-purple-500/15 text-purple-400 flex items-center justify-center shrink-0 text-xs">
              <i class="fa-solid fa-cart-shopping"></i>
            </span>
            <span class="text-[11px] font-bold text-white leading-tight">Market / Supply Run</span>
          </button>

          <button type="button" data-reason="Personal Urgent Work" onclick="selectOutReason('Personal Urgent Work')"
            class="out-reason-card p-2.5 rounded-2xl border border-white/15 bg-slate-950/80 text-left flex items-center gap-2 cursor-pointer transition">
            <span class="w-7 h-7 rounded-xl bg-orange-500/15 text-orange-400 flex items-center justify-center shrink-0 text-xs">
              <i class="fa-solid fa-bolt"></i>
            </span>
            <span class="text-[11px] font-bold text-white leading-tight">Personal Work</span>
          </button>

          <button type="button" data-reason="Off Duty (Shift Completed)" onclick="selectOutReason('Off Duty (Shift Completed)')"
            class="out-reason-card p-2.5 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 text-left flex items-center gap-2 cursor-pointer transition">
            <span class="w-7 h-7 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0 text-xs">
              <i class="fa-solid fa-flag-checkered"></i>
            </span>
            <span class="text-[11px] font-bold text-emerald-300 leading-tight">Off Duty (Shift Done)</span>
          </button>

          <button type="button" data-reason="CUSTOM" onclick="selectOutReason('CUSTOM')"
            class="out-reason-card p-2.5 rounded-2xl border border-white/15 bg-slate-950/80 text-left flex items-center gap-2 cursor-pointer transition">
            <span class="w-7 h-7 rounded-xl bg-white/10 text-slate-300 flex items-center justify-center shrink-0 text-xs">
              <i class="fa-solid fa-pen"></i>
            </span>
            <span class="text-[11px] font-bold text-white leading-tight">Other Custom...</span>
          </button>
        </div>
      </div>

      <div id="out-custom-reason-wrap" class="hidden">
        <label class="block text-xs font-semibold text-slate-300 mb-1">Specify Reason</label>
        <input type="text" id="out-custom-reason-input" placeholder="Enter reason..."
          class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-white/15 text-xs text-white focus:outline-none focus:border-orange-400" />
      </div>

      <div id="out-countdown-wrap" class="space-y-2">
        <div class="flex items-center justify-between">
          <label class="text-[11px] font-bold uppercase tracking-wider text-orange-300">
            Break / Out Countdown Timer
          </label>
          <span id="out-duration-badge" class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-orange-500/15 border border-orange-500/30 text-orange-300">30 Mins</span>
        </div>
        <div id="out-duration-pills" class="grid grid-cols-3 gap-2">
          <button type="button" data-mins="15" onclick="selectOutDuration(15)"
            class="out-duration-chip py-2 px-2 rounded-xl border border-white/15 bg-slate-950/80 text-center cursor-pointer transition">
            <div class="text-xs font-extrabold text-white">15m</div>
            <div class="text-[9px] text-slate-400">Tea / Namaz</div>
          </button>
          <button type="button" data-mins="30" onclick="selectOutDuration(30)"
            class="out-duration-chip py-2 px-2 rounded-xl border border-white/15 bg-slate-950/80 text-center cursor-pointer transition">
            <div class="text-xs font-extrabold text-white">30m</div>
            <div class="text-[9px] text-slate-400">Meal Break</div>
          </button>
          <button type="button" data-mins="45" onclick="selectOutDuration(45)"
            class="out-duration-chip py-2 px-2 rounded-xl border border-white/15 bg-slate-950/80 text-center cursor-pointer transition">
            <div class="text-xs font-extrabold text-white">45m</div>
            <div class="text-[9px] text-slate-400">Extended</div>
          </button>
          <button type="button" data-mins="60" onclick="selectOutDuration(60)"
            class="out-duration-chip py-2 px-2 rounded-xl border border-white/15 bg-slate-950/80 text-center cursor-pointer transition">
            <div class="text-xs font-extrabold text-white">1h</div>
            <div class="text-[9px] text-slate-400">Market Run</div>
          </button>
          <button type="button" data-mins="80" onclick="selectOutDuration(80)"
            class="out-duration-chip py-2 px-2 rounded-xl border border-white/15 bg-slate-950/80 text-center cursor-pointer transition">
            <div class="text-xs font-extrabold text-white">1h 20m</div>
            <div class="text-[9px] text-slate-400">Field Run</div>
          </button>
          <button type="button" data-mins="90" onclick="selectOutDuration(90)"
            class="out-duration-chip py-2 px-2 rounded-xl border border-white/15 bg-slate-950/80 text-center cursor-pointer transition">
            <div class="text-xs font-extrabold text-white">1h 30m</div>
            <div class="text-[9px] text-slate-400">Special Duty</div>
          </button>
        </div>
      </div>

      <div id="out-offduty-info" class="hidden p-3 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 flex items-center gap-2.5 text-xs">
        <i class="fa-solid fa-circle-check text-emerald-400 text-base shrink-0"></i>
        <p class="text-[11px] text-emerald-300 leading-snug">
          Employee's shift will be marked <strong>OFF DUTY</strong> and total worked hours for today will be calculated automatically.
        </p>
      </div>

      <div class="p-3 rounded-xl bg-rose-950/40 border border-rose-500/35 flex items-center justify-between gap-2">
        <div>
          <p class="text-[11px] font-bold text-rose-300">Mistaken Entry?</p>
          <p class="text-[10px] text-slate-400">Marks employee Absent or resets status.</p>
        </div>
        <button type="button" onclick="markAbsentWrongPunch()"
          class="px-3 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-[11px] font-extrabold cursor-pointer shrink-0">
          <i class="fa-solid fa-user-xmark mr-1"></i> Mark Absent
        </button>
      </div>

      <div class="flex justify-end gap-2 pt-1">
        <button type="button" onclick="closeOutModal()" class="px-4 py-2 rounded-xl bg-white/5 text-xs font-bold text-slate-300 cursor-pointer">Cancel</button>
        <button type="submit" id="out-confirm-submit-btn" class="px-5 py-2 rounded-xl bg-orange-600 hover:bg-orange-500 text-white text-xs font-bold cursor-pointer">
          Confirm OUT & Announce
        </button>
      </div>
    </form>
  </div>
</div>

<!-- ===================================================================== -->
<!-- CUSTOM IN-APP DATE & TIME PICKER MODAL (Replaces Native OS Wheel)     -->
<!-- ===================================================================== -->
<div id="m1t-datetime-modal" onclick="if(event.target===this)closeCustomDatetimePicker()" class="fixed inset-0 z-[180] hidden items-center justify-center bg-black/80 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
  <div class="glass-card rounded-3xl max-w-sm w-full p-5 border border-amber-500/35 my-auto shadow-2xl space-y-3.5">
    <div class="flex items-center justify-between border-b border-white/10 pb-2.5">
      <h3 id="m1t-dt-modal-title" class="font-display text-sm sm:text-base font-extrabold text-white flex items-center gap-2">
        <i class="fa-regular fa-calendar-days text-amber-400"></i> Set Deadline Date & Time
      </h3>
      <button type="button" onclick="closeCustomDatetimePicker()"
        class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-slate-300 hover:text-white flex items-center justify-center cursor-pointer">&times;</button>
    </div>

    <!-- Quick Presets (Datetime / Date) -->
    <div id="m1t-dt-presets-wrap" class="flex flex-wrap gap-1.5">
      <button type="button" onclick="applyCustomDtPreset('plus2h')" class="px-2.5 py-1 rounded-lg bg-amber-500/15 hover:bg-amber-500/25 border border-amber-500/30 text-[10px] font-bold text-amber-300 cursor-pointer">+2 Hours</button>
      <button type="button" onclick="applyCustomDtPreset('today18')" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-[10px] font-semibold text-slate-300 cursor-pointer">Today 6 PM</button>
      <button type="button" onclick="applyCustomDtPreset('today23')" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-[10px] font-semibold text-slate-300 cursor-pointer">Tonight 11 PM</button>
      <button type="button" onclick="applyCustomDtPreset('tomorrow13')" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-[10px] font-semibold text-slate-300 cursor-pointer">Tomorrow 1 PM</button>
      <button type="button" onclick="applyCustomDtPreset('tomorrow21')" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-[10px] font-semibold text-slate-300 cursor-pointer">Tomorrow 9 PM</button>
    </div>

    <div id="m1t-dt-date-presets-wrap" class="hidden flex-wrap gap-1.5">
      <button type="button" onclick="applyCustomDtPreset('today')" class="px-2.5 py-1 rounded-lg bg-amber-500/15 hover:bg-amber-500/25 border border-amber-500/30 text-[10px] font-bold text-amber-300 cursor-pointer">Today</button>
      <button type="button" onclick="applyCustomDtPreset('tomorrow')" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-[10px] font-semibold text-slate-300 cursor-pointer">Tomorrow</button>
      <button type="button" onclick="applyCustomDtPreset('plus3d')" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-[10px] font-semibold text-slate-300 cursor-pointer">+3 Days</button>
      <button type="button" onclick="applyCustomDtPreset('plus7d')" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-[10px] font-semibold text-slate-300 cursor-pointer">+1 Week</button>
    </div>

    <div id="m1t-dt-time-presets-wrap" class="hidden flex-wrap gap-1.5">
      <button type="button" onclick="applyCustomDtPreset('t0900')" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-[10px] font-semibold text-slate-300 cursor-pointer">09:00 AM</button>
      <button type="button" onclick="applyCustomDtPreset('t1300')" class="px-2.5 py-1 rounded-lg bg-amber-500/15 hover:bg-amber-500/25 border border-amber-500/30 text-[10px] font-bold text-amber-300 cursor-pointer">01:00 PM</button>
      <button type="button" onclick="applyCustomDtPreset('t1500')" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-[10px] font-semibold text-slate-300 cursor-pointer">03:00 PM</button>
      <button type="button" onclick="applyCustomDtPreset('t1800')" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-[10px] font-semibold text-slate-300 cursor-pointer">06:00 PM</button>
    </div>

    <!-- Month Calendar -->
    <div id="m1t-dt-calendar-wrap" class="p-3 rounded-2xl bg-slate-950/75 border border-white/10 space-y-2">
      <div class="flex items-center justify-between">
        <button type="button" onclick="shiftCustomDtMonth(-1)" class="w-7 h-7 rounded-lg bg-white/5 hover:bg-white/15 text-slate-300 flex items-center justify-center cursor-pointer">
          <i class="fa-solid fa-chevron-left text-[10px]"></i>
        </button>
        <span id="m1t-dt-month-title" class="text-xs font-extrabold text-white">December 2026</span>
        <button type="button" onclick="shiftCustomDtMonth(1)" class="w-7 h-7 rounded-lg bg-white/5 hover:bg-white/15 text-slate-300 flex items-center justify-center cursor-pointer">
          <i class="fa-solid fa-chevron-right text-[10px]"></i>
        </button>
      </div>
      <div class="grid grid-cols-7 gap-1 text-center text-[10px] font-bold text-slate-400">
        <span>Su</span><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span>
      </div>
      <div id="m1t-dt-days" class="grid grid-cols-7 gap-1"></div>
    </div>

    <!-- Custom 12H Time Picker -->
    <div id="m1t-dt-time-wrap" class="p-3 rounded-2xl bg-slate-950/75 border border-white/10 space-y-2.5">
      <div class="flex items-center justify-between gap-2">
        <div class="flex items-center gap-1.5">
          <button type="button" onclick="adjustCustomDtHour(-1)" class="w-7 h-8 rounded-lg bg-white/5 hover:bg-white/15 text-slate-200 font-bold cursor-pointer">-</button>
          <span id="m1t-dt-hour" class="w-9 text-center text-sm font-extrabold text-white">02</span>
          <button type="button" onclick="adjustCustomDtHour(1)" class="w-7 h-8 rounded-lg bg-white/5 hover:bg-white/15 text-slate-200 font-bold cursor-pointer">+</button>
        </div>
        <span class="text-sm font-extrabold text-slate-400">:</span>
        <div class="flex items-center gap-1.5">
          <button type="button" onclick="adjustCustomDtMinute(-5)" class="w-7 h-8 rounded-lg bg-white/5 hover:bg-white/15 text-slate-200 font-bold cursor-pointer">-</button>
          <span id="m1t-dt-minute" class="w-9 text-center text-sm font-extrabold text-white">00</span>
          <button type="button" onclick="adjustCustomDtMinute(5)" class="w-7 h-8 rounded-lg bg-white/5 hover:bg-white/15 text-slate-200 font-bold cursor-pointer">+</button>
        </div>
        <div class="flex rounded-xl bg-white/5 p-0.5 border border-white/10">
          <button type="button" id="m1t-dt-am" onclick="setCustomDtAmPm('AM')" class="px-2.5 py-1.5 rounded-lg text-[11px] font-extrabold cursor-pointer">AM</button>
          <button type="button" id="m1t-dt-pm" onclick="setCustomDtAmPm('PM')" class="px-2.5 py-1.5 rounded-lg text-[11px] font-extrabold cursor-pointer">PM</button>
        </div>
      </div>
      <div class="grid grid-cols-4 gap-1.5">
        <button type="button" onclick="setCustomDtMinuteExact(0)" class="py-1 rounded-lg bg-white/5 hover:bg-white/15 text-[10px] font-bold text-slate-300 cursor-pointer">:00</button>
        <button type="button" onclick="setCustomDtMinuteExact(15)" class="py-1 rounded-lg bg-white/5 hover:bg-white/15 text-[10px] font-bold text-slate-300 cursor-pointer">:15</button>
        <button type="button" onclick="setCustomDtMinuteExact(30)" class="py-1 rounded-lg bg-white/5 hover:bg-white/15 text-[10px] font-bold text-slate-300 cursor-pointer">:30</button>
        <button type="button" onclick="setCustomDtMinuteExact(45)" class="py-1 rounded-lg bg-white/5 hover:bg-white/15 text-[10px] font-bold text-slate-300 cursor-pointer">:45</button>
      </div>
    </div>

    <div id="m1t-dt-preview" class="text-center text-xs font-bold text-amber-300 bg-amber-500/10 border border-amber-500/25 rounded-xl py-2 px-3">
      11 Dec 2026 • 05:00 PM
    </div>

    <div class="flex items-center justify-between gap-2 pt-1">
      <button type="button" onclick="clearCustomDatetimePicker()" class="px-3 py-2 rounded-xl bg-white/5 hover:bg-white/10 text-xs font-bold text-slate-400 cursor-pointer">Clear</button>
      <div class="flex gap-2">
        <button type="button" onclick="closeCustomDatetimePicker()" class="px-3.5 py-2 rounded-xl bg-white/5 hover:bg-white/10 text-xs font-bold text-slate-300 cursor-pointer">Cancel</button>
        <button type="button" id="m1t-dt-confirm-btn" onclick="confirmCustomDatetimePicker()" class="px-4 py-2 rounded-xl ember-gradient text-white text-xs font-extrabold cursor-pointer">Confirm</button>
      </div>
    </div>
  </div>
</div>

<!-- ===================================================================== -->
<!-- UNIVERSAL CUSTOM SELECT PICKER MODAL (Replaces ALL Native Selects)    -->
<!-- ===================================================================== -->
<div id="m1t-custom-select-modal" onclick="if(event.target===this)closeCustomSelectModal()" class="fixed inset-0 z-[190] hidden items-end sm:items-center justify-center bg-black/80 backdrop-blur-sm p-0 sm:p-4">
  <div class="glass-card rounded-t-3xl sm:rounded-3xl max-w-md w-full p-5 border border-amber-500/35 shadow-2xl space-y-3 max-h-[82vh] flex flex-col">
    <div class="flex items-center justify-between border-b border-white/10 pb-2.5 shrink-0">
      <div class="min-w-0 pr-2">
        <p class="text-[10px] font-bold uppercase tracking-wider text-amber-400">Select Option</p>
        <h3 id="m1t-cs-title" class="font-display text-sm sm:text-base font-extrabold text-white truncate">Choose Option</h3>
      </div>
      <button type="button" onclick="closeCustomSelectModal()"
        class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-slate-300 hover:text-white flex items-center justify-center cursor-pointer shrink-0">&times;</button>
    </div>

    <div id="m1t-cs-search-wrap" class="hidden shrink-0">
      <div class="relative">
        <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
        <input type="text" id="m1t-cs-search" oninput="filterCustomSelectOptions()" placeholder="Search options..."
          class="w-full pl-8 pr-3 py-2 rounded-xl bg-slate-950 border border-white/15 text-xs text-white focus:outline-none focus:border-amber-400" />
      </div>
    </div>

    <div id="m1t-cs-list" class="overflow-y-auto space-y-1.5 pr-0.5 flex-1"></div>

    <div class="flex justify-end pt-1 border-t border-white/10 shrink-0">
      <button type="button" onclick="closeCustomSelectModal()" class="px-4 py-2 rounded-xl bg-white/5 hover:bg-white/10 text-xs font-bold text-slate-300 cursor-pointer">Close</button>
    </div>
  </div>
</div>

<!-- ===================================================================== -->
<!-- MODAL 3: MARK LEAVE / DAY OFF WITH AI WHATSAPP DISPATCH TO ADMINS     -->
<!-- ===================================================================== -->
<div id="leave-modal" class="fixed inset-0 z-[140] hidden items-center justify-center bg-black/80 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
  <div class="glass-card rounded-3xl max-w-md w-full p-5 sm:p-6 border border-purple-500/35 my-auto shadow-2xl">
    <div class="flex items-start justify-between gap-3">
      <div>
        <h3 class="font-display text-base sm:text-lg font-extrabold text-white flex items-center gap-2">
          <i class="fa-solid fa-calendar-xmark text-purple-400"></i> Mark Employee Leave / Day Off / Absent
        </h3>
        <p id="leave-modal-subtitle" class="text-xs text-slate-400 mt-1">AI Automation will format & dispatch WhatsApp update to all configured Admin numbers.</p>
      </div>
      <button type="button" onclick="closeLeaveModal()"
        class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-slate-300 hover:text-white flex items-center justify-center cursor-pointer shrink-0">&times;</button>
    </div>

    <form onsubmit="confirmMarkLeave(event)" class="mt-4 space-y-4">
      <input type="hidden" id="leave-emp-uuid" />
      <input type="hidden" id="leave-type-select" value="Day Off (Weekly / Scheduled Off)" />

      <div>
        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-300 mb-2">
          Leave / Day Off / Absent Status
        </label>
        <div id="leave-type-cards" class="grid grid-cols-1 sm:grid-cols-2 gap-2">
          <button type="button" data-leave="Day Off (Weekly / Scheduled Off)" onclick="selectLeaveTypeOption('Day Off (Weekly / Scheduled Off)')"
            class="leave-type-card p-2.5 rounded-2xl border border-white/15 bg-slate-950/80 text-left flex items-center gap-2.5 cursor-pointer transition">
            <span class="w-7 h-7 rounded-xl bg-purple-500/15 text-purple-400 flex items-center justify-center shrink-0 text-xs">
              <i class="fa-solid fa-calendar-day"></i>
            </span>
            <span class="text-[11px] font-bold text-white leading-tight">Day Off (Weekly Off)</span>
          </button>

          <button type="button" data-leave="Sick / Medical Leave" onclick="selectLeaveTypeOption('Sick / Medical Leave')"
            class="leave-type-card p-2.5 rounded-2xl border border-white/15 bg-slate-950/80 text-left flex items-center gap-2.5 cursor-pointer transition">
            <span class="w-7 h-7 rounded-xl bg-sky-500/15 text-sky-400 flex items-center justify-center shrink-0 text-xs">
              <i class="fa-solid fa-notes-medical"></i>
            </span>
            <span class="text-[11px] font-bold text-white leading-tight">Sick / Medical Leave</span>
          </button>

          <button type="button" data-leave="Casual / Personal Leave" onclick="selectLeaveTypeOption('Casual / Personal Leave')"
            class="leave-type-card p-2.5 rounded-2xl border border-white/15 bg-slate-950/80 text-left flex items-center gap-2.5 cursor-pointer transition">
            <span class="w-7 h-7 rounded-xl bg-amber-500/15 text-amber-400 flex items-center justify-center shrink-0 text-xs">
              <i class="fa-solid fa-umbrella-beach"></i>
            </span>
            <span class="text-[11px] font-bold text-white leading-tight">Casual / Personal Leave</span>
          </button>

          <button type="button" data-leave="Emergency Family Leave" onclick="selectLeaveTypeOption('Emergency Family Leave')"
            class="leave-type-card p-2.5 rounded-2xl border border-white/15 bg-slate-950/80 text-left flex items-center gap-2.5 cursor-pointer transition">
            <span class="w-7 h-7 rounded-xl bg-orange-500/15 text-orange-400 flex items-center justify-center shrink-0 text-xs">
              <i class="fa-solid fa-triangle-exclamation"></i>
            </span>
            <span class="text-[11px] font-bold text-white leading-tight">Emergency Family Leave</span>
          </button>

          <button type="button" data-leave="Absent (Uninformed Absence)" onclick="selectLeaveTypeOption('Absent (Uninformed Absence)')"
            class="leave-type-card sm:col-span-2 p-2.5 rounded-2xl border border-rose-500/30 bg-rose-500/10 text-left flex items-center gap-2.5 cursor-pointer transition">
            <span class="w-7 h-7 rounded-xl bg-rose-500/20 text-rose-400 flex items-center justify-center shrink-0 text-xs">
              <i class="fa-solid fa-user-xmark"></i>
            </span>
            <span class="text-[11px] font-bold text-rose-300 leading-tight">Absent (Uninformed Absence)</span>
          </button>
        </div>
      </div>

      <div>
        <label class="block text-xs font-semibold text-slate-300 mb-1">Leave / Day Off Note (Optional)</label>
        <input type="text" id="leave-note-input" placeholder="e.g., Informed on call at 8:30 AM"
          class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-white/15 text-xs text-white focus:outline-none focus:border-purple-400" />
      </div>

      <div class="flex justify-end gap-2 pt-1">
        <button type="button" onclick="closeLeaveModal()" class="px-4 py-2 rounded-xl bg-white/5 text-xs font-bold text-slate-300 cursor-pointer">Cancel</button>
        <button type="submit" class="px-5 py-2 rounded-xl wa-gradient text-white text-xs font-bold flex items-center gap-1.5 cursor-pointer">
          <i class="fa-brands fa-whatsapp"></i> Save & Alert Admin WhatsApp
        </button>
      </div>
    </form>
  </div>
</div>

<!-- ===================================================================== -->
<!-- MODAL 4: RESIGNATION & ID RECYCLING CONFIRMATION                      -->
<!-- ===================================================================== -->
<div id="resign-modal" class="fixed inset-0 z-[140] hidden items-center justify-center bg-black/80 backdrop-blur-sm p-4">
  <div class="glass-card rounded-3xl max-w-md w-full p-6 border border-rose-500/35">
    <h3 class="font-display text-lg font-extrabold text-white flex items-center gap-2">
      <i class="fa-solid fa-user-slash text-rose-400"></i> Process Resignation & Recycle ID
    </h3>
    <p id="resign-modal-text" class="text-xs text-slate-300 mt-2 leading-relaxed"></p>

    <div class="mt-4">
      <label class="block text-xs font-semibold text-slate-300 mb-1">Resignation / Clearance Note (Optional)</label>
      <input type="text" id="resign-note-input" placeholder="e.g., Relocated, notice completed..."
        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-white/15 text-xs text-white focus:outline-none focus:border-rose-400" />
    </div>

    <div class="flex justify-end gap-2 mt-5">
      <button type="button" onclick="closeResignModal()" class="px-4 py-2 rounded-xl bg-white/5 text-xs font-bold text-slate-300 cursor-pointer">Cancel</button>
      <button type="button" onclick="confirmResignation()" class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold cursor-pointer">
        Add Resign Tag & Save Permanently
      </button>
    </div>
  </div>
</div>

<!-- ===================================================================== -->
<!-- MODAL 5: YEARLY SPECIAL LEAVE & SEQUENTIAL ABSENT UPDATER             -->
<!-- ===================================================================== -->
<div id="special-leave-modal" class="fixed inset-0 z-[145] hidden items-center justify-center bg-black/80 backdrop-blur-sm p-4">
  <div class="glass-card rounded-3xl max-w-md w-full p-6 border border-purple-500/35">
    <h3 class="font-display text-lg font-extrabold text-white">Update Yearly Leave Counters & Absent Streak</h3>
    <p class="text-xs text-slate-400 mt-1">Track Yearly Sick, Tour, Wife Pregnancy leaves, Monthly/Weekly leaves, and sequential absent days.</p>
    <form onsubmit="saveSpecialLeaveCounters(event)" class="mt-4 space-y-3 text-xs">
      <div>
        <label class="block font-semibold text-slate-300 mb-1">Select Employee</label>
        <select id="sl-emp-select" onchange="loadSpecialLeaveFormForEmp(this.value)"
          class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-white/15 text-white"></select>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block font-semibold text-slate-300 mb-1">Monthly Leaves Taken</label>
          <input type="number" id="sl-monthly-leaves" min="0" max="31" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-white/15 text-white" />
        </div>
        <div>
          <label class="block font-semibold text-slate-300 mb-1">Weekly Leaves Taken</label>
          <input type="number" id="sl-weekly-leaves" min="0" max="7" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-white/15 text-white" />
        </div>
        <div>
          <label class="block font-semibold text-rose-300 mb-1">Sequential Absent Days</label>
          <input type="number" id="sl-seq-absent" min="0" max="60" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-rose-500/35 text-rose-300 font-bold" />
        </div>
        <div>
          <label class="block font-semibold text-sky-300 mb-1">Yearly Sick Leaves</label>
          <input type="number" id="sl-yearly-sick" min="0" max="60" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-white/15 text-white" />
        </div>
        <div>
          <label class="block font-semibold text-amber-300 mb-1">Yearly Tour Leaves</label>
          <input type="number" id="sl-yearly-tour" min="0" max="60" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-white/15 text-white" />
        </div>
        <div>
          <label class="block font-semibold text-pink-300 mb-1">Wife Pregnancy Leaves</label>
          <input type="number" id="sl-yearly-pregnancy" min="0" max="60" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-white/15 text-white" />
        </div>
      </div>
      <div class="flex justify-end gap-2 pt-3">
        <button type="button" onclick="closeSpecialLeaveModal()" class="px-4 py-2 rounded-xl bg-white/5 font-bold text-slate-300 cursor-pointer">Cancel</button>
        <button type="submit" class="px-5 py-2 rounded-xl ember-gradient text-white font-bold cursor-pointer">Save Leave & Streak Data</button>
      </div>
    </form>
  </div>
</div>

<!-- ===================================================================== -->
<!-- MODAL 6: REJOIN ARCHIVED EMPLOYEE WITH DESIGNATION COMPARISON         -->
<!-- ===================================================================== -->
<div id="rejoin-modal" class="fixed inset-0 z-[145] hidden items-center justify-center bg-black/80 backdrop-blur-sm p-4">
  <div class="glass-card rounded-3xl max-w-md w-full p-6 border border-emerald-500/35">
    <h3 class="font-display text-lg font-extrabold text-white flex items-center gap-2">
      <i class="fa-solid fa-user-check text-emerald-400"></i> Rejoin Employee to Active Roster
    </h3>
    <p id="rejoin-modal-subtitle" class="text-xs text-slate-300 mt-2"></p>
    <form onsubmit="confirmEmployeeRejoin(event)" class="mt-4 space-y-3 text-xs">
      <input type="hidden" id="rejoin-archive-index" />
      <div>
        <label class="block font-semibold text-slate-300 mb-1">New / Rejoin Designation</label>
        <input type="text" id="rejoin-new-role" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-emerald-500/35 text-white" />
      </div>
      <div>
        <label class="block font-semibold text-slate-300 mb-1">New Section</label>
        <select id="rejoin-new-section" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-white/15 text-white"></select>
      </div>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" onclick="closeRejoinModal()" class="px-4 py-2 rounded-xl bg-white/5 font-bold text-slate-300 cursor-pointer">Cancel</button>
        <button type="submit" class="px-5 py-2 rounded-xl wa-gradient text-white font-bold cursor-pointer">Confirm Rejoin</button>
      </div>
    </form>
  </div>
</div>

<!-- ===================================================================== -->
<!-- MODAL 7: EDIT FINALIZED PROFILE ATTENDANCE (MARK IN/ABSENT/LEAVE/OFF) -->
<!-- ===================================================================== -->
<div id="edit-attendance-modal" class="fixed inset-0 z-[150] hidden items-center justify-center bg-black/80 backdrop-blur-sm p-4">
  <div class="glass-card rounded-3xl max-w-md w-full p-6 border border-amber-500/40">
    <div class="flex items-center justify-between pb-3 border-b border-white/10">
      <div>
        <h3 class="font-display text-lg font-extrabold text-white flex items-center gap-2">
          <i class="fa-solid fa-pen-to-square text-amber-400"></i> Edit Finalized Attendance Status
        </h3>
        <p id="edit-att-subtitle" class="text-xs text-slate-400 mt-0.5">Modify Mark IN / Late / Absent / Leave / Off Day / Duty Completed</p>
      </div>
      <button type="button" onclick="closeEditAttendanceModal()" class="w-8 h-8 rounded-full bg-white/5 hover:bg-white/10 text-slate-300 flex items-center justify-center cursor-pointer">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <form onsubmit="saveEditedAttendanceStatus(event)" class="mt-4 space-y-4 text-xs">
      <input type="hidden" id="edit-att-uuid" />
      <div>
        <label class="block font-semibold text-slate-300 mb-1.5">Select Updated Attendance Status</label>
        <select id="edit-att-status-select" onchange="toggleEditAttendanceFields(this.value)"
          class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-amber-500/35 text-white font-bold focus:outline-none">
          <option value="IN">Mark IN (Present On-Time)</option>
          <option value="LATE">Mark IN (Late Present)</option>
          <option value="ABSENT">Absent</option>
          <option value="LEAVE">Leave (Sick / Casual / Emergency)</option>
          <option value="OFF_DAY">Off Day (Scheduled Weekly Off)</option>
          <option value="DUTY_OFF">Duty Completed (Shift Done)</option>
          <option value="UNMARKED">Unmark (Reset to Pending)</option>
        </select>
      </div>

      <div id="edit-att-time-wrap">
        <label class="block font-semibold text-slate-300 mb-1">Duty IN Time (12H Format e.g. 01:05 PM)</label>
        <input type="text" id="edit-att-time-input" placeholder="01:00 PM"
          class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-white/15 text-white" />
      </div>

      <div id="edit-att-late-wrap" class="hidden">
        <label class="block font-semibold text-amber-300 mb-1">Late Duration (Minutes)</label>
        <input type="number" id="edit-att-late-mins" min="1" max="720" value="15"
          class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-amber-500/35 text-amber-300 font-bold" />
      </div>

      <div id="edit-att-note-wrap">
        <label class="block font-semibold text-slate-300 mb-1">Reason / Remark Note</label>
        <input type="text" id="edit-att-note-input" placeholder="Optional note or leave reason..."
          class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-white/15 text-white" />
      </div>

      <div class="flex justify-end gap-2 pt-2">
        <button type="button" onclick="closeEditAttendanceModal()" class="px-4 py-2 rounded-xl bg-white/5 font-bold text-slate-300 cursor-pointer">Cancel</button>
        <button type="submit" class="px-5 py-2.5 rounded-xl ember-gradient text-white font-bold cursor-pointer">
          <i class="fa-solid fa-check mr-1"></i> Update Finalized Status
        </button>
      </div>
    </form>
  </div>
</div>

<!-- ===================================================================== -->
<!-- MODAL 8: SHARE LIVE LOCATION TO ADMIN / RELEVANT PERSON WHATSAPP      -->
<!-- ===================================================================== -->
<div id="share-live-loc-modal" class="fixed inset-0 z-[155] hidden items-center justify-center bg-black/80 backdrop-blur-sm p-4">
  <div class="glass-card rounded-3xl max-w-md w-full p-6 border border-emerald-500/40">
    <div class="flex items-center justify-between pb-3 border-b border-white/10">
      <div class="flex items-center gap-2.5">
        <div class="w-10 h-10 rounded-2xl wa-gradient flex items-center justify-center text-white text-lg">
          <i class="fa-solid fa-location-dot"></i>
        </div>
        <div>
          <h3 class="font-display text-base font-extrabold text-white">Live Tracking Share — WhatsApp & Call</h3>
          <p id="sll-subtitle" class="text-[11px] text-emerald-300">Share real-time GPS location link to Admin or relevant person</p>
        </div>
      </div>
      <button type="button" onclick="closeShareLiveLocModal()" class="w-8 h-8 rounded-full bg-white/5 hover:bg-white/10 text-slate-300 flex items-center justify-center cursor-pointer">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <div class="mt-4 space-y-3 text-xs">
      <input type="hidden" id="sll-emp-uuid" />
      <div>
        <label class="block font-semibold text-slate-300 mb-1">Select Admin / Relevant Person Recipient</label>
        <select id="sll-recipient-select" onchange="updateShareLiveLocLinks()"
          class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-emerald-500/35 text-white font-bold"></select>
      </div>

      <div class="p-3 rounded-2xl bg-slate-950/90 border border-white/10 space-y-1.5">
        <div class="flex items-center justify-between">
          <span class="text-slate-400">GPS Status:</span>
          <span id="sll-gps-status" class="text-emerald-300 font-bold">Ready to Capture Live Location</span>
        </div>
        <div id="sll-coords-preview" class="text-[11px] text-amber-300 font-mono break-all">Detecting coordinates...</div>
      </div>

      <div class="grid grid-cols-2 gap-2.5 pt-2">
        <a id="sll-call-btn" href="tel:03704079717"
          class="py-3 px-4 rounded-xl bg-sky-600 hover:bg-sky-500 text-white font-bold text-center flex items-center justify-center gap-2 shadow-lg">
          <i class="fa-solid fa-phone"></i> Direct Call
        </a>
        <a id="sll-wa-btn" href="https://wa.me/message/SKPDUNCDFSRIO1" target="_blank" rel="noopener noreferrer"
          class="py-3 px-4 rounded-xl wa-gradient text-white font-bold text-center flex items-center justify-center gap-2 shadow-lg">
          <i class="fa-brands fa-whatsapp text-base"></i> Share Location on WA
        </a>
      </div>
    </div>
  </div>
</div>

<script>
// =========================================================================
// MALL1 TANDOORI - EXECUTIVE COMMAND ENGINE (v7.0 PKT 12H & HOURS FORMAT)
// =========================================================================
const STORAGE_KEYS = {
  ADMIN: 'm1t_master_admin_v4',
  SESSION: 'm1t_active_session_v4',
  EMPLOYEES: 'm1t_employees_v4',
  RESIGNED: 'm1t_resigned_archive_v4',
  RECYCLED_IDS: 'm1t_recycled_ids_v4',
  WA_LOGS: 'm1t_whatsapp_ai_logs_v4',
  SETTINGS: 'm1t_settings_v4',
  PORTAL_USERS: 'm1t_portal_users_v4',
  SECTIONS: 'm1t_sections_v4',
  DESIGNATIONS: 'm1t_designations_v4',
  ADMIN_NUMBERS: 'm1t_admin_numbers_v4'
};

const OWNER_WA_NUMBER = '923704079717';
const OWNER_WA_DISPLAY = '03704079717';
const OWNER_WA_LINK = 'https://wa.me/message/SKPDUNCDFSRIO1';
const OWNER_NAME = 'Irfan Pitafi';

const DEFAULT_SECTIONS = [
  'Operation',
  'Kitchen',
  'Front',
  'Guards',
  'Sweepers'
];

const DEFAULT_DESIGNATIONS = [
  'Operation Manager',
  'GM Sb',
  'RM Sb',
  'Supervisors',
  'Guards',
  'Admin',
  'Employee'
];

let appState = {
  employees: [],
  resigned: [],
  recycledIds: [],
  waLogs: [],
  sections: [...DEFAULT_SECTIONS],
  designations: [...DEFAULT_DESIGNATIONS],
  portalUsers: [],
  adminNumbers: [],
  currentSession: null,
  settings: {
    dutyStartTime: '13:00', // Default 01:00 PM Pakistan Standard Time
    timezone: 'Asia/Karachi',
    lastActivePktDate: '',
    voiceEnabled: true,
    viewportMode: 'desktop',
    employeeIdsEnabled: true
  },
  tempPhotoBase64: '',
  pendingResignUuid: null
};

// =========================================================================
// PAKISTAN STANDARD TIME (KARACHI / ISLAMABAD) 12-HOUR CLOCK UTILITIES
// =========================================================================
function getPKTDateParts(dateObj = new Date()) {
  const formatter = new Intl.DateTimeFormat('en-US', {
    timeZone: 'Asia/Karachi',
    year: 'numeric',
    month: '2-digit',
    day: '2-digit',
    hour: '2-digit',
    minute: '2-digit',
    second: '2-digit',
    hour12: false,
    weekday: 'short'
  });
  const parts = formatter.formatToParts(dateObj);
  const map = {};
  parts.forEach(p => { map[p.type] = p.value; });
  let hour24 = parseInt(map.hour, 10);
  if (hour24 === 24) hour24 = 0;
  const minute = parseInt(map.minute, 10);
  const second = parseInt(map.second, 10);
  const year = map.year;
  const month = map.month;
  const day = map.day;
  const weekday = map.weekday;

  const ampm = hour24 >= 12 ? 'PM' : 'AM';
  const hour12 = hour24 % 12 || 12;
  const time12Str = `${String(hour12).padStart(2, '0')}:${String(minute).padStart(2, '0')}:${String(second).padStart(2, '0')} ${ampm}`;
  const time12Short = `${String(hour12).padStart(2, '0')}:${String(minute).padStart(2, '0')} ${ampm}`;
  const dateKey = `${year}-${month}-${day}`;
  const dateDisplay = `${weekday}, ${day}-${month}-${year} (PKT)`;

  return {
    year: parseInt(year, 10),
    month: parseInt(month, 10),
    day: parseInt(day, 10),
    weekday,
    hour24,
    minute,
    second,
    ampm,
    hour12,
    time12Str,
    time12Short,
    dateKey,
    dateDisplay
  };
}

function getTodayDateKey() {
  return getPKTDateParts().dateKey;
}

function getPKTNowMsOfDay() {
  const p = getPKTDateParts();
  return ((p.hour24 * 3600) + (p.minute * 60) + p.second) * 1000;
}

function parseTimeStrToMsOfDay(hhmm) {
  const [h, m] = (hhmm || '13:00').split(':').map(Number);
  return (((h || 0) * 3600) + ((m || 0) * 60)) * 1000;
}

function format24To12(time24) {
  if (!time24) return '01:00 PM';
  const [h, m] = time24.split(':').map(Number);
  const ampm = h >= 12 ? 'PM' : 'AM';
  const h12 = h % 12 || 12;
  return `${String(h12).padStart(2, '0')}:${String(m).padStart(2, '0')} ${ampm}`;
}

// Always format time as 00h 00m 00s (never 80m, 90m, etc.)
function formatHoursMinutesSeconds(ms) {
  const totalSec = Math.max(0, Math.floor(ms / 1000));
  const hrs = Math.floor(totalSec / 3600);
  const mins = Math.floor((totalSec % 3600) / 60);
  const secs = totalSec % 60;
  return `${String(hrs).padStart(2, '0')}h ${String(mins).padStart(2, '0')}m ${String(secs).padStart(2, '0')}s`;
}

function formatMinutesAsHoursString(totalMinutes) {
  const minsVal = Math.max(0, Math.round(Number(totalMinutes) || 0));
  const hrs = Math.floor(minsVal / 60);
  const mins = minsVal % 60;
  return `${String(hrs).padStart(2, '0')}h ${String(mins).padStart(2, '0')}m 00s`;
}

function formatCountdownMs(ms) {
  return formatHoursMinutesSeconds(ms);
}

function formatDurationMs(ms) {
  return formatHoursMinutesSeconds(ms);
}

// =========================================================================
// AUTOMATIC MIDNIGHT (12:00 AM PKT) 12-HOUR WINDOW ROLLOVER ENGINE
// =========================================================================
function checkAndPerformMidnightRollover(silent = false) {
  const currentPktDate = getTodayDateKey();
  if (!appState.settings.lastActivePktDate) {
    appState.settings.lastActivePktDate = currentPktDate;
    saveAllData();
    return false;
  }

  if (appState.settings.lastActivePktDate !== currentPktDate) {
    const previousDate = appState.settings.lastActivePktDate;
    appState.employees.forEach(emp => {
      if (!emp.attendanceHistory) emp.attendanceHistory = [];
      emp.attendanceHistory.unshift({
        date: previousDate,
        status: emp.status,
        dutyInTime: emp.dutyInTime || '-',
        isLate: emp.isLate,
        lateMinutes: emp.lateMinutes || 0,
        absentMarked: emp.status === 'ABSENT',
        workedMinutes: emp.totalWorkedMinutes || 0
      });
      if (emp.attendanceHistory.length > 60) emp.attendanceHistory.pop();

      if (emp.status === 'ABSENT') {
        emp.sequentialAbsentDays = (emp.sequentialAbsentDays || 0) + 1;
      } else if (emp.status === 'IN' || emp.status === 'DUTY_OFF') {
        emp.sequentialAbsentDays = 0;
      }

      // Reset to UNMARKED at 12:00 AM PKT (never auto-mark Absent)
      emp.status = 'UNMARKED';
      emp.dutyInTime = '';
      emp.dutyInTimestamp = null;
      emp.dutyOffTime = '';
      emp.isLate = false;
      emp.lateMinutes = 0;
      emp.absentReason = '';
      emp.leaveType = '';
      emp.activeOut = null;
      emp.outLogs = [];
      emp.totalWorkedMinutes = 0;
      emp.dailyLocks = {};
    });

    appState.settings.lastActivePktDate = currentPktDate;
    saveAllData();
    if (!silent) {
      showToast(`12:00 AM PKT Window Started (${currentPktDate}): All attendance unlocked for Mark In.`, 'info');
      refreshAllViews();
    }
    return true;
  }
  return false;
}


// =========================================================================
// PERMANENT BACKUP VAULT & UPDATE-SAFE DATA MIGRATION ENGINE
// =========================================================================
const PERMANENT_BACKUP_VAULT_KEY = 'M1T_PERMANENT_MASTER_BACKUP_VAULT';
const LEGACY_EMP_KEYS = ['m1t_employees_v1', 'm1t_employees_v2', 'm1t_employees_v3', 'm1t_employees_v4'];
const LEGACY_RES_KEYS = ['m1t_resigned_archive_v1', 'm1t_resigned_archive_v2', 'm1t_resigned_archive_v3', 'm1t_resigned_archive_v4'];

function migrateAndRecoverPreviousData() {
  try {
    // 1. Check if current key is empty while an older version key or Permanent Vault has data
    const currentEmpsRaw = localStorage.getItem(STORAGE_KEYS.EMPLOYEES);
    const vaultRaw = localStorage.getItem(PERMANENT_BACKUP_VAULT_KEY);

    if (!currentEmpsRaw) {
      // Try recovering from Permanent Backup Vault first
      if (vaultRaw) {
        const vault = JSON.parse(vaultRaw);
        if (vault && Array.isArray(vault.employees) && vault.employees.length > 0) {
          localStorage.setItem(STORAGE_KEYS.EMPLOYEES, JSON.stringify(vault.employees));
          if (vault.resigned) localStorage.setItem(STORAGE_KEYS.RESIGNED, JSON.stringify(vault.resigned));
          if (vault.recycledIds) localStorage.setItem(STORAGE_KEYS.RECYCLED_IDS, JSON.stringify(vault.recycledIds));
          if (vault.waLogs) localStorage.setItem(STORAGE_KEYS.WA_LOGS, JSON.stringify(vault.waLogs));
          if (vault.portalUsers) localStorage.setItem(STORAGE_KEYS.PORTAL_USERS, JSON.stringify(vault.portalUsers));
          if (vault.sections) localStorage.setItem(STORAGE_KEYS.SECTIONS, JSON.stringify(vault.sections));
          if (vault.designations) localStorage.setItem(STORAGE_KEYS.DESIGNATIONS, JSON.stringify(vault.designations));
          if (vault.adminNumbers) localStorage.setItem(STORAGE_KEYS.ADMIN_NUMBERS, JSON.stringify(vault.adminNumbers));
          return;
        }
      }
      // Fallback: scan any older storage keys (v1, v2, v3) so updates never wipe staff
      for (const oldKey of LEGACY_EMP_KEYS) {
        const oldData = localStorage.getItem(oldKey);
        if (oldData) {
          const parsed = JSON.parse(oldData);
          if (Array.isArray(parsed) && parsed.length > 0) {
            localStorage.setItem(STORAGE_KEYS.EMPLOYEES, oldData);
            break;
          }
        }
      }
      for (const oldResKey of LEGACY_RES_KEYS) {
        const oldRes = localStorage.getItem(oldResKey);
        if (oldRes) {
          localStorage.setItem(STORAGE_KEYS.RESIGNED, oldRes);
          break;
        }
      }
    }
  } catch (err) {
    console.error('Data recovery check error:', err);
  }
}

function createAutoBackupSnapshot(reason = 'Auto-Save') {
  try {
    const payload = {
      app: 'Mall1 Tandoori Executive Command Center',
      savedAt: new Date().toISOString(),
      reason,
      employees: appState.employees,
      resigned: appState.resigned,
      recycledIds: appState.recycledIds,
      waLogs: appState.waLogs,
      sections: appState.sections,
      designations: appState.designations,
      portalUsers: appState.portalUsers,
      adminNumbers: appState.adminNumbers,
      settings: appState.settings,
      leaveOvertime: typeof loState !== 'undefined' ? {
        leaveRequests: loState.leaveRequests || [],
        overtimeLogs: loState.overtimeLogs || []
      } : undefined
    };
    localStorage.setItem(PERMANENT_BACKUP_VAULT_KEY, JSON.stringify(payload));
    const infoEl = document.getElementById('backup-vault-info');
    if (infoEl) {
      infoEl.textContent = `Last Auto-Snapshot (${reason}): ${getPKTDateParts().dateDisplay} ${getPKTDateParts().time12Short} • ${appState.employees.length} Active, ${appState.resigned.length} Archived`;
    }
  } catch (err) {
    console.warn('Auto-backup vault warning:', err);
  }
}

function downloadFullBackupFile() {
  createAutoBackupSnapshot('Manual Export');
  const backupData = localStorage.getItem(PERMANENT_BACKUP_VAULT_KEY);
  const blob = new Blob([backupData], { type: 'application/json' });
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = `Mall1_Tandoori_Full_Backup_${getTodayDateKey()}.json`;
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
  URL.revokeObjectURL(url);
  showToast('Full Employee & Attendance Backup (.json) downloaded!', 'success');
}

function handleRestoreBackupFile(event) {
  const file = event.target.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = function(e) {
    try {
      const data = JSON.parse(e.target.result);
      if (!data || !Array.isArray(data.employees)) {
        showToast('Invalid backup file format.', 'error');
        return;
      }
      // Merge without losing existing employees (by empId or uuid)
      const existingMap = new Map(appState.employees.map(emp => [emp.empId, emp]));
      data.employees.forEach(restoredEmp => {
        existingMap.set(restoredEmp.empId, restoredEmp);
      });
      appState.employees = Array.from(existingMap.values());

      if (Array.isArray(data.resigned)) {
        const resMap = new Map(appState.resigned.map(r => [r.empId + '_' + (r.resignedDate || ''), r]));
        data.resigned.forEach(r => resMap.set(r.empId + '_' + (r.resignedDate || ''), r));
        appState.resigned = Array.from(resMap.values());
      }
      if (Array.isArray(data.recycledIds)) {
        appState.recycledIds = Array.from(new Set([...appState.recycledIds, ...data.recycledIds]));
      }
      if (Array.isArray(data.sections)) {
        appState.sections = Array.from(new Set([...appState.sections, ...data.sections]));
      }
      if (Array.isArray(data.designations)) {
        appState.designations = Array.from(new Set([...appState.designations, ...data.designations]));
      }
      if (Array.isArray(data.portalUsers)) {
        appState.portalUsers = data.portalUsers;
      }
      if (Array.isArray(data.adminNumbers)) {
        appState.adminNumbers = data.adminNumbers;
      }
      if (data.leaveOvertime && typeof loState !== 'undefined') {
        if (Array.isArray(data.leaveOvertime.leaveRequests)) loState.leaveRequests = data.leaveOvertime.leaveRequests;
        if (Array.isArray(data.leaveOvertime.overtimeLogs)) loState.overtimeLogs = data.leaveOvertime.overtimeLogs;
        if (typeof saveLeaveOvertimeData === 'function') saveLeaveOvertimeData();
      }

      saveAllData();
      populateDynamicDropdowns();
      refreshAllViews();
      showToast(`Restored & merged ${data.employees.length} employee records safely!`, 'success');
    } catch (err) {
      showToast('Failed to read backup file: ' + err.message, 'error');
    }
  };
  reader.readAsText(file);
}

// Initialize Application
document.addEventListener('DOMContentLoaded', () => {
  migrateAndRecoverPreviousData();
  initAmbientParticles();
  loadAllData();
  checkAndPerformMidnightRollover(true);
  populateDynamicDropdowns();
  checkAuthRouting();
  startLiveClocks();
});

function loadAllData() {
  const savedEmps = localStorage.getItem(STORAGE_KEYS.EMPLOYEES);
  const savedResigned = localStorage.getItem(STORAGE_KEYS.RESIGNED);
  const savedRecycled = localStorage.getItem(STORAGE_KEYS.RECYCLED_IDS);
  const savedWaLogs = localStorage.getItem(STORAGE_KEYS.WA_LOGS);
  const savedSettings = localStorage.getItem(STORAGE_KEYS.SETTINGS);
  const savedSections = localStorage.getItem(STORAGE_KEYS.SECTIONS);
  const savedDesignations = localStorage.getItem(STORAGE_KEYS.DESIGNATIONS);
  const savedPortalUsers = localStorage.getItem(STORAGE_KEYS.PORTAL_USERS);
  const savedAdminNumbers = localStorage.getItem(STORAGE_KEYS.ADMIN_NUMBERS);

  if (savedSettings) {
    appState.settings = { ...appState.settings, ...JSON.parse(savedSettings) };
  }
  if (!appState.settings.dutyStartTime) appState.settings.dutyStartTime = '13:00';
  if (!appState.settings.timezone) appState.settings.timezone = 'Asia/Karachi';
  if (typeof appState.settings.employeeIdsEnabled !== 'boolean') appState.settings.employeeIdsEnabled = true;

  if (savedResigned) appState.resigned = JSON.parse(savedResigned);
  if (savedRecycled) appState.recycledIds = JSON.parse(savedRecycled);
  if (savedWaLogs) appState.waLogs = JSON.parse(savedWaLogs);
  if (savedSections) appState.sections = JSON.parse(savedSections);
  if (savedDesignations) appState.designations = JSON.parse(savedDesignations);

  if (savedAdminNumbers) {
    appState.adminNumbers = JSON.parse(savedAdminNumbers);
  } else {
    appState.adminNumbers = [
      { id: 'adm-1', name: 'Irfan Pitafi (Master Admin)', phone: '03704079717' }
    ];
  }

  if (savedPortalUsers) {
    appState.portalUsers = JSON.parse(savedPortalUsers);
  } else {
    appState.portalUsers = [
      { id: 'pu-1', fullName: 'Operation Manager', username: 'opmanager', password: '123', designation: 'Operation Manager', section: 'ALL', permission: 'FULL' },
      { id: 'pu-2', fullName: 'GM Sb', username: 'gmsb', password: '123', designation: 'GM Sb', section: 'ALL', permission: 'FULL' },
      { id: 'pu-3', fullName: 'RM Sb', username: 'rmsb', password: '123', designation: 'RM Sb', section: 'ALL', permission: 'FULL' },
      { id: 'pu-4', fullName: 'Kitchen Supervisor', username: 'supervisor1', password: '123', designation: 'Supervisors', section: 'Kitchen', permission: 'LIMITED' },
      { id: 'pu-5', fullName: 'Main Gate Guard', username: 'guard1', password: '123', designation: 'Guards', section: 'Guards', permission: 'LIMITED' }
    ];
  }

  if (savedEmps) {
    appState.employees = JSON.parse(savedEmps).map(e => ({
      fixedDutyStart: e.fixedDutyStart || appState.settings.dutyStartTime || '13:00',
      breakLimitMins: e.breakLimitMins || 30,
      absentReason: e.absentReason || '',
      loginPassword: e.loginPassword || '123',
      hiddenFromPanel: !!e.hiddenFromPanel,
      ...e
    }));
  } else {
    appState.employees = [
      {
        uuid: 'emp-1',
        empId: 'M1T-101',
        name: 'Ustad Bilal Ahmed',
        section: 'Kitchen',
        role: 'Head Tandoor Master',
        whatsapp: '03001122334',
        cnic: '36601-4829102-1',
        fixedDutyStart: '13:00',
        breakLimitMins: 30,
        loginPassword: '123',
        shift: '01:00 PM - 01:00 AM',
        notes: 'Senior BBQ & Kitchen specialist',
        photo: 'https://ui-avatars.com/api/?name=Bilal+Ahmed&background=ea580c&color=fff&size=128',
        status: 'UNMARKED',
        dutyInTime: '',
        dutyInTimestamp: null,
        isLate: false,
        lateMinutes: 0,
        absentReason: '',
        leaveType: '',
        outLogs: [],
        activeOut: null,
        totalWorkedMinutes: 0,
        dailyLocks: {},
        hiddenFromPanel: false,
        metrics: { daily: 98, weekly: 95, monthly: 96 }
      },
      {
        uuid: 'emp-2',
        empId: 'M1T-102',
        name: 'Muhammad Irfan',
        section: 'Front',
        role: 'Front Floor Supervisor',
        whatsapp: '03704079717',
        cnic: '',
        fixedDutyStart: '13:00',
        breakLimitMins: 30,
        loginPassword: '123',
        shift: '01:00 PM - 01:00 AM',
        notes: 'Front Dining & VIP Hall Coordinator',
        photo: 'https://ui-avatars.com/api/?name=Muhammad+Irfan&background=d97706&color=fff&size=128',
        status: 'UNMARKED',
        dutyInTime: '',
        dutyInTimestamp: null,
        isLate: false,
        lateMinutes: 0,
        absentReason: '',
        leaveType: '',
        outLogs: [],
        activeOut: null,
        totalWorkedMinutes: 0,
        dailyLocks: {},
        hiddenFromPanel: false,
        metrics: { daily: 92, weekly: 94, monthly: 91 }
      },
      {
        uuid: 'emp-3',
        empId: 'M1T-103',
        name: 'Kamran Raza',
        section: 'Operation',
        role: 'Operation Coordinator',
        whatsapp: '',
        cnic: '',
        fixedDutyStart: '13:00',
        breakLimitMins: 30,
        loginPassword: '123',
        shift: '01:00 PM - 01:00 AM',
        notes: 'Operation & Supply Control',
        photo: 'https://ui-avatars.com/api/?name=Kamran+Raza&background=0284c7&color=fff&size=128',
        status: 'UNMARKED',
        dutyInTime: '',
        dutyInTimestamp: null,
        isLate: false,
        lateMinutes: 0,
        absentReason: '',
        leaveType: '',
        outLogs: [],
        activeOut: null,
        totalWorkedMinutes: 0,
        dailyLocks: {},
        hiddenFromPanel: false,
        metrics: { daily: 84, weekly: 86, monthly: 85 }
      },
      {
        uuid: 'emp-4',
        empId: 'M1T-104',
        name: 'Asif Ali Guard',
        section: 'Guards',
        role: 'Security Guard',
        whatsapp: '03009876543',
        cnic: '',
        fixedDutyStart: '13:00',
        breakLimitMins: 30,
        loginPassword: '123',
        shift: '01:00 PM - 01:00 AM',
        notes: 'Main Entrance Security',
        photo: 'https://ui-avatars.com/api/?name=Asif+Ali&background=16a34a&color=fff&size=128',
        status: 'UNMARKED',
        dutyInTime: '',
        dutyInTimestamp: null,
        isLate: false,
        lateMinutes: 0,
        absentReason: '',
        leaveType: '',
        outLogs: [],
        activeOut: null,
        totalWorkedMinutes: 0,
        dailyLocks: {},
        hiddenFromPanel: false,
        metrics: { daily: 95, weekly: 93, monthly: 94 }
      },
      {
        uuid: 'emp-5',
        empId: 'M1T-105',
        name: 'Sajid Masih',
        section: 'Sweepers',
        role: 'Hygiene & Sweeper Staff',
        whatsapp: '',
        cnic: '',
        fixedDutyStart: '13:00',
        breakLimitMins: 30,
        loginPassword: '123',
        shift: '01:00 PM - 01:00 AM',
        notes: 'Dining & Kitchen Hygiene',
        photo: 'https://ui-avatars.com/api/?name=Sajid+Masih&background=7c3aed&color=fff&size=128',
        status: 'UNMARKED',
        dutyInTime: '',
        dutyInTimestamp: null,
        isLate: false,
        lateMinutes: 0,
        absentReason: '',
        leaveType: '',
        outLogs: [],
        activeOut: null,
        totalWorkedMinutes: 0,
        dailyLocks: {},
        hiddenFromPanel: false,
        metrics: { daily: 78, weekly: 81, monthly: 80 }
      }
    ];
    saveAllData();
  }
}

function saveAllData() {
  try {
    localStorage.setItem(STORAGE_KEYS.EMPLOYEES, JSON.stringify(appState.employees));
    localStorage.setItem(STORAGE_KEYS.RESIGNED, JSON.stringify(appState.resigned));
    localStorage.setItem(STORAGE_KEYS.RECYCLED_IDS, JSON.stringify(appState.recycledIds));
    localStorage.setItem(STORAGE_KEYS.WA_LOGS, JSON.stringify(appState.waLogs));
    localStorage.setItem(STORAGE_KEYS.SETTINGS, JSON.stringify(appState.settings));
    localStorage.setItem(STORAGE_KEYS.SECTIONS, JSON.stringify(appState.sections));
    localStorage.setItem(STORAGE_KEYS.DESIGNATIONS, JSON.stringify(appState.designations));
    localStorage.setItem(STORAGE_KEYS.PORTAL_USERS, JSON.stringify(appState.portalUsers));
    localStorage.setItem(STORAGE_KEYS.ADMIN_NUMBERS, JSON.stringify(appState.adminNumbers));
    createAutoBackupSnapshot('Auto-Save');
    return true;
  } catch (err) {
    console.error('Storage quota error:', err);
    showToast('Storage limit reached! Try uploading a smaller photo or clearing old logs.', 'error');
    return false;
  }
}

// =========================================================================
// POPULATE DYNAMIC SECTIONS & DESIGNATIONS ACROSS ALL PORTALS
// =========================================================================
function populateDynamicDropdowns() {
  const loginDesig = document.getElementById('login-designation-select');
  if (loginDesig) {
    loginDesig.innerHTML = appState.designations.map(d => `<option value="${d}">${d}</option>`).join('');
  }

  const loginSec = document.getElementById('login-section-select');
  if (loginSec) {
    loginSec.innerHTML =
      `<option value="ALL">All Sections (Executive)</option>` +
      appState.sections.map(s => `<option value="${s}">${s}</option>`).join('') +
      `<option value="__MANUAL__">+ Add Manual Section...</option>`;
  }

  const attSec = document.getElementById('attendance-section-filter');
  if (attSec) {
    const prev = attSec.value || 'ALL';
    attSec.innerHTML =
      `<option value="ALL">All Sections</option>` +
      appState.sections.map(s => `<option value="${s}">${s}</option>`).join('');
    if ([...attSec.options].some(o => o.value === prev)) attSec.value = prev;
  }

  const empSec = document.getElementById('emp-section-input');
  if (empSec) {
    empSec.innerHTML = appState.sections.map(s => `<option value="${s}">${s}</option>`).join('');
  }

  const expScope = document.getElementById('export-scope');
  if (expScope) {
    expScope.innerHTML =
      `<option value="ALL">All Restaurant Sections</option>` +
      appState.sections.map(s => `<option value="${s}">Section: ${s}</option>`).join('') +
      `<option value="LIMITED">Limited / Custom Selected Employees</option>`;
  }

  const puDesig = document.getElementById('pu-designation');
  if (puDesig) {
    puDesig.innerHTML = appState.designations.map(d => `<option value="${d}">${d}</option>`).join('');
  }
  const puSec = document.getElementById('pu-section');
  if (puSec) {
    puSec.innerHTML =
      `<option value="ALL">All Sections</option>` +
      appState.sections.map(s => `<option value="${s}">${s}</option>`).join('');
  }
}

function toggleManualLoginSection(val) {
  const wrap = document.getElementById('login-manual-section-wrap');
  if (val === '__MANUAL__') {
    wrap.classList.remove('hidden');
  } else {
    wrap.classList.add('hidden');
  }
}

function saveManualSectionFromLogin() {
  const input = document.getElementById('login-manual-section-input');
  const val = input.value.trim();
  if (!val) {
    showToast('Please enter a section name.', 'error');
    return;
  }
  if (!appState.sections.includes(val)) {
    appState.sections.push(val);
    saveAllData();
    populateDynamicDropdowns();
  }
  const loginSec = document.getElementById('login-section-select');
  loginSec.value = val;
  document.getElementById('login-manual-section-wrap').classList.add('hidden');
  input.value = '';
  showToast(`Section "${val}" added & selected!`, 'success');
}

// =========================================================================
// AUTHENTICATION & SESSION ROUTING (SEPARATE ADMIN & STAFF/EMPLOYEE PORTALS)
// =========================================================================
function checkAuthRouting() {
  const adminData = localStorage.getItem(STORAGE_KEYS.ADMIN);
  const activeSession = localStorage.getItem(STORAGE_KEYS.SESSION);

  if (!adminData) {
    document.getElementById('auth-screen').classList.remove('hidden');
    document.getElementById('first-time-setup-panel').classList.remove('hidden');
    document.getElementById('login-panel').classList.add('hidden');
    return;
  }

  if (activeSession) {
    const session = JSON.parse(activeSession);
    enterDashboard(session);
  } else {
    document.getElementById('auth-screen').classList.remove('hidden');
    document.getElementById('first-time-setup-panel').classList.add('hidden');
    document.getElementById('login-panel').classList.remove('hidden');
  }
}

function handleMasterSetupSubmit(e) {
  e.preventDefault();
  const fullName = document.getElementById('setup-admin-fullname').value.trim();
  const username = document.getElementById('setup-admin-username').value.trim();
  const password = document.getElementById('setup-admin-password').value;
  const confirm = document.getElementById('setup-admin-confirm').value;

  if (password !== confirm) {
    showToast('Passwords do not match!', 'error');
    return;
  }

  const adminRecord = { fullName, username, password };
  localStorage.setItem(STORAGE_KEYS.ADMIN, JSON.stringify(adminRecord));

  const session = {
    name: fullName,
    role: 'Master Owner / Admin',
    section: 'ALL',
    permission: 'FULL',
    isAdmin: true
  };
  localStorage.setItem(STORAGE_KEYS.SESSION, JSON.stringify(session));
  showToast('Master Admin initialized! Welcome ' + fullName, 'success');
  enterDashboard(session);
}

function switchAuthTab(tab) {
  const adminTab = document.getElementById('tab-admin-login');
  const staffTab = document.getElementById('tab-staff-login');
  const adminPortalBox = document.getElementById('admin-portal-box');
  const staffPortalBox = document.getElementById('staff-portal-box');

  if (tab === 'admin') {
    adminTab.className = 'py-2.5 px-3 rounded-xl text-xs font-bold transition flex items-center justify-center gap-2 cursor-pointer bg-amber-500/20 text-amber-300 border border-amber-500/35';
    staffTab.className = 'py-2.5 px-3 rounded-xl text-xs font-bold transition flex items-center justify-center gap-2 cursor-pointer text-slate-400 hover:text-white';
    adminPortalBox.classList.remove('hidden');
    staffPortalBox.classList.add('hidden');
  } else {
    staffTab.className = 'py-2.5 px-3 rounded-xl text-xs font-bold transition flex items-center justify-center gap-2 cursor-pointer bg-sky-500/20 text-sky-300 border border-sky-500/35';
    adminTab.className = 'py-2.5 px-3 rounded-xl text-xs font-bold transition flex items-center justify-center gap-2 cursor-pointer text-slate-400 hover:text-white';
    staffPortalBox.classList.remove('hidden');
    adminPortalBox.classList.add('hidden');
  }
}

function handleAdminLogin(e) {
  e.preventDefault();
  const user = document.getElementById('admin-login-username').value.trim();
  const pass = document.getElementById('admin-login-password').value;
  const adminRecord = JSON.parse(localStorage.getItem(STORAGE_KEYS.ADMIN));

  if (adminRecord && user.toLowerCase() === adminRecord.username.toLowerCase() && pass === adminRecord.password) {
    const session = {
      name: adminRecord.fullName,
      role: 'Master Owner / Admin',
      section: 'ALL',
      permission: 'FULL',
      isAdmin: true
    };
    localStorage.setItem(STORAGE_KEYS.SESSION, JSON.stringify(session));
    enterDashboard(session);
  } else {
    showToast('Invalid Master Admin credentials.', 'error');
  }
}

function handleStaffLogin(e) {
  e.preventDefault();
  const designation = document.getElementById('login-designation-select').value;
  let section = document.getElementById('login-section-select').value;
  if (section === '__MANUAL__') {
    const manualVal = document.getElementById('login-manual-section-input').value.trim();
    if (manualVal) {
      if (!appState.sections.includes(manualVal)) {
        appState.sections.push(manualVal);
        saveAllData();
        populateDynamicDropdowns();
      }
      section = manualVal;
    } else {
      section = 'ALL';
    }
  }

  const username = document.getElementById('staff-login-username').value.trim();
  const password = document.getElementById('staff-login-password').value;

  // 1. Check Allowed Portal Users
  const matchedUser = appState.portalUsers.find(
    u => u.username.toLowerCase() === username.toLowerCase() && u.password === password
  );

  if (matchedUser) {
    const effectiveSection = section !== 'ALL' ? section : (matchedUser.section || 'ALL');
    const linkedEmp = appState.employees.find(
      emp => emp.empId.toLowerCase() === matchedUser.username.toLowerCase() || emp.name.toLowerCase() === matchedUser.fullName.toLowerCase()
    );
    const session = {
      name: matchedUser.fullName,
      username: matchedUser.username,
      role: designation || matchedUser.designation,
      section: effectiveSection,
      permission: matchedUser.permission || 'LIMITED',
      isAdmin: matchedUser.designation === 'Admin',
      employeeUuid: linkedEmp ? linkedEmp.uuid : null
    };
    localStorage.setItem(STORAGE_KEYS.SESSION, JSON.stringify(session));
    enterDashboard(session);
    return;
  }

  // 2. Check Direct Employee Login by Employee ID or Name
  const matchedEmp = appState.employees.find(
    emp => (emp.empId.toLowerCase() === username.toLowerCase() || emp.name.toLowerCase() === username.toLowerCase()) &&
           (emp.loginPassword || '123') === password
  );

  if (matchedEmp) {
    const session = {
      name: matchedEmp.name,
      username: matchedEmp.empId,
      role: 'Employee',
      section: matchedEmp.section,
      permission: 'EMPLOYEE_SELF',
      isAdmin: false,
      employeeUuid: matchedEmp.uuid
    };
    localStorage.setItem(STORAGE_KEYS.SESSION, JSON.stringify(session));
    enterDashboard(session);
    return;
  }

  showToast('Invalid username/Employee ID or password! Ask Admin to grant access.', 'error');
}

function resetMasterSetupPrompt() {
  if (confirm('Reset Master Admin login setup? Staff attendance records will remain intact.')) {
    localStorage.removeItem(STORAGE_KEYS.ADMIN);
    localStorage.removeItem(STORAGE_KEYS.SESSION);
    checkAuthRouting();
  }
}

function handleLogout() {
  localStorage.removeItem(STORAGE_KEYS.SESSION);
  appState.currentSession = null;
  document.getElementById('dashboard-screen').classList.add('hidden');
  checkAuthRouting();
}

function enterDashboard(session) {
  appState.currentSession = session;
  document.getElementById('auth-screen').classList.add('hidden');
  document.getElementById('dashboard-screen').classList.remove('hidden');
  document.getElementById('header-user-name').textContent = session.name;
  document.getElementById('header-user-role').textContent = `${session.role}${session.section && session.section !== 'ALL' ? ' • ' + session.section : ''}`;

  const permBadge = document.getElementById('header-user-access-badge');
  if (session.permission === 'EMPLOYEE_SELF' || session.role === 'Employee') {
    permBadge.textContent = 'Employee Self-View & Live Location Share';
    permBadge.className = 'text-emerald-300 font-bold';
  } else if (session.permission === 'VIEW_ONLY') {
    permBadge.textContent = 'Only View Access';
    permBadge.className = 'text-sky-300 font-bold';
  } else if (session.permission === 'LIMITED') {
    permBadge.textContent = 'Limited Access (Attendance)';
    permBadge.className = 'text-amber-300 font-bold';
  } else {
    permBadge.textContent = 'Full Access';
    permBadge.className = 'text-emerald-300 font-bold';
  }

  applySessionPermissions(session);

  document.getElementById('global-duty-start-time').value = appState.settings.dutyStartTime || '13:00';
  const tzSel = document.getElementById('global-timezone-select');
  if (tzSel) tzSel.value = appState.settings.timezone || 'Asia/Karachi';
  updateDutyTimeDisplay();
  updateVoiceButtonUI();
  setViewportMode(appState.settings.viewportMode || 'desktop');
  refreshAllViews();
}

function applySessionPermissions(session) {
  const isEmployeeSelf = session.permission === 'EMPLOYEE_SELF' || session.role === 'Employee';
  const isViewOnly = session.permission === 'VIEW_ONLY';
  const isLimited = session.permission === 'LIMITED';
  const isAdminOrFull = session.isAdmin || session.permission === 'FULL';

  const roleSwitcherBar = document.getElementById('role-view-switcher-bar');
  const kpiStrip = document.getElementById('kpi-telemetry-strip');
  const mainNavBar = document.getElementById('main-navigation-bar');
  const empSelfPortal = document.getElementById('employee-self-portal');
  const topEnrollBtn = document.getElementById('btn-top-enroll');
  const resetLocksBtn = document.getElementById('btn-reset-daily-locks');
  const userAccessForm = document.getElementById('user-access-form');

  if (isEmployeeSelf) {
    if (roleSwitcherBar) roleSwitcherBar.classList.add('hidden');
    if (kpiStrip) kpiStrip.classList.add('hidden');
    if (mainNavBar) mainNavBar.classList.add('hidden');
    ['attendance', 'profiles', 'whatsapp', 'reports', 'archive', 'access', 'lifecycle', 'taskmanager', 'leaveovertime', 'stafffeed'].forEach(t => {
      document.getElementById('tab-view-' + t)?.classList.add('hidden');
    });
    if (empSelfPortal) {
      empSelfPortal.classList.remove('hidden');
      renderEmployeeSelfPortal();
    }
    return;
  } else {
    if (roleSwitcherBar) roleSwitcherBar.classList.remove('hidden');
    if (kpiStrip) kpiStrip.classList.remove('hidden');
    if (mainNavBar) mainNavBar.classList.remove('hidden');
    if (empSelfPortal) empSelfPortal.classList.add('hidden');
  }

  if (isViewOnly || isLimited) {
    if (topEnrollBtn) topEnrollBtn.classList.add('hidden');
  } else {
    if (topEnrollBtn) topEnrollBtn.classList.remove('hidden');
  }

  if (isAdminOrFull) {
    if (resetLocksBtn) resetLocksBtn.classList.remove('hidden');
    if (userAccessForm) userAccessForm.classList.remove('hidden');
  } else {
    if (resetLocksBtn) resetLocksBtn.classList.add('hidden');
    if (userAccessForm) userAccessForm.classList.add('hidden');
  }

  const attFilter = document.getElementById('attendance-section-filter');
  if (attFilter && session.section && session.section !== 'ALL') {
    attFilter.value = session.section;
  }

  // Enforce Branch Lock for Portal Users assigned to a specific branch
  if (typeof renderBranchControls === 'function') {
    renderBranchControls();
  }
}

// =========================================================================
// EMPLOYEE LOGIN SELF-VIEW PORTAL + LIVE TRACKING WHATSAPP & CALL SHARE
// =========================================================================
function renderEmployeeSelfPortal() {
  const container = document.getElementById('employee-self-portal');
  if (!container) return;
  ensureExtendedEmployeeData();

  const session = appState.currentSession;
  let emp = appState.employees.find(e => e.uuid === session?.employeeUuid)
    || appState.employees.find(e => e.empId.toLowerCase() === (session?.username || '').toLowerCase())
    || appState.employees[0];

  if (!emp) {
    container.innerHTML = `<div class="glass-card rounded-3xl p-8 text-center text-sm text-slate-300">Employee profile not found. Please contact Admin.</div>`;
    return;
  }

  const idsEnabled = appState.settings.employeeIdsEnabled !== false;
  const overallScore = computeEmployeeOverallScore(emp);
  const tier = getPerformanceTierInfo(overallScore);
  const empDutyTime = getEmployeeDutyStartTime(emp);
  const workedFormatted = formatMinutesAsHoursString(emp.totalWorkedMinutes || 0);
  const outLogsHtml = emp.outLogs.length
    ? emp.outLogs.map(o => `<div class="flex justify-between text-xs bg-slate-950/70 px-3 py-2 rounded-xl"><span>${o.reason} (${o.startTime} - ${o.endTime})</span><span class="text-orange-300 font-bold">${formatMinutesAsHoursString(o.durationMins)}</span></div>`).join('')
    : `<p class="text-xs text-slate-400">No break logs recorded today.</p>`;

  container.innerHTML = `
    <div class="glass-card rounded-3xl p-6 border border-emerald-500/30 space-y-6">
      <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 pb-5">
        <div class="flex items-center gap-4">
          <img src="${emp.photo}" onclick="openEditableAttendanceCalendarModal('${emp.uuid}')" title="Open Attendance Calendar" class="w-20 h-20 rounded-2xl object-cover border-2 border-amber-400 shadow-lg cursor-pointer" />
          <div>
            <div class="flex flex-wrap items-center gap-2">
              ${idsEnabled ? `<span class="px-2.5 py-0.5 rounded-md bg-amber-500/20 text-amber-300 text-xs font-extrabold">${emp.empId}</span>` : ''}
              ${getStatusBadgeHTML(emp)}
            </div>
            <h2 onclick="openEditableAttendanceCalendarModal('${emp.uuid}')" title="Open Attendance Calendar" class="font-display text-xl sm:text-2xl font-extrabold text-white hover:text-amber-300 mt-1 cursor-pointer">${emp.name} <i class="fa-regular fa-calendar-days text-sm text-amber-400"></i></h2>
            <p class="text-xs text-slate-400">${emp.section} • ${emp.role || 'Staff Member'} • Fixed Duty: ${format24To12(empDutyTime)} PKT</p>
          </div>
        </div>

        <!-- Clickable Live Tracking Icon with WhatsApp & Call Share -->
        <div class="flex flex-wrap items-center gap-2.5">
          <button type="button" onclick="toggleEmployeeStaffFeedView()"
            class="px-4 py-3 rounded-2xl bg-sky-600 hover:bg-sky-500 text-white text-xs font-extrabold shadow-lg shadow-sky-600/25 flex items-center gap-2 cursor-pointer transition">
            <i class="fa-solid fa-compass text-base"></i>
            <span>Explore Staff Feed (All Branches)</span>
          </button>
          ${idsEnabled ? `
            <button type="button" onclick="openShareLiveLocationModal('${emp.uuid}')"
              class="px-4 py-3 rounded-2xl wa-gradient text-white text-xs font-extrabold shadow-lg shadow-emerald-600/30 flex items-center gap-2 cursor-pointer transition">
              <i class="fa-solid fa-location-crosshairs text-base animate-pulse"></i>
              <span>Live Tracking Share (WhatsApp & Call)</span>
            </button>
          ` : `
            <span class="px-3.5 py-2.5 rounded-xl bg-slate-900 border border-white/10 text-xs text-slate-400">
              <i class="fa-solid fa-eye-slash mr-1"></i> Live Location Share Disabled by Admin
            </span>
          `}
        </div>
      </div>

      <!-- Employee Details Summary Grid (Read-Only Details + Live Circle Timer) -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="p-4 rounded-2xl bg-slate-950/80 border border-white/10 flex items-center gap-4">
          <div id="emp-self-circle-${emp.uuid}" class="time-circle-ring shrink-0" style="background: conic-gradient(#10b981 0deg, #1e293b 0deg);">
            <div class="time-circle-inner">
              <span id="emp-self-circle-top-${emp.uuid}" class="text-[8px] font-bold text-slate-400 uppercase">${emp.status === 'DUTY_OFF' ? 'WORK HR' : 'CLOCK'}</span>
              <span id="emp-self-circle-text-${emp.uuid}" class="text-[9px] font-extrabold text-white leading-tight mt-0.5">00h 00m</span>
            </div>
          </div>
          <div>
            <p class="text-[11px] font-bold text-amber-300 uppercase">12:00 AM Shift Window</p>
            <div id="emp-self-countdown-${emp.uuid}" class="text-xs font-bold text-white mt-1"></div>
            <p class="text-[11px] text-slate-400 mt-0.5">Duty IN: <strong class="text-emerald-300">${emp.dutyInTime ? emp.dutyInTime + ' PKT' : 'Unmark'}</strong></p>
          </div>
        </div>

        <div class="p-4 rounded-2xl bg-slate-950/80 border border-white/10 space-y-1.5 text-xs">
          <p class="text-[11px] font-bold text-sky-300 uppercase">Personal & Shift Details</p>
          <p class="text-slate-300">WhatsApp: <strong class="text-white">${emp.whatsapp || 'Not Added'}</strong></p>
          <p class="text-slate-300">CNIC: <strong class="text-white">${emp.cnic || 'Not Added'}</strong></p>
          <p class="text-slate-300">Worked Time: <strong class="text-emerald-300">${workedFormatted}</strong></p>
          <p class="text-slate-300">Sequential Absents: <strong class="text-rose-300">${emp.sequentialAbsentDays || 0} days</strong></p>
        </div>

        <div class="p-4 rounded-2xl bg-slate-950/80 border border-white/10 space-y-2 text-xs">
          <div class="flex items-center justify-between">
            <span class="text-[11px] font-bold text-purple-300 uppercase">Performance Rating</span>
            <span class="font-display text-base font-extrabold text-white">${overallScore}%</span>
          </div>
          <div class="w-full h-2.5 rounded-full bg-slate-800 overflow-hidden">
            <div class="h-full rounded-full ${tier.barClass}" style="width:${overallScore}%"></div>
          </div>
          <p class="text-[11px] text-slate-400">Daily: <strong class="text-emerald-300">${emp.metrics.daily}%</strong> • Weekly: <strong class="text-amber-300">${emp.metrics.weekly}%</strong> • Monthly: <strong class="text-sky-300">${emp.metrics.monthly}%</strong></p>
        </div>
      </div>

      <!-- Employee Assigned Task Panel (Auto-shows Pending Task, Working, Completed -> Submit -> Waiting for Approval -> Done until next task) -->
      <div id="emp-self-assigned-tasks-section" class="p-4 rounded-2xl bg-slate-950/85 border border-amber-500/35 space-y-3">
        ${typeof buildEmployeeSelfTasksHTML === 'function' ? buildEmployeeSelfTasksHTML(emp.uuid) : ''}
      </div>

      <!-- Employee Self Leave Request & Approval Status (Synced Live to Admin Leave & Overtime Hub) -->
      <div id="emp-self-leave-section" class="p-4 sm:p-5 rounded-2xl bg-slate-950/85 border border-purple-500/35 space-y-4">
        ${typeof buildEmployeeSelfLeaveHTML === 'function' ? buildEmployeeSelfLeaveHTML(emp) : ''}
      </div>

      <!-- Today's Out / Break History -->
      <div class="p-4 rounded-2xl bg-slate-950/70 border border-white/10 space-y-2">
        <h4 class="text-xs font-extrabold text-orange-300 uppercase">Today's Break / Out Logs</h4>
        ${outLogsHtml}
      </div>
    </div>
  `;
  updateLiveLateAndDutyCountdowns();
}

// =========================================================================
// LIVE TRACKING ICON SHARE MODAL (DIRECT WHATSAPP & CALL + GPS LOCATION)
// =========================================================================
function openShareLiveLocationModal(uuid) {
  if (appState.settings.employeeIdsEnabled === false) {
    showToast('Employee IDs & Live Location sharing is currently turned OFF by Admin.', 'warning');
    return;
  }
  const emp = appState.employees.find(e => e.uuid === uuid);
  if (!emp) return;

  document.getElementById('sll-emp-uuid').value = emp.uuid;
  document.getElementById('sll-subtitle').textContent = `Employee: ${emp.name} (${emp.empId}) • Direct Admin / Relevant WhatsApp & Call`;

  const recSelect = document.getElementById('sll-recipient-select');
  const recipients = appState.adminNumbers.length
    ? appState.adminNumbers
    : [{ id: 'adm-default', name: OWNER_NAME, phone: OWNER_WA_DISPLAY }];

  recSelect.innerHTML = recipients.map((r, idx) => `<option value="${idx}">${r.name} (${r.phone})</option>`).join('');

  const statusEl = document.getElementById('sll-gps-status');
  const coordsEl = document.getElementById('sll-coords-preview');
  statusEl.textContent = 'Capturing Live GPS Location...';
  coordsEl.textContent = 'Requesting device coordinates...';

  document.getElementById('share-live-loc-modal').classList.remove('hidden');
  document.getElementById('share-live-loc-modal').classList.add('flex');

  if ('geolocation' in navigator) {
    navigator.geolocation.getCurrentPosition(
      pos => {
        const lat = pos.coords.latitude.toFixed(6);
        const lng = pos.coords.longitude.toFixed(6);
        emp.liveLocationUrl = `https://maps.google.com/?q=${lat},${lng}`;
        statusEl.textContent = 'Live GPS Location Captured';
        coordsEl.textContent = `${lat}, ${lng} • ${emp.liveLocationUrl}`;
        updateShareLiveLocLinks();
      },
      () => {
        emp.liveLocationUrl = 'https://maps.google.com/?q=30.1604,72.6716';
        statusEl.textContent = 'Using Mall1 Tandoori HQ Checkpoint';
        coordsEl.textContent = emp.liveLocationUrl;
        updateShareLiveLocLinks();
      },
      { enableHighAccuracy: true, timeout: 6000 }
    );
  } else {
    emp.liveLocationUrl = 'https://maps.google.com/?q=30.1604,72.6716';
    statusEl.textContent = 'Location Link Ready';
    coordsEl.textContent = emp.liveLocationUrl;
    updateShareLiveLocLinks();
  }
}

function updateShareLiveLocLinks() {
  const uuid = document.getElementById('sll-emp-uuid').value;
  const emp = appState.employees.find(e => e.uuid === uuid);
  if (!emp) return;

  const recipients = appState.adminNumbers.length
    ? appState.adminNumbers
    : [{ id: 'adm-default', name: OWNER_NAME, phone: OWNER_WA_DISPLAY }];
  const idx = parseInt(document.getElementById('sll-recipient-select').value || '0', 10);
  const chosen = recipients[idx] || recipients[0];

  const cleanTel = (chosen.phone || OWNER_WA_DISPLAY).replace(/\s+/g, '');
  document.getElementById('sll-call-btn').href = `tel:${cleanTel}`;

  const pkt = getPKTDateParts();
  const locLink = emp.liveLocationUrl || 'https://maps.google.com/?q=30.1604,72.6716';
  const msg = `📍 *MALL1 TANDOORI - LIVE LOCATION SHARE*

👤 *Employee:* ${emp.name} (${emp.empId})
🏢 *Section:* ${emp.section} (${emp.role || 'Staff'})
📌 *Status:* ${emp.status === 'DUTY_OFF' ? 'Duty Completed' : emp.status}
🕒 *Time:* ${pkt.time12Str} PKT
🗺️ *Live Location:* ${locLink}`;

  document.getElementById('sll-wa-btn').href = `https://wa.me/${formatNumberForWaMe(chosen.phone)}?text=${encodeURIComponent(msg)}`;
}

function closeShareLiveLocModal() {
  document.getElementById('share-live-loc-modal').classList.add('hidden');
  document.getElementById('share-live-loc-modal').classList.remove('flex');
}

function toggleEmployeeIdsFeature(enabled) {
  appState.settings.employeeIdsEnabled = !!enabled;
  const lbl = document.getElementById('toggle-employee-ids-label');
  if (lbl) {
    lbl.textContent = enabled ? 'ON (Active)' : 'OFF (Disabled)';
    lbl.className = enabled ? 'text-xs font-extrabold text-emerald-300' : 'text-xs font-extrabold text-rose-300';
  }
  saveAllData();
  refreshAllViews();
  showToast(`Employee IDs & Live Location Share turned ${enabled ? 'ON' : 'OFF'}.`, 'info');
}

// =========================================================================
// ANDROID / DESKTOP VIEWPORT & VOICE ANNOUNCEMENTS
// =========================================================================
function setViewportMode(mode) {
  appState.settings.viewportMode = mode;
  saveAllData();
  const container = document.getElementById('app-viewport-container');
  const btnDesk = document.getElementById('btn-mode-desktop');
  const btnAnd = document.getElementById('btn-mode-android');

  if (mode === 'android') {
    container.classList.add('mobile-view-frame', 'glass-card');
    btnAnd.className = 'px-2.5 py-1.5 rounded-lg text-xs font-bold bg-emerald-500/20 text-emerald-300 transition cursor-pointer flex items-center gap-1.5';
    btnDesk.className = 'px-2.5 py-1.5 rounded-lg text-xs font-bold text-slate-400 hover:text-white transition cursor-pointer flex items-center gap-1.5';
    showToast('Switched to Android Mobile App Viewport', 'info');
  } else {
    container.classList.remove('mobile-view-frame', 'glass-card');
    btnDesk.className = 'px-2.5 py-1.5 rounded-lg text-xs font-bold bg-amber-500/20 text-amber-300 transition cursor-pointer flex items-center gap-1.5';
    btnAnd.className = 'px-2.5 py-1.5 rounded-lg text-xs font-bold text-slate-400 hover:text-white transition cursor-pointer flex items-center gap-1.5';
  }
}

function toggleVoiceAnnouncements() {
  appState.settings.voiceEnabled = !appState.settings.voiceEnabled;
  saveAllData();
  updateVoiceButtonUI();
  if (appState.settings.voiceEnabled) {
    speakAnnouncement('Voice announcements enabled.');
  }
}

function updateVoiceButtonUI() {
  const btn = document.getElementById('btn-sound-toggle');
  const icon = document.getElementById('sound-icon');
  const label = document.getElementById('sound-label');
  if (appState.settings.voiceEnabled) {
    btn.className = 'px-3 py-2 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-xs font-bold flex items-center gap-1.5 cursor-pointer transition';
    icon.className = 'fa-solid fa-volume-high';
    label.textContent = 'Voice ON';
  } else {
    btn.className = 'px-3 py-2 rounded-xl bg-slate-800 border border-white/10 text-slate-400 text-xs font-bold flex items-center gap-1.5 cursor-pointer transition';
    icon.className = 'fa-solid fa-volume-xmark';
    label.textContent = 'Voice OFF';
  }
}

function speakAnnouncement(text) {
  if (!appState.settings.voiceEnabled) return;
  if ('speechSynthesis' in window) {
    window.speechSynthesis.cancel();
    const utterance = new SpeechSynthesisUtterance(text);
    utterance.rate = 1.0;
    utterance.pitch = 1.05;
    window.speechSynthesis.speak(utterance);
  }
}

// =========================================================================
// LIVE PKT 12-HOUR CLOCK, CIRCULAR TIME RINGS & COUNTDOWNS (00h 00m 00s)
// =========================================================================
function startLiveClocks() {
  const tick = () => {
    checkAndPerformMidnightRollover(false);

    const pkt = getPKTDateParts();
    const clockEl = document.getElementById('live-clock');
    const dateEl = document.getElementById('live-date');
    const resetEl = document.getElementById('midnight-reset-countdown');

    if (clockEl) clockEl.textContent = pkt.time12Str;
    if (dateEl) {
      const cityLabel = appState.settings.timezone === 'Asia/Islamabad' ? 'Islamabad PKT' : 'Karachi PKT';
      dateEl.textContent = `${pkt.weekday}, ${String(pkt.day).padStart(2,'0')}-${String(pkt.month).padStart(2,'0')}-${pkt.year} • ${cityLabel}`;
    }

    if (resetEl) {
      resetEl.textContent = '';
      resetEl.style.display = 'none';
    }

    updateLiveOutTimers();
    updateLiveLateAndDutyCountdowns();
  };

  tick();
  setInterval(tick, 1000);
}

function saveTimezoneSetting() {
  const sel = document.getElementById('global-timezone-select');
  appState.settings.timezone = sel.value;
  saveAllData();
  const label = sel.value === 'Asia/Islamabad' ? 'Pakistan / Islamabad (PKT 12-Hour)' : 'Pakistan / Karachi (PKT 12-Hour)';
  showToast(`Time Zone set to ${label}`, 'info');
}

function saveDutyStartTime() {
  if (appState.currentSession?.permission === 'VIEW_ONLY') {
    showToast('Only View Access: Cannot modify Duty Start Time.', 'error');
    return;
  }
  const newTime = document.getElementById('global-duty-start-time').value;
  appState.settings.dutyStartTime = newTime;
  appState.employees.forEach(emp => {
    if (!emp.customDutyStart) {
      emp.fixedDutyStart = newTime;
    }
  });
  saveAllData();
  updateDutyTimeDisplay();
  refreshAllViews();
  showToast('Duty start time updated to ' + format24To12(newTime) + ' PKT', 'info');
}

function updateDutyTimeDisplay() {
  const formatted = format24To12(appState.settings.dutyStartTime);
  const el = document.getElementById('wa-panel-duty-time');
  if (el) el.textContent = formatted + ' PKT';
  const badge = document.getElementById('duty-start-12h-badge');
  if (badge) badge.textContent = `(${formatted})`;
}

function getEmployeeDutyStartTime(emp) {
  return emp.fixedDutyStart || appState.settings.dutyStartTime || '13:00';
}

function calculateDelayMinutesForEmployee(emp) {
  const dutyStr = getEmployeeDutyStartTime(emp);
  const scheduledMs = parseTimeStrToMsOfDay(dutyStr);
  const nowMs = getPKTNowMsOfDay();
  const diffMs = nowMs - scheduledMs;
  return diffMs > 60000 ? Math.floor(diffMs / 60000) : 0;
}

// Live Countdown & Circular Ring Updates inside Individual Cards & Top Banners
function updateLiveLateAndDutyCountdowns() {
  const nowMsOfDay = getPKTNowMsOfDay();
  const msUntilMidnight = (24 * 3600 * 1000) - nowMsOfDay;
  const lateOrPendingBannerList = [];

  appState.employees.forEach(emp => {
    const dutyStr = getEmployeeDutyStartTime(emp);
    const scheduledMs = parseTimeStrToMsOfDay(dutyStr);
    const cardTimerEl = document.getElementById(`emp-duty-countdown-${emp.uuid}`);
    const selfTimerEl = document.getElementById(`emp-self-countdown-${emp.uuid}`);
    const circleEl = document.getElementById(`emp-circle-ring-${emp.uuid}`);
    const circleTextEl = document.getElementById(`emp-circle-text-${emp.uuid}`);
    const selfCircleEl = document.getElementById(`emp-self-circle-${emp.uuid}`);
    const selfCircleTextEl = document.getElementById(`emp-self-circle-text-${emp.uuid}`);

    let ringColor = '#38bdf8';
    let ringDeg = 180;
    let ringShortLabel = '00h 00m';
    let statusHtml = '';

    if (emp.status === 'UNMARKED') {
      // Remains Unmark throughout the 12:00 AM to next 12:00 AM window (NO auto-absent)
      const windowPct = Math.max(5, Math.min(100, Math.round((msUntilMidnight / (24 * 3600 * 1000)) * 100)));
      ringDeg = Math.round((windowPct / 100) * 360);
      if (nowMsOfDay < scheduledMs) {
        const remainingMs = scheduledMs - nowMsOfDay;
        ringColor = '#38bdf8';
        ringShortLabel = formatHoursMinutesSeconds(remainingMs).slice(0, 7);
        statusHtml = `<span class="text-sky-300 font-bold"><i class="fa-solid fa-hourglass-half mr-1"></i>Starts in: ${formatHoursMinutesSeconds(remainingMs)} (${format24To12(dutyStr)})</span>`;
      } else {
        const lateElapsedMs = nowMsOfDay - scheduledMs;
        ringColor = '#f59e0b';
        ringShortLabel = '+' + formatHoursMinutesSeconds(lateElapsedMs).slice(0, 7);
        statusHtml = `<span class="text-amber-300 font-extrabold"><i class="fa-solid fa-clock mr-1"></i>UNMARK • Late by: +${formatHoursMinutesSeconds(lateElapsedMs)} (Can Mark Present Late)</span>`;
        lateOrPendingBannerList.push({
          emp,
          mode: 'UNMARKED_LATE',
          elapsedMs: lateElapsedMs,
          dutyStr
        });
      }
    } else if (emp.status === 'IN' && emp.isLate) {
      const lateMs = Math.max(0, (emp.lateMinutes || 1) * 60000);
      const workedMs = emp.dutyInTimestamp ? (Date.now() - emp.dutyInTimestamp) : ((emp.totalWorkedMinutes || 60) * 60000);
      ringColor = '#f59e0b';
      ringDeg = Math.min(360, Math.round((workedMs / (12 * 3600 * 1000)) * 360));
      ringShortLabel = formatHoursMinutesSeconds(workedMs).slice(0, 7);
      statusHtml = `<span class="text-amber-300 font-extrabold"><i class="fa-solid fa-user-check mr-1"></i>PRESENT (LATE +${formatHoursMinutesSeconds(lateMs)} after ${format24To12(dutyStr)})</span>`;
      lateOrPendingBannerList.push({
        emp,
        mode: 'MARKED_LATE_PRESENT',
        elapsedMs: lateMs,
        dutyStr
      });
    } else if (emp.status === 'IN') {
      const workedMs = emp.dutyInTimestamp ? (Date.now() - emp.dutyInTimestamp) : ((emp.totalWorkedMinutes || 60) * 60000);
      ringColor = '#10b981';
      ringDeg = Math.min(360, Math.max(45, Math.round((workedMs / (12 * 3600 * 1000)) * 360)));
      ringShortLabel = formatHoursMinutesSeconds(workedMs).slice(0, 7);
      statusHtml = `<span class="text-emerald-400 font-bold"><i class="fa-solid fa-circle-check mr-1"></i>On Duty: ${formatHoursMinutesSeconds(workedMs)} (${format24To12(dutyStr)} PKT)</span>`;
    } else if (emp.status === 'OUT' && emp.activeOut) {
      const elapsedMs = Date.now() - emp.activeOut.startTimestamp;
      const allowedMs = (emp.activeOut.allowedMinutes || emp.breakLimitMins || 30) * 60000;
      const remainingMs = Math.max(0, allowedMs - elapsedMs);
      ringColor = '#f97316';
      ringDeg = Math.min(360, Math.round((remainingMs / Math.max(1, allowedMs)) * 360));
      ringShortLabel = formatHoursMinutesSeconds(remainingMs).slice(0, 7);
      statusHtml = `<span class="text-orange-300 font-bold"><i class="fa-solid fa-person-walking-arrow-right mr-1"></i>On Break (${emp.activeOut.reason})</span>`;
    } else if (emp.status === 'DUTY_OFF') {
      ringColor = '#14b8a6';
      ringDeg = 360;
      const totalWorkedMins = Math.max(0, Math.round(emp.totalWorkedMinutes || 0));
      const wHrs = Math.floor(totalWorkedMins / 60);
      const wMins = totalWorkedMins % 60;
      ringShortLabel = `${String(wHrs).padStart(2, '0')}h ${String(wMins).padStart(2, '0')}m`;
      statusHtml = `<span class="text-teal-300 font-extrabold"><i class="fa-solid fa-award mr-1"></i>Duty Completed • Work HR: ${formatMinutesAsHoursString(totalWorkedMins)} (${emp.dutyOffTime || 'Verified'})</span>`;
    } else if (emp.status === 'ABSENT') {
      ringColor = '#ef4444';
      ringDeg = 360;
      ringShortLabel = 'ABSENT';
      statusHtml = `<span class="text-rose-400 font-extrabold"><i class="fa-solid fa-user-xmark mr-1"></i>${emp.absentReason || 'Marked Absent'}</span>`;
    } else if (emp.status === 'LEAVE') {
      ringColor = '#a855f7';
      ringDeg = 360;
      ringShortLabel = 'LEAVE';
      statusHtml = `<span class="text-purple-300 font-bold"><i class="fa-solid fa-calendar-check mr-1"></i>${emp.leaveType || 'Scheduled Leave / Off Day'}</span>`;
    }

    if (cardTimerEl) cardTimerEl.innerHTML = statusHtml;
    if (selfTimerEl) selfTimerEl.innerHTML = statusHtml;

    const circleTopEl = document.getElementById(`emp-circle-top-${emp.uuid}`);
    const selfCircleTopEl = document.getElementById(`emp-self-circle-top-${emp.uuid}`);
    const topLabelTxt = emp.status === 'DUTY_OFF' ? 'WORK HR' : 'CLOCK';
    if (circleTopEl) circleTopEl.textContent = topLabelTxt;
    if (selfCircleTopEl) selfCircleTopEl.textContent = topLabelTxt;
    if (circleEl) circleEl.style.background = `conic-gradient(${ringColor} ${ringDeg}deg, #1e293b ${ringDeg}deg)`;
    if (circleTextEl) circleTextEl.textContent = ringShortLabel;
    if (selfCircleEl) selfCircleEl.style.background = `conic-gradient(${ringColor} ${ringDeg}deg, #1e293b ${ringDeg}deg)`;
    if (selfCircleTextEl) selfCircleTextEl.textContent = ringShortLabel;
  });

  // Render Top Late & Unmark Attendance Monitor Banner
  const lateBox = document.getElementById('live-late-countdown-box');
  const lateCards = document.getElementById('live-late-cards');
  if (!lateBox || !lateCards) return;

  if (lateOrPendingBannerList.length === 0) {
    lateBox.classList.add('hidden');
    return;
  }

  lateBox.classList.remove('hidden');
  lateCards.innerHTML = lateOrPendingBannerList.map(item => {
    const { emp, mode, elapsedMs, dutyStr } = item;
    const isUnmarkedLate = mode === 'UNMARKED_LATE';
    return `
      <div class="p-3 rounded-xl bg-slate-950/90 border border-amber-500/40 flex items-center justify-between gap-3">
        <div class="flex items-center gap-2.5">
          <img src="${emp.photo}" class="w-10 h-10 rounded-xl object-cover border border-amber-400" />
          <div>
            <p class="text-xs font-bold text-white">${emp.name} <span class="text-[10px] text-amber-300">(${emp.empId})</span></p>
            <p class="text-[10px] ${isUnmarkedLate ? 'text-sky-300' : 'text-amber-300'} font-bold">
              ${isUnmarkedLate ? 'Unmark (12:00 AM Window Active)' : 'Marked Present (Late Arrival)'}
            </p>
            <p class="text-[10px] text-slate-400">Fixed Start: ${format24To12(dutyStr)} PKT</p>
          </div>
        </div>
        <div class="text-right">
          <div class="font-display text-xs font-extrabold text-amber-400">+${formatHoursMinutesSeconds(elapsedMs)}</div>
          ${isUnmarkedLate ? `
            <button type="button" onclick="markEmployeeIn('${emp.uuid}')"
              class="mt-1 px-2.5 py-0.5 rounded bg-emerald-600 hover:bg-emerald-500 text-white text-[9px] font-extrabold uppercase cursor-pointer">
              Mark Present (Late)
            </button>
          ` : `
            <span class="inline-block mt-1 px-2 py-0.5 rounded bg-amber-500/20 border border-amber-500/40 text-amber-200 text-[9px] font-extrabold uppercase">
              LATE PRESENT
            </span>
          `}
        </div>
      </div>
    `;
  }).join('');
}

function updateLiveOutTimers() {
  const outEmployees = appState.employees.filter(e => e.status === 'OUT' && e.activeOut);
  const box = document.getElementById('live-out-monitor-box');
  const container = document.getElementById('live-out-cards');

  // Update inline card countdown timers in 00h 00m 00s format
  appState.employees.forEach(emp => {
    const inlineOutEl = document.getElementById(`emp-out-countdown-${emp.uuid}`);
    if (!inlineOutEl) return;
    if (emp.status === 'OUT' && emp.activeOut) {
      const elapsedMs = Date.now() - emp.activeOut.startTimestamp;
      const allowedMs = (emp.activeOut.allowedMinutes || emp.breakLimitMins || 30) * 60000;
      const remainingMs = allowedMs - elapsedMs;
      if (remainingMs >= 0) {
        inlineOutEl.innerHTML = `<span class="text-orange-300 font-extrabold"><i class="fa-solid fa-stopwatch mr-1"></i>Break Countdown: ${formatHoursMinutesSeconds(remainingMs)}</span>`;
      } else {
        inlineOutEl.innerHTML = `<span class="text-rose-400 font-extrabold animate-pulse"><i class="fa-solid fa-bell mr-1"></i>Overdue By: +${formatHoursMinutesSeconds(Math.abs(remainingMs))}</span>`;
      }
    } else {
      inlineOutEl.innerHTML = '';
    }
  });

  if (!box || !container) return;

  if (outEmployees.length === 0) {
    box.classList.add('hidden');
    return;
  }
  box.classList.remove('hidden');

  const today = getTodayDateKey();
  const isViewOnly = appState.currentSession?.permission === 'VIEW_ONLY';

  container.innerHTML = outEmployees.map(emp => {
    const elapsedMs = Date.now() - emp.activeOut.startTimestamp;
    const allowedMins = emp.activeOut.allowedMinutes || emp.breakLimitMins || 30;
    const allowedMs = allowedMins * 60000;
    const remainingMs = allowedMs - elapsedMs;
    const isOverdue = remainingMs < 0;

    const locks = (emp.dailyLocks && emp.dailyLocks[today]) || {};
    const backInUsed = !!locks.backInDone || isViewOnly;

    return `
      <div class="p-3 rounded-xl bg-slate-950/90 border ${isOverdue ? 'border-rose-500/60' : 'border-orange-500/35'} flex items-center justify-between gap-3">
        <div class="flex items-center gap-2.5">
          <img src="${emp.photo}" class="w-10 h-10 rounded-xl object-cover border border-orange-400" />
          <div>
            <p class="text-xs font-bold text-white">${emp.name} <span class="text-[10px] text-amber-300">(${emp.empId})</span></p>
            <p class="text-[11px] text-orange-300 font-semibold">${emp.activeOut.reason} (${formatMinutesAsHoursString(allowedMins)} limit)</p>
            <p class="text-[10px] text-slate-400">Out At: ${emp.activeOut.startTimeFormatted} PKT</p>
          </div>
        </div>
        <div class="text-right">
          <div class="font-display text-xs font-extrabold ${isOverdue ? 'text-rose-400 animate-pulse' : 'text-orange-400'}">
            ${isOverdue ? `OVERDUE +${formatHoursMinutesSeconds(Math.abs(remainingMs))}` : `LEFT: ${formatHoursMinutesSeconds(remainingMs)}`}
          </div>
          <div class="text-[9px] text-slate-400">Elapsed: ${formatHoursMinutesSeconds(elapsedMs)}</div>
          <button type="button" ${backInUsed ? 'disabled' : `onclick="markEmployeeIn('${emp.uuid}')"`}
            class="mt-1 px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-[10px] font-bold cursor-pointer ${backInUsed ? 'btn-locked' : ''}">
            ${locks.backInDone ? 'Back IN Marked' : 'Return IN'}
          </button>
        </div>
      </div>
    `;
  }).join('');
}

// =========================================================================
// ATTENDANCE ACTIONS (12:00 AM WINDOW, LATE PRESENT ALLOWED, EDITABLE)
// =========================================================================
function ensureTodayLocks(emp) {
  const today = getTodayDateKey();
  if (!emp.dailyLocks) emp.dailyLocks = {};
  if (!emp.dailyLocks[today]) {
    emp.dailyLocks[today] = {
      dutyInDone: false,
      outDone: false,
      backInDone: false,
      leaveDone: false
    };
  }
  return emp.dailyLocks[today];
}

function canPerformAttendanceAction() {
  const session = appState.currentSession;
  if (!session) return false;
  if (session.permission === 'VIEW_ONLY') {
    showToast('Only View Access: You do not have permission to mark attendance.', 'error');
    return false;
  }
  return true;
}

function resetDailyActionLocks() {
  if (!appState.currentSession?.isAdmin && appState.currentSession?.permission !== 'FULL') {
    showToast('Only Admin / Full Access can unlock daily punches.', 'error');
    return;
  }
  const today = getTodayDateKey();
  appState.employees.forEach(emp => {
    if (emp.dailyLocks && emp.dailyLocks[today]) {
      delete emp.dailyLocks[today];
    }
  });
  saveAllData();
  refreshAllViews();
  showToast('All daily punch locks unlocked for editing.', 'info');
}

function markEmployeeIn(uuid) {
  if (!canPerformAttendanceAction()) return;
  const emp = appState.employees.find(e => e.uuid === uuid);
  if (!emp) return;

  const locks = ensureTodayLocks(emp);
  const pkt = getPKTDateParts();
  const timeStr = pkt.time12Short;
  const markedBy = `${appState.currentSession.name} (${appState.currentSession.role})`;

  if (emp.status === 'OUT' && emp.activeOut) {
    if (locks.backInDone) {
      showToast('Back IN already marked once today. Use Edit Status button to modify.', 'warning');
      return;
    }
    const durationMins = Math.max(1, Math.round((Date.now() - emp.activeOut.startTimestamp) / 60000));
    emp.outLogs.push({
      reason: emp.activeOut.reason,
      startTime: emp.activeOut.startTimeFormatted,
      endTime: timeStr,
      durationMins
    });
    emp.activeOut = null;
    emp.status = 'IN';
    locks.backInDone = true;
    speakAnnouncement(`${emp.name} is back in.`);
    showToast(`${emp.name} returned from break (${timeStr} PKT) — Marked by ${markedBy}`, 'success');
  } else {
    if (locks.dutyInDone || locks.leaveDone) {
      showToast('Attendance already finalized today. Click the Edit icon on card to modify.', 'warning');
      return;
    }
    const delayMins = calculateDelayMinutesForEmployee(emp);
    const empDutyTime = getEmployeeDutyStartTime(emp);

    emp.dutyInTime = timeStr;
    emp.dutyInTimestamp = Date.now();
    emp.isLate = delayMins > 0;
    emp.lateMinutes = delayMins;
    emp.leaveType = '';
    emp.absentReason = '';
    emp.status = 'IN';
    emp.totalWorkedMinutes = Math.max(emp.totalWorkedMinutes, 15);
    locks.dutyInDone = true;

    if (delayMins > 0) {
      // Late arrival marks Present (Late) instead of auto-Absent
      const lateFormatted = formatMinutesAsHoursString(delayMins);
      emp.metrics.daily = Math.max(50, 100 - Math.min(40, Math.round(delayMins / 2)));
      emp.metrics.weekly = Math.max(55, Math.round((emp.metrics.weekly * 6 + emp.metrics.daily) / 7));
      emp.metrics.monthly = Math.max(60, Math.round((emp.metrics.monthly * 29 + emp.metrics.daily) / 30));

      triggerWhatsAppAIAlert({
        type: 'DELAY_ALERT',
        emp,
        title: `LATE PRESENT MARKED (+${lateFormatted})`,
        message: `⏰ *MALL1 TANDOORI - LATE ARRIVAL (PRESENT)*

👤 *Staff:* ${emp.name} (${emp.empId})
🏢 *Section:* ${emp.section}
⏰ *Fixed Duty Start:* ${format24To12(empDutyTime)} PKT
🕒 *Arrived At:* ${timeStr} PKT
⚠️ *Late By:* ${lateFormatted}
✅ *Attendance Status:* PRESENT (Late Arrival)
🛡️ *Marked By:* ${markedBy}

_Sent via Mall1 Tandoori AI_`
      });
      speakAnnouncement(`${emp.name} marked present late.`);
      showToast(`${emp.name} marked PRESENT (Late by ${lateFormatted}) at ${timeStr} PKT`, 'warning');
    } else {
      emp.metrics.daily = 100;
      emp.metrics.weekly = Math.min(100, Math.round((emp.metrics.weekly * 6 + 100) / 7));
      emp.metrics.monthly = Math.min(100, Math.round((emp.metrics.monthly * 29 + 100) / 30));
      speakAnnouncement(`${emp.name} is on duty.`);
      showToast(`${emp.name} marked Present / Duty ON (${timeStr} PKT) by ${markedBy}`, 'success');
    }
  }

  saveAllData();
  refreshAllViews();
}

function openOutModal(uuid) {
  if (!canPerformAttendanceAction()) return;
  const emp = appState.employees.find(e => e.uuid === uuid);
  if (!emp) return;
  const locks = ensureTodayLocks(emp);
  if (locks.outDone || locks.leaveDone) {
    showToast('Out / Break / Off Duty already finalized today. Use Edit Status button to change.', 'warning');
    return;
  }
  document.getElementById('out-emp-uuid').value = uuid;
  document.getElementById('out-modal-subtitle').textContent = `Logging floor departure & countdown timer for ${emp.name} (${emp.empId})`;
  const customInput = document.getElementById('out-custom-reason-input');
  if (customInput) customInput.value = '';

  const defaultMins = [15, 30, 45, 60, 80, 90].includes(Number(emp.breakLimitMins))
    ? Number(emp.breakLimitMins)
    : 30;
  selectOutReason('Meal / Tea Break');
  selectOutDuration(defaultMins);

  document.getElementById('out-reason-modal').classList.remove('hidden');
  document.getElementById('out-reason-modal').classList.add('flex');
}

function closeOutModal() {
  document.getElementById('out-reason-modal').classList.add('hidden');
  document.getElementById('out-reason-modal').classList.remove('flex');
}

function selectOutReason(val) {
  const hiddenInput = document.getElementById('out-reason-select');
  if (hiddenInput) hiddenInput.value = val;

  const isOffDuty = val.toLowerCase().includes('off duty');
  const countdownWrap = document.getElementById('out-countdown-wrap');
  const offDutyInfo = document.getElementById('out-offduty-info');
  const submitBtn = document.getElementById('out-confirm-submit-btn');

  if (countdownWrap) countdownWrap.classList.toggle('hidden', isOffDuty);
  if (offDutyInfo) offDutyInfo.classList.toggle('hidden', !isOffDuty);
  if (submitBtn) {
    submitBtn.innerHTML = isOffDuty
      ? '<i class="fa-solid fa-flag-checkered mr-1"></i> Confirm Off Duty'
      : 'Confirm OUT & Announce';
    submitBtn.className = isOffDuty
      ? 'px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold cursor-pointer'
      : 'px-5 py-2 rounded-xl bg-orange-600 hover:bg-orange-500 text-white text-xs font-bold cursor-pointer';
  }

  document.querySelectorAll('.out-reason-card').forEach(card => {
    const active = card.dataset.reason === val;
    const isOffCard = (card.dataset.reason || '').toLowerCase().includes('off duty');
    card.classList.remove(
      'bg-orange-600', 'bg-emerald-600', 'border-orange-500', 'border-emerald-500',
      'shadow-lg', 'bg-slate-950/80', 'bg-emerald-500/10', 'border-white/15', 'border-emerald-500/30'
    );
    if (active) {
      card.classList.add(isOffCard ? 'bg-emerald-600' : 'bg-orange-600', isOffCard ? 'border-emerald-500' : 'border-orange-500', 'shadow-lg');
    } else {
      card.classList.add(isOffCard ? 'bg-emerald-500/10' : 'bg-slate-950/80', isOffCard ? 'border-emerald-500/30' : 'border-white/15');
    }
  });

  toggleCustomOutReason(val);
}

function selectOutDuration(mins) {
  const num = Number(mins) || 30;
  const hiddenMins = document.getElementById('out-countdown-mins');
  if (hiddenMins) hiddenMins.value = String(num);

  const badge = document.getElementById('out-duration-badge');
  if (badge) {
    badge.textContent = num >= 60
      ? (num % 60 === 0 ? `${num / 60} Hour${num > 60 ? 's' : ''}` : `${Math.floor(num / 60)}h ${num % 60}m`)
      : `${num} Mins`;
  }

  document.querySelectorAll('.out-duration-chip').forEach(chip => {
    const active = Number(chip.dataset.mins) === num;
    chip.classList.remove('bg-orange-600', 'border-orange-500', 'shadow-md', 'bg-slate-950/80', 'border-white/15');
    if (active) {
      chip.classList.add('bg-orange-600', 'border-orange-500', 'shadow-md');
    } else {
      chip.classList.add('bg-slate-950/80', 'border-white/15');
    }
  });
}

function toggleCustomOutReason(val) {
  const wrap = document.getElementById('out-custom-reason-wrap');
  if (!wrap) return;
  if (val === 'CUSTOM') wrap.classList.remove('hidden');
  else wrap.classList.add('hidden');
}

function selectLeaveTypeOption(val) {
  const hiddenEl = document.getElementById('leave-type-select');
  if (hiddenEl) hiddenEl.value = val;

  document.querySelectorAll('.leave-type-card').forEach(card => {
    const active = card.dataset.leave === val;
    const isAbsentCard = (card.dataset.leave || '').startsWith('Absent');
    card.classList.remove(
      'bg-purple-600', 'bg-rose-600', 'border-purple-500', 'border-rose-500',
      'shadow-lg', 'bg-slate-950/80', 'bg-rose-500/10', 'border-white/15', 'border-rose-500/30'
    );
    if (active) {
      card.classList.add(isAbsentCard ? 'bg-rose-600' : 'bg-purple-600', isAbsentCard ? 'border-rose-500' : 'border-purple-500', 'shadow-lg');
    } else {
      card.classList.add(isAbsentCard ? 'bg-rose-500/10' : 'bg-slate-950/80', isAbsentCard ? 'border-rose-500/30' : 'border-white/15');
    }
  });
}

function openLeaveModal(uuid) {
  if (!canPerformAttendanceAction()) return;
  const emp = appState.employees.find(e => e.uuid === uuid);
  if (!emp) return;
  const locks = ensureTodayLocks(emp);
  if (locks.leaveDone || locks.dutyInDone) {
    showToast('Attendance / Day Off already finalized today. Use Edit Status button to change.', 'warning');
    return;
  }
  document.getElementById('leave-emp-uuid').value = uuid;
  const noteInput = document.getElementById('leave-note-input');
  if (noteInput) noteInput.value = '';
  selectLeaveTypeOption('Day Off (Weekly / Scheduled Off)');
  document.getElementById('leave-modal-subtitle').textContent = `Marking Day Off / Leave / Absent for ${emp.name} (${emp.empId}) — Auto-notifies all Admin numbers`;
  document.getElementById('leave-modal').classList.remove('hidden');
  document.getElementById('leave-modal').classList.add('flex');
}

function closeLeaveModal() {
  document.getElementById('leave-modal').classList.add('hidden');
  document.getElementById('leave-modal').classList.remove('flex');
}

function confirmMarkLeave(e) {
  e.preventDefault();
  if (!canPerformAttendanceAction()) return;
  const uuid = document.getElementById('leave-emp-uuid').value;
  const emp = appState.employees.find(x => x.uuid === uuid);
  if (!emp) return;

  const locks = ensureTodayLocks(emp);
  if (locks.leaveDone) {
    closeLeaveModal();
    return;
  }

  const leaveType = document.getElementById('leave-type-select').value;
  const note = document.getElementById('leave-note-input').value.trim() || 'No extra remarks';
  const timeStr = getPKTDateParts().time12Short;
  const markedBy = `${appState.currentSession.name} (${appState.currentSession.role})`;

  if (leaveType.startsWith('Absent')) {
    emp.status = 'ABSENT';
    emp.absentReason = note || leaveType;
    emp.leaveType = '';
  } else {
    emp.status = 'LEAVE';
    emp.leaveType = leaveType;
    emp.absentReason = '';
    if (typeof syncAttendanceLeaveToHub === 'function') {
      syncAttendanceLeaveToHub(emp, leaveType, note, markedBy);
    }
  }
  emp.activeOut = null;
  emp.metrics.daily = 0;
  locks.leaveDone = true;

  closeLeaveModal();
  saveAllData();
  refreshAllViews();

  triggerWhatsAppAIAlert({
    type: 'LEAVE_ALERT',
    emp,
    title: `Status Marked: ${leaveType}`,
    message: `📋 *MALL1 TANDOORI - ATTENDANCE / LEAVE UPDATE*

👤 *Employee:* ${emp.name} (${emp.empId})
🏢 *Section:* ${emp.section}
📌 *Status / Type:* ${leaveType}
📝 *Remarks:* ${note}
🕒 *Logged At:* ${timeStr} PKT
🛡️ *Marked By:* ${markedBy}

_Automated Alert sent to Admin Numbers_`
  });

  speakAnnouncement(`${emp.name} is marked on ${leaveType}.`);
}

// =========================================================================
// EDITABLE FINALIZED ATTENDANCE STATUS (MARK IN / ABSENT / LEAVE / OFF DAY)
// =========================================================================
function openEditAttendanceModal(uuid) {
  if (!canPerformAttendanceAction()) return;
  const emp = appState.employees.find(e => e.uuid === uuid);
  if (!emp) return;

  document.getElementById('edit-att-uuid').value = emp.uuid;
  document.getElementById('edit-att-subtitle').textContent = `Editing Finalized Record for ${emp.name} (${emp.empId})`;

  const statusSel = document.getElementById('edit-att-status-select');
  if (emp.status === 'IN' && emp.isLate) statusSel.value = 'LATE';
  else if (emp.status === 'LEAVE' && (emp.leaveType || '').includes('Off')) statusSel.value = 'OFF_DAY';
  else statusSel.value = emp.status || 'IN';

  document.getElementById('edit-att-time-input').value = emp.dutyInTime || getPKTDateParts().time12Short;
  document.getElementById('edit-att-late-mins').value = emp.lateMinutes || 15;
  document.getElementById('edit-att-note-input').value = emp.absentReason || emp.leaveType || '';

  toggleEditAttendanceFields(statusSel.value);

  document.getElementById('edit-attendance-modal').classList.remove('hidden');
  document.getElementById('edit-attendance-modal').classList.add('flex');
}

function closeEditAttendanceModal() {
  document.getElementById('edit-attendance-modal').classList.add('hidden');
  document.getElementById('edit-attendance-modal').classList.remove('flex');
}

function toggleEditAttendanceFields(val) {
  document.getElementById('edit-att-time-wrap').classList.toggle('hidden', val !== 'IN' && val !== 'LATE');
  document.getElementById('edit-att-late-wrap').classList.toggle('hidden', val !== 'LATE');
}

function saveEditedAttendanceStatus(e) {
  e.preventDefault();
  if (!canPerformAttendanceAction()) return;
  const uuid = document.getElementById('edit-att-uuid').value;
  const emp = appState.employees.find(x => x.uuid === uuid);
  if (!emp) return;

  const newStatus = document.getElementById('edit-att-status-select').value;
  const timeVal = document.getElementById('edit-att-time-input').value.trim() || getPKTDateParts().time12Short;
  const lateMins = parseInt(document.getElementById('edit-att-late-mins').value || '15', 10);
  const noteVal = document.getElementById('edit-att-note-input').value.trim();
  const locks = ensureTodayLocks(emp);

  emp.activeOut = null;

  if (newStatus === 'UNMARKED') {
    emp.status = 'UNMARKED';
    emp.dutyInTime = '';
    emp.dutyInTimestamp = null;
    emp.dutyOffTime = '';
    emp.isLate = false;
    emp.lateMinutes = 0;
    emp.absentReason = '';
    emp.leaveType = '';
    locks.dutyInDone = false;
    locks.outDone = false;
    locks.backInDone = false;
    locks.leaveDone = false;
  } else if (newStatus === 'IN') {
    emp.status = 'IN';
    emp.dutyInTime = timeVal;
    emp.dutyInTimestamp = emp.dutyInTimestamp || Date.now();
    emp.isLate = false;
    emp.lateMinutes = 0;
    emp.absentReason = '';
    emp.leaveType = '';
    emp.metrics.daily = 100;
    locks.dutyInDone = true;
    locks.leaveDone = false;
  } else if (newStatus === 'LATE') {
    emp.status = 'IN';
    emp.dutyInTime = timeVal;
    emp.dutyInTimestamp = emp.dutyInTimestamp || Date.now();
    emp.isLate = true;
    emp.lateMinutes = Math.max(1, lateMins);
    emp.absentReason = '';
    emp.leaveType = '';
    emp.metrics.daily = Math.max(50, 100 - Math.min(40, Math.round(lateMins / 2)));
    locks.dutyInDone = true;
    locks.leaveDone = false;
  } else if (newStatus === 'ABSENT') {
    emp.status = 'ABSENT';
    emp.dutyInTime = '';
    emp.dutyInTimestamp = null;
    emp.isLate = false;
    emp.lateMinutes = 0;
    emp.absentReason = noteVal || 'Marked Absent (Admin Verified)';
    emp.leaveType = '';
    emp.metrics.daily = 0;
    locks.dutyInDone = true;
    locks.leaveDone = true;
  } else if (newStatus === 'LEAVE') {
    emp.status = 'LEAVE';
    emp.dutyInTime = '';
    emp.dutyInTimestamp = null;
    emp.isLate = false;
    emp.lateMinutes = 0;
    emp.absentReason = '';
    emp.leaveType = noteVal || 'Approved Leave';
    emp.metrics.daily = 0;
    locks.dutyInDone = true;
    locks.leaveDone = true;
  } else if (newStatus === 'OFF_DAY') {
    emp.status = 'LEAVE';
    emp.dutyInTime = '';
    emp.dutyInTimestamp = null;
    emp.isLate = false;
    emp.lateMinutes = 0;
    emp.absentReason = '';
    emp.leaveType = noteVal || 'Off Day (Scheduled Weekly Off)';
    emp.metrics.daily = 100;
    locks.dutyInDone = true;
    locks.leaveDone = true;
  } else if (newStatus === 'DUTY_OFF') {
    if (emp.dutyInTimestamp) {
      const elapsedShiftMins = Math.max(1, Math.round((Date.now() - emp.dutyInTimestamp) / 60000));
      const breakMins = (emp.outLogs || []).reduce((sum, b) => sum + (Number(b.durationMins) || 0), 0);
      emp.totalWorkedMinutes = Math.max(1, elapsedShiftMins - breakMins);
    } else if (!emp.totalWorkedMinutes || emp.totalWorkedMinutes <= 0) {
      emp.totalWorkedMinutes = 480;
    }
    emp.status = 'DUTY_OFF';
    emp.dutyOffTime = getPKTDateParts().time12Short;
    locks.dutyInDone = true;
    locks.outDone = true;
    locks.backInDone = true;
  }

  saveAllData();
  closeEditAttendanceModal();
  refreshAllViews();
  showToast(`Updated finalized attendance status for ${emp.name}.`, 'success');
}

// =========================================================================
// WHATSAPP AI AUTOMATION DISPATCHER (MULTI-ADMIN SUPPORT)
// =========================================================================
function formatNumberForWaMe(rawPhone) {
  let digits = (rawPhone || '').replace(/\D/g, '');
  if (!digits) return OWNER_WA_NUMBER;
  if (digits.startsWith('0')) digits = '92' + digits.slice(1);
  else if (!digits.startsWith('92')) digits = '92' + digits;
  return digits;
}

function triggerWhatsAppAIAlert({ type, emp, title, message }) {
  const ruleLeave = document.getElementById('wa-rule-leave')?.checked ?? true;
  const ruleDelay = document.getElementById('wa-rule-delay')?.checked ?? true;
  const autoOpen = document.getElementById('wa-rule-autoopen')?.checked ?? false;

  if (type === 'LEAVE_ALERT' && !ruleLeave) return;
  if (type === 'DELAY_ALERT' && !ruleDelay) return;

  const recipients = appState.adminNumbers.length
    ? appState.adminNumbers
    : [{ id: 'adm-default', name: OWNER_NAME, phone: OWNER_WA_DISPLAY }];

  const dispatchLinks = recipients.map(adm => ({
    name: adm.name,
    phone: adm.phone,
    url: `https://wa.me/${formatNumberForWaMe(adm.phone)}?text=${encodeURIComponent(message)}`
  }));

  const primaryUrl = dispatchLinks[0].url;

  const logEntry = {
    id: 'wa-' + Date.now(),
    type,
    empName: emp.name,
    empId: emp.empId,
    title,
    message,
    waUrl: primaryUrl,
    dispatchLinks,
    timestamp: getPKTDateParts().time12Short + ' PKT'
  };

  appState.waLogs.unshift(logEntry);
  saveAllData();
  renderWhatsAppHub();

  showToast(`AI WhatsApp Alert Ready for ${recipients.length} Admin(s): ${emp.name}`, 'whatsapp', primaryUrl);

  if (autoOpen) {
    window.open(primaryUrl, '_blank');
  }
}

function formatPakistanWhatsAppUrl(rawPhone, prefillText) {
  let digits = (rawPhone || '').replace(/\D/g, '');
  if (!digits) return OWNER_WA_LINK;
  if (digits.startsWith('0')) digits = '92' + digits.slice(1);
  else if (!digits.startsWith('92')) digits = '92' + digits;
  return `https://wa.me/${digits}?text=${encodeURIComponent(prefillText)}`;
}

function promptAddWhatsAppToProfile(uuid) {
  if (appState.currentSession?.permission === 'VIEW_ONLY') {
    showToast('Only View Access: Cannot edit profile.', 'error');
    return;
  }
  const emp = appState.employees.find(e => e.uuid === uuid);
  if (!emp) return;
  const num = prompt(`Enter WhatsApp number for ${emp.name} (${emp.empId}) to enable direct contact:`, emp.whatsapp || '03');
  if (num !== null && num.trim() !== '') {
    emp.whatsapp = num.trim();
    saveAllData();
    refreshAllViews();
    showToast(`WhatsApp number saved for ${emp.name}`, 'success');
  }
}

function sendFullShiftReportToIrfan(customPhone = null) {
  const pkt = getPKTDateParts();
  const total = appState.employees.length;
  const present = appState.employees.filter(e => e.status === 'IN').length;
  const out = appState.employees.filter(e => e.status === 'OUT').length;
  const late = appState.employees.filter(e => e.status === 'IN' && e.isLate).length;
  const absent = appState.employees.filter(e => e.status === 'ABSENT').length;
  const leave = appState.employees.filter(e => e.status === 'LEAVE').length;
  const unmarked = appState.employees.filter(e => e.status === 'UNMARKED').length;

  const lateNames = appState.employees.filter(e => e.status === 'IN' && e.isLate).map(e => `${e.name} (+${formatMinutesAsHoursString(e.lateMinutes)})`).join(', ') || 'None';
  const unmarkedNames = appState.employees.filter(e => e.status === 'UNMARKED').map(e => `${e.name} (${e.empId})`).join(', ') || 'None';
  const leaveNames = appState.employees.filter(e => e.status === 'LEAVE').map(e => `${e.name} [${e.leaveType}]`).join(', ') || 'None';

  const msg = `👑 *MALL1 TANDOORI - LIVE SHIFT DIGEST (PKT)*
📅 ${pkt.dateDisplay} • ${pkt.time12Short} PKT

✅ *Present (IN):* ${present}/${total}
⏰ *Late Present:* ${late} (${lateNames})
🟠 *Out / Break:* ${out}
❌ *Absent:* ${absent}
🟣 *On Leave / Day Off:* ${leave} (${leaveNames})
🔵 *Unmark (12:00 AM Window):* ${unmarked} (${unmarkedNames})

🔗 Portal Link: ${OWNER_WA_LINK}`;

  const targetDigits = customPhone ? formatNumberForWaMe(customPhone) : OWNER_WA_NUMBER;
  window.open(`https://wa.me/${targetDigits}?text=${encodeURIComponent(msg)}`, '_blank');
}

function broadcastUnmarkedReminder() {
  sendFullShiftReportToIrfan();
}

function clearWaLogs() {
  appState.waLogs = [];
  saveAllData();
  renderWhatsAppHub();
}

// =========================================================================
// ADMIN ACCESS CONTROL (FIXED EDIT OPTION & DELETE CONTROLS)
// =========================================================================
function handleSavePortalUser(e) {
  e.preventDefault();
  if (!appState.currentSession?.isAdmin && appState.currentSession?.permission !== 'FULL') {
    showToast('Only Admin / Full Access can manage user access.', 'error');
    return;
  }

  const editId = (document.getElementById('portal-user-edit-id').value || '').trim();
  const fullName = document.getElementById('pu-fullname').value.trim();
  const username = document.getElementById('pu-username').value.trim();
  const password = document.getElementById('pu-password').value.trim();
  const designation = document.getElementById('pu-designation').value;
  const branch = document.getElementById('pu-branch')?.value || 'ALL';
  const section = document.getElementById('pu-section').value;
  const permission = document.getElementById('pu-permission').value;
  const canDeleteProfiles = document.getElementById('pu-can-delete')?.checked || permission === 'FULL';

  if (!fullName || !username) return;
  if (!editId && !password) {
    showToast('Please enter a password for the new user.', 'error');
    return;
  }

  if (editId) {
    const idx = appState.portalUsers.findIndex(u => String(u.id) === String(editId));
    if (idx !== -1) {
      appState.portalUsers[idx] = { id: editId, fullName, username, password, designation, branch, section, permission, canDeleteProfiles };
      showToast(`Updated login credentials & access for ${fullName} (${branch})`, 'success');
    } else {
      showToast('User entry not found for update.', 'error');
      return;
    }
  } else {
    appState.portalUsers.unshift({
      id: 'pu-' + Date.now(),
      fullName,
      username,
      password,
      designation,
      branch,
      section,
      permission,
      canDeleteProfiles
    });
    showToast(`Granted ${permission} access to ${fullName} (${branch})`, 'success');
  }

  saveAllData();
  resetPortalUserForm();
  renderAccessControlTab();
}

function editPortalUser(id) {
  const user = appState.portalUsers.find(u => String(u.id) === String(id));
  if (!user) {
    showToast('Unable to locate user record.', 'error');
    return;
  }

  const form = document.getElementById('user-access-form');
  if (form) {
    form.classList.remove('hidden');
    form.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }

  document.getElementById('portal-user-edit-id').value = user.id;
  document.getElementById('pu-fullname').value = user.fullName || '';
  document.getElementById('pu-username').value = user.username || '';
  const pwInput = document.getElementById('pu-password');
  if (pwInput) {
    pwInput.value = user.password || '';
    pwInput.required = false;
    pwInput.placeholder = user.password ? 'Set password' : 'Leave blank to keep existing';
  }

  const branchSel = document.getElementById('pu-branch');
  if (branchSel) {
    if (user.branch && ![...branchSel.options].some(o => o.value === user.branch)) {
      const opt = document.createElement('option');
      opt.value = user.branch;
      opt.textContent = user.branch;
      branchSel.appendChild(opt);
    }
    branchSel.value = user.branch || 'ALL';
  }

  const desigSel = document.getElementById('pu-designation');
  if (user.designation && ![...desigSel.options].some(o => o.value === user.designation)) {
    const opt = document.createElement('option');
    opt.value = user.designation;
    opt.textContent = user.designation;
    desigSel.appendChild(opt);
  }
  desigSel.value = user.designation || appState.designations[0];

  const secSel = document.getElementById('pu-section');
  if (user.section && ![...secSel.options].some(o => o.value === user.section)) {
    const opt = document.createElement('option');
    opt.value = user.section;
    opt.textContent = user.section;
    secSel.appendChild(opt);
  }
  secSel.value = user.section || 'ALL';

  document.getElementById('pu-permission').value = user.permission || 'FULL';
  if (document.getElementById('pu-can-delete')) document.getElementById('pu-can-delete').checked = !!user.canDeleteProfiles || user.permission === 'FULL';
  document.getElementById('portal-user-form-title').textContent = `Editing Access & Password for ${user.fullName}`;
  document.getElementById('pu-cancel-edit-btn').classList.remove('hidden');
  document.getElementById('pu-fullname').focus();
}

function resetPortalUserForm() {
  document.getElementById('portal-user-edit-id').value = '';
  document.getElementById('pu-fullname').value = '';
  document.getElementById('pu-username').value = '';
  const pwInput = document.getElementById('pu-password');
  if (pwInput) {
    pwInput.value = '';
    pwInput.required = true;
    pwInput.placeholder = 'Set password';
  }
  const branchSel = document.getElementById('pu-branch');
  if (branchSel) branchSel.value = 'ALL';
  document.getElementById('pu-permission').value = 'FULL';
  if (document.getElementById('pu-can-delete')) document.getElementById('pu-can-delete').checked = false;
  document.getElementById('portal-user-form-title').textContent = '+ Grant New User Access / Edit Login Credentials';
  document.getElementById('pu-cancel-edit-btn').classList.add('hidden');
}

function deletePortalUser(id) {
  if (!appState.currentSession?.isAdmin && appState.currentSession?.permission !== 'FULL') return;
  appState.portalUsers = appState.portalUsers.filter(u => String(u.id) !== String(id));
  saveAllData();
  renderAccessControlTab();
  showToast('Allowed user login removed.', 'info');
}

function handleAddAdminNumber(e) {
  e.preventDefault();
  const name = document.getElementById('admin-num-name').value.trim();
  const phone = document.getElementById('admin-num-phone').value.trim();
  if (!name || !phone) return;

  appState.adminNumbers.push({
    id: 'adm-' + Date.now(),
    name,
    phone
  });
  saveAllData();
  document.getElementById('admin-num-name').value = '';
  document.getElementById('admin-num-phone').value = '';
  renderAccessControlTab();
  renderWhatsAppHub();
  showToast(`Added Admin WhatsApp number: ${name} (${phone})`, 'success');
}

function removeAdminNumber(id) {
  if (appState.adminNumbers.length <= 1) {
    showToast('At least one Admin number must remain active.', 'warning');
    return;
  }
  appState.adminNumbers = appState.adminNumbers.filter(a => a.id !== id);
  saveAllData();
  renderAccessControlTab();
  renderWhatsAppHub();
}

function handleAddManualSection(e) {
  e.preventDefault();
  const input = document.getElementById('new-manual-section-name');
  const val = input.value.trim();
  if (!val) return;
  if (!appState.sections.includes(val)) {
    appState.sections.push(val);
    saveAllData();
    populateDynamicDropdowns();
    renderAccessControlTab();
    showToast(`Manual Section "${val}" added!`, 'success');
  }
  input.value = '';
}

function removeManualSection(sec) {
  if (DEFAULT_SECTIONS.includes(sec)) {
    showToast('Core default sections cannot be deleted.', 'warning');
    return;
  }
  appState.sections = appState.sections.filter(s => s !== sec);
  saveAllData();
  populateDynamicDropdowns();
  renderAccessControlTab();
}

function handleAddManualDesignation(e) {
  e.preventDefault();
  const input = document.getElementById('new-manual-designation-name');
  const val = input.value.trim();
  if (!val) return;
  if (!appState.designations.includes(val)) {
    appState.designations.push(val);
    saveAllData();
    populateDynamicDropdowns();
    renderAccessControlTab();
    showToast(`Manual Designation "${val}" added!`, 'success');
  }
  input.value = '';
}

function removeManualDesignation(desig) {
  if (DEFAULT_DESIGNATIONS.includes(desig)) {
    showToast('Core designations cannot be deleted.', 'warning');
    return;
  }
  appState.designations = appState.designations.filter(d => d !== desig);
  saveAllData();
  populateDynamicDropdowns();
  renderAccessControlTab();
}

function renderAccessControlTab() {
  const canManage = appState.currentSession?.isAdmin || appState.currentSession?.permission === 'FULL';

  const idToggle = document.getElementById('toggle-employee-ids-enabled');
  const idLabel = document.getElementById('toggle-employee-ids-label');
  if (idToggle) idToggle.checked = appState.settings.employeeIdsEnabled !== false;
  if (idLabel) {
    idLabel.textContent = appState.settings.employeeIdsEnabled !== false ? 'ON (Active)' : 'OFF (Disabled)';
    idLabel.className = appState.settings.employeeIdsEnabled !== false ? 'text-xs font-extrabold text-emerald-300' : 'text-xs font-extrabold text-rose-300';
  }

  const tbody = document.getElementById('portal-users-tbody');
  if (tbody) {
    tbody.innerHTML = appState.portalUsers.map(u => {
      const badgeClass = u.permission === 'FULL'
        ? 'bg-emerald-500/20 text-emerald-300 border-emerald-500/35'
        : u.permission === 'LIMITED'
          ? 'bg-amber-500/20 text-amber-300 border-amber-500/35'
          : 'bg-sky-500/20 text-sky-300 border-sky-500/35';
      const permLabel = u.permission === 'FULL' ? 'Full Access' : u.permission === 'LIMITED' ? 'Limited Access' : u.permission === 'EMPLOYEE_SELF' ? 'Employee Self' : 'Only View';

      return `
        <tr class="hover:bg-white/[0.02]">
          <td class="p-3">
            <div class="font-bold text-white">${u.fullName}</div>
            <div class="text-[10px] text-slate-400">User: <span class="text-amber-300">${u.username}</span></div>
          </td>
          <td class="p-3">
            <div class="font-semibold text-slate-200">${u.designation}</div>
            <div class="text-[10px] text-slate-400">Section: ${u.section || 'ALL'} • <span class="text-amber-300 font-bold">Branch: ${u.branch || 'ALL'}</span></div>
          </td>
          <td class="p-3 font-mono text-slate-300">${canManage ? (u.password || '••••••') : '••••••'}</td>
          <td class="p-3">
            <span class="px-2 py-0.5 rounded-full border text-[10px] font-bold ${badgeClass}">${permLabel}</span>
          </td>
          <td class="p-3 text-right space-x-1">
            ${canManage ? `
              <button type="button" onclick="editPortalUser('${u.id}')" class="px-2.5 py-1 rounded-lg bg-amber-500/20 hover:bg-amber-500/35 text-amber-300 text-[10px] font-bold cursor-pointer">
                <i class="fa-solid fa-pen mr-0.5"></i> Edit
              </button>
              <button type="button" onclick="deletePortalUser('${u.id}')" class="px-2.5 py-1 rounded-lg bg-rose-500/20 hover:bg-rose-500/35 text-rose-300 text-[10px] font-bold cursor-pointer">
                <i class="fa-solid fa-trash mr-0.5"></i> Delete
              </button>
            ` : `<span class="text-[10px] text-slate-500">Locked</span>`}
          </td>
        </tr>
      `;
    }).join('');
  }

  const admList = document.getElementById('admin-numbers-list');
  if (admList) {
    admList.innerHTML = appState.adminNumbers.map(adm => `
      <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-950/80 border border-emerald-500/25 text-xs">
        <div>
          <p class="font-bold text-white">${adm.name}</p>
          <p class="text-[11px] text-emerald-300"><i class="fa-brands fa-whatsapp mr-1"></i>${adm.phone}</p>
        </div>
        <div class="flex items-center gap-1.5">
          <button type="button" onclick="sendFullShiftReportToIrfan('${adm.phone}')"
            class="px-2.5 py-1 rounded-lg wa-gradient text-white text-[10px] font-bold cursor-pointer">
            Test Alert
          </button>
          ${canManage ? `
            <button type="button" onclick="removeAdminNumber('${adm.id}')" class="p-1.5 rounded-lg bg-rose-500/15 text-rose-300 text-[10px] cursor-pointer">
              <i class="fa-solid fa-trash"></i>
            </button>
          ` : ''}
        </div>
      </div>
    `).join('');
  }

  const secTags = document.getElementById('sections-tags-list');
  if (secTags) {
    secTags.innerHTML = appState.sections.map(s => `
      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-500/15 border border-amber-500/30 text-amber-200 text-[11px] font-semibold">
        ${s}
        ${!DEFAULT_SECTIONS.includes(s) && canManage ? `<button type="button" onclick="removeManualSection('${s}')" class="text-rose-400 hover:text-rose-200 cursor-pointer">&times;</button>` : ''}
      </span>
    `).join('');
  }

  const desigTags = document.getElementById('designations-tags-list');
  if (desigTags) {
    desigTags.innerHTML = appState.designations.map(d => `
      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-sky-500/15 border border-sky-500/30 text-sky-200 text-[11px] font-semibold">
        ${d}
        ${!DEFAULT_DESIGNATIONS.includes(d) && canManage ? `<button type="button" onclick="removeManualDesignation('${d}')" class="text-rose-400 hover:text-rose-200 cursor-pointer">&times;</button>` : ''}
      </span>
    `).join('');
  }

  const container = document.getElementById('per-employee-access-list');
  if (container) {
    const branchEmps = typeof getBranchScopedEmployees === 'function' ? getBranchScopedEmployees() : appState.employees;
    container.innerHTML = branchEmps.length ? branchEmps.map(emp => `
      <div class="p-2.5 rounded-xl bg-slate-900/90 border border-white/10 flex items-center justify-between gap-2 text-xs">
        <div>
          <p class="font-bold text-white">${emp.name}</p>
          <p class="text-[10px] text-slate-400">${emp.empId} • ${emp.branch || 'Mall-1 Burewala (Main)'} • Pass: <span class="text-amber-300 font-mono">${emp.loginPassword || '123'}</span></p>
        </div>
        <select onchange="setPerEmployeeAccessMode('${emp.uuid}', this.value)"
          class="px-2.5 py-1 rounded-lg bg-slate-950 border border-sky-500/35 text-[11px] font-bold text-sky-300">
          <option value="ALL_VIEW" ${emp.accessViewMode === 'ALL_VIEW' ? 'selected' : ''}>All View</option>
          <option value="LIMITED_VIEW" ${emp.accessViewMode === 'LIMITED_VIEW' ? 'selected' : ''}>Limited View</option>
          <option value="OWN_PROFILE_ONLY" ${emp.accessViewMode === 'OWN_PROFILE_ONLY' ? 'selected' : ''}>Own Profile Only</option>
        </select>
      </div>
    `).join('') : '<p class="text-xs text-slate-400">No employees in selected branch.</p>';
  }
}

// =========================================================================
// EMPLOYEE ENROLLMENT, EDIT, RESIGN TAG, HIDE & PERMANENT DELETE
// =========================================================================
function generateNextEmployeeId() {
  const usedNumbers = [
    ...appState.employees.map(e => parseInt((e.empId || '').replace(/\D/g, ''), 10)),
    ...appState.resigned.map(e => parseInt((e.empId || '').replace(/\D/g, ''), 10))
  ].filter(n => !isNaN(n));
  const maxNum = usedNumbers.length ? Math.max(...usedNumbers) : 100;
  return `M1T-${maxNum + 1}`;
}

function openEnrollModal(editUuid = null) {
  if (appState.currentSession?.permission === 'VIEW_ONLY' || appState.currentSession?.permission === 'LIMITED') {
    showToast('Insufficient access level to add or edit employee profiles.', 'error');
    return;
  }

  populateDynamicDropdowns();
  const modal = document.getElementById('enroll-modal');
  const title = document.getElementById('enroll-modal-title');
  const recycledSelect = document.getElementById('emp-recycled-id-select');
  const photoInput = document.getElementById('emp-photo-input');
  if (photoInput) photoInput.value = '';

  recycledSelect.innerHTML = '<option value="">-- Recycled IDs (' + appState.recycledIds.length + ') --</option>' +
    appState.recycledIds.map(id => `<option value="${id}">Reuse ${id}</option>`).join('');

  const activeBranch = typeof getEffectiveActiveBranch === 'function' ? getEffectiveActiveBranch() : 'ALL';
  const brSel = document.getElementById('emp-branch-input');

  if (editUuid) {
    const emp = appState.employees.find(e => e.uuid === editUuid);
    if (!emp) return;
    title.textContent = `Edit Employee Profile — ${emp.name}`;
    document.getElementById('emp-edit-uuid').value = emp.uuid;
    document.getElementById('emp-id-input').value = emp.empId;
    document.getElementById('emp-name-input').value = emp.name;
    if (brSel) brSel.value = emp.branch || (appState.settings.branches && appState.settings.branches[0]) || 'Mall-1 Burewala (Main)';
    document.getElementById('emp-section-input').value = emp.section;
    document.getElementById('emp-role-input').value = emp.role || '';
    document.getElementById('emp-whatsapp-input').value = emp.whatsapp || '';
    document.getElementById('emp-cnic-input').value = emp.cnic || '';
    document.getElementById('emp-duty-start-input').value = getEmployeeDutyStartTime(emp);
    document.getElementById('emp-break-limit-input').value = emp.breakLimitMins || 30;
    document.getElementById('emp-login-password-input').value = emp.loginPassword || '123';
    document.getElementById('emp-shift-input').value = emp.shift || '01:00 PM - 01:00 AM';
    document.getElementById('emp-notes-input').value = emp.notes || '';
    document.getElementById('emp-photo-preview').src = emp.photo;
    appState.tempPhotoBase64 = emp.photo;
  } else {
    title.textContent = 'Enroll / Register New Employee';
    document.getElementById('emp-edit-uuid').value = '';
    document.getElementById('emp-id-input').value = generateNextEmployeeId();
    document.getElementById('emp-name-input').value = '';
    if (brSel) {
      brSel.value = (activeBranch && activeBranch !== 'ALL')
        ? activeBranch
        : ((appState.settings.branches && appState.settings.branches[0]) || 'Mall-1 Burewala (Main)');
    }
    document.getElementById('emp-role-input').value = '';
    document.getElementById('emp-whatsapp-input').value = '';
    document.getElementById('emp-cnic-input').value = '';
    document.getElementById('emp-duty-start-input').value = appState.settings.dutyStartTime || '13:00';
    document.getElementById('emp-break-limit-input').value = 30;
    document.getElementById('emp-login-password-input').value = '123';
    document.getElementById('emp-shift-input').value = '01:00 PM - 01:00 AM';
    document.getElementById('emp-notes-input').value = '';
    const defaultAvatar = 'https://ui-avatars.com/api/?name=New+Staff&background=d97706&color=fff&size=128';
    document.getElementById('emp-photo-preview').src = defaultAvatar;
    appState.tempPhotoBase64 = '';
  }

  modal.classList.remove('hidden');
  modal.classList.add('flex');
}

function closeEnrollModal() {
  document.getElementById('enroll-modal').classList.add('hidden');
  document.getElementById('enroll-modal').classList.remove('flex');
}

function applyRecycledId(selectedId) {
  if (!selectedId) return;
  document.getElementById('emp-id-input').value = selectedId;
  showToast(`Applied recycled ID ${selectedId}`, 'info');
}

function compressImageFileToDataUrl(file, maxWidth, maxHeight, quality, callback) {
  const reader = new FileReader();
  reader.onload = function(ev) {
    const img = new Image();
    img.onload = function() {
      const canvas = document.createElement('canvas');
      let w = img.width;
      let h = img.height;
      const ratio = Math.min(maxWidth / w, maxHeight / h, 1);
      w = Math.max(1, Math.round(w * ratio));
      h = Math.max(1, Math.round(h * ratio));
      canvas.width = w;
      canvas.height = h;
      const ctx = canvas.getContext('2d');
      ctx.drawImage(img, 0, 0, w, h);
      const out = canvas.toDataURL('image/jpeg', quality);
      callback(out || ev.target.result);
    };
    img.onerror = function() {
      callback(ev.target.result);
    };
    img.src = ev.target.result;
  };
  reader.readAsDataURL(file);
}

function handlePhotoUpload(event) {
  const file = event.target.files[0];
  if (!file) return;
  compressImageFileToDataUrl(file, 360, 360, 0.78, (dataUrl) => {
    appState.tempPhotoBase64 = dataUrl;
    document.getElementById('emp-photo-preview').src = dataUrl;
    showToast('Profile photo ready!', 'success');
  });
}

function handleCnicDocUpload(event) {
  const file = event.target.files[0];
  if (!file) return;
  compressImageFileToDataUrl(file, 720, 480, 0.72, (dataUrl) => {
    appState.tempCnicDocBase64 = dataUrl;
    const lbl = document.getElementById('cnic-upload-label');
    if (lbl) lbl.textContent = 'CNIC Attached';
    showToast('CNIC scan attached to profile!', 'success');
  });
}

function handleSaveEmployee(e) {
  e.preventDefault();
  const editUuid = document.getElementById('emp-edit-uuid').value;
  const empId = document.getElementById('emp-id-input').value.trim() || generateNextEmployeeId();
  const name = document.getElementById('emp-name-input').value.trim();
  const branch = document.getElementById('emp-branch-input')?.value || (appState.settings.branches && appState.settings.branches[0]) || 'Mall-1 Burewala (Main)';
  const section = document.getElementById('emp-section-input').value || 'Kitchen';
  const role = document.getElementById('emp-role-input').value.trim() || 'Restaurant Staff';
  const whatsapp = document.getElementById('emp-whatsapp-input').value.trim();
  const cnic = document.getElementById('emp-cnic-input').value.trim();
  const fixedDutyStart = document.getElementById('emp-duty-start-input').value || appState.settings.dutyStartTime || '13:00';
  const breakLimitMins = parseInt(document.getElementById('emp-break-limit-input').value || '30', 10);
  const loginPassword = document.getElementById('emp-login-password-input').value.trim() || '123';
  const shift = `${format24To12(fixedDutyStart)} - 12:00 AM PKT`;
  const notes = document.getElementById('emp-notes-input').value.trim();

  if (!name) {
    showToast('Employee Name is required.', 'error');
    return;
  }

  appState.recycledIds = appState.recycledIds.filter(id => id !== empId);

  if (editUuid) {
    const idx = appState.employees.findIndex(x => x.uuid === editUuid);
    if (idx !== -1) {
      const existing = appState.employees[idx];
      appState.employees[idx] = {
        ...existing,
        empId,
        name,
        branch,
        section,
        role,
        whatsapp,
        cnic,
        cnicDocPhoto: appState.tempCnicDocBase64 || existing.cnicDocPhoto || '',
        fixedDutyStart,
        customDutyStart: fixedDutyStart !== appState.settings.dutyStartTime,
        breakLimitMins,
        loginPassword,
        shift,
        notes,
        photo: appState.tempPhotoBase64 || existing.photo
      };
      showToast(`Updated profile for ${name} (${empId})`, 'success');
    }
  } else {
    const avatarUrl = appState.tempPhotoBase64 || `https://ui-avatars.com/api/?name=${encodeURIComponent(name)}&background=d97706&color=fff&size=128`;
    const newEmp = {
      uuid: 'emp-' + Date.now(),
      empId,
      name,
      branch,
      section,
      role,
      whatsapp,
      cnic,
      cnicDocPhoto: appState.tempCnicDocBase64 || '',
      fixedDutyStart,
      customDutyStart: fixedDutyStart !== appState.settings.dutyStartTime,
      breakLimitMins,
      loginPassword,
      shift,
      notes,
      photo: avatarUrl,
      status: 'UNMARKED',
      dutyInTime: '',
      dutyInTimestamp: null,
      isLate: false,
      lateMinutes: 0,
      absentReason: '',
      leaveType: '',
      outLogs: [],
      activeOut: null,
      totalWorkedMinutes: 0,
      dailyLocks: {},
      hiddenFromPanel: false,
      registrationDate: getTodayDateKey(),
      metrics: { daily: 90, weekly: 90, monthly: 90 }
    };
    appState.employees.unshift(newEmp);
    showToast(`Enrolled ${name} with ID ${empId}!`, 'success');
  }

  appState.tempPhotoBase64 = '';
  appState.tempCnicDocBase64 = '';
  saveAllData();
  closeEnrollModal();
  refreshAllViews();
}

function canDeleteEmployeeProfiles() {
  const session = appState.currentSession;
  if (!session) return false;
  if (session.isAdmin || session.permission === 'FULL') return true;
  const matched = appState.portalUsers.find(u => u.username === session.username || u.fullName === session.name);
  return !!(matched && matched.canDeleteProfiles);
}

function permanentlyDeleteEmployeeProfile(uuid) {
  if (!canDeleteEmployeeProfiles()) {
    showToast('Permission Denied: Only Admin or Full Access with Delete permission can delete profiles.', 'error');
    return;
  }
  const emp = appState.employees.find(e => e.uuid === uuid);
  if (!emp) return;
  if (!confirm(`Permanently delete employee profile "${emp.name}" (${emp.empId})? This cannot be undone.`)) return;

  appState.employees = appState.employees.filter(e => e.uuid !== uuid);
  if (!appState.recycledIds.includes(emp.empId)) {
    appState.recycledIds.push(emp.empId);
  }
  saveAllData();
  refreshAllViews();
  showToast(`Deleted profile for ${emp.name} and recycled ID ${emp.empId}.`, 'info');
}

function toggleHideResignedRecord(index) {
  if (!appState.resigned[index]) return;
  appState.resigned[index].hidden = !appState.resigned[index].hidden;
  saveAllData();
  renderResignedArchive();
  showToast(appState.resigned[index].hidden ? 'Resigned record hidden from panel.' : 'Resigned record unhidden.', 'info');
}

function permanentlyDeleteResignedRecord(index) {
  if (!canDeleteEmployeeProfiles()) {
    showToast('Permission Denied: Only Admin can permanently delete archived records.', 'error');
    return;
  }
  const rec = appState.resigned[index];
  if (!rec) return;
  if (!confirm(`Permanently remove resigned record for "${rec.name}" (${rec.empId})?`)) return;
  appState.resigned.splice(index, 1);
  saveAllData();
  renderResignedArchive();
  showToast('Resigned record permanently removed.', 'info');
}

function openResignModal(uuid) {
  if (appState.currentSession?.permission === 'VIEW_ONLY' || appState.currentSession?.permission === 'LIMITED') {
    showToast('Only Admin / Full Access can process resignations.', 'error');
    return;
  }
  const emp = appState.employees.find(e => e.uuid === uuid);
  if (!emp) return;
  appState.pendingResignUuid = uuid;
  document.getElementById('resign-note-input').value = '';
  document.getElementById('resign-modal-text').innerHTML =
    `Mark <strong class="text-white">${emp.name}</strong> (ID: <strong class="text-amber-300">${emp.empId}</strong>) as <strong class="text-rose-300">RESIGNED</strong>? Their record is saved permanently in the Resigned Archive (with Rejoin & Hide options) and ID <strong class="text-emerald-300">${emp.empId}</strong> is recycled for reuse.`;
  document.getElementById('resign-modal').classList.remove('hidden');
  document.getElementById('resign-modal').classList.add('flex');
}

function closeResignModal() {
  appState.pendingResignUuid = null;
  document.getElementById('resign-modal').classList.add('hidden');
  document.getElementById('resign-modal').classList.remove('flex');
}

function confirmResignation() {
  const uuid = appState.pendingResignUuid;
  if (!uuid) return;
  const empIndex = appState.employees.findIndex(e => e.uuid === uuid);
  if (empIndex === -1) return;

  const emp = appState.employees[empIndex];
  const note = document.getElementById('resign-note-input').value.trim() || 'Resigned from duty';
  const pkt = getPKTDateParts();

  appState.resigned.unshift({
    ...emp,
    statusTag: 'RESIGNED',
    hidden: false,
    resignedDate: pkt.dateKey,
    resignedAt: `${pkt.dateDisplay} ${pkt.time12Short}`,
    resignedTimestamp: Date.now(),
    resignNote: note
  });

  if (!appState.recycledIds.includes(emp.empId)) {
    appState.recycledIds.push(emp.empId);
  }

  appState.employees.splice(empIndex, 1);

  saveAllData();
  closeResignModal();
  refreshAllViews();
  showToast(`${emp.name} saved as RESIGNED & ID ${emp.empId} recycled!`, 'warning');
}

// =========================================================================
// NAVIGATION, KPI CLICK FILTERING & RENDERING ENGINE
// =========================================================================
let activeMainTabName = 'attendance';

function switchMainTab(tabName) {
  if (appState.currentSession?.permission === 'EMPLOYEE_SELF' || appState.currentSession?.role === 'Employee') {
    renderEmployeeSelfPortal();
    return;
  }
  activeMainTabName = tabName;
  const tabs = ['attendance', 'profiles', 'whatsapp', 'reports', 'archive', 'access', 'lifecycle', 'taskmanager', 'leaveovertime', 'stafffeed'];
  tabs.forEach(t => {
    const view = document.getElementById('tab-view-' + t);
    const nav = document.getElementById('nav-' + t);
    if (view) view.classList.toggle('hidden', t !== tabName);
    if (nav) {
      if (t === tabName) {
        nav.className = 'main-nav-btn main-nav-active px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-2 cursor-pointer';
      } else {
        nav.className = 'main-nav-btn px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-2 cursor-pointer';
      }
    }
  });

  if (tabName === 'reports') {
    toggleLimitedEmployeeSelector();
    renderReportPreview();
  }
  if (tabName === 'archive') renderResignedArchive();
  if (tabName === 'whatsapp') renderWhatsAppHub();
  if (tabName === 'access') renderAccessControlTab();
  if (tabName === 'lifecycle') {
    populateLifecycleSelectors();
    renderLifecycleAnalytics();
  }
  if (tabName === 'taskmanager' && typeof renderTaskManager === 'function') {
    renderTaskManager();
  }
  if (tabName === 'leaveovertime' && typeof renderLeaveOvertimeTab === 'function') {
    renderLeaveOvertimeTab();
  }
  if (tabName === 'stafffeed' && typeof renderStaffFeedTab === 'function') {
    renderStaffFeedTab();
  }
}

function handleKpiCardClick(statusKey) {
  if (appState.currentSession?.permission === 'EMPLOYEE_SELF' || appState.currentSession?.role === 'Employee') return;
  switchMainTab('attendance');
  const statusSelect = document.getElementById('attendance-status-filter');
  if (statusSelect) {
    statusSelect.value = statusKey;
  }
  document.querySelectorAll('.kpi-card-btn').forEach(el => el.classList.remove('kpi-card-active'));
  const activeCard = document.getElementById('kpi-card-' + statusKey);
  if (activeCard) activeCard.classList.add('kpi-card-active');
  renderAttendanceGrid();
}

function refreshAllViews() {
  if (appState.currentSession?.permission === 'EMPLOYEE_SELF' || appState.currentSession?.role === 'Employee') {
    renderEmployeeSelfPortal();
    return;
  }
  updateKpiSummary();
  renderAttendanceGrid();
  renderProfilesGrid();
  renderWhatsAppHub();
  renderResignedArchive();
  renderAccessControlTab();
  if (activeMainTabName === 'reports') renderReportPreview();
  if (activeMainTabName === 'lifecycle') renderLifecycleAnalytics();
  if (activeMainTabName === 'taskmanager' && typeof renderTaskManager === 'function') renderTaskManager();
  if (activeMainTabName === 'leaveovertime' && typeof renderLeaveOvertimeTab === 'function') renderLeaveOvertimeTab();
  if (activeMainTabName === 'stafffeed' && typeof renderStaffFeedTab === 'function') renderStaffFeedTab();
  updateLiveOutTimers();
  updateLiveLateAndDutyCountdowns();
}

function updateKpiSummary() {
  const scopedEmps = typeof getBranchScopedEmployees === 'function' ? getBranchScopedEmployees() : appState.employees;
  const total = scopedEmps.length;
  const present = scopedEmps.filter(e => e.status === 'IN').length;
  const out = scopedEmps.filter(e => e.status === 'OUT').length;
  const dutyOff = scopedEmps.filter(e => e.status === 'DUTY_OFF').length;
  const late = scopedEmps.filter(e => e.status === 'IN' && e.isLate).length;
  const absent = scopedEmps.filter(e => e.status === 'ABSENT').length;
  const leave = scopedEmps.filter(e => e.status === 'LEAVE').length;
  const unmarked = scopedEmps.filter(e => e.status === 'UNMARKED').length;

  document.getElementById('kpi-total-staff').textContent = total;
  document.getElementById('kpi-recycled-ids').textContent = appState.recycledIds.length;
  document.getElementById('kpi-present-count').textContent = present;
  document.getElementById('kpi-out-count').textContent = out;
  document.getElementById('kpi-dutyoff-count').textContent = dutyOff;
  document.getElementById('kpi-late-count').textContent = late;
  document.getElementById('kpi-absent-count').textContent = absent;
  document.getElementById('kpi-leave-count').textContent = leave;
  document.getElementById('kpi-unmarked-count').textContent = unmarked;
  document.getElementById('wa-badge-count').textContent = appState.waLogs.length;
}

function getStatusBadgeHTML(emp) {
  if (emp.status === 'IN' && emp.isLate) {
    return `<span class="px-2.5 py-0.5 rounded-full bg-amber-500/20 border border-amber-500/40 text-amber-300 text-[10px] font-extrabold">LATE PRESENT (+${formatMinutesAsHoursString(emp.lateMinutes)})</span>`;
  }
  if (emp.status === 'IN') {
    return `<span class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 text-[10px] font-extrabold">PRESENT / ON DUTY</span>`;
  }
  if (emp.status === 'OUT') {
    return `<span class="px-2.5 py-0.5 rounded-full bg-orange-500/20 border border-orange-500/40 text-orange-300 text-[10px] font-extrabold">OUT / ON BREAK</span>`;
  }
  if (emp.status === 'DUTY_OFF') {
    return `<span class="px-2.5 py-0.5 rounded-full bg-teal-500/20 border border-teal-500/40 text-teal-300 text-[10px] font-extrabold">DUTY COMPLETED</span>`;
  }
  if (emp.status === 'ABSENT') {
    return `<span class="px-2.5 py-0.5 rounded-full bg-red-600/25 border border-red-500/50 text-red-300 text-[10px] font-extrabold">ABSENT</span>`;
  }
  if (emp.status === 'LEAVE') {
    return `<span class="px-2.5 py-0.5 rounded-full bg-purple-500/20 border border-purple-500/40 text-purple-300 text-[10px] font-extrabold">LEAVE / OFF</span>`;
  }
  return `<span class="px-2.5 py-0.5 rounded-full bg-sky-500/15 border border-sky-500/35 text-sky-300 text-[10px] font-extrabold">UNMARK</span>`;
}

function renderAttendanceGrid() {
  const grid = document.getElementById('attendance-grid');
  if (!grid) return;

  const search = (document.getElementById('attendance-search')?.value || '').toLowerCase().trim();
  const sectionFilter = document.getElementById('attendance-section-filter')?.value || 'ALL';
  const statusFilter = document.getElementById('attendance-status-filter')?.value || 'ALL';
  const today = getTodayDateKey();
  const isViewOnly = appState.currentSession?.permission === 'VIEW_ONLY';
  const idsEnabled = appState.settings.employeeIdsEnabled !== false;
  const visibleRoster = getVisibleEmployeesByViewMode();

  const filtered = visibleRoster.filter(emp => {
    const matchesSearch = !search ||
      emp.name.toLowerCase().includes(search) ||
      emp.empId.toLowerCase().includes(search) ||
      (emp.role || '').toLowerCase().includes(search) ||
      (emp.section || '').toLowerCase().includes(search);

    const matchesSection = sectionFilter === 'ALL' || emp.section === sectionFilter;

    let matchesStatus = true;
    if (statusFilter === 'LATE') matchesStatus = (emp.status === 'IN' && emp.isLate);
    else if (statusFilter !== 'ALL') matchesStatus = emp.status === statusFilter;

    return matchesSearch && matchesSection && matchesStatus;
  });

  if (filtered.length === 0) {
    grid.innerHTML = `
      <div class="col-span-full glass-card rounded-3xl p-10 text-center">
        <i class="fa-solid fa-users-slash text-3xl text-slate-500 mb-2"></i>
        <p class="text-sm font-bold text-slate-300">No matching staff records found.</p>
        <p class="text-xs text-slate-500 mt-1">Adjust search filters or enroll a new employee.</p>
      </div>
    `;
    return;
  }

  grid.innerHTML = filtered.map(emp => {
    const locks = (emp.dailyLocks && emp.dailyLocks[today]) || {};
    const dutyInLocked = !!locks.dutyInDone || isViewOnly;
    const outLocked = !!locks.outDone || isViewOnly;
    const backInLocked = !!locks.backInDone || isViewOnly;
    const leaveLocked = !!locks.leaveDone || isViewOnly;

    const hasPhone = !!(emp.whatsapp && emp.whatsapp.trim());
    const waPrefill = `Hello ${emp.name} (${emp.empId}), Mall1 Tandoori attendance update regarding your shift in ${emp.section}.`;
    const waHref = hasPhone ? formatPakistanWhatsAppUrl(emp.whatsapp, waPrefill) : 'javascript:void(0)';
    const waClickAttr = hasPhone ? '' : `onclick="promptAddWhatsAppToProfile('${emp.uuid}')"`;
    const cleanPhone = (emp.whatsapp || '').replace(/\s+/g, '');
    const callHref = hasPhone ? `tel:${cleanPhone}` : 'javascript:void(0)';
    const callClickAttr = hasPhone ? '' : `onclick="promptAddWhatsAppToProfile('${emp.uuid}')"`;

    const isOut = emp.status === 'OUT';
    const isDutyOff = emp.status === 'DUTY_OFF';
    const inButtonDisabled = isDutyOff || (isOut ? backInLocked : dutyInLocked);
    const inButtonLabel = isOut
      ? (locks.backInDone ? 'Back IN Marked' : 'Return / Back IN')
      : isDutyOff
        ? 'Duty Completed'
        : (locks.dutyInDone ? 'Duty IN Marked' : 'Mark IN');

    const outButtonDisabled = isDutyOff || outLocked;
    const outButtonLabel = isDutyOff ? 'Duty Completed' : (locks.outDone ? 'Out / Break Used' : 'Mark Out / Break');

    const leaveButtonDisabled = isDutyOff || leaveLocked;
    const leaveButtonLabel = locks.leaveDone ? 'Leave Marked' : 'Leave / Off';

    const empDutyTime = getEmployeeDutyStartTime(emp);

    return `
      <div class="glass-card rounded-3xl p-5 border border-white/10 hover:border-amber-500/30 transition flex flex-col justify-between gap-4">
        <div>
          <!-- Top Row: Clickable Photo & Name (Opens Attendance Calendar ONLY in Attendance Panel), Badge & Edit Status -->
          <div class="flex items-start justify-between gap-2.5">
            <div class="flex items-center gap-3">
              <img src="${emp.photo}" alt="${emp.name}" onclick="openEditableAttendanceCalendarModal('${emp.uuid}')" title="Click to open Attendance Calendar"
                class="w-14 h-14 rounded-2xl object-cover border-2 border-amber-400/70 shadow-md shrink-0 cursor-pointer hover:scale-105 transition" />
              <div>
                <div class="flex flex-wrap items-center gap-1.5">
                  ${idsEnabled ? `<span class="px-2 py-0.5 rounded-md bg-amber-500/15 text-amber-300 text-[10px] font-extrabold tracking-wide">${emp.empId}</span>` : ''}
                  ${getStatusBadgeHTML(emp)}
                </div>
                <h3 onclick="openEditableAttendanceCalendarModal('${emp.uuid}')" title="Click to open Attendance Calendar" class="font-display text-base font-extrabold text-white hover:text-amber-300 mt-1 cursor-pointer transition">${emp.name} <i class="fa-regular fa-calendar-days text-xs text-amber-400/90 ml-0.5"></i></h3>
                <p class="text-[11px] text-slate-400">${emp.section} • ${emp.role || 'Staff Member'} • Duty: <span class="text-emerald-300 font-semibold">${format24To12(empDutyTime)}</span></p>
              </div>
            </div>

            <div class="flex items-center gap-1">
              ${!isViewOnly ? `
                <button type="button" onclick="openEditAttendanceModal('${emp.uuid}')" title="Edit Finalized Attendance (Mark IN / Late / Absent / Leave / Off Day)"
                  class="p-2 rounded-xl bg-amber-500/15 hover:bg-amber-500/25 border border-amber-500/30 text-amber-300 text-xs cursor-pointer transition">
                  <i class="fa-solid fa-pen-to-square"></i>
                </button>
              ` : ''}
              ${idsEnabled ? `
                <button type="button" onclick="openShareLiveLocationModal('${emp.uuid}')" title="Share Live Location via WhatsApp or Call"
                  class="p-2 rounded-xl bg-emerald-500/15 hover:bg-emerald-500/25 border border-emerald-500/30 text-emerald-300 text-xs cursor-pointer transition">
                  <i class="fa-solid fa-location-dot"></i>
                </button>
              ` : ''}
            </div>
          </div>

          <!-- Circular Clock Gauge + Live 12:00 AM Window / Duty / Break Countdown -->
          <div class="mt-3.5 p-3 rounded-2xl bg-slate-950/75 border border-white/5 flex items-center gap-3 text-xs">
            <div id="emp-circle-ring-${emp.uuid}" class="time-circle-ring shrink-0" style="background: conic-gradient(#38bdf8 180deg, #1e293b 180deg);">
              <div class="time-circle-inner">
                <span id="emp-circle-top-${emp.uuid}" class="text-[8px] font-bold text-slate-400 uppercase">${emp.status === 'DUTY_OFF' ? 'WORK HR' : 'CLOCK'}</span>
                <span id="emp-circle-text-${emp.uuid}" class="text-[9px] font-extrabold text-white leading-tight mt-0.5">00h 00m</span>
              </div>
            </div>
            <div class="flex-1 min-w-0 space-y-1">
              <div id="emp-duty-countdown-${emp.uuid}" class="truncate"></div>
              <div id="emp-out-countdown-${emp.uuid}" class="truncate"></div>
              <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-400 pt-0.5">
                <span>Duty IN: <strong class="text-slate-200">${emp.dutyInTime ? emp.dutyInTime + ' PKT' : 'Unmark'}</strong></span>
                <span>Worked: <strong class="text-emerald-300">${formatMinutesAsHoursString(emp.totalWorkedMinutes || 0)}</strong></span>
              </div>
            </div>
          </div>

          ${emp.status === 'ABSENT' && emp.absentReason ? `
            <div class="mt-2 px-3 py-1.5 rounded-xl bg-rose-500/15 border border-rose-500/30 text-[11px] text-rose-200 font-semibold">
              <i class="fa-solid fa-user-xmark mr-1"></i> ${emp.absentReason}
            </div>
          ` : ''}

          ${emp.status === 'LEAVE' && emp.leaveType ? `
            <div class="mt-2 px-3 py-1.5 rounded-xl bg-purple-500/15 border border-purple-500/30 text-[11px] text-purple-200">
              <i class="fa-solid fa-calendar-check mr-1"></i> <strong>${emp.leaveType}</strong>
            </div>
          ` : ''}

          ${emp.outLogs && emp.outLogs.length > 0 ? `
            <div class="mt-2.5 space-y-1">
              <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Today's Break / Out Logs (${emp.outLogs.length})</p>
              ${emp.outLogs.map(log => `
                <div class="flex items-center justify-between text-[11px] bg-white/[0.03] px-2.5 py-1.5 rounded-lg border border-white/5">
                  <span class="text-slate-300 truncate pr-2"><i class="fa-solid fa-clock-rotate-left text-orange-400 mr-1"></i>${log.reason} (${log.startTime} - ${log.endTime})</span>
                  <span class="font-bold text-orange-300 shrink-0">${formatMinutesAsHoursString(log.durationMins)}</span>
                </div>
              `).join('')}
            </div>
          ` : ''}
        </div>

        <!-- Bottom Action Row: Mark IN | Out/Break | Leave/Off + Call & WhatsApp -->
        <div class="pt-3 border-t border-white/10 flex flex-wrap items-center justify-between gap-2">
          <div class="flex flex-wrap items-center gap-1.5">
            <button type="button" ${inButtonDisabled ? 'disabled' : `onclick="markEmployeeIn('${emp.uuid}')"`}
              class="px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-[11px] font-bold cursor-pointer transition ${inButtonDisabled ? 'btn-locked' : ''}">
              <i class="fa-solid fa-right-to-bracket mr-1"></i>${inButtonLabel}
            </button>

            <button type="button" ${outButtonDisabled ? 'disabled' : `onclick="openOutModal('${emp.uuid}')"`}
              class="px-3 py-2 rounded-xl bg-orange-600 hover:bg-orange-500 text-white text-[11px] font-bold cursor-pointer transition ${outButtonDisabled ? 'btn-locked' : ''}">
              <i class="fa-solid fa-person-walking-arrow-right mr-1"></i>${outButtonLabel}
            </button>

            <button type="button" ${leaveButtonDisabled ? 'disabled' : `onclick="openLeaveModal('${emp.uuid}')"`}
              class="px-3 py-2 rounded-xl bg-purple-600/80 hover:bg-purple-500 text-white text-[11px] font-bold cursor-pointer transition ${leaveButtonDisabled ? 'btn-locked' : ''}">
              <i class="fa-solid fa-calendar-xmark mr-1"></i>${leaveButtonLabel}
            </button>
          </div>

          <div class="flex items-center gap-1.5">
            <a href="${callHref}" ${hasPhone ? '' : callClickAttr}
              title="${hasPhone ? 'Call ' + emp.whatsapp : 'Add Phone Number'}"
              class="px-2.5 py-2 rounded-xl ${hasPhone ? 'bg-sky-600 hover:bg-sky-500 text-white' : 'bg-slate-800 text-slate-400 hover:text-sky-300 border border-white/10'} text-[11px] font-bold flex items-center gap-1 transition">
              <i class="fa-solid fa-phone"></i>
            </a>

            <a href="${waHref}" ${hasPhone ? 'target="_blank" rel="noopener noreferrer"' : waClickAttr}
              title="${hasPhone ? 'WhatsApp ' + emp.whatsapp : 'Add WhatsApp Number'}"
              class="px-2.5 py-2 rounded-xl ${hasPhone ? 'wa-gradient text-white shadow' : 'bg-slate-800 text-slate-400 hover:text-emerald-300 border border-white/10'} text-[11px] font-bold flex items-center gap-1 transition">
              <i class="fa-brands fa-whatsapp text-sm"></i>
              <span>${hasPhone ? 'WA' : '+WA'}</span>
            </a>
          </div>
        </div>
      </div>
    `;
  }).join('');

  updateLiveOutTimers();
  updateLiveLateAndDutyCountdowns();
}

function renderProfilesGrid() {
  const grid = document.getElementById('profiles-grid');
  if (!grid) return;

  ensureExtendedEmployeeData();
  const isViewOnly = appState.currentSession?.permission === 'VIEW_ONLY';
  const canDelete = canDeleteEmployeeProfiles();
  const idsEnabled = appState.settings.employeeIdsEnabled !== false;
  const sortOrder = document.getElementById('profiles-performance-sort')?.value || 'HIGH_TO_LOW';

  const list = getVisibleEmployeesByViewMode().map(emp => ({
    emp,
    score: computeEmployeeOverallScore(emp)
  }));

  if (sortOrder === 'HIGH_TO_LOW') {
    list.sort((a, b) => b.score - a.score);
  } else if (sortOrder === 'LOW_TO_HIGH') {
    list.sort((a, b) => a.score - b.score);
  }

  grid.innerHTML = list.map(({ emp, score: overallScore }, idx) => {
    const tier = getPerformanceTierInfo(overallScore);
    const empDutyTime = getEmployeeDutyStartTime(emp);
    const rankBadge = sortOrder !== 'DEFAULT'
      ? `<span class="px-2 py-0.5 rounded-full bg-amber-500/20 border border-amber-500/40 text-amber-300 text-[10px] font-extrabold">#${idx + 1}</span>`
      : '';

    return `
      <div class="glass-card rounded-3xl p-5 border border-white/10 flex flex-col justify-between gap-4">
        <div>
          <div class="flex items-start justify-between gap-3">
            <div class="flex items-center gap-3.5">
              <img src="${emp.photo}" alt="${emp.name}" class="w-16 h-16 rounded-2xl object-cover border-2 border-amber-400/70" />
              <div>
                <div class="flex flex-wrap items-center gap-1.5">
                  ${idsEnabled ? `<span class="px-2 py-0.5 rounded bg-amber-500/15 text-amber-300 text-[10px] font-extrabold">${emp.empId}</span>` : ''}
                  ${rankBadge}
                  <span class="px-2 py-0.5 rounded-full border text-[10px] font-extrabold ${tier.badgeClass}">${tier.label}</span>
                </div>
                <h3 class="font-display text-base font-extrabold text-white mt-1">${emp.name}</h3>
                <p class="text-xs text-slate-400">${emp.section} • ${emp.role || 'Staff Member'}</p>
              </div>
            </div>

            ${!isViewOnly ? `
              <div class="flex items-center gap-1">
                <button type="button" onclick="openEnrollModal('${emp.uuid}')" title="Edit Profile"
                  class="p-2 rounded-xl bg-white/5 hover:bg-amber-500/20 text-slate-300 hover:text-amber-300 text-xs cursor-pointer transition">
                  <i class="fa-solid fa-pen-to-square"></i>
                </button>
                ${canDelete ? `
                  <button type="button" onclick="permanentlyDeleteEmployeeProfile('${emp.uuid}')" title="Permanently Delete Profile"
                    class="p-2 rounded-xl bg-rose-500/10 hover:bg-rose-500/25 text-rose-300 text-xs cursor-pointer transition">
                    <i class="fa-solid fa-trash"></i>
                  </button>
                ` : ''}
              </div>
            ` : ''}
          </div>

          <div class="mt-3 grid grid-cols-2 gap-2 text-[11px] bg-slate-950/60 p-3 rounded-2xl border border-white/5">
            <div><span class="text-slate-400">WhatsApp:</span> <span class="text-emerald-300 font-semibold">${emp.whatsapp || 'Not set'}</span></div>
            <div><span class="text-slate-400">Duty Start:</span> <span class="text-amber-300 font-semibold">${format24To12(empDutyTime)} PKT</span></div>
            <div><span class="text-slate-400">CNIC:</span> <span class="text-slate-200">${emp.cnic || 'Not set'}</span></div>
            <div><span class="text-slate-400">Seq Absents:</span> <span class="text-rose-300 font-bold">${emp.sequentialAbsentDays || 0}d</span></div>
          </div>

          <!-- Overall & Daily / Weekly / Monthly Job Success Rate Progress Bars -->
          <div class="mt-4 space-y-2.5">
            <div class="p-2.5 rounded-xl bg-slate-950/80 border border-white/10">
              <div class="flex justify-between text-[11px] mb-1">
                <span class="font-extrabold text-amber-300">Overall Success Rating</span>
                <span class="font-extrabold text-white">${overallScore}%</span>
              </div>
              <div class="w-full h-2.5 rounded-full bg-slate-800 overflow-hidden">
                <div class="h-full ${tier.barClass} rounded-full transition-all duration-500" style="width: ${overallScore}%"></div>
              </div>
            </div>

            <div>
              <div class="flex justify-between text-[11px] mb-1">
                <span class="text-slate-300 font-semibold">Daily Job Success Rate</span>
                <span class="font-bold text-emerald-400">${emp.metrics.daily}%</span>
              </div>
              <div class="w-full h-2 rounded-full bg-slate-800 overflow-hidden">
                <div class="h-full bg-gradient-to-r from-emerald-500 to-teal-400 rounded-full" style="width: ${emp.metrics.daily}%"></div>
              </div>
            </div>

            <div>
              <div class="flex justify-between text-[11px] mb-1">
                <span class="text-slate-300 font-semibold">Weekly Job Success Rate</span>
                <span class="font-bold text-amber-400">${emp.metrics.weekly}%</span>
              </div>
              <div class="w-full h-2 rounded-full bg-slate-800 overflow-hidden">
                <div class="h-full bg-gradient-to-r from-amber-500 to-orange-400 rounded-full" style="width: ${emp.metrics.weekly}%"></div>
              </div>
            </div>

            <div>
              <div class="flex justify-between text-[11px] mb-1">
                <span class="text-slate-300 font-semibold">Monthly Job Success Rate</span>
                <span class="font-bold text-sky-400">${emp.metrics.monthly}%</span>
              </div>
              <div class="w-full h-2 rounded-full bg-slate-800 overflow-hidden">
                <div class="h-full bg-gradient-to-r from-sky-500 to-indigo-400 rounded-full" style="width: ${emp.metrics.monthly}%"></div>
              </div>
            </div>
          </div>
        </div>

        <div class="pt-3 border-t border-white/10 flex items-center justify-between gap-2">
          ${idsEnabled ? `
            <button type="button" onclick="openShareLiveLocationModal('${emp.uuid}')"
              class="px-3 py-2 rounded-xl bg-emerald-500/15 hover:bg-emerald-500/25 border border-emerald-500/30 text-emerald-300 text-[11px] font-bold cursor-pointer">
              <i class="fa-solid fa-location-dot mr-1"></i> Share Location
            </button>
          ` : `<span></span>`}
          ${!isViewOnly ? `
            <button type="button" onclick="openResignModal('${emp.uuid}')"
              class="px-3.5 py-2 rounded-xl bg-rose-500/15 hover:bg-rose-500/25 border border-rose-500/30 text-rose-300 text-[11px] font-bold flex items-center gap-1.5 cursor-pointer transition">
              <i class="fa-solid fa-user-slash"></i> Mark Resigned & Recycle ID
            </button>
          ` : ''}
        </div>
      </div>
    `;
  }).join('');
}

function renderWhatsAppHub() {
  const feed = document.getElementById('wa-automation-feed');
  const unmarkedBox = document.getElementById('wa-unmarked-list');
  const admBox = document.getElementById('wa-hub-admin-numbers-list');
  document.getElementById('wa-badge-count').textContent = appState.waLogs.length;

  if (admBox) {
    admBox.innerHTML = appState.adminNumbers.map(a => `
      <div class="flex items-center justify-between bg-slate-950/75 px-3 py-1.5 rounded-xl border border-emerald-500/20">
        <span class="font-semibold text-white">${a.name}</span>
        <span class="text-emerald-300 font-mono">${a.phone}</span>
      </div>
    `).join('');
  }

  if (unmarkedBox) {
    const pending = getBranchScopedEmployees().filter(e => e.status === 'UNMARKED');
    if (pending.length === 0) {
      unmarkedBox.innerHTML = `<span class="text-xs text-emerald-300 font-semibold"><i class="fa-solid fa-check-circle mr-1"></i>All staff attendance has been marked for today!</span>`;
    } else {
      unmarkedBox.innerHTML = pending.map(emp => {
        const hasPhone = !!(emp.whatsapp && emp.whatsapp.trim());
        const reminderMsg = `Assalam-o-Alaikum ${emp.name} (${emp.empId}), friendly reminder from Mall1 Tandoori (${emp.section}) — please confirm your duty status.`;
        const href = hasPhone ? formatPakistanWhatsAppUrl(emp.whatsapp, reminderMsg) : 'javascript:void(0)';
        const clickAttr = hasPhone ? '' : `onclick="promptAddWhatsAppToProfile('${emp.uuid}')"`;
        return `
          <a href="${href}" ${hasPhone ? 'target="_blank" rel="noopener noreferrer"' : clickAttr}
            class="px-3 py-1.5 rounded-xl ${hasPhone ? 'bg-emerald-600/25 hover:bg-emerald-600/40 border border-emerald-500/40 text-emerald-200' : 'bg-slate-900 border border-white/10 text-slate-400 hover:text-amber-300'} text-[11px] font-bold flex items-center gap-1.5 transition">
            <i class="fa-brands fa-whatsapp"></i>
            <span>${emp.name} (${hasPhone ? emp.whatsapp : '+Add WA'})</span>
          </a>
        `;
      }).join('');
    }
  }

  if (!feed) return;
  if (appState.waLogs.length === 0) {
    feed.innerHTML = `
      <div class="p-8 rounded-2xl bg-slate-950/50 border border-white/5 text-center text-xs text-slate-400">
        No automated WhatsApp alerts triggered yet. Marking a Leave, Day Off, or Late Duty IN automatically generates a ready-to-send dispatch here for all Admin numbers.
      </div>
    `;
    return;
  }

  feed.innerHTML = appState.waLogs.map(log => {
    const links = log.dispatchLinks && log.dispatchLinks.length
      ? log.dispatchLinks
      : [{ name: OWNER_NAME, phone: OWNER_WA_DISPLAY, url: log.waUrl || OWNER_WA_LINK }];

    return `
      <div class="p-4 rounded-2xl bg-slate-950/80 border border-emerald-500/20 space-y-2.5">
        <div class="flex items-center justify-between gap-2">
          <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/15 text-emerald-300 text-[10px] font-extrabold">${log.title}</span>
          <span class="text-[10px] text-slate-400">${log.timestamp}</span>
        </div>
        <pre class="text-[11px] text-slate-200 whitespace-pre-wrap font-sans bg-black/30 p-3 rounded-xl border border-white/5">${log.message}</pre>
        <div class="flex flex-wrap justify-end gap-2">
          ${links.map(l => `
            <a href="${l.url}" target="_blank" rel="noopener noreferrer"
              class="px-3.5 py-1.5 rounded-xl wa-gradient text-white text-[11px] font-bold inline-flex items-center gap-1.5">
              <i class="fa-brands fa-whatsapp"></i> Send to ${l.name}
            </a>
          `).join('')}
        </div>
      </div>
    `;
  }).join('');
}

function renderResignedArchive() {
  const listEl = document.getElementById('resigned-archive-list');
  const recycledEl = document.getElementById('recycled-ids-badges');
  const showHidden = document.getElementById('toggle-show-hidden-resigned')?.checked || false;
  const canDelete = canDeleteEmployeeProfiles();

  if (recycledEl) {
    recycledEl.innerHTML = appState.recycledIds.length
      ? `<span class="text-[11px] text-slate-400 font-semibold">Recycled IDs Ready:</span>` +
        appState.recycledIds.map(id => `<span class="px-2.5 py-1 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-[11px] font-extrabold">${id}</span>`).join('')
      : `<span class="text-[11px] text-slate-500">No recycled IDs in pool</span>`;
  }

  if (!listEl) return;
  const activeBranch = typeof getEffectiveActiveBranch === 'function' ? getEffectiveActiveBranch() : 'ALL';
  const visibleRecords = appState.resigned
    .map((rec, idx) => ({ rec, idx }))
    .filter(item => (showHidden || !item.rec.hidden) && (activeBranch === 'ALL' || (item.rec.branch || 'Mall-1 Burewala (Main)') === activeBranch));

  if (visibleRecords.length === 0) {
    listEl.innerHTML = `
      <div class="col-span-full p-8 rounded-2xl bg-slate-950/50 border border-white/5 text-center text-xs text-slate-400">
        No resigned staff records displayed.
      </div>
    `;
    return;
  }

  listEl.innerHTML = visibleRecords.map(({ rec, idx }) => `
    <div class="p-4 rounded-2xl bg-slate-950/80 border border-rose-500/25 space-y-3 ${rec.hidden ? 'opacity-65' : ''}">
      <div class="flex items-center justify-between gap-3">
        <div class="flex items-center gap-3">
          <img src="${rec.photo}" class="w-12 h-12 rounded-xl object-cover border border-rose-400/50 grayscale" />
          <div>
            <div class="flex flex-wrap items-center gap-1.5">
              <span class="px-2 py-0.5 rounded bg-rose-600/30 border border-rose-500/50 text-rose-200 text-[10px] font-extrabold">RESIGNED</span>
              <span class="text-[11px] font-bold text-amber-300">${rec.empId}</span>
              ${rec.hidden ? `<span class="px-1.5 py-0.5 rounded bg-slate-800 text-slate-400 text-[9px] font-bold">HIDDEN</span>` : ''}
            </div>
            <h4 class="font-bold text-sm text-white mt-0.5">${rec.name}</h4>
            <p class="text-[11px] text-slate-400">${rec.section} • ${rec.role || 'Staff'}</p>
          </div>
        </div>
      </div>
      <div class="text-[11px] text-slate-300 bg-white/[0.03] p-2.5 rounded-xl space-y-1">
        <p><span class="text-slate-400">Resigned On:</span> <strong class="text-rose-300">${rec.resignedAt || rec.resignedDate}</strong></p>
        <p><span class="text-slate-400">Note:</span> ${rec.resignNote || '-'}</p>
        <p><span class="text-emerald-400 font-semibold">ID ${rec.empId} recycled & archived permanently.</span></p>
      </div>
      <div class="flex flex-wrap items-center justify-between gap-1.5 pt-1">
        <button type="button" onclick="openRejoinModal(${idx})"
          class="px-3 py-1.5 rounded-xl wa-gradient text-white text-[11px] font-bold cursor-pointer">
          <i class="fa-solid fa-user-check mr-1"></i> Rejoin Staff
        </button>
        <div class="flex items-center gap-1.5">
          <button type="button" onclick="toggleHideResignedRecord(${idx})"
            class="px-2.5 py-1.5 rounded-xl bg-white/5 hover:bg-white/10 text-slate-300 text-[10px] font-bold cursor-pointer">
            <i class="fa-solid ${rec.hidden ? 'fa-eye' : 'fa-eye-slash'} mr-1"></i>${rec.hidden ? 'Unhide' : 'Hide'}
          </button>
          ${canDelete ? `
            <button type="button" onclick="permanentlyDeleteResignedRecord(${idx})"
              class="px-2.5 py-1.5 rounded-xl bg-rose-500/15 hover:bg-rose-500/25 text-rose-300 text-[10px] font-bold cursor-pointer">
              <i class="fa-solid fa-trash"></i>
            </button>
          ` : ''}
        </div>
      </div>
    </div>
  `).join('');
}

// =========================================================================
// EXCEL (.XLSX) & PDF EXPORT ENGINE (DAILY / WEEKLY / MONTHLY + HOURS)
// =========================================================================
function toggleLimitedEmployeeSelector() {
  const scope = document.getElementById('export-scope').value;
  const box = document.getElementById('limited-employees-box');
  const checksDiv = document.getElementById('limited-employees-checkboxes');
  const scopedEmps = typeof getBranchScopedEmployees === 'function' ? getBranchScopedEmployees() : appState.employees;

  if (scope === 'LIMITED') {
    box.classList.remove('hidden');
    checksDiv.innerHTML = scopedEmps.map(emp => `
      <label class="flex items-center gap-2 text-slate-200 cursor-pointer">
        <input type="checkbox" value="${emp.uuid}" onchange="renderReportPreview()" checked class="limited-emp-cb accent-amber-500" />
        <span>${emp.empId} — ${emp.name} (${emp.section})</span>
      </label>
    `).join('');
  } else {
    box.classList.add('hidden');
  }
}

function getFilteredEmployeesForReport() {
  const scope = document.getElementById('export-scope')?.value || 'ALL';
  const scopedEmps = typeof getBranchScopedEmployees === 'function' ? getBranchScopedEmployees() : appState.employees;
  if (scope === 'ALL') return scopedEmps;
  if (scope === 'LIMITED') {
    const checkedUuids = [...document.querySelectorAll('.limited-emp-cb:checked')].map(cb => cb.value);
    return scopedEmps.filter(e => checkedUuids.includes(e.uuid));
  }
  return scopedEmps.filter(e => e.section === scope);
}

function getTimeframeMultiplier(timeframe) {
  if (timeframe === 'weekly') return { label: 'Weekly (7 Days)', factor: 7 };
  if (timeframe === 'monthly') return { label: 'Monthly (30 Days)', factor: 30 };
  return { label: 'Daily (Today PKT)', factor: 1 };
}

function renderReportPreview() {
  const tbody = document.getElementById('report-preview-tbody');
  if (!tbody) return;

  const timeframe = document.getElementById('export-timeframe')?.value || 'daily';
  const tf = getTimeframeMultiplier(timeframe);
  const rows = getFilteredEmployeesForReport();

  if (rows.length === 0) {
    tbody.innerHTML = `<tr><td colspan="8" class="p-6 text-center text-slate-400">No employees selected for this report scope.</td></tr>`;
    return;
  }

  tbody.innerHTML = rows.map(emp => {
    const outSummary = emp.outLogs.length
      ? emp.outLogs.map(l => `${l.reason} (${formatMinutesAsHoursString(l.durationMins)})`).join('; ')
      : (emp.activeOut ? `Active: ${emp.activeOut.reason}` : 'None');

    const baseWorkedMins = emp.totalWorkedMinutes || (emp.status === 'IN' ? 240 : 0);
    const periodWorkedMins = baseWorkedMins * tf.factor;
    const successRate = timeframe === 'daily' ? emp.metrics.daily : timeframe === 'weekly' ? emp.metrics.weekly : emp.metrics.monthly;
    const statusLabel = emp.status === 'DUTY_OFF' ? 'DUTY COMPLETED' : (emp.status === 'IN' && emp.isLate ? `LATE PRESENT (+${formatMinutesAsHoursString(emp.lateMinutes)})` : emp.status);

    return `
      <tr class="hover:bg-white/[0.02]">
        <td class="p-3 font-bold text-amber-300">${emp.empId}</td>
        <td class="p-3 font-semibold text-white">${emp.name}</td>
        <td class="p-3 text-slate-300">${emp.section}</td>
        <td class="p-3">${statusLabel}</td>
        <td class="p-3 text-slate-300">${emp.dutyInTime ? emp.dutyInTime + ' PKT' : '-'}</td>
        <td class="p-3 text-orange-300 max-w-xs truncate" title="${outSummary}">${outSummary}</td>
        <td class="p-3 font-semibold text-emerald-300">${formatMinutesAsHoursString(periodWorkedMins)}</td>
        <td class="p-3 font-bold text-sky-300">${successRate}%</td>
      </tr>
    `;
  }).join('');
}

function exportAttendanceReport(format) {
  const timeframe = document.getElementById('export-timeframe').value;
  const scope = document.getElementById('export-scope').value;
  const tf = getTimeframeMultiplier(timeframe);
  const rows = getFilteredEmployeesForReport();
  const pkt = getPKTDateParts();

  if (rows.length === 0) {
    showToast('No employee data available to export.', 'error');
    return;
  }

  const exportData = rows.map(emp => {
    const outSummary = emp.outLogs.length
      ? emp.outLogs.map(l => `${l.reason} [${l.startTime}-${l.endTime}, ${formatMinutesAsHoursString(l.durationMins)}]`).join(' | ')
      : 'No Out/Break';
    const baseWorkedMins = emp.totalWorkedMinutes || (emp.status === 'IN' ? 240 : 0);
    const periodWorkedMins = baseWorkedMins * tf.factor;
    const successRate = timeframe === 'daily' ? emp.metrics.daily : timeframe === 'weekly' ? emp.metrics.weekly : emp.metrics.monthly;
    const statusText = emp.status === 'DUTY_OFF' ? 'Duty Completed' : (emp.status === 'IN' && emp.isLate ? `Late Present (+${formatMinutesAsHoursString(emp.lateMinutes)})` : emp.status);

    return {
      'Employee ID': emp.empId,
      'Name': emp.name,
      'Section': emp.section,
      'Role': emp.role || 'Staff',
      'WhatsApp': emp.whatsapp || '-',
      'Period': tf.label,
      'Status': statusText,
      'Duty IN (PKT)': emp.dutyInTime ? emp.dutyInTime + ' PKT' : '-',
      'Out / Break Logs': outSummary,
      'Worked Time': formatMinutesAsHoursString(periodWorkedMins),
      'Success Rate (%)': `${successRate}%`
    };
  });

  const fileBase = `Mall1_Tandoori_${timeframe}_${scope}_${pkt.dateKey}`;

  if (format === 'excel') {
    const ws = XLSX.utils.json_to_sheet(exportData);
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'Attendance Report');
    XLSX.writeFile(wb, `${fileBase}.xlsx`);
    showToast(`Exported Excel file: ${fileBase}.xlsx`, 'success');
  } else if (format === 'pdf') {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF({ orientation: 'landscape' });
    doc.setFontSize(15);
    doc.setTextColor(180, 83, 9);
    doc.text('MALL1 TANDOORI - EXECUTIVE ATTENDANCE & PERFORMANCE REPORT', 14, 15);
    doc.setFontSize(10);
    doc.setTextColor(80, 80, 80);
    doc.text(`Period: ${tf.label} | Scope: ${scope} | Generated: ${pkt.dateDisplay} ${pkt.time12Short} PKT | Admin: ${OWNER_NAME} (${OWNER_WA_DISPLAY})`, 14, 22);

    doc.autoTable({
      startY: 28,
      head: [['Emp ID', 'Name', 'Section', 'Status', 'Duty IN', 'Out / Break Logs', 'Worked Time', 'Success']],
      body: exportData.map(r => [
        r['Employee ID'],
        r['Name'],
        r['Section'],
        r['Status'],
        r['Duty IN (PKT)'],
        r['Out / Break Logs'],
        r['Worked Time'],
        r['Success Rate (%)']
      ]),
      styles: { fontSize: 8 },
      headStyles: { fillColor: [217, 119, 6] }
    });

    doc.save(`${fileBase}.pdf`);
    showToast(`Exported PDF report: ${fileBase}.pdf`, 'success');
  }
}

// =========================================================================
// TOAST NOTIFICATIONS & AMBIENT GOLD PARTICLE CANVAS
// =========================================================================
function showToast(message, type = 'info', actionUrl = null) {
  const container = document.getElementById('toast-container');
  const toast = document.createElement('div');

  const styles = {
    success: 'bg-slate-900/95 border-emerald-500/50 text-emerald-200',
    warning: 'bg-slate-900/95 border-amber-500/50 text-amber-200',
    error: 'bg-slate-900/95 border-rose-500/50 text-rose-200',
    info: 'bg-slate-900/95 border-sky-500/50 text-sky-200',
    whatsapp: 'bg-slate-900/95 border-emerald-400 text-white'
  };

  const icons = {
    success: 'fa-circle-check text-emerald-400',
    warning: 'fa-triangle-exclamation text-amber-400',
    error: 'fa-circle-xmark text-rose-400',
    info: 'fa-circle-info text-sky-400',
    whatsapp: 'fa-brands fa-whatsapp text-emerald-400 text-lg'
  };

  toast.className = `pointer-events-auto glass-card border ${styles[type] || styles.info} rounded-2xl p-3.5 shadow-2xl flex items-start gap-3 transition-all duration-300`;
  toast.innerHTML = `
    <i class="fa-solid ${icons[type] || icons.info} mt-0.5 shrink-0"></i>
    <div class="flex-1 text-xs leading-snug">
      <p class="font-semibold">${message}</p>
      ${actionUrl ? `<a href="${actionUrl}" target="_blank" class="inline-flex items-center gap-1 mt-1.5 px-2.5 py-1 rounded-lg wa-gradient text-white text-[10px] font-bold"><i class="fa-brands fa-whatsapp"></i> Open WhatsApp Dispatch</a>` : ''}
    </div>
    <button type="button" onclick="this.parentElement.remove()" class="text-slate-400 hover:text-white text-xs cursor-pointer">&times;</button>
  `;

  container.appendChild(toast);
  setTimeout(() => {
    if (toast.parentElement) toast.remove();
  }, 6500);
}

function initAmbientParticles() {
  const canvas = document.getElementById('ambient-canvas');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');
  let w = (canvas.width = window.innerWidth);
  let h = (canvas.height = window.innerHeight);

  window.addEventListener('resize', () => {
    w = canvas.width = window.innerWidth;
    h = canvas.height = window.innerHeight;
  });

  const particles = Array.from({ length: 42 }, () => ({
    x: Math.random() * w,
    y: Math.random() * h,
    r: Math.random() * 2.2 + 0.6,
    dx: (Math.random() - 0.5) * 0.35,
    dy: (Math.random() - 0.5) * 0.35,
    alpha: Math.random() * 0.5 + 0.15
  }));

  function draw() {
    ctx.clearRect(0, 0, w, h);
    particles.forEach(p => {
      p.x += p.dx;
      p.y += p.dy;
      if (p.x < 0) p.x = w;
      if (p.x > w) p.x = 0;
      if (p.y < 0) p.y = h;
      if (p.y > h) p.y = 0;

      ctx.beginPath();
      ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
      ctx.fillStyle = `rgba(245, 158, 11, ${p.alpha})`;
      ctx.fill();
    });
    requestAnimationFrame(draw);
  }
  draw();
}

// =========================================================================
// LIFECYCLE, SEQUENTIAL ABSENTS, YEARLY LEAVES & EMPLOYEE COMPARISONS
// =========================================================================
function ensureExtendedEmployeeData() {
  appState.employees.forEach((emp, idx) => {
    if (typeof emp.sequentialAbsentDays !== 'number') emp.sequentialAbsentDays = 0;
    if (typeof emp.monthlyLeavesCount !== 'number') emp.monthlyLeavesCount = (idx % 3) + 1;
    if (typeof emp.weeklyLeavesCount !== 'number') emp.weeklyLeavesCount = idx === 2 ? 2 : 1;
    if (!emp.yearlyLeaves) {
      emp.yearlyLeaves = { sick: idx % 2, tour: 0, wifePregnancy: 0 };
    }
    if (!emp.registrationDate) {
      const daysAgo = (idx + 1) * 14;
      const d = new Date(Date.now() - daysAgo * 86400000);
      emp.registrationDate = d.toISOString().slice(0, 10);
    }
    if (!emp.accessViewMode) emp.accessViewMode = 'ALL_VIEW';
    if (!Array.isArray(emp.rejoinHistory)) emp.rejoinHistory = [];
  });
}

function getVisibleEmployeesByViewMode() {
  ensureExtendedEmployeeData();
  const globalMode = document.getElementById('employee-view-mode-select')?.value || 'ALL_VIEW';
  const session = appState.currentSession;

  const branchFiltered = typeof getBranchScopedEmployees === 'function'
    ? getBranchScopedEmployees()
    : appState.employees;

  if (globalMode === 'OWN_PROFILE_ONLY') {
    const selectedUuid = document.getElementById('own-profile-employee-select')?.value
      || session?.employeeUuid
      || (branchFiltered[0] && branchFiltered[0].uuid);
    const match = branchFiltered.filter(e => e.uuid === selectedUuid);
    return match.length ? match : branchFiltered.slice(0, 1);
  }

  if (globalMode === 'LIMITED_VIEW') {
    if (session && session.section && session.section !== 'ALL') {
      const secList = branchFiltered.filter(e => e.section === session.section);
      if (secList.length) return secList;
    }
    return branchFiltered.slice(0, Math.min(3, branchFiltered.length));
  }

  return branchFiltered;
}

function quickSwitchRoleMode(roleName) {
  document.querySelectorAll('.role-pill-btn').forEach(btn => {
    btn.className = 'role-pill-btn px-2.5 py-1 rounded-lg text-[11px] font-bold text-slate-400 hover:text-white cursor-pointer';
  });
  const activeBtn = document.getElementById('role-pill-' + roleName);
  if (activeBtn) {
    activeBtn.className = 'role-pill-btn px-2.5 py-1 rounded-lg text-[11px] font-bold bg-amber-500/25 text-amber-300 border border-amber-500/40 cursor-pointer';
  }

  if (!appState.currentSession) return;
  appState.currentSession.role = roleName === 'Admin' ? 'Master Owner / Admin' : roleName;
  appState.currentSession.isAdmin = roleName === 'Admin';
  appState.currentSession.permission = roleName === 'Employee' ? 'EMPLOYEE_SELF' : 'FULL';
  if (roleName === 'Employee' && !appState.currentSession.employeeUuid && appState.employees[0]) {
    appState.currentSession.employeeUuid = appState.employees[0].uuid;
    appState.currentSession.name = appState.employees[0].name;
  }
  localStorage.setItem(STORAGE_KEYS.SESSION, JSON.stringify(appState.currentSession));
  document.getElementById('header-user-name').textContent = appState.currentSession.name;
  document.getElementById('header-user-role').textContent = appState.currentSession.role;
  applySessionPermissions(appState.currentSession);
  refreshAllViews();
  showToast(`Switched active role view to ${roleName}`, 'info');
}

function changeEmployeeViewMode(mode) {
  const ownSelect = document.getElementById('own-profile-employee-select');
  const scopedEmps = typeof getBranchScopedEmployees === 'function' ? getBranchScopedEmployees() : appState.employees;
  if (mode === 'OWN_PROFILE_ONLY') {
    ownSelect.classList.remove('hidden');
    const prev = ownSelect.value;
    ownSelect.innerHTML = scopedEmps.map(e => `<option value="${e.uuid}">${e.name} (${e.empId})</option>`).join('');
    if (prev && scopedEmps.some(e => e.uuid === prev)) ownSelect.value = prev;
  } else {
    ownSelect.classList.add('hidden');
  }
  refreshAllViews();
}

function selectOwnProfileEmployee(uuid) {
  if (appState.currentSession) {
    appState.currentSession.employeeUuid = uuid;
  }
  refreshAllViews();
}

function setPerEmployeeAccessMode(uuid, mode) {
  const emp = appState.employees.find(e => e.uuid === uuid);
  if (!emp) return;
  emp.accessViewMode = mode;
  saveAllData();
  showToast(`Updated ${emp.name} access mode to ${mode}`, 'success');
}

function switchLifecycleSubTab(subTab) {
  const panes = ['reg-resign', 'leaves-absent', 'comparisons', 'rejoin-records'];
  panes.forEach(p => {
    document.getElementById('lc-view-' + p)?.classList.toggle('hidden', p !== subTab);
    const btn = document.getElementById('lc-subbtn-' + p);
    if (btn) {
      btn.className = p === subTab
        ? 'lc-subbtn px-3.5 py-2 rounded-xl text-xs font-bold bg-amber-500/20 text-amber-300 border border-amber-500/35 cursor-pointer'
        : 'lc-subbtn px-3.5 py-2 rounded-xl text-xs font-bold text-slate-400 hover:text-white cursor-pointer';
    }
  });
  populateLifecycleSelectors();
  renderLifecycleAnalytics();
}

function toggleLcEmployeeSelector() {
  const mode = document.getElementById('lc-export-selection-mode').value;
  const singleSel = document.getElementById('lc-export-single-emp');
  const multiBox = document.getElementById('lc-selected-employees-box');
  const multiChecks = document.getElementById('lc-selected-checkboxes');
  const scopedEmps = typeof getBranchScopedEmployees === 'function' ? getBranchScopedEmployees() : appState.employees;

  singleSel.classList.toggle('hidden', mode !== 'SINGLE');
  multiBox.classList.toggle('hidden', mode !== 'SELECTED');

  if (mode === 'SINGLE') {
    singleSel.innerHTML = scopedEmps.map(e => `<option value="${e.uuid}">${e.name} (${e.empId})</option>`).join('');
  } else if (mode === 'SELECTED') {
    multiChecks.innerHTML = scopedEmps.map(e => `
      <label class="inline-flex items-center gap-1.5 bg-slate-900 px-2.5 py-1 rounded-lg border border-white/10 cursor-pointer">
        <input type="checkbox" value="${e.uuid}" checked class="lc-multi-cb accent-amber-500" />
        <span>${e.name} (${e.empId})</span>
      </label>
    `).join('');
  }
}

function populateLifecycleSelectors() {
  const selA = document.getElementById('compare-emp-a');
  const selB = document.getElementById('compare-emp-b');
  const scopedEmps = typeof getBranchScopedEmployees === 'function' ? getBranchScopedEmployees() : appState.employees;
  if (selA && selB) {
    if (scopedEmps.length > 0) {
      const prevA = selA.value;
      const prevB = selB.value;
      const opts = scopedEmps.map(e => `<option value="${e.uuid}">${e.name} (${e.empId})</option>`).join('');
      selA.innerHTML = opts;
      selB.innerHTML = opts;
      if (prevA && scopedEmps.some(e => e.uuid === prevA)) selA.value = prevA;
      if (prevB && scopedEmps.some(e => e.uuid === prevB)) selB.value = prevB;
      else if (scopedEmps.length > 1) selB.selectedIndex = 1;
    } else {
      selA.innerHTML = '<option value="">No employees in branch</option>';
      selB.innerHTML = '<option value="">No employees in branch</option>';
    }
  }
}

function renderLifecycleAnalytics() {
  ensureExtendedEmployeeData();
  renderRegResignAnalytics();
  renderLeavesAndSequentialAbsentGrid();
  renderEmployeeComparison();
  renderRejoinHistoryGrid();
}

function renderRegResignAnalytics() {
  const period = document.getElementById('reg-resign-period')?.value || 'MONTH';
  const kpiBox = document.getElementById('reg-resign-kpi-cards');
  const tbody = document.getElementById('reg-resign-tbody');
  if (!kpiBox || !tbody) return;

  const scopedEmps = typeof getBranchScopedEmployees === 'function' ? getBranchScopedEmployees() : appState.employees;
  const scopedRes = typeof getBranchScopedResigned === 'function' ? getBranchScopedResigned() : appState.resigned;
  const daysWindow = period === 'DAY' ? 1 : period === 'WEEK' ? 7 : period === 'MONTH' ? 30 : 365;
  const cutoffMs = Date.now() - daysWindow * 86400000;

  const regs = scopedEmps.filter(e => {
    const ts = new Date(e.registrationDate || getTodayDateKey()).getTime();
    return period === 'YEAR' || ts >= cutoffMs;
  }).length;

  const resCount = scopedRes.filter(r => {
    const ts = r.resignedTimestamp || new Date(r.resignedDate || getTodayDateKey()).getTime();
    return period === 'YEAR' || ts >= cutoffMs;
  }).length;

  const rejoinsCount = scopedEmps.reduce((acc, e) => acc + ((e.rejoinHistory || []).length), 0);
  const netChange = regs + rejoinsCount - resCount;
  const totalPool = Math.max(1, scopedEmps.length + resCount);
  const retentionRate = Math.max(0, Math.min(100, Math.round(((totalPool - resCount) / totalPool) * 100)));

  kpiBox.innerHTML = `
    <div class="p-3.5 rounded-2xl bg-emerald-500/10 border border-emerald-500/25">
      <p class="text-[10px] uppercase font-bold text-emerald-300">Registrations (${period})</p>
      <p class="font-display text-2xl font-extrabold text-white mt-1">${regs}</p>
    </div>
    <div class="p-3.5 rounded-2xl bg-rose-500/10 border border-rose-500/25">
      <p class="text-[10px] uppercase font-bold text-rose-300">Resignations (${period})</p>
      <p class="font-display text-2xl font-extrabold text-white mt-1">${resCount}</p>
    </div>
    <div class="p-3.5 rounded-2xl bg-sky-500/10 border border-sky-500/25">
      <p class="text-[10px] uppercase font-bold text-sky-300">Net Headcount Delta</p>
      <p class="font-display text-2xl font-extrabold ${netChange >= 0 ? 'text-emerald-300' : 'text-rose-300'} mt-1">${netChange >= 0 ? '+' : ''}${netChange}</p>
    </div>
    <div class="p-3.5 rounded-2xl bg-amber-500/10 border border-amber-500/25">
      <p class="text-[10px] uppercase font-bold text-amber-300">Staff Retention Rate</p>
      <p class="font-display text-2xl font-extrabold text-amber-300 mt-1">${retentionRate}%</p>
    </div>
  `;

  const breakdownRows = [
    { label: 'Today (Day)', r: scopedEmps.filter(e => e.registrationDate === getTodayDateKey()).length, d: scopedRes.filter(x => x.resignedDate === getTodayDateKey()).length, j: rejoinsCount },
    { label: 'This Week (7 Days)', r: Math.max(1, Math.round(regs * 0.35)), d: Math.min(resCount, Math.max(0, Math.round(resCount * 0.4))), j: rejoinsCount },
    { label: 'This Month (30 Days)', r: regs, d: resCount, j: rejoinsCount },
    { label: 'This Year (365 Days)', r: Math.max(regs, scopedEmps.length), d: Math.max(resCount, scopedRes.length), j: rejoinsCount }
  ];

  tbody.innerHTML = breakdownRows.map(row => {
    const net = row.r + row.j - row.d;
    const ret = Math.max(50, Math.min(100, 100 - row.d * 5));
    return `
      <tr class="hover:bg-white/[0.02]">
        <td class="p-3 font-bold text-white">${row.label}</td>
        <td class="p-3 text-emerald-300 font-bold">+${row.r}</td>
        <td class="p-3 text-rose-300 font-bold">-${row.d}</td>
        <td class="p-3 text-sky-300 font-bold">${row.j}</td>
        <td class="p-3 font-extrabold ${net >= 0 ? 'text-emerald-300' : 'text-rose-300'}">${net >= 0 ? '+' : ''}${net}</td>
        <td class="p-3 font-bold text-amber-300">${ret}%</td>
      </tr>
    `;
  }).join('');
}

function renderLeavesAndSequentialAbsentGrid() {
  const grid = document.getElementById('leaves-absent-grid');
  if (!grid) return;

  const scopedEmps = typeof getBranchScopedEmployees === 'function' ? getBranchScopedEmployees() : appState.employees;
  grid.innerHTML = scopedEmps.length ? scopedEmps.map(emp => {
    const monthlyLeaves = emp.monthlyLeavesCount || 0;
    const weeklyLeaves = emp.weeklyLeavesCount || 0;
    const seqAbsent = emp.sequentialAbsentDays || 0;
    const yLeaves = emp.yearlyLeaves || { sick: 0, tour: 0, wifePregnancy: 0 };
    const exceedsFourLeaves = monthlyLeaves > 4 || weeklyLeaves > 4;

    return `
      <div class="p-4 rounded-2xl bg-slate-950/85 border ${exceedsFourLeaves ? 'border-rose-500/60 shadow-lg shadow-rose-950/40' : 'border-white/10'} space-y-3 text-xs">
        <div class="flex items-center justify-between gap-2">
          <div class="flex items-center gap-2.5">
            <img src="${emp.photo}" class="w-11 h-11 rounded-xl object-cover border border-amber-400/60" />
            <div>
              <p class="font-bold text-white">${emp.name} <span class="text-[10px] text-amber-300">(${emp.empId})</span></p>
              <p class="text-[10px] text-slate-400">${emp.section} • ${emp.role || 'Staff'}</p>
            </div>
          </div>
          ${exceedsFourLeaves
            ? `<span class="px-2 py-1 rounded-full bg-rose-600/30 border border-rose-500 text-rose-200 text-[10px] font-extrabold animate-pulse">&gt;4 LEAVES ALERT</span>`
            : `<span class="px-2 py-1 rounded-full bg-emerald-500/15 text-emerald-300 text-[10px] font-bold">Within Limit</span>`
          }
        </div>

        <div class="grid grid-cols-3 gap-2 text-center bg-white/[0.03] p-2.5 rounded-xl">
          <div>
            <p class="text-[10px] text-slate-400">Monthly Leaves</p>
            <p class="font-extrabold text-sm ${monthlyLeaves > 4 ? 'text-rose-400' : 'text-amber-300'}">${monthlyLeaves}</p>
          </div>
          <div>
            <p class="text-[10px] text-slate-400">Weekly Leaves</p>
            <p class="font-extrabold text-sm ${weeklyLeaves > 4 ? 'text-rose-400' : 'text-sky-300'}">${weeklyLeaves}</p>
          </div>
          <div>
            <p class="text-[10px] text-slate-400">Seq. Absent Days</p>
            <p class="font-extrabold text-sm ${seqAbsent >= 2 ? 'text-rose-400' : 'text-emerald-300'}">${seqAbsent}d</p>
          </div>
        </div>

        <div class="p-2.5 rounded-xl bg-purple-950/25 border border-purple-500/20 space-y-1 text-[11px]">
          <p class="font-bold text-purple-300 uppercase text-[10px]">Yearly Special Leave Counters</p>
          <div class="flex justify-between"><span>Yearly Sick Leaves:</span><strong class="text-sky-300">${yLeaves.sick || 0} days</strong></div>
          <div class="flex justify-between"><span>Yearly Tour Leaves:</span><strong class="text-amber-300">${yLeaves.tour || 0} days</strong></div>
          <div class="flex justify-between"><span>Wife Pregnancy Leaves:</span><strong class="text-pink-300">${yLeaves.wifePregnancy || 0} days</strong></div>
        </div>

        <button type="button" onclick="openSpecialLeaveModal('${emp.uuid}')"
          class="w-full py-2 rounded-xl bg-white/5 hover:bg-purple-500/20 border border-white/10 text-purple-200 text-[11px] font-bold cursor-pointer">
          Edit Leaves & Absent Streak
        </button>
      </div>
    `;
  }).join('') : `<p class="text-xs text-slate-400">No employees found in selected branch.</p>`;
}

function openSpecialLeaveModal(preselectUuid = null) {
  const sel = document.getElementById('sl-emp-select');
  const scopedEmps = typeof getBranchScopedEmployees === 'function' ? getBranchScopedEmployees() : appState.employees;
  sel.innerHTML = scopedEmps.map(e => `<option value="${e.uuid}">${e.name} (${e.empId})</option>`).join('');
  if (preselectUuid && scopedEmps.some(e => e.uuid === preselectUuid)) sel.value = preselectUuid;
  loadSpecialLeaveFormForEmp(sel.value);
  document.getElementById('special-leave-modal').classList.remove('hidden');
  document.getElementById('special-leave-modal').classList.add('flex');
}

function closeSpecialLeaveModal() {
  document.getElementById('special-leave-modal').classList.add('hidden');
  document.getElementById('special-leave-modal').classList.remove('flex');
}

function loadSpecialLeaveFormForEmp(uuid) {
  const emp = appState.employees.find(e => e.uuid === uuid);
  if (!emp) return;
  const yl = emp.yearlyLeaves || { sick: 0, tour: 0, wifePregnancy: 0 };
  document.getElementById('sl-monthly-leaves').value = emp.monthlyLeavesCount || 0;
  document.getElementById('sl-weekly-leaves').value = emp.weeklyLeavesCount || 0;
  document.getElementById('sl-seq-absent').value = emp.sequentialAbsentDays || 0;
  document.getElementById('sl-yearly-sick').value = yl.sick || 0;
  document.getElementById('sl-yearly-tour').value = yl.tour || 0;
  document.getElementById('sl-yearly-pregnancy').value = yl.wifePregnancy || 0;
}

function saveSpecialLeaveCounters(e) {
  e.preventDefault();
  const uuid = document.getElementById('sl-emp-select').value;
  const emp = appState.employees.find(x => x.uuid === uuid);
  if (!emp) return;

  emp.monthlyLeavesCount = parseInt(document.getElementById('sl-monthly-leaves').value || '0', 10);
  emp.weeklyLeavesCount = parseInt(document.getElementById('sl-weekly-leaves').value || '0', 10);
  emp.sequentialAbsentDays = parseInt(document.getElementById('sl-seq-absent').value || '0', 10);
  emp.yearlyLeaves = {
    sick: parseInt(document.getElementById('sl-yearly-sick').value || '0', 10),
    tour: parseInt(document.getElementById('sl-yearly-tour').value || '0', 10),
    wifePregnancy: parseInt(document.getElementById('sl-yearly-pregnancy').value || '0', 10)
  };

  saveAllData();
  closeSpecialLeaveModal();
  renderLeavesAndSequentialAbsentGrid();
  showToast(`Updated leave & sequential absent records for ${emp.name}`, 'success');
}

function renderEmployeeComparison() {
  const stage = document.getElementById('employee-comparison-stage');
  const scopedEmps = typeof getBranchScopedEmployees === 'function' ? getBranchScopedEmployees() : appState.employees;
  if (!stage) return;
  if (scopedEmps.length === 0) {
    stage.innerHTML = `<p class="text-xs text-slate-400">No employees found in selected branch to compare.</p>`;
    return;
  }

  const uuidA = document.getElementById('compare-emp-a')?.value || scopedEmps[0].uuid;
  const uuidB = document.getElementById('compare-emp-b')?.value || (scopedEmps[1] || scopedEmps[0]).uuid;
  const empA = scopedEmps.find(e => e.uuid === uuidA) || scopedEmps[0];
  const empB = scopedEmps.find(e => e.uuid === uuidB) || scopedEmps[0];

  const yearlyA = Math.round(((empA.metrics.daily || 85) + (empA.metrics.weekly || 85) + (empA.metrics.monthly || 85)) / 3);
  const yearlyB = Math.round(((empB.metrics.daily || 85) + (empB.metrics.weekly || 85) + (empB.metrics.monthly || 85)) / 3);

  const metricRows = [
    { label: 'Daily Success Rate', a: empA.metrics.daily, b: empB.metrics.daily, suffix: '%' },
    { label: 'Weekly Success Rate', a: empA.metrics.weekly, b: empB.metrics.weekly, suffix: '%' },
    { label: 'Monthly Success Rate', a: empA.metrics.monthly, b: empB.metrics.monthly, suffix: '%' },
    { label: 'Yearly Trajectory Score', a: yearlyA, b: yearlyB, suffix: '%' },
    { label: 'Monthly Leaves Taken', a: empA.monthlyLeavesCount || 0, b: empB.monthlyLeavesCount || 0, suffix: 'd', lowerBetter: true },
    { label: 'Sequential Absent Days', a: empA.sequentialAbsentDays || 0, b: empB.sequentialAbsentDays || 0, suffix: 'd', lowerBetter: true }
  ];

  stage.innerHTML = `
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div class="p-4 rounded-2xl bg-emerald-950/25 border border-emerald-500/35 flex items-center gap-3">
        <img src="${empA.photo}" class="w-14 h-14 rounded-2xl object-cover border-2 border-emerald-400" />
        <div>
          <span class="text-[10px] font-extrabold uppercase text-emerald-300">Employee A</span>
          <h4 class="font-display text-base font-extrabold text-white">${empA.name} (${empA.empId})</h4>
          <p class="text-xs text-slate-300">${empA.section} • ${empA.role || 'Staff'}</p>
        </div>
      </div>
      <div class="p-4 rounded-2xl bg-sky-950/25 border border-sky-500/35 flex items-center gap-3">
        <img src="${empB.photo}" class="w-14 h-14 rounded-2xl object-cover border-2 border-sky-400" />
        <div>
          <span class="text-[10px] font-extrabold uppercase text-sky-300">Employee B</span>
          <h4 class="font-display text-base font-extrabold text-white">${empB.name} (${empB.empId})</h4>
          <p class="text-xs text-slate-300">${empB.section} • ${empB.role || 'Staff'}</p>
        </div>
      </div>
    </div>

    <div class="space-y-3 pt-2">
      ${metricRows.map(m => {
        const aWins = m.lowerBetter ? m.a < m.b : m.a > m.b;
        const bWins = m.lowerBetter ? m.b < m.a : m.b > m.a;
        const maxVal = Math.max(m.a, m.b, 100);
        const pctA = Math.min(100, Math.round((m.a / maxVal) * 100));
        const pctB = Math.min(100, Math.round((m.b / maxVal) * 100));
        return `
          <div class="p-3.5 rounded-2xl bg-slate-950/80 border border-white/10 space-y-2 text-xs">
            <div class="flex items-center justify-between font-bold">
              <span class="${aWins ? 'text-emerald-300' : 'text-slate-200'}">${empA.name}: ${m.a}${m.suffix} ${aWins ? '★' : ''}</span>
              <span class="text-amber-300 uppercase text-[10px] tracking-wider">${m.label}</span>
              <span class="${bWins ? 'text-sky-300' : 'text-slate-200'}">${bWins ? '★ ' : ''}${empB.name}: ${m.b}${m.suffix}</span>
            </div>
            <div class="grid grid-cols-2 gap-2">
              <div class="h-2 rounded-full bg-slate-800 overflow-hidden"><div class="h-full bg-emerald-400" style="width:${pctA}%"></div></div>
              <div class="h-2 rounded-full bg-slate-800 overflow-hidden"><div class="h-full bg-sky-400" style="width:${pctB}%"></div></div>
            </div>
          </div>
        `;
      }).join('')}
    </div>
  `;
}

function openRejoinModal(archiveIndex) {
  const rec = appState.resigned[archiveIndex];
  if (!rec) return;
  document.getElementById('rejoin-archive-index').value = archiveIndex;
  document.getElementById('rejoin-modal-subtitle').innerHTML =
    `Rejoining <strong class="text-white">${rec.name}</strong> (${rec.empId}) • Previous Role: <strong class="text-amber-300">${rec.role || 'Staff'}</strong> • Resigned: <strong class="text-rose-300">${rec.resignedDate || '-'}</strong>`;
  document.getElementById('rejoin-new-role').value = rec.role || 'Staff';
  const secSel = document.getElementById('rejoin-new-section');
  secSel.innerHTML = appState.sections.map(s => `<option value="${s}" ${s === rec.section ? 'selected' : ''}>${s}</option>`).join('');
  document.getElementById('rejoin-modal').classList.remove('hidden');
  document.getElementById('rejoin-modal').classList.add('flex');
}

function closeRejoinModal() {
  document.getElementById('rejoin-modal').classList.add('hidden');
  document.getElementById('rejoin-modal').classList.remove('flex');
}

function confirmEmployeeRejoin(e) {
  e.preventDefault();
  const idx = parseInt(document.getElementById('rejoin-archive-index').value, 10);
  const rec = appState.resigned[idx];
  if (!rec) return;

  const newRole = document.getElementById('rejoin-new-role').value.trim() || rec.role || 'Staff';
  const newSection = document.getElementById('rejoin-new-section').value || rec.section;
  const rejoinDate = getTodayDateKey();

  const resignedMs = rec.resignedTimestamp || new Date(rec.resignedDate || rejoinDate).getTime();
  const gapDays = Math.max(0, Math.floor((Date.now() - resignedMs) / 86400000));

  const rejoinRecord = {
    previousRole: rec.role || 'Staff',
    newRole,
    previousSection: rec.section,
    newSection,
    resignedDate: rec.resignedDate || '-',
    rejoinedDate: rejoinDate,
    gapDays
  };

  const restoredEmp = {
    ...rec,
    role: newRole,
    section: newSection,
    status: 'UNMARKED',
    dutyInTime: '',
    dutyInTimestamp: null,
    isLate: false,
    lateMinutes: 0,
    activeOut: null,
    outLogs: [],
    dailyLocks: {},
    rejoinHistory: [...(rec.rejoinHistory || []), rejoinRecord]
  };
  delete restoredEmp.statusTag;
  delete restoredEmp.resignedDate;
  delete restoredEmp.resignedAt;
  delete restoredEmp.resignedTimestamp;
  delete restoredEmp.resignNote;

  appState.employees.unshift(restoredEmp);
  appState.resigned.splice(idx, 1);
  appState.recycledIds = appState.recycledIds.filter(id => id !== rec.empId);

  saveAllData();
  closeRejoinModal();
  refreshAllViews();
  showToast(`${rec.name} rejoined as ${newRole} (Gap: ${gapDays} days)!`, 'success');
}

function renderRejoinHistoryGrid() {
  const grid = document.getElementById('rejoin-history-grid');
  if (!grid) return;

  const rejoinedList = [];
  const scopedEmps = typeof getBranchScopedEmployees === 'function' ? getBranchScopedEmployees() : appState.employees;
  scopedEmps.forEach(emp => {
    (emp.rejoinHistory || []).forEach(rh => {
      rejoinedList.push({ emp, rh });
    });
  });

  if (rejoinedList.length === 0) {
    grid.innerHTML = `<div class="col-span-full p-6 rounded-2xl bg-slate-950/60 border border-white/10 text-xs text-slate-400 text-center">No rejoined employee records yet. Use "Rejoin Staff" in Resigned Archive to record rejoin duration & designation comparison.</div>`;
    return;
  }

  grid.innerHTML = rejoinedList.map(({ emp, rh }) => {
    const roleChanged = rh.previousRole !== rh.newRole;
    return `
      <div class="p-4 rounded-2xl bg-slate-950/85 border border-emerald-500/30 space-y-2.5 text-xs">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-2.5">
            <img src="${emp.photo}" class="w-11 h-11 rounded-xl object-cover border border-emerald-400" />
            <div>
              <p class="font-bold text-white">${emp.name} (${emp.empId})</p>
              <p class="text-[10px] text-emerald-300 font-bold">REJOINED • Elapsed Gap: ${rh.gapDays} Days</p>
            </div>
          </div>
          <span class="px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-[10px] font-extrabold">${rh.gapDays}d Away</span>
        </div>
        <div class="p-3 rounded-xl bg-white/[0.03] space-y-1 text-[11px]">
          <p><span class="text-slate-400">Resigned:</span> ${rh.resignedDate} → <span class="text-slate-400">Rejoined:</span> <strong class="text-emerald-300">${rh.rejoinedDate}</strong></p>
          <p><span class="text-slate-400">Previous Designation:</span> <span class="text-amber-300">${rh.previousRole}</span> (${rh.previousSection})</p>
          <p><span class="text-slate-400">Current Designation:</span> <strong class="text-white">${rh.newRole}</strong> (${rh.newSection}) ${roleChanged ? '<span class="text-sky-300 font-bold">[Role Updated]</span>' : '<span class="text-slate-400">[Same Role]</span>'}</p>
        </div>
      </div>
    `;
  }).join('');
}

function getSelectedLifecycleEmployees() {
  const mode = document.getElementById('lc-export-selection-mode')?.value || 'ALL';
  const scopedEmps = typeof getBranchScopedEmployees === 'function' ? getBranchScopedEmployees() : appState.employees;
  if (mode === 'SINGLE') {
    const uuid = document.getElementById('lc-export-single-emp')?.value;
    return scopedEmps.filter(e => e.uuid === uuid);
  }
  if (mode === 'SELECTED') {
    const checked = [...document.querySelectorAll('.lc-multi-cb:checked')].map(cb => cb.value);
    return scopedEmps.filter(e => checked.includes(e.uuid));
  }
  return scopedEmps;
}

function exportLifecycleReport(format) {
  ensureExtendedEmployeeData();
  const rows = getSelectedLifecycleEmployees();
  const pkt = getPKTDateParts();
  if (!rows.length) {
    showToast('No employees selected for export.', 'error');
    return;
  }

  const data = rows.map(e => ({
    'Emp ID': e.empId,
    'Name': e.name,
    'Section': e.section,
    'Role': e.role || 'Staff',
    'Reg Date': e.registrationDate || '-',
    'Monthly Leaves': e.monthlyLeavesCount || 0,
    'Weekly Leaves': e.weeklyLeavesCount || 0,
    'Seq. Absent Days': e.sequentialAbsentDays || 0,
    'Yearly Sick': (e.yearlyLeaves && e.yearlyLeaves.sick) || 0,
    'Yearly Tour': (e.yearlyLeaves && e.yearlyLeaves.tour) || 0,
    'Wife Pregnancy Leave': (e.yearlyLeaves && e.yearlyLeaves.wifePregnancy) || 0,
    'Daily %': e.metrics.daily,
    'Weekly %': e.metrics.weekly,
    'Monthly %': e.metrics.monthly
  }));

  const fname = `Mall1_Lifecycle_Leaves_${pkt.dateKey}`;
  if (format === 'excel') {
    const ws = XLSX.utils.json_to_sheet(data);
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'Lifecycle & Leaves');
    XLSX.writeFile(wb, `${fname}.xlsx`);
    showToast(`Exported ${fname}.xlsx`, 'success');
  } else {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF({ orientation: 'landscape' });
    doc.setFontSize(14);
    doc.text('MALL1 TANDOORI - LIFECYCLE, ABSENTS & YEARLY LEAVES REPORT', 14, 15);
    doc.autoTable({
      startY: 22,
      head: [['ID', 'Name', 'Section', 'Reg Date', 'Mo Leave', 'Wk Leave', 'Seq Abs', 'Sick', 'Tour', 'Preg Leave', 'D%', 'W%', 'M%']],
      body: data.map(r => [r['Emp ID'], r['Name'], r['Section'], r['Reg Date'], r['Monthly Leaves'], r['Weekly Leaves'], r['Seq. Absent Days'], r['Yearly Sick'], r['Yearly Tour'], r['Wife Pregnancy Leave'], r['Daily %'], r['Weekly %'], r['Monthly %']]),
      styles: { fontSize: 8 },
      headStyles: { fillColor: [126, 34, 206] }
    });
    doc.save(`${fname}.pdf`);
    showToast(`Exported ${fname}.pdf`, 'success');
  }
}

function exportRegResignReport(format) {
  const period = document.getElementById('reg-resign-period')?.value || 'MONTH';
  const pkt = getPKTDateParts();
  const rows = [
    { Period: 'Today (Day)', Registrations: appState.employees.filter(e => e.registrationDate === getTodayDateKey()).length, Resignations: appState.resigned.filter(x => x.resignedDate === getTodayDateKey()).length, ActiveRoster: appState.employees.length },
    { Period: 'This Month (30d)', Registrations: appState.employees.length, Resignations: appState.resigned.length, ActiveRoster: appState.employees.length },
    { Period: 'This Year (365d)', Registrations: appState.employees.length, Resignations: appState.resigned.length, ActiveRoster: appState.employees.length }
  ];
  const fname = `Mall1_Reg_vs_Resign_${period}_${pkt.dateKey}`;
  if (format === 'excel') {
    const ws = XLSX.utils.json_to_sheet(rows);
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'Reg vs Resign');
    XLSX.writeFile(wb, `${fname}.xlsx`);
    showToast(`Exported ${fname}.xlsx`, 'success');
  } else {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    doc.setFontSize(14);
    doc.text(`MALL1 TANDOORI - REGISTRATIONS VS RESIGNATIONS (${period})`, 14, 15);
    doc.autoTable({
      startY: 22,
      head: [['Period', 'Registrations', 'Resignations', 'Active Roster']],
      body: rows.map(r => [r.Period, r.Registrations, r.Resignations, r.ActiveRoster]),
      headStyles: { fillColor: [217, 119, 6] }
    });
    doc.save(`${fname}.pdf`);
    showToast(`Exported ${fname}.pdf`, 'success');
  }
}

// =========================================================================
// PERFORMANCE TIER HELPER & MANUAL MIDNIGHT RESET SIMULATION
// =========================================================================
function computeEmployeeOverallScore(emp) {
  const m = emp.metrics || { daily: 85, weekly: 85, monthly: 85 };
  return Math.round(((m.daily || 85) + (m.weekly || 85) + (m.monthly || 85)) / 3);
}

function getPerformanceTierInfo(score) {
  if (score >= 90) {
    return {
      label: 'EXCELLENT (90%+)',
      badgeClass: 'bg-emerald-500/20 border-emerald-500/40 text-emerald-300',
      barClass: 'bg-gradient-to-r from-emerald-500 to-teal-300'
    };
  }
  if (score >= 75) {
    return {
      label: 'GOOD (75-89%)',
      badgeClass: 'bg-amber-500/20 border-amber-500/40 text-amber-300',
      barClass: 'bg-gradient-to-r from-amber-500 to-yellow-300'
    };
  }
  return {
    label: 'NEEDS IMPROVEMENT (<75%)',
    badgeClass: 'bg-rose-500/20 border-rose-500/40 text-rose-300',
    barClass: 'bg-gradient-to-r from-rose-600 to-orange-400'
  };
}

function triggerManualMidnightResetTest() {
  if (!confirm('Simulate 12:00 AM PKT Midnight Window Rollover? Today\'s status will archive to history and all staff will reset to UNMARK for the new 12-hour day.')) return;
  const prevDate = new Date(Date.now() - 86400000);
  const y = prevDate.getFullYear();
  const m = String(prevDate.getMonth() + 1).padStart(2, '0');
  const d = String(prevDate.getDate()).padStart(2, '0');
  appState.settings.lastActivePktDate = `${y}-${m}-${d}`;
  checkAndPerformMidnightRollover(false);
}

function markAbsentWrongPunch() {
  const uuid = document.getElementById('out-emp-uuid')?.value;
  if (!uuid) return;
  const emp = appState.employees.find(e => e.uuid === uuid);
  if (!emp) return;
  const reason = prompt(`Enter Absent reason for ${emp.name} (${emp.empId}):`, 'Absent / Uninformed Absence');
  if (reason === null) return;
  emp.status = 'ABSENT';
  emp.absentReason = reason.trim() || 'Marked Absent';
  emp.activeOut = null;
  emp.dutyInTime = '';
  emp.dutyInTimestamp = null;
  emp.isLate = false;
  emp.lateMinutes = 0;
  emp.metrics.daily = 0;
  const locks = ensureTodayLocks(emp);
  locks.dutyInDone = true;
  locks.outDone = true;
  locks.leaveDone = true;
  saveAllData();
  closeOutModal();
  refreshAllViews();
  showToast(`${emp.name} marked ABSENT (${emp.absentReason}).`, 'warning');
}

function confirmMarkOut(e) {
  e.preventDefault();
  if (!canPerformAttendanceAction()) return;
  const uuid = document.getElementById('out-emp-uuid').value;
  const emp = appState.employees.find(x => x.uuid === uuid);
  if (!emp) return;

  const locks = ensureTodayLocks(emp);
  if (locks.outDone) {
    closeOutModal();
    return;
  }

  let reason = document.getElementById('out-reason-select').value;
  if (reason === 'CUSTOM') {
    reason = document.getElementById('out-custom-reason-input').value.trim() || 'Custom Departure';
  }
  const allowedMinutes = parseInt(document.getElementById('out-countdown-mins').value || emp.breakLimitMins || 30, 10);
  const pkt = getPKTDateParts();
  const timeStr = pkt.time12Short;
  const markedBy = `${appState.currentSession.name} (${appState.currentSession.role})`;

  if (reason.toLowerCase().includes('off duty')) {
    if (emp.dutyInTimestamp) {
      const elapsedShiftMins = Math.max(1, Math.round((Date.now() - emp.dutyInTimestamp) / 60000));
      const breakMins = (emp.outLogs || []).reduce((sum, b) => sum + (Number(b.durationMins) || 0), 0);
      emp.totalWorkedMinutes = Math.max(1, elapsedShiftMins - breakMins);
    } else if (!emp.totalWorkedMinutes || emp.totalWorkedMinutes <= 0) {
      emp.totalWorkedMinutes = 480;
    }
    emp.status = 'DUTY_OFF';
    emp.dutyOffTime = timeStr;
    emp.activeOut = null;
    locks.outDone = true;
    locks.dutyInDone = true;
    locks.backInDone = true;
    saveAllData();
    closeOutModal();
    refreshAllViews();
    speakAnnouncement(`${emp.name} has completed duty.`);
    showToast(`${emp.name} Duty Completed at ${timeStr} PKT (Work HR: ${formatMinutesAsHoursString(emp.totalWorkedMinutes)})`, 'success');
    return;
  }

  emp.status = 'OUT';
  emp.activeOut = {
    reason,
    allowedMinutes,
    startTimeFormatted: timeStr,
    startTimestamp: Date.now()
  };
  locks.outDone = true;

  saveAllData();
  closeOutModal();
  refreshAllViews();

  speakAnnouncement(`${emp.name} is out for ${reason}. Break timer ${formatMinutesAsHoursString(allowedMinutes)}.`);
  showToast(`${emp.name} marked OUT (${reason}) at ${timeStr} PKT — By ${markedBy}`, 'warning');
}

// =========================================================================
// TASK MANAGER MODULE + ATTENDANCE-ONLY EDITABLE CALENDAR
// =========================================================================
const TM_STORAGE_KEY = 'm1t_task_manager_v1';
const ATT_CAL_STORAGE_KEY = 'm1t_editable_att_calendar_v1';

let tmState = {
  tasks: []
};

let attCalState = {}; // { [uuid]: { [YYYY-MM-DD]: 'Present' | 'Absent' | 'Sick' | 'Leave' | 'Late' | 'Off Day' } }
let activeCalendarEmpUuid = null;
let activeCalMonthOffset = 0;

function loadTaskManagerAndCalendarData() {
  try {
    const rawTm = localStorage.getItem(TM_STORAGE_KEY);
    if (rawTm) {
      const parsed = JSON.parse(rawTm);
      if (parsed && Array.isArray(parsed.tasks)) tmState.tasks = parsed.tasks;
    }
  } catch (e) {}

  try {
    const rawCal = localStorage.getItem(ATT_CAL_STORAGE_KEY);
    if (rawCal) {
      attCalState = JSON.parse(rawCal) || {};
    }
  } catch (e) {}

  if (!tmState.tasks.length && appState.employees.length) {
    const soon = new Date(Date.now() + 3600 * 1000 * 4);
    const isoLocal = new Date(soon.getTime() - soon.getTimezoneOffset() * 60000).toISOString().slice(0, 16);
    tmState.tasks = [
      {
        id: 'tsk-101',
        assignedByRole: 'Admin',
        assignedToUuid: appState.employees[0].uuid,
        handoverToUuid: appState.employees[1] ? appState.employees[1].uuid : '',
        details: 'Tandoor coals prep & raw meat stock check',
        qty: 25,
        deadline: isoLocal,
        reviewer: 'GM Sb / Admin',
        status: 'Working Task',
        rating: 5,
        createdAt: getPKTDateParts().time12Short + ' PKT'
      },
      {
        id: 'tsk-102',
        assignedByRole: 'GM',
        assignedToUuid: appState.employees[1] ? appState.employees[1].uuid : appState.employees[0].uuid,
        handoverToUuid: '',
        details: 'VIP dining table setup & menu hygiene audit',
        qty: 12,
        deadline: isoLocal,
        reviewer: 'OM / Admin',
        status: 'Pending Task',
        rating: 4,
        createdAt: getPKTDateParts().time12Short + ' PKT'
      }
    ];
    saveTaskManagerData();
  }
}

function saveTaskManagerData() {
  try {
    localStorage.setItem(TM_STORAGE_KEY, JSON.stringify(tmState));
  } catch (e) {}
}

function saveAttCalData() {
  try {
    localStorage.setItem(ATT_CAL_STORAGE_KEY, JSON.stringify(attCalState));
  } catch (e) {}
}

function injectTaskManagerNavButton() {
  const navBar = document.getElementById('main-navigation-bar');
  if (!navBar) return;
  const leftGroup = navBar.querySelector('div.flex.flex-wrap');
  if (!leftGroup) return;

  if (!document.getElementById('nav-taskmanager')) {
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.id = 'nav-taskmanager';
    btn.onclick = function() { switchMainTab('taskmanager'); };
    btn.className = 'main-nav-btn px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-2 cursor-pointer';
    btn.innerHTML = `<i class="fa-solid fa-list-check text-amber-400"></i> Task Manager`;
    leftGroup.appendChild(btn);
  }

  if (!document.getElementById('nav-leaveovertime')) {
    const loBtn = document.createElement('button');
    loBtn.type = 'button';
    loBtn.id = 'nav-leaveovertime';
    loBtn.onclick = function() { switchMainTab('leaveovertime'); };
    loBtn.className = 'main-nav-btn px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-2 cursor-pointer';
    loBtn.innerHTML = `<i class="fa-solid fa-calendar-check text-orange-400"></i> Leave & Overtime`;
    leftGroup.appendChild(loBtn);
  }

  if (!document.getElementById('nav-stafffeed')) {
    const sfBtn = document.createElement('button');
    sfBtn.type = 'button';
    sfBtn.id = 'nav-stafffeed';
    sfBtn.onclick = function() { switchMainTab('stafffeed'); };
    sfBtn.className = 'main-nav-btn px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-2 cursor-pointer';
    sfBtn.innerHTML = `<i class="fa-solid fa-compass text-sky-400"></i> Staff Feed`;
    leftGroup.appendChild(sfBtn);
  }
}

// Inject employee task progress circle & Assigner details right below Hide/Unhide on Attendance cards
function enhanceAttendanceCardsWithTaskDetails() {
  const grid = document.getElementById('attendance-grid');
  if (!grid) return;

  appState.employees.forEach(emp => {
    const card = grid.querySelector(`button[onclick*="${emp.uuid}"]`)?.closest('.glass-card');
    if (!card || card.dataset.tmEnhanced === '1') return;
    card.dataset.tmEnhanced = '1';

    const empTasks = tmState.tasks.filter(t => t.assignedToUuid === emp.uuid || t.handoverToUuid === emp.uuid);
    const doneCount = empTasks.filter(t => t.status === 'Completed Task').length;
    const totalCount = Math.max(empTasks.length, 10);
    const latestTask = empTasks[0];
    const pct = Math.min(100, Math.round((doneCount / totalCount) * 100));
    const deg = Math.round((pct / 100) * 360);

    const extraDiv = document.createElement('div');
    extraDiv.className = 'mt-2.5 p-3 rounded-2xl bg-slate-950/75 border border-amber-500/20 flex items-center justify-between gap-3 text-xs';
    extraDiv.innerHTML = `
      <div class="min-w-0 flex-1 space-y-0.5">
        <p class="text-[10px] font-extrabold uppercase text-amber-300">Currently Work Assign by: <span class="text-white">${latestTask ? latestTask.assignedByRole : 'Admin'}</span></p>
        <p class="text-[11px] text-slate-200 truncate">${latestTask ? `${latestTask.details} (Qty: ${latestTask.qty})` : 'Tandoor & Floor Operations'}</p>
        <p class="text-[10px] text-slate-400">Deadline: <span class="text-sky-300 font-semibold">${latestTask && latestTask.deadline ? latestTask.deadline.replace('T', ' ') : 'Today Shift'}</span></p>
      </div>
      <div onclick="event.stopPropagation(); openTmCalendarModal('${emp.uuid}')" title="Open Employee Task Manager Profile"
        class="w-12 h-12 rounded-full flex items-center justify-center shrink-0 cursor-pointer" style="background: conic-gradient(#f59e0b ${deg}deg, #1e293b ${deg}deg);">
        <div class="w-9 h-9 rounded-full bg-[#080d1a] flex items-center justify-center text-[10px] font-extrabold text-amber-300">
          ${String(doneCount).padStart(2, '0')}/${String(totalCount).padStart(2, '0')}
        </div>
      </div>
    `;
    const bottomRow = card.querySelector('.pt-3.border-t');
    if (bottomRow) {
      card.insertBefore(extraDiv, bottomRow);
    } else {
      card.appendChild(extraDiv);
    }
  });
}

function getEmployeeTaskStats(empUuid) {
  const assigned = tmState.tasks.filter(t => t.assignedToUuid === empUuid || t.handoverToUuid === empUuid);
  const completed = assigned.filter(t => t.status === 'Completed Task');
  const waiting = assigned.filter(t => t.status === 'Completed (Waiting for Approval)');
  const retask = assigned.filter(t => t.status === 'Retask');
  const cancelled = assigned.filter(t => t.status === 'Cancelled');
  const active = assigned.filter(t => t.status === 'Pending Task' || t.status === 'Working Task');

  const ratedTasks = assigned.filter(t => Number(t.rating) > 0);
  const avgRating = ratedTasks.length
    ? (ratedTasks.reduce((s, t) => s + Number(t.rating), 0) / ratedTasks.length)
    : 4.5;

  const totalConsider = Math.max(assigned.length, 1);
  const completionPct = Math.round((completed.length / totalConsider) * 100);
  const ratingPct = Math.round((avgRating / 5) * 100);
  const penaltyPct = (retask.length * 6) + (cancelled.length * 8);
  const reputationScore = Math.max(15, Math.min(100, Math.round((completionPct * 0.45) + (ratingPct * 0.55) - penaltyPct + (completed.length > 0 ? 15 : 0))));

  const assignerCounts = {};
  assigned.forEach(t => {
    const r = t.assignedByRole || 'Admin';
    assignerCounts[r] = (assignerCounts[r] || 0) + 1;
  });
  let mostAssignedBy = 'Admin';
  let maxAssign = 0;
  Object.entries(assignerCounts).forEach(([role, cnt]) => {
    if (cnt > maxAssign) {
      maxAssign = cnt;
      mostAssignedBy = role;
    }
  });
  const recentAssignedBy = assigned.length ? (assigned[0].assignedByRole || 'Admin') : 'Admin';
  const currentAssignedBy = active.length ? (active[0].assignedByRole || recentAssignedBy) : recentAssignedBy;

  return {
    assigned,
    completed,
    waiting,
    retask,
    cancelled,
    active,
    avgRating: avgRating.toFixed(1),
    reputationScore,
    currentAssignedBy,
    recentAssignedBy,
    mostAssignedBy
  };
}

function populateTaskManagerDropdowns() {
  const filterEmp = document.getElementById('tm-filter-employee');
  const assignTo = document.getElementById('tm-assigned-to');
  const handoverTo = document.getElementById('tm-handover-to');

  const scopedEmps = typeof getBranchScopedEmployees === 'function' ? getBranchScopedEmployees() : appState.employees;
  const empOptions = scopedEmps.map(e => `<option value="${e.uuid}">${e.name} (${e.empId})</option>`).join('');
  if (filterEmp) {
    const prev = filterEmp.value;
    filterEmp.innerHTML = `<option value="ALL">All Employees</option>` + empOptions;
    filterEmp.value = (prev && [...filterEmp.options].some(o => o.value === prev)) ? prev : 'ALL';
  }
  if (assignTo) {
    const prev = assignTo.value;
    assignTo.innerHTML = empOptions || '<option value="">No employees in branch</option>';
    if (prev && [...assignTo.options].some(o => o.value === prev)) assignTo.value = prev;
  }
  if (handoverTo) {
    const prev = handoverTo.value;
    handoverTo.innerHTML = `<option value="">None</option>` + empOptions;
    if (prev && [...handoverTo.options].some(o => o.value === prev)) handoverTo.value = prev;
  }
}

// Custom Branded Date / Time / Datetime & Select Picker Controllers
// Replaces ALL native Android OS wheels and radio dialogs across the portal
const customDtState = {
  mode: 'datetime', // 'datetime' | 'date' | 'time'
  targetInputId: 'tm-deadline',
  targetLabelId: 'tm-deadline-label',
  minDate: '',
  maxDate: '',
  viewYear: 2026,
  viewMonth: 11,
  selectedDate: '', // YYYY-MM-DD
  hour12: 5,
  minute: 0,
  ampm: 'PM',
};

function formatDateOnlyDisplay(datePart) {
  if (!datePart) return 'Select Date...';
  const [y, m, d] = datePart.split('-').map(Number);
  if (!y || !m || !d) return datePart;
  const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
  return `${String(d).padStart(2, '0')} ${months[m - 1] || ''} ${y}`;
}

function formatTimeOnlyDisplay(h12, minute, ampm) {
  return `${String(h12).padStart(2, '0')}:${String(minute).padStart(2, '0')} ${ampm}`;
}

function formatDeadlineDisplay(isoVal) {
  if (!isoVal || !isoVal.includes('T')) return 'Select Date & Time...';
  const [datePart, timePart] = isoVal.split('T');
  const [y, m, d] = datePart.split('-').map(Number);
  const [hh, mm] = (timePart || '12:00').split(':').map(Number);
  if (!y || !m || !d || isNaN(hh) || isNaN(mm)) return isoVal;
  const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
  const ampm = hh >= 12 ? 'PM' : 'AM';
  const h12 = hh % 12 || 12;
  return `${String(d).padStart(2, '0')} ${months[m - 1] || ''} ${y} • ${String(h12).padStart(2, '0')}:${String(mm).padStart(2, '0')} ${ampm}`;
}

function getDefaultDeadlineIso() {
  const pktNow = new Date(new Date().toLocaleString('en-US', { timeZone: 'Asia/Karachi' }));
  pktNow.setHours(pktNow.getHours() + 2);
  const roundedMins = Math.ceil(pktNow.getMinutes() / 15) * 15;
  if (roundedMins >= 60) {
    pktNow.setHours(pktNow.getHours() + 1);
    pktNow.setMinutes(0, 0, 0);
  } else {
    pktNow.setMinutes(roundedMins, 0, 0);
  }
  const y = pktNow.getFullYear();
  const m = String(pktNow.getMonth() + 1).padStart(2, '0');
  const d = String(pktNow.getDate()).padStart(2, '0');
  const hh = String(pktNow.getHours()).padStart(2, '0');
  const mm = String(pktNow.getMinutes()).padStart(2, '0');
  return `${y}-${m}-${d}T${hh}:${mm}`;
}

function setTmDeadlineValue(isoVal) {
  const hiddenEl = document.getElementById('tm-deadline');
  const labelEl = document.getElementById('tm-deadline-label');
  if (hiddenEl) hiddenEl.value = isoVal || '';
  if (labelEl) {
    labelEl.textContent = isoVal ? formatDeadlineDisplay(isoVal) : 'Select Date & Time...';
  }
}

function buildCustomDtIso() {
  let h24 = customDtState.hour12 % 12;
  if (customDtState.ampm === 'PM') h24 += 12;
  const timeStr = `${String(h24).padStart(2, '0')}:${String(customDtState.minute).padStart(2, '0')}`;
  if (customDtState.mode === 'time') return timeStr;
  if (customDtState.mode === 'date') return customDtState.selectedDate || '';
  if (!customDtState.selectedDate) return '';
  return `${customDtState.selectedDate}T${timeStr}`;
}

function renderCustomDtCalendarAndTime() {
  const titleEl = document.getElementById('m1t-dt-modal-title');
  const dtPresets = document.getElementById('m1t-dt-presets-wrap');
  const datePresets = document.getElementById('m1t-dt-date-presets-wrap');
  const timePresets = document.getElementById('m1t-dt-time-presets-wrap');
  const calWrap = document.getElementById('m1t-dt-calendar-wrap');
  const timeWrap = document.getElementById('m1t-dt-time-wrap');
  const confirmBtn = document.getElementById('m1t-dt-confirm-btn');

  if (dtPresets) dtPresets.classList.toggle('hidden', customDtState.mode !== 'datetime');
  if (datePresets) {
    datePresets.classList.toggle('hidden', customDtState.mode !== 'date');
    datePresets.classList.toggle('flex', customDtState.mode === 'date');
  }
  if (timePresets) {
    timePresets.classList.toggle('hidden', customDtState.mode !== 'time');
    timePresets.classList.toggle('flex', customDtState.mode === 'time');
  }
  if (calWrap) calWrap.classList.toggle('hidden', customDtState.mode === 'time');
  if (timeWrap) timeWrap.classList.toggle('hidden', customDtState.mode === 'date');

  if (titleEl) {
    titleEl.innerHTML = customDtState.mode === 'date'
      ? '<i class="fa-regular fa-calendar-days text-amber-400"></i> Select Date'
      : (customDtState.mode === 'time'
        ? '<i class="fa-regular fa-clock text-amber-400"></i> Select Duty Time'
        : '<i class="fa-regular fa-calendar-days text-amber-400"></i> Set Deadline Date & Time');
  }
  if (confirmBtn) {
    confirmBtn.textContent = customDtState.mode === 'date'
      ? 'Set Date'
      : (customDtState.mode === 'time' ? 'Set Time' : 'Set Deadline');
  }

  const monthsFull = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
  const monthTitle = document.getElementById('m1t-dt-month-title');
  const daysGrid = document.getElementById('m1t-dt-days');
  if (monthTitle) monthTitle.textContent = `${monthsFull[customDtState.viewMonth]} ${customDtState.viewYear}`;

  const pktNow = new Date(new Date().toLocaleString('en-US', { timeZone: 'Asia/Karachi' }));
  const todayStr = `${pktNow.getFullYear()}-${String(pktNow.getMonth() + 1).padStart(2, '0')}-${String(pktNow.getDate()).padStart(2, '0')}`;

  if (daysGrid && customDtState.mode !== 'time') {
    const firstDow = new Date(customDtState.viewYear, customDtState.viewMonth, 1).getDay();
    const totalDays = new Date(customDtState.viewYear, customDtState.viewMonth + 1, 0).getDate();
    let html = '';
    for (let i = 0; i < firstDow; i++) {
      html += `<span></span>`;
    }
    for (let day = 1; day <= totalDays; day++) {
      const dateStr = `${customDtState.viewYear}-${String(customDtState.viewMonth + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
      const isSelected = dateStr === customDtState.selectedDate;
      const isToday = dateStr === todayStr;
      const outOfRange = (customDtState.minDate && dateStr < customDtState.minDate) || (customDtState.maxDate && dateStr > customDtState.maxDate);
      const cls = outOfRange
        ? 'bg-white/[0.02] text-slate-600 opacity-40 cursor-not-allowed'
        : (isSelected
          ? 'ember-gradient text-white font-extrabold shadow-md cursor-pointer'
          : (isToday
            ? 'bg-amber-500/20 border border-amber-400/50 text-amber-300 font-bold cursor-pointer'
            : 'bg-white/5 hover:bg-white/15 text-slate-200 font-semibold cursor-pointer'));
      html += `<button type="button" ${outOfRange ? 'disabled' : `onclick="selectCustomDtDate('${dateStr}')"`} class="h-8 rounded-lg text-[11px] transition ${cls}">${day}</button>`;
    }
    daysGrid.innerHTML = html;
  }

  const hrEl = document.getElementById('m1t-dt-hour');
  const minEl = document.getElementById('m1t-dt-minute');
  const amBtn = document.getElementById('m1t-dt-am');
  const pmBtn = document.getElementById('m1t-dt-pm');
  const prevEl = document.getElementById('m1t-dt-preview');

  if (hrEl) hrEl.textContent = String(customDtState.hour12).padStart(2, '0');
  if (minEl) minEl.textContent = String(customDtState.minute).padStart(2, '0');
  if (amBtn) {
    amBtn.className = customDtState.ampm === 'AM'
      ? 'px-2.5 py-1.5 rounded-lg text-[11px] font-extrabold bg-amber-600 text-white cursor-pointer'
      : 'px-2.5 py-1.5 rounded-lg text-[11px] font-extrabold text-slate-400 cursor-pointer';
  }
  if (pmBtn) {
    pmBtn.className = customDtState.ampm === 'PM'
      ? 'px-2.5 py-1.5 rounded-lg text-[11px] font-extrabold bg-amber-600 text-white cursor-pointer'
      : 'px-2.5 py-1.5 rounded-lg text-[11px] font-extrabold text-slate-400 cursor-pointer';
  }
  if (prevEl) {
    if (customDtState.mode === 'date') {
      prevEl.textContent = formatDateOnlyDisplay(customDtState.selectedDate);
    } else if (customDtState.mode === 'time') {
      prevEl.textContent = `${formatTimeOnlyDisplay(customDtState.hour12, customDtState.minute, customDtState.ampm)} PKT`;
    } else {
      prevEl.textContent = formatDeadlineDisplay(buildCustomDtIso());
    }
  }
}

function openCustomDatetimePicker(inputId = 'tm-deadline', labelId = 'tm-deadline-label', mode = 'datetime') {
  const inputEl = typeof inputId === 'string' ? document.getElementById(inputId) : inputId;
  customDtState.mode = mode || 'datetime';
  customDtState.targetInputId = inputEl ? inputEl.id : inputId;
  customDtState.targetLabelId = labelId || '';
  customDtState.minDate = (inputEl && inputEl.min) ? inputEl.min.split('T')[0] : '';
  customDtState.maxDate = (inputEl && inputEl.max) ? inputEl.max.split('T')[0] : '';

  const rawVal = (inputEl && inputEl.value)
    ? inputEl.value
    : (customDtState.mode === 'time' ? '13:00' : getDefaultDeadlineIso());

  if (customDtState.mode === 'time') {
    const [hh, mm] = rawVal.split(':').map(Number);
    const h24 = isNaN(hh) ? 13 : hh;
    customDtState.ampm = h24 >= 12 ? 'PM' : 'AM';
    customDtState.hour12 = h24 % 12 || 12;
    customDtState.minute = isNaN(mm) ? 0 : mm;
  } else {
    const [datePart, timePart] = rawVal.includes('T') ? rawVal.split('T') : [rawVal, '17:00'];
    const [y, m, d] = (datePart || '').split('-').map(Number);
    const [hh, mm] = (timePart || '17:00').split(':').map(Number);

    if (y && m && d) {
      customDtState.viewYear = y;
      customDtState.viewMonth = m - 1;
      customDtState.selectedDate = `${y}-${String(m).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
    } else {
      const def = getDefaultDeadlineIso().split('T')[0];
      const [dy, dm] = def.split('-').map(Number);
      customDtState.viewYear = dy;
      customDtState.viewMonth = dm - 1;
      customDtState.selectedDate = def;
    }

    const h24 = isNaN(hh) ? 17 : hh;
    customDtState.ampm = h24 >= 12 ? 'PM' : 'AM';
    customDtState.hour12 = h24 % 12 || 12;
    customDtState.minute = isNaN(mm) ? 0 : mm;
  }

  renderCustomDtCalendarAndTime();
  const modal = document.getElementById('m1t-datetime-modal');
  if (modal) {
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }
}

function openCustomDatePicker(inputElOrId) {
  openCustomDatetimePicker(inputElOrId, '', 'date');
}

function openCustomTimePicker(inputElOrId) {
  openCustomDatetimePicker(inputElOrId, '', 'time');
}

function closeCustomDatetimePicker() {
  const modal = document.getElementById('m1t-datetime-modal');
  if (modal) {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }
}

function clearCustomDatetimePicker() {
  const input = document.getElementById(customDtState.targetInputId);
  const label = customDtState.targetLabelId ? document.getElementById(customDtState.targetLabelId) : null;
  if (input) {
    input.value = '';
    input.dispatchEvent(new Event('change', { bubbles: true }));
  }
  if (label) label.textContent = 'Select Date & Time...';
  closeCustomDatetimePicker();
}

function confirmCustomDatetimePicker() {
  const val = buildCustomDtIso();
  const input = document.getElementById(customDtState.targetInputId);
  const label = customDtState.targetLabelId ? document.getElementById(customDtState.targetLabelId) : null;
  if (input) {
    input.value = val;
    input.dispatchEvent(new Event('input', { bubbles: true }));
    input.dispatchEvent(new Event('change', { bubbles: true }));
  }
  if (label) label.textContent = formatDeadlineDisplay(val);
  closeCustomDatetimePicker();
}

function shiftCustomDtMonth(delta) {
  let m = customDtState.viewMonth + delta;
  let y = customDtState.viewYear;
  if (m < 0) { m = 11; y -= 1; }
  if (m > 11) { m = 0; y += 1; }
  customDtState.viewMonth = m;
  customDtState.viewYear = y;
  renderCustomDtCalendarAndTime();
}

function selectCustomDtDate(dateStr) {
  customDtState.selectedDate = dateStr;
  renderCustomDtCalendarAndTime();
}

function adjustCustomDtHour(delta) {
  let h = customDtState.hour12 + delta;
  if (h < 1) h = 12;
  if (h > 12) h = 1;
  customDtState.hour12 = h;
  renderCustomDtCalendarAndTime();
}

function adjustCustomDtMinute(delta) {
  let m = customDtState.minute + delta;
  if (m < 0) m = 55;
  if (m > 59) m = 0;
  customDtState.minute = m;
  renderCustomDtCalendarAndTime();
}

function setCustomDtMinuteExact(minVal) {
  customDtState.minute = Number(minVal) || 0;
  renderCustomDtCalendarAndTime();
}

function setCustomDtAmPm(val) {
  customDtState.ampm = val === 'AM' ? 'AM' : 'PM';
  renderCustomDtCalendarAndTime();
}

function applyCustomDtPreset(preset) {
  const pktNow = new Date(new Date().toLocaleString('en-US', { timeZone: 'Asia/Karachi' }));
  if (preset === 't0900' || preset === 't1300' || preset === 't1500' || preset === 't1800') {
    const hMap = { t0900: 9, t1300: 13, t1500: 15, t1800: 18 };
    const h24 = hMap[preset] || 13;
    customDtState.ampm = h24 >= 12 ? 'PM' : 'AM';
    customDtState.hour12 = h24 % 12 || 12;
    customDtState.minute = 0;
    renderCustomDtCalendarAndTime();
    return;
  }

  if (preset === 'today') {
    // keep today
  } else if (preset === 'tomorrow') {
    pktNow.setDate(pktNow.getDate() + 1);
  } else if (preset === 'plus3d') {
    pktNow.setDate(pktNow.getDate() + 3);
  } else if (preset === 'plus7d') {
    pktNow.setDate(pktNow.getDate() + 7);
  } else if (preset === 'plus2h') {
    pktNow.setHours(pktNow.getHours() + 2);
  } else if (preset === 'today18') {
    pktNow.setHours(18, 0, 0, 0);
  } else if (preset === 'today23') {
    pktNow.setHours(23, 0, 0, 0);
  } else if (preset === 'tomorrow13') {
    pktNow.setDate(pktNow.getDate() + 1);
    pktNow.setHours(13, 0, 0, 0);
  } else if (preset === 'tomorrow21') {
    pktNow.setDate(pktNow.getDate() + 1);
    pktNow.setHours(21, 0, 0, 0);
  }
  const y = pktNow.getFullYear();
  const m = pktNow.getMonth();
  const d = pktNow.getDate();
  const cand = `${y}-${String(m + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
  customDtState.viewYear = y;
  customDtState.viewMonth = m;
  customDtState.selectedDate = (customDtState.minDate && cand < customDtState.minDate) ? customDtState.minDate : cand;
  if (customDtState.mode === 'datetime') {
    const h24 = pktNow.getHours();
    customDtState.ampm = h24 >= 12 ? 'PM' : 'AM';
    customDtState.hour12 = h24 % 12 || 12;
    customDtState.minute = preset === 'plus2h' ? Math.floor(pktNow.getMinutes() / 5) * 5 : 0;
  }
  renderCustomDtCalendarAndTime();
}

// Universal Custom Select Controller (Replaces Android Native Select Dialogs)
let activeCustomSelectEl = null;

function resolveSelectFieldTitle(sel) {
  const wrap = sel.closest('div');
  const lbl = (sel.id ? document.querySelector(`label[for="${sel.id}"]`) : null)
    || (wrap ? wrap.querySelector('label') : null);
  if (lbl && lbl.textContent) return lbl.textContent.replace(/\s+/g, ' ').trim();
  return sel.getAttribute('aria-label') || sel.title || 'Select Option';
}

let activeCustomSelectFiltered = [];

function renderCustomSelectOptionsList(query = '') {
  const listEl = document.getElementById('m1t-cs-list');
  if (!listEl || !activeCustomSelectEl) return;
  const q = query.trim().toLowerCase();
  const curVal = activeCustomSelectEl.value;
  const opts = [...activeCustomSelectEl.options];
  activeCustomSelectFiltered = opts.filter(o => !q || (o.textContent || '').toLowerCase().includes(q));

  if (activeCustomSelectFiltered.length === 0) {
    listEl.innerHTML = `<div class="p-4 text-center text-xs text-slate-400">No matching option found.</div>`;
    return;
  }

  listEl.innerHTML = activeCustomSelectFiltered.map((opt, idx) => {
    const selected = opt.value === curVal;
    const isDisabled = !!opt.disabled;
    const safeLabel = (opt.textContent || opt.value || '').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    const cls = isDisabled
      ? 'opacity-40 cursor-not-allowed bg-white/[0.02] border-white/5 text-slate-500'
      : (selected
        ? 'ember-gradient border-amber-400 text-white shadow-md cursor-pointer'
        : 'bg-slate-950/75 hover:bg-white/10 border-white/10 text-slate-200 cursor-pointer');
    return `
      <button type="button" ${isDisabled ? 'disabled' : `onclick="chooseCustomSelectByIndex(${idx})"`}
        class="w-full px-3.5 py-2.5 rounded-2xl border text-left text-xs font-bold flex items-center justify-between gap-2 transition ${cls}">
        <span class="leading-snug">${safeLabel}</span>
        ${selected ? '<i class="fa-solid fa-circle-check text-white shrink-0"></i>' : '<i class="fa-regular fa-circle text-slate-500 shrink-0 text-[11px]"></i>'}
      </button>
    `;
  }).join('');
}

function chooseCustomSelectByIndex(idx) {
  const opt = activeCustomSelectFiltered[idx];
  if (opt) chooseCustomSelectOption(opt.value);
}

function openCustomSelectModal(sel) {
  if (!sel || sel.disabled || sel.multiple) return;
  activeCustomSelectEl = sel;
  const titleEl = document.getElementById('m1t-cs-title');
  const searchWrap = document.getElementById('m1t-cs-search-wrap');
  const searchInput = document.getElementById('m1t-cs-search');

  if (titleEl) titleEl.textContent = resolveSelectFieldTitle(sel);
  const showSearch = sel.options.length > 6;
  if (searchWrap) searchWrap.classList.toggle('hidden', !showSearch);
  if (searchInput) searchInput.value = '';

  renderCustomSelectOptionsList('');
  const modal = document.getElementById('m1t-custom-select-modal');
  if (modal) {
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }
}

function filterCustomSelectOptions() {
  const q = document.getElementById('m1t-cs-search')?.value || '';
  renderCustomSelectOptionsList(q);
}

function chooseCustomSelectOption(val) {
  if (activeCustomSelectEl) {
    const prev = activeCustomSelectEl.value;
    activeCustomSelectEl.value = val;
    if (prev !== val || activeCustomSelectEl.hasAttribute('onchange')) {
      activeCustomSelectEl.dispatchEvent(new Event('change', { bubbles: true }));
    }
  }
  closeCustomSelectModal();
}

function closeCustomSelectModal() {
  const modal = document.getElementById('m1t-custom-select-modal');
  if (modal) {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }
  activeCustomSelectEl = null;
}

(function bindGlobalCustomPickerInterceptors() {
  function getInterceptTarget(e) {
    const t = e.target;
    if (!t || !(t instanceof HTMLElement)) return null;
    if (t.tagName === 'SELECT' && !t.disabled && !t.multiple) return { kind: 'select', el: t };
    if (t.tagName === 'INPUT' && !t.disabled && !t.readOnly) {
      if (t.type === 'date') return { kind: 'date', el: t };
      if (t.type === 'time') return { kind: 'time', el: t };
    }
    return null;
  }

  document.addEventListener('mousedown', (e) => {
    if (getInterceptTarget(e)) e.preventDefault();
  }, true);

  document.addEventListener('click', (e) => {
    const hit = getInterceptTarget(e);
    if (!hit) return;
    e.preventDefault();
    e.stopPropagation();
    try { hit.el.blur(); } catch (err) {}
    if (hit.kind === 'select') openCustomSelectModal(hit.el);
    else if (hit.kind === 'date') openCustomDatePicker(hit.el);
    else if (hit.kind === 'time') openCustomTimePicker(hit.el);
  }, true);

  document.addEventListener('keydown', (e) => {
    if (e.key !== ' ' && e.key !== 'Enter' && e.key !== 'ArrowDown') return;
    const hit = getInterceptTarget(e);
    if (!hit) return;
    e.preventDefault();
    if (hit.kind === 'select') openCustomSelectModal(hit.el);
    else if (hit.kind === 'date') openCustomDatePicker(hit.el);
    else if (hit.kind === 'time') openCustomTimePicker(hit.el);
  }, true);
})();

function handleSaveTaskItem(e) {
  e.preventDefault();
  const editId = document.getElementById('tm-edit-task-id').value;
  const assignedByRole = document.getElementById('tm-assigned-by-role').value;
  const assignedToUuid = document.getElementById('tm-assigned-to').value;
  const handoverToUuid = document.getElementById('tm-handover-to').value;
  const details = document.getElementById('tm-details').value.trim();
  const qty = parseInt(document.getElementById('tm-qty').value || '1', 10);
  const deadline = document.getElementById('tm-deadline').value;
  const reviewer = document.getElementById('tm-reviewer').value.trim() || 'Admin / GM';

  if (!details || !assignedToUuid) return;
  if (!deadline) {
    showToast('Please select a Deadline Date & Time.', 'warning');
    openCustomDatetimePicker('tm-deadline', 'tm-deadline-label');
    return;
  }

  if (editId) {
    const idx = tmState.tasks.findIndex(t => t.id === editId);
    if (idx !== -1) {
      tmState.tasks[idx] = {
        ...tmState.tasks[idx],
        assignedByRole,
        assignedToUuid,
        handoverToUuid,
        details,
        qty,
        deadline,
        reviewer
      };
      showToast('Task updated successfully.', 'success');
    }
  } else {
    tmState.tasks.unshift({
      id: 'tsk-' + Date.now(),
      assignedByRole,
      assignedToUuid,
      handoverToUuid,
      details,
      qty,
      deadline,
      reviewer,
      status: 'Pending Task',
      rating: 0,
      createdAt: getPKTDateParts().time12Short + ' PKT'
    });
    showToast(`New task assigned by ${assignedByRole}!`, 'success');
  }

  saveTaskManagerData();
  resetTaskForm();
  renderTaskManager();
}

function resetTaskForm() {
  document.getElementById('tm-edit-task-id').value = '';
  document.getElementById('tm-details').value = '';
  document.getElementById('tm-qty').value = '1';
  document.getElementById('tm-reviewer').value = '';
  setTmDeadlineValue(getDefaultDeadlineIso());
  document.getElementById('tm-form-title').textContent = '+ Assign / Add New Task (Admin / CEO / GM / OM / RM)';
  document.getElementById('tm-submit-btn').innerHTML = `<i class="fa-solid fa-paper-plane mr-1"></i> Assign Task`;
  document.getElementById('tm-cancel-edit-btn').classList.add('hidden');
}

function editTaskItem(taskId) {
  const t = tmState.tasks.find(x => x.id === taskId);
  if (!t) return;
  document.getElementById('tm-edit-task-id').value = t.id;
  document.getElementById('tm-assigned-by-role').value = t.assignedByRole || 'Admin';
  document.getElementById('tm-assigned-to').value = t.assignedToUuid;
  document.getElementById('tm-handover-to').value = t.handoverToUuid || '';
  document.getElementById('tm-details').value = t.details;
  document.getElementById('tm-qty').value = t.qty || 1;
  setTmDeadlineValue(t.deadline || '');
  document.getElementById('tm-reviewer').value = t.reviewer || '';
  document.getElementById('tm-form-title').textContent = `Editing Task #${t.id}`;
  document.getElementById('tm-submit-btn').innerHTML = `<i class="fa-solid fa-check mr-1"></i> Save Changes`;
  document.getElementById('tm-cancel-edit-btn').classList.remove('hidden');
  document.getElementById('tm-task-form').scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function updateTaskStatus(taskId, newStatus) {
  const t = tmState.tasks.find(x => x.id === taskId);
  if (!t) return;
  t.status = newStatus;
  saveTaskManagerData();
  renderTaskManager();
  showToast(`Task marked as "${newStatus}".`, 'info');
}

function setTaskRating(taskId, stars) {
  const t = tmState.tasks.find(x => x.id === taskId);
  if (!t) return;
  t.rating = Number(stars);
  saveTaskManagerData();
  renderTaskManager();
  showToast(`Rated task ${stars}★`, 'success');
}

function renderTaskManager() {
  populateTaskManagerDropdowns();
  const tbody = document.getElementById('tm-tasks-tbody');
  const repGrid = document.getElementById('tm-employee-reputation-grid');
  if (!tbody || !repGrid) return;

  const empFilter = document.getElementById('tm-filter-employee')?.value || 'ALL';
  const statusFilter = document.getElementById('tm-filter-status')?.value || 'ALL';
  const scopedEmps = typeof getBranchScopedEmployees === 'function' ? getBranchScopedEmployees() : appState.employees;
  const scopedUuidSet = new Set(scopedEmps.map(e => e.uuid));

  const list = tmState.tasks.filter(t => {
    const inBranch = scopedUuidSet.has(t.assignedToUuid) || (t.handoverToUuid && scopedUuidSet.has(t.handoverToUuid));
    const matchEmp = empFilter === 'ALL' || t.assignedToUuid === empFilter || t.handoverToUuid === empFilter;
    const matchSt = statusFilter === 'ALL' || t.status === statusFilter;
    return inBranch && matchEmp && matchSt;
  });

  if (!list.length) {
    tbody.innerHTML = `<tr><td colspan="8" class="p-6 text-center text-slate-400">No tasks match the current filter.</td></tr>`;
  } else {
    tbody.innerHTML = list.map((t, idx) => {
      const emp = appState.employees.find(e => e.uuid === t.assignedToUuid) || { name: 'Staff', empId: '-' };
      const handEmp = t.handoverToUuid ? appState.employees.find(e => e.uuid === t.handoverToUuid) : null;
      const isOverdue = t.deadline && t.status !== 'Completed Task' && t.status !== 'Cancelled' && (new Date(t.deadline).getTime() < Date.now());
      const starsHtml = t.status === 'Completed (Waiting for Approval)'
        ? [1, 2, 3, 4, 5].map(n => `
            <button type="button" onclick="setTaskRating('${t.id}', ${n})" title="Rate ${n} star(s)" class="cursor-pointer text-sm ${n <= (t.rating || 0) ? 'text-amber-400' : 'text-slate-600 hover:text-amber-300'}">★</button>
          `).join('')
        : t.status === 'Completed Task'
          ? (Number(t.rating) > 0
              ? `<span class="text-amber-400 text-xs font-bold">${'★'.repeat(Number(t.rating))}</span>`
              : `<span class="text-[10px] text-slate-400">Approved</span>`)
          : `<span class="text-[10px] text-slate-500 italic">Rate on Submit</span>`;

      const statusBadge = t.status === 'Completed Task'
        ? 'bg-emerald-500/20 text-emerald-300 border-emerald-500/40'
        : t.status === 'Completed (Waiting for Approval)'
          ? 'bg-sky-500/20 text-sky-300 border-sky-500/40'
          : t.status === 'Retask'
            ? 'bg-amber-500/20 text-amber-300 border-amber-500/40'
            : t.status === 'Cancelled'
              ? 'bg-rose-500/20 text-rose-300 border-rose-500/40'
              : 'bg-purple-500/20 text-purple-300 border-purple-500/40';

      return `
        <tr class="hover:bg-white/[0.02]">
          <td class="p-3 font-bold text-slate-300">${idx + 1}</td>
          <td class="p-3">
            <div class="font-bold text-white">${emp.name}</div>
            <div class="text-[10px] text-amber-300">By: ${t.assignedByRole || 'Admin'} • Rev: ${t.reviewer || 'Admin'}</div>
          </td>
          <td class="p-3 text-slate-200 max-w-xs">${t.details}</td>
          <td class="p-3 font-extrabold text-sky-300">${t.qty || 1}</td>
          <td class="p-3 text-[11px]">
            <div class="text-emerald-300 font-semibold">${emp.name}</div>
            ${handEmp ? `<div class="text-amber-300 text-[10px]">Handover: ${handEmp.name}</div>` : `<div class="text-slate-500 text-[10px]">No Handover</div>`}
          </td>
          <td class="p-3 text-[11px]">
            <div class="text-slate-400">Start: ${t.createdAt || '-'}</div>
            <div class="${isOverdue ? 'text-rose-400 font-extrabold' : 'text-sky-300'}">Due: ${t.deadline ? t.deadline.replace('T', ' ') : '-'}</div>
            ${isOverdue ? `<span class="inline-block mt-0.5 px-1.5 py-0.5 rounded bg-rose-600/30 text-rose-200 text-[9px] font-extrabold">OVERDUE</span>` : ''}
          </td>
          <td class="p-3 whitespace-nowrap">${starsHtml}</td>
          <td class="p-3 space-y-1.5">
            <span class="inline-block px-2 py-0.5 rounded-full border text-[10px] font-bold ${statusBadge}">${t.status}</span>
            <div class="flex flex-wrap gap-1 pt-0.5">
              ${t.status === 'Pending Task' ? `<button type="button" onclick="updateTaskStatus('${t.id}', 'Working Task')" class="px-2 py-0.5 rounded bg-sky-600 text-white text-[10px] font-bold cursor-pointer">Start</button>` : ''}
              ${t.status === 'Working Task' || t.status === 'Pending Task' || t.status === 'Retask' ? `<button type="button" onclick="updateTaskStatus('${t.id}', 'Completed (Waiting for Approval)')" class="px-2 py-0.5 rounded bg-amber-600 text-white text-[10px] font-bold cursor-pointer">Submit</button>` : ''}
              ${t.status === 'Completed (Waiting for Approval)' ? `<button type="button" onclick="updateTaskStatus('${t.id}', 'Completed Task')" class="px-2 py-0.5 rounded bg-emerald-600 text-white text-[10px] font-bold cursor-pointer">Approve</button>` : ''}
              <button type="button" onclick="updateTaskStatus('${t.id}', 'Retask')" class="px-2 py-0.5 rounded bg-white/10 text-amber-300 text-[10px] font-bold cursor-pointer">Retask</button>
              <button type="button" onclick="updateTaskStatus('${t.id}', 'Cancelled')" class="px-2 py-0.5 rounded bg-rose-500/20 text-rose-300 text-[10px] font-bold cursor-pointer">Cancel</button>
              <button type="button" onclick="editTaskItem('${t.id}')" class="px-2 py-0.5 rounded bg-white/10 text-slate-200 text-[10px] font-bold cursor-pointer"><i class="fa-solid fa-pen"></i></button>
            </div>
          </td>
        </tr>
      `;
    }).join('');
  }

  // Render Employee Cards in Task Manager with Profile, Circle Counter (e.g. 08/10), Task Details Qty & Deadline, and Assigner Details on Right Side Below Profile
  repGrid.innerHTML = scopedEmps.map(emp => {
    const st = getEmployeeTaskStats(emp.uuid);
    const doneCount = st.completed.length;
    const totalCount = Math.max(st.assigned.length, 10);
    const pct = Math.min(100, Math.round((doneCount / totalCount) * 100));
    const deg = Math.round((pct / 100) * 360);
    const primaryTask = st.active[0] || st.assigned[0];

    return `
      <div onclick="openTmCalendarModal('${emp.uuid}')" class="p-4 rounded-2xl bg-slate-950/85 border border-white/10 hover:border-amber-500/40 transition cursor-pointer space-y-3">
        <div class="flex items-start justify-between gap-3">
          <!-- Left: Employee Profile -->
          <div class="flex items-center gap-3 min-w-0">
            <img src="${emp.photo}" class="w-14 h-14 rounded-2xl object-cover border-2 border-amber-400 shrink-0" />
            <div class="min-w-0">
              <div class="flex items-center gap-1.5">
                <span class="px-2 py-0.5 rounded bg-amber-500/20 text-amber-300 text-[10px] font-extrabold">${emp.empId}</span>
                <span class="text-[11px] font-extrabold text-emerald-300">${st.reputationScore}% Rep</span>
              </div>
              <h4 class="font-display text-sm font-extrabold text-white truncate mt-0.5">${emp.name}</h4>
              <p class="text-[11px] text-slate-400 truncate">${emp.section} • ${emp.role || 'Staff'}</p>
            </div>
          </div>

          <!-- Right: Circle Bar with Existing Task Counter like 08/10 -->
          <div class="flex flex-col items-center shrink-0">
            <div class="w-14 h-14 rounded-full flex items-center justify-center" style="background: conic-gradient(#10b981 ${deg}deg, #1e293b ${deg}deg);">
              <div class="w-11 h-11 rounded-full bg-[#080d1a] flex items-center justify-center text-[11px] font-extrabold text-white">
                ${String(doneCount).padStart(2, '0')}/${String(totalCount).padStart(2, '0')}
              </div>
            </div>
            <span class="text-[9px] text-amber-300 font-bold mt-1">${st.avgRating}★ Rating</span>
          </div>
        </div>

        <!-- Below Circle: Task Details, Qty & Deadline -->
        <div class="p-2.5 rounded-xl bg-white/[0.03] border border-white/5 text-[11px] space-y-1">
          <div class="flex items-center justify-between gap-2">
            <span class="font-bold text-white truncate">${primaryTask ? primaryTask.details : 'No active task assigned'}</span>
            <span class="px-2 py-0.5 rounded bg-sky-500/20 text-sky-300 font-extrabold text-[10px] shrink-0">Qty: ${primaryTask ? (primaryTask.qty || 1) : 0}</span>
          </div>
          <div class="text-[10px] text-slate-400">
            Deadline: <span class="text-amber-300 font-semibold">${primaryTask && primaryTask.deadline ? primaryTask.deadline.replace('T', ' ') : 'Not set'}</span>
          </div>
        </div>

        <!-- Right Side Below Employee Profile: Currently Work Assign by / Recent Assigned by / Most Assigned by -->
        <div class="flex justify-end">
          <div class="w-full sm:w-[82%] p-2.5 rounded-xl bg-amber-500/[0.06] border border-amber-500/25 text-[10px] space-y-1 text-right">
            <div><span class="text-slate-400">Currently Work Assign by:</span> <strong class="text-emerald-300">${st.currentAssignedBy}</strong></div>
            <div><span class="text-slate-400">Recent Assigned by:</span> <strong class="text-amber-300">${st.recentAssignedBy}</strong></div>
            <div><span class="text-slate-400">Most Assigned by:</span> <strong class="text-sky-300">${st.mostAssignedBy}</strong></div>
          </div>
        </div>
      </div>
    `;
  }).join('');
}

function buildEmployeeSelfTasksHTML(empUuid) {
  const st = getEmployeeTaskStats(empUuid);
  const myTasks = st.assigned;
  if (!myTasks.length) {
    return `<p class="text-xs text-slate-400">No tasks assigned to your profile yet.</p>`;
  }
  return `
    <div class="flex items-center justify-between">
      <h4 class="text-xs font-extrabold uppercase tracking-wider text-amber-300">Assigned Tasks & Workflow (${myTasks.length})</h4>
      <span class="text-[11px] font-bold text-emerald-300">Reputation: ${st.reputationScore}% (${st.avgRating}★)</span>
    </div>
    <div class="space-y-2">
      ${myTasks.map(t => `
        <div class="p-3 rounded-xl bg-slate-900/90 border border-white/10 flex flex-wrap items-center justify-between gap-2 text-xs">
          <div>
            <p class="font-bold text-white">${t.details} <span class="text-sky-300">(Qty: ${t.qty || 1})</span></p>
            <p class="text-[10px] text-slate-400">Assigner: <strong class="text-amber-300">${t.assignedByRole || 'Admin'}</strong> • Deadline: ${t.deadline ? t.deadline.replace('T', ' ') : '-'}</p>
          </div>
          <div class="flex items-center gap-1.5">
            <span class="px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-300 text-[10px] font-bold">${t.status}</span>
            ${t.status === 'Pending Task' ? `<button type="button" onclick="updateTaskStatus('${t.id}', 'Working Task'); renderEmployeeSelfPortal();" class="px-2.5 py-1 rounded bg-sky-600 text-white text-[10px] font-bold cursor-pointer">Start</button>` : ''}
            ${t.status === 'Working Task' || t.status === 'Pending Task' || t.status === 'Retask' ? `<button type="button" onclick="updateTaskStatus('${t.id}', 'Completed (Waiting for Approval)'); renderEmployeeSelfPortal();" class="px-2.5 py-1 rounded bg-emerald-600 text-white text-[10px] font-bold cursor-pointer">Submit</button>` : ''}
          </div>
        </div>
      `).join('')}
    </div>
  `;
}

function openTmCalendarModal(empUuid) {
  const emp = appState.employees.find(e => e.uuid === empUuid);
  if (!emp) return;
  const st = getEmployeeTaskStats(emp.uuid);

  document.getElementById('tm-cal-modal-title').textContent = `${emp.name} (${emp.empId}) — Task Manager Profile`;
  document.getElementById('tm-cal-modal-sub').textContent = `${emp.section} • ${emp.role || 'Staff'} • Currently Assigned by: ${st.currentAssignedBy}`;

  document.getElementById('tm-cal-profile-summary').innerHTML = `
    <div class="p-2.5 rounded-xl bg-slate-950 border border-white/10"><span class="text-[10px] text-slate-400 block">Reputation</span><strong class="text-emerald-300 text-sm">${st.reputationScore}%</strong></div>
    <div class="p-2.5 rounded-xl bg-slate-950 border border-white/10"><span class="text-[10px] text-slate-400 block">Avg Rating</span><strong class="text-amber-300 text-sm">${st.avgRating} ★</strong></div>
    <div class="p-2.5 rounded-xl bg-slate-950 border border-white/10"><span class="text-[10px] text-slate-400 block">Recent Assigner</span><strong class="text-sky-300 text-sm">${st.recentAssignedBy}</strong></div>
    <div class="p-2.5 rounded-xl bg-slate-950 border border-white/10"><span class="text-[10px] text-slate-400 block">Most Assigner</span><strong class="text-purple-300 text-sm">${st.mostAssignedBy}</strong></div>
  `;

  document.getElementById('tm-cal-emp-tasks').innerHTML = st.assigned.length
    ? st.assigned.map(t => `
      <div class="p-3 rounded-xl bg-slate-950/90 border border-white/10 flex items-center justify-between gap-2">
        <div>
          <p class="font-bold text-white">${t.details} <span class="text-sky-300">(Qty: ${t.qty || 1})</span></p>
          <p class="text-[10px] text-slate-400">By: ${t.assignedByRole || 'Admin'} • Due: ${t.deadline ? t.deadline.replace('T', ' ') : '-'}</p>
        </div>
        <span class="px-2.5 py-1 rounded-full bg-amber-500/20 text-amber-300 text-[10px] font-bold">${t.status}</span>
      </div>
    `).join('')
    : `<p class="text-slate-400 text-center py-4">No tasks recorded for this employee.</p>`;

  document.getElementById('tm-calendar-modal').classList.remove('hidden');
  document.getElementById('tm-calendar-modal').classList.add('flex');
}

function closeTmCalendarModal() {
  document.getElementById('tm-calendar-modal').classList.add('hidden');
  document.getElementById('tm-calendar-modal').classList.remove('flex');
}

function exportTaskManager(format) {
  const pkt = getPKTDateParts();
  const rows = tmState.tasks.map((t, idx) => {
    const emp = appState.employees.find(e => e.uuid === t.assignedToUuid) || { name: 'Staff', empId: '-' };
    return {
      'Sr.': idx + 1,
      'Employee': emp.name,
      'Emp ID': emp.empId,
      'Assigned By': t.assignedByRole || 'Admin',
      'Task Details': t.details,
      'Qty': t.qty || 1,
      'Deadline': t.deadline ? t.deadline.replace('T', ' ') : '-',
      'Status': t.status,
      'Rating': `${t.rating || 0}/5`
    };
  });
  const fname = `Mall1_Task_Manager_${pkt.dateKey}`;
  if (format === 'excel') {
    const ws = XLSX.utils.json_to_sheet(rows);
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'Task Manager');
    XLSX.writeFile(wb, `${fname}.xlsx`);
    showToast(`Exported ${fname}.xlsx`, 'success');
  } else {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF({ orientation: 'landscape' });
    doc.setFontSize(14);
    doc.text('MALL1 TANDOORI - TASK MANAGER REPORT', 14, 15);
    doc.autoTable({
      startY: 22,
      head: [['Sr.', 'Employee', 'ID', 'By', 'Task Details', 'Qty', 'Deadline', 'Status', 'Rating']],
      body: rows.map(r => [r['Sr.'], r['Employee'], r['Emp ID'], r['Assigned By'], r['Task Details'], r['Qty'], r['Deadline'], r['Status'], r['Rating']]),
      styles: { fontSize: 8 },
      headStyles: { fillColor: [217, 119, 6] }
    });
    doc.save(`${fname}.pdf`);
    showToast(`Exported ${fname}.pdf`, 'success');
  }
}

// =========================================================================
// CLICKABLE ATTENDANCE CALENDAR — WORKS ONLY IN ATTENDANCE PANEL
// =========================================================================
function isAttendancePanelActive() {
  const session = appState.currentSession;
  if (session && (session.permission === 'EMPLOYEE_SELF' || session.role === 'Employee')) {
    return true;
  }
  const attTab = document.getElementById('tab-view-attendance');
  return activeMainTabName === 'attendance' && attTab && !attTab.classList.contains('hidden');
}

function openEditableAttendanceCalendarModal(empUuid, monthOffset = 0) {
  if (!isAttendancePanelActive()) {
    showToast('Clickable Attendance Calendar is only available inside the Attendance Panel.', 'warning');
    return;
  }

  const emp = appState.employees.find(e => e.uuid === empUuid);
  if (!emp) return;

  activeCalendarEmpUuid = empUuid;
  activeCalMonthOffset = monthOffset;

  if (!attCalState[empUuid]) {
    attCalState[empUuid] = {};
    const pkt = getPKTDateParts();
    const todayKey = getTodayDateKey();
    if (emp.status === 'IN' && emp.isLate) attCalState[empUuid][todayKey] = 'Late';
    else if (emp.status === 'IN') attCalState[empUuid][todayKey] = 'Present';
    else if (emp.status === 'ABSENT') attCalState[empUuid][todayKey] = 'Absent';
    else if (emp.status === 'LEAVE') attCalState[empUuid][todayKey] = 'Leave';
    else if (emp.status === 'DUTY_OFF') attCalState[empUuid][todayKey] = 'Present';
    (emp.attendanceHistory || []).forEach(h => {
      if (!h.date) return;
      if (h.status === 'IN' && h.isLate) attCalState[empUuid][h.date] = 'Late';
      else if (h.status === 'IN' || h.status === 'DUTY_OFF') attCalState[empUuid][h.date] = 'Present';
      else if (h.status === 'ABSENT') attCalState[empUuid][h.date] = 'Absent';
      else if (h.status === 'LEAVE') attCalState[empUuid][h.date] = 'Leave';
    });
    saveAttCalData();
  }

  const base = new Date();
  const targetDate = new Date(base.getFullYear(), base.getMonth() + monthOffset, 1);
  const year = targetDate.getFullYear();
  const monthIdx = targetDate.getMonth();
  const monthPrefix = `${year}-${String(monthIdx + 1).padStart(2, '0')}`;

  document.getElementById('eac-modal-title').textContent = `${emp.name} (${emp.empId}) — Attendance Calendar`;
  document.getElementById('eac-modal-sub').textContent = `${emp.section} • Click any date cell to apply selected status`;
  document.getElementById('eac-month-label').textContent = targetDate.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });

  const empMarks = attCalState[empUuid] || {};
  const counts = { Present: 0, Absent: 0, Sick: 0, Leave: 0, Late: 0, 'Off Day': 0 };
  Object.entries(empMarks).forEach(([dKey, stVal]) => {
    if (dKey.startsWith(monthPrefix) && counts[stVal] !== undefined) {
      counts[stVal]++;
    }
  });

  document.getElementById('eac-summary-strip').innerHTML = `
    <div class="p-2 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-center"><span class="text-[10px] text-emerald-300 block">Present</span><strong class="text-white">${counts.Present}</strong></div>
    <div class="p-2 rounded-xl bg-rose-500/15 border border-rose-500/30 text-center"><span class="text-[10px] text-rose-300 block">Absent</span><strong class="text-white">${counts.Absent}</strong></div>
    <div class="p-2 rounded-xl bg-sky-500/15 border border-sky-500/30 text-center"><span class="text-[10px] text-sky-300 block">Sick</span><strong class="text-white">${counts.Sick}</strong></div>
    <div class="p-2 rounded-xl bg-purple-500/15 border border-purple-500/30 text-center"><span class="text-[10px] text-purple-300 block">Leave</span><strong class="text-white">${counts.Leave}</strong></div>
    <div class="p-2 rounded-xl bg-amber-500/15 border border-amber-500/30 text-center"><span class="text-[10px] text-amber-300 block">Late</span><strong class="text-white">${counts.Late}</strong></div>
    <div class="p-2 rounded-xl bg-slate-700/40 border border-white/10 text-center"><span class="text-[10px] text-slate-300 block">Off Day</span><strong class="text-white">${counts['Off Day']}</strong></div>
  `;

  const firstDayDow = new Date(year, monthIdx, 1).getDay();
  const daysInMonth = new Date(year, monthIdx + 1, 0).getDate();
  const todayKey = getTodayDateKey();
  const gridEl = document.getElementById('eac-calendar-grid');

  let cellsHtml = '';
  for (let b = 0; b < firstDayDow; b++) {
    cellsHtml += `<div class="h-12 rounded-xl bg-slate-950/30 border border-white/5"></div>`;
  }

  for (let dayNum = 1; dayNum <= daysInMonth; dayNum++) {
    const dateStr = `${year}-${String(monthIdx + 1).padStart(2, '0')}-${String(dayNum).padStart(2, '0')}`;
    const marked = empMarks[dateStr] || '';
    const isToday = dateStr === todayKey;

    let styleCls = 'bg-slate-900/90 border-white/10 text-slate-300 hover:border-amber-400/50';
    if (marked === 'Present') styleCls = 'bg-emerald-500/25 border-emerald-400 text-emerald-200';
    else if (marked === 'Absent') styleCls = 'bg-rose-600/30 border-rose-400 text-rose-200';
    else if (marked === 'Sick') styleCls = 'bg-sky-500/25 border-sky-400 text-sky-200';
    else if (marked === 'Leave') styleCls = 'bg-purple-500/25 border-purple-400 text-purple-200';
    else if (marked === 'Late') styleCls = 'bg-amber-500/25 border-amber-400 text-amber-200';
    else if (marked === 'Off Day') styleCls = 'bg-slate-700/50 border-slate-400 text-slate-200';

    cellsHtml += `
      <button type="button" onclick="toggleAttendanceCalendarDay('${empUuid}', '${dateStr}')"
        class="h-12 p-1 rounded-xl border ${styleCls} ${isToday ? 'ring-2 ring-amber-400' : ''} flex flex-col items-center justify-center cursor-pointer transition">
        <span class="text-xs font-extrabold">${dayNum}</span>
        <span class="text-[9px] font-bold truncate max-w-full">${marked || '-'}</span>
      </button>
    `;
  }

  gridEl.innerHTML = cellsHtml;
  document.getElementById('editable-att-calendar-modal').classList.remove('hidden');
  document.getElementById('editable-att-calendar-modal').classList.add('flex');
}

function closeEditableAttendanceCalendarModal() {
  document.getElementById('editable-att-calendar-modal').classList.add('hidden');
  document.getElementById('editable-att-calendar-modal').classList.remove('flex');
}

function toggleAttendanceCalendarDay(empUuid, dateStr) {
  if (!isAttendancePanelActive()) {
    showToast('Calendar editing is only allowed in the Attendance Panel.', 'warning');
    return;
  }
  const pickerVal = document.getElementById('eac-status-picker')?.value || 'Present';
  if (!attCalState[empUuid]) attCalState[empUuid] = {};

  if (pickerVal === 'CLEAR') {
    delete attCalState[empUuid][dateStr];
  } else {
    attCalState[empUuid][dateStr] = pickerVal;
  }

  // If editing today's date, sync live employee status cleanly
  if (dateStr === getTodayDateKey()) {
    const emp = appState.employees.find(e => e.uuid === empUuid);
    if (emp) {
      const timeNow = getPKTDateParts().time12Short;
      if (pickerVal === 'Present') {
        emp.status = 'IN';
        emp.isLate = false;
        emp.lateMinutes = 0;
        emp.dutyInTime = emp.dutyInTime || timeNow;
        emp.dutyInTimestamp = emp.dutyInTimestamp || Date.now();
      } else if (pickerVal === 'Late') {
        emp.status = 'IN';
        emp.isLate = true;
        emp.lateMinutes = emp.lateMinutes || 15;
        emp.dutyInTime = emp.dutyInTime || timeNow;
        emp.dutyInTimestamp = emp.dutyInTimestamp || Date.now();
      } else if (pickerVal === 'Absent') {
        emp.status = 'ABSENT';
        emp.absentReason = 'Marked Absent via Attendance Calendar';
      } else if (pickerVal === 'Leave' || pickerVal === 'Sick' || pickerVal === 'Off Day') {
        emp.status = 'LEAVE';
        emp.leaveType = pickerVal;
      } else if (pickerVal === 'CLEAR') {
        emp.status = 'UNMARKED';
      }
      saveAllData();
      updateKpiSummary();
      renderAttendanceGrid();
    }
  }

  saveAttCalData();
  openEditableAttendanceCalendarModal(empUuid, activeCalMonthOffset);
}

// Hook into existing render functions without altering core structures
const _origRefreshAllViews = refreshAllViews;
refreshAllViews = function() {
  injectTaskManagerNavButton();
  loadTaskManagerAndCalendarData();
  _origRefreshAllViews();
  enhanceAttendanceCardsWithTaskDetails();
};

const _origSwitchMainTab = switchMainTab;
switchMainTab = function(tabName) {
  injectTaskManagerNavButton();
  loadTaskManagerAndCalendarData();
  _origSwitchMainTab(tabName);
  if (tabName === 'attendance') {
    enhanceAttendanceCardsWithTaskDetails();
  }
};

document.addEventListener('DOMContentLoaded', () => {
  setTimeout(() => {
    injectTaskManagerNavButton();
    loadTaskManagerAndCalendarData();
    enhanceAttendanceCardsWithTaskDetails();
  }, 120);
});
</script>

<script>
// ============================================================================
// MALL1 TANDOORI ADVANCE UPGRADE:
// - Clean clock display (no stray top/side text)
// - Section & Designation display + Limited / Own Profile Only / All Employees access
// - Day / Weekly / Monthly / Yearly views for Attendance & Task Manager
// - Task Breakdown filters (Recently Task Data, Most Task, Completed, Pending, Working, Cancel)
//   for Single Employee & All Employees + Excel (.xlsx) & PDF (.pdf) export
// ============================================================================

const advState = {
  period: 'DAY',          // DAY | WEEKLY | MONTHLY | YEARLY
  accessMode: 'ALL',      // ALL | LIMITED | OWN
  ownEmployeeUuid: '',
  taskCategory: 'ALL',    // ALL | RECENT | MOST | Completed Task | Pending Task | Working Task | Cancelled
  taskEmployee: 'ALL'
};

function getAdvPeriodDays(periodKey) {
  const map = { DAY: 1, WEEKLY: 7, MONTHLY: 30, YEARLY: 365 };
  return map[(periodKey || 'DAY').toUpperCase()] || 1;
}

function getAdvSectionLabel(emp) {
  return emp.section || emp.department || 'Tandoor & Kitchen';
}

function getAdvDesignationLabel(emp) {
  return emp.role || emp.designation || 'Staff Member';
}

function ensureAdvanceControlsInjected() {
  const scopedEmps = typeof getBranchScopedEmployees === 'function' ? getBranchScopedEmployees() : (appState.employees || []);
  // Populate own employee selector if present
  const ownSel = document.getElementById('adv-own-emp-select');
  if (ownSel && Array.isArray(scopedEmps)) {
    const prev = advState.ownEmployeeUuid || ownSel.value || (scopedEmps[0] && scopedEmps[0].uuid) || '';
    ownSel.innerHTML = scopedEmps.map(e =>
      `<option value="${e.uuid}">${e.empId || ''} — ${e.name} (${getAdvSectionLabel(e)} / ${getAdvDesignationLabel(e)})</option>`
    ).join('');
    ownSel.value = (prev && scopedEmps.some(e => e.uuid === prev)) ? prev : ((scopedEmps[0] && scopedEmps[0].uuid) || '');
    advState.ownEmployeeUuid = ownSel.value;
  }

  // Populate task breakdown employee selector
  const tbEmpSel = document.getElementById('adv-tb-employee');
  if (tbEmpSel && Array.isArray(scopedEmps)) {
    const prevEmp = advState.taskEmployee || tbEmpSel.value || 'ALL';
    tbEmpSel.innerHTML = `<option value="ALL">All Employees (Breakdown)</option>` + scopedEmps.map(e =>
      `<option value="${e.uuid}">${e.empId ? e.empId + ' - ' : ''}${e.name} [${getAdvDesignationLabel(e)}]</option>`
    ).join('');
    tbEmpSel.value = (prevEmp === 'ALL' || scopedEmps.some(e => e.uuid === prevEmp)) ? prevEmp : 'ALL';
    advState.taskEmployee = tbEmpSel.value;
  }

  // Inject control bar above attendance grid if not already present
  const attGrid = document.getElementById('attendance-grid');
  if (attGrid && !document.getElementById('adv-attendance-toolbar')) {
    const bar = document.createElement('div');
    bar.id = 'adv-attendance-toolbar';
    bar.className = 'glass-card rounded-2xl p-4 mb-4 border border-amber-500/25 flex flex-wrap items-center justify-between gap-3';
    bar.innerHTML = `
      <div class="flex flex-wrap items-center gap-2">
        <span class="text-[11px] font-extrabold uppercase tracking-wider text-amber-300 mr-1">View Period:</span>
        ${['DAY', 'WEEKLY', 'MONTHLY', 'YEARLY'].map(p => `
          <button type="button" data-adv-period="${p}" onclick="setAdvancePeriod('${p}')"
            class="adv-period-btn px-3 py-1.5 rounded-xl text-xs font-bold border transition cursor-pointer ${advState.period === p ? 'bg-amber-500 text-slate-950 border-amber-400' : 'bg-slate-950/70 text-slate-300 border-white/10 hover:border-amber-400/50'}">
            ${p === 'DAY' ? 'Day' : p === 'WEEKLY' ? 'Weekly' : p === 'MONTHLY' ? 'Monthly' : 'Yearly'}
          </button>
        `).join('')}
      </div>
      <div class="flex flex-wrap items-center gap-2">
        <span class="text-[11px] font-extrabold uppercase tracking-wider text-sky-300 mr-1">Profile Access:</span>
        <select id="adv-access-mode" onchange="setAdvanceAccessMode(this.value)"
          class="px-3 py-1.5 rounded-xl bg-slate-950/90 border border-white/15 text-xs font-bold text-white">
          <option value="ALL">All Employees View</option>
          <option value="LIMITED">Limited View</option>
          <option value="OWN">Own Profile Only</option>
        </select>
        <select id="adv-own-emp-select" onchange="setAdvanceOwnEmployee(this.value)"
          class="px-3 py-1.5 rounded-xl bg-slate-950/90 border border-white/15 text-xs text-amber-200"></select>
      </div>
    `;
    attGrid.parentNode.insertBefore(bar, attGrid);
    ensureAdvanceControlsInjected();
  }

  // Inject Task Breakdown & Export panel inside #tab-view-taskmanager if not already present
  const tmView = document.getElementById('tab-view-taskmanager');
  if (tmView && !document.getElementById('adv-task-breakdown-panel')) {
    const panel = document.createElement('div');
    panel.id = 'adv-task-breakdown-panel';
    panel.className = 'glass-card rounded-3xl p-5 border border-sky-500/30 space-y-4';
    panel.innerHTML = `
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
          <h3 class="font-display text-base font-extrabold text-white flex items-center gap-2">
            <i class="fa-solid fa-layer-group text-sky-400"></i> Task Breakdown, Filters & Instant Export
          </h3>
          <p class="text-xs text-slate-400">Filter by Recently Task Data, Most Task, Completed, Pending, Working, or Cancel — for Single or All Employees</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
          <select id="adv-tb-employee" onchange="setAdvanceTaskBreakdown(advState.taskCategory, this.value)"
            class="px-3 py-2 rounded-xl bg-slate-950/90 border border-white/15 text-xs font-bold text-white"></select>
          <button type="button" onclick="exportAdvanceTaskReport('excel')"
            class="px-3.5 py-2 rounded-xl bg-emerald-500/20 hover:bg-emerald-500/35 border border-emerald-400/50 text-emerald-200 text-xs font-extrabold cursor-pointer transition">
            <i class="fa-solid fa-file-excel mr-1"></i> Export Excel (.xlsx)
          </button>
          <button type="button" onclick="exportAdvanceTaskReport('pdf')"
            class="px-3.5 py-2 rounded-xl bg-rose-500/20 hover:bg-rose-500/35 border border-rose-400/50 text-rose-200 text-xs font-extrabold cursor-pointer transition">
            <i class="fa-solid fa-file-pdf mr-1"></i> Export PDF (.pdf)
          </button>
        </div>
      </div>

      <div class="flex flex-wrap items-center gap-2">
        ${[
          { key: 'ALL', label: 'All Tasks' },
          { key: 'RECENT', label: 'Recently Task Data' },
          { key: 'MOST', label: 'Most Task' },
          { key: 'Completed Task', label: 'Completed' },
          { key: 'Pending Task', label: 'Pending' },
          { key: 'Working Task', label: 'Working' },
          { key: 'Cancelled', label: 'Cancel' }
        ].map(btn => `
          <button type="button" data-adv-cat="${btn.key}" onclick="setAdvanceTaskBreakdown('${btn.key}', null)"
            class="adv-cat-btn px-3 py-1.5 rounded-xl text-xs font-bold border transition cursor-pointer ${advState.taskCategory === btn.key ? 'bg-sky-500 text-slate-950 border-sky-400' : 'bg-slate-950/75 text-slate-300 border-white/10 hover:border-sky-400/50'}">
            ${btn.label}
          </button>
        `).join('')}
      </div>

      <div class="overflow-x-auto rounded-2xl border border-white/10 bg-slate-950/60">
        <table class="w-full text-left text-xs">
          <thead class="bg-slate-900/95 text-slate-300 uppercase text-[10px] tracking-wider border-b border-white/10">
            <tr>
              <th class="p-3">#</th>
              <th class="p-3">Employee</th>
              <th class="p-3">Section & Designation</th>
              <th class="p-3">Task & Qty</th>
              <th class="p-3">Status</th>
              <th class="p-3">Deadline</th>
            </tr>
          </thead>
          <tbody id="adv-tb-tbody" class="divide-y divide-white/5"></tbody>
        </table>
      </div>
    `;
    tmView.appendChild(panel);
    ensureAdvanceControlsInjected();
    renderAdvanceTaskBreakdownTable();
  }
}

function setAdvancePeriod(periodKey) {
  advState.period = periodKey;
  document.querySelectorAll('.adv-period-btn').forEach(b => {
    const active = b.getAttribute('data-adv-period') === periodKey;
    b.className = `adv-period-btn px-3 py-1.5 rounded-xl text-xs font-bold border transition cursor-pointer ${active ? 'bg-amber-500 text-slate-950 border-amber-400' : 'bg-slate-950/70 text-slate-300 border-white/10 hover:border-amber-400/50'}`;
  });
  applyAdvanceCardEnhancements();
  renderAdvanceTaskBreakdownTable();
}

function setAdvanceAccessMode(mode) {
  advState.accessMode = mode;
  applyAdvanceCardEnhancements();
}

function setAdvanceOwnEmployee(uuid) {
  advState.ownEmployeeUuid = uuid;
  applyAdvanceCardEnhancements();
}

function setAdvanceTaskBreakdown(category, empUuid) {
  if (category !== null && category !== undefined) advState.taskCategory = category;
  if (empUuid !== null && empUuid !== undefined) advState.taskEmployee = empUuid;

  document.querySelectorAll('.adv-cat-btn').forEach(b => {
    const active = b.getAttribute('data-adv-cat') === advState.taskCategory;
    b.className = `adv-cat-btn px-3 py-1.5 rounded-xl text-xs font-bold border transition cursor-pointer ${active ? 'bg-sky-500 text-slate-950 border-sky-400' : 'bg-slate-950/75 text-slate-300 border-white/10 hover:border-sky-400/50'}`;
  });
  renderAdvanceTaskBreakdownTable();
}

function getAdvanceFilteredTasks() {
  const days = getAdvPeriodDays(advState.period);
  const cutoff = Date.now() - days * 86400000;
  const scopedEmps = typeof getBranchScopedEmployees === 'function' ? getBranchScopedEmployees() : (appState.employees || []);
  const scopedUuidSet = new Set(scopedEmps.map(e => e.uuid));

  let list = (tmState.tasks || []).filter(t => {
    const ts = t.createdAtMs || Date.now();
    const inBranch = scopedUuidSet.has(t.assignedToUuid) || (t.handoverToUuid && scopedUuidSet.has(t.handoverToUuid));
    return inBranch && (advState.period === 'YEARLY' || ts >= cutoff);
  });

  if (advState.taskEmployee && advState.taskEmployee !== 'ALL') {
    list = list.filter(t => t.assignedToUuid === advState.taskEmployee || t.handoverToUuid === advState.taskEmployee);
  }

  if (advState.taskCategory === 'RECENT') {
    list.sort((a, b) => (b.createdAtMs || 0) - (a.createdAtMs || 0));
  } else if (advState.taskCategory === 'MOST') {
    const counts = {};
    list.forEach(t => { counts[t.assignedToUuid] = (counts[t.assignedToUuid] || 0) + 1; });
    list.sort((a, b) => (counts[b.assignedToUuid] || 0) - (counts[a.assignedToUuid] || 0));
  } else if (advState.taskCategory === 'Working Task') {
    list = list.filter(t => t.status === 'Working Task' || t.status === 'Retask' || t.status === 'Completed (Waiting for Approval)');
  } else if (advState.taskCategory && advState.taskCategory !== 'ALL') {
    list = list.filter(t => t.status === advState.taskCategory);
  }

  return list;
}

function renderAdvanceTaskBreakdownTable() {
  const tbody = document.getElementById('adv-tb-tbody');
  if (!tbody) return;

  const rows = getAdvanceFilteredTasks();
  if (!rows.length) {
    tbody.innerHTML = `<tr><td colspan="6" class="p-5 text-center text-slate-400">No tasks found for ${advState.period} (${advState.taskCategory}).</td></tr>`;
    return;
  }

  tbody.innerHTML = rows.map((t, i) => {
    const emp = appState.employees.find(e => e.uuid === t.assignedToUuid) || { name: 'Staff', empId: '-' };
    return `
      <tr class="hover:bg-white/[0.03]">
        <td class="p-3 font-bold text-slate-400">${i + 1}</td>
        <td class="p-3 font-bold text-white">${emp.name} <span class="text-[10px] text-amber-300">(${emp.empId || '-'})</span></td>
        <td class="p-3 text-slate-300">${getAdvSectionLabel(emp)} • <span class="text-sky-300 font-semibold">${getAdvDesignationLabel(emp)}</span></td>
        <td class="p-3 text-slate-200">${t.details || 'Task'} <span class="text-amber-300 font-bold">(Qty: ${t.qty || 1})</span></td>
        <td class="p-3"><span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-500/20 text-amber-200 border border-amber-400/30">${t.status}</span></td>
        <td class="p-3 text-slate-400">${t.deadline ? t.deadline.replace('T', ' ') : 'Today Shift'}</td>
      </tr>
    `;
  }).join('');
}

function exportAdvanceTaskReport(format) {
  const rows = getAdvanceFilteredTasks().map((t, idx) => {
    const emp = appState.employees.find(e => e.uuid === t.assignedToUuid) || { name: 'Staff', empId: '-' };
    return {
      'Sr.': idx + 1,
      'Emp ID': emp.empId || '-',
      'Employee': emp.name,
      'Section': getAdvSectionLabel(emp),
      'Designation': getAdvDesignationLabel(emp),
      'Task Details': t.details || 'Task',
      'Qty': t.qty || 1,
      'Status': t.status,
      'Period': advState.period,
      'Deadline': t.deadline ? t.deadline.replace('T', ' ') : 'Today Shift'
    };
  });

  const baseName = `Mall1_Tandoori_Tasks_${advState.period}_${advState.taskCategory.replace(/\s+/g, '_')}_${getTodayDateKey()}`;
  if (format === 'excel' && typeof XLSX !== 'undefined') {
    const ws = XLSX.utils.json_to_sheet(rows);
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'Tasks');
    XLSX.writeFile(wb, `${baseName}.xlsx`);
    showToast(`Exported ${baseName}.xlsx`, 'success');
  } else if (format === 'pdf' && window.jspdf && window.jspdf.jsPDF) {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF({ orientation: 'landscape' });
    doc.setFontSize(14);
    doc.text(`MALL1 TANDOORI - TASK REPORT (${advState.period} / ${advState.taskCategory})`, 14, 15);
    doc.autoTable({
      startY: 22,
      head: [['#', 'ID', 'Employee', 'Section', 'Designation', 'Task', 'Qty', 'Status', 'Period', 'Deadline']],
      body: rows.map(r => [r['Sr.'], r['Emp ID'], r['Employee'], r['Section'], r['Designation'], r['Task Details'], r['Qty'], r['Status'], r['Period'], r['Deadline']]),
      styles: { fontSize: 8 },
      headStyles: { fillColor: [217, 119, 6] }
    });
    doc.save(`${baseName}.pdf`);
    showToast(`Exported ${baseName}.pdf`, 'success');
  } else {
    showToast('Export library unavailable offline.', 'warning');
  }
}

function applyAdvanceCardEnhancements() {
  ensureAdvanceControlsInjected();
  const grid = document.getElementById('attendance-grid');
  if (!grid || !Array.isArray(appState.employees)) return;

  const days = getAdvPeriodDays(advState.period);
  const cutoff = Date.now() - days * 86400000;

  appState.employees.forEach(emp => {
    const card = grid.querySelector(`button[onclick*="${emp.uuid}"]`)?.closest('.glass-card');
    if (!card) return;

    // Access mode filtering: Own Profile Only or Limited View
    if (advState.accessMode === 'OWN' && advState.ownEmployeeUuid) {
      card.style.display = (emp.uuid === advState.ownEmployeeUuid) ? '' : 'none';
    } else if (advState.accessMode === 'LIMITED') {
      card.style.display = '';
    } else {
      card.style.display = '';
    }

    const empTasks = (tmState.tasks || []).filter(t => {
      const matchEmp = t.assignedToUuid === emp.uuid || t.handoverToUuid === emp.uuid;
      const ts = t.createdAtMs || Date.now();
      return matchEmp && (advState.period === 'YEARLY' || ts >= cutoff);
    });
    const pendingCount = empTasks.filter(t => t.status === 'Pending Task').length;
    const totalCount = Math.max(empTasks.length, 10);
    const ratioStr = `${String(pendingCount).padStart(2, '0')}/${String(totalCount).padStart(2, '0')}`;

    let metaBox = card.querySelector('.adv-emp-meta-box');
    if (!metaBox) {
      metaBox = document.createElement('div');
      metaBox.className = 'adv-emp-meta-box mt-2 px-3 py-2 rounded-xl bg-slate-950/65 border border-white/10 flex flex-wrap items-center justify-between gap-2 text-[11px]';
      card.appendChild(metaBox);
    }

    const accessBadge = advState.accessMode === 'LIMITED'
      ? '<span class="px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-200 text-[10px] font-bold">Limited Access</span>'
      : advState.accessMode === 'OWN'
        ? '<span class="px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-200 text-[10px] font-bold">Own Profile</span>'
        : '<span class="px-2 py-0.5 rounded-full bg-sky-500/20 text-sky-200 text-[10px] font-bold">Full Profile</span>';

    metaBox.innerHTML = `
      <div>
        <span class="text-slate-400">Section:</span> <strong class="text-amber-200">${getAdvSectionLabel(emp)}</strong>
        <span class="mx-1.5 text-slate-600">|</span>
        <span class="text-slate-400">Designation:</span> <strong class="text-sky-200">${getAdvDesignationLabel(emp)}</strong>
      </div>
      <div class="flex items-center gap-2">
        <span class="text-[10px] font-extrabold text-purple-300 bg-purple-500/15 border border-purple-400/30 px-2 py-0.5 rounded-lg">
          Pending (${advState.period}): ${ratioStr}
        </span>
        ${accessBadge}
      </div>
    `;
  });

  renderAdvanceTaskBreakdownTable();
}

const _advOrigRefresh = refreshAllViews;
refreshAllViews = function() {
  _advOrigRefresh();
  if (typeof enhanceAttendanceCardsWithTaskDetails === 'function') {
    enhanceAttendanceCardsWithTaskDetails();
  }
  applyAdvanceCardEnhancements();
};

const _advOrigSwitch = switchMainTab;
switchMainTab = function(tabName) {
  _advOrigSwitch(tabName);
  ensureAdvanceControlsInjected();
  applyAdvanceCardEnhancements();
};

document.addEventListener('DOMContentLoaded', () => {
  setTimeout(() => {
    ensureAdvanceControlsInjected();
    applyAdvanceCardEnhancements();
  }, 220);
});
</script>


<script>
// ============================================================================
// MALL1 TANDOORI — EXECUTIVE UPGRADE PATCH (NO EXISTING CODE ALTERED)
// ============================================================================
(function () {
  const MONTH_APPROVAL_KEY = 'm1t_month_calendar_approvals_v1';
  const TRANSFER_KEY = 'm1t_task_transfers_v1';
  const FIXED_ADMIN_INIT_KEY = 'm1t_admin_seeded_once_v1';

  // 1. ONE-TIME ADMIN SETUP & SHAREABLE APK LOGIN BEHAVIOR
  // Ensures shared app/APK immediately shows Admin Login & Staff/Employee Login
  function ensureOneTimeAdminExists() {
    const existingAdmin = localStorage.getItem(STORAGE_KEYS.ADMIN);
    if (!existingAdmin) {
      const defaultAdmin = {
        fullName: 'Irfan Pitafi (Master Admin)',
        username: 'admin',
        password: '123'
      };
      localStorage.setItem(STORAGE_KEYS.ADMIN, JSON.stringify(defaultAdmin));
      localStorage.setItem(FIXED_ADMIN_INIT_KEY, 'true');
    }
    const setupPanel = document.getElementById('first-time-setup-panel');
    const loginPanel = document.getElementById('login-panel');
    if (setupPanel) setupPanel.classList.add('hidden');
    if (loginPanel) loginPanel.classList.remove('hidden');
  }

  // Hide any stray employee data when on Login Screen
  function enforceCleanAuthScreen() {
    const authScreen = document.getElementById('auth-screen');
    const dashScreen = document.getElementById('dashboard-screen');
    if (!localStorage.getItem(STORAGE_KEYS.SESSION)) {
      if (authScreen) authScreen.classList.remove('hidden');
      if (dashScreen) dashScreen.classList.add('hidden');
    }
  }

  // 2. REMOVE EXTRA BOX SHOWN IN ATTACHED IMAGE (220138.jpg) FROM ATTENDANCE CARDS
  function removeExtraAttendanceCardBox() {
    document.querySelectorAll('.adv-emp-meta-box').forEach(el => el.remove());
  }

  if (typeof applyAdvanceCardEnhancements === 'function') {
    const _origAdvEnhance = applyAdvanceCardEnhancements;
    applyAdvanceCardEnhancements = function () {
      _origAdvEnhance();
      removeExtraAttendanceCardBox();
    };
  }

  // 3. DYNAMIC TASK COUNTER FORMATTER (0/0, 0/1, 1/1, 01/10, 01/100, etc.)
  function formatDynamicTaskCounter(completed, total) {
    if (!total || total <= 0) return '0/0';
    const padWidth = total >= 100 ? 3 : total >= 10 ? 2 : 1;
    const cStr = String(completed).padStart(padWidth, '0');
    const tStr = String(total).padStart(padWidth, '0');
    return `${cStr}/${tStr}`;
  }

  function getExactEmployeeTaskCounts(empUuid) {
    const tasks = (typeof tmState !== 'undefined' && Array.isArray(tmState.tasks)) ? tmState.tasks : [];
    const assigned = tasks.filter(t => t.assignedToUuid === empUuid);
    const completed = assigned.filter(t => t.status === 'Completed Task');
    return {
      completedCount: completed.length,
      totalCount: assigned.length,
      ratioText: formatDynamicTaskCounter(completed.length, assigned.length),
      assigned,
      completed
    };
  }

  // 4. LIVE COUNTING DURATION FORMATTER: 00:00 (HR:MM) OR 1d 01:00 IF > 24 HR
  function formatLiveHoursMinutesWithDays(diffMs) {
    const absMs = Math.abs(diffMs);
    const totalMinutes = Math.floor(absMs / 60000);
    const totalHours = Math.floor(totalMinutes / 60);
    const mins = totalMinutes % 60;

    if (totalHours >= 24) {
      const days = Math.floor(totalHours / 24);
      const remHours = totalHours % 24;
      return `${days}d ${String(remHours).padStart(2, '0')}:${String(mins).padStart(2, '0')}`;
    }
    return `${String(totalHours).padStart(2, '0')}:${String(mins).padStart(2, '0')}`;
  }

  // 5. EMPLOYEE PROFILE CALENDAR (4 OPTIONS: Present, Absent, Leave, Sick + Whole Month Submit + Admin Approval)
  let monthApprovals = {};
  try {
    monthApprovals = JSON.parse(localStorage.getItem(MONTH_APPROVAL_KEY) || '{}');
  } catch (e) {
    monthApprovals = {};
  }

  function saveMonthApprovals() {
    localStorage.setItem(MONTH_APPROVAL_KEY, JSON.stringify(monthApprovals));
  }

  function isSeniorOrAdminUser() {
    const s = appState.currentSession;
    if (!s) return false;
    if (s.isAdmin || s.permission === 'FULL') return true;
    const seniorRoles = ['Admin', 'CEO', 'GM', 'GM Sb', 'OM', 'Operation Manager', 'RM', 'RM Sb', 'Supervisors'];
    return seniorRoles.includes(s.role);
  }

  window.openEditableAttendanceCalendarModal = function (empUuid, monthOffset = 0) {
    const emp = appState.employees.find(e => e.uuid === empUuid);
    if (!emp) return;

    activeCalendarEmpUuid = empUuid;
    activeCalMonthOffset = monthOffset;

    if (!attCalState[empUuid]) attCalState[empUuid] = {};

    const base = new Date();
    const targetDate = new Date(base.getFullYear(), base.getMonth() + monthOffset, 1);
    const year = targetDate.getFullYear();
    const monthIdx = targetDate.getMonth();
    const monthPrefix = `${year}-${String(monthIdx + 1).padStart(2, '0')}`;
    const approvalKey = `${empUuid}_${monthPrefix}`;
    const monthReq = monthApprovals[approvalKey] || { status: 'NOT_SUBMITTED', days: {} };
    const isAdminOrSenior = isSeniorOrAdminUser();

    document.getElementById('eac-modal-title').textContent = `${emp.name} (${emp.empId}) — Attendance & Leave Calendar`;
    document.getElementById('eac-modal-sub').textContent = isAdminOrSenior
      ? `Admin / Senior Control: Click any day to edit, or Approve/Reject submitted month.`
      : `Select Present, Absent, Leave, or Sick (1-click locked after marking) & Submit whole month anytime.`;
    document.getElementById('eac-month-label').textContent = targetDate.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });

    const picker = document.getElementById('eac-status-picker');
    if (picker) {
      picker.innerHTML = `
        <option value="Present">Present</option>
        <option value="Absent">Absent</option>
        <option value="Leave">Leave</option>
        <option value="Sick">Sick</option>
        ${isAdminOrSenior ? '<option value="CLEAR">Clear Mark (Admin)</option>' : ''}
      `;
    }

    const empMarks = attCalState[empUuid] || {};
    const counts = { Present: 0, Absent: 0, Leave: 0, Sick: 0 };
    Object.entries(empMarks).forEach(([dKey, entry]) => {
      const val = typeof entry === 'object' ? entry.status : entry;
      if (dKey.startsWith(monthPrefix) && counts[val] !== undefined) {
        counts[val]++;
      }
    });

    const reqBadge = monthReq.status === 'APPROVED'
      ? `<span class="px-2.5 py-1 rounded-full bg-emerald-500/20 border border-emerald-400 text-emerald-300 text-[11px] font-extrabold">APPROVED BY ADMIN</span>`
      : monthReq.status === 'REJECTED'
        ? `<span class="px-2.5 py-1 rounded-full bg-rose-500/20 border border-rose-400 text-rose-300 text-[11px] font-extrabold">REJECTED BY ADMIN</span>`
        : monthReq.status === 'PENDING'
          ? `<span class="px-2.5 py-1 rounded-full bg-amber-500/20 border border-amber-400 text-amber-300 text-[11px] font-extrabold">PENDING ADMIN APPROVAL</span>`
          : `<span class="px-2.5 py-1 rounded-full bg-slate-800 border border-white/10 text-slate-300 text-[11px] font-bold">DRAFT / OPEN MONTH</span>`;

    document.getElementById('eac-summary-strip').innerHTML = `
      <div class="p-2 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-center"><span class="text-[10px] text-emerald-300 block">Present</span><strong class="text-white">${counts.Present}</strong></div>
      <div class="p-2 rounded-xl bg-rose-500/15 border border-rose-500/30 text-center"><span class="text-[10px] text-rose-300 block">Absent</span><strong class="text-white">${counts.Absent}</strong></div>
      <div class="p-2 rounded-xl bg-purple-500/15 border border-purple-500/30 text-center"><span class="text-[10px] text-purple-300 block">Leave</span><strong class="text-white">${counts.Leave}</strong></div>
      <div class="p-2 rounded-xl bg-sky-500/15 border border-sky-500/30 text-center"><span class="text-[10px] text-sky-300 block">Sick</span><strong class="text-white">${counts.Sick}</strong></div>
      <div class="col-span-2 p-2 rounded-xl bg-slate-950/90 border border-white/10 flex flex-col items-center justify-center gap-1">
        ${reqBadge}
        <div class="flex flex-wrap gap-1.5 mt-1">
          <button type="button" onclick="submitWholeMonthCalendar('${empUuid}', '${monthPrefix}')"
            class="px-3 py-1 rounded-lg ember-gradient text-white text-[10px] font-extrabold cursor-pointer">
            Submit Month
          </button>
          ${isAdminOrSenior ? `
            <button type="button" onclick="decideMonthCalendarApproval('${empUuid}', '${monthPrefix}', 'APPROVED')"
              class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-[10px] font-extrabold cursor-pointer">
              Approve
            </button>
            <button type="button" onclick="decideMonthCalendarApproval('${empUuid}', '${monthPrefix}', 'REJECTED')"
              class="px-2.5 py-1 rounded-lg bg-rose-600 hover:bg-rose-500 text-white text-[10px] font-extrabold cursor-pointer">
              Reject
            </button>
          ` : ''}
        </div>
      </div>
    `;

    const firstDayDow = new Date(year, monthIdx, 1).getDay();
    const daysInMonth = new Date(year, monthIdx + 1, 0).getDate();
    const todayKey = getTodayDateKey();
    const gridEl = document.getElementById('eac-calendar-grid');

    let cellsHtml = '';
    for (let b = 0; b < firstDayDow; b++) {
      cellsHtml += `<div class="h-14 rounded-xl bg-slate-950/30 border border-white/5"></div>`;
    }

    for (let dayNum = 1; dayNum <= daysInMonth; dayNum++) {
      const dateStr = `${year}-${String(monthIdx + 1).padStart(2, '0')}-${String(dayNum).padStart(2, '0')}`;
      const rawEntry = empMarks[dateStr];
      const marked = typeof rawEntry === 'object' ? rawEntry.status : (rawEntry || '');
      const dayApproval = typeof rawEntry === 'object' ? (rawEntry.approval || 'Pending') : (marked ? (monthReq.status === 'APPROVED' ? 'Approved' : monthReq.status === 'REJECTED' ? 'Rejected' : 'Pending') : '');
      const isToday = dateStr === todayKey;

      let styleCls = 'bg-slate-900/90 border-white/10 text-slate-300 hover:border-amber-400/50';
      if (marked === 'Present') styleCls = 'bg-emerald-500/25 border-emerald-400 text-emerald-200';
      else if (marked === 'Absent') styleCls = 'bg-rose-600/30 border-rose-400 text-rose-200';
      else if (marked === 'Leave') styleCls = 'bg-purple-500/25 border-purple-400 text-purple-200';
      else if (marked === 'Sick') styleCls = 'bg-sky-500/25 border-sky-400 text-sky-200';

      const approvalTagColor = dayApproval === 'Approved' ? 'text-emerald-300' : dayApproval === 'Rejected' ? 'text-rose-300' : 'text-amber-300';

      cellsHtml += `
        <button type="button" onclick="toggleAttendanceCalendarDay('${empUuid}', '${dateStr}')"
          class="h-14 p-1 rounded-xl border ${styleCls} ${isToday ? 'ring-2 ring-amber-400' : ''} flex flex-col items-center justify-center cursor-pointer transition">
          <span class="text-xs font-extrabold leading-none">${dayNum}</span>
          <span class="text-[9px] font-bold truncate max-w-full mt-0.5">${marked || '-'}</span>
          ${marked ? `<span class="text-[8px] font-extrabold ${approvalTagColor}">${dayApproval}</span>` : ''}
        </button>
      `;
    }

    gridEl.innerHTML = cellsHtml;
    const modal = document.getElementById('editable-att-calendar-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  };

  window.toggleAttendanceCalendarDay = function (empUuid, dateStr) {
    const isAdminOrSenior = isSeniorOrAdminUser();
    if (!attCalState[empUuid]) attCalState[empUuid] = {};
    const existing = attCalState[empUuid][dateStr];

    if (existing && !isAdminOrSenior) {
      showToast('Locked: Once marked, only Admin or relevant Senior can modify this date.', 'warning');
      return;
    }

    const pickerVal = document.getElementById('eac-status-picker')?.value || 'Present';
    if (pickerVal === 'CLEAR' && isAdminOrSenior) {
      delete attCalState[empUuid][dateStr];
    } else {
      attCalState[empUuid][dateStr] = {
        status: pickerVal,
        approval: isAdminOrSenior ? 'Approved' : 'Pending',
        markedBy: appState.currentSession?.name || 'Employee'
      };
    }

    saveAttCalData();
    openEditableAttendanceCalendarModal(empUuid, activeCalMonthOffset);
    if (appState.currentSession?.permission === 'EMPLOYEE_SELF' || appState.currentSession?.role === 'Employee') {
      renderEmployeeSelfPortal();
    }
  };

  window.submitWholeMonthCalendar = function (empUuid, monthPrefix) {
    const approvalKey = `${empUuid}_${monthPrefix}`;
    const empMarks = attCalState[empUuid] || {};
    let count = 0;
    Object.keys(empMarks).forEach(k => {
      if (k.startsWith(monthPrefix)) {
        count++;
        if (typeof empMarks[k] === 'object' && empMarks[k].approval !== 'Approved') {
          empMarks[k].approval = 'Pending';
        }
      }
    });
    if (count === 0) {
      showToast('Mark at least one day on the calendar before submitting the month.', 'warning');
      return;
    }
    monthApprovals[approvalKey] = {
      empUuid,
      monthPrefix,
      status: 'PENDING',
      submittedAt: getPKTDateParts().time12Short + ' PKT'
    };
    saveAttCalData();
    saveMonthApprovals();
    openEditableAttendanceCalendarModal(empUuid, activeCalMonthOffset);
    showToast(`Submitted ${monthPrefix} calendar (${count} days) to Admin for Approval!`, 'success');
  };

  window.decideMonthCalendarApproval = function (empUuid, monthPrefix, decision) {
    if (!isSeniorOrAdminUser()) {
      showToast('Only Admin or Senior can Approve or Reject submitted calendars.', 'error');
      return;
    }
    const approvalKey = `${empUuid}_${monthPrefix}`;
    monthApprovals[approvalKey] = {
      ...(monthApprovals[approvalKey] || {}),
      empUuid,
      monthPrefix,
      status: decision,
      decidedBy: appState.currentSession?.name || 'Admin'
    };

    const empMarks = attCalState[empUuid] || {};
    Object.keys(empMarks).forEach(k => {
      if (k.startsWith(monthPrefix)) {
        const st = typeof empMarks[k] === 'object' ? empMarks[k].status : empMarks[k];
        empMarks[k] = {
          status: st,
          approval: decision === 'APPROVED' ? 'Approved' : 'Rejected'
        };
      }
    });

    saveAttCalData();
    saveMonthApprovals();
    openEditableAttendanceCalendarModal(empUuid, activeCalMonthOffset);
    refreshAllViews();
    showToast(`Month ${monthPrefix} marked as ${decision}!`, decision === 'APPROVED' ? 'success' : 'warning');
  };

  // 6. TASK MANAGER: REMOVE HANDOVER ON ASSIGN + TRANSFER WORKFLOW WITH APPROVAL
  let transferRequests = {};
  try {
    transferRequests = JSON.parse(localStorage.getItem(TRANSFER_KEY) || '{}');
  } catch (e) {
    transferRequests = {};
  }
  function saveTransferRequests() {
    localStorage.setItem(TRANSFER_KEY, JSON.stringify(transferRequests));
  }

  function hideHandoverFieldInAssignForm() {
    const handoverSel = document.getElementById('tm-handover-to');
    if (handoverSel && handoverSel.parentElement) {
      handoverSel.value = '';
      handoverSel.parentElement.classList.add('hidden');
    }
  }

  window.requestTaskTransfer = function (taskId) {
    const task = tmState.tasks.find(t => t.id === taskId);
    if (!task) return;
    const candidates = appState.employees.filter(e => e.uuid !== task.assignedToUuid);
    if (!candidates.length) {
      showToast('No other employee available to transfer this task.', 'warning');
      return;
    }
    const choices = candidates.map((e, i) => `${i + 1}. ${e.name} (${e.empId})`).join('\n');
    const pick = prompt(`Transfer Task "${task.details}" to which employee?\nEnter number:\n${choices}`, '1');
    if (!pick) return;
    const idx = parseInt(pick, 10) - 1;
    const targetEmp = candidates[idx];
    if (!targetEmp) {
      showToast('Invalid selection.', 'error');
      return;
    }
    if (!confirm(`Submit transfer request of "${task.details}" to ${targetEmp.name} (${targetEmp.empId}) for Assigner approval?`)) {
      return;
    }
    transferRequests[taskId] = {
      taskId,
      fromUuid: task.assignedToUuid,
      toUuid: targetEmp.uuid,
      toName: targetEmp.name,
      toEmpId: targetEmp.empId,
      status: 'PENDING_APPROVAL',
      submittedAt: getPKTDateParts().time12Short + ' PKT'
    };
    saveTransferRequests();
    renderTaskManager();
    if (appState.currentSession?.permission === 'EMPLOYEE_SELF' || appState.currentSession?.role === 'Employee') {
      renderEmployeeSelfPortal();
    }
    showToast(`Transfer submitted to ${targetEmp.name} — Pending Assigner Approval.`, 'info');
  };

  window.decideTaskTransfer = function (taskId, approve) {
    const req = transferRequests[taskId];
    const task = tmState.tasks.find(t => t.id === taskId);
    if (!req || !task) return;
    if (approve) {
      task.assignedToUuid = req.toUuid;
      task.status = 'Pending Task';
      req.status = 'APPROVED';
      showToast(`Task transfer to ${req.toName} Approved!`, 'success');
    } else {
      req.status = 'REJECTED';
      showToast(`Task transfer request Rejected.`, 'warning');
    }
    saveTaskManagerData();
    saveTransferRequests();
    renderTaskManager();
  };

  const _origRenderTaskManager = renderTaskManager;
  renderTaskManager = function () {
    hideHandoverFieldInAssignForm();
    _origRenderTaskManager();

    const tbody = document.getElementById('tm-tasks-tbody');
    const scopedEmps = typeof getBranchScopedEmployees === 'function' ? getBranchScopedEmployees() : appState.employees;
    const scopedUuidSet = new Set(scopedEmps.map(e => e.uuid));
    if (tbody) {
      const empFilter = document.getElementById('tm-filter-employee')?.value || 'ALL';
      const statusFilter = document.getElementById('tm-filter-status')?.value || 'ALL';
      const list = tmState.tasks.filter(t => {
        const inBranch = scopedUuidSet.has(t.assignedToUuid) || (t.handoverToUuid && scopedUuidSet.has(t.handoverToUuid));
        const matchEmp = empFilter === 'ALL' || t.assignedToUuid === empFilter;
        const matchSt = statusFilter === 'ALL' || t.status === statusFilter;
        return inBranch && matchEmp && matchSt;
      });

      if (list.length) {
        tbody.innerHTML = list.map((t, idx) => {
          const emp = appState.employees.find(e => e.uuid === t.assignedToUuid) || { name: 'Staff', empId: '-' };
          const dueMs = t.deadline ? new Date(t.deadline).getTime() : 0;
          const diffMs = dueMs ? (dueMs - Date.now()) : 0;
          const isOverdue = dueMs && t.status !== 'Completed Task' && t.status !== 'Cancelled' && diffMs < 0;
          const liveCounterStr = dueMs ? formatLiveHoursMinutesWithDays(diffMs) : '00:00';
          const trReq = transferRequests[t.id];
          const canTransfer = ['Pending Task', 'Working Task', 'Cancelled'].includes(t.status);

          const starsHtml = t.status === 'Completed (Waiting for Approval)'
            ? [1, 2, 3, 4, 5].map(n =>
                `<button type="button" onclick="setTaskRating('${t.id}', ${n})" title="Rate ${n} star(s)" class="cursor-pointer text-sm ${n <= (t.rating || 0) ? 'text-amber-400' : 'text-slate-600 hover:text-amber-300'}">★</button>`
              ).join('')
            : t.status === 'Completed Task'
              ? (Number(t.rating) > 0
                  ? `<span class="text-amber-400 text-xs font-bold">${'★'.repeat(Number(t.rating))}</span>`
                  : `<span class="text-[10px] text-slate-400">Approved</span>`)
              : `<span class="text-[10px] text-slate-500 italic">Rate on Submit</span>`;

          return `
            <tr class="hover:bg-white/[0.02]">
              <td class="p-3 font-bold text-slate-300">${idx + 1}</td>
              <td class="p-3">
                <div class="font-bold text-white">${emp.name}</div>
                <div class="text-[10px] text-amber-300">By: ${t.assignedByRole || 'Admin'} • Rev: ${t.reviewer || 'Admin'}</div>
              </td>
              <td class="p-3 text-slate-200 max-w-xs">${t.details}</td>
              <td class="p-3 font-extrabold text-sky-300">${t.qty || 1}</td>
              <td class="p-3 text-[11px]">
                <div class="text-emerald-300 font-semibold">${emp.name}</div>
                ${trReq && trReq.status === 'PENDING_APPROVAL'
                  ? `<div class="mt-1 p-1.5 rounded bg-amber-500/15 border border-amber-400/40 text-amber-200 text-[10px] font-bold">
                      Pending Transfer Approval → ${trReq.toName}
                      <div class="flex gap-1 mt-1">
                        <button type="button" onclick="decideTaskTransfer('${t.id}', true)" class="px-2 py-0.5 rounded bg-emerald-600 text-white text-[9px] font-bold cursor-pointer">Approve</button>
                        <button type="button" onclick="decideTaskTransfer('${t.id}', false)" class="px-2 py-0.5 rounded bg-rose-600 text-white text-[9px] font-bold cursor-pointer">Reject</button>
                      </div>
                    </div>`
                  : ''}
              </td>
              <td class="p-3 text-[11px]">
                <div class="text-slate-400">Start: ${t.createdAt || '-'}</div>
                <div class="${isOverdue ? 'text-rose-400 font-extrabold' : 'text-sky-300'}">Due: ${t.deadline ? t.deadline.replace('T', ' ') : '-'}</div>
                <div class="mt-0.5 font-mono text-[11px] font-extrabold ${isOverdue ? 'text-rose-400' : 'text-emerald-300'}">
                  ${isOverdue ? `OVERDUE: ${liveCounterStr}` : `LIVE: ${liveCounterStr}`}
                </div>
              </td>
              <td class="p-3 whitespace-nowrap">${starsHtml}</td>
              <td class="p-3 space-y-1.5">
                <span class="inline-block px-2 py-0.5 rounded-full border text-[10px] font-bold bg-amber-500/20 text-amber-200 border-amber-400/30">${t.status}</span>
                <div class="flex flex-wrap gap-1 pt-0.5">
                  ${t.status === 'Pending Task' ? `<button type="button" onclick="updateTaskStatus('${t.id}', 'Working Task')" class="px-2 py-0.5 rounded bg-sky-600 text-white text-[10px] font-bold cursor-pointer">Start</button>` : ''}
                  ${['Working Task', 'Pending Task', 'Retask'].includes(t.status) ? `<button type="button" onclick="updateTaskStatus('${t.id}', 'Completed (Waiting for Approval)')" class="px-2 py-0.5 rounded bg-amber-600 text-white text-[10px] font-bold cursor-pointer">Submit</button>` : ''}
                  ${t.status === 'Completed (Waiting for Approval)' ? `<button type="button" onclick="updateTaskStatus('${t.id}', 'Completed Task')" class="px-2 py-0.5 rounded bg-emerald-600 text-white text-[10px] font-bold cursor-pointer">Approve</button>` : ''}
                  ${canTransfer ? `<button type="button" onclick="requestTaskTransfer('${t.id}')" class="px-2 py-0.5 rounded bg-purple-600 text-white text-[10px] font-bold cursor-pointer">Transfer</button>` : ''}
                  <button type="button" onclick="updateTaskStatus('${t.id}', 'Retask')" class="px-2 py-0.5 rounded bg-white/10 text-amber-300 text-[10px] font-bold cursor-pointer">Retask</button>
                  <button type="button" onclick="updateTaskStatus('${t.id}', 'Cancelled')" class="px-2 py-0.5 rounded bg-rose-500/20 text-rose-300 text-[10px] font-bold cursor-pointer">Cancel</button>
                  <button type="button" onclick="editTaskItem('${t.id}')" class="px-2 py-0.5 rounded bg-white/10 text-slate-200 text-[10px] font-bold cursor-pointer"><i class="fa-solid fa-pen"></i></button>
                </div>
              </td>
            </tr>
          `;
        }).join('');
      }
    }

    const repGrid = document.getElementById('tm-employee-reputation-grid');
    if (repGrid) {
      repGrid.innerHTML = scopedEmps.length ? scopedEmps.map(emp => {
        const st = getEmployeeTaskStats(emp.uuid);
        const exact = getExactEmployeeTaskCounts(emp.uuid);
        const pct = exact.totalCount > 0 ? Math.min(100, Math.round((exact.completedCount / exact.totalCount) * 100)) : 0;
        const deg = Math.round((pct / 100) * 360);
        const primaryTask = st.active[0] || st.assigned[0];

        return `
          <div onclick="openTmCalendarModal('${emp.uuid}')" class="p-4 rounded-2xl bg-slate-950/85 border border-white/10 hover:border-amber-500/40 transition cursor-pointer space-y-3">
            <div class="flex items-start justify-between gap-3">
              <div class="flex items-center gap-3 min-w-0">
                <img src="${emp.photo}" class="w-14 h-14 rounded-2xl object-cover border-2 border-amber-400 shrink-0" />
                <div class="min-w-0">
                  <div class="flex items-center gap-1.5">
                    <span class="px-2 py-0.5 rounded bg-amber-500/20 text-amber-300 text-[10px] font-extrabold">${emp.empId}</span>
                    <span class="text-[11px] font-extrabold text-emerald-300">${st.reputationScore}% Rep</span>
                  </div>
                  <h4 class="font-display text-sm font-extrabold text-white truncate mt-0.5">${emp.name}</h4>
                  <p class="text-[11px] text-slate-400 truncate">${emp.section} • ${emp.role || 'Staff'}</p>
                </div>
              </div>
              <div class="flex flex-col items-center shrink-0">
                <div class="w-14 h-14 rounded-full flex items-center justify-center" style="background: conic-gradient(#10b981 ${deg}deg, #1e293b ${deg}deg);">
                  <div class="w-11 h-11 rounded-full bg-[#080d1a] flex items-center justify-center text-[11px] font-extrabold text-white">
                    ${exact.ratioText}
                  </div>
                </div>
                <span class="text-[9px] text-amber-300 font-bold mt-1">${st.avgRating}★ Rating</span>
              </div>
            </div>
            <div class="p-2.5 rounded-xl bg-white/[0.03] border border-white/5 text-[11px] space-y-1">
              <div class="flex items-center justify-between gap-2">
                <span class="font-bold text-white truncate">${primaryTask ? primaryTask.details : 'No active task assigned'}</span>
                <span class="px-2 py-0.5 rounded bg-sky-500/20 text-sky-300 font-extrabold text-[10px] shrink-0">Qty: ${primaryTask ? (primaryTask.qty || 1) : 0}</span>
              </div>
              <div class="text-[10px] text-slate-400">
                Deadline: <span class="text-amber-300 font-semibold">${primaryTask && primaryTask.deadline ? primaryTask.deadline.replace('T', ' ') : 'Not set'}</span>
              </div>
            </div>
          </div>
        `;
      }).join('') : `<p class="col-span-full text-xs text-slate-400">No employees found in selected branch.</p>`;
    }
  };

  window.buildEmployeeSelfTasksHTML = function (empUuid) {
    const exact = getExactEmployeeTaskCounts(empUuid);
    const pct = exact.totalCount > 0 ? Math.min(100, Math.round((exact.completedCount / exact.totalCount) * 100)) : 0;
    const deg = Math.round((pct / 100) * 360);
    const myTasks = exact.assigned;

    const headerBar = `
      <div class="flex flex-wrap items-center justify-between gap-3 pb-2 border-b border-white/10">
        <div class="flex items-center gap-3">
          <div onclick="openTmCalendarModal('${empUuid}')" title="Click to see all task records"
            class="w-14 h-14 rounded-full flex items-center justify-center cursor-pointer shrink-0"
            style="background: conic-gradient(#10b981 ${deg}deg, #1e293b ${deg}deg);">
            <div class="w-11 h-11 rounded-full bg-[#080d1a] flex items-center justify-center text-xs font-extrabold text-amber-300">
              ${exact.ratioText}
            </div>
          </div>
          <div>
            <h4 class="text-xs font-extrabold uppercase tracking-wider text-amber-300">Completed Tasks (${exact.ratioText})</h4>
            <button type="button" onclick="openTmCalendarModal('${empUuid}')" class="text-[11px] text-sky-300 hover:underline font-bold cursor-pointer">
              Click to view full task records
            </button>
          </div>
        </div>
        <div class="flex items-center gap-2">
          <button type="button" onclick="openEditableAttendanceCalendarModal('${empUuid}')"
            class="px-3 py-1.5 rounded-xl bg-amber-500/20 hover:bg-amber-500/30 border border-amber-400/40 text-amber-200 text-xs font-bold cursor-pointer">
            <i class="fa-regular fa-calendar-days mr-1"></i> Attendance Calendar & Month Submit
          </button>
        </div>
      </div>
    `;

    if (!myTasks.length) {
      return `${headerBar}<p class="text-xs text-slate-400 pt-2">No tasks assigned yet (0/0).</p>`;
    }

    return `
      ${headerBar}
      <div class="space-y-2 pt-1">
        ${myTasks.map(t => {
          const trReq = transferRequests[t.id];
          const canTransfer = ['Pending Task', 'Working Task', 'Cancelled'].includes(t.status);
          const dueMs = t.deadline ? new Date(t.deadline).getTime() : 0;
          const diffMs = dueMs ? (dueMs - Date.now()) : 0;
          const liveTime = dueMs ? formatLiveHoursMinutesWithDays(diffMs) : '00:00';
          return `
            <div class="p-3 rounded-xl bg-slate-900/90 border border-white/10 flex flex-wrap items-center justify-between gap-2 text-xs">
              <div>
                <p class="font-bold text-white">${t.details} <span class="text-sky-300">(Qty: ${t.qty || 1})</span></p>
                <p class="text-[10px] text-slate-400">Assigner: <strong class="text-amber-300">${t.assignedByRole || 'Admin'}</strong> • Timer: <strong class="${diffMs < 0 ? 'text-rose-400' : 'text-emerald-300'}">${liveTime}</strong></p>
                ${trReq && trReq.status === 'PENDING_APPROVAL' ? `<span class="inline-block mt-1 px-2 py-0.5 rounded bg-purple-500/20 text-purple-200 text-[10px] font-bold">Transfer to ${trReq.toName}: Pending</span>` : ''}
              </div>
              <div class="flex items-center gap-1.5">
                <span class="px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-300 text-[10px] font-bold">${t.status}</span>
                ${t.status === 'Pending Task' ? `<button type="button" onclick="updateTaskStatus('${t.id}', 'Working Task'); renderEmployeeSelfPortal();" class="px-2.5 py-1 rounded bg-sky-600 text-white text-[10px] font-bold cursor-pointer">Start</button>` : ''}
                ${['Working Task', 'Pending Task', 'Retask'].includes(t.status) ? `<button type="button" onclick="updateTaskStatus('${t.id}', 'Completed (Waiting for Approval)'); renderEmployeeSelfPortal();" class="px-2.5 py-1 rounded bg-emerald-600 text-white text-[10px] font-bold cursor-pointer">Submit</button>` : ''}
                ${canTransfer ? `<button type="button" onclick="requestTaskTransfer('${t.id}')" class="px-2.5 py-1 rounded bg-purple-600 text-white text-[10px] font-bold cursor-pointer">Transfer</button>` : ''}
              </div>
            </div>
          `;
        }).join('')}
      </div>
    `;
  };

  // 7. ATTENDANCE PANEL: NO DUPLICATE TIME BELOW DUTY IN + AUTOMATIC OVERTIME AFTER 10h/12h DUTY (INCLUDING CROSS-MIDNIGHT AFTER 12:00 AM)
  const _origUpdateCountdowns = updateLiveLateAndDutyCountdowns;
  updateLiveLateAndDutyCountdowns = function () {
    _origUpdateCountdowns();

    appState.employees.forEach(emp => {
      const cardTimerEl = document.getElementById(`emp-duty-countdown-${emp.uuid}`);
      const selfTimerEl = document.getElementById(`emp-self-countdown-${emp.uuid}`);
      const circleTextEl = document.getElementById(`emp-circle-text-${emp.uuid}`);
      const selfCircleTextEl = document.getElementById(`emp-self-circle-text-${emp.uuid}`);
      const circleTopEl = document.getElementById(`emp-circle-top-${emp.uuid}`);
      const selfCircleTopEl = document.getElementById(`emp-self-circle-top-${emp.uuid}`);

      if (emp.status === 'IN' && emp.dutyInTimestamp) {
        const workedMs = Math.max(0, Date.now() - emp.dutyInTimestamp);
        const fixedDutyHours = Number(emp.fixedDutyHours) || 12;
        const fixedDutyMs = fixedDutyHours * 3600 * 1000;
        const overtimeMs = workedMs > fixedDutyMs ? (workedMs - fixedDutyMs) : 0;

        const workedShort = formatHoursMinutesSeconds(workedMs).slice(0, 7);
        if (overtimeMs > 0) {
          const otShort = formatHoursMinutesSeconds(overtimeMs).slice(0, 7);
          if (circleTopEl) circleTopEl.textContent = 'OT LIVE';
          if (selfCircleTopEl) selfCircleTopEl.textContent = 'OT LIVE';
          if (circleTextEl) circleTextEl.innerHTML = `${workedShort}<br><span class="text-amber-300 text-[8px]">+${otShort}</span>`;
          if (selfCircleTextEl) selfCircleTextEl.innerHTML = `${workedShort}<br><span class="text-amber-300 text-[8px]">+${otShort}</span>`;
          if (cardTimerEl) {
            cardTimerEl.innerHTML = `<span class="text-amber-300 font-extrabold"><i class="fa-solid fa-bolt mr-1"></i>Overtime Active: +${formatHoursMinutesSeconds(overtimeMs)} (After ${fixedDutyHours}h Shift)</span>`;
          }
          if (selfTimerEl) {
            selfTimerEl.innerHTML = `<span class="text-amber-300 font-extrabold"><i class="fa-solid fa-bolt mr-1"></i>Overtime Active: +${formatHoursMinutesSeconds(overtimeMs)}</span>`;
          }
        } else {
          if (cardTimerEl) {
            cardTimerEl.innerHTML = `<span class="text-emerald-400 font-bold"><i class="fa-solid fa-circle-check mr-1"></i>Shift Active (${fixedDutyHours}h Duty • OT starts after ${fixedDutyHours}h)</span>`;
          }
          if (selfTimerEl) {
            selfTimerEl.innerHTML = `<span class="text-emerald-400 font-bold"><i class="fa-solid fa-circle-check mr-1"></i>Shift Active (${fixedDutyHours}h Duty)</span>`;
          }
        }
      }
    });
  };

  window.enhanceAttendanceCardsWithTaskDetails = function () {
    removeExtraAttendanceCardBox();
    const grid = document.getElementById('attendance-grid');
    if (!grid) return;

    appState.employees.forEach(emp => {
      const card = grid.querySelector(`button[onclick*="${emp.uuid}"]`)?.closest('.glass-card');
      if (!card) return;
      const oldBox = card.querySelector('.tm-inline-task-box');
      if (oldBox) oldBox.remove();

      const exact = getExactEmployeeTaskCounts(emp.uuid);
      const latestTask = exact.assigned[0];
      const pct = exact.totalCount > 0 ? Math.min(100, Math.round((exact.completedCount / exact.totalCount) * 100)) : 0;
      const deg = Math.round((pct / 100) * 360);

      const extraDiv = document.createElement('div');
      extraDiv.className = 'tm-inline-task-box mt-2.5 p-3 rounded-2xl bg-slate-950/75 border border-amber-500/20 flex items-center justify-between gap-3 text-xs';
      extraDiv.innerHTML = `
        <div class="min-w-0 flex-1 space-y-0.5">
          <p class="text-[10px] font-extrabold uppercase text-amber-300">Currently Work Assign by: <span class="text-white">${latestTask ? latestTask.assignedByRole : 'Admin'}</span></p>
          <p class="text-[11px] text-slate-200 truncate">${latestTask ? `${latestTask.details} (Qty: ${latestTask.qty})` : 'No active task assigned'}</p>
        </div>
        <div onclick="event.stopPropagation(); openTmCalendarModal('${emp.uuid}')" title="Click to view task records"
          class="w-12 h-12 rounded-full flex items-center justify-center shrink-0 cursor-pointer" style="background: conic-gradient(#f59e0b ${deg}deg, #1e293b ${deg}deg);">
          <div class="w-9 h-9 rounded-full bg-[#080d1a] flex items-center justify-center text-[10px] font-extrabold text-amber-300">
            ${exact.ratioText}
          </div>
        </div>
      `;
      const bottomRow = card.querySelector('.pt-3.border-t');
      if (bottomRow) card.insertBefore(extraDiv, bottomRow);
      else card.appendChild(extraDiv);
    });
  };

  ensureOneTimeAdminExists();
  enforceCleanAuthScreen();
  hideHandoverFieldInAssignForm();
  removeExtraAttendanceCardBox();
  if (typeof refreshAllViews === 'function' && localStorage.getItem(STORAGE_KEYS.SESSION)) {
    refreshAllViews();
  }
})();
</script>

<script>
// ============================================================================
// MALL1 TANDOORI — LEAVE & OVERTIME MANAGEMENT ENGINE
// ============================================================================
const LO_STORAGE_KEY = 'm1t_leave_overtime_v1';

let loState = {
  leaveRequests: [],
  overtimeLogs: [],
  subView: 'ALL' // ALL | LEAVES | OVERTIME | SUMMARY
};

function escapeLoHtml(str) {
  return String(str ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

function loadLeaveOvertimeData() {
  try {
    const raw = localStorage.getItem(LO_STORAGE_KEY);
    if (raw) {
      const parsed = JSON.parse(raw);
      loState.leaveRequests = Array.isArray(parsed.leaveRequests) ? parsed.leaveRequests : [];
      loState.overtimeLogs = Array.isArray(parsed.overtimeLogs) ? parsed.overtimeLogs : [];
    }
  } catch (e) {
    loState.leaveRequests = [];
    loState.overtimeLogs = [];
  }
}

function saveLeaveOvertimeData() {
  localStorage.setItem(LO_STORAGE_KEY, JSON.stringify({
    leaveRequests: loState.leaveRequests,
    overtimeLogs: loState.overtimeLogs
  }));
}

function isLoAdminOrSenior() {
  const s = appState.currentSession;
  if (!s) return false;
  if (s.isAdmin || s.permission === 'FULL') return true;
  return ['Admin', 'CEO', 'GM', 'GM Sb', 'OM', 'Operation Manager', 'RM', 'RM Sb', 'Supervisors'].includes(s.role);
}

function calculateInclusiveDays(fromStr, toStr, leaveType) {
  if (leaveType === 'Half Day Leave') return 0.5;
  if (!fromStr || !toStr) return 1;
  const f = new Date(fromStr + 'T00:00:00');
  const t = new Date(toStr + 'T00:00:00');
  const diff = Math.round((t - f) / 86400000) + 1;
  return diff > 0 ? diff : 1;
}

function openLoDatePicker(inputId) {
  openCustomDatePicker(inputId);
}

function syncLeaveDateRange(changedSide) {
  const fromEl = document.getElementById('lo-leave-from');
  const toEl = document.getElementById('lo-leave-to');
  if (fromEl && toEl && fromEl.value) {
    toEl.min = fromEl.value;
    if (!toEl.value || toEl.value < fromEl.value) {
      toEl.value = fromEl.value;
    }
  }
  updateLeaveDaysPreview();
}

function updateLeaveDaysPreview() {
  const fromVal = document.getElementById('lo-leave-from')?.value;
  const toVal = document.getElementById('lo-leave-to')?.value;
  const typeVal = document.getElementById('lo-leave-type')?.value;
  const badge = document.getElementById('lo-leave-days-badge');
  if (!badge) return;
  const days = calculateInclusiveDays(fromVal, toVal, typeVal);
  badge.textContent = days === 0.5 ? '0.5 Day (Half Day)' : `${days} Day${days > 1 ? 's' : ''}`;
}

function populateLeaveOvertimeDropdowns() {
  const emps = typeof getBranchScopedEmployees === 'function' ? getBranchScopedEmployees() : (Array.isArray(appState.employees) ? appState.employees : []);
  const optionsHtml = emps.map(e =>
    `<option value="${escapeLoHtml(e.uuid)}">${escapeLoHtml(e.empId || '')} — ${escapeLoHtml(e.name)} (${escapeLoHtml(e.section || 'Staff')})</option>`
  ).join('');

  ['lo-leave-emp', 'lo-ot-emp'].forEach(id => {
    const el = document.getElementById(id);
    if (!el) return;
    const prev = el.value;
    el.innerHTML = optionsHtml || '<option value="">No employees in branch</option>';
    if (prev && emps.some(e => e.uuid === prev)) el.value = prev;
  });

  const filterEmp = document.getElementById('lo-filter-emp');
  if (filterEmp) {
    const prevF = filterEmp.value || 'ALL';
    filterEmp.innerHTML = `<option value="ALL">All Employees</option>` + optionsHtml;
    filterEmp.value = (prevF === 'ALL' || emps.some(e => e.uuid === prevF)) ? prevF : 'ALL';
  }

  const todayKey = typeof getTodayDateKey === 'function' ? getTodayDateKey() : new Date().toISOString().slice(0, 10);
  const fromEl = document.getElementById('lo-leave-from');
  const toEl = document.getElementById('lo-leave-to');
  const otDateEl = document.getElementById('lo-ot-date');
  if (fromEl && !fromEl.value) fromEl.value = todayKey;
  if (toEl && !toEl.value) toEl.value = todayKey;
  if (otDateEl && !otDateEl.value) otDateEl.value = todayKey;
  updateLeaveDaysPreview();
}

function setLeaveOvertimeSubView(subKey) {
  loState.subView = subKey;
  document.querySelectorAll('.lo-sub-btn').forEach(btn => {
    const active = btn.getAttribute('data-lo-sub') === subKey;
    btn.className = active
      ? 'lo-sub-btn px-3.5 py-1.5 rounded-xl font-bold border bg-amber-500 text-slate-950 border-amber-400 cursor-pointer'
      : 'lo-sub-btn px-3.5 py-1.5 rounded-xl font-bold border bg-slate-950/70 text-slate-300 border-white/10 hover:border-amber-400/50 cursor-pointer';
  });

  const leavesSec = document.getElementById('lo-section-leaves');
  const otSec = document.getElementById('lo-section-overtime');
  const sumSec = document.getElementById('lo-section-summary');
  if (leavesSec) leavesSec.classList.toggle('hidden', subKey !== 'ALL' && subKey !== 'LEAVES');
  if (otSec) otSec.classList.toggle('hidden', subKey !== 'ALL' && subKey !== 'OVERTIME');
  if (sumSec) sumSec.classList.toggle('hidden', subKey !== 'ALL' && subKey !== 'SUMMARY');
}

function handleSaveLeaveRequest(e) {
  e.preventDefault();
  const empUuid = document.getElementById('lo-leave-emp')?.value;
  const emp = appState.employees.find(x => x.uuid === empUuid);
  if (!emp) {
    showToast('Please select a valid employee.', 'error');
    return;
  }

  const leaveType = document.getElementById('lo-leave-type').value;
  const fromDate = document.getElementById('lo-leave-from').value;
  const toDate = document.getElementById('lo-leave-to').value;
  const reason = document.getElementById('lo-leave-reason').value.trim();
  const autoApprove = document.getElementById('lo-leave-auto-approve')?.checked && isLoAdminOrSenior();
  const days = calculateInclusiveDays(fromDate, toDate, leaveType);

  const entry = {
    id: 'LR-' + Date.now() + '-' + Math.floor(Math.random() * 1000),
    empUuid: emp.uuid,
    empId: emp.empId || '',
    empName: emp.name,
    section: emp.section || 'Staff',
    leaveType,
    fromDate,
    toDate,
    days,
    reason,
    status: autoApprove ? 'APPROVED' : 'PENDING',
    createdBy: appState.currentSession ? `${appState.currentSession.name} (${appState.currentSession.role})` : 'Admin',
    createdAt: new Date().toISOString()
  };

  loState.leaveRequests.unshift(entry);
  if (autoApprove) applyLeaveApprovalToEmployee(entry);
  saveLeaveOvertimeData();
  document.getElementById('lo-leave-reason').value = '';
  renderLeaveOvertimeTab();
  showToast(`Leave request ${autoApprove ? 'approved & logged' : 'submitted'} for ${emp.name} (${days}d).`, 'success');
}

function syncAttendanceLeaveToHub(emp, leaveType, note, markedBy) {
  if (!emp || !Array.isArray(loState.leaveRequests)) return;
  const todayKey = typeof getTodayDateKey === 'function' ? getTodayDateKey() : new Date().toISOString().slice(0, 10);
  const exists = loState.leaveRequests.some(r => r.empUuid === emp.uuid && r.fromDate === todayKey && r.toDate === todayKey && r.status === 'APPROVED');
  if (exists) return;
  loState.leaveRequests.unshift({
    id: 'LR-ATT-' + Date.now() + '-' + Math.floor(Math.random() * 1000),
    empUuid: emp.uuid,
    empId: emp.empId || '',
    empName: emp.name,
    section: emp.section || 'Staff',
    leaveType: leaveType || 'Casual Leave',
    fromDate: todayKey,
    toDate: todayKey,
    days: leaveType === 'Half Day Leave' ? 0.5 : 1,
    reason: note || 'Marked on Leave from Live Attendance',
    status: 'APPROVED',
    source: 'ATTENDANCE_TAB',
    createdBy: markedBy || 'Admin',
    createdAt: new Date().toISOString()
  });
  emp.monthlyLeavesCount = Number(emp.monthlyLeavesCount || 0) + 1;
  saveLeaveOvertimeData();
}

function applyLeaveApprovalToEmployee(entry) {
  const emp = appState.employees.find(x => x.uuid === entry.empUuid);
  if (!emp) return;
  const incDays = Math.ceil(entry.days || 1);
  emp.monthlyLeavesCount = Number(emp.monthlyLeavesCount || 0) + incDays;
  if (!emp.yearlyLeaves) emp.yearlyLeaves = { sick: 0, tour: 0, wifePregnancy: 0 };
  if (entry.leaveType === 'Sick Leave') emp.yearlyLeaves.sick = Number(emp.yearlyLeaves.sick || 0) + incDays;
  if (entry.leaveType === 'Annual / Tour Leave') emp.yearlyLeaves.tour = Number(emp.yearlyLeaves.tour || 0) + incDays;

  const todayKey = typeof getTodayDateKey === 'function' ? getTodayDateKey() : new Date().toISOString().slice(0, 10);
  if (entry.fromDate && entry.toDate && todayKey >= entry.fromDate && todayKey <= entry.toDate) {
    emp.status = 'LEAVE';
    emp.leaveType = entry.leaveType;
    emp.activeOut = null;
    emp.absentReason = '';
  }
  saveAllData();
  if (typeof refreshAllViews === 'function') refreshAllViews();
}

function revertLeaveApprovalFromEmployee(entry) {
  const emp = appState.employees.find(x => x.uuid === entry.empUuid);
  if (!emp) return;
  const decDays = Math.ceil(entry.days || 1);
  emp.monthlyLeavesCount = Math.max(0, Number(emp.monthlyLeavesCount || 0) - decDays);
  if (emp.yearlyLeaves) {
    if (entry.leaveType === 'Sick Leave') emp.yearlyLeaves.sick = Math.max(0, Number(emp.yearlyLeaves.sick || 0) - decDays);
    if (entry.leaveType === 'Annual / Tour Leave') emp.yearlyLeaves.tour = Math.max(0, Number(emp.yearlyLeaves.tour || 0) - decDays);
  }
  saveAllData();
  if (typeof refreshAllViews === 'function') refreshAllViews();
}

function updateLeaveRequestStatus(id, newStatus) {
  if (!isLoAdminOrSenior()) {
    showToast('Only Admin / Senior management can approve or reject leave requests.', 'error');
    return;
  }
  const req = loState.leaveRequests.find(r => r.id === id);
  if (!req) return;
  const wasApproved = req.status === 'APPROVED';
  req.status = newStatus;
  req.decidedAt = new Date().toISOString();
  req.decidedBy = appState.currentSession?.name || 'Admin';

  if (newStatus === 'APPROVED' && !wasApproved) {
    applyLeaveApprovalToEmployee(req);
  } else if (wasApproved && newStatus !== 'APPROVED') {
    revertLeaveApprovalFromEmployee(req);
  }
  saveLeaveOvertimeData();
  renderLeaveOvertimeTab();
  showToast(`Leave request for ${req.empName} marked ${newStatus}.`, newStatus === 'APPROVED' ? 'success' : 'info');
}

function deleteLeaveRequest(id) {
  if (!isLoAdminOrSenior()) return;
  const req = loState.leaveRequests.find(r => r.id === id);
  if (req && req.status === 'APPROVED') {
    revertLeaveApprovalFromEmployee(req);
  }
  loState.leaveRequests = loState.leaveRequests.filter(r => r.id !== id);
  saveLeaveOvertimeData();
  renderLeaveOvertimeTab();
  showToast('Leave record deleted.', 'info');
}

function handleSaveOvertimeEntry(e) {
  e.preventDefault();
  const empUuid = document.getElementById('lo-ot-emp')?.value;
  const emp = appState.employees.find(x => x.uuid === empUuid);
  if (!emp) {
    showToast('Please select a valid employee.', 'error');
    return;
  }

  const date = document.getElementById('lo-ot-date').value;
  const hours = parseFloat(document.getElementById('lo-ot-hours').value || '0');
  const rateType = document.getElementById('lo-ot-rate').value;
  const reason = document.getElementById('lo-ot-reason').value.trim();
  const autoApprove = document.getElementById('lo-ot-auto-approve')?.checked && isLoAdminOrSenior();

  if (isNaN(hours) || hours <= 0) {
    showToast('Please enter valid overtime hours greater than 0.', 'error');
    return;
  }

  const entry = {
    id: 'OT-' + Date.now() + '-' + Math.floor(Math.random() * 1000),
    empUuid: emp.uuid,
    empId: emp.empId || '',
    empName: emp.name,
    section: emp.section || 'Staff',
    fixedDutyHours: Number(emp.fixedDutyHours) || 12,
    date,
    hours: Math.round(hours * 100) / 100,
    rateType,
    reason,
    status: autoApprove ? 'APPROVED' : 'PENDING',
    source: 'MANUAL',
    createdBy: appState.currentSession ? `${appState.currentSession.name} (${appState.currentSession.role})` : 'Admin',
    createdAt: new Date().toISOString()
  };

  loState.overtimeLogs.unshift(entry);
  saveLeaveOvertimeData();
  document.getElementById('lo-ot-reason').value = '';
  renderLeaveOvertimeTab();
  showToast(`Overtime (${entry.hours}h) ${autoApprove ? 'approved & saved' : 'logged'} for ${emp.name}.`, 'success');
}

function updateOvertimeStatus(id, newStatus) {
  if (!isLoAdminOrSenior()) {
    showToast('Only Admin / Senior management can approve or reject overtime.', 'error');
    return;
  }
  const log = loState.overtimeLogs.find(o => o.id === id);
  if (!log) return;
  log.status = newStatus;
  log.decidedAt = new Date().toISOString();
  log.decidedBy = appState.currentSession?.name || 'Admin';
  saveLeaveOvertimeData();
  renderLeaveOvertimeTab();
  showToast(`Overtime for ${log.empName} marked ${newStatus}.`, newStatus === 'APPROVED' ? 'success' : 'info');
}

function deleteOvertimeLog(id) {
  if (!isLoAdminOrSenior()) return;
  loState.overtimeLogs = loState.overtimeLogs.filter(o => o.id !== id);
  saveLeaveOvertimeData();
  renderLeaveOvertimeTab();
  showToast('Overtime record deleted.', 'info');
}

function getLiveOvertimeEmployees() {
  const now = Date.now();
  const scopedEmps = typeof getBranchScopedEmployees === 'function' ? getBranchScopedEmployees() : (appState.employees || []);
  return scopedEmps.reduce((acc, emp) => {
    if (emp.status === 'IN' && emp.dutyInTimestamp) {
      const fixedDutyHours = Number(emp.fixedDutyHours) || 12;
      const workedMs = Math.max(0, now - emp.dutyInTimestamp);
      const overtimeMs = workedMs - (fixedDutyHours * 3600 * 1000);
      if (overtimeMs > 60000) {
        acc.push({ emp, overtimeMs, hours: Math.round((overtimeMs / 3600000) * 100) / 100, fixedDutyHours });
      }
    }
    return acc;
  }, []);
}

function captureLiveOvertimeEntries() {
  const liveList = getLiveOvertimeEmployees();
  if (!liveList.length) {
    showToast('No employees are currently in live overtime past their shift hours.', 'info');
    return;
  }
  const todayKey = typeof getTodayDateKey === 'function' ? getTodayDateKey() : new Date().toISOString().slice(0, 10);
  let added = 0;
  liveList.forEach(item => {
    const alreadyCaptured = loState.overtimeLogs.some(
      o => o.empUuid === item.emp.uuid && o.date === todayKey && o.source === 'LIVE_CAPTURE'
    );
    if (!alreadyCaptured) {
      loState.overtimeLogs.unshift({
        id: 'OT-LIVE-' + Date.now() + '-' + Math.floor(Math.random() * 1000),
        empUuid: item.emp.uuid,
        empId: item.emp.empId || '',
        empName: item.emp.name,
        section: item.emp.section || 'Staff',
        fixedDutyHours: item.fixedDutyHours,
        date: todayKey,
        hours: item.hours,
        rateType: 'Standard (1.5x)',
        reason: `Auto-captured live shift overtime (past ${item.fixedDutyHours}h shift)`,
        status: 'PENDING',
        source: 'LIVE_CAPTURE',
        createdBy: 'Live Attendance Engine',
        createdAt: new Date().toISOString()
      });
      added++;
    }
  });
  saveLeaveOvertimeData();
  renderLeaveOvertimeTab();
  showToast(added > 0 ? `Captured ${added} live overtime record(s).` : 'Today\'s live overtime was already captured.', added > 0 ? 'success' : 'info');
}

function notifyLeaveOrOvertimeWhatsApp(kind, id) {
  const rec = kind === 'LEAVE'
    ? loState.leaveRequests.find(x => x.id === id)
    : loState.overtimeLogs.find(x => x.id === id);
  if (!rec) return;
  const emp = appState.employees.find(e => e.uuid === rec.empUuid) || { name: rec.empName, empId: rec.empId, section: rec.section };
  const msg = kind === 'LEAVE'
    ? `📋 *MALL1 TANDOORI - LEAVE UPDATE*\n\n👤 *Employee:* ${rec.empName} (${rec.empId})\n🏢 *Section:* ${rec.section}\n📌 *Type:* ${rec.leaveType}\n📅 *Dates:* ${rec.fromDate} to ${rec.toDate} (${rec.days} day(s))\n📝 *Reason:* ${rec.reason}\n✅ *Status:* ${rec.status}`
    : `⚡ *MALL1 TANDOORI - OVERTIME UPDATE*\n\n👤 *Employee:* ${rec.empName} (${rec.empId})\n🏢 *Section:* ${rec.section}\n📅 *Date:* ${rec.date}\n⏱️ *Overtime:* ${rec.hours} hr(s) (${rec.rateType})\n📝 *Reason:* ${rec.reason}\n✅ *Status:* ${rec.status}`;

  if (typeof triggerWhatsAppAIAlert === 'function') {
    triggerWhatsAppAIAlert({
      type: kind === 'LEAVE' ? 'LEAVE_ALERT' : 'OVERTIME_ALERT',
      emp,
      title: kind === 'LEAVE' ? `Leave ${rec.status}: ${rec.empName}` : `Overtime ${rec.status}: ${rec.empName}`,
      message: msg
    });
  }
  const waUrl = `https://wa.me/${typeof OWNER_WA_NUMBER !== 'undefined' ? OWNER_WA_NUMBER : '923704079717'}?text=${encodeURIComponent(msg)}`;
  window.open(waUrl, '_blank', 'noopener,noreferrer');
}

function sendLeaveOvertimeSummaryWhatsApp() {
  const pendingLeaves = loState.leaveRequests.filter(r => r.status === 'PENDING').length;
  const approvedLeaveDays = loState.leaveRequests.filter(r => r.status === 'APPROVED').reduce((s, r) => s + Number(r.days || 0), 0);
  const approvedOtHrs = loState.overtimeLogs.filter(o => o.status === 'APPROVED').reduce((s, o) => s + Number(o.hours || 0), 0);
  const pendingOt = loState.overtimeLogs.filter(o => o.status === 'PENDING').length;
  const todayKey = typeof getTodayDateKey === 'function' ? getTodayDateKey() : new Date().toISOString().slice(0, 10);

  const msg = `📊 *MALL1 TANDOORI - LEAVE & OVERTIME SUMMARY*\n📅 *Date:* ${todayKey}\n\n• Pending Leave Requests: *${pendingLeaves}*\n• Approved Leave Days: *${approvedLeaveDays}*\n• Approved Overtime Hours: *${approvedOtHrs.toFixed(2)}h*\n• Pending Overtime Entries: *${pendingOt}*\n• Live Floor OT Now: *${getLiveOvertimeEmployees().length}*`;
  const waUrl = `https://wa.me/${typeof OWNER_WA_NUMBER !== 'undefined' ? OWNER_WA_NUMBER : '923704079717'}?text=${encodeURIComponent(msg)}`;
  window.open(waUrl, '_blank', 'noopener,noreferrer');
}

function exportLeaveOvertimeReport(format) {
  const todayKey = typeof getTodayDateKey === 'function' ? getTodayDateKey() : new Date().toISOString().slice(0, 10);
  const leaveRows = loState.leaveRequests.map(r => ({
    'Emp ID': r.empId,
    'Employee': r.empName,
    'Section': r.section,
    'Leave Type': r.leaveType,
    'From': r.fromDate,
    'To': r.toDate,
    'Days': r.days,
    'Reason': r.reason,
    'Status': r.status
  }));
  const otRows = loState.overtimeLogs.map(o => ({
    'Emp ID': o.empId,
    'Employee': o.empName,
    'Section': o.section,
    'Date': o.date,
    'Hours': o.hours,
    'Category': o.rateType,
    'Reason': o.reason,
    'Status': o.status
  }));

  if (format === 'excel') {
    if (typeof XLSX === 'undefined') {
      showToast('Excel export library not loaded.', 'error');
      return;
    }
    const wb = XLSX.utils.book_new();
    const wsLeaves = XLSX.utils.json_to_sheet(leaveRows.length ? leaveRows : [{ Info: 'No leave requests logged' }]);
    const wsOt = XLSX.utils.json_to_sheet(otRows.length ? otRows : [{ Info: 'No overtime entries logged' }]);
    XLSX.utils.book_append_sheet(wb, wsLeaves, 'Leave Requests');
    XLSX.utils.book_append_sheet(wb, wsOt, 'Overtime Logs');
    XLSX.writeFile(wb, `Mall1_Tandoori_Leave_Overtime_${todayKey}.xlsx`);
    showToast('Exported Leave & Overtime Excel report.', 'success');
    return;
  }

  if (format === 'pdf') {
    if (!window.jspdf || !window.jspdf.jsPDF) {
      showToast('PDF export library not loaded.', 'error');
      return;
    }
    const doc = new window.jspdf.jsPDF({ orientation: 'landscape' });
    doc.setFontSize(14);
    doc.text(`Mall1 Tandoori - Leave & Overtime Report (${todayKey})`, 14, 16);
    doc.setFontSize(10);
    doc.text('1. Leave Requests & Approvals', 14, 24);
    doc.autoTable({
      startY: 27,
      head: [['Emp ID', 'Employee', 'Section', 'Type', 'From', 'To', 'Days', 'Reason', 'Status']],
      body: leaveRows.length ? leaveRows.map(r => Object.values(r)) : [['-', 'No leave records', '-', '-', '-', '-', '-', '-', '-']],
      styles: { fontSize: 8 }
    });
    const nextY = (doc.lastAutoTable?.finalY || 45) + 10;
    doc.text('2. Overtime Logs & Approvals', 14, nextY);
    doc.autoTable({
      startY: nextY + 3,
      head: [['Emp ID', 'Employee', 'Section', 'Date', 'Hours', 'Category', 'Reason', 'Status']],
      body: otRows.length ? otRows.map(o => Object.values(o)) : [['-', 'No overtime records', '-', '-', '-', '-', '-', '-']],
      styles: { fontSize: 8 }
    });
    doc.save(`Mall1_Tandoori_Leave_Overtime_${todayKey}.pdf`);
    showToast('Exported Leave & Overtime PDF report.', 'success');
  }
}

function getLoStatusBadge(status) {
  if (status === 'APPROVED') return '<span class="px-2 py-0.5 rounded-full bg-emerald-500/20 border border-emerald-400/40 text-emerald-300 text-[10px] font-extrabold">APPROVED</span>';
  if (status === 'REJECTED') return '<span class="px-2 py-0.5 rounded-full bg-rose-500/20 border border-rose-400/40 text-rose-300 text-[10px] font-extrabold">REJECTED</span>';
  return '<span class="px-2 py-0.5 rounded-full bg-amber-500/20 border border-amber-400/40 text-amber-300 text-[10px] font-extrabold">PENDING</span>';
}

function renderLeaveOvertimeTab() {
  populateLeaveOvertimeDropdowns();
  const empFilter = document.getElementById('lo-filter-emp')?.value || 'ALL';
  const statusFilter = document.getElementById('lo-filter-status')?.value || 'ALL';
  const canManage = isLoAdminOrSenior();
  const scopedEmps = typeof getBranchScopedEmployees === 'function' ? getBranchScopedEmployees() : (appState.employees || []);
  const scopedUuidSet = new Set(scopedEmps.map(e => e.uuid));
  const branchLeavesAll = loState.leaveRequests.filter(r => scopedUuidSet.has(r.empUuid));
  const branchOtAll = loState.overtimeLogs.filter(o => scopedUuidSet.has(o.empUuid));

  // KPIs
  const pendingLeaves = branchLeavesAll.filter(r => r.status === 'PENDING').length;
  const approvedLeavesList = branchLeavesAll.filter(r => r.status === 'APPROVED');
  const approvedLeaveDays = approvedLeavesList.reduce((s, r) => s + Number(r.days || 0), 0);
  const approvedOtHours = branchOtAll.filter(o => o.status === 'APPROVED').reduce((s, o) => s + Number(o.hours || 0), 0);
  const pendingOtCount = branchOtAll.filter(o => o.status === 'PENDING').length;
  const liveOtList = getLiveOvertimeEmployees();

  const setTxt = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val; };
  setTxt('lo-kpi-pending-leaves', pendingLeaves);
  setTxt('lo-kpi-approved-leaves', approvedLeavesList.length);
  setTxt('lo-kpi-approved-days', `${approvedLeaveDays} total day${approvedLeaveDays === 1 ? '' : 's'}`);
  setTxt('lo-kpi-approved-ot', `${approvedOtHours.toFixed(1)}h`);
  setTxt('lo-kpi-pending-ot', `${pendingOtCount} pending entr${pendingOtCount === 1 ? 'y' : 'ies'}`);
  setTxt('lo-kpi-live-ot', liveOtList.length);

  // Filter Leave Requests
  const filteredLeaves = branchLeavesAll.filter(r =>
    (empFilter === 'ALL' || r.empUuid === empFilter) &&
    (statusFilter === 'ALL' || r.status === statusFilter)
  );
  setTxt('lo-leaves-count-badge', `${filteredLeaves.length} record${filteredLeaves.length === 1 ? '' : 's'}`);

  const leavesTbody = document.getElementById('lo-leaves-tbody');
  if (leavesTbody) {
    leavesTbody.innerHTML = filteredLeaves.length ? filteredLeaves.map(r => {
      const isEditing = !!loEditRows[r.id];
      const isFinalized = r.status === 'APPROVED' || r.status === 'REJECTED';
      const actionsHtml = !canManage
        ? `<button type="button" onclick="notifyLeaveOrOvertimeWhatsApp('LEAVE', '${r.id}')" title="Send WhatsApp" class="px-2 py-1 rounded-lg bg-emerald-500/20 hover:bg-emerald-500/35 text-emerald-300 text-[10px] font-bold cursor-pointer"><i class="fa-brands fa-whatsapp"></i></button>`
        : (!isFinalized || isEditing)
          ? `
            ${r.status !== 'APPROVED' ? `<button type="button" onclick="updateLeaveRequestStatus('${r.id}', 'APPROVED'); delete loEditRows['${r.id}'];" class="px-2 py-1 rounded-lg bg-emerald-600/80 hover:bg-emerald-500 text-white text-[10px] font-bold cursor-pointer">Approve</button>` : ''}
            ${r.status !== 'REJECTED' ? `<button type="button" onclick="updateLeaveRequestStatus('${r.id}', 'REJECTED'); delete loEditRows['${r.id}'];" class="px-2 py-1 rounded-lg bg-rose-600/80 hover:bg-rose-500 text-white text-[10px] font-bold cursor-pointer">Reject</button>` : ''}
            <button type="button" onclick="deleteLeaveRequest('${r.id}')" title="Delete" class="px-2 py-1 rounded-lg bg-rose-500/20 hover:bg-rose-500/35 text-rose-300 text-[10px] font-bold cursor-pointer"><i class="fa-solid fa-trash"></i></button>
            ${isEditing ? `<button type="button" onclick="toggleLoRowEdit('${r.id}')" class="px-2 py-1 rounded-lg bg-white/10 text-slate-300 text-[10px] font-bold cursor-pointer">Done</button>` : ''}
            <button type="button" onclick="notifyLeaveOrOvertimeWhatsApp('LEAVE', '${r.id}')" title="Send WhatsApp" class="px-2 py-1 rounded-lg bg-emerald-500/20 hover:bg-emerald-500/35 text-emerald-300 text-[10px] font-bold cursor-pointer"><i class="fa-brands fa-whatsapp"></i></button>
          `
          : `
            <button type="button" onclick="toggleLoRowEdit('${r.id}')" class="px-2.5 py-1 rounded-lg bg-amber-500/20 hover:bg-amber-500/35 border border-amber-400/40 text-amber-300 text-[10px] font-bold cursor-pointer"><i class="fa-solid fa-pen-to-square mr-1"></i>Edit</button>
            <button type="button" onclick="notifyLeaveOrOvertimeWhatsApp('LEAVE', '${r.id}')" title="Send WhatsApp" class="px-2 py-1 rounded-lg bg-emerald-500/20 hover:bg-emerald-500/35 text-emerald-300 text-[10px] font-bold cursor-pointer"><i class="fa-brands fa-whatsapp"></i></button>
          `;
      return `
      <tr class="hover:bg-white/[0.03] transition">
        <td class="p-3">
          <div class="font-bold text-white">${escapeLoHtml(r.empName)}</div>
          <div class="text-[10px] text-slate-400">${escapeLoHtml(r.empId)} • ${escapeLoHtml(r.section)}</div>
        </td>
        <td class="p-3 font-semibold text-purple-300">${escapeLoHtml(r.leaveType)}</td>
        <td class="p-3 text-slate-200">
          <div>${escapeLoHtml(r.fromDate)} → ${escapeLoHtml(r.toDate)}</div>
          <div class="text-[10px] text-amber-300 font-bold">${r.days} day${r.days === 1 ? '' : 's'}</div>
        </td>
        <td class="p-3 text-slate-300 max-w-xs truncate" title="${escapeLoHtml(r.reason)}">${escapeLoHtml(r.reason)}</td>
        <td class="p-3">${getLoStatusBadge(r.status)}</td>
        <td class="p-3 text-right whitespace-nowrap space-x-1">${actionsHtml}</td>
      </tr>
    `;
    }).join('') : `<tr><td colspan="6" class="p-6 text-center text-slate-400">No leave requests found for selected filter.</td></tr>`;
  }

  // Filter Overtime Logs
  const filteredOt = branchOtAll.filter(o =>
    (empFilter === 'ALL' || o.empUuid === empFilter) &&
    (statusFilter === 'ALL' || o.status === statusFilter)
  );
  setTxt('lo-ot-count-badge', `${filteredOt.length} record${filteredOt.length === 1 ? '' : 's'}`);

  const otTbody = document.getElementById('lo-ot-tbody');
  if (otTbody) {
    otTbody.innerHTML = filteredOt.length ? filteredOt.map(o => {
      const isEditing = !!loEditRows[o.id];
      const isFinalized = o.status === 'APPROVED' || o.status === 'REJECTED';
      const actionsHtml = !canManage
        ? `<button type="button" onclick="notifyLeaveOrOvertimeWhatsApp('OVERTIME', '${o.id}')" title="Send WhatsApp" class="px-2 py-1 rounded-lg bg-emerald-500/20 hover:bg-emerald-500/35 text-emerald-300 text-[10px] font-bold cursor-pointer"><i class="fa-brands fa-whatsapp"></i></button>`
        : (!isFinalized || isEditing)
          ? `
            ${o.status !== 'APPROVED' ? `<button type="button" onclick="updateOvertimeStatus('${o.id}', 'APPROVED'); delete loEditRows['${o.id}'];" class="px-2 py-1 rounded-lg bg-emerald-600/80 hover:bg-emerald-500 text-white text-[10px] font-bold cursor-pointer">Approve</button>` : ''}
            ${o.status !== 'REJECTED' ? `<button type="button" onclick="updateOvertimeStatus('${o.id}', 'REJECTED'); delete loEditRows['${o.id}'];" class="px-2 py-1 rounded-lg bg-rose-600/80 hover:bg-rose-500 text-white text-[10px] font-bold cursor-pointer">Reject</button>` : ''}
            <button type="button" onclick="deleteOvertimeLog('${o.id}')" title="Delete" class="px-2 py-1 rounded-lg bg-rose-500/20 hover:bg-rose-500/35 text-rose-300 text-[10px] font-bold cursor-pointer"><i class="fa-solid fa-trash"></i></button>
            ${isEditing ? `<button type="button" onclick="toggleLoRowEdit('${o.id}')" class="px-2 py-1 rounded-lg bg-white/10 text-slate-300 text-[10px] font-bold cursor-pointer">Done</button>` : ''}
            <button type="button" onclick="notifyLeaveOrOvertimeWhatsApp('OVERTIME', '${o.id}')" title="Send WhatsApp" class="px-2 py-1 rounded-lg bg-emerald-500/20 hover:bg-emerald-500/35 text-emerald-300 text-[10px] font-bold cursor-pointer"><i class="fa-brands fa-whatsapp"></i></button>
          `
          : `
            <button type="button" onclick="toggleLoRowEdit('${o.id}')" class="px-2.5 py-1 rounded-lg bg-amber-500/20 hover:bg-amber-500/35 border border-amber-400/40 text-amber-300 text-[10px] font-bold cursor-pointer"><i class="fa-solid fa-pen-to-square mr-1"></i>Edit</button>
            <button type="button" onclick="notifyLeaveOrOvertimeWhatsApp('OVERTIME', '${o.id}')" title="Send WhatsApp" class="px-2 py-1 rounded-lg bg-emerald-500/20 hover:bg-emerald-500/35 text-emerald-300 text-[10px] font-bold cursor-pointer"><i class="fa-brands fa-whatsapp"></i></button>
          `;
      return `
      <tr class="hover:bg-white/[0.03] transition">
        <td class="p-3">
          <div class="font-bold text-white">${escapeLoHtml(o.empName)}</div>
          <div class="text-[10px] text-slate-400">${escapeLoHtml(o.empId)} • ${escapeLoHtml(o.section)}</div>
        </td>
        <td class="p-3 text-slate-200">${escapeLoHtml(o.date)}</td>
        <td class="p-3 font-extrabold text-sky-300">${Number(o.hours).toFixed(2)} hrs</td>
        <td class="p-3 text-amber-200">${escapeLoHtml(o.rateType)}</td>
        <td class="p-3 text-slate-300 max-w-xs truncate" title="${escapeLoHtml(o.reason)}">${escapeLoHtml(o.reason)}</td>
        <td class="p-3">${getLoStatusBadge(o.status)}</td>
        <td class="p-3 text-right whitespace-nowrap space-x-1">${actionsHtml}</td>
      </tr>
    `;
    }).join('') : `<tr><td colspan="7" class="p-6 text-center text-slate-400">No overtime logs found for selected filter.</td></tr>`;
  }

  // Staff Summary Grid
  const sumGrid = document.getElementById('lo-staff-summary-grid');
  if (sumGrid) {
    const visibleEmps = scopedEmps.filter(e => empFilter === 'ALL' || e.uuid === empFilter);
    sumGrid.innerHTML = visibleEmps.length ? visibleEmps.map(emp => {
      const empApprovedOt = loState.overtimeLogs
        .filter(o => o.empUuid === emp.uuid && o.status === 'APPROVED')
        .reduce((s, o) => s + Number(o.hours || 0), 0);
      const empPendingOt = loState.overtimeLogs
        .filter(o => o.empUuid === emp.uuid && o.status === 'PENDING')
        .reduce((s, o) => s + Number(o.hours || 0), 0);
      const empApprovedLeaveDays = loState.leaveRequests
        .filter(r => r.empUuid === emp.uuid && r.status === 'APPROVED')
        .reduce((s, r) => s + Number(r.days || 0), 0);
      const liveItem = liveOtList.find(l => l.emp.uuid === emp.uuid);
      const yl = emp.yearlyLeaves || { sick: 0, tour: 0, wifePregnancy: 0 };

      return `
        <div class="glass-subcard rounded-2xl p-4 border border-white/10 space-y-3">
          <div class="flex items-start justify-between gap-2">
            <div>
              <h4 class="font-display font-bold text-white text-sm">${escapeLoHtml(emp.name)}</h4>
              <p class="text-[11px] text-slate-400">${escapeLoHtml(emp.empId || '')} • ${escapeLoHtml(emp.section || 'Staff')} (${Number(emp.fixedDutyHours) || 12}h Shift)</p>
            </div>
            ${liveItem
              ? `<span class="px-2 py-0.5 rounded-full bg-orange-500/20 border border-orange-400/40 text-orange-300 text-[10px] font-extrabold animate-pulse">LIVE OT +${liveItem.hours}h</span>`
              : `<span class="px-2 py-0.5 rounded-full bg-slate-800 text-slate-300 text-[10px] font-bold">${escapeLoHtml(emp.status || 'UNMARKED')}</span>`
            }
          </div>
          <div class="grid grid-cols-3 gap-2 text-center text-[11px]">
            <div class="p-2 rounded-xl bg-purple-500/10 border border-purple-500/20">
              <div class="text-slate-400 text-[10px]">Leaves</div>
              <div class="font-extrabold text-purple-300">${Math.max(Number(emp.monthlyLeavesCount || 0), empApprovedLeaveDays)}d</div>
            </div>
            <div class="p-2 rounded-xl bg-sky-500/10 border border-sky-500/20">
              <div class="text-slate-400 text-[10px]">Approved OT</div>
              <div class="font-extrabold text-sky-300">${empApprovedOt.toFixed(1)}h</div>
            </div>
            <div class="p-2 rounded-xl bg-amber-500/10 border border-amber-500/20">
              <div class="text-slate-400 text-[10px]">Pending OT</div>
              <div class="font-extrabold text-amber-300">${empPendingOt.toFixed(1)}h</div>
            </div>
          </div>
          <div class="flex items-center justify-between text-[10px] text-slate-400 pt-1 border-t border-white/5">
            <span>Yearly Sick: <strong class="text-white">${yl.sick || 0}</strong> • Tour: <strong class="text-white">${yl.tour || 0}</strong></span>
            <button type="button" onclick="openEditableAttendanceCalendarModal('${emp.uuid}')"
              class="text-amber-300 hover:underline font-bold cursor-pointer">
              <i class="fa-regular fa-calendar-days mr-1"></i>Calendar
            </button>
          </div>
        </div>
      `;
    }).join('') : `<p class="text-xs text-slate-400">No staff enrolled yet.</p>`;
  }

  setLeaveOvertimeSubView(loState.subView || 'ALL');
}

function syncSelfLeaveDateRange() {
  const fromEl = document.getElementById('self-leave-from');
  const toEl = document.getElementById('self-leave-to');
  const typeEl = document.getElementById('self-leave-type');
  const badge = document.getElementById('self-leave-days-badge');
  if (fromEl && toEl && fromEl.value) {
    toEl.min = fromEl.value;
    if (!toEl.value || toEl.value < fromEl.value) toEl.value = fromEl.value;
  }
  if (badge) {
    const days = calculateInclusiveDays(fromEl?.value, toEl?.value, typeEl?.value);
    badge.textContent = days === 0.5 ? '0.5 Day (Half Day)' : `${days} Day${days > 1 ? 's' : ''}`;
  }
}

function handleEmployeeSelfLeaveSubmit(e, empUuid) {
  e.preventDefault();
  const emp = (appState.employees || []).find(x => x.uuid === empUuid);
  if (!emp) return;

  const leaveType = document.getElementById('self-leave-type')?.value || 'Casual Leave';
  const fromDate = document.getElementById('self-leave-from')?.value;
  const toDate = document.getElementById('self-leave-to')?.value;
  const reason = (document.getElementById('self-leave-reason')?.value || '').trim();
  if (!fromDate || !toDate || !reason) {
    showToast('Please select dates and enter a leave reason.', 'error');
    return;
  }

  const days = calculateInclusiveDays(fromDate, toDate, leaveType);
  const entry = {
    id: 'LR-SELF-' + Date.now() + '-' + Math.floor(Math.random() * 1000),
    empUuid: emp.uuid,
    empId: emp.empId || '',
    empName: emp.name,
    section: emp.section || 'Staff',
    leaveType,
    fromDate,
    toDate,
    days,
    reason,
    status: 'PENDING',
    source: 'EMPLOYEE_SELF',
    createdBy: `${emp.name} (Employee)`,
    createdAt: new Date().toISOString()
  };

  loState.leaveRequests.unshift(entry);
  saveLeaveOvertimeData();
  renderEmployeeSelfPortal();
  showToast(`Leave request (${days}d) submitted! Waiting for Admin approval.`, 'success');
}

function buildEmployeeSelfLeaveHTML(emp) {
  const todayKey = typeof getTodayDateKey === 'function' ? getTodayDateKey() : new Date().toISOString().slice(0, 10);
  const myLeaves = (loState.leaveRequests || []).filter(r => r.empUuid === emp.uuid);
  const myApprovedOt = (loState.overtimeLogs || [])
    .filter(o => o.empUuid === emp.uuid && o.status === 'APPROVED')
    .reduce((s, o) => s + Number(o.hours || 0), 0);

  return `
    <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-white/10">
      <div>
        <h4 class="text-xs sm:text-sm font-extrabold uppercase tracking-wider text-purple-300 flex items-center gap-2">
          <i class="fa-solid fa-calendar-plus text-purple-400"></i> Apply Leave Request & My Leave Status
        </h4>
        <p class="text-[11px] text-slate-400">Submit leave directly to Admin — approval status updates live.</p>
      </div>
      <div class="flex items-center gap-2 text-[11px]">
        <span class="px-2.5 py-1 rounded-full bg-sky-500/15 border border-sky-400/30 text-sky-300 font-bold">Approved OT: ${myApprovedOt.toFixed(1)}h</span>
        <span class="px-2.5 py-1 rounded-full bg-purple-500/15 border border-purple-400/30 text-purple-300 font-bold">Requests: ${myLeaves.length}</span>
      </div>
    </div>

    <form id="self-leave-form" onsubmit="handleEmployeeSelfLeaveSubmit(event, '${emp.uuid}')" class="space-y-3 text-xs">
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <div>
          <label class="block text-[11px] font-semibold text-slate-300 mb-1">Leave Type</label>
          <select id="self-leave-type" required onchange="syncSelfLeaveDateRange()" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-white/15 text-white">
            <option value="Casual Leave">Casual Leave</option>
            <option value="Sick Leave">Sick Leave</option>
            <option value="Emergency Leave">Emergency Leave</option>
            <option value="Half Day Leave">Half Day Leave</option>
            <option value="Annual / Tour Leave">Annual / Tour Leave</option>
            <option value="Weekly Off">Weekly Off</option>
            <option value="Unpaid Leave">Unpaid Leave</option>
          </select>
        </div>
        <div>
          <label for="self-leave-from" class="block text-[11px] font-semibold text-slate-300 mb-1">From Date</label>
          <div class="relative flex items-center">
            <input type="date" id="self-leave-from" value="${todayKey}" required onclick="openLoDatePicker('self-leave-from')" onchange="syncSelfLeaveDateRange()"
              class="w-full pl-3 pr-9 py-2 rounded-xl bg-slate-900 border border-white/15 text-white cursor-pointer" />
            <button type="button" onclick="openLoDatePicker('self-leave-from')" class="absolute right-2.5 text-amber-400 cursor-pointer">
              <i class="fa-regular fa-calendar-days"></i>
            </button>
          </div>
        </div>
        <div>
          <label for="self-leave-to" class="block text-[11px] font-semibold text-slate-300 mb-1">To Date</label>
          <div class="relative flex items-center">
            <input type="date" id="self-leave-to" value="${todayKey}" min="${todayKey}" required onclick="openLoDatePicker('self-leave-to')" onchange="syncSelfLeaveDateRange()"
              class="w-full pl-3 pr-9 py-2 rounded-xl bg-slate-900 border border-white/15 text-white cursor-pointer" />
            <button type="button" onclick="openLoDatePicker('self-leave-to')" class="absolute right-2.5 text-amber-400 cursor-pointer">
              <i class="fa-regular fa-calendar-days"></i>
            </button>
          </div>
        </div>
      </div>

      <div class="flex flex-col sm:flex-row gap-2.5 items-stretch sm:items-end">
        <div class="flex-1">
          <div class="flex items-center justify-between mb-1">
            <label class="text-[11px] font-semibold text-slate-300">Reason / Remarks</label>
            <span id="self-leave-days-badge" class="text-[11px] font-bold text-amber-300">1 Day</span>
          </div>
          <input type="text" id="self-leave-reason" required placeholder="e.g., Fever, family urgency, personal work..."
            class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-white/15 text-white" />
        </div>
        <button type="submit" class="px-4 py-2.5 rounded-xl ember-gradient ember-gradient-hover text-white text-xs font-extrabold cursor-pointer shadow-lg shadow-orange-600/20 whitespace-nowrap">
          <i class="fa-solid fa-paper-plane mr-1"></i> Apply Leave
        </button>
      </div>
    </form>

    <div class="space-y-2 pt-2 border-t border-white/10">
      <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">My Leave History</p>
      ${myLeaves.length ? myLeaves.map(r => `
        <div class="p-3 rounded-xl bg-slate-900/90 border border-white/10 flex flex-wrap items-center justify-between gap-2 text-xs">
          <div>
            <p class="font-bold text-white">${escapeLoHtml(r.leaveType)} <span class="text-amber-300">(${r.days} day${r.days === 1 ? '' : 's'})</span></p>
            <p class="text-[11px] text-slate-400">${escapeLoHtml(r.fromDate)} → ${escapeLoHtml(r.toDate)} • ${escapeLoHtml(r.reason)}</p>
          </div>
          <div>${getLoStatusBadge(r.status)}</div>
        </div>
      `).join('') : '<p class="text-xs text-slate-400">No leave requests submitted yet.</p>'}
    </div>
  `;
}

// ============================================================================
// PHASE 1: EDIT ROW TOGGLE, MULTI-BRANCH MANAGER & GMAIL NOTIFICATIONS
// ============================================================================
const loEditRows = {};

function toggleLoRowEdit(id) {
  if (loEditRows[id]) delete loEditRows[id];
  else loEditRows[id] = true;
  renderLeaveOvertimeTab();
}

function ensureBranchesInitialized() {
  if (!appState.settings) appState.settings = {};
  if (!Array.isArray(appState.settings.branches) || !appState.settings.branches.length) {
    appState.settings.branches = ['Mall-1 Burewala (Main)', 'Lahore Branch', 'Multan Branch'];
  }
  if (!appState.settings.activeBranch) {
    appState.settings.activeBranch = 'ALL';
  }
}

function getEffectiveActiveBranch() {
  ensureBranchesInitialized();
  const sessionBranch = appState.currentSession?.branch;
  if (sessionBranch && sessionBranch !== 'ALL') {
    return sessionBranch;
  }
  return document.getElementById('global-branch-filter')?.value || appState.settings.activeBranch || 'ALL';
}

function getBranchScopedEmployees() {
  const activeBranch = getEffectiveActiveBranch();
  const list = Array.isArray(appState.employees) ? appState.employees : [];
  if (!activeBranch || activeBranch === 'ALL') return list;
  return list.filter(e => (e.branch || 'Mall-1 Burewala (Main)') === activeBranch);
}

function getBranchScopedResigned() {
  const activeBranch = getEffectiveActiveBranch();
  const list = Array.isArray(appState.resigned) ? appState.resigned : [];
  if (!activeBranch || activeBranch === 'ALL') return list;
  return list.filter(e => (e.branch || 'Mall-1 Burewala (Main)') === activeBranch);
}

function renderBranchControls() {
  ensureBranchesInitialized();
  const branches = appState.settings.branches;
  const lockedBranch = (appState.currentSession?.branch && appState.currentSession.branch !== 'ALL')
    ? appState.currentSession.branch
    : null;

  const topFilter = document.getElementById('global-branch-filter');
  if (topFilter) {
    if (lockedBranch) {
      topFilter.innerHTML = `<option value="${escapeLoHtml(lockedBranch)}">🔒 ${escapeLoHtml(lockedBranch)} (Locked)</option>`;
      topFilter.value = lockedBranch;
      topFilter.disabled = true;
      appState.settings.activeBranch = lockedBranch;
    } else {
      topFilter.disabled = false;
      const cur = appState.settings.activeBranch || 'ALL';
      topFilter.innerHTML = `<option value="ALL">All Branches (${branches.length})</option>` +
        branches.map(b => `<option value="${escapeLoHtml(b)}">${escapeLoHtml(b)}</option>`).join('');
      topFilter.value = (cur === 'ALL' || branches.includes(cur)) ? cur : 'ALL';
    }
  }

  const puBranchSel = document.getElementById('pu-branch');
  if (puBranchSel) {
    const prevPuB = puBranchSel.value || 'ALL';
    puBranchSel.innerHTML = `<option value="ALL">All Branches (Full Network)</option>` +
      branches.map(b => `<option value="${escapeLoHtml(b)}">${escapeLoHtml(b)}</option>`).join('');
    puBranchSel.value = (prevPuB === 'ALL' || branches.includes(prevPuB)) ? prevPuB : 'ALL';
  }

  const enrollSel = document.getElementById('emp-branch-input');
  if (enrollSel) {
    if (lockedBranch) {
      enrollSel.innerHTML = `<option value="${escapeLoHtml(lockedBranch)}">${escapeLoHtml(lockedBranch)}</option>`;
      enrollSel.value = lockedBranch;
    } else {
      const prev = enrollSel.value;
      enrollSel.innerHTML = branches.map(b => `<option value="${escapeLoHtml(b)}">${escapeLoHtml(b)}</option>`).join('');
      if (prev && branches.includes(prev)) enrollSel.value = prev;
    }
  }

  const tagsEl = document.getElementById('branches-tags-list');
  if (tagsEl) {
    tagsEl.innerHTML = branches.map(b => `
      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-500/15 border border-amber-400/35 text-amber-300 text-[11px] font-bold">
        <i class="fa-solid fa-store text-[10px]"></i> ${escapeLoHtml(b)}
        ${branches.length > 1 ? `<button type="button" onclick="removeBranch('${escapeLoHtml(b).replace(/'/g, "\\'")}')" class="text-rose-300 hover:text-rose-200 cursor-pointer ml-0.5">&times;</button>` : ''}
      </span>
    `).join('');
  }
}

function setActiveBranchFilter(branchVal) {
  ensureBranchesInitialized();
  const lockedBranch = (appState.currentSession?.branch && appState.currentSession.branch !== 'ALL')
    ? appState.currentSession.branch
    : null;
  appState.settings.activeBranch = lockedBranch || branchVal || 'ALL';
  saveAllData();
  const viewMode = document.getElementById('employee-view-mode-select')?.value;
  if (viewMode === 'OWN_PROFILE_ONLY' && typeof changeEmployeeViewMode === 'function') {
    changeEmployeeViewMode('OWN_PROFILE_ONLY');
  }
  if (typeof toggleLimitedEmployeeSelector === 'function') toggleLimitedEmployeeSelector();
  if (typeof populateLifecycleSelectors === 'function') populateLifecycleSelectors();
  if (typeof ensureAdvanceControlsInjected === 'function') ensureAdvanceControlsInjected();
  if (typeof populateTaskManagerDropdowns === 'function') populateTaskManagerDropdowns();
  if (typeof populateLeaveOvertimeDropdowns === 'function') populateLeaveOvertimeDropdowns();
  if (typeof refreshAllViews === 'function') refreshAllViews();
}

function handleAddBranch(e) {
  e.preventDefault();
  ensureBranchesInitialized();
  const input = document.getElementById('new-branch-name');
  const val = (input?.value || '').trim();
  if (!val) return;
  if (appState.settings.branches.some(b => b.toLowerCase() === val.toLowerCase())) {
    showToast('Branch already exists.', 'info');
    return;
  }
  appState.settings.branches.push(val);
  if (input) input.value = '';
  saveAllData();
  renderBranchControls();
  showToast(`Branch "${val}" added!`, 'success');
}

function removeBranch(branchName) {
  ensureBranchesInitialized();
  if (appState.settings.branches.length <= 1) {
    showToast('At least one branch must remain active.', 'error');
    return;
  }
  appState.settings.branches = appState.settings.branches.filter(b => b !== branchName);
  if (appState.settings.activeBranch === branchName) appState.settings.activeBranch = 'ALL';
  saveAllData();
  renderBranchControls();
  if (typeof refreshAllViews === 'function') refreshAllViews();
  showToast(`Branch "${branchName}" removed.`, 'info');
}

function renderGmailSettingsUI() {
  const toInput = document.getElementById('gmail-notify-to-input');
  const chk = document.getElementById('gmail-notify-enabled-checkbox');
  if (toInput) toInput.value = appState.settings?.gmailNotifyTo || '';
  if (chk) chk.checked = !!appState.settings?.gmailNotifyEnabled;
}

function handleSaveGmailSettings(e) {
  e.preventDefault();
  const toVal = (document.getElementById('gmail-notify-to-input')?.value || '').trim();
  const enabled = !!document.getElementById('gmail-notify-enabled-checkbox')?.checked;
  appState.settings.gmailNotifyTo = toVal;
  appState.settings.gmailNotifyEnabled = enabled;
  saveAllData();
  showToast('Gmail notification settings saved!', 'success');
}

async function sendAutoGmailAlert(subject, bodyText, forceSend = false, meta = null) {
  const enabled = !!appState.settings?.gmailNotifyEnabled;
  const to = (appState.settings?.gmailNotifyTo || '').trim();
  if (!forceSend && (!enabled || !to)) return;
  if (!to) {
    showToast('Please enter at least one recipient Gmail address first.', 'error');
    return;
  }
  try {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const res = await fetch('/api/notifications/gmail', {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrf,
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: JSON.stringify({
        to,
        subject,
        body: bodyText,
        meta: meta || {
          category: 'Executive Alert',
          headline: subject,
          actionUrl: window.location.origin
        }
      })
    });
    const data = await res.json().catch(() => ({}));
    if (forceSend) {
      if (res.ok && data.ok) {
        showToast(data.message || 'Test Gmail sent successfully!', 'success');
      } else {
        showToast(data.message || 'Could not send Gmail. Check SMTP env vars.', 'error');
      }
    }
  } catch (err) {
    if (forceSend) showToast('Gmail request failed: ' + err.message, 'error');
  }
}

function getGmailEmployeeBranch(empUuid) {
  const emp = (appState.employees || []).find(e => e.uuid === empUuid);
  return emp?.branch || 'Mall-1 Burewala (Main)';
}

function sendTestGmailNotification() {
  const toVal = (document.getElementById('gmail-notify-to-input')?.value || '').trim();
  if (toVal) {
    appState.settings.gmailNotifyTo = toVal;
    saveAllData();
  }
  const nowPkt = new Date().toLocaleString('en-PK', { timeZone: 'Asia/Karachi' });
  const activeCount = (appState.employees || []).length;
  const branchCount = (appState.settings?.branches || ['Mall-1 Burewala (Main)']).length;
  sendAutoGmailAlert(
    'Mall1 Tandoori — System Email Alerts Active',
    `Assalam-o-Alaikum! Your Mall1 Tandoori Executive Command Center Gmail alerts are verified and live (${nowPkt} PKT).`,
    true,
    {
      category: 'System Test',
      status: 'CONNECTED',
      tone: 'emerald',
      headline: 'Gmail Notification System Verified & Active',
      subtitle: 'Your portal is connected to Gmail SMTP and ready to deliver real-time staff alerts.',
      details: [
        { label: 'Portal Name', value: 'Mall1 Tandoori Executive Command Center' },
        { label: 'Active Staff Roster', value: `${activeCount} Employee(s)` },
        { label: 'Configured Branches', value: `${branchCount} Branch(es)` },
        { label: 'Auto Alerts', value: appState.settings?.gmailNotifyEnabled ? 'Enabled (Live)' : 'Ready (Turn ON checkbox to auto-send)' }
      ],
      note: 'Whenever a staff member applies for leave, or Admin approves/rejects a Leave or Overtime entry, a formatted summary email will be dispatched automatically.',
      actionUrl: window.location.origin,
      actionLabel: 'Open Executive Portal'
    }
  );
}

// Hook Gmail auto-alerts into Leave & Overtime Submit + Approve/Reject
const _origHandleSaveLeaveRequest = handleSaveLeaveRequest;
handleSaveLeaveRequest = function (e) {
  _origHandleSaveLeaveRequest(e);
  const latest = loState.leaveRequests[0];
  if (latest) {
    const isApproved = latest.status === 'APPROVED';
    sendAutoGmailAlert(
      `Mall1 Tandoori — Leave ${latest.status}: ${latest.empName}`,
      `Employee: ${latest.empName} (${latest.empId})\nType: ${latest.leaveType}\nDates: ${latest.fromDate} to ${latest.toDate} (${latest.days} day(s))\nReason: ${latest.reason}\nStatus: ${latest.status}`,
      false,
      {
        category: 'Leave Desk',
        status: latest.status,
        tone: isApproved ? 'emerald' : 'amber',
        headline: isApproved
          ? `Leave Approved for ${latest.empName}`
          : `New Leave Request — ${latest.empName}`,
        subtitle: isApproved
          ? 'Leave entry was approved immediately and synced with Live Attendance.'
          : 'A new leave request has been logged and is awaiting review.',
        details: [
          { label: 'Employee', value: `${latest.empName} (${latest.empId || '-'})` },
          { label: 'Branch & Section', value: `${getGmailEmployeeBranch(latest.empUuid)} • ${latest.section}` },
          { label: 'Leave Type', value: latest.leaveType },
          { label: 'Duration & Dates', value: `${latest.fromDate} to ${latest.toDate} (${latest.days} day${latest.days === 1 ? '' : 's'})` },
          { label: 'Logged By', value: latest.createdBy || 'Admin' }
        ],
        note: latest.reason,
        actionUrl: window.location.origin,
        actionLabel: 'Review in Leave & Overtime'
      }
    );
  }
};

const _origHandleEmpSelfLeave = handleEmployeeSelfLeaveSubmit;
handleEmployeeSelfLeaveSubmit = function (e, empUuid) {
  _origHandleEmpSelfLeave(e, empUuid);
  const latest = loState.leaveRequests[0];
  if (latest) {
    sendAutoGmailAlert(
      `Mall1 Tandoori — Action Required: Leave Request from ${latest.empName}`,
      `Employee: ${latest.empName} (${latest.empId})\nType: ${latest.leaveType}\nDates: ${latest.fromDate} to ${latest.toDate} (${latest.days} day(s))\nReason: ${latest.reason}\nStatus: PENDING ADMIN APPROVAL`,
      false,
      {
        category: 'Employee Self-Request',
        status: 'PENDING APPROVAL',
        tone: 'amber',
        headline: `${latest.empName} Requested Leave`,
        subtitle: 'Submitted directly from the Employee Self-Portal. Please Approve or Reject.',
        details: [
          { label: 'Employee', value: `${latest.empName} (${latest.empId || '-'})` },
          { label: 'Branch & Section', value: `${getGmailEmployeeBranch(latest.empUuid)} • ${latest.section}` },
          { label: 'Leave Type', value: latest.leaveType },
          { label: 'Requested Dates', value: `${latest.fromDate} to ${latest.toDate} (${latest.days} day${latest.days === 1 ? '' : 's'})` },
          { label: 'Submission Source', value: 'Employee Mobile / Web Portal' }
        ],
        note: latest.reason,
        actionUrl: window.location.origin,
        actionLabel: 'Approve / Reject Request'
      }
    );
  }
};

const _origUpdateLeaveStatus = updateLeaveRequestStatus;
updateLeaveRequestStatus = function (id, newStatus) {
  _origUpdateLeaveStatus(id, newStatus);
  const req = loState.leaveRequests.find(r => r.id === id);
  if (req) {
    const isApproved = newStatus === 'APPROVED';
    sendAutoGmailAlert(
      `Mall1 Tandoori — Leave ${newStatus}: ${req.empName}`,
      `Employee: ${req.empName} (${req.empId})\nType: ${req.leaveType}\nDates: ${req.fromDate} to ${req.toDate}\nNew Status: ${newStatus}\nDecided By: ${req.decidedBy || 'Admin'}`,
      false,
      {
        category: 'Leave Decision',
        status: newStatus,
        tone: isApproved ? 'emerald' : 'rose',
        headline: `Leave Request ${isApproved ? 'Approved' : 'Rejected'} — ${req.empName}`,
        subtitle: isApproved
          ? 'The employee leave record and monthly quota have been updated automatically.'
          : 'This leave request was declined by management.',
        details: [
          { label: 'Employee', value: `${req.empName} (${req.empId || '-'})` },
          { label: 'Branch & Section', value: `${getGmailEmployeeBranch(req.empUuid)} • ${req.section}` },
          { label: 'Leave Type', value: req.leaveType },
          { label: 'Dates & Days', value: `${req.fromDate} to ${req.toDate} (${req.days} day${req.days === 1 ? '' : 's'})` },
          { label: 'Decided By', value: req.decidedBy || 'Admin' }
        ],
        note: req.reason,
        actionUrl: window.location.origin,
        actionLabel: 'View Leave Records'
      }
    );
  }
};

const _origHandleSaveOvertimeEntry = handleSaveOvertimeEntry;
handleSaveOvertimeEntry = function (e) {
  _origHandleSaveOvertimeEntry(e);
  const latest = loState.overtimeLogs[0];
  if (latest) {
    const isApproved = latest.status === 'APPROVED';
    sendAutoGmailAlert(
      `Mall1 Tandoori — Overtime ${latest.status}: ${latest.empName} (${latest.hours}h)`,
      `Employee: ${latest.empName} (${latest.empId})\nDate: ${latest.date}\nHours: ${latest.hours} hrs (${latest.rateType})\nReason: ${latest.reason}\nStatus: ${latest.status}`,
      false,
      {
        category: 'Overtime Tracker',
        status: latest.status,
        tone: isApproved ? 'emerald' : 'sky',
        headline: `Overtime Logged: ${latest.hours} hr(s) — ${latest.empName}`,
        subtitle: isApproved
          ? 'Extra shift hours approved immediately and added to staff overtime totals.'
          : 'Overtime entry recorded and pending Admin verification.',
        details: [
          { label: 'Employee', value: `${latest.empName} (${latest.empId || '-'})` },
          { label: 'Branch & Section', value: `${getGmailEmployeeBranch(latest.empUuid)} • ${latest.section}` },
          { label: 'Overtime Date', value: latest.date },
          { label: 'Duration & Rate', value: `${latest.hours} hrs • ${latest.rateType}` },
          { label: 'Logged By', value: latest.createdBy || 'Admin' }
        ],
        note: latest.reason,
        actionUrl: window.location.origin,
        actionLabel: 'Review Overtime Logs'
      }
    );
  }
};

const _origUpdateOvertimeStatus = updateOvertimeStatus;
updateOvertimeStatus = function (id, newStatus) {
  _origUpdateOvertimeStatus(id, newStatus);
  const log = loState.overtimeLogs.find(o => o.id === id);
  if (log) {
    const isApproved = newStatus === 'APPROVED';
    sendAutoGmailAlert(
      `Mall1 Tandoori — Overtime ${newStatus}: ${log.empName} (${log.hours}h)`,
      `Employee: ${log.empName} (${log.empId})\nDate: ${log.date}\nHours: ${log.hours} hrs (${log.rateType})\nNew Status: ${newStatus}\nDecided By: ${log.decidedBy || 'Admin'}`,
      false,
      {
        category: 'Overtime Decision',
        status: newStatus,
        tone: isApproved ? 'emerald' : 'rose',
        headline: `Overtime ${isApproved ? 'Approved' : 'Rejected'} — ${log.empName}`,
        subtitle: isApproved
          ? `${log.hours} overtime hour(s) have been confirmed for ${log.empName}.`
          : `Overtime claim of ${log.hours} hour(s) was declined by management.`,
        details: [
          { label: 'Employee', value: `${log.empName} (${log.empId || '-'})` },
          { label: 'Branch & Section', value: `${getGmailEmployeeBranch(log.empUuid)} • ${log.section}` },
          { label: 'Overtime Date', value: log.date },
          { label: 'Duration & Rate', value: `${log.hours} hrs • ${log.rateType}` },
          { label: 'Decided By', value: log.decidedBy || 'Admin' }
        ],
        note: log.reason,
        actionUrl: window.location.origin,
        actionLabel: 'View Overtime Summary'
      }
    );
  }
};

const _origRefreshViewsForPhase1 = refreshAllViews;
refreshAllViews = function () {
  renderBranchControls();
  renderGmailSettingsUI();
  _origRefreshViewsForPhase1();
};

// ============================================================================
// UPWORK-STYLE PUBLIC STAFF PROFILE FEED & CROSS-BRANCH SEARCH ENGINE
// ============================================================================
let sfActiveSection = 'ALL';

function setStaffFeedSection(sec) {
  sfActiveSection = sec || 'ALL';
  renderStaffFeedTab();
}

function toggleEmployeeStaffFeedView() {
  const sfView = document.getElementById('tab-view-stafffeed');
  const selfPortal = document.getElementById('employee-self-portal');
  if (!sfView) return;
  const isOpening = sfView.classList.contains('hidden');
  sfView.classList.toggle('hidden', !isOpening);
  if (isOpening) {
    renderStaffFeedTab();
    sfView.scrollIntoView({ behavior: 'smooth', block: 'start' });
  } else if (selfPortal) {
    selfPortal.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }
}

function getEmployeeFeedStats(emp) {
  const allTasks = (typeof tmState !== 'undefined' && Array.isArray(tmState.tasks)) ? tmState.tasks : [];
  const empTasks = allTasks.filter(t => t.assignedToUuid === emp.uuid);
  const completedTasks = empTasks.filter(t => t.status === 'Completed Task');
  const activeTasks = empTasks.filter(t => ['Pending Task', 'Working Task', 'Completed (Waiting for Approval)', 'Retask'].includes(t.status));
  const cancelledTasks = empTasks.filter(t => t.status === 'Cancelled');
  const ratedTasks = completedTasks.filter(t => Number(t.rating) > 0);
  const avgRating = ratedTasks.length
    ? (ratedTasks.reduce((s, t) => s + Number(t.rating), 0) / ratedTasks.length)
    : 0;

  let successScore = Number(emp.metrics?.monthly || 85);
  if (empTasks.length > 0) {
    const completionPct = (completedTasks.length / empTasks.length) * 100;
    const ratingPct = avgRating > 0 ? (avgRating / 5) * 100 : completionPct;
    const cancelPenalty = cancelledTasks.length * 8;
    successScore = Math.max(20, Math.min(100, Math.round((completionPct * 0.5) + (ratingPct * 0.5) - cancelPenalty)));
  }

  return {
    totalTasks: empTasks.length,
    completedCount: completedTasks.length,
    activeCount: activeTasks.length,
    cancelledCount: cancelledTasks.length,
    ratedCount: ratedTasks.length,
    avgRating,
    successScore,
    branch: emp.branch || 'Mall-1 Burewala (Main)',
    joined: emp.registrationDate || '2026-11-19'
  };
}

function renderStaffFeedTab() {
  ensureBranchesInitialized();
  const branches = appState.settings.branches || ['Mall-1 Burewala (Main)'];
  const branchSel = document.getElementById('sf-branch-filter');
  if (branchSel) {
    const prev = branchSel.value || 'ALL';
    branchSel.innerHTML = `<option value="ALL">All Branches (${branches.length})</option>` +
      branches.map(b => `<option value="${escapeLoHtml(b)}">${escapeLoHtml(b)}</option>`).join('');
    branchSel.value = (prev === 'ALL' || branches.includes(prev)) ? prev : 'ALL';
  }

  const chipsEl = document.getElementById('sf-section-chips');
  if (chipsEl) {
    const secs = ['ALL', ...(appState.sections || ['Operation', 'Kitchen', 'Front', 'Guards', 'Sweepers'])];
    chipsEl.innerHTML = secs.map(s => {
      const active = sfActiveSection === s;
      return `<button type="button" onclick="setStaffFeedSection('${escapeLoHtml(s).replace(/'/g, "\\'")}')"
        class="px-3 py-1 rounded-full font-bold border transition cursor-pointer ${active ? 'bg-sky-500 text-slate-950 border-sky-400' : 'bg-slate-950/70 text-slate-300 border-white/10 hover:border-sky-400/50'}">
        ${s === 'ALL' ? 'All Sections' : escapeLoHtml(s)}
      </button>`;
    }).join('');
  }

  const q = (document.getElementById('sf-search-input')?.value || '').trim().toLowerCase();
  const branchFilter = branchSel?.value || 'ALL';
  const sortBy = document.getElementById('sf-sort-select')?.value || 'SCORE';

  let list = (appState.employees || []).map(emp => ({ emp, st: getEmployeeFeedStats(emp) }));

  list = list.filter(({ emp, st }) => {
    if (branchFilter !== 'ALL' && st.branch !== branchFilter) return false;
    if (sfActiveSection !== 'ALL' && (emp.section || '') !== sfActiveSection) return false;
    if (q) {
      const hay = `${emp.name || ''} ${emp.empId || ''} ${emp.role || ''} ${emp.section || ''} ${st.branch} ${emp.notes || ''}`.toLowerCase();
      if (!hay.includes(q)) return false;
    }
    return true;
  });

  if (sortBy === 'RATING') {
    list.sort((a, b) => b.st.avgRating - a.st.avgRating || b.st.successScore - a.st.successScore);
  } else if (sortBy === 'TASKS') {
    list.sort((a, b) => b.st.completedCount - a.st.completedCount || b.st.successScore - a.st.successScore);
  } else if (sortBy === 'NEWEST') {
    list.sort((a, b) => String(b.st.joined).localeCompare(String(a.st.joined)));
  } else {
    list.sort((a, b) => b.st.successScore - a.st.successScore || b.st.avgRating - a.st.avgRating);
  }

  const countBadge = document.getElementById('sf-result-count');
  if (countBadge) countBadge.textContent = `${list.length} Profile${list.length === 1 ? '' : 's'}`;

  const grid = document.getElementById('sf-cards-grid');
  if (!grid) return;

  if (!list.length) {
    grid.innerHTML = `<div class="col-span-full glass-card rounded-3xl p-8 text-center text-sm text-slate-400">No employees match your search across branches. Try searching by designation (e.g., Tandoor, Guard, Supervisor) or branch name.</div>`;
    return;
  }

  grid.innerHTML = list.map(({ emp, st }) => {
    const isTopRated = st.successScore >= 90;
    const isOnline = emp.status === 'IN';
    const starsDisplay = st.avgRating > 0
      ? `<span class="text-amber-400 font-extrabold">★ ${st.avgRating.toFixed(1)}</span> <span class="text-slate-400 text-[10px]">(${st.ratedCount} rated)</span>`
      : `<span class="text-slate-400 text-[11px]">No task ratings yet</span>`;

    return `
      <div class="glass-card rounded-3xl p-5 border border-white/10 hover:border-sky-400/45 transition flex flex-col justify-between gap-4">
        <div class="space-y-3">
          <div class="flex items-start justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
              <div class="relative shrink-0">
                <img src="${escapeLoHtml(emp.photo || 'https://ui-avatars.com/api/?name=' + encodeURIComponent(emp.name))}"
                  class="w-14 h-14 rounded-2xl object-cover border-2 ${isTopRated ? 'border-amber-400' : 'border-sky-400/50'}" />
                <span title="${isOnline ? 'On Floor / Active' : 'Offline'}"
                  class="absolute -bottom-1 -right-1 w-3.5 h-3.5 rounded-full border-2 border-slate-950 ${isOnline ? 'bg-emerald-400' : 'bg-slate-500'}"></span>
              </div>
              <div class="min-w-0">
                <h3 class="font-display font-extrabold text-white text-sm truncate">${escapeLoHtml(emp.name)}</h3>
                <p class="text-xs font-bold text-sky-300 truncate">${escapeLoHtml(emp.role || 'Staff Member')}</p>
                <p class="text-[11px] text-amber-300 font-semibold truncate"><i class="fa-solid fa-store mr-1"></i>${escapeLoHtml(st.branch)}</p>
              </div>
            </div>
            ${isTopRated
              ? `<span class="shrink-0 px-2 py-0.5 rounded-full bg-amber-500/20 border border-amber-400/40 text-amber-300 text-[10px] font-extrabold"><i class="fa-solid fa-crown mr-1"></i>Top Rated</span>`
              : `<span class="shrink-0 px-2 py-0.5 rounded-full bg-sky-500/15 border border-sky-400/30 text-sky-300 text-[10px] font-bold">${escapeLoHtml(emp.section || 'Staff')}</span>`
            }
          </div>

          <!-- Success Score Bar (Upwork Style) -->
          <div class="p-3 rounded-2xl bg-slate-950/75 border border-white/10 space-y-1.5">
            <div class="flex items-center justify-between text-xs">
              <span class="font-bold text-emerald-300"><i class="fa-solid fa-shield-check mr-1"></i>${st.successScore}% Task Success</span>
              <div>${starsDisplay}</div>
            </div>
            <div class="w-full h-2 rounded-full bg-slate-800 overflow-hidden">
              <div class="h-full rounded-full ${st.successScore >= 85 ? 'bg-emerald-500' : st.successScore >= 65 ? 'bg-amber-400' : 'bg-rose-500'}" style="width:${st.successScore}%"></div>
            </div>
          </div>

          <div class="grid grid-cols-3 gap-2 text-center text-[11px]">
            <div class="p-2 rounded-xl bg-emerald-500/10 border border-emerald-500/20">
              <div class="text-[10px] text-slate-400">Completed</div>
              <div class="font-extrabold text-emerald-300">${st.completedCount}</div>
            </div>
            <div class="p-2 rounded-xl bg-sky-500/10 border border-sky-500/20">
              <div class="text-[10px] text-slate-400">Active</div>
              <div class="font-extrabold text-sky-300">${st.activeCount}</div>
            </div>
            <div class="p-2 rounded-xl bg-purple-500/10 border border-purple-500/20">
              <div class="text-[10px] text-slate-400">Joined</div>
              <div class="font-extrabold text-purple-300 text-[10px]">${escapeLoHtml(st.joined)}</div>
            </div>
          </div>

          <p class="text-[11px] text-slate-400 line-clamp-2">${escapeLoHtml(emp.notes || 'Experienced restaurant team member at ' + st.branch + '.')}</p>
        </div>

        <div class="flex items-center justify-between pt-3 border-t border-white/10 text-xs">
          <span class="text-[10px] text-slate-400 font-bold">${escapeLoHtml(emp.empId || '')} • ${escapeLoHtml(emp.section || 'Staff')}</span>
          <button type="button" onclick="openPublicProfileModal('${emp.uuid}')"
            class="px-3 py-1.5 rounded-xl bg-sky-600 hover:bg-sky-500 text-white text-[11px] font-extrabold cursor-pointer transition">
            View Full Profile
          </button>
        </div>
      </div>
    `;
  }).join('');
}

function openPublicProfileModal(empUuid) {
  const emp = (appState.employees || []).find(e => e.uuid === empUuid);
  if (!emp) return;
  const st = getEmployeeFeedStats(emp);
  const allTasks = (typeof tmState !== 'undefined' && Array.isArray(tmState.tasks)) ? tmState.tasks : [];
  const empTasks = allTasks.filter(t => t.assignedToUuid === emp.uuid).slice(0, 8);

  const body = document.getElementById('sf-profile-modal-body');
  if (body) {
    body.innerHTML = `
      <div class="flex items-center gap-4 p-4 rounded-2xl bg-slate-950/80 border border-white/10">
        <img src="${escapeLoHtml(emp.photo || 'https://ui-avatars.com/api/?name=' + encodeURIComponent(emp.name))}"
          class="w-16 h-16 rounded-2xl object-cover border-2 border-amber-400" />
        <div class="space-y-0.5">
          <h4 class="font-display text-base font-extrabold text-white">${escapeLoHtml(emp.name)} <span class="text-xs text-amber-300">(${escapeLoHtml(emp.empId || '')})</span></h4>
          <p class="text-sky-300 font-bold">${escapeLoHtml(emp.role || 'Staff Member')} • ${escapeLoHtml(emp.section || 'Staff')}</p>
          <p class="text-[11px] text-amber-300 font-semibold"><i class="fa-solid fa-store mr-1"></i>${escapeLoHtml(st.branch)} • Joined: ${escapeLoHtml(st.joined)}</p>
        </div>
      </div>

      <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-center">
        <div class="p-3 rounded-xl bg-emerald-500/10 border border-emerald-500/25">
          <div class="text-[10px] text-slate-400">Success Score</div>
          <div class="font-display text-lg font-extrabold text-emerald-300">${st.successScore}%</div>
        </div>
        <div class="p-3 rounded-xl bg-amber-500/10 border border-amber-500/25">
          <div class="text-[10px] text-slate-400">Avg Rating</div>
          <div class="font-display text-lg font-extrabold text-amber-300">${st.avgRating > 0 ? st.avgRating.toFixed(1) + '★' : 'N/A'}</div>
        </div>
        <div class="p-3 rounded-xl bg-sky-500/10 border border-sky-500/25">
          <div class="text-[10px] text-slate-400">Completed</div>
          <div class="font-display text-lg font-extrabold text-sky-300">${st.completedCount}</div>
        </div>
        <div class="p-3 rounded-xl bg-rose-500/10 border border-rose-500/25">
          <div class="text-[10px] text-slate-400">Cancelled</div>
          <div class="font-display text-lg font-extrabold text-rose-300">${st.cancelledCount}</div>
        </div>
      </div>

      <div class="p-3.5 rounded-2xl bg-slate-950/70 border border-white/10 space-y-1">
        <p class="text-[11px] font-bold uppercase text-slate-400">Bio & Work Summary</p>
        <p class="text-slate-200">${escapeLoHtml(emp.notes || 'Dedicated staff member at ' + st.branch + '.')}</p>
      </div>

      <div class="space-y-2">
        <p class="text-[11px] font-bold uppercase text-slate-400">Recent Task Manager History</p>
        <div class="space-y-1.5 max-h-52 overflow-y-auto">
          ${empTasks.length ? empTasks.map(t => `
            <div class="p-2.5 rounded-xl bg-slate-900/90 border border-white/10 flex items-center justify-between gap-2">
              <div class="min-w-0">
                <p class="font-bold text-white truncate">${escapeLoHtml(t.details)}</p>
                <p class="text-[10px] text-slate-400">By: ${escapeLoHtml(t.assignedByRole || 'Admin')} • Status: ${escapeLoHtml(t.status)}</p>
              </div>
              <div class="shrink-0 text-amber-400 font-bold text-xs">${Number(t.rating) > 0 ? '★'.repeat(Number(t.rating)) : '-'}</div>
            </div>
          `).join('') : '<p class="text-slate-400">No tasks recorded yet.</p>'}
        </div>
      </div>
    `;
  }

  const modal = document.getElementById('sf-profile-modal');
  if (modal) {
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }
}

function closePublicProfileModal() {
  const modal = document.getElementById('sf-profile-modal');
  if (modal) {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }
}

// ============================================================================
// LIGHT / DARK THEME MODE CONTROLLER
// ============================================================================
const THEME_STORAGE_KEY = 'm1t_theme_mode_v1';

function applyThemeMode(mode) {
  const isLight = mode === 'light';
  const htmlEl = document.documentElement;
  htmlEl.classList.toggle('light', isLight);
  htmlEl.classList.toggle('dark', !isLight);
  localStorage.setItem(THEME_STORAGE_KEY, isLight ? 'light' : 'dark');

  document.querySelectorAll('.theme-toggle-icon').forEach(icon => {
    icon.className = isLight
      ? 'fa-solid fa-moon theme-toggle-icon'
      : 'fa-solid fa-sun theme-toggle-icon';
  });
  document.querySelectorAll('.theme-toggle-label').forEach(lbl => {
    lbl.textContent = isLight ? 'Dark Mode' : 'Light Mode';
  });
}

function toggleThemeMode() {
  const isCurrentlyLight = document.documentElement.classList.contains('light');
  const nextMode = isCurrentlyLight ? 'dark' : 'light';
  applyThemeMode(nextMode);
  if (typeof showToast === 'function') {
    showToast(nextMode === 'light' ? 'Switched to Light Mode.' : 'Switched to Dark Mode.', 'info');
  }
}

(function initLeaveOvertimeModule() {
  const savedTheme = localStorage.getItem(THEME_STORAGE_KEY) || 'dark';
  applyThemeMode(savedTheme);
  loadLeaveOvertimeData();
  if (typeof setTmDeadlineValue === 'function' && typeof getDefaultDeadlineIso === 'function') {
    setTmDeadlineValue(getDefaultDeadlineIso());
  }
  if (typeof injectTaskManagerNavButton === 'function') {
    injectTaskManagerNavButton();
  }
})();
</script>

<script src="/js/laravel-api-bridge.js?v=3"></script>
</body>
</html>
