<?php
// app/Controllers/SuratController.php

class SuratController extends Controller {
    private $suratModel;
    private $wargaModel;
    
    public function __construct() {
        $this->suratModel = new SuratModel();
        $this->wargaModel = new WargaModel();
    }
    
    public function index() {
        AuthHelper::requireAuth();
        
        $role = AuthHelper::role();
        
        if ($role === 'warga') {
            $surat = $this->suratModel->findByPemohon(AuthHelper::id());
        } else {
            $surat = $this->suratModel->getAllWithDetails();
        }
        
        $this->view('surat/index', ['surat' => $surat]);
    }
    
    public function create() {
        AuthHelper::requireAuth();
        
        $warga = [];
        if (AuthHelper::hasRole(['admin', 'sekretaris'])) {
            $warga = $this->wargaModel->findAll();
        }
        
        $this->view('surat/create', ['warga' => $warga]);
    }
    
    public function store() {
        AuthHelper::requireAuth();
        CSRFHelper::verify();
        
        $validator = new Validation($_POST);
        $validator->required('jenis_surat', 'Jenis surat wajib diisi')
                  ->required('keperluan', 'Keperluan wajib diisi');
        
        // Warga harus pilih warga_id jika role admin/sekretaris
        if (AuthHelper::hasRole(['admin', 'sekretaris'])) {
            $validator->required('warga_id', 'Warga wajib dipilih');
        }
        
        if ($validator->fails()) {
            FlashHelper::set('error', $validator->firstError(), 'danger');
            $this->back();
        }
        
        $data = [
            'jenis_surat' => $_POST['jenis_surat'],
            'keperluan' => $_POST['keperluan'],
            'keterangan' => $_POST['keterangan'] ?? '',
            'pemohon_id' => AuthHelper::id(),
            'status' => SuratModel::STATUS_PENDING,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        // Set warga_id
        if (AuthHelper::hasRole(['admin', 'sekretaris'])) {
            $data['warga_id'] = $_POST['warga_id'];
        } else {
            // Untuk warga, cari data warga berdasarkan user_id
            $userModel = new UserModel();
            $user = $userModel->findById(AuthHelper::id());
            if ($user && isset($user['warga_id'])) {
                $data['warga_id'] = $user['warga_id'];
            }
        }
        
        if ($this->suratModel->create($data)) {
            FlashHelper::set('success', 'Permohonan surat berhasil diajukan', 'success');
            $this->redirect('/surat');
        } else {
            FlashHelper::set('error', 'Gagal mengajukan permohonan surat', 'danger');
            $this->back();
        }
    }
    
    public function detail($id) {
        AuthHelper::requireAuth();
        
        $surat = $this->suratModel->findById($id);
        
        if (!$surat) {
            FlashHelper::set('error', 'Surat tidak ditemukan', 'danger');
            $this->redirect('/surat');
        }
        
        // Check authorization
        $role = AuthHelper::role();
        if ($role === 'warga' && $surat['pemohon_id'] != AuthHelper::id()) {
            FlashHelper::set('error', 'Anda tidak memiliki akses ke surat ini', 'danger');
            $this->redirect('/surat');
        }
        
        $this->view('surat/detail', ['surat' => $surat]);
    }
    
    public function proses($id) {
        AuthHelper::requireRole(['admin', 'sekretaris']);
        CSRFHelper::verify();
        
        $status = $_POST['status'] ?? '';
        $catatan = $_POST['catatan'] ?? '';
        
        $validStatus = [
            SuratModel::STATUS_PROSES,
            SuratModel::STATUS_SELESAI,
            SuratModel::STATUS_DITOLAK
        ];
        
        if (!in_array($status, $validStatus)) {
            FlashHelper::set('error', 'Status tidak valid', 'danger');
            $this->back();
        }
        
        if ($this->suratModel->updateStatus($id, $status, AuthHelper::id(), $catatan)) {
            $statusText = [
                'proses' => 'diproses',
                'selesai' => 'diselesaikan',
                'ditolak' => 'ditolak'
            ];
            
            FlashHelper::set('success', "Surat berhasil {$statusText[$status]}", 'success');
        } else {
            FlashHelper::set('error', 'Gagal memproses surat', 'danger');
        }
        
        $this->redirect('/surat');
    }
    
    public function delete($id) {
        AuthHelper::requireRole(['admin']);
        CSRFHelper::verify();
        
        if ($this->suratModel->delete($id)) {
            FlashHelper::set('success', 'Surat berhasil dihapus', 'success');
        } else {
            FlashHelper::set('error', 'Gagal menghapus surat', 'danger');
        }
        
        $this->redirect('/surat');
    }
    
    public function print($id) {
        AuthHelper::requireRole(['admin', 'sekretaris']);
        
        $surat = $this->suratModel->findById($id);
        
        if (!$surat || $surat['status'] !== SuratModel::STATUS_SELESAI) {
            FlashHelper::set('error', 'Surat tidak dapat dicetak', 'danger');
            $this->redirect('/surat');
        }
        
        // Get data warga
        $warga = $this->wargaModel->findById($surat['warga_id']);
        
        $this->view('surat/print', [
            'surat' => $surat,
            'warga' => $warga
        ]);
    }
}

?>