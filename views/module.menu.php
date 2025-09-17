<?php
$result = '';

$menuRec = Menu::getMenuByParent(0, 1);

$current_url = $_SERVER["REQUEST_URI"];
$data = explode('/', $current_url);

if ($menuRec):
    $result .= '<ul>';
    foreach ($menuRec as $menuRow):
        $linkActive = $PlinkActive = '';
        $tot = strlen(SITE_FOLDER) + 2;
        $data = substr($_SERVER['REQUEST_URI'], $tot);

        if (!empty($data)):
            $linkActive = ($menuRow->linksrc == $data) ? "" : "";
            $parentInfo = Menu::find_by_linksrc($data);
            if ($parentInfo):
                $PlinkActive = ($menuRow->id == $parentInfo->parentOf) ? " " : "";
            endif;
        endif;

        $menusubRec = Menu::getMenuByParent($menuRow->id, 1);
        $subclass = ($menusubRec) ? 'sidebar-dropdown position-relative' : '';
        $classLink = !empty($menusubRec) ? '' : '';
        $chkchild = !empty($menusubRec) ? '<button class="border-0 position-absolute end-0 bg-transparent button-icon"></button>' : '';
        $drop1 = !empty($menusubRec) ? '' : '';
        $result .=  '<li class="'. $subclass .$linkActive . $PlinkActive.' ">';
        $result .= getMenuList($menuRow->name, $menuRow->linksrc, $menuRow->linktype, $linkActive . $PlinkActive . $classLink, $chkchild);
        /* Second Level Menu */
        if ($menusubRec):
            $result .= '<ul class="list-unstyled sidebar-submenu sub-menu">';
            foreach ($menusubRec as $menusubRow):
                $menusub2Rec = Menu::getMenuByParent($menusubRow->id, 1);
                $chkparent2 = (!empty($menusub2Rec)) ? '' : '';
                $drop2 = !empty($menusub2Rec) ? '' : '';
                $result .= '<li class="'.$drop2.'">';
                $result .= getMenuList($menusubRow->name, $menusubRow->linksrc, $menusubRow->linktype, '', $chkparent2);
                /* Third Level Menu */
                if ($menusub2Rec):
                    $result .= '<ul class="sub-menu">';
                    foreach ($menusub2Rec as $menusub2Row):
                        $menusub3Rec = Menu::getMenuByParent($menusub2Row->id, 1);
                        $chkparent3 = (!empty($menusub3Rec)) ? 1 : 0;
                        $drop3 = !empty($menusub3Rec) ? 'class="dropdown"' : '';
                        $result .= '<li id="menu-item-' . $menusub2Row->id . '" ' . $drop3 . '>';
                        $result .= getMenuList($menusub2Row->name, $menusub2Row->linksrc, $menusub2Row->linktype, '', $chkparent3);
                        /* Fourth Level Menu */
                        if ($menusub3Rec):
                            $result .= '<ul class="dropdown-menu">';
                            foreach ($menusub3Rec as $menusub3Row):
                                $menusub4Rec = Menu::getMenuByParent($menusub3Row->id, 1);
                                $chkparent4 = (!empty($menusub4Rec)) ? 1 : 0;
                                $result .= '<li id="menu-item-' . $menusub2Row->id . '">';
                                $result .= getMenuList($menusub3Row->name, $menusub3Row->linksrc, $menusub3Row->linktype, '', $chkparent4);
                                /* Fifth Level Menu */
                                if ($menusub4Rec):
                                    $result .= '<ul>';
                                    foreach ($menusub4Rec as $menusub4Row):
                                        $menusub5Rec = Menu::getMenuByParent($menusub4Row->id, 1);
                                        $chkparent5 = (!empty($menusub4Rec)) ? 1 : 0;
                                        $result .= '<li>' . getMenuList($menusub4Row->name, $menusub4Row->linksrc, $menusub4Row->linktype, $chkparent5) . '</li>';
                                    endforeach;
                                    $result .= '</ul>';
                                endif;
                                $result .= '</li>';
                            endforeach;
                            $result .= '</ul>';
                        endif;
                        $result .= '</li>';
                    endforeach;
                    $result .= '</ul>';
                endif;
                $result .= '</li>';
            endforeach;
            $result .= '</ul>';
        endif;
        $result .= '</li>';
    endforeach;
    $result .= '</ul>';
endif;

$jVars['module:res-menu'] = $result;






$result = '';

$menuRec = Menu::getMenuByParent(0, 1);

$current_url = $_SERVER["REQUEST_URI"];
$data = explode('/', $current_url);

