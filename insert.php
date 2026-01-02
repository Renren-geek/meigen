<?php
// POSTデータ取得
$name   = $_POST["name"];
$email  = $_POST["email"]; // シチュエーション
$age    = $_POST["age"];   // 衝撃度
$naiyou = $_POST["naiyou"]; // 名言本文

// DB接続
include("funcs.php");
$pdo = db_conn();

// データ登録SQL作成
// indateはsysdate()で実行時の時間を自動保存する
$stmt = $pdo->prepare("INSERT INTO gs_an_table(name,email,age,naiyou,indate)VALUES(:name,:email,:age,:naiyou,sysdate())");

$stmt->bindValue(':name',   $name,   PDO::PARAM_STR);
$stmt->bindValue(':email',  $email,  PDO::PARAM_STR);
$stmt->bindValue(':age',    $age,    PDO::PARAM_INT);
$stmt->bindValue(':naiyou', $naiyou, PDO::PARAM_STR);
$status = $stmt->execute(); // 実行

// データ登録処理後
if($status==false){
    sql_error($stmt);
}else{
    // 登録に成功したら一覧画面(select.php)へ
    redirect("select.php");
}
?>