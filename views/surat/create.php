<!-- views/surat/create.php -->
<?php
$title = 'Ajukan Surat';
$pageTitle = 'Form Permohonan Surat';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Form Permohonan Surat</h5>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            <i class="bi bi-info-circle-fill"></i> 
            Isi form di bawah ini untuk mengajukan permohonan pembuatan surat. 
            Status permohonan dapat Anda pantau pada halaman daftar surat.
        </div>
        
        <form action="/surat/store" method="POST">
            <?= CSRFHelper::field() ?>
            
            <?php if (AuthHelper::hasRole(['admin', 'sekretaris']) && !empty($warga)): ?>
            <div class="mb-3">
                <label class="form-label">Pilih Warga <span class="text-danger">*</span></label>
                <select class="form-control" name="warga_id" required>
                    <option value="">-- Pilih Warga --</option>
                    <?php foreach ($warga as $w): ?>
                    <option value="<?= $w['id'] ?>">
                        <?= htmlspecialchars($w['nama']) ?> - <?= htmlspecialchars($w['nik']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>
            
            <div class="mb-3">
                <label class="form-label">Jenis Surat <span class="text-danger">*</span></label>
                <select class="form-control" name="jenis_surat" required>
                    <option value="">-- Pilih Jenis Surat --</option>
                    <option value="Surat Keterangan Domisili">Surat Keterangan Domisili</option>
                    <option value="Surat Pengantar Nikah">Surat Pengantar Nikah</option>
                    <option value="Surat Keterangan Usaha">Surat Keterangan Usaha</option>
                    <option value="Surat Keterangan Tidak Mampu">Surat Keterangan Tidak Mampu</option>
                    <option value="Surat Keterangan Lahir">Surat Keterangan Lahir</option>
                    <option value="Surat Keterangan Kematian">Surat Keterangan Kematian</option>
                    <option value="Surat Keterangan Pindah">Surat Keterangan Pindah</option>
                    <option value="Surat Pengantar SKCK">Surat Pengantar SKCK</option>
                    <option value="Lainnya">Lainnya (Sebutkan di keperluan)</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Keperluan <span class="text-danger">*</span></label>
                <textarea class="form-control" name="keperluan" rows="4" required 
                    placeholder="Jelaskan keperluan pembuatan surat (contoh: untuk mengurus KTP, mengurus paspor, dsb.)"></textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Keterangan Tambahan</label>
                <textarea class="form-control" name="keterangan" rows="3" 
                    placeholder="Informasi tambahan jika ada (opsional)"></textarea>
            </div>
            
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle-fill"></i> 
                <strong>Catatan:</strong> Pastikan semua data yang Anda isi sudah benar. 
                Permohonan akan diproses oleh pengurus RT.
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-send"></i> Kirim Permohonan
                </button>
                <a href="/surat" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>