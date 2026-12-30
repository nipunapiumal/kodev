<?php 
header("content-type: application/x-javascript");
$absolute_path = __FILE__;
$path_to_file = explode( 'wp-content', $absolute_path );
$path_to_wp = $path_to_file[0];
require_once( $path_to_wp.'/wp-load.php' );
?>

<?php
    $pp_contact_lat = get_option('pp_contact_lat');
    $pp_contact_long = get_option('pp_contact_long');
    $pp_contact_map_zoom = get_option('pp_contact_map_zoom');
    $pp_contact_map_popup = get_option('pp_contact_map_popup');
    $pp_contact_map_type = get_option('pp_contact_map_type');
    if(empty($pp_contact_map_type))
    {
	    $pp_contact_map_type = 'MapTypeId.TERRAIN';
    }
?>

var map;
    function initMap() {
        map = new google.maps.Map(document.getElementById('map'), {
            center: { lat: 23.778074, lng: 90.397514 },
            zoom: 12
        });