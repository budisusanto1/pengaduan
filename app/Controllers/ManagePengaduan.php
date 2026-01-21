<?php

namespace App\Controllers;

use App\Models\M_pengaduan;
use App\Models\M_tindakan;
use App\Models\M_form;
use App\Models\M_group_form;
use App\Models\M_siswa;
use App\Models\M_guru;

class ManagePengaduan extends BaseController
{
    protected $db;
    
    public function __construct()
    {
        $this->pengaduanModel = new M_pengaduan();
        $this->tindakanModel = new M_tindakan();
        $this->formModel = new M_form();
        $this->groupFormModel = new M_group_form();
        $this->siswaModel = new M_siswa();
        $this->guruModel = new M_guru();
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        $user_level = session()->get('level');
        $user_id = session()->get('id_user');
        $siswa_id = session()->get('id_siswa');
        
        // Check hak akses untuk form "manage-pengaduan"
        $can_read = 0;
        $can_create = 0;
        $can_approve = 0;
        
        $form = $this->formModel->where('route', 'manage-pengaduan')->where('status_delete', 0)->first();
        if ($form) {
            $perm = $this->groupFormModel
                ->where('id_form', $form['id_form'])
                ->where('id_level', $user_level)
                ->where('status_delete', 0)
                ->first();
            
            if ($perm) {
                $can_read = $perm['can_read'] ?? 0;
                $can_create = $perm['can_create'] ?? 0;
                $can_approve = $perm['can_approve'] ?? 0;
            }
        }
        
        // Filter data berdasarkan hak akses
        $pengaduan = [];
        
        if ($can_read && $can_create && $can_approve) {
            // Jika punya semua hak akses, lihat semua data
            $pengaduan = $this->pengaduanModel->PengaduanData();
        } elseif ($can_read) {
            // Jika hanya bisa read, lihat data yang diinput user sendiri
            $pengaduan = $this->pengaduanModel->select('pengaduan.*, siswa.nama_siswa')
                ->join('siswa', 'siswa.id_siswa = pengaduan.id_pelapor', 'left')
                ->where('pengaduan.id_pelapor', $siswa_id)
                ->findAll();
        } elseif ($can_create) {
            // Jika hanya bisa create, lihat data siswa di rombel yang sama
            $guru = $this->guruModel->where('id_user', $user_id)->first();
            if ($guru) {
                // Get rombel where this guru is assigned
                $rombel = $this->db->table('rombel')->where('id_guru', $guru->id_guru)->get()->getRow();
                if ($rombel) {
                    $pengaduan = $this->pengaduanModel->select('pengaduan.*, siswa.nama_siswa')
                        ->join('siswa', 'siswa.id_siswa = pengaduan.id_pelapor', 'left')
                        ->where('siswa.id_rombel', $rombel->id_rombel)
                        ->findAll();
                }
            }
        } elseif ($can_approve) {
            // Jika hanya bisa approve, lihat semua data
            $pengaduan = $this->pengaduanModel->PengaduanData();
        }
        
        $data['pengaduan'] = $pengaduan;
        $data['tindakan'] = $this->tindakanModel->findAll();
        $data['can_read'] = $can_read;
        $data['can_create'] = $can_create;
        $data['can_approve'] = $can_approve;
        
        echo view('header');
        echo view('menu');
        echo view('manage_pengaduan', $data);
        echo view('footer');
    }

    private function checkPermissions()
    {
        $user_level = session()->get('level');
        
        $can_read = 0;
        $can_create = 0;
        $can_approve = 0;
        
        $form = $this->formModel->where('route', 'manage-pengaduan')->where('status_delete', 0)->first();
        if ($form) {
            $perm = $this->groupFormModel
                ->where('id_form', $form['id_form'])
                ->where('id_level', $user_level)
                ->where('status_delete', 0)
                ->first();
            
            if ($perm) {
                $can_read = $perm['can_read'] ?? 0;
                $can_create = $perm['can_create'] ?? 0;
                $can_approve = $perm['can_approve'] ?? 0;
            }
        }
        
        return [
            'can_read' => $can_read,
            'can_create' => $can_create,
            'can_approve' => $can_approve,
            'has_all' => ($can_read && $can_create && $can_approve)
        ];
    }

