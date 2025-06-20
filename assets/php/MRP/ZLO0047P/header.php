<style>
    body {
        overflow: hidden !important;
    }

    .mx-h {
        height: 100%;
        max-height: 75vh;
    }

    @media (min-width: 768px) {
        .mx-h {
            max-height: 79vh !important;
        }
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
</style>