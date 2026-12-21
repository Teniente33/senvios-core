<script>
(function () {
  var THEMES = {
    senvios:         { bg: 'linear-gradient(135deg,#2563eb 0%,#7c3aed 55%,#ec4899 100%)', fg: '#ffffff' },
    dhl:             { bg: 'linear-gradient(135deg,#ffe259 0%,#ffcc00 55%,#e0a800 100%)', fg: '#7a2e00' },
    fedex:           { bg: 'linear-gradient(135deg,#4d148c 0%,#7a2bb8 60%,#ff6600 100%)', fg: '#ffffff' },
    ups:             { bg: 'linear-gradient(135deg,#351c15 0%,#5a3a24 60%,#2e1a10 100%)', fg: '#ffd27a' },
    estafeta:        { bg: 'linear-gradient(135deg,#db0032 0%,#ff2a55 100%)', fg: '#ffffff' },
    paqueteexpress:  { bg: 'linear-gradient(135deg,#0057b8 0%,#003f87 100%)', fg: '#ffffff' },
    paquetexpress:   { bg: 'linear-gradient(135deg,#0057b8 0%,#003f87 100%)', fg: '#ffffff' },
    '99minutos':     { bg: 'linear-gradient(135deg,#ff7a00 0%,#e65100 100%)', fg: '#ffffff' },
    sandex:          { bg: 'linear-gradient(135deg,#e30613 0%,#8b0000 100%)', fg: '#ffffff' },
    puntopost:       { bg: 'linear-gradient(135deg,#00a651 0%,#007a3d 100%)', fg: '#ffffff' },
    tresguerras:     { bg: 'linear-gradient(135deg,#1e88e5 0%,#0d47a1 100%)', fg: '#ffffff' },
    lalamove:        { bg: 'linear-gradient(135deg,#f85f0f 0%,#ff9500 100%)', fg: '#ffffff' },
    pullman:         { bg: 'linear-gradient(135deg,#c8102e 0%,#7a0a1c 100%)', fg: '#ffffff' },
    afimex:          { bg: 'linear-gradient(135deg,#003b73 0%,#005fa3 100%)', fg: '#ffffff' },
    coordi:          { bg: 'linear-gradient(135deg,#00a3a1 0%,#007c7a 100%)', fg: '#ffffff' },
    estrellablanca:  { bg: 'linear-gradient(135deg,#0055a5 0%,#003087 100%)', fg: '#ffffff' },
    yaslan:          { bg: 'linear-gradient(135deg,#16a34a 0%,#0e7a35 100%)', fg: '#ffffff' },
    ampm:            { bg: 'linear-gradient(135deg,#ff5a00 0%,#d32f2f 100%)', fg: '#ffffff' },
    redpack:         { bg: 'linear-gradient(135deg,#e11d48 0%,#9f1239 100%)', fg: '#ffffff' }
  };

  var LOGO_MAP = {
    'logo-senvios': 'senvios', 'logo-dhl': 'dhl', 'logo-fedex': 'fedex', 'logo-ups': 'ups',
    'logo-estafeta': 'estafeta', 'logo-paq': 'paqueteexpress', 'logo-paquetexpress': 'paqueteexpress',
    'logo-99min': '99minutos', 'logo-sandex': 'sandex', 'logo-puntopost': 'puntopost',
    'logo-tresguerras': 'tresguerras', 'logo-lalamove': 'lalamove', 'logo-pullman': 'pullman',
    'logo-afimex': 'afimex', 'logo-coordi': 'coordi', 'logo-estrellablanca': 'estrellablanca',
    'logo-yaslan': 'yaslan', 'logo-ampm': 'ampm', 'logo-redpack': 'redpack'
  };

  window.senviosCarrierTheme = function (carrier, logoClass) {
    var key = String(carrier || '').toLowerCase()
      .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
      .replace(/[^a-z0-9]/g, '');
    if (THEMES[key]) return THEMES[key];
    if (key.indexOf('paquete') === 0) return THEMES.paqueteexpress;
    if (key.indexOf('estrella') === 0) return THEMES.estrellablanca;
    if (key.indexOf('99') === 0) return THEMES['99minutos'];
    var byLogo = LOGO_MAP[logoClass || ''];
    if (byLogo && THEMES[byLogo]) return THEMES[byLogo];
    return THEMES.senvios;
  };
})();
</script>
