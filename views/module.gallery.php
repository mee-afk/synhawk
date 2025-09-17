<?php
$reslgall = '';

$gallRec = Gallery::getParentgallery(2);
if (!empty($gallRec)) {
  foreach ($gallRec as $gallRow) {
    $childRec = GalleryImage::getGalleryImages($gallRow->id);
    // pr($childRec);
    if (!empty($childRec)) {
     
      $reslgall .= '';
     
      foreach ($childRec as $childRow) {
     
        $file_path = SITE_ROOT . 'images/gallery/galleryimages/' . $childRow->image;
        if (file_exists($file_path) and !empty($childRow->image)) {
          $reslgall .= '
            <div class="gallery-slide-img">
              <img src="' . IMAGE_PATH . 'gallery/galleryimages/' . $childRow->image . '" alt="' . $childRow->title . '">
            </div>
          ';
        }
      }
     
      $reslgall .= '';
    }
  }
}

$res_gallery = '
               <div class="gallery-slider justify-content-between overflow-hidden" id="gallerySlider">
                      <!-- Slides will be dynamically inserted here -->
                      '. $reslgall .'
                  </div>

                 <div class="slider-controls">
                    <div class="slider-arrow prev-arrow">
                        <i class="fas fa-chevron-left"></i>
                    </div>
                    
                    <div class="slider-dots" id="sliderDots">
                        <!-- Dots will be dynamically inserted here -->
                    </div>
                    
                    <div class="slider-arrow next-arrow">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </div>
                
              

               <div class="text-center mt-5">
                 <a href="'.BASE_URL.'/gallery-list" class="view-all-btn text-decoration-none w-25 text-center">
                          View Full Gallery  
                        </a>
               </div>

                
                <!-- Gallery Ends -->
                
                ';

$jVars['module:galleryHome'] = $res_gallery;



$dininggallery = '';
$galldining = GalleryImage::getImagelist_by(19, 3);
if (!empty($galldining)) {
    $dininggallery .= '<div class="row about">
                     <div class="demo-gallery">
    		     <div id="lightgallery" class="list-unstyled">';
    foreach ($galldining as $row) {
        $dininggallery .= '<div class="item col-sm-4 col-xs-12" data-responsive="' . IMAGE_PATH . 'gallery/galleryimages/' . $row->image . '" data-src="' . IMAGE_PATH . 'gallery/galleryimages/' . $row->image . '" data-sub-html="<h4>' . $row->title . '</h4>">
                        <a href="">
                            <img src="' . IMAGE_PATH . 'gallery/galleryimages/' . $row->image . '"/>
                        </a>
                    </div>';
    }
    $dininggallery .= '</div>
    </div>
    </div>';
}
$jVars['module:dining-gallery'] = $dininggallery;

$gallerybread='';
$siteRegulars = Config::find_by_id(1);
$imglink= $siteRegulars->gallery_upload ;
if(!empty($imglink)){
    $img= IMAGE_PATH . 'preference/gallery/' . $siteRegulars->gallery_upload ;
}
else{
    $img=IMAGE_PATH . 'preference/other/' . $siteRegulars->other_upload;
}

$gallerybread='

        <!-- start Search form script -->
  <!-- <div id="block-search">
    <div id="be-search-form" class="be-container">
      <a href="https://exely.com/" rel="nofollow" target="_blank">Hotel management software</a>
    </div>
  </div>  -->
  <!-- end Search form script -->

  <section class="banner-header bg-fixed bg-img" data-overlay-dark="5"
      style="background-image: url('.$img.');">
      <div class="container">
        <div class="row">
          <div class="col-md-12 text-center">
            <div class="title fw-normal">Gallery</div>
            <!--<div class="subtitle"></div>-->
          </div>
        </div>
      </div>
    </section>
';

$jVars['module:gallery-bread'] = $gallerybread;

/**
 *      Main Gallery
 */
$thegal = $gallerylistbread = $thegalnav= '';
$gallRectit = Gallery::getParentgallery();

if ($gallRectit) {
  // pr($gallRectit);
    $thegal .= '';
    // pr($gallRectit);
    foreach ($gallRectit as $row) {
      
        $thegalnav .= '
          <button class="filter-btn" data-filter="' . $row->slug . '">' . $row->title . '</button>
        ';
        
    }
    $thegal .= '';

    // $thegal .= '
    //     <div id="gallery" class="gallery full-gallery de-gallery gallery-3-cols">
    // ';
    foreach ($gallRectit as $row) {

        $gallRec = GalleryImage::getGalleryImages($row->id);
        foreach ($gallRec as $row1) {
            // pr($row);
            // pr($row1);

            $file_path = SITE_ROOT . 'images/gallery/galleryimages/' . $row1->image;
            if (file_exists($file_path) and !empty($row1->image)):
                $thegal .= '
                <div class="col-12 col-sm-6 col-lg-4 overflow-hidden gallery-item ' . $row->slug . ' ">
            <a href="' . IMAGE_PATH . 'gallery/galleryimages/' . $row1->image . '" class="glightbox" data-gallery="gallery">
              <div class="position-relative hover-scale overflow-hidden rounded room-card abt-img">

                <img src="' . IMAGE_PATH . 'gallery/galleryimages/' . $row1->image . '" alt="' . $row1->title . '" class="img-fluid hover-scale w-100 h-100 object-cover ">

                <div class="room-overlay text-white p-4">
                  <h6 class="mb-0">' . $row1->title . '</h6>
                  <!--<small class=" position-absolute bottom-0 pb-5 ps-5 ">$120 / night</small>-->
                </div>
              </div>
            </a>

          </div>
                ';
            endif;
        }
    }
    $thegal .= '';

}

$jVars['module:gallery-list'] = $thegal;
$jVars['module:gallery-nav'] = $thegalnav;
