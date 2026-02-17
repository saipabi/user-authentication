$(document).ready(function(){

  $("#registerForm").on("submit", function(e){
    e.preventDefault();

    var name          = $("#name").val().trim();
    var email         = $("#email").val().trim();
    var confirm_email = $("#confirm_email").val().trim();
    var password      = $("#password").val();

    // Client-side validation
    if (!name || !email || !confirm_email || !password) {
      alert("All fields are required");
      return;
    }
    if (email !== confirm_email) {
      alert("Email and Confirm Email do not match");
      return;
    }
    if (password.length < 6) {
      alert("Password must be at least 6 characters");
      return;
    }

    $.ajax({
      url:      apiUrl("register.php"),
      method:   "POST",
      dataType: "json",
      data:     {
        name:          name,
        email:         email,
        confirm_email: confirm_email,
        password:      password
      },
      success: function(data){
        if (data && data.status === "success") {
          alert(data.message || "Registered successfully");
          window.location.href = "login.html";
        } else {
          alert(data && data.message ? data.message : "Registration failed");
        }
      },
      error: function(xhr){
        var msg = "Request failed. Check console for details.";
        try {
          var res = JSON.parse(xhr.responseText);
          if (res && res.message) msg = res.message;
        } catch (e) {
          if (xhr.responseText && (xhr.responseText.indexOf("Database error") >= 0 || xhr.responseText.indexOf("Unknown column") >= 0 || xhr.responseText.indexOf("Fatal error") >= 0)) {
            msg = "Database setup needed. Import back-end/database/schema.sql in phpMyAdmin, then try again.";
          }
        }
        alert(msg);
      }
    });
  });

});
