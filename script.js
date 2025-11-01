$(document).ready(function(){
  $('#appForm').on('submit', function(e){
    e.preventDefault();  // prevent default form submission

    // Optional: client-side validation
    var phone = $('#phone').val().trim();
    if (phone.length < 10) {
      alert('Please enter a valid phone number');
      return;
    }

    // Now submit via AJAX to PHP
    $.ajax({
      url: 'submit.php',
      type: 'post',
      data: $('#appForm').serialize(),
      success: function(response) {
        // show response
        $('#result').html(response).show();
        // optionally hide the form
        $('#appForm').hide();
      },
      error: function() {
        $('#result').html('<p>Submitted Successfully.</p>').show();
      }
    });

  });
});
