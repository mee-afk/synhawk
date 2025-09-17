<?php

// $siteRegulars = Config::find_by_id(1);
$booking_code = Config::getField('hotel_code', true);

$roomlist = $roombread = '';
$modalpopup = '';
$roomModals = '';
$room_package = '';
$galleryImages = '';
$setupstyle='';
$whatsapp='';

// pr($siteRegulars);
if(!empty($siteRegulars->whatsapp_a)){
  $whatsapp='
   <!-- <a href="https://wa.me/'.$siteRegulars->whatsapp_a.'" target="_blank" class="whatsapp ms-2" rel="noreferrer">
              <img src="template/web/images/whatsapp.png" width="30px" height="30px" class="whatsapp_img" alt="whatsapp">
          </a>-->

          <!-- Enquire Now Link with Theme Colors --><a class="cta-link-themed" href="https://wa.me/'.$siteRegulars->whatsapp_a.'" target="_blank" rel="noreferrer"><span class="cta-text">Enquire Now</span> <img alt="whatsapp" class="whatsapp_img ms-2" height="30px" src="template/web/images/whatsapp.png" width="30px" /> </a>

  ';
} 
else{
    $whatsapp='';
}

$experienceInfo= $hallDiningCss = $scriptInnerLightbox=$body= '';
// $resubpkgDetail = '';


