export function initFxBanxico() {

    const fxPill =
        document.getElementById(
            'fx-pill'
        );

    const fxValue =
        document.getElementById(
            'fx-value'
        );

    if (!fxPill || !fxValue) {
        return;
    }

    async function fetchFx() {

        try {

            const response =
                await fetch(
                    '/fx/usd-mxn?t=' +
                    Date.now()
                );

            const json =
                await response.json();

            if (
                json.success &&
                json.data
            ) {

                fxValue.textContent =
                    '$' +
                    Number(
                        json.data.value
                    ).toFixed(4);

            }

        } catch (error) {

            console.error(error);

        }

    }

    fetchFx();

    setInterval(
        fetchFx,
        300000
    );

}
