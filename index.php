<?php
include_once("database.php");

$db = new Database();
$mahasiswa = $db->getAll('mahasiswa');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - Praktikum 10 OOP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
        }
        .btn {
            display: inline-block;
            padding: 8px 16px;
            margin: 5px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
        }
        .btn-primary {
            background-color: #007bff;
            color: white;
        }
        .btn-success {
            background-color: #28a745;
            color: white;
        }
        .btn-warning {
            background-color: #ffc107;
            color: black;
        }
        .btn-danger {
            background-color: #dc3545;
            color: white;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .aksi {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Data Mahasiswa</h1>
        <p style="text-align: center;">Praktikum 10 - PHP OOP dengan Class Library</p>
        
        <div style="margin-bottom: 20px;">
            <a href="tambah.php" class="btn btn-primary">+ Tambah Mahasiswa</a>
            <a href="form_input.php" class="btn btn-success">Contoh Form Class</a>
            <a href="mobil.php" class="btn btn-warning">Contoh Class Mobil</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th class="aksi">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if(count($mahasiswa) > 0) {
                    $no = 1;
                    foreach($mahasiswa as $row) {
                        echo "<tr>";
                        echo "<td>".$no."</td>";
                        echo "<td>".$row['nim']."</td>";
                        echo "<td>".$row['nama']."</td>";
                        echo "<td>".$row['alamat']."</td>";
                        echo "<td class='aksi'>
                                <a href='edit.php?id=".$row['id']."' class='btn btn-warning'>Edit</a>
                                <a href='hapus.php?id=".$row['id']."' class='btn btn-danger' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>Hapus</a>
                              </td>";
                        echo "</tr>";
                        $no++;
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align: center;'>Belum ada data mahasiswa</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>