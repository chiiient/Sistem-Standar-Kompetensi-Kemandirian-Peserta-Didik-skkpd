<?php
if(!@$_COOKIE['level_user']) {
    echo "<script>alert('belum login');window.location.href='../login.php'</script>";
}elseif($_COOKIE['level_user']=='siswa') {
    echo "<script>alert('anda siswa, silahkan kembali');window.location.href='halaman_utama.php?page=sertifikat_siswa'</script>";
}
// Fungsi untuk mendapatkan data sertifikat berdasarkan status dan kegiatan
function getSertifikat($koneksi, $status = '', $kegiatan = '') {
    $whereClause = "WHERE 1"; // Default kondisi WHERE
    
    if (!empty($status)) {
        $whereClause .= " AND Status='" . mysqli_real_escape_string($koneksi, $status) . "'";
    }
    if (!empty($kegiatan)) {
        $whereClause .= " AND Jenis_Kegiatan LIKE '%" . mysqli_real_escape_string($koneksi, $kegiatan) . "%'";
    }

    $query = "SELECT * FROM sertifikat 
              INNER JOIN kegiatan USING(Id_Kegiatan) 
              INNER JOIN kategori USING(Id_Kategori) 
              INNER JOIN siswa USING(NIS) 
              $whereClause ORDER BY Status, Sub_Kategori, Tanggal_Upload ASC";

    $result = mysqli_query($koneksi, $query);
    
    if (mysqli_num_rows($result) > 0) {
        echo "<div class='overflow-x-auto p-4'>";
        echo "<table class='w-full border-collapse shadow-lg rounded-lg overflow-hidden'>
                <thead class='bg-gray-800 text-white'>
                    <tr>
                        <th class='px-4 py-3 text-left'>NIS</th>
                        <th class='px-4 py-3 text-left'>Kategori</th>
                        <th class='px-4 py-3 text-left'>Sub Kategori</th>
                        <th class='px-4 py-3 text-left'>Jenis Kegiatan</th>
                        <th class='px-4 py-3 text-left'>Nama Siswa</th>
                        <th class='px-4 py-3 text-left'>Angkatan</th>
                        <th class='px-4 py-3 text-left'>Status</th>
                        <th class='px-4 py-3 text-left'>Lihat Sertifikat</th>
                    </tr>
                </thead>
                <tbody class='bg-white text-black'>"; // Data background putih, teks hitam
        
        while ($data = mysqli_fetch_assoc($result)) {
            echo "<tr class='border-b hover:bg-gray-100 transition'>
                    <td class='px-4 py-3'>{$data['NIS']}</td>
                    <td class='px-4 py-3'>{$data['Kategori']}</td>
                    <td class='px-4 py-3'>{$data['Sub_Kategori']}</td>
                    <td class='px-4 py-3'>{$data['Jenis_Kegiatan']}</td>
                    <td class='px-4 py-3'>{$data['Nama_Siswa']}</td>
                    <td class='px-4 py-3'>{$data['Angkatan']}</td>
                    <td class='px-4 py-3'>{$data['Status']}</td>
                    <td class='px-4 py-3'>
                        <a href='halaman_utama.php?page=cek_sertifikat&id={$data['Id_Sertifikat']}&file={$data['Sertifikat']}'
                           target='_blank'
                           class='text-teal-500 font-semibold hover:underline'>
                           Lihat File
                        </a>
                    </td>
                  </tr>";
        }
        
        echo "</tbody></table></div>";
        
    } else {
        echo "<p>Tidak ada data</p>";
    }
}


if(@$_POST['tombol_cetak_laporan']){
    setcookie('angkatan', $_POST['angkatan'], time() + (60 * 60 * 24 * 7), '/');
    setcookie('status', $_POST['status'], time() + (60 * 60 * 24 * 7), '/');
    echo "<script>window.location.href='../cetak/laporan/laporan.php';</script>";
}

