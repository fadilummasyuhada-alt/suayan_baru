<nav class="navbar navbar-dark bg-primary fixed-top shadow-sm py-3" data-bs-theme="dark">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4 ms-2" href="index.php">Nagari Suayan</a>
        
        <ul class="navbar-nav me-auto mb-2 mb-lg-0 flex-row">
            <li class="nav-item mx-2"><a class="nav-link fw-semibold" href="index.php">Home</a></li>
            <li class="nav-item mx-2"><a class="nav-link fw-semibold" href="profil.php">About</a></li>
        </ul>

        <div class="d-flex align-items-center">
            <form class="d-flex me-3" action="pencarian.php" method="GET">
                <div class="input-group input-group-sm" style="width: 200px;">
                    <input class="form-control border-light text-white bg-transparent" type="search" placeholder="Cari informasi..." name="kata_kunci" value="<?php echo isset($_GET['kata_kunci']) ? htmlspecialchars($_GET['kata_kunci']) : ''; ?>" aria-label="Search">
                    <button class="btn btn-outline-light" type="submit" aria-label="Cari">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                        </svg>
                    </button>
                </div>
            </form>

            <a class="btn btn-warning btn-sm fw-bold me-3 px-3" href="login.php">Login Admin</a>
            
            <button class="navbar-toggler border-0 p-1" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" style="font-size: 0.85rem;">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>

        <div class="collapse navbar-collapse position-absolute" style="top: 75px; right: 15px; width: 250px;" id="navbarNav">
            <ul class="navbar-nav w-100 text-end bg-primary p-3 rounded shadow-lg">
                <li class="nav-item border-bottom border-light mb-2 pb-2"><a class="nav-link fw-semibold" href="data_warga.php">Data Penduduk</a></li>
                <li class="nav-item border-bottom border-light mb-2 pb-2"><a class="nav-link fw-semibold" href="tambah_data.php">Pendaftaran Warga</a></li>
                <li class="nav-item border-bottom border-light mb-2 pb-2"><a class="nav-link fw-semibold" href="berita.php">Berita Desa</a></li>
                <li class="nav-item border-bottom border-light mb-2 pb-2"><a class="nav-link fw-semibold" href="program_kerja.php">Program Kerja</a></li>
                <li class="nav-item"><a class="nav-link fw-semibold" href="profil.php">Profil Nagari</a></li>
            </ul>
        </div>
    </div>
</nav>