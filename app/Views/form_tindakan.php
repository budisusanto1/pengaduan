<section class="d-flex align-items-center justify-content-center pb-5" style="padding-top: 100px; background-color: #E0DBD8;">
  <div class="container">
    <div class="col-lg-12 col-12 mt-5 mb-4 mb-lg-4">
      <div class="d-flex flex-column" style="background-color: #FAF5F1; padding: 2rem; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); color: #292F36;">

        <h3 style="color: #292F36; font-weight: bold; margin-bottom: 1.5rem;">Input Tindak Lanjut</h3>

        <div class="mb-4 p-3 bg-light rounded">
            <h6>Detail Pengaduan:</h6>
            <p><strong>Judul:</strong> <?= $pengaduan->judul ?></p>
            <p><strong>Pelapor:</strong> <?= $pengaduan->nama_siswa ?></p>
            <p><strong>Lokasi:</strong> <?= $pengaduan->lokasi ?></p>
            <p><strong>Tanggal:</strong> <?= $pengaduan->tanggal ?></p>
        </div>

        <form action="<?= base_url('/manage-pengaduan/save-tindakan') ?>" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="id_pengaduan" value="<?= $pengaduan->id_pengaduan ?>">
          
          <div class="mb-3">
            <label for="catatan" class="form-label">Catatan Tindak Lanjut</label>
            <textarea class="form-control" id="catatan" name="catatan" rows="4" required></textarea>
          </div>

          <div class="mb-3">
            <label for="foto_bukti" class="form-label">Foto Bukti (Opsional)</label>
            <input type="file" class="form-control" id="foto_bukti" name="foto_bukti" accept="image/*">
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary" style="background-color: #A41F13; border: none;">
                <i class="fa fa-save"></i> Simpan Tindak Lanjut
            </button>
            <a href="<?= base_url('/manage-pengaduan') ?>" class="btn btn-secondary">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
          </div>
        </form>

      </div>
    </div>
  </div>
</section>
