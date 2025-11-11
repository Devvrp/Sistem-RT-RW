<!-- views/pengumuman/edit.php -->
<?php
$title = 'Edit Pengumuman';
$pageTitle = 'Edit Pengumuman';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Form Edit Pengumuman</h5>
    </div>
    <div class="card-body">
        <form action="/pengumuman/update/<?= $pengumuman['id'] ?>" method="POST">
            <?= CSRFHelper::field() ?>
            
            <div class="mb-3">
                <label class="form-label">Judul Pengumuman <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="judul" value="<?= htmlspecialchars($pengumuman['judul']) ?>" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Kategori <span class="text-danger">*</span></label>
                <select class="form-control" name="kategori" required>
                    <option value="">Pilih Kategori</option>
                    <option value="Umum" <?= $pengumuman['kategori'] === 'Umum' ? 'selected' : '' ?>>Umum</option>
                    <option value="Keamanan" <?= $pengumuman['kategori'] === 'Keamanan' ? 'selected' : '' ?>>Keamanan</option>
                    <option value="Lingkungan" <?= $pengumuman['kategori'] === 'Lingkungan' ? 'selected' : '' ?>>Lingkungan</option>
                    <option value="Keuangan" <?= $pengumuman['kategori'] === 'Keuangan' ? 'selected' : '' ?>>Keuangan</option>
                    <option value="Kegiatan" <?= $pengumuman['kategori'] === 'Kegiatan' ? 'selected' : '' ?>>Kegiatan</option>
                    <option value="Penting" <?= $pengumuman['kategori'] === 'Penting' ? 'selected' : '' ?>>Penting</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Isi Pengumuman <span class="text-danger">*</span></label>
                <textarea class="form-control" name="isi" rows="6" required><?= htmlspecialchars($pengumuman['isi']) ?></textarea>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" class="form-control" name="tanggal_mulai" value="<?= $pengumuman['tanggal_mulai'] ?>">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date" class="form-control" name="tanggal_selesai" value="<?= $pengumuman['tanggal_selesai'] ?>">
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update
                </button>
                <a href="/pengumuman" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>