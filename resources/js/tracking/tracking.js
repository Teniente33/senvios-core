window.trackingModule = {

    init() {

        console.log(
            'Tracking loaded'
        );

    }

};

document.addEventListener(
    'DOMContentLoaded',
    () => window.trackingModule.init()
);
