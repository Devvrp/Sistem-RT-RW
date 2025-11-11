<?php
// views/pengumuman/index.php
$title = 'Pengumuman';
$pageTitle = 'Manajemen Pengumuman';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Pengumuman</h5>
        <a href="/pengumuman/create" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Buat Pengumuman
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Periode</th>
                        <th>Dibuat Oleh</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($pengumuman)): ?>
                        <?php foreach ($pengumuman as $i => $p): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td>
                                <strong><?= htmlspecialchars($p['judul']) ?></strong>
                                <br>
                                <small class="text-muted"><?= substr(htmlspecialchars($p['isi']), 0, 100) ?>...</small>
                            </td>
                            <td><span class="badge bg-info"><?= htmlspecialchars($p['kategori']) ?></span></td>
                            <td>
                                <small>
                                    <?php if ($p['tanggal_mulai'] && $p['tanggal_selesai']): ?>
                                        <?= date('d/m/Y', strtotime($p['tanggal_mulai'])) ?> - 
                                        <?= date('d/m/Y', strtotime($p['tanggal_selesai'])) ?>
                                    <?php else: ?>
                                        <span class="text-muted">Tidak terbatas</span>
                                    <?php endif; ?>
                                </small>
                            </td>
                            <td><?= htmlspecialchars($p['created_by_name'] ?? 'N/A') ?></td>
                            <td><?= date('d/m/Y', strtotime($p['created_at'])) ?></td>
                            <td>
                                <a href="/pengumuman/edit/<?= $p['id'] ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <?php if (AuthHelper::hasRole(['admin'])): ?>
                                <form action="/pengumuman/delete/<?= $p['id'] ?>" method="POST" class="d-inline">
                                    <?= CSRFHelper::field() ?>
                                    <button type="submit" class="btn btn-sm btn-danger btn-delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                                <p class="text-muted mt-3">Belum ada pengumuman</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>