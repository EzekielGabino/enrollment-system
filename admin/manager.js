$(document).on('click', '#managerbtn',function (e) { 
    e.preventDefault();
    $("#modals").fadeIn();
});

$(document).on('submit', '#form2',function (e) { 
    e.preventDefault();
    let formData = new FormData(this);

    $.ajax({
        type: "POST",
        url: "../subject_manager/upload.php",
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

$(document).on('click', '.editmanager',function (e) { 
    e.preventDefault();
    $("#modals1").fadeIn();
    $("#manager_id").val($(this).data("id"));
    $("#manager_username1").val($(this).data("username"));
    $("#manager_password1").val($(this).data("password"));
    
    let profile1 = this.dataset.profile;
    let sign1 = this.dataset.sign;
    console.log(profile1);
    

    $("#manprofile").attr('src', "../manageruploads/" + profile1);
    $("#mansign").attr('src', "../manageruploads/" + sign1);
});

$(document).on( 'submit', '#form3',function (e) { 
    e.preventDefault();
    let formData = new FormData(this);
    $.ajax({
        type: "POST",
        url: "manager_operations/edit.php",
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

$(document).on( 'click', '.deletemanager',function (e) { 
    e.preventDefault();
    let ids = this.dataset.id;

    $.ajax({
        type: "GET",
        url: "manager_operations/delete.php",
        data: {
            id: ids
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

$(document).on('click', '#closeModals',function (e) { 
    e.preventDefault();
    $("#modals").fadeOut();
});

$(document).on('click', '#closeModals1', function (e) { 
    e.preventDefault();
    $("#modals1").fadeOut();
});
