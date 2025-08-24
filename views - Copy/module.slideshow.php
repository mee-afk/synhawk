<?php




$mainslides='';

$slides = Slideshow::getSlideshow_by('0','','');
// pr($slides);
if(!empty($slides)){
    
    $mainslides.='
          <section class="homepage_slider position-relative">
  <div class="slider-carousel owl-carousel">';
                      foreach($slides as $slide){
                        $mainslides.='';
                        $file_path = SITE_ROOT.'images/slideshow/'.$slide->image;
            if(file_exists($file_path) and !empty($slide->image)) {
                        $mainslides.='
                        
                         <div class="item position-relative">
      <figure class="mb-0">
        <img src="'.IMAGE_PATH.'slideshow/'.$slide->image. '" alt="temple bell" class="img-fluid">
        <div class="custom-container custom-container-margin">
          <figcaption class="figure-caption text-center text-sm-start text-white position-absolute">
            <span class="text-uppercase mb-0">'.strip_tags($slide->content).'</span>
            <h2>'.$slide->sub_title.'</h2>
          </figcaption>
        </div>
      </figure>
    </div>';

                      }
                      }
                      $mainslides.='';
    $mainslides.=' </div>
</section>
<!-- start Search form script -->
<div id="block-search" class="block-search block-search--main">
  <div id="be-search-form" class="be-container">
    <a href="https://exely.com/" rel="nofollow" target="_blank">Hotel management software</a>
  </div>
</div>
<!-- end Search form script -->
';

}

$jVars['module:homeslider']= $mainslides;


/* First Slideshow */
$reslide=$rescontent = '';

$Records = Slideshow::getSlideshow_by('','',1);
// pr($Records);
// var_dump($Records); die();
if($Records) {
    $reslide.='';
        foreach($Records as $RecRow) {
        
           
            $file_path = SITE_ROOT.'images/slideshow/'.$RecRow->image;
            if(file_exists($file_path) and !empty($RecRow->image)) {
                $reslide .= '

                <div class="item"><img src="'.IMAGE_PATH.'slideshow/'.$RecRow->image.'" alt="'.$RecRow->title.'" width="100%"></div>
                
                ';

                $rescontent = '<h1>'.$siteRegulars->upcomingcontent.'</h1>';

            }
           
        }
    $reslide.=' ';
}

$jVars['module:slideshow-uc']= $reslide;
$jVars['module:slideshow-content']= $rescontent;




?>