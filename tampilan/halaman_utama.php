<?php
include "../koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Utama</title>
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
</head>

<body class="flex">

    <!-- sidebar -->
    <!-- Responsive Sidebar with toggle button for mobile -->
<div class="relative min-h-screen">
    <!-- Mobile menu button - visible only on small screens -->
    <button id="sidebarToggle" class="fixed top-4 left-4 z-50 p-2 rounded-md bg-gray-700 text-white md:hidden">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Sidebar - transforms from off-canvas on mobile to fixed on larger screens -->
    <div id="sidebar" class="transform transition-transform duration-300 -translate-x-full md:translate-x-0 fixed top-0 left-0 z-40 h-screen w-full max-w-[16rem] bg-gray-800 text-white p-5 overflow-y-auto shadow-lg">
        <!-- Logo and brand -->
        <div class="flex gap-4 items-center">
            <img src="../gambar/logoti.png" alt="" width="40" height="40">
            <h2 class="text-lg md:text-xl font-bold">SMK TI BALI GLOBAL</h2>
        </div>
        
        <!-- Close button - visible only on mobile -->
        <button id="closeSidebar" class="absolute top-4 right-4 text-white md:hidden">
            <i class="fas fa-times"></i>
        </button>
        
        <!-- Navigation menu -->
        <nav>
            <ul class="mt-8 text-base md:text-lg space-y-1">
                <?php
                if ($_COOKIE['level_user'] == 'operator') {
                ?>
                    <li><a href="halaman_utama.php" class="flex items-center p-2 hover:bg-gray-700 rounded transition-colors">
                        <i class="fas fa-home w-6"></i> <span class="ml-2">Halaman Utama</span>
                    </a></li>
                    <li><a href="halaman_utama.php?page=siswa" class="flex items-center p-2 hover:bg-gray-700 rounded transition-colors">
                        <i class="fas fa-user-graduate w-6"></i> <span class="ml-2">Siswa</span>
                    </a></li>
                    <li><a href="halaman_utama.php?page=jurusan" class="flex items-center p-2 hover:bg-gray-700 rounded transition-colors">
                        <i class="fas fa-book-open w-6"></i> <span class="ml-2">Jurusan</span>
                    </a></li>
                    <li><a href="halaman_utama.php?page=kategori_kegiatan" class="flex items-center p-2 hover:bg-gray-700 rounded transition-colors">
                        <i class="fas fa-list w-6"></i> <span class="ml-2">Kategori</span>
                    </a></li>
                    <li><a href="halaman_utama.php?page=sertifikat" class="flex items-center p-2 hover:bg-gray-700 rounded transition-colors">
                        <i class="fas fa-certificate w-6"></i> <span class="ml-2">Sertifikat</span>
                    </a></li>
                <?php
                } elseif ($_COOKIE['level_user'] == 'siswa') {
                ?>
                    <li><a href="halaman_utama.php?page=sertifikat_siswa" class="flex items-center p-2 hover:bg-gray-700 rounded transition-colors">
                        <i class="fas fa-certificate w-6"></i> <span class="ml-2">Sertifikat</span>
                    </a></li>
                <?php
                }
                ?>
            </ul>
        </nav>
        
        <!-- User profile section - pushed to bottom -->
        <div class="absolute bottom-5 left-0 right-0 px-5">
            <div class="p-3 bg-gray-700 rounded-lg">
                <!-- User profile info -->
                <div class="flex items-center space-x-3">
                    <i data-lucide="user-circle" class="w-10 h-10 text-white"></i>
                    <span class="text-sm md:text-base font-semibold text-white truncate"><?=$_COOKIE['nama_lengkap']?></span>
                </div>

                <!-- User menu -->
                <ul class="mt-3 bg-gray-600 p-2 rounded-lg text-sm">
                    <?php if ($_COOKIE['level_user'] == 'operator') { ?>
                        <li class="mb-2">
                            <a href="halaman_utama.php?page=ubah_pegawai&username=<?=$_COOKIE['username']?>" 
                               class="flex items-center p-2 hover:bg-gray-500 rounded text-white">
                                <i data-lucide="edit" class="w-4 h-4 mr-2"></i> Edit Profil
                            </a>
                        </li>
                    <?php } else { ?>
                        <li class="mb-2">
                            <a href="halaman_utama.php?page=ubah_pass" 
                               class="flex items-center p-2 hover:bg-gray-500 rounded text-white">
                                <i data-lucide="key" class="w-4 h-4 mr-2"></i> Ganti Password
                            </a>
                        </li>
                    <?php } ?>
                    <li>
                        <a href="../logout.php" class="flex items-center p-2 hover:bg-gray-500 rounded text-red-400">
                            <i data-lucide="log-out" class="w-4 h-4 mr-2"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    
    <!-- Main content - pushed away by sidebar on larger screens -->
    <div id="content" class="transition-all duration-300 md:ml-64">
        <!-- Your page content goes here -->
    </div>
