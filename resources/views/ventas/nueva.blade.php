@extends('layouts.main')

@section('title', 'Nueva Venta')

@section('content')

<style>
/* ============================================================
   DIGITALSPOS - NUEVA VENTA
   POS MODERNO + F2 FACTURACIÓN
   ============================================================ */

:root{
    --pos-dark:#18202b;
    --pos-blue:#2563d4;
    --pos-blue-light:#eef4ff;
    --pos-green:#079455;
    --pos-orange:#e88719;
    --pos-red:#d9534f;
    --pos-border:#dfe6ef;
    --pos-bg:#f5f7fb;
    --pos-text:#1f2937;
    --pos-muted:#64748b;
}

/* ============================================================
   BASE
   ============================================================ */

.pos-page{
    background:var(--pos-bg);
    min-height:calc(100vh - 60px);
    padding:18px 22px 24px;
    color:var(--pos-text);
}

.pos-page *{
    box-sizing:border-box;
}

/* ============================================================
   CABECERA
   ============================================================ */

.pos-header{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:15px;
    margin-bottom:14px;
}

.pos-title{
    display:flex;
    align-items:center;
    gap:10px;
    margin:0;
    font-size:22px;
    font-weight:800;
    color:#18243a;
}

.pos-title-icon{
    font-size:22px;
}

.pos-top-actions{
    display:flex;
    gap:8px;
    flex-wrap:wrap;
    justify-content:flex-end;
}

.pos-action{
    height:36px;
    min-width:112px;
    border:1px solid #cbd5e1;
    background:#fff;
    border-radius:6px;
    font-size:12px;
    font-weight:800;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:6px;
    transition:.18s ease;
    text-decoration:none!important;
    cursor:pointer;
}

.pos-action:hover{
    transform:translateY(-1px);
    box-shadow:0 4px 10px rgba(15,23,42,.10);
}

.pos-action-f2{
    background:#eef4ff;
    border-color:#9ab8f0;
    color:#1554b3;
}

.pos-action-f8{
    background:#edfff5;
    border-color:#91d7b3;
    color:#16834c;
}

.pos-action-f6{
    background:#fff1f3;
    border-color:#efb0ba;
    color:#b33a49;
}

.pos-action-f4{
    background:#fff;
    border-color:#b9c2cf;
    color:#475569;
}

/* ============================================================
   GRID PRINCIPAL
   ============================================================ */

.pos-grid{
    display:grid;
    grid-template-columns:minmax(0,1fr) 330px;
    gap:14px;
    align-items:start;
}

.pos-left{
    min-width:0;
}

.pos-card{
    background:#fff;
    border:1px solid var(--pos-border);
    border-radius:8px;
    box-shadow:0 2px 8px rgba(15,23,42,.035);
    overflow:visible;
}

.pos-card-body{
    padding:14px;
}

.pos-search-card{
    margin-bottom:12px;
}

/* ============================================================
   BUSCADOR
   ============================================================ */

.pos-search-grid{
    display:grid;
    grid-template-columns:minmax(0,1fr) 190px;
    gap:14px;
    align-items:end;
}

.pos-label{
    display:block;
    margin-bottom:6px;
    font-size:11px;
    font-weight:800;
    color:#4b5563;
}

.pos-search-wrap{
    position:relative;
}

.pos-search-icon{
    position:absolute;
    left:12px;
    top:50%;
    transform:translateY(-50%);
    font-size:15px;
    color:#64748b;
    z-index:2;
}

#searchProducto{
    height:40px;
    border:1px solid #cbd5e1;
    border-radius:6px;
    padding-left:36px;
    font-size:12px;
    box-shadow:none;
}

#searchProducto:focus{
    border-color:#4c83e5;
    box-shadow:0 0 0 3px rgba(76,131,229,.12);
}

.pos-search-results{
    position:absolute;
    left:0;
    right:0;
    top:44px;
    background:#fff;
    border:1px solid #dbe2ea;
    border-radius:6px;
    box-shadow:0 10px 25px rgba(15,23,42,.14);
    z-index:1000;
    overflow:hidden;
}

.pos-search-results:empty{
    display:none;
}

.search-item{
    padding:10px 12px;
    border-bottom:1px solid #eef2f7;
    font-size:12px;
    cursor:pointer;
}

.search-item:last-child{
    border-bottom:0;
}

.search-item:hover{
    background:#f5f8ff;
}

.pos-select{
    height:40px!important;
    border:1px solid #cbd5e1!important;
    border-radius:6px!important;
    font-size:12px!important;
}

/* ---------- Select con búsqueda: Tipo impresión ---------- */

.pos-ss{
    position:relative;
    width:100%;
}

.pos-ss-toggle{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:8px;
    width:100%;
    height:40px;
    padding:0 12px;
    border:1px solid #cbd5e1;
    border-radius:6px;
    background:#fff;
    color:#1f2937;
    font-family:inherit;
    font-size:12px;
    font-weight:600;
    text-align:left;
    cursor:pointer;
    outline:none;
    transition:border-color .15s ease, box-shadow .15s ease;
}

.pos-ss-toggle:hover{
    border-color:#94a3b8;
}

.pos-ss-toggle:focus-visible,
.pos-ss.is-open .pos-ss-toggle{
    border-color:#4c83e5;
    box-shadow:0 0 0 3px rgba(76,131,229,.12);
}

.pos-ss-toggle > span{
    overflow:hidden;
    text-overflow:ellipsis;
    white-space:nowrap;
}

.pos-ss-toggle > i{
    flex:0 0 auto;
    font-size:10px;
    color:#64748b;
    transition:transform .15s ease;
}

.pos-ss.is-open .pos-ss-toggle > i{
    transform:rotate(180deg);
}

.pos-ss-drop{
    position:absolute;
    top:calc(100% + 4px);
    right:0;
    left:auto;
    min-width:250px;
    max-width:calc(100vw - 24px);
    z-index:1200;
    background:#fff;
    border:1px solid #d7dee8;
    border-radius:6px;
    box-shadow:0 12px 28px rgba(15,23,42,.16);
    font-family:inherit;
}

.pos-ss-drop[hidden]{
    display:none;
}

.pos-ss-search{
    padding:8px 8px 6px;
}

.pos-ss-search input{
    display:block;
    width:100%;
    height:38px;
    padding:0 12px;
    border:1px solid #cbd5e1;
    border-radius:5px;
    background:#fff;
    color:#1f2937;
    font-family:inherit;
    font-size:13px;
    font-weight:500;
    outline:none;
    transition:border-color .15s ease, box-shadow .15s ease;
}

.pos-ss-search input:focus,
.pos-ss.is-open .pos-ss-search input{
    border-color:#3b82f6;
    box-shadow:0 0 0 3px rgba(59,130,246,.20);
}

.pos-ss-list{
    list-style:none;
    margin:0;
    padding:0 0 4px;
    max-height:220px;
    overflow-y:auto;
}

.pos-ss-opt{
    padding:9px 12px;
    color:#334155;
    font-size:12.5px;
    font-weight:500;
    line-height:1.25;
    white-space:nowrap;
    cursor:pointer;
    user-select:none;
}

.pos-ss-opt.is-active{
    background:#0d6efd;
    color:#ffffff;
}

.pos-ss-opt[hidden]{
    display:none;
}

.pos-ss-empty{
    padding:10px 12px 12px;
    color:#64748b;
    font-size:12px;
    text-align:center;
}

.pos-ss-empty[hidden]{
    display:none;
}

body.dark-mode .pos-ss-toggle,
body.monochrome-mode .pos-ss-toggle,
html.dark-mode .pos-ss-toggle,
body.dark-mode .pos-ss-drop,
body.monochrome-mode .pos-ss-drop,
html.dark-mode .pos-ss-drop,
body.dark-mode .pos-ss-search input,
body.monochrome-mode .pos-ss-search input,
html.dark-mode .pos-ss-search input{
    background:#242938 !important;
    border-color:#384156 !important;
    color:#ffffff !important;
}

body.dark-mode .pos-ss-opt,
body.monochrome-mode .pos-ss-opt,
html.dark-mode .pos-ss-opt{
    color:#cbd5e1;
}

body.dark-mode .pos-ss-opt.is-active,
body.monochrome-mode .pos-ss-opt.is-active,
html.dark-mode .pos-ss-opt.is-active{
    background:#2563eb;
    color:#ffffff;
}

body.dark-mode .pos-ss-empty,
body.monochrome-mode .pos-ss-empty,
html.dark-mode .pos-ss-empty{
    color:#94a3b8;
}

body.dark-mode .pos-ss.is-open .pos-ss-search input,
body.monochrome-mode .pos-ss.is-open .pos-ss-search input,
html.dark-mode .pos-ss.is-open .pos-ss-search input{
    border-color:#38bdf8 !important;
    box-shadow:0 0 0 3px rgba(56,189,248,.22) !important;
}

/* ============================================================
   TABLA
   ============================================================ */

.pos-table-card{
    margin-bottom:12px;
    overflow:hidden;
}

.pos-table-wrap{
    overflow-x:auto;
}

.table-pos{
    width:100%;
    border-collapse:collapse;
    margin:0;
    min-width:900px;
}

.table-pos thead th{
    background:var(--pos-dark);
    color:#fff;
    border:0;
    padding:9px 7px;
    font-size:10px;
    font-weight:800;
    white-space:nowrap;
    text-align:center;
}

.table-pos tbody td{
    padding:9px 7px;
    border-bottom:1px solid #edf1f5;
    vertical-align:middle;
    font-size:11px;
    color:#263244;
    background:#fff;
    text-align:center;
}

.table-pos tbody tr:hover td{
    background:#fbfdff;
}

.product-img{
    width:34px;
    height:34px;
    object-fit:cover;
    border-radius:5px;
    border:1px solid #e2e8f0;
    background:#f8fafc;
}

.product-name{
    font-weight:700;
    color:#172033;
    line-height:1.15;
}

.product-category{
    font-size:10px;
    color:#334155;
}

.stock-value{
    font-weight:700;
    color:#475569;
}

.qty-control{
    display:inline-flex;
    height:27px;
    border:1px solid #d5dde7;
    border-radius:5px;
    overflow:hidden;
    background:#fff;
}

.qty-btn{
    width:27px;
    border:0;
    background:#f8fafc;
    color:#334155;
    font-weight:800;
    cursor:pointer;
}

.qty-btn:hover{
    background:#edf2f7;
}

.qty-input{
    width:32px;
    border:0;
    border-left:1px solid #e5eaf0;
    border-right:1px solid #e5eaf0;
    text-align:center;
    font-size:11px;
    background:#fff;
}

.price-cell{
    white-space:nowrap;
}

.discount-control{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:4px;
}

.discount-input{
    width:58px;
    height:26px;
    border:1px solid #d5dde7;
    border-radius:4px;
    text-align:center;
    font-size:10px;
}

.discount-type{
    height:26px;
    border:1px solid #d5dde7;
    border-radius:4px;
    font-size:10px;
    background:#fff;
}

.subtotal{
    font-weight:800;
    white-space:nowrap;
}

.action-icon{
    width:28px;
    height:28px;
    padding:0!important;
    border-radius:5px!important;
    display:inline-flex!important;
    align-items:center;
    justify-content:center;
}

.pos-table-total{
    height:40px;
    display:flex;
    justify-content:flex-end;
    align-items:center;
    padding:0 13px;
    background:#fff;
    border-top:1px solid #edf1f5;
    font-size:11px;
}

.pos-table-total strong{
    font-size:13px;
    color:#1e293b;
}

/* ============================================================
   CLIENTE + NOTAS
   ============================================================ */

.pos-bottom-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:12px;
}

.pos-section-title{
    font-size:12px;
    font-weight:800;
    color:#26364e;
    margin:0;
    padding:11px 13px;
    border-bottom:1px solid #edf1f5;
}

.pos-section-body{
    padding:12px 13px;
}

.pos-form-grid{
    display:grid;
    grid-template-columns:1.15fr .85fr;
    gap:10px;
}

.pos-form-group{
    margin-bottom:9px;
}

.pos-form-group:last-child{
    margin-bottom:0;
}

.pos-form-label{
    display:block;
    font-size:10px;
    color:#64748b;
    margin-bottom:4px;
    font-weight:700;
}

.pos-input{
    height:32px!important;
    padding:5px 9px!important;
    font-size:11px!important;
    border:1px solid #d5dde7!important;
    border-radius:5px!important;
    background:#fff;
}

.pos-input:focus{
    border-color:#4c83e5!important;
    box-shadow:0 0 0 2px rgba(76,131,229,.10)!important;
}

.pos-client-extra-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:10px;
}

.pos-client-editable{
    background:#fff!important;
}

.pos-note{
    height:88px!important;
    resize:none;
}

.pos-footer{
    display:grid;
    grid-template-columns:1fr 1fr;
    margin-top:12px;
    background:#fff;
    border:1px solid #e1e7ef;
    border-radius:6px;
    padding:10px 13px;
    font-size:10px;
    color:#64748b;
}

.pos-footer strong{
    color:#334155;
}

/* ============================================================
   RESUMEN
   ============================================================ */

.pos-right{
    min-width:0;
}

.pos-summary{
    background:#fff;
    border:1px solid #dfe6ef;
    border-radius:8px;
    box-shadow:0 3px 12px rgba(15,23,42,.06);
    overflow:hidden;
}

.pos-summary-title{
    font-size:14px;
    font-weight:800;
    color:#1e293b;
    padding:13px;
    border-bottom:1px solid #edf1f5;
}

.pos-stat-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:9px;
    padding:12px 13px 9px;
}

.pos-stat{
    min-height:61px;
    border:1px solid #d9e1ea;
    border-radius:6px;
    padding:8px 9px;
    display:flex;
    flex-direction:column;
    justify-content:center;
}

.pos-stat-label{
    font-size:9px;
    font-weight:800;
    text-transform:uppercase;
    color:#64748b;
    margin-bottom:3px;
}

.pos-stat-value{
    font-size:18px;
    font-weight:800;
}

.pos-stat.green{
    border-color:#72d2a3;
    background:#f7fffb;
}

.pos-stat.green .pos-stat-value{
    color:#079455;
}

.pos-stat.orange{
    border-color:#f3bd83;
    background:#fffaf4;
}

.pos-stat.orange .pos-stat-value{
    color:#e88719;
}

.pos-stat.blue{
    border-color:#9db9f7;
    background:#f8faff;
}

.pos-stat.blue .pos-stat-value{
    color:#2463d4;
}

.pos-stat.purple{
    border-color:#c5a6f4;
    background:#fbf8ff;
}

.pos-stat.purple .pos-stat-value{
    color:#7043d7;
}

.pos-summary-body{
    padding:0 13px 13px;
}

.pos-summary-line{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:10px;
    padding:7px 0;
    border-bottom:1px dashed #dfe5ed;
    font-size:11px;
}

.pos-summary-line span:last-child{
    font-weight:700;
}

.pos-total-line{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:14px 0 11px;
    border-top:1px solid #e5eaf0;
    margin-top:4px;
}

.pos-total-line span:first-child{
    font-size:15px;
    font-weight:800;
}

.pos-total-line span:last-child{
    font-size:20px;
    font-weight:900;
    color:#2463d4;
}

.pos-config-title{
    font-size:12px;
    font-weight:800;
    color:#26364e;
    margin:5px 0 10px;
    padding-top:10px;
    border-top:1px solid #edf1f5;
}

.pos-final-btn{
    width:100%;
    height:42px;
    border:0;
    border-radius:6px;
    background:#1b2432;
    color:#fff;
    font-size:12px;
    font-weight:800;
    cursor:pointer;
    margin-top:6px;
    transition:.18s ease;
}

.pos-final-btn:hover{
    background:#111827;
    transform:translateY(-1px);
}

/* ============================================================
   F2 - OVERLAY
   ============================================================ */

.modal-f2-fullscreen{
    position:fixed;
    inset:0;
    z-index:99999;
    display:none;
    align-items:flex-end;
    justify-content:center;
    background:rgba(10,18,32,.52);
    backdrop-filter:blur(3px);
    overflow:hidden;
}

/*
 * El panel entra DESDE ABAJO.
 */
