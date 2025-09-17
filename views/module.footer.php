<?php
$siteRegulars = Config::find_by_id(1);
$lastElement='';
$phonelinked='';
$whatsapp='';
$tellinked = '';
    $telno = explode(",", $siteRegulars->contact_info);
    $lastElement = array_shift($telno);
    $tellinked .= '<a href="tel:' . $lastElement . '" target="_blank" class="text-decoration-none text-white" rel="noreferrer">' . $lastElement . '</a>';
    foreach ($telno as $tel) {
        
        $tellinked .= ',<a href="tel:+977-' . $tel . '" target="_blank" class="text-decoration-none" rel="noreferrer">' . $tel . '</a>';
        if(end($telno)!= $tel){
        $tellinked .= '/';
        }   
}
$phoneno = explode("/", $siteRegulars->whatsapp);
$lastElement = array_shift($phoneno);
$phonelinked .= '<a href="tel:+977-' . $lastElement . '" target="_blank" rel="noreferrer">' . $lastElement. '</a>/';
foreach ($phoneno as $phone) {
    
    $phonelinked .= '<a href="tel:+977-' . $phone . '" target="_blank" rel="noreferrer">' . $phone . '</a>';
    if(end($phoneno)!= $phone){
    $phonelinked .= '/';
    }   
}
$roomslist='';
$rooms= Subpackage::find_by_sql("SELECT * FROM tbl_package_sub WHERE status='1' AND type='2' ORDER BY sortorder DESC");
if(!empty($rooms)){
foreach($rooms as $room){
    $roomslist.='<li><a href="'.BASE_URL.$room->slug.'" class="text-white text-decoration-none">'.$room->title.'</a></li>';
}
}
if(!empty($siteRegulars->whatsapp_a)){
  $whatsapp='
  <div class="whats_app">
          <a href="https://wa.me/'.$siteRegulars->whatsapp_a.'" target="_blank" class="whatsapp" rel="noreferrer">
              <img src="template/web/images/whatsapp.png" class="whatsapp_img" alt="whatsapp">
          </a>
      </div>
  ';
}   
else{
    $whatsapp='';
}
$footer = '



'.$whatsapp.'

<footer class="footer-section">
  <div class="custom-container">
    <div class="footer_height">
      <div class="row">
        <div class="col-md-6 col-xl-3 footer-fonts">
        '. $jVars['module:footer-menu'] .'
        </div>
        <div class="col-md-6 col-xl-3 footer-fonts">
          <ul class="list-unstyled">
            '.$roomslist.'
          </ul>
        </div>
        <div class="col-md-6 col-xl-3 mt-4 mt-xl-0">
          <h3 class="mt-3 mt-sm-0 mb-sm-3">Contact</h3>
          <p class="col-sm-10">Do you have any questions about your visit with us? We are happy to help:</p>
          <a href="contact-us" class="btn inquiry_btn_home rounded-0 fw-normal">Enquiry</a>
        </div>
        <div class="col-md-6 col-xl-3 mt-4 mt-xl-0">
          <h3 class="mt-3 mt-sm-0 mb-sm-3">Socials</h3>
          <ul class="list-unstyled">
            <li><p class="mb-0">'. $siteRegulars->fiscal_address .'</p></li>
            <li>'.$tellinked.'</li>
            <li><a href="mail:'. $siteRegulars->email_address .'" class="text-decoration-none">'. $siteRegulars->email_address .'</a></li>
          </ul>
          <ul class="list-unstyled d-flex gap-3">
           ' . $jVars['module:socilaLinkbtm'] . ' 
          </ul>
          <ul class="list-unstyled d-flex gap-3"></ul>
        </div>
      </div>
    </div>
  </div>
  <div class="copyright">
    <div class="custom-container">
      <div class="row">
        <div class="col-md-6">
          <p class="mb-0 text-center text-sm-start">'. $jVars['site:copyright'] . '</p>
        </div>
        <div class="col-md-6">
          <p class="text-sm-end text-center text-sm-start mb-0">Website by: <a href="https://longtail.info/" class="text-black text-decoration-none fw-medium"
              target="_blank" rel="noreferrer">Longtail e-media</a></p>
        </div>
      </div>
    </div>
  </div>

