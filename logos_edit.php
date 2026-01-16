<?php
include('functions.php');

if (!isset($_GET['id'])) {
    exit('paramError');
}

$id = $_GET['id'];
$pdo = connect_to_db();

// IDで1件指定して取得
$sql = 'SELECT * FROM gs_logos_table WHERE id = :id';
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);

try {
    $status = $stmt->execute();
} catch (PDOException $e) {
    echo json_encode(["sql error" => "{$e->getMessage()}"]);
    exit();
}

$record = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>LOGOS編集</title>
</head>
<body>
  <form action="logos_update.php" method="POST">
    <fieldset>
      <legend>根拠の編集</legend>
      <a href="logos_read.php">一覧画面</a>
      <div>URL: <input type="text" name="url" value="<?= $record['url'] ?>"></div>
      <div>
        分類: <select name="source_type">
          <option value="YouTube" <?= $record['type']=='YouTube'?'selected':'' ?>>YouTube</option>
          <option value="記事" <?= $record['type']=='記事'?'selected':'' ?>>記事</option>
        </select>
      </div>
      <div>箇所: <input type="text" name="time_page" value="<?= $record['time_page'] ?>"></div>
      <div>要約: <textarea name="summary"><?= $record['summary'] ?></textarea></div>
      
      <input type="hidden" name="id" value="<?= $record['id'] ?>">
      <button>更新</button>
    </fieldset>
  </form>
</body>
</html>