<?php
/* @var $this \yii\web\View */
/* @var $content string */

use backend\assets\AppAsset;
use yii\helpers\Html;

AppAsset::register($this);
$controler = Yii::$app->controller->id;
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
    <head>
        <meta charset="<?= Yii::$app->charset ?>">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="<?= Yii::$app->homeUrl; ?>img/favicon.png" rel="icon">
        <?php $this->registerCsrfMetaTags() ?>
        <title><?= Html::encode($this->title) ?></title>
        <script src="<?= Yii::$app->homeUrl; ?>js/jquery.min.js"></script>
        <script type="text/javascript">
            var homeUrl = '<?= Yii::$app->homeUrl; ?>';
        </script>
        <?php $this->head() ?>
        <?= Html::csrfMetaTags() ?>
    </head>
    <body class="skin-blue fixed sidebar-mini sidebar-mini-expand-featuree">
        <?php $this->beginBody() ?>

        <div class="wrapper">
            <header class="main-header">
                <!-- Logo -->
                <a href="<?= yii::$app->homeUrl; ?>" class="logo">
                    <span class="logo-mini">
                        <img src="<?= Yii::$app->homeUrl; ?>img/favicon.png" itemprop="image">
                    </span>
                    <span class="logo-lg">
                        <img src="<?= Yii::$app->homeUrl; ?>img/logo.png" itemprop="image">
                    </span>
                </a>
                <!-- Header Navbar: style can be found in header.less -->
                <nav class="navbar navbar-static-top">
                    <!-- Sidebar toggle button-->
                    <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </a>

                    <div class="navbar-custom-menu">
                        <ul class="nav navbar-nav">
                            <!-- User Account: style can be found in dropdown.less -->
                            <li class="dropdown user user-menu">
                                <?php
                                echo ''
                                . Html::beginForm(['/site/logout'], 'post', ['style' => '']) . '<a>'
                                . Html::submitButton(
                                        '<i class="fa fa-sign-out" aria-hidden="true"></i> Sign out', ['class' => 'signout-btn', 'style' => '']
                                ) . '</a>'
                                . Html::endForm()
                                . '';
                                ?>
                            </li>
                        </ul>
                    </div>
                </nav>
            </header>

            <!-- =============================================== -->

            <!-- Left side column. contains the sidebar -->
            <aside class="main-sidebar">
                <!-- sidebar: style can be found in sidebar.less -->
                <section class="sidebar">
                    <!-- sidebar menu: : style can be found in sidebar.less -->
                    <ul class="sidebar-menu" data-widget="tree">
                        <li class="treeview <?= $controler == 'user' ? 'active' : '' ?> menu-open">
                            <a href="">
                                <i class="fa fa-dashboard"></i>
                                <span>Administration</span>
                                <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                            </a>
                            <ul class="treeview-menu">
                           
                                <li class="<?= $controler == 'user' ? 'active' : '' ?>">
                                    <?= Html::a('<i class="fa fa-user"></i> <span>Admin Users</span>', ['/user/index'], ['class' => 'title']) ?>
                                </li>                                    </li>
                    </ul>
                    </li>
                    <li class="treeview <?= $controler == 'hero-section'  || $controler == 'hiring-partners'  || $controler == 'home-about'  || $controler == 'training-tools-category'  || $controler == 'training-tools'  || $controler == 'testimonial-reels'  || $controler == 'career-journey'  || $controler == 'why-choose'  || $controler == 'certificates'  || $controler == 'training-centres'  || $controler == 'training-centres-settings'  || $controler == 'slider-popup'  ||  $controler == 'projects-and-internship'  ||  $controler == 'lilo'   ||   $controler == 'sub-titles' ? 'active' : '' ?>">
                        <a href="">
                            <i class="fa fa-home"></i>
                            <span>Home Management</span>
                            <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                        </a>
                        <ul class="treeview-menu">
                            <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> Hero Section ', ['/hero-section/index'], ['class' => 'title']) ?>
                            </li>
                            <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> Hiring Partners ', ['/hiring-partners/index'], ['class' => 'title']) ?>
                            </li>
                            <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> Home About ', ['/home-about/index'], ['class' => 'title']) ?>
                            </li>
                            <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> Training Tools ', ['/training-tools-category/index'], ['class' => 'title']) ?>
                            </li>
                            <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> Testimonial Reels ', ['/testimonial-reels/index'], ['class' => 'title']) ?>
                            </li>
                            <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> Career Journey ', ['/career-journey/index'], ['class' => 'title']) ?>
                            </li>
                            <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> Why Choose Us ', ['/why-choose/index'], ['class' => 'title']) ?>
                            </li>
                            <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> Certificates ', ['/certificates/index'], ['class' => 'title']) ?>
                            </li>
                            <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> Training Centres ', ['/training-centres/index'], ['class' => 'title']) ?>
                            </li>
                            <!--<li>-->
                            <!--    <?= Html::a('<i class="fa fa-circle-o"></i> About Project and Internship ', ['/projects-and-internship/update?id=1'], ['class' => 'title']) ?>-->
                            <!--</li>-->
                              <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> Popup ', ['/slider-popup/index'], ['class' => 'title']) ?>
                            </li>
                            <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> LILO Contents', ['/lilo/update?id=1'], ['class' => 'title']) ?>
                            </li> 
                           
                            <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> Common Contents ', ['/sub-titles/update?id=1'], ['class' => 'title']) ?>
                            </li> 
                            
                            <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> Faq ', ['/faq/index'], ['class' => 'title']) ?>
                            </li> 
                            
                        </ul>
                    </li> 
                    <!--<li class="<?= $controler == 'sub-titles' ? 'active' : '' ?>">-->
                    <!--    <?= Html::a('<i class="fa fa-picture-o" aria-hidden="true"></i> <span>Subtitles and images</span>', ['/sub-titles/update?id=1'], ['class' => 'title']) ?>-->
                    <!--</li>-->
                    <li class="treeview <?= $controler == 'about' || $controler == 'we-help-you' || $controler == 'specialise-in' || $controler == 'training-methodology' || $controler == 'features'  ? 'active' : '' ?>">
                        <a href="">
                        <i class="fa fa-address-card" aria-hidden="true"></i>
                            <span>About Us</span>
                            <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                        </a>
                        <ul class="treeview-menu">
                            <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> About ', ['/about/update?id=1'], ['class' => 'title']) ?>
                            </li> 
                            <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> Features ', ['/features/index'], ['class' => 'title']) ?>
                            </li> 

                            <!--<li>-->
                            <!--    <?= Html::a('<i class="fa fa-circle-o"></i> Specialise In ', ['/specialise-in/index'], ['class' => 'title']) ?>-->
                            <!--</li> -->
                            <!--<li>-->
                            <!--    <?= Html::a('<i class="fa fa-circle-o"></i> We Help YOu ', ['/we-help-you/index'], ['class' => 'title']) ?>-->
                            <!--</li> -->
                            <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> Training Methodology ', ['/training-methodology/index'], ['class' => 'title']) ?>
                            </li> 
                           

                        </ul>
                    </li> 
                                        <li class="treeview <?= $controler == 'cources' || $controler == 'why-qis-academy' || $controler == 'what-you-learn' || $controler == 'course-registration' || $controler == 'student-says' || $controler == 'what-you-learn-points' || $controler == 'titles-and-subtitles' || $controler == 'tools-covered'  ? 'active' : '' ?>">
                        <a href="">
                        <i class="fa fa-graduation-cap" aria-hidden="true"></i>
                            <span>Courses</span>
                            <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                        </a>
                        <ul class="treeview-menu">
                            <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i>Courses ', ['/cources/index'], ['class' => 'title']) ?>
                            </li> 
                            <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> Titles and Subtitles', ['/titles-and-subtitles/update?id=1'], ['class' => 'title']) ?>
                            </li> 
                            <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> What You Learn Points', ['/what-you-learn-points/index'], ['class' => 'title']) ?>
                            </li>
                     
                             <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> Course Registrations', ['/course-registration/index'], ['class' => 'title']) ?>
                            </li> 
                             <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> Why QIS Academy', ['/why-qis-academy/index'], ['class' => 'title']) ?>
                            </li> 
                           

                        </ul>
                    </li>
                    <!--  <li class="<?= $controler == 'why-qis-academy' ? 'active' : '' ?>">-->
                    <!--    <?= Html::a('<i class="fa fa-plus-square" aria-hidden="true"></i> <span>Benefits of QIS Academy(Why QIS Academy)</span>', ['/why-qis-academy/index'], ['class' => 'title']) ?>-->
                    <!--</li>-->
                    <li class="treeview <?=  $controler == 'placement-process'   ? 'active' : '' ?>">
                        <a href="">
                        <i class="fa fa-briefcase" aria-hidden="true"></i>
                            <span>Placements Support</span>
                            <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                        </a>
                        <ul class="treeview-menu">
                            <!-- <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> Success Stories ', ['/success-stories/update?id=1'], ['class' => 'title']) ?>
                            </li>  -->

                          
                            <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> Placement Process ', ['/placement-process/index'], ['class' => 'title']) ?>
                            </li> 
                            <li class="treeview <?= $controler == 'success-stories'  || $controler == 'success'   ? 'active' : '' ?>">
                        <a href="">
                       <i class="fa fa-circle-o"></i>
                            <span>Success Stories</span>
                            <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                        </a>
                        <ul class="treeview-menu">
                            <li>
                                <?= Html::a('<i class="fa fa-hand-o-right" aria-hidden="true"></i>About Success Stories ', ['/success-stories/update?id=1'], ['class' => 'title']) ?>
                            </li>
                            <li>
                                <?= Html::a('<i class="fa fa-hand-o-right" aria-hidden="true"></i>Companies ', ['/companies/index'], ['class' => 'title']) ?>
                            </li>

                            <li>
                                <?= Html::a('<i class="fa fa-hand-o-right" aria-hidden="true"></i> Placed Students', ['/success/index'], ['class' => 'title']) ?>
                            </li> 
                         
                           
                           

                        </ul>
                    </li>
                            
                           

                        </ul>
                    </li>
                    <!--<li class="treeview <?= $controler == 'success-stories'  || $controler == 'success'   ? 'active' : '' ?>">-->
                    <!--    <a href="">-->
                    <!--    <i class="fa fa-trophy" aria-hidden="true"></i>-->
                    <!--        <span>Success Stories</span>-->
                    <!--        <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>-->
                    <!--    </a>-->
                    <!--    <ul class="treeview-menu">-->
                    <!--        <li>-->
                    <!--            <?= Html::a('<i class="fa fa-circle-o"></i>About Success Stories ', ['/success-stories/update?id=1'], ['class' => 'title']) ?>-->
                    <!--        </li>-->
                    <!--        <li>-->
                    <!--            <?= Html::a('<i class="fa fa-circle-o"></i>Companies ', ['/companies/index'], ['class' => 'title']) ?>-->
                    <!--        </li>-->

                    <!--        <li>-->
                    <!--            <?= Html::a('<i class="fa fa-circle-o"></i> Placed Students', ['/success/index'], ['class' => 'title']) ?>-->
                    <!--        </li> -->
                         
                           
                           

                    <!--    </ul>-->
                    <!--</li>-->
                     <li class="treeview <?= $controler == 'expertise' || $controler == 'projects-and-internship'   ? 'active' : '' ?>">
                        <a href="">
                       <i class="fa fa-certificate" aria-hidden="true"></i>
                            <span>Training & Internship</span>
                            <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                        </a>
                        <ul class="treeview-menu">
                              <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> Home page content', ['/projects-and-internship/update?id=1'], ['class' => 'title']) ?>
                            </li> 
                            <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i>Expertise ', ['/expertise/index'], ['class' => 'title']) ?>
                            </li> 
                          

                          
                           

                        </ul>
                    </li>
                    
                                 
                 
                    <!--<li class="<?= $controler == 'faq' ? 'active' : '' ?>">-->
                    <!--    <?= Html::a('<i class="fa fa-question-circle" aria-hidden="true"></i> <span>Faq</span>', ['/faq/index'], ['class' => 'title']) ?>-->
                    <!--</li>-->
                    <li class="<?= $controler == 'testimonials' ? 'active' : '' ?>">
                        <?= Html::a('<i class="fa fa-quote-left" aria-hidden="true"></i> <span>Testimonials</span>', ['/testimonials/index'], ['class' => 'title']) ?>
                    </li>
                   

                    <!-- <li class="<?= $controler == 'placement-process' ? 'active' : '' ?>">
                        <?= Html::a('<i class="fa fa-briefcase" aria-hidden="true"></i> <span>Placement Process</span>', ['/placement-process/index'], ['class' => 'title']) ?>
                    </li> -->

                    <li class="treeview <?= $controler == 'contact-info' || $controler == 'contact-enquiry' || $controler == 'faq-enquiry' || $controler == 'branches' || $controler == 'group-of-company' ? 'active' : '' ?>">
                        <a href="">
                        <i class="fa fa-phone-square" aria-hidden="true"></i>
                            <span>Contact Informations</span>
                            <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                        </a>
                        <ul class="treeview-menu">
                            <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> Contact Information ', ['/contact-info/update?id=1'], ['class' => 'title']) ?>
                            </li> 

                            <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> Contact Enquiries ', ['/contact-enquiry/index'], ['class' => 'title']) ?>
                            </li>
                            <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> FAQ Enquiries ', ['/faq-enquiry/index'], ['class' => 'title']) ?>
                            </li>
                            <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> Branches ', ['/branches/index'], ['class' => 'title']) ?>
                            </li> 
                           

                        </ul>
                    </li>
                    <!--  <li class="<?= $controler == 'expertise' ? 'active' : '' ?>">-->
                    <!--    <?= Html::a('<i class="fa fa-superpowers" aria-hidden="true"></i><span>Expertise</span>', ['/expertise/index'], ['class' => 'title']) ?>-->
                    <!--</li>-->

                   
                     <li class="treeview <?=  $controler == 'careers' || $controler == 'job-applications'   ? 'active' : '' ?>">
                        <a href="">
                        <i class="fa fa-briefcase" aria-hidden="true"></i>
                            <span>Careers</span>
                            <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                        </a>
                        <ul class="treeview-menu">
                            <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> Job List ', ['/careers/index'], ['class' => 'title']) ?>
                            </li> 

                          
                            <li>
                                <?= Html::a('<i class="fa fa-circle-o"></i> Job Applications ', ['/job-applications/index'], ['class' => 'title']) ?>
                            </li> 
                            
                           

                        </ul>
                    </li>
                  
                    <li class="<?= $controler == 'blog' ? 'active' : '' ?>">
                        <?= Html::a('<i class="fa fa-newspaper-o" aria-hidden="true"></i><span>Blog</span>', ['/blog/index'], ['class' => 'title']) ?>
                    </li>
                    <li class="<?= $controler == 'video-testimonial' ? 'active' : '' ?>">
                        <?= Html::a('<i class="fa fa-file-video-o" aria-hidden="true"></i><span>Video Testimonials</span>', ['/video-testimonial/index'], ['class' => 'title']) ?>
                    </li>
                    <li class="<?= $controler == 'privacy-policy' ? 'active' : '' ?>">
                        <?= Html::a('<i class="fa fa-user-secret" aria-hidden="true"></i> <span>Privacy Policy</span>', ['/privacy-policy/update?id=1'], ['class' => 'title']) ?>
                    </li>
                     <li class="<?= $controler == 'banner-images' ? 'active' : '' ?>">
                        <?= Html::a('<i class="fa fa-picture-o" aria-hidden="true"></i> <span>Banner Images</span>', ['/banner-images/index'], ['class' => 'title']) ?>
                    </li>
                    
                    
                    
                     <li class="treeview <?= in_array($controler, ['locations', 'location-courses', 'location-faqs']) ? 'active' : '' ?>">
                    <a href="#">
                        <i class="fa fa-map-marker" aria-hidden="true"></i>
                        <span>Locations</span>
                        <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                    </a>
                    <ul class="treeview-menu">
                        <li>
                            <?= Html::a('<i class="fa fa-circle-o"></i> Manage Locations', ['/locations/index'], ['class' => 'title']) ?>
                        </li>
                        <li>
                            <?= Html::a('<i class="fa fa-circle-o"></i> Manage Location Courses', ['/location-courses/index'], ['class' => 'title']) ?>
                        </li>
                        <li>
                            <?= Html::a('<i class="fa fa-circle-o"></i> Manage Location FAQs', ['/location-faqs/index'], ['class' => 'title']) ?>
                        </li>
                    </ul>
                </li>
                    
                    
                    
                    
                   
                    <li class="<?= $controler == 'meta-tags' ? 'active' : '' ?>">
                        <?= Html::a('<i class="fa fa-tag" aria-hidden="true"></i> <span>Meta Tags</span>', ['/meta-tags/index'], ['class' => 'title']) ?>
                    </li>
                   

                    </ul>
                </section>
                <!-- /.sidebar -->
            </aside>

            <!-- =============================================== -->
            <div class="content-wrapper">
                <!-- Main content -->
                <section class="content">
                    <?= \common\components\AlertMessageWidget::widget() ?>
                    <?= $content ?>
                </section>
            </div>
            <footer class="main-footer">
                <div class="pull-right hidden-xs">
                    <b>Version</b> 2.4.0
                </div>
                <strong>Copyright &copy; <?= date('Y') ?> <?= Yii::$app->params['project_name'] ?></strong> All Rights Reserved.
            </footer>
            <div class="control-sidebar-bg"></div>
        </div>
        <?php $this->endBody() ?>
    </body>
</html>
<?php $this->endPage() ?>
