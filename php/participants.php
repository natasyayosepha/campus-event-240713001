<?php

$dataFile = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'participants.txt';
$participants = array();

if (file_exists($dataFile)) {
    $lines = file($dataFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $index => $line) {
        if ($index === 0) {
            continue;
        }
        $parts = explode('|', $line);
        if (count($parts) >= 8) {
            $participants[] = $parts;
        }
    }
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="id" xml:lang="id">
<head>
    <meta http-equiv="Content-Type" content="application/xhtml+xml; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Data Peserta</title>
    <link rel="stylesheet" type="text/css" href="../css/style.css" />
</head>
<body>
    <div class="container">
        <div class="top-nav">
            <a href="../index.xhtml">← Beranda</a>
            <a href="../registration.xhtml">Pendaftaran</a>
        </div>

        <div class="page-heading">
            <p class="eyebrow">PARTICIPANTS</p>
            <h1>Data Peserta</h1>
            <p>Total peserta terdaftar: <strong><?php echo count($participants); ?></strong></p>
        </div>

        <div class="table-wrapper">
            <table class="schedule-table">
                <caption>Peserta yang Sudah Mendaftar</caption>
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Waktu</th>
                        <th scope="col">Nama</th>
                        <th scope="col">NPM</th>
                        <th scope="col">Email</th>
                        <th scope="col">Program Studi</th>
                        <th scope="col">Sesi</th>
                    </tr>
                </thead>
                <tbody>
<?php if (count($participants) === 0): ?>
                    <tr>
                        <td colspan="7">Belum ada peserta yang terdaftar.</td>
                    </tr>
<?php else: ?>
<?php foreach ($participants as $participant): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($participant[0], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($participant[1], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($participant[2], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($participant[3], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($participant[4], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($participant[6], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($participant[7], ENT_QUOTES, 'UTF-8'); ?></td>
                    </tr>
<?php endforeach; ?>
<?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
