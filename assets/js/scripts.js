// Script Frontend sederhana

// Contoh: alert jika tombol diklik
document.addEventListener("DOMContentLoaded", function () {
  const bookingButtons = document.querySelectorAll(".btn-book");
  bookingButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      alert("Silakan isi form pemesanan untuk melanjutkan!");
    });
  });
});

// Jika ingin menambah logika lain (contoh pilih kursi)
function pilihKursi(kursi) {
  alert(`Anda memilih kursi nomor ${kursi}`);
}
