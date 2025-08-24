<?php
$booking_code = Config::getField('hotel_code', true);

$roomlist = $roombread = '';
$modalpopup = '';
$room_package = '';

/*
* package listing page
*/
if (defined('PACKAGE_PAGE') and isset($_REQUEST['slug'])) {

  $slug = !empty($_REQUEST['slug']) ? addslashes($_REQUEST['slug']) : '';

  $pkgRow = Package::find_by_slug($slug);
  if ($pkgRow->type == 1) {

    $imglink = IMAGE_PATH . 'preference/other/' . $siteRegulars->other_upload;
    $pkgRowImg = $pkgRow->banner_image;
    if ($pkgRowImg != "a:0:{}") {
      $pkgRowList = unserialize($pkgRowImg);
      $file_path = SITE_ROOT . 'images/package/banner/' . $pkgRowList[0];
      if (file_exists($file_path) and !empty($pkgRowList[0])) {
        $imglink = IMAGE_PATH . 'package/banner/' . $pkgRowList[0];
      } else {
        $imglink = IMAGE_PATH . 'preference/other/' . $siteRegulars->other_upload;
      }
    }

    $roombread .= '
         <div class="banner-section room-listing-img d-flex justify-content-center align-items-end position-relative text-white" style="background: url(' . $imglink . ') no-repeat center/cover;">
        <h1 class="position-absolute z-1">' . $pkgRow->title . '</h1>
    </div>
          <!-- start Search form script -->
  <div id="block-search">
    <div id="be-search-form" class="be-container">
      <a href="https://exely.com/" rel="nofollow" target="_blank">Hotel management software</a>
    </div>
  </div>
  <!-- end Search form script -->
    ';


    $sql = "SELECT *  FROM tbl_package_sub WHERE status='1' AND type = '{$pkgRow->id}' ORDER BY sortorder DESC ";

    $page = (isset($_REQUEST["pageno"]) and !empty($_REQUEST["pageno"])) ? $_REQUEST["pageno"] : 1;
    $limit = 200;
    $total = $db->num_rows($db->query($sql));
    $startpoint = ($page * $limit) - $limit;
    $sql .= " LIMIT " . $startpoint . "," . $limit;
    $query = $db->query($sql);
    $pkgRec = Subpackage::find_by_sql($sql);
    // pr($pkgRec);
    $image = '';

    if (!empty($pkgRec)) {

      foreach ($pkgRec as $key => $subpkgRow) {
        $imageList = '';
        $image = '';
        if ($subpkgRow->image != "a:0:{}") {
          $imageList = unserialize($subpkgRow->image);
          if (!empty($imageList)) {
            $image .= '<img src="' . IMAGE_PATH . 'subpackage/' . $imageList[0] . '" alt="" class="img-fluid">';
          }
        }
        // pr($subpkgRow);

        $roomlist .= '
                 <div class="row gx-xl-5 py-2 py-xl-0 py-sm-4 bg-white rounded-3 overflow-hidden align-items-center mb-5">
      <div class="col-lg-6 ps-xl-0">
        ' . $image . '
      </div>
      <div class="col-lg-6">
        <div class="room_details pe-md-4">
          <h1 class="my-3 my-sm-4"><a href="' . BASE_URL . $subpkgRow->slug . '" class="text-decoration-none">' . $subpkgRow->title . '</a></h1>
          <p class="overflow-hidden">' . $subpkgRow->detail . '</p>
          <div class="room_info mt-3">
            <ul class="list-unstyled d-flex gap-4">
              <li><span class="fw-semibold"><i class="fa-thin fa-up-right-and-down-left-from-center me-2"></i>Size : </span> ' . $subpkgRow->room_size . '</li>
              <li><span class="fw-semibold"><i class="fa-light fa-user me-2"></i>Occupancy : </span> ' . $subpkgRow->occupancy . '</li>
            </ul>
          </div>
          <div class="room_button mt-5">
            <div class="row">
              <div class="col-6">
                  <p class="fs-4 fw-medium lh-1"><small class="fs-6">Starting Price</small><br>' . $subpkgRow->currency . $subpkgRow->onep_price . '</p>
              </div>
              <div class="col-6 d-flex flex-wrap align-items-center gap-3 justify-content-end">
                <a href="' . BASE_URL . $subpkgRow->slug . '" class="text-decoration-none">Explore </a>
                <a href="/reservation?room-type=' . $subpkgRow->be_room_type . '" class="text-decoration-none booking--btn ">Book Now</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

                
                ';
      }

      $room_package = '
              <!--<section class="custom-container py-md-5 my-5">
                <div class="room_listing-wrapper">-->     
                    ' . $roomlist . '
                  <!--</div>
              </section>-->
                <!-- Room Ends -->';
    }
  } else {
    $imglink = IMAGE_PATH . 'preference/other/' . $siteRegulars->other_upload;
    $pkgRowImg = $pkgRow->banner_image;
    if ($pkgRowImg != "a:0:{}") {
      $pkgRowList = unserialize($pkgRowImg);
      $file_path = SITE_ROOT . 'images/package/banner/' . $pkgRowList[0];
      if (file_exists($file_path) and !empty($pkgRowList[0])) {
        $imglink = IMAGE_PATH . 'package/banner/' . $pkgRowList[0];
      } else {
        $imglink = IMAGE_PATH . 'preference/other/' . $siteRegulars->other_upload;
      }
    }

    $roombread .= '
     <div class="banner-section room-listing-img d-flex justify-content-center align-items-end position-relative text-white" style="background: url(' . $imglink . ') no-repeat center/cover;">
        <h1 class="position-absolute z-1">' . $pkgRow->title . '</h1>
    </div>
          <!-- start Search form script -->
  <div id="block-search">
    <div id="be-search-form" class="be-container">
      <a href="https://exely.com/" rel="nofollow" target="_blank">Hotel management software</a>
    </div>
  </div>
  <!-- end Search form script -->
    ';

    $sql = "SELECT *  FROM tbl_package_sub WHERE status='1' AND type = '{$pkgRow->id}' ORDER BY sortorder DESC ";

    $page = (isset($_REQUEST["pageno"]) and !empty($_REQUEST["pageno"])) ? $_REQUEST["pageno"] : 1;
    $limit = 200;
    $total = $db->num_rows($db->query($sql));
    $startpoint = ($page * $limit) - $limit;
    $sql .= " LIMIT " . $startpoint . "," . $limit;
    $query = $db->query($sql);
    $pkgRec = Subpackage::find_by_sql($sql);

    // pr($pkgRec);

    if (!empty($pkgRec)) {

      $count = 1;


      $max_count = count($subpkgRec);

      foreach ($pkgRec as $key => $subpkgRow) {
        $gallRec = SubPackageImage::getImagelimit_by(3, $subpkgRow->id);
        $subpkg_caro = '';
        foreach ($gallRec as $row) {
          $file_path = SITE_ROOT . 'images/package/galleryimages/' . $row->image;
          if (file_exists($file_path) and !empty($row->image)):

            // $active=($count==0)?'active':'';
            $subpkg_caro .= '
                    <div class="mad-owl-item">
                                        <img src="' . IMAGE_PATH . 'package/galleryimages/' . $row->image . '" alt="' . $row->title . '" />
                                    </div>

                     
                            
                                ';


          endif;
        }

        $button = '';
        $modal = '';
        $imageList = '';
        $image = '';
        if ($subpkgRow->image != "a:0:{}") {
          $imageList = unserialize($subpkgRow->image);
          if (!empty($imageList)) {
            $image .= '<img src="' . IMAGE_PATH . 'subpackage/' . $imageList[0] . '" alt="" class="img-fluid">';
          }
        }


        $roomlist .= '
                          <div class="row gx-xl-5 py-2 py-xl-0 py-sm-4 bg-white rounded-3 overflow-hidden align-items-center mb-5">
      <div class="col-lg-6 ps-xl-0">
        ' . $image . '
      </div>

      
      <div class="col-lg-6">
        <div class="room_details pe-md-4">
          <h1 class="my-3 my-sm-4"><a href="' . BASE_URL . $subpkgRow->slug . '" class="text-decoration-none">' . $subpkgRow->title . '</a></h1>
          <p class="overflow-hidden">' . $subpkgRow->detail . '
</p>
          <div class="room_button mt-5">
            <div class="row">
              <div class="col-md-6 d-flex flex-wrap align-items-center gap-3">
                <a href="" class="text-decoration-none booking--btn d-none hide">View Menu</a>
                <a href="' . BASE_URL . $subpkgRow->slug . '" class="text-decoration-none booking--btn">Explore </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
                ';




        $room_package = '
                <!--<section class="custom-container py-md-5 my-5">
                  <div class="dining_listing-wrapper">-->    
                    ' . $roomlist . '
                  <!--</div>
                </section>-->
                    
                
                <!-- Room Ends -->';
      }
    }
  }
}

