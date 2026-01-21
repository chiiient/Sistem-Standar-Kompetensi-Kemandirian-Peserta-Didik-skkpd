<?php
if(!@$_COOKIE['level_user']) {
    echo "<script>alert('belum login');window.location.href='../login.php'</script>";
}elseif($_COOKIE['level_user']=='siswa') {
    echo "<script>alert('anda siswa, silahkan kembali ke halaman utama siswa');window.location.href='halaman_utama.php?page=upload_sertifikat'</script>";
}

if(isset($_GET['nis'])){ 
    $nis = $_GET['nis'];

    $delete_pengguna = mysqli_query($koneksi, "DELETE FROM pengguna WHERE NIS='$nis'");
    $delete_sertifikat = mysqli_query($koneksi, "DELETE FROM sertifikat WHERE NIS='$nis'");
    $delete_siswa = mysqli_query($koneksi, "DELETE FROM siswa WHERE NIS='$nis'");
   
    if(!$delete_siswa){
        echo "<script>alert('gagal menghapus data');window.location.href='halaman_utama.php?page=siswa'</script>";
    }else{
        echo "<script>alert('berhasil menghapus data');window.location.href='halaman_utama.php?page=siswa'</script>";
    }
}
?>
<center class="h-full w-full">
<div class="flex flex-col items-center gap-4 mb-6">
    <h2 class="text-2xl font-bold text-gray-800 uppercase tracking-wide">📋 Daftar Siswa</h2>
    <button 
        onclick="window.location.href='halaman_utama.php?page=tambah_siswa';" 
        class="w-full max-w-md bg-blue-600 text-white px-5 py-3 rounded-lg shadow-md hover:bg-blue-700 transition-all flex items-center justify-center gap-2">
        ➕ Tambah Siswa
    </button>
</div>

    <div class="flex hidden lg:block w-full h-full justify-center mt-2 ">
    <div class="w-full rounded-lg shadow-lg overflow-hidden border-gray-300">
        <div class="overflow-y-auto max-w-full max-h-170 overflow-x-auto"> <!-- Tambahkan overflow-x-auto -->
            <table class="border-collapse w-full text-center min-w-max"> <!-- Tambahkan min-w-max -->
                <thead class="bg-gray-800 text-white sticky top-0">
                    <tr>
                        <th class="p-3 border border-gray-400">NIS</th>
                        <th class="p-3 border border-gray-400">Nama</th>
                        <th class="p-3 border border-gray-400">Absen</th>
                        <th class="p-3 border border-gray-400">Jurusan</th>
                        <th class="p-3 border border-gray-400">Kelas</th>
                        <th class="p-3 border border-gray-400">Angkatan</th>
                        <th class="p-3 border border-gray-400">Email</th>
                        <th class="p-3 border border-gray-400">No. Telp</th>
                        <th class="p-3 border border-gray-400">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white text-gray-800">
                    <?php      
                    $data_siswa = mysqli_query($koneksi, "SELECT * FROM siswa INNER JOIN jurusan USING(Id_Jurusan)");
                    while($data = mysqli_fetch_assoc($data_siswa)){
                    ?>
                    <tr class="border-b border-gray-300 even:bg-gray-100 hover:bg-gray-200 transition">
                        <td class="p-3 border border-gray-300"><?= $data['NIS'] ?></td>
                        <td class="p-3 border border-gray-300 text-left"><?= $data['Nama_Siswa'] ?></td>
                        <td class="p-3 border border-gray-300"><?= $data['No_Absen'] ?></td>
                        <td class="p-3 border border-gray-300"><?= $data['Jurusan'] ?></td>
                        <td class="p-3 border border-gray-300"><?= $data['Kelas'] ?></td>
                        <td class="p-3 border border-gray-300"><?= $data['Angkatan'] ?></td>
                        <td class="p-3 border border-gray-300 text-left"><?= $data['Email'] ?></td>
                        <td class="p-3 border border-gray-300"><?= $data['No_Telp'] ?></td>
                        <td class="p-3 flex gap-3 justify-center">
                            <a href="halaman_utama.php?page=ubah_siswa&nis=<?= $data['NIS'] ?>"
                                class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 transition">Update</a>
                            <a href="halaman_utama.php?page=siswa&nis=<?= $data['NIS'] ?>"
                                onclick="return confirm('Yakin mau hapus?');"
                                class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition">Delete</a>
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
<div class="lg:hidden w-full">
    <?php      
    $data_siswa = mysqli_query($koneksi, "SELECT * FROM siswa INNER JOIN jurusan USING(Id_Jurusan)");
    while($data = mysqli_fetch_assoc($data_siswa)){
    ?>
    <div class="bg-white mb-4 rounded-lg shadow-md overflow-hidden border border-gray-300">
        <div class="bg-gray-800 text-white p-3 flex justify-between items-center">
            <div class="font-bold"><?= $data['Nama_Siswa'] ?></div>
            <div class="text-sm">NIS: <?= $data['NIS'] ?></div>
        </div>
        
        <div class="p-4">
            <div class="grid grid-cols-2 gap-2 text-sm">
                <div class="font-semibold">Absen:</div>
                <div><?= $data['No_Absen'] ?></div>
                
                <div class="font-semibold">Jurusan:</div>
                <div><?= $data['Jurusan'] ?></div>
                
                <div class="font-semibold">Kelas:</div>
                <div><?= $data['Kelas'] ?></div>
                
                <div class="font-semibold">Angkatan:</div>
                <div><?= $data['Angkatan'] ?></div>
                
                <div class="font-semibold">Email:</div>
                <div class="break-all"><?= $data['Email'] ?></div>
                
                <div class="font-semibold">No. Telp:</div>
                <div><?= $data['No_Telp'] ?></div>
            </div>
            
            <div class="mt-4 flex gap-2">
                <a href="halaman_utama.php?page=ubah_siswa&nis=<?= $data['NIS'] ?>"
                    class="bg-blue-500 text-white px-4 py-2 rounded-lg flex-1 text-center hover:bg-blue-600 transition">Update</a>
                <a href="halaman_utama.php?page=siswa&nis=<?= $data['NIS'] ?>"
                    onclick="return confirm('Yakin mau hapus?');"
                    class="bg-red-500 text-white px-4 py-2 rounded-lg flex-1 text-center hover:bg-red-600 transition">Delete</a>
            </div>
        </div>
    </div>
    <?php
    }
    ?>
</div>
