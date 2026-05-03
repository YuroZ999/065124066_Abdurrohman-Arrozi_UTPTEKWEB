<?php

require_once 'db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php?msg=ID+produk+tidak+valid.&type=error');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: index.php?msg=' . urlencode('Produk tidak ditemukan.') . '&type=error');
    exit;
}

$errors = [];
$data   = $product;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data['name']        = trim($_POST['name']        ?? '');
    $data['brand']       = trim($_POST['brand']       ?? '');
    $data['category']    = trim($_POST['category']    ?? '');
    $data['price']       = trim($_POST['price']       ?? '');
    $data['stock']       = trim($_POST['stock']       ?? '');
    $data['description'] = trim($_POST['description'] ?? '');
    $data['image_url']   = trim($_POST['image_url']   ?? '');

    if ($data['name'] === '')     $errors['name']     = 'Nama produk wajib diisi.';
    elseif (strlen($data['name']) > 150) $errors['name'] = 'Nama maksimal 150 karakter.';

    if ($data['brand'] === '')    $errors['brand']    = 'Brand wajib diisi.';

    $validCats = ['Earphone','Headphone','Speaker','Amplifier','Aksesoris'];
    if (!in_array($data['category'], $validCats)) $errors['category'] = 'Pilih kategori yang valid.';

    if ($data['price'] === '' || !is_numeric($data['price']) || (int)$data['price'] < 0)
        $errors['price'] = 'Harga harus berupa angka positif.';

    if ($data['stock'] === '' || !ctype_digit((string)$data['stock']))
        $errors['stock'] = 'Stok harus berupa angka (0 atau lebih).';

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            UPDATE products
            SET name=?, brand=?, category=?, price=?, stock=?, description=?, image_url=?
            WHERE id=?
        ");
        $stmt->execute([
            $data['name'],
            $data['brand'],
            $data['category'],
            (int)$data['price'],
            (int)$data['stock'],
            $data['description'],
            $data['image_url'] ?: null,
            $id,
        ]);
        header('Location: index.php?msg=' . urlencode('Produk "' . $data['name'] . '" berhasil diperbarui!') . '&type=success');
        exit;
    }
}

$pageTitle  = 'Edit Produk';
$activePage = 'home';
require_once 'header.php';
?>

<!-- PAGE HEADER -->
<div class="page-header">
  <div class="breadcrumb-custom">
    <a href="index.php"><i class="bi bi-house-fill"></i> Home</a>
    <i class="bi bi-chevron-right" style="font-size:.65rem"></i>
    Edit Produk
  </div>
  <h1><i class="bi bi-pencil-fill me-2" style="color:var(--maroon)"></i>Edit Produk</h1>
  <p>Perbarui informasi produk <strong>"<?= htmlspecialchars($product['name']) ?>"</strong>.</p>
</div>

