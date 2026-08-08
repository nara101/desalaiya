<?php
include "config.php";

$ip = $_SERVER['REMOTE_ADDR'];
$ua = isset($_SERVER['HTTP_USER_AGENT']) ? substr($_SERVER['HTTP_USER_AGENT'], 0, 255) : '';
$today = date('Y-m-d');

$check = $conn->prepare("SELECT id FROM visitors WHERE ip_address = ? AND visit_date = ?");
$check->bind_param("ss", $ip, $today);
$check->execute();
$check->store_result();

if ($check->num_rows == 0) {
    $insert = $conn->prepare("INSERT INTO visitors (ip_address, user_agent, visit_date) VALUES (?, ?, ?)");
    $insert->bind_param("sss", $ip, $ua, $today);
    $insert->execute();
}

$today = date('Y-m-d');
$yesterday = date('Y-m-d', strtotime('-1 day'));
$weekStart = date('Y-m-d', strtotime('monday this week'));
$lastWeekStart = date('Y-m-d', strtotime('monday last week'));
$lastWeekEnd = date('Y-m-d', strtotime('sunday last week'));
$monthStart = date('Y-m-01');
$lastMonthStart = date('Y-m-01', strtotime('-1 month'));
$lastMonthEnd = date('Y-m-t', strtotime('-1 month'));

function countVisitors($conn, $where) {
    $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM visitors WHERE $where");
    $row = mysqli_fetch_assoc($result);
    return (int)$row['total'];
}

$data = [
    'hari_ini'     => countVisitors($conn, "visit_date = '$today'"),
    'kemarin'      => countVisitors($conn, "visit_date = '$yesterday'"),
    'minggu_ini'   => countVisitors($conn, "visit_date >= '$weekStart' AND visit_date <= '$today'"),
    'minggu_lalu'  => countVisitors($conn, "visit_date >= '$lastWeekStart' AND visit_date <= '$lastWeekEnd'"),
    'bulan_ini'    => countVisitors($conn, "visit_date >= '$monthStart' AND visit_date <= '$today'"),
    'bulan_lalu'   => countVisitors($conn, "visit_date >= '$lastMonthStart' AND visit_date <= '$lastMonthEnd'"),
    'total'        => countVisitors($conn, "1=1")
];

header('Content-Type: application/json');
echo json_encode($data);
?>
