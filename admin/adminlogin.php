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
                $("#studheader").text("Administrator Login");
                $("#loginbtn").click(function (e) { 
                    e.preventDefault();
                    $("#register").hide();
                    $("#login").show();
                    $("#loginbtn").hide();
                    $("#registerbtn").show();

                    $("#studheader").text("Administrator Login");
                });
                $("#form2").submit(function (e) { 
                    e.preventDefault();
                    console.log($("#submits").val());
                    
                    $.ajax({
                        type: "POST",
                        url: "login.php",
                        data: $(this).serialize(),
                        dataType: "json",
                        success: function (response) {
                            if(response.success){
                                window.location.href = "administrator_screen.php";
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

                $("#studentbtn").click(function (e) { 
                    e.preventDefault();
                    window.location.href = "../student/studentlogin_reg.php";
                    $(this).removeClass("active");
                });
            });
        </script>
</head>
<body>
    
    <header>
        <button id="studentbtn"  class="active">Student</button>
        <button id="managerbtn" class="active">Subject Management</button>
        <button id="facultybtn" class="active">Faculty</button>
        <button id="adminbtn">Administrator</button>
    </header>

    <h1 id="studheader"></h1>
    <div id="login">
        <h2>Login</h2>
        <form id="form2">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" required><br>
            <label for="pass">Password</label>
            <input type="password" name="password" id="password" required><br>
            <input type="submit" name="submit" id="submit" value="Login"><br><br>
        </form>
    </div>
</body>
</html>