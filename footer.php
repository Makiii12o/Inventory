<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
<script>
  $(document).ready(function() {
    $('.submenu-toggle').click(function() {
      $(this).next('.submenu').slideToggle();
      $(this).find('.caret-icon').toggleClass('rotate');
    });
  });
</script>