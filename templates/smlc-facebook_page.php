    <?php
    if(!empty($page)){ ?>
        <div class="tjf-col-lg-3 tjf-col-md-4 tjf-col-sm-6 tjf-mt-4">
            <a href="<?php echo $page['link'];?>" class="tjf-jobs-social-media-page" target="_blank">
                <img src="<?php echo $page['picture'];?>">
                <small>Likes</small>
                <h4><?php echo $page['likes'];?></h4>
                <i class="tjf-icon-facebook"></i>
            </a>
        </div>
    <?php } ?>
   