</footer>


 <div id="scrollToTop" >
  <button class="scrol_btn"
    >
    ↑
  </button>
</div>     
        
'.$whatsapp.'
           ';
           

$jVars['module:footer-booking'] = $footer;


$myfooter ='
'.$whatsapp.'

<!-- scroll to top button -->
<button onclick="topFunction()" id="myBtn" title="Go to top">Top<i class="fas fa-arrow-up ms-1"></i></button>

 <!-- footer section -->
    <footer class="bg-dark text-white pt-5 pb-3">
      <div class="container-fluid px-3 px-md-5">
        <div class="row p-3 p-md-5 mx-md-5 justify-content-between">
          <!-- About Us -->
          <div class="col-12 col-sm-6 col-lg-4 mb-4 mb-lg-0 px-md-5" tyle="max-width: 300px;">
            <!--<h6 class="mb-5 fs-4 footer--text_heading">About Us</h6>-->
             <a class="navbar-brand text-dark" href="'.BASE_URL.'">
            <img src="'. IMAGE_PATH . 'preference/' . $siteRegulars->logo_upload .'" class="img-fluid logo mb-3 rounded-0" alt="logo" />
          </a>
            <ul class="list-unstyled quick--links pb-1 " style="max-width: 300px;">
              <li>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Nulla vel voluptatibus ratione sed quidem
                  odit,
                  laborum saepe recusandae quisquam..</p>
              </li>

            </ul>
            <div class="list-unstyled d-flex gap-2">
              
           ' . $jVars['module:socilaLinkbtm'] . ' 
        
              
            </div>
          </div>

          <!--Contact US section -->
          <div class="col-6 col-md-3  mb-4 mb-lg-0 ">
            <h6 class="mb-5 fs-4 footer--text_heading">Contact Us</h6>
            <ul class="list-unstyled quick--links mt-3">
              <li><i class="fa-solid fa-phone me-3"></i>'.$tellinked.'</li>
              <li><i class="fa-regular fa-envelope me-3"></i>'. $siteRegulars->email_address .'</li>
              <li><i class="fa-solid fa-location-dot me-3"></i>'. $siteRegulars->fiscal_address .'</li>
            </ul>
          </div>

          <!-- Our rooms -->
          <div class="col-6 col-md-3 col-lg-2 mb-4 mb-lg-0">
            <h6 class="mb-5 fs-4 footer--text_heading">Our Rooms</h6>
            <ul class="list-unstyled quick--links mt-3">
              '.$roomslist.'
            </ul>
          </div>

          <!-- Subscribe -->
          <div class="col-12 col-sm-6 col-lg-4 " style="max-width: 300px;">
            <h6 class="mb-5 fs-4 footer--text_heading">Subscribe</h6>
            <p class="mb-4 mt-3">Get our exclusive offers</p>
            <form class="d-flex flex-column flex-sm-row mb-4" style="max-width: 300px;">
              <input type="email" class="form-control rounded-end-0 mb-2 mb-sm-0" placeholder="Email">
              <button class="btn btn-fill rounded-start-0 rounded-end-2">→</button>
            </form>
            
          </div>
        </div>

        <!-- Full-width horizontal line -->
        <hr class="border-light mx-0">

        <!-- Footer Bottom Section -->
        <div class="container-fluid px-3 py-1 px-md-5">
          <div class="d-flex flex-column flex-md-row justify-content-center align-items-center px-md-5 mx-md-5 ">
            <p class="mb-2 mb-md-0 text-center text-md-start">'. $jVars['site:copyright'] . '</p>

           
          </div>
        </div>
      </div>
    </footer>

';
$jVars['module:my-footer'] = $myfooter;


$footer2 = '
 <footer class="group">
      <ul class="footer-social">
         <li><span><a href="mailto:' . $configRec->email_address . '"> ' . $configRec->email_address . '</a></span></li>
         '.$jVars['module:socilaLinkbtm'].'
      </ul>
      <ul class="footer-copyright">
         <li>'. $jVars['site:copyright'] . '</li>
      </ul>
   </footer>
   <!-- Scroll to Top Button -->


';
$jVars['module:footer-booking-2'] = $footer2;



$jVars['module:footer-whatsapp'] = '';
