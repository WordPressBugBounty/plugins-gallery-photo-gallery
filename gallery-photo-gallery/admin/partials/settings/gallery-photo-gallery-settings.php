<?php
$actions = $this->settings_obj;

if (isset($_REQUEST['ays_submit'])) {
	$actions->store_data($_REQUEST);
}
if (isset($_GET['ays_gpg_tab'])) {
	$ays_gpg_tab = sanitize_key($_GET['ays_gpg_tab']);
} else {
	$ays_gpg_tab = 'tab1';
}
$db_data = $actions->get_db_data();

$options = ($actions->ays_get_setting('options') === false) ? array() : json_decode( stripcslashes( $actions->ays_get_setting('options') ), true);

// WP Editor height
$gpg_wp_editor_height = (isset($options['gpg_wp_editor_height']) && $options['gpg_wp_editor_height'] != '' && $options['gpg_wp_editor_height'] != 0) ? absint( sanitize_text_field($options['gpg_wp_editor_height']) ) : 100 ;

// All images text
$gpg_all_images_text = (isset($options['gpg_all_images_text']) && $options['gpg_all_images_text'] != '') ?  stripslashes( esc_attr($options['gpg_all_images_text'])) : 'All';

//Gallery's title length
$galleries_title_length = (isset($options['galleries_title_length']) && intval($options['galleries_title_length']) != 0) ? absint(intval($options['galleries_title_length'])) : 5;

// Gallery category title length
$gpg_categories_title_length = (isset($options['gpg_categories_title_length']) && intval($options['gpg_categories_title_length']) != 0) ? absint(intval($options['gpg_categories_title_length'])) : 5;

// Gallery image category title length
$ays_gpg_image_categories_title_length = (isset($options['gpg_image_categories_title_length']) && intval($options['gpg_image_categories_title_length']) != 0) ? absint(intval($options['gpg_image_categories_title_length'])) : 5;

// General CSS File
$options['gpg_exclude_general_css'] = isset($options['gpg_exclude_general_css']) ? esc_attr( $options['gpg_exclude_general_css'] ) : 'off';
$gpg_exclude_general_css = (isset($options['gpg_exclude_general_css']) && esc_attr( $options['gpg_exclude_general_css'] ) == "on") ? true : false;

// Show gallery button to Admins only
$options['show_gpg_button_to_admin_only'] = isset($options['show_gpg_button_to_admin_only']) ? sanitize_text_field( $options['show_gpg_button_to_admin_only'] ) : 'off';
$show_gpg_button_to_admin_only = (isset($options['show_gpg_button_to_admin_only']) && sanitize_text_field( $options['show_gpg_button_to_admin_only'] ) == "on") ? true : false;


