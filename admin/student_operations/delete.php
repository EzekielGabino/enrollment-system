<?php
    include "../../config.php";

    if($_SERVER['REQUEST_METHOD'] === "GET"){
        $id = $_GET['id'];
        $response = ['success' => false, 'message' => ""];

        $stmt = $conn->prepare("SELECT stud_profile, stud_signature FROM students WHERE stud_no = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if ($row && !empty($row['stud_profile']) && !empty($row['stud_signature'])) {

            $profilepath = "../../studentuploads/" . basename($row['stud_profile']);
            $signpath = "../../studentuploads/" . basename($row['stud_signature']);

            if (file_exists($profilepath) && file_exists($signpath)) {
                unlink($profilepath);
                unlink($signpath);
            }
        }

        $stmt1 = $conn -> prepare("DELETE FROM students WHERE stud_no= ?");
        $stmt1->bind_param("i", $id);

        if($stmt1->execute()){
            $response['success'] = true;
            $response['message'] = "Student Deleted Successfully";
        }else{
            $response['message'] = "Failed to Delete Student";
        }
        echo json_encode($response);
    }
?>