
<?php
$menu = array(
    'beranda' => array('Beranda', 'home'),
    'datamahasiswa' => array('Data Mahasiswa', 'education'),
    'datadosen' => array('Data Dosen', 'user'),
    'datamatakuliah' => array('Data Matakuliah', 'book'),
    'datakrs' => array('Data KRS', 'list-alt'),
    'datanilai' => array('Data Nilai', 'stats'),
    'laporan' => array('Laporan', 'file')
);

$page = isset($_GET['page']) ? $_GET['page'] : 'beranda';

if (!is_string($page) || !isset($menu[$page])) {
    $page = 'beranda';
}

$judul = $menu[$page][0];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title><?php echo $judul; ?> | SIAKAD</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link rel="stylesheet"
    href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

    <!-- Google Font -->
    <link rel="stylesheet"
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/admin.css">

    <!-- JQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">

    <div class="brand">
        <div class="brand-icon">
            <span class="glyphicon glyphicon-education"></span>
        </div>

        <div>
            <h3>SIAKAD</h3>
            <small>Academic Management</small>
        </div>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    <ul class="sidebar-menu">

        <?php foreach ($menu as $key => $item) { ?>

        <li class="<?php echo ($page == $key) ? 'active' : ''; ?>">

            <a href="admin.php?page=<?php echo $key; ?>">

                <span class="glyphicon glyphicon-<?php echo $item[1]; ?>"></span>

                <?php echo $item[0]; ?>

            </a>
        </li>

        <?php } ?>

        <li class="logout">
            <a href="logout.php">
                <span class="glyphicon glyphicon-log-out"></span>
                Logout
            </a>
        </li>

    </ul>

    <div class="sidebar-footer">
        SIAKAD &copy; 2026
    </div>

</aside>

<!-- MAIN CONTENT -->
<div class="main-content" id="mainContent">

    <!-- NAVBAR -->
    <header class="topbar">

        <div class="topbar-left">

            <button class="toggle-btn" id="toggleSidebar">
                <span class="glyphicon glyphicon-menu-hamburger"></span>
            </button>

            <span class="topbar-title">
                Sistem Informasi Akademik
            </span>

        </div>

        <div class="admin-profile">

            <div class="avatar">A</div>

            <div class="profile-info">
                <strong>Admin</strong>
                <small>Administrator</small>
            </div>

        </div>

    </header>

    <!-- ISI HALAMAN -->
    <main class="content">

        <div class="breadcrumb-custom">
            <span class="glyphicon glyphicon-home"></span>
            Beranda / <?php echo $judul; ?>
        </div>

        <div class="page-heading">

            <h2><?php echo $judul; ?></h2>

            <p>
                <?php
                if ($page == 'beranda') {
                    echo 'Selamat datang di Sistem Informasi Akademik.';
                } else {
                    echo 'Kelola informasi ' . strtolower($judul) . ' akademik.';
                }
                ?>
            </p>

        </div>

        <div class="content-card">

            <?php if ($page != 'beranda') { ?>

                <div class="card-heading">
                    <h4>Daftar <?php echo str_replace('Data ', '', $judul); ?></h4>
                </div>

                <div class="search-box">

                    <span class="glyphicon glyphicon-search"></span>

                    <input type="text"
                           id="searchData"
                           placeholder="Cari data...">

                </div>

            <?php } ?>

            <div class="table-responsive" id="pageContent">

                <?php
                $file = __DIR__ . '/' . $page . '.php';

                if (is_file($file)) {
                    include $file;
                } else {
                    echo '<div class="alert alert-warning">
                            Halaman belum tersedia.
                          </div>';
                }
                ?>

            </div>

        </div>

    </main>

    <!-- FOOTER -->
    <footer class="main-footer">
        &copy; 2026 Sistem Informasi Akademik.
        All rights reserved.
    </footer>

</div>

<script>
$(document).ready(function(){

    // Buka dan tutup sidebar
    $("#toggleSidebar").click(function(){
        $("body").toggleClass("sidebar-toggle");
    });

    // Menambahkan desain Bootstrap ke tabel lama
    $("#pageContent table").addClass(
        "table table-hover table-striped"
    );

    // Pencarian data pada tabel
    $("#searchData").on("keyup", function(){

        var value = $(this).val().toLowerCase();

        $("#pageContent table tr").filter(function(){

            if ($(this).find("th").length > 0 ||
                $(this).is(":first-child") &&
                $(this).parent().is("table")) {
                return;
            }

            $(this).toggle(
                $(this).text().toLowerCase().indexOf(value) > -1
            );

        });

    });

    // Desain tombol CRUD yang sudah ada
    $("#pageContent a").each(function(){

        var teks = $(this).text().trim().toLowerCase();

        if (teks.indexOf("tambah") !== -1) {
            $(this).addClass("btn btn-primary btn-sm");
        }

        if (teks === "edit") {
            $(this).addClass("btn btn-warning btn-xs");
        }

        if (teks === "hapus") {
            $(this).addClass("btn btn-danger btn-xs");
        }

    });

});
</script>

</body>
</html>
