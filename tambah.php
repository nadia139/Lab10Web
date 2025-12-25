<?php
include_once("form.php");
include_once("database.php");

// Proses form jika sudah disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $db = new Database();
    
    $data = array(
        'nim' => $_POST['txtnim'],
        'nama' => $_POST['txtnama'],
        'alamat' => $_POST['txtalamat']
    );
    
    $result = $db->insert('mahasiswa', $data);
    
    if($result) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        table {
            width: 100%;
        }
        td {
            padding: 10px;
        }
        input[type="text"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
        .btn-back {
            display: inline-block;
            padding: 10px 20px;
            background-color: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 10px;
        }
        .btn-back:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Tambah Data Mahasiswa</h2>
        <p style="text-align: center; color: #666;">Menggunakan Class Form Library</p>
        
        <?php
        // Membuat form menggunakan class Form
        $form = new Form("", "Simpan Data");
        $form->addField("txtnim", "NIM");
        $form->addField("txtnama", "Nama");
        $form->addField("txtalamat", "Alamat");
        $form->displayForm();
        ?>
        
        <div style="text-align: center; margin-top: 20px;">
            <a href="index.php" class="btn-back">Kembali ke Daftar</a>
        </div>
    </div>
</body>
</html>