$loader_iamge = "<span class='display_none ays_gpg_loader_box'><img src='". AYS_GPG_ADMIN_URL ."/images/loaders/loading.gif'></span>";
?>
<div class="wrap" style="position:relative;">
    <div class="ays-gpg-heading-box">
        <div class="ays-gpg-wordpress-user-manual-box">
            <a href="https://ays-pro.com/wordpress-photo-gallery-user-manual" target="_blank" style="text-decoration: none;font-size: 13px;">
                <i class="ays_fa ays_fa_file_text"></i>
                <span style="margin-left: 3px;text-decoration: underline;"><?php echo esc_html__("View Documentation", 'gallery-photo-gallery'); ?></span>
            </a>
        </div>
    </div>
    <div class="container-fluid">
        <form method="post" class="ays-gpg-general-settings-form">
            <input type="hidden" name="ays_gpg_tab" value="<?php echo esc_attr($ays_gpg_tab); ?>">
            <h1 class="wp-heading-inline">
				<?php
				echo __('Settings', 'gallery-photo-gallery');
				?>
            </h1>
			<?php
			if (isset($_REQUEST['status'])) {
				$actions->gallery_settings_notices($_REQUEST['status']);
			}
			?>
            <hr/>
            <div class="ays-gen-settings-wrapper">
                <div>
                    <div class="nav-tab-wrapper" style="position:sticky; top:35px;">
                        <a href="#tab1" data-tab="tab1" class="nav-tab <?php echo ($ays_gpg_tab == 'tab1') ? 'nav-tab-active' : ''; ?>">
							<?php echo esc_html__("General", 'gallery-photo-gallery'); ?>
                        </a>
                        <a href="#tab2" data-tab="tab2" class="nav-tab <?php echo ($ays_gpg_tab == 'tab2') ? 'nav-tab-active' : ''; ?>">
                            <?php echo esc_html__("Shortcodes", 'gallery-photo-gallery'); ?>
                        </a>
                        <a href="#tab3" data-tab="tab3" class="nav-tab <?php echo ($ays_gpg_tab == 'tab3') ? 'nav-tab-active' : ''; ?>">
                            <?php echo esc_html__("Message variables", 'gallery-photo-gallery');?>
                        </a>
                    </div>
                </div>
                <div class="ays-gpg-tabs-wrapper">
                    <div id="tab1" class="ays-gpg-tab-content <?php echo ($ays_gpg_tab == 'tab1') ? 'ays-gpg-tab-content-active' : ''; ?>">
                        <p class="ays-subtitle"><?php echo esc_html__('General Settings','gallery-photo-gallery'); ?></p>
                        <hr/>                        
                        <fieldset>
                            <legend>
                                <strong style="font-size:30px;"><i class="fa ays_fa_question_circle"></i></strong>
                                <h5><?php echo esc_html__('Default parameters for gallery','gallery-photo-gallery'); ?></h5>
                            </legend>
                            <div class="form-group row">
                                <div class="col-sm-4">
                                    <label for="ays_gpg_wp_editor_height">
                                        <?php echo esc_html__( "WP Editor height", 'gallery-photo-gallery' ); ?>
                                        <a class="ays_help" data-toggle="tooltip" title="<?php echo __('Give the default value to the height of the WP Editor. It will apply to all WP Editors within the plugin on the dashboard.','gallery-photo-gallery'); ?>">
                                            <i class="fas fa-info-circle"></i>
                                        </a>
                                    </label>
                                </div>
                                <div class="col-sm-8">
                                    <input type="number" name="ays_gpg_wp_editor_height" id="ays_gpg_wp_editor_height" class="ays-text-input" value="<?php echo $gpg_wp_editor_height; ?>">
                                </div>
                            </div>
                            <hr/>
                            <div class="form-group row">
                                <div class="col-sm-4">
                                    <label for="ays_gpg_all_images_text">
                                        <?php echo esc_html__( "Show All images text", 'gallery-photo-gallery' ); ?>
                                        <a class="ays_help" data-toggle="tooltip" title='<?php echo esc_attr__('Write the text you prefer for the "All" category to see all the images on the Front-end.','gallery-photo-gallery'); ?>'>
                                            <i class="fas fa-info-circle"></i>
                                        </a>
                                    </label>
                                </div>
                                <div class="col-sm-8">
                                    <input type="text" name="ays_gpg_all_images_text" id="ays_gpg_all_images_text" class="ays-text-input" value="<?php echo $gpg_all_images_text; ?>">
                                </div>
                            </div>
                            <hr/>
                            <div class="form-group row">
                                <div class="col-sm-4">
                                    <label for="ays_show_gpg_button_to_admin_only">
                                        <?php echo esc_html__( "Show gallery button to Admins only", 'gallery-photo-gallery' ); ?>
                                        <a class="ays_help" data-toggle="tooltip" title="<?php echo esc_attr__('Allow only admins to see the Gallery button within the WP Editor while adding/editing a new post/page.','gallery-photo-gallery'); ?>">
                                            <i class="fas fa-info-circle"></i>
                                        </a>
                                    </label>
                                </div>
                                <div class="col-sm-8">
                                    <input type="checkbox" class="ays-checkbox-input" id="ays_show_gpg_button_to_admin_only" name="ays_show_gpg_button_to_admin_only" value="on" <?php echo $show_gpg_button_to_admin_only ? 'checked' : ''; ?> />
                                </div>
                            </div>
                        </fieldset>
                        <hr>
                        <fieldset>
                            <legend>
                                <strong style="font-size:30px;"><i class="fa fa-align-left"></i></strong>
                                <h5><?php echo esc_html__('Excerpt words count in list tables','gallery-photo-gallery'); ?></h5>
                            </legend>
                            <div class="form-group row">
                                <div class="col-sm-4">
                                    <label for="ays_galleries_title_length">
                                        <?php echo esc_html__( "Galleries list table", 'gallery-photo-gallery' ); ?>
                                        <a class="ays_help" data-toggle="tooltip" title="<?php echo esc_attr__('Determine the length of the galleries name to be shown in the Galleries List Table by putting your preferred count of words in the following field. (For example: if you put 10,  you will see the first 10 words of each galleries name in the Galleries page of your dashboard).', 'gallery-photo-gallery'); ?>">
                                            <i class="fa fa-info-circle"></i>
                                        </a>
                                    </label>
                                </div>
                                <div class="col-sm-8">
                                    <input type="number" name="ays_galleries_title_length" id="ays_galleries_title_length" class="ays-text-input" value="<?php echo $galleries_title_length; ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-4">
                                    <label for="ays_gpg_categories_title_length">
                                        <?php echo esc_html__( "Gallery categories list table", 'gallery-photo-gallery' ); ?>
                                        <a class="ays_help" data-toggle="tooltip" title="<?php echo esc_attr__('Determine the length of the results to be shown in the Gallery categories List Table by putting your preferred count of words in the following field. (For example: if you put 10,  you will see the first 10 words of each result in the Question categories page of your dashboard.', 'gallery-photo-gallery'); ?>">
                                            <i class="fa fa-info-circle"></i>
                                        </a>
                                    </label>
                                </div>
                                <div class="col-sm-8">
                                    <input type="number" name="ays_gpg_categories_title_length" id="ays_gpg_categories_title_length" class="ays-text-input" value="<?php echo $gpg_categories_title_length; ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-4">
                                    <label for="ays_gpg_image_categories_title_length">
                                        <?php echo esc_html__( "Gallery image categories list table", 'gallery-photo-gallery' ); ?>
                                        <a class="ays_help" data-toggle="tooltip" title="<?php echo esc_attr__('Determine the length of the results to be shown in the Gallery image categories List Table by putting your preferred count of words in the following field. (For example: if you put 10,  you will see the first 10 words of each result in the Question categories page of your dashboard.', 'gallery-photo-gallery'); ?>">
                                            <i class="fa fa-info-circle"></i>
                                        </a>
                                    </label>
                                </div>
                                <div class="col-sm-8">
                                    <input type="number" name="ays_gpg_image_categories_title_length" id="ays_gpg_image_categories_title_length" class="ays-text-input" value="<?php echo $ays_gpg_image_categories_title_length; ?>">
                                </div>
                            </div>
                        </fieldset>
                        <hr>
                        <fieldset>
                            <legend>
                                <strong style="font-size:30px;"><i class="fa ays_fa_file_code"></i></strong>
                                <h5><?php echo esc_html__('General CSS File','gallery-photo-gallery'); ?></h5>
                            </legend>
                            <div class="form-group row">
                                <div class="col-sm-4">
                                    <label for="ays_gpg_exclude_general_css">
                                        <?php echo esc_html__( "Exclude general CSS file from home page", 'gallery-photo-gallery' ); ?>
                                        <a class="ays_help" data-toggle="tooltip" title="<?php echo esc_attr__('If the option is enabled, then the gallery general CSS file will not be applied to the home page. Please note, that if you have inserted the gallery on the home page, then the option must be disabled so that the CSS File can normally work for that gallery.','gallery-photo-gallery'); ?>">
                                            <i class="fa fa-info-circle"></i>
                                        </a>
                                    </label>
                                </div>
                                <div class="col-sm-8">
                                    <input type="checkbox" name="ays_gpg_exclude_general_css" id="ays_gpg_exclude_general_css" value="on" <?php echo $gpg_exclude_general_css ? 'checked' : ''; ?>>
                                </div>
                            </div>
                        </fieldset>                                                       
                    </div>
                    <div id="tab2" class="ays-gpg-tab-content <?php echo ($ays_gpg_tab == 'tab2') ? 'ays-gpg-tab-content-active' : ''; ?>">
                        <p class="ays-subtitle"><?php echo esc_html__('Shortcodes','gallery-photo-gallery'); ?></p>
                        <hr/>
                        <fieldset>
                            <legend>
                                <strong style="font-size:30px;">[ ]</strong>
                                <h5><?php echo esc_html__('Extra shortcodes','gallery-photo-gallery'); ?></h5>
                            </legend>
                            <div class="form-group row" style="padding:0px;margin:0;">
                                <div class="col-sm-12" style="padding:20px;">
                                    <div class="form-group row">
                                        <div class="col-sm-4">
                                            <label for="ays_gpg_creation_date">
                                                <?php echo esc_html__( "Show gallery creation date", 'gallery-photo-gallery' ); ?>
                                                <a class="ays_help" data-toggle="tooltip" title="<?php echo esc_attr__("You need to insert Your Gallery ID in the shortcode. It will show the creation date of the particular gallery. If there is no gallery available/found with that particular Gallery ID, the shortcode will be empty.",'gallery-photo-gallery'); ?>">
                                                    <i class="fa fa-info-circle"></i>
                                                </a>
                                            </label>
                                        </div>
                                        <div class="col-sm-8">
                                            <input type="text" id="ays_gpg_creation_date" class="ays-text-input" onclick="this.setSelectionRange(0, this.value.length)" readonly="" value='[ays_gallery_creation_date id="Your_Gallery_ID"]'>
                                        </div>
                                    </div>
                                </div>                                
                            </div>
                            <hr>
                            <div class="form-group row" style="padding:0px;margin:0;">
                                <div class="col-sm-12" style="padding:20px;">
                                    <div class="form-group row">
                                        <div class="col-sm-4">
                                            <label for="ays_gpg_current_author">
                                                <?php echo esc_html__( "Show current gallery author", 'gallery-photo-gallery' ); ?>
                                                <a class="ays_help" data-toggle="tooltip" title="<?php echo esc_attr__("You need to insert Your Gallery ID in the shortcode. It will show the current author of the particular gallery. If there is no gallery available/found with that particular Gallery ID, the shortcode will be empty.",'gallery-photo-gallery'); ?>">
                                                    <i class="fa fa-info-circle"></i>
                                                </a>
                                            </label>
                                        </div>
                                        <div class="col-sm-8">
                                            <input type="text" id="ays_gpg_current_author" class="ays-text-input" onclick="this.setSelectionRange(0, this.value.length)" readonly="" value='[ays_gallery_current_author id="Your_Gallery_ID"]'>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="form-group row" style="padding:0px;margin:0;">
                                <div class="col-sm-12" style="padding:20px;">
                                    <div class="form-group row">
                                        <div class="col-sm-4">
                                            <label for="ays_gallery_title">
                                                <?php echo esc_html__( "Show gallery title", 'gallery-photo-gallery' ); ?>
                                                <a class="ays_help" data-toggle="tooltip" title="<?php echo esc_attr__( "Enter the Gallery ID to display the title of the selected gallery.", 'gallery-photo-gallery' ); ?>">
                                                    <i class="fa fa-info-circle"></i>
                                                </a>
                                            </label>
                                        </div>
                                        <div class="col-sm-8">
                                            <input type="text" id="ays_gallery_title" class="ays-text-input" onclick="this.setSelectionRange(0, this.value.length)" readonly="" value='[ays_gallery_title id="Your_Gallery_ID"]'>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="form-group row" style="padding:0px;margin:0;">
                                <div class="col-sm-12" style="padding:20px;">
                                    <div class="form-group row">
                                        <div class="col-sm-4">
                                            <label for="ays_gallery_description">
                                                <?php echo esc_html__( "Show gallery description", 'gallery-photo-gallery' ); ?>
                                                <a class="ays_help" data-toggle="tooltip" title="<?php echo esc_attr__( "Enter the Gallery ID to display the description of the selected gallery.", 'gallery-photo-gallery' ); ?>">
                                                    <i class="fa fa-info-circle"></i>
                                                </a>
                                            </label>
                                        </div>
                                        <div class="col-sm-8">
                                            <input type="text" id="ays_gallery_description" class="ays-text-input" onclick="this.setSelectionRange(0, this.value.length)" readonly="" value='[ays_gallery_description id="Your_Gallery_ID"]'>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="form-group row" style="padding:0px;margin:0;">
                                <div class="col-sm-12" style="padding:20px;">
                                    <div class="form-group row">
                                        <div class="col-sm-4">
                                            <label for="ays_gallery_images_count">
                                                <?php echo esc_html__( "Show gallery images count", 'gallery-photo-gallery' ); ?>
                                                <a class="ays_help" data-toggle="tooltip" title="<?php echo esc_attr__("You need to insert Your Gallery ID in the shortcode. It will show the images count of the particular gallery. If there is no gallery available/found with that particular Gallery ID, the shortcode will be empty.",'gallery-photo-gallery'); ?>">
                                                    <i class="fa fa-info-circle"></i>
                                                </a>
                                            </label>
                                        </div>
                                        <div class="col-sm-8">
                                            <input type="text" id="ays_gallery_images_count" class="ays-text-input" onclick="this.setSelectionRange(0, this.value.length)" readonly="" value='[ays_gallery_images_count id="Your_Gallery_ID"]'>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="form-group row" style="padding:0px;margin:0;">
                                <div class="col-sm-12" style="padding:20px;">
                                    <div class="form-group row">
                                        <div class="col-sm-4">
                                            <label for="ays_gallery_category_images_count">
                                                <?php echo esc_html__( "Show gallery images count by category", 'gallery-photo-gallery' ); ?>
                                                <a class="ays_help" data-toggle="tooltip" title="<?php echo esc_attr__("You need to insert Your Category ID in the shortcode. It will show the images count of the particular category. If there is no category available/found with that particular Category ID, the shortcode will be empty.",'gallery-photo-gallery'); ?>">
                                                    <i class="fa fa-info-circle"></i>
                                                </a>
                                            </label>
                                        </div>
                                        <div class="col-sm-8">
                                            <input type="text" id="ays_gallery_category_images_count" class="ays-text-input" onclick="this.setSelectionRange(0, this.value.length)" readonly="" value='[ays_gallery_images_count_by_category id="Your_Category_ID"]'>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="form-group row" style="padding:0px;margin:0;">
                                <div class="col-sm-12" style="padding:20px;">
                                    <div class="form-group row">
                                        <div class="col-sm-4">
                                            <label for="ays_gallery_user_first_name">
                                                <?php echo esc_html__( "Show User First Name", 'gallery-photo-gallery' ); ?>
                                                <a class="ays_help" data-toggle="tooltip" title="<?php echo esc_attr__("Shows the logged-in user's First Name. If the user is not logged-in, the shortcode will be empty.",'gallery-photo-gallery'); ?>">
                                                    <i class="fa fa-info-circle"></i>
                                                </a>
                                            </label>
                                        </div>
                                        <div class="col-sm-8">
                                            <input type="text" id="ays_gallery_user_first_name" class="ays-text-input" onclick="this.setSelectionRange(0, this.value.length)" readonly="" value='[ays_gallery_user_first_name]'>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="form-group row" style="padding:0px;margin:0;">
                                <div class="col-sm-12" style="padding:20px;">
                                    <div class="form-group row">
                                        <div class="col-sm-4">
                                            <label for="ays_gallery_user_last_name">
                                                <?php echo esc_html__( "Show User Last Name", 'gallery-photo-gallery' ); ?>
                                                <a class="ays_help" data-toggle="tooltip" title="<?php echo esc_attr__("Shows the logged-in user's Last Name. If the user is not logged-in, the shortcode will be empty.",'gallery-photo-gallery'); ?>">
                                                    <i class="fa fa-info-circle"></i>
                                                </a>
                                            </label>
                                        </div>
                                        <div class="col-sm-8">
                                            <input type="text" id="ays_gallery_user_last_name" class="ays-text-input" onclick="this.setSelectionRange(0, this.value.length)" readonly="" value='[ays_gallery_user_last_name]'>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="form-group row" style="padding:0px;margin:0;">
                                <div class="col-sm-12" style="padding:20px;">
                                    <div class="form-group row">
                                        <div class="col-sm-4">
                                            <label for="ays_gallery_user_display_name">
                                                <?php echo esc_html__( "Show User Display name", 'gallery-photo-gallery' ); ?>
                                                <a class="ays_help" data-toggle="tooltip" title="<?php echo esc_attr__("Shows the logged-in user's Display name. If the user is not logged-in, the shortcode will be empty.",'gallery-photo-gallery'); ?>">
                                                    <i class="fa fa-info-circle"></i>
                                                </a>
                                            </label>
                                        </div>
                                        <div class="col-sm-8">
                                            <input type="text" id="ays_gallery_user_display_name" class="ays-text-input" onclick="this.setSelectionRange(0, this.value.length)" readonly="" value='[ays_gallery_user_display_name]'>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="form-group row" style="padding:0px;margin:0;">
                                <div class="col-sm-12" style="padding:20px;">
                                    <div class="form-group row">
                                        <div class="col-sm-4">
                                            <label for="ays_gallery_user_email">
                                                <?php echo esc_html__( "Show User Email", 'gallery-photo-gallery' ); ?>
                                                <a class="ays_help" data-toggle="tooltip" title="<?php echo esc_attr__("Shows the logged-in user's Email. If the user is not logged-in, the shortcode will be empty.",'gallery-photo-gallery'); ?>">
                                                    <i class="fa fa-info-circle"></i>
                                                </a>
                                            </label>
                                        </div>
                                        <div class="col-sm-8">
                                            <input type="text" id="ays_gallery_user_email" class="ays-text-input" onclick="this.setSelectionRange(0, this.value.length)" readonly="" value='[ays_gallery_user_email]'>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="form-group row" style="padding:0px;margin:0;">
                                <div class="col-sm-12" style="padding:20px;">
                                    <div class="form-group row">
                                        <div class="col-sm-4">
                                            <label for="ays_gallery_user_nickname">
                                                <?php echo esc_html__( "Show User Nickname", 'gallery-photo-gallery' ); ?>
                                                <a class="ays_help" data-toggle="tooltip" title="<?php echo esc_attr__("Shows the logged-in user's Nickname. If the user is not logged-in, the shortcode will be empty.",'gallery-photo-gallery'); ?>">
                                                    <i class="fa fa-info-circle"></i>
                                                </a>
                                            </label>
                                        </div>
                                        <div class="col-sm-8">
                                            <input type="text" id="ays_gallery_user_nickname" class="ays-text-input" onclick="this.setSelectionRange(0, this.value.length)" readonly="" value='[ays_gallery_user_nickname]'>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="form-group row" style="padding:0px;margin:0;">
                                <div class="col-sm-12" style="padding:20px;">
                                    <div class="form-group row">
                                        <div class="col-sm-4">
                                            <label for="ays_gallery_user_wordpress_roles">
                                                <?php echo esc_html__( "Show User WordPress Roles", 'gallery-photo-gallery' ); ?>
                                                <a class="ays_help" data-toggle="tooltip" title="<?php echo esc_attr__("Shows user's role(s) when logged-in. In case the user is not logged-in, the field will be empty.", 'gallery-photo-gallery'); ?>">
                                                    <i class="fa fa-info-circle"></i>
                                                </a>
                                            </label>
                                        </div>
                                        <div class="col-sm-8">
                                            <input type="text" id="ays_gallery_user_wordpress_roles" class="ays-text-input" onclick="this.setSelectionRange(0, this.value.length)" readonly="" value='[ays_gallery_user_wordpress_roles]'>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </fieldset>   
                        <hr>
                        <fieldset>
                            <legend>
                                <strong style="font-size:30px;">[ ]</strong>
                                <h5><?php echo esc_html__('Gallery categories','gallery-photo-gallery'); ?></h5>
                            </legend>
                            <div class="form-group row" style="padding:0px;margin:0;">
                                <div class="col-sm-12" style="padding:20px;">
                                    <div class="form-group row">
                                        <div class="col-sm-4">
                                            <label for="ays_gallery_cat_title">
                                                <?php echo esc_html__( "Shortcode", 'gallery-photo-gallery' ); ?>
                                                <a class="ays_help" data-toggle="tooltip" title="<?php echo esc_attr__('You need to insert Your Gallery image Category ID in the shortcode. It will show the category title. If there is no gallery category available/unavailable with that particular Gallery Category ID, the shortcode will stay empty.','gallery-photo-gallery'); ?>">
                                                    <i class="fa fa-info-circle"></i>
                                                </a>
                                            </label>
                                        </div>
                                        <div class="col-sm-8">
                                            <input type="text" id="ays_gallery_cat_title" class="ays-text-input" onclick="this.setSelectionRange(0, this.value.length)" readonly="" value='[ays_gallery_category_title id="Your_Gallery_Image_Category_ID"]'>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="form-group row" style="padding:0px;margin:0;">
                                <div class="col-sm-12" style="padding:20px;">
                                    <div class="form-group row">
                                        <div class="col-sm-4">
                                            <label for="ays_gallery_cat_description">
                                                <?php echo esc_html__( "Shortcode", 'gallery-photo-gallery' ); ?>
                                                <a class="ays_help" data-toggle="tooltip" title="<?php echo esc_attr__('You need to insert Your Gallery image Category ID in the shortcode. It will show the category description. If there is no gallery category available/unavailable with that particular Gallery Category ID, the shortcode will stay empty.','gallery-photo-gallery'); ?>">
                                                    <i class="fa fa-info-circle"></i>
                                                </a>
                                            </label>
                                        </div>
                                        <div class="col-sm-8">
                                            <input type="text" id="ays_gallery_cat_description" class="ays-text-input" onclick="this.setSelectionRange(0, this.value.length)" readonly="" value='[ays_gallery_category_desctription id="Your_Gallery_Image_Category_ID"]'>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="form-group row" style="padding:0px;margin:0;">
                                <div class="col-sm-12" style="padding:20px;">
                                    <div class="form-group row">
                                        <div class="col-sm-4">
                                            <label for="ays_gallery_general_cat_title">
                                                <?php echo esc_html__( "Shortcode", 'gallery-photo-gallery' ); ?>
                                                <a class="ays_help" data-toggle="tooltip" title="<?php echo esc_attr__('You need to insert Your Gallery General Category ID in the shortcode. It will show the category title. If there is no gallery category available/unavailable with that particular Gallery Category ID, the shortcode will stay empty.','gallery-photo-gallery'); ?>">
                                                    <i class="fa fa-info-circle"></i>
                                                </a>
                                            </label>
                                        </div>
                                        <div class="col-sm-8">
                                            <input type="text" id="ays_gallery_general_cat_title" class="ays-text-input" onclick="this.setSelectionRange(0, this.value.length)" readonly="" value='[ays_gallery_general_category_title id="Your_Gallery_General_Category_ID"]'>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="form-group row" style="padding:0px;margin:0;">
                                <div class="col-sm-12" style="padding:20px;">
                                    <div class="form-group row">
                                        <div class="col-sm-4">
                                            <label for="ays_gallery_general_cat_description">
                                                <?php echo esc_html__( "Shortcode", 'gallery-photo-gallery' ); ?>
                                                <a class="ays_help" data-toggle="tooltip" title="<?php echo esc_attr__('You need to insert Your Gallery General Category ID in the shortcode. It will show the category description. If there is no gallery category available/unavailable with that particular Gallery Category ID, the shortcode will stay empty.','gallery-photo-gallery'); ?>">
                                                    <i class="fa fa-info-circle"></i>
                                                </a>
                                            </label>
                                        </div>
                                        <div class="col-sm-8">
                                            <input type="text" id="ays_gallery_cat_description" class="ays-text-input" onclick="this.setSelectionRange(0, this.value.length)" readonly="" value='[ays_gallery_general_category_desctription id="Your_Gallery_General_Category_ID"]'>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </fieldset>              
                    </div>
                    <div id="tab3" class="ays-gpg-tab-content <?php echo ($ays_gpg_tab == 'tab3') ? 'ays-gpg-tab-content-active' : ''; ?>">
                        <p class="ays-subtitle">
                            <?php echo esc_html__('Message variables','gallery-photo-gallery'); ?>
                            <a class="ays_help" data-toggle="tooltip" data-html="true" title="<p style='margin-bottom:3px;'><?php echo esc_attr__( 'You can copy these variables and paste them in the following options from the gallery settings', 'gallery-photo-gallery' ); ?>:</p>
                                <p style='padding-left:10px;margin:0;'>- <?php echo esc_attr__( 'Gallery Description', 'gallery-photo-gallery' ); ?></p>">
                                <i class="fa fa-info-circle"></i>
                            </a>
                        </p>
                        <blockquote>
                            <p><?php echo esc_html__( "You can copy these variables and paste them in the following options from the gallery settings", 'gallery-photo-gallery' ); ?>:</p>
                            <p style="text-indent:10px;margin:0;">- <?php echo esc_html__( "Gallery Description", 'gallery-photo-gallery' ); ?></p>                            
                        </blockquote>
                        <hr>
                        <div class="form-group row">
                            <div class="col-sm-12">
                                <fieldset>
                                    <legend>
                                        <strong style="font-size:30px;">[ ]</strong>
                                        <h5><?php echo esc_html__('General Message Variables','gallery-photo-gallery'); ?></h5>
                                    </legend>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%current_date%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__("It will show the current date when loading the gallery.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%home_page_url%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "The URL of the home page.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%site_title%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "The title of the website.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%site_description%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "The description of the website.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%admin_email%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "Shows the admin's email that was filled in their WordPress profile.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                </fieldset><!-- General Message Variables -->
                                <hr>
                                <fieldset>
                                    <legend>
                                        <strong style="font-size:30px;">[ ]</strong>
                                        <h5><?php echo esc_html__('User Message Variables','gallery-photo-gallery'); ?></h5>
                                    </legend>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%user_first_name%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "The user's first name that was filled in their WordPress site during registration.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%user_last_name%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "The user's last name that was filled in their WordPress site during registration.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>  
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%user_display_name%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "The user's display name that was filled in their WordPress profile.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%user_nickname%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "The user's nickname that was filled in their WordPress profile.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%user_website_url%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "The user's website url that was filled in their WordPress profile.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%user_wordpress_email%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "The user's email that was filled in their WordPress profile.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%user_wordpress_roles%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "The user's role(s) when logged-in. In case the user is not logged-in, the field will be empty.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%user_ip_address%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "The user's IP address.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%user_id%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "The user's ID when logged-in. In case the user is not logged-in, the field will be empty.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%user_registered%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "The user's registration date when logged-in. In case the user is not logged-in, the field will be empty.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                </fieldset><!-- User Message Variables -->
                                <hr>
                                <fieldset>
                                    <legend>
                                        <strong style="font-size:30px;">[ ]</strong>
                                        <h5><?php echo esc_html__('Gallery Message Variables','gallery-photo-gallery'); ?></h5>
                                    </legend>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%gallery_id%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "The ID of the gallery.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%current_gallery_title%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "The title of the gallery.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%current_gallery_category_title%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "The title of the gallery category.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%current_gallery_category_description%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "The description of the gallery category.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%current_gallery_images_count%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "It will show the current gallery images count.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%current_gallery_author%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "It will show the author of the current gallery.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%current_gallery_author_nickname%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "Shows the current gallery author's nickname that was filled in their WordPress profile.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%current_gallery_author_email%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "Shows the current gallery author's email that was filled in their WordPress profile.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%current_gallery_author_display_name%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "Shows the current gallery author's Display name that was filled in their WordPress profile.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%current_gallery_author_website_url%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "Shows the current gallery author's Website URL that was filled in their WordPress profile.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%current_gallery_author_registered%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "Shows the current gallery author's registered date that was filled in their WordPress profile.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%creation_date%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "The creation date of the current gallery.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>                                    
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%current_time%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "It will show the current time when loading the gallery.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%current_day%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "It will show the current day when loading the gallery.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%current_month%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "It will show the current month when loading the gallery.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%current_year%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "It will show the current year when loading the gallery.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%current_gallery_page_link%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "Prints the webpage link where the current gallery is posted.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>                                
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%post_author_nickname%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "Shows the post author's nickname that was filled in their WordPress profile.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%post_author_email%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "Shows the post author's email that was filled in their WordPress profile.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%post_author_display_name%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "The Display name of the author of the post.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%post_author_first_name%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "The First name of the author of the post.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%post_author_last_name%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "The Last name of the author of the post.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%post_author_website_url%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "The website url of the author of the post.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%post_author_roles%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "The role(s) of the author of the post when logged-in. In case the user is not logged-in, the field will be empty.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%post_title%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "The Post title of the current post.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                    <p class="vmessage">
                                        <strong>
                                            <input type="text" onClick="this.setSelectionRange(0, this.value.length)" readonly value="%%post_id%%" />
                                        </strong>
                                        <span> - </span>
                                        <span style="font-size:18px;">
                                            <?php echo esc_html__( "The ID of the current post.", 'gallery-photo-gallery'); ?>
                                        </span>
                                    </p>
                                </fieldset><!-- Gallery Message Variables -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr/>
			<?php
			wp_nonce_field('settings_action', 'settings_action');
            $save_bottom_attributes = array(
                'id' => 'ays_apply',
                'title' => 'Ctrl + s',
                'data-toggle' => 'tooltip',
                'data-delay'=> '{"show":"1000"}'
            );
			submit_button(__('Save changes', 'gallery-photo-gallery'), 'primary ays-button ays-gpg-save-comp', 'ays_submit', true, $save_bottom_attributes);
            echo $loader_iamge;
			?>
        </form>
    </div>
</div>