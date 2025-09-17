<?php
/*
* Service home list
*/
$rescont = $ressercont = '';
$i = 0;
$j = 0;
$subpkgRec = Services::getservice_list(4);
// var_dump($subpkgRec); die();
if (!empty($subpkgRec)) {

    foreach ($subpkgRec as $k => $v) {
        $imglink = '';
        if ($v->image != "a:0:{}") {
            $imageList = unserialize($v->image);
            $file_path = SITE_ROOT . 'images/services/' . $imageList[0];
            if (file_exists($file_path)) {
                $imglink = IMAGE_PATH . 'services/' . $imageList[0];
            }
        }
        $actv = ($i == 0) ? 'active' : '';
        $rescont .= '<li class="' . $actv . '">
                                            <a href="#coffe-shop' . $v->id . '" data-toggle="tab">
                                                <img src="' . $imglink . '">
                                                <h4>' . $v->title . '</h4>
                                            </a>
                                        </li>';
        $i++;
    }

    foreach ($subpkgRec as $k => $v) {
        $content = explode('<hr id="system_readmore" style="border-style: dashed; border-color: orange;" />', trim($v->content));
        $actv1 = ($j == 0) ? 'active' : '';
        $ressercont .= '<div role="tabpanel" class="tab-pane fade in ' . $actv1 . '" id="coffe-shop' . $v->id . '">
                     
                                <p>' . substr(strip_tags($content[0]), 0, 300) . '
                                <br><a href="' . BASE_URL . 'service/' . $v->slug . '" title="">Read More</a></p>
                            </div>';
        $j++;
    }
}

$jVars['module:home-service-list'] = $rescont;
$jVars['module:home-service-content-list'] = $ressercont;


$restscont = '';

$servpkgRec = Services::find_all();
// var_dump($subpkgRec); die();
if (isset($_REQUEST['slug']) and !empty($_REQUEST['slug'])) {
    $slug = $_REQUEST['slug'];
} else {
    $slug = 'health-club';
}
if (!empty($subpkgRec)) {
    $i = 0;
    $j = 0;
    $restscont .= '<div class="tab-section bg-gray body-room-5">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="text-center">
                            <h2 class="mb-0">Services</h2>
                            <ul class="pages-link">
                                <li><a href="' . BASE_URL . 'home">Home</a></li>
                                <li>/</li>
                                <li>Services</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="dining-tabs">
                        <ul class="nav nav-tabs">';
    foreach ($servpkgRec as $key => $serRec) {
        if ($slug == $serRec->slug) {
            $class = "active";
        } else {
            $class = "";
        }
        $actv = ($i == 0) ? 'active' : '';
        $restscont .= '<li class="' . $class . '">
                                <a href="#Sauna' . $serRec->id . '" id="' . $serRec->slug . '" role="tab" data-toggle="tab">' . $serRec->title . '<small class="d-block">' . $serRec->sub_title . '</small></a>
                            </li>';
        $i++;
    }
    $restscont .= '  </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="block small-padding both-padding page">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="tab-content">';
    foreach ($servpkgRec as $key => $serRec) {
        $imageList = '';
        if ($serRec->image != "a:0:{}") {
            $imageList = unserialize($serRec->image);
        }
        if ($slug == $serRec->slug) {
            $class1 = "active";
        } else {
            $class1 = "";
        }
        $actv = ($j == 0) ? 'active' : '';
        $restscont .= '<div role="tabpanel" class="tab-pane fade in ' . $class1 . '" id="Sauna' . $serRec->id . '">
                                <div class="dining-detail">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="dining-detail-carousel">';
        // var_dump($imageList); die();
        if ($serRec->image != "a:0:{}") {
            foreach ($imageList as $key => $imgServ) {
                $restscont .= ' <div class="item">
											<img src="' . IMAGE_PATH . 'services/' . $imgServ . '" alt="' . $serRec->title . '" />
										</div>';
            }
        }
        $restscont .= ' </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <p class="service-content">
                                               ' . substr(strip_tags($serRec->content), 0, 30000) . '
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>';
        $j++;
    }
    $restscont .= '</div>
                    </div>
                </div>
            </div><!-- container -->
        </div><!-- block -->';


}

$jVars['module:service-detail-list'] = $restscont;

