<?php
if(!@$_COOKIE['level_user']) {
    echo "<script>alert('belum login');window.location.href='../login.php'</script>";
}elseif($_COOKIE['level_user']=='operator') {
    echo "<script>alert('anda operator, silahkan kembali');window.location.href='halaman_utama.php?page=sertifikat'</script>";
}
$nis            = $_COOKIE['nis'];

if(isset($_POST['tombol_upload']) && isset($_FILES["sertifikat"])){
    $tgl_Upload     = date("Y-m-d");
    $sertifikat     = $_FILES["sertifikat"]['name'];
    $kegiatan       = htmlspecialchars($_POST['jenis_kegiatan']);
    $id_kegiatan    = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT Id_Kegiatan FROM kegiatan WHERE Jenis_Kegiatan = '$kegiatan'"))['Id_Kegiatan'];
    $file           = $_FILES["sertifikat"];
    $folder         = "../sertifikat/";
    $ekstensi       = strtolower(pathinfo($_FILES["sertifikat"]['name'], PATHINFO_EXTENSION));
    $ukuran         = $file["size"];


    // Validasi file atau cek file
    if ($ekstensi !== "pdf") {
        echo "Hanya file .pdf yang diperbolehkan!";
    } elseif ($ukuran > 2097152) { // 2MB dalam byte
        echo "Ukuran file terlalu besar! Maksimal 2MB.";
    } else {
        // Generate nama file baru dengan format NIS + 5 random karakter
        do {
            $randomString = substr(str_shuffle("abcdefghijklmnopqrstuvwxyz0123456789"), 0, 5);
            $newFileName = $nis . $randomString . ".pdf";
            $targetFile = $folder . $newFileName;
        } while (file_exists($targetFile)); // Cek apakah file sudah ada, jika ada buat ulang
        
        // Proses upload
        if (move_uploaded_file($file["tmp_name"], $targetFile)) {
            $hasil = mysqli_query($koneksi, "INSERT INTO sertifikat VALUES(NULL, '$tgl_Upload', NULL, '$newFileName', 'Menunggu Validasi', NULL, '$nis', '$id_kegiatan')");

            $id = mysqli_fetch_row(mysqli_query($koneksi, "SELECT LAST_INSERT_ID()"))[0];
            
            if ($hasil) {
                echo "<script>alert('Berhasil Mengunggah Sertifikat');window.location.href='halaman_utama.php?page=cek_sertifikat_siswa&id=".$id."&file=".$newFileName."'
</script>";
} else {
echo "Gagal Mengunggah File: " . mysqli_error($koneksi);
}
}
}
}
?>

