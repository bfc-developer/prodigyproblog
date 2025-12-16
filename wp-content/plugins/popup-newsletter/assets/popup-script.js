jQuery(document).ready(function($){

  // ✅ Open popup on button click
  $(document).on('click', '.pnp-open-popup', function(e){
    e.preventDefault();
    $('#pnp-popup').fadeIn();
  });

  // ✅ Close popup
  $('#pnp-close').click(function(){
    $('#pnp-popup').fadeOut();
  });

  // ✅ Submit email
  $('#pnp-submit').on('click', function(e){
    e.preventDefault();

    var email = $('#pnp-email').val();

    if(email === ''){
      $('#pnp-msg').text('Email is required!');
      return;
    }

    $.ajax({
      url: pnp_ajax.ajax_url,
      type: 'POST',
      data: {
        action: 'pnp_save_email',
        email: email,
        nonce: pnp_ajax.nonce
      },
      success: function(response){
        $('#pnp-msg').text(response);
        $('#pnp-email').val('');
      }
    });
  });

});
