<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contoh Class Mobil - OOP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
        }
        .mobil-info {
            background-color: #f8f9fa;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid #007bff;
            border-radius: 4px;
        }
        .btn-back {
            display: inline-block;
            padding: 10px 20px;
            background-color: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 20px;
        }
        .btn-back:hover {
            background-color: #5a6268;
        }
        code {
            background-color: #f4f4f4;
            padding: 2px 6px;
            border-radius: 3px;
            color: #c7254e;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Contoh Implementasi Class Mobil</h1>
        <p style="text-align: center; color: #666;">Demonstrasi OOP dengan PHP</p>

        <?php
        /**
        * Program sederhana pendefinisian class dan pemanggilan class.
        **/
        class Mobil
        {
            private $warna;
            private $merk;
            private $harga;
            
            public function __construct()
            {
                $this->warna = "Biru";
                $this->merk = "BMW";
                $this->harga = "10000000";
            }
            
            public function gantiWarna($warnaBaru)
            {
                $this->warna = $warnaBaru;
            }
            
            public function tampilWarna()
            {
                echo "Warna mobilnya : " . $this->warna;
            }
        }

        // membuat objek mobil
        $a = new Mobil();
        $b = new Mobil();

        // memanggil objek
        echo "<div class='mobil-info'>";
        echo "<h3>Mobil Pertama</h3>";
        $a->tampilWarna();
        echo "<br><br><strong>Setelah ganti warna:</strong><br>";
        $a->gantiWarna("Merah");
        $a->tampilWarna();
        echo "</div>";

        echo "<div class='mobil-info'>";
        echo "<h3>Mobil Kedua</h3>";
        $b->gantiWarna("Hijau");
        $b->tampilWarna();
        echo "</div>";
        ?>

        <div style="background-color: #e7f3ff; padding: 20px; border-radius: 4px; margin-top: 20px;">
            <h3>Penjelasan:</h3>
            <ul>
                <li>Class <code>Mobil</code> memiliki 3 properti private: warna, merk, dan harga</li>
                <li>Method <code>__construct()</code> adalah constructor yang otomatis dijalankan saat objek dibuat</li>
                <li>Method <code>gantiWarna()</code> digunakan untuk mengubah warna mobil</li>
                <li>Method <code>tampilWarna()</code> menampilkan warna mobil saat ini</li>
                <li>Dibuat 2 objek berbeda ($a dan $b) dari class yang sama</li>
                <li>Setiap objek memiliki data yang independen</li>
            </ul>
        </div>

        <div style="text-align: center;">
            <a href="index.php" class="btn-back">Kembali ke Halaman Utama</a>
        </div>
    </div>
</body>
</html>