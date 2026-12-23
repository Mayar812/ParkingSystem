{{-- Styles shared by every admin page (LIMU Design System v1.2) --}}
<style>
    .head { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap; }
    .head .page-title { font-size: 28px; font-weight: 800; }
    .date-pill { display: flex; align-items: center; gap: 10px; background: var(--card); border: 1.5px solid var(--border);
                 border-radius: 999px; padding: 10px 20px; font-weight: 600; font-size: 15px; white-space: nowrap; }

    /* Messages after an action */
    .alert { display: flex; align-items: flex-start; gap: 10px; padding: 12px 16px; border-radius: 12px;
             font-size: 15px; margin-bottom: 16px; }
    .alert svg { flex-shrink: 0; margin-top: 1px; }
    .alert-success { background: var(--success-bg); color: var(--success); }
    .alert-error { background: var(--error-bg); color: var(--error); }

    /* 4 stat cards */
    .stat-cards { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 20px; margin-bottom: 24px; }
    .stat { display: flex; align-items: center; gap: 16px; padding: 20px; }
    .stat .icon-circle { width: 52px; height: 52px; border-radius: 50%; flex-shrink: 0;
                         display: flex; align-items: center; justify-content: center; }
    .stat small { display: block; font-size: 14px; color: var(--text-muted); }
    .stat strong { display: block; font-size: 30px; font-weight: 800; line-height: 1.2; }
    .ic-navy { background: var(--navy-light); color: var(--navy); }
    .ic-green { background: var(--success-bg); color: var(--success); }
    .ic-amber { background: var(--warning-bg); color: var(--warning); }
    .ic-red { background: var(--error-bg); color: var(--error); }

    /* Tabs: Parking Spaces / Reservations / Parking Statistics */
    .tabs { display: flex; gap: 4px; border-bottom: 1px solid var(--border); margin-bottom: 20px;
            overflow-x: auto; scrollbar-width: none; }
    .tabs::-webkit-scrollbar { display: none; }
    .tabs a { padding: 12px 18px; margin-bottom: -1px; border-bottom: 3px solid transparent; white-space: nowrap;
              color: var(--text-muted); font-weight: 600; font-size: 15px; text-decoration: none; transition: color .2s ease; }
    .tabs a:hover { color: var(--navy); }
    .tabs a.active { color: var(--navy); border-bottom-color: var(--navy); }

    /* Buttons: pills. Red = main action, red outline = remove, white = secondary */
    .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; height: 44px; padding: 0 22px;
           border-radius: 999px; border: 1.5px solid transparent; font-family: inherit; font-size: 15px; font-weight: 600;
           text-decoration: none; white-space: nowrap; cursor: pointer; transition: all .2s ease; }
    .btn-red { background: var(--primary); color: var(--white); }
    .btn-red:hover { background: var(--primary-hover); }
    .btn-outline-red { background: var(--card); color: var(--error); border-color: var(--error); }
    .btn-outline-red:hover { background: var(--error-bg); }
    .btn-white { background: var(--card); color: var(--navy); border-color: var(--border); }
    .btn-white:hover { border-color: var(--navy); }
    .btn-sm { height: 34px; padding: 0 14px; font-size: 13.5px; }
    .btn[disabled] { opacity: .45; cursor: not-allowed; }
    .btn:focus-visible, .field:focus-visible { outline: none; box-shadow: 0 0 0 4px var(--focus-ring); }

    /* Inputs and selects: pills */
    .field { height: 44px; padding: 0 18px; border: 1.5px solid var(--input-border); border-radius: 999px;
             background: var(--card); color: var(--text); font-family: inherit; font-size: 15px; outline: none; }
    .field:focus { border-color: var(--navy); box-shadow: 0 0 0 4px var(--focus-ring); }
    select.field { padding-right: 40px; appearance: none; cursor: pointer;
                   background: var(--card) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2.4' stroke-linecap='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E") no-repeat right 16px center; }

    /* Filter bar and action buttons above a table */
    .toolbar { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; }
    .filters { display: flex; gap: 10px; flex-wrap: wrap; flex: 1; min-width: 0; }
    .filters .search { flex: 1; min-width: 200px; max-width: 320px; }
    .toolbar-actions { display: flex; gap: 10px; }

    /* Tables */
    .table-card { padding: 0; overflow: hidden; }
    .table-card .table-scroll table { min-width: 720px; }
    table { width: 100%; border-collapse: collapse; font-size: 15px; }
    th { background: var(--bg); color: var(--text-muted); font-weight: 600; font-size: 13.5px; text-align: left; padding: 12px 16px; white-space: nowrap; }
    td { padding: 12px 16px; border-bottom: 1px solid var(--border); background: var(--card); vertical-align: middle; }
    tr:last-child td { border-bottom: 0; }
    tbody tr:hover td { background: var(--bg); }
    td.strong { font-weight: 700; }
    td .sub { display: block; font-size: 13px; color: var(--text-muted); }
    td.actions { white-space: nowrap; text-align: right; }
    td.actions form { display: inline; margin: 0; }
    .check { width: 18px; height: 18px; accent-color: var(--navy); cursor: pointer; }
    .empty { text-align: center; color: var(--text-muted); padding: 32px 16px; }

    /* Space status: dot + word */
    .st { display: inline-flex; align-items: center; gap: 8px; font-weight: 600; white-space: nowrap; }
    .st::before { content: ""; width: 10px; height: 10px; border-radius: 50%; background: currentColor; }
    .st-Available { color: var(--success); }
    .st-Reserved { color: var(--warning); }
    .st-Unavailable { color: var(--error); }

    /* Reservation status badges (same colours as the student dashboard) */
    .badge { display: inline-block; padding: 4px 12px; border-radius: 999px; font-size: 13px; font-weight: 600; white-space: nowrap; }
    .b-Confirmed { background: var(--success-bg); color: var(--success); }
    .b-Checked-In { background: var(--navy-light); color: var(--navy); }
    .b-Completed { background: var(--bg); color: var(--text-muted); border: 1px solid var(--border); }
    .b-Cancelled { background: var(--error-bg); color: var(--error); }
    .b-Expired { background: var(--warning-bg); color: var(--warning); }

    /* Pagination */
    .pager { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;
             padding: 12px 16px; border-top: 1px solid var(--border); font-size: 14px; color: var(--text-muted); }
    .pager .links { display: flex; gap: 8px; }

    /* ================= Tablet and phone (under 1000px) ================= */
    @media (max-width: 1000px) {
        .head { flex-direction: column; gap: 0; }
        .head .page-title { font-size: 22px; }
        .head .page-sub { font-size: 13px; margin: 0 0 12px; }
        .date-pill { padding: 6px 12px; border-width: 1px; font-size: 12px; margin-bottom: 16px; }
        .date-pill svg { width: 14px; height: 14px; }
        .stat-cards { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-bottom: 16px; }
        .stat { padding: 14px; gap: 12px; }
        .stat .icon-circle { width: 40px; height: 40px; }
        .stat .icon-circle svg { width: 20px; height: 20px; }
        .stat small { font-size: 12px; }
        .stat strong { font-size: 22px; }
        .tabs { margin: 0 -20px 16px; padding: 0 20px; }
        .tabs a { padding: 10px 12px; font-size: 14px; }
        .filters .search { max-width: none; flex-basis: 100%; }
        .filters select.field { flex: 1; min-width: 0; }
        .toolbar-actions { width: 100%; }
        .toolbar-actions .btn { flex: 1; }
        .btn, .field { height: 44px; font-size: 14px; }
        .btn-sm { height: 34px; font-size: 13px; }
    }
</style>
