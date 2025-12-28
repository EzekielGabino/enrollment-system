<?php
    include("../config.php");

    if($_SERVER['REQUEST_METHOD'] === "POST"){
        $subID = filter_var($_POST['id'], FILTER_VALIDATE_INT);
        $subName = filter_var($_POST['name'], FILTER_SANITIZE_SPECIAL_CHARS);
        $subPreq = $_POST['prereq'];

        if($subID === false){
            echo json_encode(['success'=>false, 'message'=>'Invalid Subject ID']);
            exit();
        }

        $response = ['success' => false, 'message' => ""];

        $subPreq = $_POST['prereq'] == "" ? null : $_POST['prereq'];
        $stmt = $conn -> prepare("INSERT INTO subjects (sub_id, sub_name, sub_prereq)  VALUES(?, ?, ?)");
        $stmt->bind_param("iss", $subID, $subName, $subPreq);

        if($stmt->execute()){
            $response['success'] = true;
            $response['message'] = "Subject Added Successfully";
        }else{
            $response['message'] = "Failed to Add Subject". $stmt->error;
        }
        echo json_encode($response);
        exit();
    }else{
        $response['message'] = "fuck this shit";
    }
    
?>