<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Login::login');
$routes->get('/signin', 'Login::signin');
$routes->post('/login', 'Login::aksi_login');
$routes->get('/home', 'Home::index');
$routes->get('/tampildata', 'Home::tampildata');
$routes->get('/formdata', 'Home::formdatas');
$routes->post('/inputuser', 'User::input');
$routes->get('/edituser/(:num)', 'User::editview/$1');
$routes->post('/simpanuser', 'User::simpan');
$routes->get('/deleteuser/(:num)', 'User::hapus/$1');

$routes->post('/inputlevel', 'Level::input');
$routes->get('/editlevel/(:num)', 'Level::editview/$1');
$routes->post('/simpanlevel', 'Level::simpan');
$routes->get('/deletelevel/(:num)', 'Level::hapus/$1');

$routes->post('/inputsiswa', 'Siswa::input');
$routes->get('/editsiswa/(:num)', 'Siswa::editview/$1');
$routes->post('/simpansiswa', 'Siswa::simpan');
$routes->get('/deletesiswa/(:num)', 'Siswa::hapus/$1');

$routes->post('/inputkelas', 'Kelas::input');
$routes->get('/editkelas/(:num)', 'Kelas::editview/$1');
$routes->post('/simpankelas', 'Kelas::simpan');
$routes->get('/deletekelas/(:num)', 'Kelas::hapus/$1');

$routes->post('/inputjurusan', 'Jurusan::input');
$routes->get('/editjurusan/(:num)', 'Jurusan::editview/$1');
$routes->post('/simpanjurusan', 'Jurusan::simpan');
$routes->get('/deletejurusan/(:num)', 'Jurusan::hapus/$1');

$routes->post('/inputrombel', 'Rombel::input');
$routes->get('/editrombel/(:num)', 'Rombel::editview/$1');
$routes->post('/simpanrombel', 'Rombel::simpan');
$routes->get('/deleterombel/(:num)', 'Rombel::hapus/$1');

$routes->post('/inputguru', 'Guru::input');
$routes->get('/editguru/(:num)', 'Guru::editview/$1');
$routes->post('/simpanguru', 'Guru::simpan');
$routes->get('/deleteguru/(:num)', 'Guru::hapus/$1');

$routes->post('/inputekskul', 'Ekskul::input');
$routes->get('/editekskul/(:num)', 'Ekskul::editview/$1');
$routes->post('/simpanekskul', 'Ekskul::simpan');
$routes->get('/deleteekskul/(:num)', 'Ekskul::hapus/$1');

$routes->get('/jadwal', 'Jadwal::index');
$routes->get('/inputjadwal', 'Jadwal::formjadwal');
$routes->post('/inputjadwal', 'Jadwal::input');
$routes->get('/editjadwal/(:num)', 'Jadwal::editview/$1');
$routes->post('/simpanjadwal', 'Jadwal::simpan');
$routes->get('/deletejadwal/(:num)', 'Jadwal::hapus/$1');

$routes->get('/pengaduan', 'Pengaduan::index');
$routes->post('/pengaduan/input', 'Pengaduan::input');
$routes->get('/pengaduan/editview/(:num)', 'Pengaduan::editview/$1');
$routes->post('/simpanduan', 'Pengaduan::simpan');
$routes->get('/hapusaduan/(:num)', 'Pengaduan::hapus/$1');

$routes->get('/manage-pengaduan', 'ManagePengaduan::index');
$routes->get('/manage-pengaduan/detail/(:num)', 'ManagePengaduan::detail/$1');
$routes->get('/manage-pengaduan/edit/(:num)', 'ManagePengaduan::edit/$1');
$routes->post('/manage-pengaduan/update', 'ManagePengaduan::update');
$routes->get('/manage-pengaduan/delete/(:num)', 'ManagePengaduan::delete/$1');
$routes->get('/manage-pengaduan/approve/(:num)', 'ManagePengaduan::approve/$1');
$routes->get('/manage-pengaduan/form-tindakan/(:num)', 'ManagePengaduan::formTindakan/$1');
$routes->post('/manage-pengaduan/save-tindakan', 'ManagePengaduan::saveTindakan');
$routes->get('/manage-pengaduan/close/(:num)', 'ManagePengaduan::close/$1');

$routes->get('/hak-akses', 'HakAkses::index');
$routes->get('/hak_akses', 'HakAkses::index');
$routes->get('/hak_akses/tambah_form', 'HakAkses::tambah_form');
$routes->post('/hak_akses/aksi_tambah_form', 'HakAkses::aksi_tambah_form');
$routes->get('/hak_akses/edit_form/(:num)', 'HakAkses::edit_form/$1');
$routes->post('/hak_akses/aksi_edit_form', 'HakAkses::aksi_edit_form');
$routes->get('/hak_akses/aksi_delete_form/(:num)', 'HakAkses::aksi_delete_form/$1');
$routes->get('/hak_akses/tambah_level_permission', 'HakAkses::tambah_level_permission');
$routes->post('/hak_akses/aksi_tambah_level', 'HakAkses::aksi_tambah_level');
$routes->get('/hak_akses/edit_level_permission/(:num)', 'HakAkses::edit_level_permission/$1');
$routes->post('/hak_akses/aksi_edit_level', 'HakAkses::aksi_edit_level');
$routes->get('/hak_akses/aksi_delete_level/(:num)', 'HakAkses::aksi_delete_level/$1');
$routes->get('/hak_akses/assign_user_level', 'HakAkses::assign_user_level');
$routes->post('/hak_akses/aksi_assign_user_level', 'HakAkses::aksi_assign_user_level');
$routes->get('/hak_akses/get_permissions_by_level/(:num)', 'HakAkses::get_permissions_by_level/$1');
$routes->get('/hak_akses/get_user_level/(:num)', 'HakAkses::get_user_level/$1');
$routes->get('/hak_akses/get_form_data/(:num)', 'HakAkses::get_form_data/$1');
$routes->get('/hak_akses/get_level_data/(:num)', 'HakAkses::get_level_data/$1');
$routes->get('/hak_akses/get_all_forms', 'HakAkses::get_all_forms');

// Activity Log Routes
$routes->get('/log-activity', 'LogActivity::index');
$routes->get('/my-logs', 'LogActivity::userLogs');
$routes->get('/user-logs/(:num)', 'LogActivity::userLogs/$1');

$routes->get('logout', 'Login::logout');
