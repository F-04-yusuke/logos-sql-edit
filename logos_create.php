<?php
// 1. 共通ファイルを読み込む
include('functions.php');

// 2. 入力チェック
if (
  !isset($_POST['url']) || $_POST['url'] === '' ||
  !isset($_POST['source_type']) || $_POST['source_type'] === ''
) {
  exit('paramError');
}

// 3. データの受け取り
$url = $_POST['url'];
$type = $_POST['source_type'];
$time_page = $_POST['time_page'];
$summary = $_POST['summary'];

// 4. DB接続（functions.phpの機能を使う）
// ここで自動的に gs_php_logos に繋がります！
$pdo = connect_to_db();

// 5. データ登録SQL作成
$sql = 'INSERT INTO gs_logos_table(id, url, type, time_page, summary, indate, deleted_at) VALUES(NULL, :url, :type, :time_page, :summary, sysdate(), NULL)';

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':url', $url, PDO::PARAM_STR);
$stmt->bindValue(':type', $type, PDO::PARAM_STR);
$stmt->bindValue(':time_page', $time_page, PDO::PARAM_STR);
$stmt->bindValue(':summary', $summary, PDO::PARAM_STR);

// 6. SQL実行
try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

// 7. 入力画面に戻る
header("Location:logos_input.php");
exit();