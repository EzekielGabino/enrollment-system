<?php
    include "../../config.php";

    if($_SERVER['REQUEST_METHOD'] === "GET"){
        $id = $_GET['id'];
        $response = ['success' => false, 'message' => ""];

        $stmt = $conn->prepare("SELECT admin_profile, admin_signature FROM admin WHERE admin_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if ($row && !empty($row['stud_profile']) && !empty($row['stud_signature'])) {

            $profilepath = "../../manageruploads/" . basename($row['admin_profile']);
            $signpath = "../../manageruploads/" . basename($row['admin_signature']);

            if (file_exists($profilepath) && file_exists($signpath)) {
                unlink($profilepath);
                unlink($signpath);
            }
        }

        $stmt1 = $conn -> prepare("DELETE FROM admin WHERE admin_id= ?");
        $stmt1->bind_param("i", $id);

        if($stmt1->execute()){
            $response['success'] = true;
            $response['message'] = "Manager Deleted Successfully";
        }else{
            $response['message'] = "Failed to Delete Manager";
        }
        echo json_encode($response);
    }
?>