<?php
require 'db.php';
if (isset($_POST["submit"])) {
    if (is_array($_FILES)) {
        session_start();
        $file = $_FILES['image']['tmp_name'];
        $sourceProperties = getimagesize($file);
        $fileNewName = time();
        $folderPath = "upload/";
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageType = $sourceProperties[2];

        switch ($imageType) {
            case IMAGETYPE_PNG:
                $imageResourceId = imagecreatefrompng($file);
                $targetLayer = imageResize($imageResourceId, $sourceProperties[0], $sourceProperties[1]);
                imagepng($targetLayer, $folderPath . $fileNewName . "_thump." . $ext);
                $_SESSION['picture'] = $folderPath . $fileNewName . "_thump." . $ext;
                break;

            case IMAGETYPE_GIF:
                $imageResourceId = imagecreatefromgif($file);
                $targetLayer = imageResize($imageResourceId, $sourceProperties[0], $sourceProperties[1]);
                imagegif($targetLayer, $folderPath . $fileNewName . "_thump." . $ext);
                $_SESSION['picture'] = $folderPath . $fileNewName . "_thump." . $ext;
                break;

            case IMAGETYPE_JPEG:
                $imageResourceId = imagecreatefromjpeg($file);
                $targetLayer = imageResize($imageResourceId, $sourceProperties[0], $sourceProperties[1]);
                imagejpeg($targetLayer, $folderPath . $fileNewName . "_thump." . $ext);
                $_SESSION['picture'] = $folderPath . $fileNewName . "_thump." . $ext;
                break;

            default:
                echo "Invalid Image type.";
                exit;
                break;
        }
        move_uploaded_file($file, $folderPath . $fileNewName . "." . $ext);
        try {

            $imgPath = $folderPath . $fileNewName . '.' . $ext;
            $w = intval($_POST['width']);
            $h = intval($_POST['height']);

            $stmt = $pdo->prepare("INSERT INTO images (image_path, width, height) VALUES (:path, :w, :h)");
            $stmt->bindParam(':path', $imgPath, PDO::PARAM_STR);
            $stmt->bindParam(':w', $w, PDO::PARAM_INT);
            $stmt->bindParam(':h', $h, PDO::PARAM_INT);
            $stmt->execute();
            header('Location: index.php');
            exit;
        }catch(PDOException $e){
            error_log('PDO Error: ' . $e->getMessage());
        }
        header('location:index.php');
    }
}


function imageResize($imageResourceId, $width, $height){
    $targetWidth = $_POST['width'];
    $targetHeight = $_POST['height'];
    $targetLayer = imagecreatetruecolor($targetWidth, $targetHeight);
    imagecopyresampled($targetLayer, $imageResourceId, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);
    return $targetLayer;
}
