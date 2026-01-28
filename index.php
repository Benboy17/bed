
<!doctype html>
<html lang="fr">
  <head>
    <title>Ben Empire Digital</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    


    <link rel="shortcut icon" href="icon-32x32.jpg">
    
    <link rel="stylesheet" href="fonts/icomoon/style.css">

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/jquery-ui.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">

    <link rel="stylesheet" href="css/jquery.fancybox.min.css">

    <link rel="stylesheet" href="css/bootstrap-datepicker.css">

    <link rel="stylesheet" href="fonts/flaticon/font/flaticon.css">

    <link rel="stylesheet" href="css/aos.css">

    <link rel="stylesheet" href="css/style.css">
    
    <script>
      function verifierChamps(){
        var nom = document.getElementById("nom").value;
        var pre = document.getElementById("pre").value;
        var email = document.getElementById("email").value;
        var sjt = document.getElementById("sjt").value;
        var msg = document.getElementById("msg").value;

        var boutonEnvoyer = document.getElementById("boutonEnvoyer").value;  

        if (nom !=="" && pre !=="" && email !=="" && sjt !=="" && msg !==""){
          boutonEnvoyer.disabled = false;
        }else{
          boutonEnvoyer.disabled = true;
        } 
      }
    </script>
  </head>
  <body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">


  <div class="site-wrap">

    <div class="site-mobile-menu site-navbar-target">
      <div class="site-mobile-menu-header">
        <div class="site-mobile-menu-close mt-3">
          <span class="icon-close2 js-menu-toggle"></span>
        </div>
      </div>
      <div class="site-mobile-menu-body"></div>
    </div>
   
    <header class="site-navbar py-4 js-sticky-header site-navbar-target" role="banner">

      <div class="container-fluid">
        <div class="row align-items-center justify-content-center">
          
          <div class="">
            <nav class="site-navigation position-relative text-right" role="navigation">
              <ul class="site-menu main-menu js-clone-nav mr-auto d-none d-lg-block">
                <li><a href="#home-section" class="nav-link">Acceuil</a></li>
                <li><a href="#about-section" class="nav-link">A propos</a></li>
                <li><a href="#services-section" class="nav-link">Services</a></li>
              </ul>
            </nav>
          </div>

          <div class=" text-center mx-5">
            <h1 class="m-0 site-logo"><a href="index.php">Ben Empire Digital</a></h1>
          </div>

          <div class="text-left">

            <nav class="site-navigation position-relative" role="navigation">
              <ul class="site-menu main-menu js-clone-nav mr-auto d-none d-lg-block">
                <li><a href="#portfolio-section" class="nav-link">Portfolio</a></li>
                <li><a href="#blog-section" class="nav-link">Blog</a></li>
                <li><a href="#contact-section" class="nav-link">Contact</a></li>
              </ul>
            </nav>


            <div class="d-inline-block d-lg-none" style="position: relative; top: 3px;"><a href="#" class="site-menu-toggle js-menu-toggle float-right"><span class="icon-menu h3"></span></a></div>

          </div>

        </div>
      </div>
      
    </header>

