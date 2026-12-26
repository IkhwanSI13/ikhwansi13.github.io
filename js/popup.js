(function () {
  function open(id) {
    var d = document.getElementById(id);
    if (d && d.tagName === 'DIALOG' && !d.open) d.showModal();
  }

  document.querySelectorAll('[data-open]').forEach(function (b) {
    b.addEventListener('click', function () { open(b.dataset.open); });
  });

  // A click on the dark area around the pop-up closes it.
  document.querySelectorAll('dialog').forEach(function (d) {
    d.addEventListener('click', function (e) {
      if (e.target !== d) return;
      var r = d.getBoundingClientRect();
      if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) d.close();
    });
  });

  // index.html#jejak links straight to that app.
  open(location.hash.slice(1));
})();
