<?php

// ... [Previous widget code remains unchanged] ...

/**
*	Begin Map Custom Widgets
**/

class Custom_Map extends WP_Widget {
    function __construct() {
        $widget_ops = array('classname' => 'Custom_Map', 'description' => 'Display map' );
        parent::__construct('Custom_Map', 'Custom Map', $widget_ops);
    }

    function widget($args, $instance) {
        extract($args, EXTR_SKIP);

        echo $before_widget;
        $title = empty($instance['title']) ? '' : $instance['title'];
        $width = empty($instance['width']) ? 240 : $instance['width'];
        $height = empty($instance['height']) ? 240 : $instance['height'];
        $lat = empty($instance['lat']) ? 0 : $instance['lat'];
        $long = empty($instance['long']) ? 0 : $instance['long'];
        
        $custom_id = time().rand();
        
        if(!empty($title))
        {
            echo '<h2 class="widgettitle"><span>'.$title.'</span></h2><br/>';
        }
        
        echo do_shortcode('[tg_map type="MapTypeId.ROADMAP" width="'.$width.'" height="'.$height.'" lat="'.$lat.'" long="'.$long.'" zoom="14"]');
        
        echo $after_widget;
    }

    function update($new_instance, $old_instance) {
        $instance = $old_instance;
        $instance['title'] = strip_tags($new_instance['title']);
        $instance['width'] = strip_tags($new_instance['width']);
        $instance['height'] = strip_tags($new_instance['height']);
        $instance['lat'] = strip_tags($new_instance['lat']);
        $instance['long'] = strip_tags($new_instance['long']);

        return $instance;
    }

    function form($instance) {
        $instance = wp_parse_args( (array) $instance, array( 'items' => '', 'title' => '', 'width' => '', 'height' => '', 'lat' => '', 'long' => '') );
        $title = strip_tags($instance['title']);
        $width = strip_tags($instance['width']);
        $height = strip_tags($instance['height']);
        $lat = strip_tags($instance['lat']);
        $long = strip_tags($instance['long']);

?>
            
            <p><label for="<?php echo $this->get_field_id('title'); ?>">Title: <input class="widefat" id="<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" type="text" value="<?php echo esc_attr($title); ?>" /></label></p>
            
            <p><label for="<?php echo $this->get_field_id('width'); ?>">Width: <input class="widefat" id="<?php echo $this->get_field_id('width'); ?>" name="<?php echo $this->get_field_name('width'); ?>" type="text" value="<?php echo esc_attr($width); ?>" /></label></p>
            
            <p><label for="<?php echo $this->get_field_id('height'); ?>">Height: <input class="widefat" id="<?php echo $this->get_field_id('height'); ?>" name="<?php echo $this->get_field_name('height'); ?>" type="text" value="<?php echo esc_attr($height); ?>" /></label></p>
            
            <p><label for="<?php echo $this->get_field_id('lat'); ?>">Latitude (<a href="http://www.tech-recipes.com/rx/5519/the-easy-way-to-find-latitude-and-longitude-values-in-google-maps/">Find here</a>): <input class="widefat" id="<?php echo $this->get_field_id('lat'); ?>" name="<?php echo $this->get_field_name('lat'); ?>" type="text" value="<?php echo esc_attr($lat); ?>" /></label></p>
            
            <p><label for="<?php echo $this->get_field_id('long'); ?>">Longitude (<a href="http://www.tech-recipes.com/rx/5519/the-easy-way-to-find-latitude-and-longitude-values-in-google-maps/">Find here</a>): <input class="widefat" id="<?php echo $this->get_field_id('long'); ?>" name="<?php echo $this->get_field_name('long'); ?>" type="text" value="<?php echo esc_attr($long); ?>" /></label></p>
<?php
    }
} // Added missing closing brace for Custom_Map class

register_widget('Custom_Map');

/**
*	End Map Custom Widgets
**/

/**
*	Begin Category Posts Custom Widgets
**/

class Custom_Cat_Posts extends WP_Widget {
    function __construct() {
        $widget_ops = array('classname' => 'Custom_Cat_Posts', 'description' => 'Display category\'s post' );
        parent::__construct('Custom_Cat_Posts', 'Custom Category Posts', $widget_ops);
    }

    function widget($args, $instance) {
        extract($args, EXTR_SKIP);

        echo $before_widget;
        $cat_id = empty($instance['cat_id']) ? 0 : $instance['cat_id'];
        $items = empty($instance['items']) ? 0 : $instance['items'];
        $items = absint($items);
        
        $show_thumb = empty($instance['show_thumb']) ? ' ' : apply_filters('widget_title', $instance['show_thumb']);
        
        if(empty($items))
        {
            $items = 5;
        }
        
        if(!empty($cat_id))
        {
            pp_cat_posts($cat_id, $items, TRUE, trim($show_thumb));
        }

        echo $after_widget;
    }

    function update($new_instance, $old_instance) {
        $instance = $old_instance;
        $instance['cat_id'] = strip_tags($new_instance['cat_id']);
        $instance['items'] = strip_tags($new_instance['items']);
        $instance['show_thumb'] = strip_tags($new_instance['show_thumb']);

        return $instance;
    }

    function form($instance) {
        $instance = wp_parse_args( (array) $instance, array( 'cat_id' => '', 'items' => '', 'show_thumb' => '') );
        $cat_id = strip_tags($instance['cat_id']);
        $items = strip_tags($instance['items']);
        $show_thumb = strip_tags($instance['show_thumb']);
        
        $categories = get_categories('hide_empty=0&orderby=name');
        $wp_cats = array(
            0        => "Choose a category"
        );
        foreach ($categories as $category_list ) {
            $wp_cats[$category_list->cat_ID] = $category_list->cat_name;
        }

?>
            
            <p><label for="<?php echo $this->get_field_id('cat_id'); ?>">Category: 
                <select  id="<?php echo $this->get_field_id('cat_id'); ?>" name="<?php echo $this->get_field_name('cat_id'); ?>">
                <?php
                    foreach($wp_cats as $wp_cat_id => $wp_cat)
                    {
                ?>
                        <option value="<?php echo $wp_cat_id; ?>" <?php if(esc_attr($cat_id) == $wp_cat_id) { echo 'selected="selected"'; } ?>><?php echo $wp_cat; ?></option>
                <?php
                    }
                ?>
                </select>
            </label></p>
            
            <p><label for="<?php echo $this->get_field_id('items'); ?>">Items (default 5): <input class="widefat" id="<?php echo $this->get_field_id('items'); ?>" name="<?php echo $this->get_field_name('items'); ?>" type="text" value="<?php echo esc_attr($items); ?>" /></label></p>
            
            <p><label for="<?php echo $this->get_field_id('show_thumb'); ?>">Display Thumbnails: <input class="widefat" id="<?php echo $this->get_field_id('show_thumb'); ?>" name="<?php echo $this->get_field_name('show_thumb'); ?>" type="checkbox" value="1" <?php if(!empty($show_thumb)) { ?>checked<?php } ?> /></label></p>
<?php
    }
}

register_widget('Custom_Cat_Posts');

/**
*	End Category Posts Custom Widgets
**/

?>