if ($menuRec):
  
    // $result .= '<ul class="navbar-nav menu-navbar-nav">';
    // foreach ($menuRec as $menuRow):
    //     $linkActive = $PlinkActive = '';
    //     $tot = strlen(SITE_FOLDER) + 2;
    //     $data = substr($_SERVER['REQUEST_URI'], $tot);

    //     // Mark active menu item
    //     if (!empty($data)):
    //         $linkActive = ($menuRow->linksrc == $data) ? " active" : "";
    //         $parentInfo = Menu::find_by_linksrc($data);
    //         if ($parentInfo):
    //             $PlinkActive = ($menuRow->id == $parentInfo->parentOf) ? " active" : "";
    //         endif;
    //     endif;

    //     $menusubRec = Menu::getMenuByParent($menuRow->id, 1); // children
    //     $hasDropdown = !empty($menusubRec);

    //     // li classes
    //     $liClass = "nav-item";
    //     if ($hasDropdown) $liClass .= " dropdown";
    //     if ($linkActive || $PlinkActive) $liClass .= $linkActive . $PlinkActive;

    //     $result .= '<li class="'.$liClass.'">';

    //     // main link
    //     $aClass = "nav-link";
    //     $toggleAttr = '';
    //     if ($hasDropdown) {
    //         $aClass .= " dropdown-toggle";
    //         $toggleAttr = ' data-bs-toggle="dropdown" role="button" aria-expanded="false"';
    //     }
    //     $result .= '<a href="'.($menuRow->linktype == 0 ? BASE_URL.$menuRow->linksrc : $menuRow->linksrc).'" class="'.$aClass.'"'.$toggleAttr.'>'
    //                 .$menuRow->name.'</a>';

    //     // submenu
    //     if ($hasDropdown):
    //         $result .= '<ul class="dropdown-menu">';
    //         foreach ($menusubRec as $menusubRow):
    //             $result .= '<li>';
    //             $result .= '<a href="'.($menusubRow->linktype == 0 ? BASE_URL.$menusubRow->linksrc : $menusubRow->linksrc).'" class="dropdown-item">'
    //                         .$menusubRow->name.'</a>';
    //             $result .= '</li>';
    //             // pr($menusubRow);
    //         endforeach;
    //         $result .= '</ul>';
    //     endif;

    //     $result .= '</li>';
    // endforeach;
    // $result .= '</ul>';

    $result .= '<ul class="navbar-nav menu-navbar-nav">';
    foreach ($menuRec as $menuRow):
      
        $linkActive = $PlinkActive = '';
        $tot = strlen(SITE_FOLDER) + 2;
        $data = substr($_SERVER['REQUEST_URI'], $tot);

        if (!empty($data)):
            $linkActive = ($menuRow->linksrc == $data) ? " active" : "";
            
            $parentInfo = Menu::find_by_linksrc($data);
            if ($parentInfo):
                $PlinkActive = ($menuRow->id == $parentInfo->parentOf) ? " active" : "";
            endif;
            elseif ($data == '' && ($menuRow->linksrc == BASE_URL || $menuRow->linksrc == "home")):
                $linkActive = " active";
        endif;

        $menusubRec = Menu::getMenuByParent($menuRow->id, 1);
        $hasDropdown = !empty($menusubRec);

        // $liClass = "nav-item";  
        // // $liClass = "nav-item d-flex align-items-center";
        // if ($hasDropdown) $liClass .= " dropdown";
        // if ($linkActive || $PlinkActive) $liClass .= $linkActive . $PlinkActive;

        // $result .= '<li class="' . $liClass . '">';

        // // Main link
        // $result .= '<a href="' . ($menuRow->linktype == 0 ? BASE_URL . $menuRow->linksrc : $menuRow->linksrc) . '" class=" nav-link ">'
        //             . $menuRow->name .
        //           '</a>';

        // $liClass = "nav-item d-flex align-items-center";
        // if ($hasDropdown) $liClass .= " dropdown";
        // if ($linkActive || $PlinkActive) $liClass .= " active"; // Combined active class

        // $result .= '<li class="' . $liClass . '">';

        // // Main link - add active class if either direct match or parent match
        // $activeClass = ($linkActive || $PlinkActive) ? " active" : "";
        // $result .= '<a href="' . ($menuRow->linktype == 0 ? BASE_URL . $menuRow->linksrc : $menuRow->linksrc) .
        //             '" class="nav-link' . $activeClass . '">' . $menuRow->name . '</a>';

      $liClass = "nav-item d-flex align-items-center";
      if ($hasDropdown) $liClass .= " dropdown";
      // Removed active class from li element

      $result .= '<li class="' . $liClass . '">';

      // Main link - add active class if either direct match or parent match
      $activeClass = ($linkActive || $PlinkActive) ? " active" : "";
      $result .= '<a href="' . ($menuRow->linktype == 0 ? BASE_URL . $menuRow->linksrc : $menuRow->linksrc) .
                  '" class="nav-link' . $activeClass . '">' . $menuRow->name . '</a>';


      //   $liClass = "nav-item";  
      // if ($hasDropdown) $liClass .= " dropdown";  // keep dropdown class on li

      // $result .= '<li class="' . $liClass . '">';

      // // Main link with active class
      // $linkClass = "nav-link";
      // if ($linkActive || $PlinkActive) $linkClass .= $linkActive . $PlinkActive;

      // $result .= '<a href="' . ($menuRow->linktype == 0 ? BASE_URL . $menuRow->linksrc : $menuRow->linksrc) .
      //           '" class="' . $linkClass . '">' . $menuRow->name . '</a>';

        // Dropdown toggle (beside menu)
        if ($hasDropdown) {
            $result .= '
                <a href="#" class="nav-link dropdown-toggle-icon ps-1" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fa-solid fa-chevron-down"></i>
                </a>';
        }

        // Submenu
        if ($hasDropdown):
            $result .= '<ul class="dropdown-menu">';
            foreach ($menusubRec as $menusubRow):
                $result .= '<li>';
                $result .= '<a href="' . ($menusubRow->linktype == 0 ? BASE_URL . $menusubRow->linksrc : $menusubRow->linksrc) . '" class="dropdown-item">'
                            . $menusubRow->name . '</a>';
                $result .= '</li>';
            endforeach;
            $result .= '</ul>';
        endif;

        $result .= '</li>';
    endforeach;
    $result .= '</ul>';

   

