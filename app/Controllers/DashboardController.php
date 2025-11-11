<?php
// app/Controllers/DashboardController.php

require_once __DIR__ . '/../Models/WargaModel.php';
require_once __DIR__ . '/../Models/SuratModel.php';
require_once __DIR__ . '/../Models/PengumumanModel.php';

class DashboardController extends Controller {
    
    public function index() {
        AuthHelper::requireAuth();
        
        $role = AuthHelper::role();
        $data = [
            'user' => AuthHelper::user(),
            'role' => $role
        ];
        
        // Get statistics berdasarkan role
        if ($role === 'admin' || $role === 'sekretaris') {
            $wargaModel = new WargaModel();
            $suratModel = new SuratModel();
            $data['warga_stats'] = $wargaModel->getStatistics();
            $data['surat_stats'] = $suratModel->getStatistics();
        }
        
        // Get pengumuman aktif
        $pengumumanModel = new PengumumanModel();
        $data['pengumuman'] = $pengumumanModel->getActive();
        
        // Get surat untuk warga
        if ($role === 'warga') {
            $suratModel = new SuratModel();
            $data['my_surat'] = $suratModel->findByPemohon(AuthHelper::id());
        }
        
        $this->view('dashboard/index', $data);
    }
}
?>