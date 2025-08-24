<?php
$booking_code = Config::getField('hotel_code', true);

$roomlist = $roombread = '';
$modalpopup = '';
$room_package = '';
$experienceInfo = '';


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
      <section class="banner-header bg-fixed bg-img" data-overlay-dark="5"
        style="background-image: url(' . $imglink . ');">
        <div class="container">
          <div class="row">
            <div class="col-md-12 text-center">
              <div class="title fw-normal">' . $pkgRow->title . '
                <!-- <p class="fs-5 lead text-mute">Experience comfort and elegance in our carefully designed accommodations </p> -->
              </div>
              <!--<div class="subtitle"></div>-->
            </div>
          </div>
        </div>
      </section>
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
      
      $room_package .= '
        <div class="container py-5">
          <!-- <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4  ">
            <div>
              <h2 class="fw-bold">Accommodations</h2>
              <p>Select from our comfortable and elegant room options</p>
            </div>
            <div class="mt-3 mt-md-0 asdsa overflow-x-auto  gap-3">
              <button class="btn filter-btn me-2">All Rooms</button>
              <button class="btn filter-btn me-2">Standard Rooms</button>
              <button class="btn filter-btn">Suites</button>
              <button class="btn filter-btn me-2">Family Rooms</button>
              <button class="btn filter-btn">Luxury</button>
            </div>
          </div> -->

          <div class="d-flex flex-column  flex-xl-row align-items-xl-center mb-4">

            <!-- Heading -->
            <div>
              <h2 class="fw-bold">' . $pkgRow->title . '</h2>
              <p>' . $pkgRow->sub_title . '</p>
            </div>

            <!-- Scrollable Button Group -->
            <div class="mt-3 mt-md-0 w-100 w-md-auto">
              <div class="d-flex justify-content-md-end overflow-auto gap-2">
                <button class="btn filter-btn flex-shrink-0" data-filter="all">All Rooms</button>
                <button class="btn filter-btn flex-shrink-0" data-filter="standard">Standard Rooms</button>
                <button class="btn filter-btn flex-shrink-0" data-filter="suites">Suites</button>
                <button class="btn filter-btn flex-shrink-0" data-filter="family">Family Rooms</button>
                <button class="btn filter-btn flex-shrink-0" data-filter="luxury">Luxury</button>
              </div>
            </div>
          </div>

          <div class="row g-4">
      ';

      foreach ($pkgRec as $key => $subpkgRow) {

        $imageList = '';
        $image = '';
        if ($subpkgRow->image != "a:0:{}") {
          $imageList = unserialize($subpkgRow->image);
          if (!empty($imageList)) {

            $image .= '<img src="' . IMAGE_PATH . 'subpackage/' . $imageList[0] . '" class="card-img-top fixed-img" alt="Deluxe King Room">';
          }
        }


        // Check if features exist for this room
        // Build amenities for listing cards (2 cols, max 6, proper wrapping)
        // Check if features exist for this room
        // Build amenities for listing cards (max 6, proper wrapping)
        // Build amenities for listing cards (max 6, no view more)
        $listingPageAmenities = '';
        if (!empty($subpkgRow->feature)) {
          $ftRec = unserialize($subpkgRow->feature);
          if (!empty($ftRec)) {
            $listingPageAmenities .= '
              <div class="mb-3">
                <h6 class="fw-semibold mb-2">Room Amenities:</h6>
                <ul class="list-unstyled small mb-0">
            ';

            $count = 0;

            foreach ($ftRec as $k => $v) {
              if (empty($v[1])) continue; // no feature IDs
              foreach ($v[1] as $kk => $vv) {
                if ($count >= 6) break 2; // stop at 6
                $sfetname = Features::find_by_id($vv);
                if ($sfetname && !empty($sfetname->title)) {
                  $title = htmlspecialchars($sfetname->title, ENT_QUOTES, 'UTF-8');
                  $listingPageAmenities .= '
                    <li class="mb-1">
                      <div class="d-flex align-items-start">
                        <i class="bi bi-check-circle text-theme me-2 mt-1 flex-shrink-0"></i>
                        <span class="flex-grow-1">' . $title . '</span>
                      </div>
                    </li>
                  ';
                  $count++;
                }
              }
            }

            $listingPageAmenities .= '
                </ul>
              </div>'; // close mb-3
          }
        }


        $roomlist .= '
            <!-- Room Card -->
            <div class="col-md-6 col-lg-4 mb-4 room-type ' . $subpkgRow->slug . '">
              <div class="card h-100 border border-warning transition-hover">
                ' . $image . '
                <div class="card-body d-flex flex-column">
                  <!-- Title and Price -->
                  <div class="d-flex justify-content-between align-items-start mb-3">
                    <h5 class="card-title fw-bold mb-0"><a href="' . BASE_URL . $subpkgRow->slug . '" class="text-decoration-none text-black">' . $subpkgRow->title . '</a></h5>
                    <div class="text-end">
                      <span class="h5 fw-bold">' . $subpkgRow->currency . $subpkgRow->onep_price . '</span>
                      <div class="text-muted small">per night</div>
                    </div>
                  </div>

                  <!-- Description -->
                  <p class="card-text mb-3">
                    ' . $subpkgRow->detail . '
                  </p>

                  <!-- Meta Info -->
                  <div class="d-flex justify-content-between text-muted mb-3">
                    <small><i class="bi bi-arrows-fullscreen me-1"></i>' . $subpkgRow->room_size . '</small>
                    <small><i class="bi bi-people me-1"></i>' . $subpkgRow->occupancy . '</small>
                  </div>

                  <!-- Amenities -->
                  ' . $listingPageAmenities . '

                  <!-- Button (aligned bottom if space allows) -->
                  <div class="mt-auto d-flex gap-2 ">

                  <!-- view more button -->
                    <a href="' . BASE_URL . $subpkgRow->slug . '" class="btn btn-nofill w-100">View Details</a>

                    <!-- book now button -->
                    <a href=" ' . BASE_URL . 'result.php?hotel_code=' . $booking_code . ' " class="btn btn-fill w-100 text-white">Book Now</a>
                  </div>
                </div>
              </div>
            </div>
        ';
      }

      $room_package .= '
            <!--<section class="custom-container py-md-5 my-5">
              <div class="room_listing-wrapper">-->
                  ' . $roomlist . '
                <!--</div>
            </section>-->
            <!-- Room Ends -->
        
          </div>
        </div>
      ';

      // $roomPolicies1 = '';
        $accommodationList = Package::getPackage();
        if (!empty($accommodationList)) {
          foreach ($accommodationList as $package) {
            if ($package->type == 1) {
              $room_package .= $package->content;
              break; // stop looping once found
            }
          }
        }

    }
  } else {
    // pr('sad');

    $pkgList=Package::getPackage();
    // pr($pkgList);

    // pr($slug);
    // pr($pkgRow);
    // dine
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
         <!-- banner section -->
    <section class="banner-header bg-fixed bg-img" data-overlay-dark="5"
      style="background-image: url(' . $imglink . ');">
      <div
        class="container h-100 position-relative z-1 d-flex flex-column justify-content-center align-items-center text-center px-4">
        <h1 class="text-white display-4 fw-bold mb-4">' . $pkgRow->bannertitle . '</h1>
        <p class="text-white fs-5 mb-0 mx-auto" style="max-width: 600px;">
          Host unforgettable events in our elegant halls — ideal for weddings, conferences, galas, and more.
        </p>
      </div>
    </section>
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
    $experienceInfo = $pkgRow->content1;
    $room_package .= '
        <!-- Culinary Experience Section -->
        <section class="bg-white  py-5">
        <div class="container py-4 px-4 my-5">
        ' . $experienceInfo . '
        </div>
        </section>
    ';

    if (!empty($pkgRec)) {

      $count = 1;
      // pr($pkgRow);


      $max_count = count($subpkgRec);
      // pr($subpkgRec);

     
      $roomlist = '';
      $diningMetaInfo = '';
      $hallsMetaInfo = '';
      

        

         $room_package .= '
          <!-- Dining Options Section -->
          <section class="py-5  bg-light">
            <div class="container py-4 px-4 my-5">
              <div class="text-center mb-5">
                <h2 class="display-5 fw-bold text-dark mb-3">' . $pkgRow->title . '</h2>
                <p class="text-muted mx-auto" style="max-width: 700px;">
                ' . $pkgRow->sub_title . '
                </p>
              </div>
              <div class="row g-4">
        ';

        foreach ($pkgRec as $key => $subpkgRow) {
          // pr($subpkgRow);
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
          // pr($experienceInfo);
       



          $button = '';
          $modal = '';
          $imageList = '';
          $image = '';
          // pr($subpkgRow);
          if ($subpkgRow->image != "a:0:{}") {
            $imageList = unserialize($subpkgRow->image);
            // pr($imageList);
            if (!empty($imageList)) {
              $image .= ' <img
                    src="' . IMAGE_PATH . 'subpackage/' . $imageList[0] . '"
                    class="card-img-top h-100 w-100 object-fit-cover cursor-pointer hover-scale view-more"
                    alt="Restaurant" onclick="openLightbox(0)">';
              // pr($image);
            }
          }
          
          
            // pr($subpkgRow);
          //  pr($subpkgRow->theatre_style);
          // pr($subpkgRow);
          // pr($room_package);
          $diningMetaInfo ='
            <!-- meta info -->

                  <div class="border-top pt-3">
                    <div class="d-flex align-items-center text-muted mb-2">
                      <i class="bi bi-clock text-warning me-2"></i>
                      <span>' . $subpkgRow->theatre_style . '</span>
                    </div>
                    <div class="d-flex align-items-center text-muted">
                      <i class="bi bi-people text-warning me-2"></i>
                      <span> Occupancy: ' . $subpkgRow->round_table . '</span>
                    </div>
                  </div>
                  <div class="d-flex gap-3 mt-auto">
                    <button data-bs-toggle="modal" data-bs-target="#reservationModal"
                      class="btn btn-fill text-white flex-grow-1">Reserve a
                      Table</button>
                    <button class="btn btn-nofill flex-grow-1">View Menu</button>
                  </div>
                  
          ';

          $hallsMetaInfo ='
            <!-- meta info -->

                  <div class="border-top py-3">
                    <div class="d-flex align-items-center text-muted mb-2">
                      <i class="bi bi-columns-gap text-warning me-2"></i>
                      <span>Setup Style: Banquet / Theatre / Classroom' . $subpkgRow->theatre_style . '</span>
                    </div>
                    <div class="d-flex align-items-center text-muted">
                      <i class="bi bi-arrows-fullscreen text-warning me-2"></i>
                      <span>Hall Size: ' . $subpkgRow->size . '</span>
                    </div>
                  </div>

                  <div class="d-flex gap-3 mt-auto">
                    <button data-bs-toggle="modal" data-bs-target="#reservationModal"
                      class="btn btn-fill text-white flex-grow-1">Reserve Hall</button>

                  </div>
                  
          ';
        

          if($pkgRow->id==3){
            // dining
            // pr($subpkgRow);
              $metaInfo=$diningMetaInfo;
          }elseif($pkgRow->id==4){
            // halls
              $metaInfo=$hallsMetaInfo;
          }

          
          $roomlist = '
            <!-- Sub package list Cards  -->
            <div class="col-md-4">
                <div class="card h-100 border-1 shadow-sm overflow-hidden transition-all transition-hover">
                  <div class="position-relative item cursor pointer" style="height: 250px; cursor: pointer;">
                    ' . $image . '
                    <img src="assets/images/viewmore-bg-removed.png" class="view-more-overlay cursor-pointer" alt="View More" />
                    <!-- <i class="bi bi-stack view-more-overlay text-danger"></i> -->
                    <!-- <i class="fa-solid fa-layer-group view-more-overlay text-white"></i>
                    -->
                    <span class="view-more-overlay" style="font-size: 15px;  color: white; top: 95%; left:91%">view
                      all
                      images</span>

                  </div>

                  <div class="card-body d-flex flex-column">
                    <div class="restaurant-info" data-bs-toggle="modal" data-bs-target="#restaurantDetailModal"
                      style="cursor: pointer;">
                      <h3 class="card-title fs-3 fw-bold">' . $subpkgRow->title . '</h3>
                      <div class="d-flex align-items-center text-muted mb-3">
                        <i class="bi bi-egg-fried text-warning me-2"></i>
                        <span>Contemporary French</span>
                      </div>
                      <p class="card-text text-muted mb-4">
                        ' . $subpkgRow->detail . '
                      </p>
                    </div>

                    <!-- dynamic part -->
                    <!-- meta info -->

                    '. $metaInfo.'
                  </div>
                </div>
              </div>
          

            

          ';

          $room_package .= '
            ' . $roomlist . '
           ';
        }

      $room_package .= '
              </div>
            </div>
          </section>

          <!-- Room Ends -->
      ';
            
      $diningContent = $pkgRow->content;

      $room_package .= '
          <section class="py-5 bg-white">
            <div class="container py-4 my-5">
            '.$diningContent.'
            </div>
          </section>
      ';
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
      </div>'
    ;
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
      </section>
    ';
  }
}

