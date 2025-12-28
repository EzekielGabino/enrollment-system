<?php
    include "../../config.php";

    if($_SERVER['REQUEST_METHOD'] === "GET"){
        $id = $_GET['id'];
        $response = ['success' => false, 'message' => ""];

        $stmt = $conn->prepare("SELECT faculty_profile, faculty_signature FROM faculty WHERE faculty_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if ($row && !empty($row['stud_profile']) && !empty($row['stud_signature'])) {

            $profilepath = "../../facultyuploads/" . basename($row['faculty_profile']);
            $signpath = "../../facultyuploads/" . basename($row['faculty_signature']);

            if (file_exists($profilepath) && file_exists($signpath)) {
                unlink($profilepath);
                unlink($signpath);
            }
        }

        $stmt1 = $conn -> prepare("DELETE FROM faculty WHERE faculty_id= ?");
        $stmt1->bind_param("i", $id);

        if($stmt1->execute()){
            $response['success'] = true;
            $response['message'] = "Faculty Deleted Successfully";
        }else{
            $response['message'] = "Failed to Delete Faculty";
        }
        echo json_encode($response);
    }
?>