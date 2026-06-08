<style>
    .page-title{
        font-size:52px;
        font-weight:900;
        color:#081c3a;
    }

    .section-kicker{
        color:#ff6b00;
        font-size:12px;
        letter-spacing:4px;
        text-transform:uppercase;
        font-weight:800;
    }

    .quote-box{
        background:#fff;
        border-radius:24px;
        padding:32px;
        border:1px solid #e7edf5;
    }

    .shipment-tabs{
        display:flex;
        gap:12px;
        flex-wrap:wrap;
    }

    .tab-btn{
        border:none;
        background:#fff;
        border:1px solid #dbe5f0;
        border-radius:14px;
        padding:12px 18px;
        font-weight:600;
        color:#64748b;
        text-decoration:none;
        display:inline-flex;
        align-items:center;
        gap:8px;
    }

    .tab-btn.active{
        background:#081c3a;
        color:#fff;
    }

    .tab-btn:hover{
        color:#081c3a;
        background:#f8fafc;
    }

    .tab-btn.active:hover{
        color:#fff;
        background:#081c3a;
    }

    .shipment-grid{
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:24px;
    }

    .location-card{
        border:1px solid #edf2f7;
        border-radius:20px;
        padding:24px;
        background:#fff;
    }

    .card-header-custom{
        margin-bottom:24px;
    }

    .card-header-custom h4{
        font-weight:800;
        margin-bottom:4px;
        color:#081c3a;
    }

    .card-header-custom span{
        color:#64748b;
        font-size:14px;
    }

    .form-grid{
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:16px;
    }

    .address-grid{
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:16px;
        margin-top:20px;
    }

    .address-grid .full{
        grid-column:span 2;
    }

    .package-grid{
        display:grid;
        grid-template-columns:repeat(3,1fr);
        gap:16px;
    }

    input,
    textarea,
    select{
        width:100%;
        min-height:50px;
        border-radius:14px;
        border:1px solid #dbe5f0;
        padding:0 16px;
        outline:none;
        background:#fff;
    }

    textarea{
        padding:14px 16px;
        min-height:110px;
    }

    input:focus,
    textarea:focus,
    select:focus{
        border-color:#ff6b00;
        box-shadow:0 0 0 3px rgba(255,107,0,.12);
    }

    label{
        display:block;
        margin-bottom:8px;
        font-weight:600;
        font-size:13px;
        color:#64748b;
    }

    .delivery-section{
        margin-top:24px;
    }

    .delivery-toggle{
        display:flex;
        gap:10px;
        flex-wrap:wrap;
    }

    .toggle-btn{
        border:none;
        background:#f1f5f9;
        padding:10px 16px;
        border-radius:999px;
        font-weight:600;
    }

    .toggle-btn.active{
        background:#081c3a;
        color:#fff;
    }

    .package-box{
        border:1px solid #edf2f7;
        border-radius:20px;
        padding:24px;
        background:#fff;
    }

    .shipment-actions{
        display:flex;
        justify-content:space-between;
        margin-top:32px;
        gap:16px;
        flex-wrap:wrap;
    }

    .btn-back{
        background:#fff;
        border:1px solid #dbe5f0;
        border-radius:14px;
        padding:14px 24px;
        color:#081c3a;
        text-decoration:none;
        font-weight:700;
        display:inline-flex;
        align-items:center;
        justify-content:center;
    }

    .btn-next{
        background:#081c3a;
        color:#fff;
        border:none;
        border-radius:14px;
        padding:14px 24px;
        text-decoration:none;
        font-weight:800;
        display:inline-flex;
        align-items:center;
        justify-content:center;
    }

    .btn-next:hover{
        color:#fff;
        background:#0f2e5f;
    }

    .btn-danger-soft{
        background:#fff;
        color:#b91c1c;
        border:1px solid #fecaca;
        border-radius:14px;
        padding:14px 24px;
        font-weight:800;
    }

    .btn-success-soft{
        background:#16a34a;
        color:#fff;
        border:none;
        border-radius:14px;
        padding:14px 24px;
        font-weight:800;
    }

    .wallet-kpi-grid{
        display:grid;
        grid-template-columns:repeat(4,minmax(0,1fr));
        gap:16px;
        margin:24px 0;
    }

    .wallet-kpi-card{
        background:#fff;
        border:1px solid #e7edf5;
        border-radius:20px;
        padding:22px;
    }

    .wallet-kpi-card span{
        display:block;
        color:#64748b;
        font-size:12px;
        letter-spacing:2px;
        text-transform:uppercase;
        font-weight:800;
        margin-bottom:8px;
    }

    .wallet-kpi-card strong{
        display:block;
        font-size:28px;
        font-weight:900;
        color:#081c3a;
    }

    .wallet-table{
        width:100%;
        border-collapse:collapse;
    }

    .wallet-table th{
        background:#f8fafc;
        color:#64748b;
        font-size:12px;
        letter-spacing:1px;
        text-transform:uppercase;
        padding:16px;
        font-weight:800;
        border-bottom:1px solid #edf2f7;
    }

    .wallet-table td{
        padding:16px;
        border-bottom:1px solid #edf2f7;
        vertical-align:middle;
    }

    .folio{
        font-weight:900;
        color:#081c3a;
    }

    .money{
        font-weight:900;
        color:#081c3a;
    }

    .status-badge{
        border-radius:999px;
        padding:8px 13px;
        font-size:12px;
        font-weight:800;
        display:inline-block;
    }

    .status-pending{
        background:#fff7ed;
        color:#c2410c;
    }

    .status-approved{
        background:#ecfdf5;
        color:#047857;
    }

    .status-rejected{
        background:#fef2f2;
        color:#b91c1c;
    }

    .status-cancelled{
        background:#f1f5f9;
        color:#475569;
    }

    .info-note{
        background:#fff7ed;
        border:1px solid #fed7aa;
        color:#9a3412;
        border-radius:18px;
        padding:16px;
        line-height:1.5;
    }

    .empty-state{
        text-align:center;
        padding:42px;
        color:#64748b;
    }

    @media(max-width:991px){

        .shipment-grid{
            grid-template-columns:1fr;
        }

        .form-grid{
            grid-template-columns:1fr;
        }

        .address-grid{
            grid-template-columns:1fr;
        }

        .address-grid .full{
            grid-column:auto;
        }

        .package-grid{
            grid-template-columns:1fr;
        }

        .wallet-kpi-grid{
            grid-template-columns:1fr 1fr;
        }

    }

    @media(max-width:640px){

        .page-title{
            font-size:38px;
        }

        .wallet-kpi-grid{
            grid-template-columns:1fr;
        }

        .shipment-actions{
            flex-direction:column;
        }

        .btn-back,
        .btn-next,
        .btn-danger-soft,
        .btn-success-soft{
            width:100%;
        }
    }
</style>
