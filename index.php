<?php
// ============================================
// index.php — Dashboard & Daftar Produk
// ============================================
require_once 'db.php';

// ── Ambil parameter filter ─────────────────
$search   = trim($_GET['search']   ?? '');
$category = trim($_GET['category'] ?? '');
$sort     = $_GET['sort'] ?? 'newest';

// ── Query produk ───────────────────────────
$sql    = "SELECT * FROM products WHERE 1=1";
$params = [];

if ($search !== '') {
    $sql     .= " AND (name LIKE ? OR brand LIKE ? OR description LIKE ?)";
    $like     = "%$search%";
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}
if ($category !== '') {
    $sql     .= " AND category = ?";
    $params[] = $category;
}

// Sorting
$sortOptions = [
    'newest'      => 'created_at DESC',
    'oldest'      => 'created_at ASC',
    'name_az'     => 'name ASC',
    'price_low'   => 'price ASC',
    'price_high'  => 'price DESC',
    'stock_low'   => 'stock ASC',
];
$orderBy  = $sortOptions[$sort] ?? 'created_at DESC';
$sql     .= " ORDER BY $orderBy";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// ── Statistik ──────────────────────────────
$stats = $pdo->query("
    SELECT
        COUNT(*)                        AS total_products,
        COALESCE(SUM(stock),0)          AS total_stock,
        COUNT(DISTINCT category)        AS total_categories,
        COALESCE(SUM(price * stock), 0) AS total_value
    FROM products
")->fetch();

// Hitung per kategori
$catCounts = [];
foreach ($pdo->query("SELECT category, COUNT(*) as cnt FROM products GROUP BY category") as $row) {
    $catCounts[$row['category']] = $row['cnt'];
}

// ── Pesan notifikasi ──────────────────────
$msg  = $_GET['msg']  ?? '';
$type = $_GET['type'] ?? '';

// ── Helper functions ──────────────────────
function formatRupiah(float $n): string {
    return 'Rp ' . number_format($n, 0, ',', '.');
}
function stockClass(int $s): string {
    if ($s === 0)  return 'stock-out';
    if ($s <= 5)   return 'stock-low';
    return 'stock-ok';
}
function stockLabel(int $s): string {
    if ($s === 0)  return 'Habis';
    if ($s <= 5)   return 'Menipis';
    return 'Tersedia';
}
function badgeCat(string $cat): string {
    $map = [
        'Earphone'   => 'badge-earphone',
        'Headphone'  => 'badge-headphone',
        'Speaker'    => 'badge-speaker',
        'Amplifier'  => 'badge-amplifier',
        'Aksesoris'  => 'badge-aksesoris',
    ];
    return $map[$cat] ?? 'bg-secondary text-white';
}

// ── Set layout vars ───────────────────────
$pageTitle  = 'Dashboard';
$activePage = 'home';
require_once 'header.php';
?>

<!-- ════ NOTIFIKASI ══════════════════════════════════════ -->
<?php if ($msg): ?>
<div class="alert-custom <?= $type === 'success' ? 'alert-success-custom' : 'alert-danger-custom' ?> mb-3 auto-dismiss">
  <i class="bi <?= $type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-circle-fill' ?>"></i>
  <?= htmlspecialchars($msg) ?>
</div>
<?php endif; ?>

<!-- ════ PAGE HEADER ════════════════════════════════════ -->
<div class="page-header d-flex align-items-start justify-content-between flex-wrap gap-2">
  <div>
    <div class="breadcrumb-custom"><i class="bi bi-house-fill"></i> Home</div>
    <h1><i class="bi bi-grid-1x2-fill me-2" style="color:var(--maroon)"></i>Dashboard Produk</h1>
    <p>Kelola semua produk Audio &amp; Earphone Maroon Company</p>
  </div>
  <a href="create.php" class="btn-maroon">
    <i class="bi bi-plus-lg"></i> Tambah Produk
  </a>
</div>

<!-- ════ STAT CARDS ═════════════════════════════════════ -->
<div class="row g-3 mb-4">
  <div class="col-6 col-md-3">
    <div class="stat-card c1">
      <div class="stat-icon bg-maroon"><i class="bi bi-box-seam-fill"></i></div>
      <div class="stat-info">
        <div class="label">Total Produk</div>
        <div class="value"><?= $stats['total_products'] ?></div>
        <div class="sub"><?= count($catCounts) ?> kategori</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card c2">
      <div class="stat-icon bg-blue"><i class="bi bi-stack"></i></div>
      <div class="stat-info">
        <div class="label">Total Stok</div>
        <div class="value"><?= number_format($stats['total_stock']) ?></div>
        <div class="sub">unit tersedia</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card c3">
      <div class="stat-icon bg-green"><i class="bi bi-tags-fill"></i></div>
      <div class="stat-info">
        <div class="label">Kategori</div>
        <div class="value"><?= $stats['total_categories'] ?></div>
        <div class="sub">jenis produk</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card c4">
      <div class="stat-icon bg-gold"><i class="bi bi-currency-dollar"></i></div>
      <div class="stat-info">
        <div class="label">Nilai Inventori</div>
        <div class="value" style="font-size:1.1rem"><?= formatRupiah($stats['total_value']) ?></div>
        <div class="sub">estimasi total</div>
      </div>
    </div>
  </div>
</div>

<!-- ════ FILTER KATEGORI ════════════════════════════════ -->
<div class="mb-3 d-flex gap-2 flex-wrap">
  <?php
  $allCats = ['', 'Earphone', 'Headphone', 'Speaker', 'Amplifier', 'Aksesoris'];
  $catLabels = ['' => 'Semua', 'Earphone' => '🎧 Earphone', 'Headphone' => '🎵 Headphone',
                'Speaker' => '🔊 Speaker', 'Amplifier' => '🔌 Amplifier', 'Aksesoris' => '🛍️ Aksesoris'];
  foreach ($allCats as $c):
    $active = ($category === $c) ? 'btn-maroon' : 'btn-outline-maroon';
    $count  = ($c === '') ? $stats['total_products'] : ($catCounts[$c] ?? 0);
    $href   = 'index.php' . ($c ? '?category=' . urlencode($c) : '');
  ?>
  <a href="<?= $href ?>" class="<?= $active ?>" style="font-size:.8rem;padding:.35rem .85rem">
    <?= $catLabels[$c] ?> <span style="opacity:.75">(<?= $count ?>)</span>
  </a>
  <?php endforeach; ?>
</div>

<!-- ════ TABEL PRODUK ═══════════════════════════════════ -->
<div class="card-custom">
  <!-- Card Header: Search + Sort -->
  <div class="card-header-custom">
    <div class="card-header-title">
      <i class="bi bi-table"></i>
      Daftar Produk
      <span style="font-size:.78rem;font-weight:500;color:var(--text-muted)">
        (<?= count($products) ?> item<?= $search || $category ? ' ditemukan' : '' ?>)
      </span>
    </div>

    <div class="d-flex gap-2 flex-wrap align-items-center">
      <!-- Search -->
      <form method="GET" class="d-flex gap-2" style="flex-wrap:nowrap">
        <?php if ($category): ?>
          <input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>">
        <?php endif; ?>
        <div class="search-wrap">
          <i class="bi bi-search"></i>
          <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
                 placeholder="Cari produk, brand…"
                 class="form-control-custom" style="width:200px;padding-left:2.3rem">
        </div>
        <!-- Sort -->
        <select name="sort" class="form-select-custom" style="width:150px" onchange="this.form.submit()">
          <option value="newest"     <?= $sort==='newest'    ?'selected':'' ?>>Terbaru</option>
          <option value="oldest"     <?= $sort==='oldest'    ?'selected':'' ?>>Terlama</option>
          <option value="name_az"    <?= $sort==='name_az'   ?'selected':'' ?>>Nama A-Z</option>
          <option value="price_low"  <?= $sort==='price_low' ?'selected':'' ?>>Harga ↑</option>
          <option value="price_high" <?= $sort==='price_high'?'selected':'' ?>>Harga ↓</option>
          <option value="stock_low"  <?= $sort==='stock_low' ?'selected':'' ?>>Stok ↑</option>
        </select>
        <button type="submit" class="btn-maroon">Cari</button>
        <?php if ($search || $category || $sort !== 'newest'): ?>
          <a href="index.php" class="btn-outline-maroon">Reset</a>
        <?php endif; ?>
      </form>
    </div>
  </div>

  <!-- Table -->
  <div class="table-responsive">
    <?php if (empty($products)): ?>
      <div class="empty-state">
        <i class="bi bi-search"></i>
        <h5>Produk Tidak Ditemukan</h5>
        <p>Coba kata kunci lain atau reset filter.</p>
        <a href="index.php" class="btn-outline-maroon mt-2">Reset Filter</a>
      </div>
    <?php else: ?>
    <table class="table table-custom mb-0">
      <thead>
        <tr>
          <th style="width:52px">#</th>
          <th>Produk</th>
          <th class="hide-xs">Kategori</th>
          <th>Harga</th>
          <th class="hide-xs">Stok</th>
          <th style="width:90px; text-align:center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($products as $i => $p): ?>
        <tr>
          <td style="color:var(--text-muted);font-size:.8rem"><?= $i + 1 ?></td>
          <td>
            <div class="d-flex align-items-center gap-2">
              <?php if (!empty($p['image_url'])): ?>
                <img src="<?= htmlspecialchars($p['image_url']) ?>" class="product-img" alt="<?= htmlspecialchars($p['name']) ?>" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                <div class="product-img-placeholder" style="display:none"><i class="bi bi-headphones"></i></div>
              <?php else: ?>
                <div class="product-img-placeholder"><i class="bi bi-headphones"></i></div>
              <?php endif; ?>
              <div>
                <div class="product-name"><?= htmlspecialchars($p['name']) ?></div>
                <div class="product-brand"><i class="bi bi-building"></i> <?= htmlspecialchars($p['brand']) ?></div>
              </div>
            </div>
          </td>
          <td class="hide-xs">
            <span class="badge-cat <?= badgeCat($p['category']) ?>">
              <?= htmlspecialchars($p['category']) ?>
            </span>
          </td>
          <td class="price-text"><?= formatRupiah($p['price']) ?></td>
          <td class="hide-xs">
            <span class="stock-badge <?= stockClass($p['stock']) ?>">
              <i class="bi bi-<?= $p['stock'] === 0 ? 'x' : ($p['stock'] <= 5 ? 'exclamation' : 'check') ?>-circle-fill"></i>
              <?= $p['stock'] ?> &nbsp;<?= stockLabel($p['stock']) ?>
            </span>
          </td>
          <td style="text-align:center">
            <div class="d-flex gap-1 justify-content-center">
              <a href="edit.php?id=<?= $p['id'] ?>" class="btn-act btn-edit" title="Edit Produk">
                <i class="bi bi-pencil-fill"></i>
              </a>
              <a href="delete.php?id=<?= $p['id'] ?>"
                 class="btn-act btn-del btn-delete-confirm"
                 data-name="<?= htmlspecialchars($p['name']) ?>"
                 title="Hapus Produk">
                <i class="bi bi-trash-fill"></i>
              </a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</div>

<?php require_once 'footer.php'; ?>