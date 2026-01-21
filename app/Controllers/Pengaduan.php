<?php

namespace App\Controllers;

use App\Models\M_pengaduan;
use App\Models\M_guru;
use App\Helpers\LogHelper;

class Pengaduan extends BaseController
{
    public function __construct()
    {
        $this->model = new M_pengaduan();
        $this->mguru = new M_guru();
    }

    public function index()
    {
        echo view('header');
        echo view('menu');
        echo view('inputpengaduan');
        echo view('footer');
    }

    public function input()
    {
        $data = [
            'id_pelapor' => session()->get('id_siswa'),
            'judul' => $this->request->getPost('judul'),
            'kronologi' => $this->request->getPost('kronologi'),
            'lokasi' => $this->request->getPost('lokasi'),
            'status' => 'diajukan',
            'anonim' => $this->request->getPost('anonim'),
        ];
        $this->model->insert($data);
        
        // Log complaint creation
        $userId = session()->get('id_user');
        $username = session()->get('username');
        LogHelper::logActivity($userId, "User {$username} submitted a new complaint: {$data['judul']}");
        
        return redirect()->back()->with('success', 'pengaduan berhasil ditambahkan.');
    }

    public function editview($id)
    {
        $parent['pengaduan'] = $this->model->find($id);
        $parent['guru'] = $this->mguru->findAll();


        echo view('header');
        echo view('epengaduan', $parent);
        echo view('footer');
    }

    public function simpan()
    {
        $id_pengaduan = $this->request->getPost('id_pengaduan');

        $this->model->update($id_pengaduan, [
            'id_pelapor' => $this->request->getPost('id_pelapor'),
            'judul' => $this->request->getPost('judul'),
            'kronologi' => $this->request->getPost('kronologi'),
            'lokasi' => $this->request->getPost('lokasi'),
            'tanggal' => $this->request->getPost('tanggal'),
            'status' => $this->request->getPost('status'),
            'anonim' => $this->request->getPost('anonim'),
        ]);
        
        // Log complaint update
        $userId = session()->get('id_user');
        $username = session()->get('username');
        LogHelper::logActivity($userId, "User {$username} updated complaint ID: {$id_pengaduan}");
        
        return redirect()->to('/tampildata')
            ->with('success', 'Berhasil edit data.');
    }

    public function hapus($id)
    {
        // Log complaint deletion
        $userId = session()->get('id_user');
        $username = session()->get('username');
        LogHelper::logActivity($userId, "User {$username} deleted complaint ID: {$id}");
        
        $this->model->delete($id);
        return redirect()->to('/tampildata')->with('success', 'pengaduan has been deleted.');
    }
}
