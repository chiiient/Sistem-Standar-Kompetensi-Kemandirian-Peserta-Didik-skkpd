<?php
if (isset($_POST['tombol_tambah'])) {

    $id_jurusan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT Id_Jurusan FROM jurusan ORDER BY Id_Jurusan DESC LIMIT 1"));

    if ($id_jurusan) {
        $angkaTerakhir = intval(substr($id_jurusan['Id_Jurusan'], 1));
        $noUrut = $angkaTerakhir + 1;
    } else {
        $noUrut = 1;
    }
    $Id = "J" . $noUrut;
    $jurusan = $_POST['jurusan'];

    $hasil = mysqli_query($koneksi, "INSERT INTO jurusan VALUES('$Id', '$jurusan')");

    if (!$hasil) {
        echo "<script>alert('Gagal memasukkan data');window.location.href='halaman_utama.php?page=tambah_jurusan'</script>";
    } else {
        echo "<script>alert('Berhasil menambahkan data');window.location.href='halaman_utama.php?page=jurusan'</script>";
    }
}
?>
<center>
<div class="flex items-center ml-90 justify-center min-h-screen">
    <div class="bg-gray-800 p-8 rounded-xl shadow-lg w-full max-w-md">
        <h2 class="text-2xl font-bold text-white text-center mb-6">Tambah Jurusan</h2>

        <form action="" method="post" class="space-y-4">
            <div>
                <label for="jurusan" class="block text-sm font-medium text-gray-300">Nama Jurusan</label>
                <input type="text" id="jurusan" name="jurusan" required
                    class="w-full p-2 border border-gray-700 bg-gray-700 text-white rounded-lg focus:ring-2 focus:ring-gray-500">
            </div>

            <div class="flex justify-end">
                <input type="submit" name="tombol_tambah" value="Simpan"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-500 transition">
            </div>
        </form>
    </div>
</div>
</center>