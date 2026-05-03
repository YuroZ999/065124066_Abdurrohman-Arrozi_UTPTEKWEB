</div><!-- /.main-content -->

<!-- ════ FOOTER ════════════════════════════════════════ -->
<footer>
  <strong>Maroon Audio Store</strong> &mdash; Toko Audio &amp; Earphone &copy; <?= date('Y') ?>
  &nbsp;|&nbsp; Dibuat untuk Maroon Company &nbsp;|&nbsp;
  <span style="color:var(--maroon)"><i class="bi bi-headphones"></i></span>
</footer>
<!-- ════ END FOOTER ════════════════════════════════════ -->

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Auto-dismiss alerts setelah 4 detik
document.querySelectorAll('.auto-dismiss').forEach(el => {
  setTimeout(() => {
    el.style.transition = 'opacity .5s';
    el.style.opacity = '0';
    setTimeout(() => el.remove(), 500);
  }, 4000);
});

// Konfirmasi delete
document.querySelectorAll('.btn-delete-confirm').forEach(btn => {
  btn.addEventListener('click', function(e) {
    if (!confirm('Yakin hapus produk "' + this.dataset.name + '"?\nTindakan ini tidak bisa dibatalkan.')) {
      e.preventDefault();
    }
  });
});

// Format angka jadi rupiah saat mengetik di field harga
const priceInput = document.getElementById('price');
if (priceInput) {
  priceInput.addEventListener('input', function() {
    let val = this.value.replace(/\D/g, '');
    this.value = val;
    const preview = document.getElementById('price-preview');
    if (preview && val) {
      preview.textContent = 'Rp ' + parseInt(val).toLocaleString('id-ID');
    } else if (preview) {
      preview.textContent = '';
    }
  });
}
</script>
</body>
</html>