
<form method="post" action="xuly.php" enctype="multipart/form-data">
    <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
            <td><label for="hoten">Họ và Tên: </label></td>
            <td><input type="text" name="hoten" /></td>
        </tr>
        <tr>
            <td><label for="uploadfile">Chọn File Ảnh: </label></td>
            <td><input type="file" name="uploadfile" /></td>
        </tr>
        <tr>
            <td><label for="mota">Thông tin bổ sung: </label></td>
            <td><textarea style="width:300px; height:100px;" name="mota"></textarea></td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" value="Thêm mới"/>
                <input type="reset" value="Hủy"/>
            </td>
        </tr>
    </table>
</form>
<?php
if(isset($_GET['what'])){
    if($_GET['what']=='done')
        echo "<div style='color:white;background-color:green;padding:5px;'>Dữ liệu thêm vào thành công!</div>";
    else if($_GET['what']=='error' && isset($_GET['msg']))
        echo "<div style='color:white;background-color:red;padding:5px;'>Lỗi:".$_GET['msg']."</div>";
}
?>
