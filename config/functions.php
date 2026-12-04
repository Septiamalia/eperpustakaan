<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header("Location: " . $url);
    exit;
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function dbPrepareAndExecute(mysqli $conn, string $sql, string $types = '', array $params = []): mysqli_stmt
{
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        throw new RuntimeException('Prepare failed: ' . mysqli_error($conn));
    }

    if ($types !== '' && !empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }

    if (!mysqli_stmt_execute($stmt)) {
        $err = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
        throw new RuntimeException('Execute failed: ' . $err);
    }

    return $stmt;
}

function dbFetchAll(mysqli $conn, string $sql, string $types = '', array $params = []): array
{
    $stmt = dbPrepareAndExecute($conn, $sql, $types, $params);
    $result = mysqli_stmt_get_result($stmt);
    $rows = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        mysqli_free_result($result);
    }
    mysqli_stmt_close($stmt);
    return $rows;
}

function dbFetchOne(mysqli $conn, string $sql, string $types = '', array $params = []): ?array
{
    $rows = dbFetchAll($conn, $sql, $types, $params);
    return $rows[0] ?? null;
}

function dbExecute(mysqli $conn, string $sql, string $types = '', array $params = []): int
{
    $stmt = dbPrepareAndExecute($conn, $sql, $types, $params);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    return $affected;
}

function dbInsert(mysqli $conn, string $sql, string $types = '', array $params = []): int
{
    $stmt = dbPrepareAndExecute($conn, $sql, $types, $params);
    $insertId = (int) mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);
    return $insertId;
}

function cekLogin(string $loginUrl = '../login.php'): void
{
    if (!isset($_SESSION['id_user']) || !isset($_SESSION['role'])) {
        redirect($loginUrl);
    }
}

function cekMember(string $loginUrl = '../login.php'): void
{
    cekLogin($loginUrl);
    if ($_SESSION['role'] !== 'member' && $_SESSION['role'] !== 'admin') {
        redirect($loginUrl);
    }
}

function cekAdmin(string $loginUrl = '../login.php'): void
{
    cekLogin($loginUrl);
    if ($_SESSION['role'] !== 'admin') {
        redirect($loginUrl);
    }
}

function getPengaturan(mysqli $conn, string $kunci, string $default = ''): string
{
    $check = mysqli_query($conn, "SHOW TABLES LIKE 'pengaturan'");
    if (!$check || mysqli_num_rows($check) === 0) {
        return $default;
    }
    $row = dbFetchOne($conn, "SELECT nilai FROM pengaturan WHERE kunci = ?", 's', [$kunci]);
    return $row ? (string) $row['nilai'] : $default;
}

function isPasswordHashed(string $hash): bool
{
    $info = password_get_info($hash);
    return !empty($info['algo']);
}
