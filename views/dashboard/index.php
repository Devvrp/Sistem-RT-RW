<?php
// views/dashboard/index.php
$title = 'Dashboard';
$pageTitle = 'Dashboard';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="row">
    <!-- Statistics Cards (Admin & Sekretaris) -->
    <?php if (AuthHelper::hasRole(['admin', 'sekretaris'])): ?>
    <div class="col-md-3 mb-4">
        <div class="card stat-card" style="border-left-color: #2563eb;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Warga</h6>
                        <h2 class="mb-0"><?= $warga_stats['total'] ?? 0 ?></h2>
                    </div>
                    <div class="text-primary" style="font-size: 2.5rem;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <small class="text-muted">
                        <i class="bi bi-gender-male text-primary"></i> <?= $warga_stats['laki_laki'] ?? 0 ?> Laki-laki &nbsp;
                        <i class="bi bi-gender-female text-danger"></i> <?= $warga_stats['perempuan'] ?? 0 ?> Perempuan
                    </small>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card stat-card" style="border-left-color: #f59e0b;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Surat Pending</h6>
                        <h2 class="mb-0"><?= $surat_stats['pending'] ?? 0 ?></h2>
                    </div>
                    <div class="text-warning" style="font-size: 2.5rem;">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="/surat" class="text-decoration-none small">
                        Lihat Detail <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card stat-card" style="border-left-color: #10b981;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Surat Selesai</h6>
                        <h2 class="mb-0"><?= $surat_stats['selesai'] ?? 0 ?></h2>
                    </div>
                    <div class="text-success" style="font-size: 2.5rem;">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <small class="text-muted">
                        Proses: <?= $surat_stats['proses'] ?? 0 ?>
                    </small>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card stat-card" style="border-left-color: #ef4444;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Surat</h6>
                        <h2 class="mb-0"><?= $surat_stats['total'] ?? 0 ?></h2>
                    </div>
                    <div class="text-danger" style="font-size: 2.5rem;">
                        <i class="bi bi-envelope-fill"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <small class="text-muted">
                        Ditolak: <?= $surat_stats['ditolak'] ?? 0 ?>
                    </small>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Warga Statistics -->
    <?php if (AuthHelper::hasRole(['warga'])): ?>
    <div class="col-md-12 mb-4">
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-house-heart-fill text-primary" style="font-size: 4rem;"></i>
                <h3 class="mt-3">Selamat Datang, <?= AuthHelper::user()['nama'] ?>!</h3>
                <p class="text-muted">Di Sistem Layanan RT 001 RW 005</p>
                <div class="mt-4">
                    <a href="/surat/create" class="btn btn-primary btn-lg me-2">
                        <i class="bi bi-plus-circle"></i> Ajukan Surat
                    </a>
                    <a href="/surat" class="btn btn-outline-primary btn-lg">
                        <i class="bi bi-list-ul"></i> Riwayat Surat
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Pengumuman Section -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-megaphone-fill text-primary"></i> Pengumuman Terbaru
                </h5>
                <?php if (AuthHelper::hasRole(['admin', 'sekretaris'])): ?>
                <a href="/pengumuman" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-gear-fill"></i> Kelola
                </a>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <?php if (!empty($pengumuman)): ?>
                    <?php foreach ($pengumuman as $item): ?>
                    <div class="alert alert-info border-start border-4 border-info">
                        <div class="d-flex justify-content-between">
                            <h6 class="alert-heading mb-2">
                                <i class="bi bi-info-circle-fill"></i> <?= htmlspecialchars($item['judul']) ?>
                            </h6>
                            <span class="badge bg-info"><?= htmlspecialchars($item['kategori']) ?></span>
                        </div>
                        <p class="mb-2"><?= nl2br(htmlspecialchars($item['isi'])) ?></p>
                        <hr>
                        <small class="text-muted">
                            <i class="bi bi-calendar3"></i> <?= date('d/m/Y H:i', strtotime($item['created_at'])) ?>
                            <?php if (isset($item['created_by_name'])): ?>
                            | <i class="bi bi-person"></i> <?= htmlspecialchars($item['created_by_name']) ?>
                            <?php endif; ?>
                        </small>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                        <p class="mt-3">Belum ada pengumuman</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Recent Surat (Warga) -->
<?php if (AuthHelper::hasRole(['warga']) && !empty($my_surat)): ?>
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-clock-history text-primary"></i> Riwayat Permohonan Surat
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Jenis Surat</th>
                                <th>Keperluan</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($my_surat, 0, 5) as $i => $surat): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= htmlspecialchars($surat['jenis_surat']) ?></td>
                                <td><?= htmlspecialchars($surat['keperluan']) ?></td>
                                <td>
                                    <?php
                                    $statusBadge = [
                                        'pending' => 'warning',
                                        'proses' => 'info',
                                        'selesai' => 'success',
                                        'ditolak' => 'danger'
                                    ];
                                    $statusText = [
                                        'pending' => 'Menunggu',
                                        'proses' => 'Diproses',
                                        'selesai' => 'Selesai',
                                        'ditolak' => 'Ditolak'
                                    ];
                                    ?>
                                    <span class="badge bg-<?= $statusBadge[$surat['status']] ?>">
                                        <?= $statusText[$surat['status']] ?>
                                    </span>
                                </td>
                                <td><?= date('d/m/Y', strtotime($surat['created_at'])) ?></td>
                                <td>
                                    <a href="/surat/detail/<?= $surat['id'] ?>" class="btn btn-sm btn-outline-primary">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php if (count($my_surat) > 5): ?>
                <div class="text-center mt-3">
                    <a href="/surat" class="btn btn-outline-primary">
                        Lihat Semua <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>