<?php
// Mengambil parameter 'nis' dari query string URL
$nis = $_GET['nis'];

// Mengambil data siswa dari database menggunakan NIS yang diberikan
$data_update = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM siswa WHERE NIS='$nis'"));

// Memeriksa apakah form telah disubmit
if(isset($_POST['tombol_update'])){
    // Menyaring dan mengambil nilai input dari form
    $no_absen           = htmlspecialchars($_POST['no_absen']); // No Absen
    $nama_siswa         = htmlspecialchars($_POST['nama_siswa']); // Nama Siswa
    $no_telp            = htmlspecialchars($_POST['no_telp']); // Nomor Telepon
    $email              = htmlspecialchars($_POST['email']); // Alamat Email
    $password           = htmlspecialchars($_POST['password']); // Password Baru
    $konfirmasi_pass    = htmlspecialchars($_POST['konfirmasi_pass']); // Konfirmasi Password
    $id_jurusan         = htmlspecialchars($_POST['jurusan']); // ID Jurusan
    $kelas              = htmlspecialchars($_POST['kelas']); // Kelas
    $angkatan           = htmlspecialchars($_POST['angkatan']); // Angkatan

    // Memeriksa apakah field password kosong
    if($password == NULL){
        // Jika password tidak diisi, periksa apakah konfirmasi password cocok
        if($password !== $konfirmasi_pass){
            // Memberi tahu pengguna jika password tidak cocok dan mengalihkan
            echo "<script>alert('password dengan konfirmasi password tidak sama');window.location.href='halaman_utama.php?page=ubah_siswa&nis=".$nis."'</script>";
        }else{
            // Memperbarui data siswa di database
            $hasil = mysqli_query($koneksi, "UPDATE siswa SET No_Absen = '$no_absen', Nama_Siswa = '$nama_siswa', No_Telp = '$no_telp', Email = '$email', Id_Jurusan = '$id_jurusan ', Kelas = '$kelas', Angkatan = $angkatan WHERE NIS = '$nis'");
            
            // Memeriksa apakah pembaruan berhasil
            if(!$hasil){
                // Memberi tahu pengguna jika pembaruan gagal dan mengalihkan
                echo "<script>alert('Gagal update data siswa');window.location.href='halaman_utama.php?page=ubah_siswa&nis=$nis'</script>";
            }else{
                // Memberi tahu pengguna jika pembaruan berhasil dan mengalihkan
                echo "<script>alert('Berhasil update data siswa');window.location.href='halaman_utama.php?page=siswa'</script>";
            }
        }
    }else{
        // Jika password baru diberikan, periksa apakah cocok dengan konfirmasi password
        if($password !== $konfirmasi_pass){
            // Memberi tahu pengguna jika password tidak cocok dan mengalihkan
            echo "<script>alert('password dengan konfirmasi password tidak sama');window.location.href='halaman_utama.php?page=ubah_siswa&nis=".$nis."'</script>";
        }else{
            // Memperbarui data siswa di database
            $hasil = mysqli_query($koneksi, "UPDATE siswa SET No_Absen = '$no_absen', Nama_Siswa = '$nama_siswa', No_Telp = '$no_telp', Email = '$email', Id_Jurusan = '$id_jurusan ', Kelas = '$kelas', Angkatan = $angkatan WHERE NIS = '$nis'");
            
            // Mengenkripsi password baru
            //$enkrip     = password_hash($password, PASSWORD_DEFAULT);
            // Memperbarui password pengguna di tabel 'pengguna'
            $hasil_pengguna = mysqli_query($koneksi, "UPDATE pengguna SET Password = '$password' WHERE NIS = '$nis'");

            // Memeriksa apakah pembaruan data siswa berhasil
            if(!$hasil){
                // Memberi tahu pengguna jika pembaruan gagal dan mengalihkan
                echo "<script>alert('Gagal update data siswa');window.location.href='halaman_utama.php?page=ubah_siswa&nis=$nis'</script>";
            }else{
                // Memberi tahu pengguna jika pembaruan berhasil dan mengalihkan
                echo "<script>alert('Berhasil update data siswa');window.location.href='halaman_utama.php?page=siswa'</script>";
            }
        }
    }
    
}
?>
  <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
<!-- Form HTML untuk memperbarui data siswa -->
<center>
<div class="flex ml-90 items-center justify-center min-h-screen">

    <div class="bg-gray-800 p-8 rounded-xl shadow-lg w-full max-w-lg">
        <h2 class="text-2xl font-bold text-gray-100 text-center mb-6">Update Data Siswa</h2>

        <form action="" method="post" class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300">NIS</label>
                    <input type="number" name="nis" value="<?=$data_update['NIS']?>" required class="w-full p-2 border border-gray-700 bg-gray-800 text-white rounded-lg focus:ring-2 focus:ring-gray-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300">No Absen</label>
                    <input type="number" name="no_absen" autocomplete="off" value="<?=$data_update['No_Absen']?>" required class="w-full p-2 border border-gray-700 bg-gray-800 text-white rounded-lg focus:ring-2 focus:ring-gray-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300">Nama Siswa</label>
                <input type="text" name="nama_siswa" autocomplete="off" value="<?=$data_update['Nama_Siswa']?>" required class="w-full p-2 border border-gray-700 bg-gray-800 text-white rounded-lg focus:ring-2 focus:ring-gray-500">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300">No Telp</label>
                    <input type="text" name="no_telp" autocomplete="off" value="<?=$data_update['No_Telp']?>" required class="w-full p-2 border border-gray-700 bg-gray-800 text-white rounded-lg focus:ring-2 focus:ring-gray-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300">Email</label>
                    <input type="email" name="email" autocomplete="off" value="<?=$data_update['Email']?>" required class="w-full p-2 border border-gray-700 bg-gray-800 text-white rounded-lg focus:ring-2 focus:ring-gray-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300">Ganti Password</label>
                    <input type="password" name="password" autocomplete="off" class="w-full p-2 border border-gray-700 bg-gray-800 text-white rounded-lg focus:ring-2 focus:ring-gray-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300">Konfirmasi Password</label>
                    <input type="password" name="konfirmasi_pass" autocomplete="off" class="w-full p-2 border border-gray-700 bg-gray-800 text-white rounded-lg focus:ring-2 focus:ring-gray-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300">Jurusan</label>
                    <select name="jurusan" class="w-full p-2 border border-gray-700 bg-gray-800 text-white rounded-lg focus:ring-2 focus:ring-gray-500">
                        <?php
                        $list = mysqli_query($koneksi, "SELECT * FROM jurusan");
                        while($data = mysqli_fetch_assoc($list)){
                        ?>
                            <option value="<?=$data['Id_Jurusan']?>" <?php if($data['Id_Jurusan']==$data_update['Id_Jurusan']){echo "selected";} ?>>
                                <?=$data['Jurusan']?>
                            </option>
                        <?php
                        }
                        ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300">Kelas</label>
                    <input type="number" name="kelas" autocomplete="off" value="<?=$data_update['Kelas']?>" required class="w-full p-2 border border-gray-700 bg-gray-800 text-white rounded-lg focus:ring-2 focus:ring-gray-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300">Angkatan</label>
                <input type="number" name="angkatan" autocomplete="off" value="<?=$data_update['Angkatan']?>" required class="w-full p-2 border border-gray-700 bg-gray-800 text-white rounded-lg focus:ring-2 focus:ring-gray-500">
            </div>

            <div class="flex justify-end">
                <input type="submit" name="tombol_update" value="Update" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">
            </div>
        </form>
    </div>
</div>

</center>