<!-- Consent defaults (DPDP): non-essential storage is denied until the visitor opts in via the
     consent banner in footer.php. Must run BEFORE Google Tag Manager loads. -->
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
window.sbiConsent = (function () {
    var c = null;
    try { c = JSON.parse(localStorage.getItem('sbi_consent') || 'null'); } catch (e) {}
    return (c && c.v === 1) ? c : null;
})();
gtag('consent', 'default', {
    ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied',
    analytics_storage: 'denied', functionality_storage: 'granted', security_storage: 'granted',
    wait_for_update: 500
});
if (window.sbiConsent) {
    gtag('consent', 'update', {
        analytics_storage: window.sbiConsent.analytics ? 'granted' : 'denied',
        ad_storage: window.sbiConsent.ads ? 'granted' : 'denied',
        ad_user_data: window.sbiConsent.ads ? 'granted' : 'denied',
        ad_personalization: window.sbiConsent.ads ? 'granted' : 'denied'
    });
}
</script>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-K2MMRVBP');</script>
<!-- End Google Tag Manager -->

<meta name="google-site-verification" content="DOxjIINx-dZyHBC1RmBU6_lJA_qIsp4dlTEZ09llrxk" />
<link rel="icon" href="assets/img/SBI-4_11zon.webp" sizes="35x35" type="image/png">
        
<link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">



<link href="https://spineandbrainindia.com/" hreflang="x-default" rel="alternate">

<link href="https://ar.spineandbrainindia.com/" hreflang="ar" rel="alternate">

<link href="https://fa.spineandbrainindia.com/" hreflang="fa" rel="alternate">