?>
<center class="">
    <form method="POST" action="" class=" bg-gray-800 p-6 ml-10 mt-10 rounded-lg shadow-md w-70 text-white">
        <div class="mb-4">
            <label for="status" class="block text-sm font-medium">Pilih Status:</label>
            <select name="status" class="w-full mt-1 p-2 rounded bg-gray-700 border border-gray-600 text-white">
                <option value="">Semua</option>
                <option value="Menunggu Validasi">Menunggu Validasi</option>
                <option value="Tidak Valid">Tidak Valid</option>
                <option value="Valid">Sudah Tervalidasi</option>
            </select>
        </div>

        <div class="mb-4">
            <label for="kegiatan" class="block text-sm font-medium">Pilih Kegiatan:</label>
            <select name="kegiatan" class="w-full mt-1 p-2 rounded bg-gray-700 border border-gray-600 text-white">
                <option value="">Semua</option>
                <?php
                $list_kegiatan = mysqli_query($koneksi, "SELECT DISTINCT Jenis_Kegiatan FROM kegiatan");
                while ($data_kegiatan = mysqli_fetch_assoc($list_kegiatan)) {
                    echo "<option value='{$data_kegiatan['Jenis_Kegiatan']}'>{$data_kegiatan['Jenis_Kegiatan']}</option>";
                }
                ?>
            </select>
        </div>

        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Cari
        </button>
    </form>
</center>

<br><br>
<center>
    <button type="button" onclick="document.getElementById('exampleModal').showModal();"
        class="bg-gray-800 mt-10 ml-2 hover:bg-gray-900 text-white font-bold py-2 px-4 rounded shadow-md transition duration-300">
        Cetak Laporan
    </button>

    <dialog id="exampleModal" class="p-6 bg-gray-800 text-white ml-65 mt-80  rounded-lg shadow-lg w-96">
        <form method="post">
            <h2 class="text-lg font-semibold mb-4">Saring/Filter</h2>

            <div class="mb-4">
                <label for="angkatan" class="block text-sm font-medium">Pilih Angkatan:</label>
                <select name="angkatan" id="angkatan"
                    class="w-full mt-1 p-2 rounded bg-gray-700 border border-gray-600 text-white">
                    <option hidden value="">Pilih Angkatan</option>
                    <option value="semua">Semua</option>
                    <?php
                    $data_angkatan = mysqli_query($koneksi, "SELECT Angkatan FROM siswa GROUP BY Angkatan");
                    while($angkatan = mysqli_fetch_assoc($data_angkatan)){
                    ?>
                    <option value="<?=$angkatan['Angkatan']?>"><?=$angkatan['Angkatan']?></option>
                    <?php
                    }
                    ?>
                </select>
            </div>

            <div class="mb-4">
                <label for="status" class="block text-sm font-medium">Pilih Status:</label>
                <select name="status" id="status"
                    class="w-full mt-1 p-2 rounded bg-gray-700 border border-gray-600 text-white">
                    <option hidden value="">Pilih Status</option>
                    <option value="semua">Semua</option>
                    <?php
                    $data_status = mysqli_query($koneksi, "SELECT Status FROM sertifikat GROUP BY Status");
                    while($status = mysqli_fetch_assoc($data_status)){
                    ?>
                    <option value="<?=$status['Status']?>"><?=$status['Status']?></option>
                    <?php
                    }
                    ?>
                </select>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('exampleModal').close();"
                    class="bg-gray-600 hover:bg-gray-700 text-white py-2 px-4 rounded transition duration-300">
                    Batal
                </button>
                <input type="submit" name="tombol_cetak_laporan" value="Cetak Laporan"
                    class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition duration-300 cursor-pointer">
            </div>
        </form>
    </dialog>
</center>

<br><br>

<?php
// Ambil nilai filter dari form
if (isset($_POST['status'])) {
    $status = $_POST['status'];
} else {
    $status = '';
}

if (isset($_POST['kegiatan'])) {
    $kegiatan = $_POST['kegiatan'];
} else {
    $kegiatan = '';
}

// Tampilkan hasil pencarian
getSertifikat($koneksi, $status, $kegiatan);
?>