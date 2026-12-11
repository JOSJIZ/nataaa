<?php
$errors = session()->getFlashdata('errors') ?? [];
$formAction = $isEdit
    ? site_url('products/' . $product['id'] . '/edit')
    : site_url('products');
$fieldValue = static fn (string $field, $default): string => esc(old($field, $default));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $isEdit ? 'Edit Produk' : 'Tambah Produk' ?> — SellerWMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root{--orange:#ee4d2d;--orange-light:#fff5f1;--bg:#f4f6f9}
        body{font-family:"Plus Jakarta Sans",sans-serif;background:var(--bg);color:#2d3748}
        .form-card{max-width:700px;margin:42px auto;background:#fff;border-radius:19px;box-shadow:0 6px 24px rgba(0,0,0,.05);padding:30px}
        .btn-orange{background:linear-gradient(135deg,#ee4d2d,#ff7337);color:#fff;border:0;border-radius:9px;padding:10px 20px;font-weight:650}
        .btn-orange:hover{background:#d73211;color:#fff}
        .form-control:focus{border-color:#ee8a76;box-shadow:0 0 0 .2rem rgba(238,77,45,.12)}
        @media(max-width:600px){.form-card{margin:12px auto;padding:21px;border-radius:14px}}
    </style>
</head>
<body>
<main class="form-card">
    <div class="d-flex justify-content-between align-items-center gap-3 mb-4">
        <div><h4 class="fw-bold mb-1"><?= $isEdit ? '✏️ Edit Produk Gudang' : '➕ Tambah Produk Baru' ?></h4><small class="text-muted">Kelola SKU dan batas minimum peringatan stok.</small></div>
        <a href="<?= site_url('/') ?>" class="btn btn-light border rounded-3 text-nowrap"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>
    <?php if ($errors !== []): ?><div class="alert alert-danger py-2 small"><?= esc(implode(' ', $errors)) ?></div><?php endif ?>
    <?php if ($error = session()->getFlashdata('error')): ?><div class="alert alert-danger py-2 small"><?= esc($error) ?></div><?php endif ?>
    <form action="<?= $formAction ?>" method="post">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-5"><label for="sku" class="form-label small fw-bold text-secondary">Kode SKU *</label><input id="sku" type="text" name="sku" maxlength="50" class="form-control bg-light" value="<?= $fieldValue('sku', $product['sku']) ?>" placeholder="Contoh: BRG-002" required></div>
            <div class="col-md-7"><label for="name" class="form-label small fw-bold text-secondary">Nama Produk *</label><input id="name" type="text" name="name" maxlength="150" class="form-control bg-light" value="<?= $fieldValue('name', $product['name']) ?>" placeholder="Nama barang" required></div>
            <div class="col-md-4"><label for="stock" class="form-label small fw-bold text-secondary">Jumlah Stok *</label><input id="stock" type="number" name="stock" min="0" step="1" class="form-control bg-light" value="<?= $fieldValue('stock', $product['stock']) ?>" required><?php if ($isEdit): ?><div class="form-text">Perubahan stok tercatat sebagai penyesuaian.</div><?php endif ?></div>
            <div class="col-md-4"><label for="unit" class="form-label small fw-bold text-secondary">Satuan *</label><input id="unit" type="text" name="unit" maxlength="30" class="form-control bg-light" value="<?= $fieldValue('unit', $product['unit']) ?>" placeholder="Pcs / Dus / Box" required></div>
            <div class="col-md-4"><label for="minimum_stock" class="form-label small fw-bold text-secondary">Batas Stok Minimum *</label><input id="minimum_stock" type="number" name="minimum_stock" min="0" step="1" class="form-control bg-light" value="<?= $fieldValue('minimum_stock', $product['minimum_stock']) ?>" required></div>
            <div class="col-md-6"><label for="category" class="form-label small fw-bold text-secondary">Kategori</label><input id="category" type="text" name="category" maxlength="100" class="form-control bg-light" value="<?= $fieldValue('category', $product['category']) ?>"></div>
            <div class="col-md-6"><label for="location" class="form-label small fw-bold text-secondary">Lokasi Rak</label><input id="location" type="text" name="location" maxlength="100" class="form-control bg-light" value="<?= $fieldValue('location', $product['location'] ?? '') ?>" placeholder="Contoh: Rak A-01"></div>
            <div class="col-12"><label for="purchase_price" class="form-label small fw-bold text-secondary">Harga Beli (Rp) *</label><input id="purchase_price" type="number" name="purchase_price" min="0" step="0.01" class="form-control bg-light" value="<?= $fieldValue('purchase_price', $product['purchase_price']) ?>" required></div>
        </div>
        <div class="mt-4 d-flex justify-content-end gap-2">
            <a href="<?= site_url('/') ?>" class="btn btn-outline-secondary rounded-3 px-4">Batal</a>
            <button type="submit" class="btn btn-orange"><i class="bi bi-check2-circle me-1"></i><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Barang' ?></button>
        </div>
    </form>
</main>
</body>
</html>
