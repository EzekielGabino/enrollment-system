<?php
    if(isset($_POST['submit'])){
        session_start();

        $response = ['success' => false, 'message' => ''];

        $_SESSION = [];

        if (session_destroy()) {
            $response['success'] = true;
            $response['message'] = "Logged out successfully";
        } else {
            $response['message'] = "Failed to logout damn";
        }

        echo json_encode($response);
    }
?>