/*
* package homepage listing
*/
$homeroomdetail = '';
if (defined('HOME_PAGE')) {


  $sql = "SELECT *  FROM tbl_package_sub WHERE status='1' AND type = '2' ORDER BY sortorder DESC ";

  $page = (isset($_REQUEST["pageno"]) and !empty($_REQUEST["pageno"])) ? $_REQUEST["pageno"] : 1;
  $limit = 200;
  $total = $db->num_rows($db->query($sql));
  $startpoint = ($page * $limit) - $limit;
  $sql .= " LIMIT " . $startpoint . "," . $limit;
  $query = $db->query($sql);
  $pkgRec = Subpackage::find_by_sql($sql);


  // pr($pkgRec);
  if (!empty($pkgRec)) {
    $pkgdetail = Package::find_by_id(2);


    foreach ($pkgRec as $key => $subpkgRow) {
      $gallRec = SubPackageImage::getImagelist_by($subpkgRow->id);

      $imageList = '';
      $imagepath = '';
      $imageList = unserialize($subpkgRow->image);
      // pr($imageList);

      if (!empty($imageList[0])) {
        $file_path = SITE_ROOT . 'images/subpackage/' . $imageList[0];
        if (file_exists($file_path) and !empty($imageList[0])):

          $imagepath .= IMAGE_PATH . 'subpackage/' . $imageList[0];


        endif;
      }

      $roomlist .= '
            <div class="swiper-slide">
        <figure class="figure">
           <a href="' . BASE_URL . $subpkgRow->slug . '"class="text-decoration-none text-black"> <img src="' . $imagepath . '" alt="' . $subpkgRow->title . '"></a>
          <figcaption class="my-3 ms-4 caption-title">
           <a href="' . BASE_URL . $subpkgRow->slug . '"class="text-decoration-none text-black"><h2 class="sub_title">' . $subpkgRow->title . '</h2></a>
            <ul class="list-unstyled d-flex gap-3 ul_font">
              <li>Size: ' . $subpkgRow->room_size . '</li>
              <li>Occupancy: ' . $subpkgRow->occupancy . '</li>
            </ul>
          </figcaption>
        </figure>
      </div>

                
                ';
    }
    $homeroomdetail .= '
         <div class="accomodation mb-5">
          <h1>' . $pkgdetail->sub_title . '</h1>
          <p>' . $pkgdetail->content . '</p>
        </div>';
    $room_package = '
<section class="home-room-package">
  <div class="swiper mySwiper home-room-list">
    <div class="swiper-wrapper">
                                ' . $roomlist . '
                                </div>
    <div class="button_wrapper position-absolute">
      <div class="swiper-button-next"><i class="fa-light fw-medium fa-arrow-right fa-2x text-black"></i></div>
      <div class="swiper-pagination position-absolute z-n1"></div>
      <div class="swiper-button-prev"><i class="fa-light fw-medium fa-arrow-left fa-2x text-black"></i></div>
    </div>
  </div>
</section>';
  }
}


