<?php




$mainslides='';
$forms= '';

$slides = Slideshow::getSlideshow_by('0','','');
// pr($slides);
if(!empty($slides)){
    
    $mainslides.='
      <section class="hero mb-5">
        <div class="owl-carousel owl-theme owl--home z-1">
    ';
    foreach($slides as $slide){
      $mainslides.='';
      $file_path = SITE_ROOT.'images/slideshow/'.$slide->image;
      if(file_exists($file_path) and !empty($slide->image)) {
        $mainslides .='
          <div class="item bg-red text-center px-5 hero-background  position-relative" id="backImage"
          style="background-image: url('.IMAGE_PATH.'slideshow/'.$slide->image. ');">
            <!-- hero text overlay -->
            <div class="container overlay position-absolute z-2 text-white ps-5 ms-5 ">
              <h1 class="display-4 fw-bold text-start  ms-3">'.$slide->sub_title.'</h1>
              <span class="text-uppercase mb-0 ms-4 d-block text-start">'.strip_tags($slide->content).'</span>
              <!-- <a href="#" class="btn btn-warning mt-4">BOOK NOW</a>-->
            </div>
          </div>
        ';
       }
      } 
   

    $forms = '
     <!-- hero forms -->
        <form action="" id="booking-form" class="position-absolute z-2 start-50 w-75 translate-middle-x bottom-0 ">
          <div class="row bg-black">
            <div class="col-md-3 col-sm-6 px-4 py-4">
              <label for="checkin" class="text-white">Check-in</label>
              <!-- <div class="d-flex">
                  <input type="text" id="checkin" class="form-control p-0 form-background" placeholder="mm/dd/yyyy"><i
                    class="fa-solid fa-calendar-days" style="color: #caa169"></i>
                </div> -->
              <div class="position-relative" style="isolation: isolate;">
                <input type="text" id="checkin" class="form-control ps-0 form-background" placeholder="mm/dd/yyyy">
                <i class="fa-solid fa-calendar-days position-absolute top-50 end-0 translate-middle-y  me-2"
                  style="color: #caa169; z-index: -1; "></i>
              </div>

            </div>
            <div class="col-md-3 col-sm-6  px-4 py-4  border-start">

              <label for="checkout" class="text-white">Check-out</label>
              <!-- <div class="d-flex">
                  <input type="text" id="checkout" class="form-control p-0 form-background" placeholder="mm/dd/yyyy"><i
                    class="fa-solid fa-calendar-days" style="color: #caa169"></i>
                </div> -->
              <div class="position-relative " style="
                  isolation: isolate;">
                <input type="text" id="checkout" class="form-control ps-0 form-background" placeholder="mm/dd/yyyy">
                <i class="fa-solid fa-calendar-days  position-absolute top-50 end-0 translate-middle-y me-2"
                  style="color: #caa169; z-index: -1; "></i>
              </div>

            </div>

            <div class="col-md-3 col-sm-6 px-4 py-4 border-start">
              

              <!--<div class="position-relative">
                <select class="form-select form-background p-0 pe-5" aria-label="Default select example">
                  
                  <option class="text-dark" value="1">1 room</option>
                  <option class="text-dark" value="2">2 rooms</option>
                  <option class="text-dark" value="3">3 rooms</option>
                </select>
                <span class="position-absolute top-50 end-0 translate-middle-y me-3" style="pointer-events: none; ">
                  <i class="fas fa-chevron-down text-secondary"></i>
                </span>
              </div>-->

              <label for="coupon" class="text-white">Exclusive Offers</label>
              <div class="position-relative " style="
                  isolation: isolate;">
                <input type="text" id="coupon" class="form-control ps-0 form-background" placeholder="Enter coupon code">
                <i class="fa-solid fa-gift  position-absolute top-50 end-0 translate-middle-y me-2"
                  style="color: #caa169; z-index: -1; "></i>
              </div>
            </div>
            <div class="col-md-3 col-sm-6  p-0 border-start">
              <!--<button type="submit"
                class="form-background position-relative translate-middle-y top-50 checkin w-100 h-100 fw-bold btn-fill book">CHECK
                AVAILABILITY</button>-->
                <a class="form-background text-decoration-none justify-content-center position-relative translate-middle-y top-50 checkin w-100 h-100 fw-bold btn-fill book" href="'.BASE_URL.'result.php?hotel_code='.$booking_code.'" target="_blank" rel="noopener noreferrer"
              id="new__book-styling">
              CHECK
                AVAILABILITY
            </a>
            </div>
          </div>
        </form>
        <!-- hero forms end -->
    ';

    $mainslides .= '
        </div>
       '.$forms.'
      </section>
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
$jVars['module:slideshow-forms']= $forms;
$jVars['module:slideshow-content']= $rescontent;




?>