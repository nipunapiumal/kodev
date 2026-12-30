<?php 
header("content-type: application/x-javascript"); 
$absolute_path = __FILE__;
$path_to_file = explode( 'wp-content', $absolute_path );
$path_to_wp = $path_to_file[0];
require_once( $path_to_wp.'/wp-load.php' );

?>
window.odometerOptions = {
  format: '(,ddd).dd'
};

setTimeout(function(){
    jQuery('#<?php echo sanitize_html_class( $_GET['id'] ); ?>').html(<?php echo is_numeric( $_GET['end'] ) ? $_GET['end'] + 0 : 0; ?>);
}, 1000);