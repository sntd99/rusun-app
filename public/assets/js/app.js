// ======================================================
// APP JS - GLOBAL HELPERS (tanpa npm)
// ======================================================

document.addEventListener('DOMContentLoaded', () => {

  // ======================================================
  // SIDEBAR TOGGLE
  // ======================================================
  const btn = document.getElementById('btnSidebarToggle');
  const sidebar = document.getElementById('sidebar');

  if (btn && sidebar) {
    btn.addEventListener('click', () => {
      sidebar.classList.toggle('collapsed');
    });
  }

  // ======================================================
  // AUTO HIDE ALERT
  // ======================================================
  setTimeout(() => {
    document.querySelectorAll('.alert-auto-hide').forEach(el => {
      el.remove();
    });
  }, 2500);


  // ======================================================
  // GLOBAL SPINNER HELPER
  // ======================================================
  window.AppUI = window.AppUI || {};

  AppUI.showSpinner = function () {
    const el = document.getElementById('globalSpinner');
    if (!el) return;
    el.classList.add('show');
  };

  AppUI.hideSpinner = function () {
    const el = document.getElementById('globalSpinner');
    if (!el) return;
    el.classList.remove('show');
  };

  // Hide spinner saat halaman selesai load
  window.addEventListener('load', () => {
    AppUI.hideSpinner();
  });

  // Show spinner saat submit form
  document.addEventListener('submit', (e) => {
    if (e.target && e.target.tagName === 'FORM') {
      AppUI.showSpinner();
    }
  }, true);

});


// ======================================================
// SWEETALERT HELPERS
// ======================================================

window.toastSuccess = function (msg) {
  if (!window.Swal) return alert(msg);

  Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: msg,
    timer: 1800,
    showConfirmButton: false
  });
};


window.toastError = function (msg) {
  if (!window.Swal) return alert(msg);

  Swal.fire({
    icon: 'error',
    title: 'Gagal',
    text: msg
  });
};