<script src="https://multilipistorage.blob.core.windows.net/static/JS/page_translations.js" multilipi-key="58869ca5-e743-4c8c-a148-8386f9ab07ce" mode="auto" data-pos-x="50" data-pos-y="50" crossorigin="anonymous" >
</script>


    <script defer src="https://app.wacrs.com/install-widget/bundle.js?key=183b7c9c-f8d7-49ed-ba86-410e4f4b5676"></script>
        
        
        <!--<script defer src="https://widget.tochat.be/bundle.js?key=7061bd08-4ee3-4563-ad6c-0620ec738b3e"></script>-->
        
        <link rel="stylesheet" href="assets/css/all.min.css">
        <link rel="stylesheet" href="assets/css/flaticon.css">
        <link rel="stylesheet" href="assets/css/animate.min.css">
        <link rel="stylesheet" href="assets/css/bootstrap.min3.css">
        <link rel="stylesheet" href="assets/css/jquery.fancybox.min.css">
        <link rel="stylesheet" href="assets/css/perfect-scrollbar.css">
        <link rel="stylesheet" href="assets/css/slick.css">
        <link rel="stylesheet" href="assets/css/style-6.css">
        <link rel="stylesheet" href="assets/css/faq7.css">
        <link rel="stylesheet" href="assets/css/responsiv-22.css">
        <link rel="stylesheet" href="assets/css/color-12.css">
        
        <style>
            .footer-logoicon{width:30px;}
                body{
        font-family: 'Lato';
        letter-spacing: .1px;
    }
        </style>












    <!-- Consent-gated third-party scripts. Usermaven (analytics) and AdSense (advertising) load only
         after the visitor opts in to that category; sbiLoadConsented() is called again by the banner. -->
    <script type="text/javascript">
        window.sbiLoadConsented = function () {
            var c = window.sbiConsent || {};
            if (c.analytics && !document.getElementById('um-tracker')) {
                window.usermaven = window.usermaven || (function () { (window.usermavenQ = window.usermavenQ || []).push(arguments); })
                var t = document.createElement('script'),
                    s = document.getElementsByTagName('script')[0];
                t.defer = true;
                t.id = 'um-tracker';
                t.setAttribute('data-tracking-host', "https://events.usermaven.com")
                t.setAttribute('data-key', 'UMnoGgM3G7');
                t.setAttribute('data-autocapture', 'true');
                // Never capture form field values: forms collect contact and health details.
                t.setAttribute('data-form-tracking', 'none');
                t.src = 'https://t.usermaven.com/lib.js';
                s.parentNode.insertBefore(t, s);
            }
            if (c.ads && !document.getElementById('sbi-adsense')) {
                var a = document.createElement('script');
                a.id = 'sbi-adsense';
                a.async = true;
                a.crossOrigin = 'anonymous';
                a.src = 'https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4910239000711715';
                document.head.appendChild(a);
            }
        };
        window.sbiLoadConsented();
    </script>
    </head>
    <body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-K2MMRVBP"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
        <main>
           
            <header class="style3 w-100">
                
                <div class="topbar bg-color11 w-100">
                    <div class="container">
                        <div class="topbar-inner d-flex flex-wrap align-items-center justify-content-between w-100">
                            <div class="header-contact position-relative"><i class="flaticon-telephone position-absolute"><a href="tel:+9178600 00705"></i>+91 78600 00705</a> </div
                            <div class="topbar-right d-inline-flex align-items-center flex-wrap">
                                
                                <div class="social-links d-inline-flex" style="padding:10px 0px; margin-right:15px">
                                    <a href="https://www.youtube.com/channel/UCbz9yM8ctTflvFKerm_klAg" title="youtube" target="_blank"><i class="fab fa-youtube"></i></a>
                                    <a href="https://www.facebook.com/spineandbrainindia" title="Facebook" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                    <a href="https://www.instagram.com/spineandbrainindia/?igshid=YmMyMTA2M2Y%3D" title="instagram" target="_blank"><i class="fab fa-instagram"></i></a>
                                    <a href="https://in.linkedin.com/in/arunsaroha" title="Linkedin" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                                </div>
                                 
                                        <div class="li-five" style="overflow: hidden;"> <div id="google_translate_element" style="    width: min-content; height: 28px;"></div></div>
                                   
                               
                            </div>
                        </div>
                    </div>
                </div><!-- Topbar -->
                <div class="logo-menu-wrap position-relative w-100">
                    <div class="container">
                        <div class="logo-menu-inner d-flex flex-wrap align-items-center justify-content-between position-relative w-100">
                            <div class="logo v2 z1 bg-white position-absolute text-center">
                                <div class="mb-0" style="border-right: 5px double black;border-top: 5px double black;border-left: 5px double black;" >
                                    
                                    <a class="d-block" href="/" title="Home">
                                        
                                    <img class="img-fluid" src="assets/img/logo/logoSSB 7777777_11zon.webp" alt="Logo" srcset="assets/img/logo/logo 1_11zon.webp">
                                    </a>
                                    </div>
                                    </div>
                                    <!-- Logo -->
                                    
                            <nav class="d-flex flex-wrap align-items-center justify-content-between w-100">
                                <div class="header-left">
                                    <ul class="mb-0 list-unstyled d-inline-flex">
                                        
                                        <li class=""><a href="about" title="">Meet The Doctor</a>
                                           
                                        </li>
                                        <li class="menu-item-has-children"><a href="#" title="">Spine Procedures</a>
                                            <ul class="mb-0 list-unstyled">
                                                
                                                <li><a href="back-pain-treatment-in-India" title="">Back Pain Treatment in India</a></li>
                                                <li><a href="cervical-spine-surgery-in-India" title="">Cervical Spine Surgery</a></li>
                                                <li><a href="degenerative-disc-disease-treatment-in-India" title="">Degenerative Disc Disease</a></li>
                                                <li><a href="disc-replacement-surgery-in-india" title="">Disc Replacement Surgery</a></li>
                                                <li><a href="scoliosis-treatment-in-India" title="">Scoliosis Treatment</a></li>
                                                <li><a href="spinal-stenosis-surgery-in-India" title="">Spinal Stenosis Surgery</a></li>
                                                <li><a href="atlanto-axial-dislocations">Atlanto Axial Dislocations Treatment</a></li> 
                                                <li><a href="spinal-tuberculosis-treatment-in-india">Spinal Tuberculosis Treatment</a></li>
                                                <li><a href="endoscopic-removal-of-spinal-tumors-treatment-in-india">Endoscopic Removal of Spinal Tumors</a></li>
                                                <li><a href="brachial-plexus-treatment-in-india-new">Brachial Plexus Treatmen</a></li>
                                                <li><a href="microvascular-decompression-surgery-in-india"> Microvascular Decompression Surgery</a></li>
                                                <li><a href="nerve-graft-surgery-in-india">Nerve Graft Surgery</a></li>
                                                  <!--<li><a href="contact" title="">Many more</a></li>-->
                                                 
                                                
                                            </ul>
                                        </li>
                                        <li class="menu-item-has-children"><a href="javascript:void(0);" title="">Brain Procedures</a>
                                            <ul class="mb-0 list-unstyled">
                                                <li><a href="blood-clot-brain-treatment-in-India" title="">Blood Clot Brain Treatment</a></li>
                                                <li><a href="brain-aneurysm-treatment-in-India" title="">Brain Aneurysm Treatment</a></li>
                                                
                                                <li><a href="brain-tumor-surgery-in-India" title="">Brain Tumor Surgery</a></li>
                                                <li><a href="headache-treatment-in-India" title="">Headache Treatment</a></li>
                                                <li><a href="hydrocephalus-treatment-in-india">Hydrocephalus Treatment</a></li>
                                                <li><a href="head-injury" title="">Head Injury Treatment</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="international" title="">International Patients</a></li>
                                        
                                        <li class="menu-item-has-children"><a href="javascript:void(0);" title="">Resources</a>
                                            <ul class="mb-0 list-unstyled">
                                                <li><a href="patients-reviews" title="">Patients reviews </a></li>
                                                <li><a href="gallery" title="">Dr.Arun Saroha's Gallery</a></li>
                                                <li><a href="foreigner-reviews" title="">Videos </a></li>
                                            </ul>
                                        </li>
                                        <li><a href="https://spineandbrainindia.com/blog/" title="Blogs">Blog</a></li>
                                        <li><a href="contact" title="">Contact</a></li>
                                    </ul>
                                </div>
                                
                            </nav><!-- Navigation -->
                        </div>
                    </div>
                </div><!-- Logo & Menu Wrap -->
            </header><!-- Header -->
            <div class="header-search d-flex flex-wrap align-items-center position-fixed w-100">
                <span class="search-close-btn position-absolute"><i class="fas fa-times"></i></span>
                <form class="w-100 position-relative">
                    <button type="submit"><i class="flaticon-magnifying-glass"></i></button>
                    <input type="text" placeholder="Search">
                </form>
            </div><!-- Header Search -->
            <div class="sticky-menu">
                <div class="container">
                    <div class="sticky-menu-inner d-flex flex-wrap align-items-center justify-content-between w-100">
                        <div class="logo"><div class="mb-0"><a class="d-block" href="index" title="Home"><img class="img-fluid" src="assets/img/logo/logoSSB 7777777_11zon.webp" alt="Logo" srcset="assets/img/logo/logoSSB 7777777_11zon.webp"></a></div></div><!-- Logo -->
                        <nav class="d-flex flex-wrap align-items-center justify-content-between">
                            <div class="header-left">
                                <ul class="mb-0 list-unstyled d-inline-flex">
                                    <li class=""><a href="about" title="">Meet The Doctor</a>
                                       
                                    </li>
                                    <li class="menu-item-has-children"><a href="#" title="">Spine Procedures</a>
                                        <ul class="mb-0 list-unstyled">
                                            <li><a href="back-pain-treatment-in-India" title="">Back Pain Treatment</a></li>
                                            <li><a href="cervical-spine-surgery-in-India" title="">Cervical Spine Surgery</a></li>
                                            <li><a href="degenerative-disc-disease-treatment-in-India" title="">Degenerative Disc Disease</a></li>
                                            <li><a href="disc-replacement-surgery-in-india" title="">Disc Replacement Surgery</a></li>
                                             <li><a href="scoliosis-treatment-in-India" title="">Scoliosis Treatment</a></li>
                                             <li><a href="spinal-stenosis-surgery-in-India" title="">Spinal Stenosis Surgery</a></li>
                                             <li><a href="atlanto-axial-dislocations">Atlanto Axial Dislocations Treatment</a></li> 
                                                <li><a href="spinal-tuberculosis-treatment-in-india">Spinal Tuberculosis Treatment</a></li>
                                                <li><a href="endoscopic-removal-of-spinal-tumors-treatment-in-india">Endoscopic Removal of Spinal Tumors</a></li>
                                                <li><a href="brachial-plexus-treatment-in-india-new">Brachial Plexus Treatment</a></li>
                                                <li><a href="microvascular-decompression-surgery-in-india"> Microvascular Decompression Surgery</a></li>
                                                <li><a href="nerve-graft-surgery-in-india">Nerve Graft Surgery</a></li>
                                           
                                        </ul>
                                    </li>
                                    <li class="menu-item-has-children"><a href="#" title="">Brain Procedures</a>
                                          <ul class="mb-0 list-unstyled">
                                                <li><a href="blood-clot-brain-treatment-in-India" title="">Blood Clot Brain Treatment</a></li>
                                                <li><a href="brain-aneurysm-treatment-in-India" title="">Brain Aneurysm Treatment</a></li>
                                                <li><a href="brain-surgery-in-India" title="">Brain Surgery</a></li>
                                                <li><a href="brain-tumor-surgery-in-India" title="">Brain Tumor Surgery</a></li>
                                                <li><a href="headache-treatment-in-India" title="">Headache Treatment</a></li>
                                                <li><a href="hydrocephalus-treatment-in-india">Hydrocephalus Treatment</a></li>
                                                <li><a href="head-injury" title="">Head Injury Treatment</a></li>
                                            </ul>

                                    </li>
                                    <li ><a href="international" title="">International Patients</a>
                                       
                                    </li>
                                    <li><a href="https://spineandbrainindia.com/blog/" title="">Blog</a></li>
                                    <li><a href="contact" title="">Contact</a></li>
                                </ul>
                            </div>
                        </nav>
                    </div>
                </div>
            </div><!-- Sticky Menu -->
            <div class="rspn-hdr">
                <div class="rspn-mdbr">
                    <div class="rspn-scil d-inline-flex flex-wrap">
                        <a class="twitter-hvr" href="https://twitter.com/" title="Twtiiter" target="_blank"><i class="fab fa-twitter"></i></a>
                        <a class="facebook-hvr" href="https://www.facebook.com/" title="Facebook" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a class="youtube-hvr" href="https://www.youtube.com/" title="Youtube" target="_blank"><i class="fab fa-youtube"></i></a>
                        <a class="linkedin-hvr" href="https://www.linkedin.com/" title="Linkedin" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                    <form class="rspn-srch d-none">
                        <input type="text" placeholder="Enter Your Keyword">
                        <button type="submit"><i class="fa fa-search"></i></button>
                    </form>
                </div>
                <div class="lg-mn">
                    <div class="logo"><div class="mb-0 d-block"><a href="index" title="Home"><img src="assets/img/logo/logoSSB 7777777_11zon.webp" alt="Logo"></a></div></div>
                    <div class="rspn-cnt">
                        <span><i class="thm-clr far fa-envelope"></i><a href="mailto:info@youremailid.com" title="">info@youremailid.com</a></span>
                        <span><i class="thm-clr fas fa-phone-alt"></i>+96 125 554 24 5</span>
                    </div>
                    <span class="rspn-mnu-btn"><i class="fa fa-list-ul"></i></span>
                </div>
                <div class="rsnp-mnu">
                    <span class="rspn-mnu-cls"><i class="fa fa-times"></i></span>
                    <ul class="mb-0 list-unstyled w-100">
                        <li class=""><a href="index" title="">Home</a>
                            
                        </li>
                        <li class=""><a href="about" title="">Dr. Arun Saroha</a>
                            
                        </li>
                        <li class="menu-item-has-children"><a href="javascript:void(0);" title="">Spine Procedures</a>
                         <ul class="mb-0 list-unstyled">
                                <li><a href="back-pain-treatment-in-India" title="">Back Pain Treatment</a></li>
                                <li><a href="cervical-spine-surgery-in-India" title="">Cervical Spine Surgery</a></li>
                                <li><a href="degenerative-disc-disease-treatment-in-India" title="">Degenerative Disc Disease</a></li>
                                <li><a href="disc-replacement-surgery-in-india" title="">Disc Replacement Surgery</a></li>
                                <li><a href="scoliosis-treatment-in-India" title="">Scoliosis Treatment</a></li>
                                <li><a href="spinal-stenosis-surgery-in-India" title="">Spinal Stenosis Surgery</a></li>
                                <li><a href="spinal-tuberculosis-treatment-in-india">Spinal Tuberculosis Treatment</a></li>
                                <li><a href="endoscopic-removal-of-spinal-tumors-treatment-in-india">Endoscopic Removal of Spinal Tumors</a></li>
                                <li><a href="brachial-plexus-treatment-in-india">Brachial Plexus Treatment</a></li>
                                <li><a href="microvascular-decompression-surgery-in-india"> Microvascular Decompression Surgery</a></li>
                                <li><a href="nerve-graft-surgery-in-india">Nerve Graft Surgery</a></li>
                                
                            </ul>
                          
                        </li>
                         <li class="menu-item-has-children"><a href="#" title="">Brain Procedures</a>
                                <ul class="mb-0 list-unstyled">
                                    <li><a href="blood-clot-brain-treatment-in-India" title="">Blood Clot Brain Treatment</a> </li>
                                                <li><a href="brain-aneurysm-treatment-in-India" title="">Brain Aneurysm Treatment</a></li>
                                                <li><a href="brain-surgery-in-India" title="">Brain Surgery</a></li>
                                                <li><a href="brain-tumor-surgery-in-India" title="">Brain Tumor Surgery</a></li>
                                                <li><a href="headache-treatment-in-India" title="">Best Headache Treatment</a></li>
                                                <li><a href="hydrocephalus-treatment-in-india">Hydrocephalus Treatment</a></li>
                                                <li><a href="head-injury" title="">Head Injury Treatment</a></li>
                                            </ul>
                         </li>

                        <li ><a href="international" title="">International Patients</a>
                           
                        </li>
                        <li><a href="https://spineandbrainindia.com/blog/" title="Blogs">Blog</a></li>
                        <li><a href="contact" title="">Contact</a></li>
                    </ul>
                </div><!-- Responsive Menu -->
            </div><!-- Responsive Header -->