<body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">
    <div class=" site-blocks-cover  overlay bg-light" id="home-section">

        <div class="container">
            <div class="row justify-content-center">

                <div class="col-md-12 mt-lg-5 text-left align-self-center text-intro">
                    <div class="row">
                        <div class="col-lg-6">
                            <h1 class="text-black">HOUSSOU C. Benjamin</h1>
                            <p class="lead">Développeur web, graphiste et web designer  </p>
                            <p><a href="#portfolio-section" class="btn smoothscroll btn-primary">Portfolio</a></p>
                        </div>
                    </div>
                </div>
            
            </div>
        </div>

        <img src="images/ben04.png" alt="" class="img-face" data-aos="fade">

    </div>  
    
    
    <div class="site-section" id="about-section">
      <div class="container">
        <div class="row ">
          <div class="col-12 mb-4 position-relative">
            <h2 class="section-title">A Propos</h2>
          </div>
          <div class="col-lg-4 order-2 order-lg-3 mb-4 mb-lg-0">
          <img src="images/ben102.png" alt="" class="img-fluid">
          </div>
          
            <div>
            <h3 >Hé! Je m'appelle Benjamin,</h3>
            <p>Espère Développeur Full Stack et Designer Graphique, Fondateur de <strong>Ben Empire Digital</strong>                    <br></p>
            </div><br><br>
            <div></div>
            <div class="col-lg-9 order-1 order-lg-1">
                <p>Depuis plus de deux ans, j’aide les entrepreneurs, indépendants et petites entreprises à transformer leurs idées en solutions digitales performantes. Je conçois des sites web et applications sur mesure, pensés pour attirer, convaincre et convertir les visiteurs en clients. </p>
            </div>
            <div class="col-lg-6 order-3 order-lg-2">
                <p>Grâce à mon double profil de designer et développeur, je prends en charge chaque projet de bout en bout : stratégie, design, développement, mise en ligne et maintenance. <br> Cela me permet de garantir un rendu cohérent, professionnel et optimisé, sans perte d’informations entre la conception et la réalisation.
Je ne propose pas de solutions génériques. Chaque projet est conçu selon vos objectifs : visibilité, crédibilité et croissance. Un site web est souvent le premier point de contact avec vos clients — mon rôle est de m’assurer qu’il inspire confiance et donne envie de passer à l’action. <br> Découvrez mon <a href="#portfolio-section">portfolio</a> et <a href="#contact-section">contactez-moi</a> pour discuter de votre projet. <br> Ensemble, donnons à votre activité une présence digitale qui génère de vrais résultats.</p>
            </div>
        </div>
      </div>
    </div>


    <div class="site-section" id="services-section">
      <div class="container">
        <div class="row ">
          <div class="col-12 mb-5 position-relative">
            <h2 class="section-title text-center mb-5">Services</h2>
          </div>
          
          <div class="col-md-6 mb-4">
            <div class="service d-flex h-100">
              <div class="service-number mr-4"><span>01</span></div>
              <div class="service-about">
                <h3>UI/UX Design</h3>
                <p>Je donne vie aux idées à travers desinterfaces visuellement captivantes. Je me concentre sur l'expérienceutilisateur, façonnant des designs intuitifs pour répondre aux besoinsavec style. Mon approche allie créativité et fonctionnalité pour offrir desexpériences numériques inoubliables..</p>
              </div>
            </div>
          </div>

          <div class="col-md-6 mb-4">
            <div class="service d-flex h-100">
              <div class="service-number mr-4"><span>02</span></div>
              <div class="service-about">
                <h3>Dévelopément Web</h3>
                <p>Je code l'architecture numérique avecprécision. Mon rôle consiste à transformer des concepts en siteswebfonctionnels, en jonglant avec les langages de programmation. Monobjectif est de créer des expériences en ligne fluides et interactives, alliant la technologie à la fonctionnalité pour donner vie aux idéesdigitales..</p>
              </div>
            </div>
          </div>

          <div class="col-md-6 mb-4">
            <div class="service d-flex h-100">
              <div class="service-number mr-4"><span>03</span></div>
              <div class="service-about">
                <h3>Graphic Design</h3>
                <p>Je mets en lumière les idées à travers unepalettevisuelle. Mon expertise réside dans la création d'éléments graphiquespercutants, allant des logos aux supports de communication. Monobjectif est de capturer l'essence visuelle d'un concept, en alliant
esthétique et communicabilité pour créer des designs qui racontent unehistoire visuelle mémorable..</p>
              </div>
            </div>
          </div>

          <div class="col-md-6 mb-4">
            <div class="service d-flex h-100">
              <div class="service-number mr-4"><span>04</span></div>
              <div class="service-about">
                <h3>Web Design</h3>
                <p>Je sculpte le visage numérique avec unecréativité visuelle. Mon rôle consiste à donner vie aux conceptsàtraversdes designs web esthétiques et fonctionnels. Je jongle entre l'art visuel
