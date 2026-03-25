<?php
include 'db.php';
session_start();
if (!isset($_SESSION['admin'])) { exit; }

if(isset($_GET['id'])){
    $id = $_GET['id'];
    
    // Fetch image names to delete from server
    $res = mysqli_query($conn, "SELECT * FROM localities_projects WHERE id = '$id'");
    $data = mysqli_fetch_assoc($res);

    for($i=1; $i<=4; $i++){
        $img = "img".$i;
        if(!empty($data[$img])){ unlink("uploads/".$data[$img]); }
    }
    if(!empty($data['brochure'])){ unlink("uploads/".$data['brochure']); }

    $sql = "DELETE FROM localities_projects WHERE id = '$id'";
    if(mysqli_query($conn, $sql)){
        header("Location: add_locality.php");
    }
}
?>