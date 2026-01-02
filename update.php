<?php
// POSTデータ取得
$name   = $_POST["name"];
$email  = $_POST["email"];
$age    = $_POST["age"];
$naiyou = $_POST["naiyou"];
$id     = $_POST["id"]; // hiddenで送られたID

// DB接続
include("funcs.php");
$pdo = db_conn();

// データ更新SQL作成
$sql = "UPDATE gs_an_table SET name=:name, email=:email, age=:age, naiyou=:naiyou WHERE id=:id";
$stmt = $pdo->prepare($sql);

$stmt->bindValue(':name',   $name,   PDO::PARAM_STR);
$stmt->bindValue(':email',  $email,  PDO::PARAM_STR);
$stmt->bindValue(':age',    $age,    PDO::PARAM_INT);
$stmt->bindValue(':naiyou', $naiyou, PDO::PARAM_STR);
$stmt->bindValue(':id',     $id,     PDO::PARAM_INT);
$status = $stmt->execute(); // 実行

// データ更新処理後
if($status==false){
    sql_error($stmt);
}else{
    // 更新に成功したら一覧画面(select.php)へ
    redirect("select.php");
}
?>