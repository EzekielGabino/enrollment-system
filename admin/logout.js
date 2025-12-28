$(document).on("click", '#logoutbtn', function (e) { 
    e.preventDefault();
    $.ajax({
        type: "POST",
        url: "logout.php",
        data: {
            submit: $("#logoutbtn").val()
        },
        dataType: "json",
        success: function (response) {
            if(response.success){
                alert("Logged Out Successfully");
                window.location.href= "adminlogin.php";
            }else{
                alert("Failed to Logout "+response.message);
            }
        }
    });
});