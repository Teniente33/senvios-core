export function initUserMenu() {

    window.toggleUserMenu = function () {

        document
            .getElementById('userMenu')
            ?.classList
            .toggle('show');

    };

    document.addEventListener(
        'click',
        function (e) {

            const dropdown =
                document.querySelector(
                    '.user-dropdown'
                );

            if (
                dropdown &&
                !dropdown.contains(e.target)
            ) {

                document
                    .getElementById('userMenu')
                    ?.classList
                    .remove('show');

            }

        }
    );

}
