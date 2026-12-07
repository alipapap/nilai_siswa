<?php
session_start();
unset($_SESSION["dataSiswa"]);
//array untuk menyimpan data siswa
$dataSiswa = $_SESSION["dataSiswa"]??[

    [
        "nama" => "Aldi",
        "matematika" => 80, 
        "bahasa" => 85,
        "ipa" => 90
    ],
    
    [
        "nama" => "Citra",
        "matematika" => 75, 
        "bahasa" => 80,
        "ipa" => 85
    ],

    [
        "nama" => "Ana",
        "matematika" => 60, 
        "bahasa" => 65,
        "ipa" => 70
    ],

    
];

//fungsi untuk menghitung nilai siswa
function hitungNilai($matematika, $bahasa, $ipa) {
    //menggabungkan seluruh nilai kedlam array
    $nilai = [$matematika, $bahasa, $ipa];

    //menghitung jumlah seluruh nilai
    $total = array_sum($nilai);

    //menghitung rata rata 
    $rataRata = $total / count($nilai);

    //nilai max
    $tertinggi = max($nilai);

    //nilai min
    $terendah = min($nilai);

    //mengembalikan hasil perhitungan
    return[
        "total" => $total,
        "rataRata" => $rataRata,
        "tertinggi" => $tertinggi,
        "terendah" => $terendah
    ];

    
}


// Memeriksa apakah tombol tambah data ditekan
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["tambah"])) {

    // Mengambil nama siswa dari form
    $nama = trim($_POST["nama"]);

    // Mengambil nilai matematika dari form
    $matematika = (int) $_POST["matematika"];

    // Mengambil nilai bahasa dari form
    $bahasa = (int) $_POST["bahasa"];

    // Mengambil nilai IPA dari form
    $ipa = (int) $_POST["ipa"];

    // Menambahkan data siswa baru
    $dataSiswa[] = [
        "nama" => $nama,
        "matematika" => $matematika,
        "bahasa" => $bahasa,
        "ipa" => $ipa
    ];
}


//perulangan untuk setiap siswa
    foreach ($dataSiswa as $key => $siswa) {
        //memanggil fungsi untuk menghitung nilai siswa
        $hasil = hitungNilai(
            $siswa["matematika"],
            $siswa["bahasa"],
            $siswa["ipa"]
        );

        //menyimpan hasil perhitungan ke dalam data siswa
        $dataSiswa[$key]["total"] = $hasil["total"];
        $dataSiswa[$key]["rataRata"] = $hasil["rataRata"];
        $dataSiswa[$key]["teringgi"] = $hasil["tertinggi"];
        $dataSiswa[$key]["terendah"] = $hasil["terendah"];
        
        //memeriksa apakah siswa memenuhi kkm
        if ($hasil["rataRata"] >=70){
            $keterangan = "lulus"; //nilai lebih dari samadengan 70
        } else {
            $keterangan = "tidak lulus"; //nilai yang kurang dari 70
        }

        //menyimpan keterangan
        $dataSiswa[$key]["keterangan"] = $keterangan;
   }


    // Membuat array untuk menampung seluruh nilai siswa
    $semuaNilai = [];

    // Mengambil nilai dari setiap siswa
    foreach ($dataSiswa as $siswa) {

        // Menggabungkan nilai ketiga mata pelajaran
        $semuaNilai[] = $siswa["matematika"];
        $semuaNilai[] = $siswa["bahasa"];
        $semuaNilai[] = $siswa["ipa"];
    }

    // Mencari nilai tertinggi semua siswa
    $nilaiTertinggi = max($semuaNilai);

    // Mencari nilai terendah semua siswa
    $nilaiTerendah = min($semuaNilai);


    // Memeriksa apakah tombol detail dipilih
    if (isset($_GET["detail"])) {

        // Mengambil indeks siswa yang dipilih
        $id = (int) $_GET["detail"];

        // Memeriksa apakah data siswa tersedia
        if (isset($dataSiswa[$id])) {

            // Mengambil data siswa berdasarkan indeks
            $detailSiswa = $dataSiswa[$id];
        }
    }



   // Menyimpan data siswa ke dalam session
    $_SESSION["dataSiswa"] = $dataSiswa;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>nilai siswa</title>
</head>


