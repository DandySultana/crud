<?php
// --- 1. KONEKSI DATABASE ---
$host = "mysql";
$db   = "testdb";
$user = "user";
$pass = "password";
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Koneksi Gagal: " . $e->getMessage());
}

// --- 2. OTOMATIS BUAT TABEL (JIKA BELUM ADA) ---
$sql_create_table = "CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL
)";
$pdo->exec($sql_create_table);

// --- 3. LOGIKA CRUD (Create, Update, Delete) ---
$name = "";
$phone = "";
$id = "";
$edit_state = false;

// Simpan Data (Create / Update)
if (isset($_POST['save'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $id = $_POST['id'];

    if ($id) {
        // Update data lama
        $stmt = $pdo->prepare("UPDATE contacts SET name=?, phone=? WHERE id=?");
        $stmt->execute([$name, $phone, $id]);
    } else {
        // Insert data baru
        $stmt = $pdo->prepare("INSERT INTO contacts (name, phone) VALUES (?, ?)");
        $stmt->execute([$name, $phone]);
    }
    // Refresh halaman agar form bersih
    header('Location: index.php');
    exit;
}

// Hapus Data (Delete)
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM contacts WHERE id=?");
    $stmt->execute([$id]);
    header('Location: index.php');
    exit;
}

// Ambil Data untuk Edit (Read Single)
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit_state = true;
    $stmt = $pdo->prepare("SELECT * FROM contacts WHERE id=?");
    $stmt->execute([$id]);
    $rec = $stmt->fetch();
    $name = $rec['name'];
    $phone = $rec['phone'];
}

// Ambil Semua Data (Read All)
$stmt = $pdo->query("SELECT * FROM contacts ORDER BY id DESC");
$contacts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Kontak Sederhana</title>
    <style>
        body { font-family: sans-serif; max-width: 600px; margin: 2rem auto; padding: 0 1rem; background: #f4f4f4; }
        .container { background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; }
        
        /* Form Styling */
        form { display: flex; gap: 10px; margin-bottom: 2rem; flex-wrap: wrap; }
        input[type="text"] { flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        button { padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; color: white; font-weight: bold; }
        .btn-save { background: #28a745; }
        .btn-cancel { background: #6c757d; text-decoration: none; padding: 10px 20px; font-size: 13.3px; display: inline-block;}
        
        /* Table Styling */
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #007bff; color: white; }
        tr:hover { background-color: #f1f1f1; }
        
        /* Action Links */
        .action-btn { text-decoration: none; padding: 5px 10px; border-radius: 4px; color: white; font-size: 0.9rem; }
        .edit { background-color: #ffc107; color: black; }
        .delete { background-color: #dc3545; }
    </style>
</head>
<body>

<div class="container">
    <h2>Daftar Kontak</h2>

    <form method="POST" action="index.php">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <input type="text" name="name" placeholder="Nama Lengkap" value="<?php echo htmlspecialchars($name); ?>" required>
        <input type="text" name="phone" placeholder="Nomor HP" value="<?php echo htmlspecialchars($phone); ?>" required>
        
        <?php if ($edit_state): ?>
            <button type="submit" name="save" class="btn-save">Update</button>
            <a href="index.php" class="btn-cancel">Batal</a>
        <?php else: ?>
            <button type="submit" name="save" class="btn-save">Simpan</button>
        <?php endif; ?>
    </form>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Nomor HP</th>
                <th style="width: 120px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($contacts as $contact): ?>
            <tr>
                <td><?php echo htmlspecialchars($contact['name']); ?></td>
                <td><?php echo htmlspecialchars($contact['phone']); ?></td>
                <td>
                    <a href="index.php?edit=<?php echo $contact['id']; ?>" class="action-btn edit">Edit</a>
                    <a href="index.php?delete=<?php echo $contact['id']; ?>" onclick="return confirm('Yakin hapus?')" class="action-btn delete">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
