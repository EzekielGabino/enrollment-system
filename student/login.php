<?php
    include("../config.php");
    session_start();

    $response = ['success' => false, 'message' => ""];
    if($_SERVER['REQUEST_METHOD'] === "POST"){
        $stud_no = filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT);
        $password = $_POST['pass'];

        $stmt = $conn -> prepare("SELECT * FROM students WHERE stud_no = ?");
        $stmt -> bind_param("i", $stud_no,);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result -> num_rows === 1){
            $rows = $result->fetch_assoc();

            if(password_verify($password, $rows['stud_password'])){
                
                $_SESSION['id'] = $rows['stud_no'];
                $_SESSION['name'] = $rows['stud_name'];
                $_SESSION['profile'] = $rows['stud_profile'];
                $_SESSION['sign'] = $rows['stud_signature'];

                $response['success'] = true;
                $response['message'] = "Login Successful";
                
            }else{
                $response['message'] = "Invalid Password ";
            }
        }else{
            $response['message'] = "Admin not found". $stmt->error;
        }
    }else{
        $response['message'] = "Submit error";
    }
    echo json_encode($response);
?>