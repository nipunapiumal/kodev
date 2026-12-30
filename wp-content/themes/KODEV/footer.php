<!-- footer.php -->

<footer id="site-footer" role="contentinfo">
    <div class="footer-container">
        <div class="footer-column">
            <h2>About Us</h2>
            <p>Kodev is an eco-friendly luxury wilderness tented camp, offers a unique luxury camping experience & an array of adventure activities.</p>
            <div class="social_wrapper">
		    <ul>
		    	<?php
		    		$pp_facebook_username = get_option('pp_facebook_username');
		    		
		    		if(!empty($pp_facebook_username))
		    		{
		    	?>
		    	<li class="facebook"><a <?php if(!empty($pp_footer_social_link_blank)) { ?>target="_blank"<?php } ?> href="<?php echo $pp_facebook_username; ?>"><i class="fa fa-facebook"></i></a></li>
		    	<?php
		    		}
		    	?>
		    	<?php
		    		$pp_twitter_username = get_option('pp_twitter_username');
		    		
		    		if(!empty($pp_twitter_username))
		    		{
		    	?>
		    	<li class="twitter"><a <?php if(!empty($pp_footer_social_link_blank)) { ?>target="_blank"<?php } ?> href="http://twitter.com/<?php echo $pp_twitter_username; ?>"><i class="fa fa-twitter"></i></a></li>
		    	<?php
		    		}
		    	?>
		    	<?php
		    		$pp_flickr_username = get_option('pp_flickr_username');
		    		
		    		if(!empty($pp_flickr_username))
		    		{
		    	?>
		    	<li class="flickr"><a <?php if(!empty($pp_footer_social_link_blank)) { ?>target="_blank"<?php } ?> title="Flickr" href="http://flickr.com/people/<?php echo $pp_flickr_username; ?>"><i class="fa fa-flickr"></i></a></li>
		    	<?php
		    		}
		    	?>
		    	<?php
		    		$pp_youtube_username = get_option('pp_youtube_username');
		    		
		    		if(!empty($pp_youtube_username))
		    		{
		    	?>
		    	<li class="youtube"><a <?php if(!empty($pp_footer_social_link_blank)) { ?>target="_blank"<?php } ?> title="Youtube" href="http://youtube.com/channel/<?php echo $pp_youtube_username; ?>"><i class="fa fa-youtube"></i></a></li>
		    	<?php
		    		}
		    	?>
		    	<?php
		    		$pp_vimeo_username = get_option('pp_vimeo_username');
		    		
		    		if(!empty($pp_vimeo_username))
		    		{
		    	?>
		    	<li class="vimeo"><a <?php if(!empty($pp_footer_social_link_blank)) { ?>target="_blank"<?php } ?> title="Vimeo" href="http://vimeo.com/<?php echo $pp_vimeo_username; ?>"><i class="fa fa-vimeo-square"></i></a></li>
		    	<?php
		    		}
		    	?>
		    	<?php
		    		$pp_tumblr_username = get_option('pp_tumblr_username');
		    		
		    		if(!empty($pp_tumblr_username))
		    		{
		    	?>
		    	<li class="tumblr"><a <?php if(!empty($pp_footer_social_link_blank)) { ?>target="_blank"<?php } ?> title="Tumblr" href="http://<?php echo $pp_tumblr_username; ?>.tumblr.com"><i class="fa fa-tumblr"></i></a></li>
		    	<?php
		    		}
		    	?>
		    	<?php
		    		$pp_google_username = get_option('pp_google_username');
		    		
		    		if(!empty($pp_google_username))
		    		{
		    	?>
		    	<li class="google"><a <?php if(!empty($pp_footer_social_link_blank)) { ?>target="_blank"<?php } ?> title="Google+" href="<?php echo $pp_google_username; ?>"><i class="fa fa-google-plus"></i></a></li>
		    	<?php
		    		}
		    	?>
		    	<?php
		    		$pp_dribbble_username = get_option('pp_dribbble_username');
		    		
		    		if(!empty($pp_dribbble_username))
		    		{
		    	?>
		    	<li class="dribbble"><a <?php if(!empty($pp_footer_social_link_blank)) { ?>target="_blank"<?php } ?> title="Dribbble" href="http://dribbble.com/<?php echo $pp_dribbble_username; ?>"><i class="fa fa-dribbble"></i></a></li>
		    	<?php
		    		}
		    	?>
		    	<?php
		    		$pp_linkedin_username = get_option('pp_linkedin_username');
		    		
		    		if(!empty($pp_linkedin_username))
		    		{
		    	?>
		    	<li class="linkedin"><a <?php if(!empty($pp_footer_social_link_blank)) { ?>target="_blank"<?php } ?> title="Linkedin" href="<?php echo $pp_linkedin_username; ?>"><i class="fa fa-linkedin"></i></a></li>
		    	<?php
		    		}
		    	?>
		    	<?php
		            $pp_pinterest_username = get_option('pp_pinterest_username');
		            
		            if(!empty($pp_pinterest_username))
		            {
		        ?>
		        <li class="pinterest"><a <?php if(!empty($pp_footer_social_link_blank)) { ?>target="_blank"<?php } ?> title="Pinterest" href="http://pinterest.com/<?php echo $pp_pinterest_username; ?>"><i class="fa fa-pinterest"></i></a></li>
		        <?php
		            }
		        ?>
		        <?php
		        	$pp_instagram_username = get_option('pp_instagram_username');
		        	
		        	if(!empty($pp_instagram_username))
		        	{
		        ?>
		        <li class="instagram"><a <?php if(!empty($pp_footer_social_link_blank)) { ?>target="_blank"<?php } ?> title="Instagram" href="http://instagram.com/<?php echo $pp_instagram_username; ?>"><i class="fa fa-instagram"></i></a></li>
		        <?php
		        	}
		        ?>
		        <?php
				    $pp_behance_username = get_option('pp_behance_username');
				    
				    if(!empty($pp_behance_username))
				    {
				?>
				<li class="behance"><a <?php if(!empty($pp_topbar_social_link_blank)) { ?>target="_blank"<?php } ?> title="Behance" href="http://behance.net/<?php echo $pp_behance_username; ?>"><i class="fa fa-behance-square"></i></a></li>
				<?php
				    }
				?>
		    </ul>
		</div>
        </div>
        <div class="footer-column mobile-footer">
            <h2>Quick Links</h2>
            <ul>
                <li><a href="#">Glamsite</a></li>
                <li><a href="#">About Us</a></li>
                <li><a href="#">Sustainability</a></li>
                <li><a href="#">Packages</a></li>
                <li><a href="#">Gallery</a></li>
                <li><a href="#">Contact</a></li>
            </ul>
        </div>
        <div class="footer-column mobile-footer">
            <h2>Latest Posts</h2>
             <ul>
                <li><a href="#">Bar Reef Kalpitiya</a></li>
                <li><a href="#">Kite Surfing in Paradise</a></li>
                <li><a href="#">Unique Glamping Experience</a></li>
                <li><a href="#">Marine Eco System In Kalpitiya</a></li>
                <li><a href="#">Sustainable Tourism</a></li>
            </ul>
        </div>
        <div class="footer-column mobile-footer">
            <h2>Contact Us</h2>
            <p>Dutch Bay Island, Kalpitiya, Sri Lanka</p>
            <p>info@kodev.lk</p>
            <p>+ 94 778693940</p>
            <p><a href="https://wa.me/+94778693940" target="_black" style="color:#fff;">+ 94 778693940 (Whatsapp)</a></p>
            <p>www.kodev.lk</p>
        </div>
    </div>
</footer>

    <div class="site-info footer-copyrights">
            <?php
            echo '<p>&copy; ' . date( 'Y' ) . ' ALL RIGHTS RESERVED | WILD CEYLON LUXURY (PVT) LTD.</p>';
            ?>
    </div>


<?php
	/* Always have wp_footer() just before the closing </body>
	 * tag of your theme, or you will break many plugins, which
	 * generally use this hook to reference JavaScript files.
	 */

	wp_footer();
?>
</body>
</html>
