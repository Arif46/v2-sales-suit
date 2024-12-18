// $(document).ready(function(){
  
//     $('.form-group .form-control').on('focus', function(){
//       $(this).closest('.form-group').addClass('focused');
//     });
    
//     $('.form-group .form-control').on('blur', function(){
   
//       if  ( $(this).val() === '') {
//          $(this).closest('.form-group').removeClass('focused');
//       }
//     });
    
//   })

$(document).ready(function() {
  $('.form-group .form-control').on({
    focus: function() {
      $(this).closest('.form-group').addClass('focused');
    },
    blur: function() {
      $('.form-group').removeClass('focused');
    }
  });
});
  