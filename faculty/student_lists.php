<?php
    include("../config.php");
    session_start();

    $fno = $_SESSION['faculty_id'];
    $Name = $_SESSION['faculty_name'];
    $profile = $_SESSION['faculty_profile'];
    $sign = $_SESSION['faculty_sign'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <script src="../js/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function () {
            console.log("nice");
            $("#logoutbtn").click(function (e) { 
                e.preventDefault();
                $.ajax({
                    method: "POST",
                    url: "logout.php",
                    data: {
                        submit: $("#logoutbtn").val()
                    },
                    dataType: "json",
                    success: function (response) {
                        if(response.success){
                            alert("Logged out Successfully");
                            window.location.href = "facultylogin_reg.php";
                        }else{
                            alert("Failed to Logout");
                        }
                    }
                });
            });

            $(".openModal").click(function (e) { 
                e.preventDefault();
                
                $('#studsid').val($(this).data('studid'));
                $('#studsname').val($(this).data('studname'));

                $('#subsid').val($(this).data('subid'));
                $('#subsname').val($(this).data('subname'));

                $('#grades').val($(this).data('grade'));

                $("#modalOverlay").fadeIn();

                // let operation = "Edit Subject";
                // $("#header").text(operation);
            });

            $("#closeModal").click(function (e) { 
                e.preventDefault();
                $("#modalOverlay").fadeOut();
            });

            $("#gradesform").submit(function (e) { 
                e.preventDefault();
                $.ajax({
                    type: "POST",
                    url: "submitgrade.php",
                    data: $(this).serialize(),
                    dataType: "json ",
                    success: function (response) {
                        if(response.success){
                            alert(response.message);
                            location.reload();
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
    <h1>Students Lists</h1>
    <div class="faculty-info">
        <p>Faculty No. <?= $fno ?></p>
        <p>Name: <?= htmlspecialchars($Name) ?></p>
        <img src="../facultyuploads/<?= $profile ?>" alt="Profile" width="170px" height="150px">
        <button type="submit" name="logoutbtn" id="logoutbtn">Logout</button>
    </div>
    <div>
        <table border="1" style="border-collapse: collapse">
            <thead>
                <tr>
                    <td>Student NO.</td>
                    <td>Name</td>
                    <td>Profile</td>
                    <td>Signature</td>
                    <td>Subjects</td>
                    <td>Status</td>
                    <td>Grade</td>
                    <td>Actions</td>
                </tr>
            </thead>
            <tbody>
                <?php
                    $stmt = $conn->prepare("
                            SELECT 
                                s.stud_no,
                                s.stud_name,
                                s.stud_profile,
                                s.stud_signature,
                                sub.sub_id,
                                sub.sub_name,
                                e.status,
                                e.grade
                            FROM students s
                            JOIN enrollment e ON s.stud_no = e.stud_id
                            JOIN subjects sub ON e.sub_no = sub.sub_id;
                    ");
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if($result->num_rows > 0){
                        while($rows = $result->fetch_assoc()){
                            ?>
                            <tr>
                                <td><?= $rows['stud_no'] ?></td>
                                <td><?= $rows['stud_name'] ?></td>
                                <td><img src="../studentuploads/<?= $rows['stud_profile'] ?>" alt="Profile" class="profile-img"></td>
                                <td><img src="../studentuploads/<?= $rows['stud_signature'] ?>" alt="Signature" class="signature-img"></td>
                                <td><?= $rows['sub_name'] ?></td>
                                <td><?= $rows['status'] ?></td>
                                <td><?= $rows['grade'] ?></td>
                                <td><button class="openModal" 
                                data-studid="<?= $rows['stud_no'] ?>"
                                data-studname="<?= htmlspecialchars($rows['stud_name']) ?>"
                                data-subid="<?= $rows['sub_id'] ?>"
                                data-subname="<?= htmlspecialchars($rows['sub_name']) ?>"
                                data-grade = "<?= $rows['grade'] ?>"
                                >Submit Grade</button></td>
                            </tr>
                <?php
                        }
                    }
                ?>
            </tbody>
        </table>
        <div id="modalOverlay" style="display:none;">
        <div id="modalBox">
            <h3 id="header"></h3>
            <form id="gradesform">
                <label for="stud_id">Student No</label><br>
                <input type="text" id="studsid" name="stud_id" readonly><br><br>

                <label for="stud_name">Student Name</label><br>
                <input type="text" id="studsname" name="stud_name" readonly><br><br>

                <label for="sub_id">Subject id</label><br>
                <input type="text" id="subsid" name="sub_id" readonly><br><br>

                <label for="sub_name">Subject Name</label><br>
                <input type="text" id="subsname" name="sub_name" readonly><br><br>

                <label for="grade">Grade</label><br>
                <input type="text" id="grades" name="grade" required><br><br>
                
                <div id="buttons">
                    <button type="submit" id="submit" name="submit">Save</button>
                    <button type="button" id="closeModal">Cancel</button>
                </div>
                
            </form>
        </div>
    </div>
    </div>
</body>
</html>