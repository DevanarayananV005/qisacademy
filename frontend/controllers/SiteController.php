<?php

namespace frontend\controllers;

use Yii;
use yii\base\InvalidArgumentException;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use common\components\SmsTrait;



/**
 * Site controller
 */
class SiteController extends Controller
{

use SmsTrait;
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'only' => ['logout', 'signup'],
                'rules' => [
                    [
                        'actions' => ['signup'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['logout', 'read-cookies', 'send-cookies'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'logout' => ['post'],
                    'faq-enquiry' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }
     /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionIndex()
    {
       
       
        $meta_tags = \common\models\MetaTags::findOne(1);
        \Yii::$app->view->registerMetaTag(['name' => 'keywords', 'content' => $meta_tags->meta_keyword]);
        \Yii::$app->view->registerMetaTag(['name' => 'description', 'content' => $meta_tags->meta_description]);
        $this->view->params['other_meta_tags'] = $meta_tags->other_meta_tags;
        $slider = \common\models\Slider::find()->where(['status' => '1'])->orderBy('sort_order')->all();
         $about = \common\models\About::find()->limit('1')->one();
         $project =  \common\models\ProjectsAndInternship::find()->limit('1')->one();
         $testimonials = \common\models\Testimonials::find()->where(['status' => '1'])->andWhere(['page_name' => 'home'])->orderBy('sort_order')->all();
         $faq = \common\models\Faq::find()->where(['status' => '1'])->orderBy('sort_order')->all();
         $subtitles = \common\models\SubTitles::find()->limit('1')->one();
         $cources = \common\models\Cources::find()->where(['status' => '1'])->orderBy(['sort_order' => SORT_ASC, 'id' => SORT_ASC])->all();
         $features = \common\models\Features::find()->all();
         $lilo = \common\models\Lilo::findOne(1);

        // Placement results: six different enabled students, in a new random order on every page load.
        $placedStudents = \common\models\Success::find()
            ->where(['status' => 1])
            ->orderBy(new \yii\db\Expression('RAND()'))
            ->limit(6)
            ->all();
        $placedCompanies = \common\models\Companies::find()
            ->where(['id' => \yii\helpers\ArrayHelper::getColumn($placedStudents, 'company_logo')])
            ->indexBy('id')
            ->all();

        // Hiring partners: active logos, split into the two marquee rows (1 = first row, 2 = second row, scrolls in reverse).
        $hiringPartnerRows = [1 => [], 2 => []];
        $hiringPartners = \common\models\HiringPartners::find()
            ->where(['status' => 1])
            ->orderBy(['sort_order' => SORT_ASC, 'id' => SORT_ASC])
            ->all();
        foreach ($hiringPartners as $hiringPartner) {
            $hiringPartnerRows[(int)$hiringPartner->marquee_row === 2 ? 2 : 1][] = $hiringPartner;
        }

        // Home page blog cards: the three latest enabled posts (status = 1), newest date first.
        $latestBlogs = \common\models\Blog::find()
            ->where(['status' => 1])
            ->orderBy(['date' => SORT_DESC, 'id' => SORT_DESC])
            ->limit(3)
            ->all();

        // "Tools For Training": active categories (the tabs) with their active tools; categories without active tools are left out.
        $toolTabs = [];
        $toolCategories = \common\models\TrainingToolsCategory::find()
            ->where(['status' => 1])
            ->orderBy(['sort_order' => SORT_ASC, 'id' => SORT_ASC])
            ->all();
        if ($toolCategories) {
            $toolsByCategory = [];
            $activeTools = \common\models\TrainingTools::find()
                ->where(['status' => 1, 'category_id' => \yii\helpers\ArrayHelper::getColumn($toolCategories, 'id')])
                ->orderBy(['sort_order' => SORT_ASC, 'id' => SORT_ASC])
                ->all();
            foreach ($activeTools as $activeTool) {
                $toolsByCategory[$activeTool->category_id][] = $activeTool;
            }
            foreach ($toolCategories as $toolCategory) {
                if (!empty($toolsByCategory[$toolCategory->id])) {
                    $toolTabs[] = ['category' => $toolCategory, 'tools' => $toolsByCategory[$toolCategory->id]];
                }
            }
        }

        // Testimonial reels (Reels tab): active reels in the order set in the admin panel.
        $testimonialReels = \common\models\InstagramReels::find()
            ->where(['status' => 1])
            ->orderBy(['sort_order' => SORT_ASC, 'id' => SORT_ASC])
            ->all();

        // Career journey slider: active chapters in the order set in the admin panel.
        $careerJourney = \common\models\CareerJourney::find()
            ->where(['status' => 1])
            ->orderBy(['sort_order' => SORT_ASC, 'id' => SORT_ASC])
            ->all();

        // "Why Choose QIS Academy?" cards: active cards in the order set in the admin panel.
        $whyChooseCards = \common\models\WhyChoose::find()
            ->where(['status' => 1])
            ->orderBy(['sort_order' => SORT_ASC, 'id' => SORT_ASC])
            ->all();

        // "Certificates You Earn" carousel: active certificates in the order set in the admin panel.
        $certificates = \common\models\Certificates::find()
            ->where(['status' => 1])
            ->orderBy(['sort_order' => SORT_ASC, 'id' => SORT_ASC])
            ->all();

        // "IT Training Centres Across Kerala": section texts, Google logo and the active centres.
        $trainingCentres = \common\models\TrainingCentres::find()
            ->where(['status' => 1])
            ->orderBy(['sort_order' => SORT_ASC, 'id' => SORT_ASC])
            ->all();

        return $this->render('index',[
            'meta_tags' => $meta_tags,
            'trainingCentres' => $trainingCentres,
            'trainingCentresSettings' => \common\models\TrainingCentresSettings::find()->orderBy('id')->one(),
            'hero' => \common\models\HeroSection::find()->orderBy('id')->one(),
            'placedStudents' => $placedStudents,
            'placedCompanies' => $placedCompanies,
            'hiringPartnerRows' => $hiringPartnerRows,
            'homeAbout' => \common\models\HomeAbout::find()->orderBy('id')->one(),
            'latestBlogs' => $latestBlogs,
            'toolTabs' => $toolTabs,
            'testimonialReels' => $testimonialReels,
            'careerJourney' => $careerJourney,
            'whyChooseCards' => $whyChooseCards,
            'certificates' => $certificates,
            'slider' => $slider,  
            'about' => $about,
            'project' => $project,
             'testimonials' => $testimonials,
             'faq' => $faq,
             'subtitle' => $subtitles,
             'cources' => $cources,
             'features' => $features,
             'lilo' => $lilo,
        ]);
    
    }

    
      public function actionAbout()
      {
          
          $meta_tags = \common\models\MetaTags::findOne(2);
          \Yii::$app->view->registerMetaTag(['name' => 'keywords', 'content' => $meta_tags->meta_keyword]);
          \Yii::$app->view->registerMetaTag(['name' => 'description', 'content' => $meta_tags->meta_description]);
          $this->view->params['other_meta_tags'] = $meta_tags->other_meta_tags;
          $banner = \common\models\BannerImages::find()->where(['id' => '1'])->limit('1')->one();
          $about = \common\models\About::find()->limit('1')->one();
          $spl = \common\models\SpecialiseIn::find()->where(['status' => '1'])->orderBy('sort_order')->all();
          $training = \common\models\TrainingMethodology::find()->all();
          $help = \common\models\WeHelpYou::find()->where(['status' => '1'])->orderBy('sort_order')->all();
          $features = \common\models\Features::find()->all();
          $info =\common\models\ContactInfo::find()->where(['id' => '1'])->limit('1')->one();
          return $this->render('about',[
            'meta_tags' => $meta_tags,
            'banner' => $banner,
            'about' => $about,
            'spl' => $spl,
            'training' => $training,
            'help' => $help,
            'features' => $features,
            'info' => $info,
            
            
        ]);
    }
    public function actionCourses()
    {
        
        $meta_tags = \common\models\MetaTags::findOne(3);
        \Yii::$app->view->registerMetaTag(['name' => 'keywords', 'content' => $meta_tags->meta_keyword]);
        \Yii::$app->view->registerMetaTag(['name' => 'description', 'content' => $meta_tags->meta_description]);
        $this->view->params['other_meta_tags'] = $meta_tags->other_meta_tags;
        $banner = \common\models\BannerImages::find()->where(['id' => '1'])->limit('1')->one();
        $courses = \common\models\Cources::find()->where(['status' => '1'])->orderBy('sort_order')->all();
        $studentsays = \common\models\Testimonials::find()->where(['status' => '1'])->andWhere(['page_name' => 'course'])->orderBy('sort_order')->all();
        $titles = \common\models\TitlesAndSubtitles::findOne(1);
         $benefits = \common\models\WhyQisAcademy::find()->where(['status' => '1'])->orderBy('sort_order')->all();
        return $this->render('courses', [
            'meta_tags' => $meta_tags,
            'banner' => $banner,
            'courses' => $courses,
            'studentsays' => $studentsays,
            'titles' => $titles,
            'benefits' => $benefits,
        ]);
    }
    public function actionCourseDetail($id)
    {
       
        $meta_tags = \common\models\MetaTags::findOne(3);
        
         $coursedetail = \common\models\Cources::find()->where(['canonical_name' => $id])->limit('1')->one();
        $fid = $coursedetail->id;
        $jobs = \common\models\Jobs::find()->where(['course' => $fid])->orderBy('sort_order')->all();
        $tools = \common\models\ToolsCovered::find()->where(['course' => $fid])->one();
        $learn = \common\models\WhatYouLearn::find()->where(['course' => $fid])->andWhere(['status'=>'1'])->orderBy('sort_order')->all();
        $benefits = \common\models\WhyQisAcademy::find()->where(['status' => '1'])->orderBy('sort_order')->all();
        $studentsays = \common\models\Testimonials::find()->where(['course' => $fid])->orderBy('sort_order')->all();
        $titles = \common\models\TitlesAndSubtitles::findOne(1);
        
        
        
        
        
        
        \Yii::$app->view->registerMetaTag(['name' => 'keywords', 'content' => $coursedetail->meta_keyword]);
        \Yii::$app->view->registerMetaTag(['name' => 'description', 'content' => $coursedetail->meta_description]);
        $this->view->params['other_meta_tags'] = $coursedetail->other_meta_tags;
       
        return $this->render('course-detail', [
            'meta_tags' => $meta_tags,
            'detail' => $coursedetail,
            'jobs' => $jobs,
            'tools' => $tools,
            'learn' => $learn,
            'benefits' => $benefits,
            'studentsays' => $studentsays,
            'titles' => $titles,

        ]);
    }
    public function actionProjectAndInternship()
    {
        $meta_tags = \common\models\MetaTags::findOne(5);
        \Yii::$app->view->registerMetaTag(['name' => 'keywords', 'content' => $meta_tags->meta_keyword]);
        \Yii::$app->view->registerMetaTag(['name' => 'description', 'content' => $meta_tags->meta_description]);
        $this->view->params['other_meta_tags'] = $meta_tags->other_meta_tags;
        $banner = \common\models\BannerImages::find()->where(['id' => '4'])->limit('1')->one();
        $expertise = \common\models\Expertise::find()->where(['status' => '1'])->orderBy('sort_order')->all();
        return $this->render('project-and-internship', [
            'meta_tags' => $meta_tags,
            'banner' => $banner,
            'expertise' => $expertise,
       
        ]);
    }
    public function actionPlacementSupport()
    {
        $meta_tags = \common\models\MetaTags::findOne(4);
        \Yii::$app->view->registerMetaTag(['name' => 'keywords', 'content' => $meta_tags->meta_keyword]);
        \Yii::$app->view->registerMetaTag(['name' => 'description', 'content' => $meta_tags->meta_description]);
        $this->view->params['other_meta_tags'] = $meta_tags->other_meta_tags;
        $banner = \common\models\BannerImages::find()->where(['id' => '2'])->limit('1')->one();
        $process = \common\models\PlacementProcess::find()->all();
        $success = \common\models\SuccessStories::findOne(1);
        $companies = \common\models\Companies::find()->where(['status' => '1'])->orderBy('sort_order')->all();
        $placedstudents = \common\models\Success::find()->where(['status' => '1'])->orderBy('sort_order')->all();
        $testimonials = \common\models\Testimonials::find()->where(['status' => '1'])->andWhere(['page_name' => 'placement'])->orderBy('sort_order')->all();
        $subtitles = \common\models\SubTitles::findOne(1);
        return $this->render('placement-support', [
            'meta_tags' => $meta_tags,
            'banner' => $banner,
            'process' => $process,
            'success' => $success,
            'companies' => $companies,
            'placedstudents' => $placedstudents,
            'testimonials' => $testimonials,
            'subtitles' => $subtitles,
        ]);
    }
   
    public function actionContact()
    {
       
        $meta_tags = \common\models\MetaTags::findOne(6);
        \Yii::$app->view->registerMetaTag(['name' => 'keywords', 'content' => $meta_tags->meta_keyword]);
        \Yii::$app->view->registerMetaTag(['name' => 'description', 'content' => $meta_tags->meta_description]);
        $this->view->params['other_meta_tags'] = $meta_tags->other_meta_tags;
        $contact_info = \common\models\ContactInfo::find()->where(['id' => '1'])->limit('1')->one();  
        $branches = \common\models\Branches::find()->where(['status' => '1'])->orderBy('sort_order')->all();     
        return $this->render('contact', [
            'meta_tags' => $meta_tags,
            'info' => $contact_info,
            'branches' => $branches,
        ]);
    }
    
    
     public function actionKochi()
    {
        $banner = \common\models\BannerImages::find()->where(['id' => 9])->one();
        $location = \common\models\Locations::find()->where(['id' => 1])->one();

        $testimonials = \common\models\Testimonials::find()
            ->where(['status' => 1])
            ->andWhere(['page_name' => 'home'])
            ->all(); // removed sort_order

        $courses = \common\models\LocationCourses::find()
            ->where(['location_id' => 1])
            ->orderBy(['sort_order' => SORT_ASC])
            ->all();

        // Fetch location-specific FAQs
        $faqs = \common\models\LocationFaqs::find()
            ->where(['location_id' => 1])
            ->all(); // removed sort_order
        $companies = \common\models\Companies::find()->where(['status' => '1'])->orderBy('sort_order')->all();
        return $this->render('kochi', [
            'banner' => $banner,
            'location' => $location,
            'testimonials' => $testimonials,
            'courses' => $courses,
            'faqs' => $faqs,
            'companies' => $companies,

        ]);
    }
    
    
    
    
     public function actionTrivandrum()
    {
        $banner = \common\models\BannerImages::find()->where(['id' => 10])->one();
        $location = \common\models\Locations::find()->where(['id' => 2])->one();

        $testimonials = \common\models\Testimonials::find()
            ->where(['status' => 1])
            ->andWhere(['page_name' => 'home'])
            ->all(); // removed sort_order

        $courses = \common\models\LocationCourses::find()
            ->where(['location_id' => 2])
            ->orderBy(['sort_order' => SORT_ASC])
            ->all();

        // Fetch location-specific FAQs
        $faqs = \common\models\LocationFaqs::find()
            ->where(['location_id' => 2])
            ->all(); // removed sort_order
        $companies = \common\models\Companies::find()->where(['status' => '1'])->orderBy('sort_order')->all();
        return $this->render('trivandrum', [
            'banner' => $banner,
            'location' => $location,
            'testimonials' => $testimonials,
            'courses' => $courses,
            'faqs' => $faqs,
            'companies' => $companies,

        ]);
    }
    
    
    
    
     public function actionKannur()
    {
        $banner = \common\models\BannerImages::find()->where(['id' => 11])->one();
        $location = \common\models\Locations::find()->where(['id' => 3])->one();

        $testimonials = \common\models\Testimonials::find()
            ->where(['status' => 1])
            ->andWhere(['page_name' => 'home'])
            ->all(); // removed sort_order

        $courses = \common\models\LocationCourses::find()
            ->where(['location_id' => 3])
            ->orderBy(['sort_order' => SORT_ASC])
            ->all();

        // Fetch location-specific FAQs
        $faqs = \common\models\LocationFaqs::find()
            ->where(['location_id' => 3])
            ->all(); // removed sort_order
        $companies = \common\models\Companies::find()->where(['status' => '1'])->orderBy('sort_order')->all();
        return $this->render('kannur', [
            'banner' => $banner,
            'location' => $location,
            'testimonials' => $testimonials,
            'courses' => $courses,
            'faqs' => $faqs,
            'companies' => $companies,

        ]);
    }
    
    
      public function actionCalicut()
    {
        $banner = \common\models\BannerImages::find()->where(['id' => 12])->one();
        $location = \common\models\Locations::find()->where(['id' => 4])->one();

        $testimonials = \common\models\Testimonials::find()
            ->where(['status' => 1])
            ->andWhere(['page_name' => 'home'])
            ->all(); // removed sort_order

        $courses = \common\models\LocationCourses::find()
            ->where(['location_id' => 4])
            ->orderBy(['sort_order' => SORT_ASC])
            ->all();

        // Fetch location-specific FAQs
        $faqs = \common\models\LocationFaqs::find()
            ->where(['location_id' => 4])
            ->all(); // removed sort_order
        $companies = \common\models\Companies::find()->where(['status' => '1'])->orderBy('sort_order')->all();
        return $this->render('calicut', [
            'banner' => $banner,
            'location' => $location,
            'testimonials' => $testimonials,
            'courses' => $courses,
            'faqs' => $faqs,
            'companies' => $companies,

        ]);
    }

   
    
    
    
    
    
    
    public function actionContactEnquiry() {
        if (yii::$app->request->isAjax) {
            $data = Yii::$app->request->post();
            $model                  = new \common\models\ContactEnquiry();
            $model->name            = $data['name'];
            $model->email           = $data['email'];
            $model->phone           = $data['phone'];
            $model->message         = $data['message']; 
                        $honeypot = $data['honeypot'];

	//check if the honeypot field is filled out. If not, send a mail.
	if( ! empty( $honeypot ) ){
		return; //you may add code here to echo an error etc.
	}else {
            if ( $model->validate()  && $model->save()) {
                $this->sendContactMail($model);
                return 1;
            } else {
                return 0;
            }
        }
        }
    }
    
    
    
    
//    public function actionBrochureEnquiry()
// {
//     Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

//     if (Yii::$app->request->isPost) {
//         $post = Yii::$app->request->post();
//         $otp = rand(100000, 999999);
//         $model = new \common\models\ContactEnquiry();
//         $model->name = $post['name'];
//         $model->email = $post['email'];
//         $model->phone = $post['phone'];
//         $model->otp = $otp;

//             $model->message = $post['message'] ?? 'Brochure enquiry : GCLID :'.$post['gclid-value'] ?? 'NA';

//         if ($model->validate() && $model->save()) {
//             // Send email after saving
//            $this->sendContactMail($model);
//            $this->sendSms("9497732834", $otp);
//             return ['success' => true,'action' => 'verify_otp'];
//         }

//         return ['success' => false, 'error' => $model->getErrors()];
//     }

//     return ['success' => false, 'error' => 'Invalid request'];
// }

public function actionBrochureEnquiry()
{
    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

    if (Yii::$app->request->isPost) {
        $post = Yii::$app->request->post();

        // Case 1: If OTP is provided in request → verify
        if (!empty($post['otp'])) {
            $phone = $post['phone'] ?? null;
            $otp   = $post['otp'];

            if (!$phone) {
                return ['success' => false, 'error' => 'Phone number required'];
            }

            // Find latest record by phone
            $model = \common\models\ContactEnquiry::find()
                ->where(['phone' => $phone])
                ->orderBy(['id' => SORT_DESC])
                ->one();

            if ($model && $model->otp == $otp) {
                return ['success' => true, 'action' => 'download'];
            }

            return ['success' => false, 'error' => 'Invalid OTP'];
        }

        // Case 2: If OTP not provided → create enquiry + generate OTP
        $otp = rand(100000, 999999);
        $model = new \common\models\ContactEnquiry();
        $model->name = $post['name'] ?? null;
        $model->email = $post['email'] ?? null;
        $model->phone = $post['phone'] ?? null;
        $model->otp = $otp;
        $model->message = $post['message'] ?? ('Brochure enquiry : GCLID : ' . ($post['gclid-value'] ?? 'NA'));

        if ($model->validate() && $model->save()) {
            // Send email + SMS after saving
            //$this->sendContactMail($model);
            $this->sendSms($model->phone, $otp);

            return ['success' => true, 'action' => 'verify'];
        }

        return ['success' => false, 'error' => $model->getErrors()];
    }

    return ['success' => false, 'error' => 'Invalid request'];
}


    /**
     * Saves a question sent through the FAQ form of the home page (AJAX, JSON answer).
     * Protected by the CSRF token, a honeypot field, Google reCAPTCHA v2 and a limit of 5 questions per IP and hour.
     */
    public function actionFaqEnquiry()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $post = Yii::$app->request->post();

        // Honeypot: real visitors never see or fill this field. Pretend success so bots learn nothing.
        if (!empty($post['website'])) {
            return ['success' => true];
        }

        $ip = Yii::$app->request->userIP;

        if (!$this->verifyRecaptcha(isset($post['g-recaptcha-response']) ? $post['g-recaptcha-response'] : '', $ip)) {
            return ['success' => false, 'message' => 'We could not verify that you are not a robot. Please reload the page and try again.'];
        }

        $recent = \common\models\FaqEnquiry::find()
            ->where(['ip_address' => $ip])
            ->andWhere(['>', 'DOC', date('Y-m-d H:i:s', time() - 3600)])
            ->count();
        if ($recent >= 5) {
            return ['success' => false, 'message' => 'Too many questions were sent from your network. Please try again later.'];
        }

        $model = new \common\models\FaqEnquiry();
        $model->name = isset($post['name']) ? (string)$post['name'] : '';
        $model->email = isset($post['email']) ? (string)$post['email'] : '';
        $model->phone = isset($post['phone']) ? (string)$post['phone'] : '';
        $model->question = isset($post['question']) ? (string)$post['question'] : '';
        $model->status = \common\models\FaqEnquiry::STATUS_NEW;
        $model->ip_address = $ip;
        $model->DOC = date('Y-m-d H:i:s');

        if ($model->validate() && $model->save(false)) {
            return ['success' => true, 'message' => 'Thank you! Your question has been received. Our team will get back to you soon.'];
        }

        return ['success' => false, 'message' => 'Please correct the highlighted fields.', 'errors' => $model->getErrors()];
    }

    /**
     * Verifies the reCAPTCHA v2 answer with Google. Without configured keys the check is skipped only in debug mode.
     * @return bool
     */
    protected function verifyRecaptcha($response, $ip)
    {
        $secret = isset(Yii::$app->params['recaptcha.secretKey']) ? trim((string)Yii::$app->params['recaptcha.secretKey']) : '';
        if ($secret === '') {
            if (YII_DEBUG) {
                return true;
            }
            Yii::error('FAQ form: params recaptcha.secretKey is not set, submissions are rejected.', __METHOD__);
            return false;
        }
        if ($response === '' || !is_string($response)) {
            return false;
        }

        $body = http_build_query(['secret' => $secret, 'response' => $response, 'remoteip' => $ip]);
        $result = false;
        if (function_exists('curl_init')) {
            $ch = curl_init('https://www.google.com/recaptcha/api/siteverify');
            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $body,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 8,
            ]);
            $result = curl_exec($ch);
            curl_close($ch);
        } else {
            $result = @file_get_contents('https://www.google.com/recaptcha/api/siteverify', false, stream_context_create([
                'http' => ['method' => 'POST', 'header' => 'Content-type: application/x-www-form-urlencoded', 'content' => $body, 'timeout' => 8],
            ]));
        }
        if (!$result) {
            Yii::error('FAQ form: reCAPTCHA verification request failed.', __METHOD__);
            return false;
        }
        $data = json_decode($result, true);
        // reCAPTCHA v3: the answer carries a score (0.0 bot - 1.0 human) and the action the token was requested for.
        return !empty($data['success'])
            && isset($data['action']) && $data['action'] === 'faq_enquiry'
            && isset($data['score']) && (float)$data['score'] >= 0.5;
    }

