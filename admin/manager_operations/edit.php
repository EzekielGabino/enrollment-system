<?php
    include("../../config.php");

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $admin_id = filter_var($_POST['id'], FILTER_SANITIZE_SPECIAL_CHARS);
        $username = filter_var($_POST['username'], FILTER_SANITIZE_SPECIAL_CHARS);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $uploadDir = "../../manageruploads/";
        $maxSize = 2 * 1024 * 1024;
        $allowedMime = ['image/jpeg', 'image/png'];
        $allowedExt = ['jpg', 'jpeg', 'png'];

        if (empty($username)) {
            die("Username required");
        }
        if(empty($password)){
            die("Password Required");
        }

        $stmt1 = $conn->prepare("SELECT admin_profile, admin_signature FROM admin WHERE admin_id = ?");
        $stmt1->bind_param("i", $admin_id);
        $stmt1->execute();
        $result1 = $stmt1->get_result();
        $row1 = $result1->fetch_assoc();

        if ($row1 && !empty($row1['admin_profile']) && !empty($row1['admin_signature'])) {

            $profilepath = "../../manageruploads/" . basename($row1['admin_profile']);
            $signpath = "../../manageruploads/" . basename($row1['admin_signature']);

            if (file_exists($profilepath) && file_exists($signpath)) {
                unlink($profilepath);
                unlink($signpath);
            }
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

        if (!$profile || !$sign) {
            return ['success' => false, 'message' => "Failed upload"];
        }

        $stmt = $conn -> prepare("UPDATE admin SET admin_username = ?, admin_password = ? , admin_profile = ?, admin_signature = ? WHERE admin_id = ?");
        $stmt->bind_param("ssssi", $username, $password, $profile['filename'], $sign['filename'], $admin_id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'User registered successfully', 'profile' => $profile['filename'], 'sign' => $sign['filename']]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database insert failed']);
        }

        $stmt->close();
        $conn->close();
    }
?>