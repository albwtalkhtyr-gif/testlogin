// دالة التبديل بين النماذج (باقية كما هي)
function showForm(formId) {
    document.querySelectorAll(".form-box").forEach(form => form.classList.remove("active"));
    document.getElementById(formId).classList.add("active");
}

$(document).ready(function() {
    
    // ------------------------------------
    // معالجة نموذج التسجيل (Register Form)
    // ------------------------------------
    $('#register-form-data').submit(function(e) {
        e.preventDefault(); // منع الإرسال التقليدي للصفحة
        
        var formData = $(this).serializeArray();
        formData.push({name: 'action', value: 'register'});
        
        $.ajax({
            url: 'auth_handler.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                var messageDiv = $('#register-message');
                messageDiv.text(response.message);
                
                if (response.success) {
                    messageDiv.css('color', 'green');
                    // ✅ التوجيه إلى صفحة الترحيب (welcome.php)
                    setTimeout(function() {
                        window.location.href = "welcome.php"; 
                    }, 1500); // ينتظر 1.5 ثانية لعرض رسالة النجاح
                } else {
                    messageDiv.css('color', 'red');
                }
            },
            error: function() {
                $('#register-message').text('حدث خطأ في الاتصال بالخادم.');
                $('#register-message').css('color', 'red');
            }
        });
    });

    // ------------------------------------
    // معالجة نموذج الدخول (Login Form)
    // ------------------------------------
    $('#login-form-data').submit(function(e) {
        e.preventDefault();
        
        var formData = $(this).serializeArray();
        formData.push({name: 'action', value: 'login'});
        
        $.ajax({
            url: 'auth_handler.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                var messageDiv = $('#login-message');
                messageDiv.text(response.message);
                
                if (response.success) {
                    messageDiv.css('color', 'green');
                    // ✅ التوجيه إلى صفحة الترحيب (welcome.php)
                    setTimeout(function() {
                        window.location.href = "welcome.php"; 
                    }, 1500); // ينتظر 1.5 ثانية لعرض رسالة النجاح
                } else {
                    messageDiv.css('color', 'red');
                }
            },
            error: function() {
                $('#login-message').text('حدث خطأ في الاتصال بالخادم.');
                $('#login-message').css('color', 'red');
            }
        });
    });

});