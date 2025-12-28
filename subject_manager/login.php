<?php
    include("../config.php");
    session_start();

    $response = ['success' => false, 'message' => ""];
    if(isset($_POST['submit'])){
        $username = filter_var($_POST['username'], FILTER_SANITIZE_SPECIAL_CHARS);
        $password = $_POST['password'];

        $stmt = $conn -> prepare("SELECT * FROM admin WHERE admin_username = ?");
        $stmt -> bind_param("s", $username,);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result -> num_rows === 1){
            $rows = $result->fetch_assoc();

            if(password_verify($password, $rows['admin_password'])){
                
                $_SESSION['admin_user'] = $rows['admin_username'];
                $_SESSION['admin_profile'] = $rows['admin_profile'];
                $_SESSION['admin_sign'] = $rows['admin_signature'];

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