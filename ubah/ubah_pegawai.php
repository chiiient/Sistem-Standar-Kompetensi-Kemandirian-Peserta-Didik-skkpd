<?php
if(!isset($_COOKIE['username'])) {
    echo "<script>alert('anda belum login');window.location.href='../login.php'</script>";
}

$username       = $_COOKIE['username'];
$data_update    = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM pegawai INNER JOIN pengguna USING(Username) WHERE Username = '$username'"));


if(isset($_POST['tombol_ubah'])){
    $nama_lengkap   = htmlspecialchars($_POST['nama_lengkap']);
    $password       = htmlspecialchars($_POST['password']);
    $konfirmasi_pass = htmlspecialchars($_POST['konfirmasi_pass']);
    if($password == NULL){
        if($password !== $konfirmasi_pass){
            echo "<script>alert('password dengan konfirmasi password tidak sama');window.location.href='halaman_utama.php?page=ubah_pegawai&username=".$username."'</script>";
        }else{
            $hasil = mysqli_query($koneksi, "UPDATE pegawai SET Nama_Lengkap='$nama_lengkap' WHERE Username = '$username'");
            
            if(!$hasil){
                echo "<script>alert('Gagal update data pegawai');window.location.href='halaman_utama.php?page=ubah_pegawai&username=".$username."'</script>";
            }else{
                echo "<script>alert('Berhasil update data pegawai');window.location.href='../logout.php';</script>";
            }
        }
    }else{
        if($password !== $konfirmasi_pass){
            echo "<script>alert('password dengan konfirmasi password tidak sama');window.location.href='halaman_utama.php?page=ubah_pegawai&username=".$username."'</script>";
        }else{
            $hasil = mysqli_query($koneksi, "UPDATE pegawai SET Nama_Lengkap='$nama_lengkap' WHERE Username = '$username'");
            //$enkrip     = password_hash($password, PASSWORD_DEFAULT);
            $hasil_pengguna = mysqli_query($koneksi, "UPDATE pengguna SET Password = '$password' WHERE Username = '$username'");

            if(!$hasil){
                echo "<script>alert('Gagal update data pegawai');window.location.href='halaman_utama.php?page=ubah_pegawai&username=".$username."'</script>";
            }else{
                echo "<script>alert('Berhasil update data pegawai');window.location.href='../logout.php';</script>";
            }
        }
    }  
}


if (isset($_POST['tombol_delete'])) {
    echo '<center>
            <form action="" method="post">
                <h3>Konfirmasi Penghapusan</h3>
                <p>Masukkan password Anda untuk menghapus akun:</p><br>
                <input type="password" name="pass" required>
                <br><br>
                <button type="submit" name="delete_akun" class="btn btn-danger">Hapus Data Saya</button> | 
                <button onclick=window.location.href="halaman_utama.php?page=ubah_pegawai&username='.$_COOKIE["username"].'" class="btn btn-secondary">Batal</button>
            </form>
        </center>
        ';
}elseif(isset($_POST['delete_akun'])){ 
    $pass = $_POST['pass'];
    $pass_database = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT Password FROM pengguna WHERE Username = '$username'"))['Password'];
    if($pass == $pass_database){
        $delete_pengguna = mysqli_query($koneksi, "DELETE FROM pengguna WHERE Username = '$username'");
        $delete_pegawai = mysqli_query($koneksi, "DELETE FROM pegawai WHERE Username = '$username'");
        if(!$delete_pengguna){
            echo "<script>alert('gagal menghapus data pegawai');window.location.href='halaman_utama.php?page=ubah_pegawai&username=".$username."'</script>";
        }else{
            echo "<script>alert('berhasil menghapus data');window.location.href='../logout.php';</script>";
        }
    }else{
        echo "<script>alert('Password Salah');window.location.href='halaman_utama.php?page=ubah_pegawai&username=".$username."'</script>";
    }
}
else {
?>

<center>
<div class="ml-50 flex gap-20 mt-40">
<div class="max-w-xl h-100 mx-auto p-6 bg-gray-800 text-white rounded-xl shadow-lg">
    <h3 class="text-2xl font-bold text-center mb-6">Edit Pegawai</h3>
    
    <form action="" method="post" class="space-y-5">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="<?=$data_update['Nama_Lengkap']?>" required
                    class="w-full p-3 text-base rounded-lg bg-gray-700 border border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium">Username</label>
                <input type="text" name="username" readonly value="<?=$data_update['Username']?>" required
                    class="w-full p-3 text-base rounded-lg bg-gray-600 border border-gray-500 text-gray-400 cursor-not-allowed">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium">Ganti Password</label>
                <input type="password" name="password" autocomplete="off"
                    class="w-full p-3 text-base rounded-lg bg-gray-700 border border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium">Konfirmasi Password</label>
                <input type="password" name="konfirmasi_pass" autocomplete="off"
                    class="w-full p-3 text-base rounded-lg bg-gray-700 border border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <div class="flex justify-between mt-4">
            <button type="submit" name="tombol_delete"
                class="px-4 py-2 text-base bg-red-600 hover:bg-red-700 rounded-lg text-white font-semibold transition duration-200">
                Hapus
            </button>
            <input type="submit" name="tombol_ubah" value="Update"
                class="px-4 py-2 text-base bg-blue-600 hover:bg-blue-700 rounded-lg text-white font-semibold cursor-pointer transition duration-200">
        </div>
    </form>
</div>



<!-- Daftar Pegawai -->
<div class="max-w-md mx-auto mt-4 p-4 bg-gray-800 text-white rounded-lg shadow-md">
    <h3 class="text-lg font-semibold text-center mb-3">Daftar Nama Pegawai</h3>

    <div class="max-h-56 overflow-y-auto space-y-2 text-sm">
        <ul>
            <?php    
                $data_pegawai = mysqli_query($koneksi, "SELECT * FROM pegawai");
                while($data = mysqli_fetch_assoc($data_pegawai)){
            ?>
            <li class="p-2 bg-gray-700 rounded-md shadow-sm flex justify-between">
                <span class="font-medium"><?=$data['Username']?> - <?=$data['Nama_Lengkap']?></span>
            </li>
            <?php
                }
            ?>
        </ul>
    </div>

    <button onclick="window.location.href='halaman_utama.php?page=tambah_pegawai';"
        class="mt-4 w-full py-2 bg-green-600 hover:bg-green-700 rounded-md text-white text-sm font-medium transition">
        + Tambah Pegawai
    </button>
</div>


</div>
</center>
<br><br>



<?php
}
?>