    public function edit($id)
    {
        $perms = $this->checkPermissions();
        $pengaduan = $this->pengaduanModel->find($id);
        
        // Check permissions: only can_read (or has_all) can edit, and only when status is 'diajukan'
        if (!$perms['can_read'] && !$perms['has_all']) {
            return redirect()->to('/manage-pengaduan')->with('error', 'Anda tidak memiliki hak akses untuk mengedit data.');
        }
        
        if ($pengaduan->status !== 'diajukan') {
            return redirect()->to('/manage-pengaduan')->with('error', 'Data hanya dapat diedit saat status "diajukan".');
        }
        
        // If only can_read, check if this is their own data
        if ($perms['can_read'] && !$perms['has_all']) {
            $siswa_id = session()->get('id_siswa');
            if ($pengaduan->id_pelapor != $siswa_id) {
                return redirect()->to('/manage-pengaduan')->with('error', 'Anda hanya dapat mengedit data yang Anda input.');
            }
        }
        
        $data['pengaduan'] = $pengaduan;
        
        echo view('header');
        echo view('menu');
        echo view('edit_pengaduan', $data);
        echo view('footer');
    }

    public function update()
    {
        $perms = $this->checkPermissions();
        $id_pengaduan = $this->request->getPost('id_pengaduan');
        $pengaduan = $this->pengaduanModel->find($id_pengaduan);
        
        // Check permissions: only can_read (or has_all) can edit, and only when status is 'diajukan'
        if (!$perms['can_read'] && !$perms['has_all']) {
            return redirect()->to('/manage-pengaduan')->with('error', 'Anda tidak memiliki hak akses untuk mengedit data.');
        }
        
        if ($pengaduan->status !== 'diajukan') {
            return redirect()->to('/manage-pengaduan')->with('error', 'Data hanya dapat diedit saat status "diajukan".');
        }
        
        // If only can_read, check if this is their own data
        if ($perms['can_read'] && !$perms['has_all']) {
            $siswa_id = session()->get('id_siswa');
            if ($pengaduan->id_pelapor != $siswa_id) {
                return redirect()->to('/manage-pengaduan')->with('error', 'Anda hanya dapat mengedit data yang Anda input.');
            }
        }
        
        $this->pengaduanModel->update($id_pengaduan, [
            'judul' => $this->request->getPost('judul'),
            'kronologi' => $this->request->getPost('kronologi'),
            'lokasi' => $this->request->getPost('lokasi'),
            'tanggal' => $this->request->getPost('tanggal'),
            'anonim' => $this->request->getPost('anonim'),
        ]);
        
        return redirect()->to('/manage-pengaduan')->with('success', 'Data pengaduan berhasil diperbarui.');
    }

    public function delete($id)
    {
        $perms = $this->checkPermissions();
        $pengaduan = $this->pengaduanModel->find($id);
        
        // Check permissions: only can_read (or has_all) can delete, and only when status is 'diajukan'
        if (!$perms['can_read'] && !$perms['has_all']) {
            return redirect()->to('/manage-pengaduan')->with('error', 'Anda tidak memiliki hak akses untuk menghapus data.');
        }
        
        if ($pengaduan->status !== 'diajukan') {
            return redirect()->to('/manage-pengaduan')->with('error', 'Data hanya dapat dihapus saat status "diajukan".');
        }
        
        // If only can_read, check if this is their own data
        if ($perms['can_read'] && !$perms['has_all']) {
            $user_id = session()->get('id_user');
            if ($pengaduan->id_pelapor != $user_id) {
                return redirect()->to('/manage-pengaduan')->with('error', 'Anda hanya dapat menghapus data yang Anda input.');
            }
        }
        
        $this->pengaduanModel->delete($id);
        return redirect()->to('/manage-pengaduan')->with('success', 'Pengaduan berhasil dihapus.');
    }