.modal-f2-panel{
    width:100%;
    height:100vh;
    max-height:100vh;
    background:#fff;
    display:flex;
    flex-direction:column;
    transform:translateY(100%);
    opacity:0;
    box-shadow:0 -15px 50px rgba(0,0,0,.22);
}

.modal-f2-fullscreen.is-open .modal-f2-panel{
    animation:f2SlideUp .48s cubic-bezier(.18,.82,.25,1) forwards;
}

.modal-f2-fullscreen.is-closing .modal-f2-panel{
    animation:f2SlideDown .28s cubic-bezier(.55,.05,.68,.19) forwards;
}

@keyframes f2SlideUp{
    from{
        transform:translateY(100%);
        opacity:.6;
    }
    to{
        transform:translateY(0);
        opacity:1;
    }
}

@keyframes f2SlideDown{
    from{
        transform:translateY(0);
        opacity:1;
    }
    to{
        transform:translateY(100%);
        opacity:.6;
    }
}

/* ============================================================
   F2 HEADER
   ============================================================ */

.modal-f2-header{
    min-height:78px;
    padding:10px 22px;
    background:#f5f6f8;
    border-bottom:1px solid #e1e5eb;
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:15px;
    flex-shrink:0;
}

.modal-f2-title{
    color:#e05d26;
    font-weight:900;
    font-size:19px;
    letter-spacing:.4px;
    margin:0;
}

.modal-f2-breadcrumb{
    color:#94a3b8;
    font-size:11px;
    margin-top:2px;
}

.top-values-bar{
    display:flex;
    align-items:center;
    gap:6px;
}

.val-box{
    min-width:105px;
    padding:7px 10px;
    border-radius:5px;
    text-align:center;
    border:1px solid #dfe5eb;
    background:#fff;
}

.val-box small{
    display:block;
    color:#94a3b8;
    font-size:8px;
    font-weight:800;
}

.val-box span{
    font-weight:900;
    font-size:16px;
}

.val-box.green{
    background:#effff7;
    border-color:#b7efd5;
}

.val-box.green span{
    color:#079455;
}

.val-box.red{
    background:#fff5f3;
    border-color:#f6c4ba;
}

.val-box.red span{
    color:#e05d26;
}

.f2-close{
    width:40px;
    height:40px;
    border:1px solid #d7dee7;
    background:#fff;
    border-radius:7px;
    color:#64748b;
    font-size:24px;
    cursor:pointer;
    line-height:1;
    transition:.15s ease;
}

.f2-close:hover{
    background:#f1f5f9;
    color:#1e293b;
}

/* ============================================================
   F2 BODY
   ============================================================ */

.modal-f2-body{
    flex:1;
    min-height:0;
    display:grid;
    grid-template-columns:minmax(420px,.95fr) minmax(480px,1.05fr);
    gap:20px;
    padding:18px 22px 22px;
    background:#f5f6f8;
    overflow:auto;
}

/* ============================================================
   F2 IZQUIERDA - PAGOS
   ============================================================ */

.f2-payment-column{
    min-width:0;
}

.f2-total-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:10px;
}

.card-pay-cyan,
.card-pay-orange{
    min-height:108px;
    border-radius:6px;
    padding:18px 15px;
    text-align:center;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    box-shadow:0 2px 6px rgba(0,0,0,.06);
}

.card-pay-cyan{
    background:#d8f5f7;
    border:1px solid #a7e5e8;
    color:#159ca1;
}

.card-pay-cyan .f2-card-label,
.card-pay-orange .f2-card-label{
    display:block;
    font-size:10px;
    font-weight:800;
    letter-spacing:.4px;
    margin-bottom:5px;
    opacity:.8;
}

.card-pay-cyan .f2-money{
    font-size:32px;
    font-weight:900;
}

.card-pay-orange{
    background:#fff0d9;
    border:1px solid #f3ce9d;
    color:#d77c12;
}

.card-pay-orange .f2-money{
    font-size:32px;
    font-weight:900;
}

.f2-coin{
    font-size:23px;
    margin-bottom:2px;
}

/* ============================================================
   F2 CONTADO / CREDITO
   ============================================================ */

.toggle-contado-credito{
    display:flex;
    width:100%;
    margin-top:12px;
    margin-bottom:12px;
    border:1px solid #cbd5e1;
    border-radius:6px;
    overflow:hidden;
    background:#fff;
}

.btn-toggle-img2{
    flex:1;
    height:44px;
    padding:8px;
    text-align:center;
    font-weight:900;
    font-size:12px;
    background:#fff;
    color:#64748b;
    border:0;
    cursor:pointer;
    transition:.15s ease;
}

.btn-toggle-img2:first-child{
    border-right:1px solid #cbd5e1;
}

.btn-toggle-img2.active{
    background:#eef4ff;
    color:#2563d4;
    box-shadow:inset 0 -3px 0 #2563d4;
}

/* ============================================================
   F2 FORMULARIO DE PAGO
   ============================================================ */

.f2-payment-card{
    background:#fff;
    border:1px solid #dbe2ea;
    border-radius:7px;
    padding:15px;
    box-shadow:0 2px 6px rgba(0,0,0,.035);
}

.f2-payment-section{
    margin-bottom:13px;
}

.f2-payment-section:last-child{
    margin-bottom:0;
}

.f2-payment-label{
    display:block;
    font-size:11px;
    color:#596579;
    font-weight:900;
    margin-bottom:5px;
    text-transform:uppercase;
}

.f2-payment-input{
    width:100%;
    height:42px;
    border:1px solid #cbd5e1;
    border-radius:6px;
    padding:7px 11px;
    font-size:13px;
    outline:none;
}

.f2-payment-input:focus{
    border-color:#4c83e5;
    box-shadow:0 0 0 3px rgba(76,131,229,.10);
}

.f2-payment-input-small{
    height:37px;
    font-size:12px;
}

.f2-payment-row{
    display:grid;
    grid-template-columns:1fr 1.5fr;
    gap:7px;
}

/* ============================================================
   F2 DERECHA - VENTA
   ============================================================ */

.f2-sale-column{
    min-width:0;
    display:flex;
    flex-direction:column;
    min-height:0;
}

.f2-sale-header{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
    margin-bottom:10px;
}

.f2-sale-title{
    margin:0;
    color:#687386;
    font-size:13px;
    font-weight:900;
    text-transform:uppercase;
    letter-spacing:.3px;
}

.btn-finalizar-img2{
    background:#2457d6;
    color:#fff;
    border:0;
    font-weight:900;
    font-size:13px;
    padding:11px 22px;
    border-radius:5px;
    box-shadow:0 4px 10px rgba(37,87,214,.25);
    cursor:pointer;
    transition:.16s ease;
}

.btn-finalizar-img2:hover{
    background:#1946b7;
    transform:translateY(-1px);
}

.f2-sale-card{
    background:#fff;
    border:1px solid #dbe2ea;
    border-radius:7px;
    overflow:hidden;
    box-shadow:0 2px 6px rgba(0,0,0,.035);
}

.f2-sale-table-wrap{
    overflow:auto;
    max-height:calc(100vh - 180px);
}

.f2-sale-table{
    width:100%;
    border-collapse:collapse;
}

.f2-sale-table thead{
    background:#f8fafc;
}

.f2-sale-table th{
    padding:10px 12px;
    color:#687386;
    font-size:10px;
    font-weight:900;
    text-transform:uppercase;
    border-bottom:1px solid #e3e8ef;
    white-space:nowrap;
}

.f2-sale-table td{
    padding:12px;
    border-bottom:1px solid #edf1f5;
    font-size:12px;
    color:#334155;
}

.f2-sale-table tbody tr:last-child td{
    border-bottom:0;
}

.f2-sale-product{
    font-weight:800;
    color:#26364e;
}

.f2-sale-price{
    font-weight:700;
    color:#64748b;
}

.f2-delete{
    width:32px;
    height:32px;
    border:0;
    border-radius:6px;
    background:#fff0f1;
    color:#d9534f;
    cursor:pointer;
}

.f2-delete:hover{
    background:#ffe0e3;
}

/* ============================================================
   RESPONSIVE
   ============================================================ */

@media(max-width:1100px){

    .pos-grid{
        grid-template-columns:1fr;
    }

    .pos-right{
        order:2;
    }

    .pos-left{
        order:1;
    }

    .modal-f2-body{
        grid-template-columns:1fr;
    }

    .f2-sale-table-wrap{
        max-height:none;
    }
}

@media(max-width:720px){

    .pos-page{
        padding:12px;
    }

    .pos-header{
        align-items:flex-start;
        flex-direction:column;
    }

    .pos-top-actions{
        width:100%;
        justify-content:flex-start;
    }

    .pos-action{
        flex:1;
        min-width:90px;
    }

    .pos-search-grid{
        grid-template-columns:1fr;
    }

    .pos-bottom-grid{
        grid-template-columns:1fr;
    }

    .pos-form-grid{
        grid-template-columns:1fr;
    }

    .pos-client-extra-grid{
        grid-template-columns:1fr;
    }

    .pos-footer{
        grid-template-columns:1fr;
        gap:5px;
    }

    .modal-f2-header{
        align-items:flex-start;
        flex-direction:column;
        padding:12px;
    }

    .top-values-bar{
        width:100%;
        overflow-x:auto;
    }

    .val-box{
        min-width:90px;
    }

    .modal-f2-body{
        padding:12px;
        grid-template-columns:1fr;
    }

    .f2-total-grid{
        grid-template-columns:1fr 1fr;
    }

    .f2-payment-row{
        grid-template-columns:1fr;
    }
}

/* ============================================================
   MODO OSCURO - COMPATIBILIDAD INTEGRAL CON NUEVA VENTA
   ============================================================ */
html.dark-mode, html.monochrome-mode,
body.dark-mode, body.monochrome-mode {
  background-color: #0f172a !important;
  color: #f8fafc !important;
}

body.dark-mode .pos-page,
body.monochrome-mode .pos-page,
html.dark-mode .pos-page {
  background: #0f172a !important;
  color: #f8fafc !important;
}

body.dark-mode .pos-title,
body.monochrome-mode .pos-title,
html.dark-mode .pos-title {
  color: #ffffff !important;
}

body.dark-mode .pos-title-icon,
body.monochrome-mode .pos-title-icon {
  color: #38bdf8 !important;
}

body.dark-mode .pos-card,
body.monochrome-mode .pos-card,
body.dark-mode .pos-search-card,
body.monochrome-mode .pos-search-card,
body.dark-mode .pos-table-card,
body.monochrome-mode .pos-table-card,
body.dark-mode .pos-summary,
body.monochrome-mode .pos-summary,
body.dark-mode .pos-card-body,
body.monochrome-mode .pos-card-body,
body.dark-mode .pos-right .pos-card,
body.monochrome-mode .pos-right .pos-card,
html.dark-mode .pos-card,
html.dark-mode .pos-summary {
  background: #1a1e29 !important;
  border-color: #2c3244 !important;
  color: #f1f5f9 !important;
  box-shadow: 0 4px 15px rgba(0,0,0,0.3) !important;
}

body.dark-mode .pos-label,
body.monochrome-mode .pos-label,
body.dark-mode .pos-form-label,
body.monochrome-mode .pos-form-label {
  color: #94a3b8 !important;
}

body.dark-mode .pos-action,
body.monochrome-mode .pos-action {
  background: #1e2434 !important;
  border-color: #334155 !important;
  color: #f1f5f9 !important;
}

body.dark-mode .pos-action:hover,
body.monochrome-mode .pos-action:hover {
  background: #283146 !important;
  color: #ffffff !important;
}

body.dark-mode .pos-action-f2,
body.monochrome-mode .pos-action-f2 {
  background: #1e293b !important;
  border-color: #3b82f6 !important;
  color: #60a5fa !important;
}

body.dark-mode .pos-action-f8,
body.monochrome-mode .pos-action-f8 {
  background: #064e3b !important;
  border-color: #059669 !important;
  color: #34d399 !important;
}

body.dark-mode .pos-action-f6,
body.monochrome-mode .pos-action-f6 {
  background: #4c0519 !important;
  border-color: #e11d48 !important;
  color: #fb7185 !important;
}

body.dark-mode .pos-action-f4,
body.monochrome-mode .pos-action-f4 {
  background: #1e2434 !important;
  border-color: #475569 !important;
  color: #cbd5e1 !important;
}

body.dark-mode #searchProducto,
body.monochrome-mode #searchProducto,
body.dark-mode .pos-select,
body.monochrome-mode .pos-select,
body.dark-mode .pos-input,
body.monochrome-mode .pos-input,
body.dark-mode .pos-note,
body.monochrome-mode .pos-note,
body.dark-mode .pos-client-editable,
body.monochrome-mode .pos-client-editable,
body.dark-mode .discount-input,
body.monochrome-mode .discount-input,
body.dark-mode .discount-type,
body.monochrome-mode .discount-type {
  background: #242938 !important;
  border-color: #384156 !important;
  color: #ffffff !important;
}

body.dark-mode #searchProducto:focus,
body.monochrome-mode #searchProducto:focus,
body.dark-mode .pos-input:focus,
body.monochrome-mode .pos-input:focus {
  border-color: #38bdf8 !important;
  box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2) !important;
}

body.dark-mode .pos-search-results,
body.monochrome-mode .pos-search-results {
  background: #1a1e29 !important;
  border-color: #384156 !important;
  box-shadow: 0 10px 25px rgba(0,0,0,0.5) !important;
}

body.dark-mode .search-item,
body.monochrome-mode .search-item {
  border-color: #282d3c !important;
  color: #f1f5f9 !important;
}

body.dark-mode .search-item:hover,
body.monochrome-mode .search-item:hover {
  background: #242c3d !important;
}

body.dark-mode .table-pos thead th,
body.monochrome-mode .table-pos thead th {
  background: #12141c !important;
  color: #94a3b8 !important;
  border-color: #282d3c !important;
}

body.dark-mode .table-pos tbody td,
body.monochrome-mode .table-pos tbody td {
  background: #1a1e29 !important;
  border-color: #282d3c !important;
  color: #f1f5f9 !important;
}

body.dark-mode .table-pos tbody tr:hover td,
body.monochrome-mode .table-pos tbody tr:hover td {
  background: #222838 !important;
}

body.dark-mode .product-name,
body.monochrome-mode .product-name {
  color: #ffffff !important;
}

body.dark-mode .product-category,
body.monochrome-mode .product-category {
  color: #cbd5e1 !important;
}

body.dark-mode .stock-value,
body.monochrome-mode .stock-value {
  color: #e2e8f0 !important;
}

body.dark-mode .qty-control,
body.monochrome-mode .qty-control {
  background: #242938 !important;
  border-color: #384156 !important;
}

body.dark-mode .qty-btn,
body.monochrome-mode .qty-btn {
  background: #1e2433 !important;
  color: #f1f5f9 !important;
}

body.dark-mode .qty-btn:hover,
body.monochrome-mode .qty-btn:hover {
  background: #2b3447 !important;
}

body.dark-mode .qty-input,
body.monochrome-mode .qty-input {
  background: #242938 !important;
  color: #ffffff !important;
  border-color: #384156 !important;
}

body.dark-mode .pos-table-total,
body.monochrome-mode .pos-table-total {
  background: #151822 !important;
  border-color: #282d3c !important;
  color: #cbd5e1 !important;
}

body.dark-mode .pos-table-total strong,
body.monochrome-mode .pos-table-total strong {
  color: #38bdf8 !important;
}

body.dark-mode .pos-section-title,
body.monochrome-mode .pos-section-title {
  background: #151822 !important;
  border-color: #282d3c !important;
  color: #ffffff !important;
}

body.dark-mode .pos-section-body,
body.monochrome-mode .pos-section-body {
  background: #1a1e29 !important;
}

body.dark-mode .pos-footer,
body.monochrome-mode .pos-footer {
  background: #151822 !important;
  border-color: #282d3c !important;
  color: #94a3b8 !important;
}

body.dark-mode .pos-footer strong,
body.monochrome-mode .pos-footer strong {
  color: #f1f5f9 !important;
}

