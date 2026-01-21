<?php
if(isset($_POST['tombol_tambah'])){
    $nis        = htmlspecialchars($_POST['nis']);
    $no_absen   = htmlspecialchars($_POST['no_absen']);
    $nama_siswa = htmlspecialchars($_POST['nama_siswa']);
    $no_telp    = htmlspecialchars($_POST['no_telp']);
    $email      = htmlspecialchars($_POST['email']);
    $id_jurusan = htmlspecialchars($_POST['jurusan']);
    $kelas      = htmlspecialchars($_POST['kelas']);
    $angkatan   = htmlspecialchars($_POST['angkatan']);
    
    $pass       = "siswa".$nis;
  

    $hasil = mysqli_query($koneksi, "INSERT INTO siswa VALUES('$nis', '$no_absen', '$nama_siswa', '$no_telp', '$email', '$id_jurusan', '$kelas', '$angkatan')");    
    $hasil_pengguna = mysqli_query($koneksi, "INSERT INTO pengguna VALUES(NULL, NULL, '$nis', '$pass')");


    if(!$hasil){
        echo "<script>alert('gagal memasukkan data');window.location.href='halaman_utama.php?page=tambah_siswa'</script>";
    }else{
        echo "<script>alert('Berhasil Menambahkan Data');window.location.href='halaman_utama.php?page=siswa'</script>";
    }
    
}
?>
<center>
<div class="flex items-center ml-90 justify-center min-h-screen">
    <div class="bg-gray-800 p-8 rounded-xl shadow-lg w-full max-w-2xl">
        <h2 class="text-2xl font-bold text-white text-center mb-6">Tambah Data Siswa</h2>

        <form action="" method="post">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300">NIS</label>
                    <input type="number" name="nis" required class="w-full p-2 border border-gray-700 bg-gray-700 text-white rounded-lg focus:ring-2 focus:ring-gray-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-300">No Absen</label>
                    <input type="number" name="no_absen" autocomplete="off" required class="w-full p-2 border border-gray-700 bg-gray-700 text-white rounded-lg focus:ring-2 focus:ring-gray-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300">Nama Siswa</label>
                    <input type="text" name="nama_siswa" autocomplete="off" required class="w-full p-2 border border-gray-700 bg-gray-700 text-white rounded-lg focus:ring-2 focus:ring-gray-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300">No Telp</label>
                    <input type="text" name="no_telp" autocomplete="off" required class="w-full p-2 border border-gray-700 bg-gray-700 text-white rounded-lg focus:ring-2 focus:ring-gray-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300">Email</label>
                    <input type="email" name="email" autocomplete="off" required class="w-full p-2 border border-gray-700 bg-gray-700 text-white rounded-lg focus:ring-2 focus:ring-gray-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300">Jurusan</label>
                    <select name="jurusan" class="w-full p-2 border border-gray-700 bg-gray-700 text-white rounded-lg focus:ring-2 focus:ring-gray-500">
                        <?php
                        $list = mysqli_query($koneksi, "SELECT * FROM jurusan");
                        while($data = mysqli_fetch_assoc($list)){
                        ?>
                            <option value="<?=$data['Id_Jurusan']?>"> <?=$data['Jurusan']?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300">Kelas</label>
                    <input type="number" name="kelas" autocomplete="off" required class="w-full p-2 border border-gray-700 bg-gray-700 text-white rounded-lg focus:ring-2 focus:ring-gray-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300">Angkatan</label>
                    <input type="number" name="angkatan" autocomplete="off" required class="w-full p-2 border border-gray-700 bg-gray-700 text-white rounded-lg focus:ring-2 focus:ring-gray-500">
                </div>
            </div>

            <div class="flex justify-end mt-6">
                <input type="submit" name="tombol_tambah" value="Simpan" class="bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">
            </div>
        </form>
    </div>
</div>



</center>