<?php
// views/warga/index.php
$title = 'Data Warga';
$pageTitle = 'Data Warga';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Data Warga RT 001</h5>
        <a href="/warga/create" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Warga
        </a>
    </div>
    <div class="card-body">
        <!-- Search Form -->
        <form action="/warga" method="GET" class="mb-4">
            <div class="input-group">
                <input type="text" class="form-control" name="search" placeholder="Cari berdasarkan nama, NIK, atau alamat..." value="<?= htmlspecialchars($keyword ?? '') ?>">
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-search"></i> Cari
                </button>
                <?php if (!empty($keyword)): ?>
                <a href="/warga" class="btn btn-outline-secondary">Reset</a>
                <?php endif; ?>
            </div>
        </form>
        
        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>JK</th>
                        <th>TTL</th>
                        <th>Alamat</th>
                        <th>No Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($warga)): ?>
                        <?php foreach ($warga as $i => $w): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($w['nik']) ?></td>
                            <td><?= htmlspecialchars($w['nama']) ?></td>
                            <td>
                                <span class="badge bg-<?= $w['jenis_kelamin'] === 'L' ? 'primary' : 'danger' ?>">
                                    <?= $w['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($w['tempat_lahir'] ?? '') ?>, <?= date('d/m/Y', strtotime($w['tanggal_lahir'])) ?></td>
                            <td><?= htmlspecialchars($w['alamat']) ?></td>
                            <td><?= htmlspecialchars($w['no_telepon']) ?></td>
                            <td>
                                <a href="/warga/edit/<?= $w['id'] ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <?php if (AuthHelper::hasRole(['admin'])): ?>
                                <form action="/warga/delete/<?= $w['id'] ?>" method="POST" class="d-inline">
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
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                                <p class="text-muted mt-3">Tidak ada data warga</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>