<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contoh Form Library</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 700px;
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
        h3 {
            color: #555;
            margin-top: 30px;
        }
        table {
            margin: 20px auto;
        }
        td {
            padding: 10px;
        }
        input[type="text"] {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 300px;
        }
        input[type="submit"] {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        input[type="submit"]:hover {
            background-color: #218838;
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
        .info-box {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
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
        <h1>Contoh Implementasi Class Form</h1>
        <p style="text-align: center; color: #666;">Demonstrasi Class Library untuk Form</p>

        <div class="info-box">
            <strong>Informasi:</strong> Form ini dibuat menggunakan Class <code>Form</code> yang merupakan 
            class library untuk membuat form input secara dinamis.
        </div>

        <?php
        /**
        * Program memanfaatkan class Form untuk membuat form inputan sederhana.
        **/
        include "form.php";

        $form = new Form("", "Input Form");
        $form->addField("txtnim", "Nim");
        $form->addField("txtnama", "Nama");
        $form->addField("txtalamat", "Alamat");
        
        echo "<h3>Silahkan isi form berikut ini:</h3>";
        $form->displayForm();
        ?>

        <div style="background-color: #e7f3ff; padding: 20px; border-radius: 4px; margin-top: 30px;">
            <h3>Cara Kerja Class Form:</h3>
            <ol>
                <li>Buat instance object: <code>$form = new Form("action", "Submit Text")</code></li>
                <li>Tambahkan field: <code>$form->addField("name", "Label")</code></li>
                <li>Tampilkan form: <code>$form->displayForm()</code></li>
            </ol>
            <p><strong>Keuntungan:</strong> Form dapat dibuat secara dinamis tanpa menulis HTML berulang kali.</p>
        </div>

        <div style="text-align: center;">
            <a href="index.php" class="btn-back">Kembali ke Halaman Utama</a>
        </div>
    </div>
</body>
</html>