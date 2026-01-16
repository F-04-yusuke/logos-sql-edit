<?php
// DB接続関数（PDO）
function connect_to_db()
{
    // XAMPPの初期設定
    $dbn = 'mysql:dbname=gs_php_logos;charset=utf8;port=3306;host=localhost';
    $user = 'root';
    $pwd = '';

    try {
        return new PDO($dbn, $user, $pwd);
    } catch (PDOException $e) {
        echo json_encode(["db error" => "{$e->getMessage()}"]);
        exit();
    }
}