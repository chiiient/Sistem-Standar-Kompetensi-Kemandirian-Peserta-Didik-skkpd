<?php
if(!@$_COOKIE['level_user']) {
    echo "<script>alert('belum login');window.location.href='../login.php'</script>";
}elseif($_COOKIE['level_user']=='operator') {
    echo "<script>alert('anda operator, silahkan kembali');window.location.href='halaman_utama.php?page=sertifikat'</script>";
}
$nis = $_COOKIE['nis'];
// Fungsi untuk mendapatkan data sertifikat berdasarkan status dan kegiatan
function getSertifikat($koneksi, $status = '', $kegiatan = '') {
    $whereClause = "WHERE 1"; // Default kondisi WHERE
    
    if (!empty($status)) {
        $whereClause .= " AND Status='" . mysqli_real_escape_string($koneksi, $status) . "'";
    }
    if (!empty($kegiatan)) {
        $whereClause .= " AND Jenis_Kegiatan LIKE '%" . mysqli_real_escape_string($koneksi, $kegiatan) . "%'";
    }

    $nis = $_COOKIE['nis'];
    $query = "SELECT * FROM sertifikat 
              INNER JOIN kegiatan USING(Id_Kegiatan) 
              INNER JOIN kategori USING(Id_Kategori) 
              INNER JOIN siswa USING(NIS) 
              $whereClause AND NIS='$nis' ORDER BY Status, Sub_Kategori, Tanggal_Upload ASC";

    $result = mysqli_query($koneksi, $query);
    
    if (mysqli_num_rows($result) > 0) {
        echo '<div class="w-full overflow-x-auto">';
        echo '<table class="w-full text-sm bg-gray-900 shadow-md rounded-lg overflow-hidden">';
        echo '<thead class="bg-gray-800 text-white">
                <tr>
                    <th class="p-2 text-center">Kategori</th>
                    <th class="p-2 text-center">Sub Kategori</th>
                    <th class="p-2 text-center">Jenis Kegiatan</th>
                    <th class="p-2 text-center">Nama Siswa</th>
                    <th class="p-2 text-center">Angkatan</th>
                    <th class="p-2 text-center">Status</th>
                    <th class="p-2 text-center">Lihat</th>
                </tr>
              </thead>
              <tbody>';
        
        while ($data = mysqli_fetch_assoc($result)) {
            $statusClass = '';
            if($data['Status'] == 'Valid') {
                $statusClass = 'text-green-400 font-medium';
            } elseif($data['Status'] == 'Tidak Valid') {
                $statusClass = 'text-red-400 font-medium';
            } elseif($data['Status'] == 'Menunggu Validasi') {
                $statusClass = 'text-yellow-400 font-medium';
            }
            
            echo '<tr class="border-b border-gray-700 hover:bg-gray-700">
                    <td class="p-2 text-gray-300">' . $data['Kategori'] . '</td>
                    <td class="p-2 text-gray-300">' . $data['Sub_Kategori'] . '</td>
                    <td class="p-2 text-gray-300">' . $data['Jenis_Kegiatan'] . '</td>
                    <td class="p-2 text-gray-300">' . $data['Nama_Siswa'] . '</td>
                    <td class="p-2 text-gray-300 text-center">' . $data['Angkatan'] . '</td>
                    <td class="p-2 ' . $statusClass . ' text-center">' . $data['Status'] . '</td>
                    <td class="p-2 text-center"><a href="halaman_utama.php?page=cek_sertifikat_siswa&id=' . $data['Id_Sertifikat'] . '&file=' . $data['Sertifikat'] . '" target="_blank" class="text-blue-400 hover:text-blue-300 underline">Lihat</a></td>
                  </tr>';
        }
        echo '</tbody></table></div>';
    } else {
        echo '<div class="text-center p-3 bg-gray-700 rounded-lg text-gray-300 text-sm">Tidak ada data</div>';
    }
}
?>
<!-- Main container with Tailwind -->
<div class="container mx-auto px-2 py-4 bg-white text-white">
    <div class="max-w-3xl mx-auto p-4 rounded-lg shadow-md bg-gray-900">
        
        <!-- Summary Table -->
        <div class="mb-4">
            <h2 class="text-lg font-bold text-center text-gray-200 mb-2">Ringkasan Sertifikat</h2>
            <table class="mx-auto text-sm bg-gray-900 rounded-lg overflow-hidden shadow-md w-full sm:w-4/5">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="p-2 text-left">Keterangan</th>
                        <th class="p-2 text-left">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b border-gray-700">
                        <td class="p-2 font-medium text-gray-300">Point Terkumpul</td>
                        <td class="p-2">
                            <?php
                            $total_point = mysqli_fetch_row(mysqli_query($koneksi, "SELECT SUM(Angka_Kredit) FROM sertifikat INNER JOIN kegiatan USING(Id_Kegiatan) WHERE Status='Valid' AND NIS='$nis'"))[0];
                            echo '<span class="font-semibold text-gray-200">' . $total_point . '/30 Point</span>';
                            
                            if ($total_point >= 30) {
                                echo '<br><a href="../cetak/sertifikat_skkpd/generate_sertifikat.php" class="inline-block mt-1 bg-green-600 hover:bg-green-700 text-white py-1 px-2 rounded text-xs">Cetak Sertifikat SKKPd</a>';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr class="border-b border-gray-700 bg-gray-800">
                        <td class="p-2 font-medium text-gray-300">Menunggu Validasi</td>
                        <td class="p-2">
                            <?php
                            $total_point = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM sertifikat WHERE Status='Menunggu Validasi' AND NIS='$nis'"))[0];
                            echo '<span class="text-yellow-400 font-semibold">' . $total_point . ' Sertifikat</span>';
                            ?>
                        </td>
                    </tr>
                    <tr class="border-b border-gray-700">
                        <td class="p-2 font-medium text-gray-300">Tidak Valid</td>
                        <td class="p-2">
                            <?php
                            $total_point = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM sertifikat WHERE Status='Tidak Valid' AND NIS='$nis'"))[0];
                            echo '<span class="text-red-400 font-semibold">' . $total_point . ' Sertifikat</span>';
                            ?>
                        </td>
                    </tr>
                    <tr class="bg-gray-800">
                        <td class="p-2 font-medium text-gray-300">Valid</td>
                        <td class="p-2">
                            <?php
                            $total_point = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM sertifikat WHERE Status='Valid' AND NIS='$nis'"))[0];
                            echo '<span class="text-green-400 font-semibold">' . $total_point . ' Sertifikat</span>';
                            ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Button and Filter -->
        <div class="flex flex-col items-center mb-4">
            <button onclick="window.location.href='halaman_utama.php?page=upload_sertifikat';" class="mb-3 bg-blue-600 hover:bg-blue-700 text-white py-1 px-3 rounded text-sm flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
                Upload Sertifikat
            </button>
            
            <form method="POST" action="" class="bg-gray-700 p-3 rounded-lg shadow-sm w-full max-w-xl">
                <div class="flex flex-wrap items-center justify-center gap-2 text-sm">
                    <div class="flex items-center">
                        <label for="status" class="mr-1 text-gray-300 font-medium">Status:</label>
                        <select name="status" class="form-select rounded border border-gray-600 p-1 bg-gray-800 text-white text-sm">
                            <option value="">Semua</option>
                            <option value="Menunggu Validasi">Menunggu Validasi</option>
                            <option value="Tidak Valid">Tidak Valid</option>
                            <option value="Valid">Sudah Tervalidasi</option>
                        </select>
                    </div>
                    
                    <div class="flex items-center">
                        <label for="kegiatan" class="mr-1 text-gray-300 font-medium">Kegiatan:</label>
                        <select name="kegiatan" class="form-select rounded border border-gray-600 p-1 bg-gray-800 text-white text-sm">
                            <option value="">Semua</option>
                            <?php
                            $list_kegiatan = mysqli_query($koneksi, "SELECT DISTINCT Jenis_Kegiatan FROM kegiatan");
                            while ($data_kegiatan = mysqli_fetch_assoc($list_kegiatan)) {
                                echo "<option value='{$data_kegiatan['Jenis_Kegiatan']}'>{$data_kegiatan['Jenis_Kegiatan']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    <input type="submit" value="Cari" class="bg-blue-600 hover:bg-blue-700 text-white py-1 px-3 rounded cursor-pointer text-sm">
                </div>
            </form>
        </div>

        <!-- Certificate Table -->
        <div class="mt-4">
            <h2 class="text-lg font-bold text-center text-gray-200 mb-2">Daftar Sertifikat</h2>
            <?php
            // Ambil nilai filter dari form
            $status = isset($_POST['status']) ? $_POST['status'] : '';
            $kegiatan = isset($_POST['kegiatan']) ? $_POST['kegiatan'] : '';

            // Tampilkan hasil pencarian
            getSertifikat($koneksi, $status, $kegiatan);
            ?>
        </div>
    </div>
</div>