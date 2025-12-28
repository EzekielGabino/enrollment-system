<?php
    include("../config.php");

    if($_SERVER['REQUEST_METHOD'] === "POST"){
        $subID = filter_var($_POST['id'], FILTER_VALIDATE_INT);
        $subName = filter_var($_POST['name'], FILTER_SANITIZE_SPECIAL_CHARS);
        $subPreq = $_POST['prereq'];
        $response = ['success' => false, 'message' => ""];

        $stmt = $conn -> prepare("UPDATE subjects SET sub_name = ?, sub_prereq = ? WHERE sub_id= ?");
        $stmt->bind_param("ssi", $subName, $subPreq, $subID);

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