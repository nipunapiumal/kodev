<?php 
header("content-type: application/x-javascript"); 
$absolute_path = __FILE__;
$path_to_file = explode( 'wp-content', $absolute_path );
$path_to_wp = $path_to_file[0];
require_once( $path_to_wp.'/wp-load.php' );
?>

<?php
$map_data = unserialize( stripslashes( $_GET["data"] ), array( "allowed_classes" => false ) );

if(!is_array($map_data)) { $map_data = array(); }
$map_data = array_map( function( $value ) { return is_scalar( $value ) ? (string) $value : ''; }, $map_data );
$map_data = wp_parse_args( $map_data, array( 'id' => '', 'zoom' => 12 ) );

$marker = '{';

if((!empty($map_data['lat']) && !empty($map_data['long'])) OR (!empty($map_data['address'])))
{
    if(!empty($map_data['lat']) && !empty($map_data['long']))
    {
    	$marker.= 'markers: [ { latitude: '.(float) $map_data['lat'].', longitude: '.(float) $map_data['long'];
    }
    elseif(!empty($map_data['address']))
    {
    	$marker.= 'markers: [ { address: '.wp_json_encode( $map_data['address'] );
    }

    if(!empty($map_data['popup']))
    {
    	$marker.= ', html: '.wp_json_encode( wp_kses_post( $map_data['popup'] ) ).', popup: true';
    }
    $marker.= '} ], ';
}

if(!empty($map_data['type']))
{
    $marker.= 'maptype: google.maps.'.preg_replace( '/[^A-Za-z.]/', '', $map_data['type'] ).',';
}

$marker.= 'zoom: '.absint( $map_data['zoom'] );
$marker.= '}';

?>
jQuery(document).ready(function(){ jQuery("#<?php echo sanitize_html_class( $map_data['id'] ); ?>").gMap(<?php echo $marker; ?>); });