<?php
// This is to get current impact
$theme = getCurrentTheme();

//page settings
$currentPage = "home";
$popUpWhereClause = ['status' => 1];

$enableHomeSeo = getTableData('plugin_configs', ['plugin_slug' => 'seo-master', 'config_key' => 'enable_home_seo'], 'config_value');
?>

<!-- include theme layout -->
<?= $this->extend('front-end/themes/'.$theme.'/layout/_layout') ?>

<!-- begin main content -->
<?= $this->section('content') ?>
<!-- ////// BEGIN Get Home Pages ///// -->
<!-- Hero Section -->
<section class="hero-section">
<div class="container">
    <div class="row align-items-center">
    <div class="col-lg-6">
        <h1 class="animate__animated animate__fadeInUp">
        Modern CMS for Developers
        </h1>
        <p class="animate__animated animate__fadeInUp animate__delay-1s">
        Igniter CMS is a modern CMS that will easily convert your
        amazing designs into easy to manage websites for your clients.
        </p>
        <div
        class="animate__animated animate__fadeInUp animate__delay-2s"
        >
        <a href="#get-started" class="btn btn-primary me-3 mb-2"
            >Get Started</a
        >
        <a
            href="https://demo.ignitercms.com/"
            class="btn btn-outline-primary mb-2"
            target="_blank"
            >View Demo</a
        >
        </div>
    </div>
    <div class="col-lg-6">
        <img
        src="https://assets.aktools.net/image-stocks/igniter-cms/dashboard.png"
        alt="Igniter CMS Dashboard"
        class="hero-image animate__animated animate__fadeIn border"
        />
    </div>
    </div>
</div>
</section>

<!-- Features Section -->
<section class="section-padding" id="features">
<div class="container">
    <div class="section-title">
    <h2>Powerful Features</h2>
    <p>
        Igniter CMS comes packed with features that make content
        management a breeze for developers and content creators alike.
    </p>
    </div>
    <div class="row g-4">
    <div class="col-md-6 col-lg-4">
        <div class="feature-card">
        <div class="feature-icon">
            <i class="ri-palette-line"></i>
        </div>
        <h4>Developer First</h4>
        <p>
            Crafted for developers, use any language or framework you
            want, whether you like Angular, React, Vue or plain HTML.
        </p>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="feature-card">
        <div class="feature-icon">
            <i class="ri-rocket-line"></i>
        </div>
        <h4>Built to Perform</h4>
        <p>
            Provides sub 50ms TTFB loading times of your website, ensuring
            great user experience and superb SEO performance.
        </p>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="feature-card">
        <div class="feature-icon">
            <i class="ri-cpu-line"></i>
        </div>
        <h4>Easily Extensible</h4>
        <p>
            Extend functionality with modules and themes to suit your
            specific needs. A powerful plugin and theme architecture.
        </p>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="feature-card">
        <div class="feature-icon">
            <i class="ri-file-text-line"></i>
        </div>
        <h4>Content Management</h4>
        <p>
            Easily manage blogs, pages, portfolios, events, and more with
            our intuitive interface.
        </p>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="feature-card">
        <div class="feature-icon">
            <i class="ri-shield-check-line"></i>
        </div>
        <h4>Security</h4>
        <p>
            With full source code access and transparency, and prompt
            action on all issues, Igniter is a safe option for your next
            site.
        </p>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="feature-card">
        <div class="feature-icon">
            <i class="ri-open-source-line"></i>
        </div>
        <h4>Open Source</h4>
        <p>
            Everything is released under the MIT license and has been
            available on GitHub since 2024. Completely free and open.
        </p>
        </div>
    </div>
    </div>
</div>
</section>

