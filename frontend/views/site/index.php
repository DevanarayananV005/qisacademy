<?php
/* @var $this yii\web\View */

use yii\helpers\Url;
use yii\helpers\Html;
use yii\helpers\HtmlPurifier;


$this->title = 'Best Software Training Institute in Kerala | QIS Academy';
if (isset($meta_tags->meta_title) && $meta_tags->meta_title != '') {
    $this->title = $meta_tags->meta_title;
} else {
    $this->title = 'Best Software Training Institute in Kerala | QIS Academy';
}

// Hero section: managed in the admin panel (Home Management > Hero Section). Defaults are used until one is added.
/* @var $hero common\models\HeroSection|null */
$hero = isset($hero) ? $hero : null;
$heroPill = $hero ? $hero->hero_pill : "Kerala's Most Trusted IT Training Institute";
$heroHeader = $hero ? $hero->hero_header : 'Kerala\'s <span class="text-red">No.1</span><br/>Software Training Institute';
// CKEditor wraps its content in <p>; remove a single wrapper so the heading keeps its own styling.
if (preg_match('~^\s*<p>(.*)</p>\s*$~s', $heroHeader, $heroMatch) && stripos($heroMatch[1], '<p') === false) {
    $heroHeader = $heroMatch[1];
}
$heroHeader = HtmlPurifier::process($heroHeader);
$heroDescription = $hero ? $hero->hero_description : 'Learn Python, Java, Data Science, Embedded Systems, and GenAI from industry experts - with real-time projects, internships, and placement support until you land your job.';
$heroImage = ($hero && $hero->frontendImageUrl()) ? $hero->frontendImageUrl() : Yii::$app->homeUrl . 'assets/images/home-banner.png';
// Home page About block: managed in the admin panel (Home Management > Home About).
// Defaults are used until a record exists; an Inactive record hides the whole section.
/* @var $homeAbout common\models\HomeAbout|null */
$homeAbout = isset($homeAbout) ? $homeAbout : null;
$aboutBadge = $homeAbout ? $homeAbout->badge : 'Who We Are';
$aboutTitle = $homeAbout ? $homeAbout->title : 'About';
$aboutHighlight = $homeAbout ? $homeAbout->title_highlight : 'QIS Academy';
$aboutButtonText = ($homeAbout && $homeAbout->button_text !== null && $homeAbout->button_text !== '') ? $homeAbout->button_text : 'See More';
$aboutButtonLink = ($homeAbout && $homeAbout->button_link !== null && $homeAbout->button_link !== '') ? $homeAbout->button_link : Url::toRoute(['site/about']);
$aboutBody = $homeAbout ? HtmlPurifier::process($homeAbout->description) : '';
// Use the uploaded image when its file exists, otherwise the original static image.
$aboutImage = Yii::$app->homeUrl . 'assets/images/about-us.webp';
if ($homeAbout && $homeAbout->imageFileName() && is_file(\common\models\HomeAbout::imageDir() . '/' . $homeAbout->imageFileName())) {
    $aboutImage = $homeAbout->frontendImageUrl();
}
// LILO block: managed in the admin panel (Home Management > LILO Contents). Defaults are used when no record exists.
/* @var $lilo common\models\Lilo|null */
$lilo = isset($lilo) ? $lilo : null;
$liloEyebrow = $lilo ? $lilo->main_title : 'Live Instructor Led Online Training (LILO)';
$liloHeading = $lilo ? $lilo->main_subtitle : 'Join Our LILO Sessions and Interact with Experts';
$liloItems = $lilo ? [
    [$lilo->title1, $lilo->subtitle1],
    [$lilo->title2, $lilo->subtitle2],
    [$lilo->title3, $lilo->subtitle3],
] : [
    ['Flexible Dates and Timings', 'Choose convenient session timings and dates that fit your personal learning schedule.'],
    ['Live Projects Handling', 'Work on real-world projects to acquire practical, hands-on, industry-level experience.'],
    ['Placement Assistance', '1700+ top tech companies are ready to help you find a suitable job.'],
];
$liloImageAlt = $lilo ? $lilo->main_image_alt : 'best software training institute with placement';
// Uploaded image when its file exists, otherwise the original static image.
$liloImage = Yii::$app->homeUrl . 'assets/images/main_imagec05Wdzk5dUZlSm0yOUY1ckdWT0Z1dz09.png';
if ($lilo && $lilo->main_image) {
    $liloImageFile = 'main_image' . Yii::$app->EncryptDecrypt->encrypt('encrypt', $lilo->id) . '.' . $lilo->main_image;
    if (is_file(Yii::getAlias('@webroot/images/lilo_images/') . $liloImageFile)) {
        $liloImage = Yii::$app->homeUrl . 'images/lilo_images/' . $liloImageFile;
    }
}
// Training & Internship block: managed in the admin panel (Projects And Internship). Defaults are used when no record exists.
/* @var $project common\models\ProjectsAndInternship|null */
$project = isset($project) ? $project : null;
$projectTitle = $project ? trim($project->title) : 'Training & Internship';
// The last word of the title is shown in red.
$projectTitleWords = preg_split('/\s+/u', $projectTitle, -1, PREG_SPLIT_NO_EMPTY);
$projectTitleHighlight = count($projectTitleWords) > 1 ? array_pop($projectTitleWords) : '';
$projectTitleMain = implode(' ', $projectTitleWords);
$projectDescription = $project ? $project->description : <<<'HTML'
<p>At QIS Academy, the training division of Quest Innovative Solutions (P) Ltd., a trusted IT company with over 25 years of industry expertise, we deliver training and internships that mirror real workplace scenarios.</p>
<p>Recognised as the <strong>best software training institute in Kerala</strong>, we focus on real-world assignments and projects that prepare learners for the demands of today's tech landscape.</p>
<div class="readmore" id="trainingMore"><div>
<p>From Full Stack Development and Embedded Systems to our industry-aligned <a href="https://www.qisacademy.com/course/advanced-diploma-in-data-science-ml-ai"><strong>Data Science course in Kerala</strong></a>, Artificial Intelligence, and Data Analytics, every program is designed for hands-on learning.</p>
<p>Students graduate not just with knowledge, but with the practical ability to perform from day one. You are groomed, prepared for interviews, and provided with continued placement guidance to help you start your career well.</p>
</div></div>
HTML;
// Text before the <div class="readmore"> block is always visible; the block's content is behind "Read more".
// Without such a block, the first two paragraphs are visible and the rest is behind "Read more".
if (preg_match('~^(.*?)<div[^>]*class="[^"]*\breadmore\b[^"]*"[^>]*>(.*)$~is', $projectDescription, $projectParts)) {
    $projectVisible = $projectParts[1];
    $projectHidden = preg_replace('~</?div[^>]*>~i', '', $projectParts[2]);
} else {
    $projectBlocks = preg_split('~(?<=</p>)~i', $projectDescription, -1, PREG_SPLIT_NO_EMPTY);
    $projectVisible = implode('', array_slice($projectBlocks, 0, 2));
    $projectHidden = implode('', array_slice($projectBlocks, 2));
}
// HTMLPurifier also closes any tag left open in the saved text.
$projectVisible = HtmlPurifier::process($projectVisible);
$projectHidden = trim(HtmlPurifier::process($projectHidden));
$projectImageAlt = ($project && $project->image_alt) ? $project->image_alt : ($project ? $project->title : 'QIS Academy Training and Internship');
// Uploaded image when its file exists, otherwise the original static image.
$projectImage = Yii::$app->homeUrl . 'assets/images/imagec05Wdzk5dUZlSm0yOUY1ckdWT0Z1dz09.png';
if ($project && $project->image) {
    $projectImageFile = 'image' . Yii::$app->EncryptDecrypt->encrypt('encrypt', $project->id) . '.' . $project->image;
    if (is_file(Yii::getAlias('@webroot/images/about-pro-and-internship/') . $projectImageFile)) {
        $projectImage = Yii::$app->homeUrl . 'images/about-pro-and-internship/' . $projectImageFile;
    }
}
// Career journey slider: managed in the admin panel (Home Management > Career Journey).
// A chapter without an uploaded image is shown without a picture until one is uploaded.
/* @var $careerJourney common\models\CareerJourney[]|null */
$careerJourney = isset($careerJourney) ? $careerJourney : [];
$journeyChapters = [];
foreach ($careerJourney as $journeyIndex => $journeyRecord) {
    $journeyImage = null;
    if ($journeyRecord->imageFileName() && is_file(\common\models\CareerJourney::imageDir() . '/' . $journeyRecord->imageFileName())) {
        $journeyImage = $journeyRecord->frontendImageUrl();
    } elseif (is_file(Yii::getAlias('@webroot/assets/images/') . 'career-journey-' . ($journeyIndex + 1) . '.webp')) {
        $journeyImage = Yii::$app->homeUrl . 'assets/images/career-journey-' . ($journeyIndex + 1) . '.webp';
    }
    $journeyChapters[] = [
        'title' => $journeyRecord->title,
        'description' => $journeyRecord->description,
        'micro' => (string)$journeyRecord->micro_text,
        'image' => $journeyImage,
        'alt' => $journeyRecord->image_alt ?: $journeyRecord->title,
    ];
}
$journeyTotalPad = str_pad(count($journeyChapters), 2, '0', STR_PAD_LEFT);
$faq = isset($faq) ? $faq : [];
// Certificates carousel: managed in the admin panel (Home Management > Certificates).
// Only certificates whose image file exists are shown.
/* @var $certificates common\models\Certificates[]|null */
$certList = array_values(array_filter(isset($certificates) ? $certificates : [], function ($certRecord) {
    return $certRecord->hasImageFile();
}));
// Course cards: the active courses managed in Courses (admin panel), in sort order.
// The card fields (category, badges, modules text) are under "Home page course card" in the course form.
/* @var $cources common\models\Cources[]|null */
$courseCards = isset($cources) ? $cources : [];
?>
<main id="main" class="qis-home">
<!-- ============ HERO ============ -->
<section class="hero" id="MainSlider">
<div class="container hero__grid">
<div class="hero__copy">
<p class="eyebrow eyebrow--pill"><?= Html::encode($heroPill) ?></p>
<h1 class="hero__title"><?= $heroHeader ?></h1>
<p class="hero__lead"><?= Html::encode($heroDescription) ?></p>
<div class="hero__actions">
<a class="btn btn--dark" href="<?= Url::toRoute(['site/courses']) ?>">Courses</a>
<a class="btn btn--outline" href="<?= Url::toRoute(['site/contact']) ?>">Enquire Now</a>
</div>
</div>
<div class="hero__media">
<img
    decoding="async"
    alt="Students learning at QIS Academy Kerala"
    fetchpriority="high"
    height="560"
    src="<?= Html::encode($heroImage) ?>"
    width="620"
/></div>
</div>
<!-- Animated Decorative Elements -->
<div class="hero__decor">
<div class="decor-circle decor-circle--1"></div>
<div class="decor-circle decor-circle--2"></div>
<div class="decor-circle decor-circle--3"></div>
<div class="decor-shape decor-shape--1">
<svg height="100" viewbox="0 0 100 100" width="100">
<polygon fill="none" points="50,5 90,35 75,85 25,85 10,35" stroke="currentColor" stroke-width="2"></polygon>
</svg>
</div>
<div class="decor-shape decor-shape--2">
<svg height="80" viewbox="0 0 80 80" width="80">
<rect fill="none" height="60" rx="8" stroke="currentColor" stroke-width="2" width="60" x="10" y="10"></rect>
</svg>
</div>
<div class="decor-shape decor-shape--3">
<svg height="60" viewbox="0 0 60 60" width="60">
<circle cx="30" cy="30" fill="none" r="25" stroke="currentColor" stroke-dasharray="10 5" stroke-width="2"></circle>
</svg>
</div>
</div>
</section>
<!-- ============ STATS ============ -->
<section aria-label="QIS Academy in numbers" class="stats section--dark" id="qisTrustStats">
<div class="container">
<div class="stats__wrapper">
<div class="stats__hero">
<p class="stats__label">OUR LEGACY</p>
<div class="stats__hero-number">
<span data-count="25">25</span><span class="stats__plus">+</span>
</div>
<h2 class="stats__hero-title">Years of Industry<br/>Experience</h2>
<p class="stats__hero-desc">Guiding thousands of learners towards successful careers in IT for over two decades.</p>
</div>
<div class="stats__grid">
<div class="stats__item">
<div class="stats__number"><span data-count="12000">12,000</span><span class="stats__plus">+</span></div>
<p class="stats__text">Placements</p>
</div>
<div class="stats__item">
<div class="stats__number"><span data-count="4.9" data-decimals="1">4.9</span> <span class="stats__star">★</span></div>
<p class="stats__text">Google Rating</p>
</div>
<div class="stats__item">
<div class="stats__number"><span data-count="2100">2,100</span><span class="stats__plus">+</span></div>
<p class="stats__text">Hiring Partners</p>
</div>
<div class="stats__item">
<div class="stats__number"><span data-count="54000">54,000</span><span class="stats__plus">+</span></div>
<p class="stats__text">Careers Built</p>
</div>
</div>
</div>
</div>
</section>
<!-- ============ PLACEMENT RESULTS ============ -->
<section class="section" id="placementResults">
<div class="container">
<header class="section__head">
<p class="eyebrow">Placements</p>
<h2>Proven Placement Results from QIS Academy Students</h2>
</header>
<div class="placed-wrapper">
<div class="placed-grid"><?php foreach ($placedStudents as $student) {
    $company = isset($placedCompanies[$student->company_logo]) ? $placedCompanies[$student->company_logo] : null;
    $studentPhoto = Yii::$app->homeUrl . 'images/placed-students/image' . Yii::$app->EncryptDecrypt->encrypt('encrypt', $student->id) . '.' . $student->image;
?>
<article class="placed"><img decoding="async" alt="<?= Html::encode($student->image_alt ?: $student->name) ?>" class="placed__avatar" height="72" loading="lazy" src="<?= Html::encode($studentPhoto) ?>" width="72"/><div class="placed__body"><h3><?= Html::encode($student->name) ?></h3><p><?= Html::encode($student->post) ?></p></div><?php if ($company) { ?><div class="placed__co"><span>Placed at</span><img decoding="async" alt="<?= Html::encode($company->company_name) ?> logo" height="32" loading="lazy" src="<?= Html::encode(Yii::$app->homeUrl . 'images/company/logo' . Yii::$app->EncryptDecrypt->encrypt('encrypt', $company->id) . '.' . $company->logo) ?>" width="96"/></div><?php } ?></article>
<?php } ?></div>
<div class="placed-dots" id="placedDots"></div>
</div>
<div class="section__cta"><a class="btn btn--outline" href="<?= Url::toRoute(['site/placement-support']) ?>">Show More</a></div>
</div>
</section>
<!-- ============ HIRING PARTNERS ============ -->
<section class="section section--tight partners" id="hiringPartners">
<div class="container">
<header class="section__head section__head--center">
<h2>Our Hiring Partners</h2>
<p>Trusted by 2100+ IT companies across India and abroad.</p>
</header>
</div>
<?php foreach ([1 => 'marquee', 2 => 'marquee marquee--reverse'] as $partnerRow => $marqueeClass) {
    if (empty($hiringPartnerRows[$partnerRow])) { continue; } ?>
<div class="<?= $marqueeClass ?>"><ul class="marquee__track"><?php
    // The list is printed twice (second copy hidden from screen readers) so the marquee loops without a gap.
    foreach ([false, true] as $isCopy) {
        foreach ($hiringPartnerRows[$partnerRow] as $partner) {
            $partnerLogo = $partner->frontendLogoUrl();
            if (!$partnerLogo) { continue; } ?>
<li<?= $isCopy ? ' aria-hidden="true"' : '' ?>><img decoding="async" alt="<?= $isCopy ? '' : Html::encode($partner->logo_alt ?: $partner->name) ?>" height="56" loading="lazy" src="<?= Html::encode($partnerLogo) ?>" width="140"/></li>
<?php }
    } ?></ul></div>
<?php } ?></section>
<!-- ============ ABOUT ============ -->
<?php if (!$homeAbout || $homeAbout->status) { ?>
<section class="section about" id="aboutUs">
<div class="container about__grid">
<div class="about__left">
<header class="about__head reveal">
<p class="eyebrow"><?= Html::encode($aboutBadge) ?></p>
<h2><?= Html::encode($aboutTitle) ?> <span class="text-red"><?= Html::encode($aboutHighlight) ?></span></h2>
<a class="btn btn--dark" href="<?= Html::encode($aboutButtonLink) ?>"><?= Html::encode($aboutButtonText) ?></a>
</header>
<div class="about__media reveal">
<img decoding="async" alt="QIS Academy - Best Software Training Institute in Kerala" height="450" loading="lazy" src="<?= Html::encode($aboutImage) ?>" width="420"/>
</div>
</div>
<div class="about__body reveal">
<?php if ($homeAbout) { echo $aboutBody; } else { ?>
<p>QIS Academy is the training division of <strong>Quest Innovative Solutions (P) Ltd.</strong>, an ISO 9001:2015 certified IT company operating since 2001 with over <strong>25+ years of industry experience</strong>. <em class="hl">AI-integrated, job-oriented courses in Full Stack Development</em> (Python, Java, Dotnet), Embedded and Automotive Systems, Full Stack Data Science, Data Analytics &amp; Business Intelligence GenAI, AI Engineering and Multi-Modal Agentic AI, helping students build skills that align with current industry requirements.</p>
<p><em class="hl">Courses are assignment- and project-based</em>, led by active industry professionals, covering 300–400 hours of hands-on training. Both online and offline batches are available across four centres — Kochi, Trivandrum, Calicut, and Kannur.</p>
<p>Beyond training, QIS Academy provides interview preparation, resume support, and lifetime placement assistance through a network of <strong>2100+ hiring partners</strong>. Students from IT and non-IT backgrounds, freshers, career switchers, and working professionals have all built careers through the academy.</p>
<?php } ?>
</div>
</div>
</section>
<?php } ?>
<!-- ============ TESTIMONIALS ============ -->
<section class="section section--soft" id="testimonial">
<div class="container">
<header class="section__head section__head--split">
<div>
<p class="eyebrow">Testimonials</p>
<h2>Our Testimonials</h2>
<p>What our students say about training and placements at QIS Academy.</p>
</div>
<div aria-label="Testimonial type" class="segmented" role="tablist">
<button aria-controls="tsReviews" aria-selected="true" class="segmented__btn is-active" id="tsTab1" role="tab">Google Reviews</button>
<button aria-controls="tsReels" aria-selected="false" class="segmented__btn" id="tsTab2" role="tab">Reels</button>
</div>
</header>
<div aria-labelledby="tsTab1" class="ts-panel" id="tsReviews" role="tabpanel">
<div class="sk-ww-google-reviews" data-embed-id="25733388"></div><script src="https://widgets.sociablekit.com/google-reviews/widget.js" defer></script></div>
<div aria-labelledby="tsTab2" class="ts-panel" hidden="" id="tsReels" role="tabpanel">
<div class="scroller">
<button aria-label="Previous reels" class="scroller__btn scroller__btn--prev" type="button">←</button>
<ul class="scroller__track reels"><?php foreach ($testimonialReels as $reelIndex => $testimonialReel) { ?><li><iframe allowfullscreen="" data-src="<?= Html::encode($testimonialReel->reel_url) ?>" loading="lazy" title="QIS Academy Instagram reel <?= $reelIndex + 1 ?>"></iframe></li><?php } ?></ul>
<button aria-label="Next reels" class="scroller__btn scroller__btn--next" type="button">→</button>
</div>
</div>
</div>
</section>
<!-- ============ TOOLS ============ -->
<?php if (!empty($toolTabs)) { ?>
<section class="section section--dark tools" id="toolsTraining">
<div class="qis-container">
<header class="section__head section__head--center">
<p class="eyebrow">Tech Stack</p>
<h2>Tools For Training</h2>
<p>Industry-standard tools, frameworks and platforms used across every QIS Academy program.</p>
</header>
<div aria-label="Program" class="tabs" role="tablist"><?php foreach ($toolTabs as $tabIndex => $toolTab) { ?><button aria-controls="tools-<?= $tabIndex ?>" aria-selected="<?= $tabIndex === 0 ? 'true' : 'false' ?>" class="qis-tab<?= $tabIndex === 0 ? ' is-active' : '' ?>" id="tooltab-<?= $tabIndex ?>" role="tab"><?= Html::encode($toolTab['category']->name) ?></button><?php } ?></div>
<?php foreach ($toolTabs as $tabIndex => $toolTab) { ?>
<div aria-labelledby="tooltab-<?= $tabIndex ?>" class="tools__panel<?= $tabIndex === 0 ? ' is-active' : '' ?>" id="tools-<?= $tabIndex ?>" role="tabpanel"<?= $tabIndex === 0 ? '' : ' hidden=""' ?>>
<div class="tools-marquee"><ul class="tools-marquee__track"><?php
    // The list is printed twice (second copy hidden from screen readers) so the marquee loops without a gap.
    foreach ([false, true] as $isCopy) {
        foreach ($toolTab['tools'] as $tool) {
            $toolImageName = $tool->imageFileName();
            $hasToolImage = $toolImageName && is_file(\common\models\TrainingTools::imageDir() . '/' . $toolImageName); ?>
<li<?= $isCopy ? ' aria-hidden="true"' : '' ?>><?php if ($hasToolImage) { ?><img decoding="async" alt="<?= $isCopy ? '' : Html::encode($tool->name) ?>" loading="lazy" src="<?= Html::encode($tool->frontendImageUrl()) ?>"/><?php } else { ?><span class="tools-marquee__name"><?= Html::encode($tool->name) ?></span><?php } ?></li>
<?php }
    } ?></ul></div>
</div>
<?php } ?>
</div>
</section>
<?php } ?>
<!-- ============ COURSES ============ -->
<?php if (!empty($courseCards)) { ?>
<section class="section" id="courses">
<div class="container">
<header class="section__head section__head--split">
<div>
<p class="eyebrow">
     Programs
    </p>
<h2>
     AI Integrated Job-Oriented Courses in Kerala
    </h2>
<p>
     Industry-aligned courses with practical learning, GenAI integration and placement support.
    </p>
</div>
</header>
<div aria-label="Course filters" class="filters" role="group">
<button aria-pressed="true" class="filter is-active" data-filter="all">
    All Courses
   </button>
<button aria-pressed="false" class="filter" data-filter="trending">
    Trending
   </button>
<button aria-pressed="false" class="filter" data-filter="latest">
    Latest
   </button>
<button aria-pressed="false" class="filter" data-filter="full-stack">
    Full Stack
   </button>
<button aria-pressed="false" class="filter" data-filter="ai-data">
    AI &amp; Data
   </button>
<button aria-pressed="false" class="filter" data-filter="embedded">
    Embedded
   </button>
</div>
<div class="course-grid">
<?php foreach ($courseCards as $course) {
    $courseTitleParts = $course->getHomeTitleParts();
    $courseFullTitle = trim(($courseTitleParts[0] !== '' ? $courseTitleParts[0] . ' ' : '') . $courseTitleParts[1]);
    $courseUrl = Url::toRoute(['site/course-detail', 'id' => $course->canonical_name]);
    $courseTopics = $course->getHomeTopics();
    $courseCats = trim((string)$course->home_category . ($course->is_trending ? ' trending' : '') . ($course->is_new ? ' latest' : ''));
    $courseImageFile = $course->image ? 'image' . Yii::$app->EncryptDecrypt->encrypt('encrypt', $course->id) . '.' . $course->image : null;
    $courseImagePath = $courseImageFile ? Yii::getAlias('@webroot/images/cources/') . $courseImageFile : null;
    // ?v=<file time>: a replaced image keeps its file name, so the changing time makes browsers load the new one.
    $courseImage = ($courseImagePath && is_file($courseImagePath)) ? Yii::$app->homeUrl . 'images/cources/' . $courseImageFile . '?v=' . filemtime($courseImagePath) : null;
    $courseFacts = $course->duration . ' Hrs';
    $courseMeta = (string)$course->home_modules_text;
    $categoryLabels = \common\models\Cources::homeCategoryLabels();
?>
<article aria-expanded="false" aria-label="<?= Html::encode($courseFullTitle) ?> â€” show curriculum details" class="course reveal<?= $course->is_new ? ' course--new' : '' ?>" data-cat="<?= Html::encode($courseCats) ?>" tabindex="0"><div class="course__media"><?php if ($courseImage) { ?><img decoding="async" alt="<?= Html::encode($course->image_alt ?: $courseFullTitle) ?>" height="250" loading="lazy" src="<?= Html::encode($courseImage) ?>" width="400"/><?php } ?><?php if ($course->is_new) { ?><span class="qis-badge badge--red">New Course</span><?php } elseif ($course->is_trending) { ?><span class="qis-badge badge--red">Trending</span><?php } ?><?php if (isset($categoryLabels[$course->home_category])) { ?><span class="qis-badge badge--tag"><?= Html::encode($categoryLabels[$course->home_category]) ?></span><?php } ?></div><div class="course__body"><h3><?php if ($courseTitleParts[0] !== '') { ?><small><?= Html::encode($courseTitleParts[0]) ?></small><?php } ?><?= Html::encode($courseTitleParts[1]) ?></h3><div class="course__facts"><span><svg aria-hidden="true" fill="none" height="16" stroke="currentColor" stroke-width="2" viewbox="0 0 24 24" width="16"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l4 2"></path></svg><?= Html::encode($courseFacts) ?></span><?php if ($courseMeta !== '') { ?><span class="course__separator"></span><span><svg aria-hidden="true" fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewbox="0 0 24 24" width="16"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" x2="8" y1="13" y2="13"></line><line x1="16" x2="8" y1="17" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg><?= Html::encode($courseMeta) ?></span><?php } ?></div><div class="course__availability"><svg aria-hidden="true" fill="none" height="15" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" viewbox="0 0 24 24" width="15" xmlns="http://www.w3.org/2000/svg"><rect height="16" rx="2" width="18" x="3" y="5"></rect><path d="M16 3v4M8 3v4M3 10h18"></path><path d="m9 16 2 2 4-4"></path></svg><span>Online, Offline &amp; Evening Classes Available</span></div><span class="course__placement">Placement Support</span><a aria-label="Explore <?= Html::encode($courseFullTitle) ?>" class="course__link" href="<?= Html::encode($courseUrl) ?>">Explore course</a></div><div aria-hidden="true" class="course__overlay"><div class="course__overlay-top"><span class="course__overlay-kicker">WHAT YOU WILL LEARN</span><button aria-label="Close course details" class="course__overlay-close" type="button">Ã—</button></div><h4 class="course__overlay-title"><?= Html::encode($courseFullTitle) ?></h4><?php if ($courseTopics) { ?><ul class="course__overlay-topics"><?php foreach ($courseTopics as $courseTopic) { ?><li><?= Html::encode($courseTopic) ?></li><?php } ?></ul><?php } ?><div class="course__overlay-foot"><span><?= Html::encode($courseFacts . ($courseMeta !== '' ? ' Â· ' . $courseMeta : '')) ?></span><a class="course__overlay-link" href="<?= Html::encode($courseUrl) ?>">Explore course â†’</a></div></div></article>
<?php } ?>
</div>
</div>
</section>
<?php } ?>
<!-- ============ CAREER JOURNEY · IMMERSIVE SCROLL ============ -->
<!-- Compact responsive journey; chapter switching and scroll navigation retained. -->
<?php if (!empty($journeyChapters)) { ?>
<section aria-labelledby="qj-title" class="journey section--soft" id="careerPaths">
<div class="journey__sticky">
<div class="container journey__shell">
<header class="journey__heading"><div><p class="eyebrow">How it works · The QIS experience</p><h2 id="qj-title">Your Career Journey <br><span class="text-red">With Us</span></h2><p>Six meaningful chapters. One confident future.</p></div></header>
<div aria-label="Chapters of your career journey" class="journey__stage">
<?php foreach ($journeyChapters as $journeyIndex => $journeyChapter) { $journeyNo = str_pad($journeyIndex + 1, 2, '0', STR_PAD_LEFT); ?>
<article aria-hidden="<?= $journeyIndex === 0 ? 'false' : 'true' ?>" class="journey__slide<?= $journeyIndex === 0 ? ' is-active' : '' ?>" data-stage="<?= $journeyIndex ?>" id="journey-stage-<?= $journeyIndex + 1 ?>"><div class="journey__copy"><span class="journey__kicker">CHAPTER <?= $journeyNo ?> / <?= $journeyTotalPad ?></span><h3><?= Html::encode($journeyChapter['title']) ?></h3><p><?= Html::encode($journeyChapter['description']) ?></p><?php if ($journeyChapter['micro'] !== '') { ?><div class="journey__micro"><span class="journey__micro-line"></span><?= Html::encode($journeyChapter['micro']) ?></div><?php } ?></div><div class="journey__visual"><?php if ($journeyChapter['image']) { ?><img decoding="async" alt="<?= Html::encode($journeyChapter['alt']) ?>" height="440" loading="lazy" src="<?= Html::encode($journeyChapter['image']) ?>" width="640"/><?php } ?><span class="journey__visual-index"><?= $journeyNo ?><small>/ <?= $journeyTotalPad ?></small></span></div></article>
<?php } ?>
</div>
<footer class="journey__footer"><div aria-label="Career journey chapters" class="journey__nav"><?php foreach ($journeyChapters as $journeyIndex => $journeyChapter) { ?><button aria-label="Show chapter <?= $journeyIndex + 1 ?>: <?= Html::encode($journeyChapter['title']) ?>" aria-pressed="<?= $journeyIndex === 0 ? 'true' : 'false' ?>" class="journey__dot<?= $journeyIndex === 0 ? ' is-active' : '' ?>" data-go="<?= $journeyIndex ?>" type="button"><span><?= str_pad($journeyIndex + 1, 2, '0', STR_PAD_LEFT) ?></span></button><?php } ?></div><div class="journey__controls"><span class="journey__count"><strong id="journeyCurrent">01</strong> / <?= $journeyTotalPad ?></span><button aria-label="Previous chapter" class="journey__arrow" id="journeyPrev" type="button">←</button><button aria-label="Next chapter" class="journey__arrow" id="journeyNext" type="button">→</button><button aria-label="Pause automatic chapters" class="journey__arrow" id="journeyPause" type="button">Ⅱ</button></div></footer>
<div aria-hidden="true" class="journey__progress"><span id="journeyProgress"></span></div>
</div>
</div>
</section>
<?php } ?>
<!-- ============ WHY CHOOSE ============ -->
<?php if (!empty($whyChooseCards)) { ?>
<section class="section section--dark why" id="whyChoose">
<div class="container">
<header class="why__head reveal">
<p class="eyebrow">Why Choose</p>
<h2>Why Choose <span class="text-red">QIS Academy?</span></h2>
<p>More than a training institute — we are your career growth partner.</p>
</header>
<div class="why__grid-new">
<?php foreach ($whyChooseCards as $whyCard) { ?>
<div class="why__card reveal"><div class="why__card-content"><h3><?= Html::encode($whyCard->title) ?></h3><?php if ((string)$whyCard->description !== '') { ?><p><?= Html::encode($whyCard->description) ?></p><?php } ?></div></div>
<?php } ?>
</div>
</div>
</section>
<?php } ?>
<!-- ============ TRAINING & INTERNSHIP ============ -->
<section class="section" id="projects">
<div class="container split">
<div class="split__copy reveal">
<p class="eyebrow">Learn <b>&bull;</b> Build <b>&bull;</b> Get Hired</p>
<h2><?= Html::encode($projectTitleMain) ?><?php if ($projectTitleHighlight !== '') { ?> <span class="text-red"><?= Html::encode($projectTitleHighlight) ?></span><?php } ?></h2>
<?= $projectVisible ?>
<?php if ($projectHidden !== '') { ?>
<div class="readmore" id="trainingMore"><div><?= $projectHidden ?></div></div>
<?php } ?>
<div class="split__actions">
<?php if ($projectHidden !== '') { ?><button aria-expanded="false" class="link-arrow link-arrow--btn" data-readmore="trainingMore" type="button">Read more</button><?php } ?>
<a class="btn btn--dark" href="<?= Url::toRoute(['site/project-and-internship']) ?>">Explore Training Programs</a>
</div>
</div>
<div class="split__media reveal"><img decoding="async" alt="<?= Html::encode($projectImageAlt) ?>" height="520" loading="lazy" src="<?= Html::encode($projectImage) ?>" width="560"/></div>
</div>
</section>
<!-- ============ CERTIFICATES ============ -->
<?php if (!empty($certList)) { ?>
<section class="section section--soft" id="certificates">
<div class="container">
<header class="section__head section__head--center">
<p class="eyebrow">Certification</p>
<h2>Certificates You Earn</h2>
<p>Industry-recognised certificates issued to QIS Academy students after successful course completion.</p>
</header>
<div class="certs-wrapper">
<button aria-label="Previous certificate" class="cert-arrow cert-arrow--prev" id="certPrevBtn" type="button">
<svg fill="none" height="24" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewbox="0 0 24 24" width="24">
<polyline points="15 18 9 12 15 6"></polyline>
</svg>
</button>
<div class="certs-carousel">
<ul class="certs-track"><?php foreach ($certList as $certItem) { $certUrl = $certItem->frontendImageUrl(); ?><li><button class="cert" data-full="<?= Html::encode($certUrl) ?>" type="button"><img decoding="async" alt="<?= Html::encode($certItem->image_alt ?: $certItem->title) ?>" height="255" loading="lazy" src="<?= Html::encode($certUrl) ?>" width="360"/><span><?= Html::encode($certItem->title) ?></span></button></li><?php } ?></ul>
</div>
<button aria-label="Next certificate" class="cert-arrow cert-arrow--next" id="certNextBtn" type="button">
<svg fill="none" height="24" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewbox="0 0 24 24" width="24">
<polyline points="9 18 15 12 9 6"></polyline>
</svg>
</button>
<div class="cert-dots" id="certDots"></div>
</div>
</div>
</section>
<?php } ?>
<!-- ============ LILO ============ -->
<section class="section section--dark lilo" id="liveInstructor">
<div class="container split">
<div class="split__copy reveal">
<p class="eyebrow"><?= Html::encode($liloEyebrow) ?></p>
<h2><?= Html::encode($liloHeading) ?></h2>
<ul class="lilo__list">
<?php foreach ($liloItems as $liloIndex => $liloItem) { ?>
<li><span aria-hidden="true" class="lilo__ico"><?= str_pad($liloIndex + 1, 2, '0', STR_PAD_LEFT) ?></span><div><h3><?= Html::encode($liloItem[0]) ?></h3><p><?= Html::encode($liloItem[1]) ?></p></div></li>
<?php } ?>
</ul>
</div>
<div class="split__media reveal"><img decoding="async" alt="<?= Html::encode($liloImageAlt) ?>" height="480" loading="lazy" src="<?= Html::encode($liloImage) ?>" width="560"/></div>
</div>
</section>
<!-- ============ BLOG ============ -->
<section class="section" id="blogItems">
<div class="container">
<header class="section__head section__head--split">
<div>
<p class="eyebrow">Blog</p>
<h2>Guides and Resources for IT Career Starters in Kerala</h2>
<p>Our blog covers IT career advice, course comparisons, placement stories, and tech updates — written for students planning their next step.</p>
</div>

