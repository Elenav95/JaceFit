(function (C, A, L) {
  let p = function (a, ar) {
    a.q.push(ar);
  };
  let d = C.document;
  C.Cal =
    C.Cal ||
    function () {
      let cal = C.Cal;
      let ar = arguments;
      if (!cal.loaded) {
        cal.ns = {};
        cal.q = cal.q || [];
        d.head.appendChild(d.createElement('script')).src = A;
        cal.loaded = true;
      }
      if (ar[0] === L) {
        const api = function () {
          p(api, arguments);
        };
        const namespace = ar[1];
        api.q = api.q || [];
        if (typeof namespace === 'string') {
          cal.ns[namespace] = cal.ns[namespace] || api;
          p(cal.ns[namespace], ar);
          p(cal, ['initNamespace', namespace]);
        } else p(cal, ar);
        return;
      }
      p(cal, ar);
    };
})(window, 'https://app.cal.eu/embed/embed.js', 'init');

// Clase 1
Cal('init', 'high-performance-vip', { origin: 'https://app.cal.eu' });
Cal.ns['high-performance-vip']('ui', {
  cssVarsPerTheme: { light: { 'cal-brand': '#1d4780' } },
  hideEventTypeDetails: false,
  layout: 'month_view',
});

// Clase 2
Cal('init', 'ring-master-privado', { origin: 'https://app.cal.eu' });
Cal.ns['ring-master-privado']('ui', { layout: 'month_view' });

// Clase 3
Cal('init', 'zen-flow-individual', { origin: 'https://app.cal.eu' });
Cal.ns['zen-flow-individual']('ui', { layout: 'month_view' });

// Clase 4
Cal('init', 'recovery-core', { origin: 'https://app.cal.eu' });
Cal.ns['recovery-core']('ui', { layout: 'month_view' }); // ✅ corregido
