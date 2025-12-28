<?php
    include("../config.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="admin-dashboard.css">
    <script src="../js/jquery-3.7.1.min.js"></script>

    <script src="logout.js"></script>
    <script src="student.js"></script>
    <script src="manager.js"></script>
    <script src="faculty.js"></script>
    <script src="subject.js"></script>

    <script>
        $(document).ready(function () {
            $("#modal").hide();
            $("#modal1").hide();

            $("#modals").hide();
            $("#modals1").hide();

            $("#modal2").hide();
            $("#modal3").hide();


            $("#modal4").hide();
            $("#modal5").hide();

            $("#modal6").hide();
            $("#modal7").hide();

            $(document).on('click', '#addenrollment', function (e) { 
                e.preventDefault();
                $("#modal6").fadeIn();
            });

            $(document).on('submit', '#form8', function (e) { 
                e.preventDefault();
                let formData = new FormData(this);

                $.ajax({
                    type: "POST",
                    url: "enrollment_operations/add.php",
                    data: formData,
                    contentType: false,
                    processData: false,
                    dataType: "json",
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

            $(document).on('click', '.editenrollment', function (e) { 
                e.preventDefault();
                $("#modal7").fadeIn();

                $("#enroll_no").val($(this).data("id"));
                $("#stud_ids1").val($(this).data("stud_id"));
                $("#sub_ids1").val($(this).data("sub_id"));
                $("#status1").val($(this).data("status"));
            });

            $(document).on('submit', '#form9', function (e) { 
                e.preventDefault();
                let formData = new FormData(this);

                $.ajax({
                    type: "POST",
                    url: "enrollment_operations/edit.php",
                    data: formData,
                    contentType: false,
                    processData: false,
                    dataType: "json",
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

            $(document).on('click', '.deleteenrollment', function (e) {
                e.preventDefault();
                $.ajax({
                    type: "GET",
                    url: "enrollment_operations/delete.php",
                    data: {
                        id: $(this).data("id"),
                    },
                    dataType: "json",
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

            $(document).on('click', '#closeModal6', function (e) { 
                e.preventDefault();
                $("#modal6").fadeOut();
            });

            $(document).on('click', '#closeModal7', function (e) { 
                e.preventDefault();
                $("#modal7").fadeOut();
            });
        });
    </script>
</head>
<body>
    <h1>Administrator dashboard</h1>
    <button id="logoutbtn">Logout</button>  
    <div class="container">
        <h2>Students</h2>
        <button id="addstudents">ADD Students</button>
        <table border=1 style="border-collapse: collapse">
            <thead>
                <tr>
                    <td>Student No</td>
                    <td>Name</td>
                    <td>Password</td>
                    <td>Profile</td>
                    <td>Signature</td>
                    <td>Actions</td>
                </tr>
            </thead>
            <tbody>
                <?php
                    $stmt = $conn->prepare("SELECT * FROM students");
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if($result->num_rows > 0){
                        while($rows = $result->fetch_assoc()){
                            ?>
                            <tr>
                                <td><?= $rows['stud_no'] ?></td>
                                <td><?= htmlspecialchars($rows['stud_name']) ?></td>
                                <td><?= htmlspecialchars($rows['stud_password']) ?></td>
                                <td><img src="../studentuploads/<?= $rows['stud_profile'] ?>" alt="Profile"></td>
                                <td><img src="../studentuploads/<?= $rows['stud_signature'] ?>" alt="Signature"></td>
                                <td><button class="editstudent"
                                data-id="<?= $rows['stud_no'] ?>"
                                data-username="<?= htmlspecialchars($rows['stud_name']) ?>"
                                data-password="<?= htmlspecialchars($rows['stud_password']) ?>"
                                data-profile="<?= htmlspecialchars($rows['stud_profile']) ?>"
                                data-sign="<?= htmlspecialchars($rows['stud_signature']) ?>"
                                >Edit</button> | <button class="deletestudent" data-id="<?= $rows['stud_no'] ?>">Delete</button></td>
                            </tr>
                            <?php
                        }
                    }
                ?>
            </tbody>
        </table>
        
        <div id="studentform-container">
            <div id="modal" class="modal">
                <h2>Add Students</h2>
                <form id="form" class="form">
                    <label for="stud_id">Student No.</label>
                    <input type="number" name="stud_id" id="stud_id"><br>
                    <label for="username">Username</label>
                    <input type="text" name="username" id="studname" required><br>
                    <label for="password">Password</label>
                    <input type="password" name="password" id="studpass" required><br>
                    <label for="profile">Profile Pic: </label>
                    <input type="file" name="profile" id="studprofile" required><br>
                    <label for="sign">Signature Pic: </label>
                    <input type="file" name="sign" id="studsign" required><br>
                    <input type="submit" name="submit" id="submit" value="ADD" class="submit">
                    <button id="closeModal" class="closeModal">Cancel</button><br><br>
                </form>
            </div>
            <div id="modal1" class="modal">
                <h2>Edit Students</h2>
                <form id="form1" class="form">
                    <label for="stud_id">Student No.</label>
                    <input type="number" name="stud_id" id="stud_id1" readonly><br>
                    <label for="username">Username</label>
                    <input type="text" name="username" id="studname1" required><br>
                    <label for="password">Password</label>
                    <input type="text" name="password" id="studpass1" required><br>
                    <div style="display: flex;">
                        <img src="" alt="Profile" id="profile1" width="100px" height="100px" style="margin-right: 20px;">
                        <img src="" alt="Signature" id="sign1" width="100px" height="100px" >
                    </div><br>
                    <label for="profile">Profile Pic: </label>
                    <input type="file" name="profile" id="studprofile1" required><br>
                    <label for="sign">Signature Pic: </label>
                    <input type="file" name="sign" id="studsign1" required><br>
                    <input type="submit" name="submit" id="submit1" value="Edit" class="submit">
                    <button id="closeModal1" class="closeModal">Cancel</button><br><br>
                </form>
            </div>
        </div>
    </div>


    <div class="container">
        <h2>Subject Manager</h2>
        <button id="managerbtn">ADD Subject Manager</button>
        <table border=1 style="border-collapse: collapse">
            <thead>
                <tr>
                    <td>ID</td>
                    <td>Username</td>
                    <td>Password</td>
                    <td>Profile</td>
                    <td>Signature</td>
                    <td>Actions</td>
                </tr>
            </thead>
            <tbody>
                <?php
                    $stmt1 = $conn->prepare("SELECT * FROM admin");
                    $stmt1->execute();
                    $result1 = $stmt1->get_result();

                    if($result1->num_rows > 0){
                        while($rows = $result1->fetch_assoc()){
                            ?>
                            <tr>
                                <td><?= $rows['admin_id'] ?></td>
                                <td><?= htmlspecialchars($rows['admin_username']) ?></td>
                                <td><?= htmlspecialchars($rows['admin_password']) ?></td>
                                <td><img src="../manageruploads/<?= $rows['admin_profile'] ?>" alt="Profile"></td>
                                <td><img src="../manageruploads/<?= $rows['admin_signature'] ?>" alt="Signature"></td>
                                <td><button class="editmanager"
                                data-id="<?= $rows['admin_id'] ?>"
                                data-username = "<?= htmlspecialchars($rows['admin_username']) ?>"
                                data-password = "<?= htmlspecialchars($rows['admin_password']) ?>"
                                data-profile = "<?= htmlspecialchars($rows['admin_profile']) ?>"
                                data-sign = "<?= htmlspecialchars($rows['admin_signature']) ?>"
                                >Edit</button> | <button class="deletemanager" data-id="<?= $rows['admin_id'] ?>">Delete</button></td>
                            </tr>
                            <?php
                        }
                    }
                ?>
            </tbody>
        </table>

        <div id="Subject_manager">
            <div id="modals" class="modal">
                <h2>Add Subject Manager</h2>
                <form id="form2" class="form">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="manager_username" required><br>
                    <label for="password">Password</label>
                    <input type="password" name="password" id="manager_password" required><br>
                    <label for="profile">Profile Pic: </label>
                    <input type="file" name="profile" id="manager_profile" required><br>
                    <label for="sign">Signature Pic: </label>
                    <input type="file" name="sign" id="manager_sign" required>
                    <input type="submit" name="submit" id="submit2" value="ADD Subject Manager" class="submit">
                    <button id="closeModals" class="closeModal">Cancel</button><br><br>
                </form>
            </div>
        </div>

        <div id="modals1" class="modal">
            <h2>Edit Subject Manager</h2>
            <form id="form3" class="form">
                <label for="stud_id">Manager ID</label>
                <input type="number" name="id" id="manager_id" readonly><br>
                <label for="username">Username</label>
                <input type="text" name="username" id="manager_username1" required><br>
                <label for="password">Password</label>
                <input type="text" name="password" id="manager_password1" required><br>
                <div style="display: flex;">
                    <img src="" alt="Profile" id="manprofile" width="100px" height="100px" style="margin-right: 20px;">
                    <img src="" alt="Signature" id="mansign" width="100px" height="100px" >
                </div><br>
                <label for="profile">Profile Pic: </label>
                <input type="file" name="profile" id="managerprofile" required><br>
                <label for="sign">Signature Pic: </label>
                <input type="file" name="sign" id="managersign" required><br>
                <input type="submit" name="submit" id="submit3" value="Edit" class="submit">
                <button id="closeModals1" class="closeModal">Cancel</button><br><br>
            </form>
        </div>

    </div>

    <div class="container">
        <h2>Faculty</h2>
        <button id="facultybtn">ADD Faculty</button>
        <table border=1 style="border-collapse: collapse">
            <thead>
                <tr>
                    <td>ID</td>
                    <td>Name</td>
                    <td>Username</td>
                    <td>Password</td>
                    <td>Profile</td>
                    <td>Signature</td>
                    <td>Actions</td>
                </tr>
            </thead>
            <tbody>
                <?php
                    $stmt2 = $conn->prepare("SELECT * FROM faculty");
                    $stmt2->execute();
                    $result2 = $stmt2->get_result();

                    if($result2->num_rows > 0){
                        while($rows = $result2->fetch_assoc()){
                            ?>
                            <tr>
                                <td><?= $rows['faculty_id'] ?></td>
                                <td><?= htmlspecialchars($rows['faculty_name']) ?></td>
                                <td><?= htmlspecialchars($rows['faculty_username']) ?></td>
                                <td><?= htmlspecialchars($rows['faculty_password']) ?></td>
                                <td><img src="../facultyuploads/<?= $rows['faculty_profile'] ?>" alt=""></td>
                                <td><img src="../facultyuploads/<?= $rows['faculty_signature'] ?>" alt=""></td>
                                <td><button class="editfaculty" 
                                data-id = "<?= $rows['faculty_id'] ?>"
                                data-name = "<?= htmlspecialchars($rows['faculty_name']) ?>"
                                data-username = "<?= htmlspecialchars($rows['faculty_username']) ?>"
                                data-password = "<?= htmlspecialchars($rows['faculty_password']) ?>"
                                data-profile="<?= htmlspecialchars($rows['faculty_profile']) ?>"
                                data-sign = "<?= htmlspecialchars($rows['faculty_signature']) ?>"
                                >Edit</button> | <button class="deletefaculty" data-id="<?= $rows['faculty_id'] ?>">Delete</button></td>
                            </tr>
                            <?php
                        }
                    }
                ?>
            </tbody>
        </table>

        <div id="facultyform-container">
            <div id="modal2" class="modal">
                <h2>Add Faculty</h2>
                <form id="form4" class="form">
                    <label for="faculty_id">Faculty ID</label>
                    <input type="number" name="fid" id="faculty_id"><br>
                    <label for="faculty_name">Name</label>
                    <input type="text" name="fname" id="faculty_name" required><br>
                    <label for="username">Username</label>
                    <input type="text" name="username" id="faculty_username" required><br>
                    <label for="password">Password</label>
                    <input type="password" name="password" id="faculty_password" required><br>
                    <label for="profile">Profile Pic: </label>
                    <input type="file" name="profile" id="faculty_profile" required><br>
                    <label for="sign">Signature Pic: </label>
                    <input type="file" name="sign" id="faculty_sign" required><br>
                    <input type="submit" name="submit" id="submit4" value="ADD" class="submit">
                    <button id="closeModal2" class="closeModal">Cancel</button><br><br>
                </form>
            </div>
            <div id="modal3" class="modal">
                <h2>Edit Faculty</h2>
                <form id="form5" class="form">
                    <label for="stud_id">Faculty No.</label>
                    <input type="number" name="fid" id="faculty_id1" readonly><br>
                    <label for="faculty_name">Name</label>
                    <input type="text" name="fname" id="faculty_name1" required><br>
                    <label for="faculty_username">Username</label>
                    <input type="text" name="username" id="faculty_username1" required><br>
                    <label for="password">Password</label>
                    <input type="text" name="password" id="faculty_password1" required><br>
                    <div style="display: flex;">
                        <img src="" alt="Profile" id="profile2" width="50px" height="50px" style="margin-right: 20px;">
                        <img src="" alt="Signature" id="sign2" width="50px" height="50px" >
                    </div><br>
                    <label for="profile">Profile Pic: </label>
                    <input type="file" name="profile" id="faculty_profile1" required><br>
                    <label for="sign">Signature Pic: </label>
                    <input type="file" name="sign" id="faculty_sign1" required><br>
                    <input type="submit" name="submit" id="submit5" value="Edit" class="submit">
                    <button id="closeModal3" class="closeModal">Cancel</button><br><br>
                </form>
            </div>
        </div>

    </div>

    <div class="container">
        <h2>Subjects</h2>
        <button id="addsubjects">ADD Subjects</button>
        <table border=1 style="border-collapse: collapse">
            <thead>
                <tr>
                    <td>ID</td>
                    <td>Name</td>
                    <td>Prerequisite</td>
                    <td>Actions</td>
                </tr>
            </thead>
            <tbody>
                <?php
                    $stmt3 = $conn->prepare("SELECT * FROM subjects");
                    $stmt3->execute();
                    $result3 = $stmt3->get_result();

                    if($result3->num_rows > 0){
                        while($rows = $result3->fetch_assoc()){
                            ?>
                            <tr>
                                <td><?= $rows['sub_id'] ?></td>
                                <td><?= htmlspecialchars($rows['sub_name']) ?></td>
                                <td><?= htmlspecialchars($rows['sub_prereq']) ?></td>
                                <td><button class="editsubjects"
                                data-id="<?= $rows['sub_id'] ?>"
                                data-name="<?= htmlspecialchars($rows['sub_name']) ?>"
                                data-prereq="<?= htmlspecialchars($rows['sub_prereq']) ?>"
                                >Edit</button> | 
                                <button class="deletesubject" data-id="<?= $rows['sub_id'] ?>">Delete</button></td>
                            </tr>
                            <?php
                        }
                    }
                ?>
            </tbody>
        </table>

        <div id="subjectform-container">
            <div id="modal4" class="modal">
                <h2>Add Subject</h2>
                <form id="form6" class="form">
                    <label for="id">Subject ID</label>
                    <input type="number" name="id" id="sub_id"><br>
                    <label for="name">Name</label>
                    <input type="text" name="name" id="sub_name" required><br>
                    <label for="prereq">Prerequisite</label>
                    <input type="text" name="prereq" id="sub_prereq"><br>
                    <input type="submit" name="submit" id="submit6" value="ADD" class="submit">
                    <button id="closeModal4" class="closeModal">Cancel</button><br><br>
                </form>
            </div>
            <div id="modal5" class="modal">
                <h2>Edit Faculty</h2>
                <form id="form7" class="form">
                    <label for="id">Subject ID</label>
                    <input type="number" name="id" id="sub_id1" readonly><br>
                    <label for="name">Name</label>
                    <input type="text" name="name" id="sub_name1" required><br>
                    <label for="prereq">Prerequisite</label>
                    <input type="text" name="prereq" id="sub_prereq1"><br>
                    <input type="submit" name="submit" id="submit7" value="Edit" class="submit">
                    <button id="closeModal5" class="closeModal">Cancel</button><br><br>
                </form>
            </div>
        </div>

    </div>

    <div class="container">
        <h2>Enrollment</h2>
        <button id="addenrollment">ADD Enrollment</button>
        <table border=1 style="border-collapse: collapse">
            <thead>
                <tr>
                    <td>ID</td>
                    <td>Student No</td>
                    <td>Subject ID</td>
                    <td>status</td>
                    <td>Grades</td>
                    <td>Actions</td>
                </tr>
            </thead>
            <tbody>
                <?php
                    $stmt4 = $conn->prepare("SELECT * FROM enrollment");
                    $stmt4->execute();
                    $result4 = $stmt4->get_result();

                    if($result4->num_rows > 0){
                        while($rows = $result4->fetch_assoc()){
                            ?>
                            <tr>
                                <td><?= $rows['enroll_no'] ?></td>
                                <td><?= $rows['stud_id'] ?></td>
                                <td><?= $rows['sub_no'] ?></td>
                                <td><?= htmlspecialchars($rows['status']) ?></td>
                                <td><?= $rows['grade'] ?></td>
                                <td><button class="editenrollment"
                                data-id="<?= $rows['enroll_no'] ?>"
                                data-stud_id="<?= $rows['stud_id'] ?>"
                                data-sub_id="<?= $rows['sub_no'] ?>"
                                data-status="<?= htmlspecialchars($rows['status']) ?>"
                                >Edit</button> | 
                                <button class="deleteenrollment" data-id="<?= $rows['enroll_no'] ?>">Delete</button></td>
                            </tr>
                            <?php
                        }
                    }
                ?>
            </tbody>
        </table>

        <div id="enrollmentform-container">
            <div id="modal6" class="modal">
                <h2>Add Enrollment</h2>
                <form id="form8" class="form">
                    <label for="stud_id">Student ID</label>
                    <input type="number" name="stud_no" id="stud_ids"><br>
                    <label for="sub-id">Subject ID</label>
                    <input type="text" name="sub_id" id="sub_ids" required><br>
                    <label for="status">Status</label>
                    <input type="text" name="status" id="status"><br>
                    <input type="submit" name="submit" id="submit8" value="ADD" class="submit">
                    <button id="closeModal6" class="closeModal">Cancel</button><br><br>
                </form>
            </div>
            <div id="modal7" class="modal">
                <h2>Edit Enrollment</h2>
                <form id="form9" class="form">
                    <label for="id">Enrollment No</label>
                    <input type="number" name="enroll_id" id="enroll_no" readonly><br>
                    <label for="stud_id">Student ID</label>
                    <input type="number" name="stud_id" id="stud_ids1" required><br>
                    <label for="sub_id">Subject ID</label>
                    <input type="text" name="sub_id" id="sub_ids1" required><br>
                    <label for="status">Status</label>
                    <input type="text" name="status" id="status1"><br>
                    <input type="submit" name="submit" id="submit9" value="Edit" class="submit">
                    <button id="closeModal7" class="closeModal">Cancel</button><br><br>
                </form>
            </div>
        </div>

    </div>
</body>
</html>