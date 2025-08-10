<?php include 'header.php'; ?>
<?php include 'koneksi.php'; ?>
<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php");
    exit;
}
?>  

<style>
  body {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
    background-color: #f4f6f8;
  }

  .wrapper {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
  }

  .content {
    flex: 1;
  }

  .container {
    max-width: 1100px;
    margin: 40px auto;
    padding: 20px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.08);
  }

  h1 {
    text-align: center;
    margin-bottom: 25px;
    color: #1E5128;
    font-size: 28px;
    font-weight: bold;
  }

  .actions {
    text-align: right;
    margin-bottom: 20px;
  }

  .btn-tambah {
    background-color: #28a745;
    color: white;
    padding: 10px 16px;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
    transition: background-color 0.2s;
  }

  .btn-tambah:hover {
    background-color: #218838;
  }

  .tabel-warga {
    width: 100%;
    border-collapse: collapse;
    background-color: white;
    overflow: hidden;
    border-radius: 8px;
  }

  .tabel-warga th, .tabel-warga td {
    padding: 12px 10px;
    border: 1px solid #ddd;
    text-align: center;
    font-size: 14px;
  }

  .tabel-warga th {
    background-color: #f1f1f1;
    color: #333;
    font-weight: bold;
  }

  .btn-edit {
    background-color: #007bff;
    color: white;
    padding: 6px 10px;
    text-decoration: none;
    border-radius: 4px;
    font-size: 13px;
    transition: background-color 0.2s;
  }

  .btn-edit:hover {
    background-color: #0056b3;
  }

  .btn-hapus {
    background-color: #dc3545;
    color: white;
    padding: 6px 10px;
    text-decoration: none;
    border-radius: 4px;
    font-size: 13px;
    transition: background-color 0.2s;
  }

  .btn-hapus:hover {
    background-color: #b21f2d;
  }

  /* Responsive table */
  @media (max-width: 768px) {
    .container {
      padding: 15px;
    }

    .tabel-warga th, .tabel-warga td {
      font-size: 12px;
      padding: 8px;
    }

    .btn-edit, .btn-hapus, .btn-tambah {
      font-size: 12px;
      padding: 6px 8px;
    }

    h1 {
      font-size: 20px;
    }
  }
</style>

<div class="wrapper">
  <div class="content">
    <div class="container">
      <h1>Data Warga Desa Pongpongan</h1>

      <div class="actions">
        <a href="tambah.php" class="btn-tambah">+ Tambah Data Warga</a>
      </div>

      <table class="tabel-warga">
        <thead>
          <tr>
            <th>NIK</th>
            <th>Nama</th>
            <th>Jenis Kelamin</th>
            <th>Alamat</th>
            <th>Dusun</th>
            <th>Status Pekerjaan</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $result = $conn->query("SELECT * FROM data_warga");
          if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
              echo "<tr>
                      <td>{$row['nik']}</td>
                      <td>{$row['nama']}</td>
                      <td>{$row['jenis_kelamin']}</td>
                      <td>{$row['alamat']}</td>
                      <td>{$row['dusun']}</td>
                      <td>{$row['status_pekerjaan']}</td>
                      <td>
                        <a href='edit.php?id={$row['id']}' class='btn-edit'>Edit</a>
                        <a href='hapus.php?id={$row['id']}' class='btn-hapus' onclick=\"return confirm('Hapus data ini?')\">Hapus</a>
                      </td>
                    </tr>";
            }
          } else {
            echo "<tr><td colspan='7'>Belum ada data warga.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

  <?php include 'footer.php'; ?>
</div>