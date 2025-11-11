<?php
// views/surat/index.php
$title = 'Layanan Surat';
$pageTitle = 'Layanan Pembuatan Surat';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="bi bi-envelope-fill"></i> Daftar Permohonan Surat
        </h5>
        <a href="/surat/create" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Ajukan Surat Baru
        </a>
    </div>
    <div class="card-body">
        <!-- Filter Status (Admin/Sekretaris) -->
        <?php if (AuthHelper::hasRole(['admin', 'sekretaris'])): ?>
        <div class="mb-3">
            <div class="btn-group" role="group">
                <a href="/surat" class="btn btn-outline-primary <?= !isset($_GET['status']) ? 'active' : '' ?>">
                    Semua
                </a>
                <a href="/surat?status=pending" class="btn btn-outline-warning <?= ($_GET['status'] ?? '') === 'pending' ? 'active' : '' ?>">
                    Pending
                </a>
                <a href="/surat?status=proses" class="btn btn-outline-info <?= ($_GET['status'] ?? '') === 'proses' ? 'active' : '' ?>">
                    Proses
                </a>
                <a href="/surat?status=selesai" class="btn btn-outline-success <?= ($_GET['status'] ?? '') === 'selesai' ? 'active' : '' ?>">
                    Selesai
                </a>
                <a href="/surat?status=ditolak" class="btn btn-outline-danger <?= ($_GET['status'] ?? '') === 'ditolak' ? 'active' : '' ?>">
                    Ditolak
                </a>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Jenis Surat</th>
                        <?php if (AuthHelper::hasRole(['admin', 'sekretaris'])): ?>
                        <th>Pemohon</th>
                        <th>NIK</th>
                        <?php endif; ?>
                        <th>Keperluan</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($surat)): ?>
                        <?php foreach ($surat as $i => $s): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><strong><?= htmlspecialchars($s['jenis_surat']) ?></strong></td>
                            <?php if (AuthHelper::hasRole(['admin', 'sekretaris'])): ?>
                            <td><?= htmlspecialchars($s['nama_pemohon'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($s['nik'] ?? 'N/A') ?></td>
                            <?php endif; ?>
                            <td>
                                <small><?= htmlspecialchars(substr($s['keperluan'], 0, 50)) ?>...</small>
                            </td>
                            <td>
                                <?php
                                $badges = [
                                    'pending' => 'warning',
                                    'proses' => 'info',
                                    'selesai' => 'success',
                                    'ditolak' => 'danger'
                                ];
                                $labels = [
                                    'pending' => 'Menunggu',
                                    'proses' => 'Diproses',
                                    'selesai' => 'Selesai',
                                    'ditolak' => 'Ditolak'
                                ];
                                ?>
                                <span class="badge bg-<?= $badges[$s['status']] ?>">
                                    <?= $labels[$s['status']] ?>
                                </span>
                            </td>
                            <td><?= date('d/m/Y H:i', strtotime($s['created_at'])) ?></td>
                            <td>
                                <a href="/surat/detail/<?= $s['id'] ?>" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                                
                                <?php if (AuthHelper::hasRole(['admin', 'sekretaris']) && $s['status'] === 'selesai'): ?>
                                <a href="/surat/print/<?= $s['id'] ?>" class="btn btn-sm btn-success" target="_blank">
                                    <i class="bi bi-printer"></i> Cetak
                                </a>
                                <?php endif; ?>
                                
                                <?php if (AuthHelper::hasRole(['admin']) && $s['status'] !== 'selesai'): ?>
                                <form action="/surat/delete/<?= $s['id'] ?>" method="POST" class="d-inline">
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
                            <td colspan="<?= AuthHelper::hasRole(['admin', 'sekretaris']) ? '8' : '6' ?>" class="text-center py-5">
                                <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                                <p class="text-muted mt-3">Belum ada permohonan surat</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>