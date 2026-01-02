<?php
// GETデータ取得
$id = $_GET["id"];

// DB接続
include("funcs.php");
$pdo = db_conn();

// データ削除SQL作成
$stmt = $pdo->prepare("DELETE FROM gs_an_table WHERE id=:id");
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$status = $stmt->execute(); // 実行

// データ削除処理後
if($status==false){
    sql_error($stmt);
}else{
    // 削除に成功したら一覧画面(select.php)へ
    redirect("select.php");
}
?>