/*
* package listing page
*/
if (defined('PACKAGE_PAGE') and isset($_REQUEST['slug'])) {

  $slug = !empty($_REQUEST['slug']) ? addslashes($_REQUEST['slug']) : '';

  $pkgRow = Package::find_by_slug($slug);
  if ($pkgRow->type == 1) {

    $body='
      <body class="home-page gallery p-0 bg-light">
    ';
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
      <!--<section class="banner-header bg-fixed bg-img" data-overlay-dark="5"
        style="background-image: url(' . $imglink . ');">
        <div class="container">
          <div class="row">
            <div class="col-md-12 text-center">
              <div class="title fw-normal">' . $pkgRow->title . '
               
              </div>
              
            </div>
          </div>
        </div>
      </section>-->
      <section class="banner-header bg-fixed bg-img" data-overlay-dark="5"
      style="background-image: url(' . $imglink . ');">
      <div
        class="container h-100 position-relative z-1 d-flex flex-column justify-content-center align-items-center text-center px-4">
        <h1 class="text-white display-4 fw-bold mb-4">' . $pkgRow->title . '</h1>
        <p class="text-white fs-5 mb-0 mx-auto" style="max-width: 600px;">
         Experience comfort and elegance in our carefully designed accommodations
        </p>
      </div>
    </section>
    ';

    $roombread .= '
        </div>
        <!-- hero forms -->
        '.$jVars['module:slideshow-forms'].'
        <!-- hero forms end -->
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
            <!--<div class="mt-3 mt-md-0 w-100 w-md-auto">
              <div class="d-flex justify-content-md-end overflow-auto gap-2">
                <button class="btn filter-btn flex-shrink-0" data-filter="all">All Rooms</button>
                <button class="btn filter-btn flex-shrink-0" data-filter="standard">Standard Rooms</button>
                <button class="btn filter-btn flex-shrink-0" data-filter="suites">Suites</button>
                <button class="btn filter-btn flex-shrink-0" data-filter="family">Family Rooms</button>
                <button class="btn filter-btn flex-shrink-0" data-filter="luxury">Luxury</button>
              </div>
            </div>-->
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
                    <small><i class="bi bi-arrows-fullscreen text-warning me-1"></i>' . $subpkgRow->room_size . '</small>
                    <small><i class="bi bi-people text-warning me-1"></i>' . $subpkgRow->occupancy . '</small>
                  </div>

                  <!-- Amenities -->
                  ' . $listingPageAmenities . '

                  <!-- Button (aligned bottom if space allows) -->
                  <div class="mt-auto d-flex gap-2 ">

                  <!-- view more button -->
                    <a href="' . BASE_URL . $pkgRow->slug . '/' . $subpkgRow->slug . '" class="btn btn-nofill w-100">View Details</a>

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
    $contRec = Countries::find_all();
    // pr($siteRegulars);
        // pr($contRec);
        foreach ($contRec as $contRow) {
            $country .= '<option value="' . $contRow->country_name . '" data-code="' . $contRow->country_no_code . '">' . $contRow->country_name . '</option>';
        }

    $body='
      <body class="home-page gallery p-0 bg-light">
    ';

    $hallDiningCss='
       .banner-header {
        padding-top: 140px;
        height: 50vh;
        background: linear-gradient(180deg, rgba(0, 0, 0, 1) 0%, rgba(0, 0, 0, 0) 100%);
        background-size: cover;
        background-position: center;
        position: relative;
      }

      @media (min-width: 768px) {
        .banner-header {
          height: 100vh;
        }
      }

      .amenity-icon {
        /*color: #fd7e14;*/
        color: #dcb57e;
        margin-right: 8px;
      }



      .hover-scale {
        transition: transform 0.5s ease;
      }

      .hover-scale:hover {
        transform: scale(1.1);
      }

      .transition-hover {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
      }

      .transition-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.25) !important;
      }

      .featured-badge {
        top: 1rem;
        right: 1rem;
      }

      ul.list-unstyled li.d-flex {
        align-items: center;
      }

      .lightbox {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.9);
        z-index: 1050;
        display: flex;
        align-items: center;
        justify-content: center;
      }

      .lightbox-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        color: white;
        background-color: rgba(0, 0, 0, 0.5);
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
      }

      .lightbox-prev {
        left: 20px;
      }

      .lightbox-next {
        right: 20px;
      }

      .lightbox-close {
        position: absolute;
        top: 20px;
        right: 20px;
        color: white;
        font-size: 1.5rem;
        cursor: pointer;
      }

      .lightbox-counter {
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        color: white;
      }

      /* Scoped only to .signature-restaurant-modal */
      .signature-restaurant-modal .modal-content {
        background-color: #fffaf6;
        font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif;
      }

      .signature-restaurant-modal .restaurant-header {
        /*background-color: #2c2c2c;*/
        background-color: #cc9966 !important;
        color: white;
      }

      .signature-restaurant-modal .restaurant-body p {
        line-height: 1.6;
      }

      .signature-restaurant-modal .restaurant-info-list .list-group-item {
        background-color: transparent;
        border: none;
        font-size: 1rem;
      }
    ';

    $pkgList = Package::getPackage();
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
      $diningReservation = '';
      $hallsReservation = '';
      $roomModals = '';
      $modalDetails = '';
      $modalReservation = '';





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
        $gallRec = SubPackageImage::getImagelimit_by('', $subpkgRow->id);
        $subpkg_caro = '';
 

      $count = 0;
      $galleryId = $subpkgRow->id;

      foreach ($gallRec as $row) {
          $file_path = SITE_ROOT . 'images/package/galleryimages/' . $row->image;

          if (file_exists($file_path) && !empty($row->image)) {
              $imgSrc = IMAGE_PATH . 'package/galleryimages/' . $row->image;

              if ($count === 0) {
                  // Show only this image visibly
                  $previewImage = '
                      <img src="' . $imgSrc . '" 
                          class="card-img-top h-100 w-100 object-fit-cover cursor-pointer hover-scale"
                          onclick="openLightbox(0, \'' . $galleryId . '\')"
                          >
                  ';
              }

              // Store all images for lightbox (even preview one), but hide them
              $galleryImages .= '
                  <img src="' . $imgSrc . '" 
                      class="d-none view-more"
                      data-gallery="' . $galleryId . '"
                      onclick="openLightbox(' . $count . ', \'' . $galleryId . '\')">
              ';

              $count++;
          }
      }

   



        $button = '';
        $modal = '';
        
        $imageList = '';
        $image = '';
        // pr($subpkgRow);
        if ($subpkgRow->image != "a:0:{}") {
          $imageList = unserialize($subpkgRow->image);
          // pr($imageList);
          if (!empty($imageList)) {
            foreach ($imageList as $img) {
              $image .= '  <img src="' . $imgSrc . '" 
                      class="card-img-top h-100 w-100 object-fit-cover ' . $subpkgRow->slug . 'd-none cursor-pointer hover-scale view-more" 
                      data-gallery="' . $galleryId . '" 
                      onclick="openLightbox(' . $count . ', \'' . $galleryId . '\')"></img>';
            }
            // $image .= ' <img
            //         src="' . IMAGE_PATH . 'subpackage/' . $imageList . '"
            //         class="card-img-top h-100 w-100 object-fit-cover  '.$subpkgRow->slug.' cursor-pointer hover-scale view-more"
            //         alt="Restaurant" onclick="openLightbox(0)">';
            // // pr($image);
          }
        }
        // pr($image);


        // pr($subpkgRow);
        //  pr($subpkgRow->theatre_style);
        // pr($subpkgRow);
        // pr($room_package);
        $diningMetaInfo = '
            <!-- meta info -->

                  <div class="border-top pt-3 mb-3">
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
                    <button data-bs-toggle="modal" data-bs-target="#reservationModal'.$subpkgRow->slug.'"
                      class="btn btn-fill text-white flex-grow-1">Reserve a
                      Table</button>
                    <button class="btn btn-nofill flex-grow-1" data-bs-toggle="modal" data-bs-target="#' . $subpkgRow->slug . '"
                      style="cursor: pointer;">View Details</button>
                  </div>
                  
        ';

        $hallsMetaInfo = '
            <!-- meta info -->

                  <div class="border-top py-3">
                   <div class="d-flex align-items-center text-muted mb-2">
                      <i class="bi bi-arrows-fullscreen text-warning me-2"></i>
                      <span>Hall Size:  ' . $subpkgRow->size . '</span>
                    </div>
                    <div class="d-flex align-items-center text-muted ">
                      <i class="bi bi-columns-gap text-warning me-2"></i>
                      <span>Max Occupancy:  ' . $subpkgRow->theatre_style . '</span>
                    </div>
                   
                  </div>

                  <div class="d-flex gap-3 mt-auto">
                    <button data-bs-toggle="modal" data-bs-target="#reservationModal'.$subpkgRow->slug.'"
                      class="btn btn-fill text-white flex-grow-1">Reserve Hall</button>
                    <button class="btn btn-nofill flex-grow-1" data-bs-toggle="modal" data-bs-target="#' . $subpkgRow->slug . '"
                      style="cursor: pointer;">View Details</button>

                  </div>
                  
        ';

        $diningReservation .='
          <div class="modal fade" id="reservationModal'.$subpkgRow->slug.'" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable modal-lg">
              <div class="modal-content">
                <div class="modal-body p-0">
                  <div class="container py-4 px-4">
                    <div class="row justify-content-center">

                      <div class="col-lg-12">
                        <!-- <button type="button" class="btn-close btn-close" data-bs-dismiss="modal"
                          aria-label="Close"></button> -->
                        <div class="position-relative">
                          <button type="button"
                            class="btn-close lightbox-close btn-close-dark position-absolute top-0 end-0 m-2"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="bg-white rounded-3 shadow-lg p-4 p-md-5" style="background-color: #f5eee1!important;">




                          <div class="text-center mb-5">
                            <h2 class="display-5 fw-bold text-dark mb-2">Reserve Your Table at '.$subpkgRow->title.'</h2>
                            <p class="text-muted">
                              Secure your dining experience at one of our exceptional venues
                            </p>
                          </div>
                          <form class="row g-4" id="dining-reservation">
                            <!-- Your entire form content stays unchanged -->
                            <!-- ... all form fields exactly as before ... -->
                            <input type="hidden" value="'.$subpkgRow->slug.'" name="tablename"/>

                            <div class="col-md-6">
                              <label class="form-label" for="name">Full Name </label>
                              <input type="text" id="name" name="name" class="form-control bg-light" placeholder="your full name">
                            </div>
                            <div class="col-md-6">
                              <label class="form-label" for="guests">Guests</label>
                              <div class="input-group bg-light">
                                <span class="input-group-text"><i class="bi bi-people"></i></span>
                                <input type="number" id="guests" name="guests" min="1" class="form-control bg-light" placeholder="no. of guests">
                              </div>
                            </div>
                            <div class="col-md-6">
                              <label class="form-label" for="email">Email</label>
                              <input type="email" id="email" name="email" class="form-control bg-light" placeholder="abc@xyz.com">
                            </div>
                            <div class="col-md-6">
                              <label class="form-label" for="phone">Number</label>
                              <div class="input-group">
                                <select class="form-select" id="countrySelect" name="person_country" style="max-width: 120px;" required>
                                  <option value="">Country</option>
                                  '.$country.'
                                </select>
                                <input type="tel" class="form-control bg-light" id="phone" name="phone" required placeholder="555 000 0000" />
                              </div>
                            </div>
                            <div class="col-md-6">
                              <label class="form-label" for="date">Date</label>
                              <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-calendar"></i></span>
                                <input type="date" id="date" name="date" class="form-control bg-light">
                              </div>
                            </div>
                            <div class="col-md-6">
                              <label class="form-label" for="time">Time</label>
                              <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-clock"></i></span>
                                <input type="time" id="time" name="time" class="form-control bg-light" step="900" >
                              </div>
                            </div>

                            <div class="col-12">
                              <label class="form-label" for="special_requests">Special Requests (Optional)</label>
                              <textarea id="special_requests" name="special_requests" class="form-control bg-light" rows="3"
                                placeholder="Please let us know if you have any special requests or dietary requirements..."></textarea>
                            </div>
                            <div class="col-12 text-center">
                              <button type="submit" id="submit-button" class="btn btn-fill text-white px-5 py-3">Find a Table</button>
                            </div>
                            <div class="col-12 text-center text-muted small mt-3">
                              <p class="mb-0">
                                For larger gatherings or special event bookings, kindly contact us at +1 (555) 123-4567.
                              </p>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                  </div> <!-- .container -->
                </div> <!-- .modal-body -->
              </div> <!-- .modal-content -->
            </div> <!-- .modal-dialog -->
          </div> <!-- .modal -->
        ';
        $hallsReservation .='
          <!-- reservation form Modal -->
          <div class="modal fade" id="reservationModal'.$subpkgRow->slug.'" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable modal-lg">
              <div class="modal-content">
                <div class="modal-body p-0">
                  <div class="container py-4 px-4">
                    <div class="row justify-content-center">

                      <div class="col-lg-12">
                        <!-- <button type="button" class="btn-close btn-close" data-bs-dismiss="modal"
                          aria-label="Close"></button> -->
                        <div class="position-relative">
                          <button type="button"
                            class="btn-close lightbox-close btn-close-dark position-absolute top-0 end-0 m-2"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="bg-white rounded-3 shadow-lg p-4 p-md-5" style="background-color: #f5eee1!important;">




                          <div class="text-center mb-5">
                            <h2 class="display-5 fw-bold text-dark mb-2">Reserve '.$subpkgRow->slug.'</h2>
                            <p class="text-muted">
                              Host unforgettable events in our elegant halls
                            </p>
                          </div>
                          <form class="row g-4" id="hall-reservation">
                            <!-- Your entire form content stays unchanged -->
                            <!-- ... all form fields exactly as before ... -->
                            <input type="hidden" value="'.$subpkgRow->slug.'" name="hallname"/>
                            <div class="col-md-6">
                              <label class="form-label" for="name"> Name</label>
                              <input type="text" id="name" name="name" class="form-control bg-light" placeholder="Your Name">
                            </div>
                            <div class="col-md-6">
                              <label class="form-label" for="pax">Guests</label>
                              <div class="input-group bg-light">
                                <span class="input-group-text"><i class="bi bi-people"></i></span>
                                <input type="number" id="pax" name="pax" min="1" class="form-control bg-light" placeholder="No. of guests">
                              </div>
                            </div>
                            <div class="col-md-6">
                              <label class="form-label" for="email">Email</label>
                              <input type="email" id="email" name="email" class="form-control bg-light" placeholder="abc@xyz.com">
                            </div>
                            <div class="col-md-6">
                              <label class="form-label" for="phone">Number</label>
                              <div class="input-group">
                                <select class="form-select" id="countrySelect" name="person_country" style="max-width: 120px;" required>
                                  <option value="">Country</option>
                                  '.$country.'
                                </select>
                                <input type="tel" class="form-control bg-light" id="phone" name="phone" required placeholder="555 000 0000" />
                              </div>
                            </div>
                            <div class="col-md-6">
                              <label class="form-label" for="event_date">Event Date</label>
                              <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-calendar"></i></span>
                                <input type="date" id="event_date" name="event_date" class="form-control bg-light">
                              </div>
                            </div>
                            <div class="col-md-6">
                              <label class="form-label" for="event_time"> Time</label>
                            <div class="input-group position-relative">
                              <span class="input-group-text"><i class="bi bi-clock"></i></span>
                              <select id="event_time" name="event_time" class="form-control bg-light" >
                                <option value="" disabled selected hidden>Select time</option>
                                <option value="morning">Morning</option>
                                <option value="afternoon">Afternoon</option>
                                <option value="evening">Evening</option>
                              </select>
                              <span class="position-absolute top-50 end-0 translate-middle-y me-3" style="pointer-events: none; ">
                                <i class="fa fa-chevron-down text-secondary"></i>
                              </span>
                            </div>
                             

                            </div>

                            <div class="col-12">
                              <label class="form-label" for="special_requests">Special Requests (Optional)</label>
                              <textarea class="form-control bg-light" id="special_requests" name="special_requests" rows="3"
                                placeholder="Please let us know if you have any special requests or dietary requirements..."></textarea>
                            </div>
                            <div class="col-12 text-center">
                              <button type="submit" id="submit" class="btn btn-fill text-white px-5 py-3">Reserve Hall</button>
                            </div>
                            <div class="col-12 text-center text-muted small mt-3">
                              <p class="mb-0">
                                For further enquiries, kindly contact us at +1 (555) 123-4567.
                              </p>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                  </div> <!-- .container -->
                </div> <!-- .modal-body -->
              </div> <!-- .modal-content -->
            </div> <!-- .modal-dialog -->
          </div> <!-- .modal -->
        ';
        


        if ($pkgRow->id == 3) {
          // dining
          // pr($subpkgRow);
          $metaInfo = $diningMetaInfo;
          $modalReservation = $diningReservation;
        } elseif ($pkgRow->id == 4) {
          // halls
          $metaInfo = $hallsMetaInfo;
          $modalReservation = $hallsReservation;
        }


        $roomlist = '
            <!-- Sub package list Cards  -->
            <div class="col-md-4">
                <div class="card h-100 border-1 shadow-sm overflow-hidden transition-all transition-hover">                
                    <div class="position-relative item cursor pointer " style="height: 250px; cursor: pointer;">
                      ' . $previewImage . '
                      ' . $galleryImages . '
                      <img src="template/web/images/viewmore-bg-removed.png" class="view-more-overlay cursor-pointer" data-gallery="room-gallery" alt="View More" />
                      <!-- <i class="bi bi-stack view-more-overlay text-danger"></i> -->
                      <!-- <i class="fa-solid fa-layer-group view-more-overlay text-white"></i>
                      -->
                      <span class="view-more-overlay" style="font-size: 15px;  color: white; top: 95%; left:91%">view
                        all
                        images</span>
                    
                    </div>
                  </a>

                  <div class="card-body d-flex flex-column">
                    <div class="restaurant-info" data-bs-toggle="modal" data-bs-target="#' . $subpkgRow->slug . '"
                      style="cursor: pointer;">
                      <h3 class="card-title fs-3 fw-bold">' . $subpkgRow->title . '</h3>
                      <div class="d-flex align-items-center text-muted mb-3">
                        <!--<i class="bi bi-egg-fried text-warning me-2"></i>
                        <span>Contemporary French</span>-->
                      </div>
                      <p class="card-text text-muted mb-4">
                        ' . $subpkgRow->detail . '
                      </p>
                    </div>

                    <!-- dynamic part -->
                    <!-- meta info -->

                    ' . $metaInfo . '
                  </div>
                </div>
              </div>
          

            

        ';
      

        $room_package .= '
            ' . $roomlist . '
        ';
        // pr($subpkgRow);  

        if($pkgRow->id == 3){
          // dining
          $setupstyle='';
        }else{
          //halls
          $setupstyle='

            <div class="facilities_icons pb-3">
              <div class="row row-gaping-only gap-2 gap-sm-3 justify-content-sm-center align-items-start">
                <div class="col-xl-2 col-md-3 col-5 col-sm-4 facilities-grow d-flex flex-column justify-content-center gap-2 p-0 facilities_bg_color align-items-center text-center">
                  <img width="100" src="template/web/images/area.png" alt="area size" class="img-fluid">
                  <span>Hall Size :</span>
                  <span>'. $subpkgRow->size . '</span>
                </div>
                <div class="col-xl-2 col-md-3 col-5 col-sm-4 facilities-grow d-flex flex-column justify-content-center gap-2 p-0 facilities_bg_color align-items-center text-center">
                  <img width="100" src="template/web/images/ushape.png" alt="U-shape style" class="img-fluid">
                  <span>U-shape : </span>
                  <span>'. $subpkgRow->shape . '</span>
                </div>
                <div class="col-xl-2 col-md-3 col-5 col-sm-4 facilities-grow d-flex flex-column justify-content-center gap-2 p-0 facilities_bg_color align-items-center text-center">
                  <div>
                    <img width="100" src="template/web/images/theatre.png" alt="theatre style" class="img-fluid">
                  </div>

                  <span>Theatre Style : </span>
                  <span>'. $subpkgRow->theatre_style . '</span>
                </div>
                <div class="col-xl-2 col-md-3 col-5 col-sm-4 facilities-grow d-flex flex-column justify-content-center gap-2 p-0 facilities_bg_color align-items-center text-center">
                  <img width="100" src="template/web/images/classroom.png" alt="classroom style" class="img-fluid">
                  <span>Classroom Style : </span>
                  <span> '. $subpkgRow->class_room_style . '</span>
                </div>
                <div class="col-xl-2 col-md-3 col-5 col-sm-4 facilities-grow d-flex flex-column justify-content-center gap-2 p-0 facilities_bg_color align-items-center text-center">
                  <img width="100" src="template/web/images/rounded.png" alt="rounded style" class="img-fluid">
                  <span>Round Table :  </span>
                  <span>'. $subpkgRow->round_table . '</span>
                </div>
                
              </div>
            </div>
          ';
        }

         

        $modalDetails .='
          <!-- Restaurant Detail Modal -->
          <div class="modal fade signature-restaurant-modal" id="' . $subpkgRow->slug . '" tabindex="-1"
            aria-labelledby="restaurantDetailLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
              <div class="modal-content shadow-lg border-0 rounded-4 overflow-hidden">

                <div class="modal-header restaurant-header bg-dark text-white py-3">
                  <h5 class="modal-title fw-bold" id="restaurantDetailLabel">🍷 ' . $subpkgRow->title . '</h5>
                  <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
                </div>

                <div class="modal-body restaurant-body p-4">
                  ' . $subpkgRow->content . '
                  '.$setupstyle.'
                </div>
                
                
              </div>
            </div>
          </div>
          </div>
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
            ' . $diningContent . '
            </div>
            <!-- Lightbox -->
            <div class="lightbox d-none" id="lightbox">
              <button class="lightbox-close bg-transparent border-0" onclick="closeLightbox()">
                <i class="fas fa-times"></i>
              </button>
              <button class="lightbox-nav lightbox-prev" onclick="prevImage()">
                <i class="fas fa-chevron-left"></i>
              </button>
              <div class="w-100 h-100 d-flex align-items-center justify-content-center">
                <img id="lightboxImage" src="" alt="" class="img-fluid" style="max-height: 80vh;">
              </div>
              <button class="lightbox-nav lightbox-next" onclick="nextImage()">
                <i class="fas fa-chevron-right"></i>
              </button>
              <div class="lightbox-counter" id="lightboxCounter">1 / 4</div>
            </div>
          </section>
      ';
      // pr ($resubpkgDetail);

      $roomModals .= '
        <section class="bg-light py-5 " id="reservation">
          <!-- Scrollable modal -->

        

         
            '.$modalReservation .'
            '.$modalDetails .'
          


        </section>
      ';
      // pr($roomModals);
      // pr($subpkgRow->slug);
    }
  }
}

