<?php
if (isset($_GET['id'])) {

    $id_jurusan = $_GET['id'];
    $hasil_jurusan = mysqli_query($koneksi, "DELETE FROM jurusan WHERE Id_Jurusan='$id_jurusan'");

    if (!$hasil_jurusan) {
        echo "<script>alert('Gagal menghapus data');window.location.href='halaman_utama.php?page=jurusan'</script>";
    } else {
        echo "<script>alert('Berhasil menghapus data');window.location.href='halaman_utama.php?page=jurusan'</script>";
    }
}
?>
<center>
    <div class="flex items-center ml-90 justify-center min-h-screen">
        <div class="bg-gray-800 p-8 rounded-xl shadow-lg w-full max-w-2xl">
            <h2 class="text-2xl font-bold text-white text-center mb-6">Data Jurusan</h2>

            <div class="flex justify-center mb-4">
                <button onclick="window.location.href='halaman_utama.php?page=tambah_jurusan';"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-500 transition">
                    + Tambah Jurusan
                </button>
            </div>

            <div class="overflow-hidden rounded-lg border border-gray-700">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-700 text-white">
                            <th class="p-3">No</th>
                            <th class="p-3">Nama Jurusan</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-300">
                        <?php
                        $no = 1;
                        $data_jurusan = mysqli_query($koneksi, "SELECT * FROM jurusan");
                        while ($data = mysqli_fetch_assoc($data_jurusan)) {
                            ?>
                            <tr class="border-b border-gray-700">
                                <td class="p-3"><?= $no++ ?></td>
                                <td class="p-3"><?= $data['Jurusan']; ?></td>
                                <td class="p-3">
                                    <a href="halaman_utama.php?page=ubah_jurusan&id=<?= $data['Id_Jurusan'] ?>"
                                        class="text-blue-600 hover:underline">Update</a> |
                                    <?php
                                    $id_cek = $data['Id_Jurusan'];
                                    $cek_data = mysqli_query($koneksi, "SELECT Id_Jurusan FROM siswa WHERE Id_Jurusan='$id_cek'");
                                    if (mysqli_num_rows($cek_data) > 0) {
                                        ?>
                                        <span class="text-gray-500 cursor-not-allowed">Delete</span>
                                        <?php
                                    } else {
                                        ?>
                                        <a onclick="return confirm('Yakin mau hapus?');"
                                            href="halaman_utama.php?page=jurusan&id=<?= $data['Id_Jurusan'] ?>"
                                            class="text-red-400 hover:underline">Delete</a>
                                        <?php
                                    }
                                    ?>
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

</center>