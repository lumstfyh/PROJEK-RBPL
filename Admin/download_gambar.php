<?php
session_start();
if (!isset($_SESSION['idAdmin'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['file'])) {
    $fileName = basename(urldecode($_GET['file'])); 
    $filePath = 'uploads/' . $fileName; 

    $realFilePath = realpath($filePath);
    $uploadPath = realpath('uploads/');

    if ($realFilePath && strpos($realFilePath, $uploadPath) === 0 && file_exists($realFilePath)) {
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        switch ($fileExtension) {
            case 'jpeg':
                $contentType = 'image/jpeg';
                break;
            case 'png':
                $contentType = 'image/png';
                break;
            case 'gif':
                $contentType = 'image/gif';
                break;
            default:
                $contentType = 'application/octet-stream'; 
                break;
        }

        // header HTTP untuk unduhan
        header('Content-Description: File Transfer');
        header('Content-Type: ' . $contentType);
        header('Content-Disposition: attachment; filename="' . $fileName . '"'); 
        header('Content-Transfer-Encoding: binary');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($realFilePath)); 

        // Kosongkan buffer output PHP dan server web 
        ob_clean();
        flush();

        readfile($realFilePath);
        exit;
    } else {
        header("HTTP/1.0 404 Not Found");
        echo "Error: File tidak ditemukan atau tidak valid.";
        exit;
    }
} else {
    header("HTTP/1.0 400 Bad Request");
    echo "Error: Nama file tidak diberikan.";
    exit;
}
?>