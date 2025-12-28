<?php
    include("../config.php");

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $stud_id = filter_var($_POST['stud_id'], FILTER_VALIDATE_INT);
        $username = filter_var($_POST['username'], FILTER_SANITIZE_SPECIAL_CHARS);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
         

        $uploadDir = "../studentuploads/";
        $maxSize = 2 * 1024 * 1024;
        $allowedMime = ['image/jpeg', 'image/png'];
        $allowedExt = ['jpg', 'jpeg', 'png'];

        if (empty($username)) {
            die("Username required");
        }
        if(empty($password)){
            die("Password Required");
        }
        
        function uploadFile($fileInput, $uploadDir, $allowedExt, $allowedMime, $maxSize){
            if (!isset($_FILES[$fileInput]) || $_FILES[$fileInput]['error'] !== UPLOAD_ERR_OK) {
                return ['success' => false, 'message' => "$fileInput upload error"];
            }

            $file = $_FILES[$fileInput];

            // Check size
            if ($file['size'] > $maxSize) {
                return ['success' => false, 'message' => "$fileInput is too large"];
            }

            // Check MIME type
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($file['tmp_name']);

            if (!in_array($mimeType, $allowedMime)) {
                return ['success' => false, 'message' => "$fileInput invalid file type"];
            }

            // Check extension
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowedExt)) {
                return ['success' => false, 'message' => "$fileInput invalid file extension"];
            }
            
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Move file
            $newName = uniqid($fileInput.'_') . "." . $ext;
            if (move_uploaded_file($file['tmp_name'], $uploadDir . $newName)) {
                return ['success' => true, 'filename' => $newName];
            }else{
                return ['success' => false, 'message' => "file movement failed"];
            }
        }

        $profile = uploadFile('profile', $uploadDir, $allowedExt, $allowedMime, $maxSize);
        $sign = uploadFile('sign', $uploadDir, $allowedExt, $allowedMime, $maxSize);

        if (!$profile['success'] || !$sign['success']) {
            echo json_encode(['success' => false, 'message' => "Failed upload"]);
            exit();
        }

        $stmt = $conn -> prepare("INSERT INTO students (stud_no, stud_name, stud_password, stud_profile, stud_signature) VALUES(?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $stud_id, $username, $password, $profile['filename'], $sign['filename']);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'User registered successfully', 'profile' => $profile['filename'], 'sign' => $sign['filename']]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database insert failed']);
        }

        $stmt->close();
        $conn->close();
    }
?>