<!-- FORM CARD -->
<div class="row justify-content-center">
  <div class="col-12 col-lg-9 col-xl-8">

    <!-- Info produk mini -->
    <div class="card-custom mb-3 p-3 d-flex align-items-center gap-3" style="flex-wrap:wrap">
      <?php if (!empty($product['image_url'])): ?>
        <img src="<?= htmlspecialchars($product['image_url']) ?>"
             style="width:60px;height:60px;object-fit:cover;border-radius:10px;border:2px solid #eee"
             alt="" onerror="this.style.display='none'">
      <?php else: ?>
        <div style="width:60px;height:60px;background:var(--maroon-pale);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;color:var(--maroon)">
          <i class="bi bi-headphones"></i>
        </div>
      <?php endif; ?>
      <div>
        <div style="font-weight:700;color:var(--maroon-dark)"><?= htmlspecialchars($product['name']) ?></div>
        <div style="font-size:.8rem;color:var(--text-muted)">
          ID #<?= $product['id'] ?> &nbsp;·&nbsp; <?= htmlspecialchars($product['brand']) ?> &nbsp;·&nbsp;
          Dibuat: <?= date('d M Y', strtotime($product['created_at'])) ?>
        </div>
      </div>
    </div>

    <div class="card-custom">
      <div class="card-header-custom">
        <div class="card-header-title">
          <i class="bi bi-pencil-square"></i> Formulir Edit
        </div>
        <a href="index.php" class="btn-outline-maroon" style="font-size:.8rem">
          <i class="bi bi-arrow-left"></i> Kembali
        </a>
      </div>

      <div class="p-4">
        <?php if (!empty($errors)): ?>
        <div class="alert-custom alert-danger-custom mb-4">
          <i class="bi bi-exclamation-triangle-fill"></i>
          <div>
            <strong>Mohon perbaiki kesalahan berikut:</strong>
            <ul class="mb-0 mt-1 ps-3" style="font-size:.85rem">
              <?php foreach ($errors as $e): ?>
              <li><?= htmlspecialchars($e) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
        <?php endif; ?>

        <form method="POST" novalidate>
          <div class="row g-3">

            <div class="col-12">
              <label class="form-label-custom">Nama Produk <span style="color:var(--maroon)">*</span></label>
              <input type="text" name="name"
                     value="<?= htmlspecialchars($data['name']) ?>"
                     placeholder="Contoh: Sony WH-1000XM5"
                     maxlength="150"
                     class="form-control-custom w-100 <?= isset($errors['name']) ? 'is-invalid' : '' ?>">
              <?php if (isset($errors['name'])): ?>
              <div class="invalid-msg"><i class="bi bi-exclamation-circle"></i> <?= $errors['name'] ?></div>
              <?php endif; ?>
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label-custom">Brand / Merek <span style="color:var(--maroon)">*</span></label>
              <input type="text" name="brand"
                     value="<?= htmlspecialchars($data['brand']) ?>"
                     placeholder="Sony, JBL, Shure…"
                     class="form-control-custom w-100 <?= isset($errors['brand']) ? 'is-invalid' : '' ?>">
              <?php if (isset($errors['brand'])): ?>
              <div class="invalid-msg"><i class="bi bi-exclamation-circle"></i> <?= $errors['brand'] ?></div>
              <?php endif; ?>
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label-custom">Kategori <span style="color:var(--maroon)">*</span></label>
              <select name="category" class="form-select-custom w-100 <?= isset($errors['category']) ? 'is-invalid' : '' ?>">
                <option value="">— Pilih Kategori —</option>
                <?php foreach (['Earphone','Headphone','Speaker','Amplifier','Aksesoris'] as $c): ?>
                <option value="<?= $c ?>" <?= $data['category']===$c?'selected':'' ?>><?= $c ?></option>
                <?php endforeach; ?>
              </select>
              <?php if (isset($errors['category'])): ?>
              <div class="invalid-msg"><i class="bi bi-exclamation-circle"></i> <?= $errors['category'] ?></div>
              <?php endif; ?>
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label-custom">Harga (Rp) <span style="color:var(--maroon)">*</span></label>
              <div style="position:relative">
                <span style="position:absolute;left:.85rem;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:.85rem;font-weight:600">Rp</span>
                <input type="number" name="price" id="price"
                       value="<?= htmlspecialchars($data['price']) ?>"
                       min="0"
                       class="form-control-custom w-100 <?= isset($errors['price']) ? 'is-invalid' : '' ?>"
                       style="padding-left:2.5rem">
              </div>
              <div id="price-preview" style="font-size:.78rem;color:var(--maroon);margin-top:.3rem;font-weight:600">
                <?= $data['price'] ? 'Rp ' . number_format((float)$data['price'], 0, ',', '.') : '' ?>
              </div>
              <?php if (isset($errors['price'])): ?>
              <div class="invalid-msg"><i class="bi bi-exclamation-circle"></i> <?= $errors['price'] ?></div>
              <?php endif; ?>
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label-custom">Stok <span style="color:var(--maroon)">*</span></label>
              <input type="number" name="stock"
                     value="<?= htmlspecialchars($data['stock']) ?>"
                     min="0"
                     class="form-control-custom w-100 <?= isset($errors['stock']) ? 'is-invalid' : '' ?>">
              <?php if (isset($errors['stock'])): ?>
              <div class="invalid-msg"><i class="bi bi-exclamation-circle"></i> <?= $errors['stock'] ?></div>
              <?php endif; ?>
            </div>

            <div class="col-12">
              <label class="form-label-custom">URL Gambar <span style="color:var(--text-muted);font-weight:400">(opsional)</span></label>
              <input type="url" name="image_url" id="image_url"
                     value="<?= htmlspecialchars($data['image_url'] ?? '') ?>"
                     placeholder="https://contoh.com/gambar.jpg"
                     class="form-control-custom w-100"
                     oninput="previewImage(this.value)">
              <div id="img-preview-wrap" style="margin-top:.6rem;display:<?= !empty($data['image_url']) ? 'block' : 'none' ?>">
                <img id="img-preview"
                     src="<?= htmlspecialchars($data['image_url'] ?? '') ?>"
                     style="height:90px;width:90px;object-fit:cover;border-radius:10px;border:2px solid #eee"
                     alt="Preview" onerror="this.parentElement.style.display='none'">
              </div>
            </div>

            <div class="col-12">
              <label class="form-label-custom">Deskripsi <span style="color:var(--text-muted);font-weight:400">(opsional)</span></label>
              <textarea name="description" rows="3"
                        placeholder="Jelaskan fitur unggulan, spesifikasi, atau kelebihan produk…"
                        class="form-control-custom w-100"
                        style="resize:vertical"><?= htmlspecialchars($data['description'] ?? '') ?></textarea>
            </div>

            <div class="col-12 d-flex gap-2 pt-2 flex-wrap">
              <button type="submit" class="btn-maroon" style="padding:.6rem 1.6rem">
                <i class="bi bi-save-fill"></i> Simpan Perubahan
              </button>
              <a href="index.php" class="btn-outline-maroon" style="padding:.58rem 1.4rem">
                <i class="bi bi-x-lg"></i> Batal
              </a>
              <a href="delete.php?id=<?= $id ?>"
                 class="btn-act btn-del btn-delete-confirm ms-auto"
                 data-name="<?= htmlspecialchars($product['name']) ?>"
                 style="width:auto;padding:.45rem 1rem;font-size:.85rem;border-radius:9px;display:inline-flex;align-items:center;gap:.35rem">
                <i class="bi bi-trash-fill"></i> Hapus Produk
              </a>
            </div>

          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
function previewImage(url) {
  const wrap = document.getElementById('img-preview-wrap');
  const img  = document.getElementById('img-preview');
  if (url) {
    wrap.style.display = 'block';
    img.src = url;
    img.onerror = () => wrap.style.display = 'none';
  } else {
    wrap.style.display = 'none';
  }
}
</script>

<?php require_once 'footer.php'; ?>