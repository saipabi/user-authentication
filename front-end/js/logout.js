$(document).ready(function(){

  $("#logoutBtn").click(function(){

    $.ajax({
      url:      apiUrl("logout.php"),
      method:   "POST",
      dataType: "json",
      data:     { token: localStorage.getItem("token") },
      success:  function(){
        localStorage.removeItem("token");
        window.location.href = "login.html";
      },
      error:    function(){
        localStorage.removeItem("token");
        window.location.href = "login.html";
      }
    });

  });

});
