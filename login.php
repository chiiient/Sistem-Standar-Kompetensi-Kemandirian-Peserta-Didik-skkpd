<?php
// Menyertakan file koneksi.php yang berisi kode untuk menghubungkan ke database
include "koneksi.php";

// Memeriksa apakah tombol login telah ditekan
if(isset($_POST['tombol_login'])){
    
    // Mengambil nilai username dari input form dan menyimpannya dalam variabel $user
    $user = $_POST['username'];
    
    // Mengambil nilai password dari input form dan menyimpannya dalam variabel $pass
    $pass = $_POST['password'];
    
    // Melakukan query ke database untuk memeriksa apakah ada pengguna dengan username dan password yang sesuai
    $cek_operator = mysqli_query($koneksi, "SELECT Username, Password FROM pengguna WHERE Username='$user' AND Password='$pass'");
    
    // Mengambil hasil query sebagai array asosiatif dan menyimpannya dalam variabel $data_operator
    $data_operator = mysqli_fetch_assoc($cek_operator);
    
    // Melakukan query ke database untuk memeriksa apakah ada siswa dengan NIS dan password yang sesuai
    $cek_siswa = mysqli_query($koneksi, "SELECT NIS, Password FROM pengguna WHERE NIS='$user' AND Password='$pass'");
    
    // Mengambil hasil query sebagai array asosiatif dan menyimpannya dalam variabel $data_siswa
    $data_siswa = mysqli_fetch_assoc($cek_siswa);

    
   // Memeriksa apakah ada hasil dari query untuk operator
if(mysqli_num_rows($cek_operator) > 0){
    
    // Mengambil username operator dari hasil query
    $user_operator = $data_operator['Username'];
    
    // Melakukan query untuk mendapatkan nama lengkap operator berdasarkan username
    $nama_operator = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT Nama_Lengkap FROM pegawai WHERE Username = '$user_operator'"));
    
    // Mengatur cookie untuk menyimpan username operator selama 7 hari
    setcookie('username', $data_operator['Username'], time() + (60 * 60 * 24 * 7), '/');
    
    // Mengatur cookie untuk menyimpan nama lengkap operator selama 7 hari
    setcookie('nama_lengkap', $nama_operator['Nama_Lengkap'], time() + (60 * 60 * 24 * 7), '/');
    
    // Mengatur cookie untuk menyimpan level user sebagai 'operator' selama 7 hari
    setcookie('level_user', 'operator', time() + (60 * 60 * 24 * 7), '/');
    
    // Menampilkan pesan alert dan mengarahkan pengguna ke halaman utama 
    echo "<script>alert('Berhasil Login');window.location.href='tampilan/halaman_utama.php?page=halaman_utama'</script>";
    
// Memeriksa apakah ada hasil dari query untuk siswa
}elseif(mysqli_num_rows($cek_siswa) > 0){
    
    // Mengambil NIS siswa dari hasil query
    $user_siswa = $data_siswa['NIS'];
    
    // Melakukan query untuk mendapatkan nama siswa berdasarkan NIS
    $nama_siswa = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT Nama_Siswa FROM siswa WHERE NIS = '$user_siswa'"));
    
    // Mengatur cookie untuk menyimpan NIS siswa selama 7 hari
    setcookie('nis', $data_siswa['NIS'], time() + (60 * 60 * 24 * 7), '/');
    
    // Mengatur cookie untuk menyimpan level user sebagai 'siswa' selama 7 hari
    setcookie('level_user', 'siswa', time() + (60 * 60 * 24 * 7), '/');
    
    // Mengatur cookie untuk menyimpan nama lengkap siswa selama 7 hari
    setcookie('nama_lengkap', $nama_siswa['Nama_Siswa'], time() + (60 * 60 * 24 * 7), '/');
    
    // Menampilkan pesan alert dan mengarahkan pengguna ke halaman utama untuk upload sertifikat
    echo "<script>alert('Berhasil Login');window.location.href='tampilan/halaman_utama.php?page=upload_sertifikat'</script>";

}else{
    // Jika tidak ada hasil dari kedua query, menampilkan pesan alert bahwa login gagal
    echo "<script>alert('Gagal Login, username atau password salah');window.location.href='login.php'</script>";
}
    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-800 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-gray-900 rounded-xl shadow-lg overflow-hidden">
        <div class="p-8">
            <h2 class="text-xl font-semibold text-white text-center mb-6">Login ke Akun</h2>
            
            <form action="" method="post">
                <div class="mb-5">
                    <label for="username" class="block text-sm font-medium text-gray-300 mb-2">Username/NIS</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user text-gray-400"></i>
                        </div>
                        <input type="text" id="username" name="username" required
                            class="block w-full pl-10 pr-3 py-2.5 bg-gray-800 border border-gray-700 rounded-lg text-white text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                            placeholder="Masukkan username atau NIS">
                    </div>
                </div>
                
                <div class="mb-6">
                    <label for="password" class="block text-sm font-medium text-gray-300 mb-2">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input type="password" id="password" name="password" required
                            class="block w-full pl-10 pr-3 py-2.5 bg-gray-800 border border-gray-700 rounded-lg text-white text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                            placeholder="Masukkan password">
                    </div>
                </div>
                
                <button type="submit" name="tombol_login"
                    class="w-full bg-blue-600 hover:bg-blue-500 text-white font-medium py-2.5 rounded-lg transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-gray-900">
                    Login
                </button>
            </form>
        </div>
    </div>
</body>  </html>