<?php
include 'db.php';
session_start();
if (!isset($_SESSION['admin'])) { exit; }

if(isset($_GET['id'])){
    $id = $_GET['id'];

    // Pehle images ke naam fetch karein taaki folder se delete ho sakein
    $res = mysqli_query($conn, "SELECT * FROM featured_properties WHERE id = '$id'");
    $data = mysqli_fetch_assoc($res);

    // Delete Images from Folder
    for($i=1; $i<=4; $i++){
        $img = "img".$i;
        if(!empty($data[$img])){ unlink("uploads/".$data[$img]); }
    }
    // Delete Brochure
    if(!empty($data['brochure'])){ unlink("uploads/".$data['brochure']); }

    // Delete from DB
    $sql = "DELETE FROM featured_properties WHERE id = '$id'";
    if(mysqli_query($conn, $sql)){
        header("Location: add_property.php");
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
}
?>