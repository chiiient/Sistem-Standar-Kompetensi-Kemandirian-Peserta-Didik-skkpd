<?php
if(isset($_POST['tombol_tambah'])){
    
    $nama_lengkap       = htmlspecialchars($_POST['nama_lengkap']);
    $username           = htmlspecialchars($_POST['username']);
    $password           = htmlspecialchars($_POST['password']);
    $konfirmasi_pass    = htmlspecialchars($_POST['konfirmasi_pass']);
    
    if($password !== $konfirmasi_pass){
        echo "<script>alert('password dengan konfirmasi password tidak sama');window.location.href='halaman_utama.php?page=tambah_pegawai'</script>";
    }else{
        $hasil_pegawai  = mysqli_query($koneksi, "INSERT INTO pegawai VALUES('$nama_lengkap', '$username')");
        $hasil_pengguna = mysqli_query($koneksi, "INSERT INTO pengguna VALUES(NULL, '$username', NULL, '$password')");

        if(!$hasil_pengguna){
            echo "<script>alert('gagal Memasukkan Data');window.location.href='halaman_utama.php?page=tambah_pegawai'</script>";
        }else{
            echo "<script>alert('Berhasil Menambahkan Data');window.location.href='halaman_utama.php?page=tambah_pegawai'</script>";
        }
    }
}
?>


<center>
<div class="flex gap-10 ml-60 mt-40">
<!-- daftar pegawai -->
<div class="max-w-lg mx-auto mt-6 p-6 bg-gray-800 text-white rounded-lg shadow-md">

    <h3 class="text-xl font-semibold text-center mb-4">Daftar Nama Pegawai</h3>

    <!-- Tambahkan max-h dan overflow-y-auto di sini -->
    <div class="max-h-95 overflow-y-auto space-y-3 text-base">
        <ul>
            <?php    
                $data_pegawai = mysqli_query($koneksi, "SELECT * FROM pegawai");
                while($data = mysqli_fetch_assoc($data_pegawai)){
            ?>
            <li class="p-3 bg-gray-700 rounded-md shadow-md flex justify-between">
                <span class="font-semibold"><?=$data['Username']?> - <?=$data['Nama_Lengkap']?></span>
            </li>
            <?php
                }
            ?>
        </ul>
    </div>
</div>



<!-- tambah pegawai -->
<div class="max-w-lg mx-auto mt-6 p-6 bg-gray-800 text-white rounded-lg shadow-md">
    <h3 class="text-xl font-semibold text-center mb-4">Tambah Pegawai</h3>

    <form action="" method="post" class="space-y-4">
        <div>
            <label class="block text-sm font-medium">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" required
                class="w-full p-3 rounded-md bg-gray-700 border border-gray-600 focus:ring-2 focus:ring-blue-500 text-base">
        </div>

        <div>
            <label class="block text-sm font-medium">Username</label>
            <input type="text" name="username" required
                class="w-full p-3 rounded-md bg-gray-700 border border-gray-600 focus:ring-2 focus:ring-blue-500 text-base">
        </div>

        <div>
            <label class="block text-sm font-medium">Password</label>
            <input type="password" name="password" required autocomplete="off"
                class="w-full p-3 rounded-md bg-gray-700 border border-gray-600 focus:ring-2 focus:ring-blue-500 text-base">
        </div>

        <div>
            <label class="block text-sm font-medium">Konfirmasi Password</label>
            <input type="password" name="konfirmasi_pass" required autocomplete="off"
                class="w-full p-3 rounded-md bg-gray-700 border border-gray-600 focus:ring-2 focus:ring-blue-500 text-base">
        </div>

        <button type="submit" name="tombol_tambah"
            class="w-full py-3 bg-blue-600 hover:bg-blue-700 rounded-md text-white text-base font-semibold transition">
            Simpan
        </button>
    </form>
</div>


</div>
</center>