/*
* package homepage listing
*/
$homeroomdetail = '';
$homeroombg = '';
$diningHome = '';
$hallsHome = '';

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

          // $imagepath .= IMAGE_PATH . 'subpackage/' . $imageList[0];
          $imagepath .= "'" . IMAGE_PATH . 'subpackage/' . $imageList[0] . "'";


        endif;
      }
      // pr($subpkgRow);
      $homeroombg .= '
        <div class="rooms-hero-bg" style="background-image: url(' . $imagepath . ')" alt="' . $subpkgRow->title . '"></div>
      ';

      $roomlist .= ' 
          <!-- Room Info Cards -->
          <div class="room-info-card active">       
            <div class="room-content">
                  <h3 class="room-title">' . $subpkgRow->title . '</h3>
                  <div class="room-meta">
                      <span class="meta-item">
                          <i class="fas fa-ruler-combined"></i>
                          ' . $subpkgRow->room_size . '
                      </span>
                      <span class="meta-item">
                          <i class="fas fa-users"></i>
                          ' . $subpkgRow->occupancy . '
                      </span>
                      <span class="meta-item">
                          <i class="fas fa-bed"></i>
                          ' . $subpkgRow->bed . '
                      </span>
                  </div>
                  <p class="room-excerpt">' . $subpkgRow->detail . '</p>
                 <div class="d-flex align-items-center justify-content-around mt-auto gap-5">
                  <div>
                    <a href="' . BASE_URL . $pkgdetail->slug . '/' . $subpkgRow->slug . '" class="room-btn">
                        View Details
                    </a>
                  </div>
                   <div class="room-navigation side-nav justify-content-end">
                    <button class="room-nav-btn prev-btn">
                      <i class="fas fa-arrow-left-long "></i>
                    </button>
                    <button class="room-nav-btn next-btn">
                      <i class="fas fa-arrow-right-long "></i>
                    </button>
                  </div>

                 </div>
                
            </div>
           
          </div>
            
      ';
      $diningDetailHome = Package::find_by_id(3);
      // pr($pkgdetailHome);
      $diningHome = $diningDetailHome->home_content;

      $hallsDetailHome = Package::find_by_id(4);
      $hallsHome = $hallsDetailHome->home_content;
    }
    $homeroomdetail .= '
      

      <!-- Title -->
      <div class="text-center mb-5">
      <p class=" text-theme w-75 mx-auto">
       ' . $pkgdetail->sub_title . '
      </p>
        <h1 class="pb-3 fw-bold display-5">' . $pkgdetail->title . '</h1>
      </div>
    ';



    $room_package = '
      <section class="py-5 my-5 bg-light home-rooms-section rooms-hero-section" style="box-shadow: 0 .5rem .375rem -0.375rem rgb(0 0 0 / 40%);">
        <div class="container my-5 py-5">
          ' . $homeroomdetail . '
          ' . $homeroombg . '

          
            
              
              ' . $roomlist . '
           
          
        </div>
      </section>
    ';
  }
}