<!-- Why Igniter Section -->
<section class="section-padding bg-light" id="why-igniter">
<div class="container">
    <div class="section-title">
    <h2>Why Choose Igniter CMS?</h2>
    <p>
        Discover what makes Igniter CMS the perfect choice for your next
        project.
    </p>
    </div>
    <div class="row align-items-center">
    <div class="col-lg-6">
        <img
        src="https://assets.aktools.net/image-stocks/igniter-cms/iso-stat-2.svg"
        alt="Why Igniter CMS"
        class="img-fluid"
        />
    </div>
    <div class="col-lg-6">
        <div class="ps-lg-5">
        <h3 class="mb-4">All you need to brave the storm</h3>
        <p class="mb-4">
            With Igniter CMS, you can develop anything - from small
            brochure websites, to vibrant commerce projects and even
            large-scale applications.
        </p>

        <div class="d-flex mb-4">
            <div class="me-4">
            <i class="ri-checkbox-circle-fill text-success fs-4"></i>
            </div>
            <div>
            <h5>Quick and Easy to Use</h5>
            <p>
                Smooth content updates made easy! Igniter CMS's intuitive
                interface ensures hassle-free management.
            </p>
            </div>
        </div>

        <div class="d-flex mb-4">
            <div class="me-4">
            <i class="ri-checkbox-circle-fill text-success fs-4"></i>
            </div>
            <div>
            <h5>Simplicity</h5>
            <p>
                Build intricate websites with little more than HTML, CSS
                and JavaScript through a beautiful, user-friendly and easy
                backend.
            </p>
            </div>
        </div>

        <div class="d-flex">
            <div class="me-4">
            <i class="ri-checkbox-circle-fill text-success fs-4"></i>
            </div>
            <div>
            <h5>We've got developers covered</h5>
            <p>
                Customizable and super intuitive tools that let developeintegrated.jpgrs
                work their magic, achieving website goals with speed and
                style!
            </p>
            </div>
        </div>
        </div>
    </div>
    </div>
</div>
</section>

<!-- Ultra Performance Section -->
<section id="performance" class="performance py-5">
<div class="container">
    <div class="section-title">
    <h2>Ultra Performance Out-of-the-Box</h2>
    <p>
        Igniter CMS is engineered for speed, delivering exceptional
        loading times and optimal SEO performance.
    </p>
    </div>

    <div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="performance-item mb-4">
        <h4>
            Google PageSpeed
            <span
            class="badge bg-primary fs-6 performance-score"
            data-score="95"
            >95%</span
            >
        </h4>
        <div class="progress">
            <div
            class="progress-bar"
            role="progressbar"
            style="width: 0%"
            aria-valuenow="0"
            aria-valuemin="0"
            aria-valuemax="100"
            data-progress="95"
            ></div>
        </div>
        </div>

        <div class="performance-item mb-4">
        <h4>
            Pingdom Performance Grade
            <span
            class="badge bg-primary fs-6 performance-score"
            data-score="90"
            >90%</span
            >
        </h4>
        <div class="progress">
            <div
            class="progress-bar"
            role="progressbar"
            style="width: 0%"
            aria-valuenow="0"
            aria-valuemin="0"
            aria-valuemax="100"
            data-progress="90"
            ></div>
        </div>
        </div>

        <div class="performance-item mb-4">
        <h4>
            GTmetrix PageSpeed Score
            <span
            class="badge bg-primary fs-6 performance-score"
            data-score="91"
            >91%</span
            >
        </h4>
        <div class="progress">
            <div
            class="progress-bar"
            role="progressbar"
            style="width: 0%"
            aria-valuenow="0"
            aria-valuemin="0"
            aria-valuemax="100"
            data-progress="91"
            ></div>
        </div>
        </div>

        <div class="performance-item mb-4">
        <h4>
            Seranking Score
            <span
            class="badge bg-primary fs-6 performance-score"
            data-score="90"
            >90%</span
            >
        </h4>
        <div class="progress">
            <div
            class="progress-bar"
            role="progressbar"
            style="width: 0%"
            aria-valuenow="0"
            aria-valuemin="0"
            aria-valuemax="100"
            data-progress="90"
            ></div>
        </div>
        </div>
    </div>
    </div>
</div>
</section>
<!-- End Ultra Performance Section -->

