<?php
$kategoriRows = [
    [
        'no' => 1,
        'nama' => 'Akademik',
        'deskripsi' => 'Keluhan terkait perkuliahan dan kurikulum',
        'total' => 124,
        'status' => 'Aktif',
    ],
    [
        'no' => 2,
        'nama' => 'Teknologi Informasi',
        'deskripsi' => 'Masalah sistem informasi dan jaringan',
        'total' => 85,
        'status' => 'Aktif',
    ],
    [
        'no' => 3,
        'nama' => 'Fasilitas',
        'deskripsi' => 'Kerusakan gedung atau sarana prasarana',
        'total' => 210,
        'status' => 'Aktif',
    ],
    [
        'no' => 4,
        'nama' => 'Pelayanan',
        'deskripsi' => 'Keluhan terkait layanan staf',
        'total' => 45,
        'status' => 'Aktif',
    ],
    [
        'no' => 5,
        'nama' => 'Keamanan',
        'deskripsi' => 'Masalah keamanan di area kampus',
        'total' => 32,
        'status' => 'Aktif',
    ],
    [
        'no' => 6,
        'nama' => 'Lainnya',
        'deskripsi' => 'Keluhan lainnya tidak termasuk kategori',
        'total' => 2,
        'status' => 'Aktif',
    ],
];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kategori - SIMONA</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/admin-category.css') ?>">
</head>

