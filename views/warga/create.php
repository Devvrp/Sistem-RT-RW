<!-- views/warga/create.php -->
<?php
$title = 'Tambah Warga';
$pageTitle = 'Tambah Data Warga';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Form Tambah Warga</h5>
    </div>
    <div class="card-body">
        <form action="/warga/store" method="POST">
            <?= CSRFHelper::field() ?>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">NIK <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="nik" maxlength="16" required>
                    <small class="text-muted">16 digit</small>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="nama" required>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                    <select class="form-control" name="jenis_kelamin" required>
                        <option value="">Pilih</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status Perkawinan</label>
                    <select class="form-control" name="status_perkawinan">
                        <option value="">Pilih</option>
                        <option value="Belum Kawin">Belum Kawin</option>
                        <option value="Kawin">Kawin</option>
                        <option value="Cerai Hidup">Cerai Hidup</option>
                        <option value="Cerai Mati">Cerai Mati</option>
                    </select>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="tempat_lahir" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" name="tanggal_lahir" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Alamat <span class="text-danger">*</span></label>
                <textarea class="form-control" name="alamat" rows="3" required></textarea>
            </div>
            
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">RT</label>
                    <input type="text" class="form-control" name="rt" value="001">
                </div>
                
                <div class="col-md-3 mb-3">
                    <label class="form-label">RW</label>
                    <input type="text" class="form-control" name="rw" value="005">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">No Telepon <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="no_telepon" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Pekerjaan</label>
                <input type="text" class="form-control" name="pekerjaan">
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan
                </button>
                <a href="/warga" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>