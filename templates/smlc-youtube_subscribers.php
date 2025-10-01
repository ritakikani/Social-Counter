<a href="<?php echo $wpem_youtube_data['channel_link'];?>" target="_blank" class="tjf-jobs-others-social-media-flex">
	<div class="tjf-jobs-others-social-media-img">
		<img src="<?php echo $wpem_youtube_data['profilePhoto'];?>">
	</div>
	<div class="tjf-jobs-others-social-media-content">
		<h4><?php echo $wpem_youtube_data['title'];?></h4>
		<div class="tjf-jobs-others-social-media-likes">
			<b><?php echo number_format(round($wpem_youtube_data['view'], -2), -4, '.', ',');?></b>
			<small>Total Views</small>
		</div>
		<div class="tjf-jobs-others-social-media-followers">
			<b><?php echo number_format(round($wpem_youtube_data['subscriber'], -2), -4, '.', ',');?></b>
			<small>Total Subscribers</small>
		</div>
	</div>
</a>