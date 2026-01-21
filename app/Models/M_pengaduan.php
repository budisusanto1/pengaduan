<?php

namespace App\Models;

use CodeIgniter\Model;

		class M_pengaduan extends Model
		{

			protected $table = 'pengaduan';
			protected $primaryKey = 'id_pengaduan';

			// ✅ MUST EXIST
			protected $allowedFields = [
				'id_pelapor',
				'judul',
				'kronologi',
				'lokasi',
				'tanggal',
				'status',
				'anonim',
			];

			protected $returnType = 'object';

			public function PengaduanData()
			{
				return $this->select('pengaduan.*, siswa.nama_siswa')
						->join('siswa', 'siswa.id_siswa = pengaduan.id_pelapor', 'left')
						->findAll();
			}
			
			public function getById($id_pengaduan)
{
    return $this->select('pengaduan.*, siswa.nama_siswa')
                ->join('siswa', 'siswa.id_siswa = pengaduan.id_pelapor', 'left')
                ->where('id_pengaduan', $id_pengaduan)
                ->first(); // ⬅️ BUKAN findAll
}


		}