<!-- Use Cases Section -->
<section class="section-padding">
<div class="container">
    <div class="section-title">
    <h2>Versatile Applications</h2>
    <p>
        Igniter CMS is designed for small to medium sized applications
        with the rare users in mind.
    </p>
    </div>
    <div class="row">
    <div class="col-lg-4 mb-4">
        <div class="text-center">
        <img
            src="https://assets.aktools.net/image-stocks/igniter-cms/iso-stat-1.svg"
            alt="Headless CMS"
            class="img-fluid mb-4"
            style="max-height: 200px"
        />
        <h4>Headless Content Store</h4>
        <p>
            With its decoupled architecture it can be used as a headless
            content store for your Apps, providing RESTful API for data
            retrieval.
        </p>
        </div>
    </div>
    <div class="col-lg-4 mb-4">
        <div class="text-center">
        <img
            src="https://assets.aktools.net/image-stocks/igniter-cms/iso-stat-3.svg"
            alt="Integrated CMS"
            class="img-fluid mb-4"
            style="max-height: 200px"
        />
        <h4>Integrated CMS</h4>
        <p>
            Use Igniter CMS as a traditional integrated CMS with both
            front-end and back-end functionalities for complete website
            solutions.
        </p>
        </div>
    </div>
    <div class="col-lg-4 mb-4">
        <div class="text-center">
        <img
            src="https://assets.aktools.net/image-stocks/igniter-cms/iso-stat-6.svg"
            alt="Custom Projects"
            class="img-fluid mb-4 rounded"
            style="max-height: 200px"
        />
        <h4>Custom Projects</h4>
        <p>
            Extend the core functionality with custom modules and themes
            to create unique solutions for specific business needs.
        </p>
        </div>
    </div>
    </div>
</div>
</section>

<!-- Themes Section -->
<section class="section-padding bg-light">
<div class="container">
    <div class="section-title">
    <h2>Professional Themes</h2>
    <p>
        Choose from our professionally designed themes to get started
        quickly with your next project
    </p>
    </div>
    <div class="row g-4">
    <div class="col-md-6 col-lg-4">
        <div class="theme-card card border-0 shadow-sm h-100">
        <img
            src="https://assets.aktools.net/image-stocks/igniter-cms/capital-pulse-preview.png"
            class="card-img-top"
            alt="Capital Pulse Theme"
        />
        <div class="card-body">
            <h5 class="card-title">Business</h5>
            <p class="card-text">
            Professional business theme perfect for corporate websites
            and agencies.
            </p>
        </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="theme-card card border-0 shadow-sm h-100">
        <img
            src="https://assets.aktools.net/image-stocks/igniter-cms/flex-fit-studio-preview.png"
            class="card-img-top"
            alt="FlexFitStudio Theme"
        />
        <div class="card-body">
            <h5 class="card-title">Fitness</h5>
            <p class="card-text">
            Showcase your work with this beautiful portfolio theme for
            creatives.
            </p>
        </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="theme-card card border-0 shadow-sm h-100">
        <img
            src="https://assets.aktools.net/image-stocks/igniter-cms/elite-auto-repair-preview.png"
            class="card-img-top"
            alt="Elite Auto Repair Theme"
        />
        <div class="card-body">
            <h5 class="card-title">Auto Repair</h5>
            <p class="card-text">
            Complete e-commerce solution with product listings and
            shopping cart.
            </p>
        </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4 d-none d-md-block">
        <div class="theme-card card border-0 shadow-sm h-100">
        <img
            src="https://assets.aktools.net/image-stocks/igniter-cms/spark-clean-preview.png"
            class="card-img-top"
            alt="Spark Clean Theme"
        />
        <div class="card-body">
            <h5 class="card-title">Cleaning</h5>
            <p class="card-text">
            Modern magazine-style layout perfect for blogs and news
            websites.
            </p>
        </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4 d-none d-md-block">
        <div class="theme-card card border-0 shadow-sm h-100">
        <img
            src="https://assets.aktools.net/image-stocks/igniter-cms/lumiere-preview.png"
            class="card-img-top"
            alt="Salon Theme"
        />
        <div class="card-body">
            <h5 class="card-title">Salon</h5>
            <p class="card-text">
            Delicious theme for restaurants, cafes and food-related
            businesses.
            </p>
        </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4 d-none d-md-block">
        <div class="theme-card card border-0 shadow-sm h-100">
        <img
            src="https://assets.aktools.net/image-stocks/igniter-cms/gilded-spoon-preview.png"
            class="card-img-top"
            alt="Restaurant Theme"
        />
        <div class="card-body">
            <h5 class="card-title">Restaurant</h5>
            <p class="card-text">
            Convert visitors into customers with this high-converting
            landing page theme.
            </p>
        </div>
        </div>
    </div>
    </div>
    <div class="text-center mt-5">
        <a href="https://themes.ignitercms.com/"  class="btn btn-primary" target="_blank">
            <i class="ri-palette-line me-2"></i>View All Themes
        </a>
    </div>
