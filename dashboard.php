<?php
include "koneksi.php";
include 'auth.php';
$id_user = $_SESSION['id_user'];
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Galeri Foto - My Kisah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="tooplate-winter-gallery.css?v=<?= time(); ?>">
    <style>
        *, *::before, *::after {
            text-decoration: none !important;
            text-decoration-line: none !important;
        }
        a, a:link, a:visited, a:hover, a:active, a:focus,
        a *, a:hover *, a:focus *,
        .logo, .logo *, .user-dropdown-btn, .user-dropdown-btn *,
        .user-dropdown-item, .user-dropdown-item *, .btn, .btn * {
            text-decoration: none !important;
            text-decoration-line: none !important;
            border-bottom: none !important;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="nav-container">
            <a href="index.php" class="logo text-decoration-none" style="text-decoration: none !important;">
                <svg class="logo-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M12 2v20M2 12h20M6 6l12 12M6 18L18 6"/>
                    <circle cx="12" cy="12" r="2"/>
                    <circle cx="12" cy="2" r="1.5"/>
                    <circle cx="12" cy="22" r="1.5"/>
                    <circle cx="2" cy="12" r="1.5"/>
                    <circle cx="22" cy="12" r="1.5"/>
                    <circle cx="6" cy="6" r="1.5"/>
                    <circle cx="18" cy="18" r="1.5"/>
                    <circle cx="6" cy="18" r="1.5"/>
                    <circle cx="18" cy="6" r="1.5"/>
                </svg>
                My Mine
            </a>

            <!-- User Dropdown Menu -->
            <div class="dropdown user-dropdown">
                <a href="#" class="user-dropdown-btn text-decoration-none" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false" role="button" style="background: transparent !important; border: none !important; outline: none !important; box-shadow: none !important; text-decoration: none !important;">
                    <?= htmlspecialchars($username); ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end user-dropdown-menu shadow" aria-labelledby="userDropdown">
                    <li>
                        <button type="button" class="dropdown-item user-dropdown-item text-decoration-none" data-bs-toggle="modal" data-bs-target="#AddList" style="text-decoration: none !important;">
                            <i class="bi bi-plus-circle text-primary"></i>
                            <span>Tambah Foto</span>
                        </button>
                    </li>
                    <li>
                        <a class="dropdown-item user-dropdown-item active bg-light text-decoration-none" href="dashboard.php" style="text-decoration: none !important;">
                            <i class="bi bi-pencil-square text-success"></i>
                            <span class="fw-semibold">Edit Foto</span>
                        </a>
                    </li>
                    <li>
                        <button type="button" class="dropdown-item user-dropdown-item text-decoration-none" data-bs-toggle="modal" data-bs-target="#UbahAkun">
                            <i class="bi bi-person-gear text-warning"></i>
                            <span>Ubah Username & Password</span>
                        </button>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <button type="button" class="dropdown-item user-dropdown-item text-danger text-decoration-none" data-bs-toggle="modal" data-bs-target="#Logout">
                            <i class="bi bi-box-arrow-right text-danger"></i>
                            <span>Logout</span>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main class="page-wrapper">
        <div class="container py-4">
            
            <?php if(isset($_GET['status']) && $_GET['status'] === 'akun_updated'): ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm text-center mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> Username / Password berhasil diperbarui!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Header Action Bar -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
                <div>
                    <h2 class="fw-bold mb-1" style="font-family: var(--font-serif); color: var(--color-charcoal); font-size: 2.2rem;">Kelola Koleksi Foto</h2>
                    <p class="text-muted mb-0 small">Lihat, ubah detail, atau hapus foto dari galeri akunmu.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="index.php" class="btn btn-winter-cancel d-flex align-items-center gap-2 text-decoration-none">
                        <i class="bi bi-arrow-left"></i>
                        <span>Ke Halaman Galeri</span>
                    </a>
                    <button type="button" class="btn btn-winter-blue d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#AddList">
                        <i class="bi bi-plus-lg"></i>
                        <span>Tambah Foto Baru</span>
                    </button>
                </div>
            </div>

            <!-- Table Card -->
            <div class="card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden; background: rgba(255,255,255,0.92); border: 1px solid rgba(123,168,189,0.2);">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr class="text-secondary small text-uppercase">
                                    <th class="ps-4 py-3" style="width: 5%;">No</th>
                                    <th class="py-3" style="width: 15%;">Foto</th>
                                    <th class="py-3" style="width: 25%;">Nama Karakter / Judul</th>
                                    <th class="py-3" style="width: 25%;">Komentar / Cerita</th>
                                    <th class="py-3" style="width: 10%;">Favorit</th>
                                    <th class="pe-4 py-3 text-end" style="width: 20%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT * FROM karakter WHERE id_user='$id_user' ORDER BY id DESC";
                                $result = $con->query($sql);
                                $no = 1;

                                if ($result && $result->num_rows > 0) {
                                    while($row = $result->fetch_assoc()) {
                                        ?>                          
                                        <tr>
                                            <td class="ps-4 fw-bold text-muted"><?= $no++; ?></td>
                                            <td>
                                                <div style="width: 60px; height: 60px; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
                                                    <img src="Images/<?= htmlspecialchars($row['gambar_cover']); ?>" alt="<?= htmlspecialchars($row['nama']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                                </div>
                                            </td>
                                            <td>
                                                <span class="fw-semibold text-dark"><?= htmlspecialchars($row['nama']); ?></span>
                                            </td>                          
                                            <td>
                                                <span class="text-muted small"><?= nl2br(htmlspecialchars($row['komentar'])); ?></span>
                                            </td>
                                            <td>
                                                <form action="proses_karakter.php" method="POST">
                                                    <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                                    <input type="hidden" name="redirect_to" value="dashboard.php">
                                                    <button type="submit" name="toggleFavorite" class="btn btn-sm border-0" style="background: transparent;">
                                                        <i class="bi bi-star<?= $row['is_favorite'] ? '-fill text-warning' : '' ?>" style="font-size: 1.2rem;"></i>
                                                    </button>
                                                </form>
                                            </td>
                                            <td class="pe-4 text-end">
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-sm btn-outline-primary border-0" data-bs-toggle="modal" data-bs-target="#EditList<?= $row['id']; ?>">
                                                        <i class="bi bi-pencil me-1"></i> Edit
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger border-0" data-bs-toggle="modal" data-bs-target="#HapusList<?= $row['id']; ?>">
                                                        <i class="bi bi-trash me-1"></i> Hapus
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>                      

                                        <!-- Modal Edit Foto -->
                                        <div class="modal fade" id="EditList<?= $row['id']; ?>" tabindex="-1" aria-labelledby="EditModalLabel<?= $row['id']; ?>" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content winter-modal">
                                                    <div class="modal-header border-0 pb-0">
                                                        <h5 class="modal-title winter-title" id="EditModalLabel<?= $row['id']; ?>">Edit Detail Foto</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body pt-3">               
                                                        <form action="proses_karakter.php" method="POST">
                                                            <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                                            <input type="hidden" name="redirect_to" value="dashboard.php">
                                                            
                                                            <div class="form-group mb-3">
                                                                <label class="form-label winter-label">Nama Karakter / Judul</label>
                                                                <input type="text" name="nama" value="<?= htmlspecialchars($row['nama']); ?>" class="form-control winter-input" required>
                                                            </div>
                                                        
                                                            <div class="form-group mb-4">
                                                                <label class="form-label winter-label">Komentar / Cerita</label>
                                                                <textarea name="komentar" rows="4" class="form-control winter-input" required><?= htmlspecialchars($row['komentar']); ?></textarea>
                                                            </div>
                                        
                                                            <div class="d-flex justify-content-end gap-2">
                                                                <button type="button" class="btn btn-winter-cancel" data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" name="editList" class="btn btn-winter-blue">Simpan Perubahan</button>
                                                            </div>
                                                        </form>              
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
            
                                        <!-- Modal Hapus Foto -->
                                        <div class="modal fade" id="HapusList<?= $row['id']; ?>" tabindex="-1" aria-labelledby="HapusModalLabel<?= $row['id']; ?>" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content winter-modal">
                                                    <div class="modal-header border-0 pb-0">
                                                        <h5 class="modal-title winter-title text-danger" id="HapusModalLabel<?= $row['id']; ?>">Hapus Foto</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body text-center py-4">
                                                        <div style="width: 80px; height: 80px; margin: 0 auto 15px; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.15);">
                                                            <img src="Images/<?= htmlspecialchars($row['gambar_cover']); ?>" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                                                        </div>
                                                        <p class="mb-1">Yakin ingin menghapus foto <b>"<?= htmlspecialchars($row['nama']); ?>"</b>?</p>
                                                        <small class="text-muted">Foto ini akan dihapus secara permanen dari server.</small>
                                                    </div>
                                                    <div class="modal-footer border-0 justify-content-center">
                                                        <form action="proses_karakter.php" method="POST">
                                                            <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                                            <input type="hidden" name="redirect_to" value="dashboard.php">
                                                            <button type="button" class="btn btn-winter-cancel px-4 me-2" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" name="hapusList" class="btn btn-danger px-4" style="border-radius: 10px;">Ya, Hapus</button>   
                                                        </form>                                                                                               
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                    }
                                } else {
                                    ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                                            <p class="mt-2 text-muted mb-3">Belum ada data foto dalam daftar.</p>
                                            <button type="button" class="btn btn-winter-blue btn-sm" data-bs-toggle="modal" data-bs-target="#AddList">
                                                <i class="bi bi-plus-lg me-1"></i> Tambah Foto Sekarang
                                            </button>
                                        </td>
                                    </tr>
                                    <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- Modal Tambah Foto -->
    <div class="modal fade" id="AddList" tabindex="-1" aria-labelledby="AddListModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content winter-modal">
                <div class="modal-header border-0 pb-0">
                    <h4 class="modal-title winter-title" id="AddListModalLabel">Tambah Foto Baru</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-3">               
                    <form action="proses_karakter.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="redirect_to" value="dashboard.php">
                        
                        <div class="form-group mb-3">
                            <label class="form-label winter-label">Nama Karakter / Judul</label>
                            <input type="text" name="namakarakter" class="form-control winter-input" placeholder="Masukkan nama..." required>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label winter-label">Komentar / Cerita</label>
                            <textarea name="komentar" rows="4" class="form-control winter-input" placeholder="Tuliskan cerita atau komentarmu..." required></textarea>
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label winter-label">File Gambar</label>
                            <input type="file" name="image" class="form-control winter-input" required accept=".jpg,.jpeg,.png,.webp">
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-winter-cancel" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" name="addList" class="btn btn-winter-blue">Simpan Foto</button>
                        </div>
                    </form>           
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Ubah Username & Password -->
    <div class="modal fade" id="UbahAkun" tabindex="-1" aria-labelledby="UbahAkunModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content winter-modal">
                <div class="modal-header border-0 pb-0">
                    <h4 class="modal-title winter-title" id="UbahAkunModalLabel">Ubah Username & Password</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-3">               
                    <form action="proses_karakter.php" method="POST">
                        <input type="hidden" name="redirect_to" value="dashboard.php">
                        
                        <div class="form-group mb-3">
                            <label class="form-label winter-label">Username Baru</label>
                            <input type="text" name="username" class="form-control winter-input" value="<?= htmlspecialchars($username); ?>" required>
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label winter-label">Password Baru</label>
                            <input type="password" name="password" class="form-control winter-input" placeholder="Kosongkan jika tidak ingin mengganti password">
                            <small class="text-muted" style="font-size: 0.82rem;">Biarkan kosong jika hanya ingin mengubah username saja.</small>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-winter-cancel" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" name="ubahAkun" class="btn btn-winter-blue">Simpan Perubahan</button>
                        </div>
                    </form>           
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Logout -->
    <div class="modal fade" id="Logout" tabindex="-1" aria-labelledby="LogoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content winter-modal">
                <div class="modal-header border-0">
                    <h5 class="modal-title winter-title" id="LogoutModalLabel">Konfirmasi Logout</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center py-3">
                    <i class="bi bi-box-arrow-right text-danger" style="font-size: 3rem;"></i>
                    <h5 class="mt-3" style="font-family: var(--font-serif); font-size: 1.4rem;">Apakah kamu yakin ingin keluar?</h5>
                </div>
                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn btn-winter-cancel px-4" data-bs-dismiss="modal">Batal</button>
                    <a href="logout.php" class="btn btn-danger px-4" style="border-radius: 10px;">Ya, Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p style="color:white">© 2026 My Mine • Designed by <a style="color:white" rel="nofollow" href="https://www.instagram.com/robi_ramadan24/" target="_blank">Robi</a></p>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="tooplate-winter-scripts.js"></script>
    <script>
        // Force remove any browser link underline
        function enforceNoUnderlines() {
            document.querySelectorAll('a, a *, button, span, .logo, .user-dropdown-btn, .user-dropdown-item, .btn').forEach(function(el) {
                el.style.setProperty('text-decoration', 'none', 'important');
                el.style.setProperty('text-decoration-line', 'none', 'important');
                el.style.setProperty('border-bottom', 'none', 'important');
            });
        }
        document.addEventListener('DOMContentLoaded', enforceNoUnderlines);
        window.addEventListener('load', enforceNoUnderlines);
        enforceNoUnderlines();
    </script>
</body>
</html>