<?php
    include("../config.php");
    session_start();
    if(isset($_GET['id'])){
        
        $subID = $_GET['id'];
        $_SESSION['id'] = $subID;
        $subName;
        $subprereq;

        $stmt = $conn -> prepare("SELECT * FROM subjects WHERE sub_id = ?");
        $stmt->bind_param("i", $subID);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result -> num_rows === 1){
            $rows = $result->fetch_assoc();
            
            $subName = $rows['sub_name'];
            $subprereq = $rows['sub_prereq'];
        

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="../js/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function () {
            $("#form").submit(function (e) { 
                e.preventDefault();
                $.ajax({
                    type: "POST",
                    url: "edit.php",
                    data: {
                        id: $("#subID").val(),
                        name: $("#subName").val(),
                        prereq: $("#subPreq").val(),
                        submit: $("#submit").val()
                    },
                    dataType: "json",
                    success: function (response) {
                        if(response.success === true){
                            alert("Updated Successfully!");
                            window.location.href = "subject_management.php";
                        }else{
                            alert("Failed to Update");
                        }
                    }
                });
            });
        });
    </script>
</head>
<body>
    <div>
        <h1>Edit Subject</h1>
        <form id="form">
            <label for="subID">Subject ID: </label>
            <input type="number" name="subID" id="subID" value="<?= $subID ?>" readonly><br>
            <label for="subName">Subject Name: </label>
            <input type="text" name="subName" id="subName" value="<?= $subName ?>"><br>
            <label for="subPreq">Subject Prerequisite</label>
            <input type="text" name="subPreq" id="subPreq" value="<?= $subprereq ?>"><br>
            <button type="submit" id="submit" name="submit">Update</button>
        </form>
    </div>
</body>
</html>
<?php
        }
    }
?>