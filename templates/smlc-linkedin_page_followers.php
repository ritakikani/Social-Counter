<?php
foreach($wpem_linkedin_pages as $pages){ ?>
    <div class="tjf-col-lg-3 tjf-col-md-4 tjf-col-sm-6 tjf-mt-4">
        <a href="https://www.linkedin.com/company/<?php echo $pages['id'];?>" class="tjf-jobs-social-media-page" target="_blank">
            <img src="<?php echo $pages['logo'];?>">
            <small><?php echo $pages['page_name'];?></small>
            <!-- <small>Followers</small> -->
            <h4><?php echo number_format($pages['followers'], -4, '.', ',');?></h4>
            <i class="tjf-icon-linkedin"></i>
        </a>
    </div>
<?php } ?>