    public function approve($id)
    {
        $perms = $this->checkPermissions();
        $pengaduan = $this->pengaduanModel->find($id);
        
        // Check permissions: only can_create (or has_all) can approve, and only when status is 'diajukan'
        if (!$perms['can_create'] && !$perms['has_all']) {
            return redirect()->to('/manage-pengaduan')->with('error', 'Anda tidak memiliki hak akses untuk menyetujui pengaduan.');
        }
        
        if ($pengaduan->status !== 'diajukan') {
            return redirect()->to('/manage-pengaduan')->with('error', 'Pengaduan hanya dapat disetujui saat status "diajukan".');
        }
        
        $this->pengaduanModel->update($id, ['status' => 'disetujui']);
        return redirect()->to('/manage-pengaduan')->with('success', 'Pengaduan berhasil disetujui.');
    }

   public function formTindakan($id_pengaduan)
{
    $perms = $this->checkPermissions();
    $pengaduan = $this->pengaduanModel->find($id_pengaduan);
    
    // Check permissions: only can_approve (or has_all) can do tindak lanjut, and only when status is 'disetujui'
    if (!$perms['can_approve'] && !$perms['has_all']) {
        return redirect()->to('/manage-pengaduan')->with('error', 'Anda tidak memiliki hak akses untuk melakukan tindak lanjut.');
    }
    
    if ($pengaduan->status !== 'disetujui') {
        return redirect()->to('/manage-pengaduan')->with('error', 'Tindak lanjut hanya dapat dilakukan saat status "disetujui".');
    }
    
    $data['pengaduan'] = $this->pengaduanModel->getById($id_pengaduan);

    echo view('header');
    echo view('menu');
    echo view('form_tindakan', $data);
    echo view('footer');
}


    public function saveTindakan()
    {
        $perms = $this->checkPermissions();
        $id_pengaduan = $this->request->getPost('id_pengaduan');
        $pengaduan = $this->pengaduanModel->find($id_pengaduan);
        
        // Check permissions: only can_approve (or has_all) can do tindak lanjut, and only when status is 'disetujui'
        if (!$perms['can_approve'] && !$perms['has_all']) {
            return redirect()->to('/manage-pengaduan')->with('error', 'Anda tidak memiliki hak akses untuk melakukan tindak lanjut.');
        }
        
        if ($pengaduan->status !== 'disetujui') {
            return redirect()->to('/manage-pengaduan')->with('error', 'Tindak lanjut hanya dapat dilakukan saat status "disetujui".');
        }
        
        $data = [
            'id_pengaduan' => $this->request->getPost('id_pengaduan'),
            'id_guru' => session()->get('id_guru'),
            'catatan' => $this->request->getPost('catatan'),
            'tanggal' => date('Y-m-d'),
        ];

        // Handle file upload
        $file = $this->request->getFile('foto_bukti');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads', $newName);
            $data['foto_bukti'] = $newName;
        }

        $this->tindakanModel->insert($data);
        
        // Update pengaduan status
        $this->pengaduanModel->update($data['id_pengaduan'], ['status' => 'ditindak']);
        
        return redirect()->to('/manage-pengaduan')->with('success', 'Tindak lanjut berhasil ditambahkan.');
    }

    public function detail($id)
    {
        $data['pengaduan'] = $this->pengaduanModel->getById($id);
        $data['tindakan'] = $this->tindakanModel->getTindakanWithGuru($id);
        
        echo view('header');
        echo view('menu');
        echo view('detail_pengaduan', $data);
        echo view('footer');
    }

    public function close($id)
    {
        $this->pengaduanModel->update($id, ['status' => 'ditutup']);
        return redirect()->to('/manage-pengaduan')->with('success', 'Pengaduan berhasil ditutup.');
    }
}
