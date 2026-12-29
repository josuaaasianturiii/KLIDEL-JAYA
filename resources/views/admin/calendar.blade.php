<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Kalender Konsultasi Dokter — Klinik Maristella</title>
<link rel="icon" type="image/png" href="{{ asset('images/maristella-icon.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  :root {
    --bg-page: #ffffff;
    --bg-muted: #f8fafc;
    --bg-subtle: #f1f5f9;
    --border: #e2e8f0;
    --border-light: #f1f5f9;
    
    --text-primary: #0f172a;
    --text-secondary: #475569;
    --text-tertiary: #94a3b8;
    --icon-default: #64748b;
    
    /* Klinik Maristella Navy Brand Colors */
    --brand-primary: #012D68;
    --brand-primary-hover: #083E88;
    --brand-primary-tint: #EFF6FF;
    --brand-dark: #001F4D;
    --action-bg: #012D68;
    --action-text: #ffffff;
    
    /* Status Colors (Green, Red, Yellow, Gray) */
    --status-available-bg: #ECFDF5;
    --status-available-border: #6EE7B7;
    --status-available-text: #065F46;
    --status-available-badge: #D1FAE5;
    --status-available-dot: #10B981;

    --status-full-bg: #FEF2F2;
    --status-full-border: #FCA5A5;
    --status-full-text: #991B1B;
    --status-full-badge: #FEE2E2;
    --status-full-dot: #EF4444;

    --status-pending-bg: #FFFBEB;
    --status-pending-border: #FCD34D;
    --status-pending-text: #92400E;
    --status-pending-badge: #FEF3C7;
    --status-pending-dot: #F59E0B;

    --status-cancelled-bg: #F1F5F9;
    --status-cancelled-border: #CBD5E1;
    --status-cancelled-text: #64748B;
    --status-cancelled-badge: #E2E8F0;
    --status-cancelled-dot: #94A3B8;

    --font-sans: "Plus Jakarta Sans", system-ui, -apple-system, sans-serif;
    --font-mono: "IBM Plex Mono", ui-monospace, SFMono-Regular, Menlo, monospace;
    --radius-sm: 6px;
    --radius-md: 8px;
    --radius-lg: 14px;
    --radius-full: 999px;
    --shadow-xs: 0 1px 2px rgba(15, 23, 42, 0.05);
    --shadow-md: 0 4px 12px rgba(15, 23, 42, 0.08);
    --shadow-lg: 0 12px 28px rgba(15, 23, 42, 0.12);
    
    --sidebar-w: 240px;
    --panel-w: 280px;
    --hour-h: 68px;
  }
  
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body {
    font-family: var(--font-sans);
    font-size: 13px;
    line-height: 20px;
    color: var(--text-secondary);
    background: var(--bg-muted);
    -webkit-font-smoothing: antialiased;
  }
  button { font: inherit; color: inherit; background: none; border: 0; cursor: pointer; }
  input, select, textarea { font: inherit; color: inherit; }
  svg { width: 16px; height: 16px; stroke: currentColor; fill: none; stroke-width: 1.6; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; }
  :focus-visible { outline: 2px solid var(--brand-primary); outline-offset: 2px; }

  html { scrollbar-gutter: stable; }

  .app {
    display: flex;
    min-height: 100vh;
    background: var(--bg-page);
    max-width: 1440px;
    width: 100%;
    margin: 0 auto;
  }

  /* ===== Sidebar ===== */
  .sidebar {
    width: var(--sidebar-w);
    flex-shrink: 0;
    border-right: 1px solid var(--border);
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 6px;
    background: var(--bg-page);
    position: sticky;
    top: 0;
    height: 100vh;
    box-sizing: border-box;
    z-index: 20;
  }
  .brand {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 24px;
    padding: 0;
  }
  .brand img {
    height: 36px;
    width: auto;
    object-fit: contain;
  }
  .role-indicator-badge {
    font-size: 10px;
    font-weight: 700;
    background: var(--brand-primary-tint);
    border: 1px solid #BFDBFE;
    color: var(--brand-primary);
    border-radius: 4px;
    padding: 2px 6px;
    margin-left: auto;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .sidebar-nav {
    display: flex;
    flex-direction: column;
    gap: 4px;
    width: 100%;
  }
  .sidebar-nav .nav-item,
  .sidebar-nav button.nav-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 12px;
    border-radius: 12px;
    color: var(--text-secondary);
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    text-align: left;
    width: 100%;
    background: transparent;
    border: none;
    cursor: pointer;
    box-sizing: border-box;
    transition: background-color 0.15s ease, color 0.15s ease;
  }
  .sidebar-nav .nav-item:hover {
    background-color: var(--brand-primary-tint);
    color: var(--brand-primary);
  }
  .sidebar-nav .nav-item.active {
    background-color: var(--brand-primary-tint);
    color: var(--brand-primary);
    font-weight: 600;
  }
  .sidebar-nav .nav-item.active svg {
    color: var(--brand-primary);
  }
  .sidebar-nav .nav-item {
    position: relative;
  }
  .sidebar-nav .nav-item svg {
    width: 20px;
    height: 20px;
    stroke: currentColor;
    fill: none;
    stroke-width: 1.75;
    stroke-linecap: round;
    stroke-linejoin: round;
    flex-shrink: 0;
  }
  .sidebar-nav .nav-item .active-indicator {
    display: block;
    position: absolute;
    left: -20px;
    top: 10px;
    bottom: 10px;
    width: 3px;
    border-radius: 0 4px 4px 0;
    background-color: var(--brand-primary);
  }

  .nav {
    display: flex;
    flex-direction: column;
    gap: 2px;
  }
  .nav a {
    display: flex;
    align-items: center;
    gap: 10px;
    height: 34px;
    padding: 0 10px;
    border-radius: var(--radius-md);
    color: var(--text-secondary);
    text-decoration: none;
    font-weight: 500;
    font-size: 12.5px;
    transition: background .15s, color .15s;
  }
  .nav a:hover {
    background: var(--bg-subtle);
    color: var(--text-primary);
  }
  .nav a.active {
    background: var(--brand-primary-tint);
    color: var(--brand-primary);
    font-weight: 600;
  }
  .nav a.active svg { color: var(--brand-primary); }

  .divider {
    border: 0;
    border-top: 1px solid var(--border);
    margin: 12px 0;
  }

  /* User Card */
  .user-card-link {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 10px;
    border-radius: var(--radius-md);
    border: 1px solid var(--border);
    background: #fff;
    margin-top: auto;
    text-decoration: none;
    color: inherit;
    transition: background .15s;
  }
  .user-card-link:hover {
    background: var(--bg-subtle);
  }
  .avatar {
    width: 34px;
    height: 34px;
    border-radius: var(--radius-full);
    background: var(--brand-primary);
    color: #fff;
    font-weight: 700;
    font-size: 12px;
    display: grid;
    place-items: center;
    position: relative;
    overflow: hidden;
    flex-shrink: 0;
  }
  .avatar img { width: 100%; height: 100%; object-fit: cover; object-position: top; }
  .status {
    position: absolute;
    bottom: 0;
    right: 0;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #10B981;
    border: 1.5px solid #fff;
  }
  .logout-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    width: 100%;
    padding: 7px 10px;
    margin-top: 6px;
    border-radius: var(--radius-md);
    color: #b91c1c;
    font-size: 12px;
    font-weight: 600;
    background: transparent;
    border: 1px solid transparent;
    cursor: pointer;
    transition: background .15s;
  }
  .logout-btn:hover { background: #fef2f2; border-color: #fecaca; }

  /* ===== Main Content Area ===== */
  .main {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    padding: 24px 32px 48px;
    background: var(--bg-muted);
  }

  /* Topbar */
  .topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 16px;
    gap: 16px;
    flex-wrap: wrap;
  }
  .crumbs {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: var(--text-tertiary);
  }
  .crumbs strong {
    color: var(--text-primary);
    font-weight: 600;
  }
  .top-actions {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  /* Doctor Filter Tabs */
  .tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
    background: var(--bg-muted);
    border: 1px solid var(--border);
    padding: 3px;
    border-radius: var(--radius-md);
    margin-bottom: 16px;
    width: fit-content;
    max-width: 100%;
  }
  .tab {
    height: 32px;
    padding: 0 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    color: var(--text-secondary);
    border: 1px solid transparent;
    transition: all 0.15s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
    cursor: pointer;
  }
  .tab .dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--text-tertiary);
  }
  .tab:hover { color: var(--text-primary); background: rgba(255,255,255,0.7); }
  .tab.active {
    background: #ffffff;
    color: var(--brand-primary);
    border-color: var(--border);
    box-shadow: var(--shadow-xs);
  }
  .tab.active .dot { background: var(--brand-primary); }

  /* ===== Calendar Card Container ===== */
  .card {
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    background: #fff;
    overflow: hidden;
    box-shadow: var(--shadow-xs);
  }
  
  /* Toolbar */
  .toolbar {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    border-bottom: 1px solid var(--border);
    flex-wrap: wrap;
    background: #ffffff;
  }
  .date-badge {
    width: 42px;
    height: 42px;
    border-radius: var(--radius-md);
    background: var(--brand-primary-tint);
    border: 1px solid #BFDBFE;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: var(--brand-primary);
    flex-shrink: 0;
  }
  .date-badge small { font-size: 9px; font-weight: 700; text-transform: uppercase; line-height: 10px; }
  .date-badge b { font-size: 15px; font-weight: 800; line-height: 16px; }
  .date-title h2 { font-size: 15px; font-weight: 700; color: var(--text-primary); }
  .date-title span { font-size: 12px; color: var(--text-tertiary); }

  .seg {
    display: flex;
    border: 1px solid var(--border);
    border-radius: var(--radius-md);
    overflow: hidden;
    box-shadow: var(--shadow-xs);
    background: #fff;
  }
  .seg button { height: 34px; min-width: 34px; display: grid; place-items: center; color: var(--icon-default); transition: background .15s; }
  .seg button:hover { background: var(--bg-subtle); color: var(--text-primary); }
  .seg button.today { padding: 0 16px; border-inline: 1px solid var(--border); font-weight: 600; font-size: 12px; color: var(--text-primary); }

  /* View Mode Switcher (Harian, Mingguan, Bulanan) */
  .view-switcher {
    display: inline-flex;
    background: var(--bg-muted);
    border: 1px solid var(--border);
    padding: 2px;
    border-radius: var(--radius-md);
    margin-left: 8px;
  }
  .view-btn {
    height: 30px;
    padding: 0 12px;
    border-radius: 6px;
    font-size: 11.5px;
    font-weight: 600;
    color: var(--text-secondary);
    border: none;
    cursor: pointer;
    transition: all 0.15s ease;
  }
  .view-btn.active {
    background: #ffffff;
    color: var(--brand-primary);
    box-shadow: var(--shadow-xs);
  }

  .btn {
    height: 34px;
    padding: 0 14px;
    border-radius: var(--radius-md);
    border: 1px solid var(--border);
    background: #fff;
    color: var(--text-secondary);
    font-weight: 600;
    font-size: 12.5px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    box-shadow: var(--shadow-xs);
    cursor: pointer;
    transition: all 0.15s;
  }
  .btn.primary {
    background: var(--brand-primary);
    color: #fff;
    border-color: var(--brand-primary);
  }
  .btn.primary:hover { background: var(--brand-primary-hover); }

  /* ===== View Body: Daily Time Grid & Right Detail Panel ===== */
  .daily-body {
    display: grid;
    grid-template-columns: 1fr var(--panel-w);
    height: 600px;
  }

  /* Time Grid */
  .grid {
    overflow-y: auto;
    position: relative;
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 transparent;
  }
  .grid-inner {
    position: relative;
    height: calc(var(--hour-h) * 13 + 20px);
    padding-top: 12px;
  }
  .hour { display: flex; height: var(--hour-h); }
  .hour .lbl {
    width: 68px;
    flex-shrink: 0;
    text-align: right;
    padding-right: 12px;
    font-size: 11px;
    font-weight: 600;
    color: var(--text-tertiary);
    transform: translateY(-9px);
  }
  .hour .line {
    flex: 1;
    border-top: 1px solid var(--border-light);
    position: relative;
    cursor: pointer;
    transition: background .15s;
  }
  .hour .line:hover {
    background: rgba(16, 185, 129, 0.04);
  }
  .hour .line::after { content: ""; position: absolute; left: 0; right: 0; top: 50%; border-top: 1px dashed #f1f5f9; }

  /* Events Container */
  .events { position: absolute; left: 68px; right: 0; top: 12px; bottom: 0; pointer-events: none; }
  
  /* Event Card Style */
  .event {
    position: absolute;
    left: 8px;
    right: 12px;
    border-radius: var(--radius-md);
    padding: 8px 12px;
    border: 1px solid;
    font-size: 11.5px;
    line-height: 16px;
    overflow: hidden;
    cursor: pointer;
    box-shadow: var(--shadow-xs);
    pointer-events: auto;
    transition: transform 0.15s, box-shadow 0.15s;
  }
  .event:hover {
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
  }
  .event.selected {
    border-width: 2px !important;
    box-shadow: 0 0 0 3px rgba(1, 45, 104, 0.2) !important;
  }

  /* Consistent Status Colors (Green, Red, Yellow, Gray) */
  .event.status-available {
    background: var(--status-available-bg) !important;
    border-color: var(--status-available-border) !important;
    color: var(--status-available-text) !important;
  }
  .event.status-pending {
    background: var(--status-pending-bg) !important;
    border-color: var(--status-pending-border) !important;
    color: var(--status-pending-text) !important;
  }
  .event.status-booked,
  .event.status-confirmed {
    background: var(--status-full-bg) !important;
    border-color: var(--status-full-border) !important;
    color: var(--status-full-text) !important;
  }
  .event.status-cancelled {
    background: var(--status-cancelled-bg) !important;
    border-color: var(--status-cancelled-border) !important;
    color: var(--status-cancelled-text) !important;
    opacity: 0.85;
  }
  .event.status-completed {
    background: #F8FAFC !important;
    border-color: #E2E8F0 !important;
    color: #334155 !important;
  }
  
  .event-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 2px;
  }
  .event-header b {
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  
  /* Status Badges */
  .badge-status {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 9.5px;
    font-weight: 700;
    padding: 1px 6px;
    border-radius: 4px;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    flex-shrink: 0;
  }
  .badge-status-available { background: var(--status-available-badge); color: var(--status-available-text); border: 1px solid var(--status-available-border); }
  .badge-status-pending { background: var(--status-pending-badge); color: var(--status-pending-text); border: 1px solid var(--status-pending-border); }
  .badge-status-full { background: var(--status-full-badge); color: var(--status-full-text); border: 1px solid var(--status-full-border); }
  .badge-status-cancelled { background: var(--status-cancelled-badge); color: var(--status-cancelled-text); border: 1px solid var(--status-cancelled-border); }
  .badge-status-completed { background: #DBEAFE; color: #1E40AF; border: 1px solid #BFDBFE; }

  .badge-status::before { content: ""; width: 6px; height: 6px; border-radius: 50%; }
  .badge-status-available::before { background: var(--status-available-dot); }
  .badge-status-pending::before { background: var(--status-pending-dot); }
  .badge-status-full::before { background: var(--status-full-dot); }
  .badge-status-cancelled::before { background: var(--status-cancelled-dot); }
  .badge-status-completed::before { background: #3B82F6; }

  .calendar-leave-banner {
    display: none;
    align-items: flex-start;
    gap: 10px;
    margin: 12px 16px 0;
    padding: 11px 14px;
    border-radius: 12px;
    background: #FFFBEB;
    border: 1px solid #FCD34D;
    color: #92400E;
    font-size: 12px;
    line-height: 1.45;
  }
  .calendar-leave-banner.show {
    display: flex;
  }
  .calendar-leave-banner strong {
    color: #78350F;
  }
  .tab-leave-pill {
    display: inline-flex;
    align-items: center;
    margin-left: 6px;
    padding: 1px 6px;
    border-radius: 999px;
    background: #FEF3C7;
    color: #92400E;
    border: 1px solid #FCD34D;
    font-size: 9.5px;
    font-weight: 700;
    letter-spacing: 0.02em;
    text-transform: uppercase;
  }
  .tab.active .tab-leave-pill {
    background: #FEF3C7;
    color: #92400E;
  }

  /* Dual Column Queue & Scheduled Bookings Board */
  .qb-board {
    margin: 14px 16px 12px;
    display: grid;
    grid-template-columns: minmax(0, 1.08fr) minmax(0, 1fr);
    gap: 14px;
    align-items: stretch;
  }
  .qb-col {
    min-width: 0;
    border-radius: 16px;
    border: 1px solid #DCE4EE;
    background: #FFFFFF;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    box-shadow: 0 2px 10px -4px rgba(1, 45, 104, 0.08);
    animation: qbFadeIn 220ms ease-out;
  }
  @keyframes qbFadeIn {
    from { opacity: 0.6; transform: translateY(4px); }
    to { opacity: 1; transform: translateY(0); }
  }
  @keyframes qbPulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.45; transform: scale(0.86); }
  }
  .qb-col-head {
    padding: 12px 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    border-bottom: 1px solid #E2E8F0;
    background: #F8FAFC;
  }
  .qb-col-head-title {
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 0;
  }
  .qb-head-icon {
    width: 30px;
    height: 30px;
    border-radius: 9px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
  }
  .qb-col-queue .qb-head-icon {
    background: #012D68;
    color: #FFFFFF;
  }
  .qb-col-booked .qb-head-icon {
    background: #0E7C90;
    color: #FFFFFF;
  }
  .qb-col-head h3 {
    font-size: 13px;
    font-weight: 800;
    color: #0B1727;
    letter-spacing: -0.01em;
    line-height: 1.2;
  }
  .qb-col-head p {
    font-size: 11px;
    color: #64748B;
    line-height: 1.3;
    margin-top: 1px;
  }
  .qb-count-badge {
    font-family: var(--font-mono);
    font-size: 11px;
    font-weight: 700;
    padding: 3px 9px;
    border-radius: 999px;
    white-space: nowrap;
    flex-shrink: 0;
  }
  .qb-col-queue .qb-count-badge {
    background: #EFF6FF;
    color: #012D68;
    border: 1px solid #BFDBFE;
  }
  .qb-col-booked .qb-count-badge {
    background: #ECFEFF;
    color: #155E75;
    border: 1px solid #A5F3FC;
  }

  /* Live Queue Ticket Stage */
  .qb-stage {
    position: relative;
    padding: 14px 16px;
    background: #012D68;
    background-image:
      linear-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px),
      linear-gradient(90deg, rgba(255, 255, 255, 0.05) 1px, transparent 1px);
    background-size: 20px 20px;
    color: #FFFFFF;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
  }
  .qb-stage-main {
    min-width: 0;
    flex: 1 1 180px;
  }
  .qb-stage-kicker {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #BAE6FD;
  }
  .qb-live-dot {
    width: 7px;
    height: 7px;
    border-radius: 999px;
    background: #34D399;
    box-shadow: 0 0 0 3px rgba(52, 211, 153, 0.28);
    flex-shrink: 0;
  }
  .qb-live-dot.active {
    animation: qbPulse 1.6s ease-in-out infinite;
  }
  .qb-live-dot.idle {
    background: #94A3B8;
    box-shadow: none;
  }
  .qb-stage-ticket {
    font-family: var(--font-mono);
    font-size: 28px;
    font-weight: 700;
    letter-spacing: -0.02em;
    line-height: 1.15;
    margin-top: 4px;
    color: #FFFFFF;
    font-variant-numeric: tabular-nums;
    overflow-wrap: anywhere;
  }
  .qb-stage-ticket.multi {
    font-size: 15px;
    line-height: 1.4;
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 6px;
  }
  .qb-doc-ticker {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 8px;
    border-radius: 7px;
    background: rgba(255, 255, 255, 0.14);
    border: 1px solid rgba(255, 255, 255, 0.2);
    font-family: var(--font-mono);
    font-size: 11.5px;
    font-weight: 600;
    color: #FFFFFF;
    white-space: nowrap;
  }
  .qb-doc-ticker small {
    font-family: var(--font-sans);
    font-size: 10.5px;
    font-weight: 600;
    color: #BAE6FD;
  }
  .qb-stage-sub {
    font-size: 11.5px;
    color: #DBEAFE;
    margin-top: 3px;
  }
  .qb-stage-side {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 5px;
    flex-shrink: 0;
  }
  .qb-next-pill {
    padding: 5px 10px;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.14);
    border: 1px solid rgba(255, 255, 255, 0.24);
    text-align: right;
  }
  .qb-next-pill small {
    display: block;
    font-size: 9.5px;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #BAE6FD;
    font-weight: 700;
  }
  .qb-next-pill strong {
    font-family: var(--font-mono);
    font-size: 12.5px;
    font-weight: 700;
    color: #FFFFFF;
    white-space: nowrap;
  }
  .qb-stage-stats {
    display: flex;
    gap: 10px;
    padding: 7px 14px;
    background: #F1F5F9;
    border-bottom: 1px solid #E2E8F0;
    font-size: 11px;
    color: #334155;
    flex-wrap: wrap;
    font-weight: 600;
  }
  .qb-stat-item {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    white-space: nowrap;
  }
  .qb-stat-dot {
    width: 7px;
    height: 7px;
    border-radius: 999px;
    flex-shrink: 0;
  }

  /* Booked Header Summary Strip */
  .qb-booked-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 8px 14px;
    background: #F0FDFA;
    border-bottom: 1px solid #CCFBF1;
    font-size: 11px;
    color: #115E59;
    flex-wrap: wrap;
  }
  .qb-booked-meta strong {
    font-family: var(--font-mono);
    font-weight: 700;
    color: #0F766E;
  }

  /* Column Lists & Rows */
  .qb-list {
    padding: 10px 12px;
    display: flex;
    flex-direction: column;
    gap: 7px;
    max-height: 270px;
    overflow-y: auto;
    flex: 1;
  }
  .qb-row {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 11px;
    border-radius: 11px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    text-align: left;
    transition: border-color 150ms ease, background-color 150ms ease, box-shadow 150ms ease;
    min-width: 0;
  }
  .qb-row:hover {
    border-color: #012D68;
    background: #F8FAFC;
  }
  .qb-row.active {
    border-color: #012D68;
    background: #EFF6FF;
    box-shadow: 0 0 0 2px rgba(1, 45, 104, 0.14);
  }
  .qb-row.cancelled {
    opacity: 0.62;
    background: #F8FAFC;
  }
  .qb-row.cancelled .qb-row-name {
    text-decoration: line-through;
    color: #64748B;
  }
  .qb-row-code {
    font-family: var(--font-mono);
    font-size: 11.5px;
    font-weight: 700;
    padding: 5px 8px;
    border-radius: 8px;
    min-width: 48px;
    text-align: center;
    flex-shrink: 0;
    white-space: nowrap;
  }
  .qb-col-queue .qb-row-code {
    background: #012D68;
    color: #FFFFFF;
  }
  .qb-col-queue .qb-row.is-serving .qb-row-code {
    background: #059669;
    color: #FFFFFF;
  }
  .qb-row-time {
    font-family: var(--font-mono);
    font-size: 11px;
    font-weight: 700;
    padding: 5px 8px;
    border-radius: 8px;
    background: #ECFEFF;
    color: #0E7C90;
    border: 1px solid #A5F3FC;
    white-space: nowrap;
    flex-shrink: 0;
  }
  .qb-row-body {
    min-width: 0;
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 2px;
  }
  .qb-row-title {
    display: flex;
    align-items: center;
    gap: 6px;
    min-width: 0;
  }
  .qb-row-name {
    font-size: 12.5px;
    font-weight: 700;
    color: #0F172A;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .qb-own-tag {
    padding: 1px 6px;
    border-radius: 999px;
    background: #DBEAFE;
    color: #1E40AF;
    font-size: 9.5px;
    font-weight: 700;
    white-space: nowrap;
    flex-shrink: 0;
  }
  .qb-row-sub {
    font-size: 11px;
    color: #64748B;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .qb-status-pill {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 8px;
    border-radius: 999px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
    flex-shrink: 0;
  }
  .qb-status-pill svg {
    width: 11px;
    height: 11px;
    stroke-width: 2.3;
  }
  .qb-status-waiting { background: #FEF3C7; color: #92400E; border: 1px solid #FDE68A; }
  .qb-status-in_progress { background: #DBEAFE; color: #1E40AF; border: 1px solid #BFDBFE; }
  .qb-status-completed { background: #DCFCE7; color: #166534; border: 1px solid #BBF7D0; }
  .qb-status-cancelled { background: #F1F5F9; color: #475569; border: 1px solid #CBD5E1; }

  .qb-empty {
    padding: 20px 14px;
    border-radius: 12px;
    border: 1px dashed #CBD5E1;
    background: #F8FAFC;
    color: #64748B;
    font-size: 12px;
    line-height: 1.5;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-height: 112px;
  }
  .qb-empty strong {
    color: #334155;
    font-size: 12.5px;
  }
  .qb-empty-cta {
    margin-top: 4px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 12px;
    border-radius: 8px;
    background: #012D68;
    color: #FFFFFF;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    transition: background-color 150ms ease;
  }
  .qb-empty-cta:hover { background: #083E88; }
  .qb-foot {
    padding: 7px 14px;
    border-top: 1px solid #F1F5F9;
    background: #FAFCFF;
    font-size: 10.5px;
    color: #64748B;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    flex-wrap: wrap;
  }
  .grid-queue-hint {
    display: none;
    margin: 0 16px 8px;
    padding: 7px 12px;
    border-radius: 9px;
    background: #EFF6FF;
    border: 1px solid #BFDBFE;
    color: #1E3A8A;
    font-size: 11px;
    line-height: 1.4;
    align-items: center;
    gap: 7px;
  }
  .grid-queue-hint.show { display: flex; }

  @media (max-width: 960px) {
    .qb-board {
      grid-template-columns: minmax(0, 1fr);
      margin: 12px 12px 10px;
      gap: 12px;
    }
    .grid-queue-hint { margin: 0 12px 8px; }
  }
  @media (max-width: 640px) {
    .qb-board { margin: 10px 10px 8px; gap: 10px; }
    .qb-stage { padding: 12px 13px; }
    .qb-stage-side { align-items: flex-start; width: 100%; }
    .qb-next-pill { text-align: left; }
    .qb-stage-ticket { font-size: 24px; }
    .qb-row { flex-wrap: wrap; gap: 8px; padding: 9px 10px; }
    .qb-status-pill { margin-left: auto; }
  }
  @media (prefers-reduced-motion: reduce) {
    .qb-col, .qb-live-dot.active { animation: none; }
    .qb-row, .qb-empty-cta { transition: none; }
  }

  .event-meta {
    font-size: 11px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
    overflow: hidden;
    opacity: 0.9;
  }

  /* Current Time Red/Navy Indicator */
  .now {
    position: absolute;
    left: 56px;
    right: 0;
    top: 220px;
    border-top: 2px solid var(--now-indicator);
    display: flex;
    align-items: center;
    pointer-events: none;
    z-index: 5;
  }
  .now::before {
    content: "";
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--now-indicator);
    margin-left: -5px;
  }
  .now em {
    font-style: normal;
    font-size: 10px;
    font-weight: 700;
    color: #fff;
    background: var(--now-indicator);
    padding: 0 4px;
    border-radius: 3px;
    margin-left: 6px;
  }

  /* Right Side Detail Panel */
  .panel {
    border-left: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    background: #fff;
    overflow-y: auto;
  }
  
  /* Mini Month Grid */
  .mini {
    padding: 14px 16px;
    border-bottom: 1px solid var(--border);
  }
  .mini-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 8px;
  }
  .mini-head strong { font-size: 12.5px; font-weight: 700; color: var(--text-primary); }
  .mini-head button { width: 22px; height: 22px; display: grid; place-items: center; border-radius: var(--radius-sm); color: var(--icon-default); }
  .mini-head button:hover { background: var(--bg-subtle); color: var(--text-primary); }
  .mini-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 2px;
    text-align: center;
    font-size: 11px;
  }
  .mini-grid .dow {
    font-size: 9.5px;
    font-weight: 700;
    color: var(--text-tertiary);
    padding: 3px 0;
  }
  .mini-grid .d {
    height: 24px;
    display: grid;
    place-items: center;
    border-radius: 4px;
    color: var(--text-secondary);
    position: relative;
    cursor: pointer;
  }
  .mini-grid .d:hover { background: var(--bg-subtle); color: var(--text-primary); }
  .mini-grid .d.out { color: #cbd5e1; }
  .mini-grid .d.sel { background: var(--brand-primary); color: #fff; font-weight: 700; }
  .mini-grid .d.has::after {
    content: "";
    position: absolute;
    bottom: 2px;
    width: 4px;
    height: 4px;
    border-radius: 50%;
    background: var(--brand-primary);
  }
  .mini-grid .d.sel.has::after { background: #fff; }

  /* Selected Slot Detail Section */
  .detail {
    padding: 16px;
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 12px;
  }
  .detail-head h3 {
    font-size: 14px;
    font-weight: 700;
    color: var(--text-primary);
  }
  .detail-meta-list {
    display: flex;
    flex-direction: column;
    gap: 6px;
    background: var(--bg-muted);
    border: 1px solid var(--border);
    border-radius: var(--radius-md);
    padding: 10px;
    font-size: 11.5px;
  }
  .meta-row { display: flex; align-items: center; gap: 8px; color: var(--text-secondary); }
  .meta-row svg { width: 14px; height: 14px; color: var(--icon-default); }

  .medical-info-card {
    background: #f8fafc;
    border: 1px solid var(--border);
    border-radius: var(--radius-md);
    padding: 10px;
    font-size: 11.5px;
  }
  .medical-info-card h4 {
    font-size: 11px;
    font-weight: 700;
    color: var(--brand-primary);
    text-transform: uppercase;
    letter-spacing: 0.3px;
    margin-bottom: 4px;
    display: flex;
    align-items: center;
    gap: 6px;
  }
  .medical-info-card p {
    color: var(--text-secondary);
    line-height: 16px;
  }

  .patient-privacy-notice {
    background: #f8fafc;
    border: 1px dashed #cbd5e1;
    border-radius: var(--radius-md);
    padding: 12px;
    font-size: 11.5px;
    color: var(--text-secondary);
    line-height: 17px;
  }

  .detail-actions {
    margin-top: auto;
    display: flex;
    flex-direction: column;
    gap: 6px;
  }
  .btn-danger {
    height: 36px;
    width: 100%;
    border-radius: var(--radius-md);
    background: #fee2e2;
    border: 1px solid #fca5a5;
    color: #991b1b;
    font-size: 12px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    cursor: pointer;
    transition: background 0.15s;
  }
  .btn-danger:hover { background: #fecaca; }

  /* ===== Weekly View Container ===== */
  .week-view-wrapper {
    display: none;
    padding: 16px;
    background: #f8fafc;
    min-height: 580px;
    overflow-y: auto;
  }
  .week-view-wrapper.active { display: block; }
  .week-grid-cols {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 12px;
  }
  .week-col-card {
    background: #ffffff;
    border: 1px solid var(--border);
    border-radius: var(--radius-md);
    padding: 12px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    box-shadow: var(--shadow-xs);
    cursor: pointer;
    transition: all 0.15s ease;
  }
  .week-col-card:hover {
    border-color: var(--brand-primary);
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
  }
  .week-col-card.selected-col {
    border-color: var(--brand-primary);
    background: #eff6ff;
  }
  .week-col-header {
    border-bottom: 1px solid var(--border-light);
    padding-bottom: 6px;
  }
  .week-col-header b { font-size: 13px; color: var(--text-primary); display: block; }
  .week-col-header small { font-size: 11px; color: var(--text-tertiary); }
  .week-col-body {
    display: flex;
    flex-direction: column;
    gap: 6px;
    font-size: 11.5px;
    flex: 1;
  }
  .week-slot-count {
    font-size: 11px;
    font-weight: 600;
    color: var(--text-secondary);
  }

  /* ===== Monthly Full View Container ===== */
  .month-view-wrapper {
    display: none;
    padding: 16px;
    background: #ffffff;
    min-height: 580px;
    overflow-y: auto;
  }
  .month-view-wrapper.active { display: block; }
  .month-full-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 8px;
  }
  .month-full-dow {
    text-align: center;
    font-size: 11px;
    font-weight: 700;
    color: var(--text-tertiary);
    padding: 6px 0;
    text-transform: uppercase;
  }
  .month-full-cell {
    border: 1px solid var(--border);
    border-radius: var(--radius-md);
    min-height: 90px;
    padding: 8px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    background: #ffffff;
    cursor: pointer;
    transition: all 0.15s ease;
  }
  .month-full-cell:hover {
    border-color: var(--brand-primary);
    background: #f8fafc;
  }
  .month-full-cell.selected-day {
    border-color: var(--brand-primary);
    box-shadow: 0 0 0 2px rgba(1, 45, 104, 0.2);
  }
  .month-full-cell.other-month {
    opacity: 0.45;
    background: var(--bg-muted);
  }

  /* ===== Interactive Booking Modal ===== */
  .modal-backdrop {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(4px);
    z-index: 100;
  }
  .modal-backdrop.open { display: block; }

  .modal {
    display: none;
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 95%;
    max-width: 520px;
    background: #ffffff;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-lg);
    border: 1px solid var(--border);
    padding: 24px;
    z-index: 101;
    max-height: 90vh;
    overflow-y: auto;
  }
  .modal.open { display: block; }

  .modal-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 16px;
    padding-bottom: 12px;
    border-bottom: 1px solid var(--border);
  }
  .modal-head h3 { font-size: 16px; font-weight: 700; color: var(--brand-primary); }
  .modal-close { width: 28px; height: 28px; border-radius: 6px; display: grid; place-items: center; color: var(--icon-default); }
  .modal-close:hover { background: var(--bg-subtle); color: var(--text-primary); }

  .form-group { margin-bottom: 14px; }
  .form-group label { display: block; font-size: 12px; font-weight: 600; color: var(--text-primary); margin-bottom: 5px; }
  .form-control {
    width: 100%;
    height: 38px;
    border: 1px solid var(--border);
    border-radius: var(--radius-md);
    padding: 0 12px;
    font-size: 12.5px;
    color: var(--text-primary);
    background: #fff;
    outline: none;
    transition: border-color .15s, box-shadow .15s;
  }
  .form-control:focus {
    border-color: var(--brand-primary);
    box-shadow: 0 0 0 3px rgba(1, 45, 104, 0.15);
  }
  textarea.form-control { height: 72px; padding: 8px 12px; resize: none; }

  .alert-box {
    display: none;
    padding: 10px 12px;
    border-radius: var(--radius-md);
    font-size: 11.5px;
    line-height: 16px;
    margin-bottom: 14px;
  }
  .alert-warning-box {
    background: #fffbeb;
    border: 1px solid #fcd34d;
    color: #92400e;
  }
  .alert-danger-box {
    background: #fef2f2;
    border: 1px solid #fca5a5;
    color: #991b1b;
  }

  /* Toast Notification */
  .toast {
    position: fixed;
    bottom: 24px;
    right: 24px;
    background: #0f172a;
    color: #fff;
    padding: 12px 18px;
    border-radius: var(--radius-md);
    font-size: 12.5px;
    font-weight: 600;
    box-shadow: var(--shadow-lg);
    z-index: 200;
    display: flex;
    align-items: center;
    gap: 8px;
    opacity: 0;
    transform: translateY(10px);
    transition: opacity .2s, transform .2s;
    pointer-events: none;
  }
  .toast.show { opacity: 1; transform: translateY(0); pointer-events: auto; }

  @media (max-width: 960px) {
    .sidebar { display: none !important; }
    .main {
      padding: max(14px, env(safe-area-inset-top, 0px)) 14px calc(104px + env(safe-area-inset-bottom, 0px));
      overflow-x: hidden;
      width: 100%;
    }
    .topbar { flex-direction: column; align-items: stretch; gap: 10px; }
    .crumbs { flex-wrap: wrap; font-size: 12px; }
    .top-actions .search { width: 100% !important; height: 44px !important; }
    .top-actions .search input { font-size: 16px !important; }
    .tabs {
      width: 100%;
      overflow-x: auto;
      flex-wrap: nowrap;
      -webkit-overflow-scrolling: touch;
      scrollbar-width: none;
      -webkit-mask-image: linear-gradient(90deg, #000 0%, #000 88%, transparent 100%);
      mask-image: linear-gradient(90deg, #000 0%, #000 88%, transparent 100%);
      padding-right: 28px;
      padding-bottom: 4px;
    }
    .tabs::-webkit-scrollbar { display: none; }
    .tab { min-height: 40px; flex-shrink: 0; white-space: nowrap; }
    .toolbar {
      display: grid;
      grid-template-columns: auto 1fr;
      gap: 10px;
      padding: 12px;
      align-items: center;
    }
    .toolbar .seg {
      grid-column: 1 / -1;
      display: grid;
      grid-template-columns: 44px 1fr 44px;
      width: 100%;
    }
    .toolbar .seg button { min-height: 42px; }
    .toolbar .view-switcher {
      grid-column: 1 / -1;
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      width: 100%;
    }
    .toolbar .view-btn { min-height: 40px; text-align: center; }
    .toolbar > div:last-child:has(#btnOpenBookingModal) {
      grid-column: 1 / -1;
      margin-left: 0 !important;
    }
    #btnOpenBookingModal {
      width: 100%;
      min-height: 44px;
      justify-content: center;
    }
    .daily-body { grid-template-columns: 1fr; height: auto; }
    .grid { height: 420px; }
    .panel { border-left: none; border-top: 1px solid var(--border); }
    .week-grid-cols { grid-template-columns: repeat(2, 1fr); }
    .month-full-grid { gap: 4px; }
    .month-full-cell { min-height: 60px; padding: 5px; }
    input, select, textarea { font-size: 16px; }
  }
  @media (min-width: 961px) {
    .floating-bottom-nav { display: none; }
  }
</style>
</head>
<body>

<div class="app">
  <!-- ===== Sidebar (Seragam lintas portal) ===== -->
  @include('layouts.portal-sidebar', [
      'portalRole' => (!empty($user['is_admin']) && ($role ?? 'admin') === 'admin') ? 'admin' : 'patient',
      'activeNav' => 'calendar',
      'dualCalendarNav' => true,
      'sidebarUser' => $user,
  ])

  <!-- ===== Main Content Area ===== -->
  <main class="main">
    <!-- Topbar -->
    <div class="topbar">
      <div class="crumbs">
        <svg><use href="#i-home"/></svg>
        <svg style="width:12px"><use href="#i-cr"/></svg>
        <span>Klinik Maristella</span>
        <svg style="width:12px"><use href="#i-cr"/></svg>
        <strong id="crumbModeTitle">{{ !empty($user['is_admin']) && ($role ?? 'admin') === 'admin' ? 'Kalender Dokter (Admin)' : 'Jadwal Konsultasi Dokter' }}</strong>
      </div>

      <div class="top-actions">
        <!-- Quick search -->
        <label class="search" style="display:flex; align-items:center; gap:8px; width:210px; height:34px; border:1px solid var(--border); border-radius:var(--radius-md); padding:0 10px; background:#fff;">
          <svg><use href="#i-search"/></svg>
          <input id="q" placeholder="Cari nama pasien/dokter..." style="border:0; outline:0; width:100%; font-size:12px;">
        </label>
      </div>
    </div>

    <!-- Heading -->
    <div style="margin-bottom:12px;">
      <h1 style="font-size:21px; font-weight:800; color:var(--brand-primary); letter-spacing:-0.01em;">Kalender & Reservasi Jadwal Praktik Dokter</h1>
      <p style="font-size:12px; color:var(--text-tertiary); margin-top:2px;">Sistem manajemen jadwal dan antrean harian dokter terintegrasi database.</p>
    </div>

    <!-- Doctor Filter Tabs (Connected to database) -->
    <div class="tabs" role="tablist" aria-label="Filter Dokter">
      <button class="tab active" data-doctor="all" onclick="filterDoctor('all')">
        <span class="dot"></span>Semua Dokter
      </button>
      @foreach($doctors as $index => $doc)
        @php
          $colors = ['#E11D48', '#4F46E5', '#012D68', '#059669', '#D97706'];
          $docColor = $colors[$index % count($colors)];
        @endphp
        <button class="tab" data-doctor="{{ $doc->id }}" onclick="filterDoctor('{{ $doc->id }}')">
          <span class="dot" style="background: {{ $docColor }};"></span>{{ $doc->nama_dokter }} ({{ $doc->poli?->nama_poli ?? $doc->spesialisasi }})
        </button>
      @endforeach
    </div>

    <!-- Main Calendar Card -->
    <section class="card">
      <!-- Toolbar -->
      <div class="toolbar">
        <div class="date-badge">
          <small id="badgeMonth">{{ \Carbon\Carbon::parse($initialDate ?? now())->locale('id')->isoFormat('MMM') }}</small>
          <b id="badgeDay">{{ \Carbon\Carbon::parse($initialDate ?? now())->format('d') }}</b>
        </div>
        <div class="date-title">
          <h2 id="dateTitle">{{ \Carbon\Carbon::parse($initialDate ?? now())->locale('id')->isoFormat('D MMMM Y') }}</h2>
          <span id="dateDow">{{ \Carbon\Carbon::parse($initialDate ?? now())->locale('id')->isoFormat('dddd') }}</span>
        </div>

        <!-- Date navigation (Previous, Today, Next) -->
        <div class="seg">
          <button id="prevDay" aria-label="Hari sebelumnya" onclick="shiftDay(-1)"><svg><use href="#i-l"/></svg></button>
          <button class="today" id="todayBtn" onclick="goToToday()">Hari Ini</button>
          <button id="nextDay" aria-label="Hari berikutnya" onclick="shiftDay(1)"><svg><use href="#i-r"/></svg></button>
        </div>

        <!-- View Mode Switcher (Harian, Mingguan, Bulanan) -->
        <div class="view-switcher" role="group" aria-label="Mode Tampilan Kalender">
          <button type="button" class="view-btn active" id="btnViewDay" onclick="switchViewMode('day')">Harian</button>
          <button type="button" class="view-btn" id="btnViewWeek" onclick="switchViewMode('week')">Mingguan</button>
          <button type="button" class="view-btn" id="btnViewMonth" onclick="switchViewMode('month')">Bulanan</button>
        </div>

        <!-- Action Button (Khusus Administrator / Apoteker) -->
        @if(!empty($user['is_admin']) && ($role ?? 'admin') === 'admin')
        <div style="margin-left:auto; display:flex; gap:8px; align-items:center;">
          <button id="btnOpenBookingModal" class="btn primary" onclick="openBookingModal()">
            <svg><use href="#i-plus"/></svg>
            <span id="btnActionText">Tambah Jadwal Pasien</span>
          </button>
        </div>
        @endif
      </div>

      <div id="calendarLeaveBanner" class="calendar-leave-banner" role="alert"></div>

      <div id="queueAndBookingBoard" class="qb-board" aria-label="Papan Antrean Saat Ini dan Daftar Booking">
        <section id="liveQueueColumn" class="qb-col qb-col-queue" aria-live="polite"></section>
        <section id="bookedScheduleColumn" class="qb-col qb-col-booked" aria-live="polite"></section>
      </div>

      <div id="gridQueueHint" class="grid-queue-hint" role="note"></div>

      <!-- VIEW 1: Daily Time Grid & Detail Panel -->
      <div id="dayViewContainer" class="daily-body">
        <!-- Time Grid (8 AM - 5 PM) -->
        <div class="grid" id="grid">
          <div class="grid-inner" id="gridInner">
            <div id="hoursContainer"></div>
            <div class="events" id="eventsContainer"></div>
            <div class="now" id="nowIndicator">
              <em id="nowTimeLbl">Sekarang</em>
            </div>
          </div>
        </div>

        <!-- Right Side Panel: Mini Calendar & Details -->
        <aside class="panel">
          <!-- Mini Month Picker -->
          <div class="mini">
            <div class="mini-head">
              <button aria-label="Bulan sebelumnya" onclick="shiftMonth(-1)"><svg><use href="#i-cl"/></svg></button>
              <strong id="miniMonthTitle">November 2026</strong>
              <button aria-label="Bulan berikutnya" onclick="shiftMonth(1)"><svg><use href="#i-cr"/></svg></button>
            </div>
            <div class="mini-grid" id="miniGrid"></div>
          </div>

          <!-- Selected Slot / Booking Details -->
          <div class="detail" id="detailPanel">
            <div class="detail-head">
              <h3 id="dTitle">Detail Konsultasi</h3>
            </div>
            
            <div class="detail-meta-list">
              <div class="meta-row">
                <svg><use href="#i-cal"/></svg>
                <span id="dDate">Tuesday, Nov 17, 2026</span>
              </div>
              <div class="meta-row">
                <svg><use href="#i-clock"/></svg>
                <span id="dTime">09:00 - 10:00</span>
              </div>
              <div class="meta-row">
                <svg><use href="#i-user"/></svg>
                <span id="dDoctor">Semua Dokter Praktik</span>
              </div>
            </div>

            <!-- Dynamic Medical Information (Admin View) or Privacy Notice (Patient View) -->
            <div id="dMedicalInfoSection"></div>

            <!-- Actions in Detail Panel -->
            <div class="detail-actions" id="dActionsSection"></div>
          </div>
        </aside>
      </div>

      <!-- VIEW 2: Weekly View Container (7 columns) -->
      <div id="weekViewContainer" class="week-view-wrapper">
        <div style="margin-bottom:12px; display:flex; justify-content:space-between; align-items:center;">
          <h3 style="font-size:14px; font-weight:700; color:var(--brand-primary);" id="weekRangeTitle">Ringkasan Jadwal Mingguan</h3>
          <span style="font-size:11.5px; color:var(--text-tertiary);">Klik salah satu hari untuk beralih ke jadwal harian terperinci</span>
        </div>
        <div class="week-grid-cols" id="weekGridCols"></div>
      </div>

      <!-- VIEW 3: Monthly Full View Container -->
      <div id="monthViewContainer" class="month-view-wrapper">
        <div style="margin-bottom:12px; display:flex; justify-content:space-between; align-items:center;">
          <h3 style="font-size:14px; font-weight:700; color:var(--brand-primary);" id="monthRangeTitle">Ringkasan Kalender Bulanan</h3>
          <span style="font-size:11.5px; color:var(--text-tertiary);">Pilih tanggal untuk melihat ketersediaan slot jam dokter</span>
        </div>
        <div class="month-full-grid" id="monthFullGrid"></div>
      </div>
    </section>
  </main>
</div>

<!-- ===== Interactive Booking Modal ===== -->
<div id="bookingModalBackdrop" class="modal-backdrop" onclick="closeBookingModal()"></div>
<div id="bookingModal" class="modal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
  <div class="modal-head">
    <h3 id="modalTitle">{{ !empty($user['is_admin']) && ($role ?? 'admin') === 'admin' ? 'Tambah Jadwal Pasien' : 'Jadwal Konsultasi Dokter' }}</h3>
    <button class="modal-close" onclick="closeBookingModal()" aria-label="Tutup Modal">
      <svg><use href="#i-close"/></svg>
    </button>
  </div>

  <div id="modalAlertBox" class="alert-box alert-warning-box"></div>

  <form id="bookingForm" onsubmit="handleBookingSubmit(event)">
    <div class="form-group">
      <label for="bmDoctor">Pilih Dokter Spesialis:</label>
      <select id="bmDoctor" class="form-control" required onchange="checkSlotAvailability()">
        @foreach($doctors as $doc)
          <option value="{{ $doc->id }}" data-price="{{ $doc->price_num }}" data-capacity="{{ $doc->schedules->first()?->kuota ?? 20 }}">
            {{ $doc->nama_dokter }} — {{ $doc->spesialisasi }} ({{ $doc->availability }})
          </option>
        @endforeach
      </select>
    </div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
      <div class="form-group">
        <label for="bmDate">Tanggal Konsultasi:</label>
        <input type="date" id="bmDate" class="form-control" value="{{ $initialDate ?? now()->toDateString() }}" required onchange="checkSlotAvailability()">
      </div>

      <div class="form-group">
        <label for="bmHour">Estimasi Jam Kedatangan:</label>
        <select id="bmHour" class="form-control" required onchange="checkSlotAvailability()">
          <option value="8">08:00 - 09:00</option>
          <option value="9" selected>09:00 - 10:00</option>
          <option value="10">10:00 - 11:00</option>
          <option value="11">11:00 - 12:00</option>
          <option value="12">12:00 - 13:00</option>
          <option value="13">13:00 - 14:00</option>
          <option value="14">14:00 - 15:00</option>
          <option value="15">15:00 - 16:00</option>
          <option value="16">16:00 - 17:00</option>
          <option value="17">17:00 - 18:00</option>
          <option value="18">18:00 - 19:00</option>
          <option value="19">19:00 - 20:00</option>
          <option value="20">20:00 - 21:00</option>
        </select>
      </div>
    </div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
      <div class="form-group">
        <label for="bmPatientName">Nama Lengkap Pasien:</label>
        <input type="text" id="bmPatientName" class="form-control" placeholder="Nama pasien..." required value="{{ $user['name'] ?? 'Rina Anggraini' }}">
      </div>

      <div class="form-group">
        <label for="bmPhone">No. WhatsApp / HP:</label>
        <input type="tel" id="bmPhone" class="form-control" placeholder="08123456789" required value="{{ $user['phone'] ?? '0812-5550-1920' }}">
      </div>
    </div>

    <div class="form-group">
      <label for="bmKeluhan">Keluhan Utama (Gejala yang Dirasakan):</label>
      <textarea id="bmKeluhan" class="form-control" placeholder="Contoh: Nyeri dada kiri, migrain berdenyut..." required></textarea>
    </div>

    <div class="form-group">
      <label for="bmRiwayat">Riwayat Penyakit Sebelumnya / Alergi Obat (Opsional):</label>
      <textarea id="bmRiwayat" class="form-control" placeholder="Contoh: Riwayat hipertensi, alergi antibiotik penisilin..."></textarea>
    </div>

    <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
      <button type="button" class="btn" onclick="closeBookingModal()">Batal</button>
      <button type="submit" id="bmSubmitBtn" class="btn primary">
        <span>{{ !empty($user['is_admin']) && ($role ?? 'admin') === 'admin' ? 'Konfirmasi Tambah Jadwal' : 'Konfirmasi Jadwal' }}</span>
      </button>
    </div>
  </form>
</div>

<!-- Global Toast Notification -->
<div id="appToast" class="toast"></div>

<!-- Unified Labeled Mobile Bottom Navigation -->
@include('layouts.portal-mobile-nav', [
    'portalRole' => (!empty($user['is_admin']) && ($role ?? 'admin') === 'admin') ? 'admin' : 'patient',
    'activeNav' => 'calendar',
])

<!-- SVG Sprite Icons -->
<svg style="display:none;" aria-hidden="true">
  <symbol id="i-home" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></symbol>
  <symbol id="i-doctor" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></symbol>
  <symbol id="i-cal" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></symbol>
  <symbol id="i-doc" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></symbol>
  <symbol id="i-bill" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></symbol>
  <symbol id="i-user" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></symbol>
  <symbol id="i-set" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></symbol>
  <symbol id="i-logout" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></symbol>
  <symbol id="i-plus" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></symbol>
  <symbol id="i-l" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></symbol>
  <symbol id="i-r" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></symbol>
  <symbol id="i-cl" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></symbol>
  <symbol id="i-cr" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></symbol>
  <symbol id="i-clock" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></symbol>
  <symbol id="i-trash" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></symbol>
  <symbol id="i-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></symbol>
  <symbol id="i-search" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></symbol>
</svg>

<!-- ========================================== -->
<!-- Live Database Calendar Logic Script        -->
<!-- ========================================== -->
<script>
/* Master Doctors from Database */
const RAW_DOCTORS = @json($doctors);
const DOCTORS = {};
RAW_DOCTORS.forEach(d => {
  DOCTORS[d.id] = d;
});

/* Live Database Bookings, Daily Queues & Doctor Leaves Data */
let BOOKINGS = @json($initialBookings);
let DAILY_QUEUES = @json($initialDailyQueues ?? (object) []);
let DOCTOR_LEAVES = @json($initialDoctorLeaves ?? (object) []);

function normalizeDateKey(val) {
  if (!val) return '';
  const s = String(val);
  if (/^\d{4}-\d{2}-\d{2}$/.test(s)) return s;
  const d = new Date(s);
  if (!Number.isNaN(d.getTime())) {
    const yyyy = d.getFullYear();
    const mm = String(d.getMonth() + 1).padStart(2, '0');
    const dd = String(d.getDate()).padStart(2, '0');
    return `${yyyy}-${mm}-${dd}`;
  }
  return s.slice(0, 10);
}

/* State Management */
const IS_ADMIN = {{ !empty($user['is_admin']) ? 'true' : 'false' }};
let currentRole = IS_ADMIN ? "{{ $role ?? 'admin' }}" : "patient";
let activeDoctorFilter = 'all';
let selectedDateStr = "{{ $initialDate ?? now()->toDateString() }}";
let activeBookingId = null;
let currentViewMode = 'day'; // 'day', 'week', 'month'

let miniCalYear = parseInt(selectedDateStr.split('-')[0]);
let miniCalMonth = parseInt(selectedDateStr.split('-')[1]) - 1;

const DOW_NAMES = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
const MONTH_NAMES = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

/* CSRF Header Helper */
function getCsrfToken() {
  return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || "{{ csrf_token() }}";
}

/* Render Leave Banner & Doctor Tab Badges */
function getLeaveForDoctor(docId) {
  if (!docId || docId === 'all') return null;
  return DOCTOR_LEAVES[String(docId)] || DOCTOR_LEAVES[Number(docId)] || null;
}

function renderLeaveBannerAndTabs() {
  document.querySelectorAll('.tab[data-doctor]').forEach(tab => {
    const docId = tab.dataset.doctor;
    const isLeave = docId !== 'all' && Boolean(getLeaveForDoctor(docId));
    let pill = tab.querySelector('.tab-leave-pill');
    if (isLeave && !pill) {
      pill = document.createElement('span');
      pill.className = 'tab-leave-pill';
      pill.textContent = 'Izin';
      tab.appendChild(pill);
    } else if (!isLeave && pill) {
      pill.remove();
    }
  });

  const banner = document.getElementById('calendarLeaveBanner');
  if (!banner) return;

  const leaveEntries = Object.values(DOCTOR_LEAVES || {}).filter(item => {
    if (!item) return false;
    return activeDoctorFilter === 'all' || String(item.doctor_id) === String(activeDoctorFilter);
  });

  if (!leaveEntries.length) {
    banner.classList.remove('show');
    banner.innerHTML = '';
    return;
  }

  const lines = leaveEntries.map(item => {
    const docName = DOCTORS[item.doctor_id]?.nama_dokter || `Dokter #${item.doctor_id}`;
    const reason = item.reason ? ` — ${escapeHtml(item.reason)}` : '';
    return `<div><strong>${escapeHtml(docName)}</strong> sedang izin praktik${reason}. Pemesanan pasien pada tanggal ini diblokir.</div>`;
  }).join('');

  banner.innerHTML = `
    <span style="display:inline-flex;width:22px;height:22px;border-radius:999px;background:#FEF3C7;border:1px solid #FCD34D;color:#B45309;align-items:center;justify-content:center;font-weight:800;flex-shrink:0;">!</span>
    <div style="display:flex;flex-direction:column;gap:2px;min-width:0;">
      <strong style="font-size:12px;">Informasi Izin Praktik Dokter (${escapeHtml(formatDateDisplay(selectedDateStr))})</strong>
      ${lines}
    </div>
  `;
  banner.classList.add('show');
}

/* Helper: detect same-day walk-in queue entries vs scheduled hourly bookings */
function isWalkInQueue(item) {
  return String(item?.booking_time || '').trim().toLowerCase() === 'antrean klinik';
}

function getStatusPillHtml(qs) {
  const map = {
    waiting: {
      label: 'Menunggu',
      icon: '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>',
    },
    in_progress: {
      label: 'Diperiksa',
      icon: '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="2.6" fill="currentColor" stroke="none"/></svg>',
    },
    completed: {
      label: 'Selesai',
      icon: '<svg viewBox="0 0 24 24" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>',
    },
    cancelled: {
      label: 'Batal',
      icon: '<svg viewBox="0 0 24 24" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
    },
  };
  const cfg = map[qs] || map.waiting;
  return `<span class="qb-status-pill qb-status-${escapeHtml(qs)}">${cfg.icon}<span>${cfg.label}</span></span>`;
}

function resolveQueueStatus(item) {
  const raw = String(item?.status || 'confirmed').toLowerCase();
  const qs = String(item?.queue_status || item?.queue?.status || '').toLowerCase();
  if (raw === 'cancelled' || raw === 'batal' || qs === 'cancelled') return 'cancelled';
  if (qs === 'in_progress') return 'in_progress';
  if (qs === 'completed' || raw === 'completed') return 'completed';
  return 'waiting';
}

/* Render Separated Dual Columns: Live Queue (Antrean Saat Ini) & Scheduled Bookings (Sudah Booking) */
function renderDailyQueueSummary() {
  const queueCol = document.getElementById('liveQueueColumn');
  const bookedCol = document.getElementById('bookedScheduleColumn');
  const hintEl = document.getElementById('gridQueueHint');
  if (!queueCol || !bookedCol) return;

  const docEntries = activeDoctorFilter !== 'all'
    ? [DAILY_QUEUES[String(activeDoctorFilter)] || DAILY_QUEUES[Number(activeDoctorFilter)]].filter(Boolean)
    : Object.values(DAILY_QUEUES || {});

  let allItems = [];
  const nextParts = [];
  const stageTickers = [];
  let qWaiting = 0, qInProgress = 0, qCompleted = 0;

  docEntries.forEach(dq => {
    const shortDoc = (dq.doctor_name || '').replace(/^Dr\.\s*/i, '').split(' ')[0] || `#${dq.doctor_id}`;
    if (dq.next_queue_number) {
      nextParts.push(activeDoctorFilter === 'all' ? `${shortDoc}: ${dq.next_queue_number}` : dq.next_queue_number);
    }

    const docItems = Array.isArray(dq.bookings_list) ? dq.bookings_list : [];
    allItems = allItems.concat(docItems);

    const docWalkIns = docItems.filter(isWalkInQueue);
    const activeWalkIns = docWalkIns.filter(x => resolveQueueStatus(x) !== 'cancelled');
    const servingWalkIn = activeWalkIns.find(x => resolveQueueStatus(x) === 'in_progress');
    const completedWalkIns = activeWalkIns.filter(x => resolveQueueStatus(x) === 'completed');
    const lastWalkInCompleted = completedWalkIns.length ? completedWalkIns[completedWalkIns.length - 1] : null;
    const latestWalkIn = activeWalkIns.length ? activeWalkIns[activeWalkIns.length - 1] : null;

    if (servingWalkIn) {
      stageTickers.push({ doc: shortDoc, label: 'Diperiksa', num: servingWalkIn.queue_number, live: true });
    } else if (lastWalkInCompleted) {
      stageTickers.push({ doc: shortDoc, label: 'Selesai s/d', num: lastWalkInCompleted.queue_number, live: false });
    } else if (latestWalkIn) {
      stageTickers.push({ doc: shortDoc, label: 's/d', num: latestWalkIn.queue_number, live: false });
    }
  });

  const walkInItems = allItems.filter(isWalkInQueue).sort((a, b) => Number(a.id) - Number(b.id));
  const bookedItems = allItems.filter(x => !isWalkInQueue(x)).sort((a, b) => {
    const ta = String(a.jam_mulai || a.booking_time || '09:00');
    const tb = String(b.jam_mulai || b.booking_time || '09:00');
    return ta.localeCompare(tb) || (Number(a.id) - Number(b.id));
  });

  walkInItems.forEach(item => {
    const qs = resolveQueueStatus(item);
    if (qs === 'waiting') qWaiting++;
    else if (qs === 'in_progress') qInProgress++;
    else if (qs === 'completed') qCompleted++;
  });

  const activeWalkInTotal = qWaiting + qInProgress + qCompleted;
  const activeBookedTotal = bookedItems.filter(x => resolveQueueStatus(x) !== 'cancelled').length;

  let bWaiting = 0, bInProgress = 0, bCompleted = 0;
  bookedItems.forEach(item => {
    const qs = resolveQueueStatus(item);
    if (qs === 'waiting') bWaiting++;
    else if (qs === 'in_progress') bInProgress++;
    else if (qs === 'completed') bCompleted++;
  });

  // Hero ticket stage in Column 1 (Antrean Saat Ini)
  const isLiveNow = qInProgress > 0;
  let stageHeadline = '—';
  let stageSub = 'Belum ada antrean klinik hari ini';
  let stageMulti = false;
  if (activeDoctorFilter !== 'all' && stageTickers.length === 1) {
    const t = stageTickers[0];
    stageHeadline = t.live ? t.num : `${t.label} ${t.num}`;
    stageSub = t.live ? 'Sedang diperiksa dokter' : (qWaiting > 0 ? `${qWaiting} pasien masih menunggu` : 'Seluruh antrean telah dilayani');
  } else if (stageTickers.length > 0) {
    stageMulti = true;
    stageHeadline = stageTickers.map(t =>
      `<span class="qb-doc-ticker"><small>${escapeHtml(t.doc)}</small><span>${escapeHtml(t.num)}</span></span>`
    ).join('');
    stageSub = isLiveNow
      ? `${qInProgress} sedang diperiksa · ${qWaiting} menunggu`
      : (qWaiting > 0 ? `${qWaiting} pasien menunggu dipanggil` : 'Semua antrean hari ini selesai');
  }

  const nextLabel = nextParts.length ? nextParts.join(' · ') : '-';
  const leaveActive = activeDoctorFilter !== 'all'
    ? Boolean(getLeaveForDoctor(activeDoctorFilter))
    : Object.keys(DOCTOR_LEAVES || {}).length > 0;

  const renderRow = (item, isBookedCol) => {
    const qs = resolveQueueStatus(item);
    const isCancelled = qs === 'cancelled';
    const isSel = Number(item.id) === Number(activeBookingId);
    const isServing = qs === 'in_progress';
    const ownBadge = item.is_own ? '<span class="qb-own-tag">Anda</span>' : '';
    const subParts = [];
    if (isBookedCol && item.queue_number && item.queue_number !== '-') {
      subParts.push(`Antrean ${item.queue_number}`);
    }
    if (activeDoctorFilter === 'all' && item.doctor_name) {
      subParts.push(item.doctor_name);
    }
    if (!isBookedCol) {
      subParts.push('Antrean Klinik (H-0)');
    }
    const leadBadge = isBookedCol
      ? `<span class="qb-row-time">${escapeHtml(String(item.booking_time || '-').slice(0, 5))} WIB</span>`
      : `<span class="qb-row-code">${escapeHtml(item.queue_number || '-')}</span>`;

    return `
      <button type="button" class="qb-row ${isSel ? 'active' : ''} ${isCancelled ? 'cancelled' : ''} ${isServing ? 'is-serving' : ''}" data-qb-booking-id="${item.id}" onclick="selectBooking(${item.id})">
        ${leadBadge}
        <span class="qb-row-body">
          <span class="qb-row-title">
            <span class="qb-row-name">${escapeHtml(item.display_name || 'Pasien')}</span>
            ${ownBadge}
          </span>
          <span class="qb-row-sub">${escapeHtml(subParts.join(' · ') || 'Jadwal Terdaftar')}</span>
        </span>
        ${getStatusPillHtml(qs)}
      </button>
    `;
  };

  const queueListHtml = walkInItems.length
    ? walkInItems.map(item => renderRow(item, false)).join('')
    : `<div class="qb-empty">
         <strong>Belum ada antrean klinik</strong>
         <span>Pendaftaran hari ini (H-0) akan muncul terurut di sini tanpa bertabrakan dengan jam booking.</span>
       </div>`;

  const bookedListHtml = bookedItems.length
    ? bookedItems.map(item => renderRow(item, true)).join('')
    : `<div class="qb-empty">
         <strong>Belum ada jadwal booking per jam</strong>
         <span>Reservasi terjadwal (H-3+) untuk <b>${escapeHtml(formatDateDisplay(selectedDateStr))}</b> tampil di kolom ini dan pada grid jam di bawah.</span>
         ${currentRole !== 'admin' ? `<a class="qb-empty-cta" href="{{ route('patient.dashboard') }}">Buat Booking Baru</a>` : ''}
       </div>`;

  const privacyText = currentRole === 'admin'
    ? 'Mode Admin: nama & keluhan lengkap'
    : 'Keluhan & kontak pasien lain dirahasiakan';

  queueCol.innerHTML = `
    <div class="qb-col-head">
      <div class="qb-col-head-title">
        <span class="qb-head-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </span>
        <div>
          <h3>Antrean Saat Ini</h3>
          <p>Pendaftaran hari ini (Antrean Klinik)</p>
        </div>
      </div>
      <span class="qb-count-badge">${activeWalkInTotal} Aktif</span>
    </div>
    <div class="qb-stage">
      <div class="qb-stage-main">
        <div class="qb-stage-kicker">
          <span class="qb-live-dot ${isLiveNow ? 'active' : 'idle'}" aria-hidden="true"></span>
          <span>${isLiveNow ? 'Sekarang Dilayani' : (leaveActive ? 'Dokter Izin Praktik' : 'Progres Antrean')}</span>
        </div>
        <div class="qb-stage-ticket ${stageMulti ? 'multi' : ''}">${stageMulti ? stageHeadline : escapeHtml(stageHeadline)}</div>
        <div class="qb-stage-sub">${escapeHtml(stageSub)}</div>
      </div>
      <div class="qb-stage-side">
        <div class="qb-next-pill">
          <small>Nomor Berikutnya</small>
          <strong>${escapeHtml(nextLabel)}</strong>
        </div>
      </div>
    </div>
    <div class="qb-stage-stats" role="status" aria-atomic="true">
      <span class="qb-stat-item"><span class="qb-stat-dot" style="background:#3B82F6;" aria-hidden="true"></span>${qInProgress} Diperiksa</span>
      <span class="qb-stat-item"><span class="qb-stat-dot" style="background:#F59E0B;" aria-hidden="true"></span>${qWaiting} Menunggu</span>
      <span class="qb-stat-item"><span class="qb-stat-dot" style="background:#10B981;" aria-hidden="true"></span>${qCompleted} Selesai</span>
    </div>
    <div class="qb-list">${queueListHtml}</div>
    <div class="qb-foot">
      <span>${escapeHtml(privacyText)}</span>
      <span>Terpisah dari grid jam</span>
    </div>
  `;

  bookedCol.innerHTML = `
    <div class="qb-col-head">
      <div class="qb-col-head-title">
        <span class="qb-head-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        </span>
        <div>
          <h3>Sudah Booking</h3>
          <p>Reservasi jadwal per jam (H-3+)</p>
        </div>
      </div>
      <span class="qb-count-badge">${activeBookedTotal} Jadwal</span>
    </div>
    <div class="qb-booked-meta">
      <span>Ringkasan: <strong>${bCompleted} selesai · ${bInProgress} diperiksa · ${bWaiting} menunggu</strong></span>
      <span>${escapeHtml(formatDateDisplay(selectedDateStr))}</span>
    </div>
    <div class="qb-list">${bookedListHtml}</div>
    <div class="qb-foot">
      <span>Klik jadwal untuk lihat detail</span>
      <span>Tersinkron ke grid jam di bawah</span>
    </div>
  `;

  if (hintEl) {
    if (walkInItems.length > 0) {
      hintEl.innerHTML = `
        <svg style="width:14px;height:14px;flex-shrink:0;" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8h.01M11 12h1v4h1"/></svg>
        <span><b>${walkInItems.length} antrean hari ini</b> ditampilkan khusus di kolom <b>Antrean Saat Ini</b> (tidak direntangkan 08:00–21:00 agar grid jam di bawah tetap bersih untuk jadwal booking per jam).</span>
      `;
      hintEl.classList.add('show');
    } else {
      hintEl.classList.remove('show');
      hintEl.innerHTML = '';
    }
  }
}

/* Fetch dynamic data from database */
async function fetchCalendarData(date = selectedDateStr, doctorId = activeDoctorFilter) {
  try {
    const res = await fetch(`{{ route('calendar.data') }}?date=${date}&doctor_id=all`);
    if (res.ok) {
      const data = await res.json();
      BOOKINGS = data.bookings || [];
      DAILY_QUEUES = data.daily_queues || {};
      DOCTOR_LEAVES = data.doctor_leaves || {};
      renderLeaveBannerAndTabs();
      renderDailyQueueSummary();
      renderEvents();
      renderMiniCalendar();
      if (currentViewMode === 'week') renderWeeklyGrid();
      if (currentViewMode === 'month') renderMonthlyGrid();
    }
  } catch (err) {
    console.error("Error refreshing calendar data:", err);
  }
}

/* Render Hour Grid (8 AM to 8 PM) */
function initHourGrid() {
  const container = document.getElementById("hoursContainer");
  container.innerHTML = "";
  for (let h = 8; h <= 20; h++) {
    const lbl = (h % 12 || 12) + " " + (h < 12 ? "AM" : "PM");
    container.insertAdjacentHTML("beforeend", `
      <div class="hour" data-hour="${h}">
        <span class="lbl">${lbl}</span>
        <div class="line" onclick="handleEmptySlotClick(${h})" title="Klik untuk reservasi di jam ${lbl}"></div>
      </div>
    `);
  }
}

/* Format Hour Decimal to Text */
function formatHourDecimal(dec) {
  const h = Math.floor(dec);
  const m = Math.round((dec - h) * 60);
  const period = h < 12 ? "AM" : "PM";
  const displayH = (h % 12 || 12);
  const displayM = m < 10 ? "0" + m : m;
  return `${displayH}:${displayM} ${period}`;
}

/* Format date to display */
function formatDateDisplay(dateStr) {
  const clean = normalizeDateKey(dateStr);
  const [y, m, d] = clean.split('-').map(Number);
  const dt = new Date(y, m - 1, d);
  return `${DOW_NAMES[dt.getDay()]}, ${d} ${MONTH_NAMES[dt.getMonth()]} ${y}`;
}

/* Render Events to Daily Grid with Side-by-Side Daily Queue Layout */
function renderEvents() {
  const container = document.getElementById("eventsContainer");
  container.innerHTML = "";

  const filterDocId = activeDoctorFilter !== 'all' ? parseInt(activeDoctorFilter) : null;
  const filtered = BOOKINGS.filter(b => {
    const matchDoc = !filterDocId || parseInt(b.doctor_id) === filterDocId;
    const matchDate = (normalizeDateKey(b.booking_date || b.date) === selectedDateStr);
    // Walk-in same-day queue entries live exclusively in #liveQueueColumn so they never stretch 08:00-21:00 over hourly slots
    return matchDoc && matchDate && !isWalkInQueue(b);
  });

  const HOUR_HEIGHT = 68; // var(--hour-h)
  const START_HOUR = 8; // 8:00 AM

  const items = filtered.map(b => {
    let startH = 9;
    let durH = 1;

    if (b.jam_mulai && b.jam_selesai) {
      const p1 = b.jam_mulai.split(':');
      const p2 = b.jam_selesai.split(':');
      startH = parseInt(p1[0]) + (parseInt(p1[1]) / 60);
      const endH = parseInt(p2[0]) + (parseInt(p2[1]) / 60);
      durH = Math.max(0.5, endH - startH);
    } else if (b.startHour !== undefined) {
      startH = b.startHour;
      durH = b.durationHours || 1;
    }

    return { booking: b, startH, endH: startH + durH, durH, col: 0, totalCols: 1 };
  }).sort((a, b) => a.startH - b.startH || (a.booking.id - b.booking.id));

  // Assign side-by-side columns within overlapping clusters so queued patients never cover each other
  let cluster = [];
  let clusterEnd = -1;
  const finalizeCluster = (grp) => {
    if (!grp.length) return;
    const colsEnd = [];
    grp.forEach(item => {
      let placed = false;
      for (let c = 0; c < colsEnd.length; c++) {
        if (colsEnd[c] <= item.startH) {
          item.col = c;
          colsEnd[c] = item.endH;
          placed = true;
          break;
        }
      }
      if (!placed) {
        item.col = colsEnd.length;
        colsEnd.push(item.endH);
      }
    });
    const maxCols = Math.max(1, colsEnd.length);
    grp.forEach(item => { item.totalCols = maxCols; });
  };

  items.forEach(item => {
    if (cluster.length && item.startH >= clusterEnd) {
      finalizeCluster(cluster);
      cluster = [];
      clusterEnd = -1;
    }
    cluster.push(item);
    clusterEnd = Math.max(clusterEnd, item.endH);
  });
  finalizeCluster(cluster);

  items.forEach(({ booking: b, startH, durH, col, totalCols }) => {
    const topPx = (startH - START_HOUR) * HOUR_HEIGHT;
    const heightPx = Math.max(38, durH * HOUR_HEIGHT - 4);
    const isSelected = (b.id === activeBookingId);

    const docName = b.doctor?.nama_dokter || b.doctorName || 'Dokter';
    const patName = b.patient?.full_name || b.patientName || 'Pasien';
    const queueNo = b.queue?.queue_number || '';

    const status = (b.status || 'confirmed').toLowerCase();
    const qStatus = resolveQueueStatus(b);
    let statusClass = 'status-booked';
    let badgeClass = 'badge-status-full';
    let badgeText = queueNo ? `${queueNo} · Menunggu` : 'Menunggu';

    if (qStatus === 'cancelled') {
      statusClass = 'status-cancelled';
      badgeClass = 'badge-status-cancelled';
      badgeText = 'Dibatalkan';
    } else if (qStatus === 'in_progress') {
      statusClass = 'status-completed';
      badgeClass = 'badge-status-completed';
      badgeText = queueNo ? `${queueNo} · Diperiksa` : 'Diperiksa';
    } else if (qStatus === 'completed') {
      statusClass = 'status-completed';
      badgeClass = 'badge-status-completed';
      badgeText = queueNo ? `${queueNo} · Selesai` : 'Selesai';
    } else if (status === 'pending') {
      statusClass = 'status-pending';
      badgeClass = 'badge-status-pending';
      badgeText = queueNo ? `${queueNo} · Menunggu` : 'Menunggu';
    }

    const displayName = b.display_name || patName;
    const titleText = currentRole === 'admin'
      ? patName
      : (status === 'cancelled' || status === 'batal'
          ? 'Antrean Dibatalkan'
          : (queueNo ? `${queueNo} · ${displayName}${b.is_own ? ' (Anda)' : ''}` : displayName));
    const timeText = `${formatHourDecimal(startH)} - ${formatHourDecimal(startH + durH)}`;

    const widthPct = 100 / totalCols;
    const leftPct = col * widthPct;

    const btn = document.createElement("button");
    btn.className = `event ${statusClass} ${isSelected ? 'selected' : ''}`;
    btn.dataset.id = b.id;
    btn.style.top = topPx + "px";
    btn.style.height = heightPx + "px";
    btn.style.left = `calc(${leftPct}% + 6px)`;
    btn.style.right = 'auto';
    btn.style.width = `calc(${widthPct}% - 12px)`;

    btn.innerHTML = `
      <div class="event-header">
        <b>${escapeHtml(titleText)}</b>
        <span class="badge-status ${badgeClass}">${escapeHtml(badgeText)}</span>
      </div>
      <div class="event-meta">
        <svg style="width:12px;height:12px;"><use href="#i-clock"/></svg>
        <span>${timeText} · ${escapeHtml(docName)}</span>
      </div>
    `;

    btn.addEventListener("click", () => selectBooking(b.id));
    container.appendChild(btn);
  });

  renderDetailPanel();
}

/* Detail Panel Rendering */
function renderDetailPanel() {
  const booking = BOOKINGS.find(b => b.id == activeBookingId);
  const dTitle = document.getElementById("dTitle");
  const dDate = document.getElementById("dDate");
  const dTime = document.getElementById("dTime");
  const dDoctor = document.getElementById("dDoctor");
  const infoSec = document.getElementById("dMedicalInfoSection");
  const actSec = document.getElementById("dActionsSection");

  if (!booking) {
    const activeLeave = activeDoctorFilter !== 'all' ? getLeaveForDoctor(activeDoctorFilter) : null;
    dDate.textContent = formatDateDisplay(selectedDateStr);
    dDoctor.textContent = activeDoctorFilter !== 'all' ? (DOCTORS[activeDoctorFilter]?.nama_dokter || "Dokter") : "Semua Dokter Praktik";

    if (activeLeave) {
      dTitle.innerHTML = `
        <span>Dokter Sedang Izin</span>
        <span class="badge-status badge-status-pending" style="margin-left:6px;background:#FEF3C7;color:#92400E;border:1px solid #FCD34D;">Izin Praktik</span>
      `;
      dTime.textContent = "Tidak tersedia untuk booking";
      infoSec.innerHTML = `
        <div class="patient-privacy-notice" style="background:#FFFBEB;border-color:#FCD34D;color:#92400E;">
          <b style="color:#78350F; display:inline-flex; align-items:center; gap:6px;"><span style="width:8px;height:8px;border-radius:999px;background:#D97706;display:inline-block;"></span>Jadwal Diblokir (Izin Praktik):</b><br>
          ${escapeHtml(DOCTORS[activeDoctorFilter]?.nama_dokter || 'Dokter')} sedang izin pada tanggal ini${activeLeave.reason ? ` (${escapeHtml(activeLeave.reason)})` : ''}. Pemesanan pasien baru tidak diperbolehkan.
        </div>
      `;
      actSec.innerHTML = `
        <div style="font-size:12px; color:#92400E; text-align:center; padding:10px 12px; background:#FEF3C7; border-radius:8px; border:1px solid #FCD34D; line-height:1.4;">
          Silakan pilih tanggal lain atau dokter lain yang sedang praktik.
        </div>
      `;
      return;
    }

    dTitle.innerHTML = `
      <span>Slot Jadwal Tersedia</span>
      <span class="badge-status badge-status-available" style="margin-left:6px;">Tersedia</span>
    `;
    dTime.textContent = "Pilih slot untuk reservasi";
    
    infoSec.innerHTML = `
      <div class="patient-privacy-notice">
        <b style="color:#065f46; display:inline-flex; align-items:center; gap:6px;"><span style="width:8px;height:8px;border-radius:999px;background:#10b981;display:inline-block;"></span>Slot Jam Kosong:</b><br>
        Dokter siap menerima konsultasi pasien pada jam ini. Anda dapat membuat booking baru dengan menekan tombol di bawah.
      </div>
    `;
    if (currentRole === 'admin') {
      actSec.innerHTML = `
        <button class="btn primary" style="width:100%;height:38px;justify-content:center;" onclick="openBookingModal()">
          + Tambah Jadwal Pasien
        </button>
      `;
    } else {
      actSec.innerHTML = `
        <div style="font-size:12px; color:var(--text-secondary); text-align:center; padding:10px 12px; background:var(--brand-primary-tint); border-radius:8px; border:1px solid #bfdbfe; line-height:1.4;">
          Untuk melakukan pemesanan jadwal dokter, silakan gunakan menu <b>Pemesanan</b> pada halaman Beranda.
        </div>
      `;
    }
    return;
  }

  let startH = 9, durH = 1;
  if (booking.jam_mulai && booking.jam_selesai) {
    const p1 = booking.jam_mulai.split(':');
    const p2 = booking.jam_selesai.split(':');
    startH = parseInt(p1[0]) + (parseInt(p1[1]) / 60);
    const endH = parseInt(p2[0]) + (parseInt(p2[1]) / 60);
    durH = Math.max(0.5, endH - startH);
  }

  const startStr = formatHourDecimal(startH);
  const endStr = formatHourDecimal(startH + durH);
  const docName = booking.doctor?.nama_dokter || booking.doctorName || 'Dokter';
  const specialty = booking.doctor?.spesialisasi || booking.specialty || '';
  const patName = booking.patient?.full_name || booking.patientName || 'Pasien';
  const status = (booking.status || 'confirmed').toLowerCase();

  dDate.textContent = formatDateDisplay(booking.booking_date || selectedDateStr);
  dTime.textContent = isWalkInQueue(booking)
    ? `Antrean Klinik (Praktik ${startStr} - ${endStr})`
    : `${startStr} - ${endStr}`;
  dDoctor.textContent = `${docName} (${specialty})`;

  const detailQs = resolveQueueStatus(booking);
  let statusBadgeHtml = '<span class="badge-status badge-status-pending">Menunggu</span>';
  if (detailQs === 'cancelled') {
    statusBadgeHtml = '<span class="badge-status badge-status-cancelled">Dibatalkan</span>';
  } else if (detailQs === 'in_progress') {
    statusBadgeHtml = '<span class="badge-status badge-status-completed">Diperiksa</span>';
  } else if (detailQs === 'completed') {
    statusBadgeHtml = '<span class="badge-status badge-status-completed">Selesai</span>';
  }

  if (currentRole === 'admin') {
    dTitle.innerHTML = `
      <span>${escapeHtml(patName)}</span>
      <span style="display:inline-block; margin-top:4px;">${statusBadgeHtml}</span>
    `;

    infoSec.innerHTML = `
      <div class="medical-info-card">
        <h4><svg style="width:13px;height:13px;"><use href="#i-doc"/></svg> Keluhan Pasien:</h4>
        <p>${escapeHtml(booking.symptoms || booking.keluhan || 'Pemeriksaan konsultasi.')}</p>
      </div>

      <div class="medical-info-card" style="margin-top:6px;">
        <h4><svg style="width:13px;height:13px;"><use href="#i-user"/></svg> Data Pasien & Antrean:</h4>
        <p>No. Antrean: <b>${escapeHtml(booking.queue?.queue_number || '-')}</b><br>
           Telepon: <b>${escapeHtml(booking.patient?.phone || booking.phone || '-')}</b><br>
           No. Ref: <b style="font-family:monospace;">${escapeHtml(booking.booking_code || '-')}</b></p>
      </div>
    `;

    if (status !== 'cancelled' && status !== 'batal') {
      actSec.innerHTML = `
        <button class="btn-danger" onclick="cancelBooking('${booking.id}')">
          <svg style="width:14px;height:14px"><use href="#i-trash"/></svg>
          Batalkan Booking Ini
        </button>
      `;
    } else {
      actSec.innerHTML = `
        <div style="font-size:11.5px;color:#64748b;text-align:center;padding:6px;background:#f1f5f9;border-radius:6px;">
          Jadwal ini telah dibatalkan (Slot terbuka untuk booking baru).
        </div>
      `;
    }
  } else {
    // Patient view: Hide confidential patient details for privacy
    if (status === 'cancelled' || status === 'batal') {
      dTitle.innerHTML = `<span>Slot Telah Dibatalkan</span> ${statusBadgeHtml}`;
      infoSec.innerHTML = `
        <div class="patient-privacy-notice">
          Jadwal konsultasi ini sebelumnya dibatalkan, sehingga slot jam kini terbuka kembali untuk direservasi oleh pasien lain.
        </div>
      `;
      actSec.innerHTML = `
        <div style="font-size:12px; color:var(--text-secondary); text-align:center; padding:10px 12px; background:var(--brand-primary-tint); border-radius:8px; border:1px solid #bfdbfe; line-height:1.4;">
          Slot ini tersedia untuk pemesanan melalui menu <b>Pemesanan</b> di Beranda.
        </div>
      `;
    } else {
      const activeForDocOnDay = BOOKINGS.filter(x =>
        parseInt(x.doctor_id) === parseInt(booking.doctor_id)
        && (normalizeDateKey(x.booking_date || x.date) === normalizeDateKey(booking.booking_date || selectedDateStr))
        && x.status !== 'cancelled' && x.status !== 'batal'
      ).length;
      const docQueue = DAILY_QUEUES[String(booking.doctor_id)] || DAILY_QUEUES[Number(booking.doctor_id)] || null;
      const displayName = booking.display_name || patName;
      const queueLabel = booking.queue?.queue_number ? `Antrean ${booking.queue.queue_number}` : 'Terjadwal';
      const progressText = docQueue?.queue_progress_label || `${activeForDocOnDay} pasien terdaftar`;
      dTitle.innerHTML = `<span>${escapeHtml(queueLabel)} · ${escapeHtml(displayName)}${booking.is_own ? ' (Anda)' : ''}</span> ${statusBadgeHtml}`;
      infoSec.innerHTML = `
        <div class="patient-privacy-notice">
          <b>Informasi Antrean Harian Dokter:</b><br>
          Pasien: <b>${escapeHtml(displayName)}${booking.is_own ? ' (Booking Anda)' : ''}</b><br>
          Status Antrean Dokter: <b>${escapeHtml(progressText)}</b><br>
          Total pasien ${escapeHtml(docName)} hari ini: <b>${activeForDocOnDay} pasien</b> (Antrean berikutnya: <b>${escapeHtml(docQueue?.next_queue_number || '-')}</b>).<br><br>
          <span style="color:#012D68;font-weight:600;">Privasi Medis:</span> Keluhan, catatan medis, dan nomor kontak pasien lain tetap dirahasiakan.
        </div>
      `;
      actSec.innerHTML = `
        <a href="{{ route('patient.dashboard') }}" class="btn primary" style="width:100%;height:38px;justify-content:center;text-decoration:none;">
          Daftar Antrean di Beranda
        </a>
      `;
    }
  }
}

function selectBooking(id) {
  activeBookingId = id;
  document.querySelectorAll(".event").forEach(b => b.classList.toggle("selected", b.dataset.id == id));
  document.querySelectorAll(".qb-row").forEach(c => c.classList.toggle("active", Number(c.dataset.qbBookingId) === Number(id)));
  renderDetailPanel();
}

function handleEmptySlotClick(hour) {
  activeBookingId = null;
  document.querySelectorAll(".event").forEach(b => b.classList.remove("selected"));
  document.querySelectorAll(".qb-row").forEach(c => c.classList.remove("active"));
  renderDetailPanel();
  const activeLeave = activeDoctorFilter !== 'all' ? getLeaveForDoctor(activeDoctorFilter) : null;
  if (activeLeave) {
    const docName = DOCTORS[activeDoctorFilter]?.nama_dokter || 'Dokter';
    const reason = activeLeave.reason ? ` (${activeLeave.reason})` : '';
    showToast(`${docName} sedang izin praktik pada tanggal ini${reason}. Pemesanan diblokir.`);
    return;
  }
  if (IS_ADMIN && currentRole === 'admin') {
    openBookingModal(hour);
  } else {
    showToast("Untuk melakukan pemesanan jadwal dokter, silakan gunakan fitur Pemesanan di Beranda.");
  }
}

/* Cancel Booking with Live Backend Integration */
async function cancelBooking(id) {
  if (!confirm("Apakah Anda yakin ingin membatalkan jadwal konsultasi ini? Slot jam akan kembali kosong dan tersedia.")) {
    return;
  }

  try {
    const res = await fetch(`/booking/${id}/cancel`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json",
        "X-CSRF-TOKEN": getCsrfToken()
      }
    });

    const data = await res.json();
    if (res.ok) {
      showToast("Jadwal booking berhasil dibatalkan. Slot jam kini kosong.");
      activeBookingId = null;
      await fetchCalendarData();
    } else {
      showToast("Gagal membatalkan booking: " + (data.message || "Terjadi kesalahan"));
    }
  } catch (err) {
    showToast("Gagal memproses pembatalan ke server.");
  }
}

/* Switch Calendar Role */
function switchRole(role) {
  if (!IS_ADMIN && role === 'admin') {
    showToast("Akses ditolak: Hanya administrator yang dapat beralih ke mode Admin.");
    return;
  }
  currentRole = role;
  const badge = document.getElementById("sidebarRoleBadge");
  if (badge) badge.textContent = role.toUpperCase();
  const patNav = document.getElementById("patientSidebarNav");
  if (patNav) patNav.style.display = role === 'admin' ? 'none' : 'flex';
  const admNav = document.getElementById("adminSidebarNav");
  if (admNav) admNav.style.display = role === 'admin' ? 'block' : 'none';
  const crumb = document.getElementById("crumbModeTitle");
  if (crumb) crumb.textContent = role === 'admin' ? 'Kalender Dokter (Admin)' : 'Jadwal Konsultasi Dokter';
  const btnBook = document.getElementById("btnOpenBookingModal");
  if (btnBook) btnBook.style.display = role === 'admin' ? 'inline-flex' : 'none';
  const btnTxt = document.getElementById("btnActionText");
  if (btnTxt) btnTxt.textContent = 'Tambah Jadwal Pasien';

  renderEvents();
  renderDetailPanel();
  showToast(`Beralih ke mode tampilan ${role === 'admin' ? 'Administrator' : 'Pasien'}.`);
}

/* Filter Doctor */
function filterDoctor(docId) {
  activeDoctorFilter = docId;
  document.querySelectorAll(".tab").forEach(t => {
    t.classList.toggle("active", t.dataset.doctor === String(docId));
  });
  renderLeaveBannerAndTabs();
  renderDailyQueueSummary();
  renderEvents();
  if (currentViewMode === 'week') renderWeeklyGrid();
  if (currentViewMode === 'month') renderMonthlyGrid();
}

/* Real-time Conflict & Capacity Checking */
function checkSlotAvailability() {
  const docId = parseInt(document.getElementById("bmDoctor").value);
  const dateVal = document.getElementById("bmDate").value;
  const hourVal = parseFloat(document.getElementById("bmHour").value);
  const alertBox = document.getElementById("modalAlertBox");
  const submitBtn = document.getElementById("bmSubmitBtn");

  const newStart = hourVal;
  const newEnd = hourVal + 1;
  const doc = DOCTORS[docId];

  // 1. Check H-2 booking date range (today up to today + 2 days)
  const nowObj = new Date();
  const todayIso = `${nowObj.getFullYear()}-${String(nowObj.getMonth() + 1).padStart(2, '0')}-${String(nowObj.getDate()).padStart(2, '0')}`;
  const maxObj = new Date(nowObj.getFullYear(), nowObj.getMonth(), nowObj.getDate() + 2);
  const maxIso = `${maxObj.getFullYear()}-${String(maxObj.getMonth() + 1).padStart(2, '0')}-${String(maxObj.getDate()).padStart(2, '0')}`;

  if (dateVal && (dateVal < todayIso || dateVal > maxIso)) {
    alertBox.innerHTML = `<b>Batas Tanggal Booking:</b> Booking hanya tersedia untuk hari ini hingga maksimal H-2 (${maxIso}).`;
    alertBox.className = "alert-box alert-danger-box";
    alertBox.style.display = "block";
    submitBtn.disabled = true;
    submitBtn.style.opacity = "0.5";
    return false;
  }

  const leaveInfo = dateVal === selectedDateStr ? getLeaveForDoctor(docId) : null;
  if (leaveInfo) {
    const docName = doc?.nama_dokter || 'Dokter';
    const reason = leaveInfo.reason ? ` (${escapeHtml(leaveInfo.reason)})` : '';
    alertBox.innerHTML = `<b>Dokter Sedang Izin:</b> ${escapeHtml(docName)} sedang izin praktik pada ${escapeHtml(dateVal)}${reason} dan tidak dapat dipesan.`;
    alertBox.className = "alert-box alert-danger-box";
    alertBox.style.display = "block";
    submitBtn.disabled = true;
    submitBtn.style.opacity = "0.5";
    return false;
  }

  alertBox.style.display = "none";
  submitBtn.disabled = false;
  submitBtn.style.opacity = "1";
  return true;
}

/* Submit Booking via Backend API */
async function handleBookingSubmit(e) {
  e.preventDefault();

  if (!checkSlotAvailability()) {
    return;
  }

  const docId = parseInt(document.getElementById("bmDoctor").value);
  const dateVal = document.getElementById("bmDate").value;
  const hourVal = parseInt(document.getElementById("bmHour").value);
  const patientNameVal = document.getElementById("bmPatientName").value.trim();
  const phoneVal = document.getElementById("bmPhone").value.trim();
  const keluhanVal = document.getElementById("bmKeluhan").value.trim();
  const riwayatVal = document.getElementById("bmRiwayat").value.trim();

  const startHStr = String(hourVal).padStart(2, '0') + ':00:00';
  const endHStr = String(hourVal + 1).padStart(2, '0') + ':00:00';

  const payload = {
    doctor_id: docId,
    booking_date: dateVal,
    jam_mulai: startHStr,
    jam_selesai: endHStr,
    booking_time: `${String(hourVal).padStart(2, '0')}:00 - ${String(hourVal + 1).padStart(2, '0')}:00`,
    patient_name: patientNameVal,
    phone: phoneVal,
    symptoms: keluhanVal,
    notes: riwayatVal
  };

  const alertBox = document.getElementById("modalAlertBox");
  const submitBtn = document.getElementById("bmSubmitBtn");
  submitBtn.disabled = true;
  submitBtn.textContent = "Menyimpan...";

  try {
    const res = await fetch("{{ route('booking.store') }}", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json",
        "X-CSRF-TOKEN": getCsrfToken()
      },
      body: JSON.stringify(payload)
    });

    const data = await res.json();
    if (!res.ok) {
      const errMsg = data.message || Object.values(data.errors || {})[0]?.[0] || "Gagal menyimpan booking.";
      alertBox.innerHTML = `<b>Gagal Menyimpan:</b> ${escapeHtml(errMsg)}`;
      alertBox.className = "alert-box alert-danger-box";
      alertBox.style.display = "block";
      submitBtn.disabled = false;
      submitBtn.textContent = "Konfirmasi Booking";
      return;
    }

    closeBookingModal();
    selectedDateStr = dateVal;
    activeBookingId = data.booking?.id || null;
    updateDateHeader();
    await fetchCalendarData();
    showToast("Janji konsultasi berhasil disimpan ke database.");
  } catch (err) {
    alertBox.innerHTML = `<b>Koneksi Terganggu:</b> Gagal menghubungi server.`;
    alertBox.className = "alert-box alert-danger-box";
    alertBox.style.display = "block";
  } finally {
    submitBtn.disabled = false;
    submitBtn.textContent = "Konfirmasi Tambah Jadwal";
  }
}

/* Modal Handling */
function openBookingModal(hourDefault = null) {
  if (!IS_ADMIN && currentRole !== 'admin') {
    showToast("Untuk melakukan pemesanan jadwal dokter, silakan gunakan fitur Pemesanan di Beranda.");
    return;
  }
  document.getElementById("bookingModalBackdrop").classList.add("open");
  document.getElementById("bookingModal").classList.add("open");

  document.getElementById("bmDate").value = selectedDateStr;
  if (hourDefault !== null && hourDefault >= 8 && hourDefault <= 20) {
    document.getElementById("bmHour").value = hourDefault;
  }
  if (activeDoctorFilter !== 'all') {
    document.getElementById("bmDoctor").value = activeDoctorFilter;
  }

  // Pre-fill patient name & phone if logged-in as patient
  const patientInput = document.getElementById("bmPatientName");
  const phoneInput = document.getElementById("bmPhone");
  if (!IS_ADMIN && patientInput && !patientInput.value) {
    patientInput.value = "{{ $user['name'] ?? '' }}";
  }
  if (!IS_ADMIN && phoneInput && !phoneInput.value) {
    phoneInput.value = "{{ $user['phone'] ?? '' }}";
  }

  checkSlotAvailability();
}

function closeBookingModal() {
  document.getElementById("bookingModalBackdrop").classList.remove("open");
  document.getElementById("bookingModal").classList.remove("open");
  document.getElementById("modalAlertBox").style.display = "none";
}

/* Mini Calendar */
function renderMiniCalendar() {
  const container = document.getElementById("miniGrid");
  container.innerHTML = "";

  document.getElementById("miniMonthTitle").textContent = `${MONTH_NAMES[miniCalMonth]} ${miniCalYear}`;

  ["Min","Sen","Sel","Rab","Kam","Jum","Sab"].forEach(d => {
    container.insertAdjacentHTML("beforeend", `<div class="dow">${d}</div>`);
  });

  const firstDayIndex = new Date(miniCalYear, miniCalMonth, 1).getDay();
  const daysInMonth = new Date(miniCalYear, miniCalMonth + 1, 0).getDate();
  const prevMonthDays = new Date(miniCalYear, miniCalMonth, 0).getDate();

  for (let i = firstDayIndex - 1; i >= 0; i--) {
    const dNum = prevMonthDays - i;
    container.insertAdjacentHTML("beforeend", `<div class="d out">${dNum}</div>`);
  }

  for (let d = 1; d <= daysInMonth; d++) {
    const mm = String(miniCalMonth + 1).padStart(2, '0');
    const dd = String(d).padStart(2, '0');
    const dateKey = `${miniCalYear}-${mm}-${dd}`;

    const isSel = (dateKey === selectedDateStr);
    const hasBooking = BOOKINGS.some(b => (normalizeDateKey(b.booking_date || b.date) === dateKey) && b.status !== 'cancelled' && b.status !== 'batal');

    const b = document.createElement("button");
    b.className = `d ${isSel ? 'sel' : ''} ${hasBooking ? 'has' : ''}`;
    b.textContent = d;
    b.addEventListener("click", () => {
      selectedDateStr = dateKey;
      updateDateHeader();
      renderMiniCalendar();
      fetchCalendarData();
    });
    container.appendChild(b);
  }
}

function shiftMonth(delta) {
  miniCalMonth += delta;
  if (miniCalMonth < 0) {
    miniCalMonth = 11;
    miniCalYear--;
  } else if (miniCalMonth > 11) {
    miniCalMonth = 0;
    miniCalYear++;
  }
  renderMiniCalendar();
}

/* Update Header Toolbar Date */
function updateDateHeader() {
  const [y, m, d] = selectedDateStr.split('-').map(Number);
  const dt = new Date(y, m - 1, d);
  const mName = MONTH_NAMES[dt.getMonth()];
  const dowName = DOW_NAMES[dt.getDay()];

  document.getElementById("dateTitle").textContent = `${d} ${mName} ${y}`;
  document.getElementById("dateDow").textContent = dowName;
  document.getElementById("badgeDay").textContent = d;
  document.getElementById("badgeMonth").textContent = mName.substring(0, 3).toUpperCase();
}

function shiftDay(delta) {
  const [y, m, d] = selectedDateStr.split('-').map(Number);
  const dt = new Date(y, m - 1, d + delta);
  const yyyy = dt.getFullYear();
  const mm = String(dt.getMonth() + 1).padStart(2, '0');
  const dd = String(dt.getDate()).padStart(2, '0');
  selectedDateStr = `${yyyy}-${mm}-${dd}`;

  miniCalYear = yyyy;
  miniCalMonth = dt.getMonth();

  updateDateHeader();
  renderMiniCalendar();
  fetchCalendarData();
}

function goToToday() {
  const dt = new Date();
  const yyyy = dt.getFullYear();
  const mm = String(dt.getMonth() + 1).padStart(2, '0');
  const dd = String(dt.getDate()).padStart(2, '0');
  selectedDateStr = `${yyyy}-${mm}-${dd}`;
  miniCalYear = yyyy;
  miniCalMonth = dt.getMonth();

  updateDateHeader();
  renderMiniCalendar();
  fetchCalendarData();
}

/* Switch View Modes: 'day', 'week', 'month' */
function switchViewMode(mode) {
  currentViewMode = mode;
  document.getElementById("btnViewDay").classList.toggle("active", mode === 'day');
  document.getElementById("btnViewWeek").classList.toggle("active", mode === 'week');
  document.getElementById("btnViewMonth").classList.toggle("active", mode === 'month');

  document.getElementById("dayViewContainer").style.display = mode === 'day' ? 'grid' : 'none';
  const qbBoard = document.getElementById("queueAndBookingBoard");
  if (qbBoard) qbBoard.style.display = mode === 'day' ? 'grid' : 'none';
  const hint = document.getElementById("gridQueueHint");
  if (hint) hint.style.display = mode === 'day' ? '' : 'none';
  document.getElementById("weekViewContainer").classList.toggle("active", mode === 'week');
  document.getElementById("monthViewContainer").classList.toggle("active", mode === 'month');

  if (mode === 'week') {
    renderWeeklyGrid();
  } else if (mode === 'month') {
    renderMonthlyGrid();
  } else {
    renderEvents();
  }
}

/* Render Weekly 7-Day Overview */
function renderWeeklyGrid() {
  const container = document.getElementById("weekGridCols");
  container.innerHTML = "";

  const [y, m, d] = selectedDateStr.split('-').map(Number);
  const curDt = new Date(y, m - 1, d);
  const curDayIndex = (curDt.getDay() + 6) % 7; // Monday = 0

  const mondayDt = new Date(curDt);
  mondayDt.setDate(curDt.getDate() - curDayIndex);

  const startStr = `${mondayDt.getDate()} ${MONTH_NAMES[mondayDt.getMonth()]}`;
  const sundayDt = new Date(mondayDt);
  sundayDt.setDate(mondayDt.getDate() + 6);
  const endStr = `${sundayDt.getDate()} ${MONTH_NAMES[sundayDt.getMonth()]} ${sundayDt.getFullYear()}`;
  document.getElementById("weekRangeTitle").textContent = `Minggu: ${startStr} - ${endStr}`;

  for (let i = 0; i < 7; i++) {
    const colDt = new Date(mondayDt);
    colDt.setDate(mondayDt.getDate() + i);
    const yyyy = colDt.getFullYear();
    const mm = String(colDt.getMonth() + 1).padStart(2, '0');
    const dd = String(colDt.getDate()).padStart(2, '0');
    const dateKey = `${yyyy}-${mm}-${dd}`;

    const isToday = (dateKey === selectedDateStr);
    const dayName = DOW_NAMES[colDt.getDay()];

    const activeBookingsOnDate = BOOKINGS.filter(b => {
      const matchDoc = activeDoctorFilter === 'all' || parseInt(b.doctor_id) === parseInt(activeDoctorFilter);
      return matchDoc && (normalizeDateKey(b.booking_date || b.date) === dateKey) && b.status !== 'cancelled' && b.status !== 'batal';
    });

    const bookedCount = activeBookingsOnDate.length;
    const statusPill = bookedCount > 0
      ? `<span class="badge-status badge-status-pending">${bookedCount} Antrean</span>`
      : `<span class="badge-status badge-status-available">Tersedia</span>`;

    const card = document.createElement("div");
    card.className = `week-col-card ${isToday ? 'selected-col' : ''}`;
    card.innerHTML = `
      <div class="week-col-header">
        <b>${dayName}</b>
        <small>${dd} ${MONTH_NAMES[colDt.getMonth()]}</small>
      </div>
      <div class="week-col-body">
        <div style="margin-bottom:4px;">${statusPill}</div>
        <div class="week-slot-count">Antrean: <b>${bookedCount}</b> Pasien</div>
        <div class="week-slot-count" style="color:#059669;">Sistem Antrean Harian</div>
        <div style="font-size:10.5px; color:#64748b; margin-top:auto;">Jam: 08:00 - 20:00</div>
      </div>
    `;

    card.addEventListener("click", () => {
      selectedDateStr = dateKey;
      updateDateHeader();
      switchViewMode('day');
      fetchCalendarData();
    });
    container.appendChild(card);
  }
}

/* Render Full Monthly View Grid */
function renderMonthlyGrid() {
  const container = document.getElementById("monthFullGrid");
  container.innerHTML = "";

  document.getElementById("monthRangeTitle").textContent = `Bulan: ${MONTH_NAMES[miniCalMonth]} ${miniCalYear}`;

  ["Min","Sen","Sel","Rab","Kam","Jum","Sab"].forEach(d => {
    container.insertAdjacentHTML("beforeend", `<div class="month-full-dow">${d}</div>`);
  });

  const firstDay = new Date(miniCalYear, miniCalMonth, 1).getDay();
  const daysInMonth = new Date(miniCalYear, miniCalMonth + 1, 0).getDate();
  const prevDays = new Date(miniCalYear, miniCalMonth, 0).getDate();

  for (let i = firstDay - 1; i >= 0; i--) {
    const dNum = prevDays - i;
    container.insertAdjacentHTML("beforeend", `<div class="month-full-cell other-month"><span style="font-size:11px;font-weight:700;">${dNum}</span></div>`);
  }

  for (let d = 1; d <= daysInMonth; d++) {
    const mm = String(miniCalMonth + 1).padStart(2, '0');
    const dd = String(d).padStart(2, '0');
    const dateKey = `${miniCalYear}-${mm}-${dd}`;

    const isSelected = (dateKey === selectedDateStr);
    const activeOnDate = BOOKINGS.filter(b => {
      const matchDoc = activeDoctorFilter === 'all' || parseInt(b.doctor_id) === parseInt(activeDoctorFilter);
      return matchDoc && (normalizeDateKey(b.booking_date || b.date) === dateKey) && b.status !== 'cancelled' && b.status !== 'batal';
    });

    const bookedCount = activeOnDate.length;
    let badgeHtml = '';
    if (bookedCount > 0) {
      badgeHtml = `<span class="badge-status badge-status-pending" style="font-size:8.5px;padding:1px 4px;">${bookedCount} Antrean</span>`;
    }

    const cell = document.createElement("div");
    cell.className = `month-full-cell ${isSelected ? 'selected-day' : ''}`;
    cell.innerHTML = `
      <div style="display:flex; justify-content:space-between; align-items:center;">
        <span style="font-size:12px; font-weight:700; color:var(--text-primary);">${d}</span>
        ${badgeHtml}
      </div>
      <div style="font-size:10px; color:#64748b;">${bookedCount > 0 ? bookedCount + ' Antrean · Buka' : 'Tersedia'}</div>
    `;

    cell.addEventListener("click", () => {
      selectedDateStr = dateKey;
      updateDateHeader();
      switchViewMode('day');
      fetchCalendarData();
    });

    container.appendChild(cell);
  }
}

/* Helper escape HTML */
function escapeHtml(str) {
  if (!str) return '';
  return String(str).replace(/[&<>"']/g, m => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
  })[m]);
}

/* Toast Notification */
function showToast(msg) {
  const toast = document.getElementById("appToast");
  toast.textContent = msg;
  toast.classList.add("show");
  setTimeout(() => toast.classList.remove("show"), 3400);
}

/* Initialization on DOM Ready */
window.addEventListener("DOMContentLoaded", () => {
  initHourGrid();
  updateDateHeader();
  renderLeaveBannerAndTabs();
  renderDailyQueueSummary();
  renderMiniCalendar();
  renderEvents();
});
</script>

</body>
</html>
