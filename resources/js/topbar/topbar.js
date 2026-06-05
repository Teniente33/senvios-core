import { initFullscreen }
    from './fullscreen';

import { initUserMenu }
    from './user-menu';

import { initFxBanxico }
    from './fx-banxico';

function initTopbar() {

    initFullscreen();
    initUserMenu();
    initFxBanxico();

}

document.addEventListener(
    'DOMContentLoaded',
    initTopbar
);
