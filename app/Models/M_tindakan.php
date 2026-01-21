<?php

namespace App\Models;

use CodeIgniter\Model;

	class M_tindakan extends Model
	{

		protected $table = 'tindak_lanjut';
		protected $primaryKey = 'id_tindak';

		// ✅ MUST EXIST
		protected $allowedFields = [
			'id_pengaduan',
			'id_guru',
			'catatan',
			'tanggal',
			'foto_bukti',
		];

		protected $returnType = 'object';

		public function getTindakanWithGuru($id_pengaduan = null)
		{
			$query = $this->select('tindak_lanjut.*, guru.nama_guru')
					->join('guru', 'guru.id_guru = tindak_lanjut.id_guru', 'left');
			
			if ($id_pengaduan) {
				$query->where('tindak_lanjut.id_pengaduan', $id_pengaduan);
			}
			
			return $query->findAll();
		}

		

	}
