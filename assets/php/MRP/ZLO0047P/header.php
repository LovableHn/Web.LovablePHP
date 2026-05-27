<style>
    body {
        overflow: hidden !important;
    }

    .mx-h {
        height: 100%;
        max-height: calc(100vh - 220px) !important;
    }

    .align-middle {
        align-items: center !important;
    }

    .fs-10 {
        font-size: 12px;
    }

    #body-div {
        position: relative;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    #loaderScreen {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1040;
        background-color: rgba(100, 100, 100, 0.9);
    }

    /* ===== Soporte de Modo Oscuro para ZLO0047P ===== */

    /* Fondos de Loader en Modo Oscuro */
    body.dark-mode #loaderScreen {
        background-color: rgba(15, 23, 42, 0.85) !important;
    }

    body.dark-mode #loaderExcel {
        background-color: rgba(15, 23, 42, 0.6) !important;
    }

    /* Cabecera de la Tabla en Modo Oscuro */
    body.dark-mode #table thead th,
    body.dark-mode #table .sticky-top,
    body.dark-mode #table .sticky-top th {
        background-color: #1e293b !important;
        color: #f8fafc !important;
        border-bottom: 1px solid #334155 !important;
    }

    /* Contraste Perfecto del Texto en Fila Hover (Modo Oscuro) */
    body.dark-mode #table tbody tr:hover td,
    body.dark-mode #table tbody tr:hover td * {
        color: #ffffff !important;
    }

    /* Indicador del Breadcrumb en Modo Oscuro */
    body.dark-mode .breadcrumb-item,
    body.dark-mode .breadcrumb-item span {
        color: #cbd5e1 !important;
    }

    body.dark-mode .breadcrumb-item.active,
    body.dark-mode .breadcrumb-item.active span {
        color: #f8fafc !important;
        font-weight: 600;
    }
</style>