$jVars['module:list-modalpop-up'] = $modalpopup;
$jVars['module:list-room-detail'] = $homeroomdetail;
$jVars['module:list-room-expInfo'] = $experienceInfo;
$jVars['module:list-package-room'] = $room_package;
$jVars['module:list-package-room-bread'] = $roombread;



/*
* Sub package detail
*/
$resubpkgDetail = '';
$subimg = '';
$imageList = '';
$backNav = '';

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

      $backNav .= ' 
        <!-- Back Navigation -->
        <div class="back-nav py-3">
          <div class="container">
            <a href="' . BASE_URL . $pkgRec->slug . '" class="text-decoration-none text-secondary">
              <i class="fas fa-arrow-left me-2"></i>Back to all rooms
            </a>
          </div>
        </div>
      ';

      //           $resubpkgDetail .= '
      //           <div class="slider_banner">
      //   <div class="owl-carousel room-slider position-relative">
      //   ' . $subpkg_carousel . '

      //   </div>
      // </div>

      //           ';

      // print_r($subpkgRec);
      $resubpkgDetail .= '
        <!-- Room Title and Features -->
        <div class="mb-5">
          <h1 class="room-title fw-bold mb-3">' . $subpkgRec->title . '</h1>
          <div class="d-flex flex-wrap gap-4">
            <span class="room-feature"><i class="fas fa-expand"></i>' . $subpkgRec->room_size . '</span>
            <span class="room-feature"><i class="fas fa-users"></i>' . $subpkgRec->occupancy . '</span>
            <span class="room-feature"><i class="fas fa-bed"></i>' . $subpkgRec->bed . '</span>
          </div>
        </div>
      ';


      $resubpkgDetail .= '
                        <!-- Room Gallery -->
                          <div class="mb-5">
                            <div class="row g-3">
                              <!-- Main Image -->
                              <div class="col-md-8">
                                <div class="room-gallery-main bg-secondary rounded overflow-hidden position-relative">
                                  <img
                                    src="https://images.unsplash.com/photo-1631049307264-da0ec9d70304?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80"
                                    alt="Deluxe King Room" class="w-100 h-100 object-fit-cover cursor-pointer hover-scale"
                                    onclick="openLightbox(0)">
                                </div>
                              </div>
                              <!-- Thumbnails -->
                              <div class="col-md-4">
                                <div class="row g-3">
                                  <div class="col-6 ">
                                    <div class="room-gallery-thumb bg-secondary rounded overflow-hidden position-relative">
                                      <img
                                        src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80"
                                        alt="Deluxe King Room" class="w-100 h-100 object-fit-cover  cursor-pointer hover-scale"
                                        onclick="openLightbox(1)">
                                    </div>
                                  </div>
                                  <div class="col-6 ">
                                    <div class="room-gallery-thumb bg-secondary rounded overflow-hidden position-relative">
                                      <img src="../images/luxury-room1.jpg" alt="Deluxe King Room"
                                        class="w-100 h-100 object-fit-cover cursor-pointer hover-scale" onclick="openLightbox(2)">
                                    </div>
                                  </div>
                                  <div class="col-6 ">
                                    <div class="room-gallery-thumb bg-secondary rounded overflow-hidden position-relative">
                                      <img src="../images/luxury-room-2.jpg" alt="Deluxe King Room"
                                        class="w-100 h-100 object-fit-cover cursor-pointer hover-scale" onclick="openLightbox(1)">
                                    </div>
                                  </div>
                                  <div class="col-6 ">
                                    <div class="room-gallery-thumb bg-secondary rounded overflow-hidden position-relative">
                                      <img src="../images/viewmore.png" class="w-100 h-100 object-fit-cover cursor-pointer hover-scale"
                                        onclick="openLightbox(2)">
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>                     
                        ';

      $resubpkgDetail .= '
                        <!-- Room Details and Booking Form -->
                          <div class="row g-4">
                            <!-- Room Details Column -->
                            <div class="col-lg-8">
                              <!-- Room Overview -->
                              <div class="mb-5">
                                <h2 class="h3 fw-bold mb-4">Room Overview</h2>
                                <p class="text-secondary">
                                  Our Deluxe King Room offers the perfect blend of comfort and sophistication. Featuring a plush
                                  king-sized bed with premium linens, a private balcony with garden views, and a tastefully designed
                                  interior with modern amenities. The spacious bathroom includes a rain shower and luxury toiletries.
                                  Perfect for couples or business travelers seeking a refined experience.
                                </p>
                                <p class="text-secondary">' . $subpkgRec->content . '
                                </p>
                              </div>
                        ';


      if (!empty($subpkgRec->feature)) {
        $ftRec = unserialize($subpkgRec->feature);
        if (!empty($ftRec)) {
          $resubpkgDetail .= '
                                                    <!-- Room Amenities -->
                        <div class="card border-0 shadow-sm mb-5">
                          <div class="card-body">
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
                                              
                                              <h3 class="h4 fw-bold mb-4">' . $feattitle . '</h3>
                              <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">';

            if (!empty($v[1])) {
              $sfetname = '';
              $i = 0;
              $resubpkgDetail .= '';
              $feature_list = '';
              foreach ($v[1] as $kk => $vv) {
                $sfetname = Features::find_by_id($vv);
                //  pr($sfetname);

                if (!empty($sfetname->image)) {
                  $feature_list .= '
                                            <div class="col-lg-2 col-sm-3 col-5 room__icons text-center">
                                              <img src="' . BASE_URL . 'images/features/' . $sfetname->image . '" height="40px" alt="wifi" class="mb-3" width="40px">
                                              <p>' . $sfetname->title . '</p>
                                            </div>';
                } else {
                  $feature_list .= '
                                                              <div class="col">
                                                  <div class="d-flex align-items-center">
                                                    <i class="' . $sfetname->icon . ' amenity-icon"></i>
                                                    <span>' . $sfetname->title . '</span>
                                                  </div>
                                                </div>';
                }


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
                            </div>
                          
                        </div>';
          }
        }
        $resubpkgDetail .= '
                              <!-- Room Policies -->
                              <div class="card border-0 shadow-sm mb-5">
                                <div class="card-body">
                                  <h3 class="h4 fw-bold mb-4">Room Policies</h3>
                                  <ul class="list-unstyled">
                                    <li class="mb-2"><i class="fas fa-circle text-warning me-2" style="font-size: 0.5rem;"></i>Check-in:
                                      3:00 PM</li>
                                    <li class="mb-2"><i class="fas fa-circle text-warning me-2" style="font-size: 0.5rem;"></i>Check-out:
                                      11:00 AM</li>
                                    <li class="mb-2"><i class="fas fa-circle text-warning me-2" style="font-size: 0.5rem;"></i>No smoking
                                    </li>
                                    <li class="mb-2"><i class="fas fa-circle text-warning me-2" style="font-size: 0.5rem;"></i>No pets
                                    </li>
                                    <li><i class="fas fa-circle text-warning me-2" style="font-size: 0.5rem;"></i>Maximum 2 guests</li>
                                  </ul>
                                </div>
                              </div>
                          ';
      }


      $otherroom = '';
      $rooms = Subpackage::get_relatedsub_by($subpkgRec->type, $subpkgRec->id);
      // pr($rooms);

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
          // pr($room);


          $otherroom .= '
                              <div class="col-md-6">
                                  <div class="card border-0 shadow-sm h-100">
                                    <div class="row g-0 h-100">
                                      <div class="col-md-5">
                                        <img
                                          src="' . $imglink . '"
                                          class="related-room-img" alt="Superior Twin Room">
                                      </div>
                                      <div class="col-md-7">
                                        <div class="card-body d-flex flex-column h-100">
                                          <h5 class="card-title fw-bold">' . $room->title . '</h5>
                                          <p class="card-text text-muted small">' . $room->occupancy . ' • ' . $room->room_size . '</p>
                                          <div class="mt-auto d-flex justify-content-between align-items-center">
                                            <div>
                                              <span class="fw-bold">' . $subpkgRec->currency . $subpkgRec->onep_price . '</span>
                                              <span class="text-muted small"> / night</span>
                                            </div>
                                            <a href="' . BASE_URL . $room->slug . '" class="text-theme text-decoration-none fw-bold">
                                              View <i class="fas fa-arrow-right ms-1"></i>
                                            </a>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>

                  ';
        }
        $resubpkgDetail .= '
                        <!-- Related Rooms -->
                        <div class="mb-5">
                          <h3 class="h4 fw-bold mb-4">You May Also Like</h3>
                          <div class="row g-4">
                            <!-- Related Room 1 -->
                          
                            ' . $otherroom . '
                          </div>
                        </div>';
        //$otherroom.='';
        $resubpkgDetail .= '
                      </div>
                      

                    ';

        $resubpkgDetail .= '
                      <!-- Booking Form Column -->
                      <div class="col-lg-4">
                        <div class="card border-0 shadow-sm sticky-sidebar">
                          <div class="card-body">
                            <h3 class="h4 fw-bold mb-4">Book This Room</h3>
                            <div class="mb-4">
                              <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="h4 fw-bold">' . $subpkgRec->currency . $subpkgRec->onep_price . '</span>
                                <span class="text-muted">per night</span>
                              </div>
                              <hr>
                            </div>
                            <form>
                              <!-- Date Selection -->
                              <div class="mb-4">
                                <label class="form-label">Check-in / Check-out</label>
                                <div class="row g-2">
                                  <div class="col-6">
                                    <div class="input-group">
                                      <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                                      <input type="date" class="form-control" id="checkInDate">
                                    </div>
                                  </div>
                                  <div class="col-6">
                                    <div class="input-group">
                                      <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                                      <input type="date" class="form-control" id="checkOutDate" disabled>
                                    </div>
                                  </div>
                                </div>
                              </div>

                              <!-- Guests Selection -->
                              <div class="mb-4">
                                <label class="form-label" for="promoCode">Promo Code</label>
                              <input type="text" class="form-control" id="promoCode" name="promoCode">
                              </div>

                              

                              <!-- Book Button -->
                              <!--<button type="submit" class="btn btn-fill w-100 py-2" action="' . BASE_URL . 'result.php?hotel_code=' . $booking_code . '">Reserve Now</button> -->
                              

                              <a class="btn btn-fill w-100 py-2 d-block" href="' . BASE_URL . 'result.php?hotel_code=' . $booking_code . '" target="_blank" rel="noopener noreferrer"
                          id="new__book-styling">
                        Reserve Now </a>
                              <p class="text-center text-muted small mt-3">You will not be charged yet</p>
                            </form>
                          </div>
                        </div>
                      </div>
                      </div>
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
$jVars['module:sub-package-backNav'] = $backNav;