endif;

$jVars['module:navbar-menu'] = $result;
// pr($result);


// Footer Menu List
$resfooter = '';
$FmenuRec = Menu::getMenuByParent(0, 2);
if ($FmenuRec):
    $resfooter .= '<h3>Quick Link</h3><ul>';

    foreach ($FmenuRec as $FmenuRow):
        $resfooter .= '<li>';
        $resfooter .= getMenuList($FmenuRow->name, $FmenuRow->linksrc, $FmenuRow->linktype, 'mad-text-link');
        $resfooter .= '</li>';
    endforeach;
    $resfooter .= '</ul>';
endif;




$result = '';

$menuRec = Menu::getMenuByParent(0, 2);

$current_url = $_SERVER["REQUEST_URI"];
$data = explode('/', $current_url);

if ($menuRec):
    $result .= '<ul class="list-unstyled">';
    foreach ($menuRec as $menuRow):
        $linkActive = $PlinkActive = '';
        $tot = strlen(SITE_FOLDER) + 2;
        $data = substr($_SERVER['REQUEST_URI'], $tot);

        if (!empty($data)):
            $linkActive = ($menuRow->linksrc == $data) ? "" : "";
            $parentInfo = Menu::find_by_linksrc($data);
            if ($parentInfo):
                $PlinkActive = ($menuRow->id == $parentInfo->parentOf) ? " " : "";
            endif;
        endif;

        $menusubRec = Menu::getMenuByParent($menuRow->id, 1);
        $subclass = ($menusubRec) ? ' submenu dropdown ' : '';
        $classLink = 'text-decoration-none';
        $chkchild = !empty($menusubRec) ? '1' : '';
        $drop1 = !empty($menusubRec) ? ' <i class=icon-down-open-mini></i>' : '';
        $result .= '<li>';
        $result .= getMenuFootList($menuRow->name, $menuRow->linksrc, $menuRow->linktype, $linkActive . $PlinkActive . $classLink, $chkchild);

        $result .= '</li>';
    endforeach;
    $result .= '</ul>';
endif;



$jVars['module:footer-menu'] = $result;

//menu for uc
$result_uc = '';

$menuRec_uc = Menu::getMenuByParent(0, 1,1);

$current_url = $_SERVER["REQUEST_URI"];
$data = explode('/', $current_url);

