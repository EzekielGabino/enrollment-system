<?php
    include("../config.php");

    session_start();

    $stud_no = $_SESSION['id'];
    $studName = $_SESSION['name'];
    $studProfile = $_SESSION['profile'];
    $studSign = $_SESSION['sign'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="student.css">
    <script src="../js/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function () {
            $("#form1").submit(function (e) { 
                e.preventDefault();
                $.ajax({
                    method: "POST",
                    url: "enroll.php",
                    data: $(this).serialize(),
                    dataType: "json",
                    success: function (response) {
                        console.log(response);
                        if(response.success){
                            alert(response.message);
                            location.reload();
                        }else{
                            alert(response.message);
                            location.reload();
                        }
                    }
                });
            });
            $("#logoutbtn").click(function (e) { 
                e.preventDefault();
                $.ajax({
                    type: "POST",
                    url: "logout.php",
                    data: {
                        submit: $("#logoutbtn").val()
                    },
                    dataType: "json",
                    success: function (response) {
                        if(response.success === true){
                            alert("Logged Out Successfully!");
                            window.location.href = "studentlogin_reg.php";
                        }else{
                            alert(response.message);
                        }
                    }
                });
            });
        });
    </script>
</head>
<body>
    <h1>Enrollment</h1>
    <div class="student-info">
        <p>Student No.: <?= $stud_no ?></p>
        <p>Name: <?= htmlspecialchars($studName) ?></p>
        <img src="../studentuploads/<?= $studProfile ?>" alt="Profile" width="170px" height="150px">
        <button id="logoutbtn">Logout</button>
    </div>
    <div>
        <form id="form1">
        <table border=1 style="border-collapse: collapse">
            <thead>
                <tr>
                    <td>Subject no.</td>
                    <td>Subject Name</td>
                    <td>Prerequisite</td>
                    <td>Select</td>
                </tr>
            </thead>
            <tbody> 
                <?php
                    $stmt = $conn -> prepare("
                        SELECT s.*
                        FROM subjects s
                        WHERE s.sub_id NOT IN (
                            SELECT sub_no
                            FROM enrollment 
                            WHERE stud_id = ?
                        )
                        AND (
                            s.sub_prereq IS NULL
                            OR s.sub_prereq = 0
                            OR s.sub_prereq IN (
                                SELECT sub_no
                                FROM enrollment
                                WHERE stud_id = ?
                                AND status = 'Enrolled' OR status = 'Completed'
                            )
                            )");
                    $stmt->bind_param("ii", $stud_no, $stud_no);
                    $stmt->execute();

                    $result = $stmt->get_result();
                    if($result -> num_rows > 0){
                        while($row = $result->fetch_assoc()){
                            ?>
                            <tr>
                                <td><?= $row['sub_id'] ?></td>
                                <td><?= $row['sub_name'] ?></td>
                                <td><?= $row['sub_prereq'] ?></td>
                                <td><input type="checkbox" name="selected[]" value="<?= $row['sub_id'] ?>"></td>
                            </tr>
                        <?php
                        }
                    }
                ?>
            </tbody>
            
        </table>
        <input type="submit" name="submit" id="submit" value="Enroll">
        </form>
    </div>
</body>
</html>