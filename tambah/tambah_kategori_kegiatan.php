<?php
if(isset($_POST['tombol_tambah'])){
    $kategori       = htmlspecialchars($_GET['kategori']);
    $sub_kategori   = htmlspecialchars($_GET['sub_kategori']);
    $kegiatan       = htmlspecialchars($_POST['kegiatan']);
    $cek_kegiatan   = mysqli_query($koneksi, "SELECT Jenis_Kegiatan FROM kegiatan WHERE Jenis_Kegiatan = '$kegiatan'");
    if(mysqli_num_rows($cek_kegiatan) > 0){
        echo "<script>alert('Data Sudah ada di database, silahkan masukkan jenis kegiatan baru');window.location.href='halaman_utama.php?page=tambah_kegiatan&kategori=".$kategori."&sub_kategori=".$sub_kategori."'</script>";
    }else{
        $kategori       = htmlspecialchars($_POST['kategori']);
        $sub_kategori   = htmlspecialchars($_POST['sub_kategori']);
        $id_kategori    = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT Id_Kategori FROM kategori WHERE Sub_Kategori = '$sub_kategori'"))['Id_Kategori'];
        $point          = htmlspecialchars($_POST['point']);
        
        $hasil = mysqli_query($koneksi, "INSERT INTO kegiatan VALUES(NULL, '$kegiatan', '$point', '$id_kategori')");    
    
        if(!$hasil){
            echo "<script>alert('gagal memasukkan data');window.location.href='halaman_utama.php?page=tambah_kegiatan'</script>";
        }else{
            echo "<script>alert('Berhasil Menambahkan Data');window.location.href='halaman_utama.php?page=kategori_kegiatan'</script>";
        }
    }
    
}
?>

<div class="flex flex-col ml-90 items-center justify-center min-h-screen px-4">
    <div class="bg-gray-800 p-6 rounded-xl shadow-lg w-full max-w-2xl">
        <h2 class="text-2xl font-bold text-white text-center mb-6">Tambah Kegiatan</h2>

        <div class="mb-4">
            <label for="kategori" class="block text-white mb-2">Pilih Kategori:</label>
            <select name="kategori" id="kategori" onchange="pilihKategori(this.value)"
                class="w-full p-2 bg-gray-700 text-white border border-gray-600 rounded-lg">
                <option selected>Pilih Kategori</option>
                <?php
                $list_kategori = mysqli_query($koneksi, "SELECT Kategori FROM kategori GROUP BY Kategori");
                while ($data_kategori = mysqli_fetch_assoc($list_kategori)) {
                ?>
                <option value="<?= $data_kategori['Kategori'] ?>"
                    <?php if (@$_GET['kategori'] == $data_kategori['Kategori']) { echo "selected"; } ?>>
                    <?= $data_kategori['Kategori'] ?>
                </option>
                <?php
                }
                ?>
            </select>
        </div>

        <script>
        function pilihKategori(value) {
            window.location.href = 'halaman_utama.php?page=tambah_kegiatan&kategori=' + value;
        }
        </script>

        <?php
        if (@$_GET['kategori']) {
            $kategori = htmlspecialchars($_GET['kategori']);
        ?>
        <div class="mb-4">
            <label for="sub_kategori" class="block text-white mb-2">Pilih Sub Kategori:</label>
            <select name="sub_kategori" id="sub_kategori" onchange="pilihSubKategori(this.value)"
                class="w-full p-2 bg-gray-700 text-white border border-gray-600 rounded-lg">
                <option selected>Pilih Sub Kategori</option>
                <?php
                $list_kategori = mysqli_query($koneksi, "SELECT Sub_Kategori FROM kategori WHERE Kategori='$kategori'");
                while ($sub_kategori = mysqli_fetch_assoc($list_kategori)) {
                ?>
                <option value="<?= $sub_kategori['Sub_Kategori'] ?>"
                    <?php if (@$_GET['sub_kategori'] == $sub_kategori['Sub_Kategori']) { echo "selected"; } ?>>
                    <?= $sub_kategori['Sub_Kategori'] ?>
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
            window.location.href = `halaman_utama.php?page=tambah_kegiatan&kategori=${kategori}&sub_kategori=${value}`;
        }
        </script>
        <?php
        }
        ?>

        <?php
        if (@$_GET['sub_kategori']) {
            $kategori = htmlspecialchars($_GET['kategori']);
            $sub_kategori = htmlspecialchars($_GET['sub_kategori']);
        ?>
        <form action="" method="post" class="bg-gray-700 p-4 rounded-lg shadow">
            <input type="hidden" name="kategori" value="<?= $kategori ?>">
            <input type="hidden" name="sub_kategori" value="<?= $sub_kategori ?>">

            <datalist id="kegiatan">
                <?php
                $list_kategori = mysqli_query($koneksi, "SELECT Sub_Kategori, Jenis_Kegiatan FROM kegiatan INNER JOIN kategori USING(Id_Kategori) WHERE Sub_Kategori='$sub_kategori'");
                while ($data_kegiatan = mysqli_fetch_assoc($list_kategori)) {
                ?>
                <option value="<?= $data_kegiatan['Jenis_Kegiatan'] ?>"></option>
                <?php
                }
                ?>
            </datalist>

            <div class="mb-4">
                <label for="kegiatan" class="block text-white mb-2">Nama Kegiatan:</label>
                <input type="text" list="kegiatan" name="kegiatan" required
                    class="w-full p-2 bg-gray-800 text-white border border-gray-600 rounded-lg">
            </div>

            <div class="mb-4">
                <label for="point" class="block text-white mb-2">Angka Kredit / Point:</label>
                <input type="number" name="point" required
                    class="w-full p-2 bg-gray-800 text-white border border-gray-600 rounded-lg">
            </div>

            <button type="submit" name="tombol_tambah"
                class="w-full bg-blue-500 text-white p-2 rounded-lg hover:bg-blue-400 transition">
                Simpan
            </button>
        </form>
        <?php
        }
        ?>
    </div>
</div>
