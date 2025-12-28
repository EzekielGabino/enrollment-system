    <?php
        include("../../config.php");

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $faculty_id = filter_var($_POST['fid'], FILTER_VALIDATE_INT);
            $name = filter_var($_POST['fname'], FILTER_SANITIZE_SPECIAL_CHARS);
            $username = filter_var($_POST['username'], FILTER_SANITIZE_SPECIAL_CHARS);
            
            $uploadDir = "../../facultyuploads/";
            $maxSize = 2 * 1024 * 1024;
            $allowedMime = ['image/jpeg', 'image/png'];
            $allowedExt = ['jpg', 'jpeg', 'png'];

            if (empty($username)) {
                echo json_encode([ 'success' => false,'message' => "Username required"]);
                exit();
            }
            if(empty($faculty_id)){
                echo json_encode([ 'success' => false,'message' => "ID required"]);
                exit();
            }
            if(empty($name)){
                echo json_encode([ 'success' => false,'message' => "Name required"]);
                exit();
            }
            if(empty($_POST['password'])){
                echo json_encode([ 'success' => false,'message' => "Password required"]);
                exit();
            }

            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

            $stmt1 = $conn->prepare("SELECT faculty_profile, faculty_signature FROM faculty WHERE faculty_id = ?");
            $stmt1->bind_param("i", $admin_id);
            $stmt1->execute();
            $result1 = $stmt1->get_result();
            $row1 = $result1->fetch_assoc();

            if ($row1 && !empty($row1['faculty_profile']) && !empty($row1['faculty_signature'])) {

                $profilepath = "../../facultyuploads/" . basename($row1['faculty_profile']);
                $signpath = "../../facultyuploads/" . basename($row1['faculty_sign']);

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
            
            if (!$profile['success'] || !$sign['success']) {
                echo json_encode(['success' => false, 'profile' => $profile, 'message' => "Failed to upload"]);
                exit();
            }

            $stmt = $conn -> prepare("UPDATE faculty SET faculty_name = ?, faculty_username = ?, faculty_password = ?, faculty_profile = ?, faculty_signature = ? WHERE faculty_id = ?");
            $stmt->bind_param("sssssi", $name, $username, $password, $profile['filename'], $sign['filename'], $faculty_id);

            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'User Updated successfully', 'profile' => $profile['filename'], 'sign' => $sign['filename']]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Database Update failed']);
            }

            $stmt->close();
            $conn->close();
        }
    ?>