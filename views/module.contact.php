<?php
/*
* Contact form
*/
$rescont = $innerbred = '';
$banner='';
$img='';
$country= '';
$contRec = Countries::find_all();
        // pr($contRec);
        foreach ($contRec as $contRow) {
            $country .= '<option value="' . $contRow->country_name . '" data-code="' . $contRow->country_no_code . '">' . $contRow->country_name . ' </option>';
        }
if (defined('CONTACT_PAGE')) {


    $siteRegulars = Config::find_by_id(1);

    $tellinked = '';
    $telno = explode("/", $siteRegulars->contact_info);
    $lastElement = array_shift($telno);
    $tellinked .= '<a href="tel:' . $lastElement . '" target="_blank" class="text-decoration-none text-white">' . $lastElement . '</a>';
    foreach ($telno as $tel) {
        
        $tellinked .= ',<a href="tel:+977-' . $tel . '" target="_blank" class="text-decoration-none text-white">' . $tel . '</a>';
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

    $banner='
      <!-- banner section -->
        <section class="banner-header bg-fixed bg-img" data-overlay-dark="5"
          style="background-image: url('.$img.')">
          <div class="container">
            <div class="row">
              <div class="col-md-12 text-center">
                <div class="title fw-normal">Contact us</div>
                <!--<div class="subtitle"></div>-->
              </div>
            </div>
          </div>
        </section>
        ';
          // pr($siteRegulars);
      $rescont .= '
      
        <div class="container my-sm-0 my-md-5 py-md-5">
          <div class="row shadow  md-rounded overflow-hidden">

            <!-- Left Panel -->
            <div class="col-xl-4 contact-left d-flex flex-column justify-content-between h-auto px-5">
              <div>
                <h4 class="mb-4">Get in touch</h4>
                <p class="mb-4">We’d love to hear from you. Our friendly team is always here to chat.</p>

                <div class="d-flex  gap-sm-2  flex-wrap">
                  <div class="info-block pt-4 d-flex mb-4">
                    <i class="fa-solid fa-envelope me-3 mt-1"></i>
                    <div>
                      <h6>Chat to us</h6>
                      <p class="mb-1">Our friendly team is here to help.</p>
                      <a href="mailto:'. $siteRegulars->email_address .'" class="text-decoration-none">'. $siteRegulars->email_address .'</a>
                    </div>
                  </div>

                  <div class="info-block d-flex pt-lg-4 mb-4">
                    <i class="fa-solid fa-location-dot me-3 mt-1"></i>
                    <div>
                      <h6>Office</h6>
                      <p class="mb-1">Come say hello at our office HQ.</p>
                    
                      <a href="https://maps.app.goo.gl/dMeRjjH6JJaG2VRQ7" class="text-decoration-none" target="_blank">'. $siteRegulars->fiscal_address .'</a>
                      
                    </div>
                  </div>

                  <div class="info-block pt-lg-4 d-flex mb-4">
                    <i class="fa-solid fa-phone me-3 mt-1"></i>
                    <div>
                      <h6>Phone</h6>
                      <p class="mb-1">Mon-Fri from 8am to 5pm.</p>
                      '.$tellinked.'
                      
                      
                    </div>
                  </div>
                 
                </div>
              </div>


             <!-- <div class="social-icons mt-4 d-flex flex-wrap gap-3">
                
                ' . $jVars['module:socilaLinkbtm'] . '
              
              </div>-->
              
            </div>




            <!-- Right Panel -->
            <div class="col-xl-8 contact-right">
              <div class="px-md-3 px-lg-5 mb-4 mx-xl-5">
                <h3 class="mb-2">Level up your brand</h3>
                <p class="text-muted mb-4">You can reach us anytime via <a href="mailto:'. $siteRegulars->email_address .'
                    class="text-decoration-none text-golden">'. $siteRegulars->email_address .'</a></p>

                <form class="py-2" id="contact_form">
                  <div class="mb-4">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" name="name" required placeholder="Your name"/>
                  </div>

                  <div class="mb-4">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required placeholder="you@company.com" />
                  </div>

                  <div class="mb-4">
                    <label for="phone" class="form-label">Phone number</label>
                    <div class="input-group">
                      <select class="form-select" id="countrySelect" name="person_country" style="max-width: 120px;" required>
                        <option value="">Country</option>
                        '.$country.'
                      </select>
                      <input type="tel" class="form-control" id="phone" name="phone" required placeholder="555 000 0000" />
                    </div>
                    
                  </div>

                  <div class="mb-4">
                    <label for="message" name="message" required class="form-label">How can we help?</label>
                    <textarea class="form-control" id="message" name="message" required rows="4"
                      placeholder="Tell us a little about the project..."></textarea>
                  </div>

                  <div id="g-recaptcha-response" class="g-recaptcha col-md-8 form-group mb-35" data-sitekey="6LeCIwcrAAAAACrI6Z7WcakgEliH1LWN2Tw4zf4I"></div>

                  <!-- services -->
                  <div class="my-4 pt-3">
                    <label class="form-label">Services</label>
                    <div class="row pe-5">
                      <div class="col-md-6">
                        <div class="form-check mb-2">
                          <input class="form-check-input" type="checkbox" name="service[]" id="service1" value="Website design">
                          <label class="form-check-label" for="service1">Website design</label>
                        </div>
                        <div class="form-check mb-2">
                          <input class="form-check-input" type="checkbox" name="service[]" id="service2" value="Content creation ">
                          <label class="form-check-label" for="service2">Content creation</label>
                        </div>
                        <div class="form-check mb-2">
                          <input class="form-check-input" type="checkbox" name="service[]" id="service3" value="UX design">
                          <label class="form-check-label" for="service3">UX design</label>
                        </div>
                      </div>
                      <div class="col-md-6 pe-5">
                        <div class="form-check mb-2">
                          <input class="form-check-input" type="checkbox" name="service[]" id="service4" value="Strategy & consulting">
                          <label class="form-check-label" for="service4">Strategy & consulting</label>
                        </div>
                        <div class="form-check mb-2">
                          <input class="form-check-input" type="checkbox" name="service[]" id="service5" value="User research">
                          <label class="form-check-label" for="service5">User research</label>
                        </div>
                        <div class="form-check mb-2">
                          <input class="form-check-input" type="checkbox" name="service[]" id="service6" value="Other">
                          <label class="form-check-label" for="service6">Other</label>
                        </div>
                      </div>
                    </div>
                  </div>


                  <button type="submit" id="submit" class="btn btn-golden my-2 w-100">Get started</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      ';
}
// pr($rescont);
$jVars['module:contact-us'] = $rescont;

$jVars['module:contact-us-banner'] = $banner;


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