$jVars['module:list-modalpop-up'] = $modalpopup;
$jVars['module:list-room-detail'] = $homeroomdetail;
$jVars['module:list-package-room'] = $room_package;
$jVars['module:list-package-room-bread'] = $roombread;


/*
* Sub package detail
*/
$resubpkgDetail = '';
$subimg = '';
$imageList = '';

if (defined('SUBPACKAGE_PAGE') and isset($_REQUEST['slug'])) {
  $slug = !empty($_REQUEST['slug']) ? addslashes($_REQUEST['slug']) : '';
  $subpkgRec = Subpackage::find_by_slug($slug);
  $gallRec = SubPackageImage::getImagelist_by($subpkgRec->id);

  $booking_code = Config::getField('hotel_code', true);
  if (!empty($subpkgRec)) {
    $pkhdata = Package::find_by_id($subpkgRec->type);
    // pr($pkhdata);
    if ($pkhdata->type == 1) {
      $relPacs = Subpackage::get_relatedpkg(1, $subpkgRec->id, 12);
      $imglink = '';
      if (!empty($subpkgRec->image2)) {
        $file_path = SITE_ROOT . 'images/subpackage/image/' . $subpkgRec->image2;
        if (file_exists($file_path)) {
          $imglink = IMAGE_PATH . 'subpackage/image/' . $subpkgRec->image2;
        } else {
          $imglink = IMAGE_PATH . 'static/default-art-pac-sub.jpg';
        }
      } else {
        $imglink = IMAGE_PATH . 'static/default-art-pac-sub.jpg';
      }

      $pkgRec = Package::find_by_id($subpkgRec->type);
      $subpkg_carousel = '';
      foreach ($gallRec as $row) {
        $file_path = SITE_ROOT . 'images/package/galleryimages/' . $row->image;
        if (file_exists($file_path) and !empty($row->image)):
          $subpkg_carousel .= '
                    <div class="item">
        <img src="' . IMAGE_PATH . 'package/galleryimages/' . $row->image . '" alt="' . $row->title . '">
      </div>         
                                ';
        endif;
      }

      $resubpkgDetail .= '
            <div class="slider_banner">
    <div class="owl-carousel room-slider position-relative">
    ' . $subpkg_carousel . '
     
    </div>
  </div>
          <!-- start Search form script -->
  <div id="block-search">
    <div id="be-search-form" class="be-container">
      <a href="https://exely.com/" rel="nofollow" target="_blank">Hotel management software</a>
    </div>
  </div>
  <!-- end Search form script -->
            ';


      $resubpkgDetail .= '
               <section class="custom-container py-md-5">
    <div class="room_details">
      <div class="row justify-content-center">
        <div class="col-xl-9">
          <div class="room_info">
            <h2 class="my-3">' . $subpkgRec->title . '</h2>
            <div class="room_occupancy">
              <ul class="list-unstyled d-flex gap-4 mb-5">
                <li><span class="fw-semibold"><i class="fa-thin fa-up-right-and-down-left-from-center me-2"></i>Size : </span> ' . $subpkgRec->room_size . '</li>
                <li><span class="fw-semibold"><i class="fa-light fa-user me-2"></i>Occupancy : </span> ' . $subpkgRec->occupancy . '</li>
              </ul>
              </div>
              <a href="/reservation?room-type=' . $subpkgRec->be_room_type . '" class="be-link">Book Now</a>
            <p class="lh-lg pe-lg-5" style="text-align:justify">' . $subpkgRec->content . ' </p>
          </div>
        </div>';


      $resubpkgDetail .= '
                                  <aside class="col-xl-3 px-0 room-side justify-content-center align-items-center d-flex mt-4">
          <div class="room--features-info">
            <div class="price_info text-center py-4">
              <h4 class="mb-0 text-white fs-4 text-uppercase mb-1">Starting from</h4>
              <h2 class="fs-1 text-white mb-0">' . $subpkgRec->currency . $subpkgRec->onep_price . ' /-</h2>
            </div>

          </div>
        </aside>';
      if (!empty($subpkgRec->feature)) {
        $ftRec = unserialize($subpkgRec->feature);
        if (!empty($ftRec)) {
          $resubpkgDetail .= '
                                       <div class="col-md-12 mt-5">
          <!-- room amenities -->
          <div class="room_amenities my-5">
          ';


          $resubpkgDetail .= '        
                                        
                                        ';
          foreach ($ftRec as $k => $v) {
            if (empty($v[1])) {
              continue; // Skip if no feature IDs
            }
            if (!isset($v[0][0])) {
              $feattitle = $v[0][0];
            } else {
              $feattitle = 'Room Amenities';
            }
            $resubpkgDetail .= '
                          <h2 class="my-5 text-center">' . $feattitle . '</h2>
            <div class="row row-gaping-only gap-2 gap-sm-3 justify-content-sm-center">';
            if (!empty($v[1])) {
              $sfetname = '';
              $i = 0;
              $resubpkgDetail .= '';
              $feature_list = '';
              foreach ($v[1] as $kk => $vv) {
                $sfetname = Features::find_by_id($vv);
                $feature_list .= '
                                 <div class="col-lg-2 col-sm-3 col-5 room__icons text-center">
                <img src="' . BASE_URL . 'images/features/' . $sfetname->image . '" alt="wifi" class="mb-3" width="100%">
                <p>' . $sfetname->title . '</p>
              </div>';
                $i++;
                if (($i % 4 == 0) || (end($v[1]) == $vv)) {
                  $resubpkgDetail .= '
                                                                ' . $feature_list . '
                                                        
                                                            ';
                  $feature_list = '';
                }
              }
            }
            $resubpkgDetail .= '
                <div class="col-lg-2 col-sm-3 col-5 room__icons py-0 text-center opacity-0 d-sm-none">
              </div>
               </div>';
          }
        }
        $resubpkgDetail .= '
          </div>';
      }


      $otherroom = '';
      $rooms = Subpackage::get_relatedsub_by($subpkgRec->type, $subpkgRec->id);


      if (!empty($rooms)) {


        foreach ($rooms as $room) {
          if (!empty($room->image)) {
            $img123 = unserialize($room->image);

            if (file_exists($file_path) && !empty($img123[0])) {
              $imglink = IMAGE_PATH . 'subpackage/' . $img123[0];
              $file_path = SITE_ROOT . 'images/subpackage/' . $img123[0];
            } else {
              $imglink = IMAGE_PATH . 'static/static.jpg';
            }
          } else {
            $imglink = IMAGE_PATH . 'static/static.jpg';
          }


          $otherroom .= '
                    <div class="item">
                <div class="card mt-2 bg-transparent border-0">
                  <img class="card-img-top" src="' . $imglink . '" alt="' . $room->title . '">
                  <div class="card-body mb-4 me-4">
                    <h5 class="card-title mb-3"><a href="' . BASE_URL . $room->slug . '" class="text-decoration-none">
                        ' . $room->title . '</a></h5>
                    <p class="card-text mb-4">' . $room->detail . '</p>
                    <a href="' . BASE_URL . $room->slug . '" class="booking--btn text-decoration-none">Explore</a>
                  </div>
                </div>
              </div>

			';
        }
        $resubpkgDetail .= '
            <div class="other--rooms my-5">
                   <h2 class="my-3 mt-5">Similar Rooms</h2>
                   <div class="owl-carousel owl-other-rooms position-relative">
                                   ' . $otherroom . '
                                   </div>
                 </div>
             </div>';
        //$otherroom.='';
        $resubpkgDetail .= '
    </div>
      </div>
    </div>
  </section>

                
        ';
      }
    }
    /********For service inner page ***************/
    elseif ($subpkgRec->type == 3) {
      $relPacs = Subpackage::get_relatedpkg(1, $subpkgRec->id, 12);
      $imglink = '';
      if (!empty($subpkgRec->image2)) {
        $file_path = SITE_ROOT . 'images/subpackage/image/' . $subpkgRec->image2;
        if (file_exists($file_path)) {
          $imglink = IMAGE_PATH . 'subpackage/image/' . $subpkgRec->image2;
        } else {
          $imglink = IMAGE_PATH . 'static/default.jpg';
        }
      } else {
        $imglink = IMAGE_PATH . 'static/default.jpg';
      }
      $gallRec = SubPackageImage::getImagelist_by($subpkgRec->id);
      $subpkg_carousel = '';
      foreach ($gallRec as $row) {
        $file_path = SITE_ROOT . 'images/package/galleryimages/' . $row->image;
        if (file_exists($file_path) and !empty($row->image)):
          $subpkg_carousel .= '
                    <div class="item">
        <img src="' . IMAGE_PATH . 'package/galleryimages/' . $row->image . '" alt="' . $row->title . '">
      </div>         
                                ';
        endif;
      }


      $resubpkgDetail .= '
            <div class="slider_banner">
    <div class="owl-carousel room-slider position-relative">
    ' . $subpkg_carousel . '
     
    </div>
  </div>
            <!-- start Search form script -->
  <div id="block-search">
    <div id="be-search-form" class="be-container">
      <a href="https://exely.com/" rel="nofollow" target="_blank">Hotel management software</a>
    </div>
  </div>
  <!-- end Search form script -->
            ';






      $resubpkgDetail .= '
             <section class="custom-container py-md-5 mb-5">
    <div class="dining_details">
      <div class="row justify-content-center text-center">
        <div class="col-sm-8">
          <div class="dining_info">
            <h2 class="my-3">' . $subpkgRec->title . '</h2>
            <p class="lh-lg pe-lg-5" style="text-align:justify">' . $subpkgRec->content . '</p>
          </div>
        </div>
        <div class="col-sm-6 mt-4">

 <table class="table-bordered text-center w-100">
	<tbody>
		<tr>
			<th scope="col">
				Capacity</th>
			<th scope="col">
				Type</th>
			<th scope="col">
				Timing</th>
		</tr>
		<tr>
			<td>
				' . $subpkgRec->round_table . '</td>
			<td>
				' . $subpkgRec->room_service . '</td>
			<td>
				' . $subpkgRec->theatre_style . '</td>
		</tr>
	</tbody>
</table>
        </div>
      </div>
    </div>
  </section>


';
      // pr($subpkgRec->room_service);
    } else {
      $relPacs = Subpackage::get_relatedpkg(1, $subpkgRec->id, 12);
      $imglink = '';
      if (!empty($subpkgRec->image2)) {
        $file_path = SITE_ROOT . 'images/subpackage/image/' . $subpkgRec->image2;
        if (file_exists($file_path)) {
          $imglink = IMAGE_PATH . 'subpackage/image/' . $subpkgRec->image2;
        } else {
          $imglink = IMAGE_PATH . 'static/default.jpg';
        }
      } else {
        $imglink = IMAGE_PATH . 'static/default.jpg';
      }
      $gallRec = SubPackageImage::getImagelist_by($subpkgRec->id);
      $subpkg_carousel = '';
      foreach ($gallRec as $row) {
        $file_path = SITE_ROOT . 'images/package/galleryimages/' . $row->image;
        if (file_exists($file_path) and !empty($row->image)):
          $subpkg_carousel .= '
                    <div class="item">
        <img src="' . IMAGE_PATH . 'package/galleryimages/' . $row->image . '" alt="' . $row->title . '">
      </div>         
                                ';
        endif;
      }


      $resubpkgDetail .= '
            <div class="slider_banner">
    <div class="owl-carousel room-slider position-relative">
    ' . $subpkg_carousel . '
     
    </div>
  </div>
            <!-- start Search form script -->
  <div id="block-search">
    <div id="be-search-form" class="be-container">
      <a href="https://exely.com/" rel="nofollow" target="_blank">Hotel management software</a>
    </div>
  </div>
  <!-- end Search form script -->
            ';






      $resubpkgDetail .= '
        <section class="custom-container py-md-5 mb-5">
    <div class="dining_details">
      <div class="row justify-content-center text-center">
        <div class="col-md-8">
          <div class="dining_info">
            <h2 class="my-3">' . $subpkgRec->title . '</h2>
            <p class="lh-lg pe-lg-5" style="text-align:justify">' . $subpkgRec->content . '</p>
         </div>
        </div>
        <div class="col-xl-9 col-sm-12 table_wrapper overflow-auto">
          <table class="table mt-5 table-bordered table mt-5 mx-auto text-center">
            <thead>
              <tr>
                <th scope="col">
                  <img src="template/web/image/size/area.png" alt="" style= "width:65px;">
                  Hall Size
                </th>
                <th scope="col">
                  <img src="template/web/image/size/ushape.png" alt="">

                  U Shape</th>

                <th scope="col">
                  <img src="template/web/image/size/classroom.png" alt="">

                  Classroom</th>
                <th scope="col">
                  <img src="template/web/image/size/theatre.png" alt="">

                  Theatre</th>
                <th scope="col">
                  <img src="template/web/image/size/rounded.png" alt="">

                  Round Table</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>
                  ' . $subpkgRec->size . '</td>
                <td>
                  ' . $subpkgRec->shape . '</td>
                <td>
                  ' . $subpkgRec->class_room_style . '</td>
                <td>
                  ' . $subpkgRec->theatre_style . '</td>
                <td>
                   ' . $subpkgRec->round_table . '</td>

              </tr>
            </tbody>
          </table>
        </div>
        <div class="col-md-12 mt-5 d-flex justify-content-center">
  <a class="btn text-nowrap btn_styling text-white py-2 px-xl-3 rounded_all_lg" 
     style="background-color: var(--color-maron); font-size: 14px;" 
     href="https://wa.me/' . $siteRegulars->whatsapp_a . '" 
     target="_blank">
    Book Now
  </a>
</div>

';
      if (!empty($subpkgRec->feature)) {
        $ftRec = unserialize($subpkgRec->feature);
        if (!empty($ftRec)) {
          $resubpkgDetail .= '
                         <div class="col-md-12 mt-5">
    <!-- room amenities -->
    <div class="room_amenities my-5">
    ';

          $resubpkgDetail .= '        
                          
                          ';
          // pr($ftRec);
          foreach ($ftRec as $k => $v) {
            if (empty($v[1])) {
              continue; // Skip if no feature IDs
            }
            if (!isset($v[0][0])) {
              $feattitle = $v[0][0];
            } else {
              $feattitle = 'Hall Amenities';
            }


            $resubpkgDetail .= '
            <h2 class="my-5 text-center">' . $feattitle . '</h2>
<div class="row row-gaping-only gap-2 gap-sm-3 justify-content-sm-center">';
            if (!empty($v[1])) {
              $sfetname = '';
              $i = 0;
              $resubpkgDetail .= '';
              $feature_list = '';
              foreach ($v[1] as $kk => $vv) {
                $sfetname = Features::find_by_id($vv);
                $feature_list .= '
                   <div class="col-lg-2 col-sm-3 col-5 room__icons text-center">
  <img src="' . BASE_URL . 'images/features/' . $sfetname->image . '" alt="wifi" class="mb-3" width="100%">
  <p>' . $sfetname->title . '</p>
</div>';
                $i++;
                if (($i % 4 == 0) || (end($v[1]) == $vv)) {
                  $resubpkgDetail .= '
                                                  ' . $feature_list . '
                                          
                                              ';
                  $feature_list = '';
                }
              }
            }
            $resubpkgDetail .= '
           </div>
 </div>';
          }
        }
        $resubpkgDetail .= '
              <!-- room amenities end -->
        </div>
      </div>
    </div>
  </section>';
      }
    }
  }
}

$jVars['module:sub-package-detail'] = $resubpkgDetail;