if ($menuRec_uc):
    $result_uc .= '<ul>';
    foreach ($menuRec_uc as $key => $menuRec_uc):
        $linkActive = $PlinkActive = '';
        $tot = strlen(SITE_FOLDER) + 2;
        $data = substr($_SERVER['REQUEST_URI'], $tot);

        if (!empty($data)):
            $linkActive = ($menuRec_uc->linksrc == $data) ? " " : "";
            $parentInfo = Menu::find_by_linksrc($data);
            if ($parentInfo):
                $PlinkActive = ($menuRec_uc->id == $parentInfo->parentOf) ? " " : "";
            endif;
        endif;

        $hrefId = '#mod-about';  

        if ($menuRec_uc->name == 'Our Location'):
            $hrefId = '#mod-map';
        elseif ($menuRec_uc->name == 'Career'):
            $hrefId = '#mod-career';
        endif;

        $locationStyle = '';
        if ($menuRec_uc->name == 'Our Location'):
            $locationStyle = ' style="border-right: 1px solid #dfc175; color: white;"';
        endif;

        
        $menusubRec = Menu::getMenuByParent($menuRec_uc->id, 1);
        $subclass = ($menusubRec) ? 'menu-item menu-item-has-children' : ' ';
        $classLink = !empty($menusubRec) ? '' : '';
        $chkchild = !empty($menusubRec) ? ' ' : '';
        $drop1 = !empty($menusubRec) ? ' <i class=icon-down-open-mini></i>' : '';
        $result_uc .=  '<li class="'. $subclass .$linkActive . $PlinkActive.' ' . $classLink . ' imgclass'.$key.'"'.$locationStyle .'">
        <style>
            .imgclass'.$key.' a::before {
                width: 28px;
                height: 28px;
                line-height: 28px;
                background-image: url('.IMAGE_PATH.'menu/' . $menuRec_uc->image . ') !important;
                left: 24px;
                background-size: contain;
            }
        </style>
        ';
        $result_uc .= getMenuList($menuRec_uc->name, $menuRec_uc->linksrc, $menuRec_uc->linksrc, $menuRec_uc->linktype, $linkActive . $PlinkActive . $classLink, $chkchild);
        /* Second Level Menu */
        if ($menusubRec):
            $result_uc .= '<ul class="sub-menu">';
            foreach ($menusubRec as $menusubRow):
                $menusub2Rec = Menu::getMenuByParent($menusubRow->id, 1);
                $chkparent2 = (!empty($menusub2Rec)) ? 1 : 0;
                $drop2 = !empty($menusub2Rec) ? 'menu-item' : 'menu-item';
                $result_uc .= '<li class="'.$drop2.'">';
                $result_uc .= getMenuList($menusubRow->name, $menusubRow->linksrc, $menusubRow->linktype, '', $chkparent2);
                /* Third Level Menu */
                if ($menusub2Rec):
                    $result_uc .= '<ul class="sub-menu">';
                    foreach ($menusub2Rec as $menusub2Row):
                        $menusub3Rec = Menu::getMenuByParent($menusub2Row->id, 1);
                        $chkparent3 = (!empty($menusub3Rec)) ? 1 : 0;
                        $drop3 = !empty($menusub3Rec) ? 'class="dropdown"' : '';
                        $result_uc .= '<li id="menu-item-' . $menusub2Row->id . '" ' . $drop3 . '>';
                        $result_uc .= getMenuList($menusub2Row->name, $menusub2Row->linksrc, $menusub2Row->linktype, '', $chkparent3);
                        /* Fourth Level Menu */
                        if ($menusub3Rec):
                            $result_uc .= '<ul class="dropdown-menu">';
                            foreach ($menusub3Rec as $menusub3Row):
                                $menusub4Rec = Menu::getMenuByParent($menusub3Row->id, 1);
                                $chkparent4 = (!empty($menusub4Rec)) ? 1 : 0;
                                $result_uc .= '<li id="menu-item-' . $menusub2Row->id . '">';
                                $result_uc .= getMenuList($menusub3Row->name, $menusub3Row->linksrc, $menusub3Row->linktype, '', $chkparent4);
                                /* Fifth Level Menu */
                                if ($menusub4Rec):
                                    $result_uc .= '<ul>';
                                    foreach ($menusub4Rec as $menusub4Row):
                                        $menusub5Rec = Menu::getMenuByParent($menusub4Row->id, 1);
                                        $chkparent5 = (!empty($menusub4Rec)) ? 1 : 0;
                                        $result_uc .= '<li>' . getMenuList($menusub4Row->name, $menusub4Row->linksrc, $menusub4Row->linktype, $chkparent5) . '</li>';
                                    endforeach;
                                    $result_uc .= '</ul>';
                                endif;
                                $result_uc .= '</li>';
                            endforeach;
                            $result_uc .= '</ul>';
                        endif;
                        $result_uc .= '</li>';
                    endforeach;
                    $result_uc .= '</ul>';
                endif;
                $result_uc .= '</li>';
            endforeach;
            $result_uc .= '</ul>';
        endif;
      
        
        $result_uc .= '</li>';
    endforeach;
    $result_uc .= '</ul>';
endif;

$jVars['module:res-menu-uc'] = $result_uc;

?>