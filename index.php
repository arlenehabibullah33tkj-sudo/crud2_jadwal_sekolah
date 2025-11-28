<?php
// jadwal.php - Aplikasi CRUD Jadwal Sekolah Sederhana

// 1. Koneksi ke Database (Ganti sesuai konfigurasi Anda)
$servername = "localhost";
$username = "root"; // Ganti dengan username database Anda
$password = "12345";     // Ganti dengan password database Anda
$dbname = "jadwal_sekolah"; // Ganti dengan nama database Anda

// Buat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Pastikan tabel `jadwal` sudah ada
// Jika belum, Anda bisa menjalankannya di MySQL/phpMyAdmin:
/*
CREATE TABLE jadwal (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    hari VARCHAR(30) NOT NULL,
    jam VARCHAR(10) NOT NULL,
    mata_pelajaran VARCHAR(50) NOT NULL,
    kelas VARCHAR(10) NOT NULL
);
*/

// 2. Logika CRUD

$message = "";

// A. CREATE (Tambah Data)
if (isset($_POST['create'])) {
    $hari = $_POST['hari'];
    $jam = $_POST['jam'];
    $mata_pelajaran = $_POST['mata_pelajaran'];
    $kelas = $_POST['kelas'];

    $sql = "INSERT INTO jadwal (hari, jam, mata_pelajaran, kelas) VALUES ('$hari', '$jam', '$mata_pelajaran', '$kelas')";

    if ($conn->query($sql) === TRUE) {
        $message = "<div class='success'>Data jadwal berhasil ditambahkan.</div>";
    } else {
        $message = "<div class='error'>Error: " . $sql . "<br>" . $conn->error . "</div>";
    }
}

// C. UPDATE (Perbarui Data)
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $hari = $_POST['hari'];
    $jam = $_POST['jam'];
    $mata_pelajaran = $_POST['mata_pelajaran'];
    $kelas = $_POST['kelas'];

    $sql = "UPDATE jadwal SET hari='$hari', jam='$jam', mata_pelajaran='$mata_pelajaran', kelas='$kelas' WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        $message = "<div class='success'>Data jadwal berhasil diperbarui.</div>";
    } else {
        $message = "<div class='error'>Error memperbarui data: " . $conn->error . "</div>";
    }
}

// D. DELETE (Hapus Data)
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];

    $sql = "DELETE FROM jadwal WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        $message = "<div class='success'>Data jadwal berhasil dihapus.</div>";
    } else {
        $message = "<div class='error'>Error menghapus data: " . $conn->error . "</div>";
    }
    // Redireksi untuk menghilangkan parameter GET agar halaman bersih
    header("Location: jadwal.php");
    exit();
}

// B. READ (Tampilkan Data)
$sql = "SELECT id, hari, jam, mata_pelajaran, kelas FROM jadwal ORDER BY FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'), jam ASC";
$result = $conn->query($sql);

$data_edit = null;
// Logika untuk menampilkan form edit
if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];
    $sql_edit = "SELECT id, hari, jam, mata_pelajaran, kelas FROM jadwal WHERE id=$edit_id";
    $result_edit = $conn->query($sql_edit);

    if ($result_edit->num_rows > 0) {
        $data_edit = $result_edit->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Jadwal Sekolah Sederhana</title>
    <style>
        /* 3. Styling CSS */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        h1 {
            color: #007bff;
            text-align: center;
            margin-bottom: 30px;
        }
        /* Form Styling */
        .form-crud {
            background-color: #e9f0ff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border: 1px solid #cce0ff;
        }
        .form-crud label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-crud input[type="text"],
        .form-crud select {
            width: calc(100% - 22px);
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .form-crud button {
            background-color: #28a745;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .form-crud button:hover {
            background-color: #218838;
        }
        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #fff;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        table th {
            background-color: #007bff;
            color: white;
            text-transform: uppercase;
        }
        table tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        /* Action Buttons */
        .action-links a {
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 4px;
            margin-right: 5px;
            display: inline-block;
            font-size: 14px;
            white-space: nowrap;
        }
        .action-links a.edit {
            background-color: #ffc107;
            color: #333;
        }
        .action-links a.delete {
            background-color: #dc3545;
            color: white;
        }
        .action-links a.delete:hover {
            background-color: #c82333;
        }
        .action-links a.edit:hover {
            background-color: #e0a800;
        }
        /* Message Styling */
        .success, .error {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
            font-weight: bold;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>📅 Aplikasi CRUD Jadwal Sekolah</h1>

    <?php echo $message; // Tampilkan pesan ?>

    <div class="form-crud">
        <h2><?php echo $data_edit ? '✏️ Edit Jadwal' : '➕ Tambah Jadwal Baru'; ?></h2>
        <form method="POST" action="jadwal.php">
            <?php if ($data_edit): ?>
                <input type="hidden" name="id" value="<?php echo $data_edit['id']; ?>">
            <?php endif; ?>

            <label for="hari">Hari:</label>
            <select name="hari" id="hari" required>
                <option value="">Pilih Hari</option>
                <?php
                $hari_options = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
                foreach ($hari_options as $h) {
                    $selected = ($data_edit && $data_edit['hari'] == $h) ? 'selected' : '';
                    echo "<option value='$h' $selected>$h</option>";
                }
                ?>
            </select>

            <label for="jam">Jam Pelajaran (contoh: 07:00-08:30):</label>
            <input type="text" name="jam" id="jam" value="<?php echo $data_edit ? $data_edit['jam'] : ''; ?>" required>

            <label for="mata_pelajaran">Mata Pelajaran:</label>
            <input type="text" name="mata_pelajaran" id="mata_pelajaran" value="<?php echo $data_edit ? $data_edit['mata_pelajaran'] : ''; ?>" required>

            <label for="kelas">Kelas:</label>
            <input type="text" name="kelas" id="kelas" value="<?php echo $data_edit ? $data_edit['kelas'] : ''; ?>" required>

            <?php if ($data_edit): ?>
                <button type="submit" name="update">Perbarui Jadwal</button>
                <a href="jadwal.php" style="background-color: #6c757d; color: white; padding: 10px 15px; border-radius: 4px; text-decoration: none;">Batal Edit</a>
            <?php else: ?>
                <button type="submit" name="create">Simpan Jadwal</button>
            <?php endif; ?>
        </form>
    </div>
    
    <hr>

    <h2>📚 Daftar Jadwal</h2>
    <?php if ($result->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Hari</th>
                <th>Jam</th>
                <th>Mata Pelajaran</th>
                <th>Kelas</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($row['hari']); ?></td>
                <td><?php echo htmlspecialchars($row['jam']); ?></td>
                <td><?php echo htmlspecialchars($row['mata_pelajaran']); ?></td>
                <td><?php echo htmlspecialchars($row['kelas']); ?></td>
                <td class="action-links">
                    <a class="edit" href="jadwal.php?edit_id=<?php echo $row['id']; ?>">Edit</a>
                    <a class="delete" href="jadwal.php?delete_id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>Belum ada data jadwal.</p>
    <?php endif; ?>

</div>

<?php
// 4. Tutup Koneksi
$conn->close();
?>
</body>
</html>