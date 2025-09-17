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
$navCode='';

$slug = !empty($_REQUEST['slug']) ? addslashes($_REQUEST['slug']) : '';
  $packagedata= package::find_by_slug($slug);
  if(!empty($packagedata)){
    $packageid= $packagedata->type;
    // pr($packageid);
    
  }
//     if($packageid==0){
//   $body='<body class="gallery p-0 bg-light">';  
// }
// if($packageid==1){
//     $body='<body class="other-page gallery p-0 bg-light">';  

//   }
// pr($body);


// if(defined('HOME_PAGE')  || (defined('PACKAGE_PAGE') and isset($_REQUEST['slug']) and($packageid==0) )){

  
  
//   // pr($slug);
// }else{
//   $navCode = '
//     <header class="other-page header_wrapper w-100 bg-white shadow-sm sticky-top z-3" style="height: 117px;">
//       <nav class="navbar navbar-expand-lg px-xxl-5">
//         <div class="container-fluid">
          
//           <a class="navbar-brand text-dark" href="'.BASE_URL.'">
//             <img src="'. IMAGE_PATH . 'preference/' . $siteRegulars->logo_upload .'" class="img-fluid logo mx-3" alt="logo" />
//           </a>
         

//           <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
//             aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
//             <i class="fa-solid fa-bars-staggered"></i>
//           </button>

//           <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
//            '.$jVars['module:navbar-menu'].'
            
//             <!-- Mobile Book Now -->
//             <div class="book-button d-lg-none mt-3 text-center w-100">
//               <a class="btn btn-fill text-white px-4 py-2" href="'.BASE_URL.'result.php?hotel_code='.$booking_code.'" target="_blank" rel="noopener noreferrer">
//                 BOOK NOW <i class="fa-solid fa-arrow-right ms-2"></i>
//               </a>
//             </div>
//           </div>

//           <!-- Desktop Book Now -->
//           <div class="book-button d-none d-lg-flex align-items-center">
//             <a class="btn btn-fill text-white d-flex align-items-center justify-content-center" href="'.BASE_URL.'result.php?hotel_code='.$booking_code.'" target="_blank" rel="noopener noreferrer"
//               id="new__book-styling">
//               BOOK NOW <i class="fa-solid fa-arrow-right ms-2"></i>
//             </a>
//           </div>
//         </div>
//       </nav>
//      </header>
//   ';
// }

$navCode = '
      <header class="home-page header_wrapper w-100 z-3">
      <nav class="navbar navbar-expand-lg px-5 navbar-transparent position-absolute top-0 start-0 w-100 transition">
        <div class="container-fluid">
          <a class="navbar-brand text-white" href="index.html">
             <img src="'. IMAGE_PATH . 'preference/' . $siteRegulars->logo_upload .'" class="img-fluid logo mx-3" alt="logo" />
          </a>

          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <i class="fa-solid fa-bars-staggered text-white"></i>
          </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
           '.$jVars['module:navbar-menu'].'

            <!-- Mobile Book Now -->
            <div class="book-button d-lg-none mt-3 text-center w-100">
              <a class="btn btn-fill text-white px-4 py-2" href="'.BASE_URL.'result.php?hotel_code='.$booking_code.'" target="_blank" rel="noopener noreferrer">
                BOOK NOW <i class="fa-solid fa-arrow-right ms-2"></i>
              </a>
            </div>
          </div>

          <!-- Desktop Book Now -->
          <div class="book-button d-none d-lg-flex align-items-center">
            <a class="btn btn-fill text-white d-flex align-items-center justify-content-center" href="'.BASE_URL.'result.php?hotel_code='.$booking_code.'" target="_blank" rel="noopener noreferrer"
              id="new__book-styling">
              BOOK NOW <i class="fa-solid fa-arrow-right ms-2"></i>
            </a>
          </div>
        </div>
      </nav>
    </header>
';

// $navCode = '
//     <header class="other-page header_wrapper w-100 bg-white shadow-sm sticky-top z-3" style="height: 117px;">
//       <nav class="navbar navbar-expand-lg px-xxl-5">
//         <div class="container-fluid">
          
//           <a class="navbar-brand text-dark" href="'.BASE_URL.'">
//             <img src="'. IMAGE_PATH . 'preference/' . $siteRegulars->logo_upload .'" class="img-fluid logo mx-3" alt="logo" />
//           </a>
         

//           <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
//             aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
//             <i class="fa-solid fa-bars-staggered"></i>
//           </button>

//           <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
//            '.$jVars['module:navbar-menu'].'
            
//             <!-- Mobile Book Now -->
//             <div class="book-button d-lg-none mt-3 text-center w-100">
//               <a class="btn btn-fill text-white px-4 py-2" href="'.BASE_URL.'result.php?hotel_code='.$booking_code.'" target="_blank" rel="noopener noreferrer">
//                 BOOK NOW <i class="fa-solid fa-arrow-right ms-2"></i>
//               </a>
//             </div>
//           </div>

//           <!-- Desktop Book Now -->
//           <div class="book-button d-none d-lg-flex align-items-center">
//             <a class="btn btn-fill text-white d-flex align-items-center justify-content-center" href="'.BASE_URL.'result.php?hotel_code='.$booking_code.'" target="_blank" rel="noopener noreferrer"
//               id="new__book-styling">
//               BOOK NOW <i class="fa-solid fa-arrow-right ms-2"></i>
//             </a>
//           </div>
//         </div>
//       </nav>
//      </header>
// ';
$header = '

    <!-- navbar section -->
    ' . $navCode . '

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