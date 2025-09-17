<?php
$bl =  '';

if (defined('BLOG_PAGE')) {
    $record = Blog::get_allblog();
    $linkTarget='';
    $pagelink='';
    if (!empty($record)) {
      $bl .= '
        <!--================ Breadcrumb ================-->
        <div class="mad-breadcrumb with-bg-img with-overlay" data-bg-image-src="'. BASE_URL .'template/web/images/123456789.jpg">
            <div class="container wide">
                <h1 class="mad-page-title">Blogs</h1>
                <nav class="mad-breadcrumb-path">
                    <span><a href="' . BASE_URL . 'home" class="mad-link">Home</a></span> /
                    <span>News & Articles</span>
                </nav>
            </div>
            <h2>Blog list</h2>
        </div>
      ';
        
    foreach ($record as $homebl) {
      if(!empty($homebl->linksrc)){
          // $pagelink = ($homebl->linktype == 1) ? ' target="_blank" ' : '';
          $linkTarget = ($homebl->linktype == 1) ? ' target="_blank" ' : '';
          $linksrc = ($homebl->linktype == 1) ? $homebl->linksrc : BASE_URL.$homebl->linksrc;
        }
        else{
          $linksrc= BASE_URL. 'blog/'. $homebl->slug;
        }
        $bl .='
          <div class="item">
            <div class="col-xl-12 col-lg-12 wow fadeInUp" data-wow-delay="100ms">
              <div class="news-one__single">
                <div class="news-one__img">
                  <img src="' . IMAGE_PATH . 'blog/' . $homebl->image . '" alt="' . $homebl->title . '">
                </div>
                <div class="news-one__content-box">
                  <div class="news-one__date">
                    <p>' . date("d M Y", strtotime($homebl->blog_date)) . '</p>
                  </div>
                  <div class="news-one__content">
                      <p class="news-one__author">by www.merolagani.com</p>
                      <h3 class="news-one__title"><a href="'.$linksrc.'" '.$linkTarget.'>' . $homebl->title . '</a></h3>
                  </div>
                  <div class="news-one__bottom">
                      <a href="'.$linksrc.'" target="_blank" class="news-one__more"> <i
                              class="fa fa-arrow-right"></i> Read More</a>
                      
                  </div>
              </div>
            </div>
          </div>
        ';
        }
        $bl.='</div>
        </section>';
    } else {
        redirect_to(BASE_URL);
    }
}
$jVars['module:bloglist'] = $bl;
$linkTarget='';
$homebloglist = '';
$homeblogs ='';
if (defined('HOME_PAGE')) {
    $homeblog = Blog:: get_latestblog_by(3);
    // $homeblogs = Blog:: get_latestblog_by(3);
    if (!empty($homeblog)) {
        
        foreach ($homeblog as $homebl) {
            
           if(!empty($homebl->linksrc)){
            // $pagelink = ($homebl->linktype == 1) ? ' target="_blank" ' : '';
            $linkTarget = ($homebl->linktype == 1) ? ' target="_blank" ' : '';
                $linksrc = ($homebl->linktype == 1) ? $homebl->linksrc : BASE_URL.$homebl->linksrc;
           }
           else{
                $linksrc=  BASE_URL. 'blog/' .$homebl->slug;
           }
           $homebloglist .='
           <div class="mad-grid-item">
                            <!--================ Entity ================-->
                            <article class="mad-entity">
                                <div class="mad-entity-media mad-owl-center-img">
                                    <a href="'.$linksrc.'" '.$linkTarget.'>
                                        <img src="' . IMAGE_PATH . 'blog/' . $homebl->image . '" alt="' . $homebl->title . '" />
                                    </a>
                                </div>
                                <div class="mad-entity-content mad-owl-center-element">
                                    <div class="mad-entity-inner">
                                        <h4 class="mad-entity-title">' . $homebl->title . '</h4>
                                        <p>
                                        ' . $homebl->brief . '   
                                        </p>
                                        <div class="mad-entity-footer">
                                            <a href="'.$linksrc.'" '.$linkTarget.' class="btn btn-big">View More</a>
                                        </div>
                                    </div>
                                </div>
                            </article>
                            <!--================ End of Entity ================-->
                        </div>
           
                  
           ';
        }
        $homeblogs='<div class="mad-title-wrap align-center">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="mad-pre-title">Make memories happen</div>
                <h2 class="mad-page-title">Club Himalaya Experience</h2>
            </div>
        </div>
    </div>
    <div class="mad-section no-pt mad-section-pb-mobile mad-section--stretched-content-no-px mad-colorizer--scheme-color-2">
    <div class="mad-entities mad-owl-center mad-pricing type-3 with-img-border mad-grid owl-carousel mad-owl-moving mad-grid--cols-2 nav-size-2 no-dots">
        <!-- owl item -->
                
                '.$homebloglist.'
                <!-- / owl item -->
                </div>
            </div>
        ';
    }
}

