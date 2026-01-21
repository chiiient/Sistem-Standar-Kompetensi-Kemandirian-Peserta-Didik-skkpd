<?php
if(isset($_GET['Id_Kegiatan'])){
    $Id_Kegiatan = $_GET['Id_Kegiatan'];
    $hasil_kegiatan = mysqli_query($koneksi, "DELETE FROM kegiatan WHERE Id_Kegiatan='$Id_Kegiatan'");

    if(!$hasil_kegiatan){
        echo "<script>alert('gagal menghapus data');window.location.href='halaman_utama.php?page=kategori_kegiatan'</script>";
    }else{
        echo "<script>alert('berhasil menghapus data');window.location.href='halaman_utama.php?page=kategori_kegiatan'</script>";
    }
}
?>
<div class="flex ml-70 flex-col items-center justify-center min-h-screen px-4">
    <div class="bg-gray-800 p-6 rounded-xl shadow-lg w-full max-w-4xl">
        <h2 class="text-2xl font-bold text-white text-center mb-6">Kategori Kegiatan</h2>

        <div class="flex justify-end mb-4">
            <button onclick="window.location.href='halaman_utama.php?page=tambah_kegiatan';"
                class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-400 transition">
                + Tambah Kategori Kegiatan
            </button>
        </div>

        <!-- Tambahkan overflow-y-auto dan max-h-96 agar tabel bisa di-scroll -->
        <div class="overflow-y-auto max-h-96 border border-gray-600 rounded-lg">
            <table class="w-full text-left border-collapse bg-gray-700 text-white rounded-lg">
                <thead class="sticky top-0 bg-gray-900 text-white">
                    <tr>
                        <th class="p-3 border">No</th>
                        <th class="p-3 border">Jenis Kegiatan</th>
                        <th class="p-3 border">Angka Kredit/Point</th>
                        <th class="p-3 border">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = mysqli_query($koneksi, "SELECT * FROM kategori INNER JOIN kegiatan ON kategori.Id_Kategori = kegiatan.Id_Kategori ORDER BY kategori.Sub_Kategori");

                    $last_kategori_id = null;
                    $no = 1;
                    while ($baris = mysqli_fetch_assoc($query)) {
                        if ($last_kategori_id !== $baris['Id_Kategori']) {
                            if ($last_kategori_id !== null) {
                                echo "<tr><td colspan='4' class='p-2 bg-gray-800'></td></tr>";
                            }
                            echo "<tr class='bg-gray-900'>
                                    <td colspan='3' class='p-3 font-bold'>" . htmlspecialchars($baris['Kategori']) . " - " . htmlspecialchars($baris['Sub_Kategori']) . "</td>
                                    <td class='p-3'>
                                        <a href='halaman_utama.php?page=ubah_kategori_kegiatan&Id_Kategori=" . htmlspecialchars($baris['Id_Kategori']) . "' 
                                            class='text-yellow-400 hover:text-yellow-300 transition'>Update</a>
                                    </td>
                                  </tr>";
                            $no = 1;
                        }
                    ?>
                    <tr class="border-t border-gray-600">
                        <td class="p-3"><?=$no++?></td>
                        <td class="p-3"><?=htmlspecialchars($baris['Jenis_Kegiatan'])?></td>
                        <td class="p-3"><?=htmlspecialchars($baris['Angka_Kredit'])?></td>
                        <td class="p-3 flex space-x-2">
                            <a href="halaman_utama.php?page=ubah_kategori_kegiatan&Id_Kegiatan=<?=htmlspecialchars($baris['Id_Kegiatan'])?>"
                                class="text-green-400 hover:text-green-300 transition">Update</a>
                            <a href="halaman_utama.php?page=kategori_kegiatan&Id_Kegiatan=<?=htmlspecialchars($baris['Id_Kegiatan'])?>"
                                onclick="return confirm('Yakin ingin menghapus kegiatan ini?');"
                                class="text-red-400 hover:text-red-300 transition">Hapus</a>
                        </td>
                    </tr>
                    <?php
                        $last_kategori_id = $baris['Id_Kategori'];
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
