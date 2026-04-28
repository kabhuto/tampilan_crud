<?php
// ==========================================
// 1. KONFIGURASI & KONEKSI DATABASE
// ==========================================
$host = "localhost";
$user = "root";
$pass = ""; // Password default XAMPP adalah kosong
$db   = "crud";

// Membuat koneksi ke MySQL server
$conn = new mysqli($host, $user, $pass);

// Mengecek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// (Otomatisasi) Membuat database jika belum ada
$conn->query("CREATE DATABASE IF NOT EXISTS $db");
$conn->select_db($db);

// (Otomatisasi) Membuat tabel data_peserta jika belum ada
$table_sql = "CREATE TABLE IF NOT EXISTS nama (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL
)";
$conn->query($table_sql);


// ==========================================
// 2. PROSES INSERT & UPDATE DATA (Jika tombol Submit ditekan)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Mengambil data dari form, cegah SQL Injection sederhana
    $id = $_POST['id_data'] ?? '';
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $last_name = $conn->real_escape_string($_POST['last_name']);

    if (empty($id)) {
        // Jika ID kosong, berarti ini data baru (INSERT)
        $sql = "INSERT INTO nama (first_name, last_name) VALUES ('$first_name', '$last_name')";
    } else {
        // Jika ID ada isinya, berarti mode edit (UPDATE)
        $sql = "UPDATE nama SET first_name='$first_name', last_name='$last_name' WHERE id='$id'";
    }
    
    // Eksekusi query
    $conn->query($sql);

    // Refresh halaman agar form kembali kosong dan tidak ada duplicate submission
    header("Location: index.php");
    exit;
}

// ==========================================
// 3. MENGAMBIL DATA UNTUK DITAMPILKAN DI TABEL
// ==========================================
$result = $conn->query("SELECT * FROM nama ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujian PHP Native - Penata Layanan Operasional</title>
    <style>
        /* Desain CSS mengikuti gambar soal */
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; }
        
        .container { max-width: 900px; margin: auto; background: white; border: 1px solid #ccc; }
        .header { background-color: #9b59b6; color: white; text-align: center; padding: 25px; font-size: 24px; font-weight: bold; }
        .main-layout { display: flex; min-height: 400px; }
        .sidebar { width: 250px; padding: 20px; }
        .menu-item { display: block; background-color: #6fb3e0; color: white; text-decoration: none; padding: 10px; margin-bottom: 5px; }
        .content { flex: 1; padding: 20px; }
        .footer { background-color: #3498db; color: white; text-align: center; padding: 25px; font-size: 20px; font-weight: bold; }

        h3 { font-size: 18px; color: #333; border-bottom: 1px solid #eee; padding-bottom: 5px; margin-top: 0;}
        .form-group { margin-bottom: 10px; }
        .form-group label { display: block; font-size: 14px; margin-bottom: 3px; }
        .form-group input { width: 250px; padding: 5px; border: 1px solid #999; }
        button { padding: 5px 15px; border: 1px solid #999; cursor: pointer; background-color: #efefef; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px; text-align: left; font-size: 14px; cursor: pointer; border: 1px solid #ddd;}
        th { background-color: #e9e9e9; border-bottom: 2px solid #ccc; border: none; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #d1ecf1; } /* Efek hover saat baris mau diklik */
    </style>
</head>
<body>

    <div class="container">
        <div class="header">HEADER</div>

        <div class="main-layout">
            <div class="sidebar">
                <a href="#" class="menu-item">Form Input</a>
                <a href="#" class="menu-item">Lorem</a>
            </div>

            <div class="content">
                
                <h3>Input</h3>
                <form id="dataForm" action="index.php" method="POST">
                    <input type="hidden" id="id_data" name="id_data">

                    <div class="form-group">
                        <label for="first_name">First name:</label>
                        <input type="text" id="first_name" name="first_name" placeholder="John" required>
                    </div>
                    <div class="form-group">
                        <label for="last_name">Last name:</label>
                        <input type="text" id="last_name" name="last_name" placeholder="Doe" required>
                    </div>
                    <button type="submit" id="btnSubmit">Submit</button> 
                    <button type="button" onclick="batalEdit()" style="display:none;" id="btnBatal">Batal Edit</button>
                </form>

                <br><br>

                <h3>Hasil</h3>
                <table>
                    <thead>
                        <tr>
                            <th>First Name</th>
                            <th>last Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Cek apakah ada data di database
                        if ($result->num_rows > 0) {
                            // Looping data dari database
                            while($row = $result->fetch_assoc()) {
                                // Event onclick memanggil fungsi JavaScript dengan membawa data dari PHP
                                echo "<tr onclick=\"pilihData('".$row['id']."', '".addslashes($row['first_name'])."', '".addslashes($row['last_name'])."')\">";
                                echo "<td>" . htmlspecialchars($row['first_name']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['last_name']) . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='2' style='text-align:center;'>Belum ada data. Silakan input di atas.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="footer">FOOTER</div>
    </div>

    <script>
        function pilihData(id, firstName, lastName) {
            // Mengisi kotak input dengan data dari baris tabel yang diklik
            document.getElementById('id_data').value = id;
            document.getElementById('first_name').value = firstName;
            document.getElementById('last_name').value = lastName;
            
            // Memberi efek warna kuning pucat agar user sadar sedang mode Edit
            document.getElementById('first_name').style.backgroundColor = '#ffffcc';
            document.getElementById('last_name').style.backgroundColor = '#ffffcc';
            
            // Memunculkan tombol batal edit
            document.getElementById('btnBatal').style.display = 'inline-block';
        }

        function batalEdit() {
            // Mengosongkan form dan kembali ke mode Insert
            document.getElementById('id_data').value = '';
            document.getElementById('first_name').value = '';
            document.getElementById('last_name').value = '';
            
            // Kembalikan warna form ke putih
            document.getElementById('first_name').style.backgroundColor = '#ffffff';
            document.getElementById('last_name').style.backgroundColor = '#ffffff';
            
            // Sembunyikan tombol batal
            document.getElementById('btnBatal').style.display = 'none';
        }
    </script>

</body>
</html>