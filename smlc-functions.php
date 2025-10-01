<?php
/**
 * This function is used to request api and get response of api
 *
 * @access public
 * @param string $url
 * @return array $response
 * @since 1.0.0
 */
function wpem_get_rest_api_response($url, $headers = array()){
    $ch = curl_init($url);

    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);

    $result = curl_exec($ch);

    curl_close($ch);

    $response = json_decode($result, true);
    
    return $response;
}

/**
 * This function is used to send post request and retrive api data
 *
 * @access public
 * @param string $url
 * @return array $response
 * @since 1.0.0
 */
function wpem_get_linkedin_access_token($url, $data, $headers){
    $ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS,$data);

    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
   
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $result = curl_exec($ch);
    
    curl_close($ch);

    $response = json_decode($result, true);
    
    return $response;
}

/**
 * wpem_social_counter_linkedin_pages_callback function.
 * @access public
 * @param 
 * @return void
 * @since 1.0.0
 */
function wpem_social_counter_linkedin_pages_callback() {

    $wpem_linkedin_settings = get_option('wpem_linkedin_account_settings', true);
	$access_token = isset($wpem_linkedin_settings['linkedin_access_token']) ? $wpem_linkedin_settings['linkedin_access_token'] : '';
    if(!empty($access_token)){
        $url = "https://api.linkedin.com/v2/organizationalEntityAcls?q=roleAssignee&projection=(elements*(*,organizationalTarget~(localizedName,logoV2(original~:playableStreams))))";

        $headers = array("authorization: Bearer ".$access_token);
    
        $response = wpem_get_rest_api_response($url, $headers);
        if($response){
            $organizations = array();
            foreach($response['elements'] as $organization_info){
                $organization = array();
                $organization_id = explode(":", $organization_info['organizationalTarget']);
                $organization['id'] = $organization_id[3];
                $organization['urn'] = $organization_info['organizationalTarget'];
                if(isset($organization_info['organizationalTarget~'])){
                    $organization['page_name'] = $organization_info['organizationalTarget~']['localizedName'];
                    $organization['logo'] = $organization_info['organizationalTarget~']['logoV2']['original~']['elements'][0]['identifiers'][0]['identifier'];
                }
                $follower_url = "https://api.linkedin.com/v2/networkSizes/".$organization_info['organizationalTarget']."?edgeType=CompanyFollowedByMember";
                $followers = wpem_get_rest_api_response($follower_url, $headers);
                
                $organization['followers'] = $followers['firstDegreeSize'];
                array_push($organizations, $organization);
            }
            update_option('wpem_linkedin_page_data', $organizations);
            return true;
        }else{
            return false;
        }
    }else{
        return false;
    }
}

/**
 * wpem_social_counter_youtube_channel_callback function.
 * @access public
 * @param 
 * @return void
 * @since 1.0.0
 */
function wpem_social_counter_youtube_channel_callback() {

    $wpem_youtube_settings = get_option('wpem_youtube_account_settings', true);
    $youtube_api_key = isset($wpem_youtube_settings['youtube_api_key']) ? $wpem_youtube_settings['youtube_api_key'] : '';
    $youtube_channel_slug = isset($wpem_youtube_settings['youtube_channel_slug']) ? $wpem_youtube_settings['youtube_channel_slug'] : '';

    if (!empty($youtube_api_key) && !empty($youtube_channel_slug)) {
       

         // Get channel id
        $url = 'https://www.googleapis.com/youtube/v3/search?part=snippet&q='.$youtube_channel_slug.'&type=channel&maxResults=1&key=' . $youtube_api_key;
        $response = wpem_get_rest_api_response($url);
        if(isset($response)){
            $channelId = $response['items'][0]['id']['channelId'];
            // get youtube channel data endpoint
            $channel_url = 'https://www.googleapis.com/youtube/v3/channels?part=statistics,snippet&id=' . $channelId . '&key=' . $youtube_api_key;

            $result = wpem_get_rest_api_response($channel_url);
            if(isset($result)){
                $youtube = array();
                $youtube['id'] = $response['items'][0]['id']['channelId'];
                $youtube['title'] = $result['items'][0]['snippet']['title'];
                $youtube['profilePhoto'] = $result['items'][0]['snippet']['thumbnails']['default']['url'];
                $youtube['subscriber'] = $result['items'][0]['statistics']['subscriberCount'];
                $youtube['view'] = $result['items'][0]['statistics']['viewCount'];
                $youtube['video'] = $result['items'][0]['statistics']['videoCount'];
                $channel_link = $result['items'][0]['snippet']['customUrl'];
                if($channel_link==null){
                    $youtube['channel_link'] = "https://youtube.com/channel/".$channelId;
                }else{
                    $youtube['channel_link'] = "https://youtube.com/".$channel_link;
                }

                //update youtube channel data
                update_option('wpem_youtube_data', $youtube);
                return true;
            }else{
                return false;
            }
        }else{
            return false;
        }
    }else{
        return false;
    }
}

