<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../header.css">
    <script src="../js/jquery-3.7.1.min.js"></script>

        <script>
            $(document).ready(function () {
                $("#register").hide();
                $("#loginbtn").hide();
                $("#studheader").text("Student Login");

                $("#loginbtn").click(function (e) { 
                    e.preventDefault();
                    $("#register").hide();
                    $("#login").show();
                    $("#loginbtn").hide();
                    $("#registerbtn").show();

                    $("#studheader").text("Student Login");
                });
                $("#registerbtn").click(function (e) { 
                    e.preventDefault();
                    $("#login").hide();
                    $("#loginbtn").show();
                    $("#register").show();
                    $("#registerbtn").hide();

                    $("#studheader").text("Student Registration");
                });
                $("#form1").submit(function (e) { 
                    e.preventDefault();

                    let formData = new FormData(this);

                    $.ajax({
                        type: "POST",
                        url: "upload.php",
                        data: formData,
                        contentType: false,
                        processData: false,
                        dataType: "json",
                        success: function (response) {
                            if(response.success == true){
                                alert("Registered Successfully");
                                $("#form1")[0].reset();

                                $("#register").hide();
                                $("#login").show();
                            }else{
                                alert("Failed to Register");
                                $("#form1")[0].reset();
                            }
                        },
                        error: function(xhr, status, error){
                            console.error("XHR response: ", xhr.responseText);    
                            
                            alert("Upload Failed"+error);
                            $("#form1")[0].reset();
                        }
                    });
                });
                $("#form2").submit(function (e) { 
                    e.preventDefault();
                    console.log($("#submit").val());
                    
                    $.ajax({
                        method: "POST",
                        url: "login.php",
                        data: $(this).serialize(),
                        dataType: "json",
                        success: function (response) {
                            if(response.success){
                                window.location.href = "enrollment.php";
                            }else{
                                alert(response.message);
                            }
                        }
                    });
                });
                $("#managerbtn").click(function (e) { 
                    e.preventDefault();
                    window.location.href = "../subject_manager/adminlogin_reg.php";
                   
                    $(this).removeClass("active");
                });

                $("#facultybtn").click(function (e) { 
                    e.preventDefault();
                    window.location.href = "../faculty/facultylogin_reg.php";
                    $(this).removeClass("active");
                });
                
                $("#adminbtn").click(function (e) { 
                    e.preventDefault();
                    window.location.href = "../admin/adminlogin.php";
                    $(this).removeClass("active");
                });
            });
        </script>
</head>
<body>
    
    <header>
        <button id="studentbtn">Student</button>
        <button id="managerbtn" class="active">Subject Management</button>
        <button id="facultybtn" class="active">Faculty</button>
        <button id="adminbtn" class="active">Administrator</button>
    </header>

    <h1 id="studheader"></h1>
    <div id="register">
        <h2>Register</h2>
        <form id="form1">
            <label for="stud_id">Student No.</label>
            <input type="number" name="stud_id" id="stud_id1"><br>
            <label for="username">Username</label>
            <input type="text" name="username" id="name" required><br>
            <label for="password">Password</label>
            <input type="password" name="password" id="pass" required><br>
            <label for="profile">Profile Pic: </label>
            <input type="file" name="profile" id="profile" required><br>
            <label for="sign">Signature Pic: </label>
            <input type="file" name="sign" id="sign" required><br>
            <input type="submit" name="submit1" id="submit1" value="Register"><br><br>
        </form>
    </div>
    <div id="login">
        <h2>Login</h2>
        <form id="form2">
            <label for="username">Student No.</label>
            <input type="number" name="id" id="stud_id2" required><br>
            <label for="password">Password</label>
            <input type="password" name="pass" id="stud_pass" required><br>
            <input type="submit" name="submit" id="submit" value="Login"><br><br>
        </form>
    </div>

    <button type="submit" id="loginbtn">Login</button>
    <button type="submit" id="registerbtn">Register</button><br><br>
</body>
</html>