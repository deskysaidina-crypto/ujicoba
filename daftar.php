<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="assets/css/style.css">
    <meta charset="UTF-8">
    <title>Form Pendaftaran</title>
</head>

<body>

    <?php include "navbar.php";?>
    
<h1>Form Pendaftaran</h1>
<div id="konten">
    <form action="#" method="POST">

    <label>Nama Lengkap:</label><br>
    <input type="text" name="nama" required placeholder="Masukkan nama lengkap"><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required placeholder="masukkan email"><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" minlength="6"><br><br>

    <label>Jenis Kelamin:</label><br>
    <input type="radio" name="jk" value="L"> Laki-laki
    <input type="radio" name="jk" value="P"> Perempuan<br><br>

    <label>Hobi:</label><br>
    <input type="checkbox" name="hobi"> Membaca
    <input type="checkbox" name="hobi"> Olahraga
    <inkkkkkkput type="checkbox" name="hobi"> Gaming<br><br>

    <label>Jurusan:</label><br>
    <select name="jurusan">
        <option value="TI">Teknologi Informasi</option>
        <option value="SI">Sistem Informasi</option>
    </select><br><br>

    <label>Alamat:</label><br>
    <textarea name="alamat"></textarea><br><br>

    <button type="submit">Daftar</button>
</div>
    

</form>
</body>
</html>