$jVars['module:homebloglist'] = $homeblogs;



//------------------------------blog detail page--------------------------------------------
$blog_detail = $recent_posts = '';
if (defined("BLOG_PAGE") ) {
    $slug = !empty($_REQUEST['slug']) ? $_REQUEST['slug'] : '';
    $Blogs = Blog::find_by_slug($slug);
    //pr($Blogs);
   

    if (!empty($slug)) {

        $blog_detail .= '
          <!-- Back Navigation -->
          <div class="back-nav py-3">
            <div class="container">
              <a href="' . BASE_URL . 'blog/" class="text-decoration-none text-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to all articles
              </a>
            </div>
          </div>
        ';

        $blog_detail .= '
          <!-- Main Content -->
          <main class="bg-white pb-5">
              <div class="container py-5">
                <!-- Blog Section -->
                <div class="row g-4">
                  <!-- Blog Details -->
                  <div class="col-lg-8 col-md-12 col-sm-12 content-side">
                    <div class="blog-details-content">
                      <div class="news-block-one">
                        <div class="inner-box">
                          <div class="image-box overflow-hidden">
                            <figure class="image "><img class="w-100 hover-scale object-fit-cover  " height="500px"
                                src="' . IMAGE_PATH . 'blog/' . $Blogs->image . '" alt="' . $Blogs->title . '">
                            </figure>
                          </div>
                          <div class="lower-content pb-0">
                            <div class="border-bottom my-2">
                              <h2>' . $Blogs->title . '</h2>
                              <div class="mb-2">
                                <span class=" text-muted me-3">
                                  Posted Date: ' . date('d M Y', strtotime($Blogs->blog_date)) . '
                                </span>
                                <span class=" text-muted ">
                                  Author: ' . $Blogs->author . '
                                </span>
                              </div>
                            </div>
                            <div class="text mt-">
                              ' . $Blogs->content . '
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
        ';
        
        $blog_detail .= '
                  <!-- Sidebar -->
                  <div class="col-lg-4">
                    <div class="card border-0  mb-2 sticky-sidebar">
                      <div class="card-body bg-light mx-5 shadow-lg">
                        <div class="sidebar-widget  social-widget mt-4 mb-3">
                          <div class="widget-title text-center mb-3">
                            <h4>
                              <i class="fa-solid fa-share-from-square me-2"></i>
                              Share on Social Media
                            </h4>
                          </div>
                          <ul class="social-links list-unstyled d-flex justify-content-center gap-3 ">
                            <li>
                              <a href="http://www.facebook.com/share.php?caption='.$Blogs->title.'&description='.$Blogs->brief.'&u=' . BASE_URL . 'blog/'.$Blogs->slug.'&picture=' . IMAGE_PATH . 'blog/' . $Blogs->image . '"
                                target="_blank" aria-label="Share on Facebook" class="text-primary fs-5">
                                <i class="fab fa-facebook-f"></i>
                              </a>
                            </li>
                            <li>
                              <a href="https://twitter.com/share?caption='.$Blogs->title.'&description='.$Blogs->brief.'&u=' . BASE_URL . 'blog/'.$Blogs->slug.'&picture=' . IMAGE_PATH . 'blog/' . $Blogs->image . '"
                                target="_blank" aria-label="Share on Twitter" class="text-info fs-5">
                                <i class="fab fa-twitter"></i>
                              </a>
                            </li>
                            <li>
                              <a href="https://www.linkedin.com/sharing/share-offsite/?caption='.$Blogs->title.'&description='.$Blogs->brief.'&u=' . BASE_URL . 'blog/'.$Blogs->slug.'&picture=' . IMAGE_PATH . 'blog/' . $Blogs->image . '"
                                target="_blank" aria-label="Share on LinkedIn" class="text-primary fs-5">
                                <i class="fab fa-linkedin-in"></i>
                              </a>
                            </li>
                            <!--  ' . $jVars['module:socilaLinktop'] . '-->
                           
                            
                          </ul>
                           
                        </div>
                      </div>

                        
                            
                          
        ';
                                

        $recents = Blog::get_latestblog_by(3);
        if (!empty($recents)) {
            $blog_detail .='
                        <!-- Recent Posts -->
                        
                        <div class="bg-white p-5 mx-5 mt-1 rounded shadow-lg border border-light">
                          <h3 class="h5 font-bold text-dark mb-4">
                            Recent Posts
                          </h3>
                          <div class="d-flex flex-column gap-3">';
            foreach ($recents as $recent) {
                if ($recent->title != $Blogs->title) {
                    $blog_detail .= '
                            
                            <a href="' . BASE_URL . 'blog/' . $recent->slug . '" class="text-decoration-none text-dark">
                             <div class="d-flex align-items-center">
                              <div class="rounded overflow-hidden flex-shrink-0" style="width: 64px; height: 64px;">
                                  <img
                                    src="' . IMAGE_PATH . 'blog/' . $recent->image . '" alt="' . $recent->title . '" class="w-100 h-100 object-cover">
                              </div>
                              <div class="ms-3">
                                  <h4 class="fs-6 fw-medium text-dark mb-1"
                                    style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    ' . $recent->title . '
                                  </h4>
                                  <p class="text-muted small mb-0">' . date("d M Y", strtotime($recent->blog_date)) . '</p>
                              </div>
                            </div>
                              </a>
                                
                    
                 ';
                }
                
            }
            $blog_detail .= '            
                          
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </main>
            ';       
        }

        
    } else {
        // $blog_detail .= '
        //   <!--================ Breadcrumb ================--> <!-- banner section -->
        //   <section class="banner-header bg-fixed bg-img" data-overlay-dark="5"
        //     style="background-image: url('. BASE_URL .'template/web/images/hotel-background-2.jpg);">
        //     <div
        //       class="container h-100 position-relative z-1 d-flex flex-column justify-content-center align-items-center text-center px-4">
        //       <h1 class="text-white display-4 fw-bold ">Grand Hotel Blogs</h1>
        //       <p class="text-white fs-5 mb-0 mx-auto" style="max-width: 600px;">
        //       Stories, insights, and inspirations from our world of luxurious hospitality.
        //       </p>
        //       </div>
        //       </section>
        //       ';
              
        $Blogs = Blog::get_allblog();

             $blog_detail .='       <!-- featured posts -->
              <section class="px-2 px-md-5 py-5">
                <div class="container mt-5">
                  <h2 class="text-center mb-5">Featured Stories</h2>
                  <div id="featuredCarousel" class="carousel slide position-relative" data-bs-ride="carousel">
                    <div class="carousel-inner">
                    ';

        foreach ($Blogs as $key => $blog) {
          $linksrc= BASE_URL. 'blog/'. $blog->slug;
          $active = ($key == 0) ? 'active' : '';
          if($blog->featured==1){
            $blog_detail .= '
  
                      <!-- Slide 1 -->
                      <div class="carousel-item '.$active.'">
                        <div class="card mb-4 shadow-sm post-card overflow-hidden"
                          style="box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1)!important;">
                          <div class="row g-0 flex-column flex-md-row">
                            <div class="col-12 col-md-6">
                              <img
                                src="' . IMAGE_PATH . 'blog/' . $blog->image . '" alt="' . $blog->title . '" 
                                class="img-fluid hover-scale w-100" alt="Featured post" style="object-fit: cover;height: 450px;">
                            </div>

                            <div class="col-12 col-md-6 p-4 d-flex flex-column justify-content-center"
                              style="background-color: #f5eee1; padding: 3rem!important;">
                              <span class="badge bg-warning fw-bold mb-3 p-2 align-self-start">
                                <i class="bi bi-tag me-1"></i>

                                '.$blog->tag.'
                              </span>

                              <h3 class="h2 mb-3">'.$blog->title.'</h3>
                              <p class="text-muted mb-4 fs-5">
                                '.$blog->brief.'
                              </p>
                              <div class="d-flex flex-wrap text-muted mb-4">
                                <span class="me-4 mb-2">
                                  <i class="fa-solid fa-user me-3 text-warning"></i>
                                  ' . $blog->author . '
                                </span>
                                <span class="me-4 mb-2">
                                  <i class="bi bi-calendar3 text-warning me-2"></i>
                                  ' . $blog->blog_date . '
                                </span>
                                <span class="mb-2">
                                  <i class="bi bi-clock text-warning me-2"></i>
                                  ' . $blog->duration . '
                                </span>
                              </div>
                              <a href="'.$linksrc.'" class="btn btn-fill align-self-start">Read More</a>
                            </div>
                          </div>
                        </div>
                      </div>

                    
            '; 
          }
        }
        $blog_detail .='       
        </div>
        <!-- Carousel controls -->

                    <div class="text-center mt-3">
                      <button class="btn btn-nofill me-2" type="button" data-bs-target="#featuredCarousel" data-bs-slide="prev">
                        <i class="fa-solid fa-chevron-left"></i>
                      </button>
                      <button class="btn btn-nofill" type="button" data-bs-target="#featuredCarousel" data-bs-slide="next">
                        <i class="fa-solid fa-chevron-right"></i>
                      </button>
                    </div>
                  </div>
                </div>
              </section>
                    ';

         

        $blog_detail .= '
          <!-- Articles Options Section -->
            <section class="py-5  bg-light">
              <div class="container py-4 px-4 my-5">
                <div class="text-center mb-5">
                  <h2 class="display-5 fw-bold text-dark mb-3">Our Articles</h2>
                  <!-- <p class="text-muted mx-auto" style="max-width: 700px;">
                    From casual to fine dining, our diverse venues offer exceptional
                    culinary experiences to satisfy every palate and occasion.
                  </p> -->
                </div>
                <div class="row g-5">
        ';

        // pr($Blogs);
        foreach ($Blogs as $homebl) {
          
          if(!empty($homebl->linksrc)){
          // $pagelink = ($homebl->linktype == 1) ? ' target="_blank" ' : '';
          $linkTarget = ($homebl->linktype == 1) ? ' target="_blank" ' : '';
              $linksrc = ($homebl->linktype == 1) ? $homebl->linksrc : BASE_URL.$homebl->linksrc;
          }
          else{
              $linksrc= BASE_URL. 'blog/'. $homebl->slug;
          }
          // pr($homebl);
          if($homebl->featured==0){
            $blog_detail .='
                <!-- Article Cards  -->
                <div class="col-md-4">
                  <div
                    class="card h-100 border-1 border-warning-subtle shadow-sm overflow-hidden transition-all transition-hover">
                    <div class="position-relative item cursor pointer" style="height: 250px; cursor: pointer;">
                      <a href="'. $linksrc.'" target="_blank">
                        <img
                          src="' . IMAGE_PATH . 'blog/' . $homebl->image . '" alt="' . $homebl->title . '"
                          class="card-img-top h-100 w-100 object-fit-cover cursor-pointer hover-scale view-more"
                           onclick="openLightbox(0)">
                      </a>
                    </div>

                    <div class="card-body">
                      <!-- Article Info -->
                      <a href="'. $linksrc.'" target="_blank" class="text-decoration-none text-dark">
                        <div class="restaurant-info " style="cursor: pointer;">
                          <h3 class="card-title fs-4 fw-bold m-0">' . $homebl->title . '
                          </h3>
                          <!--
                          <p class="card-text text-muted mb-4">
                            ' . $homebl->brief . '
                          </p>
                          -->
                        </div>
                      </a>
                      <!-- writer info -->
                     
                          
                        
                      <!--
                      <div class=" d-flex justify-content-between align-items-center p-1">
                          <div class="d-flex align-items-center me-3">
                            <i class="fa-solid fa-user me-3 text-warning"></i>
                            <p class="fw-medium mb-0 text-theme ">' . $homebl->author . '</p>
                            
                          </div>
                          <div class="d-flex align-items-center text-muted">
                            <i class="bi bi-calendar3 text-warning me-2"></i>
                            <small>' . $homebl->blog_date . '</small>
                          </div>
                        </div> -->
                      <!-- Meta Info -->
                      
                      <div class=" d-flex justify-content-between align-items-center p-1 mt-2">
                        
                        <div class="d-flex align-items-center text-muted">
                          <i class="bi bi-clock text-warning me-2"></i>
                          <small>' . $homebl->duration . '</small>
                        </div> 
                        <!-- read button -->
                        
                        <a href="'. $linksrc.'" class="text-black-50 text-decoration-none" target="_blank">Read Article...</a> 
                      </div>
                        
                    </div>
                  </div>
                </div>
              
            ';          
          }
        }

          $blog_detail .='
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
              </div>
            </section>
          ';
          // news letter section
          // $blog_detail .= '
          //   <!-- Newsletter Signup -->
          //   <section class="m-4 m-md-5 px-3 py-5 px-md-5">
          //     <div class="mx-auto text-center" style="max-width: 700px;">
          //       <div class="container highlight-box p-4 p-md-5 rounded-3">
          //         <h3 class="h2 mb-3">Subscribe to Our Newsletter</h3>
          //         <p class="text-muted mb-4">
          //           Stay updated with the latest news, special offers, and upcoming events at Grand Hotel.
          //         </p>

          //         <form class="d-flex flex-column flex-sm-row align-items-stretch gap-2">
          //           <input type="email" class="form-control flex-grow-1" placeholder="Enter your email address" required>
          //           <button type="submit" class="btn btn-fill">
          //             Subscribe
          //           </button>
          //         </form>
          //       </div>
          //     </div>
          //   </section>
          // ';
    }
    
}


$jVars['module:blog-detail'] = $blog_detail;
$jVars['module:blog-recent-posts'] = $recent_posts;


?>