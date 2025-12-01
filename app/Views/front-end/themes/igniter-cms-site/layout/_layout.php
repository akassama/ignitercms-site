<?php
// Get current theme
$theme = getCurrentTheme();

$siteName = getConfigData("SiteName");

// Get theme data
$themeData = [
    'customCSS' => getTableData('codes', ['code_for' => 'CSS'], 'code'),
    'customJSTop' => getTableData('codes', ['code_for' => 'HeaderJS'], 'code'),
    'customJSFooter' => getTableData('codes', ['code_for' => 'FooterJS'], 'code'),
    'defaultColor' => getThemeData($theme, "default_color"),
    'headingColor' => getThemeData($theme, "heading_color"),
    'accentColor' => getThemeData($theme, "accent_color"),
    'surfaceColor' => getThemeData($theme, "surface_color"),
    'contrastColor' => getThemeData($theme, "contrast_color"),
    'backgroundColor' => getThemeData($theme, "background_color"),
];

// Get navigation and social model lists
$navigationsModel = new \App\Models\NavigationsModel();
$topNavLists = $navigationsModel->where('group', 'top_nav')->orderBy('order', 'ASC')->limit(intval(env('QUERY_LIMIT_DEFAULT', 25)))->findAll();
$footerNavLists = $navigationsModel->where('group', 'footer_nav')->orderBy('order', 'ASC')->limit(intval(env('QUERY_LIMIT_DEFAULT', 25)))->findAll();
$servicesNavLists = $navigationsModel->where('group', 'services')->orderBy('order', 'ASC')->limit(intval(env('QUERY_LIMIT_DEFAULT', 25)))->findAll();
?>

<?= $this->include('front-end/themes/'.$theme.'/includes/_functions.php'); ?>

<?php
$adminBar = renderAdminBar();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!--Load Meta Plugin Helpers-->
    <?=$this->include('front-end/themes/_shared/_load_meta_plugin_helpers.php'); ?>

    <!-- Bootstrap 5 CSS -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <!-- Remix Icons -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.css"
    />
    <!-- Bootstrap Icons -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"
    />
    <!-- Swiper CSS -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css"
    />
    <!-- Glightbox CSS -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/glightbox/3.3.1/css/glightbox.css"
    />
    <!-- Animate CSS -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"
    />
    <?=loadSiteIcons()?>

    <!-- Core Theme CSS Variables -->
    <?php
        $overrideStyle = getThemeData($theme, "override_default_style");
        $useStaticThemeNav = getThemeData($theme, "use_static_theme_nav");
        if($overrideStyle === "1"){

            // Theme color variables
            $defaultColor = $themeData['defaultColor'];
            $headingColor = $themeData['headingColor'];
            $accentColor = $themeData['accentColor'];
            $surfaceColor = $themeData['surfaceColor'];
            $contrastColor = $themeData['contrastColor'];
            $backgroundColor = $themeData['backgroundColor'];

            ?>
            <style>
                /* ===== Override Root Variables ===== */
                :root {
                    --default-color: <?php echo $defaultColor; ?>;
                    --heading-color: <?php echo $headingColor; ?>;
                    --accent-color: <?php echo $accentColor; ?>;
                    --surface-color: <?php echo $surfaceColor; ?>;
                    --contrast-color: <?php echo $contrastColor; ?>;
                    --background-color: <?php echo $backgroundColor; ?>;
                }
            </style>
        <?php
        }
        else{
            ?>
                <style>
                    /* ===== Root Variables ===== */
                    :root {
                        --default-color: #444444;
                        --heading-color: #2c2c2c;
                        --accent-color: #d13f13;
                        --surface-color: #ffffff;
                        --contrast-color: #ffffff;
                        --background-color: #f8f8f8;
                        --border-radius: 8px;
                        --box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
                        --transition: all 0.3s ease;
                    }
                </style>
            <?php
        }
    ?>

    <!-- Core Theme CSS -->
    <link href="<?= base_url('public/front-end/themes/' . $theme . '/assets/css/site.css') ?>" rel="stylesheet">

    <!-- Custom CSS -->
    <?php if (!empty($themeData['customCSS'])): ?>
        <style><?= $themeData['customCSS'] ?></style>
    <?php endif; ?>

    <!-- Custom JavaScript in the head -->
    <?php if (!empty($themeData['customJSTop'])): ?>
        <?= $themeData['customJSTop'] ?>
    <?php endif; ?>

    <!--Load Header Plugin Helpers-->
    <?=$this->include('front-end/themes/_shared/_load_header_plugin_helpers.php'); ?>
