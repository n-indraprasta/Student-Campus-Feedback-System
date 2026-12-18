<?php
// db.php - dipanggil di SETIAP endpoint. Isinya: koneksi database + fungsi bantu.

session_start();                                         // aktifkan session (ingatan login)
header("Content-Type: application/json; charset=utf-8"); // kita selalu menjawab dengan JSON

// Kirim jawaban sukses lalu berhenti
function respond($data, $code = 200) {
  http_response_code($code);
  echo json_encode($data);
  exit;
}

// Kirim jawaban gagal. Frontend Anda membaca field "message" ini.
function fail($message, $code = 400) {
  respond(["message" => $message], $code);
}

// Baca data JSON yang dikirim frontend
function input() {
  $data = json_decode(file_get_contents("php://input"), true);
  return is_array($data) ? $data : [];
}

// Pastikan metode request benar (GET / POST)
function requireMethod($method) {
  if ($_SERVER["REQUEST_METHOD"] !== $method) fail("Method not allowed.", 405);
}

// Koneksi ke MySQL (XAMPP default: user root, password kosong)
try {
  $pdo = new PDO(
    "mysql:host=127.0.0.1;dbname=scfs_db;charset=utf8mb4",
    "root",
    "",
    [
      PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
  );
} catch (PDOException $e) {
  fail("Database connection failed.", 500);
}