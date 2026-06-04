<?php
/*
 * InfinityFree database settings.
 * Edit these values using the exact MySQL details shown in InfinityFree Control Panel.
 * Use the remote MySQL hostname from InfinityFree. A local machine may use its own local DB host during testing.
 */
define('DB_HOST', 'sqlXXX.infinityfree.com');
define('DB_NAME', 'if0_xxxxxxxx_ntpc_safety');
define('DB_USER', 'if0_xxxxxxxx');
define('DB_PASS', 'your_password_here');
define('DB_CHARSET', 'utf8mb4');

$conn = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$dbConnectionError = '';
if ($conn->connect_errno) {
    $dbConnectionError = $conn->connect_error;
    $conn = null;
} else {
    $conn->set_charset(DB_CHARSET);
}

function db()
{
    global $conn;
    return $conn;
}

function dbConnectionError()
{
    global $dbConnectionError;
    if (defined('APP_ENV') && APP_ENV === 'development') {
        return $dbConnectionError;
    }
    return 'Database connection failed. Please check hosting database settings.';
}

function executeQuery($sql, $params = [], $types = '')
{
    $connection = db();
    if (!$connection) {
        return false;
    }

    $stmt = $connection->prepare($sql);
    if (!$stmt) {
        return false;
    }

    if (!empty($params)) {
        if ($types === '') {
            $types = str_repeat('s', count($params));
        }
        $stmt->bind_param($types, ...$params);
    }

    if (!$stmt->execute()) {
        $stmt->close();
        return false;
    }

    return $stmt;
}

function fetchOne($sql, $params = [], $types = '')
{
    $stmt = executeQuery($sql, $params, $types);
    if (!$stmt) {
        return null;
    }
    $result = $stmt->get_result();
    $row = $result ? $result->fetch_assoc() : null;
    $stmt->close();
    return $row;
}

function fetchAll($sql, $params = [], $types = '')
{
    $stmt = executeQuery($sql, $params, $types);
    if (!$stmt) {
        return [];
    }
    $result = $stmt->get_result();
    $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    $stmt->close();
    return $rows;
}

function insertRecord($sql, $params = [], $types = '')
{
    $stmt = executeQuery($sql, $params, $types);
    if (!$stmt) {
        return false;
    }
    $id = db()->insert_id;
    $stmt->close();
    return $id;
}

function updateRecord($sql, $params = [], $types = '')
{
    $stmt = executeQuery($sql, $params, $types);
    if (!$stmt) {
        return false;
    }
    $affected = $stmt->affected_rows;
    $stmt->close();
    return $affected;
}