body.dark-mode .pos-summary-title,
body.monochrome-mode .pos-summary-title {
  background: #151822 !important;
  border-color: #282d3c !important;
  color: #ffffff !important;
}

body.dark-mode .pos-stat,
body.monochrome-mode .pos-stat {
  background: #242938 !important;
  border-color: #384156 !important;
}

body.dark-mode .pos-stat.green,
body.monochrome-mode .pos-stat.green {
  background: rgba(16, 185, 129, 0.14) !important;
  border-color: #059669 !important;
}
body.dark-mode .pos-stat.green .pos-stat-value,
body.monochrome-mode .pos-stat.green .pos-stat-value {
  color: #34d399 !important;
}

body.dark-mode .pos-stat.orange,
body.monochrome-mode .pos-stat.orange {
  background: rgba(245, 158, 11, 0.14) !important;
  border-color: #d97706 !important;
}
body.dark-mode .pos-stat.orange .pos-stat-value,
body.monochrome-mode .pos-stat.orange .pos-stat-value {
  color: #fbbf24 !important;
}

body.dark-mode .pos-stat.blue,
body.monochrome-mode .pos-stat.blue {
  background: rgba(59, 130, 246, 0.14) !important;
  border-color: #2563eb !important;
}
body.dark-mode .pos-stat.blue .pos-stat-value,
body.monochrome-mode .pos-stat.blue .pos-stat-value {
  color: #60a5fa !important;
}

body.dark-mode .pos-stat.purple,
body.monochrome-mode .pos-stat.purple {
  background: rgba(139, 92, 246, 0.14) !important;
  border-color: #7c3aed !important;
}
body.dark-mode .pos-stat.purple .pos-stat-value,
body.monochrome-mode .pos-stat.purple .pos-stat-value {
  color: #a78bfa !important;
}

body.dark-mode .pos-summary-line,
body.monochrome-mode .pos-summary-line {
  border-color: #282d3c !important;
  color: #cbd5e1 !important;
}

body.dark-mode .pos-total-line,
body.monochrome-mode .pos-total-line {
  border-color: #384156 !important;
  color: #ffffff !important;
}

body.dark-mode .pos-total-line span:last-child,
body.monochrome-mode .pos-total-line span:last-child {
  color: #38bdf8 !important;
}

body.dark-mode .pos-config-title,
body.monochrome-mode .pos-config-title {
  border-color: #282d3c !important;
  color: #ffffff !important;
}

/* F2 Panel y Modales */
body.dark-mode .modal-f2-panel,
body.monochrome-mode .modal-f2-panel {
  background: #141722 !important;
  color: #f1f5f9 !important;
}

body.dark-mode .modal-f2-header,
body.monochrome-mode .modal-f2-header {
  background: #1a1e29 !important;
  border-color: #2c3244 !important;
}

body.dark-mode .val-box,
body.monochrome-mode .val-box {
  background: #242938 !important;
  border-color: #384156 !important;
  color: #ffffff !important;
}

body.dark-mode .f2-sale-card,
body.monochrome-mode .f2-sale-card,
body.dark-mode .f2-payment-card,
body.monochrome-mode .f2-payment-card {
  background: #1a1e29 !important;
  border-color: #2c3244 !important;
}

body.dark-mode .f2-sale-header,
body.monochrome-mode .f2-sale-header {
  background: #151822 !important;
  border-color: #282d3c !important;
  color: #ffffff !important;
}

body.dark-mode .f2-payment-box,
body.monochrome-mode .f2-payment-box,
body.dark-mode .f2-payment-row,
body.monochrome-mode .f2-payment-row {
  background: #242938 !important;
  border-color: #384156 !important;
  color: #ffffff !important;
}

