add_action( 'wp_footer', function () { ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('#ast-desktop-header .main-header-menu > .menu-item-has-children').forEach(li =>
    li.addEventListener('mouseenter', () => {
      const sub = li.querySelector(':scope > .sub-menu');
      const ul  = li.parentElement.getBoundingClientRect();
      const r   = li.getBoundingClientRect();
      sub.style.setProperty('left',  (ul.left - r.left) + 'px', 'important');
      sub.style.setProperty('width', ul.width + 'px', 'important');
    })
  );
});
</script>
<?php } );