        public function actionThankYou()
    {
        return $this->render('thank-you');
    }
    
    
      public function actionCourseEnquiry()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();

            $model = new \common\models\ContactEnquiry();
            $model->name = $post['name'];
            $model->email = $post['email'];
            $model->phone = $post['phone'];

            $course = $post['course'] ?? 'NA';
            $gclid = trim($post['gclid-value'] ?? '');

            // Base message
            $message = "Course Enquiry for: $course";

            // Append GCLID only if available
            if (!empty($gclid)) {
                $message .= "\nGCLID: $gclid";
            }

            $model->message = $message;

           if ($model->validate() && $model->save()) {
             $this->sendContactMail($model);

            return ['success' => true];
        }

            return ['success' => false, 'error' => $model->getErrors()];
        }

        return ['success' => false, 'error' => 'Invalid request'];
    }


    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    /*
     * Contact Enquiry mail function
     */
    public function sendContactMail($model) {
        $message = Yii::$app->mailer->compose('enquiry-mail', ['model' => $model]) // a view rendering result becomes the message body here
                ->setFrom(['qisacademysmtp@gmail.com' => 'Enquiry From Qis Academy'])
                ->setTo([Yii::$app->params['adminEmail']])
               
                ->setSubject('Enquiry From QIS Academy');
        $message->send();
        
        return TRUE;
    }
    public function actionPrivacyPolicy()
    {
        $meta_tags = \common\models\MetaTags::findOne(8);
        \Yii::$app->view->registerMetaTag(['name' => 'keywords', 'content' => $meta_tags->meta_keyword]);
        \Yii::$app->view->registerMetaTag(['name' => 'description', 'content' => $meta_tags->meta_description]);
        $this->view->params['other_meta_tags'] = $meta_tags->other_meta_tags;    
        $banner = \common\models\BannerImages::find()->where(['id' => '6'])->limit('1')->one();
        $privacy = \common\models\PrivacyPolicy::findOne(1);
        return $this->render('privacy-policy', [
            'banner' => $banner,
            'privacy' => $privacy,
            'meta_tags' => $meta_tags,
        ]);
    }
    public function actionCareer()
    {
        $meta_tags = \common\models\MetaTags::findOne(7);
        \Yii::$app->view->registerMetaTag(['name' => 'keywords', 'content' => $meta_tags->meta_keyword]);
        \Yii::$app->view->registerMetaTag(['name' => 'description', 'content' => $meta_tags->meta_description]);
        $this->view->params['other_meta_tags'] = $meta_tags->other_meta_tags;    
        $banner = \common\models\BannerImages::find()->where(['id' => '7'])->limit('1')->one();
        $careers = \common\models\Careers::find()->where(['status' => '1'])->orderBy('sort_order')->all(); 
        return $this->render('career', [
            'banner' => $banner,
            'meta_tags' => $meta_tags,
             'careers' => $careers,
        ]);
    }
    public function actionApplyJob() {
       
        // $model                  = new \common\models\JobApplications();
        // if ($model->load(Yii::$app->request->post()) ) {
        //     $file = UploadedFile::getInstance($model, 'file');
        //     $model->file = $file->extension;
        //     if ($model->validate() && $model->save()) {
        //         // $this->Upload($file, $model);
        //         $this->sendJobMail($model);
        //         return 1;
        //             } else {
        //                 return 0;
        //             }

        // }
         $id = $_POST['id'];
         $meta_tags = \common\models\MetaTags::findOne(7);
        \Yii::$app->view->registerMetaTag(['name' => 'keywords', 'content' => $meta_tags->meta_keyword]);
        \Yii::$app->view->registerMetaTag(['name' => 'description', 'content' => $meta_tags->meta_description]);
        $this->view->params['other_meta_tags'] = $meta_tags->other_meta_tags;
        $banner = \common\models\BannerImages::find()->where(['id' => '7'])->limit('1')->one();
        $careers = \common\models\Careers::find()->where(['status' => '1'])->orderBy('sort_order')->all();
        $jb = \common\models\Careers::find()->where(['canonical_name' => $id])->one();
        $model  = new \common\models\JobApplications();
        if ($model->load(Yii::$app->request->post()) ) {
           
            $file = UploadedFile::getInstance($model, 'file');
            $model->file = $file->extension;
            $model->job_id = $jb->id;
            if ($model->validate() && $model->save()) {
                $this->Upload($file, $model);
                $this->sendJobMail($model);
                Yii::$app->session->setFlash('success', "You applied for the job successfully");
                return $this->render('career', [
                    'msg' => '1',
                    'banner' => $banner,
                    'meta_tags' => $meta_tags,
                    'careers' => $careers,
        ]);
            }
        }
    }
    public function Upload($file, $model) {
        $path = Yii::$app->basePath . '/../frontend/web/images/job-application';
        FileHelper::createDirectory($path, $mode = 0775, $recursive = true);
        if (!empty($file)) {
            $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
            $name = 'file' . $id;
            $file->saveAs($path . '/' . $name . '.' . $file->extension);
        }
       
        return TRUE;
    }
    public function sendJobMail($model) {
        $path = Yii::$app->basePath . '/../frontend/web/images/job-application';
        $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
        $name = 'file' . $id;
        $file = $model->file;
        $message = Yii::$app->mailer->compose('enquiry-job', ['model' => $model]) // a view rendering result becomes the message body here
                ->setFrom(['qisacademysmtp@gmail.com' => 'Enquiry From Qis Academy'])
                ->setTo([
                    Yii::$app->params['adminEmail']
                ])
                ->attach($path . '/' . $name . '.' . $file)
                ->setSubject('Enquiry From QIS Academy');
        $message->send();
        $message2 = Yii::$app->mailer->compose('reply-job', ['model' => $model]) // a view rendering result becomes the message body here
       ->setFrom(['qisacademysmtp@gmail.com' => 'Enquiry From Qis Academy'])
        ->setTo([
            $model->email
        ])
       
        
        ->setSubject('Enquiry From QIS Academy');
$message2->send();
        return TRUE;
    }

    public function actionBlog()
    {
        $meta_tags = \common\models\MetaTags::findOne(9);
        \Yii::$app->view->registerMetaTag(['name' => 'keywords', 'content' => $meta_tags->meta_keyword]);
        \Yii::$app->view->registerMetaTag(['name' => 'description', 'content' => $meta_tags->meta_description]);
        $this->view->params['other_meta_tags'] = $meta_tags->other_meta_tags;
        $banner = \common\models\BannerImages::find()->where(['id' => '8'])->limit('1')->one();  
        $blogs = \common\models\Blog::find()->where(['status' => '1'])->orderBy('date DESC')->all();
        return $this->render('blog', [
            'banner' => $banner,
            'meta_tags' => $meta_tags,
            'blogs' => $blogs,
             
        ]);
    }
    public function actionBlogDetail( $id)
    {
       
        $meta_tags = \common\models\MetaTags::findOne(9);
        
        
          
        $blogdetail = \common\models\Blog::find()->where(['canonical_name' => $id])->limit('1')->one();
        $blog = \common\models\Blog::find()->where(['status' => '1'])->limit('6')->andWhere(['!=', 'canonical_name', $id])->orderBy('date  DESC')->all();
        \Yii::$app->view->registerMetaTag(['name' => 'keywords', 'content' => $blogdetail->meta_keyword]);
        \Yii::$app->view->registerMetaTag(['name' => 'description', 'content' => $blogdetail->meta_description]);
        $this->view->params['other_meta_tags'] = $blogdetail->other_meta_tags;
      
        return $this->render('blog-detail', [
            'meta_tags' => $meta_tags,
           
            'blogdetail' => $blogdetail,
            'blog' => $blog,
        ]);
    }
     public function actionRegisterCourse()
    {
        if (yii::$app->request->isAjax) {
            $data = Yii::$app->request->post();
            $model                  = new \common\models\CourseRegistration();
            $model->course_id = $data['id'];
            $model->name            = $data['name'];
            $model->email           = $data['email'];
            $model->phone           = $data['phone'];  
            $honeypot = $data['honeypot'];

	//check if the honeypot field is filled out. If not, send a mail.
	if( ! empty( $honeypot ) ){
		return; //you may add code here to echo an error etc.
	}else {
            if ( $model->validate()  && $model->save()) {
                $this->sendRegisterMail($model);
                return 1;
            } else {
                return 0;
            }
	}
        }
       
    }
    public function sendRegisterMail($model) {
        $message = Yii::$app->mailer->compose('register-mail', ['model' => $model]) // a view rendering result becomes the message body here
                ->setFrom(['qisacademysmtp@gmail.com' => 'Enquiry From Qis Academy'])
                ->setTo([Yii::$app->params['adminEmail']])
                
                ->setSubject('Enquiry From QIS Academy');
        $message->send();
        $message2 = Yii::$app->mailer->compose('register-reply-mail', ['model' => $model]) // a view rendering result becomes the message body here
        ->setFrom([Yii::$app->params['adminEmail'] => 'Enquiry From QIS Academy'])
        ->setTo($model->email)
        ->setSubject('Enquiry From QIS Academy');
$message2->send();
        
        return TRUE;
    }
    
    /*action for display testimonial page*/
    
     public function actionTestimonials()
    {
       
        $meta_tags = \common\models\MetaTags::findOne(10);
        $testimonial_one = \common\models\VideoTestimonial::find()->where(['status'=>1])->orderBy('id  DESC')->one();
        $testimonials = \common\models\VideoTestimonial::find()->where(['status' => '1'])->andWhere(['!=', 'id', $testimonial_one->id])->orderBy([new \yii\db\Expression('sort_order IS NULL ASC, sort_order ASC')])->all();
        $searchModel = new \common\models\VideoTestimonialSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['!=', 'id', $testimonial_one->id]);
        $dataProvider->query->andWhere(['status' => 1]);
        $dataProvider->query->orderBy([new \yii\db\Expression('sort_order IS NULL ASC, sort_order ASC')]);
        \Yii::$app->view->registerMetaTag(['name' => 'keywords', 'content' => $meta_tags->meta_keyword]);
        \Yii::$app->view->registerMetaTag(['name' => 'description', 'content' => $meta_tags->meta_description]);
        $this->view->params['other_meta_tags'] = $meta_tags->other_meta_tags;
       
        if (isset($_GET['page'])) {
             $currentPage = intval($_GET['page']);
        } else {
        $currentPage = 0;
        }
        
        $dataProvider->pagination->pageSize = 5;  
        
        return $this->render('testimonial', [
                    'meta_tags' => $meta_tags,
                    'testimonial_one' => $testimonial_one,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'currentPage'=>$currentPage
                    
        ]);
    }
          /*
     * action for display error page
     */

public function actionError() {
    return $this->render('error', [
    ]);
}
   
    public function actionSendOtp()
    {
        $otp = rand(100000, 999999);
        $result = $this->sendSms("9497732834", $otp);

        if ($result) {
            return "OTP sent successfully!";
        }
        return "Failed to send OTP!";
    }
  }