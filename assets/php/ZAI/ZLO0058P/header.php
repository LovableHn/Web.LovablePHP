<style>
    body {
        overflow: hidden;
    }

    .bg-red {
        background-color: rgba(255, 0, 0, 0.2) !important;
    }

    .bg-green {
        background-color: rgba(0, 255, 4, 0.2) !important;
    }

    .mxheight {
        max-height: 400px !important;
    }

    @media (min-width: 1024px) and (max-width: 1600px) {
        .mxheight {
            max-height: 470px !important;
        }
    }

    @media (min-width: 1600px) {
        .mxheight {
            max-height: 680px !important;
        }
    }

    #photosModal .modal-dialog {
        max-width: 85vh;
        max-height: 80vh;
    }

    #photosModal .carousel-inner {
        max-width: 85vh;
        max-height: 80vh;
        position: relative;
    }

    #photosModal .carousel-inner img {
        width: auto;
        height: auto;
        max-width: 85vh;
        max-height: 80vh;
        object-fit: cover;
    }

    #photosModal .carousel-images {
        position: absolute;
        bottom: 5px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10;
        display: flex;
        gap: 10px;
    }

    #photosModal .carousel-images button {
        width: 100% !important;
        height: 100% !important;
        max-width: 110px !important;
        max-height: 110px !important;
        background-color: transparent;
        border: none;
    }

    #photosModal .carousel-images button img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 10px;
        opacity: 0.5;
        transition: transform 0.3s ease, opacity 0.3s ease;
    }

    #photosModal .carousel-images button img.active {
        transform: scale(1.2);
        opacity: 1;
    }

    #photosModal .carousel-images button:hover img {
        transform: scale(1.2);
        opacity: 1;
    }

    .dark-mode table.dataTable thead tr>.dtfc-fixed-left,
    .dark-mode table.dataTable tbody tr>.dtfc-fixed-left {
        background-color: #1e293b !important;
    }

    .dark-mode table.dataTable tbody td.dark-text-info,
    .dark-mode table.dataTable tbody td.dark-text-info div,
    .dark-mode table.dataTable tbody td.dark-text-info .text-primary {
        color: #38bdf8 !important;
    }
</style>