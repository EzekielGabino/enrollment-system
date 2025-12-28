<?php
    include "../config.php";

    if($_SERVER['REQUEST_METHOD'] === "GET"){
        $id = $_GET['id'];
        $response = ['success' => false, 'message' => ""];

        $stmt = $conn -> prepare("DELETE FROM subjects WHERE sub_id= ?");
        $stmt->bind_param("i", $id);

        if($stmt->execute()){
            $response['success'] = true;
            $response['message'] = "Subject Deleted Successfully";
        }else{
            $response['message'] = "Failed to Delete Subject";
        }
        echo json_encode($response);
    }
?>