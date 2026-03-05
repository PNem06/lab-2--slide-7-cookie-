<?php
    
    require "data.php";
    require "cookie_module.php";
    require "upload_module.php";
    if(isset($_POST['hoten']) && isset($_POST['mota'])){
        loadData('mydata', $data); // tai lai du lieu tu cookie len $data
        $hoten = $_POST['hoten'];
        $mota = $_POST['mota'];
        if(!array_key_exists($hoten, $data)){
            uploadFileTo("./img/", $hinhanh);
            addData('mydata', $data, $hoten, $hinhanh, $mota);
            header("Location: adddata.php?what=done");
        }else 
        header("Location: adddata.php?what=error&msg=Khóa đã tồn tại");
    }else
    header("Location: adddata.php");
?>