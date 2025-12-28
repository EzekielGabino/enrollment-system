$(document).on('click', '#addstudents',function (e) { 
    e.preventDefault();
    $("#modal").fadeIn();
});

$(document).on('submit', '#form',function (e) { 
    e.preventDefault();
    let formData = new FormData(this);
    console.log(formData);
    $.ajax({
        type: "POST",
        url: "../student/upload.php",
        data: formData,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (response) {
            if(response.success){
                alert("Students Have been Added!");
                location.reload();
            }else{
                alert("Failed to ADD Students"+response.message);
            }
        }
    });
});

$(document).on('click',".editstudent",function (e) { 
    e.preventDefault();
    $("#modal1").fadeIn();

    $("#stud_id1").val($(this).data("id"));
    $("#studname1").val($(this).data("username"));
    $("#studpass1").val($(this).data("password"));

    let profile = this.dataset.profile;
    let sign = this.dataset.sign;

    $("#profile").attr("src", "../studentuploads/" + profile);
    $("#sign").attr('src', "../studentuploads/"+sign);
    
    console.log(this.dataset.profile);
});

$(document).on('submit', "#form1",function (e) { 
    e.preventDefault();
    let formData = new FormData(this);
    console.log(formData);
    $.ajax({
        type: "POST",
        url: "student_operations/edit.php",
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

$(document).on('click',".deletestudent",function (e) {
    e.preventDefault();
    $.ajax({
        type: "GET",
        url: "student_operations/delete.php",
        data: {
            id: $(this).data('id'),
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

$(document).on('click',"#closeModal",function (e) { 
    e.preventDefault();
    $("#modal").fadeOut();
});
$(document).on('click',"#closeModal1",function (e) { 
    e.preventDefault();
    $("#modal1").fadeOut();
});