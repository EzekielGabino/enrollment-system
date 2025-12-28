<?php
    include("../config.php");

    if($_SERVER['REQUEST_METHOD'] === "POST"){
        $studno = $_POST['stud_id'];
        $subid = $_POST['sub_id'];
        $grade = $_POST['grade'];
        $status = "Completed";


        $stmt = $conn->prepare("UPDATE enrollment SET grade = ?, status = ? WHERE stud_id = ? AND sub_no = ? AND status = 'Enrolled'");
        $stmt->bind_param("dsii", $grade, $status ,$studno, $subid);
        
        if($stmt->execute()){
            if($stmt->affected_rows > 0){
                echo json_encode(['success' => true, 'message' => "Grade has been submitted"]);
                exit();
            } else {
                echo json_encode(['success' => false, 'message' => "Cannot submit grade: already graded"]);
                exit();
            }
        }else{
            echo json_encode(['success' => false, 'message' => "Failed to Submit Grade" . $stmt->error]);
            exit();
        }
    }else{
        echo json_encode(['success' => false, 'message' => "Submit Error"]);
        exit();
    }
?>