/* Contraste modo oscuro: modal F2 */
body.dark-mode .modal-f2-body,
body.monochrome-mode .modal-f2-body {
  background: #0f1420 !important;
  color: #f1f5f9 !important;
}
body.dark-mode .modal-f2-title,
body.monochrome-mode .modal-f2-title { color: #fb923c !important; }
body.dark-mode .val-box.green,
body.monochrome-mode .val-box.green {
  background: #0f2f26 !important;
  border-color: #14532d !important;
}
body.dark-mode .val-box.green span,
body.monochrome-mode .val-box.green span { color: #4ade80 !important; }
body.dark-mode .val-box.red,
body.monochrome-mode .val-box.red {
  background: #2a1717 !important;
  border-color: #7f1d1d !important;
}
body.dark-mode .val-box.red span,
body.monochrome-mode .val-box.red span { color: #fb923c !important; }
body.dark-mode .val-box small,
body.monochrome-mode .val-box small { color: #94a3b8 !important; }
body.dark-mode .f2-close,
body.monochrome-mode .f2-close {
  background: #242938 !important;
  border-color: #384156 !important;
  color: #cbd5e1 !important;
}
body.dark-mode .f2-close:hover,
body.monochrome-mode .f2-close:hover { background: #2f3648 !important; color: #ffffff !important; }
body.dark-mode .card-pay-cyan,
body.monochrome-mode .card-pay-cyan {
  background: rgba(6,182,212,.14) !important;
  border-color: #0e7490 !important;
  color: #67e8f9 !important;
}
body.dark-mode .card-pay-cyan .f2-card-label,
body.monochrome-mode .card-pay-cyan .f2-card-label { color: #a5f3fc !important; opacity: 1 !important; }
body.dark-mode .card-pay-cyan .f2-money,
body.monochrome-mode .card-pay-cyan .f2-money { color: #67e8f9 !important; }
body.dark-mode .card-pay-orange,
body.monochrome-mode .card-pay-orange {
  background: rgba(245,158,11,.14) !important;
  border-color: #b45309 !important;
  color: #fbbf24 !important;
}
body.dark-mode .card-pay-orange .f2-card-label,
body.monochrome-mode .card-pay-orange .f2-card-label { color: #fde68a !important; opacity: 1 !important; }
body.dark-mode .card-pay-orange .f2-money,
body.monochrome-mode .card-pay-orange .f2-money { color: #fbbf24 !important; }
body.dark-mode .toggle-contado-credito,
body.monochrome-mode .toggle-contado-credito {
  background: #1a1e29 !important;
  border-color: #384156 !important;
}
body.dark-mode .btn-toggle-img2,
body.monochrome-mode .btn-toggle-img2 { background: #1a1e29 !important; color: #cbd5e1 !important; }
body.dark-mode .btn-toggle-img2:first-child,
body.monochrome-mode .btn-toggle-img2:first-child { border-right-color: #384156 !important; }
body.dark-mode .btn-toggle-img2.active,
body.monochrome-mode .btn-toggle-img2.active {
  background: rgba(37,99,235,.22) !important;
  color: #93c5fd !important;
  box-shadow: inset 0 -3px 0 #60a5fa !important;
}
body.dark-mode .f2-payment-label,
body.monochrome-mode .f2-payment-label { color: #cbd5e1 !important; }
body.dark-mode .f2-payment-input,
body.monochrome-mode .f2-payment-input {
  background: #242938 !important;
  border-color: #384156 !important;
  color: #ffffff !important;
}
body.dark-mode .f2-sale-title,
body.monochrome-mode .f2-sale-title { color: #cbd5e1 !important; }
body.dark-mode .f2-sale-table thead,
body.monochrome-mode .f2-sale-table thead { background: #202534 !important; }
body.dark-mode .f2-sale-table th,
body.monochrome-mode .f2-sale-table th {
  background: #202534 !important;
  color: #94a3b8 !important;
  border-bottom-color: #2c3244 !important;
}
body.dark-mode .f2-sale-table td,
body.monochrome-mode .f2-sale-table td {
  color: #f1f5f9 !important;
  border-bottom-color: #282d3c !important;
}
body.dark-mode .f2-sale-product,
body.monochrome-mode .f2-sale-product { color: #f8fafc !important; }
body.dark-mode .f2-sale-price,
body.monochrome-mode .f2-sale-price { color: #cbd5e1 !important; }
body.dark-mode .f2-delete,
body.monochrome-mode .f2-delete { background: rgba(220,38,38,.18) !important; color: #fca5a5 !important; }
body.dark-mode .btn-finalizar-img2,
body.monochrome-mode .btn-finalizar-img2 { background: #0369a1 !important; color: #ffffff !important; }

/* ============================================================
   HEADER STATS & TABBED CLIENTE/NOTAS (GUIDED BY IMAGEN 1 & 2)
   ============================================================ */
.pos-header-right {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    justify-content: flex-end;
}
.pos-header-stats {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.pos-hstat {
    min-width: 96px;
    padding: 5px 11px;
    border-radius: 7px;
    border: 1px solid #d9e1ea;
    background: #fff;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.pos-hstat-label {
    font-size: 9px;
    font-weight: 800;
    text-transform: uppercase;
    color: #64748b;
    line-height: 1.1;
}
.pos-hstat-val {
    font-size: 16px;
    font-weight: 900;
    line-height: 1.2;
}
.pos-hstat.green { border-color: #72d2a3; background: #f7fffb; }
.pos-hstat.green .pos-hstat-val { color: #079455; }
.pos-hstat.orange { border-color: #f3bd83; background: #fffaf4; }
.pos-hstat.orange .pos-hstat-val { color: #e88719; }
.pos-hstat.blue { border-color: #9db9f7; background: #f8faff; }
.pos-hstat.blue .pos-hstat-val { color: #2463d4; }
.pos-hstat.purple { border-color: #c5a6f4; background: #fbf8ff; }
.pos-hstat.purple .pos-hstat-val { color: #7043d7; }

.pos-client-tabs-card {
    background: #fff;
    border: 1px solid #dfe6ef;
    border-radius: 8px;
    overflow: hidden;
    max-width: 380px;
    width: 100%;
}
.pos-tabs-nav {
    display: flex;
    align-items: center;
    gap: 4px;
    padding: 8px 12px 0;
    border-bottom: 1px solid #e2e8f0;
    background: #f8fafc;
}
.pos-tab-trigger {
    border: 1px solid transparent;
    border-bottom: none;
    background: transparent;
    padding: 8px 14px;
    border-radius: 6px 6px 0 0;
    font-size: 12px;
    font-weight: 800;
    color: #64748b;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-bottom: -1px;
}
.pos-tab-trigger.active {
    background: #fff;
    color: #0d9488;
    border-color: #e2e8f0;
    border-bottom-color: #fff;
}
.pos-client-search-row {
    display: flex;
    gap: 8px;
    margin-bottom: 10px;
}
.pos-client-stack {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
@media (max-width: 640px) {
    .pos-client-stack { grid-template-columns: 1fr; }
}
.pos-client-readonly {
    background: #f1f5f9 !important;
    color: #334155 !important;
}
.pos-client-actions-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    margin-top: 12px;
}
.btn-pos-cyan {
    height: 34px;
    border: none;
    border-radius: 6px;
    background: #0ea5b7;
    color: #fff;
    font-weight: 800;
    font-size: 12px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}
.btn-pos-cyan:hover { background: #0284c7; }
.btn-pos-red {
    height: 34px;
    border: none;
    border-radius: 6px;
    background: #ef4444;
    color: #fff;
    font-weight: 800;
    font-size: 12px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}
.btn-pos-red:hover { background: #dc2626; }

/* Dark mode compatibility */
html.dark-mode .pos-hstat, body.dark-mode .pos-hstat { background: #1a1e29; border-color: #2c3244; }
html.dark-mode .pos-client-tabs-card, body.dark-mode .pos-client-tabs-card { background: #1a1e29; border-color: #2c3244; }
html.dark-mode .pos-tabs-nav, body.dark-mode .pos-tabs-nav { background: #151822; border-color: #2c3244; }
html.dark-mode .pos-tab-trigger.active, body.dark-mode .pos-tab-trigger.active { background: #1a1e29; border-color: #2c3244; border-bottom-color: #1a1e29; color: #38bdf8; }
html.dark-mode .pos-client-readonly, body.dark-mode .pos-client-readonly { background: #12141c !important; color: #cbd5e1 !important; border-color: #2c3244 !important; }

/* ============================================================
   AGREGAR VENTA EN PANTALLA COMPLETA (ref. POS VENTAS)
   ============================================================ */
.pos-header-left {
    display: flex;
    flex-direction: column;
    gap: 2px;
    min-width: 0;
}
.pos-module-label {
    font-size: 15px;
    font-weight: 900;
    letter-spacing: .4px;
    text-transform: uppercase;
    color: #ef6c00;
    line-height: 1.1;
}
.pos-breadcrumb {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px;
    font-size: 11.5px;
    font-weight: 700;
    color: #64748b;
}
.pos-breadcrumb a {
    color: #64748b;
    text-decoration: none;
    transition: color .15s ease;
}
.pos-breadcrumb a:hover {
    color: #0284c7;
    text-decoration: underline;
}
.pos-breadcrumb .pos-crumb-sep { color: #94a3b8; }
.pos-breadcrumb .pos-crumb-current { color: #334155; font-weight: 800; }

.pos-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 14px;
}
.pos-toolbar .pos-top-actions {
    justify-content: flex-start;
}

/* Oculta la navegación administrativa solo en Agregar Venta */
body.pos-sale-fullscreen .sidebar,
body.pos-sale-fullscreen .top-bar { display: none !important; }
body.pos-sale-fullscreen .app-wrapper { display: block !important; }
body.pos-sale-fullscreen .main-content,
body.pos-sale-fullscreen .app-wrapper .main-content {
    margin-left: 0 !important;
    width: 100% !important;
    max-width: none !important;
    min-height: 100vh;
}
body.pos-sale-fullscreen .content-area { padding: 0 !important; }
body.pos-sale-fullscreen .pos-page {
    min-height: 100vh !important;
    padding: 0 22px 24px !important;
    background: var(--pos-bg);
}
body.pos-sale-fullscreen .pos-header {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    flex-direction: row !important;
    flex-wrap: wrap;
    gap: 12px 24px;
    margin: 0 -22px 16px !important;
    padding: 12px 26px !important;
    background: #fff;
    border-bottom: 1px solid #e2e8f0;
    position: sticky;
    top: 0;
    z-index: 60;
    box-shadow: 0 1px 2px rgba(15, 23, 42, .05);
}
body.pos-sale-fullscreen .pos-header-right {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex: 0 1 auto;
}
body.pos-sale-fullscreen .pos-header-stats {
    display: flex;
    align-items: center;
    gap: 4px 18px;
    flex-wrap: wrap;
    justify-content: flex-end;
}
body.pos-sale-fullscreen .pos-hstat {
    min-width: 0;
    padding: 0;
    border: none !important;
    border-radius: 0;
    background: transparent !important;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
body.pos-sale-fullscreen .pos-hstat-label {
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .35px;
    text-transform: uppercase;
    color: #64748b;
    line-height: 1.2;
    white-space: nowrap;
}
body.pos-sale-fullscreen .pos-hstat-val {
    font-size: 18px;
    font-weight: 900;
    line-height: 1.15;
    white-space: nowrap;
}
body.pos-sale-fullscreen .pos-hstat.green .pos-hstat-val { color: #059669; }
body.pos-sale-fullscreen .pos-hstat.orange .pos-hstat-val { color: #dc2626; }
body.pos-sale-fullscreen .pos-hstat.blue .pos-hstat-val { color: #0d9488; }
body.pos-sale-fullscreen .pos-hstat.purple .pos-hstat-val { color: #ea580c; }
body.pos-sale-fullscreen .pos-action {
    height: 38px;
    min-width: 124px;
    font-size: 12px;
    font-weight: 900;
    letter-spacing: .2px;
    text-transform: uppercase;
    border-radius: 6px;
}
body.pos-sale-fullscreen .pos-action-f8 { background: #0f9d76 !important; border-color: #0f9d76 !important; color: #fff !important; }
body.pos-sale-fullscreen .pos-action-f6 { background: #ef4444 !important; border-color: #ef4444 !important; color: #fff !important; }
body.pos-sale-fullscreen .pos-action-f2 { background: #fff !important; border-color: #cbd5e1 !important; color: #334155 !important; }
body.pos-sale-fullscreen .pos-action-f4 { background: #fff !important; border-color: #cbd5e1 !important; color: #475569 !important; }

/* Contraste modo oscuro: botones POS (incluye pantalla completa) */
html.dark-mode body.pos-sale-fullscreen .pos-action-f8,
html.dark-mode body .pos-action-f8 { background: #065f46 !important; border-color: #059669 !important; color: #ecfdf5 !important; }
html.dark-mode body.pos-sale-fullscreen .pos-action-f6,
html.dark-mode body .pos-action-f6 { background: #9f1239 !important; border-color: #e11d48 !important; color: #ffe4e6 !important; }
html.dark-mode body.pos-sale-fullscreen .pos-action-f2,
html.dark-mode body .pos-action-f2 { background: #1e293b !important; border-color: #3b82f6 !important; color: #93c5fd !important; }
html.dark-mode body.pos-sale-fullscreen .pos-action-f4,
html.dark-mode body .pos-action-f4 { background: #1e2434 !important; border-color: #475569 !important; color: #cbd5e1 !important; }
html.dark-mode body .btn-pos-cyan { background: #0c4a6e !important; border-color: #0e7490 !important; color: #ffffff !important; }
html.dark-mode body .btn-pos-cyan:hover { background: #0e7490 !important; }
html.dark-mode body .btn-pos-red { background: #b91c1c !important; border-color: #b91c1c !important; color: #ffffff !important; }
html.dark-mode body .btn-pos-red:hover { background: #991b1b !important; }
html.dark-mode body #badgeCotizacionesVigentes { background: #0c4a6e !important; color: #ffffff !important; box-shadow: 0 0 0 1px #0e7490 !important; }
html.dark-mode body .pos-tab-trigger span[style*="background:#ea580c"] { background: #9a3412 !important; color: #ffffff !important; }

/* Modo oscuro */
html.dark-mode body.pos-sale-fullscreen .pos-header,
body.pos-sale-fullscreen.dark-mode .pos-header {
    background: #151822 !important;
    border-bottom-color: #2c3244 !important;
    box-shadow: 0 1px 2px rgba(0, 0, 0, .35);
}
html.dark-mode .pos-module-label,
body.dark-mode .pos-module-label { color: #fb923c; }
html.dark-mode .pos-breadcrumb,
body.dark-mode .pos-breadcrumb { color: #94a3b8; }
html.dark-mode .pos-breadcrumb a,
body.dark-mode .pos-breadcrumb a { color: #94a3b8; }
html.dark-mode .pos-breadcrumb a:hover,
body.dark-mode .pos-breadcrumb a:hover { color: #e2e8f0; }
html.dark-mode .pos-breadcrumb .pos-crumb-current,
body.dark-mode .pos-breadcrumb .pos-crumb-current { color: #e2e8f0; }
html.dark-mode body.pos-sale-fullscreen .pos-hstat-label,
body.pos-sale-fullscreen.dark-mode .pos-hstat-label { color: #94a3b8; }
html.dark-mode body.pos-sale-fullscreen .pos-hstat.green .pos-hstat-val,
body.pos-sale-fullscreen.dark-mode .pos-hstat.green .pos-hstat-val { color: #34d399; }
html.dark-mode body.pos-sale-fullscreen .pos-hstat.orange .pos-hstat-val,
body.pos-sale-fullscreen.dark-mode .pos-hstat.orange .pos-hstat-val { color: #f87171; }
html.dark-mode body.pos-sale-fullscreen .pos-hstat.blue .pos-hstat-val,
body.pos-sale-fullscreen.dark-mode .pos-hstat.blue .pos-hstat-val { color: #2dd4bf; }
html.dark-mode body.pos-sale-fullscreen .pos-hstat.purple .pos-hstat-val,
body.pos-sale-fullscreen.dark-mode .pos-hstat.purple .pos-hstat-val { color: #fb923c; }
html.dark-mode body.pos-sale-fullscreen .pos-action-f2,
body.pos-sale-fullscreen.dark-mode .pos-action-f2,
html.dark-mode body.pos-sale-fullscreen .pos-action-f4,
body.pos-sale-fullscreen.dark-mode .pos-action-f4 {
    background: #1a1e29 !important;
    border-color: #334155 !important;
    color: #e2e8f0 !important;
}

@media (max-width: 720px) {
    body.pos-sale-fullscreen .pos-page { padding: 0 12px 18px !important; }
    body.pos-sale-fullscreen .pos-header { margin: 0 -12px 14px !important; padding: 10px 14px !important; }
    body.pos-sale-fullscreen .pos-header-stats { gap: 4px 12px; }
    body.pos-sale-fullscreen .pos-hstat-val { font-size: 15px; }
    body.pos-sale-fullscreen .pos-toolbar .pos-action { flex: 1; min-width: 100px; }
}
</style>


<!-- ============================================================
     NUEVA VENTA
     ============================================================ -->

<div class="pos-page">

    <!-- CABECERA PANTALLA COMPLETA (VENTAS) -->
    <div class="pos-header">

        <div class="pos-header-left">
            <span class="pos-module-label">Ventas</span>
            <nav class="pos-breadcrumb" aria-label="Ruta de navegación">
                <a href="{{ route('dashboard') }}" title="Volver al Dashboard">
                    <i class="fa-solid fa-gauge-high" style="font-size:10px;margin-right:3px"></i>Dashboard
                </a>
                <span class="pos-crumb-sep">&gt;</span>
                <a href="{{ route('ventas.index') }}" title="Volver a Ventas">Ventas</a>
                <span class="pos-crumb-sep">&gt;</span>
                <span class="pos-crumb-current">Nueva Venta</span>
            </nav>
        </div>

        <div class="pos-header-right">
            <div class="pos-header-stats">
                <div class="pos-hstat green">
                    <span class="pos-hstat-label">Gravado</span>
                    <span class="pos-hstat-val" id="lblGravado">$0.00</span>
                </div>
                <div class="pos-hstat orange">
                    <span class="pos-hstat-label">IVA (13%)</span>
                    <span class="pos-hstat-val" id="lblIva">$0.00</span>
                </div>
                <div class="pos-hstat blue">
                    <span class="pos-hstat-label">Venta Exenta</span>
                    <span class="pos-hstat-val">$0.00</span>
                </div>
                <div class="pos-hstat purple">
                    <span class="pos-hstat-label">A Pagar</span>
                    <span class="pos-hstat-val" id="lblTotal">$0.00</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ACCIONES PRINCIPALES -->
    <div class="pos-toolbar">
        <div class="pos-top-actions">

            <button
                type="button"
                class="pos-action pos-action-f8"
                onclick="confirmarYGuardarVenta()">
                <i class="fa-solid fa-floppy-disk"></i> F8 Guardar
            </button>

            <a
                href="{{ route('cotizaciones.nueva') }}"
                class="pos-action pos-action-f6">
                <i class="fa-solid fa-file-lines"></i> F6 Cotización
            </a>

            <button
                type="button"
                class="pos-action pos-action-f2"
                onclick="abrirModalPago()">
                <i class="fa-solid fa-print"></i> F2 Facturar
            </button>

            <a
                href="{{ route('ventas.index') }}"
                class="pos-action pos-action-f4">
                <i class="fa-solid fa-door-open"></i> F4 Salir
            </a>

        </div>
    </div>


    @if(!$cajaAbierta)

        <div class="alert alert-warning py-2 mb-3">
            <i class="fa-solid fa-triangle-exclamation"></i> No hay caja abierta.

            <a
                href="{{ route('caja.index') }}"
                class="btn btn-sm btn-primary ml-2">
                Abrir Caja
            </a>
        </div>

    @endif


    <!-- BUSCAR PRODUCTO -->
            <section class="pos-card pos-search-card">

                <div class="pos-card-body">

                    <div class="pos-search-grid">

                        <div>

                            <label class="pos-label">
                                Buscar y agregar producto
                            </label>

                            <div class="pos-search-wrap">

                                <span class="pos-search-icon">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </span>

                                <input
                                    type="search"
                                    id="searchProducto"
                                    class="form-control"
                                    placeholder="Buscar y agregar producto (Nombre o código de barras...)"
                                    autocomplete="off"
                                    autofocus>

                                <div
                                    id="searchResults"
                                    class="pos-search-results">
                                </div>

                            </div>

                        </div>


                        <div>

                            <label class="pos-label" id="tipoImpresionLabel">
                                Tipo impresión
                            </label>

                            <div class="pos-ss" id="tipoImpresionWidget">

                                <input
                                    type="hidden"
                                    id="tipoImpresion"
                                    name="tipo_impresion"
                                    value="DOC. VENTA">

                                <button
                                    type="button"
                                    class="pos-ss-toggle"
                                    id="tipoImpresionToggle"
                                    role="combobox"
                                    aria-haspopup="listbox"
                                    aria-expanded="false"
                                    aria-controls="tipoImpresionDrop"
                                    aria-labelledby="tipoImpresionLabel tipoImpresionValue">

                                    <span id="tipoImpresionValue">
                                        DOC. VENTA
                                    </span>

                                    <i class="fa-solid fa-caret-down" aria-hidden="true"></i>

                                </button>

                                <div
                                    class="pos-ss-drop"
                                    id="tipoImpresionDrop"
                                    hidden>

                                    <div class="pos-ss-search">

                                        <input
                                            type="text"
                                            id="tipoImpresionSearch"
                                            autocomplete="off"
                                            spellcheck="false"
                                            role="searchbox"
                                            aria-label="Buscar tipo de impresión"
                                            aria-controls="tipoImpresionList">

                                    </div>

                                    <ul
                                        class="pos-ss-list"
                                        id="tipoImpresionList"
                                        role="listbox"
                                        aria-labelledby="tipoImpresionLabel">

                                        <li
                                            class="pos-ss-opt"
                                            id="tipoImpresionOpt0"
                                            role="option"
                                            data-value="DOC. VENTA"
                                            aria-selected="true">
                                            DOC. VENTA
                                        </li>

                                        <li
                                            class="pos-ss-opt"
                                            id="tipoImpresionOpt1"
                                            role="option"
                                            data-value="COMPROBANTE CREDITO FISCAL"
                                            aria-selected="false">
                                            COMPROBANTE CREDITO FISCAL
                                        </li>

                                    </ul>

                                    <div class="pos-ss-empty" id="tipoImpresionEmpty" hidden>
                                        Sin resultados
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </section>


            <!-- TABLA PRODUCTOS -->
            <section class="pos-card pos-table-card">

                <div class="pos-table-wrap">

                    <table class="table-pos">

                        <thead>

                            <tr>

                                <th style="width:32px">#</th>

                                <th style="width:52px">
                                    Imagen
                                </th>

                                <th>
                                    Producto
                                </th>

                                <th>
                                    Categoría
                                </th>

                                <th>
                                    Stock
                                </th>

                                <th>
                                    Cantidad
                                </th>

                                <th>
                                    Precio Unit.
                                </th>

                                <th>
                                    Descuento
                                </th>

                                <th>
                                    Impuesto
                                </th>

                                <th>
                                    Subtotal
                                </th>

                                <th class="text-center">
                                    Acciones
                                </th>

                            </tr>

                        </thead>

                        <tbody id="cartBody">

                            <tr id="emptyCart">

                                <td
                                    colspan="11"
                                    class="text-center text-muted py-4">

                                    No hay productos en el carrito.

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

                <div class="pos-table-total">

                    Total:

                    <strong
                        class="ml-2"
                        id="lblTotalTabla">
                        $0.00
                    </strong>

                </div>

            </section>


            
    <div class="pos-grid">

        <!-- ====================================================
             IZQUIERDA
             ==================================================== -->

        <main class="pos-left">

            <!-- CLIENTE + NOTAS (ESTRUCTURA GUIADA POR IMAGEN 2) -->
            <section class="pos-client-tabs-card">
                {{-- 3 Campos Rápidos Arriba de los Iconos: Codigo | Preventa | Cotizacion --}}
                <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:8px; padding:10px 10px 8px; border-bottom:1px solid #e2e8f0">
                    <input type="text" id="quickCodigoInput" class="form-control pos-input" placeholder="Codigo" title="Escribe código de barras del producto y presiona Enter">
                    <input type="text" id="quickPreventaInput" class="form-control pos-input" placeholder="Preventa" title="Escribe código de Preventa (PREV-...) y presiona Enter">
                    <input type="text" id="quickCotizacionInput" class="form-control pos-input" placeholder="Cotizacion" title="Escribe código de Cotización (COT-...) y presiona Enter">
                </div>
                <div class="pos-tabs-nav" style="gap:2px; padding:8px 10px 0">
                    <button type="button" class="pos-tab-trigger active" onclick="switchPosClientTab('cliente', this)" title="Datos del Cliente" style="padding:8px 12px">
                        <i class="fa-solid fa-user" style="color:#0d9488; font-size:15px"></i>
                    </button>
                    <button type="button" class="pos-tab-trigger" onclick="switchPosClientTab('preventa', this)" title="Preventas" style="padding:8px 12px; position:relative">
                        <i class="fa-solid fa-newspaper" style="color:#ea580c; font-size:15px"></i>
                        @if($preventas->count() > 0)
                            <span style="background:#ea580c; color:#fff; font-size:10px; font-weight:800; padding:1px 5px; border-radius:99px">{{ $preventas->count() }}</span>
                        @endif
                    </button>
                    <button type="button" class="pos-tab-trigger" onclick="switchPosClientTab('cotizacion', this)" title="Cotizaciones Vigentes" style="padding:8px 12px; position:relative">
                        <i class="fa-solid fa-file-pdf" style="color:#dc2626; font-size:15px"></i>
                        <span id="badgeCotizacionesVigentes" style="background:#0ea5b7; color:#fff; font-size:10px; font-weight:800; padding:1px 6px; border-radius:99px; {{ $cotizacionesVigentes->count() > 0 ? '' : 'display:none' }}">{{ $cotizacionesVigentes->count() }}</span>
                    </button>
                    <button type="button" class="pos-tab-trigger" onclick="switchPosClientTab('notas', this)" title="Observaciones / Notas" style="padding:8px 12px">
                        <i class="fa-solid fa-pen-to-square" style="color:#64748b; font-size:15px"></i>
                        <span style="font-size:11px">Notas</span>
                    </button>
                </div>

                {{-- TAB 1: DATOS DEL CLIENTE --}}
                <div id="tabPosCliente" class="pos-section-body">
                    <div class="pos-client-search-row">
                        <input type="search" id="buscarClienteInput" class="form-control pos-input" style="flex:1"
                               placeholder="Buscar Cliente por nombre o documento...">
                        <a href="{{ route('clientes.index') }}" class="btn btn-sm" style="background:#ea580c; color:#fff; display:inline-flex; align-items:center; justify-content:center; width:42px; border-radius:5px" title="Ver Catálogo de Clientes">
                            <i class="fa-solid fa-users"></i>
                        </a>
                    </div>

                    <div class="pos-form-group" style="margin-bottom:8px">
                        <select id="clienteSelect" class="form-control pos-input" style="font-weight:700">
                            <option value="">CLIENTES VARIOS</option>
                            @foreach($clientes as $c)
                                <option value="{{ $c->id }}"
                                    data-nombre="{{ e($c->nombre ?? '') }}"
                                    data-documento="{{ e($c->documento ?? $c->nit ?? $c->dui ?? '') }}"
                                    data-nrc="{{ e($c->nrc ?? '') }}"
                                    data-direccion="{{ e($c->direccion ?? '') }}"
                                    data-telefono="{{ e($c->telefono ?? '') }}"
                                    data-departamento="{{ e($c->departamento ?? '') }}"
                                    data-municipio="{{ e($c->municipio ?? '') }}"
                                    data-giro="{{ e($c->giro ?? '') }}"
                                    data-email="{{ e($c->email ?? '') }}">
                                    {{ $c->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="pos-client-stack">
                        <div class="pos-form-group" style="margin-bottom:0">
                            <input type="text" id="deptoCliente" class="form-control pos-input pos-client-readonly" placeholder="Departamento" readonly>
                        </div>
                        <div class="pos-form-group" style="margin-bottom:0">
                            <input type="text" id="municipioCliente" class="form-control pos-input pos-client-readonly" placeholder="Municipio" readonly>
                        </div>
                        <div class="pos-form-group" style="margin-bottom:0">
                            <input type="text" id="direccionCliente" class="form-control pos-input pos-client-editable" placeholder="Dirección del cliente">
                        </div>
                        <div class="pos-form-group" style="margin-bottom:0">
                            <input type="text" id="documentoCliente" class="form-control pos-input pos-client-editable" placeholder="Documento / DUI / NIT">
                        </div>
                        <div class="pos-form-group" style="margin-bottom:0">
                            <input type="text" id="nrcCliente" class="form-control pos-input pos-client-editable" placeholder="NRC">
                        </div>
                        <div class="pos-form-group" style="margin-bottom:0">
                            <input type="text" id="giroCliente" class="form-control pos-input pos-client-readonly" placeholder="Giro / Actividad" readonly>
                        </div>
                        <div class="pos-form-group" style="margin-bottom:0">
                            <input type="text" id="emailCliente" class="form-control pos-input pos-client-readonly" placeholder="Correo electrónico" readonly>
                        </div>
                        <div class="pos-form-group" style="margin-bottom:0">
                            <input type="text" id="telefonoCliente" class="form-control pos-input pos-client-editable" placeholder="Teléfono (0000-0000)">
                        </div>
                    </div>

                    <div class="pos-client-actions-row">
                        <button type="button" class="btn-pos-cyan" onclick="restablecerClienteVarios()" title="Restablecer a Clientes Varios">
                            <i class="fa-solid fa-arrows-rotate"></i> Restablecer
                        </button>
                        <button type="button" class="btn-pos-red" onclick="limpiarCamposCliente()" title="Limpiar campos del cliente">
                            <i class="fa-solid fa-pen"></i> Limpiar
                        </button>
                    </div>
                </div>

                {{-- TAB 2: PREVENTA --}}
                <div id="tabPosPreventa" class="pos-section-body" style="display:none">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px">
                        <strong style="font-size:12px"><i class="fa-solid fa-newspaper" style="color:#ea580c"></i> Preventas Pendientes</strong>
                        <button type="button" class="btn btn-sm btn-warning" onclick="guardarComoPreventa()" style="font-size:11px; font-weight:800; padding:4px 10px">
                            <i class="fa-solid fa-floppy-disk"></i> Guardar Preventa
                        </button>
                    </div>
                    <input type="search" id="buscarPreventaInput" class="form-control pos-input" style="margin-bottom:8px" placeholder="Filtrar preventa por código o cliente...">
                    <div id="listaPreventas" style="max-height:240px; overflow-y:auto; display:flex; flex-direction:column; gap:6px">
                        @forelse($preventas as $pv)
                            <div class="prev-item-row" data-search="{{ strtolower($pv->codigo . ' ' . ($pv->cliente->nombre ?? 'clientes varios')) }}"
                                 style="padding:8px 10px; border:1px solid #e2e8f0; border-radius:6px; display:flex; justify-content:space-between; align-items:center; gap:8px; font-size:11px">
                                <div>
                                    <div style="font-weight:800; color:#ea580c">{{ $pv->codigo }}</div>
                                    <div style="color:#64748b">{{ $pv->cliente->nombre ?? 'Clientes Varios' }} · ${{ number_format($pv->total, 2) }}</div>
                                </div>
                                <button type="button" class="btn btn-sm btn-primary" style="font-size:11px; padding:4px 8px; font-weight:700"
                                        onclick='cargarPreventa(@json($pv))'>
                                    Cargar
                                </button>
                            </div>
                        @empty
                            <div style="text-align:center; color:#94a3b8; padding:1.5rem 0; font-size:12px">
                                No hay preventas pendientes. Agrega productos al carrito y presiona "Guardar Preventa".
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- TAB 3: COTIZACIONES VIGENTES --}}
                <div id="tabPosCotizacion" class="pos-section-body" style="display:none">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px">
                        <strong style="font-size:12px"><i class="fa-solid fa-file-pdf" style="color:#dc2626"></i> Cotizaciones Vigentes (<span id="countCotizacionesVigentes">{{ $cotizacionesVigentes->count() }}</span>)</strong>
                        <a href="{{ route('cotizaciones.nueva') }}" style="font-size:11px; font-weight:700; color:#2563eb; text-decoration:none">+ Nueva</a>
                    </div>
                    <input type="search" id="buscarCotizacionInput" class="form-control pos-input" style="margin-bottom:8px" placeholder="Filtrar cotización por código o cliente...">
                    <div id="listaCotizaciones" style="max-height:240px; overflow-y:auto; display:flex; flex-direction:column; gap:6px">
                        @forelse($cotizacionesVigentes as $ct)
                            <div class="cot-item-row" data-cotizacion-id="{{ $ct->id }}" data-search="{{ strtolower($ct->codigo . ' ' . ($ct->cliente->nombre ?? 'cliente general')) }}"
                                 style="padding:8px 10px; border:1px solid #e2e8f0; border-radius:6px; display:flex; justify-content:space-between; align-items:center; gap:8px; font-size:11px">
                                <div>
                                    <div style="font-weight:800; color:#2563eb">{{ $ct->codigo }}</div>
                                    <div style="color:#64748b">{{ $ct->cliente->nombre ?? 'Cliente general' }} · ${{ number_format($ct->total, 2) }}</div>
                                    @if($ct->created_at)
                                        <div class="cot-item-fecha" style="margin-top:2px; color:#94a3b8; font-size:10.5px; white-space:nowrap">{{ $ct->created_at->format('d-m-Y g:i A') }}</div>
                                    @endif
                                </div>
                                <button type="button" class="btn btn-sm btn-success" style="font-size:11px; padding:4px 8px; font-weight:700"
                                        onclick='cargarCotizacion(@json($ct))'>
                                    Cargar
                                </button>
                            </div>
                        @empty
                            <div style="text-align:center; color:#94a3b8; padding:1.5rem 0; font-size:12px">
                                No hay cotizaciones vigentes disponibles.
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- TAB 4: OBSERVACIONES / NOTAS --}}
                <div id="tabPosNotas" class="pos-section-body" style="display:none">
                    <label class="pos-form-label" style="margin-bottom:6px">
                        Observaciones / Notas de la Venta (Opcionales)
                    </label>
                    <textarea id="notasInput" class="form-control pos-input pos-note" style="height:180px !important"
                              placeholder="Agregar notas u observaciones de la venta..."></textarea>
                </div>
            </section>


            <!-- FOOTER -->
            <div class="pos-footer">

                <div>

                    Productos:

                    <strong id="cantProductos">
                        0
                    </strong>

                    &nbsp;&nbsp;

                    Cantidad total:

                    <strong id="cantTotalUnidades">
                        0
                    </strong>

                </div>


                <div class="text-right">

                    Percepción (0%):
                    <strong>$0.00</strong>

                    &nbsp;&nbsp;&nbsp;

                    Retención (0%):
                    <strong>$0.00</strong>

                </div>

            </div>

        </main>


        <!-- ====================================================
             RESUMEN DERECHO
             ==================================================== -->

        <aside class="pos-right">

            <div class="pos-summary">

                <div class="pos-summary-title">
                    <i class="fa-solid fa-receipt"></i> Resumen de Pago
                </div>


                <div class="pos-summary-body">

                    <div class="pos-summary-line">

                        <span>
                            Gravado
                        </span>

                        <span id="summaryGravado">
                            $0.00
                        </span>

                    </div>


                    <div class="pos-summary-line">

                        <span>
                            Venta Exenta
                        </span>

                        <span>
                            $0.00
                        </span>

                    </div>


                    <div class="pos-summary-line">

                        <span>
                            IVA (13%)
                        </span>

                        <span id="summaryIva">
                            $0.00
                        </span>

                    </div>


                    <div class="pos-summary-line">

                        <span>
                            Descuento Global ($)
                        </span>

                        <input
                            id="descuentoGlobal"
                            type="number"
                            class="form-control pos-input text-right"
                            value="0"
                            min="0"
                            step="0.01"
                            style="width:100px">

                    </div>


                    <div class="pos-summary-line">

                        <span>
                            Retención ($)
                        </span>

                        <input
                            id="retencionGlobal"
                            type="number"
                            class="form-control pos-input text-right"
                            value="0"
                            min="0"
                            step="0.01"
                            style="width:100px">

                    </div>


                    <div class="pos-total-line">

                        <span>
                            Total:
                        </span>

                        <span id="summaryTotal">
                            $0.00
                        </span>

                    </div>


                    <!-- CONFIGURACIÓN PDF -->
                    <div class="pos-config-title">
                        Configuración de Impresión / PDF
                    </div>


                    <div class="pos-form-group">

                        <label class="pos-form-label">
                            Nombre / Razón Social del Cliente:
                        </label>

                        <input
                            id="razonSocial"
                            type="text"
                            class="form-control pos-input"
                            placeholder="Nombre o razón social del cliente...">

                    </div>


                    <div class="pos-form-group">

                        <label class="pos-form-label">
                            Tipo de Documento:
                        </label>

                        <select
                            id="tipoDocumento"
                            class="form-control pos-input">

                            <option>
                                FACTURA DE CONSUMO FINAL
                            </option>

                            <option>
                                CREDITO FISCAL
                            </option>

                        </select>

                    </div>


                    <div class="pos-form-group">

                        <label class="pos-form-label">
                            Forma de Pago en Ticket:
                        </label>

                        <select
                            id="formaPagoTicket"
                            class="form-control pos-input">

                            <option>
                                EFECTIVO
                            </option>

                            <option>
                                TARJETA
                            </option>

                            <option>
                                TRANSFERENCIA
                            </option>

                        </select>

                    </div>


                    <button
                        type="button"
                        class="pos-final-btn"
                        onclick="abrirModalPago()">

                        Emitir Documento y Finalizar [F10]

                    </button>

                </div>

            </div>

        </aside>

    </div>

</div>


<!-- ============================================================
     FORMULARIO REAL DE VENTA
     ============================================================ -->

<form
    id="ventaForm"
    method="POST"
    action="{{ route('ventas.guardar') }}">

    @csrf

    <input
        type="hidden"
        name="items"
        id="itemsInput">
    <input type="hidden" name="preventa_id" id="preventaIdHidden" value="">
    <input type="hidden" name="cotizacion_id" id="cotizacionIdHidden" value="">

    <input
        type="hidden"
        name="subtotal"
        id="subtotalInput">

    <input
        type="hidden"
        name="descuento"
        id="descuentoInput"
        value="0">

    <input
        type="hidden"
        name="total"
        id="totalInput">

    <input
        type="hidden"
        name="tipo_venta"
        id="tipoVentaInput"
        value="contado">

    <input
        type="hidden"
        name="metodo_pago"
        id="metodoPagoInput"
        value="efectivo">

    <input
        type="hidden"
        name="efectivo_recibido"
        id="efectivoRecibidoInput"
        value="0">

    <input
        type="hidden"
        name="cliente_id"
        id="clienteIdHidden">

    <input
        type="hidden"
        name="razon_social_cliente"
        id="razonSocialHidden">

    <input
        type="hidden"
        name="documento_cliente"
        id="documentoClienteHidden">

    <input
        type="hidden"
        name="nrc_cliente"
        id="nrcClienteHidden">

    <input
        type="hidden"
        name="direccion_cliente"
        id="direccionClienteHidden">

    <input
        type="hidden"
        name="telefono_cliente"
        id="telefonoClienteHidden">

    <input
        type="hidden"
        name="tipo_documento"
        id="tipoDocumentoHidden">

    <input
        type="hidden"
        name="forma_pago_ticket"
        id="formaPagoTicketHidden">

    <input
        type="hidden"
        name="notas"
        id="notasHidden">

</form>


<!-- ============================================================
     F2 FACTURAR
     ============================================================ -->

<div
    id="modalPagoF2"
    class="modal-f2-fullscreen">

    <div class="modal-f2-panel">

        <!-- HEADER F2 -->

        <div class="modal-f2-header">

            <div>

                <h4 class="modal-f2-title">
                    VENTAS
                </h4>

                <div class="modal-f2-breadcrumb">
                    Dashboard &gt; Ventas
                </div>

            </div>


            <div class="top-values-bar">

                <div class="val-box green">

                    <small>
                        GRAVADO $
                    </small>

                    <span id="mGravado">
                        0.00
                    </span>

                </div>


                <div class="val-box red">

                    <small>
                        IVA $
                    </small>

                    <span id="mIva">
                        0.00
                    </span>

                </div>


                <div class="val-box green">

                    <small>
                        SUBTOTAL $
                    </small>

                    <span id="mSubtotal">
                        0.00
                    </span>

                </div>


                <div class="val-box red">

                    <small>
                        RETENCIÓN $
                    </small>

                    <span id="mRetencion">
                        0.00
                    </span>

                </div>


                <div class="val-box red">

                    <small>
                        A PAGAR $
                    </small>

                    <span id="mAPagar">
                        0.00
                    </span>

                </div>


                <button
                    type="button"
                    class="f2-close"
                    onclick="cerrarModalPago()">

                    &times;

                </button>

            </div>

        </div>


        <!-- BODY F2 -->

        <div class="modal-f2-body">


            <!-- ================================================
                 COLUMNA PAGOS
                 ================================================ -->

            <div class="f2-payment-column">


                <div class="f2-total-grid">

                    <div class="card-pay-cyan">

                        <span class="f2-card-label">
                            A PAGAR
                        </span>

                        <span
                            class="f2-money"
                            id="cAPagar">
                            $ 0.00
                        </span>

                    </div>


                    <div class="card-pay-orange">

                        <span class="f2-coin">
                            <i class="fa-solid fa-coins"></i>
                        </span>

                        <span class="f2-card-label">
                            CAMBIO
                        </span>

                        <span
                            class="f2-money"
                            id="cCambio">
                            0.00
                        </span>

                    </div>

                </div>


                <!-- CONTADO / CREDITO -->

                <div class="toggle-contado-credito">

                    <button
                        type="button"
                        id="bContado"
                        class="btn-toggle-img2 active"
                        onclick="setTipoModal('contado')">

                        CONTADO

                    </button>


                    <button
                        type="button"
                        id="bCredito"
                        class="btn-toggle-img2"
                        onclick="setTipoModal('credito')">

                        CREDITO

                    </button>

                </div>


                <!-- PAGOS -->

                <div class="f2-payment-card">


                    <!-- EFECTIVO -->

                    <div class="f2-payment-section">

                        <label class="f2-payment-label">
                            EFECTIVO
                        </label>

                        <input
                            type="number"
                            id="mEfectivo"
                            class="f2-payment-input"
                            placeholder="Monto Efectivo"
                            step="0.01"
                            min="0"
                            oninput="calcCambioImg2()">

                    </div>


                    <!-- TARJETA (Oculto: exclusivo efectivo) -->

                    <div class="f2-payment-section" style="display:none">

                        <label class="f2-payment-label">
                            TARJETA
                        </label>

                        <div class="f2-payment-row">

                            <input
                                type="number"
                                id="mTarjeta"
                                class="f2-payment-input f2-payment-input-small"
                                placeholder="Monto Tarjeta"
                                min="0"
                                step="0.01">

                            <input
                                type="text"
                                id="mTarjetaAutorizacion"
                                class="f2-payment-input f2-payment-input-small"
                                placeholder="Número de transacción o autorización">

                        </div>

                    </div>


                    <!-- TRANSFERENCIA (Oculto: exclusivo efectivo) -->

                    <div class="f2-payment-section" style="display:none">

                        <label class="f2-payment-label">
                            TRANSFERENCIA
                        </label>

                        <div class="f2-payment-row">

                            <input
                                type="number"
                                id="mTransferencia"
                                class="f2-payment-input f2-payment-input-small"
                                placeholder="Monto Transferencia"
                                min="0"
                                step="0.01">

                            <input
                                type="text"
                                id="mTransferenciaAutorizacion"
                                class="f2-payment-input f2-payment-input-small"
                                placeholder="Número de transacción o autorización">

                        </div>

                    </div>


                </div>

            </div>


            <!-- ================================================
                 COLUMNA VENTA
                 ================================================ -->

            <div class="f2-sale-column">

                <div class="f2-sale-header">

                    <h6 class="f2-sale-title">
                        Venta
                    </h6>

                    <button
                        type="button"
                        class="btn-finalizar-img2"
                        onclick="confirmarYGuardarVenta()">

                        FINALIZAR <i class="fa-solid fa-check"></i>

                    </button>

                </div>


                <div class="f2-sale-card">

                    <div class="f2-sale-table-wrap">

                        <table class="f2-sale-table">

                            <thead>

                                <tr>

                                    <th>
                                        DESCRIPCIÓN
                                    </th>

                                    <th class="text-center">
                                        CANTIDAD
                                    </th>

                                    <th class="text-right">
                                        SUBTOTAL
                                    </th>

                                    <th class="text-center">
                                        ACCIÓN
                                    </th>

                                </tr>

                            </thead>

                            <tbody id="modalBodyImg2">

                                <tr>

                                    <td
                                        colspan="4"
                                        class="text-center text-muted py-3">

                                        Sin productos

                                    </td>

                                </tr>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


@push('scripts')

<script>

/* ============================================================
   CARRITO
   ============================================================ */

const cart = {};

let timer;


/* ============================================================
   TECLAS RÁPIDAS
   ============================================================ */

document.addEventListener('keydown', function(e){

    if(e.key === 'F2'){

        e.preventDefault();

        abrirModalPago();

    }

    else if(e.key === 'F8'){

        e.preventDefault();

        confirmarYGuardarVenta();

    }

    else if(e.key === 'F10'){

        e.preventDefault();

        confirmarYGuardarVenta();

    }

    else if(e.key === 'Escape'){

        cerrarModalPago();

    }

    else if(
        e.key === 'Enter' &&
        !e.isComposing &&
        !e.shiftKey &&
        !e.ctrlKey &&
        !e.altKey &&
        !e.metaKey
    ){

        const modalF2 = document.getElementById('modalPagoF2');
        const enModal = modalF2 && modalF2.style.display === 'flex';

        if(enModal && e.target && e.target.tagName !== 'TEXTAREA'){
            e.preventDefault();
            confirmarYGuardarVenta();
        }

    }

});


/* ============================================================
   CLIENTE
   ============================================================ */

document
    .getElementById('clienteSelect')
    .addEventListener('change', function(){

        const option =
            this.options[this.selectedIndex];

        const get = name =>
            option.dataset[name] || '';


        document.getElementById('razonSocial').value =
            get('nombre');

        document.getElementById('documentoCliente').value =
            get('documento');

        document.getElementById('nrcCliente').value =
            get('nrc');

        document.getElementById('direccionCliente').value =
            get('direccion');

        document.getElementById('telefonoCliente').value =
            get('telefono');

        if (document.getElementById('deptoCliente')) document.getElementById('deptoCliente').value = get('departamento');
        if (document.getElementById('municipioCliente')) document.getElementById('municipioCliente').value = get('municipio');
        if (document.getElementById('giroCliente')) document.getElementById('giroCliente').value = get('giro');
        if (document.getElementById('emailCliente')) document.getElementById('emailCliente').value = get('email');

    });


/* ============================================================
   BUSCAR PRODUCTOS
   ============================================================ */

document
    .getElementById('searchProducto')
    .addEventListener('input', function(){

        clearTimeout(timer);

        timer = setTimeout(
            () => doSearch(this.value.trim()),
            300
        );

    });


async function doSearch(term){

    const box =
        document.getElementById('searchResults');


    if(term.length < 2){

        box.innerHTML = '';

        return;

    }


    try{

        const res = await fetch(
            `{{ route('productos.buscar') }}?q=${encodeURIComponent(term)}`
        );

        const list = await res.json();


        if(!list.length){

            box.innerHTML =
                '<div class="search-item text-muted">Sin resultados</div>';

            return;

        }


        box.innerHTML = list.map(p => `

            <div
                class="search-item"
                onclick='addToCart(${JSON.stringify(p)})'>

                <strong>
                    ${escapeHtml(p.nombre)}
                </strong>

                <span
                    style="
                        float:right;
                        font-weight:800;
                        color:#2563d4;
                    ">

                    $${parseFloat(p.precio_venta).toFixed(2)}

                </span>

                <br>

                <small class="text-muted">

                    Código:
                    ${escapeHtml(p.codigo_barras || '—')}

                    |

                    Stock:
                    ${p.stock}

                </small>

            </div>

        `).join('');

    }
    catch(err){

        box.innerHTML =
            '<div class="search-item text-danger">No fue posible buscar productos.</div>';

    }

}


/* ============================================================
   SEGURIDAD HTML
   ============================================================ */

function escapeHtml(value){

    return String(value).replace(
        /[&<>'"]/g,
        c => ({
            '&':'&amp;',
            '<':'&lt;',
            '>':'&gt;',
            "'":'&#39;',
            '"':'&quot;'
        }[c])
    );

}


/* ============================================================
   AGREGAR PRODUCTO
   ============================================================ */

function addToCart(p){

    document.getElementById('searchResults').innerHTML = '';

    document.getElementById('searchProducto').value = '';

    document.getElementById('searchProducto').focus();


    if(p.stock <= 0){

        alert('Sin stock disponible.');

        return;

    }


    if(cart[p.id]){

        if(cart[p.id].cantidad >= p.stock){

            alert(
                'Stock insuficiente. Máximo disponible: ' +
                p.stock
            );

            return;

        }

        cart[p.id].cantidad++;

    }
    else{

        cart[p.id] = {
            ...p,
            cantidad:1
        };

    }


    renderCart();

}


/* ============================================================
   ELIMINAR PRODUCTO
   ============================================================ */

function removeFromCart(id){

    delete cart[id];

    renderCart();

}


/* ============================================================
   CANTIDAD
   ============================================================ */

function updateQty(id,val){

    cart[id].cantidad =
        Math.min(
            Math.max(
                1,
                parseInt(val) || 1
            ),
            cart[id].stock
        );

    renderCart();

}


/* ============================================================
   RENDER CARRITO
   ============================================================ */

function renderCart(){

    const ids = Object.keys(cart);

    const tbody =
        document.getElementById('cartBody');

    const modalTbody =
        document.getElementById('modalBodyImg2');


    if(!ids.length){

        tbody.innerHTML = `

            <tr id="emptyCart">

                <td
                    colspan="11"
                    class="text-center text-muted py-4">

                    No hay productos en el carrito.

                </td>

            </tr>

        `;


        modalTbody.innerHTML = `

            <tr>

                <td
                    colspan="4"
                    class="text-center text-muted py-3">

                    Sin productos

                </td>

            </tr>

        `;


        document.getElementById(
            'cantProductos'
        ).textContent = '0';


        document.getElementById(
            'cantTotalUnidades'
        ).textContent = '0';


        // Si el carrito quedó vacío, desvincular preventa/cotización cargada
        const prevHidden = document.getElementById('preventaIdHidden');
        const cotHidden = document.getElementById('cotizacionIdHidden');
        if (prevHidden) prevHidden.value = '';
        if (cotHidden) cotHidden.value = '';


        recalc(0);

        return;

    }


    let totalUnits = 0;

    let idx = 1;


    /* TABLA PRINCIPAL */

    tbody.innerHTML = ids.map(id => {

        const i = cart[id];

        totalUnits += i.cantidad;


        const img =
            i.imagen
                ? '/storage/' + i.imagen
                : 'https://via.placeholder.com/40';


        const subtotal =
            parseFloat(i.precio_venta) *
            i.cantidad;


        const categoria =
            (i.categoria && typeof i.categoria === 'object')
                ? (i.categoria.nombre || 'General')
                : (i.categoria || 'General');


        return `

            <tr>

                <td>
                    ${idx++}
                </td>


                <td>

                    <img
                        src="${img}"
                        class="product-img"
                        alt="">

                </td>


                <td>

                    <div class="product-name">
                        ${escapeHtml(i.nombre)}
                    </div>

                </td>


                <td class="product-category">

                    ${escapeHtml(categoria)}

                </td>


                <td class="stock-value">
                    ${i.stock}
                </td>


                <td>

                    <div class="qty-control">

                        <button
                            type="button"
                            class="qty-btn"
                            onclick="updateQty(
                                ${id},
                                ${i.cantidad - 1}
                            )">

                            −

                        </button>


                        <input
                            type="text"
                            class="qty-input"
                            value="${i.cantidad}"
                            readonly>


                        <button
                            type="button"
                            class="qty-btn"
                            onclick="updateQty(
                                ${id},
                                ${i.cantidad + 1}
                            )">

                            +

                        </button>

                    </div>

                </td>


                <td class="price-cell">

                    $${parseFloat(
                        i.precio_venta
                    ).toFixed(2)}

                </td>


                <td>

                    <div class="discount-control">

                        <input
                            type="number"
                            class="discount-input"
                            value="0"
                            min="0"
                            step="0.01">

                        <select
                            class="discount-type">

                            <option>%</option>
                            <option>$</option>

                        </select>

                    </div>

                </td>


                <td>
                    13%
                </td>


                <td class="subtotal">

                    $${subtotal.toFixed(2)}

                </td>


                <td class="text-center">

                    <button
                        type="button"
                        class="btn btn-sm btn-outline-danger action-icon"
                        onclick="removeFromCart(${id})">

                        <i class="fa-solid fa-trash"></i>

                    </button>

                </td>

            </tr>

        `;

    }).join('');


    /* TABLA F2 */

    modalTbody.innerHTML = ids.map(id => {

        const i = cart[id];

        const subtotal =
            parseFloat(i.precio_venta) *
            i.cantidad;


        return `

            <tr>

                <td>

                    <div class="f2-sale-product">

                        ${escapeHtml(i.nombre)}

                    </div>

                    <small class="text-muted">

                        ${escapeHtml(i.codigo_barras || '')}

                    </small>

                </td>


                <td class="text-center">

                    ${i.cantidad}

                </td>


                <td class="text-right f2-sale-price">

                    $${subtotal.toFixed(2)}

                </td>


                <td class="text-center">

                    <button
                        type="button"
                        class="f2-delete"
                        onclick="removeFromCart(${id})">

                        <i class="fa-solid fa-trash"></i>

                    </button>

                </td>

            </tr>

        `;

    }).join('');


    document.getElementById(
        'cantProductos'
    ).textContent = ids.length;


    document.getElementById(
        'cantTotalUnidades'
    ).textContent = totalUnits;


    const subtotalTotal =
        ids.reduce(
            (sum,id) =>
                sum +
                (
                    parseFloat(
                        cart[id].precio_venta
                    ) || 0
                ) *
                cart[id].cantidad,
            0
        );


    recalc(subtotalTotal);

}


/* ============================================================
   RECALCULAR
   ============================================================ */

function recalc(sub){

    const descuento =
        parseFloat(
            document.getElementById(
                'descuentoGlobal'
            ).value
        ) || 0;


    const retencion =
        parseFloat(
            document.getElementById(
                'retencionGlobal'
            ).value
        ) || 0;


    const totalVenta =
        Math.max(
            0,
            sub - descuento
        );
    const base = totalVenta;

    // IVA 13% integrado en el precio de venta (El Salvador):
    const gravado =
        totalVenta > 0 ? (totalVenta / 1.13) : 0;

    const iva =
        totalVenta - gravado;

    const total =
        Math.max(
            0,
            totalVenta - retencion
        );


    const money =
        value =>
            '$' + Number(value).toFixed(2);


    /* RESUMEN PRINCIPAL */

    document.getElementById(
        'lblGravado'
    ).textContent =
        money(gravado);


    document.getElementById(
        'lblIva'
    ).textContent =
        money(iva);


    document.getElementById(
        'lblTotal'
    ).textContent =
        money(total);


    document.getElementById(
        'lblTotalTabla'
    ).textContent =
        money(sub);


    document.getElementById(
        'summaryGravado'
    ).textContent =
        money(gravado);


    document.getElementById(
        'summaryIva'
    ).textContent =
        money(iva);


    document.getElementById(
        'summaryTotal'
    ).textContent =
        money(total);


    /* F2 */

    document.getElementById(
        'mGravado'
    ).textContent =
        gravado.toFixed(2);


    document.getElementById(
        'mIva'
    ).textContent =
        iva.toFixed(2);


    document.getElementById(
        'mSubtotal'
    ).textContent =
        base.toFixed(2);


    document.getElementById(
        'mRetencion'
    ).textContent =
        retencion.toFixed(2);


    document.getElementById(
        'mAPagar'
    ).textContent =
        total.toFixed(2);


    document.getElementById(
        'cAPagar'
    ).textContent =
        '$ ' + total.toFixed(2);


    document.getElementById(
        'descuentoInput'
    ).value =
        descuento.toFixed(2);


    calcCambioImg2();

}


/* ============================================================
   DESCUENTO / RETENCION
   ============================================================ */

document
    .getElementById('descuentoGlobal')
    .addEventListener(
        'input',
        () => {

            const ids =
                Object.keys(cart);


            const subtotal =
                ids.reduce(
                    (sum,id) =>
                        sum +
                        (
                            parseFloat(
                                cart[id].precio_venta
                            ) || 0
                        ) *
                        cart[id].cantidad,
                    0
                );


            recalc(subtotal);

        }
    );


document
    .getElementById('retencionGlobal')
    .addEventListener(
        'input',
        () => {

            const ids =
                Object.keys(cart);


            const subtotal =
                ids.reduce(
                    (sum,id) =>
                        sum +
                        (
                            parseFloat(
                                cart[id].precio_venta
                            ) || 0
                        ) *
                        cart[id].cantidad,
                    0
                );


            recalc(subtotal);

        }
    );


/* ============================================================
   ABRIR F2
   ============================================================ */

function abrirModalPago(){

    if(!Object.keys(cart).length){

        alert(
            'Carrito vacío. Agrega al menos un producto.'
        );

        return;

    }


    const modal =
        document.getElementById(
            'modalPagoF2'
        );


    modal.classList.remove(
        'is-closing'
    );


    modal.style.display = 'flex';


    /*
     * Fuerza el navegador a reconocer
     * el estado inicial antes de animar.
     */

    void modal.offsetWidth;


    requestAnimationFrame(() => {

        modal.classList.add(
            'is-open'
        );

    });


    setTimeout(() => {

        const efectivo =
            document.getElementById(
                'mEfectivo'
            );

        if(
            document
                .getElementById(
                    'tipoVentaInput'
                )
                .value === 'contado'
        ){

            efectivo.focus();

        }

    },500);

}


/* ============================================================
   CERRAR F2
   ============================================================ */

function cerrarModalPago(){

    const modal =
        document.getElementById(
            'modalPagoF2'
        );


    if(
        modal.style.display === 'none' ||
        !modal.style.display
    ){

        return;

    }


    modal.classList.remove(
        'is-open'
    );


    modal.classList.add(
        'is-closing'
    );


    setTimeout(() => {

        modal.style.display = 'none';

        modal.classList.remove(
            'is-closing'
        );

    },300);

}


/* ============================================================
   CONTADO / CREDITO
   ============================================================ */

function setTipoModal(tipo){

    document.getElementById(
        'tipoVentaInput'
    ).value = tipo;


    document
        .getElementById('bContado')
        .classList.toggle(
            'active',
            tipo === 'contado'
        );


    document
        .getElementById('bCredito')
        .classList.toggle(
            'active',
            tipo === 'credito'
        );


    if(tipo === 'credito'){

        document.getElementById(
            'mEfectivo'
        ).value = '0';

        document.getElementById(
            'cCambio'
        ).textContent = '0.00';

    }
    else{

        document
            .getElementById(
                'mEfectivo'
            )
            .focus();

    }

}


/* ============================================================
   CAMBIO
   ============================================================ */

function calcCambioImg2(){

    const total =
        parseFloat(
            document.getElementById(
                'mAPagar'
            ).textContent
        ) || 0;


    const efectivo =
        parseFloat(
            document.getElementById(
                'mEfectivo'
            ).value
        ) || 0;


    const cambio =
        Math.max(
            0,
            efectivo - total
        );


    document.getElementById(
        'cCambio'
    ).textContent =
        cambio.toFixed(2);


    document.getElementById(
        'efectivoRecibidoInput'
    ).value =
        efectivo.toFixed(2);

}


/* ============================================================
   SINCRONIZAR DATOS DEL CLIENTE
   ============================================================ */

function sincronizarDatosCliente(){

    /*
     * IMPORTANTE:
     * Estos valores son los que realmente se mandan
     * al controlador y posteriormente al PDF.
     */

    document.getElementById(
        'clienteIdHidden'
    ).value =
        document.getElementById(
            'clienteSelect'
        ).value;


    document.getElementById(
        'razonSocialHidden'
    ).value =
        document.getElementById(
            'razonSocial'
        ).value.trim();


    document.getElementById(
        'documentoClienteHidden'
    ).value =
        document.getElementById(
            'documentoCliente'
        ).value.trim();


    document.getElementById(
        'nrcClienteHidden'
    ).value =
        document.getElementById(
            'nrcCliente'
        ).value.trim();


    document.getElementById(
        'direccionClienteHidden'
    ).value =
        document.getElementById(
            'direccionCliente'
        ).value.trim();


    document.getElementById(
        'telefonoClienteHidden'
    ).value =
        document.getElementById(
            'telefonoCliente'
        ).value.trim();


    document.getElementById(
        'tipoDocumentoHidden'
    ).value =
        document.getElementById(
            'tipoDocumento'
        ).value;


    document.getElementById(
        'formaPagoTicketHidden'
    ).value =
        document.getElementById(
            'formaPagoTicket'
        ).value;


    document.getElementById(
        'notasHidden'
    ).value =
        document.getElementById(
            'notasInput'
        ).value.trim();

}


/* ============================================================
   FINALIZAR / GUARDAR
   ============================================================ */

function confirmarYGuardarVenta(){

    const ids =
        Object.keys(cart);


    if(!ids.length){

        alert(
            'El carrito está vacío.'
        );

        return;

    }


    /*
     * El monto recibido es opcional: no se bloquea la venta
     * si se deja vacío o es menor al total.
     */

    /* ITEMS */

    const items =
        ids.map(id => {
            const c = cart[id];
            const subtotal = parseFloat(c.precio_venta) * c.cantidad;
            return {
                producto_id: c.id,
                nombre: c.nombre || '',
                cantidad: c.cantidad,
                precio: c.precio_venta,
                subtotal: subtotal,
                descuento_item: c.descuento_item || 0,
                exento: c.exento || false
            };
        });


    document.getElementById(
        'itemsInput'
    ).value =
        JSON.stringify(items);


    /* SUBTOTAL */

    document.getElementById(
        'subtotalInput'
    ).value =
        document
            .getElementById(
                'lblTotalTabla'
            )
            .textContent
            .replace('$','')
            .trim();


    /* TOTAL */

    document.getElementById(
        'totalInput'
    ).value =
        document
            .getElementById(
                'summaryTotal'
            )
            .textContent
            .replace('$','')
            .trim();


    /* CLIENTE */

    sincronizarDatosCliente();


    /* MÉTODO DE PAGO */

    const formaPago =
        document.getElementById(
            'formaPagoTicket'
        ).value;


    document.getElementById(
        'metodoPagoInput'
    ).value =
        formaPago.toLowerCase();


    /*
     * Evitamos doble envío.
     */

    const form =
        document.getElementById(
            'ventaForm'
        );


    if(form.dataset.enviando === '1'){

        return;

    }


    form.dataset.enviando = '1';


    /*
     * Deshabilitar botones para
     * evitar facturación duplicada.
     */

    document
        .querySelectorAll(
            '.btn-finalizar-img2, .pos-final-btn'
        )
        .forEach(btn => {

            btn.disabled = true;

            btn.style.opacity = '.65';

        });


    /*
     * Pre-abrir la ventana de impresión dentro del gesto del usuario;
     * tras guardar la venta se navegará al ticket con la pregunta/tiempo de espera de impresión.
     */
    let winTicket = null;
    try { winTicket = window.open('about:blank', 'ticketVenta'); } catch (err) {}

    posEnviarVentaAjax(form, winTicket);

}


/* ============================================================
   CERRAR F2 AL HACER CLICK FUERA
   ============================================================ */

document
    .getElementById('modalPagoF2')
    .addEventListener(
        'click',
        function(e){

            if(
                e.target === this
            ){

                cerrarModalPago();

            }

        }
    );


/* ============================================================
   INICIALIZAR
   ============================================================ */

document.addEventListener(
    'DOMContentLoaded',
    function(){

        /*
         * Estado inicial.
         */

        recalc(0);

    }
);


/* ============================================================
   TABS CLIENTE / PREVENTA / COTIZACIÓN / NOTAS + LIMPIAR / RESTABLECER
   ============================================================ */
function switchPosClientTab(tab, btn) {
    btn.closest('.pos-tabs-nav').querySelectorAll('.pos-tab-trigger').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const panes = {
        cliente:    document.getElementById('tabPosCliente'),
        preventa:   document.getElementById('tabPosPreventa'),
        cotizacion: document.getElementById('tabPosCotizacion'),
        notas:      document.getElementById('tabPosNotas'),
    };
    Object.keys(panes).forEach(k => {
        if (panes[k]) panes[k].style.display = (k === tab) ? 'block' : 'none';
    });
}

function restablecerClienteVarios() {
    const sel = document.getElementById('clienteSelect');
    if (sel) {
        sel.value = '';
        Array.from(sel.options).forEach(opt => opt.style.display = '');
        sel.dispatchEvent(new Event('change'));
    }
    const busq = document.getElementById('buscarClienteInput');
    if (busq) busq.value = '';
}

function limpiarCamposCliente() {
    ['documentoCliente','nrcCliente','direccionCliente','telefonoCliente','deptoCliente','municipioCliente','giroCliente','emailCliente'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.value = '';
    });
    const docEl = document.getElementById('documentoCliente');
    if (docEl) docEl.focus();
}

document.getElementById('buscarClienteInput')?.addEventListener('input', function() {
    const q = this.value.toLowerCase().trim();
    const sel = document.getElementById('clienteSelect');
    if (!sel) return;
    let firstMatch = null;
    Array.from(sel.options).forEach(opt => {
        if (!opt.value) { opt.style.display = ''; return; }
        const text = (opt.textContent + ' ' + (opt.dataset.documento || '')).toLowerCase();
        const match = !q || text.includes(q);
        opt.style.display = match ? '' : 'none';
        if (match && firstMatch === null) firstMatch = opt.value;
    });
    if (q && firstMatch !== null) {
        sel.value = firstMatch;
        sel.dispatchEvent(new Event('change'));
    }
});

document.getElementById('buscarPreventaInput')?.addEventListener('input', function() {
    const q = this.value.toLowerCase().trim();
    document.querySelectorAll('#listaPreventas .prev-item-row').forEach(row => {
        row.style.display = (!q || row.dataset.search.includes(q)) ? 'flex' : 'none';
    });
});

document.getElementById('buscarCotizacionInput')?.addEventListener('input', function() {
    const q = this.value.toLowerCase().trim();
    document.querySelectorAll('#listaCotizaciones .cot-item-row').forEach(row => {
        row.style.display = (!q || row.dataset.search.includes(q)) ? 'flex' : 'none';
    });
});

function cargarItemsEnCarrito(items, clienteId, descuento, notas, preventaId, cotizacionId) {
    Object.keys(cart).forEach(k => delete cart[k]);
    (items || []).forEach(it => {
        const prod = it.producto || {};
        const pid  = parseInt(it.producto_id || prod.id || 0, 10);
        if (!pid) return;
        const categoria = (prod.categoria && typeof prod.categoria === 'object')
            ? (prod.categoria.nombre || 'General')
            : (prod.categoria || 'General');
        cart[pid] = {
            ...prod,
            id: pid,
            nombre: it.nombre_producto || prod.nombre || 'Producto',
            codigo_barras: prod.codigo_barras || '',
            stock: (prod.stock !== undefined && prod.stock !== null) ? parseInt(prod.stock, 10) : 999,
            precio_venta: parseFloat(it.precio_unitario || prod.precio_venta || 0),
            cantidad: parseInt(it.cantidad || 1, 10) || 1,
            categoria,
            exento: !!prod.exento
        };
    });

    const sel = document.getElementById('clienteSelect');
    if (sel) {
        sel.value = clienteId ? String(clienteId) : '';
        sel.dispatchEvent(new Event('change'));
    }
    const descInput = document.getElementById('descuentoGlobal');
    if (descInput) {
        descInput.value = parseFloat(descuento || 0).toFixed(2);
    }
    const notasInput = document.getElementById('notasInput');
    if (notasInput) {
        notasInput.value = notas || '';
    }
    const prevHidden = document.getElementById('preventaIdHidden');
    if (prevHidden) {
        prevHidden.value = preventaId || '';
    }
    const cotHidden = document.getElementById('cotizacionIdHidden');
    if (cotHidden) {
        cotHidden.value = cotizacionId || '';
    }
    renderCart();
}

function cargarPreventa(prev) {
    cargarItemsEnCarrito(prev.items, prev.cliente_id, prev.descuento, prev.notas, prev.id, '');
    const firstTab = document.querySelector('.pos-tabs-nav .pos-tab-trigger');
    if (firstTab) switchPosClientTab('cliente', firstTab);
}

function cargarCotizacion(cot) {
    cargarItemsEnCarrito(cot.items, cot.cliente_id, cot.descuento, cot.notas, '', cot.id);
    const firstTab = document.querySelector('.pos-tabs-nav .pos-tab-trigger');
    if (firstTab) switchPosClientTab('cliente', firstTab);
}

function posQuitarCotizacionDeLista(cotId, cotCodigo) {
    const id = parseInt(cotId, 10);
    if (!id) return;

    const idx = cotizacionesDataList.findIndex(c => Number(c.id) === id);
    if (idx !== -1) cotizacionesDataList.splice(idx, 1);

    document.querySelectorAll('#listaCotizaciones .cot-item-row[data-cotizacion-id="' + id + '"]').forEach(el => el.remove());

    const cont = document.getElementById('listaCotizaciones');
    if (cont && !cont.querySelector('.cot-item-row')) {
        cont.innerHTML = '<div style="text-align:center; color:#94a3b8; padding:1.5rem 0; font-size:12px">No hay cotizaciones vigentes disponibles.</div>';
    }

    const count = cotizacionesDataList.length;
    const badge = document.getElementById('badgeCotizacionesVigentes');
    if (badge) {
        badge.textContent = count;
        badge.style.display = count > 0 ? '' : 'none';
    }
    const countLabel = document.getElementById('countCotizacionesVigentes');
    if (countLabel) countLabel.textContent = count;

    const cotHidden = document.getElementById('cotizacionIdHidden');
    if (cotHidden) cotHidden.value = '';

    const quick = document.getElementById('quickCotizacionInput');
    if (quick && cotCodigo && quick.value.trim().toLowerCase() === String(cotCodigo).toLowerCase()) {
        quick.value = '';
    }
}

async function guardarComoPreventa() {
    const ids = Object.keys(cart);
    if (!ids.length) {
        alert('Agrega al menos un producto al carrito para guardar la preventa.');
        return;
    }
    const items = ids.map(id => ({
        producto_id: cart[id].id,
        nombre: cart[id].nombre,
        cantidad: cart[id].cantidad,
        precio: cart[id].precio_venta,
        subtotal: cart[id].precio_venta * cart[id].cantidad
    }));

    const fd = new FormData();
    fd.append('_token', document.querySelector('meta[name="csrf-token"]').content);
    fd.append('items', JSON.stringify(items));
    fd.append('cliente_id', document.getElementById('clienteSelect')?.value || '');
    fd.append('descuento', document.getElementById('descuentoGlobal')?.value || '0');
    fd.append('notas', document.getElementById('notasInput')?.value || '');
    fd.append('estado', 'pendiente');

    try {
        const res = await fetch('{{ route("ventas.guardar") }}', {
            method: 'POST',
            body: fd,
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await res.json();
        if (data.ok) {
            alert('Preventa guardada correctamente.');
            window.location.reload();
        } else {
            alert(data.error || 'No se pudo guardar la preventa.');
        }
    } catch (e) {
        alert('Error de conexión al guardar la preventa.');
    }
}


const preventasDataList    = @json($preventas ?? []);
const cotizacionesDataList = @json($cotizacionesVigentes ?? []);
const ventaRepetirData     = @json($ventaRepetir ?? null);

if (ventaRepetirData && Array.isArray(ventaRepetirData.items)) {
    window.addEventListener('DOMContentLoaded', () => {
        if (ventaRepetirData.cliente_id && document.getElementById('clienteSelect')) {
            document.getElementById('clienteSelect').value = String(ventaRepetirData.cliente_id);
        }
        ventaRepetirData.items.forEach(it => {
            if (it.producto) {
                addToCart({
                    ...it.producto,
                    cantidad_inicial: it.cantidad || 1,
                });
            }
        });
    });
}

document.getElementById('quickCodigoInput')?.addEventListener('keydown', async function(e) {
    if (e.key !== 'Enter') return;
    e.preventDefault();
    const term = this.value.trim();
    if (!term) return;
    try {
        const res = await fetch(`{{ route('productos.buscar') }}?q=${encodeURIComponent(term)}`);
        const list = await res.json();
        if (list && list.length) {
            const exact = list.find(p => (p.codigo_barras || '').toLowerCase() === term.toLowerCase() || (p.codigo_barras2 || '').toLowerCase() === term.toLowerCase()) || list[0];
            addToCart(exact);
            this.value = '';
        } else {
            alert('No se encontró ningún producto con el código: ' + term);
        }
    } catch (err) {
        console.error(err);
    }
});

document.getElementById('quickPreventaInput')?.addEventListener('keydown', function(e) {
    if (e.key !== 'Enter') return;
    e.preventDefault();
    const q = this.value.trim().toLowerCase();
    if (!q) return;
    const match = preventasDataList.find(p => (p.codigo || '').toLowerCase() === q || (p.codigo || '').toLowerCase().includes(q));
    if (match) {
        cargarPreventa(match);
        this.value = match.codigo;
    } else {
        alert('No se encontró ninguna preventa pendiente con: ' + this.value);
    }
});

document.getElementById('quickCotizacionInput')?.addEventListener('keydown', function(e) {
    if (e.key !== 'Enter') return;
    e.preventDefault();
    const q = this.value.trim().toLowerCase();
    if (!q) return;
    const match = cotizacionesDataList.find(c => (c.codigo || '').toLowerCase() === q || (c.codigo || '').toLowerCase().includes(q));
    if (match) {
        cargarCotizacion(match);
        this.value = match.codigo;
    } else {
        alert('No se encontró ninguna cotización vigente con: ' + this.value);
    }
});

let _posVentaEmitida = null;
let _posComprobanteModo = 'ticket';
let _posToastTimer = null;

async function posEnviarVentaAjax(form, winTicket = null) {
    const fd = new FormData(form);
    try {
        const res = await fetch(form.action, {
            method: 'POST',
            body: fd,
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok || !data.ok) {
            try { if (winTicket && !winTicket.closed) winTicket.close(); } catch (e) {}
            alert(data.error || data.message || 'No se pudo emitir la venta.');
            posReactivarBotones(form);
            return;
        }
        try { if (typeof cerrarModalPago === 'function') cerrarModalPago(); } catch (e) {}

        // La cotización cargada ya se convirtió (o venció): quitarla de la lista vigente
        if (data.cotizacion) {
            try { posQuitarCotizacionDeLista(data.cotizacion.id, data.cotizacion.codigo); } catch (e) {}
        }

        // Navegar la ventana nueva al ticket con pregunta y espera de 10 segundos
        if (winTicket && !winTicket.closed) {
            try {
                winTicket.location.href = `/impresoras/ticket/${data.id}?preguntar=1`;
            } catch (e) {}
        }

        if (data.venta) {
            posAbrirComprobanteOverlay(data.venta);
        } else {
            window.location.href = `/ventas/${data.id}`;
        }
    } catch (err) {
        try { if (winTicket && !winTicket.closed) winTicket.close(); } catch (e) {}
        alert('Error de conexión al emitir la venta.');
        posReactivarBotones(form);
    }
}

function posReactivarBotones(form) {
    if (form) form.dataset.enviando = '0';
    document.querySelectorAll('.btn-finalizar-img2, .pos-final-btn').forEach(btn => {
        btn.disabled = false;
        btn.style.opacity = '1';
    });
}

function posAbrirComprobanteOverlay(venta) {
    _posVentaEmitida = venta;
    document.getElementById('posCmpCodigoBadge').textContent = venta.codigo || ('VTA-' + venta.id);
    document.getElementById('posCmpJsonBtn').href = venta.json_dte_url;
    posSetModoComprobante('ticket');

    const modal = document.getElementById('posModalComprobante');
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';

    const tipoTxt = venta.tipo_venta === 'credito' ? 'COMPROBANTE DE CRÉDITO FISCAL' : 'FACTURA DE CONSUMO FINAL';
    const toast = document.getElementById('posCmpToast');
    document.getElementById('posCmpToastTxt').textContent = `${tipoTxt} ${venta.codigo} emitida por $${Number(venta.total || 0).toFixed(2)}`;
    toast.classList.add('show');
    clearTimeout(_posToastTimer);
    _posToastTimer = setTimeout(() => toast.classList.remove('show'), 5200);
}

function posSetModoComprobante(modo) {
    if (!_posVentaEmitida) return;
    _posComprobanteModo = modo;
    const frame = document.getElementById('posCmpFrame');
    const bDte  = document.getElementById('posCmpBtnDte');
    const bTk   = document.getElementById('posCmpBtnTicket');
    if (modo === 'dte') {
        bDte.classList.add('active');
        bTk.classList.remove('active');
        frame.classList.add('is-dte');
        frame.src = _posVentaEmitida.pdf_url + (_posVentaEmitida.pdf_url.includes('?') ? '&' : '?') + 'embed=1';
    } else {
        bTk.classList.add('active');
        bDte.classList.remove('active');
        frame.classList.remove('is-dte');
        frame.src = _posVentaEmitida.ticket_url;
    }
}

function posImprimirComprobante() {
    const frame = document.getElementById('posCmpFrame');
    try {
        if (frame && frame.contentWindow) {
            frame.contentWindow.focus();
            frame.contentWindow.print();
            return;
        }
    } catch (e) {}
    if (_posVentaEmitida) {
        window.open(_posComprobanteModo === 'dte' ? _posVentaEmitida.pdf_url : _posVentaEmitida.ticket_url, '_blank');
    }
}

function posEnviarCorreo() {
    if (!_posVentaEmitida) return;
    const v = _posVentaEmitida;
    const asunto = encodeURIComponent(`Comprobante ${v.codigo} - Apex Technology`);
    const cuerpo = encodeURIComponent(`Estimado/a ${v.cliente_nombre},\n\nAdjuntamos los datos de su comprobante ${v.codigo} por un total de $${Number(v.total).toFixed(2)}.\n\nGracias por su compra.`);
    window.location.href = `mailto:${encodeURIComponent(v.cliente_email || '')}?subject=${asunto}&body=${cuerpo}`;
}

function posEnviarWhatsapp() {
    if (!_posVentaEmitida) return;
    const v = _posVentaEmitida;
    const digits = (v.cliente_telefono || '').replace(/\D+/g, '');
    const phone = digits ? (digits.length === 8 ? '503' + digits : digits) : '';
    const msg = encodeURIComponent(`Hola ${v.cliente_nombre}, su comprobante *${v.codigo}* ha sido emitido por *$${Number(v.total).toFixed(2)}*. ¡Gracias por su compra!`);
    window.open(phone ? `https://wa.me/${phone}?text=${msg}` : `https://wa.me/?text=${msg}`, '_blank');
}

function posCerrarComprobanteYNuevaVenta() {
    const modal = document.getElementById('posModalComprobante');
    modal.classList.remove('open');
    document.body.style.overflow = '';
    document.getElementById('posCmpFrame').src = 'about:blank';
    document.getElementById('posCmpToast').classList.remove('show');

    // Recargar Nueva Venta para limpiar carrito, refrescar stock y saldo de caja
    window.location.href = @json(route('ventas.nueva'));
}

/* ============================================================
   TIPO IMPRESIÓN: SELECT CON BÚSQUEDA
   ============================================================ */
(function initTipoImpresionSelect(){
    const widget = document.getElementById('tipoImpresionWidget');
    if (!widget) return;

    const hidden   = document.getElementById('tipoImpresion');
    const toggle   = document.getElementById('tipoImpresionToggle');
    const valueEl  = document.getElementById('tipoImpresionValue');
    const drop     = document.getElementById('tipoImpresionDrop');
    const search   = document.getElementById('tipoImpresionSearch');
    const list     = document.getElementById('tipoImpresionList');
    const empty    = document.getElementById('tipoImpresionEmpty');
    const tipoDoc  = document.getElementById('tipoDocumento');
    const options  = Array.from(list.querySelectorAll('.pos-ss-opt'));
    let visibles   = [];
    let activeIdx  = -1;

    const IMPRESION_A_DOC = {
        'DOC. VENTA': 'FACTURA DE CONSUMO FINAL',
        'COMPROBANTE CREDITO FISCAL': 'CREDITO FISCAL'
    };
    const DOC_A_IMPRESION = {
        'FACTURA DE CONSUMO FINAL': 'DOC. VENTA',
        'CREDITO FISCAL': 'COMPROBANTE CREDITO FISCAL'
    };

    function normalizar(texto){
        return String(texto || '')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .trim();
    }

    function estaAbierto(){
        return widget.classList.contains('is-open');
    }

    function setActive(opt){
        options.forEach(function(o){ o.classList.toggle('is-active', o === opt); });
        activeIdx = opt ? visibles.indexOf(opt) : -1;
        if (opt) {
            search.setAttribute('aria-activedescendant', opt.id);
        } else {
            search.removeAttribute('aria-activedescendant');
        }
    }

    function filtrar(){
        const q = normalizar(search.value);
        visibles = [];
        options.forEach(function(opt){
            const coincide = !q || normalizar(opt.dataset.value).indexOf(q) !== -1;
            opt.hidden = !coincide;
            if (coincide) visibles.push(opt);
        });
        empty.hidden = visibles.length > 0;
        if (!visibles.length) {
            setActive(null);
            return;
        }
        const seleccionada = visibles.find(function(o){ return o.dataset.value === hidden.value; });
        const activa = seleccionada || visibles[0];
        setActive(activa);
        if (activa && activa.scrollIntoView) activa.scrollIntoView({ block: 'nearest' });
    }

    function abrir(){
        if (estaAbierto()) return;
        widget.classList.add('is-open');
        drop.hidden = false;
        toggle.setAttribute('aria-expanded', 'true');
        search.value = '';
        filtrar();
        search.focus();
    }

    function cerrar(){
        if (!estaAbierto()) return;
        widget.classList.remove('is-open');
        drop.hidden = true;
        toggle.setAttribute('aria-expanded', 'false');
        setActive(null);
    }

    function emitirCambio(valor, sincronizarDoc){
        options.forEach(function(o){
            o.setAttribute('aria-selected', o.dataset.value === valor ? 'true' : 'false');
        });
        hidden.value = valor;
        valueEl.textContent = valor;
        toggle.title = valor;
        if (sincronizarDoc && tipoDoc) {
            const doc = IMPRESION_A_DOC[valor];
            if (doc) {
                const existe = Array.from(tipoDoc.options).some(function(o){ return o.value === doc; });
                if (existe && tipoDoc.value !== doc) tipoDoc.value = doc;
            }
        }
        hidden.dispatchEvent(new Event('change', { bubbles: true }));
    }

    function seleccionar(valor, opciones){
        opciones = opciones || {};
        const opt = options.find(function(o){ return o.dataset.value === valor; });
        if (!opt) return;
        emitirCambio(valor, opciones.sincronizarDoc !== false);
        cerrar();
        if (opciones.devolverFoco !== false) toggle.focus();
    }

    function mover(delta){
        if (!visibles.length) return;
        let idx = activeIdx;
        if (idx < 0) idx = delta > 0 ? -1 : 0;
        idx = (idx + delta + visibles.length) % visibles.length;
        setActive(visibles[idx]);
        visibles[idx].scrollIntoView({ block: 'nearest' });
    }

    toggle.addEventListener('click', function(){
        if (estaAbierto()) cerrar();
        else abrir();
    });

    toggle.addEventListener('keydown', function(e){
        if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
            e.preventDefault();
            e.stopPropagation();
            if (!estaAbierto()) abrir();
            if (e.key === 'ArrowUp') mover(-1);
        } else if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            e.stopPropagation();
            if (estaAbierto()) cerrar();
            else abrir();
        } else if (e.key === 'Escape' && estaAbierto()) {
            e.preventDefault();
            e.stopPropagation();
            cerrar();
        }
    });

    search.addEventListener('input', filtrar);

    search.addEventListener('keydown', function(e){
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            e.stopPropagation();
            mover(1);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            e.stopPropagation();
            mover(-1);
        } else if (e.key === 'Enter') {
            e.preventDefault();
            e.stopPropagation();
            const activa = visibles[activeIdx] || visibles[0];
            if (activa) seleccionar(activa.dataset.value);
        } else if (e.key === 'Escape') {
            e.preventDefault();
            e.stopPropagation();
            cerrar();
            toggle.focus();
        } else if (e.key === 'Tab') {
            cerrar();
        }
    });

    options.forEach(function(opt){
        opt.addEventListener('mouseenter', function(){ setActive(opt); });
        opt.addEventListener('mousedown', function(e){ e.preventDefault(); });
        opt.addEventListener('click', function(){ seleccionar(opt.dataset.value); });
    });

    document.addEventListener('mousedown', function(e){
        if (estaAbierto() && !widget.contains(e.target)) cerrar();
    });

    widget.addEventListener('focusout', function(e){
        if (estaAbierto() && !widget.contains(e.relatedTarget)) cerrar();
    });

    if (tipoDoc) {
        const docActual = String(tipoDoc.value || '').trim();
        if (!DOC_A_IMPRESION[docActual] || DOC_A_IMPRESION[docActual] !== hidden.value) {
            const inicial = DOC_A_IMPRESION[docActual];
            if (inicial) emitirCambio(inicial, false);
        }

        tipoDoc.addEventListener('change', function(){
            const valor = DOC_A_IMPRESION[String(tipoDoc.value || '').trim()];
            if (valor && valor !== hidden.value) emitirCambio(valor, false);
        });
    }
})();

document.addEventListener('keydown', function(e) {
    const modal = document.getElementById('posModalComprobante');
    if (!modal || !modal.classList.contains('open')) return;
    if (e.key === 'F2' || e.key === 'Escape') {
        e.preventDefault();
        posCerrarComprobanteYNuevaVenta();
    }
});
</script>

<style>
  .pos-cmp-overlay {
    position:fixed; inset:0; z-index:99998;
    background:rgba(15, 23, 42, .86);
    backdrop-filter:blur(4px);
    display:none; flex-direction:column; align-items:center;
    padding:16px 18px 24px; overflow-y:auto;
  }
  .pos-cmp-overlay.open { display:flex; }

  .pos-cmp-bar {
    width:100%; max-width:960px;
    background:#0f172a; border:1px solid #334155; border-radius:12px;
    padding:10px 14px; display:flex; flex-direction:column; gap:10px;
    box-shadow:0 18px 40px rgba(0,0,0,.45); margin-bottom:18px;
  }
  .pos-cmp-bar-top, .pos-cmp-bar-actions {
    display:flex; align-items:center; justify-content:space-between; gap:8px; flex-wrap:wrap;
  }
  .pos-cmp-bar-actions { justify-content:flex-start; }
  .pos-cmp-btn {
    display:inline-flex; align-items:center; gap:6px; height:32px; padding:0 11px;
    border-radius:8px; border:1px solid #334155; background:#1e293b; color:#e2e8f0;
    font-size:12px; font-weight:700; cursor:pointer; text-decoration:none; transition:.15s; white-space:nowrap;
  }
  .pos-cmp-btn:hover { background:#334155; color:#fff; }
  .pos-cmp-btn.active { background:#ffffff; color:#0f172a; border-color:#ffffff; }
  .pos-cmp-btn-blue { background:#2563eb; border-color:#2563eb; color:#fff; }
  .pos-cmp-btn-blue:hover { background:#1d4ed8; }
  .pos-cmp-status {
    display:inline-flex; align-items:center; gap:7px; font-size:12.5px; font-weight:700; color:#4ade80;
  }
  .pos-cmp-seg {
    display:inline-flex; background:#020617; border:1px solid #334155; border-radius:9px; padding:2px; gap:2px;
  }
  .pos-cmp-close {
    margin-left:auto; background:transparent; border:none; color:#94a3b8; font-size:18px; cursor:pointer; padding:2px 6px;
  }
  .pos-cmp-close:hover { color:#fff; }

  .pos-cmp-frame {
    width:360px; max-width:100%; height:640px; min-height:520px;
    background:#fff; border:none; border-radius:12px;
    box-shadow:0 24px 60px rgba(0,0,0,.55);
    transition:width .2s ease;
  }
  .pos-cmp-frame.is-dte { width:920px; height:76vh; }

  .pos-cmp-toast {
    position:fixed; right:22px; bottom:20px; z-index:99999;
    background:#0f172a; color:#fff; border:1px solid #334155;
    padding:12px 18px; border-radius:12px; font-size:12.5px; font-weight:700;
    box-shadow:0 18px 36px rgba(0,0,0,.45);
    display:none; align-items:center; gap:9px;
  }
  .pos-cmp-toast.show { display:flex; }
</style>

<div id="posModalComprobante" class="pos-cmp-overlay" role="dialog" aria-modal="true">
  <div class="pos-cmp-bar">
    <div class="pos-cmp-bar-top">
      <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
        <button type="button" class="pos-cmp-btn" onclick="posCerrarComprobanteYNuevaVenta()">
          <i class="fa-solid fa-arrow-left"></i> Nueva Venta [F2]
        </button>
        <span class="pos-cmp-status">
          <i class="fa-regular fa-circle-check"></i>
          <span>Venta emitida y transmitida &middot; <strong id="posCmpCodigoBadge">VTA-000000</strong></span>
        </span>
      </div>
      <button type="button" class="pos-cmp-close" onclick="posCerrarComprobanteYNuevaVenta()" title="Cerrar">&times;</button>
    </div>

    <div class="pos-cmp-bar-actions">
      <div class="pos-cmp-seg">
        <button type="button" id="posCmpBtnDte" class="pos-cmp-btn" style="border:none" onclick="posSetModoComprobante('dte')">
          <i class="fa-regular fa-file-lines"></i> DTE Carta
        </button>
        <button type="button" id="posCmpBtnTicket" class="pos-cmp-btn active" style="border:none" onclick="posSetModoComprobante('ticket')">
          <i class="fa-solid fa-receipt"></i> Ticket 80mm
        </button>
      </div>

      <a id="posCmpJsonBtn" href="#" class="pos-cmp-btn" style="color:#facc15">
        <i class="fa-solid fa-code"></i> JSON DTE
      </a>
      <button type="button" class="pos-cmp-btn" onclick="posEnviarCorreo()">
        <i class="fa-regular fa-envelope"></i> Correo
      </button>
      <button type="button" class="pos-cmp-btn" style="color:#4ade80" onclick="posEnviarWhatsapp()">
        <i class="fa-brands fa-whatsapp"></i> WhatsApp
      </button>
      <button type="button" class="pos-cmp-btn pos-cmp-btn-blue" onclick="posImprimirComprobante()">
        <i class="fa-solid fa-print"></i> Imprimir / Guardar PDF
      </button>
    </div>
  </div>

  <iframe id="posCmpFrame" class="pos-cmp-frame" src="about:blank" title="Comprobante de venta"></iframe>
</div>

<div id="posCmpToast" class="pos-cmp-toast">
  <i class="fa-regular fa-circle-check" style="color:#4ade80;font-size:15px"></i>
  <span id="posCmpToastTxt">Venta emitida</span>
</div>

@endpush

@endsection