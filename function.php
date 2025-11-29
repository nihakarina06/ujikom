<?php
// Koneksi database
$conn = mysqli_connect("localhost", "root", "", "simbs");

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Fungsi bantu untuk mengambil data dari query
function query($query){
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while( $row = mysqli_fetch_assoc($result) ) {
        $rows[] = $row;
    }
    return $rows;
}

// --- FUNGSI UTILITY ---

function upload_gambar($kode_buku, $judul) {
    
    // Pastikan key 'gambar' ada di $_FILES
    if (!isset($_FILES['gambar'])) {
        return false;
    }

    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    // 1. Cek apakah tidak ada gambar yang diupload (Error 4)
    if( $error === 4 ) {
        // Jika error 4 saat mengubah data, ini mungkin disengaja (tidak ganti gambar)
        // Tapi jika di fungsi tambah data, ini adalah error.
        // Kita biarkan saja return false, karena fungsi pemanggil akan menanganinya.
        return false;
    }

    // 2. Cek ekstensi file
    $ekstensiValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    if( !in_array($ekstensiGambar, $ekstensiValid) ) {
        echo "<script>
                  alert('yang anda upload bukan gambar!');
              </script>";
        return false;
    }

    // 3. Cek ukuran file (Max 2MB)
    if( $ukuranFile > 2000000 ) {
        echo "<script>
                  alert('ukuran gambar terlalu besar (maks 2MB)!');
              </script>";
        return false;
    }

    // 4. Lolos pengecekan, generate nama gambar baru
    $namaFileBaru = $kode_buku . "_" .preg_replace('/\s+/', '_', $judul) . "_" . uniqid() . '.' . $ekstensiGambar;

    // Pastikan folder 'img/' sudah ada dan bisa ditulis
    if (!is_dir('img')) {
        mkdir('img', 0777, true);
    }
    move_uploaded_file($tmpName, 'img/' . $namaFileBaru);

    return $namaFileBaru;
}

// --- CRUD BUKU ---

function tambah_data_buku($data){
    global $conn;

    // 1. KEAMANAN & PENGAMBILAN DATA
    $kode_buku = mysqli_real_escape_string($conn, $data['kode_buku']);
    $judul = mysqli_real_escape_string($conn, $data['judul']);
    // KOREKSI NAMA KOLOM: Menggunakan 'Deskripsi' (D kapital) jika mengikuti struktur DB
    $deskripsi = mysqli_real_escape_string($conn, $data['deskripsi']); 
    $penulis = mysqli_real_escape_string($conn, $data['penulis']);
    $tahun_terbit = $data['tahun_terbit']; 
    $id_kategori = $data['id_kategori'];
    $jumlah = $data['jumlah']; 

    // 2. Proses upload gambar
    // Jika upload_gambar mengembalikan false karena error 4 (tidak ada file), kita bisa return false
    $gambar = upload_gambar($kode_buku, $judul);
    if( !$gambar){
        return 0; // Kembalikan 0 (seperti affected rows 0)
    }

    // 3. QUERY INSERT
    // KOREKSI NAMA KOLOM: Ubah 'deskripsi' menjadi 'Deskripsi' jika di DB Anda menggunakan D kapital
    $query = "INSERT INTO buku (kode_buku, judul, Deskripsi, penulis, tahun_terbit, id_kategori, gambar, jumlah, tanggal_input)
              VALUES ('$kode_buku', '$judul', '$deskripsi', '$penulis', '$tahun_terbit', '$id_kategori', '$gambar', '$jumlah', NOW())";
              
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn); 
}

