$(document).ready(function(){

  // Clear form fields on page load
  $("#email").val("");
  $("#password").val("");
  
  // Clear again after a delay to override browser autofill
  setTimeout(function(){
    $("#email").val("");
    $("#password").val("");
  }, 100);

  $("#loginForm").on("submit", function(e){
    e.preventDefault();

    var email    = $("#email").val().trim();
    var password = $("#password").val();

    if (!email || !password) {
      alert("Email and password are required");
      return;
    }

    $.ajax({
      url:      apiUrl("login.php"),
      method:   "POST",
      dataType: "json",
      data:     {
        email:    email,
        password: password
      },
      success: function(data){
        if (data.status === "success") {
          localStorage.setItem("token", data.token);
          window.location.href = "profile.html";
        } else {
          alert(data.message || "Invalid login");
        }
      },
      error: function(xhr){
        var msg = "Network error. Please try again.";
        try {
          var res = JSON.parse(xhr.responseText);
          if (res && res.message) msg = res.message;
        } catch (e) {}
        alert(msg);
      }
    });
  });

});
