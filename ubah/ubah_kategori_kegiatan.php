<center>
    <?php
if(@$_GET['Id_Kegiatan']){
    $id_kegiatan = htmlspecialchars($_GET['Id_Kegiatan']);
    $data_update = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM kategori INNER JOIN kegiatan USING(Id_Kategori) WHERE Id_Kegiatan='$id_kegiatan'"));

    if(isset($_POST['tombol_update'])){
        $kegiatan       = htmlspecialchars($_POST['kegiatan']);
        $kategori       = htmlspecialchars($_POST['kategori']);
        $sub_kategori   = htmlspecialchars($_POST['sub_kategori']);
        $point          = htmlspecialchars($_POST['point']);
        
        $hasil = mysqli_query($koneksi, "UPDATE kegiatan SET Jenis_Kegiatan='$kegiatan', Angka_Kredit='$point' WHERE Id_Kegiatan = '$id_kegiatan'");    

        if(!$hasil){
            echo "<script>alert('gagal memasukkan data');window.location.href='halaman_utama.php?page=ubah_kategori_kegiatan&Id_Kegiatan=".$id_kegiatan."'</script>";
        }else{
            echo "<script>alert('Berhasil Memperbarui Data');window.location.href='halaman_utama.php?page=kategori_kegiatan'</script>";
        }
    }  
?>



<div class="flex flex-col ml-90 items-center justify-center min-h-screen px-4">
    <div class="bg-gray-800 p-6 rounded-xl shadow-lg w-full max-w-2xl">
        <h2 class="text-2xl font-bold text-white text-center mb-6">Edit Kegiatan</h2>

        <form action="" method="post" class="bg-gray-700 p-4 rounded-lg shadow">
            <div class="mb-4">
                <label for="kategori" class="block text-white mb-2">Kategori:</label>
                <input type="text" name="kategori" id="kategori" readonly required
                    value="<?= $data_update['Kategori'] ?>"
                    class="w-full p-2 bg-gray-800 text-white border border-gray-600 rounded-lg">
            </div>

            <div class="mb-4">
                <label for="sub_kategori" class="block text-white mb-2">Sub Kategori:</label>
                <input type="text" name="sub_kategori" id="sub_kategori" readonly required
                    value="<?= $data_update['Sub_Kategori'] ?>"
                    class="w-full p-2 bg-gray-800 text-white border border-gray-600 rounded-lg">
            </div>

            <div class="mb-4">
                <label for="kegiatan" class="block text-white mb-2">Nama Kegiatan:</label>
                <input type="text" name="kegiatan" id="kegiatan" autofocus required
                    value="<?= $data_update['Jenis_Kegiatan'] ?>"
                    class="w-full p-2 bg-gray-800 text-white border border-gray-600 rounded-lg">
            </div>

            <div class="mb-4">
                <label for="point" class="block text-white mb-2">Angka Kredit / Point:</label>
                <input type="number" name="point" id="point" required
                    value="<?= $data_update['Angka_Kredit'] ?>"
                    class="w-full p-2 bg-gray-800 text-white border border-gray-600 rounded-lg">
            </div>

            <div class="text-right">
                <button type="submit" name="tombol_update"
                    class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-400 transition">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>


    <?php
}elseif(@$_GET['Id_Kategori']){
    $id_kategori = htmlspecialchars($_GET['Id_Kategori']);
    $data_update = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM kategori WHERE Id_Kategori='$id_kategori'"));

    if(isset($_POST['tombol_update'])){
        $sub_kategori   = htmlspecialchars($_POST['sub_kategori']);
        
        $hasil = mysqli_query($koneksi, "UPDATE kategori SET Sub_Kategori='$sub_kategori' WHERE Id_Kategori = '$id_kategori'");    

        if(!$hasil){
            echo "<script>alert('gagal memasukkan data');window.location.href='halaman_utama.php?page=ubah_kategori_kegiatan&Id_Kegiatan=".$id_kegiatan."'</script>";
        }else{
            echo "<script>alert('Berhasil Memperbarui Data');window.location.href='halaman_utama.php?page=kategori_kegiatan'</script>";
        }
    }  
?>

<div class="flex ml-90 flex-col items-center justify-center min-h-screen px-4">
    <div class="bg-gray-800 p-6 rounded-xl shadow-lg w-full max-w-md">
        <h2 class="text-2xl font-bold text-white text-center mb-6">Edit Sub Kategori</h2>

        <form action="" method="post" class="bg-gray-700 p-4 rounded-lg shadow">
            <div class="mb-4">
                <label for="kategori" class="block text-white mb-2">Kategori:</label>
                <input type="text" name="kategori" id="kategori" readonly required
                    value="<?= $data_update['Kategori'] ?>"
                    class="w-full p-2 bg-gray-800 text-white border border-gray-600 rounded-lg">
            </div>

            <div class="mb-4">
                <label for="sub_kategori" class="block text-white mb-2">Sub Kategori:</label>
                <input type="text" name="sub_kategori" id="sub_kategori" autofocus required
                    value="<?= $data_update['Sub_Kategori'] ?>"
                    class="w-full p-2 bg-gray-800 text-white border border-gray-600 rounded-lg">
            </div>

            <div class="text-center">
                <button type="submit" name="tombol_update"
                    class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-400 transition">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>


    <?php
}
?>

</center>