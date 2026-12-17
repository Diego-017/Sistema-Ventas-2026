<style>
  .vta-det-card {
    background:#ffffff; color:#0f172a; border-radius:16px; width:100%; max-width:740px;
    border:1px solid #e2e8f0; box-shadow:0 24px 60px rgba(0,0,0,0.35); overflow:hidden;
  }
  html.dark-mode .vta-det-card, body.dark-mode .vta-det-card {
    background:#111827; color:#f1f5f9; border-color:#1f2937;
  }
  .modal-overlay.modal-slide-up > .vta-det-card {
    transform: translateY(110vh);
    transition: transform .36s cubic-bezier(.22,1,.36,1);
    will-change: transform;
  }
  .modal-overlay.modal-slide-up.visible > .vta-det-card {
    transform: translateY(0);
  }
  @media (prefers-reduced-motion: reduce) {
    .modal-overlay.modal-slide-up > .vta-det-card { transition: none !important; }
  }
  .vta-det-head {
    padding:18px 22px 14px; border-bottom:1px solid #e2e8f0;
    display:flex; justify-content:space-between; align-items:flex-start; gap:14px;
  }
  html.dark-mode .vta-det-head, body.dark-mode .vta-det-head { border-color:#1f2937; }
  .vta-det-logo {
    border:1px solid #e2e8f0; border-radius:10px; padding:6px 12px; background:#fff;
    display:flex; align-items:center; justify-content:center; min-height:46px;
  }
  .vta-det-logo img { max-height:36px; max-width:130px; object-fit:contain; }
  .vta-det-dte {
    padding:10px 22px; background:#f8fafc; border-bottom:1px solid #e2e8f0;
    font-size:11.5px; color:#475569; line-height:1.55;
  }
  html.dark-mode .vta-det-dte, body.dark-mode .vta-det-dte {
    background:#0f172a; border-color:#1f2937; color:#94a3b8;
  }
  .vta-det-parties {
    display:grid; grid-template-columns:1fr 1fr; gap:18px; padding:14px 22px; border-bottom:1px solid #e2e8f0;
  }
  html.dark-mode .vta-det-parties, body.dark-mode .vta-det-parties { border-color:#1f2937; }
  @media (max-width:640px) { .vta-det-parties { grid-template-columns:1fr; } }
  .vta-det-table-wrap {
    border:1px solid #e2e8f0; border-radius:10px; overflow:hidden; margin-bottom:14px;
  }
  html.dark-mode .vta-det-table-wrap, body.dark-mode .vta-det-table-wrap { border-color:#1f2937; }
  .vta-det-table { width:100%; border-collapse:collapse; font-size:12.5px; }
  .vta-det-table th {
    background:#f8fafc; color:#64748b; font-size:10.5px; font-weight:800;
    text-transform:uppercase; padding:9px 12px; border-bottom:1px solid #e2e8f0; text-align:left;
  }
  html.dark-mode .vta-det-table th, body.dark-mode .vta-det-table th {
    background:#0f172a; color:#94a3b8; border-color:#1f2937;
  }
  .vta-det-table td { padding:10px 12px; border-bottom:1px solid #f1f5f9; }
  html.dark-mode .vta-det-table td, body.dark-mode .vta-det-table td { border-color:#1f2937; }
  .vta-det-table tr:last-child td { border-bottom:none; }
  .vta-det-actions {
    padding:14px 22px 18px; border-top:1px solid #e2e8f0; background:#f8fafc;
    display:flex; flex-wrap:wrap; align-items:center; gap:8px;
  }
  html.dark-mode .vta-det-actions, body.dark-mode .vta-det-actions {
    background:#0f172a; border-color:#1f2937;
  }
  .vta-det-btn {
    display:inline-flex; align-items:center; gap:6px; height:34px; padding:0 12px;
    border-radius:8px; border:1px solid #cbd5e1; background:#fff; color:#0f172a;
    font-size:12px; font-weight:700; cursor:pointer; text-decoration:none; transition:.15s;
  }
  .vta-det-btn:hover { background:#f1f5f9; }
  html.dark-mode .vta-det-btn, body.dark-mode .vta-det-btn {
    background:#1e293b; border-color:#334155; color:#f1f5f9;
  }
  .vta-det-btn-blue { background:#2563eb; border-color:#2563eb; color:#fff !important; }
  .vta-det-btn-blue:hover { background:#1d4ed8; }
  .vta-det-btn-green { color:#16a34a !important; border-color:#86efac; }
  .vta-det-btn-danger { color:#dc2626 !important; border-color:#fecaca; }
  .vta-det-btn-dark { background:#0f172a; border-color:#0f172a; color:#fff !important; }

  .vta-cmp-overlay {
    position:fixed; inset:0; z-index:100000;
    background:rgba(15, 23, 42, .88); backdrop-filter:blur(4px);
    display:none; flex-direction:column; align-items:center; padding:16px 18px 24px; overflow-y:auto;
  }
  .vta-cmp-overlay.open { display:flex; }
  .vta-cmp-bar {
    width:100%; max-width:960px; background:#0f172a; border:1px solid #334155; border-radius:12px;
    padding:10px 14px; display:flex; flex-direction:column; gap:10px;
    box-shadow:0 18px 40px rgba(0,0,0,.45); margin-bottom:18px;
  }
  .vta-cmp-row { display:flex; align-items:center; justify-content:space-between; gap:8px; flex-wrap:wrap; }
  .vta-cmp-btn {
    display:inline-flex; align-items:center; gap:6px; height:32px; padding:0 11px;
    border-radius:8px; border:1px solid #334155; background:#1e293b; color:#e2e8f0;
    font-size:12px; font-weight:700; cursor:pointer; text-decoration:none;
  }
  .vta-cmp-btn-blue { background:#2563eb; border-color:#2563eb; color:#fff; }
  .vta-cmp-frame {
    width:920px; max-width:100%; height:76vh; min-height:520px;
    background:#fff; border:none; border-radius:12px; box-shadow:0 24px 60px rgba(0,0,0,.55);
  }
</style>
