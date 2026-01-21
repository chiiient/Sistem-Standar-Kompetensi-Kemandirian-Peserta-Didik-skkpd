<?php

$id = $_GET['id'];
// Mengambil nilai 'id' dari parameter URL dan menyimpannya dalam variabel $id.

include "../koneksi.php";
// Menyertakan file koneksi.php yang berisi konfigurasi koneksi ke database.

$data_update = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM jurusan WHERE Id_Jurusan='$id'"));
// Menjalankan query SQL untuk mengambil data jurusan berdasarkan Id_Jurusan yang diberikan dan menyimpan hasilnya dalam array asosiatif $data_update.

// Proses update data jurusan
if(isset($_POST['tombol_update'])){
    // Memeriksa apakah form telah disubmit dengan memeriksa apakah tombol dengan nama 'tombol_update' ada dalam $_POST.

    $jurusan = $_POST['jurusan'];
    // Mengambil nilai dari input form dengan nama 'jurusan' dan menyimpannya dalam variabel $jurusan.

    $hasil = mysqli_query($koneksi, "UPDATE jurusan SET Jurusan = '$jurusan' WHERE Id_Jurusan = '$id'");
    // Menjalankan query SQL untuk mengupdate data jurusan berdasarkan Id_Jurusan yang diberikan.

    if(!$hasil){
        // Jika query update gagal, tampilkan pesan alert 'gagal update data jurusan' dan arahkan kembali ke halaman ubah_jurusan dengan parameter id yang sama.
        echo "<script>alert('gagal update data jurusan');window.location.href='halaman_utama.php?page=ubah_jurusan&id=$id'</script>";
    }else{
        // Jika query update berhasil, tampilkan pesan alert 'berhasil update data jurusan' dan arahkan ke halaman jurusan.
        echo "<script>alert('berhasil update data jurusan');window.location.href='halaman_utama.php?page=jurusan'</script>";
    }

}

?>
<div class="flex items-center justify-center ml-90 min-h-screen">
    <div class="bg-gray-800 p-8 rounded-xl shadow-lg w-full max-w-md">
        <h2 class="text-2xl font-bold text-white text-center mb-6">Edit Jurusan</h2>

        <form action="" method="post" class="space-y-4">
            <div>
                <label for="jurusan" class="block text-sm font-medium text-gray-300">Nama Jurusan</label>
                <input type="text" id="jurusan" name="jurusan" autocomplete="off" 
                    value="<?=$data_update['Jurusan']?>" required
                    class="w-full p-2 border border-gray-700 bg-gray-700 text-white rounded-lg focus:ring-2 focus:ring-gray-500">
            </div>

            <div class="flex justify-end">
                <input type="submit" name="tombol_update" value="Update"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-400 transition">
            </div>
        </form>
    </div>
</div>
