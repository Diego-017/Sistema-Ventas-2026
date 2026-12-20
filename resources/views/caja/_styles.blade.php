<style id="caStyles">
/* ═══════════════════════════════════════════════════════════
   Corte de Caja y Control de Turno — estilos (imágenes ref.)
   ═══════════════════════════════════════════════════════════ */
.ca-wrap {
  --ca-card: #ffffff;
  --ca-border: #e5e9f2;
  --ca-border-soft: #eef2f7;
  --ca-text: #0f172a;
  --ca-text-2: #475569;
  --ca-muted: #64748b;
  --ca-muted-2: #94a3b8;
  --ca-soft: #f8fafc;
  --ca-blue: #0284c7;
  --ca-blue-dk: #0369a1;
  --ca-blue-soft: #f0f9ff;
  --ca-green: #059669;
  --ca-green-soft: #ecfdf5;
  --ca-red: #dc2626;
  --ca-red-soft: #fef2f2;
  --ca-amber: #b45309;
  --ca-amber-soft: #fffbeb;
  --ca-shadow: 0 1px 2px rgba(15, 23, 42, .05);
  --ca-shadow-lg: 0 16px 40px rgba(15, 23, 42, .18);
  color: var(--ca-text);
  font-family: 'Nunito', system-ui, -apple-system, sans-serif;
  max-width: 1220px;
  margin: 0 auto;
  font-size: 13px;
}
.ca-wrap *, .ca-wrap *::before, .ca-wrap *::after { box-sizing: border-box; }

/* Cabecera */
.ca-topline { font-size: 11.5px; color: var(--ca-muted); margin-bottom: 10px; display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
.ca-topline strong { color: var(--ca-text-2); font-weight: 700; }
.ca-sep { color: var(--ca-muted-2); }
.ca-head-left { flex: 1 1 480px; min-width: 0; }
.ca-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; padding-bottom: 16px; border-bottom: 1px solid var(--ca-border); margin-bottom: 16px; flex-wrap: wrap; }
.ca-back { display: inline-flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 700; color: var(--ca-blue); text-decoration: none; margin-bottom: 8px; }
.ca-back:hover { text-decoration: underline; }
.ca-title-row { display: flex; align-items: flex-start; gap: 10px; }
.ca-title-icon { width: 34px; height: 34px; border-radius: 9px; background: var(--ca-blue-soft); color: var(--ca-blue); display: inline-flex; align-items: center; justify-content: center; font-size: 15px; flex-shrink: 0; margin-top: 2px; }
.ca-title { font-size: 21px; line-height: 1.15; font-weight: 800; margin: 0; color: var(--ca-text); letter-spacing: -.01em; }
.ca-subtitle { margin: 4px 0 0; font-size: 12.5px; color: var(--ca-muted); max-width: 680px; line-height: 1.4; }
.ca-head-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }

