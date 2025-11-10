<?php
if($_FILES['fileUploads']){
    $path=$_FILES['fileUploads']['name'];
    $upload_path=__DIR__."/uploads/".$path;
   if(move_uploaded_file($_FILES['fileUploads']['tmp_name'],$upload_path)){
    echo("file Uploaded");
   }
   else{
    echo("no file is uploaded");
   }
}




?>