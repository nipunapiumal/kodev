<?php 
header("content-type: application/x-javascript"); 
$absolute_path = __FILE__;
$path_to_file = explode( 'wp-content', $absolute_path );
$path_to_wp = $path_to_file[0];
require_once( $path_to_wp.'/wp-load.php' );
?>

<?php
if(isset($_GET['id']) && !empty($_GET['id']))
{
?>

jQuery(document).ready(function(){
	jwplayer("<?php echo sanitize_html_class( $_GET['id'] ); ?>").setup({
	    flashplayer: "<?php echo get_template_directory_uri(); ?>/js/player.swf",
	    file: <?php echo wp_json_encode( esc_url_raw( wp_unslash( $_GET['file'] ) ) ); ?>,
	    image: <?php echo wp_json_encode( esc_url_raw( wp_unslash( $_GET['image'] ) ) ); ?>,
	    width: <?php echo absint( $_GET['width'] ); ?>,
	    height: <?php echo absint( $_GET['height'] ); ?>,
	});
});

<?php
}
?>