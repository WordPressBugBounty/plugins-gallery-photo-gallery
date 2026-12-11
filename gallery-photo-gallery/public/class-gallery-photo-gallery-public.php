<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://ays-pro.com/
 * @since      1.0.0
 *
 * @package    Gallery_Photo_Gallery
 * @subpackage Gallery_Photo_Gallery/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Gallery_Photo_Gallery
 * @subpackage Gallery_Photo_Gallery/public
 * @author     AYS Pro LLC <info@ays-pro.com>
 */
class Gallery_Photo_Gallery_Public {

    /**
     * The ID of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $plugin_name    The ID of this plugin.
     */
    private $plugin_name;

    /**
     * The version of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $version    The current version of this plugin.
     */
    private $version;
    private $unique_id;

    /**
     * Initialize the class and set its properties.
     *
     * @since    1.0.0
     * @param      string    $plugin_name       The name of the plugin.
     * @param      string    $version    The version of this plugin.
     */
    public function __construct( $plugin_name, $version ) {

        $this->plugin_name = $plugin_name;
        $this->version = $version;
        // $this->settings = new Gallery_Settings_Actions($this->plugin_name);
        add_shortcode( 'gallery_p_gallery', array($this, 'ays_generate_gallery') );
        add_shortcode( 'ays_gallery_cat', array($this, 'ays_generate_gallery_cat_table') );
    }

    /**
     * Register the stylesheets for the public-facing side of the site.
     *
     * @since    1.0.0
     */
    public function enqueue_styles() {

        /**
         * This function is provided for demonstration purposes only.
         *
         * An instance of this class should be passed to the run() function
         * defined in Gallery_Photo_Gallery_Loader as all of the hooks are defined
         * in that particular class.
         *
         * The Gallery_Photo_Gallery_Loader will then create the relationship
         * between the defined hooks and the functions defined in this
         * class.
         */
        wp_enqueue_style( 'gpg-fontawesome', 'https://use.fontawesome.com/releases/v5.4.1/css/all.css', array(), $this->version, 'all');
        wp_enqueue_style( $this->plugin_name . "-lightgallery", plugin_dir_url( __FILE__ ) . 'css/lightgallery.min.css', array(), $this->version, 'all' );
        wp_enqueue_style( $this->plugin_name . "-lg-transitions", plugin_dir_url( __FILE__ ) . 'css/lg-transitions.min.css', array(), $this->version, 'all' );
        wp_enqueue_style( 'jquery.mosaic.min.css', plugin_dir_url( __FILE__ ) . 'css/jquery.mosaic.min.css?v=4', array(), $this->version, 'all' );
        wp_enqueue_style( 'masonry.pkgd.css', plugin_dir_url( __FILE__ ) . 'css/masonry.pkgd.css', array(), $this->version, 'all' );
        wp_enqueue_style( 'animate.css', plugin_dir_url( __FILE__ ) . 'css/animate.css', array(), $this->version, 'all' );
        wp_enqueue_style( $this->plugin_name . '-gallery-dataTable', plugin_dir_url( __FILE__ ) . '/css/gallery-photo-gallery-dataTables.min.css', array(), $this->version, 'all' );
        wp_enqueue_style( $this->plugin_name. '-all-in-table', plugin_dir_url( __FILE__ ) . '/css/gallery-photo-gallery-all-in-table-public.css', array(), $this->version, 'all' );
    }

    /**
     * Register the JavaScript for the public-facing side of the site.
     *
     * @since    1.0.0
     */
    public function enqueue_scripts() {

        /**
         * This function is provided for demonstration purposes only.
         *
         * An instance of this class should be passed to the run() function
         * defined in Gallery_Photo_Gallery_Loader as all of the hooks are defined
         * in that particular class.
         *
         * The Gallery_Photo_Gallery_Loader will then create the relationship
         * between the defined hooks and the functions defined in this
         * class.
         */
        wp_enqueue_script( 'jquery-effects-core' );
        wp_enqueue_script( 'jquery-ui-sortable' );
        // wp_enqueue_media();
        
        wp_enqueue_script( $this->plugin_name.'-imagesloaded.min.js', plugin_dir_url( __FILE__ ) . 'js/imagesloaded.min.js', array( 'jquery' ), $this->version, true );
        wp_enqueue_script( $this->plugin_name.'-picturefill.min.js', plugin_dir_url( __FILE__ ) . 'js/picturefill.min.js', array( 'jquery' ), $this->version, true );
        wp_enqueue_script( $this->plugin_name.'-lightgallery-all.min.js', plugin_dir_url( __FILE__ ) . 'js/lightgallery-all.min.js', array( 'jquery' ), $this->version, true );
        wp_enqueue_script( $this->plugin_name.'-jquery.mousewheel.min.js', plugin_dir_url( __FILE__ ) . 'js/jquery.mousewheel.min.js', array( 'jquery' ), $this->version, true );
        wp_enqueue_script( $this->plugin_name.'-jquery.mosaic.min.js', plugin_dir_url( __FILE__ ) . 'js/jquery.mosaic.min.js', array( 'jquery' ), $this->version, true );
        wp_enqueue_script( $this->plugin_name.'-masonry.pkgd.min.js', plugin_dir_url( __FILE__ ) . 'js/masonry.pkgd.min.js', array( 'jquery' ), $this->version, true );
        wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/gallery-photo-gallery-public.js', array( 'jquery' ), $this->version, true );
        wp_enqueue_script( $this->plugin_name . '-gallery-dataTable', plugin_dir_url( __FILE__ ) . '/js/gallery-photo-gallery-datatable.min.js', array('jquery'), $this->version, true);
        wp_localize_script( $this->plugin_name . '-gallery-dataTable', 'galleryLangDataTableObj', array(
            "sEmptyTable"           => __( "No data available in table", 'gallery-photo-gallery' ),
            "sInfo"                 => __( "Showing _START_ to _END_ of _TOTAL_ entries", 'gallery-photo-gallery' ),
            "sInfoEmpty"            => __( "Showing 0 to 0 of 0 entries", 'gallery-photo-gallery' ),
            "sInfoFiltered"         => __( "(filtered from _MAX_ total entries)", 'gallery-photo-gallery' ),
            "sLengthMenu"           => __( "Show _MENU_ entries", 'gallery-photo-gallery' ),
            "sLoadingRecords"       => __( "Loading...", 'gallery-photo-gallery' ),
            "sProcessing"           => __( "Processing...", 'gallery-photo-gallery' ),
            "sSearch"               => __( "Search:", 'gallery-photo-gallery' ),
            "sZeroRecords"          => __( "No matching records found", 'gallery-photo-gallery' ),
            "sFirst"                => __( "First", 'gallery-photo-gallery' ),
            "sLast"                 => __( "Last", 'gallery-photo-gallery' ),
            "sNext"                 => __( "Next", 'gallery-photo-gallery' ),
            "sPrevious"             => __( "Previous", 'gallery-photo-gallery' ),
            "sSortAscending"        => __( ": activate to sort column ascending", 'gallery-photo-gallery' ),
            "sSortDescending"       => __( ": activate to sort column descending", 'gallery-photo-gallery' ),
        ) );

    }

    public function enqueue_styles_early(){

        $settings_options = Gallery_Settings_Actions::ays_get_setting('options');
        if($settings_options){
            $settings_options = json_decode(stripcslashes($settings_options), true);
        }else{
            $settings_options = array();
        }

        // General CSS File
        $settings_options['gpg_exclude_general_css'] = isset($settings_options['gpg_exclude_general_css']) ? esc_attr( $settings_options['gpg_exclude_general_css'] ) : 'off';
        $gpg_exclude_general_css = (isset($settings_options['gpg_exclude_general_css']) && esc_attr( $settings_options['gpg_exclude_general_css'] ) == "on") ? true : false;

        if ( ! $gpg_exclude_general_css ) {
            wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/gallery-photo-gallery-public.css', array(), $this->version, 'all' );
        }else {
            if ( ! is_front_page() ) {
                wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/gallery-photo-gallery-public.css', array(), $this->version, 'all' );
            }
        }
        
        wp_enqueue_script('jquery');
    }
    
    public function ays_initialize_gallery_shortcode(){
    }
    
    public function ays_generate_gallery( $attr ){
        ob_start();

        $this->enqueue_styles();
        $this->enqueue_scripts();

        echo $this->ays_show_gallery( $attr );

        return str_replace(array("\r\n", "\n", "\r"), '', ob_get_clean());
    }

