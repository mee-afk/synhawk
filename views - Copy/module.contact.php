<?php
/*
* Contact form
*/
$rescont = $innerbred = '';
$img='';
if (defined('CONTACT_PAGE')) {


    $siteRegulars = Config::find_by_id(1);

    $tellinked = '';
    $telno = explode("/", $siteRegulars->contact_info);
    $lastElement = array_shift($telno);
    $tellinked .= '<a href="tel:' . $lastElement . '" target="_blank" class="text-decoration-none text-black">' . $lastElement . '</a>';
    foreach ($telno as $tel) {
        
        $tellinked .= ',<a href="tel:+977-' . $tel . '" target="_blank" class="text-decoration-none text-black">' . $tel . '</a>';
        if(end($telno)!= $tel){
        $tellinked .= ',';
        }   
}
$imglink= $siteRegulars->contact_upload ;
if(!empty($imglink)){
    $img= IMAGE_PATH . 'preference/contact/' . $siteRegulars->contact_upload ;
}
else{
  $img=IMAGE_PATH . 'preference/other/' . $siteRegulars->other_upload;
}
        // pr($siteRegulars);
    $rescont .= '
    
     <div class="banner-section contact-img d-flex justify-content-center align-items-end position-relative text-white" style="background: url('.$img.') no-repeat center/cover;">
        <h1 class="position-absolute z-1">Contact Us</h1>
    </div>
      <!-- start Search form script -->
  <div id="block-search">
    <div id="be-search-form" class="be-container">
      <a href="https://exely.com/" rel="nofollow" target="_blank">Hotel management software</a>
    </div>
  </div>
  <!-- end Search form script -->
 <section class="custom-container pt-md-5 my-5">
<div class="contact__us_wrapper">
  <div class="contact_us pb-5">
    <div class="row">
      <div class="col-md-12 mb-md-5 mx-auto">
        <div class="contact_information">
          <ul class="list-unstyled d-flex gap-3 gap-ms-5 flex-wrap  justify-content-center justify-content-sm-start justify-content-xl-center">
            <li class="d-flex gap-3 text-sm-center justify-content-sm-center flex-sm-column align-items-center"><i class="fas fa-map-marker-alt"></i>
            <p class="mb-0 text-sm-center word_wrap text-black">'. $siteRegulars->fiscal_address .'</p></li>
            <li class="d-flex gap-3 text-sm-center justify-content-sm-center flex-sm-column align-items-center"><i class="fas fa-phone"></i>
            <p class="mb-0">'.$tellinked. '</p></li>
            <li class="d-flex gap-3 text-sm-center justify-content-sm-center flex-sm-column align-items-center"><i class="fas fa-envelope"></i>
            <p class="mb-0"><a href="mailto:'. $siteRegulars->email_address .'" class="text-decoration-none text-black">'. $siteRegulars->email_address .'</a></p></li>
          </ul>
        </div>
      </div>
      <div class="col-xl-7 mt-5 mt-xl-0 google_map">
        <!-- contact info-->
        <!-- contact info -->
        <iframe class="w-100" src="'. $siteRegulars->location_map . '"
            style="border:0;border-radius: 8px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>

      <div class="col-xl-5 mt-5 mt-xl-0">
        <form class="contact-form" id="contact_form">
          <h2 class="form-title">Message Us</h2>

          <div class="row gx-0">
            <div class="form-group">
              <input type="text" id="name" name="name" required placeholder=" ">
              <label for="name">Name</label>
          </div>
            <div class="col-md-6 form-group pe-sm-2">
                <input type="text" id="phone" name="phone" required placeholder=" ">
                <label for="name">Phone Number</label>
            </div>

            <div class="col-md-6 form-group ps-sm-2">
                <input type="email" id="email" name="email" required placeholder=" ">
                <label for="email">Email</label>
            </div>
        </div>

          <div class="form-group">
              <input type="text" id="subject" name="subject" required placeholder=" ">
              <label for="subject">Subject</label>
          </div>

          <div class="form-group">
              <textarea id="message" name="message" required placeholder=" "></textarea>
              <label for="message">Message</label>
          </div>


            <div id="g-recaptcha-response" class="g-recaptcha col-md-8 form-group mb-35" data-sitekey="6LeCIwcrAAAAACrI6Z7WcakgEliH1LWN2Tw4zf4I"></div>

          <button type="submit" id="submit" class="submit-btn">Send Message</button>

          <div class="col-sm-12 text-center" id="result_msg" ></div>
      </form>
      </div>
    </div>
  </div>
</div>

</section>



    ';
}
// pr($rescont);
$jVars['module:contact-us'] = $rescont;


//uc contact details
$home_contact='';
$configRec= Config::find_by_id(1);
$home_contact .= ' 
                    <div class="six columns mob-whole contact">
                    <h3>Contact Numbers:</h3>
                    <p> Cell No: <a href="'. $configRec->whatsapp .'">'. $configRec->whatsapp .'</a><br>
                    <p> Cell No: <a href="'. $configRec->address .'"> '. $configRec->address .'</a><br>
                    </p>

                    <h3>Email:</h3>
                    <p><a href="mailto:' . $configRec->email_address . '"> ' . $configRec->email_address . '</a><br>
                    </p>

                    <h3>Address:</h3>
                    <p><a href="'.$configRec->contact_info2.'" target="_blank"> ' . $configRec->fiscal_address . ' </a>
                    </p>
                </div>
                </div>
                ';

$jVars['module:contact:home'] = $home_contact;
