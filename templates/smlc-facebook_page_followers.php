
    <?php
    foreach($wpem_facebook_pages as $pages){ ?>
        <div class="tjf-col-lg-3 tjf-col-md-4 tjf-col-sm-6 tjf-mt-4">
            <a href="<?php echo $pages['link'];?>" class="tjf-jobs-social-media-page" target="_blank">
                <img src="<?php echo $pages['picture'];?>">
                <small>Likes</small>
                <h4><?php echo $pages['likes'];?></h4>
                <i class="tjf-icon-facebook"></i>
            </a>
        </div>
    <?php } ?>

   