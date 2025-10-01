<div class="wrap wp_event_manager wpem-sendinblue-admin-wrap">
    <?php do_action('wpem_social_counter_settings_before'); ?>

    <div class="wpem-sendinblue-setting-wrapper">
        <div class="wpem-sendinblue-setting">
            <div class="wpem-sendinblue-settings-container">
                <div id="wpem_social_counter_error_message">
                    <?php if (isset($check_connection) && $check_connection == false) { ?>
                        <div class="error">
                            <p>
                                <?php echo __('The credential entered is invalid.', 'wpem-social-counter'); ?>
                            </p>
                        </div>
                    <?php }elseif(isset($check_connection) && $check_connection == true){ ?>
                        <div class="updated fade event-manager-updated">
                            <p>
                                <?php echo __('Settings successfully saved.', 'wpem-social-counter'); ?>
                            </p>
                        </div>
                    <?php } ?>
                </div>
                <div class="wpem-sendinblue-form-container">

                    <div class="wrap event-manager-settings-wrap">

                        <h1 class="wp-heading-inline"> WPEM Social Counter Settings</h1>

                        <div class="wpem-wrap event-manager-settings-wrap">
                            <h2 class="nav-tab-wrapper">
                                <a href="#settings-facebook_settings" id="wpem_facebook_setting" class="nav-tab nav-tab-active">Facebook</a>
                                <a href="#settings-linkedin_settings" id="wpem_linkedin_settings" class="nav-tab">Linkedin</a>
                                <a href="#settings-youtube_settings" id="wpem_youtube_settings" class="nav-tab">Youtube</a>
                            </h2>
                            
                            <div class="admin-setting-left">

                                <div class="white-background">
                                <?php //facebook settings section ?>
                                    <div id="settings-facebook_settings" class="settings_panel" style="">
                                        <form method="post" name="wpem-social-counter-facebook-form">
                                            <table class="form-table">
                                                <tbody>
                                                    <tr class="" valign="top">
                                                        <th scope="row">
                                                            <label for="setting-wpem_facebook_app_key">Facebook App Key</label>
                                                        </th>
                                                        <td>											
                                                            <input id="setting-fwpem_facebook_app_key" class="regular-text" type="text" name="wpem_facebook_app_key" value="<?php echo $wpem_facebook_app_key;?>">
                                                            <p class="description">Enter Facebook API key.</p>
                                                        </td>
                                                    </tr>
                                                    <tr class="" valign="top">
                                                        <th scope="row">
                                                            <label for="setting-wpem_facebook_app_secret">Facebook App Secret</label>
                                                        </th>
                                                        <td>											
                                                            <input id="setting-wpem_facebook_app_secret" class="regular-text" type="text" name="wpem_facebook_app_secret" value="<?php echo $wpem_facebook_app_secret;?>">
                                                            <p class="description">Enter Facebook API Secret.</p>
                                                        </td>
                                                    </tr>
                                                    <tr class="" valign="top">
                                                        <th scope="row">
                                                            <label for="setting-fb_temp_access_token">Facebook Short Live Access Token</label>
                                                        </th>
                                                        <td>											
                                                            <input id="setting-fb_temp_access_token" class="regular-text" type="text" name="fb_temp_access_token" value="<?php echo $wpem_fb_temp_access_token;?>">
                                                            <p class="description">Enter Facebook Short Live User Access Token.</p>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <p class="submit">
                                                <input type="submit" class="wpem-theme-button" name="wpem_facebook_account_settings" value="<?php esc_attr_e('Save Setting', 'wpem-social-counter'); ?>" />
                                                <?php wp_nonce_field('wpem_social_counter_facebook_settings'); ?>
                                            </p>
                                        </form>
                                    </div>
                                    <?php //linkedin settings section ?>
                                    <div id="settings-linkedin_settings" class="settings_panel" style="display: none;">
                                        <form method="post" name="wpem-social-counter-linkedin-form">
                                            <table class="form-table">
                                                <tbody>
                                                    <tr class="" valign="top">
                                                        <th scope="row">
                                                            <label for="setting-linkedin_client_id">Linkedin Api Key</label>
                                                        </th>
                                                        <td>											
                                                            <input id="linkedin_client_id" class="regular-text" type="text" name="linkedin_client_id" value="<?php echo $linkedin_client_id;?>">
                                                            <p class="description">Enter Linkedin Client ID.</p>
                                                        </td>
                                                    </tr>
                                                    <tr class="" valign="top">
                                                        <th scope="row">
                                                            <label for="setting-linkedin_client_secret">Linkedin Client Secret</label>
                                                        </th>
                                                        <td>											
                                                            <input id="linkedin_client_secret" class="regular-text" type="text" name="linkedin_client_secret" value="<?php echo $linkedin_client_secret;?>">
                                                            <p class="description">Enter Linkedin Client Secret.</p>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <p class="submit">
                                                <input type="submit" id="wpem_linkedin_account_settings" class="wpem-theme-button" name="wpem_linkedin_account_settings" value="<?php esc_attr_e('Connect with Linkedin', 'wpem-social-counter'); ?>" />
                                                <?php wp_nonce_field('wpem_social_counter_linkedin_settings'); ?>
                                            </p>
                                        </form>
                                    </div>
                                    <?php //youtube settings section ?>
                                    <div id="settings-youtube_settings" class="settings_panel" style="display: none;">
                                        <form method="post" name="wpem-social-counter-youtube-form">
                                            <table class="form-table">
                                                <tbody>
                                                    <tr class="" valign="top">
                                                        <th scope="row">
                                                            <label for="setting-youtube_api_key">Youtube Api Key</label>
                                                        </th>
                                                        <td>											
                                                            <input id="youtube_api_key" class="regular-text" type="text" name="youtube_api_key" value="<?php echo $youtube_api_key;?>">
                                                            <p class="description">Enter Youtube API Key.</p>
                                                        </td>
                                                    </tr>
                                                    <tr class="" valign="top">
                                                        <th scope="row">
                                                            <label for="setting-youtube_channel_slug">Youtube channel slug</label>
                                                        </th>
                                                        <td>											
                                                            <input id="youtube_channel_slug" class="regular-text" type="text" name="youtube_channel_slug" value="<?php echo $youtube_channel_slug;?>">
                                                            <p class="description">Enter Youtube channel slug.</p>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <p class="submit">
                                                <input type="submit" id="wpem_youtube_account_settings" class="wpem-theme-button" name="wpem_youtube_account_settings" value="<?php esc_attr_e('Connect with Youtube', 'wpem-social-counter'); ?>" />
                                                <?php wp_nonce_field('wpem_social_counter_youtube_settings'); ?>
                                            </p>
                                        </form>
                                    </div>
                                </div>
                            </div> <!-- .white-background- -->
                            <div id="plugin_info" class="box-info">

                                <h3><span>Social-Media Counter Shortcode list</span></h3>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php do_action('wpem_social_counter_settings_after'); ?>
</div>