et la convivialité pour créer des sites qui marient le style à unenavigation intuitive..</p>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>


    <section class="site-section block__62272" id="portfolio-section">
      

      <div class="container">
        <div class="row mb-5">
          <div class="col-12 position-relative">
            <h2 class="section-title text-center mb-5">Portfolio</h2>
            <div>
              
            </div>
          </div>
        </div>

        <div class="row justify-content-center mb-5" data-aos="fade">
          <div id="filters" class="filters text-center button-group col-md-7">
            <button class="btn btn-primary active" data-filter="*">Tout</button>
            <button class="btn btn-primary" data-filter=".web">Web</button>
            <button class="btn btn-primary" data-filter=".design">Design</button>
            <button class="btn btn-primary" data-filter=".logo">Logo</button>
          </div>
        </div>  
        
        <div id="posts" class="row no-gutter">
         <div class="item web col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/web1.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/web1.jpg">
            </a>
          </div> 
          
           
         <div class="item design col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">

            <a href="images/design3.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/design3.jpg">
            </a>

          </div>

          <div class="item logo col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/logo4.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/logo4.jpg">
            </a>
          </div>

          <div class="item web col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/web2.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/web2.jpg">
            </a>
          </div> 

          <div class="item design col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/design1.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/design1.jpg">
            </a>
          </div>

          <div class="item logo col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/logo5.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/logo5.jpg">
            </a>
          </div>

          <div class="item web col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/web3.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/web3.jpg">
            </a>
          </div> 

          <div class="item design col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/design15.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/design15.jpg">
            </a>
          </div>

          <div class="item design col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/design16.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/design16.jpg">
            </a>
          </div>

          <div class="item design col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/design17.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/design17.jpg">
            </a>
          </div>

          <div class="item design col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/design18.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/design18.jpg">
            </a>
          </div>
          <div class="item design col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/design19.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/design19.jpg">
            </a>
          </div>

          <div class="item design col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/design20.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/design20.jpg">
            </a>
          </div>

          <div class="item design col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/design21.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/design21.jpg">
            </a>
          </div>

          <div class="item design col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/design19.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/design23.jpg">
            </a>
          </div>

          <div class="item design col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/design2.png" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/design2.png">
            </a>
          </div>

          <div class="item logo col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/logo3.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/logo3.jpg">
            </a>
          </div>

          <div class="item design col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/design4.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/design4.jpg">
            </a>
          </div>

          <div class="item design col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/design22.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/design22.jpg">
            </a>
          </div>

          <div class="item logo col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/logo2.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/logo2.jpg">
            </a>
          </div>

          <div class="item design col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/design5.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/design5.jpg">
            </a>
          </div>

          <div class="item design col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/design6.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/design6.jpg">
            </a>
          </div>

          <div class="item logo col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/logo6.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/logo6.jpg">
            </a>
          </div>

          <div class="item design col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/design7.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/design7.jpg">
            </a>
          </div>

          <div class="item design col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/design8.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/design8.jpg">
            </a>
          </div>

          <div class="item design col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/design9.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/design9.jpg">
            </a>
          </div>

          <div class="item logo col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/logo7.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/logo7.jpg">
            </a>
          </div>

          <div class="item design col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/design10.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/design10.jpg">
            </a>
          </div>

          <div class="item logo col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/logo7.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/logo8.jpg">
            </a>
          </div>

          <div class="item logo col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/logo7.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/logo9.jpg">
            </a>
          </div>

          <div class="item logo col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/logo7.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/logo10.jpg">
            </a>
          </div>

          <div class="item design col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/design11.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/design11.jpg">
            </a>
          </div>

          <div class="item design col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/design12.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/design12.jpg">
            </a>
          </div>
          <div class="item design col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/design13.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/design13.jpg">
            </a>
          </div>

          <div class="item design col-6 col-sm-6 col-md-6 col-lg-4 col-xl-4 mb-4">
            <a href="images/design14.jpg" class="item-wrap fancybox">
              <span class="icon-search2"></span>
              <img class="img-fluid" src="images/design14.jpg">
            </a>
          </div>

          
          

        </div>
      </div>

    </section>

    <section class="site-section" id="contact-section">

   
   
      <div class="container">
        <div class="row">
          <div class="col-12 mb-5 position-relative">
            <h2 class="section-title text-center mb-5">Contactez-Nous</h2>
          </div>
        </div>
        
        <form form method="post" action="enreg_msg.php"  class="form">
          <div class="row mb-4">
            <div class="form-group col-6">
              <input type="text" id= "nom" name="nom" oninput="verifierChamps" class="form-control" placeholder="Nom">
            </div>
            <div class="form-group col-6">
              <input type="text" id= "pre" name="pre" oninput="verifierChamps" class="form-control" placeholder="Prénoms">
            </div>
          </div>

          <div class="row mb-4">
            <div class="form-group col-12">
              <input type="email" name="email" id= "email" oninput="verifierChamps" class="form-control" value="" placeholder="Address Email">
            </div>
          </div>

          <div class="row mb-4">
            <div class="form-group col-12">
              <input type="text" id= "sjt" name="sjt" oninput="verifierChamps" class="form-control" placeholder="Subject du message">
            </div>
          </div>

          <div class="row mb-4">
            <div class="form-group col-12">
              <textarea name="msg" id="msg" cols="30" oninput="verifierChamps" rows="10" class="form-control" placeholder="Veuillez ecrire votre message ici.."></textarea>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <input type="submit" class="btn btn-primary" id= "boutonEnvoyer"  value="Envoyer">
            </div>
          </div>
          
        </form>
      </div>
    </section>
    
   

    <footer class="site-section bg-light footer">
      <div class="container">
        <div class="row mb-5">
          <div class="col-md-3">
            <h3 class="footer-title">Ben Empire Digital</h3>
            <p><span class="d-inline-block d-md-block">Akébé</span> Librevile, Gabon</p>
          </div>
          <div class="col-md-5 mx-auto">
            <div class="row">
              <div class="col-lg-4">
                <h3 class="footer-title">Services</h3>
                <ul class="list-unstyled">
                  <li><a href="#">Web App</a></li>
                  <li><a href="#">Graphic</a></li>
                  <li><a href="#">Branding</a></li>
                </ul>
              </div>
              <div class="col-lg-4">
                
              </div>
              <div class="col-lg-4">
               
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <h3 class="footer-title">Suivez-Nous</h3>
            <a href="#" class="social-circle"><span class="icon-twitter"></span></a>
            <a href="#" class="social-circle"><span class="icon-facebook"></span></a>
            <a href="#" class="social-circle"><span class="icon-instagram"></span></a>
            <a href="#" class="social-circle"><span class="icon-dribbble"></span></a>
            <a href="#" class="social-circle"><span class="icon-linkedin"></span></a>
          </div>
        </div>

        <div class="row">
          <div class="col-12 text-center">
              <p class="copyright"><small>&copy; <script>document.write(new Date().getFullYear());</script> Ben Empire Digital. All Rights Reserved. <br> </small></p>

              <p><a href="#home-section" class="smoothscroll"><span class="icon-arrow_upward mr-2"></span>Allez en Haut</a></p>
            </div>
        </div>
      </div>
    </footer>

  </div> <!-- .site-wrap -->

  <script src="js/jquery-3.3.1.min.js"></script>
  <script src="js/jquery-ui.js"></script>
  <script src="js/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/owl.carousel.min.js"></script>
  <script src="js/jquery.easing.1.3.js"></script>
  <script src="js/aos.js"></script>
  <script src="js/jquery.fancybox.min.js"></script>
  <script src="js/jquery.sticky.js"></script>
  <script src="js/isotope.pkgd.min.js"></script>

  
  <script src="js/main.js"></script>

  
  </body>
</html>