/* Botones */
.ca-btn { display: inline-flex; align-items: center; justify-content: center; gap: 7px; padding: 9px 14px; border-radius: 8px; font-size: 12.5px; font-weight: 700; line-height: 1.1; border: 1px solid transparent; cursor: pointer; text-decoration: none; white-space: nowrap; font-family: inherit; transition: background .15s ease, border-color .15s ease, color .15s ease, transform .1s ease; }
.ca-btn:active { transform: translateY(1px); }
.ca-btn i { font-size: 12px; }
.ca-btn-primary { background: linear-gradient(180deg, #2f6bf0, #0369a1); color: #fff; box-shadow: 0 1px 2px rgba(29, 78, 216, .35); }
.ca-btn-primary:hover { background: linear-gradient(180deg, #0284c7, #075985); color: #fff; }
.ca-btn-blue { background: #0284c7; color: #fff; box-shadow: 0 1px 2px rgba(2, 132, 199, .35); }
.ca-btn-blue:hover { background: #0369a1; color: #fff; }
.ca-btn-green { background: #059669; color: #fff; box-shadow: 0 1px 2px rgba(5, 150, 105, .35); }
.ca-btn-green:hover { background: #047857; color: #fff; }
.ca-btn-red { background: #dc2626; color: #fff; box-shadow: 0 1px 2px rgba(220, 38, 38, .35); }
.ca-btn-red:hover { background: #b91c1c; color: #fff; }
.ca-btn-ghost { background: var(--ca-card); color: var(--ca-text-2); border-color: var(--ca-border); }
.ca-btn-ghost:hover { background: var(--ca-soft); color: var(--ca-text); border-color: #cbd5e1; }
.ca-btn-soft { background: #eef2f7; color: var(--ca-text-2); border-color: transparent; }
.ca-btn-soft:hover { background: #e2e8f0; color: var(--ca-text); }
.ca-btn-xs { padding: 5px 9px; font-size: 11.5px; border-radius: 7px; }
.ca-btn-sm { padding: 7px 11px; font-size: 12px; }
.ca-btn-block { width: 100%; }
.ca-btn:disabled, .ca-btn.is-disabled { opacity: .5; cursor: not-allowed; pointer-events: none; }
.ca-btn-head { background: rgba(255, 255, 255, .14); color: #fff; border: 1px solid rgba(255, 255, 255, .28); padding: 6px 11px; font-size: 11.5px; border-radius: 7px; }
.ca-btn-head:hover { background: rgba(255, 255, 255, .24); color: #fff; }
.ca-link { color: var(--ca-blue); font-weight: 700; text-decoration: none; }
.ca-link:hover { text-decoration: underline; }

/* Toolbar */
.ca-toolbar { background: var(--ca-card); border: 1px solid var(--ca-border); border-radius: 12px; padding: 11px 13px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 16px; box-shadow: var(--ca-shadow); }
.ca-select { appearance: none; -webkit-appearance: none; height: 40px; border: 1px solid var(--ca-border); border-radius: 8px; background-color: var(--ca-card); color: var(--ca-text); padding: 0 34px 0 12px; font-size: 12.5px; font-weight: 700; font-family: inherit; cursor: pointer; background-image: url("data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; outline: none; }
.ca-select:focus { border-color: #93c5fd; box-shadow: 0 0 0 3px rgba(59, 130, 246, .12); }
.ca-select-suc { min-width: 165px; max-width: 215px; }
.ca-select-caja { min-width: 165px; max-width: 215px; }
.ca-status { display: inline-flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 600; color: var(--ca-muted); white-space: nowrap; padding: 0 2px; }
.ca-status.is-open { color: var(--ca-green); }
.ca-status.is-closed { color: var(--ca-muted); }
.ca-status i { font-size: 11px; }
.ca-tabs { margin-left: auto; display: flex; align-items: center; gap: 1px; background: #f1f5f9; padding: 4px; border-radius: 10px; flex-wrap: wrap; }
.ca-tab { padding: 7px 10px; border-radius: 7px; font-size: 11.5px; font-weight: 700; color: var(--ca-muted); text-decoration: none; white-space: nowrap; line-height: 1.1; }
.ca-tab:hover { color: var(--ca-text); }
.ca-tab.active { background: var(--ca-card); color: var(--ca-text); box-shadow: 0 1px 3px rgba(15, 23, 42, .12); }

/* Cards genéricas */
.ca-card { background: var(--ca-card); border: 1px solid var(--ca-border); border-radius: 12px; box-shadow: var(--ca-shadow); overflow: hidden; margin-bottom: 16px; }
.ca-card-pad { padding: 20px 22px; }
.ca-card-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 14px; }
.ca-card-head h3 { margin: 0; font-size: 15.5px; font-weight: 800; color: var(--ca-text); display: flex; align-items: center; gap: 7px; line-height: 1.25; }
.ca-card-head p { margin: 3px 0 0; font-size: 12px; color: var(--ca-muted); line-height: 1.35; }
.ca-lock-ico { width: 30px; height: 30px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; color: var(--ca-green); font-size: 13px; background: var(--ca-green-soft); flex-shrink: 0; }
.ca-lock-ico.is-muted { color: var(--ca-muted); background: var(--ca-soft); }
.ca-grid-2 { display: grid; grid-template-columns: minmax(0, 1fr) 350px; gap: 16px; align-items: start; margin-bottom: 16px; }
.ca-grid-2 > .ca-card { margin-bottom: 0; }

/* Formularios */
.ca-field { margin-bottom: 14px; }
.ca-field > label, .ca-label-row > label { display: block; font-size: 11.5px; font-weight: 700; color: var(--ca-text-2); margin-bottom: 6px; letter-spacing: .01em; }
.ca-input { width: 100%; height: 40px; border: 1px solid var(--ca-border); border-radius: 8px; background: var(--ca-card); color: var(--ca-text); padding: 0 12px; font-size: 13px; font-weight: 600; font-family: inherit; outline: none; transition: border-color .15s ease, box-shadow .15s ease; }
.ca-input::placeholder { color: var(--ca-muted-2); font-weight: 500; }
.ca-input:focus { border-color: #93c5fd; box-shadow: 0 0 0 3px rgba(59, 130, 246, .12); }
.ca-input:disabled, .ca-input[readonly] { background: var(--ca-soft); color: var(--ca-muted); }
.ca-textarea { height: auto; min-height: 58px; padding: 9px 12px; resize: vertical; line-height: 1.4; }
select.ca-input { appearance: none; -webkit-appearance: none; padding-right: 34px; background-image: url("data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; cursor: pointer; }
.ca-field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
.ca-label-row { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 6px; flex-wrap: wrap; }
.ca-label-row > label { margin-bottom: 0; }
.ca-chips { display: flex; align-items: center; gap: 5px; flex-wrap: wrap; }
.ca-chip { border: 1px solid var(--ca-border); background: var(--ca-card); color: var(--ca-text-2); font-weight: 700; font-size: 11px; padding: 4px 9px; border-radius: 6px; cursor: pointer; font-family: inherit; line-height: 1.1; }
.ca-chip:hover { border-color: #cbd5e1; }
.ca-chip.active { background: #0f172a; border-color: #0f172a; color: #fff; }
.ca-amount-wrap { position: relative; }
.ca-amount-wrap > span { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); font-size: 15px; font-weight: 800; color: var(--ca-text); }
.ca-amount-input { height: 46px; padding-left: 28px; font-size: 15px; font-weight: 800; }
.ca-form-actions { display: flex; align-items: center; justify-content: flex-end; gap: 10px; margin-top: 16px; padding-top: 14px; border-top: 1px solid var(--ca-border-soft); }
.ca-form-actions.between { justify-content: space-between; }

/* Último cierre */
.ca-kv { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; padding: 7px 0; font-size: 12px; }
.ca-kv > span:first-child { color: var(--ca-muted); font-weight: 600; }
.ca-kv > span:last-child, .ca-kv > a:last-child { font-weight: 700; text-align: right; color: var(--ca-text); }
.ca-kv .ca-kv-sub { display: block; font-size: 11px; color: var(--ca-muted); font-weight: 600; margin-top: 1px; }
.ca-kv-list { margin-bottom: 14px; }
.ca-empty-soft { padding: 18px 0; text-align: center; color: var(--ca-muted); font-size: 12px; }

/* Apertura vigente */
.ca-open-card { background: var(--ca-card); border: 1px solid var(--ca-border); border-radius: 12px; box-shadow: var(--ca-shadow); margin-bottom: 16px; overflow: hidden; }
.ca-open-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 13px 18px; border-bottom: 1px solid var(--ca-border-soft); flex-wrap: wrap; }
.ca-open-head-left { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.ca-pill-green { display: inline-flex; align-items: center; gap: 6px; padding: 5px 11px; border-radius: 7px; background: #059669; color: #fff; font-size: 11.5px; font-weight: 800; line-height: 1.1; letter-spacing: .01em; }
.ca-pill-closed { display: inline-flex; align-items: center; gap: 6px; padding: 5px 11px; border-radius: 7px; background: #334155; color: #fff; font-size: 11.5px; font-weight: 800; line-height: 1.1; letter-spacing: .01em; }
.ca-pill-closed i { color: #fff; font-size: 10.5px; }
.ca-start-box { border: 1px solid var(--ca-border); border-radius: 10px; padding: 15px 20px 17px; text-align: center; min-width: 340px; max-width: 100%; background: var(--ca-card); box-shadow: 0 1px 2px rgba(15, 23, 42, .04); }
.ca-start-title { font-size: 14.5px; font-weight: 800; color: var(--ca-text); line-height: 1.2; }
.ca-start-sub { font-size: 11.5px; color: var(--ca-muted); margin: 4px 0 13px; line-height: 1.35; }
.ca-start-btns { display: flex; align-items: center; justify-content: center; gap: 8px; flex-wrap: wrap; }
.ca-start-btns .ca-btn { padding: 9px 16px; }
.ca-open-path { font-size: 12px; color: var(--ca-muted); font-weight: 600; }
.ca-open-expected { font-size: 12.5px; color: var(--ca-text-2); font-weight: 600; }
.ca-open-expected strong { color: var(--ca-text); font-weight: 800; }
.ca-open-info { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); border-bottom: 1px solid var(--ca-border-soft); }
.ca-oi { padding: 11px 18px; border-right: 1px solid var(--ca-border-soft); border-bottom: 1px solid var(--ca-border-soft); display: flex; align-items: center; justify-content: space-between; gap: 10px; font-size: 12px; min-width: 0; }
.ca-open-info .ca-oi:nth-child(3n) { border-right: none; }
.ca-open-info .ca-oi:nth-last-child(-n+3) { border-bottom: none; }
.ca-oi > span { color: var(--ca-muted); font-weight: 600; white-space: nowrap; }
.ca-oi > strong { color: var(--ca-text); font-weight: 800; text-align: right; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.ca-muted-inline { color: var(--ca-muted); font-weight: 600; }
.ca-open-summary { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 8px; padding: 13px 18px; border-bottom: 1px solid var(--ca-border-soft); }
.ca-open-summary > div { padding-left: 12px; border-left: 1px solid var(--ca-border-soft); min-width: 0; }
.ca-open-summary > div:first-child { padding-left: 0; border-left: none; }
.ca-os-label { font-size: 10.5px; font-weight: 700; color: var(--ca-text-2); margin-bottom: 3px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.ca-os-val { font-size: 13px; font-weight: 800; color: var(--ca-text); white-space: nowrap; }
.ca-open-actions { display: flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 18px; flex-wrap: wrap; }
.ca-open-actions .ca-btn { padding: 10px 18px; }
.ca-note-lock { margin: 0 18px 16px; padding: 10px 12px; border-radius: 8px; background: var(--ca-amber-soft); border: 1px solid #fde68a; color: var(--ca-amber); font-size: 12px; line-height: 1.4; display: flex; gap: 8px; align-items: flex-start; }

/* Alertas internas */
.ca-alert { display: flex; align-items: flex-start; gap: 9px; padding: 11px 14px; border-radius: 10px; font-size: 12.5px; line-height: 1.45; margin-bottom: 14px; border: 1px solid transparent; }
.ca-alert a { font-weight: 800; text-decoration: underline; }
.ca-alert-amber { background: var(--ca-amber-soft); border-color: #fde68a; color: var(--ca-amber); }
.ca-alert-blue { background: var(--ca-blue-soft); border-color: #bfdbfe; color: #0369a1; }
.ca-alert-red { background: var(--ca-red-soft); border-color: #fecaca; color: #b91c1c; }
.ca-alert-green { background: var(--ca-green-soft); border-color: #a7f3d0; color: #047857; }

/* Movimientos */
.ca-mov-card .ca-mov-head { padding: 16px 18px 12px; margin-bottom: 0; align-items: center; }
.ca-mov-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 11px 18px; border-top: 1px solid var(--ca-border-soft); }
.ca-mov-left { display: flex; align-items: center; gap: 10px; min-width: 0; }
.ca-mov-ico { width: 30px; height: 30px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; flex-shrink: 0; }
.ca-mov-ico.in { background: var(--ca-green-soft); color: var(--ca-green); }
.ca-mov-ico.out { background: var(--ca-red-soft); color: var(--ca-red); }
.ca-mov-title { font-size: 12.5px; font-weight: 700; color: var(--ca-text); }
.ca-mov-meta { font-size: 11px; color: var(--ca-muted); margin-top: 1px; }
.ca-mov-amount { font-size: 13px; font-weight: 800; white-space: nowrap; }
.ca-mov-right { display: flex; align-items: center; gap: 10px; }
.ca-empty { padding: 22px 18px; text-align: center; font-size: 12.5px; color: var(--ca-muted); border-top: 1px solid var(--ca-border-soft); }

/* Tablas */
.ca-table-head { padding: 15px 18px 11px; margin-bottom: 0; align-items: center; }
.ca-table-wrap { overflow-x: auto; }
.ca-table { width: 100%; border-collapse: collapse; font-size: 12.5px; }
.ca-table thead th { background: var(--ca-soft); color: var(--ca-muted); font-size: 10px; font-weight: 800; letter-spacing: .05em; text-transform: uppercase; text-align: left; padding: 9px 14px; border-top: 1px solid var(--ca-border-soft); border-bottom: 1px solid var(--ca-border-soft); white-space: nowrap; }
.ca-table tbody td { padding: 10px 14px; border-bottom: 1px solid var(--ca-border-soft); vertical-align: middle; color: var(--ca-text); }
.ca-table tbody tr:last-child td { border-bottom: none; }
.ca-table tbody tr:hover { background: var(--ca-soft); }
.ca-table tbody tr.ca-row-new { background: #f0f9ff; box-shadow: inset 3px 0 0 #0284c7; }
.ca-table tbody tr.ca-row-new:hover { background: #e0f2fe; }
.ca-strong { font-weight: 800; color: var(--ca-text); }
.ca-right { text-align: right; }
.ca-center { text-align: center; }
.ca-sub { font-size: 11px; color: var(--ca-muted); line-height: 1.35; margin-top: 1px; }
.ca-green { color: var(--ca-green); }
.ca-red { color: var(--ca-red); }
.ca-blue { color: var(--ca-blue); }
.ca-muted { color: var(--ca-muted); }
.ca-badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 8px; border-radius: 999px; font-size: 10.5px; font-weight: 800; white-space: nowrap; }
.ca-badge-green { background: var(--ca-green-soft); color: var(--ca-green); }
.ca-badge-red { background: var(--ca-red-soft); color: var(--ca-red); }
.ca-badge-blue { background: var(--ca-blue-soft); color: var(--ca-blue); }
.ca-badge-slate { background: #f1f5f9; color: #475569; }
.ca-toolbar-filters { display: flex; align-items: flex-end; gap: 10px; flex-wrap: wrap; padding: 14px 18px; border-bottom: 1px solid var(--ca-border-soft); }
.ca-toolbar-filters .ca-field { margin-bottom: 0; }
.ca-pager { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 12px 16px; border-top: 1px solid var(--ca-border-soft); font-size: 12px; color: var(--ca-muted); flex-wrap: wrap; }
.ca-pager-links { display: flex; gap: 8px; align-items: center; }
.ca-pager a { color: var(--ca-blue); font-weight: 700; text-decoration: none; padding: 5px 9px; border: 1px solid var(--ca-border); border-radius: 7px; background: var(--ca-card); }
.ca-pager a:hover { background: var(--ca-soft); }
.ca-pager span.is-disabled { color: var(--ca-muted-2); padding: 5px 9px; border: 1px solid var(--ca-border-soft); border-radius: 7px; }

/* Formulario Realizar Corte */
.ca-form-card { background: var(--ca-card); border: 1px solid var(--ca-border); border-radius: 12px; box-shadow: var(--ca-shadow); overflow: hidden; margin-bottom: 16px; }
.ca-form-card-head { background: linear-gradient(90deg, #0369a1 0%, #0284c7 55%, #0ea5e9 100%); color: #fff; padding: 11px 18px; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; font-size: 13px; font-weight: 800; }
.ca-form-card-title { display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 800; color: #fff; }
.ca-form-card-title i { font-size: 12px; opacity: .9; }
.ca-form-card-meta { font-size: 11.5px; font-weight: 600; color: rgba(255, 255, 255, .88); }
.ca-form-body { padding: 16px 18px 18px; }
.ca-form-top { display: grid; grid-template-columns: 1.15fr 1fr; gap: 16px; margin-bottom: 14px; }
.ca-form-top .ca-field { margin-bottom: 0; }
.ca-form-cols { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; align-items: start; }
.ca-form-right { display: flex; flex-direction: column; gap: 12px; }
.ca-panel { border: 1px solid var(--ca-border); border-radius: 10px; overflow: hidden; background: var(--ca-card); }
.ca-panel-head { background: linear-gradient(90deg, #0369a1, #2f6bf0); color: #fff; padding: 8px 12px; font-size: 11.5px; font-weight: 800; letter-spacing: .01em; }
.ca-mini-table { width: 100%; border-collapse: collapse; font-size: 12px; }
.ca-mini-table th { padding: 7px 12px 6px; font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: .04em; color: var(--ca-muted); text-align: right; border-bottom: 1px solid var(--ca-border-soft); background: var(--ca-card); }
.ca-mini-table th:first-child, .ca-mini-table td:first-child { text-align: left; }
.ca-mini-table td { padding: 7px 12px; text-align: right; border-bottom: 1px solid var(--ca-border-soft); color: var(--ca-text); font-weight: 500; }
.ca-mini-table tbody tr:last-child td { border-bottom: none; }
.ca-mini-table tr.ca-total-row td { font-weight: 800; border-top: 1px solid var(--ca-border); background: var(--ca-soft); }
.ca-total-table { width: 100%; border-collapse: collapse; font-size: 12.5px; }
.ca-total-table td { padding: 9px 18px; border-bottom: 1px solid var(--ca-border-soft); color: var(--ca-text); }
.ca-total-table tbody tr:last-child td { border-bottom: none; }
.ca-total-table td:first-child { color: var(--ca-text-2); font-weight: 600; }
.ca-total-table td.ca-right { font-weight: 700; text-align: right; }
.ca-total-table tr.ca-eff-row td { padding-top: 12px; padding-bottom: 12px; background: var(--ca-soft); }
.ca-total-table td.ca-eff-cell-left { color: var(--ca-text); }
.ca-cash-wrap { display: inline-flex; align-items: center; gap: 6px; justify-content: flex-end; }
.ca-cash-wrap > span { font-weight: 700; color: var(--ca-muted); font-size: 12px; }
.ca-cash-input { width: 150px; height: 36px; border: 1px solid var(--ca-border); border-radius: 8px; background: var(--ca-card); color: var(--ca-text); text-align: right; padding: 0 10px; font-size: 13.5px; font-weight: 800; font-family: inherit; outline: none; }
.ca-cash-input:focus { border-color: #93c5fd; box-shadow: 0 0 0 3px rgba(59, 130, 246, .12); }
.ca-cash-input[readonly] { background: #f1f5f9; color: var(--ca-muted); }
.ca-form-footer { display: flex; align-items: center; gap: 12px; padding: 12px 18px; border-top: 1px solid var(--ca-border-soft); flex-wrap: wrap; background: var(--ca-card); }
.ca-obs { flex: 1; min-width: 220px; height: 36px; font-weight: 500; font-size: 12.5px; }
.ca-dif { font-size: 12px; font-weight: 800; color: var(--ca-text-2); white-space: nowrap; }
.ca-dif strong { font-size: 12.5px; margin-left: 3px; }
.ca-footer-btns { display: flex; align-items: center; gap: 8px; margin-left: auto; }

/* Modales */
.ca-modal-backdrop { position: fixed; inset: 0; background: rgba(15, 23, 42, .55); z-index: 9999; display: flex; align-items: center; justify-content: center; padding: 16px; overflow-y: auto; }
.ca-dialog { background: var(--ca-card); color: var(--ca-text); border: 1px solid var(--ca-border); border-radius: 14px; width: 100%; max-width: 460px; box-shadow: var(--ca-shadow-lg); overflow: hidden; animation: caPop .18s ease-out; }
.ca-dialog-sm { max-width: 520px; }
@keyframes caPop { from { transform: translateY(6px) scale(.98); opacity: 0; } to { transform: translateY(0) scale(1); opacity: 1; } }
.ca-dialog-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 14px 18px; border-bottom: 1px solid var(--ca-border-soft); }
.ca-dialog-head h3 { margin: 0; font-size: 14.5px; font-weight: 800; color: var(--ca-text); }
.ca-dialog-close { border: none; background: transparent; color: var(--ca-muted); font-size: 20px; line-height: 1; cursor: pointer; padding: 2px 4px; }
.ca-dialog-close:hover { color: var(--ca-text); }
.ca-dialog-body { padding: 16px 18px; }
.ca-dialog-foot { display: flex; align-items: center; justify-content: flex-end; gap: 8px; padding: 12px 18px; border-top: 1px solid var(--ca-border-soft); background: var(--ca-soft); }
.ca-denoms-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px 14px; }
.ca-denom { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
.ca-denom label { font-size: 12px; font-weight: 700; color: var(--ca-text-2); white-space: nowrap; margin: 0; }
.ca-denom .ca-input { width: 96px; height: 36px; text-align: right; padding: 0 9px; }
.ca-denom-total { margin-top: 14px; padding-top: 12px; border-top: 1px solid var(--ca-border-soft); display: flex; justify-content: space-between; align-items: center; font-size: 13px; font-weight: 700; color: var(--ca-text-2); }
.ca-denom-total strong { font-size: 16px; font-weight: 800; color: var(--ca-green); }

/* Toast flash */
#flash-msg { position: fixed; right: 22px; bottom: 22px; left: auto; top: auto; z-index: 9998; max-width: 430px; margin: 0; border-radius: 12px; padding: 12px 16px; background: #0f766e; color: #fff; border: none; box-shadow: 0 12px 30px rgba(0, 0, 0, .28); display: flex; align-items: center; gap: 12px; font-size: 12.5px; font-weight: 700; animation: caSlideUp .25s ease-out; }
#flash-msg.alert-error, #flash-msg.alert-danger { background: #b91c1c; }
#flash-msg > span, #flash-msg button { color: #fff !important; }
#flash-msg > span i { color: #6ee7b7 !important; }
@keyframes caSlideUp { from { transform: translateY(10px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
.ca-local-toast { position: fixed; right: 22px; bottom: 22px; z-index: 10001; max-width: 380px; background: #0f766e; color: #fff; border-radius: 10px; padding: 11px 16px; font-size: 12.5px; font-weight: 700; box-shadow: 0 12px 30px rgba(0, 0, 0, .28); display: none; }
.ca-local-toast.is-error { background: #b91c1c; }

/* Responsive */
@media (max-width: 1080px) {
  .ca-grid-2 { grid-template-columns: 1fr; }
  .ca-open-summary { grid-template-columns: repeat(3, minmax(0, 1fr)); row-gap: 12px; }
  .ca-open-summary > div:nth-child(4) { padding-left: 0; border-left: none; }
}
@media (max-width: 820px) {
  .ca-tabs { margin-left: 0; width: 100%; }
  .ca-open-info { grid-template-columns: 1fr; }
  .ca-oi { border-right: none; border-bottom: 1px solid var(--ca-border-soft) !important; }
  .ca-open-info .ca-oi:last-child { border-bottom: none !important; }
  .ca-form-top, .ca-form-cols, .ca-field-row { grid-template-columns: 1fr; }
  .ca-open-summary { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .ca-open-summary > div { padding-left: 0; border-left: none; }
  .ca-select-suc, .ca-select-caja { max-width: none; flex: 1 1 180px; }
  .ca-footer-btns { margin-left: 0; width: 100%; justify-content: flex-end; }
}

/* ═══════════════════════════════════════════════════════════
   Modo oscuro (adaptación del tema claro azul)
   ═══════════════════════════════════════════════════════════ */
body.dark-mode .ca-wrap,
body.monochrome-mode .ca-wrap {
  --ca-card: #1a1e29;
  --ca-border: #2c3244;
  --ca-border-soft: #262c3b;
  --ca-text: #f1f5f9;
  --ca-text-2: #cbd5e1;
  --ca-muted: #94a3b8;
  --ca-muted-2: #64748b;
  --ca-soft: #151a25;
  --ca-blue: #60a5fa;
  --ca-blue-dk: #0ea5e9;
  --ca-blue-soft: #172b47;
  --ca-green: #34d399;
  --ca-green-soft: #0f2f26;
  --ca-red: #f87171;
  --ca-red-soft: #3b1a1a;
  --ca-amber: #fbbf24;
  --ca-amber-soft: #2e2612;
  --ca-shadow: 0 1px 2px rgba(0, 0, 0, .25);
}
body.dark-mode .ca-wrap span, body.dark-mode .ca-wrap p, body.dark-mode .ca-wrap label, body.dark-mode .ca-wrap div,
body.dark-mode .ca-wrap td, body.dark-mode .ca-wrap th, body.dark-mode .ca-wrap a, body.dark-mode .ca-wrap strong,
body.monochrome-mode .ca-wrap span, body.monochrome-mode .ca-wrap p, body.monochrome-mode .ca-wrap label, body.monochrome-mode .ca-wrap div,
body.monochrome-mode .ca-wrap td, body.monochrome-mode .ca-wrap th, body.monochrome-mode .ca-wrap a, body.monochrome-mode .ca-wrap strong {
  color: inherit;
}
body.dark-mode .ca-wrap .ca-green, body.monochrome-mode .ca-wrap .ca-green { color: var(--ca-green); }
body.dark-mode .ca-wrap .ca-red, body.monochrome-mode .ca-wrap .ca-red { color: var(--ca-red); }
body.dark-mode .ca-wrap .ca-blue, body.monochrome-mode .ca-wrap .ca-blue { color: var(--ca-blue); }
body.dark-mode .ca-wrap .ca-muted, body.monochrome-mode .ca-wrap .ca-muted { color: var(--ca-muted); }
body.dark-mode .ca-wrap .ca-link, body.monochrome-mode .ca-wrap .ca-link,
body.dark-mode .ca-wrap .ca-back, body.monochrome-mode .ca-wrap .ca-back { color: var(--ca-blue); }
body.dark-mode .ca-wrap .ca-tabs, body.monochrome-mode .ca-wrap .ca-tabs { background: #111622; }
body.dark-mode .ca-wrap .ca-tab, body.monochrome-mode .ca-wrap .ca-tab { color: var(--ca-muted); }
body.dark-mode .ca-wrap .ca-tab.active, body.monochrome-mode .ca-wrap .ca-tab.active { background: #242938; color: #fff; }
body.dark-mode .ca-wrap .ca-chip, body.monochrome-mode .ca-wrap .ca-chip { background: var(--ca-card); color: var(--ca-text-2); border-color: var(--ca-border); }
body.dark-mode .ca-wrap .ca-chip.active, body.monochrome-mode .ca-wrap .ca-chip.active { background: #0ea5e9; border-color: #0ea5e9; color: #fff; }
body.dark-mode .ca-wrap .ca-input, body.monochrome-mode .ca-wrap .ca-input,
body.dark-mode .ca-wrap .ca-select, body.monochrome-mode .ca-wrap .ca-select,
body.dark-mode .ca-wrap .ca-cash-input, body.monochrome-mode .ca-wrap .ca-cash-input {
  background-color: var(--ca-soft) !important;
  color: var(--ca-text) !important;
  border-color: var(--ca-border) !important;
}
body.dark-mode .ca-wrap select.ca-input, body.monochrome-mode .ca-wrap select.ca-input,
body.dark-mode .ca-wrap .ca-select, body.monochrome-mode .ca-wrap .ca-select {
  background-image: url("data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E") !important;
  background-repeat: no-repeat !important;
  background-position: right 12px center !important;
}
body.dark-mode .ca-wrap .ca-cash-input[readonly], body.monochrome-mode .ca-wrap .ca-cash-input[readonly] { opacity: .75; }
body.dark-mode .ca-wrap .ca-btn-ghost, body.monochrome-mode .ca-wrap .ca-btn-ghost { background: var(--ca-card); color: var(--ca-text-2); border-color: var(--ca-border); }
body.dark-mode .ca-wrap .ca-btn-ghost:hover, body.monochrome-mode .ca-wrap .ca-btn-ghost:hover { background: #242938; color: #fff; }
body.dark-mode .ca-wrap .ca-card-head h3, body.monochrome-mode .ca-wrap .ca-card-head h3,
body.dark-mode .ca-wrap .ca-title, body.monochrome-mode .ca-wrap .ca-title,
body.dark-mode .ca-wrap .ca-strong, body.monochrome-mode .ca-wrap .ca-strong { color: var(--ca-text) !important; }
body.dark-mode .ca-wrap .ca-pill-green, body.monochrome-mode .ca-wrap .ca-pill-green { color: #fff; }
body.dark-mode .ca-wrap .ca-pill-green i, body.monochrome-mode .ca-wrap .ca-pill-green i { color: #fff; }
body.dark-mode .ca-wrap .ca-form-card-head span, body.monochrome-mode .ca-wrap .ca-form-card-head span,
body.dark-mode .ca-wrap .ca-panel-head, body.monochrome-mode .ca-wrap .ca-panel-head { color: #fff !important; }
body.dark-mode .ca-wrap .ca-btn-head, body.monochrome-mode .ca-wrap .ca-btn-head { color: #fff !important; }
body.dark-mode .ca-wrap .ca-btn-primary, body.dark-mode .ca-wrap .ca-btn-blue,
body.dark-mode .ca-wrap .ca-btn-green, body.dark-mode .ca-wrap .ca-btn-red,
body.monochrome-mode .ca-wrap .ca-btn-primary, body.monochrome-mode .ca-wrap .ca-btn-blue,
body.monochrome-mode .ca-wrap .ca-btn-green, body.monochrome-mode .ca-wrap .ca-btn-red { color: #fff; }
body.dark-mode .ca-wrap .ca-alert-blue, body.monochrome-mode .ca-wrap .ca-alert-blue { color: #93c5fd; }
body.dark-mode .ca-wrap .ca-alert-green, body.monochrome-mode .ca-wrap .ca-alert-green { color: #6ee7b7; }
body.dark-mode .ca-wrap .ca-alert-red, body.monochrome-mode .ca-wrap .ca-alert-red { color: #fca5a5; }
body.dark-mode .ca-wrap .ca-alert-amber, body.monochrome-mode .ca-wrap .ca-alert-amber { color: #fcd34d; }
body.dark-mode .ca-wrap .ca-note-lock, body.monochrome-mode .ca-wrap .ca-note-lock { border-color: #634d17; }
body.dark-mode .ca-wrap .ca-badge-slate, body.monochrome-mode .ca-wrap .ca-badge-slate { background: #242938; color: #cbd5e1; }
body.dark-mode .ca-wrap .ca-table tbody tr.ca-row-new, body.monochrome-mode .ca-wrap .ca-table tbody tr.ca-row-new { background: rgba(37, 99, 235, .22); }
body.dark-mode .ca-wrap .ca-table tbody tr.ca-row-new:hover, body.monochrome-mode .ca-wrap .ca-table tbody tr.ca-row-new:hover { background: rgba(37, 99, 235, .30); }
body.dark-mode .ca-wrap .ca-total-table tr.ca-eff-row td, body.monochrome-mode .ca-wrap .ca-total-table tr.ca-eff-row td { background: #151a25; }
body.dark-mode .ca-wrap .ca-dialog-foot, body.monochrome-mode .ca-wrap .ca-dialog-foot { background: #151a25; }
body.dark-mode .ca-wrap .ca-dialog-close, body.monochrome-mode .ca-wrap .ca-dialog-close { color: #94a3b8; }
</style>