</head>
<body class="d-flex flex-column min-vh-100" data-bs-spy="scroll" data-bs-target="#navbar">
    <?= $adminBar ?>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">Igniter<span>CMS</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if ($useStaticThemeNav === "1"): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="#features">Features</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#why-igniter">Why Igniter</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#get-started">Get Started</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#support">Support</a>
                        </li>
                        <li class="nav-item">
							<a class="nav-link" href="https://docs.ignitercms.com/" target="_blank">Docs</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('/blogs') ?>">
                                Blog
                            </a>
                        </li>
                    <?php else: ?>
                        <?php if ($topNavLists): ?>
                            <?php foreach ($topNavLists as $navigation): ?>
                                <?= themef_renderNavigation($navigation, $navigationsModel) ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>
                <div class="ms-lg-3 mt-3 mt-lg-0">
                    <a
                    href="https://github.com/akassama/igniter-cms"
                    class="btn btn-outline-primary"
                    target="_blank"
                    >
                    <i class="ri-github-fill me-2"></i>GitHub
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main" id="template-html">
        <?= $this->renderSection('content') ?>
    </main>
    <!-- End Main Content -->

    <!-- Footer -->
    <footer class="footer mt-auto">
      <div class="container">
        <div class="row">
          <div class="col-lg-4 mb-4 mb-lg-0">
            <h5>Igniter CMS</h5>
            <p>
              A modern, open-source content management system built on
              CodeIgniter, designed to help you manage various types of content
              with flexibility and extensibility.
            </p>
            <a href="https://www.buymeacoffee.com/akassama" target="_blank">
              <img
                src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png"
                alt="Buy Me A Coffee"
                height="40"
              />
            </a>
            <div class="social-links mt-4">
              <a href="https://github.com/akassama/igniter-cms" target="_blank"
                ><i class="ri-github-fill"></i
              ></a>
              <a href="https://x.com/abdouliekassama" target="_blank"
                ><i class="ri-twitter-x-fill"></i
              ></a>
            </div>
          </div>
          <div class="col-lg-2 col-md-6 mb-4 mb-md-0">
            <h5>Quick Links</h5>
            <div class="footer-links">
              <a href="#features">Features</a>
              <a href="#why-igniter">Why Igniter</a>
              <a href="#get-started">Get Started</a>
              <a href="#support">Support</a>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
            <h5>Resources</h5>
            <div class="footer-links">
              <a href="https://docs.ignitercms.com/" target="_blank"
                >Documentation</a
              >
              <a href="https://demo.ignitercms.com/" target="_blank">Demo</a>
              <a href="https://themes.ignitercms.com/" target="_blank"
                >Themes</a
              >
              <a href="https://github.com/akassama/igniter-cms" target="_blank"
                >GitHub</a
              >
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <h5>Community</h5>
            <div class="footer-links">
              <a
                href="https://github.com/akassama/igniter-cms/issues"
                target="_blank"
                >Report Issues</a
              >
              <a href="https://github.com/akassama/igniter-cms" target="_blank"
                >Contribute</a
              >
              <a href="https://www.buymeacoffee.com/akassama" target="_blank"
                >Donate</a
              >
            </div>
          </div>
        </div>
        <div class="copyright">
          <p>
            &copy; <?= date('Y') ?> Igniter CMS. Maintained by
            <a
              href="https://x.com/abdouliekassama"
              target="_blank"
              class="text-white"
              >A. Kassama</a
            >
            and contributors. Released under the MIT License.
          </p>
        </div>
      </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Swiper.js JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <!-- Glightbox.js JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/glightbox/3.3.1/js/glightbox.min.js"></script>
    <!-- CountUp JS -->
    <script src="https://cdn.jsdelivr.net/npm/countup.js@2.9.0/dist/countUp.min.js"></script>
    <!--ImagesLoaded CDN-->
    <script src="https://unpkg.com/imagesloaded@5/imagesloaded.pkgd.min.js"></script>
    <!--SweetAlert2 CDN-->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Core theme JS -->
    <script defer src="<?= base_url('public/front-end/themes/' . $theme . '/assets/js/site.js') ?>"></script>

    <!-- Custom JavaScript in the footer -->
    <?php if (!empty($themeData['customJSFooter'])): ?>
        <?= $themeData['customJSFooter'] ?>
    <?php endif; ?>

    <!-- SweetAlert JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.17.2/dist/sweetalert2.all.min.js"></script>
    <?= $this->include('front-end/layout/assets/sweet_alerts.php'); ?>
</body>
</html>