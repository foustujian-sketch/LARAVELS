<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../../models/FasilitasModel.php';

$fasilitasModel = new FasilitasModel();

// PERBAIKAN: Gunakan absolute path untuk folder upload (misal: root/image_tss/)
// Asumsi: root proyek adalah 2 level di atas direktori file ini
$uploadDir = realpath(__DIR__ . '/../../../') . '/image_tss/';

// Pastikan folder ada, jika tidak, buat foldernya
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Logic 1: UPDATE facility (EDIT)
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $deskripsi = $_POST['deskripsi'];

    $updateData = [
        'nama' => $nama,
        'kategori' => $kategori,
        'deskripsi' => $deskripsi
    ];
    
    $fasilitasModel->updateFasilitas($id, $updateData);
    
    // Handle 3 image slots
    for ($i = 0; $i < 3; $i++) {
        $input_name = 'gambar_' . $i;
        $img_id_name = 'img_id_' . $i;
        $existing_id = isset($_POST[$img_id_name]) ? $_POST[$img_id_name] : '';

        if (!empty($_FILES[$input_name]['name'])) {
            // Bersihkan spasi dari nama file untuk keamanan
            $nama_file_asli = basename($_FILES[$input_name]['name']);
            // Tambahkan '_clean' agar mudah dibedakan dan amankan dari spasi
            $nama_file_bersih = time() . "_" . $i . "_" . str_replace(' ', '_', $nama_file_asli); 
            $folder = $uploadDir . $nama_file_bersih;

            if (move_uploaded_file($_FILES[$input_name]['tmp_name'], $folder)) {
                if (!empty($existing_id)) {
                    // Update existing image
                    $fasilitasModel->updateDokumentasi($existing_id, "image_tss/" . $nama_file_bersih);
                } else {
                    // Insert new image
                    $fasilitasModel->insertDokumentasi($id, "image_tss/" . $nama_file_bersih);
                }
            }
        }
    }
    
    // REDIRECT SETELAH UPDATE BERHASIL
    echo "<script>
        alert('Data fasilitas berhasil diupdate!');
        window.location.replace('/index.php?route=kelola_fasilitas');
    </script>";
    exit;
}

// Logic 2: CREATE new facility (SIMPAN)
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $deskripsi = $_POST['deskripsi'];

    $data = [
        'nama' => $nama,
        // PERBAIKAN: Gunakan 'kategori' sesuai nama kolom yang valid
        'kategori' => $kategori, 
        'deskripsi' => $deskripsi
    ];
    
    $fasilitasModel->createFasilitas($data);
    
    // Get newly created fasilitas ID
    $newFasilitas = $fasilitasModel->getLatestFasilitasByName($nama);
    $fasilitas_id = $newFasilitas['id'];

    if (!empty($_FILES['gambar']['name'])) {
        // Bersihkan spasi dari nama file untuk keamanan
        $nama_file_asli = basename($_FILES['gambar']['name']);
        // Tambahkan '_clean' agar mudah dibedakan dan amankan dari spasi
        $nama_file_bersih = time() . "_clean_" . str_replace(' ', '_', $nama_file_asli);
        $folder = $uploadDir . $nama_file_bersih;

        // Pindahkan file ke target directory
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $folder)) {
            // Jika berhasil, simpan nama file ke database
            $fasilitasModel->insertDokumentasi($fasilitas_id, "image_tss/" . $nama_file_bersih);
        } else {
            // Tampilkan error jika unggah gagal (opsional, untuk debugging)
             echo "<script>alert('Gagal memindahkan file yang diunggah ke folder target. Periksa izin folder.');</script>";
        }
    }
    
    // REDIRECT SETELAH SIMPAN BERHASIL
    echo "<script>
        alert('Data fasilitas baru berhasil disimpan!');
        window.location.replace('/index.php?route=kelola_fasilitas');
    </script>";
    exit;
}

// Logic 3: DELETE facility
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = $_GET['id'] ?? '';
    
    if ($id) {
        // PROSES HAPUS GAMBAR FISIK & DATABASE DULU
        $images = $fasilitasModel->getDokumentasiImages($id);
        foreach ($images as $image_path) {
            // Gunakan path absolut yang sama
            $full_path = realpath(__DIR__ . '/../../../') . '/' . ltrim($image_path, '/');
            if (file_exists($full_path)) {
                unlink($full_path);
            }
        }

        // Delete dokumentasi records
        $fasilitasModel->deleteDokumentasiByFasilitas($id);
        
        // Delete facility record
        $fasilitasModel->deleteFasilitas($id);
        
        // SETELAH DATA TERHAPUS, BARU MUNCULKAN ALERT & REDIRECT
        echo "<script>
            alert('Fasilitas berhasil dihapus!');
            window.location.replace('/index.php?route=kelola_fasilitas');
        </script>";
        exit;
    }
}

// JIKA MENGAKSES FILE TANPA POST/GET, KEMBALIKAN KE HALAMAN KELOLA FASILITAS
echo "<script>window.location.replace('/index.php?route=kelola_fasilitas');</script>";
exit;
?>