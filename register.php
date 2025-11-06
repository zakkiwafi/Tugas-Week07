<?php
// Koneksi ke Database
$koneksi = new mysqli("localhost", "root", "", "parkiran");

// Cek Koneksi
if ($koneksi->connect_error) {
    die("Koneksi Gagal: " . $koneksi->connect_error);
}

// ================= OOP =================

// Class Induk
class Kendaraan {
    protected $nama;
    protected $jenis;
    protected $atribut;

    public function __construct($nama, $jenis, $atribut) {
        $this->nama = $nama;
        $this->jenis = $jenis;
        $this->atribut = $atribut;
    }
}

// Class Turunan untuk Mobil
class Mobil extends Kendaraan {
    public function simpan($koneksi) {
        $sql = "INSERT INTO kendaraan (nama, jenis, atribut_tambahan) VALUES ('$this->nama', 'Mobil', '$this->atribut')";
        return $koneksi->query($sql);
    }
}

// Class Turunan untuk Motor
class Motor extends Kendaraan {
    public function simpan($koneksi) {
        $sql = "INSERT INTO kendaraan (nama, jenis, atribut_tambahan) VALUES ('$this->nama', 'Motor', '$this->atribut')";
        return $koneksi->query($sql);
    }
}

// =======================================

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $jenis = $_POST['jenis'];
    $atribut = $_POST['atribut'];

    if ($jenis == "Mobil") {
        $kendaraan = new Mobil($nama, $jenis, $atribut);
    } else {
        $kendaraan = new Motor($nama, $jenis, $atribut);
    }

    if ($kendaraan->simpan($koneksi)) {
        echo "<script>alert('Data berhasil disimpan!');</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Registrasi Kendaraan</title>
</head>
<body>

<h2>Registrasi Kendaraan Parkiran</h2>

<form method="POST">
    <label>Nama Kendaraan:</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Jenis Kendaraan:</label><br>
    <select name="jenis" required>
        <option value="Mobil">Mobil</option>
        <option value="Motor">Motor</option>
    </select><br><br>

    <label>Atribut Tambahan (Jumlah Pintu / Jenis Mesin):</label><br>
    <input type="text" name="atribut" required><br><br>

    <button type="submit" name="submit">Simpan</button>
</form>

<br>
<a href="tampil.php">Lihat Data Kendaraan</a>

</body>
</html>
