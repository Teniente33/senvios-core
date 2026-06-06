window.dashboard = {

    shipmentsCtx: {},

    init() {

        const el =
            document.getElementById(
                'dashboard-data'
            );

        if (!el) {
            return;
        }

        this.shipmentsCtx =
            JSON.parse(
                el.dataset.context
            );

        console.log(
            this.shipmentsCtx
        );
    }

};

document.addEventListener(
    'DOMContentLoaded',
    () => window.dashboard.init()
);
