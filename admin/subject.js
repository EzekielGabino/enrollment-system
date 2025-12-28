$(document).on( 'click', '#addsubjects', function (e) { 
    e.preventDefault();
    $("#modal4").fadeIn();
});

$(document).on( 'submit', '#form6', function (e) { 
    e.preventDefault();
    let formData = new FormData(this);

    $.ajax({
        type: "POST",
        url: "../subject_manager/add.php",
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

$(document).on('click', '.editsubjects', function (e) { 
    e.preventDefault();
    $("#modal5").fadeIn();
    $("#sub_id1").val($(this).data("id"));
    $("#sub_name1").val($(this).data("name"));
    $("#sub_prereq1").val($(this).data("prereq"));
});

$(document).on('submit', '#form7', function (e) { 
    e.preventDefault();
    let formData = new FormData(this);

    $.ajax({
        type: "POST",
        url: "../subject_manager/edit.php",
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

$(document).on('click', '.deletesubject', function (e) { 
    e.preventDefault();
    
    $.ajax({
        type: "GET",
        url: "../subject_manager/delete.php",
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


$(document).on('click', '#closeModal5', function (e) { 
    e.preventDefault();
    $("#modal5").fadeOut();
});

$(document).on( 'click', '#closeModal4', function (e) { 
    e.preventDefault();
    $("#modal4").fadeOut();
});