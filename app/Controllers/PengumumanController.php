<?php
// app/Controllers/PengumumanController.php

require_once __DIR__ . '/../Core/Controller.php';
require_once __DIR__ . '/../Models/PengumumanModel.php';

class PengumumanController extends Controller {
    private $pengumumanModel;
    
    public function __construct() {
        $this->pengumumanModel = new PengumumanModel();
    }
    
    public function index() {
        AuthHelper::requireRole(['admin', 'sekretaris']);
        
        $pengumuman = $this->pengumumanModel->getAllWithCreator();
        $this->view('pengumuman/index', ['pengumuman' => $pengumuman]);
    }
    
    public function create() {
        AuthHelper::requireRole(['admin', 'sekretaris']);
        $this->view('pengumuman/create');
    }
    
    public function store() {
        AuthHelper::requireRole(['admin', 'sekretaris']);
        CSRFHelper::verify();
        
        $validator = new Validation($_POST);
        $validator->required('judul', 'Judul wajib diisi')
                  ->required('isi', 'Isi pengumuman wajib diisi')
                  ->required('kategori', 'Kategori wajib diisi');
        
        if ($validator->fails()) {
            FlashHelper::set('error', $validator->firstError(), 'danger');
            $this->back();
        }
        
        $data = [
            'judul' => $_POST['judul'],
            'isi' => $_POST['isi'],
            'kategori' => $_POST['kategori'],
            'tanggal_mulai' => $_POST['tanggal_mulai'] ?? null,
            'tanggal_selesai' => $_POST['tanggal_selesai'] ?? null,
            'created_by' => AuthHelper::id(),
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        if ($this->pengumumanModel->create($data)) {
            FlashHelper::set('success', 'Pengumuman berhasil ditambahkan', 'success');
            $this->redirect('/pengumuman');
        } else {
            FlashHelper::set('error', 'Gagal menambahkan pengumuman', 'danger');
            $this->back();
        }
    }
    
    public function edit($id) {
        AuthHelper::requireRole(['admin', 'sekretaris']);
        
        $pengumuman = $this->pengumumanModel->findById($id);
        
        if (!$pengumuman) {
            FlashHelper::set('error', 'Pengumuman tidak ditemukan', 'danger');
            $this->redirect('/pengumuman');
        }
        
        $this->view('pengumuman/edit', ['pengumuman' => $pengumuman]);
    }
    
    public function update($id) {
        AuthHelper::requireRole(['admin', 'sekretaris']);
        CSRFHelper::verify();
        
        $validator = new Validation($_POST);
        $validator->required('judul', 'Judul wajib diisi')
                  ->required('isi', 'Isi pengumuman wajib diisi');
        
        if ($validator->fails()) {
            FlashHelper::set('error', $validator->firstError(), 'danger');
            $this->back();
        }
        
        $data = [
            'judul' => $_POST['judul'],
            'isi' => $_POST['isi'],
            'kategori' => $_POST['kategori'],
            'tanggal_mulai' => $_POST['tanggal_mulai'] ?? null,
            'tanggal_selesai' => $_POST['tanggal_selesai'] ?? null,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        if ($this->pengumumanModel->update($id, $data)) {
            FlashHelper::set('success', 'Pengumuman berhasil diperbarui', 'success');
            $this->redirect('/pengumuman');
        } else {
            FlashHelper::set('error', 'Gagal memperbarui pengumuman', 'danger');
            $this->back();
        }
    }
    
    public function delete($id) {
        AuthHelper::requireRole(['admin']);
        CSRFHelper::verify();
        
        if ($this->pengumumanModel->delete($id)) {
            FlashHelper::set('success', 'Pengumuman berhasil dihapus', 'success');
        } else {
            FlashHelper::set('error', 'Gagal menghapus pengumuman', 'danger');
        }
        
        $this->redirect('/pengumuman');
    }
}
?>