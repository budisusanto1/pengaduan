

<div class="uk-container uk-margin-top">
    <div class="uk-card uk-card-default uk-card-body">
        <h2 class="uk-text-center">Data Tables</h2>

        <ul uk-tab>
            <li><a href="#">User</a></li>
            <li><a href="#">Siswa</a></li>
            <li><a href="#">Kelas</a></li>
            <li><a href="#">Jurusan</a></li>
            <li><a href="#">Rombel</a></li>
            <li><a href="#">Guru</a></li>
            <li><a href="#">Pengaduan</a></li>
        </ul>

        <ul class="uk-switcher uk-margin">
            <!-- User Table -->
            <li>
                <a href="<?= base_url('/formdata') ?>" class="uk-button uk-button-primary uk-margin-bottom">
                    <span uk-icon="plus"></span> Tambah User
                </a>
                <div class="uk-overflow-auto">
                    <table class="uk-table uk-table-hover uk-table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Level</th>
                                <?php if (session()->get('level') == 1 || session()->get('level') == 2 || session()->get('level') == 3 || session()->get('level') == 4) { ?>
                                <th>Aksi</th>
                                <?php } ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $ms = 1;
                            foreach ($user as $key => $value) {
                            ?>
                            <tr>
                                <td><?= $ms++ ?></td>
                                <td><?= $value['username'] ?></td>
                                <td><?= $value['email'] ?></td>
                                <td>
                                    <?php
                                    if ($value['level'] == 1) echo 'Admin';
                                    elseif ($value['level'] == 2) echo 'Guru';
                                    elseif ($value['level'] == 3) echo 'Siswa';
                                    else echo 'Unknown';
                                    ?>
                                </td>
                                <?php if (session()->get('level') == 1 || session()->get('level') == 2 || session()->get('level') == 3 || session()->get('level') == 4) { ?>
                                <td>
                                    <a href="<?= base_url('/edituser/' . $value['id_user']) ?>" class="uk-button uk-button-small uk-button-warning">
                                        <span uk-icon="pencil"></span>
                                    </a>
                                    <a href="<?= base_url('deleteuser/' . $value['id_user']) ?>" class="uk-button uk-button-small uk-button-danger" onclick="return confirm('Are you sure?');">
                                        <span uk-icon="trash"></span>
                                    </a>
                                </td>
                                <?php } ?>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </li>
            <!-- Siswa Table -->
            <li>
                <a href="<?= base_url('/formdata') ?>" class="uk-button uk-button-primary uk-margin-bottom">
                    <span uk-icon="plus"></span> Tambah Siswa
                </a>
                <div class="uk-overflow-auto">
                    <table class="uk-table uk-table-hover uk-table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Siswa</th>
                                <th>NIS</th>
                                <th>Jenis Kelamin</th>
                                <th>Tanggal Lahir</th>
                                <th>Rombel</th>
                                <?php if (session()->get('level') == 1 || session()->get('level') == 2 || session()->get('level') == 3 || session()->get('level') == 4) { ?>
                                <th>Aksi</th>
                                <?php } ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $ms = 1;
                            foreach ($siswa as $key => $value) {
                            ?>
                            <tr>
                                <td><?= $ms++ ?></td>
                                <td><?= $value->nama_siswa ?></td>
                                <td><?= $value->nis ?></td>
                                <td><?= $value->jenis_kelamin ?></td>
                                <td><?= $value->tanggal_lahir ?></td>
                                <td><?= $value->nama_rombel ?></td>
                                <?php if (session()->get('level') == 1 || session()->get('level') == 2 || session()->get('level') == 3 || session()->get('level') == 4) { ?>
                                <td>
                                    <a href="<?= base_url('/editsiswa/' . $value->id_siswa) ?>" class="uk-button uk-button-small uk-button-warning">
                                        <span uk-icon="pencil"></span>
                                    </a>
                                    <a href="<?= base_url('deletesiswa/' . $value->id_siswa) ?>" class="uk-button uk-button-small uk-button-danger" onclick="return confirm('Are you sure?');">
                                        <span uk-icon="trash"></span>
                                    </a>
                                </td>
                                <?php } ?>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </li>
            <!-- Kelas Table -->
            <li>
                <a href="<?= base_url('/formdata') ?>" class="uk-button uk-button-primary uk-margin-bottom">
                    <span uk-icon="plus"></span> Tambah Kelas
                </a>
                <div class="uk-overflow-auto">
                    <table class="uk-table uk-table-hover uk-table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Kelas</th>
                                <?php if (session()->get('level') == 1 || session()->get('level') == 2 || session()->get('level') == 3 || session()->get('level') == 4) { ?>
                                <th>Aksi</th>
                                <?php } ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $ms = 1;
                            foreach ($kelas as $key => $value) {
                            ?>
                            <tr>
                                <td><?= $ms++ ?></td>
                                <td><?= $value->nama_kelas ?></td>
                                <?php if (session()->get('level') == 1 || session()->get('level') == 2 || session()->get('level') == 3 || session()->get('level') == 4) { ?>
                                <td>
                                    <a href="<?= base_url('/editkelas/' . $value->id_kelas) ?>" class="uk-button uk-button-small uk-button-warning">
                                        <span uk-icon="pencil"></span>
                                    </a>
                                    <a href="<?= base_url('deletekelas/' . $value->id_kelas) ?>" class="uk-button uk-button-small uk-button-danger" onclick="return confirm('Are you sure?');">
                                        <span uk-icon="trash"></span>
                                    </a>
                                </td>
                                <?php } ?>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </li>
            <!-- Jurusan Table -->
            <li>
                <a href="<?= base_url('/formdata') ?>" class="uk-button uk-button-primary uk-margin-bottom">
                    <span uk-icon="plus"></span> Tambah Jurusan
                </a>
                <div class="uk-overflow-auto">
                    <table class="uk-table uk-table-hover uk-table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Jurusan</th>
                                <?php if (session()->get('level') == 1 || session()->get('level') == 2 || session()->get('level') == 3 || session()->get('level') == 4) { ?>
                                <th>Aksi</th>
                                <?php } ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $ms = 1;
                            foreach ($jurusan as $key => $value) {
                            ?>
                            <tr>
                                <td><?= $ms++ ?></td>
                                <td><?= $value->nama_jurusan ?></td>
                                <?php if (session()->get('level') == 1 || session()->get('level') == 2 || session()->get('level') == 3 || session()->get('level') == 4) { ?>
                                <td>
                                    <a href="<?= base_url('/editjurusan/' . $value->id_jurusan) ?>" class="uk-button uk-button-small uk-button-warning">
                                        <span uk-icon="pencil"></span>
                                    </a>
                                    <a href="<?= base_url('deletejurusan/' . $value->id_jurusan) ?>" class="uk-button uk-button-small uk-button-danger" onclick="return confirm('Are you sure?');">
                                        <span uk-icon="trash"></span>
                                    </a>
                                </td>
                                <?php } ?>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </li>
            <!-- Rombel Table -->
            <li>
                <a href="<?= base_url('/formdata') ?>" class="uk-button uk-button-primary uk-margin-bottom">
                    <span uk-icon="plus"></span> Tambah Rombel
                </a>
                <div class="uk-overflow-auto">
                    <table class="uk-table uk-table-hover uk-table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Rombel</th>
                                <th>Kelas</th>
                                <th>Jurusan</th>
                                <th>Guru</th>
                                <?php if (session()->get('level') == 1 || session()->get('level') == 2 || session()->get('level') == 3 || session()->get('level') == 4) { ?>
                                <th>Aksi</th>
                                <?php } ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $ms = 1;
                            foreach ($rombel as $key => $value) {
                            ?>
                            <tr>
                                <td><?= $ms++ ?></td>
                                <td><?= $value->nama_rombel ?></td>
                                <td><?= $value->nama_kelas ?></td>
                                <td><?= $value->nama_jurusan ?></td>
                                <td><?= $value->nama_guru ?></td>
                                <?php if (session()->get('level') == 1 || session()->get('level') == 2 || session()->get('level') == 3 || session()->get('level') == 4) { ?>
                                <td>
                                    <a href="<?= base_url('/editrombel/' . $value->id_rombel) ?>" class="uk-button uk-button-small uk-button-warning">
                                        <span uk-icon="pencil"></span>
                                    </a>
                                    <a href="<?= base_url('deleterombel/' . $value->id_rombel) ?>" class="uk-button uk-button-small uk-button-danger" onclick="return confirm('Are you sure?');">
                                        <span uk-icon="trash"></span>
                                    </a>
                                </td>
                                <?php } ?>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </li>

                    <!-- Guru Table -->
                    <div class="tab-pane fade " id="guru-table" role="tabpanel">
                        <a href="<?= base_url('/formdata') ?>" class="btn btn-success mb-3" style="align-self: flex-start; background-color:#292F36; border:none;">
                            <i class="fa fa-level-plus me-1"></i> + Tambah Guru
                        </a>
                        <table id="guruTable" class="table table-hover datatable" style="background-color: #ffffff; border-radius: 10px; overflow: hidden;">
                            <thead style="background-color:#A41F13; color:#ffffff;">
                                <tr>
                                    <th>No<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search No"></th>
                                    <th>Nama Guru<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search Nama"></th>
                                    <th>Nip<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search Nip"></th>
                                    <th>Jenis Kelamin<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search Jenis Kelamin"></th>
                                    <th>Tanggal Lahir<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search Tanggal Lahir"></th>      
                                    <?php if (session()->get('level') == 1 || session()->get('level') == 2 || session()->get('level') == 3 || session()->get('level') == 4) { ?>
                                        <th>Aksi</th>
                                    <?php } ?>
                                </tr>
                            </thead>
                            <tbody> 
                                <?php
                                $ms = 1;
                                foreach ($guru as $key => $value) {
                                ?>
                                    <tr style="background-color: white;" onmouseover="this.style.backgroundColor='darkwhite'; this.style.color='black';" onmouseout="this.style.backgroundColor='white'; this.style.color='';">
                                        <td><?= $ms++ ?></td>
                                        <td><?= $value->nama_guru ?></td>
                                        <td><?= $value->nip ?></td>
                                        <td><?= $value->jenis_kelamin ?></td>
                                        <td><?= $value->tanggal_lahir ?></td>
                                        <?php if (session()->get('level') == 1 || session()->get('level') == 2 || session()->get('level') == 3 || session()->get('level') == 4) { ?>
                                            <td>
                                                <a href="<?= base_url('/editguru/' . $value->id_guru) ?>" class="btn btn-warning btn-sm" style="background-color:#edb047; border:none;">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <a class="btn btn-danger btn-sm delete-btn" href="<?= base_url('deleteguru/' . $value->id_guru) ?>" style="background-color:#8F7A6E; border:none;" onclick="return confirm('Are you sure?');">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </td>
                                        <?php } ?>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>



                    <!-- pengaduan Table -->
                    <div class="tab-pane fade " id="pengaduan-table" role="tabpanel">
                        <a href="<?= base_url('/pengaduan') ?>" class="btn btn-success mb-3" style="align-self: flex-start; background-color:#292F36; border:none;">
                            <i class="fa fa-level-plus me-1"></i> + Tambah Pengaduan
                        </a>    
                        <table id="pengaduanTable" class="table table-hover datatable" style="background-color: #ffffff; border-radius: 10px; overflow: hidden;">
                            <thead style="background-color:#A41F13; color:#ffffff;">
                                <tr>
                                    <th>No<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search No"></th>
                                    <th>Nama Pelapor<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search Nama Pelapor"></th>
                                    <th>Judul<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search Judul"></th>
                                    <th>Lokasi<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search Lokasi"></th>
                                    <th>Tanggal<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search Tanggal"></th>
                                    <th>Status<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search Status"></th>
                                    <th>Anonim<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search Anonim"></th>
                                    <?php if (session()->get('level') == 1 || session()->get('level') == 2 || session()->get('level') == 3 || session()->get('level') == 4) { ?>
                                        <th>Aksi</th>
                                    <?php } ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $ms = 1;
                                foreach ($pengaduan as $key => $value) {
                                ?>
                                    <tr style="background-color: white;" onmouseover="this.style.backgroundColor='darkwhite'; this.style.color='black';" onmouseout="this.style.backgroundColor='white'; this.style.color='';">
                                        <td><?= $ms++ ?></td>
                                        <td>
                                            <?php if ($value->anonim == 'ya'): ?>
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
                                                if ($value->status == 'menunggu') echo 'warning';
                                                elseif ($value->status == 'diproses') echo 'info';
                                                elseif ($value->status == 'selesai') echo 'success';
                                                else echo 'danger';
                                            ?>">
                                                <?= ucfirst($value->status) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?php echo ($value->anonim == 'ya') ? 'secondary' : 'primary'; ?>">
                                                <?= ucfirst($value->anonim) ?>
                                            </span>
                                        </td>
                                        <?php if (session()->get('level') == 1 || session()->get('level') == 2 || session()->get('level') == 3 || session()->get('level') == 4) { ?>
                                            <td>
                                                <a href="<?= base_url('/pengaduan/editview/' . $value->id_pengaduan) ?>" class="btn btn-warning btn-sm" style="background-color:#edb047; border:none;">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <a class="btn btn-danger btn-sm delete-btn" href="<?= base_url('hapusaduan/' . $value->id_pengaduan) ?>" style="background-color:#8F7A6E; border:none;" onclick="return confirm('Are you sure?');">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </td>
                                        <?php } ?>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>




                </div>
            </div>
        </div>
</section>

</main>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="<?= base_url('js/bootstrap.bundle.min.js'); ?>"></script>

<script>
$(document).ready(function () {

    function initDataTable(tableId) {
        var table = $(tableId).DataTable({
            pageLength: 5,
            lengthMenu: [5, 10, 25, 50],
            ordering: true,
            searching: true
        });

        // Column search
        $(tableId + ' thead th').each(function (index) {
            var title = $(this).text().trim();
            if (title !== 'Aksi') {
                $(this).html(
                    title +
                    '<br><input type="text" class="form-control form-control-sm column-search" placeholder="Search ' +
                    title +
                    '" />'
                );
            }
        });

        table.columns().every(function () {
            var that = this;
            $('input', this.header()).on('keyup change', function () {
                if (that.search() !== this.value) {
                    that.search(this.value).draw();
                }
            });
        });
    }

    // INIT ALL TABLES
    initDataTable('#userTable');
    initDataTable('#levelTable');
    initDataTable('#siswaTable');
    initDataTable('#kelasTable');
    initDataTable('#jurusanTable');
    initDataTable('#rombelTable');
    initDataTable('#guruTable');
    initDataTable('#pengaduanTable');

});
</script>


</body>

</html>