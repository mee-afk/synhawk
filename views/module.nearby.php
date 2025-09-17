<?php
$nearbydetail = $nearbydetail_modals= $imageList = $nearbybred = $mapnav = $nearby_script_main =  '';

if (defined('HOME_PAGE')) {
    $recRows = Nearby::find_all_active();
    if (!empty($recRows)) {
          // $mapnav = '<button class="btn place-btn px-3 flex-shrink-0 text-nowrap active" data-place="' . $recRow1->slug . '">Our
          // Hotel</button>';
          $nearby_script = '';
          foreach ($recRows as $key => $recRow) {
            $activeClass = ($key === 0) ? 'active' : '';
            $mapnav .= '
              <button class="btn place-btn px-3 flex-shrink-0 text-nowrap ' . $activeClass . '" data-place="' . $recRow->slug . '">' . $recRow->title . '</button>
            ';

            $imglink = '';
            if ($recRow->image != "a:0:{}") {
              $imageList = unserialize($recRow->image);
              $imgno = array_rand($imageList);
              $file_path = SITE_ROOT . 'images/nearby/' . $imageList[$imgno];
              if (file_exists($file_path)) {
                $imglink = IMAGE_PATH . 'nearby/' . $imageList[$imgno];
              }
            }
            
            $nearbydetail .= '
                <!-- Display Area -->
                <div class="card shadow">
                  <div class="card-body ' . $recRow->slug . ' p-0">
                    <div class="row g-0 ">

                      <!-- Left Image Column -->
                      <div class="col-lg-7  element-item">
                        <img id="placeImage" class="img-fluid rounded-0 w-100"
                          style="object-fit: cover; height: 512px;" alt="Place Image" src="' . $imglink . '">
                      </div>

                      <!-- Right Info Column -->
                      <div class="col-lg-5 element-item  d-flex flex-column justify-content-center text-start text-dark"
                        style="background-color: #f5eee1; padding: 3rem; min-height: 450px;">
                        <span class="text-uppercase small mb-2" style="color: #caa169;">Featured Destination</span>
                        <h3 id="placeTitle" class="fw-bold mb-3 ">' . $recRow->title . '</h3>

                        <!-- Location Info -->
                        <div class="mb-3">
                          <p class="mb-1 text-secondary">
                            <i class="fa-solid fa-location-dot me-2" style="color: #caa169;"></i>' . $recRow->title . '
                          </p>
                          <p class="mb-1 text-secondary">
                            <i class="fa-solid fa-route me-2" style="color: #caa169;"></i>' . $recRow->distance . '
                          </p>
                          <p class="mb-1 text-secondary">
                            <i class="fa-solid fa-clock me-2" style="color: #caa169;"></i>' . $recRow->opening_time . '
                          </p>
                        </div>

                        <!-- Description -->
                        <p id="placeDesc" class="text-secondary lead">
                          ' . $recRow->content . '
                        </p>

                        <!-- Action Buttons -->
                        <div class="align-items-baseline d-flex gap-3 justify-content-end mt-auto">
                          <button id="readMoreBtn" class="btn btn-link p-0 mb-3 text-decoration-none"
                            style="color: #caa169; display: none;">
                            Read More
                          </button>
                          <button id="getHereBtn" data-bs-toggle="modal" data-bs-target="#mapModal-' . $recRow->slug . '" class="btn text-white"
                            style="background-color: #caa169; border: none; padding: 0.5rem 1rem;">
                            <i class="bi bi-geo-alt-fill me-1"></i> Get Directions
                          </button>
                        </div>
                      </div>

                    </div>
                  </div>
                </div>
            ';

            $nearbydetail_modals .= '
              <!-- Map Modal -->
              <div class="modal fade" id="mapModal-' . $recRow->slug . '" tabindex="-1" aria-labelledby="' . $recRow->slug . '" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="mapModalLabel' . $recRow->id . '">' . $recRow->title . '</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0">
                      <div class="ratio ratio-16x9">
                        <iframe id="modalMap" src="' . $recRow->google_embeded . '" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            ';
            
            
        }
       
    }
}

$jVars['module:nearby-map-navs'] = $mapnav;
$jVars['module:inner-nearby-detail'] = $nearbydetail;
$jVars['module:inner-nearby-detail-modals'] = $nearbydetail_modals;
$jVars['module:inner-nearby-detail-scripts'] = $nearby_script_main;
