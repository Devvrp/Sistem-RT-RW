<!-- views/pengumuman/create.php -->
<?php
$title = 'Buat Pengumuman';
$pageTitle = 'Buat Pengumuman Baru';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Form Pengumuman</h5>
    </div>
    <div class="card-body">
        <form action="/pengumuman/store" method="POST">
            <?= CSRFHelper::field() ?>
            
            <div class="mb-3">
                <label class="form-label">Judul Pengumuman <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="judul" required placeholder="Masukkan judul pengumuman">
            </div>
            
            <div class="mb-3">
                <label class="form-label">Kategori <span class="text-danger">*</span></label>
                <select class="form-control" name="kategori" required>
                    <option value="">Pilih Kategori</option>
                    <option value="Umum">Umum</option>
                    <option value="Keamanan">Keamanan</option>
                    <option value="Lingkungan">Lingkungan</option>
                    <option value="Keuangan">Keuangan</option>
                    <option value="Kegiatan">Kegiatan</option>
                    <option value="Penting">Penting</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Isi Pengumuman <span class="text-danger">*</span></label>
                <textarea class="form-control" name="isi" rows="6" required placeholder="Tulis isi pengumuman..."></textarea>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" class="form-control" name="tanggal_mulai">
                    <small class="text-muted">Kosongkan jika langsung aktif</small>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date" class="form-control" name="tanggal_selesai">
                    <small class="text-muted">Kosongkan jika tidak ada batas waktu</small>
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-send"></i> Publikasikan
                </button>
                <a href="/pengumuman" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>