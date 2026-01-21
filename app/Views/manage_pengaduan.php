<section class="d-flex align-items-center justify-content-center pb-5" style="padding-top: 100px; background-color:#E0DBD8;">
    <div class="container">
        <div class="col-lg-12 col-12 mt-5 mb-4 mb-lg-4">
            <div class="custom-block d-flex flex-column" style="background-color:#FAF5F1; border-radius:16px; box-shadow:0 4px 10px rgba(0,0,0,0.1);">

                <h3 style="color: #292F36; font-weight: bold; margin-bottom: 1.5rem;">Kelola Pengaduan</h3>

                <table id="pengaduanTable" class="table table-hover datatable" style="background-color: #ffffff; border-radius: 10px; overflow: hidden;">
                    <thead style="background-color:#A41F13; color:#ffffff;">
                        <tr>
                            <th>No</th>
                            <th>Nama Pelapor</th>
                            <th>Judul</th>
                            <th>Lokasi</th> 
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $ms = 1;
                        foreach ($pengaduan as $value) {
                            // Check if there's tindakan for this pengaduan
                            $hasTindakan = false;
                            foreach ($tindakan as $t) {
                                if ($t->id_pengaduan == $value->id_pengaduan) {
                                    $hasTindakan = true;
                                    break;
                                }
                            }
                        ?>
                            <tr style="background-color: white;" onmouseover="this.style.backgroundColor='darkwhite'; this.style.color='black';" onmouseout="this.style.backgroundColor='white'; this.style.color='';">
                                <td><?= $ms++ ?></td>
                                <td>
                                    <?php if ($value->anonim == '1'): ?>
                                        <span class="text-muted">Anonymous</span>
                                    <?php else: ?>
                                        <?= $value->nama_siswa ?>
                                    <?php endif; ?>
                                </td>
                                <td><?= $value->judul ?></td>
                                <td><?= $value->lokasi ?></td>
                                <td><?= $value->tanggal ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        if ($value->status == 'diajukan') echo 'warning';
                                        elseif ($value->status == 'disetujui') echo 'info';
                                        elseif ($value->status == 'ditindak') echo 'primary';
                                        elseif ($value->status == 'ditutup') echo 'success';
                                        else echo 'danger';
                                    ?>">
                                        <?= ucfirst($value->status) ?>
                                    </span>
                                </td>
                                <td>
                                    <!-- Detail button - always visible for all permissions -->
                                    <a href="<?= base_url('/manage-pengaduan/detail/' . $value->id_pengaduan) ?>" class="btn btn-info btn-sm" title="Lihat Detail">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    
                                    <?php if ($value->status == 'diajukan'): ?>
                                        <!-- Approve button - only for can_create or has_all -->
                                        <?php if ($can_create || ($can_read && $can_create && $can_approve)): ?>
                                            <a href="<?= base_url('/manage-pengaduan/approve/' . $value->id_pengaduan) ?>" class="btn btn-success btn-sm" onclick="return confirm('Setujui pengaduan ini?')">
                                                <i class="fa fa-check"></i> Setujui
                                            </a>
                                        <?php endif; ?>
                                    <?php elseif ($value->status == 'disetujui' && !$hasTindakan): ?>
                                        <!-- Tindak Lanjut button - only for can_approve or has_all -->
                                        <?php if ($can_approve || ($can_read && $can_create && $can_approve)): ?>
                                            <a href="<?= base_url('/manage-pengaduan/form-tindakan/' . $value->id_pengaduan) ?>" class="btn btn-primary btn-sm">
                                                <i class="fa fa-plus"></i> Tindak Lanjut
                                            </a>
                                        <?php endif; ?>
                                    <?php elseif ($value->status == 'ditindak'): ?>
                                        <!-- Close button - only for can_approve or has_all -->
                                        <?php if ($can_approve || ($can_read && $can_create && $can_approve)): ?>
                                            <a href="<?= base_url('/manage-pengaduan/close/' . $value->id_pengaduan) ?>" class="btn btn-success btn-sm" onclick="return confirm('Tutup pengaduan ini?')">
                                                <i class="fa fa-lock"></i> Tutup
                                            </a>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    
                                    <?php if ($value->status == 'diajukan'): ?>
                                        <!-- Edit button - only for can_read or has_all -->
                                        <?php if ($can_read || ($can_read && $can_create && $can_approve)): ?>
                                            <?php 
                                            // If only can_read, check if this is their own data
                                            $showEdit = true;
                                            if ($can_read && !($can_read && $can_create && $can_approve)) {
                                                $siswa_id = session()->get('id_siswa');
                                                $showEdit = ($value->id_pelapor == $siswa_id);
                                            }
                                            ?>
                                            <?php if ($showEdit): ?>
                                                <a href="<?= base_url('/manage-pengaduan/edit/' . $value->id_pengaduan) ?>" class="btn btn-warning btn-sm">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                        
                                        <!-- Delete button - only for can_read or has_all -->
                                        <?php if ($can_read || ($can_read && $can_create && $can_approve)): ?>
                                            <?php 
                                            // If only can_read, check if this is their own data
                                            $showDelete = true;
                                            if ($can_read && !($can_read && $can_create && $can_approve)) {
                                                $siswa_id = session()->get('id_siswa');
                                                $showDelete = ($value->id_pelapor == $siswa_id);
                                            }
                                            ?>
                                            <?php if ($showDelete): ?>
                                                <a href="<?= base_url('/manage-pengaduan/delete/' . $value->id_pengaduan) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus pengaduan ini?')">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</section>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#pengaduanTable').DataTable({
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50],
        ordering: true,
        searching: true
    });
});
</script>
