// Efek transisi saat pindah halaman
document.addEventListener("DOMContentLoaded", () => {
  document.body.classList.add("page-enter");
});

window.addEventListener("beforeunload", () => {
  document.body.classList.remove("page-enter");
});

// Tambah animasi ke body via CSS
