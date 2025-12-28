<?php
include("../config.php");
session_start();

$response = ['success' => false, 'message' => ""];

try {
    if ($_SERVER['REQUEST_METHOD'] !== "POST") {
        throw new Exception("Invalid request method");
    }

    if (!isset($_POST['selected']) || empty($_POST['selected'])) {
        throw new Exception("No subjects selected");
    }

    $subjects = $_POST['selected'];
    $stud_no = $_SESSION['id'];
    $completed = "Enrolled";

    foreach ($subjects as $subID) {

        // 1️⃣ Check if student has already enrolled in this subject
        $checkStmt = $conn->prepare("SELECT * FROM enrollment WHERE stud_id = ? AND sub_no = ?");
        $checkStmt->bind_param("ii", $stud_no, $subID);
        $checkStmt->execute();
        $checkRes = $checkStmt->get_result();
        if ($checkRes->num_rows > 0) {
            throw new Exception("You have already enrolled in subject ID: $subID");
        }

        // 2️⃣ Get prerequisite for this subject
        $prereqStmt = $conn->prepare("SELECT sub_prereq FROM subjects WHERE sub_id = ?");
        $prereqStmt->bind_param("i", $subID);
        $prereqStmt->execute();
        $prereqRes = $prereqStmt->get_result();
        $row = $prereqRes->fetch_assoc();
        $prereq = $row['sub_prereq'];

        // 3️⃣ If there is a prerequisite, check if student completed it
        if (!empty($prereq) && $prereq != 0) {
            $completedStmt = $conn->prepare("SELECT * FROM enrollment WHERE stud_id = ? AND sub_no = ? AND (status = 'Enrolled' OR status = 'Completed')");
            $completedStmt->bind_param("ii", $stud_no, $prereq);
            $completedStmt->execute();
            $completedRes = $completedStmt->get_result();
            if ($completedRes->num_rows == 0) {
                throw new Exception("Cannot enroll in subject ID $subID. Prerequisite subject ID $prereq is not completed or enrolled.");
            }
        }

        // 4️⃣ Insert enrollment
        $insertStmt = $conn->prepare("INSERT INTO enrollment(stud_id, sub_no, status) VALUES (?, ?, ?)");
        $insertStmt->bind_param("iis", $stud_no, $subID, $completed);
        if (!$insertStmt->execute()) {
            throw new Exception("Failed to enroll subject ID $subID: " . $insertStmt->error);
        }
    }

    $response['success'] = true;
    $response['message'] = "Enrolled Successfully";

} catch (Exception $e) {
    $response['success'] = false;
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