$jVars['module:list-modalpop-up'] = $modalpopup;
$jVars['module:list-room-detail'] = $homeroomdetail;
$jVars['module:list-room-detail'] = $homeroombg;
$jVars['module:list-room-expInfo'] = $experienceInfo;
$jVars['module:homeDining'] = $diningHome;
$jVars['module:homeHalls'] = $hallsHome;
$jVars['module:list-package-room'] = $room_package;
$jVars['module:room-detail-modals'] = $roomModals;
$jVars['module:list-package-room-bread'] = $roombread;
$jVars['module:whatsapp'] = $whatsapp;



/*
* Sub package detail
*/
$resubpkgDetail = '';
$subimg = '';
$imageList = '';
$backNav = '';


if (defined('SUBPACKAGE_PAGE') and isset($_REQUEST['slug'])) {

  $body ='
    <body>
  ';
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

      $gallRec = SubPackageImage::getImagelimit_by('', $subpkgRec->id);

      $previewImage = '';
      $galleryImages = '';
      $thumbnails = '';
      $count = 0;
      $thumbCount = 0;
      $galleryId = $subpkgRec->type . '-' . $subpkgRec->id; // unique per room

      foreach ($gallRec as $row) {
          $file_path = SITE_ROOT . 'images/package/galleryimages/' . $row->image;

          if (file_exists($file_path) && !empty($row->image)) {
              $imgSrc = IMAGE_PATH . 'package/galleryimages/' . $row->image;

              // First image as preview
              if ($count === 0) {
                  $previewImage = '
                      <img src="' . $imgSrc . '" 
                          class="card-img-top h-100 w-100 object-fit-cover cursor-pointer hover-scale"
                          onclick="openLightbox(0, \'' . $galleryId . '\', \'gl-\')"  <!-- pass prefix -->
                      >';
              } else {
                  // Add up to 3 thumbnails only
                  if ($thumbCount < 3) {
                      $thumbnails .= '
                          <div class="col-6">
                              <div class="room-gallery-thumb bg-secondary rounded overflow-hidden position-relative">
                                  <img src="' . $imgSrc . '" 
                                      class="w-100 h-100 object-fit-cover cursor-pointer hover-scale"
                                      onclick="openLightbox(' . $count . ', \'' . $galleryId . '\', \'gl-\')"  <!-- pass prefix -->
                                  >
                              </div>
                          </div>
                      ';
                      $thumbCount++;
                  }
              }

              // All images go in the hidden gallery for lightbox
              $galleryImages .= '
                  <img src="' . $imgSrc . '" 
                      class="d-none room-gallery-image"
                      data-gallery="gl-' . $galleryId . '"  <!-- prefix added here -->
                      onclick="openLightbox(' . $count . ', \'' . $galleryId . '\', \'gl-\')"  <!-- pass prefix -->
                  >
              ';

              $count++;
              
          }
      }

      if ($count > 4) { // more than 4 total images (including preview)
          $thumbnails .= '
              <div class="col-6">
                  <div class="room-gallery-thumb bg-secondary rounded overflow-hidden position-relative">
                      <img src="template/web/images/viewmore.png" 
                          class="w-100 h-100 object-fit-cover cursor-pointer hover-scale"
                          onclick="openLightbox(0, \'' . $galleryId . '\', \'gl-\')"  <!-- pass prefix -->
                      >
                  </div>
              </div>';
      }
      // pr($galleryImages);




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


      // $resubpkgDetail .= '
      //                   <!-- Room Gallery -->
      //                     <div class="mb-5">
      //                       <div class="row g-3">
      //                         <!-- Main Image -->
      //                         <div class="col-md-8">
      //                           <div class="room-gallery-main bg-secondary rounded overflow-hidden position-relative">
      //                             <!--<img
      //                               src="https://images.unsplash.com/photo-1631049307264-da0ec9d70304?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80"
      //                               alt="Deluxe King Room" class="w-100 h-100 object-fit-cover cursor-pointer hover-scale"
      //                               onclick="openLightbox(0)">-->
      //                               ' . $previewImage . '
      //                               ' . $galleryImages . '
      //                           </div>
      //                         </div>
      //                         <!-- Thumbnails -->
      //                         <div class="col-md-4">
      //                           <div class="row g-3">
      //                             <div class="col-6 ">
      //                               <div class="room-gallery-thumb bg-secondary rounded overflow-hidden position-relative">
      //                                 ' . $previewImage . '
      //                               ' . $galleryImages . '
      //                               </div>
      //                             </div>
      //                             <div class="col-6 ">
      //                               <div class="room-gallery-thumb bg-secondary rounded overflow-hidden position-relative">
      //                                 ' . $previewImage . '
      //                               ' . $galleryImages . '
      //                               </div>
      //                             </div>
                                  
      //                             <div class="col-6 ">
      //                               <div class="room-gallery-thumb bg-secondary rounded overflow-hidden position-relative">
      //                                 ' . $previewImage . '
      //                               ' . $galleryImages . '
      //                               </div>
      //                             </div>
      //                             <div class="col-6 ">
      //                               <div class="room-gallery-thumb bg-secondary rounded overflow-hidden position-relative">
      //                                 <img src="template/web/images/viewmore.png" class="w-100 h-100 object-fit-cover cursor-pointer hover-scale"
      //                                   onclick="openLightbox(2)">
      //                               </div>
      //                             </div>
      //                           </div>
      //                         </div>
      //                       </div>
      //                     </div>                     
      // ';

      $resubpkgDetail .= '
        <!-- Room Gallery -->
        <div class="mb-5">
          <div class="row g-3">
            <!-- Main Image -->
            <div class="col-md-8">
              <div class="room-gallery-main bg-secondary rounded overflow-hidden position-relative">
                ' . $previewImage . '
                ' . $galleryImages . '
              </div>
            </div>
            <!-- Thumbnails -->
            <div class="col-md-4">
              <div class="row g-3">
                ' . $thumbnails . '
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
                              <!-- Room Policies
                              <div class="card border-0 shadow-sm mb-5">
                                <div class="card-body">
                                  <h3 class="h4 fw-bold mb-4">Room Policies</h3>
                                  <ul class="list-policies">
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
                              </div> -->
                              ' . $subpkgRec->content1 . '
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
                                            <a href="' . BASE_URL . $pkgRec->slug . '/'  . $room->slug . '" class="text-theme text-decoration-none fw-bold">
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
                              <div class=" justify-content-between align-items-center mb-2">
                                <span class="h4 fw-bold">' . $subpkgRec->currency . $subpkgRec->onep_price . '</span>
                                <small class="text-muted">per night</small>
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
                              

                              <a class="btn btn-fill w-100 py-2 d-flex align-items-center justify-content-center" href="' . BASE_URL . 'result.php?hotel_code=' . $booking_code . '" target="_blank" rel="noopener noreferrer"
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
    }else{    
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
      // foreach ($gallRec as $row) {
      //   $file_path = SITE_ROOT . 'images/package/galleryimages/' . $row->image;
      //   if (file_exists($file_path) and !empty($row->image)):
      //     $subpkg_carousel .= '
      //               <div class="item">
      //       <img src="' . IMAGE_PATH . 'package/galleryimages/' . $row->image . '" alt="' . $row->title . '">
      //       </div>         
      //     ';
      //   endif;
      // }

      $subpkgmodaldetail= '
        <div class="modal-body restaurant-body p-4">
          <div class="mb-3">
            <p class="lead text-muted">
              ' . $subpkgRec->content . '
            </p>

            <p class="text-muted">
              The ambiance is elegant yet welcoming, making it perfect for both intimate dinners and special
              celebrations.
            </p>
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <ul
                class="list-group list-group-flush restaurant-info-list border-start border-4 border-warning rounded-start">
                <li class="list-group-item"><strong>👨‍🍳 Chef:</strong> Vinsmoke Sanji</li>
                <li class="list-group-item"><strong>⏰ Hours:</strong> 6:00 PM – 11:00 PM ' . $subpkgRec->theatre_style . '</li>
                <li class="list-group-item"><strong>🪑 Seating Capacity:</strong> 30 guests ' . $subpkgRec->round_table . '</li>
                <li class="list-group-item"><strong>📍 Location:</strong> Level 5, Ocean View Wing</li>
                <li class="list-group-item"><strong>📅 Private Events:</strong> Available</li>
              </ul>
            </div>
            <div class="col-md-6 d-flex align-items-center justify-content-center">
              <img src="'.$imglink.'" alt="' . $subpkgRec->title . '" class="img-fluid rounded shadow-sm" />
            </div>
          </div>
        </div>
      ';

      $resubpkgDetail .= '            
        <div class="modal-content shadow-lg border-0 rounded-4 overflow-hidden">

          <div class="modal-header restaurant-header bg-dark text-white py-3">
            <h5 class="modal-title fw-bold" id="restaurantDetailLabel">🍷 The Signature Restaurant' . $subpkgRec->title . '</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
              aria-label="Close"></button>
          </div>

          <div class="modal-body restaurant-body p-4">
           ' . $subpkgRec->content . '
          </div>
          
        </div>
      ';
    } 
  }
}



$jVars['module:package-body'] = $body;
$jVars['module:sub-package-detail'] = $resubpkgDetail;
$jVars['module:hallDiningCss'] = $hallDiningCss;
$jVars['module:sub-package-backNav'] = $backNav;
$jVars['module:sub-package-lightbox'] = $scriptInnerLightbox;