$facility_bread='';
if (defined('FACILITY_PAGE')) {
    $siteRegulars = Config::find_by_id(1);
    $imglink= $siteRegulars->facility_upload ;
    // pr($imglink);
if(!empty($imglink)){
    $img= IMAGE_PATH . 'preference/facility/' . $siteRegulars->facility_upload ;
}
else{
    $img=IMAGE_PATH . 'preference/other/' . $siteRegulars->other_upload;
}

    $facility_bread='
    
     <!-- banner section -->
    <section class="banner-header bg-fixed bg-img" data-overlay-dark="5"
      style="background-image: url('.$img.')">
      <div class="container">
        <div class="row">
          <div class="col-md-12 text-center">
            <div class="title fw-normal">Facilities</div>
            <!--<div class="subtitle"></div>-->
          </div>
        </div>
      </div>
    </section>
  <!-- end Search form script -->';

}
$jVars['module:facilitybread'] = $facility_bread;

$facility = "";
if (defined('FACILITY_PAGE')) {

    $record = Services::getservice_list();

    if (!empty($record)) {
        $count = $countsec = 0;
        foreach ($record as $recRow) {
            if(!empty($recRow->icon)){
                $facility .= ' 
                
                <div class="mad-col">
                                <!--================ Icon Box ================-->
                                <article class="mad-icon-box">
                                span class="' . $recRow->icon . '"></span>
                                    <div class="mad-icon-box-content">
                                        <h6 class="mad-icon-box-title">
                                        ' . $recRow->title . '
                                        </h6>
                                    </div>
                                </article>
                                <!--================ End of Icon Box ================-->
                            </div>
                
                ';
            }else{

                $img = unserialize($recRow->image);
                // pr($recRow);6
                // pr($img);

                $file_path = SITE_ROOT . 'images/services/' . $img[0];
                if (file_exists($file_path) && $img[0] != NULL) {
                    $imglink = IMAGE_PATH . 'services/' . $img[0];
                    $facility .= ' 
                     <div class="col-xl-2 col-md-3 col-5 col-sm-4 facilities-grow d-flex flex-column justify-content-center gap-2 facilities_bg_color align-items-center text-center">
          <img width="80" src="' . $imglink . '" alt="'. $recRow->title .'" class="img-fluid">
          <span>' . $recRow->title . '</span>
        </div>


                    ';
                }
            }
        }
    }


}

$jVars['module:facility-list'] = $facility;



/*
* Service Page
*/
$rescont = '';



$rescont .= '';

$rescont_final='';
    $subpkgRec = services::getservice_list('',2);   
    // pr($subpkgRec); 
    if (defined('SERVICES_PAGE')) {
    if (!empty($subpkgRec)) {
        $rescont .= '';
        foreach ($subpkgRec as $k => $v) {
          pr($k);
            $img = unserialize($v->image);
            $file_path = SITE_ROOT . 'images/services/' . $img[0];
            if (file_exists($file_path) && $img[0] != NULL) {
                $imglink = IMAGE_PATH . 'services/' . $img[0];

                if($k%2==0){
                $rescont .= '

                 <div class="row g-0 align-items-center justify-content-center" id="'. $v->slug .'">
                        <div class="col-lg-5">
                            <div class="relative wow fadeInUp" data-wow-delay=".3s">   
                                <div class="">
                                    <img src="' . $imglink . '"  alt="" class="w-100">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-7">
                            <div class="ms-lg-5 wow scaleIn">
                                <h2 class="wow fadeInUp">'. $v->title .'</h2>
                                <p>'. $v->content .'</p>
                            </div>
                        </div>                                                
                    </div>

                ';
                }
                else{
            $rescont.='  <div class="row g-0 align-items-center justify-content-center" id="'. $v->slug .'">
                        <div class="col-lg-7">
                            <div class="me-lg-5 wow scaleIn">
                                <h2 class="wow fadeInUp">'. $v->title .'</h2>
                                <p>'. $v->content .'</p>
                            </div>
                        </div>

                        <div class="col-lg-5">
                            <div class="relative wow fadeInUp" data-wow-delay=".3s">   
                                <div class="">
                                    <img src="' . $imglink . '"  alt="" class="w-100">
                                </div>
                            </div>
                        </div>                                                
                    </div>';
                }
            }
            
            
        }
        $rescont .= '';

    }
    $rescont_final = '
    <section class="relative lines-deco">
    <div class="container">
                    '. $rescont .'
                    </div>
              </section>
                    ';
    }
    if (defined('HOME_PAGE')) {
        $subpkgRec = services::getservice_list('',2);   
        if(!empty($subpkgRec)){
            foreach($subpkgRec as $subpkgR){
                $img = unserialize($subpkgR->image);
                $file_path = SITE_ROOT . 'images/services/' . $img[0];
                if (file_exists($file_path) && $img[0] != NULL) {
                    $imglink = IMAGE_PATH . 'services/' . $img[0];
                     $linkTarget = ($subpkgR->linktype == 1) ? ' target="_blank" ' : '';
                    $linksrc = ($subpkgR->linktype == 1) ? $subpkgR->linksrc : BASE_URL.$subpkgR->linksrc;
                    $rescont_final.='   
                    <div class="col-xl-2 col-md-3 col-5 col-sm-4 facilities-grow d-flex flex-column justify-content-center gap-2 facilities_bg_color align-items-center text-center">         
                      <img src="'.$imglink.'" alt="'.$subpkgR->title. '" width="80">
                      <figcaption><a href="'.$linksrc.'" '.$linkTarget. ' class="text-decoration-none text-black"><span class="sub_title">'.$subpkgR->title.'</span></a></figcaption>
                    </div>
                ';
                }else{
                  $rescont_final.='
                    <div class="mad-col">
                                <!--================ Icon Box ================-->
                                <article class="mad-icon-box">
                                span class="' . $recRow->icon . '"></span>
                                    <div class="mad-icon-box-content">
                                        <h6 class="mad-icon-box-title">
                                        ' . $recRow->title . '
                                        </h6>
                                    </div>
                                </article>
                                <!--================ End of Icon Box ================-->
                            </div>
                  ';
                }

            }
        } 
    }