<style>
    /* Mengatur seluruh elemen */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    /* Mengatur tampilan halaman */
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f6f9;
        color: #333;
        padding: 30px;
    }

    /* Mengatur pembungkus utama */
    .container {
        max-width: 1100px;
        margin: auto;
    }

    /* Mengatur judul utama */
    h1 {
        text-align: center;
        color: #198754;
        margin-bottom: 10px;
    }

    /* Mengatur deskripsi */
    .deskripsi {
        text-align: center;
        color: #777;
        margin-bottom: 30px;
    }

    /* Mengatur kotak form dan tabel */
    .form-box, .table-box, .statistik, .detail-box {
        background: white;
        padding: 25px;
        border-radius: 10px;
        margin-bottom: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }

    /* Mengatur judul bagian */
    h2, h3 {
        color: #198754;
        margin-bottom: 20px;
    }

    /* Mengatur label input */
    label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
    }

    /* Mengatur input */
    input {
        width: 100%;
        padding: 11px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 6px;
    }

    /* Mengatur efek input */
    input:focus {
        outline: none;
        border-color: #198754;
    }

    /* Mengatur tombol */
    button {
        background: #198754;
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 6px;
        cursor: pointer;
    }

    /* Efek tombol */
    button:hover {
        background: #146c43;
    }

    /* Mengatur tabel */
    table {
        width: 100%;
        border-collapse: collapse;
    }

    /* Mengatur sel tabel */
    th, td {
        padding: 13px;
        border-bottom: 1px solid #ddd;
        text-align: center;
    }

    /* Mengatur kepala tabel */
    th {
        background: #198754;
        color: white;
    }

    /* Mengatur baris tabel ketika disentuh */
    tr:hover {
        background: #f1f8f4;
    }

    /* Mengatur tautan detail */
    a {
        color: #198754;
        text-decoration: none;
        font-weight: bold;
    }

    /* Mengatur statistik */
    .statistik {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    /* Mengatur masing-masing kotak statistik */
    .stat-item {
        flex: 1;
        min-width: 180px;
        padding: 20px;
        background: #e8f5ee;
        border-radius: 8px;
        text-align: center;
    }

    /* Mengatur angka statistik */
    .stat-item strong {
        display: block;
        color: #198754;
        font-size: 25px;
        margin-top: 10px;
    }

    /* Mengatur tampilan di layar kecil */
    @media (max-width: 600px) {
        body {
            padding: 12px;
        }

        .form-box, .table-box {
            padding: 15px;
        }
    }
</style>


<body>
    <div class="container">
    <h2> Aplikasi pengelolaan nilai siswa</h2>

    <div class="form-box">
    <!--form input siswa-->
    <form method="POST">

        <label> Nama Siswa</label><br>
        <input type="text" name="nama" require><br>

        <label>Nilai Matematika</label>
        <input type="number" name="matematika" min="0" max="100" require><br>

        <label>Nilai Bahasa</label>
        <input type="number" name="bahasa" min="0" max="100" require><br>

        <label>Nilai Ipa</label>
        <input type="number" name="ipa" min="0" max="100" require><br>

        <button type="submit" name="tambah">+ data</button>
    </form>
    </div>



    <!-- Membuat bagian daftar nilai siswa -->
    <h2>Daftar Nilai Siswa</h2>

    <div class="table-box">
    <!-- Membuat tabel untuk menampilkan data -->
    <table border="1" cellpadding="10" cellspacing="0">

        <!-- Membuat judul kolom tabel -->
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Matematika</th>
            <th>Bahasa</th>
            <th>IPA</th>
            <th>Total</th>
            <th>Rata-rata</th>
            <th>Keterangan</th>
            <th>Detail</th>
        </tr>

        <!-- Melakukan perulangan untuk setiap siswa -->
        <?php foreach ($dataSiswa as $no => $siswa) { ?>

            <!-- Menampilkan satu baris data siswa -->
            <tr>

                <!-- Menampilkan nomor urut -->
                <td><?= $no + 1; ?></td>

                <td><?= htmlspecialchars($siswa["nama"]); ?></td>

                <td><?= $siswa["matematika"]; ?></td>

                <td><?= $siswa["bahasa"]; ?></td>

                <td><?= $siswa["ipa"]; ?></td>

                <td><?= $siswa["total"]; ?></td>

                <td><?= number_format($siswa["rataRata"], 2); ?></td>

                <td><?= $siswa["keterangan"]; ?></td>

                <td>
                    <a href="?detail=<?= $no; ?>">Detail</a>
                </td>

            </tr>
        <?php } ?>
    </table>
    </div>


    <!-- Menampilkan statistik nilai -->
    <h3>Statistik Nilai</h3>

    
    <!-- Membuat kotak utama statistik -->
    <div class="statistik">

        <!-- Kotak nilai tertinggi -->
        <div class="stat-item">
            <p>Nilai Tertinggi</p>
            <strong><?= $nilaiTertinggi; ?></strong>
        </div>

        <!-- Kotak nilai terendah -->
        <div class="stat-item">
            <p>Nilai Terendah</p>
            <strong><?= $nilaiTerendah; ?></strong>
        </div>

    </div>


    <div class="detail-box">
    <!-- Memeriksa apakah detail siswa tersedia -->
    <?php if (isset($detailSiswa)) { ?>

        <!-- Judul detail siswa -->
        <h2>Detail Nilai Siswa</h2>

        <!-- Menampilkan nama siswa -->
        <p>Nama: <?= htmlspecialchars($detailSiswa["nama"]); ?></p>

        <!-- Menampilkan nilai matematika -->
        <p>Matematika: <?= $detailSiswa["matematika"]; ?></p>

        <!-- Menampilkan nilai bahasa -->
        <p>Bahasa: <?= $detailSiswa["bahasa"]; ?></p>

        <!-- Menampilkan nilai IPA -->
        <p>IPA: <?= $detailSiswa["ipa"]; ?></p>

        <!-- Menampilkan rata-rata -->
        <p>Rata-rata: <?= number_format($detailSiswa["rataRata"], 2); ?></p>

        <!-- Menampilkan keterangan kelulusan -->
        <p>Keterangan: <?= $detailSiswa["keterangan"]; ?></p>

    <?php } ?>
    </div>

    </div>
</body>
</html>