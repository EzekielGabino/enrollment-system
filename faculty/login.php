<?php
    include("../config.php");
    session_start();

    $response = ['success' => false, 'message' => ""];
    if($_SERVER['REQUEST_METHOD'] === "POST"){

        $username = filter_var($_POST['username'], FILTER_SANITIZE_SPECIAL_CHARS);
        $password = $_POST['pass'];

        $stmt = $conn -> prepare("SELECT * FROM faculty WHERE faculty_username = ?");
        $stmt -> bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result -> num_rows === 1){
            $rows = $result->fetch_assoc();

            if(password_verify($password, $rows['faculty_password'])){
                
                $_SESSION['faculty_id'] = $rows['faculty_id'];
                $_SESSION['faculty_name'] = $rows['faculty_name'];
                $_SESSION['faculty_profile'] = $rows['faculty_profile'];
                $_SESSION['faculty_sign'] = $rows['faculty_signature'];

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