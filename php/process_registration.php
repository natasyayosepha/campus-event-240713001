<?php
/* Server-side validation and simple text-file storage. */

function clean_input($value) {
    return trim(str_replace(array("\r", "\n", "|"), " ", $value));
}

function show_error($message) {
    $safeMessage = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
    echo '<!DOCTYPE html>';
    echo '<html xmlns="http://www.w3.org/1999/xhtml" lang="id" xml:lang="id">';
    echo '<head><meta http-equiv="Content-Type" content="application/xhtml+xml; charset=UTF-8" />';
    echo '<title>Pendaftaran Gagal</title><link rel="stylesheet" type="text/css" href="../css/style.css" /></head>';
    echo '<body><div class="container narrow"><div class="card">';
    echo '<h1>Pendaftaran Gagal</h1><p>' . $safeMessage . '</p>';
    echo '<a class="button" href="../registration.xhtml">Kembali ke Form</a>';
    echo '</div></div></body></html>';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    show_error('Akses tidak valid. Silakan gunakan form pendaftaran.');
}

$fullName = clean_input(isset($_POST['full_name']) ? $_POST['full_name'] : '');
$studentId = clean_input(isset($_POST['student_id']) ? $_POST['student_id'] : '');
$email = clean_input(isset($_POST['email']) ? $_POST['email'] : '');
$phone = clean_input(isset($_POST['phone']) ? $_POST['phone'] : '');
$studyProgram = clean_input(isset($_POST['study_program']) ? $_POST['study_program'] : '');
$session = clean_input(isset($_POST['session']) ? $_POST['session'] : '');
$agreement = isset($_POST['agreement']) ? $_POST['agreement'] : '';

$allowedPrograms = array(
    'Informatika',
    'Sistem Informasi',
    'Teknik Industri'
);

$allowedSessions = array(
    'Web Development',
    'UI/UX Design',
    'Introduction to AI'
);

if (strlen($fullName) < 3 || strlen($fullName) > 100) {
    show_error('Nama lengkap harus 3–100 karakter.');
}

if (!preg_match('/^[0-9]{5,20}$/', $studentId)) {
    show_error('NPM harus berupa angka dengan panjang 5–20 digit.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
    show_error('Format email tidak valid.');
}

if (!preg_match('/^[0-9+\- ]{10,20}$/', $phone)) {
    show_error('Nomor HP tidak valid.');
}

if (!in_array($studyProgram, $allowedPrograms, true)) {
    show_error('Program studi tidak valid.');
}

if (!in_array($session, $allowedSessions, true)) {
    show_error('Pilihan sesi tidak valid.');
}

if ($agreement !== 'yes') {
    show_error('Anda harus menyetujui pernyataan data.');
}

$dataDirectory = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'data';
$dataFile = $dataDirectory . DIRECTORY_SEPARATOR . 'participants.txt';

if (!is_dir($dataDirectory) && !mkdir($dataDirectory, 0755, true)) {
    show_error('Folder penyimpanan data tidak dapat dibuat.');
}

if (!file_exists($dataFile)) {
    $header = "ID|Waktu|Nama|NPM|Email|No HP|Program Studi|Sesi\n";
    file_put_contents($dataFile, $header, LOCK_EX);
}

$recordId = 'EVT-' . date('YmdHis');
$timestamp = date('Y-m-d H:i:s');
$record = implode('|', array(
    $recordId,
    $timestamp,
    $fullName,
    $studentId,
    $email,
    $phone,
    $studyProgram,
    $session
)) . PHP_EOL;

if (file_put_contents($dataFile, $record, FILE_APPEND | LOCK_EX) === false) {
    show_error('Data gagal disimpan. Pastikan folder data memiliki izin tulis.');
}

$safeName = htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8');
$safeId = htmlspecialchars($recordId, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="id" xml:lang="id">
<head>
    <meta http-equiv="Content-Type" content="application/xhtml+xml; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pendaftaran Berhasil</title>
    <link rel="stylesheet" type="text/css" href="../css/style.css" />
</head>
<body>
    <div class="container narrow">
        <div class="card">
            <p class="eyebrow">REGISTRATION SUCCESS</p>
            <h1>Pendaftaran Berhasil!</h1>
            <p>Terima kasih, <strong><?php echo $safeName; ?></strong>. Data pendaftaran Anda sudah tersimpan.</p>
            <p><strong>ID Pendaftaran:</strong> <?php echo $safeId; ?></p>
            <a class="button" href="../index.xhtml">Kembali ke Beranda</a>
            <a class="button secondary" href="participants.php">Lihat Data Peserta</a>
        </div>
    </div>
</body>
</html>
