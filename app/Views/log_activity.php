<section class="d-flex align-items-center justify-content-center pb-5" style="padding-top: 100px; background-color:#E0DBD8;">
    <div class="container">
        <div class="col-lg-12 col-12 mt-5 mb-4 mb-lg-4">
            <div class="custom-block d-flex flex-column" style="background-color:#FAF5F1; border-radius:16px; box-shadow:0 4px 10px rgba(0,0,0,0.1); padding: 2rem;">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 style="color: #292F36; font-weight: bold;">Activity Logs</h3>
                    <p class="text-subtitle text-muted mb-0">Riwayat aktivitas pengguna sistem</p>
                </div>

                <?php if (empty($logs)): ?>
                    <div class="alert alert-info" style="background-color: #E8F4F8; border: 1px solid #B8D4E3; color: #2C5282; border-radius: 8px;">
                        <i class="bi bi-info-circle"></i> Tidak ada data aktivitas yang ditemukan.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover" id="dataTable" width="100%" cellspacing="0" style="background-color: white; border-radius: 8px; overflow: hidden;">
                            <thead style="background-color: #8F7A6E; color: white;">
                                <tr>
                                    <th style="border: none; padding: 1rem; font-weight: 600;">Tanggal & Waktu</th>
                                    <th style="border: none; padding: 1rem; font-weight: 600;">Username</th>
                                    <th style="border: none; padding: 1rem; font-weight: 600;">Level</th>
                                    <th style="border: none; padding: 1rem; font-weight: 600;">Aktivitas</th>
                                    <th style="border: none; padding: 1rem; font-weight: 600;">IP Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($logs as $log): ?>
                                    <tr style="border-bottom: 1px solid #E0DBD8;">
                                        <td style="padding: 1rem; vertical-align: middle;">
                                            <div style="color: #292F36; font-size: 0.9rem;">
                                                <?= date('d M Y H:i:s', strtotime($log->happens_at)) ?>
                                            </div>
                                        </td>
                                        <td style="padding: 1rem; vertical-align: middle;">
                                            <div style="color: #292F36; font-weight: 500;">
                                                <?= esc($log->username) ?>
                                            </div>
                                        </td>
                                        <td style="padding: 1rem; vertical-align: middle;">
                                            <span class="badge" style="
                                                <?php 
                                                switch($log->nama_level) {
                                                    case 'Admin': 
                                                        echo 'background-color: #A41F13; color: white;'; 
                                                        break;
                                                    case 'Guru': 
                                                        echo 'background-color: #8F7A6E; color: white;'; 
                                                        break;
                                                    case 'Siswa': 
                                                        echo 'background-color: #6B8E7F; color: white;'; 
                                                        break;
                                                    default: 
                                                        echo 'background-color: #E0DBD8; color: #292F36;';
                                                }
                                                ?>
                                                padding: 0.4rem 0.8rem; border-radius: 6px; font-size: 0.8rem; font-weight: 500;">
                                                <?= esc($log->nama_level) ?>
                                            </span>
                                        </td>
                                        <td style="padding: 1rem; vertical-align: middle;">
                                            <div style="color: #292F36; font-size: 0.9rem;">
                                                <?= esc($log->what_happen) ?>
                                            </div>
                                        </td>
                                        <td style="padding: 1rem; vertical-align: middle;">
                                            <code style="background-color: #E0DBD8; color: #292F36; padding: 0.3rem 0.6rem; border-radius: 4px; font-size: 0.8rem;">
                                                <?= esc($log->ip_address) ?>
                                            </code>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

                <?php if (isset($pagination) && $pagination['total'] > 0): ?>
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div class="text-muted">
                            Menampilkan <?= ($pagination['current_page'] - 1) * $pagination['per_page'] + 1 ?> 
                            sampai <?= min($pagination['current_page'] * $pagination['per_page'], $pagination['total']) ?> 
                            dari <?= $pagination['total'] ?> data
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
                                <?php if ($pagination['current_page'] > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?= $pagination['current_page'] - 1 ?>&per_page=<?= $pagination['per_page'] ?>" tabindex="-1">
                                            <i class="bi bi-chevron-left"></i> Sebelumnya
                                        </a>
                                    </li>
                                <?php endif; ?>
                                
                                <?php
                                $startPage = max(1, $pagination['current_page'] - 2);
                                $endPage = min($pagination['last_page'], $pagination['current_page'] + 2);
                                
                                if ($startPage > 1) {
                                    echo '<li class="page-item"><a class="page-link" href="?page=1&per_page=' . $pagination['per_page'] . '">1</a></li>';
                                    if ($startPage > 2) {
                                        echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                    }
                                }
                                
                                for ($i = $startPage; $i <= $endPage; $i++):
                                ?>
                                    <li class="page-item <?= $i == $pagination['current_page'] ? 'active' : '' ?>">
                                        <a class="page-link" href="?page=<?= $i ?>&per_page=<?= $pagination['per_page'] ?>"><?= $i ?></a>
                                    </li>
                                <?php endfor; ?>
                                
                                <?php
                                if ($endPage < $pagination['last_page']) {
                                    if ($endPage < $pagination['last_page'] - 1) {
                                        echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                    }
                                    echo '<li class="page-item"><a class="page-link" href="?page=' . $pagination['last_page'] . '&per_page=' . $pagination['per_page'] . '">' . $pagination['last_page'] . '</a></li>';
                                }
                                ?>
                                
                                <?php if ($pagination['current_page'] < $pagination['last_page']): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?= $pagination['current_page'] + 1 ?>&per_page=<?= $pagination['per_page'] ?>">
                                            Selanjutnya <i class="bi bi-chevron-right"></i>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <label class="form-label mb-0 me-2">Tampilkan:</label>
                                <select class="form-select form-select-sm" style="width: auto;" onchange="window.location.href='?page=1&per_page='+this.value">
                                    <option value="10" <?= $pagination['per_page'] == 10 ? 'selected' : '' ?>>10</option>
                                    <option value="25" <?= $pagination['per_page'] == 25 ? 'selected' : '' ?>>25</option>
                                    <option value="50" <?= $pagination['per_page'] == 50 ? 'selected' : '' ?>>50</option>
                                    <option value="100" <?= $pagination['per_page'] == 100 ? 'selected' : '' ?>>100</option>
                                </select>
                                <span class="ms-2 text-muted">data per halaman</span>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>

<script>
$(document).ready(function() {
    // DataTables disabled since we're using server-side pagination
    // $('#dataTable').DataTable({
    //     responsive: true,
    //     pageLength: 25,
    //     order: [[0, 'desc']],
    //     language: {
    //         search: "Cari:",
    //         lengthMenu: "Tampilkan _MENU_ data per halaman",
    //         zeroRecords: "Tidak ada data yang ditemukan",
    //         info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
    //         infoEmpty: "Tidak ada data yang tersedia",
    //         infoFiltered: "(difilter dari _MAX_ total data)",
    //         paginate: {
    //             first: "Pertama",
    //             last: "Terakhir",
    //             next: "Selanjutnya",
    //             previous: "Sebelumnya"
    //         }
    //     }
    // });
});
</script>