</div>

<!-- Add required scripts -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<script src="https://unpkg.com/lucide@latest"></script>
<script>
    // Initialize Lucide icons
    lucide.createIcons();
    
    // Sidebar toggle functionality for mobile
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const closeSidebar = document.getElementById('closeSidebar');
        const content = document.getElementById('content');
        
        // Open sidebar
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.remove('-translate-x-full');
            sidebar.classList.add('translate-x-0');
        });
        
        // Close sidebar
        closeSidebar.addEventListener('click', function() {
            sidebar.classList.remove('translate-x-0');
            sidebar.classList.add('-translate-x-full');
        });
        
        // Close sidebar when clicking outside on mobile
        content.addEventListener('click', function() {
            if (window.innerWidth < 768 && sidebar.classList.contains('translate-x-0')) {
                sidebar.classList.remove('translate-x-0');
                sidebar.classList.add('-translate-x-full');
            }
        });
        
        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 768) {
                sidebar.classList.remove('-translate-x-full');
                sidebar.classList.add('translate-x-0');
            } else {
                sidebar.classList.remove('translate-x-0');
                sidebar.classList.add('-translate-x-full');
            }
        });
    });
</script>
    <br><br>
  <!-- sidebar -->

    <?php
    switch (@$_GET['page']) {
        case "siswa":
            include "siswa.php";
            break;
        case "tambah_siswa":
            include "../tambah/tambah_siswa.php";
            break;
        case "ubah_siswa":
            include "../ubah/ubah_siswa.php";
            break;
        case "jurusan":
            include "jurusan.php";
            break;
        case "tambah_jurusan":
            include "../tambah/tambah_jurusan.php";
            break;
        case "ubah_jurusan":
            include "../ubah/ubah_jurusan.php";
            break;
        case "tambah_pegawai":
            include "../tambah/tambah_pegawai.php";
            break;
        case "ubah_pegawai":
            include "../ubah/ubah_pegawai.php";
            break;
        case "ubah_pass":
            include "../ubah/ubah_pass_siswa.php";
            break;
        case "kategori_kegiatan":
            include "kategori_kegiatan.php";
            break;
        case "tambah_kegiatan":
            include "../tambah/tambah_kategori_kegiatan.php";
            break;
        case "ubah_kategori_kegiatan":
            include "../ubah/ubah_kategori_kegiatan.php";
            break;
        case "upload_sertifikat":
            include "../tambah/upload_sertifikat.php";
        break;
        case "sertifikat_siswa":
            include "sertifikat_siswa.php";
        break;
        case "sertifikat":
            include "sertifikat.php";
        break;
        case "cek_sertifikat":
            include "cek_sertifikat.php";
        break;
        case "cek_sertifikat_siswa":
            include "cek_sertifikat_siswa.php";
        break;


        default:
    if($_COOKIE['level_user']=='operator'){
?>
 <div class="flex flex-wrap gap-4 ml-20 mt-5 justify-center">
    <!-- Card Template -->
    <div class="w-48 h-32 p-4 bg-white shadow-md rounded-lg border border-gray-200 flex flex-col justify-between">
        <div class="text-gray-700 font-semibold text-lg">Siswa</div>
        <div class="text-gray-500 text-md">
            <?php
            $siswa = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM siswa"))[0];
            echo $siswa." Siswa";
            ?>
        </div>
    </div>

    <div class="w-48 h-32 p-4 bg-yellow-400 text-white shadow-md rounded-lg border border-yellow-500 flex flex-col justify-between">
        <div class="font-semibold text-lg">Jurusan</div>
        <div class="text-md">
            <?php
            $jurusan = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM jurusan"))[0];
            echo $jurusan." Jurusan";
            ?>
        </div>
    </div>

    <div class="w-48 h-32 p-4 bg-teal-500 text-white shadow-md rounded-lg border border-teal-600 flex flex-col justify-between">
        <div class="font-semibold text-lg">Kategori</div>
        <div class="text-md">
            <?php
            $kategori = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM kategori"))[0];
            echo $kategori." Kategori ➡️ ";
            $kegiatan = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM kegiatan"))[0];
            echo $kegiatan." Kegiatan";
            ?>
        </div>
    </div>

    <div class="w-48 h-32 p-4 bg-green-500 text-white shadow-md rounded-lg border border-green-600 flex flex-col justify-between">
        <div class="font-semibold text-lg">Sertifikat</div>
        <div class="text-md">
            <?php
            $sertifikat = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM sertifikat"))[0];
            echo $sertifikat." Sertifikat";
            ?>
        </div>
    </div>
</div>


    <?php
    } elseif($_COOKIE['level_user']=='siswa'){
        include "sertifikat_siswa.php";
    }
break;
    }
    ?>

</body>

</html>

<?php
mysqli_close($koneksi);
?>