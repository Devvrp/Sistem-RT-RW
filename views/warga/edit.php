<!-- views/warga/edit.php -->
<?php
$title = 'Edit Warga';
$pageTitle = 'Edit Data Warga';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Form Edit Warga</h5>
    </div>
    <div class="card-body">
        <form action="/warga/update/<?= $warga['id'] ?>" method="POST">
            <?= CSRFHelper::field() ?>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">NIK <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="nik" value="<?= htmlspecialchars($warga['nik']) ?>" maxlength="16" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="nama" value="<?= htmlspecialchars($warga['nama']) ?>" required>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                    <select class="form-control" name="jenis_kelamin" required>
                        <option value="L" <?= $warga['jenis_kelamin'] === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="P" <?= $warga['jenis_kelamin'] === 'P' ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status Perkawinan</label>
                    <select class="form-control" name="status_perkawinan">
                        <option value="">Pilih</option>
                        <option value="Belum Kawin" <?= ($warga['status_perkawinan'] ?? '') === 'Belum Kawin' ? 'selected' : '' ?>>Belum Kawin</option>
                        <option value="Kawin" <?= ($warga['status_perkawinan'] ?? '') === 'Kawin' ? 'selected' : '' ?>>Kawin</option>
                        <option value="Cerai Hidup" <?= ($warga['status_perkawinan'] ?? '') === 'Cerai Hidup' ? 'selected' : '' ?>>Cerai Hidup</option>
                        <option value="Cerai Mati" <?= ($warga['status_perkawinan'] ?? '') === 'Cerai Mati' ? 'selected' : '' ?>>Cerai Mati</option>
                    </select>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tempat Lahir</label>
                    <input type="text" class="form-control" name="tempat_lahir" value="<?= htmlspecialchars($warga['tempat_lahir'] ?? '') ?>">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" class="form-control" name="tanggal_lahir" value="<?= $warga['tanggal_lahir'] ?>">
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Alamat <span class="text-danger">*</span></label>
                <textarea class="form-control" name="alamat" rows="3" required><?= htmlspecialchars($warga['alamat']) ?></textarea>
            </div>
            
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">RT</label>
                    <input type="text" class="form-control" name="rt" value="<?= htmlspecialchars($warga['rt'] ?? '') ?>">
                </div>
                
                <div class="col-md-3 mb-3">
                    <label class="form-label">RW</label>
                    <input type="text" class="form-control" name="rw" value="<?= htmlspecialchars($warga['rw'] ?? '') ?>">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">No Telepon</label>
                    <input type="text" class="form-control" name="no_telepon" value="<?= htmlspecialchars($warga['no_telepon']) ?>">
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Pekerjaan</label>
                <input type="text" class="form-control" name="pekerjaan" value="<?= htmlspecialchars($warga['pekerjaan'] ?? '') ?>">
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update
                </button>
                <a href="/warga" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>