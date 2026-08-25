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
    <title>My Kisah - Galeri</title>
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
                        <a class="dropdown-item user-dropdown-item text-decoration-none" href="dashboard.php" style="text-decoration: none !important;">
                            <i class="bi bi-pencil-square text-success"></i>
                            <span>Edit Foto</span>
                        </a>
                    </li>
                    <li>
                        <button type="button" class="dropdown-item user-dropdown-item" data-bs-toggle="modal" data-bs-target="#UbahAkun">
                            <i class="bi bi-person-gear text-warning"></i>
                            <span>Ubah Username & Password</span>
                        </button>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <button type="button" class="dropdown-item user-dropdown-item text-danger" data-bs-toggle="modal" data-bs-target="#Logout">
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
        <div class="container">
            <?php if(isset($_GET['status']) && $_GET['status'] === 'akun_updated'): ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm text-center" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> Username / Password berhasil diperbarui!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
        </div>

        <!-- Search Bar Section (Between Navbar and Gallery) -->
        <div class="search-section">
            <form class="winter-search-bar" id="searchForm" onsubmit="return false;">
                <div class="search-input-wrapper">
                    <input type="text" id="searchInput" class="search-input" placeholder="Search..." autocomplete="off">
                    <button type="button" id="searchBtn" class="search-btn" aria-label="Cari Foto">
                        <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </button>
                </div>
            </form>
        </div>

        <!-- Gallery Section -->
        <section class="gallery-container center mt-2" id="gallery">
            <div class="gallery-grid" id="galleryGrid">
                <?php
                $sql = "SELECT * FROM karakter WHERE id_user='$id_user' ORDER BY is_favorite DESC, id DESC";
                $result = $con->query($sql);

                if ($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        ?>
                        <div class="gallery-item tall">
                            <img src="Images/<?php echo htmlspecialchars($row['gambar_cover']); ?>" alt="<?php echo htmlspecialchars($row['nama']); ?>">

                            <div class="gallery-overlay">
                                <h3 class="gallery-title">
                                    <?php echo htmlspecialchars($row['nama']); ?>
                                </h3>

                                <p class="gallery-category">
                                    <?php echo htmlspecialchars($row['komentar']); ?>
                                </p>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    ?>
                    <div class="col-12 text-center py-5">
                        <div class="card p-5 border-0 shadow-sm mx-auto" style="max-width: 500px; background: rgba(255,255,255,0.85); border-radius: 20px;">
                            <i class="bi bi-images text-muted" style="font-size: 3.5rem;"></i>
                            <h4 class="mt-3 text-muted" style="font-family: var(--font-serif); font-size: 1.6rem;">Belum Ada Foto</h4>
                            <p class="text-muted small">Klik nama kamu di pojok kanan atas lalu pilih <b>Tambah Foto</b> untuk mulai menambahkan koleksi.</p>
                            <button type="button" class="btn btn-winter-blue mt-2" data-bs-toggle="modal" data-bs-target="#AddList">
                                <i class="bi bi-plus-lg me-1"></i> Tambah Foto Sekarang
                            </button>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
        </section>
    </main>

    <!-- Modal Tambah Foto -->
    <div class="modal fade" id="AddList" tabindex="-1" aria-labelledby="AddListLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content winter-modal">
                <div class="modal-header border-0 pb-0">
                    <h4 class="modal-title winter-title" id="AddListLabel">Tambah Foto Karakter</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-3">               
                    <form action="proses_karakter.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="redirect_to" value="index.php">
                        
                        <div class="form-group mb-3">
                            <label class="form-label winter-label">Nama Karakter / Judul</label>
                            <input type="text" name="namakarakter" class="form-control winter-input" placeholder="Masukkan nama..." required>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label winter-label">Komentar / Cerita</label>
                            <textarea name="komentar" class="form-control winter-input" rows="4" placeholder="Tuliskan cerita atau komentarmu..." required></textarea>
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label winter-label">Pilih Gambar</label>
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
    <div class="modal fade" id="UbahAkun" tabindex="-1" aria-labelledby="UbahAkunLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content winter-modal">
                <div class="modal-header border-0 pb-0">
                    <h4 class="modal-title winter-title" id="UbahAkunLabel">Ubah Username & Password</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-3">               
                    <form action="proses_karakter.php" method="POST">
                        <input type="hidden" name="redirect_to" value="index.php">
                        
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
    <div class="modal fade" id="Logout" tabindex="-1" aria-labelledby="LogoutLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content winter-modal">
                <div class="modal-header border-0">
                    <h5 class="modal-title winter-title" id="LogoutLabel">Konfirmasi Logout</h5>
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

    <!-- Lightbox -->
    <div class="lightbox" id="lightbox">
        <button class="lightbox-close" id="closeLightbox">×</button>
        <button class="lightbox-nav lightbox-prev" id="prevImage">‹</button>
        <button class="lightbox-nav lightbox-next" id="nextImage">›</button>
        <div class="lightbox-content">
            <img src="" alt="" id="lightboxImage">
            <div class="lightbox-info">
                <h3 id="lightboxTitle"></h3>
                <p id="lightboxCategory"></p>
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
        // Smooth scroll to top when clicking logo/website name
        document.querySelectorAll('.logo').forEach(function(logo) {
            logo.addEventListener('click', function(e) {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        });

        // Search handler: searches character name or comment and scrolls to the first matching item
        const searchInput = document.getElementById('searchInput');
        const searchBtn = document.getElementById('searchBtn');
        const searchForm = document.getElementById('searchForm');

        function performSearch() {
            if (!searchInput) return;
            const query = searchInput.value.trim().toLowerCase();
            if (!query) return;

            const items = document.querySelectorAll('.gallery-item');
            let firstMatch = null;

            items.forEach(function(item) {
                const title = (item.querySelector('.gallery-title')?.textContent || '').toLowerCase();
                const category = (item.querySelector('.gallery-category')?.textContent || '').toLowerCase();

                if (title.includes(query) || category.includes(query)) {
                    if (!firstMatch) {
                        firstMatch = item;
                    }
                }
            });

            if (firstMatch) {
                const nav = document.querySelector('nav');
                const navHeight = nav ? nav.offsetHeight : 80;
                const targetTop = firstMatch.getBoundingClientRect().top + window.pageYOffset - (navHeight + 30);

                window.scrollTo({
                    top: Math.max(0, targetTop),
                    behavior: 'smooth'
                });
            } else {
                // Shake effect when not found
                const searchBar = document.querySelector('.winter-search-bar');
                if (searchBar) {
                    searchBar.classList.remove('search-not-found');
                    void searchBar.offsetWidth;
                    searchBar.classList.add('search-not-found');
                    setTimeout(function() {
                        searchBar.classList.remove('search-not-found');
                    }, 500);
                }
            }
        }

        if (searchBtn) {
            searchBtn.addEventListener('click', performSearch);
        }
        if (searchInput) {
            searchInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    performSearch();
                }
            });
        }
        if (searchForm) {
            searchForm.addEventListener('submit', function(e) {
                e.preventDefault();
                performSearch();
            });
        }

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