function ubah_data_buku($data){
    global $conn;

    // 1. KEAMANAN & PENGAMBILAN DATA
    $id = $data['id_buku']; // Asumsi: input form memiliki hidden field id_buku
    $kode_buku = mysqli_real_escape_string($conn, $data['kode_buku']);
    $judul = mysqli_real_escape_string($conn, $data['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $data['deskripsi']);
    $penulis = mysqli_real_escape_string($conn, $data['penulis']);
    $tahun_terbit = $data['tahun_terbit'];
    $id_kategori = $data['id_kategori'];
    $jumlah = $data['jumlah'];
    $gambarLama = $data['gambarLama'];

    // 2. Penanganan Gambar
    if( $_FILES['gambar']['error'] === 4 ){
        $gambar = $gambarLama;
    }else{
        $gambar = upload_gambar($kode_buku, $judul);
        if(!$gambar){
            return 0; // Jika upload gagal, hentikan proses
        }

        // Hapus gambar lama (Hanya jika gambar lama bukan file default)
        if(file_exists('img/' . $gambarLama) && $gambarLama !== 'default.png'){ 
            unlink('img/' . $gambarLama);
        }
    }

    // 3. KOREKSI QUERY UPDATE
    // KOREKSI NAMA KOLOM: Gunakan 'Deskripsi' (D kapital) jika di DB Anda menggunakan D kapital
    $query = "UPDATE buku SET
                kode_buku = '$kode_buku',
                judul = '$judul',
                Deskripsi = '$deskripsi',
                penulis = '$penulis',
                tahun_terbit = '$tahun_terbit',
                gambar = '$gambar',
                id_kategori = '$id_kategori',
                jumlah = '$jumlah'
              WHERE id_buku = $id
              ";

    mysqli_query($conn, $query);
    
    return mysqli_affected_rows($conn); 
}

function hapus_data_buku($id){
    global $conn;
    // KOREKSI: Gunakan nama kolom ID yang benar ('id_buku')
    $query = "DELETE FROM buku WHERE id_buku = $id"; 
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);    
}

function cari_buku($keyword){
    global $conn;
    $keyword = mysqli_real_escape_string($conn, $keyword);

    // KOREKSI: Sudah benar, menggunakan id_kategori = id_kategori
    $query = "SELECT buku.*, kategori.nama_kategori FROM buku
              INNER JOIN kategori ON buku.id_kategori = kategori.id_kategori
              WHERE
              buku.judul LIKE '%$keyword%' OR
              buku.penulis LIKE '%$keyword%' OR
              kategori.nama_kategori LIKE '%$keyword%' 
              ORDER BY buku.tahun_terbit DESC
            ";
    return query($query);
}

// --- CRUD KATEGORI ---

function tambah_data_kategori($data){
    global $conn;

    $nama_kategori = mysqli_real_escape_string($conn, $data['nama_kategori']);
    $deskripsi = mysqli_real_escape_string($conn, $data['deskripsi']);

    // KOREKSI NAMA KOLOM: 'deskripsi' di tabel kategori adalah huruf kecil
    $query = "INSERT INTO kategori (nama_kategori, deskripsi, tanggal_input)
              VALUES ('$nama_kategori', '$deskripsi', NOW())";
              
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);    
}

function ubah_data_kategori($data){
    global $conn;

    $id = $data['id_kategori']; 
    $nama_kategori = mysqli_real_escape_string($conn, $data['nama_kategori']);
    $deskripsi = mysqli_real_escape_string($conn, $data['deskripsi']);

    // KOREKSI NAMA KOLOM: 'deskripsi' di tabel kategori adalah huruf kecil
    $query = "UPDATE kategori SET
                nama_kategori = '$nama_kategori',
                deskripsi = '$deskripsi'
              WHERE id_kategori = $id
              ";

    mysqli_query($conn, $query);
    
    return mysqli_affected_rows($conn); 
}

function hapus_data_kategori($id){
    global $conn;
    // KOREKSI: Gunakan nama kolom ID yang benar ('id_kategori')
    $query = "DELETE FROM kategori WHERE id_kategori = $id";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);    
}

function cari_kategori($keyword){
    global $conn;
    $keyword = mysqli_real_escape_string($conn, $keyword);

    $query = "SELECT * FROM kategori
              WHERE
              nama_kategori LIKE '%$keyword%'
              ORDER BY tanggal_input DESC 
            ";
    return query($query);
}

// --- OTENTIKASI (REGISTER & LOGIN) ---

function register($data_register){
    global $conn;

    $username = mysqli_real_escape_string($conn, $data_register['username']);
    $email    = mysqli_real_escape_string($conn, $data_register['email']);
    $password = $data_register['password']; 

    $query_cek = "SELECT username, email FROM user WHERE username = '$username' OR email = '$email'";
    $result_cek = mysqli_query($conn, $query_cek);

    if(mysqli_num_rows($result_cek) > 0){
        return "username atau email sudah terdaftar, gunakan yang lain";
    }

    if(strlen($password) < 8){
        return "password harus mengandung minimal 8 karakter"; 
    }

    $password_hashed = password_hash($password, PASSWORD_DEFAULT);
    $query_insert = "INSERT INTO user (username, email, password) 
                     VALUES('$username', '$email', '$password_hashed')";
                     
    mysqli_query($conn, $query_insert);

    return (mysqli_affected_rows($conn) > 0) ? true : "Pendaftaran gagal, coba lagi.";
}

function login($data){
    global $conn;
    $username = $data['username'];
    $password = $data['password'];

    $cek = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
    
    if(mysqli_num_rows($cek) === 1){
        $row = mysqli_fetch_assoc($cek);
        
        if(password_verify($password, $row['password'])){
            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];
            return true;
        } else {
            return "salah password";
        }
    } else {
        return "username salah";
    }
}
?>