<div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <div class="bg-gray-800 px-6 py-4">
                <h2 class="text-2xl font-bold text-white text-center">Unggah Sertifikat</h2>
            </div>
            
            <div class="p-6">
                <div class="flex flex-col space-y-6">
                    <!-- Kategori -->
                    <div class="flex flex-col">
                        <label for="kategori" class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                        <select name="kategori" id="kategori" onchange="pilihKategori(this.options[this.selectedIndex].value)" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm">
                            <option value="">Pilih Kategori</option>
                            <?php
                            $list_kategori = mysqli_query($koneksi, "SELECT Kategori FROM kategori GROUP BY Kategori");
                            while($data_kategori = mysqli_fetch_assoc($list_kategori)){
                            ?>
                            <option value="<?=$data_kategori['Kategori']?>"
                                <?php if(@$_GET['kategori']==$data_kategori['Kategori']){ echo "selected";}?>>
                                <?=$data_kategori['Kategori']?>
                            </option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>

                    <script>
                    function pilihKategori(value) {
                        window.location.href = 'halaman_utama.php?page=upload_sertifikat&kategori=' + value;
                    }
                    </script>

                    <?php
                    if(@$_GET['kategori']){
                        $kategori = htmlspecialchars($_GET['kategori']);                
                    ?>
                    <!-- Sub Kategori -->
                    <div class="flex flex-col">
                        <label for="sub_kategori" class="block text-sm font-medium text-gray-700 mb-2">Sub Kategori</label>
                        <select name="sub_kategori" id="sub_kategori" onchange="pilihSubKategori(this.options[this.selectedIndex].value)" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm">
                            <option value="">Pilih Sub Kategori</option>
                            <?php
                            $list_kategori = mysqli_query($koneksi, "SELECT Sub_Kategori FROM kategori WHERE Kategori='$kategori'");
                            while($sub_kategori = mysqli_fetch_assoc($list_kategori)){
                            ?>
                            <option value="<?=$sub_kategori['Sub_Kategori']?>"
                                <?php if(@$_GET['sub_kategori']==$sub_kategori['Sub_Kategori']){ echo "selected";}?>>
                                <?=$sub_kategori['Sub_Kategori']?>
                            </option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>

                    <script>
                    function pilihSubKategori(value) {
                        const urlParams = new URLSearchParams(window.location.search);
                        const kategori = urlParams.get('kategori');
                        window.location.href =
                            `halaman_utama.php?page=upload_sertifikat&kategori=${kategori}&sub_kategori=${value}`;
                    }
                    </script>
                    <?php
                    }
                    ?>

                    <?php
                    if(@$_GET['sub_kategori']){
                        $kategori = htmlspecialchars($_GET['kategori']);
                        $sub_kategori = htmlspecialchars($_GET['sub_kategori']);   
                        @$Id_Kategori = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT Id_Kategori FROM kategori WHERE Sub_Kategori = '$sub_kategori'"))['Id_Kategori'];         
                    ?>
                    <!-- Jenis Kegiatan -->
                    <div class="flex flex-col">
                        <label for="jenis_kegiatan" class="block text-sm font-medium text-gray-700 mb-2">Jenis Kegiatan</label>
                        <select name="jenis_kegiatan" id="jenis_kegiatan" onchange="pilihJenisKegiatan(this.value)" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm">
                            <option value="">Pilih Jenis Kegiatan</option>
                            <?php
                            // Ambil daftar kegiatan berdasarkan kategori
                            $list_kategori = mysqli_query($koneksi, "SELECT Jenis_Kegiatan FROM kegiatan WHERE Id_Kategori='$Id_Kategori'");
                            
                            // Ambil daftar kegiatan yang sudah diikuti oleh siswa (untuk disable option)
                            $list_kegiatan = mysqli_query($koneksi, "SELECT Jenis_Kegiatan FROM kegiatan INNER JOIN sertifikat USING(Id_Kegiatan) INNER JOIN kategori USING(Id_Kategori) WHERE NIS='$nis' AND Kategori='wajib' GROUP BY Jenis_Kegiatan");
                            
                            // Buat array untuk menyimpan kegiatan yang sudah diikuti
                            $kegiatan_terdaftar = [];
                            while ($row = mysqli_fetch_assoc($list_kegiatan)) {
                                $kegiatan_terdaftar[] = $row['Jenis_Kegiatan'];
                            }

                            // Loop daftar kegiatan dan tampilkan dalam <option>
                            while ($jenis_kegiatan = mysqli_fetch_assoc($list_kategori)) {
                                $nama_kegiatan = $jenis_kegiatan['Jenis_Kegiatan'];
                                $isDisabled = in_array($nama_kegiatan, $kegiatan_terdaftar) ? "disabled" : "";
                                $isSelected = (isset($_GET['jenis_kegiatan']) && $_GET['jenis_kegiatan'] === $nama_kegiatan) ? "selected" : "";
                            ?>
                            <option value="<?= htmlspecialchars($nama_kegiatan) ?>" <?= $isDisabled ?> <?= $isSelected ?>>
                                <?= htmlspecialchars($nama_kegiatan) ?>
                            </option>
                            <?php
                            }
                            ?>
                        </select>
                    </div>

                    <script>
                    function pilihJenisKegiatan(value) {
                        const urlParams = new URLSearchParams(window.location.search);
                        const kategori = urlParams.get('kategori');
                        const sub_kategori = urlParams.get('sub_kategori');
                        window.location.href =
                            `halaman_utama.php?page=upload_sertifikat&kategori=${kategori}&sub_kategori=${sub_kategori}&jenis_kegiatan=${value}`;
                    }
                    </script>
                    <?php
                    }
                    ?>

                    <?php
                    if(@$_GET['jenis_kegiatan']){
                        $kategori = htmlspecialchars($_GET['kategori']);
                        $sub_kategori = htmlspecialchars($_GET['sub_kategori']);
                        $jenis_kegiatan = htmlspecialchars($_GET['jenis_kegiatan']);   
                    ?>
                    <!-- Form Upload -->
                    <form action="" method="post" enctype="multipart/form-data" class="space-y-6">
                        <input type="text" hidden name="jenis_kegiatan" value="<?=$jenis_kegiatan?>">
                        
                        <div class="flex flex-col">
                            <label for="file-upload" class="block text-sm font-medium text-gray-700 mb-2">Sertifikat</label>
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                                <div class="space-y-1 text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4h-12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div class="flex text-sm text-gray-600">
                                        <label for="file-upload" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                            <span>Unggah berkas</span>
                                            <input id="file-upload" name="sertifikat" type="file" class="sr-only" accept=".pdf" required>
                                        </label>
                                        <p class="pl-1">atau seret dan lepas</p>
                                    </div>
                                    <p class="text-xs text-gray-500">
                                        PDF hingga 2MB
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-center">
                            <button type="submit" name="tombol_upload" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-gray-700 hover:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Unggah Sertifikat
                            </button>
                        </div>
                    </form>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>