<a class="btn btn--outline" href="<?= Url::toRoute(['site/blog']) ?>">
    View All Articles
    <span style="margin-left: 8px; font-size: 18px; display: inline-block; line-height: 1;">&rarr;</span>
</a>

</header>

<div class="post-grid">
<?php foreach ($latestBlogs as $blogPost) {
    $blogUrl = Url::toRoute(['site/blog-detail', 'id' => $blogPost->canonical_name]);
    $blogImage = Yii::$app->homeUrl . 'images/blog/image' . Yii::$app->EncryptDecrypt->encrypt('encrypt', $blogPost->id) . '.' . $blogPost->image;
    $blogExcerpt = trim(html_entity_decode(strip_tags($blogPost->description), ENT_QUOTES, 'UTF-8'));
    $blogExcerpt = preg_replace('/\s+/u', ' ', $blogExcerpt);
?>
<article class="post reveal"><a href="<?= Html::encode($blogUrl) ?>"><div class="post__media"><img alt="<?= Html::encode($blogPost->image_alt ?: $blogPost->title) ?>" height="320" loading="lazy" src="<?= Html::encode($blogImage) ?>" width="500"/></div><p class="post__date">Posted On <time datetime="<?= Html::encode($blogPost->date) ?>"><?= Html::encode(date('d-m-Y', strtotime($blogPost->date))) ?></time></p><h3 title="<?= Html::encode($blogPost->title) ?>"><?= Html::encode(\yii\helpers\StringHelper::truncate($blogPost->title, 40, '...')) ?></h3><p><?= Html::encode(\yii\helpers\StringHelper::truncate($blogExcerpt, 200, '...')) ?></p><span class="link-arrow">Learn More</span></a></article>
<?php } ?>
</div>
</section>
<!-- ============ CENTRES ============ -->
<?php
$tcSettings = !empty($trainingCentresSettings) ? $trainingCentresSettings : new \common\models\TrainingCentresSettings([
    'eyebrow' => 'Locations',
    'title' => 'IT Training Centres Across Kerala',
    'description' => '',
]);
$tcData = [];
foreach (!empty($trainingCentres) ? $trainingCentres : [] as $tcCentre) {
    $tcPhotos = [];
    for ($tcN = 1; $tcN <= 3; $tcN++) {
        $tcUrl = $tcCentre->frontendPhotoUrl($tcN);
        if ($tcUrl) {
            $tcPhotos[] = $tcUrl;
        }
    }
    $tcData[$tcCentre->centre_key] = [
        'name' => $tcCentre->name,
        'coords' => $tcCentre->coords,
        'zoom' => (int)$tcCentre->zoom ?: 14,
        'photos' => $tcPhotos,
        'rating' => $tcCentre->rating !== null && $tcCentre->rating !== '' ? (float)$tcCentre->rating : 0,
        'address' => $tcCentre->address,
        'addressLink' => $tcCentre->address_link ?: ('https://www.google.com/maps/search/?api=1&query=' . rawurlencode($tcCentre->coords)),
        'phone' => (string)$tcCentre->phone,
    ];
}
?>
<?php if ($tcData) { ?>
<script>window.QIS_CENTRES = <?= \yii\helpers\Json::htmlEncode($tcData) ?>;</script>
<section class="section section--soft" id="trainingCentres">
<div class="container">
<header class="section__head">
<p class="eyebrow"><?= Html::encode($tcSettings->eyebrow) ?></p>
<h2><?= Html::encode($tcSettings->title) ?></h2>
<?php if (trim((string)$tcSettings->description) !== '') { ?>
<p><?= Html::encode($tcSettings->description) ?></p>
<?php } ?>
</header>
<div class="centres">
<div class="centres__map">
<!-- Kerala Interactive Map -->
<div class="kerala-map-wrapper" id="keralaMapContainer">
<p class="map-instruction">Click on a highlighted district or pin to view training centre details</p>
<div id="keralaMapSvg">
<svg aria-label="Interactive map of Kerala showing QIS Academy training centre locations" id="keralaMap" role="group" viewbox="-115 38 754 903" xmlns="http://www.w3.org/2000/svg">
<defs>
<filter height="220%" id="pinShadow" width="220%" x="-60%" y="-60%">
<fedropshadow dx="0" dy="2" flood-color="#000" flood-opacity=".35" stddeviation="2"></fedropshadow>
</filter>
</defs>
<!-- Map shapes are rotated 14deg so Kerala runs top-left to bottom-right (shorter map).
                   Labels and pins sit OUTSIDE this group so text stays upright. -->
<g id="mapShapes" transform="rotate(-14 281.0 500.0)">
<!-- Kerala districts (14). Districts with .has-centre are clickable. -->
<g id="districts">
<path class="district" d="M429.8 545.3l-.9 .3-1.2-.2-2.2-2.4-.4-.1-1 .6-.6-.1-.6 .6 0 1.2-.3 .3-1.2-.2-1.5 .5-1.5-.3-1.4-1-.4 0-1 1.6-1.1-.1-1.4-.4-1.2 .1-.6-.5 0-.5 .4-.7-.2-.8 1.3-.3 1.3-1.6 .1-.7-.3-.5-1.6 .1-.6-.2-.8-.8-3.4-.6-.6 .1-1.9-.9-2-.1-1.2 .4-.7 .6-.3 1.2-1.7 .2-1.8-.3-.6-.8-1-.2-2.1-1.4-.3-.8-.5-.5-.9-1.2-.9 .7 0 .7-.6 .6-.6-.8-1.1-.5-1 .1-.2 .4-1.1 0-.7 .9-.7-.1-.1-.6 .4-.4-.7-.3-.6 .8-.6-.2-.7-1.2-.1-.9-.6-.3-1.3-1.7-.6-.3 .1-1-.7-.7 .3-.6-.4-.5-.4-1.1-1.3-.8 0-.6-1-1.3-.6-1.1-.7-.3-1.7 .1-.8-.2-.6 .2-.7-.2-.7 .4-.6 0-.5 .3-.5-.6 0-.8 .2-.7-1-.5-3.5-.5-.9-2.4-1.1-.7-.4-1-2.1-1.1-2-.3-.9-1-.6-.3-1.3 .3-.8-.3-.5-1.5-1.4 .2-1.4-.4-.1-.8-.4-.4 0-.8-1.1-.5 .2-.8-1.8-1.2 .1-.6-1.6-1.9-.3-.5-2.1-.2-.3-.6 0-1-.6-.1-.9-.7-.2-.8 .7-2.4 .7-1.2 0-.7-.6 .3-.8-.6-.4 0 0-1-.2-.5-.7-.2-.1-1.2-1-.2-.1-1.4-1.5 .1-1-.4-.2-.8-1.1-1.6-.3-1 .4-.3 .4-1 1 1.1 .8 .5 .4-1.2-.3-.4-.1-.8 1.9-.2 .3-.7 1-.9-.3-1.6-.3-.3 0-1.1-1-.4-.2 .6-.5-.8 .5-.7 0-1.1 .4-.3 .5-.9-.5-.7 .8-.5 1.9-.1 .3-.4 0-.9 .8-.8 .5-.8 .6-.1 .9 .5 .5-1-.1-.8 .2-1.3-.4-.9-.4-1.5-.7-1.1-.9-1.1 .9-.6 1.5-.6 .4 .4 .7-.2 1.1-1.6 .3-1.6 .5-.6-.4-.5 .7-.4 .2-.5 2.2-1.2 .3-.9-1.8-1.3-.7 0 .6-.6 .5-1.3-1.2-.8-1.3 .2-2.6 .2-1.3 .3-1.3-.3-.9 0-2.7 .4-1.3-.1-1.2 .1-1.2 .6-1.3 0-.7-.5-1-3.2-.9-.9-1.2 0-2.2 .5-.9 .5-.7 1.1-.6 2.1-.5 1-1 .1-2.1-1.1-.8-.2-.8 .1-1.1 .7-.6 .1-1.6-.3-1.8-.8-2-.5-1.2-.2-1-.4-.7 0-1.5 .7-2.4-.4-1 .2-.9 .6-1.7 .8-.8-.2-.8-.4-.2-.5 .1-1.1 .4-.6-.1-1.4-.5-1.2-.5-.5-1.3 0-.9 .2-.5 0-1.2-1.6-1-.5-1.9 1-1.2-.1-1.7-.9-1.9-.1 .1 .6 .7 .7 .6-.2 0 .4 .7 .2 1.7 1.4-.4 1.4-.2 2.2-.6-.2-1 .4-.2-.2-.8 1 .1 .6-.8 .8-.3 .6-.7 .6-.4 .6 .1 .7-.6 .3-.3 .9-.5 .2-.2 .9-.3 .3-.1 .9-1.4 .5-.3 .8-.6 .2-.5-1-.4-1.5-.6 .6 .1 .5-.6-.2-1.5-1.3-1.9 .1-.7-.6-.6 1.3-.7 .3 0 .4-.8 .2-.1 .4-4.9-3.3-.6-.1-.4-.5-1.1 .3-1.1-.2-.5 .4-.3-.3-1.2-.1-.5-.4-.9-.1-.1-.2 0-1.5-.4-.1-.6-1.1-.5 0-1.7 .7-1.3-.5-.4-.6 .3-1.4-.4-.4-1.2-.4 .3-1.7-.2-1.4 .2-3 .2-.5 .2-2.3 1.3-.2 .1-.7-1.6-1.1-.4 .4-.4-.4-.6-.8 .4-.8-.1-.7-.9-.3-1.2-1.1 .8-1 .7-.2-.4-.9 .6-.6 .6-.8 .5-1.7 1-.6 1.9 .6 1.3 1.3 2 .4 1-.3 .6 .1 1.1-.2 1.9 .1 .9-.3 1.2-.6 .6-.8-.1-2.5 .2-.6-.3-1.5 .4-.8 1.7 1.2 .3-.6 .1-1.7 .2-.9 .4-.2 2.9 .8 .3-.6-.2-1 .1-2.3 .6-.2 .8 .4 1.5 1.2 1.2 0 .4-.3 1.3-2 .2-1.7 .6-.9 1.5-.5 .6 0 .3 1.5 .4 .4 .6-.1 1.1-.8 1.2 0 .2 .2-.6 1.7 .6 .7 .8 .2 1.5-.3 .9 .2 .4-.2 .2-1 1-1.2 0-.7 .8-.7 .4 .5 .1 1 .7 .7 .4 1 .9 1.1 .6 1.6 .6 .4 2.4-.3 1.6 .4 .5-.4 .8-1.9 .8-.9 .9-1.8 .2-1.1 .5-.4 .9 .2 1.3-.4 .9 .6 .6 0 1.4-.7 .5-.6 1 .3 .3 .6 .7 .7 .6 .3 1.5-.4 1.1 .1 .5 .3-.1 .7 .5 .5 1.1 .2 1.3-.1 .4-.2-.2-1.2-.6-.5 0-1.5 .3-.6-.5-.2 0-.4-.7-.4-1.4-1.2-.4-1.9 .2-2.6 .3-.2 .4-1 .8-1.1-.5-.6 .7-1.4-.3-.4 .1-.8 1-.6 .6 .2 .4 1 .9-.2 1.1 .4 1.3-.1 .4 .2 .9-.3 .6 .7 .4-.4 .3-1.4 .5-1.2 .4-.5-.2-.8 .6-.4 .1-.6-1.3-.3-.4 .1-1.1-.1-.3 .2-.9-.4-.2 .8-1-.3-.5 .1-.6-.5-.6-.1-.9 .3-.8-.7-1.2-.4-.4-.9 .1-1.3 .5-.1-.2-.5 .5-.8 .1-1-.6 .2-.9-.8-.9-.5-2.5 .5-1.5-.3-.5 .8-.9-.1-.1 .5-.5-.1-.1 .5-.9-.7 .4-1.2 .6-.7-.9-.2 .8-1.3 .8-.1 .2-1 .5-.5-.2-.7 2.1 .4 1 .4 0-.5 .5-.3 1.2-.2 .3 .4 .3-.5 1.1 .4 1.3-1.1 .4-1 .3-.1-.2-1.4-.6-.6 .1-.7 1.8-1.1 .6-1.1 .4-1.2 .7-.1 .8-.8 1.4-.2 .6-1.1 1.4 .2 .4-.3 1.4 .3 1.4-.7 1.2 .4 .4-1.1-.9-1.1 .1-.6 2.9-.5 .9-.4 1.1-.7-.1-2.5 .4-1.1 .1-.9 .7-.5-.7-.8 0-.8-.8-.5-.1-1.1 .5-.2 .6-1.1-.1-.5 .3-.4 .3-1-.5-.5-.4-.8-.5-.4-.4-1.2-.7-.9 .9-1.1-.3-1 .3-.5-.4-.2 0-1-.3-.5 .3-.4 .8 .3 1.2-.6 .9 .5 1.4-.1 .8 .4 .5 1 1.1 .2 .4-.5 .4 .3-.2 .8 2.9 0 1.4 2.5 1.7-1.2 1.5-.4-.3-3 2.3-.4 4.4-.2 1.5 0 1.2 1.6 3.9 1.6 11.1-1.7 3.2-.5 5.1 2.4 1.1 .3 3.3-2.2 1.7-1.3 .6 0 3.4-1.9 .6 0 .7-.5 1.4-1.4-.3-.5 .5-.3-.3-.5 1.3-.6 .6-.1 1.1-.6 1.9 .2 .8 1.3 .9 .3 .9 .7 .4 .6 1 .1 0 1.2 .6 .2 .6 .6-.5 1-.5 .2-.9 1.4 .9 1.6 .4 .1 0 1.1-.9-.4-.4 .2-.5 1.1-.6 .1-1.1-.4-.4 .3-.1 .8-.7 .8-1-.5-.5 .2 .2 1.1-1 .2-.6 .6-.2 1.8-.4 .4-.1 .6 .7 .7 .8 .5-.2 .5 .4 .4 .7 0 .2 .5-.3 .2 1.4 1.1 1 0 .3-.4-.8-.5 .2-.5 1.3-.3 .5 .4-.2 .6 .5 .7 .7 .3 .7 .9 0 .4 .5 .1-.1 .6 .7 0 .8-1.2 1.4 .8 1-1.1 .4 .4-.3 1.2-.3 0 .4 1.6-.1 .9 .2 .3-.1 1.4-.4 .6-.9-.2-.1 1-.4 .2 .5 .9 .4 0 .7 1.6 1-.2 .3 .4 .1 1.1 .4 .5 0 1.1-.5 .4-.4-.4-.5 1-.6-.1-.2 .6-.4-.2-.3 .8 .6 .3-.4 .5 .5 1.2 0 .6 .4 .6 1-.1 .6 .3 1.6 .4 .2 .9 1.5 1 1.9 .3 1.3-.2 .8-.4 .9-.8 .3-1 .6-.6 .5-.2 .5 .6-.7 1.4-.9 .9 .1 .3-.4 1-1.6 .4-.5 .3-1.8 .2-1.2 .5-.3 .4-2.7-.7-1.1-.5-1.5-.8-.9-.3-1.2 .3-1.3-.6-.7 .2-1.8-.1-.8 .5-.1 .9-.9 .9-1.1 .6-1.5 1.3-.3 1.2-.4 .6-.5 2 0 .8-.6 1.5 .1 1-2.3 2.6-.3 .6-1.5 1.4 .1 1.9-.8 1.9 .5 .7-.2 .9-1.2 .4-.7 .6 .5 1.1 .2 .7 .6 .2 1.4 1.4 1.8 1.1 1.9 .8 2 .9 2.8 .1 1 .5 .4-.2 .7 .7 1.2 .4 1.7 1.3 .8 .1 .9 .5 .3 .8 1-.4 1 .1 .5-.6 .6 .4 1-.1 1.2 .7 .5 .8 .8-.2 .7-.5 .3 .2 .8-.3 .6 .4 .8 .2 .4 .5 .6 .3 .2 .7 2 .2 .4 .3 .5 0 .6 .4 .7-.3 0 .5 .7 .1 .2 .5 .6-.1 1.6 .5 .5-.2 .5 .5 0 1.2 .3 .9 .3 .4 1.3 .5 .3 .7 .8 .5 .8 .3 .1 .5 .4 .4 .3 1 .4 .3 0 1-.6 1-1 .6-.3 .4 .6 .7 .1 .7 1.7 .2 .6 .3 .3-.4 .8 .3 .2 .9 1.1 1 1.5-.1 1.8 .1 .7-.3 2.1 .3 .5 .3 0 1.5 .4 .5 0 .7 .6 1.4 .4 1.2 0 1-.4 1-.5 .4 .1 2.1-.2 .8-.6 .7-.7 .6-.1 1.6-.7 1.1-.4 .4-.6 1.3 .1 .9 .5 1.1 .4 .4-.5 1-.9-.4-.9 .3-1.5 2.4-.8 1.5-.8 1 .7 .4-1 1.7 .3 1.4 .4 .5 1.7 0 .3 .6-.1 1.3 .8 1.7-.2 .8 .4 .7 .2 1.2-.2 .3-.1 1.5-1.9 .4-1.3 1-1.8 .2-1.2-.6-1.9-.2-1.1 .3-1.8-.7-2.1 .7-1.5-.2 .1 1.3-.6 .9 0 1.3 1 .7-.1 .6 .5 .6-.6 .5 .4 1.1 .9 .7 .9 .9 1.3-.7 1.2 .2 .2 .4-.3 2.5 .1 .7-.6 .8-.2 .9 .1 .8 1.1 1.2 0 .8-.8 .7 .2 .8-.3 .3 .1 1.8 1.4 .9 .2 .7-.2 .4-2.3 7.8-.1 1.8-.2 3-.3 6.1-.7 1.4-1.8 4.4 1.4 1.4-.1 .6 .7 1 .3-.3 .7 0 .5 .7 .3 1-2.3 1.8 1.5 1.2 .8 1.4 .6 .1 .8 .8 .7 .3 .1 .6 .9 1.5-.7 .9 .2 1.2-.1 .4-.8 .7-.1 .6-.4 .2-.7 .8-.1 1.2z" data-district="palakkad" data-id="IN-KL-593" id="palakkad-district"></path>
<path class="district" d="M330 654.9l1 1.1 .3 1.2 .5 1 0 1-.4 .7-.6 .5-2 2.6-.5 1.6 .3 1.3 .6 1 .4 1 .2 1.5 1 1.8 .9 2.4-.1 5.1-.6 3.4-.4 3.3 4.3 2 1.5 .5-.3 1.8-.5 1.3-.5 4.1 .7 2.8-1.4 16.9-.2 3.3 2.7-1.4-.1-1.2 2.1-.9 .3 1.1 1.6 .6 .8 1.3 2.6-.6 0-.4 2.1-.7 3.8-.9-.1 4.3 3 .9 .2 6.7 .3-.3 1.6 .1 1.3 .2 .6 .7 1.1 .1 1-.2 .7 1-.4 .2-.2 1.2 .1 .8-.4 0 .1 .9 .3 1 0 .7-.6 .4 .1 1.1-.1 .8-.8 1-.3 1-.7 1.1 .1 .9-.6 1 .6 .9 1 0 .1 .4 1.2 0 .6 .4-.8 1-.7 .5 .4 .1-.2 .8 .9 1.6-.8 1.3 .3 1-.2 .6 1.5 .9-.4 2 .6 .1-.5 1.1 .1 .7-.4 .2-.1 1.4 .6 .6 .4 0-.1 .7 2.1 .4 0 .5-1.3-.2-.9 .9 0 1.7-1.1 0-.6 .6-1 .3-1.2 .7-1.4 0-1.4 .4-.1 .3-.8 1.1-.7 .3 .1 .4-.5 .8 .3 .9 1.6 0 1.2-.1 1.2 .5 .2 .3 .8 .3 .9 0 3.5-.8 1.9 .3 .9-.8 .3 0 .1 .9 .8 .7 .8 0 1.2-.7 .9 .1 .5-.7 .2-.8-.1-.7 .7-.9 0-.3 .8-.7-1.2-.4-1-.9 .6-.6 .6 .4 .8-.1 .9-.7 .4 .2 .4-.6 1.2 0 .3 .4 1.2 .1-.1 .6 .6 .8 .2-.5 .5 .2 .5-.7 .8 .1 .4-.3 .7 .1 .3 1.3 .6-.2 .6 .7 .6-.3 .9 .7 .7-.2 1.5 .8 1.7 .5 0-1 .5-.2 2.4 .3-.2 .9 .3 .8-.5 .8-.9 .6 .8 .2 .5 .6 .1 1.4 .5 .4 0 .6 .3 .6 .8 0 .4 .4-.1 .8 .2 .8-.1 1 0 1.3 1 0 1.4 .5 .4-.3 2.5-.1-.2 .8 .6 0-.2 .6-1 .7-.3 .5-1 .5 0 .3 1.1-.2-.7 .5 0 .5-1.3 .3 .5 .6-1.6 .4-.4 .8 .7 .6-.1 1.6 .2 .1-.2 1.3-.8 .8 0 .6-1 .3-.4-.3-.8 .6-1 .3 .6 1.2 .7 .9 .2 1.5-.1 .5 .3 .9 0 .6 1 .8 1.2-.1 .8 .7 1.6 .3 .7 1 1.2 .4-.3 1 .3 .8-.1 .6 .9 .1 1 .7 1.1 .5-.6 1.7-.5-.1-.9-.6-.6-.1-.2 .4-.6 .2-.7 1.2 .1 .9 .5 1.3-.7 .4-2.2 .7-2.6-.1-.6 .7-.9 0-.8-.4-.3 1.3-.3 .4-.5 .6-1.4 .2-.7-.3-.6 .7-1.3 .9-2.7 .2-.7-.4-1.6 .1-.8 .6 .3 .2-.1 1-1 .6 0 .5-.9 .7-.7-.5-.8 .2-.9 1-2.3 .5-1.4-.2-.3-.7-.8-2.7-.6 0-.4-.5 0-1.4-2.8 0-.5-.2-2.4-.4-1.4 .2-1.2 .4 .5 1.9 .2 .1-2.7 .1 0-.2-1.9 0-1.3-.4-1.2 .2 0-.6-.7-.3-.8 .2-.4-1.1-.3 0-.3-1.2-.2 .2-1.7-3.7-1.1-2.3-2.3-4.8-1.1-2.7-2.3-5.1-3.1-6.7-2.4-5.6-2.3-4.7-1-2.5-2.1-4.5-.8-2.2-1.3-2.7-2.1-4.4-.9-2.2-1.3-3.4-1.7-5.7-1.2-4.2-1.5-6.3-.4-1.7-1.3-5.4-.8-4.2-.4-2-.5-2.9-1.2-8.3-.6-6.2-.3-2.1-.3-2.7-1.1-9.9-.2-2.8-.3-1.9-.5-5.5-.4-4.2 0-.5-.7-4.9-.5-2.8 1.4-.5-.2-1.8-.2-.3 .1-.9 1.8-.4-.8-2.6-.7 .3-.9-2.1 0-.9 1-1.2 .4-2.9 2.1-.3 .3-.2 0-.7-.4-1 0-.9-.3-2 0-1.2-.3-1.1 0-1.5 .9-.2 1.3 .3 1.7 1.4 2.5 .5 1.6 .8 1.4 .1 3.1-1 .6-.5 .8 .8 1 2.1 .8 .6 1.4 2.7-.5 .7 .1 1.1 .3 1.9z" data-district="alappuzha" data-id="IN-KL-598" id="alappuzha-district"></path>
<path class="district" d="M458.5 736l-1.2-.1-1.1 .8 .1 .7-.7 .1-.8 1.6-.9 .6-1.6 .6 .4 .7-.1 .5 .7 .9-.8 .5 .6 1 .4-.5 .6-.1-.2-.7 .6-.2 1 .3-.2 .8 1.4 .6 .3 .3 .4-.2 .2-.6-.4-.1 .7-.6 .5 .4 .6-.1 .4 .5-.2 .5 1.3 0 .7 .3 .6-.3 0 .7-1.5-.3-1 .5-.3-.3-.7-.2-.7 .4-1 .1-.2 .5-1.8 0-.3 .2-1.2 .1-.6-.3-1-.1-.8 .6-1.2 .6-1-.2 .4-1.2-1-.8-1.1 .1-.7 .4-.3-.7-1.1-.7-.1-.4-1.2-.4-2.1-1.4-.8-.7-1.9-.7-1.6-.4-1.1-.5-.7-.6-.8-.1-.4-.6-.5 0 .1 .8-.3 .1 .2 .6-1.1 .9-.6-.8-.9-.2-1.3 .1-.4-.6-.9 0-.5 1.3-.7 .2-1-2.1-.5-.2-.7 .3-.4-.2-1.5 .2-.9-.4 0 .7-.5 .4-.8-.5-.4 .6 .2 .4-.1 .6-.7 0-.4-.5-1 .1-.9 .5-2.2 1-.3 1-.4 .1-.8-1.2 0-.6-1.5-2-1.2 .4-.1-.7 .6 .1 .2-.7-.4-.7 .4-.3-.3-.5-.4 .4-.1-1.3-.6-1.2-.4 .2-.8-.5-1.2 0-.6 .5-.4 .9 .4 .6-.5 .2-1.7 .3-.8 .6-1 1-1 .6-.4-1.3-.5-.5-.8-2.1-.1-1-1.2-.3-1.2 .2-.5-.4-1.1-.4-.4-.4-.2 .3-.9-.1 0 .4-1.8-.5-.3 .2-1-.2-2 .3-.6 .6-1.1-.2-.4 .7-.1 1.7-1 1.2-.5-1.1-.6-.9-.9 .2-.2 .8 0 1.3-.5-.1-.8 .5-.7-.3-1.7 .3 .2 .9-1.5-.5 0 .8 .3 .9-1.5-.1-.7 .8-.5-.4-.2 1.1 .4 1.1-.2 2.4 .1 .8 1 .6-.7 1.9-.5-1.2-.8-.4-1.8-.5-.9 .9-1 .6-1.2 1-1.1-.1-.9-.4-.4-2.6-1.2 .5-1-.1 0 .5-.7 .1 0 .5-.6 .8-.3-.6-1 .1-.1 .9-1 0-.1 .9-1.8 0-.3 .2 .1 1.6-.7-.1-1.5-.9 .2-.6-.3-1 .8-1.3-.9-1.6 .2-.8-.4-.1 .7-.5 .8-1-.6-.4-1.2 0-.1-.4-1 0-.6-.9 .6-1-.1-.9 .7-1.1 .3-1 .8-1 .1-.8-.1-1.1 .6-.4 0-.7-.3-1-.1-.9 .4 0-.1-.8 .2-1.2 .4-.2-.7-1-1 .2-1.1-.1-.6-.7-1.3-.2-1.6-.1-.3 .3-.2-6.7-3-.9 .1-4.3-3.8 .9-2.1 .7 0 .4-2.6 .6-.8-1.3-1.6-.6-.3-1.1-2.1 .9 .1 1.2-2.7 1.4 .2-3.3 1.4-16.9-.7-2.8 .5-4.1 .5-1.3 .3-1.8-1.5-.5-4.3-2 .4-3.3 .6-3.4 .1-5.1-.9-2.4-1-1.8-.2-1.5-.4-1-.6-1-.3-1.3 .5-1.6 2-2.6 .6-.5 .4-.7 0-1-.5-1-.3-1.2-1-1.1 .5-.2 1.1-1.1 1.4-.4 .4 .2 1.1 2.7 .4 .3 1.7-.1 .6 .1 .4 .6 .7-.2 .6 1.3 .8-.5 .7 .2 1.6-.4 1.5-.9 1.9-.9 .7-.5 .4-1.1 .9-.1 .7-1.2 .8-.8-.1 .8 3 1 1.1-.9 .4 .7 .4 .1 .6-.7 1.3-.8 1.3-.4 1 .3 .1-.2 1.4 0 1 .4 .2 .5-.2 .6 .4 .9 .4 .3 .3 .9-.5 .3 .5 1.2 .1 .7 1-.6 .6 .4 .4-.1 2.1 .6 .1 1.8 1.2 .4-.5 .9 .4 1.7 .5 .2 .3-.4 1.2 0 .7-.6 0-.5 .5-.8-.1-1.1 1.1-.9 .1-.8 .6-.4 1.1 .6 .7 .5 1.1-.5 .3-1-.2-1.9 .2-.2-.4-1.4 1.5 .3 .5-.7 .4 .6 .6-.9 .5 .2 .5-.2 1.1 .3 .2 .9 .6 .1 .4-.4 .3 .7 1.2 0-.6-1.1-1-1.1 .1-.5 .6-.4 .7 .2 .8-.9 1.2-.2 .9 .3-.4 1.1 .3 .5 1.1 .5 1.1 .2 1.6 1 .9-.1 2.3 .2 .5 .2 1-1 1.4 .2 .4 .8 .7 .2 .6-.2 .5 1.3 1.3-.3 1 .2 .8 1.8 2.4 .7 0 .5 1.1 .4 1.1 .9 1.6 .6 .5-.3 .8 .9 1.1 .3 .7 .7 1.8-.5-.2-1.9 1-.6 .7 .4 2.7 1.3 1.8 .3 3.5 2.2 2.9 1.9 1.4 2 2.8 2.2-.1 1.4 1.8 1.3 .7 .4 .4 .7 .5 .2 .5 1.3 .7 1.2 2.6 2.2 1.4-1.2 .2 1.3 1.3 1.1 1.6 1 .8 0 1 1 .2 1.2 1.4 2 .1 .9 1 1.8 .4 1.2-.4 1.1 .2 .4 1.1 1 .8 .4 .1 .8 .5 .6 2.3 1.5 .4 .8-.4 .7-.7-.1-.1 .8-.5-.2-.2 .9 .9 1.5 1.6 1.3 .4 .5 .6 1.7-.4 .2-1 .9-.4-.5-1.3-.7-.6-.1-.8-.8-.9-.4-.6-.9-.7-.6-1.1-.1-.8 .2-.8 .8 .3 1.7-1.1 .2 0 .5 .6 .2 .2 .5-.7 1 .5 1.1 .5 .3-.1 1 .5 1.1 .2 1.3-.1 .7-.7-.2-1.5 .7-.3 .5 .6 .8 .1 1.9 .2 .9-.4 .4 .8 1.9-.2 .7 .6 1.1-.7 1.8 1.9 0 1.4 .2 .2 1.2-.2 .8 .6 .7-.2 .6 1.6 1.3 2.6 1.8 .1 .5 .6 0 .5 .7 1.3-.6 .5 .4 2.6 2.7 .4-.3 .6-.1 .4-1.3 .5-.6-.4-.6 .9-.5-.1-.5 .8-.1 1 .9 .1 .7 1-.1 .8 .8 1.1 1.7 .2 .8-.5 .7 .6 .8 .1 2-.6 .8-.9-.1-.7 .2-.6-.2z" data-district="kottayam" data-id="IN-KL-597" id="kottayam-district"></path>
<path class="district" d="M510.3 821.4l-.6 1.5-1 1-.8 .9-.4 1.8 .5 .5-1 .6-1.1 .2-.7-.8-.9-.1-1.3 0-1.5 .5-.8 1.6-.7 .4 .4 .7-.2 .7-1.4 1.4-.4 .2-1.3 .1 .6 .8 .3 .8-.3 1.1 .7 .5 .9-.1-.2 .8 .5 .6 .1 .5 .6 .8 2.6 .8 .1 1 .3 1 .1 1.1 .5 1.8 1 0 .6-.3 1.1 1 .2 1.5 .7 .3 .5 1.3-.7 1.7 .7 1.6 0 .5-1 1.2 .5 1 1.4-.1 1.9 1.3 .9 .3 .9-.3 .6 3.2 1.5 .1 2.3 1.2 .4 .7-.4 .6-.2 1.4 .6 .6 1.2 .7 1.9 0 .3 .2 .3 2.2 .2 .8-.6 .4 0 .5 .8 .8 .5 .1 0 .9-.5-.1-.2 .6 1 1.7-.9 .8-.3 .8-.9 .6-.5 1.2-.6 .5-.3 .5 .3 1.2-.2 .4-1 1.1-1 .2-.5 .3-.8 0 .2 1.6-.5 .6 .2 1.5-.3 1.4-1.2 .2-.9 1-1.2-.2-.3 .3 .3 .8 .8 .8-.1 .6-.5 0-1.2 .7-.8-.7-1.4-.3 0-.4-1.8-.2-1.6-1.3-1.4-.6-1-.6-.9-.9-1.2-.4-.9-.6-.6-.8-.5 .2-.5-.2-.1-.6-.8-.2-.4-.7-1.1-.7-.8 .2-.7-.6-1.3-.4-1-1.7-.9-.9-1.3-.2-.7-.8-.4 0-.1-.7-.9 .2-.8-.1-1.4-.8-1-.2-1.1-1.2-2.5-.3-.7 .1-.8-.3-1.8-.3-1.2-.6-1.7 .1-2.2 .7-.6 .9-.2 .9-.9 .1-.6 1-.4 .2 .1 .7-.2 .7 .3 .9-.4 .4-.8-.3-.9 .3-.5 .7 .5 1.6-.3 .7 .3 .6 0 .7 1 1.1 0 .6 .9 .9 .3 1 .6 .5 .2 .5-2.2 .8-.4-.1-2.2 .2-.4-.2-.7-2.4-1.4-1-1.8-.5-.8 .2-.6 .5-.5 .9-.3 1.6-.4 .1-1.6 .9-1.4 0-1.4-.3-.9 .3-.8 .7-.2 .4-1.5 .8-.8-.3-.3-.5-1.6-1.3-.9-.4-.6-.6 0-1.2 .5-.6 .7-.4-.9-1.6-.4 0-.4-1-1.2-.6-.1-.8-.9-.3 0-.4-1-.8-1.1 .4-.6-.3-1.1 1.1-.6 .2-1.4-1-1.3-.2-1.6-.7-1.2-.9-.4 .5-.9-.6 .2-.7-.6-.5 0-.4-.7-.3 .5-1.5-1.7-.9-.2-.5-2.2-.8-.5 .5-.7-.6 .2-.4-.2-.9-.4-.8-.4 .1-.8-1.2-.3 .7-1.1 .3-.3-.4-1.4 1.8-.6-.4-.7-1.1-1.4 .5-1.2-1.3-.1-.7-.6 .3 .3 1.2 0 .7-.8 .8-.6 1.1 1.3 .2-.1 .6 .6 .3 .3 .6 .7 .2 .5 .8 .8 .7-.7 1.3-.9-.1-.9 .7 1.4 .2 .2 1.1-.4 .4-1 .1-1.5 .3-1.3-.3 .2 1.1-.8 .5 .6 .9-.5 .2-1.6-.3 .1 1.5-.7-.4-2.3-.2-.7 .2-.8-.2-.5-.4-1-.3-1.4-.2-.8-.7-.6 0-1.5 1.6-1 .2 .1 .9-2.5 0-1.3 .1 0 .8-.4 1.7-1.3 0-.1 .7-.8-1.1-.4-1-.5-.1 0 .5-.7 .5-1.9-2.6-.7-.5-.2-.5-.7-.8-.8-1.1-.5-.4-.6-1.3-1.4-2.1-2.1-2.7-1.3-1.2-1-1.2-.6-.8-1.7-1.8-3.4-2.8-1.5-1-1.8-.9-1.6-.4-.6 .1-.8 .5-.6-.8-.6-1.2-.9-.6-.5-.6-.8-1.3-.4-.3-1.2-2.4-.2-2.8-.5-1-.1-.6 .5-.1-.2-1.1-.6 .3-.3-.9-.3-2.1-1.1-2.4-.6-1.7 0-.9-.8-3.2-.4-2.1-.3-.9-.9-3.2-1.9-4.6-1.1-2.5-.5-1.4 0-.4-1.7-3.5-.7-1.7-3.6-7.3-.4-1.1-1.5-3 .1-.3 .3 0 .4 1.1 .8-.2 .7 .3 0 .6 1.2-.2 1.3 .4 1.9 0 0 .2 2.7-.1-.2-.1-.5-1.9 1.2-.4 1.4-.2 2.4 .4 .5 .2 2.8 0 0 1.4 .4 .5 .6 0 .8 2.7 .3 .7 1.4 .2 2.3-.5 .9-1 .8-.2 .7 .5 .9-.7 0-.5 1-.6 .1-1-.3-.2 .8-.6 1.6-.1 .7 .4 2.7-.2 1.3-.9 .6-.7 .7 .3 1.4-.2 .5-.6 .2 1-.1 .7 .1 .9-.6 1.2 .2 .7 1.2-.5 1 0 .1 .4 .6 .7 .8 .1 .6 .5 1.1 0 .3-.3 .8 .4 .3-.4 .8-.2 .6 .7 .5 1.8 0 1 .5 2.3-.2 .7-.9 1 .5 .7 1 .3 0-.8 1.1 .1 .1-1 .4-.1 0-.6 .9-.6 .6 .4 1.5 .1 1 .5 1.3 0 2.4 1.1 .5 0 .5-.5 1.5 .7 .5-1.1 .8 .2 1.2 1.1 1.1-.8 .6-1 .6 0 .4 .5 .1 2-.1 .6 .4 .4 1.3-.6 1.3 0-.3-.6 .2-1-.6-1-.6-1.7 .9-1.4 .9-.2-.1-.5 .7-.3 .2-.8 .8-.1 .2-.8 1-.1 1.1 .7 .3 .3 .7-.3 .6 .3 1.1 0 1 .2 1.1 .7 1 1.3 .2 .5 .5 .3 .1 .5 1.1 .2 .2-.4 1 0 1.9 .4 .8-.6 .1-.8 1.2-.2-.5-.6 .5-.6-.2-1.2 1-1 .2-.4 .6-.1 .7 .4 .8-.1 .4-1.3 1.4-1.4 .2-.6 1.8 1.1 0 .9 1.4-.3 .5 .1 .9-1 .3-.7 .7 1 1.9 0 2.9 .7 .3 .9 1.3-.1 1.5 .4 1.3-.3 .9 .3 1.6-1.5 .2-.5 .7-.4 .1-.4-1.3-.2-1.3-.1-.6-.9-1.3-.7-.7 .6-.7-.4-1.4-.2 .2-1.7-.2-.5-.1-1.2 .5-2.3 0-.9 .4-1.1 1.1 .8 .9 .3 1.2 1.2 3.1 2.1 1.2 .4 .5-.1 .9 .5 1.7 .2 .8 .5 1.2 .3 .7 .9 .5 .3 .8-.1 1.5 .6 1-.6 .8 .7 .7 .1 .4 1.3 1.8 .6 .5-.3 .7 .5 1.8 .7 1.1 .1 .5-.2 .8-.8 .8 .4 .2 1.3 .4 .6 .4-.3 1-.2 .5 1.1 .9 .4 1.6-.2 .5 .8 1.9 .9 1.9 1.2 1.4 .5 .6 .7 .8 .3 1.5-.3 .5 0 1.6 .9 .6 .5 1.2 .4 1.4 .2 .6 .4 1.2-.1 .4-.6 .5 .2-.2 .6 .4 .2 2.9 1 .5-.4 1.6 .7 2.4-.1 1.9 .6 .3 .3 .9 .2z" data-district="kollam" data-id="IN-KL-600" id="kollam-district"></path>
<path class="district has-centre" d="M280.4 302.2l-.6 1.8 .1 1.2 1.2 1.7-.6 1-.2 1.3-.8-.2-.5-.6-1.1-.8-.4 1.2-.5 .3-.4 .8-.5 .1-.3 1.1-.7 .5-1.1-.5-1.6 .2 .2 1.5-1.5 1.6 .1 1.5-.5 1.3 .4 2.2 .6 1-1.3 1.1-.7 1.5-.1 .8 .5 1.2 .9 1.1 1.2 .6 1.5 .4 .4-.2 .9 .3-.5 1.7 .6 .5 .2 .5 0 1-1.1 1.3-1.6-.2-.5 .8-1.3 .1-1.1 .2-.1-.3-1.1 .3-.8 .6 .2 .6-1.4 1.1-1.8 1.2 .3 .4 .4 1-1.1 .6-.4 0-1 .6-.1 .4-.9 1.1-.9 .7-.6 1-.9 .1 0 .5-.9-.5-1-.2-.8 .4-1.9-.6-1 .1-.3 .2-.8-.1-.5 .6-.5 1.2-.4 .2-1.6 0-.9 1-2-1.6-1-.4-1.3-1.2-1.2 .6-1.3 1.2-.8 1.4-.5 .4-1.3 .5-2.7 .2-3 .9-.4 .4-.8 1.3-.6 .2-1.1-.1-.8-.7-1.1-.6-.5 .1-.3 .7 .1 .9-.5 1.1-.3 .1-1.5 .1-2.4 1.3-.4 1.3-.9 1.6-.7 .7-1.2 .4-.7-.1-.4-.5-.4 1.3 .9 .2 0 1.2-.6 .2 .9 .4 .2 .6 .6 .4 1.5 0 .5 .3 .3 .9 1-.1 .2-.5 1 .5-.1 1.7 .4 .7-.3 .2-.9 0-.8 1-1.6-.7 0-.6-1.3 .3 .1 .2-.9 .8 0 1.2-.9 1-.6 .1-.4 .5 .7 .7 0 .5 .5 .4-.1 1.8-1.2-1-1.2-.1-.4 .2-1.3 1.4-1 .9-.6 1.3-1.1 .4-.2-.3-1.7-4-.8-1.4-.7-.3-.8-1.2-.4-.2-.3-.6 .3-.4-.7-.7-.1-.8-.6-1.5 .1-.3-.4-.7-.7-1.9-1.2-2.9-.3-1.5-1.3-3.2-.1-1-.9-2.2-.6-2.1-.5-.7-1.2-4.5-1.4-4-.7-1.5-.3-1.2-1.2-3.2-.5-.9-.8 0-.9-.5 0-.8-.4-.5 .2-.4-.6-.7 .5-.6-.2-1.2 .1-.7-.6-1.5-.1-.6-1-2-1.6-3.9-1.1-2.4-.4 .1-.3-.8-1.8-3.9-1.1-2.2-1.3-2-1.5-2.7-.6-.7-.6-.3-.3 .3-.6-.5-2.4-2.3-.7 .1-1.7-1-1.5-.4-.3 .4-1.4 .4 .1 .5-.9 .2-.8-1.8-.7-.8-.9-.2-.3 .3-.9-.8-.1-.5 .6-.4-.3-1.8-.6-1.1-.1-.8-.4-1.2-.4-.7-.7-1.7-.2-1-1.1-2.9-1.5-4.5-.9-2.2-.5-1.8-.7-1.8-.4-1.4-.4-1.1-1.1-3.1-1.7-4.5-.2-.7-.7-1.5-.4-1.2-2.8-6.2-.3-1-1-2.1-1.3-2.3 .8-.5 .4 0 .1-1.3 .5-.6 1.2 0 .7 .3 .8 1.1 1.4 .9 .1 .4-.5 1.9 .2 .7 .7 .1 .9 1.1 1.9-1 1-1.1 .8-.6 .8-.2 2.1 .3 .6-.8-.6-1.2-1.3-.1-.5-.7 .3-1.2-.2-.7-1.2-.6 .3-.5 .9 .2 .7-.2 .7-1.2 .8 0 .6-.8 .5 .3 .6-.9 .8 .2 1-.7 1-1-.4-.2 1-1.1 .6-.1 .8 .5 .9-.5 .7-1.2 .5 .2 1.1-.8 0-.6 .5-.1 .1-.4 .6-.4 .2-.4 .6 .1 .3-.7 1.2 0 .4-.5 .1-1.1 .4-1 1.2-.3 .8-.4 1-.2 .6-.9 .4-1.4 .1-.8 .7-1.2 0-1.2 1.6 .1 1.7 .5 1.3 .2 .8-.2 1.3 1 .8 1.1 .5 1.5 1.8-.2 0-1.2 .9 .2 .9-.1 .9 1 1.6-1.6-.9-.7 0-.5-1.3-.7-.3-.3 .5-.3 .4-.7 1.6-.4 1.2 .4 1.3 .1 .6 .2 1 .1 .7 .6 2 1.2 .9 .7 .1 1.3-.5 1.3-1 .8 .6 .6-.4 1.6-.9 .3-.1 .6 2.3 1.6 1.1 0 .1 .8-.6 .8-1.3 .6 1.3 .2 1.2-.2 1.6 .1 .3 .7 .6 0 1.1 1.3 .5 .1 .6 1.3 1 .5 .5 1 .5 .3 .8 0 1.7 1.1 .1 1.7 .6 .2 .5 .6 1.2 0 1.3-.3 1.1 .5 1 .1 .6-.6 1.5 1.1 1.9-.1 1.3 .2 .6-.1 .9 .8 .9 .3 1.5 .8-.1 .6-.8 .8-.9 .2-.4 .8-.8 .2-.3 .6 .6 .9 .5 2.2-.6 1 .2 1.2-.9 1.5-.5 .4 .6 1.3 0 1.6-.4 .7 0 .8 .8 .8 0 .8 .5 .2 .4 .5 .3 1.7 .4 .8 1.1 .1 .7 1 1.7 .4 .6 .7 1.8 0 .6 1.4 .5 .1 1 .6 .8-.2 .4 .2 1.1 1.4-.2 .3 .4 1.1 .1 1.1-.2 .6 1.3 .6 1.2 1.5 2.6 2.5 1.8 .6 1.6 1.1 .5 1.1 1.1 .6 .3 .4 .7 .1 1.6 1 .2 .5 2 .3 1 .5 .8 .5 .2 1.2 .2 .1 1.3-.4 .3-.5 .8 .7 .6 0 1-.5 .1-.6 1.3-.3 1-1.6 1.3-1.2 .4-.1 .8 .5 .8 1.5 1.4 .4 .2 .5-.4 .9 .5 1.3 .1 .6 .4 .8-1.2 .7-.1 .7 .4 .3 .6 .7 .4 .1 1.8-.2 .8 .2 .4 .7 .8 .6 .8 0 1.7 .5 .2 1.2 .8 .8 .6 .1 .3 .7 .8 .3z" data-district="calicut" data-id="IN-KL-591" id="kozhikode-district"><title>Kozhikode (Calicut) training centre</title></path>
<path class="district" d="M125.4 73l.5 1.1-.3 .4 .7 1 0 2 .9 1 0 1.3-.3 .5-1.6 .2 0 .8-.5 .8-2 .8-1 0-1.3 .7-.1-.7-.6-.1-.7-.6-1.2 .3-1.3-.7-1 .7-.4-.3-.6 .3 1 1.7 0 .7-.3 .6 .5 .9 0 .5-.5 1.5 .2 .7-.6 2-.1 1 .9 .8 .3 1.3 0 .5 1 .4 .6 1.1-.1 .3 1 .3 .4-.3 1.3 .6 .5 .5 .3 .7 .9 .8 .3-.4 .6 .7 .4 .1 1.5-.3 1.8 1.5 0 1.2-.2 .6-.2 1.8-.9 1.6-.9 .1-.1 .7 .9 1.3 .2 2.2 .5 .1 .4 2.3 .7 1.1 .7 .7 .9 0 0 .6-.6 .2-.1 .6-.7 .2 0 .7-.9 .9-1.4 .8-.9-.6-.6 .3-1.4 .1-.9-.1-.7 .7-.4-.2 0-1.2-.9 .4-.1 1 .2 .5-.7 .1-.4 .5-1.2 .4-1-.5-.7 .3-.7 1.4-1 .3-.9 .6-1.8 1-.5 .4-1.3-.4-1.4 .6-.8 0-.4-.9-.9-.5-.9-.3-1.2 .7-1.2-.1-.6 .2-1 .1-2.8 2.1 0 .9 .3 .6 .1 .9 .5 1.3-.2 1.6-.7 .7-1.1 0-1.3 .3-.7 .4-.1 .4-1.6 .7-.8-.1-.6 .7-1 .3-.6-.1-1 .5-1.9 .1-1.2-.9-.8 1-1 .9-.5 1.2-1.1 1.2-1.5 .7-1 1.7-.9 .1-1.2-.5-1.3 .1-1.3 .4-.4-.1-1.5 .5 .3 .4 1.1 2.4 .4 .1 1.3 2.2 .2 1.1 .4 1.1 .2 1.9 .4 .1 .2 .8 .5 .6-.3 .9-.9 .3-.6 1 .7 1.3 .5 1.1-.6 .9 .2 1.9 .2 .5-.7 1.7-.7 .2-.9-.1-.7-.8-.9-.2-.7 1-.7 .8 .2 .9 1 1.3 .4 .8 .2 1.9 1.1 2.5 .5 1.9 .3 .9-.4 .3-1.8-4.8-1.2-3-2.3-5-1.1-3.1-1.6-4.2-.6-1.4-.4-1.4-.2-.3-.5-1.4-1.8-4.7-.4-1.2-.6-1-.5-1.7 .2-1.7-.9 0-1-2.1-.3-1.1-.9-2.3-2.1-5.6-.5-1.6-.7-1.3-.2-1-.9-2.3-2.1-4.9-.9-1.8-.2-.9-.9-2-.6-1-.4-1.4-.6-1.2-.5-1.5-2.3-4.9-.9-2.2-.9-1.7-.7-.3-.8 .3-1-1.9-.8-1.8-1-2-1-.2-.3-1-1.8-4.1-.7-1.3-.6-.8-1.3-3.2-.6-1.4-1.1-1.9 .1-.6-.6-.5-1-2.3-.7-1.1-2.1-5.6-.4-1.1-2.5-6.3-.5-1.1-.6-1.7-2.6-6.3-.1-.6-.8-.6-.1-1-1-2.9-.2-.2-1.2-3.6-.6-1.1-1.2-2.8-.5-1.1-1.3-3.2-2.6-6.1-.6-.2-.9-2.7-.7-1.7-.4-1.4-.7-1.3-1.4-3.9 0-.4 1 0 .6-.2 .4 1.4 1.2-.1 .6 .3 2.3-1.8 1.5-.1 .6-.7 2.1-1.2 .7-.1 2.4-1.5 .8-.1 .9-.3 .4 .3 1-.1 1.7-.7 .2-.3 1.6 0 .3 1.2 .7 .1 .2-.6 .5 .1 0 1 .4 0 1.6-.6 1.3-.1 .1-.6 .6 .2 .5-.3 1-1.2-1-1.2 .8-.4 1 1.3 .6 .2-.1 .6 .9-.5-.5-.4 .7-.3 .4 .3-.5 1.3 .1 1.4 .6 1.5 .7 .7-.8 .4-.2 1-.4 .5-.8 .3-.6 1.2-.6 .5-.2 .6-1.3 1.2-.5-.2-.2 1.1 .5 .8 .3-.6 .6 .1 .1-.6 .4-.2 1.6 1.7 1.2 .2 1.7 .7-1.8 1.7-.9 .1 0 .7 3 .5 .8-1.5 1.7 .4 1-.4 .5-.5 1.1-.1 .8 .7 .4-.5 .7 .5 1 .1-.4 .6 0 .5 .7 .9 .1 .9-.5 0-.4 .8 1.1 2.2-.3 .6-.3-.4-.9-.4-1.1 .4-.1 .9-.5 .7 .6 .8-.4 .6 .4 1.5 .7 .9 1.4-.5 .4 .1 .4 .8 .3-.2 0-.8 .5-.1 1 1.3 1-.1 .7-1.4 2.8-.9 .2-.7-.4-.7 0-1.7-.5-.7 .4-.5-.8-.4 0-.3 1-1.1 1.4 .9 .2-.2 1.5 .2 1.2 .6 .3 .9 0 .4 .7 .1-.1 .5 .5 .7-.3 .7 1.7 .3 .6 .4 .2-.5 .4-.1 .7 1 .9 .2 .4-.4 .8 .2 .4-.8 .5 .5 .4-.1 .5-.7 1.2-.2-.7 1.5 .2 .6 2.6 .3-.7 1.5-.8 1.4-.6 .6-.4 1.4-1.6 .7-.9 .6 1 .9 .2-.2 1.4 2.2 .7 1.2 1.4 .6 .7-.4 1.3 .4 .6-.5 1.5-1.5 .6-.3 .6 .2 .6-.3 1 .4 .1 .2 1.7 .1 .3 .5-.4 1.8-.5 1.1 .5 1.1 1.2 .3 .2 1.2 .5 .5-.5 1-1.3 .5-.1 1.2 1.5-.7 .4 .2 0 .8 .4 1 .1 .9 1.1 .3 .6 1.6 .7-.2 1.4 .4 1.5-.3 0-1.6 .3-.2 0-.6 .6 .2 1.7-1 .6-1.1 .5-.2 .5-1.4 .9-.3 1-2-.1-.8 .4-.8 .7 0 1.2-.8 1.2 .4 .9 1.2 .8 .2 .4 1.8 .8-.2 .8-.7 .6 .2 .8 .9 .3 1.1 1.1 1.4 .4-.3 2 0 .7-.3 .3 .3-.1 1.5-.3 .6-1.7 .9-.5 .9-.4 .1-.5-.8-2.6-1.1-1.2 0-.8-.3-.9 2 .1 .4-.4 .5-1.3-.5-1.2 .6-.2 1.1-.4 1.2 .4 .8-.3 1.4 .3 .5 .5 1.3-.1 1 1 .9 .2 1.2 2-.1 .5-.1 .9 .4 .2 .4 1.2-.2 .4 .2-.2 2 .3 1.4-.1 .6 .6 .4 1.5 0 .3 .3-.3 .4 .2 .6 1.4-.1 .6 .2 1.7-.5 .4 .6-.1 .9 .8 .8-.3 2.3 .5 1.4 .7 .5-1.1 1.1 2 .3 1.2-.4 1.5 .2 .5-.2 .1-.5 1.1-1.2 .2-.6 .7 .1 .4-.5 .1-.7-.3-.6 0-.8-.6 0-.1-1.1 1.2-.3 .8-.4 .9-1.2 .1-.3 1.1 0 .9 .6 .6-.8 .7-.2 .6 1 .5 .3 1.1-.2 .7-.7z" data-district="kasaragod" data-id="IN-KL-588" id="kasaragod-district"></path>
<path class="district" d="M344 356.5l-.4-.3-.4 .5-1.1-.2-.5-1-.8-.4-1.4 .1-.9-.5-1.2 .6-.8-.3-.3 .4 .3 .5 0 1 .4 .2-.3 .5 .3 1-.9 1.1 .7 .9 .4 1.2 .5 .4 .4 .8 .5 .5-.3 1-.3 .4 .1 .5-.6 1.1-.5 .2 .1 1.1 .8 .5 0 .8 .7 .8-.7 .5-.1 .9-.4 1.1 .1 2.5-1.1 .7-.9 .4-2.9 .5-.1 .6 .9 1.1-.4 1.1-1.2-.4-1.4 .7-1.4-.3-.4 .3-1.4-.2-.6 1.1-1.4 .2-.8 .8-.7 .1-.4 1.2-.6 1.1-1.8 1.1-.1 .7 .6 .6 .2 1.4-.3 .1-.4 1-1.3 1.1-1.1-.4-.3 .5-.3-.4-1.2 .2-.5 .3 0 .5-1-.4-2.1-.4 .2 .7-.5 .5-.2 1-.8 .1-.8 1.3 .9 .2-.6 .7-.4 1.2 .9 .7 .1-.5 .5 .1 .1-.5 .9 .1 .5-.8 1.5 .3 2.5-.5 .9 .5 .9 .8 .6-.2-.1 1-.5 .8 .2 .5-.5 .1-.1 1.3 .4 .9 1.2 .4 .8 .7 .9-.3 .6 .1 .6 .5 .5-.1 1 .3 .2-.8 .9 .4 .3-.2 1.1 .1 .4-.1 1.3 .3-.1 .6-.6 .4 .2 .8-.4 .5-.5 1.2-.3 1.4-.4 .4-.6-.7-.9 .3-.4-.2-1.3 .1-1.1-.4-.9 .2-.4-1-.6-.2-1 .6-.1 .8 .3 .4-.7 1.4 .5 .6-.8 1.1-.4 1-.3 .2-.2 2.6 .4 1.9 1.4 1.2 .7 .4 0 .4 .5 .2-.3 .6 0 1.5 .6 .5 .2 1.2-.4 .2-1.3 .1-1.1-.2-.5-.5 .1-.7-.5-.3-1.1-.1-1.5 .4-.6-.3-.7-.7-.3-.6-1-.3-.5 .6-1.4 .7-.6 0-.9-.6-1.3 .4-.9-.2-.5 .4-.2 1.1-.9 1.8-.8 .9-.8 1.9-.5 .4-1.6-.4-2.4 .3-.6-.4-.6-1.6-.9-1.1-.4-1-.7-.7-.1-1-.4-.5-.8 .7 0 .7-1 1.2-.2 1-.4 .2-.9-.2-1.5 .3-.8-.2-.6-.7 .6-1.7-.2-.2-1.2 0-1.1 .8-.6 .1-.4-.4-.3-1.5-.6 0-1.5 .5-.6 .9-.2 1.7-1.3 2-.4 .3-1.2 0-1.5-1.2-.8-.4-.6 .2-.1 2.3 .2 1-.3 .6-2.9-.8-.4 .2-.2 .9-.1 1.7-.3 .6-1.7-1.2-.4 .8 .3 1.5-.2 .6 .1 2.5-.6 .8-1.2 .6-.9 .3-1.9-.1-1.1 .2-.6-.1-1 .3-2-.4-1.3-1.3-1.9-.6-1 .6-.5 1.7-.6 .8-.6 .6 .4 .9-.7 .2-.8 1 1.2 1.1 .9 .3 .1 .7-.4 .8 .6 .8 .4 .4 .4-.4 1.6 1.1-.1 .7-1.3 .2-.2 2.3-.2 .5-.2 3 .2 1.4-.3 1.7 1.2 .4 .4 .4-.3 1.4 .4 .6 1.3 .5 1.7-.7 .5 0 .6 1.1 .4 .1 0 1.5 .1 .2-.7 .2-.2 .7-1.2-.3 .4 .7 0 1-1 .7-.8 1.3-.3 1.3-.4 0-.2-.4-1 .2-.3-.3-.3 .3-.3-.4-.7 0-.5 .8 0 .6-.8 .2-1.3 .5-.9 .1-.9 .5-.8 .9-1 .2-.4-.4-1.2-.5-1.4 .4-1.6 .2-.7 .7-.4-.7-.3-.8-.6-.1 .1 .6-.6-.2-.9 .5-.5-.6-.4 .4-.7 .3 .2 .3-1.6 .9-2.4-5.3-1.1-2.5-1.3-2.7-1.2-2.9-1.6-3.5-.7-2.5-.9-1.5 0-.8-.5 0-.3-1.1-1.4-6.2-1.5-7.1 0-.6-1.1-5.6-2.4-10.8-.7-3-.4-.6-.5-2.7-.7-2.8-1.3-5.4-.1-1.5-.3-.8-.6-2.9-.8-2.2-.3-1.5-.3-.5-.5-2.5-.3-.7 0-1-.3-1.3-.2-.3-.6-2.3-1.1-3.4-.6-1.6-.5-2-.6-1.9-.9-1.8 1.1-.4 .6-1.3 1-.9 1.3-1.4 .4-.2 1.2 .1 1.2 1 .1-1.8-.5-.4 0-.5-.7-.7 .4-.5 .6-.1 .9-1 0-1.2 .9-.8-.1-.2 1.3-.3 0 .6 1.6 .7 .8-1 .9 0 .3-.2-.4-.7 .1-1.7-1-.5-.2 .5-1 .1-.3-.9-.5-.3-1.5 0-.6-.4-.2-.6-.9-.4 .6-.2 0-1.2-.9-.2 .4-1.3 .4 .5 .7 .1 1.2-.4 .7-.7 .9-1.6 .4-1.3 2.4-1.3 1.5-.1 .3-.1 .5-1.1-.1-.9 .3-.7 .5-.1 1.1 .6 .8 .7 1.1 .1 .6-.2 .8-1.3 .4-.4 3-.9 2.7-.2 1.3-.5 .5-.4 .8-1.4 1.3-1.2 1.2-.6 1.3 1.2 1 .4 2 1.6 .9-1 1.6 0 .4-.2 .5-1.2 .5-.6 .8 .1 .3-.2 1-.1 1.9 .6 .8-.4 1 .2 .9 .5 0-.5 .9-.1 .6-1 .9-.7 .9-1.1 .1-.4 1-.6 .4 0 1.1-.6-.4-1-.3-.4 1.8-1.2 1.4-1.1-.2-.6 .8-.6 1.1-.3 .1 .3 1.1-.2 1.3-.1 .5-.8 1.6 .2 1.1-1.3 0-1-.2-.5-.6-.5 .5-1.7-.9-.3-.4 .2-1.5-.4-1.2-.6-.9-1.1-.5-1.2 .1-.8 .7-1.5 1.3-1.1-.6-1-.4-2.2 .5-1.3-.1-1.5 1.5-1.6-.2-1.5 1.6-.2 1.1 .5 .7-.5 .3-1.1 .5-.1 .4-.8 .5-.3 .4-1.2 1.1 .8 .5 .6 .8 .2 .2-1.3 .6-1-1.2-1.7-.1-1.2 .6-1.8 1.1-.4 1.1 .1 1.2-.9 1.3-.4 .7-1.3 .9-.7 1.3-.3 1.2-.8 .3 0 .3-.9-.1-.5-.8-.5-.2-.5 .7-.2 0-.7 .7-.5 .8-1.7 .9-.8 .7-1 1.4-.2 1.7-.6 .6 .1 1.1-.4 .5 .4 .5-.8 .3-1.7 .3-.6 .9-1 1.1 .4 0 .4 .9 .8 .5 1 .7 0 .1 .8-.1 1.4 .8 1.4-.5 .4-.1 2.6-.4 3.9 3.6-2.7 .7 .1 .6 .7 1.2 .1 .6-.5 .6 0 .6-.9 .6 .5 1.5 1.7-.2 .6-.6 .2 .7 .8 .6 0 1.9-.5 2.9 2.1 1.4 1.1 .7-.7 2.2-1.6 .7-.8 .9 .7 5.2 2.1 .4 .8 1.3 .4 3 2.4 1.2 .7 4.4-1.5-.8 4.2 7 5.3 3.1 2.4 2.8 .8 5.1 1.4 1 .4 3 .8-.5 2.6-1.5 1.2 8.5-1-.1 2.9 .5 3.2-1.5 1.9-1.2 1.8 .5 2 1.3 1-1.6 1.2-2.5 1.4-.9 3.7-3 1-4.5 1.9-4.5 2.9-2.8 1.2-.9 7.4z" data-district="malappuram" data-id="IN-KL-592" id="malappuram-district"></path>
<path class="district" d="M338.5 235l.1 .9-.6 .7 .2 1.1-.5 1.1 .6 .3 1-.5 .8 .9 1.2 2.7-.6 1.1-.9 .5-.8 .2-.1 1.1-.6 .4-.3-1-.9 .2-.5 .8-.4-.1 0 .8 .3 .4 .8-.1 .2 1.1 .3 .3 .2 1.2-.5 .4-.3 .7 1 .8-.1 .7 .7 1.4-.2 .4 .4 .6 .5 .2 .4-.4 1.6 .6 .2 .8 .4-.1 .7 2 .4 .9 .6 .1 .9 .7 .2 .5-.2 .8-.7 .8-1.2 .9-.4 1-.5 .1-.9-.6-1.8 0-2.3-.1-4 1-1 1.2-.1 1.6 .2 1-1.2 .8-.1 1.4-.8 .4-1.5 .4-1.7 1.1-1 .9-1.8 .1-1.2 .4-.1-1.3-.9-.6-2.9 1.9-.9 1.2-.4 1.1-1.2-.2-1.7 1.4-.6-1.1-.2-1.6-.6-1.5-2.1 0-1.6-2.3-.7 .7-.3 .9-2-.1 0 .6-1.8 .9-1.2 1-.3 .5-1.2 .4-2.1 1.6-.2 .4 .5 .5 .7 1.8 1.2 .9-.3 1.2 .8 .7-.4 .6 .6 .5 .5 .8 .3 0-.2 .7 .1 1.4-.7 0-.5 .3-1-.3-.4 .2-1.1-.4-.9 1-.3 .6-.3 1.7-.5 .8-.5-.4-1.1 .4-.6-.1-1.7 .6-1.4 .2-.7 1-.9 .8-.8 1.7-.7 .5 0 .7-.7 .2 .2 .5 .8 .5 .1 .5-.3 .9-.3 0-1.2 .8-1.3 .3-.9 .7-.7 1.3-1.3 .4-1.2 .9-1.1-.1-1.1 .4-1.5-1.8-.8-.3-.3-.7-.6-.1-.8-.8-.2-1.2-1.7-.5-.8 0-.8-.6-.4-.7-.8-.2-1.8 .2-.4-.1-.6-.7-.4-.3 .1-.7 1.2-.7-.4-.8-.1-.6-.5-1.3 .4-.9-.2-.5-1.4-.4-.8-1.5-.8-.5-.4 .1-1.3 1.2-1 1.6-1.3 .3-.1 .6-1 .5-.6 0-.8-.7-.3 .5-1.3 .4-.2-.1-.2-1.2-.8-.5-1-.5-2-.3-.2-.5-1.6-1-.7-.1-.3-.4-1.1-.6-.5-1.1-1.6-1.1-1.8-.6-2.6-2.5-1.2-1.5-1.3-.6 .2-.6-.1-1.1-.4-1.1 .2-.3-1.1-1.4-.4-.2-.8 .2-1-.6-.5-.1-.6-1.4-1.8 0-.6-.7-1.7-.4-.7-1-1.1-.1-.4-.8-.3-1.7-.4-.5-.5-.2 0-.8-.8-.8 0-.8 .4-.7 0-1.6-.6-1.3 .5-.4 .9-1.5-.2-1.2 .6-1-.5-2.2-.6-.9 .3-.6 .8-.2 .4-.8 .9-.2 .8-.8 .1-.6-1.5-.8-.9-.3-.9-.8-.6 .1-1.3-.2-1.9 .1-1.5-1.1-.6 .6-1-.1-1.1-.5-1.3 .3-1.2 0-.5-.6-.6-.2-.1-1.7-1.7-1.1-.8 0-.5-.3-.5-1-1-.5-.6-1.3-.5-.1-1.1-1.3-.6 0-.3-.7-1.6-.1-1.2 .2-1.3-.2 1.3-.6 .6-.8-.1-.8-1.1 0-2.3-1.6 .1-.6 .9-.3 .4-1.6-.6-.6 1-.8 .5-1.3-.1-1.3-.9-.7-2-1.2-.7-.6-1-.1 .9-.2 1-.8 .1-.7 1.4-.5 1.6-.9 .7-.6-.2-1.7-1-.8-.6-1.1 0-1 .7-1.2 1.6 .2 .9-.7 .1-1.2 .8-.6 1.7 .1 .6-.5 .6 1.1 1.2 .5 1.9-.5 .8-.6 1.2 .3 .2 .7 1.3 .8 .7 0 .9-.4 .8 .2 1.5 0 1.6 .4 .5 .4 1.3-.3 .8 .9 1.3 0 2.4-.4 .7-.3 1.2 .2 1-.4 .8 0-.1 .6 .3 .1-.4-1 .9-2.1 .4-.1-.7-1-.5-.2-1.4-1.6-.4 .1-.7-.6-.4-.1 .1-.5 .7-.3 .7-.6 1.2 0 1.1-.4 .8-1 .6-.9 0-2.2 .6-.6-.4-.3-.4-1.5-.9-.5-.2-.6-1.1-.6 .2-1.1-.2-1.1 .3-.8 .8-.5 1.2 .2 .8-1.4 1.6-.2 1 .3 .9-.3 1.4 .6 1.7 .6 1.2 .6 .6-.2 .9 .4 1.5-.4 .8 .5 2 .2 .9-1.7 1.2-.6 .5 .2 1.5-.7 .7 .2 .5 .5 1.2 .1 1.1-.9 .7-.3 .6-1 .7-.3 .8 .1 1.3-1.4 2.1-1.2 .5-.8 .7-.2 1.3-.2 2.1 .3 1.1-.3 2.2-1.5 1.6-.6 0 .3 0 3.7 .1 3.1-.1 3.2 .2 2.9 0 5.1-.3 1.5 .1 1.6 .5 3-.4 1.8 .9 .2 0 .6 .7 1 1.3-.6 1 0 .5-.4 .4-.6 .8-.5 1.5-1.5 .7 .1 1.7-.9 1.6 .6 1.9-.8 1.3 .3 1.7-.4 .6 .1 1.7 1.1 .8 .9 1 .1 .5 2.7 .4 1.1 .4 .4-.3 .5-.3 1.2 .2 .5-.3 .9 1 1.1 .2-.1 .7 1 0 1.2 1.1 1.2 .7 .4 2.4 .6 .7-.1 .9 .2 .9 0 1.5-1 .6-.2 1.7-.2 1.5-.3 .5-.3 .8 .3 .8 2.1 1.2 1.8 .8 .3 1.6 1.3 .9 0 .5 .3 .1 1.3 .4 1.2 .1 1.2 .6 .8 .2 1.5 1 1.3 2.2 .6 1.3 .9 .9 1.1 2.3-.3 .5 .5 1.1-1.3 1-.9 1.3 0 1.8 .8 .8-.5 .7-.1 .9-.9 .4-.6 .7-.2 .9 .9 .3 0 1.3-1.2 1.2-.6z" data-district="wayanad" data-id="IN-KL-590" id="wayanad-district"></path>
<path class="district" d="M458.5 736l1.1 1 1.3 .6 1.4 1.2 .7 .2 .9 .8 1.3 .1 .2-.3 1 .3 .3 .3 1.9 .5 .8 2.3-.3 .4-1 0-.9 .2 0 2.1 .6 .3-.4 1.1-.1 1.1 .6-.1 1.9 .6 .8-.6 .7 .4 .8-.5 .7 0 .3-.7 2.2-.3 .7-.6 .7-.3 .8 .1 .7 .3 1.3-.1-.1-.7-1-1.5-.4 0 .2-1.1-.4-.8 .3-.9-.4-.6 .2-.7 .5-.6 1.3-.9 .3-.4 2.5-.7 3.1-1.5 1.1-.1 .5-.6 .4 0 .1-.4 .5 0 1.1 .4 1.2 .8 1.8 .4 .8 .5 .4-.2 .6 .4 .9-.3 .9-.1 .2-.2 2.5-2.2 1.6 .5 .8-.1 .2 .3-.2 .7 .7-.1-.3 .7 .9-.3 .9-1.2 1.2-.8 0 1.4 .5 .6-.4 1.5 .2 .5 1-.4 .5 1.3 .3 .1 1.2-.5 .6 .5 .7-.4 .8 .2 .5 .5-.3 1.4 .9-.4 .7 1.3 1.6 .5 .2 .4-.6 1.8 .3 .3-.4 .5 .7 .4 1.1 0 .3 .6-.4 1.3 .7 1.1 0 .5 1.6 1.1 .8 1.8 .6 .3 .4 2.2 .2 .3-1 .9-.5 1.3 0 1.5-.6 .6-.7 1.7 .6 2.3-1.2 1.3-.3 .5 .1 .5 .8 .4 0 .7-.6 .3-.9 1-.1 .6-.6 .8 .3 1.5-.3 1.1 0 .9 .9-.4 1.4 .9 .4 1.8 1.2 .3 .4-1.4 .9 .1 .7 .6 1.3 .3 .7 .9 .8 0 1.8 .6 .6 .7 1.3 .6 .3 1.2-.4 .8 .2 1.6-.7 .9-.4 1.1 .5 .7-.3 1.2-.9 .6 .4 1.4 .9 1.6 .4 .2 0 1-.3 0-2.2 2.5 0 1-.8 0-.6 .4-1.6-.1 0 .7-1 1.4 2 1.4 .6-.2 .3 .6 .2 1.2 .3 .3 0 1.2-.4 1.3 0 1.2 .4 .8-.2 .4-1.2 .8-.1 .9-.9 .8-.7 .3-.3 1.1-.9 2.1-1.2-.1-.3 .4-1.9 1.2-.6 .2-.4 .8 .1 .7-.4 .6-1.1 .4-.2 .8-.8 .3-.7 0-.4 .8-.3 1.5-.7 1.1 .4 1.7 .3 .4-.2 .5-.7 .3-.9-.2-.3-.3-1.9-.6-2.4 .1-1.6-.7-.5 .4-2.9-1-.4-.2 .2-.6-.5-.2-.4 .6-1.2 .1-.6-.4-1.4-.2-1.2-.4-.6-.5-1.6-.9-.5 0-1.5 .3-.8-.3-.6-.7-1.4-.5-1.9-1.2-1.9-.9-.5-.8-1.6 .2-.9-.4-.5-1.1-1 .2-.4 .3-.4-.6-.2-1.3-.8-.4-.8 .8-.5 .2-1.1-.1-1.8-.7-.7-.5-.5 .3-1.8-.6-.4-1.3-.7-.1-.8-.7-1 .6-1.5-.6-.8 .1-.5-.3-.7-.9-1.2-.3-.8-.5-1.7-.2-.9-.5-.5 .1-1.2-.4-3.1-2.1-1.2-1.2-.9-.3-1.1-.8-.4 1.1 0 .9-.5 2.3 .1 1.2 .2 .5-.2 1.7 1.4 .2 .7 .4 .7-.6 1.3 .7 .6 .9 1.3 .1 1.3 .2-.1 .4-.7 .4-.2 .5-1.6 1.5-.9-.3-1.3 .3-1.5-.4-1.3 .1-.3-.9-2.9-.7-1.9 0-.7-1-.3 .7-.9 1-.5-.1-1.4 .3 0-.9-1.8-1.1-.2 .6-1.4 1.4-.4 1.3-.8 .1-.7-.4-.6 .1-.2 .4-1 1 .2 1.2-.5 .6 .5 .6-1.2 .2-.1 .8-.8 .6-1.9-.4-1 0-.2 .4-1.1-.2-.1-.5-.5-.3-.2-.5-1-1.3-1.1-.7-1-.2-1.1 0-.6-.3-.7 .3-.3-.3-1.1-.7-1 .1-.2 .8-.8 .1-.2 .8-.7 .3 .1 .5-.9 .2-.9 1.4 .6 1.7 .6 1-.2 1 .3 .6-1.3 0-1.3 .6-.4-.4 .1-.6-.1-2-.4-.5-.6 0-.6 1-1.1 .8-1.2-1.1-.8-.2-.5 1.1-1.5-.7-.5 .5-.5 0-2.4-1.1-1.3 0-1-.5-1.5-.1-.6-.4-.9 .6 0 .6-.4 .1-.1 1-1.1-.1 0 .8-1-.3-.5-.7 .9-1 .2-.7-.5-2.3 0-1-.5-1.8-.6-.7-.8 .2-.3 .4-.8-.4-.3 .3-1.1 0-.6-.5-.8-.1-.6-.7-.1-.4-1 0-1.2 .5-.2-.7 .6-1.2-.1-.9 .1-.7-.2-1 .3-.4 .3-1.3 .8 .4 .9 0 .6-.7 2.6 .1 2.2-.7 .7-.4-.5-1.3-.1-.9 .7-1.2 .6-.2 .2-.4 .6 .1 .9 .6 .5 .1 .6-1.7-1.1-.5-1-.7-.9-.1 .1-.6-.3-.8 .3-1-1.2-.4-.7-1-1.6-.3-.8-.7-1.2 .1-1-.8 0-.6-.3-.9 .1-.5-.2-1.5-.7-.9-.6-1.2 1-.3 .8-.6 .4 .3 1-.3 0-.6 .8-.8 .2-1.3-.2-.1 .1-1.6-.7-.6 .4-.8 1.6-.4-.5-.6 1.3-.3 0-.5 .7-.5-1.1 .2 0-.3 1-.5 .3-.5 1-.7 .2-.6-.6 0 .2-.8-2.5 .1-.4 .3-1.4-.5-1 0 0-1.3 .1-1-.2-.8 .1-.8-.4-.4-.8 0-.3-.6 0-.6-.5-.4-.1-1.4-.5-.6-.8-.2 .9-.6 .5-.8-.3-.8 .2-.9-2.4-.3-.5 .2 0 1-1.7-.5-1.5-.8-.7 .2-.9-.7-.6 .3-.6-.7-.6 .2-.3-1.3-.7-.1-.4 .3-.8-.1-.5 .7-.5-.2-.2 .5-.6-.8 .1-.6-1.2-.1-.3-.4-1.2 0-.4 .6-.4-.2-.9 .7-.8 .1-.6-.4-.6 .6 1 .9 1.2 .4-.8 .7 0 .3-.7 .9 .1 .7-.2 .8-.5 .7-.9-.1-1.2 .7-.8 0-.8-.7-.1-.9-.3 0-.9 .8-1.9-.3-3.5 .8-.9 0-.8-.3-.2-.3-1.2-.5-1.2 .1-1.6 0-.3-.9 .5-.8-.1-.4 .7-.3 .8-1.1 .1-.3 1.4-.4 1.4 0 1.2-.7 1-.3 .6-.6 1.1 0 0-1.7 .9-.9 1.3 .2 0-.5-2.1-.4 .1-.7-.4 0-.6-.6 .1-1.4 .4-.2-.1-.7 .5-1.1-.6-.1 .4-2 .7 .1-.1-1.6 .3-.2 1.8 0 .1-.9 1 0 .1-.9 1-.1 .3 .6 .6-.8 0-.5 .7-.1 0-.5 1 .1 1.2-.5 .4 2.6 .9 .4 1.1 .1 1.2-1 1-.6 .9-.9 1.8 .5 .8 .4 .5 1.2 .7-1.9-1-.6-.1-.8 .2-2.4-.4-1.1 .2-1.1 .5 .4 .7-.8 1.5 .1-.3-.9 0-.8 1.5 .5-.2-.9 1.7-.3 .7 .3 .8-.5 .5 .1 0-1.3 .2-.8 .9-.2 .6 .9 .5 1.1 1-1.2 .1-1.7 .4-.7 1.1 .2 .6-.6 2-.3 1 .2 .3-.2 1.8 .5 0-.4 .9 .1 .2-.3 .4 .4 1.1 .4 .5 .4 1.2-.2 1.2 .3 .1 1 .8 2.1 .5 .5 .4 1.3 1-.6 1-1 .8-.6 1.7-.3 .5-.2-.4-.6 .4-.9 .6-.5 1.2 0 .8 .5 .4-.2 .6 1.2 .1 1.3 .4-.4 .3 .5-.4 .3 .4 .7-.2 .7-.6-.1 .1 .7 1.2-.4 1.5 2 0 .6 .8 1.2 .4-.1 .3-1 2.2-1 .9-.5 1-.1 .4 .5 .7 0 .1-.6-.2-.4 .4-.6 .8 .5 .5-.4 0-.7 .9 .4 1.5-.2 .4 .2 .7-.3 .5 .2 1 2.1 .7-.2 .5-1.3 .9 0 .4 .6 1.3-.1 .9 .2 .6 .8 1.1-.9-.2-.6 .3-.1-.1-.8 .5 0 .4 .6 .8 .1 .7 .6 1.1 .5 1.6 .4 1.9 .7 .8 .7 2.1 1.4 1.2 .4 .1 .4 1.1 .7 .3 .7 .7-.4 1.1-.1 1 .8-.4 1.2 1 .2 1.2-.6 .8-.6 1 .1 .6 .3 1.2-.1 .3-.2 1.8 0 .2-.5 1-.1 .7-.4 .7 .2 .3 .3 1-.5 1.5 .3 0-.7-.6 .3-.7-.3-1.3 0 .2-.5-.4-.5-.6 .1-.5-.4-.7 .6 .4 .1-.2 .6-.4 .2-.3-.3-1.4-.6 .2-.8-1-.3-.6 .2 .2 .7-.6 .1-.4 .5-.6-1 .8-.5-.7-.9 .1-.5-.4-.7 1.6-.6 .9-.6 .8-1.6 .7-.1-.1-.7 1.1-.8z" data-district="pathanamthitta" data-id="IN-KL-599" id="pathanamthitta-district"></path>
<path class="district" d="M526.6 568.2l1.5 3-.3 .6-.8 .1-.5 .8 0 .4-.8 .3 .3 1-.4 1.4-.8 .4-.3 .5-.2 1-.4 .8 .1 1.5-.4 1.1 .1 .6-.3 1 .1 1.1 .2 .6-.3 1.4 .2 .7-.4 1.3 .6 .5-.1 2.2-.6 .4-.6 .2-.4 1.1-2.4-.6-.5 .1-.9-.6-.3-.8-2.1 .2-.7 .3-.5 .7 .1 .3-.6 .3 .1 .4-.7-.1-.8 .6-1 .1-.5 .5-1-.5-.8 .1-.3 1.1-.4-.1-.7 1.6 .3 .3 .3 1.5-.2 1.9 .2 .2 2.1 1.6 .5 .1 .8 .7 .7 .8 .1 .9 1.7 .6 .7 1.4 .7 .8 1.5 1 .2 .6 .8 .9 1.3 1.9 .6 .3 .8 1 .1 1.3-.6 1-.5 0-.3 1.1-.6 .3 .5 .7 1 .6 1.3 1.2-.5 .3-.6 1 .2 1 1 .1-.4 .7 .5 .8 .4 .9 .8 .7-.3 1.2 .2 .1 .2 1.3-1.2 1-.9 1.2-.5 .4-1.7-.2-.6 .5-.1-.3-.7 .3 .4 .9-1 .8-.3 .7-.9 .7-.8 1.4 .3 .9-.8 .5-.4 2.7-1.2 .5-.4 .8-.9 .4 0 1.7 .5 2.6-.7 0-.1 1.1-.3 .5-.7-.1 1 2 .4 .2 .2 .6 1.4 .9 1.4-.2 .8 .4 0 1.3 .2 .5-2 .5-.3 .6-.8 .3 .5 .9 .5 .6-.4 1.1 .2 .5-.6 .5 .1 1 .2 .8 .4-.2 1.3 0-.1 .8 .5 .3 1.2-.1 .4 .8 .3 .1 .7 1-.2 1.3 .2 .9-1.1 .5-.5 0-.3 .8-.4 .4-1.6 .4-1.3 .1 .4 1.5-.1 .6 .9 1.5 .8 .4-.6 .7-.6 1.1 .1 .9-.4 .3 .1 .7-.6 .5-.5 1.2 0 .7 .5 .3-.1 .5 .3 1.7-.6 .1-.5 .8-.5-.1-.9 .5-1.4 .1-.4 .4 .5 .4-.2 .8 .1 .7-.3 .5-.4 1.6 .5 .4 .5 1.6-.8 .9-1.7 3.6-.1 .8-.5 .4-1.1 .4 0 1.2-.8 .1-.7 1-.1 2.5-1.1 1.6 0 1 .4 .7-.4 .7-.6 .1-.7 .9 .2 .4-.3 1.1-.4 .5 .9 .6 .8-.3 1.8 .5 .9 .5 .5 .1 .4-.6 1.5-.4 .2-.8 1.1 0 1.2 .2 .3 .6-.1 1.3 1 .9 .6-.2 1.1 .8 0 1.1 1.4 1.4 .9 .7 .3 .4 .6 .1 1.2-.9 2.2 .4 1 1.1 .2 .4 .6-.1 .5 .6 1.3 .3 .6-.9 1 .2 .7-.8 2.1-1.2 .1-.9 .7 0 1.2-1 .1-.4 .8-.7 1.6-.4 .9-.1 .6-.4 .9 .9 .6 .2 .7-.6 .3 .5-.7 .4-.4 .6 .4 1-.5 .7 .4 .6-.1 .6 1.5 .3 1.1 .6 .4 .6 .6-.8 0-.7 .7-1.7 .5-.6 .3-.8 1.2-2.2 1.4 .5 .3 .4 .7 .1 .1 .8-.8 .1-.3-.5-.8 .8-.5 1.7 .5 .3 .6 1.4-.4 1-1.2 .3-.5 1.2 .4 1 .1 .7 .7 .3 1.2 .1 .9 1.5-.2 .9 .2 2.5 .6 .1 1 1 .1 .7 .7 .4 .8 0 1 1.3 .9-.2 1.7-.9 .7-.7 .5 .5 .1 .7-.6 .8 1 .6 .7 .1 .7 .7 .2 .6-.6 .7-.4 .1-1.5 1.3-.4 .8-.1 1.8 .3 .6-.1 1 .6 .3-.8 1.4-1.5 .8 .3 1-.3 .5 .3 .5-1.2 .8-.8 .3-.4-.2-.9 .6-.7-.2-.3-.7-1.5-.7-.8 .6-.7 .8-.5 1.3-1.5 1.4-.2 1.5-.6 1.1-.4 1.4-1 .6-.6 1.5 .4 1.1 1.2 1.3 0 .4-.9 1.5 .4 .9-.4 .5-.8 .2-.3 1.8 .4 .2 0 1.1 .3 .8-.1 .8-.3 .2 0 .7-1.4 2.5-.7 .6-.2 .7 .1 1.4-1.1-.1-1 .6-1-.1-.4-.4-1-.1-1 .2 .1 1.5-.6 0 .1 .4 .8 .8 .2 1-.7 1.2 0 .7-.7 .6-.5 .8-.9 .1-.2 .5-1.2 .1-.2 .7 .4 1-.2 .5 .6 1.6 .5 .8 .1 1.4-1.4 .3-1.3-.6-.6-.7-1.8-.6-.8 0-.7-.9-1.3-.3-.7-.6-.9-.1-.4 1.4-1.2-.3-.4-1.8-1.4-.9-.9 .4 0-.9 .3-1.1-.3-1.5 .6-.8 .1-.6 .9-1 .6-.3 0-.7-.8-.4-.1-.5 .3-.5 1.2-1.3-.6-2.3 .7-1.7 .6-.6 0-1.5 .5-1.3 1-.9-.2-.3-.4-2.2-.6-.3-.8-1.8-1.6-1.1 0-.5-.7-1.1 .4-1.3-.3-.6-1.1 0-.7-.4 .4-.5-.3-.3 .6-1.8-.2-.4-1.6-.5-.7-1.3-.9 .4 .3-1.4-.5-.5-.8-.2-.7 .4-.6-.5-1.2 .5-.3-.1-.5-1.3-1 .4-.2-.5 .4-1.5-.5-.6 0-1.4-1.2 .8-.9 1.2-.9 .3 .3-.7-.7 .1 .2-.7-.2-.3-.8 .1-1.6-.5-2.5 2.2-.2 .2-.9 .1-.9 .3-.6-.4-.4 .2-.8-.5-1.8-.4-1.2-.8-1.1-.4-.5 0-.1 .4-.4 0-.5 .6-1.1 .1-3.1 1.5-2.5 .7-.3 .4-1.3 .9-.5 .6-.2 .7 .4 .6-.3 .9 .4 .8-.2 1.1 .4 0 1 1.5 .1 .7-1.3 .1-.7-.3-.8-.1-.7 .3-.7 .6-2.2 .3-.3 .7-.7 0-.8 .5-.7-.4-.8 .6-1.9-.6-.6 .1 .1-1.1 .4-1.1-.6-.3 0-2.1 .9-.2 1 0 .3-.4-.8-2.3-1.9-.5-.3-.3-1-.3-.2 .3-1.3-.1-.9-.8-.7-.2-1.4-1.2-1.3-.6-1.1-1 .6-.6 .6 .2 .7-.2 .9 .1 .6-.8-.1-2-.6-.8 .5-.7-.2-.8-1.1-1.7-.8-.8-1 .1-.1-.7-1-.9-.8 .1 .1 .5-.9 .5 .4 .6-.5 .6-.4 1.3-.6 .1-.4 .3-2.6-2.7-.5-.4-1.3 .6-.5-.7-.6 0-.1-.5-2.6-1.8-1.6-1.3 .2-.6-.6-.7 .2-.8-.2-1.2-1.4-.2-1.9 0 .7-1.8-.6-1.1 .2-.7-.8-1.9 .4-.4-.2-.9-.1-1.9-.6-.8 .3-.5 1.5-.7 .7 .2 .1-.7-.2-1.3-.5-1.1 .1-1-.5-.3-.5-1.1 .7-1-.2-.5-.6-.2 0-.5 1.1-.2-.3-1.7 .8-.8 .8-.2 1.1 .1 .7 .6 .6 .9 .9 .4 .8 .8 .6 .1 1.3 .7 .4 .5 1-.9 .4-.2-.6-1.7-.4-.5-1.6-1.3-.9-1.5 .2-.9 .5 .2 .1-.8 .7 .1 .4-.7-.4-.8-2.3-1.5-.5-.6-.1-.8-.8-.4-1.1-1-.2-.4 .4-1.1-.4-1.2-1-1.8-.1-.9-1.4-2-.2-1.2-1-1-.8 0-1.6-1-1.3-1.1-.2-1.3-1.4 1.2-2.6-2.2-.7-1.2-.5-1.3-.5-.2-.4-.7-.7-.4-1.8-1.3 .1-1.4-2.8-2.2-1.4-2-2.9-1.9-3.5-2.2-1.8-.3-2.7-1.3-.7-.4-1 .6 .2 1.9-1.8 .5-.7-.7-1.1-.3-.8-.9-.5 .3-1.6-.6-1.1-.9-1.1-.4 0-.5-2.4-.7-.8-1.8-1-.2-1.3 .3-.5-1.3-.6 .2-.7-.2-.4-.8-1.4-.2-1 1-.5-.2-2.3-.2-.9 .1-1.6-1-1.1-.2-1.1-.5-.3-.5 .4-1.1 .6-.2 .1-1.2 .5-.1-.3-.5-.2-1.4 1.1-.4-.4-1.1 .1-1.2-.7-.4-.5-.7 .2-1.3-.5-1 .3-1.1 .3-.3-.5-1.7 1-.9 1.7 0 1.4-.9 1 .7 .4 .1 .5-.5 .5 .7 1 .1 1.6-.5 1.3 .5 .8-.2 0 1.2 2.1 1 .6 0 .6-.5 .2-1.2 .8-.3-.6-.6-.7 .9-.6-.8 .2-.4-.8-.5-1.4-.3 .8-.5 .6-.2 0-.4 .5-.6 .5 .3 1.2-.1 .7-1.7 .9-.5 .4-.5 .8 .1 .2-.8-.5-.5 .2-1 .5-.2 .3 .4 .4-.2 .3 .4 .5-.1 .5-1.1-1.1-.5-.8-1-.1-1.3-.8-.6-.1-.9 .3-1.1 .8-1.1 .8 .2 .8 1 .8-.2 .8-.5 1.2 0 1.8-1.3 .6 .4 1.4 .2 .9 .5 1.2 .9 .1-.6-.5-.7-.4-.9 .7 0 .9-.9-.3-.4 .5-.9-.9-2.1 .1-1 .4-.8 2.2-.7 .4-.3-.2-1.5 .6-.9 .7-.2 .3 .3 1.3 .3 .6 .9 .5-.2 1.4 .7 .5 0 1.1 1.2 .6 .2 1 .7 1.8 .9 .7 0 .8 .3 1-.1-.3-2.2 .6-.5-.6-.3-1 0-1.4-.7-1.8-1.3-.7-.2-.9 .1-.9-1-2-.4-.4-.5-1.1-.5-.8-.8 .1-.4-.6-1.2-.5-.4-1.1-.1-.2-.9-1-.6 1.9 0 .6-.2 .1 .4 2.2 .4 .6-.4 1 .5 .5-.4 .9-.2-1.2 1.3 .6 .6 1.3-.3 0-.9 1.6 .2 .5-.2 .8 .1-.2-.4-.5-.3-.8-.8 .2-.5-.7-2 .5-.7 .8-.7 0-.4 .6-.4 2.1 .9 .4 0 2.3 1.6 2.5 .7 1.7 .5 0-1-.3-.5 .2-2.3 1.5-1.8 2-2.9 1.3-2.4 1.1-1.7 .7-.4 .3-.5 1.7-1.1 .2-.7-.4-.8 .6-.9 .1-.8 .3-.2 .9-1.3 .1-.7 1.2-.7 .6-1.7 1.6-.6 .7 .3 .2 .4 1.7 .9 1.9 .2 .6 .3 .7 .7 1.5 .4 .9 .9 .4-.2 .8 .2 .9-.2 .9-.9 .5-.2 .6 .2 .7 .9 1.1-.5 .8 .1 .6-.6 .4-1.1 .6 .2 1.4-.8 .6 .1 .3-.7 1.6-.6 .3 .6 .7 .7 1.8-.2 1.3-.7 1.3 0 1.9-.3 .9 1.8 1.4-1 1.1 0 .4 .2 .4-.5 .8 .9 1-.7 .8-1.8-.3-.8-.4 .4-.5-.4-.7-1 0-.4-1-.4 .1-.5-1.3 0-.7 .3-.3-.7 .6-.9 0-.8-1.3-.8-1.4-.3-1.5 1.3-1.2-.2 0 .7-.6 .1-1.6-.4-1.9-1.5-.8-.2-.1-.4 .5-.5-1.1-.5-.3-.5-.4 0 .1-.6 1.3-.9 .8-.3 1.4 .3 1.9-.5 1.3-.7 .6 .7 2-.8 .6-.4 .5-1.4-.2-.7 .2-.5-.3-.4-1.2-.8-.2-.8-.9-1 .2-.6-.2-.8 .4-.9-.6-1.3-1.5-1.2 2.8-.6 .8-.8 .7-.3 .2-.8 .5-.6 1.4-.3 1.5-.8 .9-.9 .7-.4 .3-.7 .6-.4 .1 .3 1.1 .7 .4-.9 .6-.5 .7-.1 1.2 .1 2.1-.5 1.7-1.8 2.5-1.3 1.3-.5 1.3-.9 1.1-1.3 1.1-1 .6-.3 .8-.8 .7-.3 1-.7 2.3 .6 1.9 .2 .4-.4 1.1-.1 .2 .5 1.1 .4 3.7-.1 1.9 .4 .2 1.1 0 1.6-.6 .3 0 .6-.6 .3-.5 1.4 .3 .3 0 .8-.4 .5 0 1 .7 .6 0 .8 1 .4 .1 1 .8 .8-.1 .6 1.1 1.5 .5 1 3.5 4.6-1.2 .9 .6 6.3 1-.4 0-.6 .9 .1 .1-.6 .5 .5 1.3 0 .7-.4 .9 .9z" data-district="idukki" data-id="IN-KL-596" id="idukki-district"></path>
<path class="district" d="M429.8 545.3l-.5 1.3 .2 .4-.4 .8-.4 2-.4 .6-.2 1.6 .1 .8 1.5 .3 .7 .5 .9 1.2-.6 .5 .2 .4 1.1 .6 .2 .5 .7 .1-.2-1.2 1-.7 .5 0 .3 .3 .8-.1 .2-.6 .8-.1 .6-.7 .6 .1 .2 .9-.3 2.8 .1 1.1 .7 .5 1.6 .7 1.6 1.7 1.1 0 .5 1 .5 1.5-1.1-.5 .2-.7-.3-.3-1.5 .2-1.4-.6-1 0 0-.5 .5-1-.2-.5-1.7-.4-.5 .4-.7-.1 0-.6-1.1-.1-1.3-.8-.4 0-1.1-.8-1.1 0-.4-.6-1-.1-.7 1.7-.8 .1-.6-1.2-1.7-.4-.9-.5-.9-.2-1.2 .2-.8 .8-.4 .7-.7 .2-.5-.6-.9 .5-1.2 .1-.7 .2-.8 0-.4 .3 0 .9-1.1 .4-2 0-1.4-1.1-.5-.8-.9 .1-.2 .2-1.5 .5-.8 .6-1.4 .3-2.4 .2-2.5 0-.3 .6-1.2 .3-.7 .3-2.5-.9-3.1-.7-.9-.5-.8-.7 0-.7-3.4 0-1 1.2-1.2 .4-1.9 0-.6-.3-.6 .1-.5-1.4-3.4 0-.8-1-1-.7-1-1-.1-1.4-.9 .2-.8-.6-1.1-.4-2.1 1.8-.1 .4 1.4 1.3 .2 .4-.5 .1-.9-.2-1.4 .2-1.7 .3-1.3-1.3-1-.1-2 .4-1.6 .7-.8-.1-1.1-.6-2.3-.3-1.3 .3-.5-.1-.7-.9-.6-.4-.7 0-1.1 .4-1-.2-1.3 .3-1.1-.5-1.7-.5-2.5-.1-1.1 .8-.7-.3-.5 .1-1.2 .9-.8 .1-.9-.5-1.8-.5 .4 1.2-1.2 .2 .4 1.4-2.6 1.2-.9 1.8-1 .2-.5 .6 .3 1.9-1.8 .1-1.1 0-.1 1.1 .4 1-.8 .2-.7 .7-1.3 .3-4.3 1.4-1.2 .6 0 .9-.6 .1-.3 1-.1 1.1-.2 .7-.6 .1-.2 .7-1.4 .4-2.4 .2-.6 .3-.1 1.4 .3 1.1 0 2.5-2.1-.6-.5 .3 0 .5-.4 1-.6 .2-1.2-.4-.8 0-.4 .5-.8 .2-1.1-.2-.3-1-.4-.1-.2-.9-.9-.2-1.2-.9 .1-1.1-.4-.7 .9-.1-.8-.8-.4 .3-.9-.4-1 .4-.7-.2-.8-.7-.2 .4-.9-.3-.5 .4-.5-.3-1.6-.3-1.2-.3-1.4 1.2-.4 .1 .5 1.5-2.1-.1-1.3 .4-1.6 .1-1.1 .3-1.9 .9-1.6 .4-.9 1.1-.7-.9-1.1-3.3-.5-1.3-1-3.1-1.8-5.9-.5-1.2-.6-2-2-6.9-.6-2.8-1.8-6.2-1.2-3.5-1.8-5.2-.3-.7-4-9.8-2.8-6.3-1.2-2.5-3.7-7.2-1.3-2.2-.1-.8-.5 .2-.7-1-2.5-5.5-3.4-8.2-1.3-3.3-2.2-5-1.4-2.8-2.2-5.2-.8-1.7-2.8-6.1 1.6-.9-.2-.3 .7-.3 .4-.4 .5 .6 .9-.5 .6 .2-.1-.6 .6 .1 .3 .8 .4 .7 .7-.7 1.6-.2 1.4-.4 1.2 .5 .4 .4 1-.2 .8-.9 .9-.5 .9-.1 1.3-.5 .8-.2 0-.6 .5-.8 .7 0 .3 .4 .3-.3 .3 .3 1-.2 .2 .4 .4 0 .3-1.3 .8-1.3 1-.7 0-1-.4-.7 1.2 .3 .2-.7 .7-.2 .9 .1 .5 .4 1.2 .1 .3 .3 .5-.4 1.1 .2 1.1-.3 .4 .5 .6 .1 4.9 3.3 .1-.4 .8-.2 0-.4 .7-.3 .6-1.3 .7 .6 1.9-.1 1.5 1.3 .6 .2-.1-.5 .6-.6 .4 1.5 .5 1 .6-.2 .3-.8 1.4-.5 .1-.9 .3-.3 .2-.9 .5-.2 .3-.9 .6-.3-.1-.7 .4-.6 .7-.6 .3-.6 .8-.8-.1-.6 .8-1 .2 .2 1-.4 .6 .2 .2-2.2 .4-1.4-1.7-1.4-.7-.2 0-.4-.6 .2-.7-.7-.1-.6 1.9 .1 1.7 .9 1.2 .1 1.9-1 1 .5 1.2 1.6 .5 0 .9-.2 1.3 0 .5 .5 .5 1.2 .1 1.4-.4 .6-.1 1.1 .2 .5 .8 .4 .8 .2 1.7-.8 .9-.6 1-.2 2.4 .4 1.5-.7 .7 0 1 .4 1.2 .2 2 .5 1.8 .8 1.6 .3 .6-.1 1.1-.7 .8-.1 .8 .2 2.1 1.1 1-.1 .5-1 .6-2.1 .7-1.1 .9-.5 2.2-.5 1.2 0 .9 .9 1 3.2 .7 .5 1.3 0 1.2-.6 1.2-.1 1.3 .1 2.7-.4 .9 0 1.3 .3 1.3-.3 2.6-.2 1.3-.2 1.2 .8-.5 1.3-.6 .6 .7 0 1.8 1.3-.3 .9-2.2 1.2-.2 .5-.7 .4 .4 .5-.5 .6-.3 1.6-1.1 1.6-.7 .2-.4-.4-1.5 .6-.9 .6 .9 1.1 .7 1.1 .4 1.5 .4 .9-.2 1.3 .1 .8-.5 1-.9-.5-.6 .1-.5 .8-.8 .8 0 .9-.3 .4-1.9 .1-.8 .5 .5 .7-.5 .9-.4 .3 0 1.1-.5 .7 .5 .8 .2-.6 1 .4 0 1.1 .3 .3 .3 1.6-1 .9-.3 .7-1.9 .2 .1 .8 .3 .4-.4 1.2-.8-.5-1-1.1-.4 1-.4 .3 .3 1 1.1 1.6 .2 .8 1 .4 1.5-.1 .1 1.4 1 .2 .1 1.2 .7 .2 .2 .5 0 1 .4 0 .8 .6 .6-.3 0 .7-.7 1.2-.7 2.4 .2 .8 .9 .7 .6 .1 0 1 .3 .6 2.1 .2 .3 .5 1.6 1.9-.1 .6 1.8 1.2-.2 .8 1.1 .5 0 .8 .4 .4 .1 .8 1.4 .4 1.4-.2 .5 1.5 .8 .3 1.3-.3 .6 .3 .9 1 2 .3 2.1 1.1 .4 1 1.1 .7 .9 2.4 3.5 .5 1 .5-.2 .7 0 .8 .5 .6 .5-.3 .6 0 .7-.4 .7 .2 .6-.2 .8 .2 1.7-.1 .7 .3 .6 1.1 1 1.3 0 .6 1.3 .8 .4 1.1 .4 .5-.3 .6 .7 .7-.1 1 .6 .3 1.3 1.7 .6 .3 .1 .9 .7 1.2 .6 .2 .6-.8 .7 .3-.4 .4 .1 .6 .7 .1 .7-.9 1.1 0 .2-.4 1-.1 1.1 .5 .6 .8 .6-.6 0-.7 .9-.7 .9 1.2 .5 .5 .3 .8 2.1 1.4 1 .2 .6 .8 1.8 .3 1.7-.2 .3-1.2 .7-.6 1.2-.4 2 .1 1.9 .9 .6-.1 3.4 .6 .8 .8 .6 .2 1.6-.1 .3 .5-.1 .7-1.3 1.6-1.3 .3 .2 .8-.4 .7 0 .5 .6 .5 1.2-.1 1.4 .4 1.1 .1 1-1.6 .4 0 1.4 1 1.5 .3 1.5-.5 1.2 .2 .3-.3 0-1.2 .6-.6 .6 .1 1-.6 .4 .1 2.2 2.4 1.2 .2z" data-district="thrissur" data-id="IN-KL-594" id="thrissur-district"></path>
<path class="district has-centre" d="M443.5 564.1l.7 .2 .2 .6-.5 1.7 1.1-.1 .3 .9 .6 .4 2 .5 .8-.1 1.5-.8 .5 0 .8-.5 1.3 .5 .6-.1 .3 .8 1 .2 .5-.4 1.3 .2 .9 .6 1.2 .2 .4 .9 1.5 .3 .4 .8 .5-.6 .5-.1 .9-.6-.1-.4 .6-.5 1.2 0 .5-1.1 .6 .1 .3-.8 1.1-.3 .9-1.3 .6 0 1.6-.9 .6 0 .8-.5 1.9-.1 .5-.9 .8-.3 .9-.8 .9 1 .2 .8 1.2 .8 .3 .4-.2 .5 .2 .7-.5 1.4-.6 .4-2 .8-.6-.7-1.3 .7-1.9 .5-1.4-.3-.8 .3-1.3 .9-.1 .6 .4 0 .3 .5 1.1 .5-.5 .5 .1 .4 .8 .2 1.9 1.5 1.6 .4 .6-.1 0-.7 1.2 .2 1.5-1.3 1.4 .3 1.3 .8 0 .8-.6 .9 .3 .7 .7-.3 1.3 0-.1 .5 1 .4 0 .4 .7 1 .5 .4 .4-.4 .3 .8-.8 1.8-1 .7-.8-.9-.4 .5-.4-.2-1.1 0-1.4 1-.9-1.8-1.9 .3-1.3 0-1.3 .7-1.8 .2-.7-.7-.3-.6-1.6 .6-.3 .7-.6-.1-1.4 .8-.6-.2-.4 1.1-.6 .6-.8-.1-1.1 .5-.7-.9-.6-.2-.5 .2-.9 .9-.9 .2-.8-.2-.4 .2-.9-.9-1.5-.4-.7-.7-.6-.3-1.9-.2-1.7-.9-.2-.4-.7-.3-1.6 .6-.6 1.7-1.2 .7-.1 .7-.9 1.3-.3 .2-.1 .8-.6 .9 .4 .8-.2 .7-1.7 1.1-.3 .5-.7 .4-1.1 1.7-1.3 2.4-2 2.9-1.5 1.8-.2 2.3 .3 .5 0 1-1.7-.5-2.5-.7-2.3-1.6-.4 0-2.1-.9-.6 .4 0 .4-.8 .7-.5 .7 .7 2-.2 .5 .8 .8 .5 .3 .2 .4-.8-.1-.5 .2-1.6-.2 0 .9-1.3 .3-.6-.6 1.2-1.3-.9 .2-.5 .4-1-.5-.6 .4-2.2-.4-.1-.4-.6 .2-1.9 0 1 .6 .2 .9 1.1 .1 .5 .4 .6 1.2-.1 .4 .8 .8 1.1 .5 .4 .5 2 .4 .9 1 .9-.1 .7 .2 1.8 1.3 1.4 .7 1 0 .6 .3-.6 .5 .3 2.2-1 .1-.8-.3-.7 0-1.8-.9-1-.7-.6-.2-1.1-1.2-.5 0-1.4-.7-.5 .2-.6-.9-1.3-.3-.3-.3-.7 .2-.6 .9 .2 1.5-.4 .3-2.2 .7-.4 .8-.1 1 .9 2.1-.5 .9 .3 .4-.9 .9-.7 0 .4 .9 .5 .7-.1 .6-1.2-.9-.9-.5-1.4-.2-.6-.4-1.8 1.3-1.2 0-.8 .5-.8 .2-.8-1-.8-.2-.8 1.1-.3 1.1 .1 .9 .8 .6 .1 1.3 .8 1 1.1 .5-.5 1.1-.5 .1-.3-.4-.4 .2-.3-.4-.5 .2-.2 1 .5 .5-.2 .8-.8-.1-.4 .5-.9 .5-.7 1.7-1.2 .1-.5-.3-.5 .6 0 .4-.6 .2-.8 .5 1.4 .3 .8 .5-.2 .4 .6 .8 .7-.9 .6 .6-.8 .3-.2 1.2-.6 .5-.6 0-2.1-1 0-1.2-.8 .2-1.3-.5-1.6 .5-1-.1-.5-.7-.5 .5-.4-.1-1-.7-1.4 .9-1.7 0-1 .9 .5 1.7-.3 .3-.3 1.1 .5 1-.2 1.3 .5 .7 .7 .4-.1 1.2 .4 1.1-1.1 .4 .2 1.4 .3 .5-.5 .1-.1 1.2-.6 .2-.9-.3-1.2 .2-.8 .9-.7-.2-.6 .4-.1 .5 1 1.1 .6 1.1-1.2 0-.3-.7-.4 .4-.6-.1-.2-.9-1.1-.3-.5 .2-.5-.2-.6 .9-.4-.6-.5 .7-1.5-.3 .4 1.4-.2 .2 .2 1.9-.3 1-1.1 .5-.7-.5-1.1-.6-.6 .4-.1 .8-1.1 .9 .1 1.1-.5 .8 0 .5-.7 .6-1.2 0-.3 .4-.5-.2-.4-1.7 .5-.9-1.2-.4-.1-1.8-2.1-.6-.4 .1-.6-.4-1 .6-.1-.7-.5-1.2 .5-.3-.3-.9-.4-.3-.4-.9 .2-.6-.2-.5-1-.4-1.4 0-.1 .2-1-.3-1.3 .4-1.3 .8-.6 .7-.4-.1-.4-.7-1.1 .9-3-1 .1-.8-.8 .8-.7 1.2-.9 .1-.4 1.1-.7 .5-1.9 .9-1.5 .9-1.6 .4-.7-.2-.8 .5-.6-1.3-.7 .2-.4-.6-.6-.1-1.7 .1-.4-.3-1.1-2.7-.4-.2-1.4 .4-1.1 1.1-.5 .2-.3-.4-.3-1.9-.1-1.1 .5-.7-1.4-2.7-.8-.6-1-2.1-.8-.8-.6 .5-3.1 1-1.4-.1-1.6-.8-2.5-.5-1.7-1.4-1.3-.3-.9 .2 0 1.5 .3 1.1 0 1.2 .3 2 0 .9 .4 1 0 .7-.3 .2-2.1 .3-.4 2.9-1 1.2 0 .9 .9 2.1 .7-.3 .8 2.6-1.8 .4-.1 .9 .2 .3 .2 1.8-1.4 .5-.7-3.9-.7-3.8-.3-2.2-.9-4.2-.8-4-.3-2.4-1.2-5.1-.6-2.3-.6-1.5-1.4-4.1-1-2.4-.3-2.5 .8-.7-.4-.3-.8-1.3-.6-.2-.4-.4-1.5-3.7-.1-1.1-.6-.3-.3-1.1-.5-1.6-.7-2.6-.3-.2-.9-2.9-.8-2.4-.3-.5-.7-2.5-1-4-.3-.7-1-4.2-.5-2.5-.5-1.9-.3-.6-.9-3-1.4-3.9-1-2.5-.4-1.9 .9-1.1 1.6-.4 1.9-.9 1.1-.3 1.6-.1 1.3-.4 2.1 .1-.5-1.5 .4-.1 1.4-1.2 1.2 .3 1.6 .3 .5 .3 .5-.4 .9 .3 .2-.4 .8 .7 .7 .2 1-.4 .9 .4 .4-.3 .8 .8-.9 .1 .4 .7-.1 1.1 1.2 .9 .9 .2 .2 .9 .4 .1 .3 1 1.1 .2 .8-.2 .4-.5 .8 0 1.2 .4 .6-.2 .4-1 0-.5 .5-.3 2.1 .6 0-2.5-.3-1.1 .1-1.4 .6-.3 2.4-.2 1.4-.4 .2-.7 .6-.1 .2-.7 .1-1.1 .3-1 .6-.1 0-.9 1.2-.6 4.3-1.4 1.3-.3 .7-.7 .8-.2-.4-1 .1-1.1 1.1 0 1.8-.1-.3-1.9 .5-.6 1-.2 .9-1.8 2.6-1.2-.4-1.4 1.2-.2-.4-1.2 1.8 .5 .9 .5 .8-.1 1.2-.9 .5-.1 .7 .3 1.1-.8 2.5 .1 1.7 .5 1.1 .5 1.3-.3 1 .2 1.1-.4 .7 0 .6 .4 .7 .9 .5 .1 1.3-.3 2.3 .3 1.1 .6 .8 .1 1.6-.7 2-.4 1 .1 1.3 1.3 1.7-.3 1.4-.2 .9 .2 .5-.1-.2-.4-1.4-1.3 .1-.4 2.1-1.8 1.1 .4 .8 .6 .9-.2 .1 1.4 1 1 1 .7 .8 1 3.4 0 .5 1.4 .6-.1 .6 .3 1.9 0 1.2-.4 1-1.2 3.4 0 0 .7 .8 .7 .9 .5 3.1 .7 2.5 .9 .7-.3 1.2-.3 .3-.6 2.5 0 2.4-.2 1.4-.3 .8-.6 1.5-.5 .2-.2 .9-.1 .5 .8 1.4 1.1 2 0 1.1-.4 0-.9 .4-.3 .8 0 .7-.2 1.2-.1 .9-.5 .5 .6 .7-.2 .4-.7 .8-.8 1.2-.2 .9 .2 .9 .5 1.7 .4 .6 1.2 .8-.1 .7-1.7 1 .1 .4 .6 1.1 0 1.1 .8 .4 0 1.3 .8 1.1 .1 0 .6 .7 .1 .5-.4 1.7 .4 .2 .5-.5 1 0 .5 1 0 1.4 .6 1.5-.2 .3 .3-.2 .7z" data-district="kochi" data-id="IN-KL-595" id="ernakulam-district"><title>Ernakulam (Kochi) training centre</title></path>
<path class="district has-centre" d="M508.7 887.6l-.6 .3 .7 1.3-.7 2.8-1 1.2-.4 .2-.9-.2-.8 .3-1.2-.6-1.2-.9-.4 .5 .1 1.2 1 1 1 1.5-.5 .9 .8 1.2 0 .6 .8 .4 .4 .8 .8 .1 1.1 1 .2 1.2 1.2 2 .3 .8 .7 .8 .3 1.1-1.4 2.5 .6 .6 1 .6-.1 .6 .9 .8 0 .5 .5 1.3 1.3 .9 1 1.2 .9-.2 .1 .6 .6 .4 .4 1.1 .1 .8 2.1 1.1 .3 1.2 0 1.6 .2 1.2 .8 1 .9 .2 .6 .7 0 .8 1 .7 .4-.2 .7 1.1-.1 .6 .6 .5 .3 1.4 1 1.4-.2 1.4 .8 1.1 1 .8 .3 .9-.6 .7-1.2 1.1-.2 1-.6 .6-1 2.5-.4 1.7-.6 1.2-1.1-.1-.1 .3-1.2 0-1.1 .7-.4 1-.9 .2-1.8-2.3-.5-.3-1-.4-.6-.4-1.7-.1-.7 1.2-1.9 1.4 .5 .9 .7 .6 .9 .5 .4 1.4-.4 .3 0 1.5 .3 .4 .2 1.2 1.5 .9 1.4 1.6 0 1.2 .3 .5-.2 .7-.7 .3-1.7 0-.4 .3-.8-.2-1 .2-.8 2-.5 .8-.9 .6 .2 2-.6 .6-1.8 2.3-.8 .5 .1 1.2-.3 .7-.7 .4-1.1 1.1-.8 .6-.3 .5-.6-.9-.9-.4-1.6 .5-.5 .6 .2 .8 .7 0 .1-.3 .9 .3-.1 .5 .3 1.2-.2 1-.9 .7 0 .5-.5 .5-.1 1.3 .7-.3 .2-.7 .5 .1 1-.4 .5 .2 .2-.7 .5 0 .2 .7 .8 .3 0 1.1 .2 .8-.9 .5-.9 1.1 .6 1 0 .8 .5 .2 1.2 1.6 .7 .5-.6 .2-.5 .6-.8-.1 0-.8-.5-.2 .1-1-.2-.6-.4 .2-3 .8-.6-.2-.2-.6-.6 0-.4 .5-1.3 0 0 .4-.9 .3-.6 0-.7 .3 .1 .5-1 .3-1.2 .1 .1 1.1 1 .8-.3 .7-1.4-.2-.4 .3-.3 .9-1.7-.5-.8 .1-.2 1.5-.4 .1-.6 1.3-4.1-3-1.6-1.4-2.1-1.6-3.8-3.3-3.2-2.6-1.8-1.2-.6-.3-1.2 0-.4-.5-.1-.6-.9-1-1-1.6-1.7-1.3-1.1 .3-.5-.2-.2-.6-1.1-.7 0-.2-.7-.5-.1-.4-.8-.8 .2-1.1-1.2-2.6-1.2-2-1.3-1.5-1.3-1.8-2.4-3-7-8-2.2-2.7-1.7-2.1-.7-.9-2.4-3.1-2-2.4-6.1-7.7-3.3-4.1-2.5-3.2-3.6-4.5-2.9-3.7-5.2-6.6-1.9-2.1-.2-.4-1.3-1.4-2.3-2.9-2.7-3.3-.9-1-.9-1.2-1.5-1.8-.6-.4-.3-.9-1-1.4-.4-1.2-1.8-2.7-.5-.9-1-1.4-.6-1 .7-.5 0-.5 .5 .1 .4 1 .8 1.1 .1-.7 1.3 0 .4-1.7 0-.8 1.3-.1 2.5 0-.1-.9 1-.2 1.5-1.6 .6 0 .8 .7 1.4 .2 1 .3 .5 .4 .8 .2 .7-.2 2.3 .2 .7 .4-.1-1.5 1.6 .3 .5-.2-.6-.9 .8-.5-.2-1.1 1.3 .3 1.5-.3 1-.1 .4-.4-.2-1.1-1.4-.2 .9-.7 .9 .1 .7-1.3-.8-.7-.5-.8-.7-.2-.3-.6-.6-.3 .1-.6-1.3-.2 .6-1.1 .8-.8 0-.7-.3-1.2 .6-.3 .1 .7 1.2 1.3 1.4-.5 .7 1.1 .6 .4 1.4-1.8 .3 .4 1.1-.3 .3-.7 .8 1.2 .4-.1 .4 .8 .2 .9-.2 .4 .7 .6 .5-.5 2.2 .8 .2 .5 1.7 .9-.5 1.5 .7 .3 0 .4 .6 .5-.2 .7 .9 .6 .4-.5 1.2 .9 1.6 .7 1.3 .2 1.4 1 .6-.2 1.1-1.1 .6 .3 1.1-.4 1 .8 0 .4 .9 .3 .1 .8 1.2 .6 .4 1 .4 0 .9 1.6-.7 .4-.5 .6 0 1.2 .6 .6 .9 .4 1.6 1.3 .3 .5 .8 .3 1.5-.8 .2-.4 .8-.7 .9-.3 1.4 .3 1.4 0 1.6-.9 .4-.1 .3-1.6 .5-.9 .6-.5 .8-.2 1.8 .5 1.4 1 .7 2.4 .4 .2 2.2-.2 .4 .1 2.2-.8-.2-.5-.6-.5-.3-1-.9-.9 0-.6-1-1.1 0-.7-.3-.6 .3-.7-.5-1.6 .5-.7 .9-.3 .8 .3 .4-.4-.3-.9 .2-.7-.1-.7 .4-.2 .6-1 .9-.1 .2-.9 .6-.9 2.2-.7 1.7-.1 1.2 .6 1.8 .3 .8 .3 .7-.1 2.5 .3 1.1 1.2 1 .2 1.4 .8 .8 .1 .9-.2 .1 .7 .4 0 .7 .8 1.3 .2 .9 .9 1 1.7 1.3 .4 .7 .6 .8-.2 1.1 .7 .4 .7 .8 .2 .1 .6 .5 .2 .5-.2 .6 .8 .9 .6 1.2 .4 .9 .9 1 .6 1.4 .6 1.6 1.3 1.8 .2z" data-district="trivandrum" data-id="IN-KL-601" id="thiruvananthapuram-district"><title>Thiruvananthapuram (Trivandrum) training centre</title></path>
<path class="district has-centre" d="M237 195.3l-.8 1.4-1.2-.2-.8 .5-.3 .8 .2 1.1-.2 1.1 1.1 .6 .2 .6 .9 .5 .4 1.5 .4 .3-.6 .6 0 2.2-.6 .9-.8 1-1.1 .4-1.2 0-.7 .6-.7 .3-.1 .5 .4 .1 .7 .6 .4-.1 1.4 1.6 .5 .2 .7 1-.4 .1-.9 2.1 .4 1-.3-.1 .1-.6-.8 0-1 .4-1.2-.2-.7 .3-2.4 .4-1.3 0-.8-.9-1.3 .3-.5-.4-1.6-.4-1.5 0-.8-.2-.9 .4-.7 0-1.3-.8-.2-.7-1.2-.3-.8 .6-1.9 .5-1.2-.5-.6-1.1-.6 .5-1.7-.1-.8 .6-.1 1.2-.9 .7-1.6-.2-.7 1.2 0 1 .6 1.1 1 .8 .2 1.7-.7 .6-1.6 .9-1.4 .5-.1 .7-1 .8-.9 .2-.6-.2-1.3-.1-1.2-.4-1.6 .4-.4 .7-.5 .3 .3 .3 1.3 .7 0 .5 .9 .7-1.6 1.6-.9-1-.9 .1-.9-.2 0 1.2-1.8 .2-.5-1.5-.8-1.1-1.3-1-.8 .2-1.3-.2-1.7-.5-1.6-.1 0 1.2-.7 1.2-.1 .8-.4 1.4-.6 .9-1 .2-.8 .4-1.2 .3-.4 1-.1 1.1-.4 .5-1.2 0-.3 .7-.6-.1-.2 .4-.6 .4-.1 .4-.5 .1 0 .6-1.1 .8-.5-.2-.7 1.2-.9 .5-.8-.5-.6 .1-1 1.1 .4 .2-1 1-1 .7-.8-.2-.6 .9-.5-.3-.6 .8-.8 0-.7 1.2-.7 .2-.9-.2-.3 .5 1.2 .6 .2 .7-.3 1.2 .5 .7 1.3 .1 .6 1.2-.6 .8-2.1-.3-.8 .2-.8 .6-1 1.1-1.9 1-.9-1.1-.7-.1-.2-.7 .5-1.9-.1-.4-1.4-.9-.8-1.1-.7-.3-1.2 0-1.1-.9-1.1 0-.2 .7-.7 .4-.5-.6-.7-.3-1-1.7-.8 0 .2-.4-.4-1-1.5-2.2-.7-.6-.7-.1-.5 .3-.7-1.1-1.2-1.3-1-.7-.5-1.1-1.6-1.4-.6-1.1-1 0-.5-.6-1.1 .4-1.7-1.3 .3-1.3-.7-.8-.9-.3-.1-1.3-.2-.6-1.9-3.1-.8-.8-.5 .1-1-.5-.6-.6-1-1.4-.2-.4-2-2.2-.4-.8-.7-.7-.7-.2-.7-.6-.6-.9-1.6-1.9-.9-.8-1.5 .1-.4 .5 .5 .7-1.4 .1-.6-.1-1.4-1.3-.7-.3-.1-.9-.5-.5 0-.6-1.8-2.6-2.1-2.5-2.4-2.5-.8-.2-.2-.9 .4-.9-1.4-2-1.5-2.3-1.8-1.8-.6-.2 .8-.6 .5-.1-.2-.5-1-.1-.2 .4-1.4-2.1-3.3-4.9-1.2-1.7-2.6-3.4-.2-.5-.8-1-1.6-1.4-2-1.4-.9-.4-1.4 .8 0 .8-.4 .6-.8 .4-1.6-.2-.5 .9-.7 .5-.6-.2 0-.7-3.7-7.6 .4-.3-.3-.9-.5-1.9-1.1-2.5-.2-1.9-.4-.8-1-1.3-.2-.9 .7-.8 .7-1 .9 .2 .7 .8 .9 .1 .7-.2 .7-1.7-.2-.5-.2-1.9 .6-.9-.5-1.1-.7-1.3 .6-1 .9-.3 .3-.9-.5-.6-.2-.8-.4-.1-.2-1.9-.4-1.1-.2-1.1-1.3-2.2-.4-.1-1.1-2.4-.3-.4 1.5-.5 .4 .1 1.3-.4 1.3-.1 1.2 .5 .9-.1 1-1.7 1.5-.7 1.1-1.2 .5-1.2 1-.9 .8-1 1.2 .9 1.9-.1 1-.5 .6 .1 1-.3 .6-.7 .8 .1 1.6-.7 .1-.4 .7-.4 1.3-.3 1.1 0 .7-.7 .2-1.6-.5-1.3-.1-.9-.3-.6 0-.9 2.8-2.1 1-.1 .6-.2 1.2 .1 1.2-.7 .9 .3 .9 .5 .4 .9 .8 0 1.4-.6 1.3 .4 .5-.4 1.8-1 .9-.6 1-.3 .7-1.4 .7-.3 1 .5 1.2-.4 .4-.5 .7-.1-.2-.5 .1-1 .9-.4 0 1.2 .4 .2 .7-.7 .9 .1 1.4-.1 .6-.3 .9 .6 .1 .4 1.4-.3 .6-.8 .7-.1 .1-.4 .6-.3 .5 .4 .8-.2 .7 .3 1.3-.1 3 .7 .8-.9 1.3-.5 1.2 1 .9 .2 .2 .6 1.1 .7 .3 1.1 .9 1.3 .6 1.2 .9 .1 1.5 .3 .3 .8-.2 .6 1.2 .9 0 1.6 1.7 1.4-.2 .7 .5 .7 .1 .9 .8 .3 .7 .7-.3 1.2 1 1 1.2 .5 .5 .5-.1 .8-.4 1-.5 .5-.6 .2 .1 .9 .3-.3 .5 .3 .9-.1 .3 1 1-.1 .4 1.1 .9 0 .5 2.1 .7 .2 .2 1 .5 .6 1.6 .4 1.3 2.3 .4 1.1 1.3-.3 .2 .5 .7 .3 .6 .6 .3 .9 .4 .1 .4-1.4 1.4 .2 1-.4 .9 .6 .9-.7 1.2-.1 1.2 .7 1.1 .9 1-.1 .6 1.3-.2 .9 .8-.1 .5 1.5 0 1.6 .7 .8 .1 1-.3 .5 .5 .6 0 .6 .8-.1 .1 .5 1.1 .9 .5 .8 1.4 .6 2.1-.2 .6-1 .7-.2 .9-1.4 1.8-.1 .4 .3 1.2 .2 .1 .7-.2 1.1 0 .9-.1 .7 .9 .1 .9 .4 .5 0 .4 .6 .5 .3 .1 .9-.4 .1 .1 .7-.3 .5-.1 1.3 1.2-.1 1.1-.5 .5 .1 1.8-1.4 1.7-.2 .7 .3 .4-.7 .6-.5 2.3 .2 1-.3 1.3 .4 1.6 0 .9-.3 1.1 .5 1.2 0 .5 .5 .9 .2 .3 .8-.3 .3-.4 1.3-.4 1 0 1.3-.2 .3-.7-.1-.1 .4 1 1 .5 1.6 0 1.2 2.1 1.8-.2 1.3 1.2 .5 1.5 1.4 .1 .9-.6 1.6 1 0 0 1.3 .1 1.1 .4 .9 .6 .8 1.5 .7 .5-.4 .3 .3 1.3-.2 .5 .9-.3 .7 .4 0 .7 .7 .1 1.2 1.1 1.5 1.2 .2 .7 .5 .6 .7 .4-.1 1.8 .8 1.1-.5 1.5 .7 .9 .7 1.8-.1 .6-.3 1.2 .1 .7 .4 2.1 .4 .8 .8 1-.1 .5-.5zm-86 38.8l-1.1 .7-.2 .4 .5 .2 .3 1.2 1 .6 .3 1.3-.3 1.7-1.8 .1-.2 .8-.5 .3-.4 .6 .1 1.3 .4 .9 .6 .2-.3 1.1 1.2-.1-.7-1.1 .8-.7 .3 .7 .7 .1 1-.4 .4 .4 .8-.7 .6-.1 .2-.5 .1-1.3-.9-.6-1.4-.5-.6-1 .2-1.2 .3-.8 .1-1.6 .4-.5-.5-.7-.6 0z" data-district="kannur" data-id="IN-KL-589" id="kannur-district"><title>Kannur training centre</title></path>
</g>
<!-- District borders + coastline (decorative) -->
<path class="map-borders" d="M429.8 545.3l-.9 .3-1.2-.2-2.2-2.4-.4-.1-1 .6-.6-.1-.6 .6 0 1.2-.3 .3-1.2-.2-1.5 .5-1.5-.3-1.4-1-.4 0-1 1.6-1.1-.1-1.4-.4-1.2 .1-.6-.5 0-.5 .4-.7-.2-.8 1.3-.3 1.3-1.6 .1-.7-.3-.5-1.6 .1-.6-.2-.8-.8-3.4-.6-.6 .1-1.9-.9-2-.1-1.2 .4-.7 .6-.3 1.2-1.7 .2-1.8-.3-.6-.8-1-.2-2.1-1.4-.3-.8-.5-.5-.9-1.2-.9 .7 0 .7-.6 .6-.6-.8-1.1-.5-1 .1-.2 .4-1.1 0-.7 .9-.7-.1-.1-.6 .4-.4-.7-.3-.6 .8-.6-.2-.7-1.2-.1-.9-.6-.3-1.3-1.7-.6-.3 .1-1-.7-.7 .3-.6-.4-.5-.4-1.1-1.3-.8 0-.6-1-1.3-.6-1.1-.7-.3-1.7 .1-.8-.2-.6 .2-.7-.2-.7 .4-.6 0-.5 .3-.5-.6 0-.8 .2-.7-1-.5-3.5-.5-.9-2.4-1.1-.7-.4-1-2.1-1.1-2-.3-.9-1-.6-.3-1.3 .3-.8-.3-.5-1.5-1.4 .2-1.4-.4-.1-.8-.4-.4 0-.8-1.1-.5 .2-.8-1.8-1.2 .1-.6-1.6-1.9-.3-.5-2.1-.2-.3-.6 0-1-.6-.1-.9-.7-.2-.8 .7-2.4 .7-1.2 0-.7-.6 .3-.8-.6-.4 0 0-1-.2-.5-.7-.2-.1-1.2-1-.2-.1-1.4-1.5 .1-1-.4-.2-.8-1.1-1.6-.3-1 .4-.3 .4-1 1 1.1 .8 .5 .4-1.2-.3-.4-.1-.8 1.9-.2 .3-.7 1-.9-.3-1.6-.3-.3 0-1.1-1-.4-.2 .6-.5-.8 .5-.7 0-1.1 .4-.3 .5-.9-.5-.7 .8-.5 1.9-.1 .3-.4 0-.9 .8-.8 .5-.8 .6-.1 .9 .5 .5-1-.1-.8 .2-1.3-.4-.9-.4-1.5-.7-1.1-.9-1.1 .9-.6 1.5-.6 .4 .4 .7-.2 1.1-1.6 .3-1.6 .5-.6-.4-.5 .7-.4 .2-.5 2.2-1.2 .3-.9-1.8-1.3-.7 0 .6-.6 .5-1.3-1.2-.8-1.3 .2-2.6 .2-1.3 .3-1.3-.3-.9 0-2.7 .4-1.3-.1-1.2 .1-1.2 .6-1.3 0-.7-.5-1-3.2-.9-.9-1.2 0-2.2 .5-.9 .5-.7 1.1-.6 2.1-.5 1-1 .1-2.1-1.1-.8-.2-.8 .1-1.1 .7-.6 .1-1.6-.3-1.8-.8-2-.5-1.2-.2-1-.4-.7 0-1.5 .7-2.4-.4-1 .2-.9 .6-1.7 .8-.8-.2-.8-.4-.2-.5 .1-1.1 .4-.6-.1-1.4-.5-1.2-.5-.5-1.3 0-.9 .2-.5 0-1.2-1.6-1-.5-1.9 1-1.2-.1-1.7-.9-1.9-.1 .1 .6 .7 .7 .6-.2 0 .4 .7 .2 1.7 1.4-.4 1.4-.2 2.2-.6-.2-1 .4-.2-.2-.8 1 .1 .6-.8 .8-.3 .6-.7 .6-.4 .6 .1 .7-.6 .3-.3 .9-.5 .2-.2 .9-.3 .3-.1 .9-1.4 .5-.3 .8-.6 .2-.5-1-.4-1.5-.6 .6 .1 .5-.6-.2-1.5-1.3-1.9 .1-.7-.6-.6 1.3-.7 .3 0 .4-.8 .2-.1 .4-4.9-3.3-.6-.1-.4-.5-1.1 .3-1.1-.2-.5 .4-.3-.3-1.2-.1-.5-.4-.9-.1-.1-.2 0-1.5-.4-.1-.6-1.1-.5 0-1.7 .7-1.3-.5-.4-.6 .3-1.4-.4-.4-1.2-.4 .3-1.7-.2-1.4 .2-3 .2-.5 .2-2.3 1.3-.2 .1-.7-1.6-1.1-.4 .4-.4-.4-.6-.8 .4-.8-.1-.7-.9-.3-1.2-1.1 .8-1 .7-.2-.4-.9 .6-.6 .6-.8 .5-1.7 1-.6 1.9 .6 1.3 1.3 2 .4 1-.3 .6 .1 1.1-.2 1.9 .1 .9-.3 1.2-.6 .6-.8-.1-2.5 .2-.6-.3-1.5 .4-.8 1.7 1.2 .3-.6 .1-1.7 .2-.9 .4-.2 2.9 .8 .3-.6-.2-1 .1-2.3 .6-.2 .8 .4 1.5 1.2 1.2 0 .4-.3 1.3-2 .2-1.7 .6-.9 1.5-.5 .6 0 .3 1.5 .4 .4 .6-.1 1.1-.8 1.2 0 .2 .2-.6 1.7 .6 .7 .8 .2 1.5-.3 .9 .2 .4-.2 .2-1 1-1.2 0-.7 .8-.7 .4 .5 .1 1 .7 .7 .4 1 .9 1.1 .6 1.6 .6 .4 2.4-.3 1.6 .4 .5-.4 .8-1.9 .8-.9 .9-1.8 .2-1.1 .5-.4 .9 .2 1.3-.4 .9 .6 .6 0 1.4-.7 .5-.6 1 .3 .3 .6 .7 .7 .6 .3 1.5-.4 1.1 .1 .5 .3-.1 .7 .5 .5 1.1 .2 1.3-.1 .4-.2-.2-1.2-.6-.5 0-1.5 .3-.6-.5-.2 0-.4-.7-.4-1.4-1.2-.4-1.9 .2-2.6 .3-.2 .4-1 .8-1.1-.5-.6 .7-1.4-.3-.4 .1-.8 1-.6 .6 .2 .4 1 .9-.2 1.1 .4 1.3-.1 .4 .2 .9-.3 .6 .7 .4-.4 .3-1.4 .5-1.2 .4-.5-.2-.8 .6-.4 .1-.6-1.3-.3-.4 .1-1.1-.1-.3 .2-.9-.4-.2 .8-1-.3-.5 .1-.6-.5-.6-.1-.9 .3-.8-.7-1.2-.4-.4-.9 .1-1.3 .5-.1-.2-.5 .5-.8 .1-1-.6 .2-.9-.8-.9-.5-2.5 .5-1.5-.3-.5 .8-.9-.1-.1 .5-.5-.1-.1 .5-.9-.7 .4-1.2 .6-.7-.9-.2 .8-1.3 .8-.1 .2-1 .5-.5-.2-.7 2.1 .4 1 .4 0-.5 .5-.3 1.2-.2 .3 .4 .3-.5 1.1 .4 1.3-1.1 .4-1 .3-.1-.2-1.4-.6-.6 .1-.7 1.8-1.1 .6-1.1 .4-1.2 .7-.1 .8-.8 1.4-.2 .6-1.1 1.4 .2 .4-.3 1.4 .3 1.4-.7 1.2 .4 .4-1.1-.9-1.1 .1-.6 2.9-.5 .9-.4 1.1-.7-.1-2.5 .4-1.1 .1-.9 .7-.5-.7-.8 0-.8-.8-.5-.1-1.1 .5-.2 .6-1.1-.1-.5 .3-.4 .3-1-.5-.5-.4-.8-.5-.4-.4-1.2-.7-.9 .9-1.1-.3-1 .3-.5-.4-.2 0-1-.3-.5 .3-.4 .8 .3 1.2-.6 .9 .5 1.4-.1 .8 .4 .5 1 1.1 .2 .4-.5 .4 .3m-34.6 308.9l1.4-.5-.2-1.8-.2-.3 .1-.9 1.8-.4-.8-2.6-.7 .3-.9-2.1 0-.9 1-1.2 .4-2.9 2.1-.3 .3-.2 0-.7-.4-1 0-.9-.3-2 0-1.2-.3-1.1 0-1.5 .9-.2 1.3 .3 1.7 1.4 2.5 .5 1.6 .8 1.4 .1 3.1-1 .6-.5 .8 .8 1 2.1 .8 .6 1.4 2.7-.5 .7 .1 1.1 .3 1.9 .3 .4 1 1.1 .3 1.2 .5 1 0 1-.4 .7-.6 .5-2 2.6-.5 1.6 .3 1.3 .6 1 .4 1 .2 1.5 1 1.8 .9 2.4-.1 5.1-.6 3.4-.4 3.3 4.3 2 1.5 .5-.3 1.8-.5 1.3-.5 4.1 .7 2.8-1.4 16.9-.2 3.3 2.7-1.4-.1-1.2 2.1-.9 .3 1.1 1.6 .6 .8 1.3 2.6-.6 0-.4 2.1-.7 3.8-.9-.1 4.3 3 .9 .2 6.7 .3-.3 1.6 .1 1.3 .2 .6 .7 1.1 .1 1-.2 .7 1-.4 .2-.2 1.2 .1 .8-.4 0 .1 .9 .3 1 0 .7-.6 .4 .1 1.1-.1 .8-.8 1-.3 1-.7 1.1 .1 .9-.6 1 .6 .9 1 0 .1 .4 1.2 0 .6 .4-.8 1-.7 .5 .4 .1-.2 .8 .9 1.6-.8 1.3 .3 1-.2 .6 1.5 .9-.4 2 .6 .1-.5 1.1 .1 .7-.4 .2-.1 1.4 .6 .6 .4 0-.1 .7 2.1 .4 0 .5-1.3-.2-.9 .9 0 1.7-1.1 0-.6 .6-1 .3-1.2 .7-1.4 0-1.4 .4-.1 .3-.8 1.1-.7 .3 .1 .4-.5 .8 .3 .9 1.6 0 1.2-.1 1.2 .5 .2 .3 .8 .3 .9 0 3.5-.8 1.9 .3 .9-.8 .3 0 .1 .9 .8 .7 .8 0 1.2-.7 .9 .1 .5-.7 .2-.8-.1-.7 .7-.9 0-.3 .8-.7-1.2-.4-1-.9 .6-.6 .6 .4 .8-.1 .9-.7 .4 .2 .4-.6 1.2 0 .3 .4 1.2 .1-.1 .6 .6 .8 .2-.5 .5 .2 .5-.7 .8 .1 .4-.3 .7 .1 .3 1.3 .6-.2 .6 .7 .6-.3 .9 .7 .7-.2 1.5 .8 1.7 .5 0-1 .5-.2 2.4 .3-.2 .9 .3 .8-.5 .8-.9 .6 .8 .2 .5 .6 .1 1.4 .5 .4 0 .6 .3 .6 .8 0 .4 .4-.1 .8 .2 .8-.1 1 0 1.3 1 0 1.4 .5 .4-.3 2.5-.1-.2 .8 .6 0-.2 .6-1 .7-.3 .5-1 .5 0 .3 1.1-.2-.7 .5 0 .5-1.3 .3 .5 .6-1.6 .4-.4 .8 .7 .6-.1 1.6 .2 .1-.2 1.3-.8 .8 0 .6-1 .3-.4-.3-.8 .6-1 .3 .6 1.2 .7 .9 .2 1.5-.1 .5 .3 .9 0 .6 1 .8 1.2-.1 .8 .7 1.6 .3 .7 1 1.2 .4-.3 1 .3 .8-.1 .6 .9 .1 1 .7 1.1 .5-.6 1.7-.5-.1-.9-.6-.6-.1-.2 .4-.6 .2-.7 1.2 .1 .9 .5 1.3-.7 .4-2.2 .7-2.6-.1-.6 .7-.9 0-.8-.4-.3 1.3-.3 .4-.5 .6-1.4 .2-.7-.3-.6 .7-1.3 .9-2.7 .2-.7-.4-1.6 .1-.8 .6 .3 .2-.1 1-1 .6 0 .5-.9 .7-.7-.5-.8 .2-.9 1-2.3 .5-1.4-.2-.3-.7-.8-2.7-.6 0-.4-.5 0-1.4-2.8 0-.5-.2-2.4-.4-1.4 .2-1.2 .4 .5 1.9 .2 .1-2.7 .1 0-.2-1.9 0-1.3-.4-1.2 .2 0-.6-.7-.3-.8 .2-.4-1.1-.3 0m-19.6-153.2l.5-.2 1.1-1.1 1.4-.4 .4 .2 1.1 2.7 .4 .3 1.7-.1 .6 .1 .4 .6 .7-.2 .6 1.3 .8-.5 .7 .2 1.6-.4 1.5-.9 1.9-.9 .7-.5 .4-1.1 .9-.1 .7-1.2 .8-.8-.1 .8 3 1 1.1-.9 .4 .7 .4 .1 .6-.7 1.3-.8 1.3-.4 1 .3 .1-.2 1.4 0 1 .4 .2 .5-.2 .6 .4 .9 .4 .3 .3 .9-.5 .3 .5 1.2 .1 .7 1-.6 .6 .4 .4-.1 2.1 .6 .1 1.8 1.2 .4-.5 .9 .4 1.7 .5 .2 .3-.4 1.2 0 .7-.6 0-.5 .5-.8-.1-1.1 1.1-.9 .1-.8 .6-.4 1.1 .6 .7 .5 1.1-.5 .3-1-.2-1.9 .2-.2-.4-1.4 1.5 .3 .5-.7 .4 .6 .6-.9 .5 .2 .5-.2 1.1 .3 .2 .9 .6 .1 .4-.4 .3 .7 1.2 0-.6-1.1-1-1.1 .1-.5 .6-.4 .7 .2 .8-.9 1.2-.2 .9 .3-.4 1.1 .3 .5 1.1 .5 1.1 .2 1.6 1 .9-.1 2.3 .2 .5 .2 1-1 1.4 .2 .4 .8 .7 .2 .6-.2 .5 1.3 1.3-.3 1 .2 .8 1.8 2.4 .7 0 .5 1.1 .4 1.1 .9 1.6 .6 .5-.3 .8 .9 1.1 .3 .7 .7 1.8-.5-.2-1.9 1-.6 .7 .4 2.7 1.3 1.8 .3 3.5 2.2 2.9 1.9 1.4 2 2.8 2.2-.1 1.4 1.8 1.3 .7 .4 .4 .7 .5 .2 .5 1.3 .7 1.2 2.6 2.2 1.4-1.2 .2 1.3 1.3 1.1 1.6 1 .8 0 1 1 .2 1.2 1.4 2 .1 .9 1 1.8 .4 1.2-.4 1.1 .2 .4 1.1 1 .8 .4 .1 .8 .5 .6 2.3 1.5 .4 .8-.4 .7-.7-.1-.1 .8-.5-.2-.2 .9 .9 1.5 1.6 1.3 .4 .5 .6 1.7-.4 .2-1 .9-.4-.5-1.3-.7-.6-.1-.8-.8-.9-.4-.6-.9-.7-.6-1.1-.1-.8 .2-.8 .8 .3 1.7-1.1 .2 0 .5 .6 .2 .2 .5-.7 1 .5 1.1 .5 .3-.1 1 .5 1.1 .2 1.3-.1 .7-.7-.2-1.5 .7-.3 .5 .6 .8 .1 1.9 .2 .9-.4 .4 .8 1.9-.2 .7 .6 1.1-.7 1.8 1.9 0 1.4 .2 .2 1.2-.2 .8 .6 .7-.2 .6 1.6 1.3 2.6 1.8 .1 .5 .6 0 .5 .7 1.3-.6 .5 .4 2.6 2.7 .4-.3 .6-.1 .4-1.3 .5-.6-.4-.6 .9-.5-.1-.5 .8-.1 1 .9 .1 .7 1-.1 .8 .8 1.1 1.7 .2 .8-.5 .7 .6 .8 .1 2-.6 .8-.9-.1-.7 .2-.6-.2-.6 .6-1.2-.1-1.1 .8 .1 .7-.7 .1-.8 1.6-.9 .6-1.6 .6 .4 .7-.1 .5 .7 .9-.8 .5 .6 1 .4-.5 .6-.1-.2-.7 .6-.2 1 .3-.2 .8 1.4 .6 .3 .3 .4-.2 .2-.6-.4-.1 .7-.6 .5 .4 .6-.1 .4 .5-.2 .5 1.3 0 .7 .3 .6-.3 0 .7-1.5-.3-1 .5-.3-.3-.7-.2-.7 .4-1 .1-.2 .5-1.8 0-.3 .2-1.2 .1-.6-.3-1-.1-.8 .6-1.2 .6-1-.2 .4-1.2-1-.8-1.1 .1-.7 .4-.3-.7-1.1-.7-.1-.4-1.2-.4-2.1-1.4-.8-.7-1.9-.7-1.6-.4-1.1-.5-.7-.6-.8-.1-.4-.6-.5 0 .1 .8-.3 .1 .2 .6-1.1 .9-.6-.8-.9-.2-1.3 .1-.4-.6-.9 0-.5 1.3-.7 .2-1-2.1-.5-.2-.7 .3-.4-.2-1.5 .2-.9-.4 0 .7-.5 .4-.8-.5-.4 .6 .2 .4-.1 .6-.7 0-.4-.5-1 .1-.9 .5-2.2 1-.3 1-.4 .1-.8-1.2 0-.6-1.5-2-1.2 .4-.1-.7 .6 .1 .2-.7-.4-.7 .4-.3-.3-.5-.4 .4-.1-1.3-.6-1.2-.4 .2-.8-.5-1.2 0-.6 .5-.4 .9 .4 .6-.5 .2-1.7 .3-.8 .6-1 1-1 .6-.4-1.3-.5-.5-.8-2.1-.1-1-1.2-.3-1.2 .2-.5-.4-1.1-.4-.4-.4-.2 .3-.9-.1 0 .4-1.8-.5-.3 .2-1-.2-2 .3-.6 .6-1.1-.2-.4 .7-.1 1.7-1 1.2-.5-1.1-.6-.9-.9 .2-.2 .8 0 1.3-.5-.1-.8 .5-.7-.3-1.7 .3 .2 .9-1.5-.5 0 .8 .3 .9-1.5-.1-.7 .8-.5-.4-.2 1.1 .4 1.1-.2 2.4 .1 .8 1 .6-.7 1.9-.5-1.2-.8-.4-1.8-.5-.9 .9-1 .6-1.2 1-1.1-.1-.9-.4-.4-2.6-1.2 .5-1-.1 0 .5-.7 .1 0 .5-.6 .8-.3-.6-1 .1-.1 .9-1 0-.1 .9-1.8 0-.3 .2 .1 1.6-.7-.1m148.4 137.5l0-.4-1.8-.2-1.6-1.3-1.4-.6-1-.6-.9-.9-1.2-.4-.9-.6-.6-.8-.5 .2-.5-.2-.1-.6-.8-.2-.4-.7-1.1-.7-.8 .2-.7-.6-1.3-.4-1-1.7-.9-.9-1.3-.2-.7-.8-.4 0-.1-.7-.9 .2-.8-.1-1.4-.8-1-.2-1.1-1.2-2.5-.3-.7 .1-.8-.3-1.8-.3-1.2-.6-1.7 .1-2.2 .7-.6 .9-.2 .9-.9 .1-.6 1-.4 .2 .1 .7-.2 .7 .3 .9-.4 .4-.8-.3-.9 .3-.5 .7 .5 1.6-.3 .7 .3 .6 0 .7 1 1.1 0 .6 .9 .9 .3 1 .6 .5 .2 .5-2.2 .8-.4-.1-2.2 .2-.4-.2-.7-2.4-1.4-1-1.8-.5-.8 .2-.6 .5-.5 .9-.3 1.6-.4 .1-1.6 .9-1.4 0-1.4-.3-.9 .3-.8 .7-.2 .4-1.5 .8-.8-.3-.3-.5-1.6-1.3-.9-.4-.6-.6 0-1.2 .5-.6 .7-.4-.9-1.6-.4 0-.4-1-1.2-.6-.1-.8-.9-.3 0-.4-1-.8-1.1 .4-.6-.3-1.1 1.1-.6 .2-1.4-1-1.3-.2-1.6-.7-1.2-.9-.4 .5-.9-.6 .2-.7-.6-.5 0-.4-.7-.3 .5-1.5-1.7-.9-.2-.5-2.2-.8-.5 .5-.7-.6 .2-.4-.2-.9-.4-.8-.4 .1-.8-1.2-.3 .7-1.1 .3-.3-.4-1.4 1.8-.6-.4-.7-1.1-1.4 .5-1.2-1.3-.1-.7-.6 .3 .3 1.2 0 .7-.8 .8-.6 1.1 1.3 .2-.1 .6 .6 .3 .3 .6 .7 .2 .5 .8 .8 .7-.7 1.3-.9-.1-.9 .7 1.4 .2 .2 1.1-.4 .4-1 .1-1.5 .3-1.3-.3 .2 1.1-.8 .5 .6 .9-.5 .2-1.6-.3 .1 1.5-.7-.4-2.3-.2-.7 .2-.8-.2-.5-.4-1-.3-1.4-.2-.8-.7-.6 0-1.5 1.6-1 .2 .1 .9-2.5 0-1.3 .1 0 .8-.4 1.7-1.3 0-.1 .7-.8-1.1-.4-1-.5-.1 0 .5-.7 .5m-8.2-78.4l.2 1-.1 .7 .1 .9-.6 1.2 .2 .7 1.2-.5 1 0 .1 .4 .6 .7 .8 .1 .6 .5 1.1 0 .3-.3 .8 .4 .3-.4 .8-.2 .6 .7 .5 1.8 0 1 .5 2.3-.2 .7-.9 1 .5 .7 1 .3 0-.8 1.1 .1 .1-1 .4-.1 0-.6 .9-.6 .6 .4 1.5 .1 1 .5 1.3 0 2.4 1.1 .5 0 .5-.5 1.5 .7 .5-1.1 .8 .2 1.2 1.1 1.1-.8 .6-1 .6 0 .4 .5 .1 2-.1 .6 .4 .4 1.3-.6 1.3 0-.3-.6 .2-1-.6-1-.6-1.7 .9-1.4 .9-.2-.1-.5 .7-.3 .2-.8 .8-.1 .2-.8 1-.1 1.1 .7 .3 .3 .7-.3 .6 .3 1.1 0 1 .2 1.1 .7 1 1.3 .2 .5 .5 .3 .1 .5 1.1 .2 .2-.4 1 0 1.9 .4 .8-.6 .1-.8 1.2-.2-.5-.6 .5-.6-.2-1.2 1-1 .2-.4 .6-.1 .7 .4 .8-.1 .4-1.3 1.4-1.4 .2-.6 1.8 1.1 0 .9 1.4-.3 .5 .1 .9-1 .3-.7 .7 1 1.9 0 2.9 .7 .3 .9 1.3-.1 1.5 .4 1.3-.3 .9 .3 1.6-1.5 .2-.5 .7-.4 .1-.4-1.3-.2-1.3-.1-.6-.9-1.3-.7-.7 .6-.7-.4-1.4-.2 .2-1.7-.2-.5-.1-1.2 .5-2.3 0-.9 .4-1.1 1.1 .8 .9 .3 1.2 1.2 3.1 2.1 1.2 .4 .5-.1 .9 .5 1.7 .2 .8 .5 1.2 .3 .7 .9 .5 .3 .8-.1 1.5 .6 1-.6 .8 .7 .7 .1 .4 1.3 1.8 .6 .5-.3 .7 .5 1.8 .7 1.1 .1 .5-.2 .8-.8 .8 .4 .2 1.3 .4 .6 .4-.3 1-.2 .5 1.1 .9 .4 1.6-.2 .5 .8 1.9 .9 1.9 1.2 1.4 .5 .6 .7 .8 .3 1.5-.3 .5 0 1.6 .9 .6 .5 1.2 .4 1.4 .2 .6 .4 1.2-.1 .4-.6 .5 .2-.2 .6 .4 .2 2.9 1 .5-.4 1.6 .7 2.4-.1 1.9 .6 .3 .3 .9 .2 .7-.3m-357.9-574.6l1.2 0 .7 .3 .8 1.1 1.4 .9 .1 .4-.5 1.9 .2 .7 .7 .1 .9 1.1 1.9-1 1-1.1 .8-.6 .8-.2 2.1 .3 .6-.8-.6-1.2-1.3-.1-.5-.7 .3-1.2-.2-.7-1.2-.6 .3-.5 .9 .2 .7-.2 .7-1.2 .8 0 .6-.8 .5 .3 .6-.9 .8 .2 1-.7 1-1-.4-.2 1-1.1 .6-.1 .8 .5 .9-.5 .7-1.2 .5 .2 1.1-.8 0-.6 .5-.1 .1-.4 .6-.4 .2-.4 .6 .1 .3-.7 1.2 0 .4-.5 .1-1.1 .4-1 1.2-.3 .8-.4 1-.2 .6-.9 .4-1.4 .1-.8 .7-1.2 0-1.2 1.6 .1 1.7 .5 1.3 .2 .8-.2 1.3 1 .8 1.1 .5 1.5 1.8-.2 0-1.2 .9 .2 .9-.1 .9 1 1.6-1.6-.9-.7 0-.5-1.3-.7-.3-.3 .5-.3 .4-.7 1.6-.4 1.2 .4 1.3 .1 .6 .2 1 .1 .7 .6 2 1.2 .9 .7 .1 1.3-.5 1.3-1 .8 .6 .6-.4 1.6-.9 .3-.1 .6 2.3 1.6 1.1 0 .1 .8-.6 .8-1.3 .6 1.3 .2 1.2-.2 1.6 .1 .3 .7 .6 0 1.1 1.3 .5 .1 .6 1.3 1 .5 .5 1 .5 .3 .8 0 1.7 1.1 .1 1.7 .6 .2 .5 .6 1.2 0 1.3-.3 1.1 .5 1 .1 .6-.6 1.5 1.1 1.9-.1 1.3 .2 .6-.1 .9 .8 .9 .3 1.5 .8-.1 .6-.8 .8-.9 .2-.4 .8-.8 .2-.3 .6 .6 .9 .5 2.2-.6 1 .2 1.2-.9 1.5-.5 .4 .6 1.3 0 1.6-.4 .7 0 .8 .8 .8 0 .8 .5 .2 .4 .5 .3 1.7 .4 .8 1.1 .1 .7 1 1.7 .4 .6 .7 1.8 0 .6 1.4 .5 .1 1 .6 .8-.2 .4 .2 1.1 1.4-.2 .3 .4 1.1 .1 1.1-.2 .6 1.3 .6 1.2 1.5 2.6 2.5 1.8 .6 1.6 1.1 .5 1.1 1.1 .6 .3 .4 .7 .1 1.6 1 .2 .5 2 .3 1 .5 .8 .5 .2 1.2 .2 .1 1.3-.4 .3-.5 .8 .7 .6 0 1-.5 .1-.6 1.3-.3 1-1.6 1.3-1.2 .4-.1 .8 .5 .8 1.5 1.4 .4 .2 .5-.4 .9 .5 1.3 .1 .6 .4 .8-1.2 .7-.1 .7 .4 .3 .6 .7 .4 .1 1.8-.2 .8 .2 .4 .7 .8 .6 .8 0 1.7 .5 .2 1.2 .8 .8 .6 .1 .3 .7 .8 .3 1.5 1.8-.6 1.8 .1 1.2 1.2 1.7-.6 1-.2 1.3-.8-.2-.5-.6-1.1-.8-.4 1.2-.5 .3-.4 .8-.5 .1-.3 1.1-.7 .5-1.1-.5-1.6 .2 .2 1.5-1.5 1.6 .1 1.5-.5 1.3 .4 2.2 .6 1-1.3 1.1-.7 1.5-.1 .8 .5 1.2 .9 1.1 1.2 .6 1.5 .4 .4-.2 .9 .3-.5 1.7 .6 .5 .2 .5 0 1-1.1 1.3-1.6-.2-.5 .8-1.3 .1-1.1 .2-.1-.3-1.1 .3-.8 .6 .2 .6-1.4 1.1-1.8 1.2 .3 .4 .4 1-1.1 .6-.4 0-1 .6-.1 .4-.9 1.1-.9 .7-.6 1-.9 .1 0 .5-.9-.5-1-.2-.8 .4-1.9-.6-1 .1-.3 .2-.8-.1-.5 .6-.5 1.2-.4 .2-1.6 0-.9 1-2-1.6-1-.4-1.3-1.2-1.2 .6-1.3 1.2-.8 1.4-.5 .4-1.3 .5-2.7 .2-3 .9-.4 .4-.8 1.3-.6 .2-1.1-.1-.8-.7-1.1-.6-.5 .1-.3 .7 .1 .9-.5 1.1-.3 .1-1.5 .1-2.4 1.3-.4 1.3-.9 1.6-.7 .7-1.2 .4-.7-.1-.4-.5-.4 1.3 .9 .2 0 1.2-.6 .2 .9 .4 .2 .6 .6 .4 1.5 0 .5 .3 .3 .9 1-.1 .2-.5 1 .5-.1 1.7 .4 .7-.3 .2-.9 0-.8 1-1.6-.7 0-.6-1.3 .3 .1 .2-.9 .8 0 1.2-.9 1-.6 .1-.4 .5 .7 .7 0 .5 .5 .4-.1 1.8-1.2-1-1.2-.1-.4 .2-1.3 1.4-1 .9-.6 1.3-1.1 .4m-87.6-255.4l-.9-.6-.6 .3-1.4 .1-.9-.1-.7 .7-.4-.2 0-1.2-.9 .4-.1 1 .2 .5-.7 .1-.4 .5-1.2 .4-1-.5-.7 .3-.7 1.4-1 .3-.9 .6-1.8 1-.5 .4-1.3-.4-1.4 .6-.8 0-.4-.9-.9-.5-.9-.3-1.2 .7-1.2-.1-.6 .2-1 .1-2.8 2.1 0 .9 .3 .6 .1 .9 .5 1.3-.2 1.6-.7 .7-1.1 0-1.3 .3-.7 .4-.1 .4-1.6 .7-.8-.1-.6 .7-1 .3-.6-.1-1 .5-1.9 .1-1.2-.9-.8 1-1 .9-.5 1.2-1.1 1.2-1.5 .7-1 1.7-.9 .1-1.2-.5-1.3 .1-1.3 .4-.4-.1-1.5 .5 .3 .4 1.1 2.4 .4 .1 1.3 2.2 .2 1.1 .4 1.1 .2 1.9 .4 .1 .2 .8 .5 .6-.3 .9-.9 .3-.6 1 .7 1.3 .5 1.1-.6 .9 .2 1.9 .2 .5-.7 1.7-.7 .2-.9-.1-.7-.8-.9-.2-.7 1-.7 .8 .2 .9 1 1.3 .4 .8 .2 1.9 1.1 2.5 .5 1.9 .3 .9-.4 .3m189.1 287.3l-.7 .2-.2 .7-1.2-.3 .4 .7 0 1-1 .7-.8 1.3-.3 1.3-.4 0-.2-.4-1 .2-.3-.3-.3 .3-.3-.4-.7 0-.5 .8 0 .6-.8 .2-1.3 .5-.9 .1-.9 .5-.8 .9-1 .2-.4-.4-1.2-.5-1.4 .4-1.6 .2-.7 .7-.4-.7-.3-.8-.6-.1 .1 .6-.6-.2-.9 .5-.5-.6-.4 .4-.7 .3 .2 .3-1.6 .9m40-167.4l1.1-.4 1.1 .1 1.2-.9 1.3-.4 .7-1.3 .9-.7 1.3-.3 1.2-.8 .3 0 .3-.9-.1-.5-.8-.5-.2-.5 .7-.2 0-.7 .7-.5 .8-1.7 .9-.8 .7-1 1.4-.2 1.7-.6 .6 .1 1.1-.4 .5 .4 .5-.8 .3-1.7 .3-.6 .9-1 1.1 .4m-99.8-60.3l.9-.2 1-.8 .1-.7 1.4-.5 1.6-.9 .7-.6-.2-1.7-1-.8-.6-1.1 0-1 .7-1.2 1.6 .2 .9-.7 .1-1.2 .8-.6 1.7 .1 .6-.5 .6 1.1 1.2 .5 1.9-.5 .8-.6 1.2 .3 .2 .7 1.3 .8 .7 0 .9-.4 .8 .2 1.5 0 1.6 .4 .5 .4 1.3-.3 .8 .9 1.3 0 2.4-.4 .7-.3 1.2 .2 1-.4 .8 0-.1 .6 .3 .1-.4-1 .9-2.1 .4-.1-.7-1-.5-.2-1.4-1.6-.4 .1-.7-.6-.4-.1 .1-.5 .7-.3 .7-.6 1.2 0 1.1-.4 .8-1 .6-.9 0-2.2 .6-.6-.4-.3-.4-1.5-.9-.5-.2-.6-1.1-.6 .2-1.1-.2-1.1 .3-.8 .8-.5 1.2 .2 .8-1.4m221.5 540.7l1.1 1 1.3 .6 1.4 1.2 .7 .2 .9 .8 1.3 .1 .2-.3 1 .3 .3 .3 1.9 .5 .8 2.3-.3 .4-1 0-.9 .2 0 2.1 .6 .3-.4 1.1-.1 1.1 .6-.1 1.9 .6 .8-.6 .7 .4 .8-.5 .7 0 .3-.7 2.2-.3 .7-.6 .7-.3 .8 .1 .7 .3 1.3-.1-.1-.7-1-1.5-.4 0 .2-1.1-.4-.8 .3-.9-.4-.6 .2-.7 .5-.6 1.3-.9 .3-.4 2.5-.7 3.1-1.5 1.1-.1 .5-.6 .4 0 .1-.4 .5 0 1.1 .4 1.2 .8 1.8 .4 .8 .5 .4-.2 .6 .4 .9-.3 .9-.1 .2-.2 2.5-2.2 1.6 .5 .8-.1 .2 .3-.2 .7 .7-.1-.3 .7 .9-.3 .9-1.2 1.2-.8 0 1.4 .5 .6-.4 1.5 .2 .5 1-.4 .5 1.3 .3 .1 1.2-.5 .6 .5 .7-.4 .8 .2 .5 .5-.3 1.4 .9-.4 .7 1.3 1.6 .5 .2 .4-.6 1.8 .3 .3-.4 .5 .7 .4 1.1 0 .3 .6-.4 1.3 .7 1.1 0 .5 1.6 1.1 .8 1.8 .6 .3 .4 2.2 .2 .3-1 .9-.5 1.3 0 1.5-.6 .6-.7 1.7 .6 2.3-1.2 1.3-.3 .5 .1 .5 .8 .4 0 .7-.6 .3-.9 1-.1 .6-.6 .8 .3 1.5-.3 1.1 0 .9 .9-.4 1.4 .9 .4 1.8 1.2 .3 .4-1.4 .9 .1 .7 .6 1.3 .3 .7 .9 .8 0 1.8 .6 .6 .7 1.3 .6m-141-127l.6-.2 .1-1.2 .5-.1-.3-.5-.2-1.4 1.1-.4-.4-1.1 .1-1.2-.7-.4-.5-.7 .2-1.3-.5-1 .3-1.1 .3-.3-.5-1.7 1-.9 1.7 0 1.4-.9 1 .7 .4 .1 .5-.5 .5 .7 1 .1 1.6-.5 1.3 .5 .8-.2 0 1.2 2.1 1 .6 0 .6-.5 .2-1.2 .8-.3-.6-.6-.7 .9-.6-.8 .2-.4-.8-.5-1.4-.3 .8-.5 .6-.2 0-.4 .5-.6 .5 .3 1.2-.1 .7-1.7 .9-.5 .4-.5 .8 .1 .2-.8-.5-.5 .2-1 .5-.2 .3 .4 .4-.2 .3 .4 .5-.1 .5-1.1-1.1-.5-.8-1-.1-1.3-.8-.6-.1-.9 .3-1.1 .8-1.1 .8 .2 .8 1 .8-.2 .8-.5 1.2 0 1.8-1.3 .6 .4 1.4 .2 .9 .5 1.2 .9 .1-.6-.5-.7-.4-.9 .7 0 .9-.9-.3-.4 .5-.9-.9-2.1 .1-1 .4-.8 2.2-.7 .4-.3-.2-1.5 .6-.9 .7-.2 .3 .3 1.3 .3 .6 .9 .5-.2 1.4 .7 .5 0 1.1 1.2 .6 .2 1 .7 1.8 .9 .7 0 .8 .3 1-.1-.3-2.2 .6-.5-.6-.3-1 0-1.4-.7-1.8-1.3-.7-.2-.9 .1-.9-1-2-.4-.4-.5-1.1-.5-.8-.8 .1-.4-.6-1.2-.5-.4-1.1-.1-.2-.9-1-.6 1.9 0 .6-.2 .1 .4 2.2 .4 .6-.4 1 .5 .5-.4 .9-.2-1.2 1.3 .6 .6 1.3-.3 0-.9 1.6 .2 .5-.2 .8 .1-.2-.4-.5-.3-.8-.8 .2-.5-.7-2 .5-.7 .8-.7 0-.4 .6-.4 2.1 .9 .4 0 2.3 1.6 2.5 .7 1.7 .5 0-1-.3-.5 .2-2.3 1.5-1.8 2-2.9 1.3-2.4 1.1-1.7 .7-.4 .3-.5 1.7-1.1 .2-.7-.4-.8 .6-.9 .1-.8 .3-.2 .9-1.3 .1-.7 1.2-.7 .6-1.7 1.6-.6 .7 .3 .2 .4 1.7 .9 1.9 .2 .6 .3 .7 .7 1.5 .4 .9 .9 .4-.2 .8 .2 .9-.2 .9-.9 .5-.2 .6 .2 .7 .9 1.1-.5 .8 .1 .6-.6 .4-1.1 .6 .2 1.4-.8 .6 .1 .3-.7 1.6-.6 .3 .6 .7 .7 1.8-.2 1.3-.7 1.3 0 1.9-.3 .9 1.8 1.4-1 1.1 0 .4 .2 .4-.5 .8 .9 1-.7 .8-1.8-.3-.8-.4 .4-.5-.4-.7-1 0-.4-1-.4 .1-.5-1.3 0-.7 .3-.3-.7 .6-.9 0-.8-1.3-.8-1.4-.3-1.5 1.3-1.2-.2 0 .7-.6 .1-1.6-.4-1.9-1.5-.8-.2-.1-.4 .5-.5-1.1-.5-.3-.5-.4 0 .1-.6 1.3-.9 .8-.3 1.4 .3 1.9-.5 1.3-.7 .6 .7 2-.8 .6-.4 .5-1.4-.2-.7 .2-.5-.3-.4-1.2-.8-.2-.8-.9-1m-32.1 2.3l-1.1-.5 .2-.7-.3-.3-1.5 .2-1.4-.6-1 0 0-.5 .5-1-.2-.5-1.7-.4-.5 .4-.7-.1 0-.6-1.1-.1-1.3-.8-.4 0-1.1-.8-1.1 0-.4-.6-1-.1-.7 1.7-.8 .1-.6-1.2-1.7-.4-.9-.5-.9-.2-1.2 .2-.8 .8-.4 .7-.7 .2-.5-.6-.9 .5-1.2 .1-.7 .2-.8 0-.4 .3 0 .9-1.1 .4-2 0-1.4-1.1-.5-.8-.9 .1-.2 .2-1.5 .5-.8 .6-1.4 .3-2.4 .2-2.5 0-.3 .6-1.2 .3-.7 .3-2.5-.9-3.1-.7-.9-.5-.8-.7 0-.7-3.4 0-1 1.2-1.2 .4-1.9 0-.6-.3-.6 .1-.5-1.4-3.4 0-.8-1-1-.7-1-1-.1-1.4-.9 .2-.8-.6-1.1-.4-2.1 1.8-.1 .4 1.4 1.3 .2 .4-.5 .1-.9-.2-1.4 .2-1.7 .3-1.3-1.3-1-.1-2 .4-1.6 .7-.8-.1-1.1-.6-2.3-.3-1.3 .3-.5-.1-.7-.9-.6-.4-.7 0-1.1 .4-1-.2-1.3 .3-1.1-.5-1.7-.5-2.5-.1-1.1 .8-.7-.3-.5 .1-1.2 .9-.8 .1-.9-.5-1.8-.5 .4 1.2-1.2 .2 .4 1.4-2.6 1.2-.9 1.8-1 .2-.5 .6 .3 1.9-1.8 .1-1.1 0-.1 1.1 .4 1-.8 .2-.7 .7-1.3 .3-4.3 1.4-1.2 .6 0 .9-.6 .1-.3 1-.1 1.1-.2 .7-.6 .1-.2 .7-1.4 .4-2.4 .2-.6 .3-.1 1.4 .3 1.1 0 2.5-2.1-.6-.5 .3 0 .5-.4 1-.6 .2-1.2-.4-.8 0-.4 .5-.8 .2-1.1-.2-.3-1-.4-.1-.2-.9-.9-.2-1.2-.9 .1-1.1-.4-.7 .9-.1-.8-.8-.4 .3-.9-.4-1 .4-.7-.2-.8-.7-.2 .4-.9-.3-.5 .4-.5-.3-1.6-.3-1.2-.3-1.4 1.2-.4 .1 .5 1.5-2.1-.1-1.3 .4-1.6 .1-1.1 .3-1.9 .9-1.6 .4-.9 1.1"></path>
<path class="map-coast" d="M237 195.3l1.6-.2 1 .3 .9-.3 1.4 .6 1.7 .6 1.2 .6 .6-.2 .9 .4 1.5-.4 .8 .5 2 .2 .9-1.7 1.2-.6 .5 .2 1.5-.7 .7 .2 .5 .5 1.2 .1 1.1-.9 .7-.3 .6-1 .7-.3 .8 .1 1.3-1.4 2.1-1.2 .5-.8 .7-.2 1.3-.2 2.1 .3 1.1-.3 2.2-1.5 1.6-.6 0 .3 0 3.7 .1 3.1-.1 3.2 .2 2.9 0 5.1-.3 1.5 .1 1.6 .5 3-.4 1.8 .9 .2 0 .6 .7 1 1.3-.6 1 0 .5-.4 .4-.6 .8-.5 1.5-1.5 .7 .1 1.7-.9 1.6 .6 1.9-.8 1.3 .3 1.7-.4 .6 .1 1.7 1.1 .8 .9 1 .1 .5 2.7 .4 1.1 .4 .4-.3 .5-.3 1.2 .2 .5-.3 .9 1 1.1 .2-.1 .7 1 0 1.2 1.1 1.2 .7 .4 2.4 .6 .7-.1 .9 .2 .9 0 1.5-1 .6-.2 1.7-.2 1.5-.3 .5-.3 .8 .3 .8 2.1 1.2 1.8 .8 .3 1.6 1.3 .9 0 .5 .3 .1 1.3 .4 1.2 .1 1.2 .6 .8 .2 1.5 1 1.3 2.2 .6 1.3 .9 .9 1.1 2.3-.3 .5 .5 1.1-1.3 1-.9 1.3 0 1.8 .8 .8-.5 .7-.1 .9-.9 .4-.6 .7-.2 .9 .9 .3 0 1.3-1.2 1.2-.6 .8 0 .1 .9-.6 .7 .2 1.1-.5 1.1 .6 .3 1-.5 .8 .9 1.2 2.7-.6 1.1-.9 .5-.8 .2-.1 1.1-.6 .4-.3-1-.9 .2-.5 .8-.4-.1 0 .8 .3 .4 .8-.1 .2 1.1 .3 .3 .2 1.2-.5 .4-.3 .7 1 .8-.1 .7 .7 1.4-.2 .4 .4 .6 .5 .2 .4-.4 1.6 .6 .2 .8 .4-.1 .7 2 .4 .9 .6 .1 .9 .7 .2 .5-.2 .8-.7 .8-1.2 .9-.4 1-.5 .1-.9-.6-1.8 0-2.3-.1-4 1-1 1.2-.1 1.6 .2 1-1.2 .8-.1 1.4-.8 .4-1.5 .4-1.7 1.1-1 .9-1.8 .1-1.2 .4-.1-1.3-.9-.6-2.9 1.9-.9 1.2-.4 1.1-1.2-.2-1.7 1.4-.6-1.1-.2-1.6-.6-1.5-2.1 0-1.6-2.3-.7 .7-.3 .9-2-.1 0 .6-1.8 .9-1.2 1-.3 .5-1.2 .4-2.1 1.6-.2 .4 .5 .5 .7 1.8 1.2 .9-.3 1.2 .8 .7-.4 .6 .6 .5 .5 .8 .3 0-.2 .7 .1 1.4-.7 0-.5 .3-1-.3-.4 .2 0 .4 .9 .8 .5 1 .7 0 .1 .8-.1 1.4 .8 1.4-.5 .4-.1 2.6-.4 3.9 3.6-2.7 .7 .1 .6 .7 1.2 .1 .6-.5 .6 0 .6-.9 .6 .5 1.5 1.7-.2 .6-.6 .2 .7 .8 .6 0 1.9-.5 2.9 2.1 1.4 1.1 .7-.7 2.2-1.6 .7-.8 .9 .7 5.2 2.1 .4 .8 1.3 .4 3 2.4 1.2 .7 4.4-1.5-.8 4.2 7 5.3 3.1 2.4 2.8 .8 5.1 1.4 1 .4 3 .8-.5 2.6-1.5 1.2 8.5-1-.1 2.9 .5 3.2-1.5 1.9-1.2 1.8 .5 2 1.3 1-1.6 1.2-2.5 1.4-.9 3.7-3 1-4.5 1.9-4.5 2.9-2.8 1.2-.9 7.4-2 .6-.2 .8 2.9 0 1.4 2.5 1.7-1.2 1.5-.4-.3-3 2.3-.4 4.4-.2 1.5 0 1.2 1.6 3.9 1.6 11.1-1.7 3.2-.5 5.1 2.4 1.1 .3 3.3-2.2 1.7-1.3 .6 0 3.4-1.9 .6 0 .7-.5 1.4-1.4-.3-.5 .5-.3-.3-.5 1.3-.6 .6-.1 1.1-.6 1.9 .2 .8 1.3 .9 .3 .9 .7 .4 .6 1 .1 0 1.2 .6 .2 .6 .6-.5 1-.5 .2-.9 1.4 .9 1.6 .4 .1 0 1.1-.9-.4-.4 .2-.5 1.1-.6 .1-1.1-.4-.4 .3-.1 .8-.7 .8-1-.5-.5 .2 .2 1.1-1 .2-.6 .6-.2 1.8-.4 .4-.1 .6 .7 .7 .8 .5-.2 .5 .4 .4 .7 0 .2 .5-.3 .2 1.4 1.1 1 0 .3-.4-.8-.5 .2-.5 1.3-.3 .5 .4-.2 .6 .5 .7 .7 .3 .7 .9 0 .4 .5 .1-.1 .6 .7 0 .8-1.2 1.4 .8 1-1.1 .4 .4-.3 1.2-.3 0 .4 1.6-.1 .9 .2 .3-.1 1.4-.4 .6-.9-.2-.1 1-.4 .2 .5 .9 .4 0 .7 1.6 1-.2 .3 .4 .1 1.1 .4 .5 0 1.1-.5 .4-.4-.4-.5 1-.6-.1-.2 .6-.4-.2-.3 .8 .6 .3-.4 .5 .5 1.2 0 .6 .4 .6 1-.1 .6 .3 1.6 .4 .2 .9 1.5 1 1.9 .3 1.3-.2 .8-.4 .9-.8 .3-1 .6-.6 .5-.2 .5 .6-.7 1.4-.9 .9 .1 .3-.4 1-1.6 .4-.5 .3-1.8 .2-1.2 .5-.3 .4-2.7-.7-1.1-.5-1.5-.8-.9-.3-1.2 .3-1.3-.6-.7 .2-1.8-.1-.8 .5-.1 .9-.9 .9-1.1 .6-1.5 1.3-.3 1.2-.4 .6-.5 2 0 .8-.6 1.5 .1 1-2.3 2.6-.3 .6-1.5 1.4 .1 1.9-.8 1.9 .5 .7-.2 .9-1.2 .4-.7 .6 .5 1.1 .2 .7 .6 .2 1.4 1.4 1.8 1.1 1.9 .8 2 .9 2.8 .1 1 .5 .4-.2 .7 .7 1.2 .4 1.7 1.3 .8 .1 .9 .5 .3 .8 1-.4 1 .1 .5-.6 .6 .4 1-.1 1.2 .7 .5 .8 .8-.2 .7-.5 .3 .2 .8-.3 .6 .4 .8 .2 .4 .5 .6 .3 .2 .7 2 .2 .4 .3 .5 0 .6 .4 .7-.3 0 .5 .7 .1 .2 .5 .6-.1 1.6 .5 .5-.2 .5 .5 0 1.2 .3 .9 .3 .4 1.3 .5 .3 .7 .8 .5 .8 .3 .1 .5 .4 .4 .3 1 .4 .3 0 1-.6 1-1 .6-.3 .4 .6 .7 .1 .7 1.7 .2 .6 .3 .3-.4 .8 .3 .2 .9 1.1 1 1.5-.1 1.8 .1 .7-.3 2.1 .3 .5 .3 0 1.5 .4 .5 0 .7 .6 1.4 .4 1.2 0 1-.4 1-.5 .4 .1 2.1-.2 .8-.6 .7-.7 .6-.1 1.6-.7 1.1-.4 .4-.6 1.3 .1 .9 .5 1.1 .4 .4-.5 1-.9-.4-.9 .3-1.5 2.4-.8 1.5-.8 1 .7 .4-1 1.7 .3 1.4 .4 .5 1.7 0 .3 .6-.1 1.3 .8 1.7-.2 .8 .4 .7 .2 1.2-.2 .3-.1 1.5-1.9 .4-1.3 1-1.8 .2-1.2-.6-1.9-.2-1.1 .3-1.8-.7-2.1 .7-1.5-.2 .1 1.3-.6 .9 0 1.3 1 .7-.1 .6 .5 .6-.6 .5 .4 1.1 .9 .7 .9 .9 1.3-.7 1.2 .2 .2 .4-.3 2.5 .1 .7-.6 .8-.2 .9 .1 .8 1.1 1.2 0 .8-.8 .7 .2 .8-.3 .3 .1 1.8 1.4 .9 .2 .7-.2 .4-2.3 7.8-.1 1.8-.2 3-.3 6.1-.7 1.4-1.8 4.4 1.4 1.4-.1 .6 .7 1 .3-.3 .7 0 .5 .7 .3 1-2.3 1.8 1.5 1.2 .8 1.4 .6 .1 .8 .8 .7 .3 .1 .6 .9 1.5-.7 .9 .2 1.2-.1 .4-.8 .7-.1 .6-.4 .2-.7 .8-.1 1.2 .4 .6-.5 1.3 .2 .4-.4 .8-.4 2-.4 .6-.2 1.6 .1 .8 1.5 .3 .7 .5 .9 1.2-.6 .5 .2 .4 1.1 .6 .2 .5 .7 .1-.2-1.2 1-.7 .5 0 .3 .3 .8-.1 .2-.6 .8-.1 .6-.7 .6 .1 .2 .9-.3 2.8 .1 1.1 .7 .5 1.6 .7 1.6 1.7 1.1 0 .5 1 .5 1.5 .7 .2 .2 .6-.5 1.7 1.1-.1 .3 .9 .6 .4 2 .5 .8-.1 1.5-.8 .5 0 .8-.5 1.3 .5 .6-.1 .3 .8 1 .2 .5-.4 1.3 .2 .9 .6 1.2 .2 .4 .9 1.5 .3 .4 .8 .5-.6 .5-.1 .9-.6-.1-.4 .6-.5 1.2 0 .5-1.1 .6 .1 .3-.8 1.1-.3 .9-1.3 .6 0 1.6-.9 .6 0 .8-.5 1.9-.1 .5-.9 .8-.3 .9-.8 .2-.6-.2-.8 .4-.9-.6-1.3-1.5-1.2 2.8-.6 .8-.8 .7-.3 .2-.8 .5-.6 1.4-.3 1.5-.8 .9-.9 .7-.4 .3-.7 .6-.4 .1 .3 1.1 .7 .4-.9 .6-.5 .7-.1 1.2 .1 2.1-.5 1.7-1.8 2.5-1.3 1.3-.5 1.3-.9 1.1-1.3 1.1-1 .6-.3 .8-.8 .7-.3 1-.7 2.3 .6 1.9 .2 .4-.4 1.1-.1 .2 .5 1.1 .4 3.7-.1 1.9 .4 .2 1.1 0 1.6-.6 .3 0 .6-.6 .3-.5 1.4 .3 .3 0 .8-.4 .5 0 1 .7 .6 0 .8 1 .4 .1 1 .8 .8-.1 .6 1.1 1.5 .5 1 3.5 4.6-1.2 .9 .6 6.3 1-.4 0-.6 .9 .1 .1-.6 .5 .5 1.3 0 .7-.4 .9 .9 .6 .2 1.5 3-.3 .6-.8 .1-.5 .8 0 .4-.8 .3 .3 1-.4 1.4-.8 .4-.3 .5-.2 1-.4 .8 .1 1.5-.4 1.1 .1 .6-.3 1 .1 1.1 .2 .6-.3 1.4 .2 .7-.4 1.3 .6 .5-.1 2.2-.6 .4-.6 .2-.4 1.1-2.4-.6-.5 .1-.9-.6-.3-.8-2.1 .2-.7 .3-.5 .7 .1 .3-.6 .3 .1 .4-.7-.1-.8 .6-1 .1-.5 .5-1-.5-.8 .1-.3 1.1-.4-.1-.7 1.6 .3 .3 .3 1.5-.2 1.9 .2 .2 2.1 1.6 .5 .1 .8 .7 .7 .8 .1 .9 1.7 .6 .7 1.4 .7 .8 1.5 1 .2 .6 .8 .9 1.3 1.9 .6 .3 .8 1 .1 1.3-.6 1-.5 0-.3 1.1-.6 .3 .5 .7 1 .6 1.3 1.2-.5 .3-.6 1 .2 1 1 .1-.4 .7 .5 .8 .4 .9 .8 .7-.3 1.2 .2 .1 .2 1.3-1.2 1-.9 1.2-.5 .4-1.7-.2-.6 .5-.1-.3-.7 .3 .4 .9-1 .8-.3 .7-.9 .7-.8 1.4 .3 .9-.8 .5-.4 2.7-1.2 .5-.4 .8-.9 .4 0 1.7 .5 2.6-.7 0-.1 1.1-.3 .5-.7-.1 1 2 .4 .2 .2 .6 1.4 .9 1.4-.2 .8 .4 0 1.3 .2 .5-2 .5-.3 .6-.8 .3 .5 .9 .5 .6-.4 1.1 .2 .5-.6 .5 .1 1 .2 .8 .4-.2 1.3 0-.1 .8 .5 .3 1.2-.1 .4 .8 .3 .1 .7 1-.2 1.3 .2 .9-1.1 .5-.5 0-.3 .8-.4 .4-1.6 .4-1.3 .1 .4 1.5-.1 .6 .9 1.5 .8 .4-.6 .7-.6 1.1 .1 .9-.4 .3 .1 .7-.6 .5-.5 1.2 0 .7 .5 .3-.1 .5 .3 1.7-.6 .1-.5 .8-.5-.1-.9 .5-1.4 .1-.4 .4 .5 .4-.2 .8 .1 .7-.3 .5-.4 1.6 .5 .4 .5 1.6-.8 .9-1.7 3.6-.1 .8-.5 .4-1.1 .4 0 1.2-.8 .1-.7 1-.1 2.5-1.1 1.6 0 1 .4 .7-.4 .7-.6 .1-.7 .9 .2 .4-.3 1.1-.4 .5 .9 .6 .8-.3 1.8 .5 .9 .5 .5 .1 .4-.6 1.5-.4 .2-.8 1.1 0 1.2 .2 .3 .6-.1 1.3 1 .9 .6-.2 1.1 .8 0 1.1 1.4 1.4 .9 .7 .3 .4 .6 .1 1.2-.9 2.2 .4 1 1.1 .2 .4 .6-.1 .5 .6 1.3 .3 .6-.9 1 .2 .7-.8 2.1-1.2 .1-.9 .7 0 1.2-1 .1-.4 .8-.7 1.6-.4 .9-.1 .6-.4 .9 .9 .6 .2 .7-.6 .3 .5-.7 .4-.4 .6 .4 1-.5 .7 .4 .6-.1 .6 1.5 .3 1.1 .6 .4 .6 .6-.8 0-.7 .7-1.7 .5-.6 .3-.8 1.2-2.2 1.4 .5 .3 .4 .7 .1 .1 .8-.8 .1-.3-.5-.8 .8-.5 1.7 .5 .3 .6 1.4-.4 1-1.2 .3-.5 1.2 .4 1 .1 .7 .7 .3 1.2 .1 .9 1.5-.2 .9 .2 2.5 .6 .1 1 1 .1 .7 .7 .4 .8 0 1 1.3 .9-.2 1.7-.9 .7-.7 .5 .5 .1 .7-.6 .8 1 .6 .7 .1 .7 .7 .2 .6-.6 .7-.4 .1-1.5 1.3-.4 .8-.1 1.8 .3 .6-.1 1 .6 .3-.8 1.4-1.5 .8 .3 1-.3 .5 .3 .5-1.2 .8-.8 .3-.4-.2-.9 .6-.7-.2-.3-.7-1.5-.7-.8 .6-.7 .8-.5 1.3-1.5 1.4-.2 1.5-.6 1.1-.4 1.4-1 .6-.6 1.5 .4 1.1 1.2 1.3 0 .4-.9 1.5 .4 .9-.4 .5-.8 .2-.3 1.8 .4 .2 0 1.1 .3 .8-.1 .8-.3 .2 0 .7-1.4 2.5-.7 .6-.2 .7 .1 1.4-1.1-.1-1 .6-1-.1-.4-.4-1-.1-1 .2 .1 1.5-.6 0 .1 .4 .8 .8 .2 1-.7 1.2 0 .7-.7 .6-.5 .8-.9 .1-.2 .5-1.2 .1-.2 .7 .4 1-.2 .5 .6 1.6 .5 .8 .1 1.4-1.4 .3 .3 1.2-.4 .8 .2 1.6-.7 .9-.4 1.1 .5 .7-.3 1.2-.9 .6 .4 1.4 .9 1.6 .4 .2 0 1-.3 0-2.2 2.5 0 1-.8 0-.6 .4-1.6-.1 0 .7-1 1.4 2 1.4 .6-.2 .3 .6 .2 1.2 .3 .3 0 1.2-.4 1.3 0 1.2 .4 .8-.2 .4-1.2 .8-.1 .9-.9 .8-.7 .3-.3 1.1-.9 2.1-1.2-.1-.3 .4-1.9 1.2-.6 .2-.4 .8 .1 .7-.4 .6-1.1 .4-.2 .8-.8 .3-.7 0-.4 .8-.3 1.5-.7 1.1 .4 1.7 .3 .4-.2 .5-.6 1.5-1 1-.8 .9-.4 1.8 .5 .5-1 .6-1.1 .2-.7-.8-.9-.1-1.3 0-1.5 .5-.8 1.6-.7 .4 .4 .7-.2 .7-1.4 1.4-.4 .2-1.3 .1 .6 .8 .3 .8-.3 1.1 .7 .5 .9-.1-.2 .8 .5 .6 .1 .5 .6 .8 2.6 .8 .1 1 .3 1 .1 1.1 .5 1.8 1 0 .6-.3 1.1 1 .2 1.5 .7 .3 .5 1.3-.7 1.7 .7 1.6 0 .5-1 1.2 .5 1 1.4-.1 1.9 1.3 .9 .3 .9-.3 .6 3.2 1.5 .1 2.3 1.2 .4 .7-.4 .6-.2 1.4 .6 .6 1.2 .7 1.9 0 .3 .2 .3 2.2 .2 .8-.6 .4 0 .5 .8 .8 .5 .1 0 .9-.5-.1-.2 .6 1 1.7-.9 .8-.3 .8-.9 .6-.5 1.2-.6 .5-.3 .5 .3 1.2-.2 .4-1 1.1-1 .2-.5 .3-.8 0 .2 1.6-.5 .6 .2 1.5-.3 1.4-1.2 .2-.9 1-1.2-.2-.3 .3 .3 .8 .8 .8-.1 .6-.5 0-1.2 .7-.8-.7-1.4-.3-.6 .3 .7 1.3-.7 2.8-1 1.2-.4 .2-.9-.2-.8 .3-1.2-.6-1.2-.9-.4 .5 .1 1.2 1 1 1 1.5-.5 .9 .8 1.2 0 .6 .8 .4 .4 .8 .8 .1 1.1 1 .2 1.2 1.2 2 .3 .8 .7 .8 .3 1.1-1.4 2.5 .6 .6 1 .6-.1 .6 .9 .8 0 .5 .5 1.3 1.3 .9 1 1.2 .9-.2 .1 .6 .6 .4 .4 1.1 .1 .8 2.1 1.1 .3 1.2 0 1.6 .2 1.2 .8 1 .9 .2 .6 .7 0 .8 1 .7 .4-.2 .7 1.1-.1 .6 .6 .5 .3 1.4 1 1.4-.2 1.4 .8 1.1 1 .8 .3 .9-.6 .7-1.2 1.1-.2 1-.6 .6-1 2.5-.4 1.7-.6 1.2-1.1-.1-.1 .3-1.2 0-1.1 .7-.4 1-.9 .2-1.8-2.3-.5-.3-1-.4-.6-.4-1.7-.1-.7 1.2-1.9 1.4 .5 .9 .7 .6 .9 .5 .4 1.4-.4 .3 0 1.5 .3 .4 .2 1.2 1.5 .9 1.4 1.6 0 1.2 .3 .5-.2 .7-.7 .3-1.7 0-.4 .3-.8-.2-1 .2-.8 2-.5 .8-.9 .6 .2 2-.6 .6-1.8 2.3-.8 .5 .1 1.2-.3 .7-.7 .4-1.1 1.1-.8 .6-.3 .5-.6-.9-.9-.4-1.6 .5-.5 .6 .2 .8 .7 0 .1-.3 .9 .3-.1 .5 .3 1.2-.2 1-.9 .7 0 .5-.5 .5-.1 1.3 .7-.3 .2-.7 .5 .1 1-.4 .5 .2 .2-.7 .5 0 .2 .7 .8 .3 0 1.1 .2 .8-.9 .5-.9 1.1 .6 1 0 .8 .5 .2 1.2 1.6 .7 .5-.6 .2-.5 .6-.8-.1 0-.8-.5-.2 .1-1-.2-.6-.4 .2-3 .8-.6-.2-.2-.6-.6 0-.4 .5-1.3 0 0 .4-.9 .3-.6 0-.7 .3 .1 .5-1 .3-1.2 .1 .1 1.1 1 .8-.3 .7-1.4-.2-.4 .3-.3 .9-1.7-.5-.8 .1-.2 1.5-.4 .1-.6 1.3-4.1-3-1.6-1.4-2.1-1.6-3.8-3.3-3.2-2.6-1.8-1.2-.6-.3-1.2 0-.4-.5-.1-.6-.9-1-1-1.6-1.7-1.3-1.1 .3-.5-.2-.2-.6-1.1-.7 0-.2-.7-.5-.1-.4-.8-.8 .2-1.1-1.2-2.6-1.2-2-1.3-1.5-1.3-1.8-2.4-3-7-8-2.2-2.7-1.7-2.1-.7-.9-2.4-3.1-2-2.4-6.1-7.7-3.3-4.1-2.5-3.2-3.6-4.5-2.9-3.7-5.2-6.6-1.9-2.1-.2-.4-1.3-1.4-2.3-2.9-2.7-3.3-.9-1-.9-1.2-1.5-1.8-.6-.4-.3-.9-1-1.4-.4-1.2-1.8-2.7-.5-.9-1-1.4-.6-1-1.9-2.6-.7-.5-.2-.5-.7-.8-.8-1.1-.5-.4-.6-1.3-1.4-2.1-2.1-2.7-1.3-1.2-1-1.2-.6-.8-1.7-1.8-3.4-2.8-1.5-1-1.8-.9-1.6-.4-.6 .1-.8 .5-.6-.8-.6-1.2-.9-.6-.5-.6-.8-1.3-.4-.3-1.2-2.4-.2-2.8-.5-1-.1-.6 .5-.1-.2-1.1-.6 .3-.3-.9-.3-2.1-1.1-2.4-.6-1.7 0-.9-.8-3.2-.4-2.1-.3-.9-.9-3.2-1.9-4.6-1.1-2.5-.5-1.4 0-.4-1.7-3.5-.7-1.7-3.6-7.3-.4-1.1-1.5-3 .1-.3-.3-1.2-.2 .2-1.7-3.7-1.1-2.3-2.3-4.8-1.1-2.7-2.3-5.1-3.1-6.7-2.4-5.6-2.3-4.7-1-2.5-2.1-4.5-.8-2.2-1.3-2.7-2.1-4.4-.9-2.2-1.3-3.4-1.7-5.7-1.2-4.2-1.5-6.3-.4-1.7-1.3-5.4-.8-4.2-.4-2-.5-2.9-1.2-8.3-.6-6.2-.3-2.1-.3-2.7-1.1-9.9-.2-2.8-.3-1.9-.5-5.5-.4-4.2 0-.5-.7-4.9-.5-2.8-.7-3.9-.7-3.8-.3-2.2-.9-4.2-.8-4-.3-2.4-1.2-5.1-.6-2.3-.6-1.5-1.4-4.1-1-2.4-.3-2.5 .8-.7-.4-.3-.8-1.3-.6-.2-.4-.4-1.5-3.7-.1-1.1-.6-.3-.3-1.1-.5-1.6-.7-2.6-.3-.2-.9-2.9-.8-2.4-.3-.5-.7-2.5-1-4-.3-.7-1-4.2-.5-2.5-.5-1.9-.3-.6-.9-3-1.4-3.9-1-2.5-.4-1.9-.7-.9-1.1-3.3-.5-1.3-1-3.1-1.8-5.9-.5-1.2-.6-2-2-6.9-.6-2.8-1.8-6.2-1.2-3.5-1.8-5.2-.3-.7-4-9.8-2.8-6.3-1.2-2.5-3.7-7.2-1.3-2.2-.1-.8-.5 .2-.7-1-2.5-5.5-3.4-8.2-1.3-3.3-2.2-5-1.4-2.8-2.2-5.2-.8-1.7-2.8-6.1-2.4-5.3-1.1-2.5-1.3-2.7-1.2-2.9-1.6-3.5-.7-2.5-.9-1.5 0-.8-.5 0-.3-1.1-1.4-6.2-1.5-7.1 0-.6-1.1-5.6-2.4-10.8-.7-3-.4-.6-.5-2.7-.7-2.8-1.3-5.4-.1-1.5-.3-.8-.6-2.9-.8-2.2-.3-1.5-.3-.5-.5-2.5-.3-.7 0-1-.3-1.3-.2-.3-.6-2.3-1.1-3.4-.6-1.6-.5-2-.6-1.9-.9-1.8-.2-.3-1.7-4-.8-1.4-.7-.3-.8-1.2-.4-.2-.3-.6 .3-.4-.7-.7-.1-.8-.6-1.5 .1-.3-.4-.7-.7-1.9-1.2-2.9-.3-1.5-1.3-3.2-.1-1-.9-2.2-.6-2.1-.5-.7-1.2-4.5-1.4-4-.7-1.5-.3-1.2-1.2-3.2-.5-.9-.8 0-.9-.5 0-.8-.4-.5 .2-.4-.6-.7 .5-.6-.2-1.2 .1-.7-.6-1.5-.1-.6-1-2-1.6-3.9-1.1-2.4-.4 .1-.3-.8-1.8-3.9-1.1-2.2-1.3-2-1.5-2.7-.6-.7-.6-.3-.3 .3-.6-.5-2.4-2.3-.7 .1-1.7-1-1.5-.4-.3 .4-1.4 .4 .1 .5-.9 .2-.8-1.8-.7-.8-.9-.2-.3 .3-.9-.8-.1-.5 .6-.4-.3-1.8-.6-1.1-.1-.8-.4-1.2-.4-.7-.7-1.7-.2-1-1.1-2.9-1.5-4.5-.9-2.2-.5-1.8-.7-1.8-.4-1.4-.4-1.1-1.1-3.1-1.7-4.5-.2-.7-.7-1.5-.4-1.2-2.8-6.2-.3-1-1-2.1-1.3-2.3 .8-.5 .4 0 .1-1.3 .5-.6-1.1-.9-1.1 0-.2 .7-.7 .4-.5-.6-.7-.3-1-1.7-.8 0 .2-.4-.4-1-1.5-2.2-.7-.6-.7-.1-.5 .3-.7-1.1-1.2-1.3-1-.7-.5-1.1-1.6-1.4-.6-1.1-1 0-.5-.6-1.1 .4-1.7-1.3 .3-1.3-.7-.8-.9-.3-.1-1.3-.2-.6-1.9-3.1-.8-.8-.5 .1-1-.5-.6-.6-1-1.4-.2-.4-2-2.2-.4-.8-.7-.7-.7-.2-.7-.6-.6-.9-1.6-1.9-.9-.8-1.5 .1-.4 .5 .5 .7-1.4 .1-.6-.1-1.4-1.3-.7-.3-.1-.9-.5-.5 0-.6-1.8-2.6-2.1-2.5-2.4-2.5-.8-.2-.2-.9 .4-.9-1.4-2-1.5-2.3-1.8-1.8-.6-.2 .8-.6 .5-.1-.2-.5-1-.1-.2 .4-1.4-2.1-3.3-4.9-1.2-1.7-2.6-3.4-.2-.5-.8-1-1.6-1.4-2-1.4-.9-.4-1.4 .8 0 .8-.4 .6-.8 .4-1.6-.2-.5 .9-.7 .5-.6-.2 0-.7-3.7-7.6-1.8-4.8-1.2-3-2.3-5-1.1-3.1-1.6-4.2-.6-1.4-.4-1.4-.2-.3-.5-1.4-1.8-4.7-.4-1.2-.6-1-.5-1.7 .2-1.7-.9 0-1-2.1-.3-1.1-.9-2.3-2.1-5.6-.5-1.6-.7-1.3-.2-1-.9-2.3-2.1-4.9-.9-1.8-.2-.9-.9-2-.6-1-.4-1.4-.6-1.2-.5-1.5-2.3-4.9-.9-2.2-.9-1.7-.7-.3-.8 .3-1-1.9-.8-1.8-1-2-1-.2-.3-1-1.8-4.1-.7-1.3-.6-.8-1.3-3.2-.6-1.4-1.1-1.9 .1-.6-.6-.5-1-2.3-.7-1.1-2.1-5.6-.4-1.1-2.5-6.3-.5-1.1-.6-1.7-2.6-6.3-.1-.6-.8-.6-.1-1-1-2.9-.2-.2-1.2-3.6-.6-1.1-1.2-2.8-.5-1.1-1.3-3.2-2.6-6.1-.6-.2-.9-2.7-.7-1.7-.4-1.4-.7-1.3-1.4-3.9 0-.4 1 0 .6-.2 .4 1.4 1.2-.1 .6 .3 2.3-1.8 1.5-.1 .6-.7 2.1-1.2 .7-.1 2.4-1.5 .8-.1 .9-.3 .4 .3 1-.1 1.7-.7 .2-.3 1.6 0 .3 1.2 .7 .1 .2-.6 .5 .1 0 1 .4 0 1.6-.6 1.3-.1 .1-.6 .6 .2 .5-.3 1-1.2-1-1.2 .8-.4 1 1.3 .6 .2-.1 .6 .9-.5-.5-.4 .7-.3 .4 .3-.5 1.3 .1 1.4 .6 1.5 .7 .7-.8 .4-.2 1-.4 .5-.8 .3-.6 1.2-.6 .5-.2 .6-1.3 1.2-.5-.2-.2 1.1 .5 .8 .3-.6 .6 .1 .1-.6 .4-.2 1.6 1.7 1.2 .2 1.7 .7-1.8 1.7-.9 .1 0 .7 3 .5 .8-1.5 1.7 .4 1-.4 .5-.5 1.1-.1 .8 .7 .4-.5 .7 .5 1 .1-.4 .6 0 .5 .7 .9 .1 .9-.5 0-.4 .8 1.1 2.2-.3 .6-.3-.4-.9-.4-1.1 .4-.1 .9-.5 .7 .6 .8-.4 .6 .4 1.5 .7 .9 1.4-.5 .4 .1 .4 .8 .3-.2 0-.8 .5-.1 1 1.3 1-.1 .7-1.4 2.8-.9 .2-.7-.4-.7 0-1.7-.5-.7 .4-.5-.8-.4 0-.3 1-1.1 1.4 .9 .2-.2 1.5 .2 1.2 .6 .3 .9 0 .4 .7 .1-.1 .5 .5 .7-.3 .7 1.7 .3 .6 .4 .2-.5 .4-.1 .7 1 .9 .2 .4-.4 .8 .2 .4-.8 .5 .5 .4-.1 .5-.7 1.2-.2-.7 1.5 .2 .6 2.6 .3-.7 1.5-.8 1.4-.6 .6-.4 1.4-1.6 .7-.9 .6 1 .9 .2-.2 1.4 2.2 .7 1.2 1.4 .6 .7-.4 1.3 .4 .6-.5 1.5-1.5 .6-.3 .6 .2 .6-.3 1 .4 .1 .2 1.7 .1 .3 .5-.4 1.8-.5 1.1 .5 1.1 1.2 .3 .2 1.2 .5 .5-.5 1-1.3 .5-.1 1.2 1.5-.7 .4 .2 0 .8 .4 1 .1 .9 1.1 .3 .6 1.6 .7-.2 1.4 .4 1.5-.3 0-1.6 .3-.2 0-.6 .6 .2 1.7-1 .6-1.1 .5-.2 .5-1.4 .9-.3 1-2-.1-.8 .4-.8 .7 0 1.2-.8 1.2 .4 .9 1.2 .8 .2 .4 1.8 .8-.2 .8-.7 .6 .2 .8 .9 .3 1.1 1.1 1.4 .4-.3 2 0 .7-.3 .3 .3-.1 1.5-.3 .6-1.7 .9-.5 .9-.4 .1-.5-.8-2.6-1.1-1.2 0-.8-.3-.9 2 .1 .4-.4 .5-1.3-.5-1.2 .6-.2 1.1-.4 1.2 .4 .8-.3 1.4 .3 .5 .5 1.3-.1 1 1 .9 .2 1.2 2-.1 .5-.1 .9 .4 .2 .4 1.2-.2 .4 .2-.2 2 .3 1.4-.1 .6 .6 .4 1.5 0 .3 .3-.3 .4 .2 .6 1.4-.1 .6 .2 1.7-.5 .4 .6-.1 .9 .8 .8-.3 2.3 .5 1.4 .7 .5-1.1 1.1 2 .3 1.2-.4 1.5 .2 .5-.2 .1-.5 1.1-1.2 .2-.6 .7 .1 .4-.5 .1-.7-.3-.6 0-.8-.6 0-.1-1.1 1.2-.3 .8-.4 .9-1.2 .1-.3 1.1 0 .9 .6 .6-.8 .7-.2 .6 1 .5 .3 1.1-.2 .7-.7 1 .4 .5 1.1-.3 .4 .7 1 0 2 .9 1 0 1.3-.3 .5-1.6 .2 0 .8-.5 .8-2 .8-1 0-1.3 .7-.1-.7-.6-.1-.7-.6-1.2 .3-1.3-.7-1 .7-.4-.3-.6 .3 1 1.7 0 .7-.3 .6 .5 .9 0 .5-.5 1.5 .2 .7-.6 2-.1 1 .9 .8 .3 1.3 0 .5 1 .4 .6 1.1-.1 .3 1 .3 .4-.3 1.3 .6 .5 .5 .3 .7 .9 .8 .3-.4 .6 .7 .4 .1 1.5-.3 1.8 1.5 0 1.2-.2 .6-.2 1.8-.9 1.6-.9 .1-.1 .7 .9 1.3 .2 2.2 .5 .1 .4 2.3 .7 1.1 .7 .7 .9 0 0 .6-.6 .2-.1 .6-.7 .2 0 .7-.9 .9-1.4 .8 .1 .4 1.4-.3 .6-.8 .7-.1 .1-.4 .6-.3 .5 .4 .8-.2 .7 .3 1.3-.1 3 .7 .8-.9 1.3-.5 1.2 1 .9 .2 .2 .6 1.1 .7 .3 1.1 .9 1.3 .6 1.2 .9 .1 1.5 .3 .3 .8-.2 .6 1.2 .9 0 1.6 1.7 1.4-.2 .7 .5 .7 .1 .9 .8 .3 .7 .7-.3 1.2 1 1 1.2 .5 .5 .5-.1 .8-.4 1-.5 .5-.6 .2 .1 .9 .3-.3 .5 .3 .9-.1 .3 1 1-.1 .4 1.1 .9 0 .5 2.1 .7 .2 .2 1 .5 .6 1.6 .4 1.3 2.3 .4 1.1 1.3-.3 .2 .5 .7 .3 .6 .6 .3 .9 .4 .1 .4-1.4 1.4 .2 1-.4 .9 .6 .9-.7 1.2-.1 1.2 .7 1.1 .9 1-.1 .6 1.3-.2 .9 .8-.1 .5 1.5 0 1.6 .7 .8 .1 1-.3 .5 .5 .6 0 .6 .8-.1 .1 .5 1.1 .9 .5 .8 1.4 .6 2.1-.2 .6-1 .7-.2 .9-1.4 1.8-.1 .4 .3 1.2 .2 .1 .7-.2 1.1 0 .9-.1 .7 .9 .1 .9 .4 .5 0 .4 .6 .5 .3 .1 .9-.4 .1 .1 .7-.3 .5-.1 1.3 1.2-.1 1.1-.5 .5 .1 1.8-1.4 1.7-.2 .7 .3 .4-.7 .6-.5 2.3 .2 1-.3 1.3 .4 1.6 0 .9-.3 1.1 .5 1.2 0 .5 .5 .9 .2 .3 .8-.3 .3-.4 1.3-.4 1 0 1.3-.2 .3-.7-.1-.1 .4 1 1 .5 1.6 0 1.2 2.1 1.8-.2 1.3 1.2 .5 1.5 1.4 .1 .9-.6 1.6 1 0 0 1.3 .1 1.1 .4 .9 .6 .8 1.5 .7 .5-.4 .3 .3 1.3-.2 .5 .9-.3 .7 .4 0 .7 .7 .1 1.2 1.1 1.5 1.2 .2 .7 .5 .6 .7 .4-.1 1.8 .8 1.1-.5 1.5 .7 .9 .7 1.8-.1 .6-.3 1.2 .1 .7 .4 2.1 .4 .8 .8 1-.1 .5-.5 .4 .3m-86 38.8l-1.1 .7-.2 .4 .5 .2 .3 1.2 1 .6 .3 1.3-.3 1.7-1.8 .1-.2 .8-.5 .3-.4 .6 .1 1.3 .4 .9 .6 .2-.3 1.1 1.2-.1-.7-1.1 .8-.7 .3 .7 .7 .1 1-.4 .4 .4 .8-.7 .6-.1 .2-.5 .1-1.3-.9-.6-1.4-.5-.6-1 .2-1.2 .3-.8 .1-1.6 .4-.5-.5-.7-.6 0-.8-.8"></path>
</g>
<!-- District labels (upright) -->
<g class="district-labels" id="labels">
<text font-size="15.9" x="378.7" y="462.8">Palakkad</text>
<text font-size="15.8" x="496.1" y="598.1">Idukki</text>
<text font-size="15.0" x="234.9" y="397.1">Malappuram</text>
<text class="has-centre" font-size="14.3" x="378.9" y="587.0">Ernakulam</text>
<text font-size="14.3" x="316.9" y="522.4">Thrissur</text>
<text class="has-centre" font-size="14.3" x="86.4" y="237.3">Kannur</text>
<text font-size="13.9" x="491.9" y="733.3">Pathanamthitta</text>
<text font-size="13.6" x="531.1" y="797.3">Kollam</text>
<text class="has-centre" font-size="13.5" x="182.9" y="334.5">Kozhikode</text>
<text font-size="13.2" x="434.1" y="665.7">Kottayam</text>
<text class="has-centre" font-size="13.2" x="572.1" y="869.0">Thiruvananthapuram</text>
<text font-size="13.1" x="208.9" y="264.3">Wayanad</text>
<text font-size="13.0" x="-10.9" y="160.1">Kasaragod</text>
<text font-size="12.0" x="434.7" y="761.4">Alappuzha</text>
</g>
<!-- Training centre pins (upright) -->
<g id="pins">
<g class="pin-wrap" transform="translate(86.4 210.3)">
<g aria-label="Kannur training centre" class="pin" data-centre="kannur" role="button" tabindex="0">
<circle class="pin-pulse" fill="none" opacity="0" r="11" stroke="#ed1d26" stroke-width="2"><animate attributename="r" dur="1.6s" from="11" repeatcount="indefinite" to="22"></animate><animate attributename="opacity" dur="1.6s" from="0.6" repeatcount="indefinite" to="0"></animate></circle>
<circle class="pin-dot" fill="#ed1d26" filter="url(#pinShadow)" r="11" stroke="#fff" stroke-width="2"></circle>
<path d="M0 -5.5a3.7 3.7 0 0 1 3.7 3.7c0 2.6-3.7 6.6-3.7 6.6s-3.7-4-3.7-6.6A3.7 3.7 0 0 1 0 -5.5z" fill="#fff"></path>
<circle cy="-1.8" fill="#ed1d26" r="1.4"></circle>
</g>
</g>
<g class="pin-wrap" transform="translate(182.9 307.5)">
<g aria-label="Kozhikode (Calicut) training centre" class="pin" data-centre="calicut" role="button" tabindex="0">
<circle class="pin-pulse" fill="none" opacity="0" r="11" stroke="#ed1d26" stroke-width="2"><animate attributename="r" dur="1.6s" from="11" repeatcount="indefinite" to="22"></animate><animate attributename="opacity" dur="1.6s" from="0.6" repeatcount="indefinite" to="0"></animate></circle>
<circle class="pin-dot" fill="#ed1d26" filter="url(#pinShadow)" r="11" stroke="#fff" stroke-width="2"></circle>
<path d="M0 -5.5a3.7 3.7 0 0 1 3.7 3.7c0 2.6-3.7 6.6-3.7 6.6s-3.7-4-3.7-6.6A3.7 3.7 0 0 1 0 -5.5z" fill="#fff"></path>
<circle cy="-1.8" fill="#ed1d26" r="1.4"></circle>
</g>
</g>
<g class="pin-wrap" transform="translate(378.9 560.0)">
<g aria-label="Ernakulam (Kochi) training centre" class="pin" data-centre="kochi" role="button" tabindex="0">
<circle class="pin-pulse" fill="none" opacity="0" r="11" stroke="#ed1d26" stroke-width="2"><animate attributename="r" dur="1.6s" from="11" repeatcount="indefinite" to="22"></animate><animate attributename="opacity" dur="1.6s" from="0.6" repeatcount="indefinite" to="0"></animate></circle>
<circle class="pin-dot" fill="#ed1d26" filter="url(#pinShadow)" r="11" stroke="#fff" stroke-width="2"></circle>
<path d="M0 -5.5a3.7 3.7 0 0 1 3.7 3.7c0 2.6-3.7 6.6-3.7 6.6s-3.7-4-3.7-6.6A3.7 3.7 0 0 1 0 -5.5z" fill="#fff"></path>
<circle cy="-1.8" fill="#ed1d26" r="1.4"></circle>
</g>
</g>
<g class="pin-wrap" transform="translate(572.1 842.0)">
<g aria-label="Thiruvananthapuram (Trivandrum) training centre" class="pin" data-centre="trivandrum" role="button" tabindex="0">
<circle class="pin-pulse" fill="none" opacity="0" r="11" stroke="#ed1d26" stroke-width="2"><animate attributename="r" dur="1.6s" from="11" repeatcount="indefinite" to="22"></animate><animate attributename="opacity" dur="1.6s" from="0.6" repeatcount="indefinite" to="0"></animate></circle>
<circle class="pin-dot" fill="#ed1d26" filter="url(#pinShadow)" r="11" stroke="#fff" stroke-width="2"></circle>
<path d="M0 -5.5a3.7 3.7 0 0 1 3.7 3.7c0 2.6-3.7 6.6-3.7 6.6s-3.7-4-3.7-6.6A3.7 3.7 0 0 1 0 -5.5z" fill="#fff"></path>
<circle cy="-1.8" fill="#ed1d26" r="1.4"></circle>
</g>
</g>
</g>
</svg>
</div>
</div>
<!-- Google Maps iframe (hidden initially) -->
<iframe class="centre-iframe" id="centreMap" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="about:blank" title="QIS Academy centre map"></iframe>
</div>
<aside aria-live="polite" class="centre-card">
<p class="eyebrow">Training Centre</p>
<h3 id="tcName">Select a location</h3>
<p class="centre-card__prompt">Click on any pin or highlighted district on the Kerala map to view centre details and location.</p>
<div class="centre-card__photos" id="tcPhotos"></div>
<div class="centre-card__rating" hidden="" id="tcRating">
<img decoding="async" alt="Google" height="20" loading="lazy" src="<?= Html::encode($tcSettings->frontendLogoUrl()) ?>" width="56"/>
<span aria-hidden="true" class="stars"><span class="stars__fill" id="tcStars">★★★★★</span>★★★★★</span>
<strong id="tcRatingNum">4.5</strong>
</div>
<dl class="centre-card__info" hidden="">
<div><dt>Address</dt><dd><a href="#" id="tcAddrLink" rel="noopener" target="_blank"><span id="tcAddrText">—</span></a></dd></div>
<div id="tcPhoneRow"><dt>Phone</dt><dd><a href="#" id="tcPhoneLink"><span id="tcPhoneText">—</span></a></dd></div>
<div id="tcHoursRow"><dt>Hours</dt><dd><ul class="hours" id="tcHours"></ul></dd></div>
</dl>
<a class="btn btn--red btn--block" hidden="" href="#" id="tcAddrCta" rel="noopener" target="_blank">Get Directions</a>
</aside>
</div>
</div>
</section>
<?php } ?>
<!-- ============ FAQ ============ -->
<?php
$recaptchaSiteKey = isset(Yii::$app->params['recaptcha.siteKey']) ? trim((string)Yii::$app->params['recaptcha.siteKey']) : '';
?>
<section class="section" id="faq">
<div class="container faq">
<div class="faq__content">
<header class="faq__head">
<p class="eyebrow">FAQ</p>
<h2>Frequently Asked <span class="text-red">Questions</span></h2>
</header>
<?php if (!empty($faq)) { ?>
<div class="faq__list"><?php foreach ($faq as $faqIndex => $faqItem) { ?><details class="faq__item"<?= $faqIndex === 0 ? ' open=""' : '' ?>><summary><?= Html::encode($faqItem->question) ?></summary><p><?= Html::encode($faqItem->answer) ?></p></details><?php } ?></div>
<?php } ?>
</div>
<aside class="faq__ask reveal">
<h3>Still have a question?</h3>
<p class="faq__ask-lead">Send it to us and our team will get back to you.</p>
<form action="<?= Html::encode(\yii\helpers\Url::to(['/site/faq-enquiry'])) ?>" class="faq-form" id="faqForm" method="post" novalidate<?= $recaptchaSiteKey !== '' ? ' data-recaptcha-key="' . Html::encode($recaptchaSiteKey) . '"' : '' ?>>
<input type="hidden" name="_csrf" value="<?= Html::encode(Yii::$app->request->csrfToken) ?>"/>
<div class="faq-form__hp" aria-hidden="true"><label>Leave this field empty<input type="text" name="website" tabindex="-1" autocomplete="off"/></label></div>
<div class="faq-form__row">
<label for="faqName">Name <span aria-hidden="true">*</span></label>
<input id="faqName" name="name" type="text" maxlength="100" autocomplete="name" required placeholder="Your full name"/>
<small class="faq-form__err" data-for="name"></small>
</div>
<div class="faq-form__row">
<label for="faqEmail">Email <span aria-hidden="true">*</span></label>
<input id="faqEmail" name="email" type="email" maxlength="150" autocomplete="email" required placeholder="you@example.com"/>
<small class="faq-form__err" data-for="email"></small>
</div>
<div class="faq-form__row">
<label for="faqPhone">Phone <span aria-hidden="true">*</span></label>
<input id="faqPhone" name="phone" type="tel" maxlength="20" autocomplete="tel" inputmode="tel" required placeholder="Your phone number"/>
<small class="faq-form__err" data-for="phone"></small>
</div>
<div class="faq-form__row">
<label for="faqQuestion">Question <span aria-hidden="true">*</span></label>
<textarea id="faqQuestion" name="question" rows="4" maxlength="2000" required placeholder="Type your question here"></textarea>
<small class="faq-form__err" data-for="question"></small>
</div>
<?php if ($recaptchaSiteKey !== '') { ?>
<?php } ?>
<p class="faq-form__status" id="faqFormStatus" role="status" aria-live="polite"></p>
<button class="btn btn--red btn--block" type="submit" id="faqSubmit">Submit Question</button>
</form>
</aside>
</div>
</section>
<?php if ($recaptchaSiteKey !== '') { ?>
<script src="https://www.google.com/recaptcha/api.js?render=<?= Html::encode(rawurlencode($recaptchaSiteKey)) ?>" async defer></script>
<?php } ?>
<dialog class="lightbox" id="lightbox">
<button aria-label="Close" class="lightbox__close" type="button">×</button>
<img decoding="async" alt="" id="lightboxImg"/>
</dialog>
</main>
