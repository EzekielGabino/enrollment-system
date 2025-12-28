<?php
    include("../config.php");

    session_start();
    $username = $_SESSION['admin_user'];
    $profile = $_SESSION['admin_profile'];
    $sign = $_SESSION['admin_sign'];

    $stmt = $conn->prepare("SELECT * FROM subjects");
    $stmt->execute();
    $result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="admin.css">
    <script src="../js/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function () {

            $(".edit-btn").click(function (e) { 
                e.preventDefault();
                $('#sub_id').val($(this).data('id'));
                $('#sub_name').val($(this).data('name'));
                $('#sub_prereq').val($(this).data('prereq'));
                let operation = "Edit Subject";
                $("#modalOverlayEdit").fadeIn();
                $("#header").text(operation);
            });

            $("#closeModalEdit").click(function (e) { 
                e.preventDefault();
                $("#modalOverlayEdit").fadeOut();
            });

            $("#editSubjectForm").submit(function (e) { 
                e.preventDefault();

                $.ajax({
                    type: "POST",
                    url: "edit.php",
                    data: $(this).serialize(),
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

                $("#closeModal").click(function (e) { 
                    e.preventDefault();
                    $("#modalOverlay").fadeOut();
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
                            window.location.href = "adminlogin_reg.php";
                        }else{
                            alert(response.message);
                        }
                    }
                });
            });

            $("#closeModalAdd").click(function (e) { 
                e.preventDefault();
                $("#modalOverlayAdd").fadeOut();
            });

            $("#addbtn").click(function (e) { 
                e.preventDefault();
                $("#editSubjectForm")[0].reset();
                $("#modalOverlayAdd").fadeIn();
                let operation = "Add Subject";
                $("#headeradd").text(operation);
            });

            $("#addSubjectForm").submit(function (e) { 
                e.preventDefault();
                console.log($(this).serialize());
                let formData = new FormData(this);
                $.ajax({
                    type: "POST",
                    url: "add.php",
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

            $(".delete-btn").click(function (e) { 
                e.preventDefault();
                
                $.ajax({
                    type: "GET",
                    url: "delete.php",
                    data: {
                        id: $(this).data('id')
                    },
                    dataType: "json",
                    success: function (response) {
                        if(response.success){
                            alert(response.message)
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
    <div>
        <h1>Subject Management</h1>
        <h3>Admin</h3>
        <img src="../manageruploads/<?=  htmlspecialchars($profile) ?>" alt="Profile" width="170px" height="150px">
        <h3>User: <?= htmlspecialchars($username) ?> <button type="submit" name="logoutbtn" id="logoutbtn">Logout</button></h3>
    </div>
    <div>
        <button type="submit" name="addbtn" id="addbtn">ADD Subject</button><br><br>
        <table border=1 style="border-collapse: collapse">
            <thead>
                <tr>
                    <td style="padding: 10px">Subject ID</td>
                    <td style="padding: 10px">Subject Name</td>
                    <td style="padding: 10px">Prerequisite</td>
                    <td style="padding: 10px">Actions</td>
                </tr>
            </thead>
            <tbody>
                
                <?php 
                    if($result -> num_rows > 0){
                    while($rows = $result -> fetch_assoc()){
                    ?>
                    <tr>
                        <td><?= $rows['sub_id'] ?></td>
                        <td><?= $rows['sub_name'] ?></td>
                        <td><?= $rows['sub_prereq'] == null ? "" : $rows['sub_prereq'] ?></td>
                        <td><button class="edit-btn" 
                        data-id="<?= $rows['sub_id'] ?>" 
                        data-name="<?= htmlspecialchars($rows['sub_name']) ?>"
                        data-prereq="<?= htmlspecialchars($rows['sub_prereq']) ?>"
                        >Edit</button> | 
                        <button class="delete-btn" data-id="<?= $rows['sub_id'] ?>">Delete</button></td>
                    </tr>
                <?php
                    }
                }
                ?>
            </tbody>
        </table>
    </div>

    <div id="modalOverlayEdit" style="display:none;">
        <div id="modalBoxedit">
            <h3 id="header"></h3>
            <form id="editSubjectForm">
                <label for="sub_id">Subject ID</label><br>
                <input type="number" id="sub_id" name="id" readonly><br><br>

                <label>Subject Name</label><br>
                <input type="text" id="sub_name" name="name" required><br><br>

                <label>Prerequisite</label><br>
                <input type="text" id="sub_prereq" name="prereq"><br><br>

                <button type="submit">Save</button>
                <button type="button" id="closeModalEdit">Cancel</button>
            </form>
        </div>
    </div>

    <div id="modalOverlayAdd" style="display:none;">
        <div id="modalBoxadd">
            <h3 id="headeradd"></h3>
            <form id="addSubjectForm">
                <label for="sub_id">Subject ID</label><br>
                <input type="number" id="addsub_id" name="id"><br><br>

                <label>Subject Name</label><br>
                <input type="text" id="addsub_name" name="name" required><br><br>

                <label>Prerequisite</label><br>
                <input type="text" id="addsub_prereq" name="prereq"><br><br>

                <button type="submit" name="submitadd" value="1">Save</button>
                <button type="button" id="closeModalAdd">Cancel</button>
            </form>
        </div>
    </div>
</body>
</html>