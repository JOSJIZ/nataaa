<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SellerWMS — Manajemen Stok Gudang</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root{--orange:#ee4d2d;--orange-hover:#d73211;--orange-light:#fff5f1;--bg:#f4f6f9}
        body{font-family:"Plus Jakarta Sans",sans-serif;background:var(--bg);color:#2d3748;overflow-x:hidden}
        .sidebar{width:260px;min-height:100vh;background:#fff;border-right:1px solid #e2e8f0;position:fixed;inset:0 auto 0 0;z-index:10;display:flex;flex-direction:column}
        .brand-logo{background:linear-gradient(135deg,#ee4d2d,#ff7337);color:#fff;padding:19px 24px;font-weight:800;font-size:1.2rem;letter-spacing:-.4px}
        .nav-link-custom{display:flex;align-items:center;padding:12px 24px;color:#4a5568;text-decoration:none;font-weight:600;font-size:.92rem;border-left:4px solid transparent;transition:.18s}
        .nav-link-custom:hover,.nav-link-custom.active{background:var(--orange-light);color:var(--orange);border-left-color:var(--orange)}
        .nav-link-custom i{font-size:1.15rem;margin-right:12px}.logout-link{color:#dc2626}
        .main-content{margin-left:260px;padding:24px 32px 42px}
        .topbar{background:#fff;padding:14px 24px;border-radius:15px;box-shadow:0 2px 10px rgba(0,0,0,.03);margin-bottom:26px}
        .btn-orange{background:linear-gradient(135deg,#ee4d2d,#ff7337);color:#fff;border:0;border-radius:9px;padding:10px 18px;font-weight:650;box-shadow:0 4px 12px rgba(238,77,45,.2)}
        .btn-orange:hover{background:var(--orange-hover);color:#fff;transform:translateY(-1px)}
        .stat-card{background:#fff;border:0;border-radius:15px;padding:20px;box-shadow:0 4px 15px rgba(0,0,0,.03);height:100%;transition:.18s}
        .stat-card:hover{transform:translateY(-3px);box-shadow:0 8px 22px rgba(0,0,0,.07)}
        .stat-icon{width:48px;height:48px;border-radius:14px;display:grid;place-items:center;font-size:1.4rem}
        .table-card{background:#fff;border-radius:17px;box-shadow:0 4px 20px rgba(0,0,0,.04);overflow:hidden}
        .table thead th{background:#f8fafc;color:#64748b;font-size:.72rem;text-transform:uppercase;letter-spacing:.45px;padding:14px 15px;border-bottom:1px solid #e2e8f0;white-space:nowrap}
        .table tbody td{padding:13px 15px;vertical-align:middle;border-bottom:1px solid #f1f5f9}
        .product-avatar{width:40px;height:40px;border-radius:10px;background:var(--orange-light);color:var(--orange);display:grid;place-items:center;font-weight:800;font-size:1.05rem}
        .qty-btn{width:29px;height:29px;padding:0;display:inline-grid;place-items:center;border-radius:8px;font-weight:700}
        .bulk-input{width:62px;height:29px;font-size:.78rem;padding:3px 6px;border-radius:7px}
        .bulk-btn{height:29px;font-size:.72rem;padding:0 8px;border-radius:7px}
        .search-box{max-width:310px}
        .status-pill{display:inline-block;border-radius:30px;padding:6px 11px;font-size:.72rem;font-weight:700;white-space:nowrap}
        .side-toggle{display:none;border:0;background:transparent;font-size:1.4rem}
        @media(max-width:992px){.sidebar{display:none}.sidebar.show{display:flex;box-shadow:0 5px 25px #0002}.main-content{margin-left:0;padding:16px}.side-toggle{display:inline-block}.topbar{padding:13px 16px}.topbar-copy small{display:none}}
        @media(max-width:575px){.main-content{padding:12px}.stat-grid .col-6{width:50%}.stat-card{padding:15px}.stat-card h3{font-size:1.35rem}.table-heading{align-items:flex-start!important}.search-box{max-width:100%;width:100%}.topbar{gap:10px}.topbar .btn-orange{padding:9px 11px;font-size:.8rem}}
    </style>
</head>
<body>
<aside class="sidebar" id="sidebar">
    <div class="brand-logo d-flex align-items-center gap-2">
        <i class="bi bi-bag-check-fill fs-3"></i>
        <div>SellerWMS<div style="font-size:.68rem;font-weight:500;opacity:.9">Warehouse Management</div></div>
    </div>
    <nav class="mt-4 d-flex flex-column flex-grow-1 pb-4">
        <div class="px-4 mb-2 text-uppercase text-muted fw-bold" style="font-size:.7rem;letter-spacing:1px">Menu Utama</div>
        <a href="<?= site_url('/') ?>" class="nav-link-custom active"><i class="bi bi-grid-1x2-fill"></i>Dashboard Stok</a>
        <a href="<?= site_url('products/new') ?>" class="nav-link-custom"><i class="bi bi-plus-square-fill"></i>Tambah Produk</a>
        <a href="#tabel-produk" class="nav-link-custom"><i class="bi bi-exclamation-diamond-fill"></i>Peringatan Stok<?php if ($lowStockCount + (int) $stats['out_count'] > 0): ?><span class="badge bg-danger ms-auto rounded-pill"><?= $lowStockCount + (int) $stats['out_count'] ?></span><?php endif ?></a>
        <hr class="mx-4 my-3 text-muted opacity-25">
        <div class="px-4 mb-2 text-uppercase text-muted fw-bold" style="font-size:.7rem;letter-spacing:1px">Akun</div>
        <form method="post" action="<?= site_url('logout') ?>" class="m-0">
            <?= csrf_field() ?>
            <button type="submit" class="nav-link-custom logout-link border-0 bg-transparent w-100 text-start"><i class="bi bi-box-arrow-right"></i>Logout</button>
        </form>
    </nav>
</aside>

<main class="main-content">
    <header class="topbar d-flex justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-2 topbar-copy">
            <button class="side-toggle" id="sideToggle" aria-label="Buka menu"><i class="bi bi-list"></i></button>
            <div><h5 class="fw-bold mb-0">Halo, <?= esc($adminName) ?>! 👋</h5><small class="text-muted">Pantau pergerakan stok dan batas minimum otomatis.</small></div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill d-none d-md-inline-flex"><i class="bi bi-circle-fill text-success me-1" style="font-size:7px"></i>Sistem Online</span>
            <a href="<?= site_url('products/new') ?>" class="btn btn-orange"><i class="bi bi-plus-lg me-1"></i>Tambah Produk</a>
        </div>
    </header>

    <?php if ($success = session()->getFlashdata('success')): ?><div class="alert alert-success py-2"><?= esc($success) ?></div><?php endif ?>
    <?php if ($error = session()->getFlashdata('error')): ?><div class="alert alert-danger py-2"><?= esc($error) ?></div><?php endif ?>

    <section class="row g-3 stat-grid mb-4" aria-label="Statistik persediaan">
        <div class="col-6 col-md-3"><article class="stat-card d-flex align-items-center justify-content-between"><div><div class="text-muted small fw-semibold mb-1">Total Jenis SKU</div><h3 class="fw-bold mb-0"><?= number_format((int) $stats['product_count']) ?> <span class="fs-6 fw-normal text-muted">item</span></h3></div><div class="stat-icon" style="background:#eef2ff;color:#4f46e5"><i class="bi bi-box-seam"></i></div></article></div>
        <div class="col-6 col-md-3"><article class="stat-card d-flex align-items-center justify-content-between"><div><div class="text-muted small fw-semibold mb-1">Total Unit di Gudang</div><h3 class="fw-bold mb-0"><?= number_format((int) $stats['total_stock']) ?> <span class="fs-6 fw-normal text-muted">unit</span></h3></div><div class="stat-icon" style="background:#ecfdf5;color:#059669"><i class="bi bi-layers-fill"></i></div></article></div>
        <div class="col-6 col-md-3"><article class="stat-card d-flex align-items-center justify-content-between"><div><div class="text-muted small fw-semibold mb-1">Stok Menipis</div><h3 class="fw-bold mb-0 text-warning"><?= number_format($lowStockCount) ?> <span class="fs-6 fw-normal text-muted">item</span></h3></div><div class="stat-icon" style="background:#fffbeb;color:#d97706"><i class="bi bi-exclamation-triangle-fill"></i></div></article></div>
        <div class="col-6 col-md-3"><article class="stat-card d-flex align-items-center justify-content-between"><div><div class="text-muted small fw-semibold mb-1">Stok Habis (0)</div><h3 class="fw-bold mb-0 text-danger"><?= number_format((int) $stats['out_count']) ?> <span class="fs-6 fw-normal text-muted">item</span></h3></div><div class="stat-icon" style="background:#fef2f2;color:#dc2626"><i class="bi bi-x-octagon-fill"></i></div></article></div>
    </section>

    <section class="table-card" id="tabel-produk">
        <div class="p-3 p-md-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3 table-heading">
            <div><h5 class="fw-bold mb-1">📦 Daftar Inventaris &amp; Kontrol Stok</h5><small class="text-muted">Gunakan + / − untuk ubah satu unit atau masukkan jumlah restok.</small></div>
            <div class="input-group search-box"><span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span><input type="search" id="searchInput" class="form-control bg-light border-start-0" placeholder="Cari nama produk / SKU..." aria-label="Cari produk"></div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="tabelBarang">
                <thead><tr><th>Produk</th><th>Kode SKU</th><th>Stok Tersedia</th><th>Batas Min.</th><th>Status Peringatan</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                <?php if ($products === []): ?>
                    <tr><td colspan="6" class="text-center py-5 text-muted"><i class="bi bi-box2 fs-1 d-block mb-2"></i>Belum ada data produk di gudang. Klik <b>Tambah Produk</b> untuk memulai.</td></tr>
                <?php else: ?>
                    <?php foreach ($products as $product):
                        $stock = (int) $product['stock'];
                        $minimum = (int) $product['minimum_stock'];
                        $isEmpty = $stock === 0;
                        $isLow = $stock > 0 && $stock <= $minimum;
                        $searchText = strtolower($product['name'] . ' ' . $product['sku']);
                    ?>
                        <tr class="product-row" data-search="<?= esc($searchText, 'attr') ?>">
                            <td><div class="d-flex align-items-center gap-3"><div class="product-avatar"><?= esc(strtoupper(substr($product['name'], 0, 1))) ?></div><div><div class="fw-bold text-dark"><?= esc($product['name']) ?></div><small class="text-muted">Satuan: <?= esc($product['unit']) ?></small></div></div></td>
                            <td><span class="badge bg-light text-secondary border px-2 py-1"><?= esc($product['sku']) ?></span></td>
                            <td>
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <form method="post" action="<?= site_url('products/' . $product['id'] . '/stock') ?>" class="d-inline">
                                        <?= csrf_field() ?><input type="hidden" name="type" value="keluar"><input type="hidden" name="quantity" value="1">
                                        <button class="btn btn-outline-secondary qty-btn" type="submit" aria-label="Kurangi satu unit" <?= $isEmpty ? 'disabled' : '' ?>>−</button>
                                    </form>
                                    <span class="fw-bold px-1 <?= $isEmpty ? 'text-danger' : ($isLow ? 'text-warning' : 'text-dark') ?>"><?= number_format($stock) ?></span>
                                    <form method="post" action="<?= site_url('products/' . $product['id'] . '/stock') ?>" class="d-inline">
                                        <?= csrf_field() ?><input type="hidden" name="type" value="masuk"><input type="hidden" name="quantity" value="1">
                                        <button class="btn btn-outline-success qty-btn" type="submit" aria-label="Tambah satu unit">+</button>
                                    </form>
                                    <form method="post" action="<?= site_url('products/' . $product['id'] . '/stock') ?>" class="d-inline-flex align-items-center gap-1">
                                        <?= csrf_field() ?><input type="hidden" name="type" value="masuk">
                                        <input type="number" name="quantity" min="1" class="form-control bulk-input" placeholder="Jml" title="Jumlah restok" required>
                                        <button type="submit" class="btn btn-success bulk-btn">+ Masuk</button>
                                    </form>
                                </div>
                            </td>
                            <td class="text-muted fw-semibold"><?= number_format($minimum) ?> <?= esc($product['unit']) ?></td>
                            <td>
                                <?php if ($isEmpty): ?><span class="status-pill bg-danger-subtle text-danger border border-danger-subtle"><i class="bi bi-x-circle-fill me-1"></i>Stok Habis!</span>
                                <?php elseif ($isLow): ?><span class="status-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle"><i class="bi bi-exclamation-triangle-fill me-1"></i>Stok Menipis! Segera Restock</span>
                                <?php else: ?><span class="status-pill bg-success-subtle text-success border border-success-subtle"><i class="bi bi-check-circle-fill me-1"></i>Stok Aman</span><?php endif ?>
                            </td>
                            <td class="text-end">
                                <a href="<?= site_url('products/' . $product['id'] . '/edit') ?>" class="btn btn-sm btn-light text-primary border me-1" title="Edit produk"><i class="bi bi-pencil-square"></i></a>
                                <?php if ((int) $product['stock'] === 0): ?>
                                    <form method="post" action="<?= site_url('products/' . $product['id'] . '/delete') ?>" class="d-inline" onsubmit="return confirm('Hapus produk <?= esc($product['name'], 'js') ?>?')">
                                        <?= csrf_field() ?><button type="submit" class="btn btn-sm btn-light text-danger border" title="Hapus produk"><i class="bi bi-trash3"></i></button>
                                    </form>
                                <?php endif ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                    <tr id="emptySearch" class="d-none"><td colspan="6" class="text-center py-4 text-muted">Produk tidak ditemukan.</td></tr>
                <?php endif ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<script>
    document.getElementById('searchInput').addEventListener('input', function () {
        const query = this.value.toLowerCase().trim();
        let visible = 0;
        document.querySelectorAll('.product-row').forEach(row => {
            const matches = row.dataset.search.includes(query);
            row.classList.toggle('d-none', !matches);
            if (matches) visible++;
        });
        const emptySearch = document.getElementById('emptySearch');
        if (emptySearch) emptySearch.classList.toggle('d-none', visible !== 0);
    });
    document.getElementById('sideToggle').addEventListener('click', () => document.getElementById('sidebar').classList.toggle('show'));
</script>
</body>
</html>
