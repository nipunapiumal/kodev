<?php
/**
 * Template Name: Contact With Map
 * The main template file for display contact page.
 *
 * @package WordPress
*/

/**
*	Get Current page object
**/
$current_page = get_page($post->ID);
$current_page_id = '';

if(isset($current_page->ID))
{
    $current_page_id = $current_page->ID;
}

get_header(); 
?>
<br class="clear"/>
<?php
	global $pp_contact_display_map;
	$pp_contact_display_map = FALSE;

	//Include custom header feature
	get_template_part("/templates/template-header");
?>

    <div class="inner">

    	<div class="inner_wrapper">
    
	    <div class="sidebar_content full_width">
	    <div class="mapouter"><div class="gmap_canvas"><iframe width="1000" height="500" id="gmap_canvas" src="https://maps.google.com/maps?q=kodev&t=&z=11&ie=UTF8&iwloc=&output=embed" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"></iframe><br><style>.mapouter{position:relative;text-align:right;height:500px;width:1000px;}</style><style>.gmap_canvas {overflow:hidden;background:none!important;height:500px;width:1000px;}</style></div></div>

	    	<div class="one_third">
	    

<h4>Get in to Kalpitiya</h4>
Kodev is Situated in Kalpitiya, northwest coast of Sri Lanka, about 170 km from the capital Colombo. Our team is ready to provide you private transportation at request.
<h5>By Air</h5>
Bandaranaike International Colombo Airport (CMB) is the closet international airport and it has decent flights connections from Europe to Asia. It will take around 3 hours to reach Kalpitiya from the airport and Kodev team can arrange a pickup service at your preference even from the airport.
<h5>By Road</h5>
Drive from capital Colombo to Kalpitiya takes around two half to three hours. From Colombo take Katunayake Expressway (E03) to Katunayake and then continue into Puttalam - Colombo Road (A3) up to Palavi Junction (120 km post). Take left from Palavi Junction towards Kalpitiya.
<h5>By Train</h5>
Daily trains from Colombo Fort railway way station to Puttlam via Palavi Station. Once you get off from Palivi train station, Kalpitiya located at 40 Km towards north. Public or private transportation means are available.
<h5>Kalpitiya to Kodev</h5>
From Kalpitiya town take left to Muhathuwaram Road towards Thoraadi Jetty. Our team can provide you boat transfers to Kodev Wildness Camp and also we have private parking facility near Thoraadi Jetty.
    		
	    	</div>
	    	
	    	<div class="one_third center section_two">
	    	
	    		<?php
	    			$pp_contact_address = get_option('pp_contact_address');
	    			if(!empty($pp_contact_address))
	    			{
	    		?>
	    		<h4><?php echo _e( 'Address', THEMEDOMAIN ); ?></h4>
	    		<?php	
	    				echo tg_apply_content($pp_contact_address);
	    			}
	    		?>
	    		
	    		<br/><br/>
	    		<div class="contact_social">
	    			<?php echo do_shortcode('[tg_social_icons style="dark" size=""]'); ?>
	    		</div>
	    	
	    	</div>
	    	
	    	<div class="one_third last section_three">
	    		<h4><?php echo _e( 'Leave a message', THEMEDOMAIN ); ?></h4>
	    	
	    		<!-- Begin main content -->
    			<?php
    				$pp_contact_form = unserialize(get_option('pp_contact_form_sort_data'));
    				wp_enqueue_script("jquery.validate", get_template_directory_uri()."/js/jquery.validate.js", false, THEMEVERSION, true);
    				wp_register_script("script-contact-form", get_stylesheet_directory_uri()."/templates/script-contact-form.php", false, THEMEVERSION, true);
					$params = array(
					  'ajaxurl' => admin_url('admin-ajax.php'),
					  'ajax_nonce' => wp_create_nonce('tgajax-post-contact-nonce'),
					);
					wp_localize_script( 'script-contact-form', 'tgAjax', $params );
					wp_enqueue_script("script-contact-form", get_stylesheet_directory_uri()."/templates/script-contact-form.php", false, THEMEVERSION, true);
    			?>
    			<div id="reponse_msg"><ul></ul></div>
    			
    			<!--<?php echo do_shortcode( 'Hello World' ); ?>-->
    			
    			<form id="contact_form" method="post" action="/wp-admin/admin-ajax.php">
	    			<input type="hidden" id="action" name="action" value="pp_contact_mailer"/>

    				<?php 
			    		if(is_array($pp_contact_form) && !empty($pp_contact_form))
			    		{
			    			foreach($pp_contact_form as $form_input)
			    			{
			    				switch($form_input)
			    				{
			    					case 1:
			    	?>
			    					<label for="your_name"><?php echo _e( 'Name *', THEMEDOMAIN ); ?></label>
			        				<input id="your_name" name="your_name" type="text" class="required_field" style="width:96%"/>
			        				<br/>		
			    	<?php
			    					break;
			    					
			    					case 2:
			    	?>
			    					
			    					<label for="email"><?php echo _e( 'Email *', THEMEDOMAIN ); ?></label>
			        				<input id="email" name="email" type="text" class="required_field email" style="width:96%"/>
			        				<br/>			
			    	<?php
			    					break;
			    					
			    					case 3:
			    	?>
			    					
			    					<label for="message"><?php echo _e( 'Message *', THEMEDOMAIN ); ?></label>
			        				<textarea id="message" name="message" rows="3" cols="10" class="required_field" style="width:96%"></textarea>
			        				<br/>			
			    	<?php
			    					break;
			    					
			    					case 4:
			    	?>
			    					
			    					<label for="address"><?php echo _e( 'Address', THEMEDOMAIN ); ?></label>
			        				<input id="address" name="address" type="text" style="width:96%"/>
			        				<br/>		
			    	<?php
			    					break;
			    					
			    					case 5:
			    	?>
			    					
			    					<label for="phone"><?php echo _e( 'Phone', THEMEDOMAIN ); ?></label>
			        				<input id="phone" name="phone" type="text" style="width:96%"/>
			        				<br/>		
			    	<?php
			    					break;
			    					
			    					case 6:
			    	?>
			    					
			    					<label for="mobile"><?php echo _e( 'Mobile', THEMEDOMAIN ); ?></label>
			        				<input id="mobile" name="mobile" type="text" style="width:96%"/>
			        				<br/>			
			    	<?php
			    					break;
			    					
			    					case 7:
			    	?>
			    					
			    					<label for="company"><?php echo _e( 'Company Name', THEMEDOMAIN ); ?></label>
			        				<input id="company" name="company" type="text" style="width:96%"/>
			        				<br/>			
			    	<?php
			    					break;
			    					
			    					case 8:
			    	?>
			    					
			    					<label for="country"><?php echo _e( 'Country', THEMEDOMAIN ); ?></label>				
			        				<input id="country" name="country" type="text" style="width:96%"/>
			        				<br/>			
			    	<?php
			    					break;
			    				}
			    			}
			    		}
			    	?>
			    	
			    	<?php
			    		$pp_contact_enable_captcha = get_option('pp_contact_enable_captcha');
			    		
			    		if(!empty($pp_contact_enable_captcha))
			    		{
			    	?>
			    		
			    		<div id="captcha-wrap">
							<div class="captcha-box">
								<img src="<?php echo get_stylesheet_directory_uri(); ?>/get_captcha.php" alt="" id="captcha" />
							</div>
							<div class="text-box">
								<label>Type the two words:</label>
								<input name="captcha-code" type="text" id="captcha-code">
							</div>
							<div class="captcha-action">
								<img src="<?php echo get_stylesheet_directory_uri(); ?>/images/refresh.jpg"  alt="" id="captcha-refresh" />
							</div>
						</div>
						<br class="clear"/><br/><br/>
					
					<?php
					}
					?>
			    	
			    	<p>
    					<input id="contact_submit_btn" type="submit" value="<?php echo _e( 'Submit Form', THEMEDOMAIN ); ?>"/>
			    	</p>
    			</form>
	    	</div>
	    </div>
    </div>
</div>
</div>
<br class="clear"/><br/>
<?php get_footer(); ?>		