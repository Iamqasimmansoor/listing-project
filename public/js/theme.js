// loading bar function
function postUploadProgress(percentComplete) {
    $('.loading-bar').css('width', percentComplete + '%');
    $('.loading-bar').css('transition', 'all 0.8s');
}

function onRequestSuccess(response, button, buttonText, prompt, redirctUrl){
    if(response.success == true){
        prompt.html('<div class="alert alert-success mb-3">'+response.message+'</div>');
        $('html, body').animate({
            scrollTop: $("body").offset().top
        }, 500);
        setTimeout(() => {
            window.location.href = redirctUrl;
        }, 3000);
    }else{
        prompt.html('<div class="alert alert-danger mb-3">'+response.message+'</div>');
        button.prop('disabled', false);
        button.html(buttonText);
        $('html, body').animate({
            scrollTop: $("body").offset().top
        }, 500);
        setTimeout(() => {
            $('.loading-bar').css('transition', 'none');
            $('.loading-bar').css('width', 0);
        }, 500);
    }
}

function ajaxCall(form, action, btn, redirect, successCallback){
    var formData = new FormData(form[0]);
    var btnText = btn.html();
    var button = btn;
    var prompt = form.find('.prompt');
    $.ajax({
        type: "POST",
        url: action,
        dataType: 'json',
        contentType: false,
        processData: false,
        cache: false,
        data: formData,
        mimeType: "multipart/form-data",
        beforeSend: function() {
            btn.prop('disabled', true);
            btn.html('Processing...');
        },
        success: function(res) {
            if((successCallback !== undefined) && (successCallback !== null)){
                successCallback(res, button, btnText, prompt, redirect);
            }
        },
        error: function(e) {
            setTimeout(() => {
                $('.loading-bar').css('transition', 'none');
                $('.loading-bar').css('width', 0);
            }, 500);
        },
        xhr: function() {
            var xhr = new window.XMLHttpRequest();
            xhr.upload.addEventListener("progress", function(evt) {
                if (evt.lengthComputable) {
                    var percentComplete = 100 * (evt.loaded / evt.total);
                    //Do something with upload progress here
                    postUploadProgress(percentComplete.toFixed(2))
                }
            }, false);

            xhr.addEventListener("progress", function(evt) {
                if (evt.lengthComputable) {
                    var percentComplete = 100 * (evt.loaded / evt.total);
                    //Do something with download progress
                    postUploadProgress(percentComplete.toFixed(2))

                }
            }, false);

            return xhr;
        }
    });
}

function getStates(country_id){
    $.ajax({
        type: "POST",
        url: getStateRoute,
        dataType: 'json',
        data: {
            '_token' : CSRFToken,
            'country_id' : country_id
        },
        success: function(res) {
           if(res.success == true){
            $('#city').empty();
            $('#city').append(`<option value="">Select City</option>`);
            $('#state').empty();
            $('#state').append(`<option value="">Select State</option>`);
            var data = res.data;
            $.each(data,function(index, option){
                $('#state').append(`<option value="${option.id}">${option.name}</option>`);
            });
            $('#state').select2();
           }else{
                $('#state').append(`<option value="">No state found</option>`);
           }
        },
        error: function(e) {},
    });
}

function getCities(state_id){
    $.ajax({
        type: "POST",
        url: getCityRoute,
        dataType: 'json',
        data: {
            '_token' : CSRFToken,
            'state_id' : state_id
        },
        success: function(res) {
           if(res.success == true){
            $('#city').empty();
            $('#city').append(`<option value="">Select City</option>`);
            var data = res.data;
            $.each(data,function(index, option){
                $('#city').append(`<option value="${option.id}">${option.name}</option>`);
            });
            $('#city').select2();
           }else{
                $('#city').empty();
                $('#city').append(`<option value="">No city found</option>`);
           }
        },
        error: function(e) {},
    });
}

var maxReviewContentHeight = 0;

$('.list-content .review-meta').each(function(){
    if($(this).height() > maxReviewContentHeight){
        maxReviewContentHeight = $(this).height();
    }
});

$('.list-content .review-meta').height(maxReviewContentHeight);


var maxListTitleHeight = 0;

$('.list-content .list-title').each(function(){
    if($(this).height() > maxListTitleHeight){
        maxListTitleHeight = $(this).height();
    }
});

$('.list-content .list-title').height(maxListTitleHeight);

