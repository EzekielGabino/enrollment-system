$(document).on( 'click', '#facultybtn',function (e) { 
    e.preventDefault();
    $("#modal2").fadeIn();
});

$(document).on( 'submit', '#form4', function (e) { 
    e.preventDefault();
    let formData = new FormData(this);

    $.ajax({
        type: "POST",
        url: "../faculty/upload.php",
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

$(document).on( 'click', '.editfaculty', function (e) { 
    e.preventDefault();
    $("#modal3").fadeIn();
    $("#faculty_id1").val($(this).data("id"));
    $("#faculty_name1").val($(this).data("name"));
    $("#faculty_username1").val($(this).data("username"));
    $("#faculty_password1").val($(this).data("password"));

    let profile = this.dataset.profile;
    let sign = this.dataset.sign;

    $("#profile2").attr("src", "../facultyuploads/" + profile);
    $("#sign2").attr("src", "../facultyuploads/" + sign);
});

$(document).on( 'submit', '#form5', function (e) { 
    e.preventDefault();
    let formData = new FormData(this);

    $.ajax({
        type: "POST",
        url: "faculty_operations/edit.php",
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

$(document).on( 'click', '.deletefaculty', function (e) { 
    e.preventDefault();
    let ids = this.dataset.id;

    $.ajax({
        type: "GET",
        url: "faculty_operations/delete.php",
        data: {
            id: this.dataset.id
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

$(document).on( 'click', '#closeModal2', function (e) { 
    e.preventDefault();
    $("#modal2").fadeOut();
});
$(document).on( 'click', '#closeModal3', function (e) { 
    e.preventDefault();
    $("#modal3").fadeOut();
});