<body>

    <div class="admin-layout">

        <aside class="sidebar">
            <div>
                <a href="<?= base_url('dashboard-admin') ?>" class="sidebar-logo">
                    <img src="<?= base_url('assets/img/logo-simona.png') ?>" alt="Logo SIMONA">
                </a>

                <nav class="sidebar-menu">
                    <a href="<?= base_url('dashboard-admin') ?>" class="sidebar-link">
                        <img src="<?= base_url('assets/icons/icon-dashboard-black.svg') ?>" alt="" class="sidebar-icon">
                        <span>Dashboard</span>
                    </a>

                    <a href="<?= base_url('admin/semua-aduan') ?>" class="sidebar-link">
                        <img src="<?= base_url('assets/icons/icon-list.svg') ?>" alt="" class="sidebar-icon">
                        <span>Semua Aduan</span>
                    </a>

                    <a href="<?= base_url('admin/pending') ?>" class="sidebar-link">
                        <img src="<?= base_url('assets/icons/icon-pending.svg') ?>" alt="" class="sidebar-icon">
                        <span>Pending</span>
                    </a>

                    <a href="<?= base_url('admin/diproses') ?>" class="sidebar-link">
                        <img src="<?= base_url('assets/icons/icon-process.svg') ?>" alt="" class="sidebar-icon">
                        <span>Diproses</span>
                    </a>

                    <a href="<?= base_url('admin/selesai') ?>" class="sidebar-link">
                        <img src="<?= base_url('assets/icons/icon-done.svg') ?>" alt="" class="sidebar-icon">
                        <span>Selesai</span>
                    </a>

                    <a href="<?= base_url('admin/ditolak') ?>" class="sidebar-link">
                        <img src="<?= base_url('assets/icons/icon-rejected.svg') ?>" alt="" class="sidebar-icon">
                        <span>Ditolak</span>
                    </a>

                    <p class="sidebar-section-title">Analytics</p>

                    <a href="<?= base_url('admin/laporan') ?>" class="sidebar-link">
                        <img src="<?= base_url('assets/icons/icon-report.svg') ?>" alt="" class="sidebar-icon">
                        <span>Laporan</span>
                    </a>

                    <a href="<?= base_url('admin/kategori') ?>" class="sidebar-link active">
                        <img src="<?= base_url('assets/icons/icon-category-blue.svg') ?>" alt="" class="sidebar-icon">
                        <span>Kategori</span>
                    </a>
                </nav>
            </div>

            <div class="sidebar-bottom">
                <a href="<?= base_url('/') ?>" class="sidebar-link logout-link">
                    <img src="<?= base_url('assets/icons/icon-logout.svg') ?>" alt="" class="sidebar-icon">
                    <span>Logout</span>
                </a>
            </div>
        </aside>

        <main class="main-content">

            <header class="topbar">
                <h1>Manajemen Kategori</h1>

                <div class="admin-profile">
                    <div class="admin-profile-text">
                        <strong>Administrator</strong>
                        <span>super_admin</span>
                    </div>

                    <img src="<?= base_url('assets/img/admin-avatar.png') ?>" alt="Admin" class="admin-avatar">
                </div>
            </header>

            <section class="category-content">

                <div class="category-card">
                    <div class="category-header">
                        <div class="category-title">
                            <h2>Daftar Kategori</h2>
                            <span id="categoryTotal"><?= count($kategoriRows) ?> Total</span>
                        </div>

                        <button type="button" class="btn-add-category" id="openCategoryModal">
                            <img src="<?= base_url('assets/icons/icon-plus.svg') ?>" alt="">
                            <span>Tambah</span>
                        </button>
                    </div>

                    <div class="table-wrapper">
                        <table class="category-table" id="categoryTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Kategori</th>
                                    <th>Deskripsi</th>
                                    <th>Total Aduan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody id="categoryTableBody">
                                <?php foreach ($kategoriRows as $row): ?>
                                    <tr>
                                        <td class="category-no"><?= esc($row['no']) ?></td>

                                        <td>
                                            <strong class="category-name">
                                                <?= esc($row['nama']) ?>
                                            </strong>
                                        </td>

                                        <td class="category-desc">
                                            <?= esc($row['deskripsi']) ?>
                                        </td>

                                        <td class="category-total">
                                            <?= esc($row['total']) ?>
                                        </td>

                                        <td>
                                            <span class="status-badge">
                                                <?= esc($row['status']) ?>
                                            </span>
                                        </td>

                                        <td>
                                            <div class="action-group">
                                                <button type="button" class="action-btn edit-category-btn" title="Edit Kategori">
                                                    <img src="<?= base_url('assets/icons/icon-edit.svg') ?>" alt="Edit">
                                                </button>

                                                <button type="button" class="action-btn delete-category-btn" title="Hapus Kategori">
                                                    <img src="<?= base_url('assets/icons/icon-trash.svg') ?>" alt="Hapus">
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="pagination-area">
                        <p id="paginationInfo">Showing 1–<?= count($kategoriRows) ?> of <?= count($kategoriRows) ?></p>

                        <div class="pagination">
                            <button type="button" class="page-btn">‹</button>
                            <button type="button" class="page-number active">1</button>
                            <button type="button" class="page-number">2</button>
                            <button type="button" class="page-number">3</button>
                            <button type="button" class="page-btn">›</button>
                        </div>
                    </div>
                </div>

            </section>

        </main>

    </div>

    <div class="modal-overlay" id="categoryModal">
        <div class="modal-card">
            <div class="modal-header">
                <div class="modal-title">
                    <img src="<?= base_url('assets/icons/icon-plus-circle.svg') ?>" alt="">
                    <h2 id="modalTitle">Tambah Kategori</h2>
                </div>

                <button type="button" class="modal-close" id="closeCategoryModal">
                    <img src="<?= base_url('assets/icons/icon-close-gray.svg') ?>" alt="Tutup">
                </button>
            </div>

            <form action="#" method="post" class="modal-form" id="categoryForm">
                <input type="hidden" id="editRowIndex">

                <div class="modal-body">
                    <div class="form-group">
                        <label for="nama_kategori">
                            Nama Kategori <span>*</span>
                        </label>

                        <input type="text" id="nama_kategori" name="nama_kategori" required>
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">
                            Deskripsi
                        </label>

                        <textarea id="deskripsi" name="deskripsi"></textarea>
                    </div>

                    <label class="checkbox-group">
                        <input type="checkbox" id="status_kategori" name="status" checked>
                        <span>Aktif</span>
                    </label>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" id="cancelCategoryModal">
                        Batal
                    </button>

                    <button type="submit" class="btn-save">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const categoryModal = document.getElementById('categoryModal');
        const openCategoryModal = document.getElementById('openCategoryModal');
        const closeCategoryModal = document.getElementById('closeCategoryModal');
        const cancelCategoryModal = document.getElementById('cancelCategoryModal');
        const categoryForm = document.getElementById('categoryForm');

        const modalTitle = document.getElementById('modalTitle');
        const editRowIndex = document.getElementById('editRowIndex');
        const namaKategoriInput = document.getElementById('nama_kategori');
        const deskripsiInput = document.getElementById('deskripsi');
        const statusKategoriInput = document.getElementById('status_kategori');

        const categoryTableBody = document.getElementById('categoryTableBody');
        const categoryTotal = document.getElementById('categoryTotal');
        const paginationInfo = document.getElementById('paginationInfo');

        function openModal(mode = 'add', row = null) {
            categoryModal.classList.add('show');

            if (mode === 'add') {
                modalTitle.innerText = 'Tambah Kategori';
                editRowIndex.value = '';
                namaKategoriInput.value = '';
                deskripsiInput.value = '';
                statusKategoriInput.checked = true;
                namaKategoriInput.focus();
                return;
            }

            modalTitle.innerText = 'Edit Kategori';
            editRowIndex.value = row.rowIndex;
            namaKategoriInput.value = row.querySelector('.category-name').innerText.trim();
            deskripsiInput.value = row.querySelector('.category-desc').innerText.trim();

            const statusText = row.querySelector('.status-badge').innerText.trim();
            statusKategoriInput.checked = statusText === 'Aktif';

            namaKategoriInput.focus();
        }

        function closeModal() {
            categoryModal.classList.remove('show');
            categoryForm.reset();
            editRowIndex.value = '';
        }

        function updateNumbering() {
            const rows = categoryTableBody.querySelectorAll('tr');

            rows.forEach((row, index) => {
                row.querySelector('.category-no').innerText = index + 1;
            });

            const total = rows.length;
            categoryTotal.innerText = total + ' Total';
            paginationInfo.innerText = total > 0 ? `Showing 1–${total} of ${total}` : 'Showing 0 of 0';
        }

        function createCategoryRow(nama, deskripsi, status) {
            const row = document.createElement('tr');

            row.innerHTML = `
                <td class="category-no"></td>

                <td>
                    <strong class="category-name">${nama}</strong>
                </td>

                <td class="category-desc">
                    ${deskripsi}
                </td>

                <td class="category-total">
                    0
                </td>

                <td>
                    <span class="status-badge ${status === 'Tidak Aktif' ? 'status-inactive' : ''}">
                        ${status}
                    </span>
                </td>

                <td>
                    <div class="action-group">
                        <button type="button" class="action-btn edit-category-btn" title="Edit Kategori">
                            <img src="<?= base_url('assets/icons/icon-edit.svg') ?>" alt="Edit">
                        </button>

                        <button type="button" class="action-btn delete-category-btn" title="Hapus Kategori">
                            <img src="<?= base_url('assets/icons/icon-trash.svg') ?>" alt="Hapus">
                        </button>
                    </div>
                </td>
            `;

            return row;
        }

        openCategoryModal.addEventListener('click', function () {
            openModal('add');
        });

        closeCategoryModal.addEventListener('click', closeModal);
        cancelCategoryModal.addEventListener('click', closeModal);

        categoryModal.addEventListener('click', function (event) {
            if (event.target === categoryModal) {
                closeModal();
            }
        });

        categoryTableBody.addEventListener('click', function (event) {
            const editButton = event.target.closest('.edit-category-btn');
            const deleteButton = event.target.closest('.delete-category-btn');

            if (editButton) {
                const row = editButton.closest('tr');
                openModal('edit', row);
                return;
            }

            if (deleteButton) {
                const row = deleteButton.closest('tr');
                const categoryName = row.querySelector('.category-name').innerText.trim();

                const confirmDelete = confirm(`Hapus kategori "${categoryName}"?`);

                if (confirmDelete) {
                    row.remove();
                    updateNumbering();
                }
            }
        });

        categoryForm.addEventListener('submit', function (event) {
            event.preventDefault();

            const nama = namaKategoriInput.value.trim();
            const deskripsi = deskripsiInput.value.trim();
            const status = statusKategoriInput.checked ? 'Aktif' : 'Tidak Aktif';

            if (nama === '') {
                namaKategoriInput.focus();
                return;
            }

            const selectedRowIndex = editRowIndex.value;

            if (selectedRowIndex === '') {
                const newRow = createCategoryRow(nama, deskripsi || '-', status);
                categoryTableBody.appendChild(newRow);
                updateNumbering();
                closeModal();
                return;
            }

            const rows = categoryTableBody.querySelectorAll('tr');
            const row = rows[selectedRowIndex - 1];

            row.querySelector('.category-name').innerText = nama;
            row.querySelector('.category-desc').innerText = deskripsi || '-';

            const statusBadge = row.querySelector('.status-badge');
            statusBadge.innerText = status;

            if (status === 'Tidak Aktif') {
                statusBadge.classList.add('status-inactive');
            } else {
                statusBadge.classList.remove('status-inactive');
            }

            closeModal();
        });
    </script>

</body>

</html>