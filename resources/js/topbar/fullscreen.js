export function initFullscreen() {

    window.toggleFullScreen = async function () {

        try {

            if (!document.fullscreenElement) {

                sessionStorage.setItem(
                    'senvios_fullscreen',
                    '1'
                );

                await document.documentElement
                    .requestFullscreen();

            } else {

                sessionStorage.removeItem(
                    'senvios_fullscreen'
                );

                await document.exitFullscreen();

            }

        } catch (error) {

            console.error(
                'Fullscreen error',
                error
            );

        }

    };

    if (
        sessionStorage.getItem(
            'senvios_fullscreen'
        ) === '1'
        &&
        !document.fullscreenElement
    ) {

        document.documentElement
            .requestFullscreen()
            .catch(() => {});

    }

}
