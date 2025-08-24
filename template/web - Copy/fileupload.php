<?php
$res = $msg = '';
$target_dir = "/home/acehotel/templebellnepal.com/project/career/";

$fullname   = $_POST["name"];
$tempFile   = $_FILES['myfile']['tmp_name'];
$filename   = $_FILES['myfile']['name'];
$fileParts  = pathinfo($filename);
$filenames_space = $fullname.'-'.mt_rand(10,100).'-'.$filename;
$filenames  = preg_replace('/\s+/', '-', $filenames_space);
$targetFile = $target_dir . $filenames;


$uploadOk = 1;
$imageFileType = pathinfo($targetFile, PATHINFO_EXTENSION);

// Check if image file is a actual image or fake image
if (isset($_POST["myfile"])) {
    $check = getimagesize($tempFile);
    if ($check !== false) {
        $msg = "File is an valid - " . $check["mime"] . ".";
        $uploadOk = 1;
    } else {
        $msg = "File is  invalid.";
        $uploadOk = 0;
    }
}
// Check if file already exists
if (file_exists($targetFile)) {
    $msg = "Sorry, file already exists.";
    $uploadOk = 0;
}
// Check file size
if ($_FILES["myfile"]["size"] > 2000000) {
    $msg = "Sorry, your file is too large.";
    $uploadOk = 0;
}
// Allow certain file formats
if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
    && $imageFileType != "gif" && $imageFileType != "pdf" && $imageFileType != "docx" && $imageFileType != "txt") {
    $msg = "Sorry, only JPG, JPEG, PDF, DOCX, TXT, PNG & GIF files are allowed.";
    $uploadOk = 0;
}
// Check if $uploadOk is set to 0 by an error
if ($uploadOk == 0) {
    $msg .= "Sorry, your file was not uploaded.";
// if everything is ok, try to upload file
} else {
    if (move_uploaded_file($tempFile, $targetFile)) {
        $res = basename($_FILES["myfile"]["name"]);
        $msg = "The file " . $filenames . " has been uploaded.";
    } else {
        $msg = "Sorry, there was an error uploading your file.";
    }
}

echo json_encode(array('msg' => $msg, 'filename' => $filenames));
