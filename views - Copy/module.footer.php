<?php
$siteRegulars = Config::find_by_id(1);
$lastElement='';
$phonelinked='';
$whatsapp='';
$tellinked = '';
    $telno = explode(",", $siteRegulars->contact_info);
    $lastElement = array_shift($telno);
    $tellinked .= '<a href="tel:' . $lastElement . '" target="_blank" class="text-decoration-none" rel="noreferrer">' . $lastElement . '</a>';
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
    $roomslist.='<li><a href="'.BASE_URL.$room->slug.'" class="text-decoration-none">'.$room->title.'</a></li>';
}
}
if(!empty($siteRegulars->whatsapp_a)){
$whatsapp='
<div class="whats_app">
        <a href="https://wa.me/'.$siteRegulars->whatsapp_a.'" target="_blank" class="whatsapp" rel="noreferrer">
            <img src="'.BASE_URL.'template/web/image/whatsapp.png" class="whatsapp_img" alt="whatsapp">
        </a>
    </div>';
}   
else{
    $whatsapp='';
}
$footer = '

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
