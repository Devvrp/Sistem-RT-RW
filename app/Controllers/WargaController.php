<?php
// app/Controllers/WargaController.php

class WargaController extends Controller {
    private $wargaModel;
    
    public function __construct() {
        $this->wargaModel = new WargaModel();
    }
    
    public function index() {
        AuthHelper::requireRole(['admin', 'sekretaris']);
        
        $keyword = $_GET['search'] ?? '';
        
        if ($keyword) {
            $warga = $this->wargaModel->search($keyword);
        } else {
            $warga = $this->wargaModel->findAll();
        }
        
        $data = [
            'warga' => $warga,
            'keyword' => $keyword
        ];
        
        $this->view('warga/index', $data);
    }
    
    public function create() {
        AuthHelper::requireRole(['admin', 'sekretaris']);
        $this->view('warga/create');
    }
    
    public function store() {
        AuthHelper::requireRole(['admin', 'sekretaris']);
        CSRFHelper::verify();
        
        $validator = new Validation($_POST);
        $validator->required('nik', 'NIK wajib diisi')
                  ->numeric('nik', 'NIK harus berupa angka')
                  ->min('nik', 16, 'NIK harus 16 digit')
                  ->max('nik', 16, 'NIK harus 16 digit')
                  ->unique('nik', 'warga', 'nik', null, 'NIK sudah terdaftar')
                  ->required('nama', 'Nama wajib diisi')
                  ->required('jenis_kelamin', 'Jenis kelamin wajib diisi')
                  ->in('jenis_kelamin', ['L', 'P'], 'Jenis kelamin tidak valid')
                  ->required('tempat_lahir', 'Tempat lahir wajib diisi')
                  ->required('tanggal_lahir', 'Tanggal lahir wajib diisi')
                  ->date('tanggal_lahir', 'Y-m-d', 'Format tanggal tidak valid')
                  ->required('alamat', 'Alamat wajib diisi')
                  ->required('no_telepon', 'No telepon wajib diisi');
        
        if ($validator->fails()) {
            FlashHelper::set('error', $validator->firstError(), 'danger');
            $this->back();
        }
        
        $data = [
            'nik' => $_POST['nik'],
            'nama' => $_POST['nama'],
            'jenis_kelamin' => $_POST['jenis_kelamin'],
            'tempat_lahir' => $_POST['tempat_lahir'],
            'tanggal_lahir' => $_POST['tanggal_lahir'],
            'alamat' => $_POST['alamat'],
            'rt' => $_POST['rt'] ?? '',
            'rw' => $_POST['rw'] ?? '',
            'no_telepon' => $_POST['no_telepon'],
            'pekerjaan' => $_POST['pekerjaan'] ?? '',
            'status_perkawinan' => $_POST['status_perkawinan'] ?? '',
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => AuthHelper::id()
        ];
        
        if ($this->wargaModel->create($data)) {
            FlashHelper::set('success', 'Data warga berhasil ditambahkan', 'success');
            $this->redirect('/warga');
        } else {
            FlashHelper::set('error', 'Gagal menambahkan data warga', 'danger');
            $this->back();
        }
    }
    
    public function edit($id) {
        AuthHelper::requireRole(['admin', 'sekretaris']);
        
        $warga = $this->wargaModel->findById($id);
        
        if (!$warga) {
            FlashHelper::set('error', 'Data warga tidak ditemukan', 'danger');
            $this->redirect('/warga');
        }
        
        $this->view('warga/edit', ['warga' => $warga]);
    }
    
    public function update($id) {
        AuthHelper::requireRole(['admin', 'sekretaris']);
        CSRFHelper::verify();
        
        $validator = new Validation($_POST);
        $validator->required('nik', 'NIK wajib diisi')
                  ->numeric('nik', 'NIK harus berupa angka')
                  ->min('nik', 16, 'NIK harus 16 digit')
                  ->max('nik', 16, 'NIK harus 16 digit')
                  ->unique('nik', 'warga', 'nik', $id, 'NIK sudah terdaftar')
                  ->required('nama', 'Nama wajib diisi')
                  ->required('jenis_kelamin', 'Jenis kelamin wajib diisi')
                  ->in('jenis_kelamin', ['L', 'P'])
                  ->required('alamat', 'Alamat wajib diisi');
        
        if ($validator->fails()) {
            FlashHelper::set('error', $validator->firstError(), 'danger');
            $this->back();
        }
        
        $data = [
            'nik' => $_POST['nik'],
            'nama' => $_POST['nama'],
            'jenis_kelamin' => $_POST['jenis_kelamin'],
            'tempat_lahir' => $_POST['tempat_lahir'],
            'tanggal_lahir' => $_POST['tanggal_lahir'],
            'alamat' => $_POST['alamat'],
            'rt' => $_POST['rt'] ?? '',
            'rw' => $_POST['rw'] ?? '',
            'no_telepon' => $_POST['no_telepon'],
            'pekerjaan' => $_POST['pekerjaan'] ?? '',
            'status_perkawinan' => $_POST['status_perkawinan'] ?? '',
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        if ($this->wargaModel->update($id, $data)) {
            FlashHelper::set('success', 'Data warga berhasil diperbarui', 'success');
            $this->redirect('/warga');
        } else {
            FlashHelper::set('error', 'Gagal memperbarui data warga', 'danger');
            $this->back();
        }
    }
    
    public function delete($id) {
        AuthHelper::requireRole(['admin']);
        CSRFHelper::verify();
        
        if ($this->wargaModel->delete($id)) {
            FlashHelper::set('success', 'Data warga berhasil dihapus', 'success');
        } else {
            FlashHelper::set('error', 'Gagal menghapus data warga', 'danger');
        }
        
        $this->redirect('/warga');
    }
    
    public function recycle() {
        AuthHelper::requireRole(['admin']);
        
        $trashed = $this->wargaModel->getTrashed();
        $this->view('warga/recycle', ['warga' => $trashed]);
    }
    
    public function restore($id) {
        AuthHelper::requireRole(['admin']);
        CSRFHelper::verify();
        
        if ($this->wargaModel->restore($id)) {
            FlashHelper::set('success', 'Data warga berhasil dipulihkan', 'success');
        } else {
            FlashHelper::set('error', 'Gagal memulihkan data warga', 'danger');
        }
        
        $this->redirect('/warga/recycle');
    }
    
    public function bulkRestore() {
        AuthHelper::requireRole(['admin']);
        CSRFHelper::verify();
        
        $ids = $_POST['ids'] ?? [];
        
        if (empty($ids)) {
            FlashHelper::set('error', 'Tidak ada data yang dipilih', 'warning');
            $this->back();
        }
        
        if ($this->wargaModel->bulkRestore($ids)) {
            FlashHelper::set('success', count($ids) . ' data berhasil dipulihkan', 'success');
        } else {
            FlashHelper::set('error', 'Gagal memulihkan data', 'danger');
        }
        
        $this->redirect('/warga/recycle');
    }
}

?>