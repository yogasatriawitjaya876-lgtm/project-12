<?php
    include "koneksi.php";
    $data = mysqli_query($koneksi, "SELECT * FROM mhs ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #d6e9ff;
            margin: 0;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #003366;
        }

        .btn {
            display: inline-block;
            background: #0055cc;
            color: white;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .btn:hover {
            background: #003f99;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 3px 10px rgba(0,0,0,0.15);
            border-radius: 8px;
            overflow: hidden;
        }

        th {
            background: #003f99;
            color: white;
            padding: 12px;
            text-align: left;
            font-size: 14px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #cbd6e2;
            background: #f9faff;
            font-size: 14px;
        }

        tr:nth-child(even) td {
            background: #eef4ff;
        }

        tr:hover td {
            background: #dce8ff;
        }

        /* =======================
           RESPONSIVE MOBILE
        ======================== */
        @media (max-width: 768px) {

            table, thead, tbody, th, td, tr {
                display: block;
            }

            thead {
                display: none;
            }

            tr {
                margin-bottom: 15px;
                background: white;
                border-radius: 8px;
                box-shadow: 0 2px 6px rgba(0,0,0,0.1);
                padding: 10px;
            }

            td {
                border: none;
                padding: 8px 10px;
                display: flex;
                justify-content: space-between;
            }

            td::before {
                content: attr(data-label);
                font-weight: bold;
                color: #003366;
            }
        }
    </style>
</head>
<body>

<h2>Daftar Data Mahasiswa</h2>

<a href="tambahDataMhs.php" class="btn">Tambah Data</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Tempat Lahir</th>
            <th>Tanggal Lahir</th>
            <th>Jml Sdr</th>
            <th>Alamat</th>
            <th>Kota</th>
            <th>JK</th>
            <th>Status</th>
            <th>Hobi</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
    <?php while ($row = mysqli_fetch_assoc($data)) : ?>
        <tr>
            <td data-label="ID"><?= $row['id'] ?></td>
            <td data-label="NIM"><?= $row['nim'] ?></td>
            <td data-label="Nama"><?= $row['nama'] ?></td>
            <td data-label="Tempat Lahir"><?= $row['tempatLahir'] ?></td>
            <td data-label="Tanggal Lahir"><?= $row['tanggalLahir'] ?></td>
            <td data-label="Jml Saudara"><?= $row['jmlSaudara'] ?></td>
            <td data-label="Alamat"><?= $row['alamat'] ?></td>
            <td data-label="Kota"><?= $row['kota'] ?></td>
            <td data-label="Jenis Kelamin"><?= $row['jenisKelamin'] ?></td>
            <td data-label="Status"><?= $row['statusKeluarga'] ?></td>
            <td data-label="Hobi"><?= $row['hobi'] ?></td>
            <td data-label="Email"><?= $row['email'] ?></td>
            <td data-label="Aksi">
                <a href="hapusDataMhs.php?kode=<?= $row['id'] ?>"
                   onclick="return confirm('Yakin dihapus nih?')"
                   class="btn"
                   style="padding:6px 10px;font-size:12px;">
                   Hapus
                </a>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

</body>
</html>