    public function ays_show_gallery( $attr ){
        
        global $wpdb;
        $id = ( isset($attr['id']) ) ? absint( intval( $attr['id'] ) ) : null;
        $gallery = $this->ays_get_gallery_by_id($id);

        if (isset($gallery['published']) && intval($gallery['published']) === 0) {
            return '';
        }
        
        if(!$gallery){
            return "[gallery_p_gallery id='".$id."']";
        }
        
        /*
         * Gallery global settings
         */
        $gallery_options = json_decode($gallery['options'],true);
        $gal_lightbox_options = json_decode($gallery['lightbox_options'],true);
        
        $images_loading = ($gallery_options['images_loading'] == '' || $gallery_options['images_loading'] == false) ? 'all_loaded' : $gallery_options['images_loading'];
        $gallery_options['gallery_loader']  = (!isset($gallery_options['gallery_loader'])) ? "flower" : $gallery_options['gallery_loader'];
        $ays_gallery_loader = (isset($gallery_options['gallery_loader']) && $gallery_options['gallery_loader'] == 'default') ? "flower" : $gallery_options['gallery_loader'];

        // Custom Text
        $gallery_loader_text_value = (isset($gallery_options['gallery_loader_text_value']) && $gallery_options['gallery_loader_text_value'] != '') ? stripslashes($gallery_options['gallery_loader_text_value']) : '';

         // Custom Gif
        $gallery_loader_custom_gif = (isset($gallery_options['gallery_loader_custom_gif']) && $gallery_options['gallery_loader_custom_gif'] != '') ? stripslashes($gallery_options['gallery_loader_custom_gif']) : '';

        // Gallery loader custom gif width
        $gallery_loader_custom_gif_width = (isset($gallery_options['gallery_loader_custom_gif_width']) && $gallery_options['gallery_loader_custom_gif_width'] != '') ? absint( intval( $gallery_options['gallery_loader_custom_gif_width'] ) ) : 100;

        $gallery_loader_custom_gif_width_css = '';
        if ( $gallery_loader_custom_gif_width != '' ) {
            $gallery_loader_custom_gif_width_css = 'width: '. $gallery_loader_custom_gif_width .'px; height: auto; max-width: 100%;';
        }

        $ays_images_border = (!isset($gallery_options['images_border']) ||
                            $gallery_options['images_border'] == false) ? '' : $gallery_options['images_border'];

        // Enable Gallery Border width
        $ays_images_border_width    = (!isset($gallery_options['images_border_width']) ||
                                        $gallery_options['images_border_width'] == false) ? '1' : $gallery_options['images_border_width'];

        // Enable Gallery Border width Mobile
        $gallery_options['enable_images_border_width_mobile'] = ( isset( $gallery_options['enable_images_border_width_mobile'] ) && $gallery_options['enable_images_border_width_mobile'] == 'off') ? false : true;
        
        // Gallery Border width Mobile
        if ( $gallery_options['enable_images_border_width_mobile'] ) {
            $ays_images_border_width_mobile = ( isset( $gallery_options['images_border_width_mobile'] ) && $gallery_options['images_border_width_mobile'] != '' ) ?  stripslashes( esc_attr( $gallery_options['images_border_width_mobile'] ) ) : $ays_images_border_width;
        } else {
            $ays_images_border_width_mobile = $ays_images_border_width;
        }

        // Gallery Border style Mobile
        $ays_images_border_style    = (!isset($gallery_options['images_border_style']) ||
                                        $gallery_options['images_border_style'] == false) ? 'solid' : $gallery_options['images_border_style'];

        // Enable Gallery Border style Mobile
        $gallery_options['enable_images_border_style_mobile'] = ( isset( $gallery_options['enable_images_border_style_mobile'] ) && $gallery_options['enable_images_border_style_mobile'] == 'off') ? false : true;
        
        // Gallery Border style Mobile
        if ( $gallery_options['enable_images_border_style_mobile'] ) {
            $ays_images_border_style_mobile = ( isset( $gallery_options['images_border_style_mobile'] ) && $gallery_options['images_border_style_mobile'] != '' ) ?  stripslashes( esc_attr( $gallery_options['images_border_style_mobile'] ) ) : $ays_images_border_style;
        } else {
            $ays_images_border_style_mobile = $ays_images_border_style;
        }

         // Gallery Border color
        $ays_images_border_color    = (!isset($gallery_options['images_border_color']) ||
                                        $gallery_options['images_border_color'] == false) ? '#000' : $gallery_options['images_border_color'];

         // Enable Gallery Border color Mobile
        $gallery_options['enable_images_border_color_mobile'] = ( isset( $gallery_options['enable_images_border_color_mobile'] ) && $gallery_options['enable_images_border_color_mobile'] == 'off') ? false : true;
        
        // Gallery Border color Mobile
        if ( $gallery_options['enable_images_border_color_mobile'] ) {
            $ays_images_border_color_mobile = ( isset( $gallery_options['images_border_color_mobile'] ) && $gallery_options['images_border_color_mobile'] != '' ) ?  stripslashes( esc_attr( $gallery_options['images_border_color_mobile'] ) ) : $ays_images_border_color;
        } else {
            $ays_images_border_color_mobile = $ays_images_border_color;
        }

        $ays_images_hover_effect = (!isset($gallery_options['images_hover_effect']) || 
                                    $gallery_options['images_hover_effect'] == '' ||
                                    $gallery_options['images_hover_effect'] == null) ? 'simple' : $gallery_options['images_hover_effect'];
        $ays_images_hover_dir_aware = (!isset($gallery_options['hover_dir_aware']) ||
                                      $gallery_options['hover_dir_aware'] == null ||
                                      $gallery_options['hover_dir_aware'] == "") ? "slide" : $gallery_options['hover_dir_aware'];        
        $images_distance = (isset($gallery_options['images_distance']) && $gallery_options['images_distance'] != '') ? absint( intval( $gallery_options['images_distance'] ) ) : '5';

        // Lightbox Counter
        $ays_gpg_lightbox_counter = (!isset($gal_lightbox_options['lightbox_counter']) ||
                                    $gal_lightbox_options['lightbox_counter'] == false) ? "true" : $gal_lightbox_options['lightbox_counter'];
        // Enable Lightbox Counter Mobile
        $gal_lightbox_options['enable_lightbox_counter_mobile'] = ( isset( $gal_lightbox_options['enable_lightbox_counter_mobile'] ) && $gal_lightbox_options['enable_lightbox_counter_mobile'] == 'off') ? false : true;
        
        // Lightbox Counter Mobile
        if ( $gal_lightbox_options['enable_lightbox_counter_mobile'] ) {
            $ays_gpg_lightbox_counter_mobile = ( isset( $gal_lightbox_options['lightbox_counter_mobile'] ) && $gal_lightbox_options['lightbox_counter_mobile'] != '' ) ?  stripslashes( esc_attr( $gal_lightbox_options['lightbox_counter_mobile'] ) ) : $ays_gpg_lightbox_counter;
        } else {
            $ays_gpg_lightbox_counter_mobile = $ays_gpg_lightbox_counter;
        }

        $ays_gpg_lightbox_autoplay = (!isset($gal_lightbox_options['lightbox_autoplay']) ||
                                    $gal_lightbox_options['lightbox_autoplay'] == false) ? "true" : $gal_lightbox_options['lightbox_autoplay'];

        // Gallery lightbox pause
        $ays_gpg_lightbox_pause  = (!isset($gal_lightbox_options['lb_pause']) ||
                                    $gal_lightbox_options['lb_pause'] == '') ? "5000" : $gal_lightbox_options['lb_pause'];
        
        // Gallery lightbox pause Mobile
        if ( isset( $gal_lightbox_options['enable_lb_pause_mobile'] ) && $gal_lightbox_options['enable_lb_pause_mobile'] ) {
            $ays_gpg_lightbox_pause_mobile = ( isset( $gal_lightbox_options['lb_pause_mobile'] ) && $gal_lightbox_options['lb_pause_mobile'] != '' ) ?  stripslashes( esc_attr( $gal_lightbox_options['lb_pause_mobile'] ) ) : $ays_gpg_lightbox_pause;
        } else {
            $ays_gpg_lightbox_pause_mobile = $ays_gpg_lightbox_pause;
        }

        $ays_gpg_lg_keypress                = (!isset($gal_lightbox_options["lb_keypress"])) ? "true" : $gal_lightbox_options["lb_keypress"];
        $ays_gpg_lg_esckey                  = (!isset($gal_lightbox_options["lb_esckey"])) ? "true" : $gal_lightbox_options["lb_esckey"];
        $ays_gpg_hide_progress_line = (!isset($gal_lightbox_options["hide_progress_line"])) ? "true" : $gal_lightbox_options["hide_progress_line"];

        // Gallery Progress Line Color Mobile
        $ays_gpg_progress_line_color = isset($gal_lightbox_options['progress_line_color']) ? esc_attr(stripslashes($gal_lightbox_options['progress_line_color'])) : '#a90707';

        // Enable Gallery Progress Line Color Mobile
        $gal_lightbox_options['enable_progress_line_color_mobile'] = ( isset( $gal_lightbox_options['enable_progress_line_color_mobile'] ) && $gal_lightbox_options['enable_progress_line_color_mobile'] == 'off') ? false : true;
        
        // Gallery Progress Line Color Mobile
        if ( $gal_lightbox_options['enable_progress_line_color_mobile'] ) {
            $ays_gpg_progress_line_color_mobile = ( isset( $gal_lightbox_options['progress_line_color_mobile'] ) && $gal_lightbox_options['progress_line_color_mobile'] != '' ) ?  stripslashes( esc_attr( $gal_lightbox_options['progress_line_color_mobile'] ) ) : $ays_gpg_progress_line_color;
        } else {
            $ays_gpg_progress_line_color_mobile = $ays_gpg_progress_line_color;
        }        

        $images_hover_zoom = (!isset($gallery_options['hover_zoom']) ||
                              $gallery_options['hover_zoom'] == '' ||
                              $gallery_options['hover_zoom'] == false) ? 'no' : $gallery_options['hover_zoom'];
        //Hover zoom animation Speed
        $hover_zoom_animation_speed = (isset($gallery_options['hover_zoom_animation_speed']) && $gallery_options['hover_zoom_animation_speed'] !== '') ? abs($gallery_options['hover_zoom_animation_speed']) : 0.5;
        $images_loading = ($gallery_options['images_loading'] == '' || $gallery_options['images_loading'] == false) ? 'all_loaded' : $gallery_options['images_loading'];

        $gallery_options['enable_light_box'] = isset($gallery_options['enable_light_box']) ? $gallery_options['enable_light_box'] : "off";

        $gallery_options['enable_search_img'] = isset($gallery_options['enable_search_img']) ? $gallery_options['enable_search_img'] : "off";

        $enable_search_img  = (isset($gallery_options['enable_search_img']) && $gallery_options['enable_search_img'] == 'on' ) ? true : false;

        if ( isset( $gallery_options['enable_search_img_mobile'] ) ) {
            $enable_search_img_mobile  = ( isset( $gallery_options['enable_search_img_mobile'] ) && $gallery_options['enable_search_img_mobile'] == 'on' ) ? true : false;
        } else {
            $enable_search_img_mobile = $enable_search_img;
        }

        $disable_lightbox = (isset($gallery_options['enable_light_box']) && $gallery_options['enable_light_box'] == "off" || $gallery_options['enable_light_box'] == "") ? true : false;
        $hover_effect = (!isset($gallery_options['hover_effect']) || $gallery_options['hover_effect'] == null) ? "fadeIn" : $gallery_options['hover_effect'];
        $img_load_effect = (!isset($gallery_options['img_load_effect']) || $gallery_options['img_load_effect'] == null) ? "fadeIn" : $gallery_options['img_load_effect'];

        $gpg_resp_width     = isset($gallery_options['resp_width']) && $gallery_options['resp_width'] == "on" ? true :false;

        $redircet_url_tab   = (isset($gallery_options['redirect_url_tab']) && $gallery_options['redirect_url_tab'] != '') ? $gallery_options['redirect_url_tab'] : "_blank";

        $gpg_height_width_ratio = isset($gallery_options['height_width_ratio']) && !empty($gallery_options['height_width_ratio']) ? wp_unslash(sanitize_text_field($gallery_options['height_width_ratio'])) : 1;        
        $resp_width_ratio = $gpg_resp_width ? $gpg_height_width_ratio : 1;        

        /*
         * Gallery image settings
         */
        $columns            = (!isset($gallery_options['columns_count'])) ? 3 : $gallery_options['columns_count'];
        $columns_mobile     = (!isset($gallery_options['columns_count_mobile'])) ? 1 : $gallery_options['columns_count_mobile'];
        $view               = $gallery_options['view_type'];
        $images             = explode( "***", $gallery["images"]        );
        $image_titles       = explode( "***", $gallery["images_titles"] );
        $image_descs        = explode( "***", $gallery["images_descs"]  );
        $image_alts         = explode( "***", $gallery["images_alts"]   );
        $image_urls         = explode( "***", $gallery["images_urls"]   );
        // $images_categories  = explode( "***", $gallery["categories_id"] );
        if($columns == null || $columns == 0){
            $columns = 3;
        }
        if($columns_mobile == null || $columns_mobile == 0){
            $columns_mobile = 1;
        }
        if($images_hover_zoom == "yes"){
            $hover_zoom_In = "$(this).find('img').css({'transform': 'scale(1.15)', 'transition': '.5s ease-in-out', 'transition-duration':'". $hover_zoom_animation_speed ."s'});";
            $hover_zoom_Out = "$(this).find('img').css({'transform': 'scale(1)', 'transition': '.5s ease-in-out', 'transition-duration':'". $hover_zoom_animation_speed ."s'});";
        }else{
            $hover_zoom_In = "";
            $hover_zoom_Out = "";
        }
        $gallery_view_class_for_filter = "";
        switch($view){
            case 'grid':
                $gallery_item_class = ".ays_gallery_container_".$id." div.ays_grid_column_".$id;
                $gallery_view_selector = "#ays_grid_row_".$id;
                $gallery_view_class_for_filter = "ays_grid_row";
                $gallery_lightbox_selector = "ays_grid_column_".$id;

                $column_width = 100 / $columns;
                $column_width_mobile = 100 / $columns_mobile;
                break;
            case 'mosaic':                        
                $gallery_item_class = ".ays_gallery_container_".$id." .ays_mosaic_column_item_".$id;
                $gallery_view_selector = "#ays_mosaic_".$id;
                $gallery_lightbox_selector = "ays_mosaic_column_item_".$id;
                $column_width = 100 / $columns;
                $column_width_mobile = 100 / $columns_mobile;
                break;
            case 'masonry':                        
                $gallery_item_class = ".ays_gallery_container_".$id." .ays_masonry_item_".$id;
                $gallery_view_selector = "#ays_masonry_grid_".$id;
                $gallery_lightbox_selector = "ays_masonry_item_".$id;
                $column_width = 100 / $columns;
                $column_width_mobile = 100 / $columns_mobile;
                break;
            default:
                $gallery_item_class = ".ays_gallery_container_".$id." div.ays_grid_column_".$id;
                $gallery_view_selector = "#ays_grid_row_".$id;
                $gallery_lightbox_selector = "ays_grid_column_".$id;

                $column_width = 100 / $columns;
                $column_width_mobile = 100 / $columns_mobile;
                break;
        }
        $hover_effect__simple_js = "";
        $ays_hover_dir_aware_js = "";
        if($ays_images_hover_effect == "simple"){
            
            // Attention seeker animations don't have "Out" versions, so use fadeOut for exit
            $attention_seekers = array('tada', 'rubberBand', 'pulse', 'shake', 'swing', 'wobble', 'jello');
            if(in_array($hover_effect, $attention_seekers)){
                $hover_out_effect = 'fadeOut';
            } else {
                $hover_out_effect = str_replace("In", "Out", $hover_effect);
            }
            
            $hover_effect__simple_js = "$(document).find('$gallery_item_class').hover(function(){
                                            $(this).find('.ays_hover_mask').css('animation-name', '".$hover_effect."');
                                            $(this).find('.ays_hover_mask').css('animation-duration', '.5s');
                                            $(this).find('.ays_hover_mask').css('opacity', '1');"
                                            . $hover_zoom_In ."
                                        }, 
                                        function(){
                                            $(this).find('.ays_hover_mask').css('animation-name', '".$hover_out_effect."');
                                            $(this).find('.ays_hover_mask').css('animation-duration', '.5s');
                                            $(this).find('.ays_hover_mask').css('opacity', '0');
                                            $hover_zoom_Out
                                        });";
        }elseif($ays_images_hover_effect == "dir_aware"){
            $ays_hover_dir_aware_js = "";
            
            if($ays_images_hover_dir_aware == "slide"){
                $ays_hover_dir_aware_js .= "
                $(document).find('$gallery_item_class').hover(function(e){
                                var ays_x = e.pageX - this.offsetLeft;
                                var ays_y = e.pageY - this.offsetTop;
                                var ays_edge = ays_closestEdge(ays_x,ays_y,this.clientWidth, this.clientHeight);
                                var ays_overlay = $(this).find('.ays_hover_mask');
                                var ays_hover_dir = ays_getDirectionKey(e, e.currentTarget);
                                switch(ays_edge) {
                                     case 'top':
                                        ays_overlay.css('display', 'flex');
                                        ays_overlay.css('animation', 'slideInDown .3s');$hover_zoom_In
                                     break;
                                     case 'right':
                                        ays_overlay.css('display', 'flex');
                                        ays_overlay.css('animation', 'slideInRight .3s');$hover_zoom_In
                                     break;
                                     case 'bottom':
                                        ays_overlay.css('display', 'flex');
                                        ays_overlay.css('animation', 'slideInUp .3s');$hover_zoom_In
                                     break;
                                     case 'left':
                                        ays_overlay.css('display', 'flex');
                                        ays_overlay.css('animation', 'slideInLeft .3s');$hover_zoom_In
                                     break;
                                }
                            },
                           function(e){
                                var ays_x = e.pageX - this.offsetLeft;
                                var ays_y = e.pageY - this.offsetTop;
                                var ays_edge = ays_closestEdge(ays_x,ays_y,this.clientWidth, this.clientHeight);
                                var ays_overlay = $(this).find('.ays_hover_mask');
                                var ays_hover_dir = ays_getDirectionKey(e, e.currentTarget);
                                    switch(ays_edge) {
                                 case 'top':
                                    ays_overlay.css('animation', 'slideOutUp .3s');$hover_zoom_Out
                                    setTimeout( function(){ ays_overlay.css('display', 'none');}, 250);
                                 break;
                                 case 'right':
                                    ays_overlay.css('animation', 'slideOutRight .3s');$hover_zoom_Out
                                    setTimeout( function(){ ays_overlay.css('display', 'none');}, 250);
                                 break;
                                 case 'bottom':
                                    ays_overlay.css('animation', 'slideOutDown .3s');$hover_zoom_Out
                                    setTimeout( function(){ ays_overlay.css('display', 'none');}, 250);
                                 break;
                                 case 'left':
                                    ays_overlay.css('animation', 'slideOutLeft .3s');$hover_zoom_Out
                                    setTimeout( function(){ ays_overlay.css('display', 'none'); }, 250);
                                 break;
                            }
                        });";
            }elseif($ays_images_hover_dir_aware == "rotate3d"){
                $ays_hover_dir_aware_js .= "
                            $(document).find('$gallery_item_class').hover(function(e){
                                var ays_x = e.pageX - this.offsetLeft;
                                var ays_y = e.pageY - this.offsetTop;
                                var ays_edge = ays_closestEdge(ays_x,ays_y,this.clientWidth, this.clientHeight);
                                var ays_overlay = $(this).find('div.ays_hover_mask');
                                var ays_hover_dir = ays_getDirectionKey(e, e.currentTarget);
                                        switch(ays_edge) {
                                     case 'top':
                                        ays_overlay.css('display', 'flex');
                                        ays_overlay.attr('class', 'ays_hover_mask animated in-top');$hover_zoom_In
                                     break;
                                     case 'right':
                                        ays_overlay.css('display', 'flex');
                                        ays_overlay.attr('class', 'ays_hover_mask animated in-right');$hover_zoom_In
                                     break;
                                     case 'bottom':
                                        ays_overlay.css('display', 'flex');
                                        ays_overlay.attr('class', 'ays_hover_mask animated in-bottom');$hover_zoom_In
                                     break;
                                     case 'left':
                                        ays_overlay.css('display', 'flex');
                                        ays_overlay.attr('class', 'ays_hover_mask animated in-left');$hover_zoom_In
                                     break;
                                }

                            },
                           function(e){
                                var ays_x = e.pageX - this.offsetLeft;
                                var ays_y = e.pageY - this.offsetTop;
                                var ays_edge = ays_closestEdge(ays_x,ays_y,this.clientWidth, this.clientHeight);
                                var ays_overlay = $(this).find('div.ays_hover_mask');
                                var ays_hover_dir = ays_getDirectionKey(e, e.currentTarget);
                                    switch(ays_edge) {
                                 case 'top':
                                    ays_overlay.attr('class', 'ays_hover_mask animated out-top');$hover_zoom_Out
                                    setTimeout( function(){ ays_overlay.css('opacity', '0');}, 350);
                                 break;
                                 case 'right':
                                    ays_overlay.attr('class', 'ays_hover_mask animated out-right');$hover_zoom_Out
                                    setTimeout( function(){ ays_overlay.css('opacity', '0');}, 350);
                                 break;
                                 case 'bottom':
                                    ays_overlay.attr('class', 'ays_hover_mask animated out-bottom');$hover_zoom_Out
                                    setTimeout( function(){ ays_overlay.css('opacity', '0');}, 350);
                                 break;
                                 case 'left':
                                    ays_overlay.attr('class', 'ays_hover_mask animated out-left');$hover_zoom_Out
                                    setTimeout( function(){ ays_overlay.css('opacity', '0'); }, 570);
                                 break;
                            }
                        });";
            }
        }

        $ays_images_all_loaded = '';
        if($images_loading == 'all_loaded'){        
            $ays_gal_loader_display = "display: block";
            if ($ays_gallery_loader == 'text') {
                $ays_images_all_loaded = "<div class='gpg_loader_".$id." ays_gpg_loader'>
                    <p class='ays-loader-content'>". $gallery_loader_text_value ."</p>
                </div>";
            }elseif ($ays_gallery_loader == 'custom_gif') {
                if ($gallery_loader_custom_gif != '') {
                    $ays_images_all_loaded = "<div class='gpg_loader_".$id." ays_gpg_loader'>
                        <img src='". $gallery_loader_custom_gif ."' style='". $gallery_loader_custom_gif_width_css ."'>
                        </div>";
                }else{
                    $ays_images_all_loaded = "<div class='gpg_loader_".$id." ays_gpg_loader'>
                        <img src='".AYS_GPG_PUBLIC_URL."images/flower.svg'>
                    </div>";
                }
            }else{
                $ays_images_all_loaded = "<div class='gpg_loader_".$id." ays_gpg_loader'>
                        <img src='".AYS_GPG_PUBLIC_URL."images/$ays_gallery_loader.svg'>
                    </div>";
            }
            $ays_gal_loader_class = ".gpg_loader_".$id."";
        }else{
            $ays_images_all_loaded = '';
            $ays_gal_loader_display = "display: none";
        }

        if($disable_lightbox){
            $cat_show_lightbox = "$(document).find('.gpgFilteredContainer').lightGallery(gpgFilterLightboxOptions);";
            $srch_show_lightbox = "$(document).find('".$gallery_view_selector."').lightGallery(gpgSearchLightboxOptions);";
        }else{
             $cat_show_lightbox = "";
             $srch_show_lightbox = "";
        }
        
        if($images_loading == 'current_loaded'){
            $ays_gpg_lazy_load = "
            var this_image_load_counter = 0;
            $(document).find('.ays_gallery_container_".$id." .$gallery_lightbox_selector > img').each(function(e, img){
                var this_image = $(this);
                this_image.attr('src', aysGalleryImages_".$id."[e]);
                if(img.complete){
                    this_image.parent().find('.ays_image_loading_div').css({
                        'opacity': '1',
                        'animation-name': 'fadeOutDown',
                        'animation-duration': '1.2s',
                    });
                    setTimeout(function(){
                        this_image.parent().find('.ays_image_loading_div').css({
                            'display': 'none'
                        });                                  
                        this_image.parent().find('div.ays_hover_mask').css({
                            'display': 'flex'
                        });
                        this_image.css({
                            'opacity': '1',
                            'display': 'block',
                            'animation': '".$img_load_effect." .5s',
                            'z-index': 10000,
                        });
                        if(e === this_image_load_counter){
                            setTimeout(function(){
                                $(document).find('.ays_gallery_container_".$id." .mosaic_".$id."').Mosaic({
                                    innerGap: {$images_distance},
                                    refitOnResize: true,
                                    showTailWhenNotEnoughItemsForEvenOneRow: true,
                                    maxRowHeight: 250,
                                    maxRowHeightPolicy: 'tail'
                                });
                                aysgrid_".$id.".masonry('layout');
                                $(window).trigger('resize');
                            },400);
                        }
                        this_image_load_counter++;
                    }, 500);
                
                    if(e === this_image_load_counter){
                        setTimeout(function(){
                            $(document).find('.ays_gallery_container_".$id." .mosaic_".$id."').Mosaic({
                                innerGap: {$images_distance},
                                refitOnResize: true,
                                showTailWhenNotEnoughItemsForEvenOneRow: true,
                                maxRowHeight: 250,
                                maxRowHeightPolicy: 'tail'
                            });
                            aysgrid_".$id.".masonry('layout');
                            $(window).trigger('resize');
                        },400);
                    }
                }else{                        
                    img.onload = function(){
                        this_image.parent().find('.ays_image_loading_div').css({
                            'opacity': '1',
                            'animation-name': 'fadeOutDown',
                            'animation-duration': '1.2s',
                        });
                        setTimeout(function(){
                            this_image.parent().find('.ays_image_loading_div').css({
                                'display': 'none'
                            });                                  
                            this_image.parent().find('div.ays_hover_mask').css({
                                'display': 'flex'
                            });
                            this_image.css({
                                'opacity': '1',
                                'display': 'block',
                                'animation': '".$img_load_effect." .5s',
                                'z-index': 10000,
                            });
                            if(e === this_image_load_counter){
                                setTimeout(function(){
                                    $(document).find('.ays_gallery_container_".$id." .mosaic_".$id."').Mosaic({
                                        innerGap: {$images_distance},
                                        refitOnResize: true,
                                        showTailWhenNotEnoughItemsForEvenOneRow: true,
                                        maxRowHeight: 250,
                                        maxRowHeightPolicy: 'tail'
                                    });
                                    aysgrid_".$id.".masonry('layout');
                                    $(window).trigger('resize');
                                    var ays_gallery_containers = $(document).find('.ays_gallery_container_".$id."');
                                    ays_gallery_containers.css({
                                       position: 'static'
                                    });
                                    ays_gallery_containers.parents().each(function(){
                                        if($(this).css('position') == 'relative'){
                                            $(this).css({
                                                position: 'static'
                                            });
                                        }
                                    });
                                },400);
                                setTimeout(function(){
                                    $(document).find('.ays_gallery_container_".$id." .mosaic_".$id."').Mosaic({
                                        innerGap: {$images_distance},
                                        refitOnResize: true,
                                        showTailWhenNotEnoughItemsForEvenOneRow: true,
                                        maxRowHeight: 250,
                                        maxRowHeightPolicy: 'tail'
                                    });
                                    $(window).trigger('resize');
                                },2000);
                            }
                            this_image_load_counter++;
                        }, 400);
                
                    }
                }
            });";
            $ays_gpg_container_display_none_js = "";
            $ays_gpg_container_display_block_js = "";
            $ays_gpg_container_error_message_js = "";
            $ays_gal_loader_display_js = "";
            $ays_gal_loader_none_js = "";
            $ays_gpg_container_css = "display: block;";
            $ays_images_lazy_loader_css = ".ays_gallery_container_".$id." .ays_image_loading_div {
                                                display: flex;
                                            }";
            $ays_gpg_lazy_load_masonry = "aysgrid.masonry('layout');";
            $ays_gpg_lazy_load_mosaic = "$(document).find('.ays_gallery_container_".$id." .mosaic_".$id."').Mosaic({
                                            innerGap: {$images_distance},
                                            refitOnResize: true,
                                            showTailWhenNotEnoughItemsForEvenOneRow: true,
                                            maxRowHeight: 250,
                                            maxRowHeightPolicy: 'tail'
                                        });";
            $ays_gpg_lazy_load_mosaic_css = ".ays_mosaic_column_item_".$id." a>img {
                                                opacity: 0;
                                             }
                                             .ays_mosaic_column_item_".$id." a div.ays_hover_mask {
                                                display: none;
                                             }";
        }else{        
            $ays_gpg_lazy_load = '';
            $ays_gpg_container_display_none_js = "$(document).find('.ays_gallery_container_".$id."').css({'display': 'none'});";
            
            $ays_gal_loader_display_js = "$(document).find('".$ays_gal_loader_class."').css({'display': 'flex', 'animation-name': 'fadeIn'});";
            $ays_gal_loader_none_js = "$(document).find('".$ays_gal_loader_class."').css({'display': 'none', 'animation-name': 'fadeOut'});";
            $ays_gpg_container_display_block_js = "$(document).find('.ays_gallery_container_".$id."').css({'display': 'block', 'animation-name': 'fadeIn'});";
            $ays_gpg_container_error_message_js = "$(document).find('.ays_gallery_container_".$id."').prepend(errorImage);";
            $ays_gpg_container_css = "display: none;";
            $ays_images_lazy_loader_css = ".ays_gallery_container_".$id." .ays_image_loading_div {
                                                display: none;
                                            }";
            $ays_gpg_lazy_load_masonry = "";
            $ays_gpg_lazy_load_mosaic = "";
            $ays_gpg_lazy_load_mosaic_css = "";
        }        
        $gallery_view = $ays_images_all_loaded;

        $gallery_view .= "<script>
                (function($){
                    'use strict';
                    $(document).ready(function(){
                       var ays_gallery_containers = document.getElementsByClassName('ays_gallery_container_".$id."');
                       var ays_gallery_container_".$id.";
                       for(var ays_i = 0; ays_i < ays_gallery_containers.length; ays_i++){
                           do{
                                ays_gallery_container_".$id." = ays_gallery_containers[ays_i].parentElement.parentElement;
                            }
                            while(ays_gallery_container_".$id.".style.position === 'relative');
                            ays_gallery_container_".$id.".style.position = 'static';
                        }

                        var lightboxPause = $ays_gpg_lightbox_pause;
                        var lightboxCounter = $ays_gpg_lightbox_counter;
                        if (window.matchMedia('(max-width: 768px)').matches) {
                            lightboxPause = $ays_gpg_lightbox_pause_mobile;
                            lightboxCounter = $ays_gpg_lightbox_counter_mobile;
                        }
                        
                        var gpgFilterLightboxOptions = {
                            selector: '.$gallery_lightbox_selector',
                            share: false,
                            hash: false,
                            addClass:'ays_gpg_lightbox_".$id."',
                            fullScreen: false,
                            autoplay: false,
                            pause: lightboxPause,
                            progressBar:$ays_gpg_hide_progress_line,
                            mousewheel: false,
                            keyPress: false,
                            actualSize: false,
                            pager: false,
                            download: false,
                            autoplayControls: $ays_gpg_lightbox_autoplay,
                            counter: lightboxCounter,
                            showThumbByDefault: false,
                            getCaptionFromTitleOrAlt: false,
                            subHtmlSelectorRelative: true
                        };                        

                        $(document).on('click', '.ays_gpg_category_filter', function(e) {
                            var ays_cat = $(this).data('cat');
                             $(document).find('.ays_gpg_category_filter').each(function(){
                                $(this).removeClass('active');
                            });
                            $(this).addClass('active');
                            var ays_img_cat = document.getElementsByClassName('ays_grid_column_".$id."');
                            var galContainer = $(this).parents('.ays_gallery_container_".$id."');
                            var anim_effect = galContainer.find('.ays_gallery_filter_cat').attr('data-anim');
                            galContainer.find('.gpgFilteredContainer').remove();

                            var mainGallery = galContainer.find('.ays_grid_row');
                            if(ays_cat == 'all'){
                                mainGallery.css('animation-name', anim_effect);
                                mainGallery.css('animation-duration', '.5s');
                                mainGallery.find('.ays_grid_column_".$id."').hide();
                                mainGallery.removeClass('ays_gpg_display_none');
                                mainGallery.find('.ays_grid_column_".$id."').fadeIn(400);
                                mainGallery.attr('id','ays_grid_row_".$id."');
                            }else{
                                var filterElements = mainGallery.find('[data-cat*=\"'+ays_cat+'\"]');
                                var filterContainer = $('<div class=\"gpgFilteredContainer ".$gallery_view_class_for_filter."\" id=\"ays_grid_row_".$id."\"></div>');
                                filterElements.each(function(){
                                    var fclone = $(this).clone();
                                    fclone.hide();
                                    filterContainer.append(fclone);
                                });
                                galContainer.append(filterContainer);
                                galContainer.find('.gpgFilteredContainer').css('animation-name', anim_effect);
                                galContainer.find('.gpgFilteredContainer').css('animation-duration', '.5s');
                                galContainer.find('.ays_grid_column_".$id."').fadeIn(400);
                                mainGallery.addClass('ays_gpg_display_none');
                                mainGallery.removeAttr('id');
                                ". $cat_show_lightbox ."
                                ". $hover_effect__simple_js ."
                                ". $ays_hover_dir_aware_js ."
                                
                            }

                            $(document).find('.".$gallery_lightbox_selector." div.ays_hover_mask').find('.ays_image_url').on('click', function(e){
                                setTimeout(function(){
                                    $(document).find('.lg-close.lg-icon').trigger('click');
                                },450);
                                window.open($(this).attr('data-url'),'".$redircet_url_tab."');
                            });
                            
                        });                        
                    });
                })(jQuery);
        </script>
        <style>
            
            $ays_images_lazy_loader_css
            
            .ays_gallery_container_".$id." {
                $ays_gpg_container_css
            }
            $ays_gpg_lazy_load_mosaic_css
            .gpg_gal_loader_".$id."  {
                $ays_gal_loader_display;
                justify-content: center;
                align-items: center;
                animation-duration: .5s;
                transition: .5s ease-in-out;
                margin-bottom: 20px;
                width: 50px;
                height: 50px;
                margin: auto !important;
            }
            .gpg_loader_".$id." {
                $ays_gal_loader_display;
            }
            .ays_gpg_lightbox_".$id." .lg-progress-bar .lg-progress {
                background-color: ".$ays_gpg_progress_line_color.";
            }

            @media screen and (max-width: 768px){
                .ays_gpg_lightbox_".$id." .lg-progress-bar .lg-progress {
                    background-color: ".$ays_gpg_progress_line_color_mobile.";
                }
            }
            
        </style>";
        if($ays_images_border === "on"){
            $show_images_with_border = "border: ".$ays_images_border_width."px ".$ays_images_border_style." ".$ays_images_border_color.";";

            $show_images_with_border_mobile = "border: ".$ays_images_border_width_mobile."px ".$ays_images_border_style_mobile." ".$ays_images_border_color_mobile." !important;";

            $show_mosaic_border_js = "setTimeout(function(){
                                $(document).find('.ays_gallery_container_".$id." .mosaic_".$id." .ays_mosaic_column_item_".$id."').css('border', '".$ays_images_border_width."px ".$ays_images_border_style." ".$ays_images_border_color."');
                            }, 500);";

            $show_mosaic_border_js_mobile = "setTimeout(function(){
                                $(document).find('.ays_gallery_container_".$id." .mosaic_".$id." .ays_mosaic_column_item_".$id."').css('border', '".$ays_images_border_width_mobile."px ".$ays_images_border_style_mobile." ".$ays_images_border_color_mobile."');
                            }, 500);";
        }else{
            $show_images_with_border = "border: none";
            $show_images_with_border_mobile = "border: none";
            $show_mosaic_border_js = "";
            $show_mosaic_border_js_mobile = "";
        }
        $custom_class = isset($gallery_options['custom_class']) && $gallery_options['custom_class'] != "" ? $gallery_options['custom_class'] : "";
        $gallery_view .= "<div class='ays_gallery_body_".$id." ".$custom_class."'>";
        if($images_loading == 'current_loaded'){
            $gallery_view .= $this->ays_get_gallery_content($gallery, $gallery_options, $gal_lightbox_options, $id);
        }
        
        $responsive_width_height = "";
        if ($gpg_resp_width) {
             if($images_loading == 'all_loaded'){
                $responsive_width_height = "
                $('#ays_grid_row_".$id." img.ays_gallery_image').each(function(){
                        var realWidth = this.width;                    
                        var ratio = parseFloat(".$resp_width_ratio.")*realWidth;                    
                        $('#ays_grid_row_".$id." img.ays_gallery_image').each(function(e) {
                            $(this).height(ratio);
                        });

                    });
               ";
            }elseif($images_loading == 'current_loaded'){
                $responsive_width_height = "
                    $('#ays_grid_row_".$id." img.ays_gallery_image').each(function(){
                        var realWidth = $(this).parents('.ays_grid_column_".$id."').width();                    
                        var ratio = parseFloat(".$resp_width_ratio.") * realWidth;                    
                        $(this).parents('.ays_grid_column_".$id."').height(ratio);
                    });";
            }
        }

        $gallery_view .= "</div>
        <script>
        (function($){";
            if($images_loading == 'all_loaded'){
                $gallery_cont = $this->ays_get_gallery_content($gallery, $gallery_options, $gal_lightbox_options, $id);
                $gallery_cont = addslashes($gallery_cont);
                $gallery_view .= '
                $(document).ready(function(){
                    setTimeout(function(ev){
                        var aysGalleryContent_'.$id.' = $("'.$gallery_cont.'");
                        $(document).find(".ays_gallery_body_'.$id.'").append(aysGalleryContent_'.$id.'); 
                        $( window ).resize(function() {
                            $(document).find(".mosaic_'.$id.'").Mosaic({
                                innerGap: '.$images_distance.',
                                refitOnResize: true,
                                showTailWhenNotEnoughItemsForEvenOneRow: true,
                                maxRowHeight: 250,
                                maxRowHeightPolicy: "tail"
                            });

                            var aysgrid_'.$id.' = $("#ays_masonry_grid_'.$id.'").masonry({  
                                percentPosition: false,
                                itemSelector: ".ays_masonry_grid-item",
                                columnWidth: ".ays_masonry_item_'.$id.'",
                                transitionDuration: ".8s",
                                gutter: '.$images_distance.',
                            });

                            setTimeout(function(){
                                aysgrid_'.$id.'.masonry("layout");
                            }, 400);
                        });
                        '.$hover_effect__simple_js.'
                        '.$ays_hover_dir_aware_js.'
                        $(document).find("'.$gallery_lightbox_selector.'").on("mouseover", function(){
                            if($(this).find(".ays_hover_mask .ays_image_title").length != 0){
                                $(this).find(".ays_hover_mask>div:first-child").css("margin-bottom", "40px");
                            }
                        });
                        $(document).find(".'.$gallery_lightbox_selector.' div.ays_hover_mask").find(".ays_image_url").on("click", function(e){
                            setTimeout(function(){
                                $(document).find(".lg-close.lg-icon").trigger("click");
                            },450);
                            window.open($(this).attr("data-url"),"'.$redircet_url_tab.'");
                        }); 
                        $(document).find(".'.$gallery_lightbox_selector.' div.ays_link_whole_image_url").on("click", function(e){
                            setTimeout(function(){
                                $(document).find(".lg-close.lg-icon").trigger("click");
                            },450);
                            window.open($(this).attr("data-url"),"_blank");
                        });'
                        .$ays_gal_loader_display_js.'
                        var aysgrid_'.$id.' = $("#ays_masonry_grid_'.$id.'").masonry({  
                            percentPosition: false,
                            itemSelector: ".ays_masonry_grid-item",
                            columnWidth: ".ays_masonry_item_'.$id.'",
                            transitionDuration: ".8s",
                            gutter: '.$images_distance.',
                            
                        }); 
                        '.$ays_gpg_lazy_load.'
                        '.$ays_gpg_lazy_load_mosaic.'

                        setTimeout(function(){
                            $(document).find(".ays_gallery_container_'.$id.' .mosaic_'.$id.'").Mosaic({
                                innerGap: '.$images_distance.',
                                refitOnResize: true,
                                showTailWhenNotEnoughItemsForEvenOneRow: true,
                                maxRowHeight: 250,
                                maxRowHeightPolicy: "tail"
                            });
                            aysgrid_'.$id.'.masonry("layout");
                        },300);
                        
                        var lightboxPause = '. $ays_gpg_lightbox_pause .';
                        var lightboxCounter = '. $ays_gpg_lightbox_counter .';
                        if (window.matchMedia("(max-width: 768px)").matches) {
                            lightboxPause = '. $ays_gpg_lightbox_pause_mobile .';
                            lightboxCounter = '. $ays_gpg_lightbox_counter_mobile .';
                        }

                        var gpgSearchLightboxOptions = {
                            selector: ".gpgSearchContainer",
                            share: false,
                            hash: false,
                            addClass:"ays_gpg_lightbox_'.$id.'",
                            fullScreen: false,
                            autoplay: false,
                            pause: lightboxPause,
                            progressBar: '.$ays_gpg_hide_progress_line.',
                            mousewheel: false,
                            keyPress: false,
                            actualSize: false,
                            pager: false,
                            download: false,
                            autoplayControls: '.$ays_gpg_lightbox_autoplay.',
                            counter: lightboxCounter,
                            showThumbByDefault: false,
                            getCaptionFromTitleOrAlt: false,
                            subHtmlSelectorRelative: true
                        };

                        /*AV Search Image*/
                        $(document).on("input", "#inp_search_img_'.$id.'", function(e) {
                            
                            var ays_for_srch_cont = $(document).find("'.$gallery_view_selector.' .'.$gallery_lightbox_selector.'");
                            var this_val = $(this).val().toLowerCase();
                            
                            for(var srch_i = 0; srch_i < ays_for_srch_cont.length; srch_i++){
                                var srch_desc = ays_for_srch_cont.eq(srch_i).data("desc").toLowerCase();
                                var srch_img_div = ays_for_srch_cont.eq(srch_i);
                                srch_img_div.removeClass("gpgSearchContainer");
                                if(srch_desc.indexOf(this_val) == -1){
                                    srch_img_div.fadeOut(400);
                                    setTimeout(function(){
                                        aysgrid_'.$id.'.masonry("layout");
                                    }, 400);
                                }else{
                                    if(this_val == ""){
                                        srch_img_div.removeClass("gpgSearchContainer");
                                    }else{
                                        srch_img_div.addClass("gpgSearchContainer");
                                    }
                                    if($(this).parents("[class^=\"ays_gallery_container\"]").find(".ays_grid_row").length > 0){
                                        if(parseInt(srch_img_div.css("margin-right")) == 0){
                                            srch_img_div.css("margin-right","'.($images_distance/2).'px");
                                        }
                                    }
                                    srch_img_div.fadeIn(400);
                                    setTimeout(function(){
                                        aysgrid_'.$id.'.masonry("layout");
                                    }, 400);
                                }
                            }';
                            if($disable_lightbox){
                                $gallery_view .= '
                                    if(this_val != ""){
                                        $(document).find("'.$gallery_view_selector.'").data("lightGallery").destroy(true);
                                        '.$srch_show_lightbox.'
                                    }else{
                                        var lightboxPause = '. $ays_gpg_lightbox_pause .';
                                        var lightboxCounter = '. $ays_gpg_lightbox_counter .';
                                        if (window.matchMedia("(max-width: 768px)").matches) {
                                            lightboxPause = '. $ays_gpg_lightbox_pause_mobile .';
                                            lightboxCounter = '. $ays_gpg_lightbox_counter_mobile .';
                                        }

                                        $(document).find("'.$gallery_view_selector.'").data("lightGallery").destroy(true);
                                        $(document).find("'.$gallery_view_selector.'").lightGallery({
                                            selector: ".'.$gallery_lightbox_selector.'",
                                            share: false,
                                            hash: false,
                                            addClass:"ays_gpg_lightbox_'.$id.'",
                                            fullScreen: false,
                                            autoplay: false,
                                            pause: lightboxPause,
                                            progressBar: '.$ays_gpg_hide_progress_line.',
                                            mousewheel: false,
                                            keyPress: false,
                                            actualSize: false,
                                            pager: false,
                                            download: false,
                                            autoplayControls: '.$ays_gpg_lightbox_autoplay.',
                                            counter: lightboxCounter,
                                            showThumbByDefault: false,
                                            getCaptionFromTitleOrAlt: false,
                                            subHtmlSelectorRelative: true
                                        });
                                    }';
                            }
                        $gallery_view .='                        
                        });';

                        if($disable_lightbox){

                           $gallery_view .= "
                                var lightboxPause = $ays_gpg_lightbox_pause;
                                var lightboxCounter = $ays_gpg_lightbox_counter;
                                if (window.matchMedia('(max-width: 768px)').matches) {
                                    lightboxPause = $ays_gpg_lightbox_pause_mobile;
                                    lightboxCounter = $ays_gpg_lightbox_counter_mobile;
                                }
                            ";
                           $gallery_view .= "$(document).find('$gallery_view_selector').lightGallery({
                                selector: '.$gallery_lightbox_selector',
                                share: false,
                                hash: false,
                                addClass:'ays_gpg_lightbox_".$id."',
                                fullScreen: false,
                                autoplay: false,
                                pause: lightboxPause,
                                progressBar: $ays_gpg_hide_progress_line,
                                mousewheel: false,
                                keyPress: $ays_gpg_lg_keypress,
                                escKey: $ays_gpg_lg_esckey,
                                actualSize: false,
                                pager: false,
                                download: false,
                                autoplayControls: $ays_gpg_lightbox_autoplay,
                                counter: lightboxCounter,
                                showThumbByDefault: false,
                                getCaptionFromTitleOrAlt: false,
                                subHtmlSelectorRelative: true
                            });";
                        }
                        $gallery_view .= "$(document).find('.ays_gallery_container_".$id."').imagesLoaded()
                            .done( function( instance ){
                                $ays_gpg_container_display_block_js
                                ".$responsive_width_height."
                                $ays_gal_loader_none_js
                                $(document).find('.ays_gallery_container_".$id." .mosaic_".$id."').Mosaic({
                                    innerGap: {$images_distance},
                                    refitOnResize: true,
                                    showTailWhenNotEnoughItemsForEvenOneRow: true,
                                    maxRowHeight: 250,
                                    maxRowHeightPolicy: 'tail'
                                });
                                setTimeout(function(){
                                    aysgrid_".$id.".masonry('layout');
                                },300);
                                var ays_gallery_containers = $(document).find('.ays_gallery_container_".$id."');
                                ays_gallery_containers.css({
                                   position: 'static'
                                });
                                if (window.matchMedia('(max-width: 768px)').matches) {
                                    $show_mosaic_border_js_mobile;
                                }else{
                                    $show_mosaic_border_js;
                                }
                                $(window).trigger('resize');
                            })
                            .fail( function() {
                                var errorImage = $('<div><p>".__("Some of the images haven\'t been loaded", 'gallery-photo-gallery')."</p></div>');
                                $ays_gpg_container_error_message_js
                                $ays_gpg_container_display_block_js
                                $ays_gal_loader_none_js
                                $(document).find('.ays_masonry_item_".$id.">img, .ays_mosaic_column_item_".$id.">img, .ays_grid_column_".$id.">img').each(function(e, img){
                                    if(img.getAttribute('src') == '' || img.getAttribute('src') == undefined){
                                        $(this).css('display', 'none');
                                        $(this).parent().find('.ays_hover_mask').remove();
                                        $(this).parent().find('.ays_image_loading_div').css({
                                            'opacity': '1',
                                            'animation-name': 'tada',
                                            'animation-duration': '.5s',
                                            'display': 'block',
                                            'padding-top': 'calc(".(($view == 'grid')?100:50)."% - 25px)',
                                        });
                                        $(this).parent().find('.ays_image_loading_div').find('img').css('position', 'static');
                                        $(this).parent().find('.ays_image_loading_div').find('img').attr('src', '".AYS_GPG_PUBLIC_URL."images/error-404.png');
                                        var ays_err_massage = $('<span>Image not found!</span>');
                                        var img_parent = $(this).parent().find('.ays_image_loading_div').eq(0);
                                        img_parent.append(ays_err_massage);
                                        ".
                                        (($view == 'masonry')?"$(this).parent().css('height', '200px');":"")
                                        ."$(this).remove();
                                    }
                                });
                                setTimeout(function(){
                                    aysgrid_".$id.".masonry('layout');                                
                                    $(window).trigger('resize');
                                },300);
                            });
                        },1000);
                    });";
            }else{
                $gallery_view .= "
                ".$responsive_width_height." 
                window.addEventListener('load', function(e){
                    setTimeout(function(){
                    var aysGalleryImages_".$id." = JSON.parse(window.atob(window.aysGalleryOptions.galleryImages[".$id."]));

                    $( window ).resize(function() {                        
                        $(document).find('.mosaic_".$id."').Mosaic({
                            innerGap: {$images_distance},
                            refitOnResize: true,
                            showTailWhenNotEnoughItemsForEvenOneRow: true,
                            maxRowHeight: 250,
                            maxRowHeightPolicy: 'tail'
                        });

                        var aysgrid_".$id." = $('#ays_masonry_grid_".$id."').masonry({
                            percentPosition: false,
                            itemSelector: '.ays_masonry_grid-item',
                            columnWidth: '.ays_masonry_item_".$id."',
                            transitionDuration: '.8s',
                            gutter: {$images_distance},
                        });

                        setTimeout(function(){
                            aysgrid_".$id.".masonry('layout');
                        }, 400);

                        $('#ays_grid_row_".$id." img.ays_gallery_image').each(function(){
                            var realWidth = $(this).parents('.ays_grid_column_".$id."').width();                    
                            var ratio = parseFloat(".$resp_width_ratio.") * realWidth;                    
                            $(this).parents('.ays_grid_column_".$id."').height(ratio);
                        });
                    });

                    $hover_effect__simple_js
                    $ays_hover_dir_aware_js
                    $(document).find('.$gallery_lightbox_selector').on('mouseover', function(){
                        if($(this).find('.ays_hover_mask .ays_image_title').length != 0){
                            $(this).find('.ays_hover_mask>div:first-child').css('margin-bottom', '40px');
                        }
                    });
                    $(document).find('.$gallery_lightbox_selector div.ays_hover_mask').find('.ays_image_url').on('click', function(e){
                        setTimeout(function(){
                            $(document).find('.lg-close.lg-icon').trigger('click');
                        },450);                        
                        window.open($(this).attr('data-url'),'".$redircet_url_tab."');
                    });
                    $(document).find('.$gallery_lightbox_selector div.ays_link_whole_image_url').on('click', function(e){
                        setTimeout(function(){
                            $(document).find('.lg-close.lg-icon').trigger('click');
                        },450);
                        window.open($(this).attr('data-url'),'".$redircet_url_tab."');
                    });
                    var aysgrid_".$id." = $('#ays_masonry_grid_".$id."').masonry({
                        percentPosition: false,
                        itemSelector: '.ays_masonry_grid-item',
                        columnWidth: '.ays_masonry_item_".$id."',
                        transitionDuration: '.8s',
                        gutter: {$images_distance},

                    });
                    ".$ays_gal_loader_display_js." 
                    ".$ays_gpg_lazy_load." 
                    ".$ays_gpg_lazy_load_mosaic." ";

                    $gallery_view .='
                        var lightboxPause = '. $ays_gpg_lightbox_pause .';
                        var lightboxCounter = '. $ays_gpg_lightbox_counter .';
                        if (window.matchMedia("(max-width: 768px)").matches) {
                            lightboxPause = '. $ays_gpg_lightbox_pause_mobile .';
                            lightboxCounter = '. $ays_gpg_lightbox_counter_mobile .';
                        }
                    ';
                    $gallery_view .='var gpgSearchLightboxOptions = {
                        selector: ".gpgSearchContainer",
                        share: false,
                        hash: false,
                        addClass:"ays_gpg_lightbox_'.$id.'",
                        fullScreen: false,
                        autoplay: false,
                        pause: lightboxPause,
                        progressBar: '.$ays_gpg_hide_progress_line.',
                        mousewheel: false,
                        keyPress: false,
                        actualSize: false,
                        pager: false,
                        download: false,
                        autoplayControls: '.$ays_gpg_lightbox_autoplay.',
                        counter: lightboxCounter,
                        showThumbByDefault: false,
                        getCaptionFromTitleOrAlt: false,
                        subHtmlSelectorRelative: true
                    };';

                    $gallery_view .= " 
                        function lazy_elementor_click(thisEl) {
                            $(document).find('#'+thisEl+' .ays_gallery_container_".$id." .$gallery_lightbox_selector > img').each(function(e, img){
                                let this_image1 = $(this);
                                if (this_image1.attr('src') == '') {
                                    this_image1.attr('src', aysGalleryImages_".$id."[e]);
                                }
                            });
                        }

                        $(document).on('click', '.elementor-tab-title', function() {
                            lazy_elementor_click($(this).attr('aria-controls'));
                        });
                    ";

                    $gallery_view .='                    
                    $(document).on("input", "#inp_search_img_'.$id.'", function(e) {
                        
                        var ays_for_srch_cont = $(document).find("'.$gallery_view_selector.' .'.$gallery_lightbox_selector.'");
                        var this_val = $(this).val();
                        
                        for(var srch_i = 0; srch_i < ays_for_srch_cont.length; srch_i++){
                            var srch_desc = ays_for_srch_cont.eq(srch_i).data("desc").toLowerCase();
                            var srch_img_div = ays_for_srch_cont.eq(srch_i);
                            srch_img_div.removeClass("gpgSearchContainer");
                            if(srch_desc.indexOf(this_val) == -1){
                                srch_img_div.fadeOut(400);
                                setTimeout(function(){
                                    aysgrid_'.$id.'.masonry("layout");
                                }, 400);
                            }else{
                                if(this_val == ""){
                                    srch_img_div.removeClass("gpgSearchContainer");
                                }else{
                                    srch_img_div.addClass("gpgSearchContainer");
                                }
                                if($(this).parents("[class^=\"ays_gallery_container\"]").find(".ays_grid_row").length > 0){
                                    if(parseInt(srch_img_div.css("margin-right")) == 0){
                                        srch_img_div.css("margin-right","'.($images_distance/2).'px");
                                    }
                                }
                                srch_img_div.fadeIn(400);
                                setTimeout(function(){
                                    aysgrid_'.$id.'.masonry("layout");
                                }, 400);
                            }
                        }';
                        if($disable_lightbox){
                            $gallery_view .= '
                                if(this_val != ""){
                                    $(document).find("'.$gallery_view_selector.'").data("lightGallery").destroy(true);
                                    '.$srch_show_lightbox.'
                                }else{
                                    $(document).find("'.$gallery_view_selector.'").data("lightGallery").destroy(true);
                                    var lightboxPause = '. $ays_gpg_lightbox_pause .';
                                    var lightboxCounter = '. $ays_gpg_lightbox_counter .';
                                    if (window.matchMedia("(max-width: 768px)").matches) {
                                        lightboxPause = '. $ays_gpg_lightbox_pause_mobile .';
                                        lightboxCounter = '. $ays_gpg_lightbox_counter_mobile .';
                                    }
                                    $(document).find("'.$gallery_view_selector.'").lightGallery({
                                        selector: ".'.$gallery_lightbox_selector.'",
                                        share: false,
                                        hash: false,
                                        addClass:"ays_gpg_lightbox_'.$id.'",
                                        fullScreen: false,
                                        autoplay: false,
                                        pause: lightboxPause,
                                        progressBar: '.$ays_gpg_hide_progress_line.',
                                        mousewheel: false,
                                        keyPress: false,
                                        actualSize: false,
                                        pager: false,
                                        download: false,
                                        autoplayControls: '.$ays_gpg_lightbox_autoplay.',
                                        counter: lightboxCounter,
                                        showThumbByDefault: false,
                                        getCaptionFromTitleOrAlt: false,
                                        subHtmlSelectorRelative: true
                                    });
                                }';
                        }
                    $gallery_view .='
                    });';  
                   if($disable_lightbox){
                        $gallery_view .= "
                            var lightboxPause = $ays_gpg_lightbox_pause;
                            var lightboxCounter = $ays_gpg_lightbox_counter;
                            if (window.matchMedia('(max-width: 768px)').matches) {
                                lightboxPause = $ays_gpg_lightbox_pause_mobile;
                                lightboxCounter = $ays_gpg_lightbox_counter_mobile;                                
                            }
                        ";
                       $gallery_view .= "$(document).find('$gallery_view_selector').lightGallery({
                            selector: '.$gallery_lightbox_selector',
                            share: false,
                            hash: false,
                            addClass:'ays_gpg_lightbox_".$id."',
                            fullScreen: false,
                            autoplay: false,
                            pause: lightboxPause,
                            progressBar: $ays_gpg_hide_progress_line,
                            mousewheel: false,
                            keyPress: $ays_gpg_lg_keypress,
                            escKey: $ays_gpg_lg_esckey,
                            actualSize: false,
                            pager: false,
                            download: false,
                            autoplayControls: $ays_gpg_lightbox_autoplay,
                            counter: lightboxCounter,
                            showThumbByDefault: false,
                            getCaptionFromTitleOrAlt: false,
                            subHtmlSelectorRelative: true
                        });";

                   }
                $gallery_view .= "},1000);
                }, false);";
            }
        $gallery_view .= "
            })(jQuery);
        </script>";
        return $gallery_view;
    }

    public function ays_gallery_replace_message_variables($content, $data){
        foreach($data as $variable => $value){
            $content = str_replace("%%".$variable."%%", $value, $content);
        }
        return $content;
    }

    public function ays_get_gallery_by_id( $id ) {
        global $wpdb;

        $sql = $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}ays_gallery WHERE id = %d", absint( $id ) );

        $result = $wpdb->get_row( $sql, "ARRAY_A" );

        return $result;
    }

    public function ays_get_gallery_category() {
        global $wpdb;

        $sql = "SELECT * FROM {$wpdb->prefix}ays_gallery_categories";

        $result = $wpdb->get_results( $sql, "ARRAY_A" );

        return $result;
    }

    public static function get_gallery_category_by_id($id){
        global $wpdb;

        $sql = $wpdb->prepare(
            "SELECT *
                FROM {$wpdb->prefix}ays_gallery_categories
                WHERE id = %d",
            absint( $id )
        );

        $category = $wpdb->get_row($sql, 'ARRAY_A');

        return $category;
    }

    public static function get_gallery_category_by_ids($ids){
        global $wpdb;

        $ids = array_map('intval', explode(',', $ids));
        $ids = array_filter($ids);

        if (empty($ids)) {
            return [];
        }

        $ids_sql = implode(',', $ids);

        $sql = "SELECT *
                FROM {$wpdb->prefix}ays_gpg_gallery_categories
                WHERE id IN ($ids_sql)
                ORDER BY FIELD(id, $ids_sql)";

        return $wpdb->get_results($sql, ARRAY_A);
    }

    public static function get_gallery_general_category_by_id($id){
        global $wpdb;

        $sql = $wpdb->prepare(
            "SELECT *
                FROM {$wpdb->prefix}ays_gpg_gallery_categories
                WHERE id = %d",
            absint( $id )
        );

        $category = $wpdb->get_row($sql, 'ARRAY_A');

        return $category;
    }

    public static function ays_gallery_autoembed( $content ) {
        global $wp_embed;

        if ( is_null( $content ) ) {
            return $content;
        }

        $content = stripslashes( wpautop( $content ) );
        $content = $wp_embed->autoembed( $content );
        if ( strpos( $content, '[embed]' ) !== false ) {
            $content = $wp_embed->run_shortcode( $content );
        }
        $content = do_shortcode( $content );
        return $content;
    }
    
    protected function ays_get_gallery_content($gallery, $gallery_options, $gal_lightbox_options, $id){
        global $wpdb;

        $settings_options = Gallery_Settings_Actions::ays_get_setting('options');
        if($settings_options){
            $settings_options = json_decode(stripcslashes($settings_options), true);
        }else{
            $settings_options = array();
        }

        $gal_categories = $this->ays_get_gallery_category();
        $gal_cat_id = array();
        $gal_cat_title = array();
        foreach ($gal_categories as $cat_key => $cat_value) {
            $gal_cat_id[$cat_key] = $cat_value['id'];
            $gal_cat_title[$cat_key] = $cat_value['title'];
        }
        $width = $gallery["width"];
        $title = $gallery["title"];
        // $description = $gallery["description"];
        $description = Photo_Gallery_Data::ays_autoembed( $gallery["description"] );
        $custom_css = ($gallery['custom_css'] == '' || $gallery['custom_css'] === false) ? '' : $gallery["custom_css"];

        // Gallery hover opacity
        $hover_opacity = ($gallery_options['hover_opacity'] == '' || $gallery_options['hover_opacity'] === false) ? '0.5' : $gallery_options['hover_opacity'];

        // Enable Gallery hover opacity Mobile
        $gallery_options['enable_hover_opacity_mobile'] = ( isset( $gallery_options['enable_hover_opacity_mobile'] ) && $gallery_options['enable_hover_opacity_mobile'] == 'off') ? false : true;
        
        // Gallery hover opacity Mobile
        if ( $gallery_options['enable_hover_opacity_mobile'] ) {
            $hover_opacity_mobile = ( isset( $gallery_options['hover_opacity_mobile'] ) && $gallery_options['hover_opacity_mobile'] != '' ) ?  stripslashes( esc_attr( $gallery_options['hover_opacity_mobile'] ) ) : $hover_opacity;
        } else {
            $hover_opacity_mobile = $hover_opacity;
        }

        $image_sizes = ($gallery_options['image_sizes'] == '' || $gallery_options['image_sizes'] === false) ? 'full_size' : $gallery_options['image_sizes'];

        // Gallery Thumbnail title bg Color
        $lightbox_color = ($gallery_options['lightbox_color'] == '' || $gallery_options['lightbox_color'] === false) ? '#27AE60' : $gallery_options['lightbox_color'];

        // Enable Gallery Thumbnail title bg Color Mobile
        $gallery_options['enable_lightbox_color_mobile'] = ( isset( $gallery_options['enable_lightbox_color_mobile'] ) && $gallery_options['enable_lightbox_color_mobile'] == 'off') ? false : true;
        
        // Gallery Thumbnail title bg Color Mobile
        if ( $gallery_options['enable_lightbox_color_mobile'] ) {
            $lightbox_color_mobile = ( isset( $gallery_options['lightbox_color_mobile'] ) && $gallery_options['lightbox_color_mobile'] != '' ) ?  stripslashes( esc_attr( $gallery_options['lightbox_color_mobile'] ) ) : $lightbox_color;
        } else {
            $lightbox_color_mobile = $lightbox_color;
        }

        $images_orderby = ($gallery_options['images_orderby'] == '' || $gallery_options['images_orderby'] === false) ? 'noordering' : $gallery_options['images_orderby'];
        $ays_hover_icon = ($gallery_options['hover_icon'] == '' || $gallery_options['hover_icon'] == false) ? 'search_plus' : $gallery_options['hover_icon'];
        $show_title = ($gallery_options['show_title'] == '' || $gallery_options['show_title'] == false) ? '' : $gallery_options['show_title'];
        $show_title_on = ($gallery_options['show_title_on'] == '' || $gallery_options['show_title_on'] == false) ? 'gallery_image' : $gallery_options['show_title_on'];
        $show_with_date = ($gallery_options['show_with_date'] == '' || $gallery_options['show_with_date'] == false) ? '' : $gallery_options['show_with_date'];
        $images_distance = (isset($gallery_options['images_distance']) && $gallery_options['images_distance'] != '') ? absint( intval( $gallery_options['images_distance'] ) ) : '5';
        
        $images_loading = ($gallery_options['images_loading'] == '' || $gallery_options['images_loading'] == false) ? 'all_loaded' : $gallery_options['images_loading'];
        
        $gallery_options['gallery_loader']  = (!isset($gallery_options['gallery_loader'])) ? "flower" : $gallery_options['gallery_loader'];        
        $ays_gallery_loader = (isset($gallery_options['gallery_loader']) && $gallery_options['gallery_loader'] == 'default') ? "flower" : $gallery_options['gallery_loader'];

        // Custom Text
        $gallery_loader_text_value = (isset($gallery_options['gallery_loader_text_value']) && $gallery_options['gallery_loader_text_value'] != '') ? stripslashes($gallery_options['gallery_loader_text_value']) : '';

        // Custom Gif
        $gallery_loader_custom_gif = (isset($gallery_options['gallery_loader_custom_gif']) && $gallery_options['gallery_loader_custom_gif'] != '') ? stripslashes($gallery_options['gallery_loader_custom_gif']) : '';

        // Gallery loader custom gif width
        $gallery_loader_custom_gif_width = (isset($gallery_options['gallery_loader_custom_gif_width']) && $gallery_options['gallery_loader_custom_gif_width'] != '') ? absint( intval( $gallery_options['gallery_loader_custom_gif_width'] ) ) : 100;

        $gallery_loader_custom_gif_width_css = '';
        if ( $gallery_loader_custom_gif_width != '' ) {
            $gallery_loader_custom_gif_width_css = 'width: '. $gallery_loader_custom_gif_width .'px; height: auto; max-width: 100%;';
        }

        $ays_thumb_height_mobile  = (!isset($gallery_options['thumb_height_mobile'])) ? "170" : $gallery_options['thumb_height_mobile'];
        $ays_thumb_height_desktop  = (!isset($gallery_options['thumb_height_desktop'])) ? "260" : $gallery_options['thumb_height_desktop'];

        $thumbnail_title_color = (isset($gallery_options['ays_gpg_title_color']) && $gallery_options['ays_gpg_title_color'] != '') ? $gallery_options['ays_gpg_title_color'] : '#ffffff'; 

        // Enable Gallery title Color Mobile
        $gallery_options['enable_ays_gpg_title_color_mobile'] = ( isset( $gallery_options['enable_ays_gpg_title_color_mobile'] ) && $gallery_options['enable_ays_gpg_title_color_mobile'] == 'off') ? false : true;
        
        // Gallery title Color Mobile
        if ( $gallery_options['enable_ays_gpg_title_color_mobile'] ) {
            $thumbnail_title_color_mobile = ( isset( $gallery_options['ays_gpg_title_color_mobile'] ) && $gallery_options['ays_gpg_title_color_mobile'] != '' ) ?  stripslashes( esc_attr( $gallery_options['ays_gpg_title_color_mobile'] ) ) : $thumbnail_title_color;
        } else {
            $thumbnail_title_color_mobile = $thumbnail_title_color;
        }

        $gallery_title_color = (isset($gallery_options['ays_gallery_title_color']) && $gallery_options['ays_gallery_title_color'] != '') ? $gallery_options['ays_gallery_title_color'] : '#000';

        // Enable Gallery title Color Mobile
        $gallery_options['enable_ays_gallery_title_color_mobile'] = ( isset( $gallery_options['enable_ays_gallery_title_color_mobile'] ) && $gallery_options['enable_ays_gallery_title_color_mobile'] == 'off') ? false : true;
        
        // Gallery title Color Mobile
        if ( $gallery_options['enable_ays_gallery_title_color_mobile'] ) {
            $gallery_title_color_mobile = ( isset( $gallery_options['ays_gallery_title_color_mobile'] ) && $gallery_options['ays_gallery_title_color_mobile'] != '' ) ?  stripslashes( esc_attr( $gallery_options['ays_gallery_title_color_mobile'] ) ) : $gallery_title_color;
        } else {
            $gallery_title_color_mobile = $gallery_title_color;
        } 

        // Gallery description Color
        $gallery_desc_color = (isset($gallery_options['ays_gallery_desc_color']) && $gallery_options['ays_gallery_desc_color'] != '') ? $gallery_options['ays_gallery_desc_color'] : '#000'; 

        // Enable Gallery description Color Mobile
        $gallery_options['enable_ays_gallery_desc_color_mobile'] = ( isset( $gallery_options['enable_ays_gallery_desc_color_mobile'] ) && $gallery_options['enable_ays_gallery_desc_color_mobile'] == 'off') ? false : true;
        
        // Gallery description Color Mobile
        if ( $gallery_options['enable_ays_gallery_desc_color_mobile'] ) {
            $gallery_desc_color_mobile = ( isset( $gallery_options['ays_gallery_desc_color_mobile'] ) && $gallery_options['ays_gallery_desc_color_mobile'] != '' ) ?  stripslashes( esc_attr( $gallery_options['ays_gallery_desc_color_mobile'] ) ) : $gallery_desc_color;
        } else {
            $gallery_desc_color_mobile = $gallery_desc_color;
        }
        
        // Gallery Border radius
        $images_b_radius = (!isset($gallery_options['border_radius']) ||
                            $gallery_options['border_radius'] == '' ||
                            $gallery_options['border_radius'] == false) ? '0' : $gallery_options['border_radius'];

        // Enable Gallery Border radius Mobile
        $gallery_options['enable_border_radius_mobile'] = ( isset( $gallery_options['enable_border_radius_mobile'] ) && $gallery_options['enable_border_radius_mobile'] == 'off') ? false : true;
        
        // Gallery Border radius Mobile
        if ( $gallery_options['enable_border_radius_mobile'] ) {
            $images_b_radius_mobile = ( isset( $gallery_options['border_radius_mobile'] ) && $gallery_options['border_radius_mobile'] != '' ) ?  stripslashes( esc_attr( $gallery_options['border_radius_mobile'] ) ) : $images_b_radius;
        } else {
            $images_b_radius_mobile = $images_b_radius;
        }

        $images_hover_icon_size = (!isset($gallery_options['hover_icon_size']) ||
                            $gallery_options['hover_icon_size'] == '' ||
                            $gallery_options['hover_icon_size'] == '0') ? '20' : $gallery_options['hover_icon_size'];

        // Gallery Thumbnail title size
        $thumbnail_title_size = (!isset($gallery_options['thumbnail_title_size']) ||
                            $gallery_options['thumbnail_title_size'] == '' ||
                            $gallery_options['thumbnail_title_size'] == '0') ? '12' : $gallery_options['thumbnail_title_size'];

        // Enable Gallery Thumbnail title size Mobile
        $gallery_options['enable_thumbnail_title_size_mobile'] = ( isset( $gallery_options['enable_thumbnail_title_size_mobile'] ) && $gallery_options['enable_thumbnail_title_size_mobile'] == 'off') ? false : true;
        
        // Gallery Thumbnail title size Mobile
        if ( $gallery_options['enable_thumbnail_title_size_mobile'] ) {
            $thumbnail_title_size_mobile = ( isset( $gallery_options['thumbnail_title_size_mobile'] ) && $gallery_options['thumbnail_title_size_mobile'] != '' ) ?  stripslashes( esc_attr( $gallery_options['thumbnail_title_size_mobile'] ) ) : $thumbnail_title_size;
        } else {
            $thumbnail_title_size_mobile = $thumbnail_title_size;
        }

        $ays_images_border = (!isset($gallery_options['images_border']) ||
                            $gallery_options['images_border'] == false) ? '' : $gallery_options['images_border'];

        // Enable Gallery Border width
        $ays_images_border_width    = (!isset($gallery_options['images_border_width']) ||
                                        $gallery_options['images_border_width'] == false) ? '1' : $gallery_options['images_border_width'];        
        
        // Gallery Border width Mobile
        if ( $gallery_options['enable_images_border_width_mobile'] ) {
            $ays_images_border_width_mobile = ( isset( $gallery_options['images_border_width_mobile'] ) && $gallery_options['images_border_width_mobile'] != '' ) ?  stripslashes( esc_attr( $gallery_options['images_border_width_mobile'] ) ) : $ays_images_border_width;
        } else {
            $ays_images_border_width_mobile = $ays_images_border_width;
        }

        $ays_images_border_style    = (!isset($gallery_options['images_border_style']) ||
                                        $gallery_options['images_border_style'] == false) ? 'solid' : $gallery_options['images_border_style'];
        
        // Gallery Border style Mobile
        if ( $gallery_options['enable_images_border_style_mobile'] ) {
            $ays_images_border_style_mobile = ( isset( $gallery_options['images_border_style_mobile'] ) && $gallery_options['images_border_style_mobile'] != '' ) ?  stripslashes( esc_attr( $gallery_options['images_border_style_mobile'] ) ) : $ays_images_border_style;
        } else {
            $ays_images_border_style_mobile = $ays_images_border_style;
        }

        $ays_images_border_color    = (!isset($gallery_options['images_border_color']) ||
                                        $gallery_options['images_border_color'] == false) ? '#000' : $gallery_options['images_border_color'];

        // Gallery Border style Mobile
        if ( $gallery_options['enable_images_border_color_mobile'] ) {
            $ays_images_border_color_mobile = ( isset( $gallery_options['images_border_color_mobile'] ) && $gallery_options['images_border_color_mobile'] != '' ) ?  stripslashes( esc_attr( $gallery_options['images_border_color_mobile'] ) ) : $ays_images_border_color;
        } else {
            $ays_images_border_color_mobile = $ays_images_border_color;
        }

        // Lightbox Counter
        $ays_gpg_lightbox_counter = (!isset($gal_lightbox_options['lightbox_counter']) ||
                                    $gal_lightbox_options['lightbox_counter'] == false) ? "true" : $gal_lightbox_options['lightbox_counter'];
        // Enable Lightbox Counter Mobile
        $gal_lightbox_options['enable_lightbox_counter_mobile'] = ( isset( $gal_lightbox_options['enable_lightbox_counter_mobile'] ) && $gal_lightbox_options['enable_lightbox_counter_mobile'] == 'off') ? false : true;
        
        // Lightbox Counter Mobile
        if ( $gal_lightbox_options['enable_lightbox_counter_mobile'] ) {
            $ays_gpg_lightbox_counter_mobile = ( isset( $gal_lightbox_options['lightbox_counter_mobile'] ) && $gal_lightbox_options['lightbox_counter_mobile'] != '' ) ?  stripslashes( esc_attr( $gal_lightbox_options['lightbox_counter_mobile'] ) ) : $ays_gpg_lightbox_counter;
        } else {
            $ays_gpg_lightbox_counter_mobile = $ays_gpg_lightbox_counter;
        }

        $ays_gpg_lightbox_autoplay = (!isset($gal_lightbox_options['lightbox_autoplay']) ||
                                    $gal_lightbox_options['lightbox_autoplay'] == false) ? "true" : $gal_lightbox_options['lightbox_autoplay'];

        // Gallery lightbox pause
        $ays_gpg_lightbox_pause  = (!isset($gal_lightbox_options['lb_pause']) ||
                                    $gal_lightbox_options['lb_pause'] == '') ? "5000" : $gal_lightbox_options['lb_pause'];

        // Gallery lightbox pause Mobile
        if ( isset( $gal_lightbox_options['enable_lb_pause_mobile'] ) && $gal_lightbox_options['enable_lb_pause_mobile'] ) {
            $ays_gpg_lightbox_pause_mobile = ( isset( $gal_lightbox_options['lb_pause_mobile'] ) && $gal_lightbox_options['lb_pause_mobile'] != '' ) ?  stripslashes( esc_attr( $gal_lightbox_options['lb_pause_mobile'] ) ) : $ays_gpg_lightbox_pause;
        } else {
            $ays_gpg_lightbox_pause_mobile = $ays_gpg_lightbox_pause;
        }

        $ays_gpg_hide_progress_line = (!isset($gal_lightbox_options["hide_progress_line"])) ? "true" : $gal_lightbox_options["hide_progress_line"];

        //Gallery image position
        $gallery_img_positions = (!isset($gallery_options['gallery_img_position']) ||
                                    $gallery_options['gallery_img_position'] === null ) ? "center-center" : $gallery_options['gallery_img_position'];

        $gallery_img_position = (isset($gallery_options['gallery_img_position_l']) && isset($gallery_options['gallery_img_position_r'])) ? $gallery_options['gallery_img_position_l'].'-'.$gallery_options['gallery_img_position_r'] : $gallery_img_positions;

        $gallery_img_position = str_replace("-"," ", $gallery_img_position);

        // Enable Image Position Mobile
        $enable_gallery_img_position_mobile = ( isset($gallery_options["enable_gallery_img_position_mobile"] ) && $gallery_options["enable_gallery_img_position_mobile"] == 'on' ) ? true : false;

        // Image Position Mobile
        if ( $enable_gallery_img_position_mobile ) {
            $gallery_img_position_mobile = ( isset( $gallery_options["gallery_img_position_mobile"]) && $gallery_options["gallery_img_position_mobile"] !== '' ) ? str_ireplace( '-', ' ', esc_attr( $gallery_options["gallery_img_position_mobile"] ) ) : $gallery_img_position;
        } else {
            $gallery_img_position_mobile = $gallery_img_position;
        }

        $ays_ordering_asc_desc = (isset($gallery_options['ordering_asc_desc']) && $gallery_options['ordering_asc_desc'] != '') ? $gallery_options['ordering_asc_desc'] : 'ascending';
        
        $ays_gpg_filter_by_cat_effect = (!isset($gallery_options['ays_gpg_filter_cat_anim']) || $gallery_options['ays_gpg_filter_cat_anim'] == null) ? "fadeIn" : $gallery_options['ays_gpg_filter_cat_anim'];

        $ays_show_caption = true;
        if(isset($gal_lightbox_options['lb_show_caption'])){
            switch($gal_lightbox_options['lb_show_caption']){
                case "true":
                    $ays_show_caption = true;
                break;
                case "false":
                    $ays_show_caption = false;
                break;
            }
        }
        
        $ays_show_caption_mobile = $ays_show_caption;

        $enable_ays_show_caption_mobile_mobile = ( isset($gal_lightbox_options['enable_lb_show_caption_mobile'] ) && $gal_lightbox_options['enable_lb_show_caption_mobile'] == 'on' ) ? true : false;

        if ( $enable_ays_show_caption_mobile_mobile ) {
            if( isset( $gal_lightbox_options['lb_show_caption_mobile'] ) && $gal_lightbox_options['lb_show_caption_mobile'] != '' ) {
                switch( $gal_lightbox_options['lb_show_caption_mobile'] ){
                    case "true":
                        $ays_show_caption_mobile = true;
                    break;
                    case "false":
                        $ays_show_caption_mobile = false;
                    break;
                }
            }else{
                $ays_show_caption_mobile = $ays_show_caption;
            }
            
        } else {
            $ays_show_caption_mobile = $ays_show_caption;
        }

        $ays_show_caption_style = 'display: block;';
        if ( ! $ays_show_caption ) {
            $ays_show_caption_style = 'display: none;';
        }

        $ays_show_caption_mobile_style = 'display: block;';
        if ( ! $ays_show_caption_mobile ) {
            $ays_show_caption_mobile_style = 'display: none;';
        }

        // All images text
        $gpg_all_images_text = (isset($settings_options['gpg_all_images_text']) && $settings_options['gpg_all_images_text'] != '') ?  stripslashes( esc_attr($settings_options['gpg_all_images_text'])) : 'All';        
        
        $show_filter_cat = (!isset($gallery_options['ays_filter_cat'])) ? 'off' : $gallery_options['ays_filter_cat'];

        // Show Gallery head
        $show_gal_title = (!isset($gallery_options['show_gal_title'])) ? 'on' : $gallery_options['show_gal_title'];
        $show_gal_desc = (!isset($gallery_options['show_gal_desc'])) ? 'on' : $gallery_options['show_gal_desc'];

        // Enable Show Gallery head Mobile
        $gallery_options['enable_show_gpg_head_mobile'] = isset($gallery_options['enable_show_gpg_head_mobile']) && $gallery_options['enable_show_gpg_head_mobile'] == 'off' ? 'off' : 'on';
        $enable_show_gal_head_mobile = ( isset($gallery_options["enable_show_gpg_head_mobile"] ) && $gallery_options["enable_show_gpg_head_mobile"] == 'on' ) ? true : false;
        // Show Gallery head Mobile
        if ( $enable_show_gal_head_mobile ) {
            $show_gal_title_mobile = ( isset( $gallery_options["show_gal_title_mobile"]) && $gallery_options["show_gal_title_mobile"] !== '' ) ? esc_attr( $gallery_options["show_gal_title_mobile"] ) : '';
            $show_gal_desc_mobile = ( isset( $gallery_options["show_gal_desc_mobile"]) && $gallery_options["show_gal_desc_mobile"] !== '' ) ? esc_attr( $gallery_options["show_gal_desc_mobile"] ) : '';
        } else {
            $show_gal_title_mobile = $show_gal_title;
            $show_gal_desc_mobile = $show_gal_desc;
        }        

        $lightbox_color_rgba = $this->hex2rgba($lightbox_color, 0.5);
        $lightbox_color_mobile_rgba = $this->hex2rgba($lightbox_color_mobile, 0.5);
        
        $columns            = (!isset($gallery_options['columns_count'])) ? 3 : $gallery_options['columns_count'];
        $columns_mobile     = (!isset($gallery_options['columns_count_mobile'])) ? 1 : $gallery_options['columns_count_mobile'];
        $view               = $gallery_options['view_type'];
        $images             = explode( "***", $gallery["images"]        );
        $image_titles       = explode( "***", $gallery["images_titles"] );
        $image_descs        = explode( "***", $gallery["images_descs"]  );
        $image_alts         = explode( "***", $gallery["images_alts"]   );
        $image_urls         = explode( "***", $gallery["images_urls"]   );
        $images_categories  = isset($gallery["categories_id"]) && $show_filter_cat == 'on' ? explode( "***", $gallery["categories_id"] ) : array();        
        
        $gallery_options['enable_light_box'] = isset($gallery_options['enable_light_box']) ? $gallery_options['enable_light_box'] : "off";

        $disable_lightbox = (isset($gallery_options['enable_light_box']) && $gallery_options['enable_light_box'] == "off" || $gallery_options['enable_light_box'] == "") ? true : false;

        $link_on_whole_img = (isset($gallery_options['link_on_whole_img']) && $gallery_options['link_on_whole_img'] == "on") ? true : false;

        $gallery_options['enable_search_img'] = isset($gallery_options['enable_search_img']) ? $gallery_options['enable_search_img'] : "off";        

        $enable_search_img  = (isset($gallery_options['enable_search_img']) && $gallery_options['enable_search_img'] == 'on' ) ? true : false;

        if ( isset( $gallery_options['enable_search_img_mobile'] ) ) {
            $enable_search_img_mobile  = ( isset( $gallery_options['enable_search_img_mobile'] ) && $gallery_options['enable_search_img_mobile'] == 'on' ) ? true : false;
        } else {
            $enable_search_img_mobile = $enable_search_img;
        }

        $ays_width = $width == 0 ? '100%' : $width.'px'; 

        if($columns == null || $columns == 0){
            $columns = 3;
        }

        if($columns_mobile == null || $columns_mobile == 0){
            $columns_mobile = 1;
        }
        switch($view){
            case 'grid':
                $gallery_item_class = ".ays_gallery_container_".$id." div.ays_grid_column_".$id;
                $gallery_view_selector = "#ays_grid_row_".$id;
                $gallery_lightbox_selector = "ays_grid_column_".$id;
                $column_width = (100 / $columns);
                $column_width_mobile = (100 / $columns_mobile);
                break;
            case 'mosaic':
                $gallery_item_class = ".ays_gallery_container_".$id." .ays_mosaic_column_item_".$id;
                $gallery_view_selector = "#ays_mosaic_".$id;
                $gallery_lightbox_selector = "ays_mosaic_column_item_".$id;
                $column_width = 100 / $columns;
                $column_width_mobile = (100 / $columns_mobile);
                break;
            case 'masonry':
                $gallery_item_class = ".ays_gallery_container_".$id." .ays_masonry_item_".$id;
                $gallery_view_selector = "#ays_masonry_grid_".$id;
                $gallery_lightbox_selector = "ays_masonry_item_".$id;
                $column_width = 100 / $columns;
                $column_width_mobile = (100 / $columns_mobile);
                break;
            default:
                $gallery_item_class = ".ays_gallery_container_".$id." div.ays_grid_column_".$id;
                $gallery_view_selector = "#ays_grid_row_".$id;
                $gallery_lightbox_selector = "ays_grid_column_".$id;
                $column_width = 100 / $columns;
                $column_width_mobile = (100 / $columns_mobile);
                break;
        }
        if($gallery["images_dates"] == '' || $gallery["images_dates"] == null){
            $image_dates = array();
            for($i=0; $i < count($images); $i++){
                $image_dates[] = time();
            }
        }else{
            $image_dates = explode( "***", $gallery["images_dates"]  );
        }
        
        if($image_dates == ''){
            $image_dates = array();
            for($i=0; $i < count($images); $i++){
                $image_dates[] = time();
            }
        }
        
        switch($ays_hover_icon){
            case 'none':
                $hover_icon = "";
                break;
            case 'search_plus':
                $hover_icon = "<i class='ays_gpg_fa ays_fa_for_gallery ays_gpg_fa_search_plus'></i>";
                break;
            case 'search':
                $hover_icon = "<i class='ays_gpg_fa ays_fa_for_gallery ays_gpg_fa_search'></i>";
                break;
            case 'plus':
                $hover_icon = "<i class='ays_gpg_fa ays_fa_for_gallery ays_gpg_fa_plus'></i>";
                break;
            case 'plus_circle':
                $hover_icon = "<i class='ays_gpg_fa ays_fa_for_gallery ays_gpg_fa_plus_circle'></i>";
                break;
            case 'plus_square_fas': 
                $hover_icon = "<i class='ays_gpg_fa ays_fa_for_gallery ays_gpg_fa_plus_square_fas'></i>";
                break;
            case 'plus_square_far':
                $hover_icon = "<i class='ays_gpg_fa ays_fa_for_gallery ays_gpg_fa_plus_square_far'></i>";
                break;
            case 'expand':
                $hover_icon = "<i class='ays_gpg_fa ays_fa_for_gallery ays_gpg_fa_expand'></i>";
                break;
            case 'image_fas':
                $hover_icon = "<i class='ays_gpg_fa ays_fa_for_gallery ays_gpg_fa_image_fas'></i>";
                break;
            case 'image_far':
                $hover_icon = "<i class='ays_gpg_fa ays_fa_for_gallery ays_gpg_fa_image_far'></i>";
                break;
            case 'images_fas':
                $hover_icon = "<i class='ays_gpg_fa ays_fa_for_gallery ays_gpg_fa_images_fas'></i>";
                break;
            case 'images_far':
                $hover_icon = "<i class='ays_gpg_fa ays_fa_for_gallery ays_gpg_fa_images_far'></i>";
                break;
            case 'eye_fas':
                $hover_icon = "<i class='ays_gpg_fa ays_fa_for_gallery ays_gpg_fa_eye_fas'></i>";
                break;
            case 'eye_far':
                $hover_icon = "<i class='ays_gpg_fa ays_fa_for_gallery ays_gpg_fa_eye_far'></i>";
                break;
            case 'camera_retro':
                $hover_icon = "<i class='ays_gpg_fa ays_fa_for_gallery ays_gpg_fa_camera_retro'></i>";
                break;
            case 'camera':
                $hover_icon = "<i class='ays_gpg_fa ays_fa_for_gallery ays_gpg_fa_camera'></i>";
                break;
            default:
                $hover_icon = "<i class='ays_gpg_fa ays_fa_for_gallery ays_gpg_fa_search_plus'></i>";
                break;
        }

        if ($ays_gallery_loader == 'text') {
            $ays_images_loader = "<p class='ays-loader-content'>". $gallery_loader_text_value ."</p>";
        }elseif ($ays_gallery_loader == 'custom_gif') {
            if ($gallery_loader_custom_gif != '') {
                $ays_images_loader = "                
                    <img src='". $gallery_loader_custom_gif ."' style='". $gallery_loader_custom_gif_width_css ."'>";
            }else{
                $ays_images_loader = "<img src='".AYS_GPG_PUBLIC_URL."images/flower.svg'>";                
            }
        }else{
            $ays_images_loader = "<img src='".AYS_GPG_PUBLIC_URL."images/$ays_gallery_loader.svg'>";
        }

        if ((array_search('', $image_dates) !== 0) && (count($images) != count($image_dates))) {
            $dates_key = array_search('', $image_dates);
            unset($image_dates[$dates_key]);
            unset($image_descs[$dates_key]);
            unset($image_titles[$dates_key]);
            unset($image_alts[$dates_key]);
            unset($image_urls[$dates_key]);
        }   

        $images_categories = array_pad($images_categories, count($image_titles), "");
        $ordering_asc_desc = SORT_ASC;
        if ($ays_ordering_asc_desc == 'descending') {
            $ordering_asc_desc = SORT_DESC;
        }
        switch($images_orderby){
            case 'title':
                array_multisort($image_titles, $ordering_asc_desc, SORT_STRING, $images, $image_descs, $image_alts, $image_urls, $image_dates, $images_categories);
                break;
            case 'date':
                array_multisort($image_dates, $ordering_asc_desc, SORT_NUMERIC, $images, $image_titles, $image_descs, $image_alts, $image_urls, $images_categories);
                break;
            case 'random':
                $images_indexes = range(0, count($images)-1);
                shuffle($images_indexes);
                array_multisort($images_indexes, $images, $image_titles, $image_descs, $image_alts, $image_urls, $image_dates, $images_categories);
                break;
            default:
                if ($ays_ordering_asc_desc == 'descending') {
                    $images = array_reverse($images, true);         
                }
                break;
        }


        $images_new     = array();
        $img_cat_id     = array();
        $imgs_cat_id     = array();
        $this_site_path = trim(get_site_url(), "https:");
        foreach($images as $i => $img){
            if($show_filter_cat == "on" && $view == "grid"){
                $img_cat_id = explode(',', $images_categories[$i]);
                $imgs_cat_id = array_merge($img_cat_id, $imgs_cat_id);
            }
            if(strpos(trim($img, "https:"), $this_site_path) !== false){ 
                $query = $wpdb->prepare( "SELECT * FROM `".$wpdb->prefix."posts` WHERE `post_type` = 'attachment' AND `guid` = %s", $img );
                $result_img =  $wpdb->get_results( $query, "ARRAY_A" );
                if(!empty($result_img)){
                    $url_img = wp_get_attachment_image_src($result_img[0]['ID'], $image_sizes);
                    if($url_img === false){
                       $images_new[] = $img;
                    }else{
                       $images_new[] = $url_img[0];
                    }
                }else{
                    $images_new[] = $img;
                }                
            }else{
                $images_new[] = $img;
            }
        }
        $images_count = count($images);
        
        $ayg_gpg_cat_anim = '';
        if($show_filter_cat == "on" && $view == "grid"){
            $imgs_cat_id = array_unique($imgs_cat_id);
            $ayg_gpg_cat_anim = $ays_gpg_filter_by_cat_effect; 
            $show_gallery_filter_cat = "<div class='ays_gallery_filter_cat' data-anim='".$ayg_gpg_cat_anim."'>
                                        <a href='javascript:void(0);' class='ays_gpg_category_filter active' data-cat='all'>".$gpg_all_images_text."</a>
                                    ";                                   
            foreach ($gal_cat_id as $gal_cat_key => $gal_cat_value) {
                if (in_array($gal_cat_value, $imgs_cat_id)) {
                    $show_gallery_filter_cat .="<a href='javascript:void(0);' class='ays_gpg_category_filter' data-cat='".$gal_cat_value."'>".$gal_cat_title[$gal_cat_key]."</a>";                                    
                }
            }
             $show_gallery_filter_cat .=" </div>";
        }else{
            $show_gallery_filter_cat = "";
            $ayg_gpg_cat_anim = "";
        }
        
        $search_img_display = $enable_search_img ? 'display:flex;' : 'display:none;';
        $search_img_display_mobile = $enable_search_img_mobile ? 'display:flex;' : 'display:none;';

        if ( $view != 'mosaic' ) {
            $show_search_img = "<div class='ays_gallery_search_img'>
                                    <label>
                                        <span>Search</span>
                                        <input type='text' class='inp_search_img' id='inp_search_img_".$id."' placeholder='by title, description'>
                                    </label>
                                </div>";            
        } else {
            $show_search_img = "";
        }

        // Gallery Author ID
        if ( isset( $gallery_options['author'] ) && is_string($gallery_options['author']) ) {
            $gallery_current_author_data = (isset( $gallery_options['author'] ) && $gallery_options['author'] != '') ? json_decode($gallery_options['author'], true) : array();
        } else {
            $options_author = isset( $gallery_options['author'] ) ? (array)$gallery_options['author'] : array();
            $gallery_current_author_data = (is_array( $options_author ) && empty( $options_author )) ? $options_author : array();
        }
        
        $user_first_name        = '';
        $user_last_name         = '';
        $user_display_name      = '';
        $user_email             = '';
        $user_nickname          = '';
        $user_website_url       = '';
        $user_wordpress_roles   = '';
        $user_ip_address        = '';
        $user_data = wp_get_current_user();
        $user_id = get_current_user_id();
        
        if($user_id != 0){
            $usermeta = get_user_meta( $user_id );            
            if($usermeta !== null){
                $user_first_name = (isset($usermeta['first_name'][0]) && sanitize_text_field( $usermeta['first_name'][0] != '') ) ? sanitize_text_field( $usermeta['first_name'][0] ) : '';
                $user_last_name  = (isset($usermeta['last_name'][0]) && sanitize_text_field( $usermeta['last_name'][0] != '') ) ? sanitize_text_field( $usermeta['last_name'][0] ) : '';
                $user_nickname   = (isset($usermeta['nickname'][0]) && sanitize_text_field( $usermeta['nickname'][0] != '') ) ? sanitize_text_field( $usermeta['nickname'][0] ) : '';
            }

            $current_user_data = get_userdata( $user_id );
            if ( ! is_null( $current_user_data ) && $current_user_data ) {
                $user_display_name = ( isset( $current_user_data->data->display_name ) && $current_user_data->data->display_name != '' ) ? sanitize_text_field( $current_user_data->data->display_name ) : "";
                $user_email = ( isset( $current_user_data->data->user_email ) && $current_user_data->data->user_email != '' ) ? sanitize_text_field( $current_user_data->data->user_email ) : "";
                $user_wordpress_roles = ( isset( $current_user_data->roles ) && ! empty( $current_user_data->roles ) ) ? $current_user_data->roles : "";
                $user_website_url = ( isset( $current_user_data->user_url ) && ! empty( $current_user_data->user_url ) ) ? $current_user_data->user_url : "";
                $user_ip_address = $this->ays_gallery_get_user_ip();

                if ( !empty( $user_wordpress_roles ) && $user_wordpress_roles != "" ) {
                    if ( is_array( $user_wordpress_roles ) ) {
                        $user_wordpress_roles = implode(",", $user_wordpress_roles);
                    }
                }
            }
        }else{
            $user_id = '';
        }

        $current_gallery_author = __( "Unknown", 'gallery-photo-gallery' );
        $current_gallery_author_nickname = "";
        $current_gallery_author_email = "";
        $current_gallery_author_display_name = "";
        $current_gallery_author_website_url = "";
        $current_gallery_author_registered = "";
        $creation_gallery_date = isset($gallery_options['create_date']) && $gallery_options['create_date'] != '' ? date_i18n( get_option( 'date_format' ), strtotime( $gallery_options['create_date'] ) ) : "";
        
        $current_date   = date_i18n( 'M d, Y', current_time('timestamp') );
        $current_time   = date_i18n( get_option( 'time_format' ), current_time('timestamp') );
        $current_day    = date_i18n( 'l', current_time('timestamp') );
        $current_month  = date_i18n( 'F', current_time('timestamp') );

        $current_gallery_images_count = $images_count;
        $current_gallery_title = $title;

        // Gallery categories title
        $current_gallery_category_title = "";
        $current_gallery_category_description = "";
        
        $gallery_cats = $gallery['category_ids'];
        $gallery_category_ids = isset( $gallery_cats ) && $gallery_cats != "" ? sanitize_text_field( $gallery_cats ) : '';

        if ( $gallery_category_ids != '' ) {
            $categories = self::get_gallery_category_by_ids( $gallery_category_ids );
            $category_names = wp_list_pluck( $categories, 'title' );
            $category_desc_names = wp_list_pluck( $categories, 'description' );

            $category_description_names = array();
            $current_gallery_category_title = implode( ', ', $category_names );
            foreach ($category_desc_names as $desc_names_value) {
                if (!empty($desc_names_value)) {
                    $category_description_names[] = $desc_names_value;
                }
            }
            $current_gallery_category_description = implode( ', ', $category_description_names );
        }

        $super_admin_email = get_option('admin_email');

        $author_id = get_the_author_meta('ID');
        $post_author_nickname = get_the_author_meta( 'nickname', $author_id );
        $post_author_first_name = get_the_author_meta( 'first_name', $author_id );
        $post_author_last_name = get_the_author_meta( 'last_name', $author_id );
        $post_author_email = get_the_author_meta( 'email', $author_id );
        $post_author_display_name = get_the_author_meta( 'display_name', $author_id );
        $post_author_website_url = get_the_author_meta( 'url', $author_id );

        $post_author_roles = '';
        $user_registered = '';
        if ( is_user_logged_in() ) {
            $post_author_roles  = get_the_author_meta( 'roles', $author_id );
            $user_registered    = $user_data->user_registered;
        }

        $post_title = get_the_title();
        $current_post_id = get_the_ID();
        $get_site_title = get_bloginfo('name');
        $get_site_description = get_bloginfo('description');

        if ( ! empty( $post_author_roles ) && $post_author_roles != "" ) {
            if ( is_array( $post_author_roles ) ) {
                $post_author_roles = implode( ", ", $post_author_roles );
            }
        }

        // WP home page url
        $home_main_url = home_url();
        $home_page_url = '<a href="'.$home_main_url.'" target="_blank">'.$home_main_url.'</a>';
        
        if ( ! empty( $user_website_url ) ) {
            $user_website_url = '<a href="'.$user_website_url.'" target="_blank">'.$user_website_url.'</a>';
        }
        
        if ( ! empty( $post_author_website_url ) ) {
            $post_author_website_url = '<a href="'.$post_author_website_url.'" target="_blank">'.$post_author_website_url.'</a>';
        }

        $ays_protocol = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";

        $gpg_current_page_link = esc_url( $ays_protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'] );

        $gallery_current_page_link_html = "<a href='". esc_sql( $gpg_current_page_link ) ."' target='_blank' class='ays-gpg-curent-page-link-a-tag'>". __( "Gallery link", 'gallery-photo-gallery' ) ."</a>";

        if( !empty($gallery_current_author_data) ){
            if( !is_array($gallery_current_author_data) ){
                $gallery_current_author_data = json_decode($gallery_current_author_data, true);
            }

            $gallery_current_author = (isset($gallery_current_author_data['id']) && $gallery_current_author_data['id'] != "") ? absint(sanitize_text_field( $gallery_current_author_data['id'] )) : "";

            $current_gallery_user_data = get_userdata( $gallery_current_author );
            if ( ! is_null( $current_gallery_user_data ) && $current_gallery_user_data ) {
                $current_gallery_author = ( isset( $current_gallery_user_data->data->display_name ) && $current_gallery_user_data->data->display_name != '' ) ? sanitize_text_field( $current_gallery_user_data->data->display_name ) : "";
                $current_gallery_author_nickname = ( isset( $current_gallery_user_data->data->user_nicename ) && $current_gallery_user_data->data->user_nicename != '' ) ? sanitize_text_field( $current_gallery_user_data->data->user_nicename ) : "";
                $current_gallery_author_email = ( isset( $current_gallery_user_data->data->user_email ) && $current_gallery_user_data->data->user_email != '' ) ? sanitize_text_field( $current_gallery_user_data->data->user_email ) : "";
                $current_gallery_author_display_name = ( isset( $current_gallery_user_data->data->display_name ) && $current_gallery_user_data->data->display_name != '' ) ? sanitize_text_field( $current_gallery_user_data->data->display_name ) : "";
                $current_gallery_author_website_url = ( isset( $current_gallery_user_data->data->user_url ) && $current_gallery_user_data->data->user_url != '' ) ? sanitize_text_field( $current_gallery_user_data->data->user_url ) : "";
                $current_gallery_author_registered = ( isset( $current_gallery_user_data->data->user_registered ) && $current_gallery_user_data->data->user_registered != '' ) ? sanitize_text_field( $current_gallery_user_data->data->user_registered ) : "";
            }
        }

        if ( ! empty( $current_gallery_author_website_url ) ) {
            $current_gallery_author_website_url = '<a href="'. $current_gallery_author_website_url .'" target="_blank">'. $current_gallery_author_website_url .'</a>';
        }

        $message_data = array(                    
            'user_first_name'                                   => $user_first_name,
            'user_last_name'                                    => $user_last_name,
            'user_display_name'                                 => $user_display_name,
            'user_nickname'                                     => $user_nickname,
            'user_website_url'                                  => $user_website_url,
            'user_wordpress_email'                              => $user_email,
            'user_wordpress_roles'                              => $user_wordpress_roles,
            'user_ip_address'                                   => $user_ip_address,
            'user_id'                                           => $user_id,
            'user_registered'                                   => $user_registered,
            'gallery_id'                                        => $id,
            'current_gallery_images_count'                      => $current_gallery_images_count,
            'current_gallery_author'                            => $current_gallery_author,
            'current_gallery_author_nickname'                   => $current_gallery_author_nickname,
            'current_gallery_author_email'                      => $current_gallery_author_email,
            'current_gallery_author_display_name'               => $current_gallery_author_display_name,
            'current_gallery_author_website_url'                => $current_gallery_author_website_url,
            'current_gallery_author_registered'                 => $current_gallery_author_registered,
            'creation_date'                                     => $creation_gallery_date,
            'current_date'                                      => $current_date,
            'current_time'                                      => $current_time,
            'current_day'                                       => $current_day,
            'current_month'                                     => $current_month,
            'current_gallery_title'                             => $current_gallery_title,
            'current_gallery_category_title'                    => $current_gallery_category_title,
            'current_gallery_category_description'              => $current_gallery_category_description,
            'current_gallery_page_link'                         => $gallery_current_page_link_html,
            'admin_email'                                       => $super_admin_email,
            'post_author_nickname'                              => $post_author_nickname,
            'post_author_first_name'                            => $post_author_first_name,
            'post_author_last_name'                             => $post_author_last_name,
            'post_author_email'                                 => $post_author_email,
            'post_author_display_name'                          => $post_author_display_name,
            'post_author_website_url'                           => $post_author_website_url,
            'post_author_roles'                                 => $post_author_roles,
            'post_title'                                        => $post_title,
            'post_id'                                           => $current_post_id,
            'site_title'                                        => $get_site_title,
            'site_description'                                  => $get_site_description,
            'home_page_url'                                     => $home_page_url,
        );      

        $description = $this->ays_gallery_replace_message_variables($description, $message_data);
        
        if($show_gal_title == "on"){
            $show_gallery_title = "<h2 class='ays_gallery_title'>" . stripslashes($title) . "</h2>";
        }else{
            $show_gallery_title = "";
        }
        
        if($show_gal_title_mobile == "on"){
            $show_gallery_title_mobile = "<h2 class='ays_gallery_title'>" . stripslashes($title) . "</h2>";
        }else{
            $show_gallery_title_mobile = "";
        }


        if($show_gal_desc == "on"){
            $show_gallery_desc = "<h4 class='ays_gallery_description'>" . stripslashes($description) . "</h4>";
        }else{
            $show_gallery_desc = "";
        }

        if($show_gal_desc_mobile == "on"){
            $show_gallery_desc_mobile = "<h4 class='ays_gallery_description'>" . stripslashes($description) . "</h4>";
        }else{
            $show_gallery_desc_mobile = "";
        }

        if($show_gal_title != "on" && $show_gal_desc != "on"){
            $show_gallery_head = "";
        }else{
            $show_gallery_head = "<div class='ays_gallery_header'>
                                    $show_gallery_title
                                    $show_gallery_desc
                                </div>";
        }

        if($show_gal_title_mobile != "on" && $show_gal_desc_mobile != "on"){
            $show_gallery_head_mobile = "";
        }else{
            $show_gallery_head_mobile = "<div class='ays_gallery_header ays_gallery_header_mobile'>
                                    $show_gallery_title_mobile
                                    $show_gallery_desc_mobile
                                </div>";
        }

        if($ays_images_border === "on"){
            $show_images_with_border = "border: ".$ays_images_border_width."px ".$ays_images_border_style." ".$ays_images_border_color.";";
            $show_images_with_border_mobile = "border: ".$ays_images_border_width_mobile."px ".$ays_images_border_style_mobile." ".$ays_images_border_color_mobile." !important;";
        }else{
            $show_images_with_border = "border: none";
            $show_images_with_border_mobile = "border: none";
        }
        $gallery_view = "<div class='ays_gallery_container_".$id."' style='width: ".$ays_width."'>".$show_gallery_head.$show_gallery_head_mobile.
            $show_gallery_filter_cat.$show_search_img;
        
        switch( $view ){
            case "mosaic":
                
                $gallery_image_sizes = '';
                $gallery_view .= "<div class='mosaic_".$id."' id='ays_mosaic_".$id."' style='clear:both;'>";

                foreach ($images_new as $key => $mosaic_column){
                    if($show_title == 'on' && $image_titles[$key] != ''){
                        if($show_with_date == 'on'){
                            $ays_show_with_date = "<span>".date( "F d, Y", intval($image_dates[$key]))."</span>";
                        }else{
                            $ays_show_with_date = "";
                        }
                        $ays_show_title = "<div class='ays_image_title'>
                                                <span>".wp_unslash($image_titles[$key])."</span>
                                                $ays_show_with_date
                                             </div>";
                    }else{
                        $ays_show_title = '';
                    }

                    if($image_urls[$key] == ""){
                        $image_url = "";
                    }else{
                        $image_url = "<button type='button' data-url='".$image_urls[$key]."' class='ays_image_url'><i class='ays_gpg_fa ays_fa_for_gallery ays_gpg_fa_link'></i></button>";
                    }
                    
                   if($show_title_on == 'gallery_image'){
                        $hiconpos = ($show_title=='on')?" style='margin-bottom:40px;' ":"";
                        if($disable_lightbox){

                        $show_title_in_hover = "<div class='ays_hover_mask animated'><div $hiconpos>".$hover_icon."".$image_url."</div></div> $ays_show_title ";
                        }elseif($image_url == ''){
                            $show_title_in_hover = "<div class=''><div $hiconpos>".$image_url."</div></div> $ays_show_title ";
                        }else{
                            $dataurl = '';
                            $class_link_whole_image_url = '';
                            if($link_on_whole_img){
                                $dataurl = $image_urls[$key];
                                $class_link_whole_image_url = 'ays_link_whole_image_url';
                            }
                            
                            $show_title_in_hover = "<div class='ays_hover_mask animated $class_link_whole_image_url' data-url='" .$dataurl. "'><div $hiconpos>".$image_url."</div></div> $ays_show_title ";
                           
                        }
                    }elseif($show_title_on == 'image_hover'){
                        if($disable_lightbox){

                        $show_title_in_hover = "<div class='ays_hover_mask animated'>
                            <div>".$hover_icon."".$image_url."</div>
                            $ays_show_title 
                        </div>";
                        }elseif($image_url == ''){
                            $show_title_in_hover = "<div class=''>
                                 <div>".$image_url."</div>
                                 $ays_show_title 
                            </div>";
                        }
                        else{
                            $dataurl = '';
                            $class_link_whole_image_url = '';
                            if($link_on_whole_img){
                                $dataurl = $image_urls[$key];
                                $class_link_whole_image_url = 'ays_link_whole_image_url';
                            }
                            $show_title_in_hover = "<div class='ays_hover_mask animated $class_link_whole_image_url' data-url='" .$dataurl. "'>
                                 <div>".$image_url."</div>
                                 $ays_show_title 
                            </div>";
                        }
                       
                    }

                    
                    // $show_title_in_hover = $disable_lightbox ? $show_title_in_hover : '';

                    if($images_loading == 'current_loaded'){
                        $current_image = '';
                    }else{
                        $current_image = $mosaic_column;
                    }

                    $ays_caption = "";
                    $ays_data_sub_html = "";
                    if($ays_show_caption || $ays_show_caption_mobile){
                        $ays_caption = "<div class='ays_caption_wrap'>
                                    <div class='ays_caption'>
                                        <h4>".$image_titles[$key]."</h4>
                                        <p>" . wp_unslash($image_descs[$key]) . "</p>
                                    </div>
                                </div>";
                        $ays_data_sub_html = " data-sub-html='.ays_caption_wrap' ";
                    }

                    if (empty($mosaic_column)) {
                        $wh_attr = '';
                    }else{
                        $img_attr = getimagesize($mosaic_column);
                        $wh_attr = " width='".$img_attr[0]."' height='".$img_attr[1]."' ";
                    }
                    $gallery_view .= "<div class='item withImage ays_mosaic_column_item_".$id." ays_count_views' ".$wh_attr." data-src='" . $images[$key] . "' data-desc='" . $image_titles[$key] ." ". $image_alts[$key] ." ". $image_descs[$key] ."' ".$ays_data_sub_html.">";
                         $gallery_view .= "<img src='" . $current_image . "' alt='" . wp_unslash($image_alts[$key]) . "' />
                            $ays_caption
                            <div class='ays_image_loading_div'>$ays_images_loader</div>
                             $show_title_in_hover
                            <a href='javascript:void(0);'></a>
                          </div>";
                }
                $gallery_view .= "
                </div><div style='clear:both;'></div>";
                break;
            case "grid":
                $gallery_view .= "<div class='ays_grid_row' id='ays_grid_row_".$id."'>";
                foreach ($images_new as $key => $image){
                    if($show_title == 'on' && $image_titles[$key] != ''){
                        if($show_with_date == 'on'){
                            $ays_show_with_date = "<span>".date( "F d, Y", intval($image_dates[$key]))."</span>";
                        }else{
                            $ays_show_with_date = "";
                        }
                        $ays_show_title = "<div class='ays_image_title'>
                                                <span>".wp_unslash($image_titles[$key])."</span>
                                                $ays_show_with_date
                                             </div>";
                    }else{
                        $ays_show_title = '';
                    }

                    if (isset($images_categories[$key])) {
                        if($images_categories[$key] == ""){
                            $images_cat_data_id = "";
                        }else{
                            $img_cat_id = explode(',', $images_categories[$key]);                        
                            $img_cat_ids = implode(" ", $img_cat_id);
                            $images_cat_data_id = " data-cat='".wp_unslash($img_cat_ids)."' ";
                        }                        
                    }else{
                        $images_cat_data_id = "";
                    }
                    
                    if($image_urls[$key] == ""){
                        $image_url = "";
                    }else{
                        $image_url = "<button type='button' data-url='".$image_urls[$key]."' class='ays_image_url'><i class='ays_gpg_fa ays_fa_for_gallery ays_gpg_fa_link'></i></button>";
                    }
                    if($show_title_on == 'gallery_image'){
                        $hiconpos = ($show_title=='on')?" style='margin-bottom:40px;' ":"";
                        if($disable_lightbox){

                        $show_title_in_hover = "<div class='ays_hover_mask animated'><div $hiconpos>".$hover_icon."".$image_url."</div></div> $ays_show_title ";
                        }elseif($image_url == ''){
                            $show_title_in_hover = "<div class=''><div $hiconpos>".$image_url."</div></div> $ays_show_title ";
                        }else{
                            $dataurl = '';
                            $class_link_whole_image_url = '';
                            if($link_on_whole_img){
                                $dataurl = $image_urls[$key];
                                $class_link_whole_image_url = 'ays_link_whole_image_url';
                            }
                            
                            $show_title_in_hover = "<div class='ays_hover_mask animated $class_link_whole_image_url' data-url='" .$dataurl. "'><div $hiconpos>".$image_url."</div></div> $ays_show_title ";
                        }
                    }elseif($show_title_on == 'image_hover'){
                        if($disable_lightbox){

                        $show_title_in_hover = "<div class='ays_hover_mask animated'>
                            <div>".$hover_icon."".$image_url."</div>
                            $ays_show_title 
                        </div>";
                        }elseif($image_url == ''){
                            $show_title_in_hover = "<div class=''>
                                 <div>".$image_url."</div>
                                 $ays_show_title 
                            </div>";
                        }
                        else{
                            $dataurl = '';
                            $class_link_whole_image_url = '';
                            if($link_on_whole_img){
                                $dataurl = $image_urls[$key];
                                $class_link_whole_image_url = 'ays_link_whole_image_url';
                            }
                            $show_title_in_hover = "<div class='ays_hover_mask animated $class_link_whole_image_url' data-url='" .$dataurl. "'>
                                 <div>".$image_url."</div>
                                 $ays_show_title 
                            </div>";
                        }
                       
                    }

                    // $show_title_in_hover = $disable_lightbox ? $show_title_in_hover : '';

                    if($images_loading == 'current_loaded'){
                        $current_image = '';
                    }else{
                        $current_image = $image;
                    }

                    $ays_caption = "";
                    $ays_data_sub_html = "";
                    if($ays_show_caption || $ays_show_caption_mobile){
                        $ays_caption = "<div class='ays_caption_wrap'>
                                    <div class='ays_caption'>
                                        <h4>".$image_titles[$key]."</h4>
                                        <p>" . wp_unslash($image_descs[$key]) . "</p>
                                    </div>
                                </div>";
                        $ays_data_sub_html = " data-sub-html='.ays_caption_wrap' ";
                    }
                    $gallery_view .="<div class='ays_grid_column_".$id." ays_count_views' style='width: calc(".($column_width)."% - ".($images_distance)."px);' ".$images_cat_data_id." data-src='" . $images[$key] . "' data-desc='" . $image_titles[$key] ." ". $image_alts[$key] ." ". $image_descs[$key] ."' ".$ays_data_sub_html.">
                                    <img class='ays_gallery_image' src='" . $current_image . "' alt='" . wp_unslash($image_alts[$key]) . "'/>
                                    $ays_caption
                                    <div class='ays_image_loading_div'>$ays_images_loader</div>
                                    $show_title_in_hover
                                    <a href='javascript:void(0);'></a>
                                </div>";
                }
                $gallery_view .= "</div>";
                break;
            case "masonry":
                $gallery_view .= "<div class='ays_masonry_grid' id='ays_masonry_grid_".$id."'><div class='ays_masonry_grid-sizer'></div>";
                foreach($images_new as $key=>$image){
                    if($show_title == 'on' && $image_titles[$key] != ''){
                        if($show_with_date == 'on'){
                            $ays_show_with_date = "<span>".date( "F d, Y", intval($image_dates[$key]))."</span>";
                        }else{
                            $ays_show_with_date = "";
                        }
                        $ays_show_title = "<div class='ays_image_title'>
                                                <span>".wp_unslash($image_titles[$key])."</span>
                                                $ays_show_with_date
                                             </div>";
                    }else{
                        $ays_show_title = '';
                    }

                    if($image_urls[$key] == ""){
                        $image_url = "";
                    }else{
                        $image_url = "<button type='button' data-url='".$image_urls[$key]."' class='ays_image_url'><i class='ays_gpg_fa ays_fa_for_gallery ays_gpg_fa_link'></i></button>";
                    }
                   if($show_title_on == 'gallery_image'){
                        $hiconpos = ($show_title=='on')?" style='margin-bottom:40px;' ":"";
                        if($disable_lightbox){

                            $show_title_in_hover = "<div class='ays_hover_mask animated'><div $hiconpos>".$hover_icon."".$image_url."</div></div> $ays_show_title ";
                        }elseif($image_url == ''){
                            $show_title_in_hover = "<div class=''><div $hiconpos>".$image_url."</div></div> $ays_show_title ";
                        }else{
                            $dataurl = '';
                            $class_link_whole_image_url = '';
                            if($link_on_whole_img){
                                $dataurl = $image_urls[$key];
                                $class_link_whole_image_url = 'ays_link_whole_image_url';
                            }
                            
                            $show_title_in_hover = "<div class='ays_hover_mask animated $class_link_whole_image_url' data-url='" .$dataurl. "'><div $hiconpos>".$image_url."</div></div> $ays_show_title ";
                        }
                    }elseif($show_title_on == 'image_hover'){
                        if($disable_lightbox){

                        $show_title_in_hover = "<div class='ays_hover_mask animated'>
                            <div>".$hover_icon."".$image_url."</div>
                            $ays_show_title 
                        </div>";
                        }elseif($image_url == ''){
                            $show_title_in_hover = "<div class=''>
                                 <div>".$image_url."</div>
                                 $ays_show_title 
                            </div>";
                        }
                        else{
                           $dataurl = '';
                            $class_link_whole_image_url = '';
                            if($link_on_whole_img){
                                $dataurl = $image_urls[$key];
                                $class_link_whole_image_url = 'ays_link_whole_image_url';
                            }
                            $show_title_in_hover = "<div class='ays_hover_mask animated $class_link_whole_image_url' data-url='" .$dataurl. "'>
                                 <div>".$image_url."</div>
                                 $ays_show_title 
                            </div>";
                        }
                       
                    }

                    // $show_title_in_hover = $disable_lightbox ? $show_title_in_hover : '';

                    if($images_loading == 'current_loaded'){
                        $current_image = '';
                    }else{
                        $current_image = $image;
                    }
                    
                    $ays_caption = "";
                    $ays_data_sub_html = "";
                    if($ays_show_caption || $ays_show_caption_mobile){
                        $ays_caption = "<div class='ays_caption_wrap'>
                                    <div class='ays_caption'>
                                        <h4>".$image_titles[$key]."</h4>
                                        <p>" . wp_unslash($image_descs[$key]) . "</p>
                                    </div>
                                </div>";
                        $ays_data_sub_html = " data-sub-html='.ays_caption_wrap' ";
                    }
                    $gallery_view .= "<div class='ays_masonry_grid-item ays_masonry_item_".$id." ays_count_views' data-src='" . $images[$key] . "' data-desc='" . $image_titles[$key] ." ". $image_alts[$key] ." ". $image_descs[$key] ."' ".$ays_data_sub_html.">
                                <img src='". $current_image ."' alt='".$image_alts[$key]."' box-shadow: none;'>
                                $ays_caption
                                <div class='ays_image_loading_div'>$ays_images_loader</div>
                                $show_title_in_hover
                                <a href='javascript:void(0);'></a>
                            </div>";
                }
                $gallery_view .= "</div>";
                break;
            default:
                $gallery_view .= "<div class='ays_grid_row' id='ays_grid_row_".$id."'>";
                foreach ($images_new as $key => $image){
                    if($show_title == 'on' && $image_titles[$key] != ''){
                        if($show_with_date == 'on'){
                            $ays_show_with_date = "<span>".date( "F d, Y", intval($image_dates[$key]))."</span>";
                        }else{
                            $ays_show_with_date = "";
                        }
                        $ays_show_title = "<div class='ays_image_title'>
                                                <span>".wp_unslash($image_titles[$key])."</span>
                                                $ays_show_with_date
                                             </div>";
                    }else{
                        $ays_show_title = '';
                    }

                    if($image_urls[$key] == ""){
                        $image_url = "";
                    }else{
                        $image_url = "<button type='button' data-url='".$image_urls[$key]."' class='ays_image_url'><i class='ays_gpg_fa ays_fa_for_gallery ays_gpg_fa_link'></i></button>";
                    }
                    if($show_title_on == 'gallery_image'){
                        $hiconpos = ($show_title=='on')?" style='margin-bottom:40px;' ":"";
                        if($disable_lightbox){

                        $show_title_in_hover = "<div class='ays_hover_mask animated'><div $hiconpos>".$hover_icon."".$image_url."</div></div> $ays_show_title ";
                        }elseif($image_url == ''){
                            $show_title_in_hover = "<div class=''><div $hiconpos>".$image_url."</div></div> $ays_show_title ";
                        }else{
                           $dataurl = '';
                            $class_link_whole_image_url = '';
                            if($link_on_whole_img){
                                $dataurl = $image_urls[$key];
                                $class_link_whole_image_url = 'ays_link_whole_image_url';
                            }
                            
                            $show_title_in_hover = "<div class='ays_hover_mask animated $class_link_whole_image_url' data-url='" .$dataurl. "'><div $hiconpos>".$image_url."</div></div> $ays_show_title ";
                        }
                    }elseif($show_title_on == 'image_hover'){
                        if($disable_lightbox){

                        $show_title_in_hover = "<div class='ays_hover_mask animated'>
                            <div>".$hover_icon."".$image_url."</div>
                            $ays_show_title 
                        </div>";
                        }elseif($image_url == ''){
                            $show_title_in_hover = "<div class=''>
                                 <div>".$image_url."</div>
                                 $ays_show_title 
                            </div>";
                        }
                        else{
                            $dataurl = '';
                            $class_link_whole_image_url = '';
                            if($link_on_whole_img){
                                $dataurl = $image_urls[$key];
                                $class_link_whole_image_url = 'ays_link_whole_image_url';
                            }
                            $show_title_in_hover = "<div class='ays_hover_mask animated $class_link_whole_image_url' data-url='" .$dataurl. "'>
                                 <div>".$image_url."</div>
                                 $ays_show_title 
                            </div>";
                        }
                       
                    }
                    
                    // $show_title_in_hover = $disable_lightbox ? $show_title_in_hover : '';

                    if($images_loading == 'current_loaded'){
                        $current_image = '';
                    }else{
                        $current_image = $image;
                    }

                    $ays_caption = "";
                    $ays_data_sub_html = "";
                    if($ays_show_caption || $ays_show_caption_mobile){
                        $ays_caption = "<div class='ays_caption_wrap'>
                                    <div class='ays_caption'>
                                        <h4>".$image_titles[$key]."</h4>
                                        <p>" . wp_unslash($image_descs[$key]) . "</p>
                                    </div>
                                </div>";
                        $ays_data_sub_html = " data-sub-html='.ays_caption_wrap' ";
                    }
                    $gallery_view .="<div class='ays_grid_column_".$id."' style='width: calc(".($column_width)."% - ".($images_distance)."px);' data-src='" . $images[$key] . "' data-desc='" . $image_titles[$key] ." ". $image_alts[$key] ." ". $image_descs[$key] ."' ".$ays_data_sub_html.">
                                    <img class='ays_gallery_image' src='" . $current_image . "' alt='" . wp_unslash($image_alts[$key]) . "'/>
                                    $ays_caption
                                    <div class='ays_image_loading_div'>$ays_images_loader</div>
                                    $show_title_in_hover
                                    <a href='javascript:void(0);'></a>
                                </div>";
                }
                $gallery_view .= "</div>";
                break;
        }
        if($images_loading == 'current_loaded'){
            $gallery_view .= "<script>
                if(typeof aysGalleryOptions === 'undefined'){
                    var aysGalleryOptions = {};
                }
                if(typeof aysGalleryOptions.galleryImages === 'undefined'){
                    aysGalleryOptions.galleryImages = [];
                }
                aysGalleryOptions.galleryImages[".$id."] = '" . base64_encode( json_encode( $images_new ) ) . "';
            </script>";
        }       
        
        $title_pos = (isset($gallery_options['title_position']) && $gallery_options['title_position'] !== null) ? $gallery_options['title_position'] : 'bottom';
        

        if ($title_pos == 'top') {
            $title_pos_bottom = 'bottom: unset;';
            $title_pos_top = 'top: 0;';
        }else{
            $title_pos_top = 'top: unset;';
            $title_pos_bottom = 'bottom: 0;';
        }

        // Enable Gallery hover Color
        $hover_color = (isset($gallery_options['hover_color']) && $gallery_options['hover_color'] !== null) ? $gallery_options['hover_color'] : '#000';        

        // Enable Gallery hover Color Mobile
        $gallery_options['enable_hover_color_mobile'] = ( isset( $gallery_options['enable_hover_color_mobile'] ) && $gallery_options['enable_hover_color_mobile'] == 'off') ? false : true;
        
        // Gallery hover Color Mobile
        if ( $gallery_options['enable_hover_color_mobile'] ) {
            $hover_color_mobile = ( isset( $gallery_options['hover_color_mobile'] ) && $gallery_options['hover_color_mobile'] != '' ) ?  stripslashes( esc_attr( $gallery_options['hover_color_mobile'] ) ) : $hover_color;
        } else {
            $hover_color_mobile = $hover_color;
        }

        $hover_scale = (isset($gallery_options['hover_scale']) && $gallery_options['hover_scale'] !== null) ? $gallery_options['hover_scale'] : 'no';

        //Hover scale animation Speed
        $hover_scale_animation_speed = (isset($gallery_options['hover_scale_animation_speed']) && $gallery_options['hover_scale_animation_speed'] !== '') ? abs($gallery_options['hover_scale_animation_speed']) : 1;

        // Hover animation Speed        
        $hover_animation_speed = (isset($gallery_options['hover_animation_speed']) && $gallery_options['hover_animation_speed'] !== '') ? abs( $gallery_options['hover_animation_speed'] ) : 0.5;

        // Enable Hover animation Speed Mobile
        $gallery_options['enable_hover_animation_speed_mobile'] = ( isset( $gallery_options['enable_hover_animation_speed_mobile'] ) && $gallery_options['enable_hover_animation_speed_mobile'] == 'off' ) ? false : true;

        // Hover animation Speed Mobile
        if ( $gallery_options['enable_hover_animation_speed_mobile'] ) {
            $hover_animation_speed_mobile = ( isset( $gallery_options['hover_animation_speed_mobile' ] ) && $gallery_options['hover_animation_speed_mobile' ] != '' ) ?  abs( $gallery_options['hover_animation_speed_mobile' ] ) : $hover_animation_speed;
        } else {
            $hover_animation_speed_mobile = $hover_animation_speed;
        }

        $filter_thubnail = (isset($gallery_options['filter_thubnail']) && $gallery_options['filter_thubnail'] == "on") ? true : false;

        // Filter for thumbnail
        $filter_thubnail_opt = ( isset( $gallery_options['filter_thubnail_opt'] ) ) ? $gallery_options['filter_thubnail_opt'] : 'none';

        // Enable Filter for thumbnail Mobile
        $gallery_options['enable_filter_thubnail_opt_mobile'] = ( isset( $gallery_options['enable_filter_thubnail_opt_mobile'] ) && $gallery_options['enable_filter_thubnail_opt_mobile'] == 'off' ) ? false : true;

        // Filter for thumbnail Mobile
        if ( $gallery_options['enable_filter_thubnail_opt_mobile'] ) {
            $filter_thubnail_opt_mobile = ( isset( $gallery_options['filter_thubnail_opt_mobile' ] ) && $gallery_options['filter_thubnail_opt_mobile' ] != '' ) ?  sanitize_text_field( $gallery_options['filter_thubnail_opt_mobile' ] ) : $filter_thubnail_opt;
        } else {
            $filter_thubnail_opt_mobile = $filter_thubnail_opt;
        }

        // Enable Filter for lightbox
        $filter_lightbox_opt = (isset($gal_lightbox_options['filter_lightbox_opt'])) ? $gal_lightbox_options['filter_lightbox_opt'] : 'none';

        // Enable Filter for lightbox Mobile
        $gal_lightbox_options['enable_filter_lightbox_opt_mobile'] = ( isset( $gal_lightbox_options['enable_filter_lightbox_opt_mobile'] ) && $gal_lightbox_options['enable_filter_lightbox_opt_mobile'] == 'off' ) ? false : true;

        // Filter for lightbox Mobile
        if ( $gal_lightbox_options['enable_filter_lightbox_opt_mobile'] ) {
            $filter_lightbox_opt_mobile = ( isset( $gal_lightbox_options['filter_lightbox_opt_mobile' ] ) && $gal_lightbox_options['filter_lightbox_opt_mobile' ] != '' ) ?  sanitize_text_field( $gal_lightbox_options['filter_lightbox_opt_mobile' ] ) : $filter_lightbox_opt;
        } else {
            $filter_lightbox_opt_mobile = $filter_lightbox_opt;
        }

        switch ($filter_thubnail_opt) {
            case 'blur':
                $gpg_filter_image = 'blur(3px)';
                break;
            case 'brightness':
                $gpg_filter_image = 'brightness(200%)';
                break;
            case 'contrast':
                $gpg_filter_image = 'contrast(200%)';
                break;
            case 'grayscale':
                $gpg_filter_image = 'grayscale(100%)';
                break;
            case 'hue_rotate':
                $gpg_filter_image = 'hue-rotate(90deg)';
                break;
            case 'invert':
                $gpg_filter_image = 'invert(100%)';
                break;
            case 'opacity':
                $gpg_filter_image = 'opacity(60%)';
                break;
            case 'saturate':
                $gpg_filter_image = 'saturate(8)';
                break;
            case 'sepia':
                $gpg_filter_image = 'sepia(100%)';
                break;                
            default:
                $gpg_filter_image = 'none';
                    break;
        }      

        switch ( $filter_thubnail_opt_mobile ) {
            case 'blur':
                $gpg_filter_image_mobile = 'blur(3px)';
                break;
            case 'brightness':
                $gpg_filter_image_mobile = 'brightness(200%)';
                break;
            case 'contrast':
                $gpg_filter_image_mobile = 'contrast(200%)';
                break;
            case 'grayscale':
                $gpg_filter_image_mobile = 'grayscale(100%)';
                break;
            case 'hue_rotate':
                $gpg_filter_image_mobile = 'hue-rotate(90deg)';
                break;
            case 'invert':
                $gpg_filter_image_mobile = 'invert(100%)';
                break;
            case 'opacity':
                $gpg_filter_image_mobile = 'opacity(60%)';
                break;
            case 'saturate':
                $gpg_filter_image_mobile = 'saturate(8)';
                break;
            case 'sepia':
                $gpg_filter_image_mobile = 'sepia(100%)';
                break;                
            default:
                $gpg_filter_image_mobile = 'none';
                    break;
        }

        switch ( $filter_lightbox_opt ) {
            case 'blur':
                $gpg_filter_lightbox_image = 'blur(3px)';
                break;
            case 'brightness':
                $gpg_filter_lightbox_image = 'brightness(200%)';
                break;
            case 'contrast':
                $gpg_filter_lightbox_image = 'contrast(200%)';
                break;
            case 'grayscale':
                $gpg_filter_lightbox_image = 'grayscale(100%)';
                break;
            case 'hue_rotate':
                $gpg_filter_lightbox_image = 'hue-rotate(90deg)';
                break;
            case 'invert':
                $gpg_filter_lightbox_image = 'invert(100%)';
                break;
            case 'saturate':
                $gpg_filter_lightbox_image = 'saturate(8)';
                break;
            case 'sepia':
                $gpg_filter_lightbox_image = 'sepia(100%)';
                break;                
            default:
                $gpg_filter_lightbox_image = 'none';
                    break;
        }

        switch ( $filter_lightbox_opt_mobile ) {
            case 'blur':
                $gpg_filter_lightbox_image_mobile = 'blur(3px)';
                break;
            case 'brightness':
                $gpg_filter_lightbox_image_mobile = 'brightness(200%)';
                break;
            case 'contrast':
                $gpg_filter_lightbox_image_mobile = 'contrast(200%)';
                break;
            case 'grayscale':
                $gpg_filter_lightbox_image_mobile = 'grayscale(100%)';
                break;
            case 'hue_rotate':
                $gpg_filter_lightbox_image_mobile = 'hue-rotate(90deg)';
                break;
            case 'invert':
                $gpg_filter_lightbox_image_mobile = 'invert(100%)';
                break;
            case 'saturate':
                $gpg_filter_lightbox_image_mobile = 'saturate(8)';
                break;
            case 'sepia':
                $gpg_filter_lightbox_image_mobile = 'sepia(100%)';
                break;                
            default:
                $gpg_filter_lightbox_image_mobile = 'none';
                    break;
        }

        if ($hover_scale == "yes") {
            $images_hover_scale = "div.ays_grid_row div.ays_grid_column_".$id.":hover, div.ays_masonry_grid-item.ays_masonry_item_".$id.":hover, div.ays_mosaic_column_item_".$id.":hover {
                    /* filter: drop-shadow(4px 4px 4px black);*/
                    box-shadow: 4px 4px 4px black;                 
                    transform: scale(1.05);
                    transition-duration: ".$hover_scale_animation_speed."s;
                    z-index: 10;}";
        }else{
            $images_hover_scale = "";
        }

        $gpg_resp_width         = isset($gallery_options['resp_width']) && $gallery_options['resp_width'] == "on" ? true :false;

        if ($gpg_resp_width) {
            $ays_thumb_height_mobile = "";
            $ays_thumb_height_desktop = "";
        }

        $gallery_options['enable_rtl_direction']  = (isset($gallery_options['enable_rtl_direction']) && $gallery_options['enable_rtl_direction'] == 'on' ) ? $gallery_options['enable_rtl_direction'] : 'off';
        $enable_rtl_direction  = (isset($gallery_options['enable_rtl_direction']) && $gallery_options['enable_rtl_direction'] == 'on' ) ? true : false;
      
        if ( isset( $gallery_options['enable_rtl_direction_mobile'] ) ) {
            $enable_rtl_direction_mobile  = ( isset( $gallery_options['enable_rtl_direction_mobile'] ) && $gallery_options['enable_rtl_direction_mobile'] == 'on' ) ? true : false;
        } else {
            $enable_rtl_direction_mobile = $enable_rtl_direction;
        }

        $rtl_style = '';
        $search_img = '';
        if($enable_rtl_direction){
            $rtl_style = '
                text-align: right;
                direction: rtl;
            ';
            $search_img = '
                justify-content: flex-start;
            ';
        }else{
            $rtl_style  = '';
            $search_img = '';
        }

        if($enable_rtl_direction_mobile){
            $rtl_style_mobile = '
                text-align: right;
                direction: rtl;
            ';            
        }else{
            $rtl_style_mobile = '
                text-align: left;
                direction: ltr;
            ';
        }

        $date_on = '';
        $gallery_view .= "
        </div>
            <style>                
                .lg-outer, .lg-backdrop {
                    z-index: 999999999999 !important;
                }
                .ays_gallery_container_".$id." {
                    max-width: 100%;
                    transition: .5s ease-in-out;
                    animation-duration: .5s;
                    position: static!important;
                    ".$rtl_style.";
                }
                .mosaic_".$id." {
                    padding: 6px;
                    max-width: 100%;
                }

                .mosaic_".$id." a {
                    width: 100%;
                    height: 100%;
                }

                .ays_masonry_item_".$id."{
                    width: calc(".($column_width - 0.001)."% - ".($images_distance)."px);
                    margin-bottom: ".$images_distance."px !important;
                    position: relative;
                }                

                .ays_image_title {                    
                    ".$title_pos_top."
                    ".$title_pos_bottom."
                    ".$date_on.";
                }              

                .ays_gallery_container_".$id." .ays_gallery_header h2.ays_gallery_title{
                    color:".$gallery_title_color."
                }               

                .ays_gallery_container_".$id." .ays_gallery_header h4.ays_gallery_description{
                    color:".$gallery_desc_color."
                }           

                .ays_image_title>span {
                    font-size:".$thumbnail_title_size."px;
                    color:".$thumbnail_title_color."
                }

                .ays_masonry_item_".$id." a, .ays_masonry_item_".$id.":hover,
                .mosaic_".$id." a, .mosaic_".$id.":hover {
                   box-shadow: none;
                }
                .ays_mosaic_column_item_".$id." {
                    font-size: 0;
                    margin-bottom: 0;
                    margin-right: 0;
                    overflow: hidden;
                    perspective: 200px;
                    box-sizing: border-box;
                }
                
                .ays_masonry_item_".$id." img,
                .ays_mosaic_column_item_".$id." img {
                    width: 100%;
                    max-width: 100%;
                    height: 100%;
                    margin: 0 auto;
                    object-fit: cover;
                }

                .ays_grid_column_".$id.":nth-child(".$columns."n) {
                    margin-right:0px;
                }

                div.ays_grid_row div.ays_grid_column_".$id." {
                    height: {$ays_thumb_height_desktop}px;
                    min-height: {$ays_thumb_height_desktop}px;
                    background-size: cover;
                    margin-bottom: ". ( $images_distance/2 ) ."px;
                    margin-right: ". ( $images_distance/2 ) ."px;
                    background-position: center;
                    position: relative;
                    z-index: 1;
                    overflow: hidden;
                    transition: .5s ease-in-out;
                    perspective: 200px;
                    line-height: 0;
                }

                .ays_gallery_body_".$id." .ays_gallery_image, .ays_masonry_grid-item img, 
                .ays_mosaic_column_item_".$id." img, 
                .ays_masonry_item_".$id." img{
                    filter: ".$gpg_filter_image.";
                }

                .ays_gpg_lightbox_".$id." .lg-image, .ays_gpg_lightbox_".$id." .lg-thumb-item img{
                    filter: ".$gpg_filter_lightbox_image.";
                }
                
                ".$images_hover_scale."
                
                div.ays_masonry_grid div.ays_masonry_item_".$id.",
                div.ays_grid_row div.ays_grid_column_".$id." {
                    $show_images_with_border
                }

                div.ays_masonry_grid div.ays_masonry_item_".$id." .ays_image_title,
                div.mosaic_".$id." .ays_image_title,
                div.ays_grid_row div.ays_grid_column_".$id." .ays_image_title                
                {
                    background-color: ".$lightbox_color.";
                    background-color: ".$lightbox_color_rgba.";
                    z-index: 999999;
                }                

                div.ays_grid_row div.ays_grid_column_".$id." > img {
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                    object-position: ".$gallery_img_position.";
                }

                div.ays_masonry_grid div.ays_masonry_item_".$id." a,
                div.ays_grid_row div.ays_grid_column_".$id." a {
                    display: block;
                    z-index: 3;
                    box-shadow: none;
                }
                
                div.ays_grid_row div.ays_grid_column_".$id." a:hover{
                    box-shadow: none;
                }
                
                div.ays_masonry_grid div.ays_masonry_item_".$id.":hover,
                div.mosaic_".$id." div.ays_mosaic_column_item_".$id.":hover,
                div.ays_grid_row div.ays_grid_column_".$id.":hover{
                    cursor: pointer;
                }

                div.mosaic_".$id." .ays_mosaic_column_item_".$id." > div.ays_hover_mask {
                    font-size: 40px !important;
                }
                div.ays_masonry_grid div.ays_masonry_item_".$id." div.ays_hover_mask i.ays_gpg_fa,
                div.ays_masonry_grid div.ays_masonry_item_".$id." div.ays_hover_mask .ays_gpg_fa,
                div.ays_grid_row div.ays_grid_column_".$id." div.ays_hover_mask i.ays_gpg_fa,
                div.ays_grid_row div.ays_grid_column_".$id." div.ays_hover_mask .ays_gpg_fa,
                .mosaic_".$id." .ays_mosaic_column_item_".$id." div.ays_hover_mask i.ays_gpg_fa,
                .mosaic_".$id." .ays_mosaic_column_item_".$id." div.ays_hover_mask .ays_gpg_fa {
                    font-size: {$images_hover_icon_size}px !important;
                    opacity: 1 !important;
                }

                .ays_mosaic_column_".$id." {
                    width: 25%;
                    margin-right: 0;
                }
                div.ays_masonry_item_".$id.":hover > div.ays_hover_mask,
                div.mosaic_".$id." .ays_mosaic_column_item_".$id.":hover > div.ays_hover_mask,
                div.ays_grid_row div.ays_grid_column_".$id.":hover > div.ays_hover_mask {
                    opacity: 1 !important;
                    transition: all .5s;
                }
                
                div.mosaic_".$id." div.ays_mosaic_column_item_".$id.",
                div.ays_masonry_grid div.ays_masonry_item_".$id.",
                div.ays_grid_row div.ays_grid_column_".$id." {
                    border-radius: ". $images_b_radius ."px;
                    transition: transform 1s;
                }

                div.ays_masonry_item_".$id." div.ays_hover_mask,
                div.mosaic_".$id." div.ays_mosaic_column_item_".$id." div.ays_hover_mask,
                div.ays_grid_row div.ays_grid_column_".$id." div.ays_hover_mask {
                    background: ".$this->hex2rgba($hover_color, $hover_opacity).";
                    animation-duration: ".$hover_animation_speed."s !important;
                }
                
                div.ays_masonry_grid div.ays_masonry_item_".$id." div.ays_hover_mask .ays_image_url,
                div.mosaic_".$id." div.ays_mosaic_column_item_".$id." div.ays_hover_mask .ays_image_url,
                div.ays_grid_row div.ays_grid_column_".$id." div.ays_hover_mask .ays_image_url {
                    position: relative;
                    z-index: 10000;
                    padding: 0;
                    margin: auto;
                    background-color: transparent;
                    margin-left: 10px;
                    outline: 0;
                    border: none;
                    box-shadow: none;
                    cursor: pointer;
                }
                
                                
                div.ays_masonry_grid div.ays_masonry_item_".$id." div.ays_hover_mask .ays_image_url:hover *,
                div.mosaic_".$id." div.ays_mosaic_column_item_".$id." div.ays_hover_mask .ays_image_url:hover *,
                div.ays_grid_row div.ays_grid_column_".$id." div.ays_hover_mask .ays_image_url:hover * {
                    color: #ccc;
                }
                

                div.mosaic_".$id." a,
                div.ays_masonry_item_".$id." a,
                div.ays_grid_row div.ays_grid_column_".$id." a {
                    width: 100%;
                    height: 100%;
                    position: absolute;
                    top: 0;
                }                

                .ays_gallery_search_img{
                    ". $search_img_display ."
                    ". $search_img .";
                }
                .ays_gallery_header.ays_gallery_header_mobile{
                    display:none;        
                }
                div.ays_gpg_lightbox_".$id." div.lg-sub-html {
                    ". $ays_show_caption_style ."
                }

                @media screen and (max-width: 768px){

                    .ays_image_title > span {
                        font-size:". $thumbnail_title_size_mobile ."px;
                        color:". $thumbnail_title_color_mobile ."
                    }
                    .ays_gallery_header.ays_gallery_header_mobile{
                        display:block;
                    }
                    .ays_gallery_header:not(.ays_gallery_header_mobile){
                        display:none;
                    }
                    .ays_gallery_container_".$id." {
                        ".$rtl_style_mobile.";
                    }
                    .ays_gallery_body_". $id ." .ays_gallery_image, .ays_masonry_grid-item img, 
                    .ays_mosaic_column_item_". $id ." img, 
                    .ays_masonry_item_". $id ." img{
                        filter: ". $gpg_filter_image_mobile .";
                    }
                    .ays_grid_column_".$id.":nth-child(".$columns_mobile."n) {
                        margin-right: 0px !important;
                    }
                    .ays_grid_column_".$id.".ays_count_views {
                        width: calc(".($column_width_mobile)."% - ".($images_distance)."px) !important;
                    }
                    .ays_masonry_item_".$id."{
                        width: calc(".($column_width_mobile - 0.001)."% - ".($images_distance)."px) !important;
                    }
                    div.ays_grid_row div.ays_grid_column_".$id." {
                        height: {$ays_thumb_height_mobile}px;
                        min-height: {$ays_thumb_height_mobile}px;
                    }

                    div.ays_grid_row div.ays_grid_column_".$id." > img {
                        object-position: ".$gallery_img_position_mobile." !important;
                    }

                    .ays_gallery_container_". $id ." .ays_gallery_header h2.ays_gallery_title {
                        color:". $gallery_title_color_mobile ."
                    }

                    .ays_gallery_container_". $id ." .ays_gallery_header h4.ays_gallery_description {
                        color:". $gallery_desc_color_mobile ."
                    }

                    div.ays_masonry_grid div.ays_masonry_item_".$id." .ays_image_title,
                    div.mosaic_".$id." .ays_image_title,
                    div.ays_grid_row div.ays_grid_column_".$id." .ays_image_title                
                    {
                        background-color: ".$lightbox_color_mobile.";
                        background-color: ".$lightbox_color_mobile_rgba.";
                        z-index: 999999;
                    }

                    div.mosaic_".$id." div.ays_mosaic_column_item_".$id.",
                    div.ays_masonry_grid div.ays_masonry_item_".$id.",
                    div.ays_grid_row div.ays_grid_column_".$id." {
                        border-radius: ". $images_b_radius_mobile ."px;
                        transition: transform 1s;
                    }

                    div.ays_masonry_item_".$id." div.ays_hover_mask,
                    div.mosaic_".$id." div.ays_mosaic_column_item_".$id." div.ays_hover_mask,
                    div.ays_grid_row div.ays_grid_column_".$id." div.ays_hover_mask {
                        background: ". $this->hex2rgba( $hover_color_mobile, $hover_opacity_mobile ) .";
                        animation-duration: ".$hover_animation_speed_mobile."s !important;
                    }

                    .ays_gpg_lightbox_".$id." .lg-image, .ays_gpg_lightbox_".$id." .lg-thumb-item img{
                        filter: ". $gpg_filter_lightbox_image_mobile .";
                    }

                    .ays_gallery_search_img{
                        ". $search_img_display_mobile ."
                    }

                    div.ays_masonry_grid div.ays_masonry_item_".$id.",
                    div.ays_grid_row div.ays_grid_column_".$id." {
                        ". $show_images_with_border_mobile ."
                    }

                    div.ays_gpg_lightbox_".$id." div.lg-sub-html {
                        ". $ays_show_caption_mobile_style ."
                    }
                }

                ".stripslashes( htmlspecialchars_decode($custom_css))."
            </style>";
        $gallery_view = trim(str_replace(array("\n", "\r"), '', $gallery_view));
        $gallery_view = trim(preg_replace('/\s+/', ' ', $gallery_view));
        return $gallery_view;
    }

    private function array_split($array, $pieces) {
        if ($pieces < 2)
            return array($array);
        $newCount = ceil(count($array)/$pieces);
        $a = array_slice($array, 0, $newCount);
        $b = $this->array_split(array_slice($array, $newCount), $pieces-1);
        return array_merge(array($a),$b);
    }
    
    private function hex2rgba( $color, $opacity = false ) {

        $default = 'rgba(39, 174, 96, 0.5)';
        /**
         * Return default if no color provided
         */
        if( empty( $color ) ) {
            return $default;
        }
        /**
         * Sanitize $color if "#" is provided
         */
        if ( $color[0] == '#' ) {
            $color = substr( $color, 1 );
        }

        if ( substr( $color, 0, 4 ) == 'rgba' ) {
            return $color;
        }

        /**
         * Check if color has 6 or 3 characters and get values
         */
        if ( strlen($color) == 6 ) {
            $hex = array( $color[0] . $color[1], $color[2] . $color[3], $color[4] . $color[5] );
        } elseif ( strlen( $color ) == 3 ) {
            $hex = array( $color[0] . $color[0], $color[1] . $color[1], $color[2] . $color[2] );
        } else {
            return $default;
        }

        /**
         * [$rgb description]
         * @var array
         */
        $rgb =  array_map( 'hexdec', $hex );
        /**
         * Check if opacity is set(rgba or rgb)
         */
        if( $opacity ) {
            if( abs( $opacity ) > 1 )
                $opacity = 1.0;
                $output = 'rgba( ' . implode( "," ,$rgb ) . ',' . $opacity . ' )';
        } else {
            $output = 'rgb( ' . implode( "," , $rgb ) . ' )';
        }
        /**
         * Return rgb(a) color string
         */
        return $output;
    }

    private static function ays_gallery_get_user_ip() {

        $ipaddress = false;

        if (getenv('HTTP_CLIENT_IP')) {
            $ipaddress = getenv('HTTP_CLIENT_IP');
        } else if (getenv('HTTP_X_FORWARDED_FOR')) {
            $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
        } else if (getenv('HTTP_X_FORWARDED')) {
            $ipaddress = getenv('HTTP_X_FORWARDED');
        } else if (getenv('HTTP_FORWARDED_FOR')) {
            $ipaddress = getenv('HTTP_FORWARDED_FOR');
        } else if (getenv('HTTP_FORWARDED')) {
            $ipaddress = getenv('HTTP_FORWARDED');
        }

        if ( $ipaddress !== false && filter_var( $ipaddress, FILTER_VALIDATE_IP ) !== false ) {
            return $ipaddress;
        }

        $remote_address = getenv('REMOTE_ADDR');
        if ( $remote_address !== false && filter_var( $remote_address, FILTER_VALIDATE_IP ) !== false ) {
            return $remote_address;
        }

        return 'UNKNOWN';
    }

    function ays_gallery_wp_get_attachment_image_attributes($attr) {
        if ( isset( $attr ) && !is_array( $attr ) ) {
            $attr = '';
        }

        return $attr;
    }

    public function get_galleries_info(){
        global $wpdb;
        
        $galleries_table = esc_sql( $wpdb->prefix . "ays_gallery" );

        $user_id = get_current_user_id();

        if( $user_id < 1 ){ 
            return array();
        }        

        $sql = "SELECT id, title, description, category_ids as cat_id, images, gallery_url, options FROM $galleries_table";

        $results = $wpdb->get_results( $sql, "ARRAY_A" );
        
        return $results;

    }    

    public function ays_prepare_gallery_datas( $attr ){

        $gallery_infos = $this->get_galleries_info();
        $processed_gallery_infos = array();
        foreach( $gallery_infos as $val ){

            if ( ! empty( $val['images'] ) ) {
                $images_count = explode( '***', $val['images'] );
                $val['images_count'] = count( $images_count );
            }else{
                $val['images_count'] = 0;
            }

            $cat_id = explode( ',', $val['cat_id'] );

            $options = json_decode( $val['options'],true );
            $val['create_date'] = isset( $options['create_date'] ) ? $options['create_date'] : "-";

            foreach( $attr as $cat_val ){ 
                if( in_array( $cat_val, $cat_id ) ){                    
                    $processed_gallery_infos[] = $val;
                    break;
                }
            }
        }
        return $processed_gallery_infos;
    }

     public function ays_generate_table_html( $table_data ){
        $res_empty_class = "";

        $columns = array(
            'gallery_name' => "<th style='width:20%;'>" . __( "Gallery Title", 'gallery-photo-gallery' ) . "</th>",
            'description' => "<th style='width:20%;'>" . __( "Description", 'gallery-photo-gallery' ) . "</th>",
            'images_count' => "<th style='width:20%;'>" . __( "Image count", 'gallery-photo-gallery' ) . "</th>",
            'create_date' => "<th style='width:20%;'>" . __( "Date", 'gallery-photo-gallery' ) . "</th>",
        );        

        $options = (Gallery_Settings_Actions::ays_get_setting('options') === false) ? array() : json_decode( stripcslashes( Gallery_Settings_Actions::ays_get_setting('options') ), true);
        $galleries_title_length = (isset($options['galleries_title_length']) && intval($options['galleries_title_length']) != 0) ? absint(intval($options['galleries_title_length'])) : 5;
        if( $galleries_title_length == 0 ){
            $galleries_title_length = 5;
        }

        if( is_null( $table_data ) || empty( $table_data ) )
            $res_empty_class = "ays-all-galleries-table-is-empty";
        
        $html = "<div class='ays-all-galleries-table-container ". $res_empty_class ."'>
        <table id='ays-all-galleries-table". $this->unique_id ."' class='ays-all-galleries-table-generic'>
            <thead>";
        $html .= "<tr>";
        foreach( $columns as $key => $value ){
            $html .= $value;
        }
        $html .= "</tr></thead>";

        $html .= "<tbody>";
        $data_order_index = 0;

        $date_format = get_option( 'date_format' );
        $time_format = get_option( 'time_format' );
        $full_format = $date_format . " " . $time_format;

        if ( $res_empty_class == "" ){
            foreach( $table_data as $index => $value ){
                $class_no_sort = "";                

                //// gallery_name
                $title = "";
                if( isset( $value['title'] ) ){
                    $title = wp_trim_words( $value['title'], $galleries_title_length );
                }

                if( isset( $value['title'] ) && $value['title'] != "" && isset( $value['gallery_url'] ) && $value['gallery_url'] != "" ){
                    $columns['gallery_name'] = "<td data-order='" . $data_order_index ."'><a href='" . filter_var(esc_html( $value['gallery_url'] ), FILTER_SANITIZE_URL ) . "' target='_blank'>" . esc_html( $title ) . "</a></td>";
                }
                else if( isset($value['gallery_url'] ) && $value['gallery_url'] != "" ){
                    $columns['gallery_name'] = "<td ><a href='" . filter_var( esc_html( $value['gallery_url'] ), FILTER_SANITIZE_URL) . "' target='_blank'> - </a></td>";

                }
                else if( isset( $value['title'] ) && $value['title'] != "" ){
                    $columns['gallery_name'] = "<td data-order='" . $data_order_index ."'>" . esc_html( $title ) . "</td>";
                }
                else{
                    $columns['gallery_name'] = "<td> - </td>";
                }

                //// description 
                if( isset( $value['description'] ) && $value['description'] != "" ){
                    $columns['description'] = "<td data-order='" . $data_order_index ."'>" . esc_html( $value['description'] ) . "</td>";
                }
                else{
                    $columns['description'] = "<td > - </td>";
                }

                //// images_count 
                if( isset( $value['images_count'] ) && $value['images_count'] != "" ){
                    $columns['images_count'] = "<td data-order='" . $data_order_index ."'>" . esc_html( $value['images_count'] ) . "</td>";
                }
                else{
                    $columns['images_count'] = "<td > - </td>";
                }

                //// create_date
                if( isset( $value['create_date'] ) && $value['create_date'] != "" ){
                    $columns['create_date'] = "<td data-order='" . strtotime( $value['create_date'] ) ."'>" . date( $full_format, strtotime( $value['create_date'] ) ) . "</td>";
                }
                else{
                    $columns['create_date'] = "<td > - </td>";
                }
                $html .= "<tr class='" . $class_no_sort . "' >";
                    $html .= implode( $columns );
                $html .= "</tr>";
                $data_order_index++;
            }
        }
        $html .= "</tbody>";
        $html .= "</table>";
        $html .= "<hr class='ays_gallery_seperator'>";
        $html .= "</div>";
        return $html;
    }

    public function ays_generate_gallery_cat_table( $attr ){
        $this->unique_id = uniqid();
        if(! is_user_logged_in()){
            return "<p style='text-align: center;font-style:italic;'>" . __( "You must log in to see your results.", $this->plugin_name ) . "</p>";
        }
        $this->enqueue_styles();
        $this->enqueue_scripts();
        $table_data = $this->ays_prepare_gallery_datas($attr);
        $table_html = $this->ays_generate_table_html($table_data);

        return $table_html;
    }
}