$jVars['module:service-main'] = $rescont_final;
$facilityhome = "";

if (defined('HOME_PAGE')) {


    $record = Services::getservice_list(30);
    if (!empty($record)) {
        foreach ($record as $recRow) {
            if(!empty($recRow->icon)){
                $facilityhome .= ' 
                <div class="mad-col">
            <!--================ Icon Box ================-->
            <article class="mad-icon-box">
                <img src="' . $imglink . '" alt="'. $recRow->title .'">
                <div class="mad-icon-box-content">
                    <h6 class="mad-icon-box-title">
                    '. $recRow->title .'
                    </h6>
                </div>
            </article>
            <!--================ End of Icon Box ================-->
        </div> 
                ';
            }else{

                $img = unserialize($recRow->image);
                $file_path = SITE_ROOT . 'images/services/' . $img[0];
                if (file_exists($file_path) && $img[0] != NULL) {
                    $imglink = IMAGE_PATH . 'services/' . $img[0];
                    $facilityhome .= '
                    <div class="mad-col">
            <!--================ Icon Box ================-->
            <article class="mad-icon-box">
                <img src="' . $imglink . '" alt="'. $recRow->title .'">
                <div class="mad-icon-box-content">
                    <h6 class="mad-icon-box-title">
                    '. $recRow->title .'
                    </h6>
                </div>
            </article>
            <!--================ End of Icon Box ================-->
        </div> 
                    ';
                }
            }
        }
    }


}
if (defined('FACILITY_PAGE')) {


    $record = Services::getservice_list(30);
    if (!empty($record)) {
        foreach ($record as $recRow) {
            if(!empty($recRow->icon)){
                $facilityhome .= ' 
                <div class="mad-col">
            <!--================ Icon Box ================-->
            <article class="mad-icon-box">
                <img src="' . $imglink . '" alt="'. $recRow->title .'">
                <div class="mad-icon-box-content">
                    <h6 class="mad-icon-box-title">
                    '. $recRow->title .'
                    </h6>
                </div>
            </article>
            <!--================ End of Icon Box ================-->
        </div> 
                ';
            }else{

                $img = unserialize($recRow->image);
                $file_path = SITE_ROOT . 'images/services/' . $img[0];
                if (file_exists($file_path) && $img[0] != NULL) {
                    $imglink = IMAGE_PATH . 'services/' . $img[0];
                    $facilityhome .= '
                    <div class="mad-col">
            <!--================ Icon Box ================-->
            <article class="mad-icon-box">
                <img src="' . $imglink . '" alt="'. $recRow->title .'">
                <div class="mad-icon-box-content">
                    <h6 class="mad-icon-box-title">
                    '. $recRow->title .'
                    </h6>
                </div>
            </article>
            <!--================ End of Icon Box ================-->
        </div> 
                    ';
                }
            }
        }
    }


}
$jVars['module:facility-list-home'] = $facilityhome;

?>