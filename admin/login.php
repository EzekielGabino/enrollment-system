<?php
    include("../config.php");
    session_start();

    $response = ['success' => false, 'message' => ""];
    if($_SERVER['REQUEST_METHOD'] === "POST"){
        $username = filter_var($_POST['username'], FILTER_SANITIZE_SPECIAL_CHARS);
        $password = $_POST['password'];

        $stmt = $conn -> prepare("SELECT * FROM administrator WHERE admins_username = ?");
        $stmt -> bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result -> num_rows === 1){
            $rows = $result->fetch_assoc();

            if(password_verify($password, $rows['admins_password'])){
                
                $_SESSION['admins_user'] = $rows['admins_username'];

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