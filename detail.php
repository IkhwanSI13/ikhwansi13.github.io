<?php
include 'data.php';
?>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="Profile of Ikhwan Koto">
  <meta name="author" content="Ikhwan Koto">
  
  <meta property="og:image" content="http://ikhwankoto.com/img/pp_small.jpg">
  <meta property="og:title" content="Profile of Ikhwan Koto"/>  
  <meta property="og:description" content="Developer."/>  

  <title>Ikhwan Koto</title>

  <!-- Bootstrap core CSS -->
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom fonts for this template -->
  <link href="https://fonts.googleapis.com/css?family=Saira+Extra+Condensed:500,700" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Muli:400,400i,800,800i" rel="stylesheet">
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">

  <!-- Custom styles for this template -->
  <link href="css/resume.min.css" rel="stylesheet">

  <style type="text/css">
    .iconApps {
      width: 42px;
      height: 42px;
      filter: grayscale(0);
    }
    .iconApps:hover {
      width: 42px;
      height: 42px;      
      filter: grayscale(100);
    }
    .iconAppsLarge {
      width: 120px;
      height: 120px;
      filter: grayscale(0);
    }
    .ss {
      width: 240px;
      height: auto;
      margin-top: 12px;
    }
    .store {
      width: auto;
      height: 45px;
    }

    #wrapper {
    border: 1px solid blue;
    }
    #div1 {
        display: inline-block;
        width:120px;
        height:120px;
        border: 1px solid red;
    }
    #div2 {
        display: inline-block;
        width:120px;
        height:120px;
        border: 1px solid green;
    }
  </style>

</head>

<body id="page-top">

  <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top" id="sideNav">
    <a class="navbar-brand js-scroll-trigger" href="#page-top">
      <span class="d-block d-lg-none">Ikhwan Koto</span>
      <span class="d-none d-lg-block">
        <img class="img-fluid img-profile rounded-circle mx-auto mb-2" src="img/pp.jpg" alt="">
      </span>
    </a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link js-scroll-trigger" href="http://ikhwankoto.com/#projects">Back</a>
        </li>
      </ul>
    </div>
  </nav>

  <?php 
    if($error==false){
  ?>
  <section class="resume-section p-3 p-lg-5 d-flex justify-content-center" id="projects">
    <div class="w-100">

      <div class="container" style="margin-bottom:2rem!important;">
        <div class="row justify-content-md-center">
          <div class="col-md-auto">
            <img src="<?php echo $srcIcon ?>" alt="AppsIcon" class="iconAppsLarge">
          </div>
          <div class="col">
            <h2 class="mb-4 text-primary" style="margin-bottom:0rem!important;"><?php echo $name ?></h2>

            <?php
              if($published==$statPublished){
            ?>
            <p class="badge badge-success">Published</p>
            <a href="#" class="badge badge-dark" data-toggle="modal" data-target="#exampleModalCenter">?</a>
            <!-- Modal -->
            <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
				<div class="modal-dialog modal-dialog-centered" role="document">
					<div class="modal-content">
					    <div class="modal-header">
					        <h5 class="modal-title" id="exampleModalLongTitle">Published</h5>
					        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
					          	<span aria-hidden="true">&times;</span>
					        </button>
						</div>
					    <div class="modal-body">
					      	<p>This application is available in the store.</p>
					    </div>
					</div>
				</div>
			</div>
            <?php
              }else if($published==$statUnpublished){
            ?>
            <p class="badge badge-secondary">Unpublished</p>
            <a href="#" class="badge badge-dark" data-toggle="modal" data-target="#exampleModalCenter">?</a>
            <!-- Modal -->
            <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
				<div class="modal-dialog modal-dialog-centered" role="document">
					<div class="modal-content">
					    <div class="modal-header">
					        <h5 class="modal-title" id="exampleModalLongTitle">Unpublished</h5>
					        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
					          	<span aria-hidden="true">&times;</span>
					        </button>
						</div>
					    <div class="modal-body">
					      	<p>This application is published on the Store in a stable version and is already used by users, but for some reason, this is not available at this time.</p>
					    </div>
					</div>
				</div>
			</div>
            <?php
              }else if($published==$statPrivate){
            ?>
            <p class="badge badge-warning">Private Apps</p>
            <a href="#" class="badge badge-dark" data-toggle="modal" data-target="#exampleModalCenter">?</a>
            <!-- Modal -->
            <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
				<div class="modal-dialog modal-dialog-centered" role="document">
					<div class="modal-content">
					    <div class="modal-header">
					        <h5 class="modal-title" id="exampleModalLongTitle">Private</h5>
					        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
					          	<span aria-hidden="true">&times;</span>
					        </button>
						</div>
					    <div class="modal-body">
					      	<p>This application is for certain users, such as internal company needs. So this application is not available in the store.</p>
					    </div>
					</div>
				</div>
			</div>
            <?php
              }else if($published==$statSoon){
            ?>
              <p class="badge badge-warning">Release soon..</p>
            <?php
              }
            ?>

            <!--p style="margin-bottom:0rem!important;color:#0F89E6;font-weight: bold;"> <span style="color:black">x</span></p-->
            <p style="margin-bottom:0rem!important;"><?php echo $userInstalled ?></p>
            <a href="https://www.yukngoding.id/2020/08/05/cara-menghitung-total-install-apps-di-google-play-console/" class="badge badge-info" target="_blank" rel="noopener noreferrer">How to calculate it?</a>
          </div>
          <div class="col col-md-5">
            <?php
              if($googlePlay==true){
            ?>
              <a href="<?php echo $urlGooglePlay ?>" style="margin-bottom:2rem!important;" target="_blank" rel="noopener noreferrer">
                <img src="img/store_googleplay.png" alt="GooglePlay" class="store">
              </a>
            <?php
              }
              if($appStore==true){
            ?>
              <a href="<?php echo $urlAppStore ?>" target="_blank" rel="noopener noreferrer">
                <img src="img/store_appstore.png" alt="Appstore" class="store">
              </a>
            <?php
              }
            ?>
          </div>
        </div>
      </div>

      <p><?php echo $description ?></p>

      <ul class="list-inline dev-icons">
        <?php  
          foreach ($screenshots as $value) {
            echo '
              <li class="list-inline-item">
                <img src="'.$value.'" alt="Ss" class="ss">
              </li>
            ';
          }
        ?> 
      </ul>

    </div>
  </section>
  <?php 
    }else{
  ?>
  <section class="resume-section p-3 p-lg-5 d-flex justify-content-center" id="projects">
    <div class="w-100">
      <div class="container" style="margin-bottom:2rem!important;">
        <h2 class="mb-4 text-primary" style="margin-bottom:0rem!important;">404 Not Found</h2>
      </div>
    </div>
  </section>
  <?php 
    }
  ?>
  
  </div>

  <!-- Bootstrap core JavaScript -->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Plugin JavaScript -->
  <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom scripts for this template -->
  <script src="js/resume.min.js"></script>

</body>

</html>
