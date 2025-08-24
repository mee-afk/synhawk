<?php
$siteRegulars = Config::find_by_id(1);
$booking_code = Config::getField('hotel_code', true);
$header = ob_start();
$tellinked = '';
    $telno = explode("/", $siteRegulars->contact_info);
    
    // pr($telno);
    $lastElement = array_shift($telno);
    
    $tellinked .= '<a href="tel:' . $lastElement . '" target="_blank" rel="noreferrer">' . $lastElement . '</a>/';
    foreach ($telno as $tel) {
        
        $tellinked .= '/ <a href="tel:+977-' . $tel . '" target="_blank" rel="noreferrer">' . $tel . '</a>';
        if(end($telno)!= $tel){
        $tellinked .= '';
        }   
}
?>
    <!-- header info begin -->
    <div id="header-info">
        <div class="container">
            <div class="row">
                <div class="col-md-9">
                    <ul class="header-contact">
                        <li class="icon_location">
                            <a href="<?= $siteRegulars->contact_info2 ?>" target="_blank" rel="noreferrer"><?= $siteRegulars->fiscal_address ?></a>
                        </li>
                        <li class="icon_phone"><a href="tel:<?= $siteRegulars->contact_info ?>"><?= $siteRegulars->contact_info ?></a></li>
                        <li class="icon_email"><a href="mailto:<?= $siteRegulars->email_address ?>"><?= $siteRegulars->email_address ?></a></li>
                    </ul>
                </div>

                <div class="col-md-3">
                    <div class="h_box">
                        <div class="social-icons-header">
                            <?= $jVars['module:socilaLinktop'] ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- header info close -->

    <!-- header begin -->
    <header>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <span id="menu-btn"></span>

                    <!-- logo begin -->
                    <div id="logo">
                        <div class="inner">
                            <a href="<?= BASE_URL ?>home"><img src="<?= IMAGE_PATH ?>preference/<?= $siteRegulars->logo_upload ?>" alt="logo"></a>
                        </div>
                    </div>
                    <!-- logo close -->

                    <!-- mainmenu begin -->
                    <nav>
                        <?= $jVars['module:res-menu'] ?>
                    </nav>
                    <!-- mainmenu close -->
                </div>
            </div>
            <!-- Removed one div cause design broke -->
    </header>
    <!-- header close -->
<?php
$header = ob_get_clean();
$booking_code = Config::getField('hotel_code', true);
// pr($siteRegulars);
$header = '

<section class="nav-bar position-absolute w-100 z-2">
<div class="d-flex justify-content-between align-items-center">
<a class="navbar-brand logo-img ms-3" href="'.BASE_URL.'"><img src="'. IMAGE_PATH . 'preference/' . $siteRegulars->logo_upload .'" class="d-block" width="200" alt="logo"></a>
<!-- form and button -->
<div class="d-flex justify-content-between form__width_home form__bg_color py-3 px-3 position-fixed end-0 rounded-start navbar_sticky ul_font">
<form class="booking-form" autocomplete="off" method="GET" action="result.php" target="_blank" id="booking_form" rel="noreferrer">
  <div class="row gx-0">
    <div class="col-md-8 d-inline-flex align-items-center custom-border rounded-start form-lg-hide">
      <i class="fa-light fw-medium fa-calendar ps-2"></i>
      <input type="hidden" name="hotel_code" value="'.$booking_code.'">
      <!--<input class="form-control me-2 border-0 py-1 bg-transparent" type="text" id="datepicker" class="border-0" placeholder="Check In / Check Out">-->
      <input class="form-control me-2 border-0 py-1 bg-transparent" type="text" id="date-picker" class="border-0" placeholder="Check In / Check Out">
        <input type="hidden" name="" id="hotel_check_in">
        <input type="hidden" name="" id="hotel_check_out">
    </div>
    <div class="col-md-4">
      <button class="btn text-nowrap btn_styling text-white rounded-start-0 py-2 px-xl-3 rounded_all_lg" id="value_on_change" type="submit">Check Availability</button>
    </div>
  </div>
</form>
<!-- navbar button -->
<img src="'.BASE_URL.'template/web/image/dots.png" alt="dots" width="39" height="39" id="show-sidebar" class="navbar-toggle" class="mx-3">
<!-- menu -->
<!-- menu bar-->
</div>
<!-- form and button end -->
</div>
</section>

  <section id="nav--menu">
  <div class="page-wrapper chiller-theme">
    <nav id="sidebar" class="sidebar-wrapper">
      <div class="sidebar-content">
        <div class="sidebar-brand">
          <div id="close-sidebar">
            <i class="fas fa-times"></i>
          </div>
        </div>
        <!-- sidebar-header  -->
        <div class="sidebar-menu">
                '.$jVars['module:res-menu'].'
        </div>
        <!-- sidebar-menu  -->
      </div>
    </nav>
    <!-- sidebar-wrapper  -->
    <!-- page-content" -->
  </div>

  </section>
';
$jVars['module:header'] = $header;



$header1 = '
                <header class="site-header">
               <div class="logo">
               	<a href="' . BASE_URL . '' . '"><img src="' . IMAGE_PATH . 'preference/' . $siteRegulars->logo_upload . '" style="border-radius: 6%; background-color: white;" alt="logo"></a>
               </div> 
            </header>

            <div id="main-content" class="twelve columns">
                ' . $jVars['module:slideshow-content'] . '
            </div><!-- /main-content form -->
             
            <div class="modal-toggles">
            ' . $jVars['module:res-menu-uc'] . '
          
         
          </div>';
$jVars['module:header-uc'] = $header1;