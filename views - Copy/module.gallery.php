<?php
$reslgall = '';

$gallRec = Gallery::getParentgallery();
pr($gallRec);
if (!empty($gallRec)) {
  foreach ($gallRec as $gallRow) {
    $childRec = GalleryImage::getGalleryImages($gallRow->id);
    if (!empty($childRec)) {
      $reslgall .= '';
      foreach ($childRec as $childRow) {
        pr($childRec);
        $file_path = SITE_ROOT . 'images/gallery/galleryimages/' .  $childRow->image;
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
                
                <!-- Gallery Ends -->';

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
<div
    class="banner-section gallery-bg-img d-flex justify-content-center align-items-end position-relative text-white" style=" background: url('.$img.') no-repeat center/cover;">
    <h1 class="position-absolute z-1">Gallery</h1>
  </div>
        <!-- start Search form script -->
  <div id="block-search">
    <div id="be-search-form" class="be-container">
      <a href="https://exely.com/" rel="nofollow" target="_blank">Hotel management software</a>
    </div>
  </div>
  <!-- end Search form script -->
';

$jVars['module:gallery-bread'] = $gallerybread;

/**
 *      Main Gallery
 */
$thegal = $gallerylistbread = $thegalnav= '';
$gallRectit = Gallery::getParentgallery();

if ($gallRectit) {
    $thegal .= '';
    foreach ($gallRectit as $row) {
      pr($row);
        $thegalnav .= '
        <button data-filter=".gb-' . $row->id . '">' . $row->title . '</button>
        ';
       
        
    }
    $thegal .= '';

    // $thegal .= '
    //     <div id="gallery" class="gallery full-gallery de-gallery gallery-3-cols">
    // ';
    foreach ($gallRectit as $row) {

        $gallRec = GalleryImage::getGalleryImages($row->id);
        foreach ($gallRec as $row1) {
            // pr($row1);

            $file_path = SITE_ROOT . 'images/gallery/galleryimages/' . $row1->image;
            if (file_exists($file_path) and !empty($row1->image)):
                $thegal .= ' 
                <div class="col-md-4  element-item gb-' . $row->id . '">
            <a href="' . IMAGE_PATH . 'gallery/galleryimages/' . $row1->image . '">
              <img src="' . IMAGE_PATH . 'gallery/galleryimages/' . $row1->image . '" alt="' . $row1->title . '">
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
