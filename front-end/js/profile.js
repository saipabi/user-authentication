$(document).ready(function(){

  var token = localStorage.getItem("token");

  if (!token) {
    location.href = "login.html";
    return;
  }

  // Must be opened via http(s)
  if (window.location.protocol !== "http:" && window.location.protocol !== "https:") {
    $("#profileInfo").html(
      '<div class="alert alert-warning">Open this app from your browser using:<br><strong>http://localhost/user-authentication/front-end/html/profile.html</strong><br>' +
      '<a href="login.html" class="btn btn-primary mt-2">Go to Login</a></div>'
    );
    return;
  }

  function loadProfile() {

    $("#profileInfo").html('<p class="text-muted">Loading profile…</p>');
    $("#profileForm, #logoutBtn").show();

    $.ajax({
      url: apiUrl("getProfile.php"),
      method: "POST",
      dataType: "json",
      data: { token: token },

      success: function(data){

        if (!data || data.status === "fail") {

          var msg = (data && data.message) 
                    ? data.message 
                    : "Session expired. Please login.";

          $("#profileInfo").html(
            '<div class="alert alert-danger">' + msg + '</div>' +
            '<a href="login.html" class="btn btn-primary">Go to Login</a>'
          );

          $("#profileForm, #logoutBtn").hide();
          localStorage.removeItem("token");
          return;
        }

        // If success
        $("#profileInfo").html(
          '<p class="mb-1"><strong>Name:</strong> <span id="dispName">' + (data.name || "") + '</span></p>' +
          '<p class="mb-1"><strong>Email:</strong> <span id="dispEmail">' + (data.email || "") + '</span></p>'
        );

        $("#age").val(data.age || "");
        $("#dob").val(data.dob || "");
        $("#contact").val(data.contact || "");

        $("#profileForm, #logoutBtn").show();
      },

      error: function(xhr){

        var msg = "Could not load profile. Check that Apache and Redis are running.";

        if (xhr && xhr.status === 404) {
          msg = "API not found. Use: http://localhost/user-authentication/front-end/html/profile.html";
        } 
        else if (xhr && xhr.responseText) {
          try {
            var r = JSON.parse(xhr.responseText);
            if (r && r.message) msg = r.message;
          } catch (e) {}
        }

        $("#profileInfo").html(
          '<div class="alert alert-danger">' + msg + '</div>' +
          '<button type="button" class="btn btn-primary me-2" id="retryProfile">Retry</button>' +
          '<a href="login.html" class="btn btn-outline-secondary">Go to Login</a>'
        );

        $("#profileForm, #logoutBtn").hide();

        $(document)
          .off("click", "#retryProfile")
          .on("click", "#retryProfile", loadProfile);
      }

    });
  }

  // Load profile on page open
  loadProfile();

  // Update profile
  $("#profileForm").on("submit", function(e){
    e.preventDefault();

    var age     = $("#age").val();
    var dob     = $("#dob").val();
    var contact = $("#contact").val().trim();

    if (age !== "" && (isNaN(age) || age < 0 || age > 150)) {
      alert("Age must be between 0 and 150");
      return;
    }

    $.ajax({
      url: apiUrl("updateProfile.php"),
      method: "POST",
      dataType: "json",
      data: {
        token: token,
        age: age,
        dob: dob,
        contact: contact
      },
      success: function(data){
        alert(data.message || (data.status === "success" ? "Updated successfully" : "Update failed"));
      },
      error: function(){
        alert("Failed to update profile.");
      }
    });

  });

});
