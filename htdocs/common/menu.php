<?php $url = $_SERVER['REQUEST_URI'];
  $url = pathinfo($url, PATHINFO_FILENAME);
  $active = 'active';
?>

<div class="site-header-menu d-flex justify-content-between align-items-center">
   <div class="container-fluid">
      <div class="header-border"></div>
      <div class="row">
         <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
               <div class="site-branding">
                  <a href="/">
                     <img class="logo-img" alt="Times Square Tech" src="./images/logo1.png" />
                  </a>
               </div>
               <div class="site-navigation ml-auto">
                  <nav class="main-menu navbar-expand-xl navbar-light">
                     <div class="navbar-header">
                        <!-- Toggle Button --> 
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                           <i class="pbmit-base-icon-menu-1"></i>
                        </button>
                     </div>
                     <div class="collapse navbar-collapse clearfix" id="navbarSupportedContent">
                        <ul class="navigation clearfix">
                           <li class="<?php if($url === '/'){ echo $active; }?>"><a href="/">Home</a></li>
                           <li class="<?php if($url === 'about'){ echo $active; }?>"><a href="about.php">About Us</a></li>
                           <li class="dropdown <?php if($url === 'servicenow-consulting' || $url === 'human-resources-staffing-nyc' || $url === 'web-design-nyc' || $url === 'mobile-app-development-nyc' || $url === 'seo-services-nyc' || $url === 'website-maintenance-nyc' || $url === 'salesforce-nyc'){ echo $active; }?>">
                              <a href="#">Services</a>
                              <ul>
                                 <li class="<?php if($url === 'servicenow-consulting'){ echo $active; }?>"><a href="servicenow-consulting.php">ServiceNow Consulting</a></li>
                                 <li class="<?php if($url === 'human-resources-staffing-nyc'){ echo $active; }?>"><a href="human-resources-staffing-nyc.php">Human Resources Staffing</a></li>
                                 <li class="<?php if($url === 'web-design-nyc'){ echo $active; }?>"><a href="web-design-nyc.php">Web Design </a></li>
                                 <li class="<?php if($url === 'mobile-app-development-nyc'){ echo $active; }?>"><a href="mobile-app-development-nyc.php">Mobile App Development</a></li>
                                 <li class="<?php if($url === 'seo-services-nyc'){ echo $active; }?>"><a href="seo-services-nyc.php">SEO Services</a></li>
                                 <li class="<?php if($url === 'website-maintenance-nyc'){ echo $active; }?>"><a href="website-maintenance-nyc.php">Website Maintenance</a></li>
                                 <li class="<?php if($url === 'salesforce-nyc'){ echo $active; }?>"><a href="salesforce-nyc.php">Salesforce</a></li>
                              </ul>
                           </li>
                           <li class="<?php if($url === 'contact-us'){ echo $active; }?>"><a href="contact-us.php">Contact Us</a></li>
                        </ul>
                     </div>
                  </nav>
               </div> 
               <div class="pbmit-right-box">
                  <div class="d-flex align-items-center">
                     <div class="pbmit-header-button">
                        <a href="tel:+1-585-440-9293">
                           <i class="pbmit-base-icon-phone-call"></i> <span class="callusbtn">Call Us</span>
                        </a>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>