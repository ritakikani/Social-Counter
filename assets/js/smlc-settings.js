var SMLCSocialCounterSettings = function () {
    /// <summary>Constructor function of the social counter settings class.</summary>
    /// <returns type="Settings" />   
    return {
        ///<summary>
        ///Initializes the SMLCSocialCounterSettings.  
        ///</summary>     
        ///<returns type="initialization SMLCSocialCounterSettings" />   
        /// <since>1.0.0</since> 
        init: function(){			
            // Bind on click event of the settings section
            jQuery(".nav-tab-wrapper a").on('click', SMLCSocialCounterSettings.actions.tabClick);
            jQuery("#smlc_linkedin_account_settings").on('click', SMLCSocialCounterSettings.actions.connectWithLinkedin);

            jQuery('.nav-tab-wrapper a:first').click();		
        },

        actions: {
            /// <summary>Handles tab click switching</summary>
            tabClick: function(event){    
                event.preventDefault();
                jQuery('.settings_panel').hide();
                jQuery('.nav-tab-active').removeClass('nav-tab-active');
                jQuery(jQuery(this).attr('href')).show();
                jQuery(this).addClass('nav-tab-active');				
                return false;
            },

            /// <summary>Connect with LinkedIn via AJAX</summary>
            connectWithLinkedin: function(event){    
                event.preventDefault();
                var client_id = jQuery('#linkedin_client_id').val();
                var client_secret = jQuery('#linkedin_client_secret').val();
                var path = window.location.href.split('?')[0];

                if(client_id != '' && client_secret != ''){
                    jQuery.ajax({
                        url: smlc_ajax.ajax_url,
                        type: 'POST',
                        dataType: 'JSON',
                        data: {
                            action: 'smlc_linkedin_settings',
                            _nonce: smlc_ajax.linkedin_nonce,
                            client_id: client_id,
                            client_secret: client_secret,
                            redirect_url: path,
                        },
                        success: function (response){
                            var strWindowFeatures = "location=yes,height=570,width=520,scrollbars=yes,status=yes";
                            var URL = "https://www.linkedin.com/oauth/v2/authorization?response_type=code&client_id=" + client_id + "&redirect_uri=" + path + "&state=foobar&scope=rw_organization_admin";
                            window.open(URL, "_blank", strWindowFeatures);

                            var html = '<div class="updated fade smlc-updated"><p>Settings successfully saved.</p></div>';
                            jQuery("#smlc_error_message").html(html);
                        }
                    });
                } else {
                    var html = '<div class="error"><p>The LinkedIn credentials entered are invalid.</p></div>';
                    jQuery("#smlc_error_message").html(html);
                }
                return false;
            }
        }
    }; // end of return
}; // end of class

SMLCSocialCounterSettings = SMLCSocialCounterSettings();
jQuery(document).ready(function($) {
    SMLCSocialCounterSettings.init();
});
