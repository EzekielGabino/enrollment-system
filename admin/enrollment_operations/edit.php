<?php
    include("../../config.php");

    if($_SERVER['REQUEST_METHOD'] === "POST"){
        $enrollNO = filter_var($_POST['enroll_id'], FILTER_VALIDATE_INT);
        $stud_ID = filter_var($_POST['stud_id'], FILTER_VALIDATE_INT);
        $sub_ID = filter_var($_POST['sub_id'], FILTER_VALIDATE_INT);
        $status = filter_var($_POST['status'], FILTER_SANITIZE_SPECIAL_CHARS);


        $stmt = $conn -> prepare("UPDATE enrollment SET stud_id = ?, sub_no = ?, status = ? WHERE enroll_no = ?");
        $stmt->bind_param("iisi", $stud_ID, $sub_ID, $status, $enrollNO);

        if($stmt->execute()){
            $response['success'] = true;
            $response['message'] = "Updated Successfully";
        }else{
            $response['success'] = false;
            $response['message'] = "No Subjects to be Updated";
        }
        echo json_encode($response);
    }
?>