<?php
// views/warga/recycle.php
$title = 'Recycle Bin - Data Warga';
$pageTitle = 'Recycle Bin - Data Warga Terhapus';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="bi bi-trash-fill"></i> Recycle Bin - Data Warga
        </h5>
        <a href="/warga" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <?php if (!empty($warga)): ?>
        <div class="alert alert-info">
            <i class="bi bi-info-circle-fill"></i> 
            Data yang dihapus akan disimpan di recycle bin dan dapat dipulihkan kembali.
        </div>
        
        <form action="/warga/bulkRestore" method="POST" id="bulkForm">
            <?= CSRFHelper::field() ?>
            
            <div class="mb-3">
                <button type="submit" class="btn btn-success" onclick="return confirm('Pulihkan data yang dipilih?')">
                    <i class="bi bi-arrow-counterclockwise"></i> Pulihkan Yang Dipilih
                </button>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th width="50">
                                <input type="checkbox" id="selectAll" class="form-check-input">
                            </th>
                            <th>No</th>
                            <th>NIK</th>
                            <th>Nama</th>
                            <th>JK</th>
                            <th>Alamat</th>
                            <th>Dihapus Pada</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($warga as $i => $w): ?>
                        <tr>
                            <td>
                                <input type="checkbox" name="ids[]" value="<?= $w['id'] ?>" class="form-check-input select-item">
                            </td>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($w['nik']) ?></td>
                            <td><?= htmlspecialchars($w['nama']) ?></td>
                            <td>
                                <span class="badge bg-<?= $w['jenis_kelamin'] === 'L' ? 'primary' : 'danger' ?>">
                                    <?= $w['jenis_kelamin'] === 'L' ? 'L' : 'P' ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($w['alamat']) ?></td>
                            <td>
                                <small class="text-muted">
                                    <?= date('d/m/Y H:i', strtotime($w['deleted_at'])) ?>
                                </small>
                            </td>
                            <td>
                                <form action="/warga/restore/<?= $w['id'] ?>" method="POST" class="d-inline">
                                    <?= CSRFHelper::field() ?>
                                    <button type="submit" class="btn btn-sm btn-success" title="Pulihkan">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                    </button>
                                </form>
                                <form action="/warga/forceDelete/<?= $w['id'] ?>" method="POST" class="d-inline">
                                    <?= CSRFHelper::field() ?>
                                    <button type="submit" class="btn btn-sm btn-danger btn-delete" title="Hapus Permanen">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </form>
        
        <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-trash" style="font-size: 4rem; color: #ccc;"></i>
            <h4 class="mt-3 text-muted">Recycle Bin Kosong</h4>
            <p class="text-muted">Tidak ada data yang dihapus</p>
            <a href="/warga" class="btn btn-primary mt-3">
                <i class="bi bi-arrow-left"></i> Kembali ke Data Warga
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Select All Checkbox
document.getElementById('selectAll')?.addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.select-item');
    checkboxes.forEach(cb => cb.checked = this.checked);
});

// Bulk Restore Form Validation
document.getElementById('bulkForm')?.addEventListener('submit', function(e) {
    const checked = document.querySelectorAll('.select-item:checked');
    if (checked.length === 0) {
        e.preventDefault();
        alert('Pilih minimal satu data untuk dipulihkan');
    }
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>