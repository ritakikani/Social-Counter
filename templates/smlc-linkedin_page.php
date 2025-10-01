    <?php
    if(!empty($page)){ ?>
        <div class="tjf-col-lg-3 tjf-col-md-4 tjf-col-sm-6 tjf-mt-4">
        <a href="https://www.linkedin.com/company/<?php echo $page['id'];?>" class="tjf-jobs-social-media-page" target="_blank">
            <img src="<?php echo $page['logo'];?>">
            <small>Followers</small>
            <!-- <small><?php echo $page['page_name'];?></small> -->
            <h4><?php echo $page['followers'];?></h4>
            <i class="tjf-icon-linkedin"></i>
        </a>
    </div>
    <?php } ?>
   