</div>
</section>

<!-- CTA Section -->
<section class="cta-section" id="get-started">
<div class="container">
    <h2>Ready to get started? Let us ignite your digital fire</h2>
    <p>
    Join the growing community of developers using Igniter CMS to build
    amazing websites and applications.
    </p>
    <div class="mt-4">
    <a
        href="https://github.com/akassama/igniter-cms/archive/refs/heads/main.zip"
        class="btn btn-primary me-3 mb-2"
    >
        <i class="ri-download-line me-2"></i>Download Now
    </a>
    <a
        href="https://docs.ignitercms.com/"
        class="btn btn-light me-3 mb-2"
        target="_blank"
    >
        <i class="ri-book-open-line me-2"></i>View Documentation
    </a>
    </div>
</div>
</section>

<!-- Coming Soon -->
<section class="py-5 bg-white" id="subscribe">
<div class="container">
    <div class="row align-items-center">
    <div class="col-lg-6">
        <img
        src="https://assets.aktools.net/image-stocks/igniter-cms/iso-stat-4.svg"
        alt="Igniter Cloud"
        class="img-fluid"
        />
    </div>
    <div class="col-lg-6">
        <span class="badge bg-primary mb-3">Coming Soon</span>
        <h2 class="display-6 fw-bold mb-4">Igniter CMS Cloud</h2>
        <p class="lead">
        Managed hosting solution for Igniter CMS. Skip the setup and
        focus on building great content.
        </p>
        <form action="<?= base_url('/api-form/add-subscriber') ?>" method="post" class="row g-3 mt-3" id="waitlistForm">
		<?= csrf_field() ?>
		<?=getHoneypotInput()?>
		<!--captcha validation-->
		<?=renderCaptcha()?>
        <div class="col-md-8">
            <input
			name="email"
			id="email"
            type="email"
            class="form-control form-control-lg"
            placeholder="Enter your email"
            required
            />
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary btn-lg w-100">
            Notify Me
            </button>
        </div>
		<div class="col-12">
			<input type="hidden" class="form-control" name="return_url" id="return_url" placeholder="return url" value="<?=current_url()."?#subscribe"?>">
			<input type="hidden" class="form-control" name="form_name" id="form_name" value="Subscribe">
		</div>
        </form>
    </div>
    </div>
</div>
</section>

<!-- Support Section -->
<section class="section-padding bg-light" id="support">
<div class="container">
    <div class="section-title">
    <h2>Support Igniter CMS</h2>
    <p>
        If you find this project helpful, consider supporting ongoing
        development.
    </p>
    </div>
    <div class="row justify-content-center">
    <div class="col-lg-8 text-center">
        <p class="mb-4">
        Igniter CMS is a free, open-source project maintained by A.
        Kassama and contributors. Your support helps ensure the
        continued development and improvement of the CMS.
        </p>
        <a
        href="https://www.buymeacoffee.com/akassama"
        class="btn btn-primary"
        target="_blank"
        >
        <i class="ri-cup-line me-2"></i>Buy Me A Coffee
        </a>
    </div>
    </div>
</div>
</section>
<!-- ////// END Home Pages ///// -->


<!-- end main content -->
<?= $this->endSection() ?>


