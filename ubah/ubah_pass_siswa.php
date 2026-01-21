<?php
if(!isset($_COOKIE['nis'])) {
    header("Location: ../login.php");
    exit;
}
$nis            = $_COOKIE['nis'];
$data_update    = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM siswa INNER JOIN pengguna USING(NIS) INNER JOIN jurusan using(Id_Jurusan) WHERE NIS = '$nis'"));


if(isset($_POST['tombol_ubah'])){
    $password       = htmlspecialchars($_POST['password']);
    $konfirmasi_pass = htmlspecialchars($_POST['konfirmasi_pass']);
    if($password == NULL){
        echo "<script>alert('Anda tidak ada mengganti password');window.location.href='halaman_utama.php?page=ubah_pass'</script>";
    }else{
        if($password !== $konfirmasi_pass){
            echo "<script>alert('password dengan konfirmasi password tidak sama');window.location.href='halaman_utama.php?page=ubah_pass'</script>";
        }else{
            //$enkrip     = password_hash($password, PASSWORD_DEFAULT);
            $hasil_pengguna = mysqli_query($koneksi, "UPDATE pengguna SET Password = $password WHERE NIS = '$nis'");

            if(!$hasil_pengguna){
                echo "<script>alert('Gagal update data siswa');window.location.href='halaman_utama.php?page=ubah_pass'</script>";
            }else{
                setcookie('username', '', time(), '/');
                setcookie('level_user', '', time(), '/');
                setcookie('nama_lengkap', '', time(), '/');
                setcookie('nis', '', time(), '/');
                echo "<script>alert('Berhasil update data siswa');window.location.href='../login.php'</script>";
            }
        }
    }
}
?>

<div class="container mx-auto px-2 py-4 bg-white text-white">
    <div class="max-w-lg mx-auto">
        <!-- Student Details Card -->
        <div class="bg-gray-900 rounded-lg shadow-md overflow-hidden mb-4">
            <div class="bg-gray-800 p-2 text-center">
                <h2 class="font-bold text-gray-200">Detail Siswa</h2>
            </div>
            <div class="p-3">
                <table class="w-full text-sm">
                    <tbody>
                        <tr class="border-b border-gray-700">
                            <td class="py-2 text-gray-300"><strong>NIS</strong></td>
                            <td class="py-2 text-right text-gray-200"><?= $data_update['NIS'] ?></td>
                        </tr>
                        <tr class="border-b border-gray-700">
                            <td class="py-2 text-gray-300"><strong>Nama</strong></td>
                            <td class="py-2 text-right text-gray-200"><?= $data_update['Nama_Siswa'] ?></td>
                        </tr>
                        <tr class="border-b border-gray-700">
                            <td class="py-2 text-gray-300"><strong>No Absen</strong></td>
                            <td class="py-2 text-right text-gray-200"><?= $data_update['No_Absen'] ?></td>
                        </tr>
                        <tr class="border-b border-gray-700">
                            <td class="py-2 text-gray-300"><strong>No Telp</strong></td>
                            <td class="py-2 text-right text-gray-200"><?= $data_update['No_Telp'] ?></td>
                        </tr>
                        <tr class="border-b border-gray-700">
                            <td class="py-2 text-gray-300"><strong>Email</strong></td>
                            <td class="py-2 text-right text-gray-200"><?= $data_update['Email'] ?></td>
                        </tr>
                        <tr class="border-b border-gray-700">
                            <td class="py-2 text-gray-300"><strong>Kelas</strong></td>
                            <td class="py-2 text-right text-gray-200"><?= $data_update['Jurusan'] . ' ' . $data_update['Kelas'] ?></td>
                        </tr>
                        <tr>
                            <td class="py-2 text-gray-300"><strong>Angkatan</strong></td>
                            <td class="py-2 text-right text-gray-200"><?= $data_update['Angkatan'] ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Password Change Form -->
        <div class="bg-gray-900 rounded-lg shadow-md overflow-hidden">
            <div class="bg-gray-800 p-2 text-center">
                <h2 class="font-bold text-gray-200">Ganti Password</h2>
            </div>
            <div class="p-3">
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="password" class="block text-gray-300 text-sm font-medium mb-1">Password Baru</label>
                        <input type="password" id="password" name="password" autocomplete="off" autofocus
                            class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-md text-white focus:outline-none focus:ring-1 focus:ring-blue-500">
                    </div>
                    <div class="mb-3">
                        <label for="konfirmasi_pass" class="block text-gray-300 text-sm font-medium mb-1">Konfirmasi Password</label>
                        <input type="password" id="konfirmasi_pass" name="konfirmasi_pass" autocomplete="off"
                            class="w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-md text-white focus:outline-none focus:ring-1 focus:ring-blue-500">
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" name="tombol_ubah"
                            class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-md text-sm">
                            Perbarui
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Optional: Add a back button -->
        <div class="mt-4 text-center">
            <a href="halaman_utama.php" class="text-blue-400 hover:text-blue-300 text-sm">← Kembali ke Halaman Utama</a>
        </div>
    </div>
</div>