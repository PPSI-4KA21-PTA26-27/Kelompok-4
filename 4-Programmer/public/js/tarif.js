/* Cermin dari App\Services\HitungSewa (PHP). Ubah keduanya bersamaan. */
(function (w) {
  w.hitungSewa = function (t, h) {
    h = Math.max(1, Math.floor(h) || 1);
    if (h <= 2) return h * t.t12;
    if (h <= 6) return h * t.t3;
    if (h < 30) return h % 7 === 0 ? (h / 7) * t.mg : h * t.t7;
    return h % 30 === 0 ? (h / 30) * t.bl : h * t.t30;
  };
})(window);
