<?php
include('functions.php');

// 入力チェック（簡易）
if (!isset($_POST['url']) || $_POST['url'] === '' || !isset($_POST['id'])) {
    exit('paramError');
}

$url = $_POST['url'];
$type = $_POST['source_type'];
$time_page = $_POST['time_page'];
$summary = $_POST['summary'];
$id = $_POST['id'];

$pdo = connect_to_db();

// データ更新SQL
$sql = 'UPDATE gs_logos_table SET url=:url, type=:type, time_page=:time_page, summary=:summary WHERE id=:id';

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':url', $url, PDO::PARAM_STR);
$stmt->bindValue(':type', $type, PDO::PARAM_STR);
$stmt->bindValue(':time_page', $time_page, PDO::PARAM_STR);
$stmt->bindValue(':summary', $summary, PDO::PARAM_STR);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);

try {
    $status = $stmt->execute();
} catch (PDOException $e) {
    echo json_encode(["sql error" => "{$e->getMessage()}"]);
    exit();
}

header("Location:logos_read.php");
exit();