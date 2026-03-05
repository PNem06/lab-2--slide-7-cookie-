<?php
//Upload file len thu muc_files trong thu muc web va giu nguyen ten file la $oldfilename
function uploadFileTo($uploaddir, &$oldfilename){
    $filetam = $_FILES['uploadfile']['tmp_name'];
    $oldfilename = $_FILES['uploadfile']['name'];
    return move_uploaded_file($filetam, $uploaddir.$oldfilename);
}
//Upload file len thu muc_files trong thu muc web va doi ten file thành $newfilename
function uploadAndRenameFile($uploaddir, $newfilename){
    $filetam = $_FILES['uploadfile']['tmp_name'];
    return move_uploaded_file($filetam, $uploaddir.$newfilename);
}
?>