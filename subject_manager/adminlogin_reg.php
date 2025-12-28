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
                $("#adminheader").text("Subject Management Login");

                $("#loginbtn").click(function (e) { 
                    e.preventDefault();
                    $("#register").hide();
                    $("#login").show();
                    $("#loginbtn").hide();
                    $("#registerbtn").show();
                    
                    $("#adminheader").text("Subject Management Login");
                });
                $("#registerbtn").click(function (e) { 
                    e.preventDefault();
                    $("#login").hide();
                    $("#register").show();
                    $("#registerbtn").hide();
                    $("#loginbtn").show();

                    $("#adminheader").text("Subject Management Registration");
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
                    
                    $.ajax({
                        type: "POST",
                        url: "login.php",
                        data: {
                        username: $("#name2").val(),
                        password: $("#pass2").val(),
                        submit: $("#submit2").val()
                    },
                        dataType: "json",
                        success: function (response) {
                            if(response.success){
                                window.location.href = "subject_management.php";
                            }else{
                                alert("Login Failed: "+response.message)
                            }
                        }
                    });
                });
                $("#studentbtn").click(function (e) { 
                    e.preventDefault();
                    window.location.href = "../student/studentlogin_reg.php";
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
        <button id="studentbtn" class="active">Student</button>
        <button id="managerbtn">Subject Management</button>
        <button id="facultybtn" class="active">Faculty</button>
        <button id="adminbtn" class="active">Administrator</button>
    </header>

    <h1 id="adminheader"></h1>
    <div id="register">
        <h2>Register</h2>
        <form id="form1">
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
            <label for="username">Username</label>
            <input type="text" name="username" id="name2" required><br>
            <label for="password">Password</label>
            <input type="password" name="password" id="pass2" required><br>
            <input type="submit" name="submit2" id="submit2" value="Login"><br><br>
        </form>
    </div>

    <button type="submit" id="loginbtn">Login</button>
    <button type="submit" id="registerbtn">Register</button>
</body>
</html>