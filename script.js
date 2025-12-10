$(function(){

  $("#regForm").on("submit", function(e){
    e.preventDefault();

    let btn = $("#submitBtn");
    btn.prop("disabled", true).text("Submitting...");

    $.ajax({
      url: "submit.php",
      method: "POST",
      data: $(this).serialize(),
      success: function(res){
        $("#result").html(res);
      },
      error: function(){
        $("#result").html("<h3>Error submitting form</h3>");
      },
      complete: function(){
        btn.prop("disabled", false).text("Submit");
      }
    });
  });

});
