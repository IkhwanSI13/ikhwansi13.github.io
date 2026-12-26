<?php
    $idData = $_GET['id'];    

    $error=false;

    $typeKinerja=1;
    $typeFoodizz=2;
    $typeTanijoy=3;
    $typeOss=4;
    $typeIntip=5;
    $typeInstan=6;
    $typeJejak=7;

    $statPublished=1;
    $statUnpublished=2;
    $statPrivate=3;
    $statSoon=4;

    $urlGooglePlay="#";
    $urlAppStore="#";

    switch ($idData) {
      case $typeKinerja:
        $name="Kinerja";
        $srcIcon="img/app/ic_kinerja.webp";
        $published=$statPublished;
        $userInstalled="1.274 users (29 July 2020) at GooglePlay";
        $description="Aplikasi untuk membantu pegawai BPRD DKI Jakarta mengukur kinerjanya masing-masing dari mulai indikator kinerja utama milik individu, sampai nanti mengukur indikator kinerja unit.";
        $screenshots = array("img/ss/kinerja1.jpg","img/ss/kinerja2.jpg","img/ss/kinerja3.jpg");

        $googlePlay=true;
        $appStore=false;
        $urlGooglePlay="https://play.google.com/store/apps/details?id=com.cartenz.ksb";
        $urlAppStore="";
        break;
      case $typeFoodizz:
        $name="Foodizz";
        $srcIcon="img/app/ic_foodizz.png";
        $published=$statUnpublished;
        $userInstalled="";
        $description="";
        $screenshots = array("img/ss/foodizz1.jpg","img/ss/foodizz2.jpg","img/ss/foodizz3.jpg","img/ss/foodizz4.jpg");

        $googlePlay=true;
        $appStore=false;
        $urlGooglePlay="";
        $urlAppStore="";
        break;
      case $typeTanijoy:
        $name="Tanijoy";
        $srcIcon="img/app/ic_tanijoy.png";
        $published=$statUnpublished;
        $userInstalled="11.251 users (29 July 2020) at GooglePlay";
        $description="";
        $screenshots = array("img/ss/tanijoy1.png","img/ss/tanijoy2.png","img/ss/tanijoy3.png","img/ss/tanijoy4.png","img/ss/tanijoy5.png","img/ss/tanijoy6.png");

        $googlePlay=true;
        $appStore=false;
        $urlGooglePlay="";
        $urlAppStore="";
        break;
      case $typeOss:
        $name="Kamus OSS";
        $srcIcon="img/app/ic_oss.webp";
        $published=$statPublished;
        $userInstalled="1.000+ users (29 July 2020) at GooglePlay";
        $description="Melalui platform ini, pelaku usaha dan pelaku kuasa usaha dapat mengakses kamus OSS dengan mudah dan mendapatkan informasi seluas-luasnya terkait Sistem OSS dan permasalahan penanaman modal. Aplikasi ini menampilkan kamus solusi pada halaman utama, dimana pengguna aplikasi diminta untuk melakukan pencarian terhadap permasalahannya sebelum melangkah ke konsultasi lanjut.";
        $screenshots = array("img/ss/oss1.webp","img/ss/oss2.webp","img/ss/oss3.webp","img/ss/oss4.webp");

        $googlePlay=true;
        $appStore=true;
        $urlGooglePlay="https://play.google.com/store/apps/details?id=id.co.cartenz.oss";
        $urlAppStore="https://apps.apple.com/ug/app/kamus-oss/id1492223519";
        break;
      case $typeIntip:
        $name="Intip";
        $srcIcon="img/app/ic_intip.png";
        $published=$statSoon;
        $userInstalled="";
        $description="Soon...";
        $screenshots = array();

        $googlePlay=false;
        $appStore=false;
        $urlGooglePlay="";
        $urlAppStore="";
        break;
      case $typeInstan:
        $name="Instan";
        $srcIcon="img/app/ic_instan.png";
        $published=$statSoon;
        $userInstalled="";
        $description="Soon...";
        $screenshots = array();

        $googlePlay=false;
        $appStore=false;
        $urlGooglePlay="";
        $urlAppStore="";
        break;
      case $typeJejak:
        $name="Jejak";
        $srcIcon="img/app/ic_jejak.webp";
        $published=$statPublished;
        $userInstalled="5.700+ users (29 July 2020) at GooglePlay";
        $description="Jejak App dirancang untuk mencatat mobilitas kita dengan media kode QR unik. Kode QR individu yang terdaftar aplikasi Jejak App akan berguna untuk sebagai alat identifikasi individu tersebut. Cara kerja aplikasi Jejak App yaitu petugas pada lokasi yang terdaftar akan memindai QR Anda. Sebaliknya pun bisa terjadi, lokasi terdaftar akan terpasang kode QR yang nantinya harus Anda pindai. ";
        $screenshots = array("img/ss/jejak1.webp","img/ss/jejak2.webp","img/ss/jejak3.webp","img/ss/jejak4.webp");

        $googlePlay=true;
        $appStore=true;
        $urlGooglePlay="https://play.google.com/store/apps/details?id=id.co.cartenz.jktqrenduser.androprod2";
        $urlAppStore="https://apps.apple.com/us/app/id1524773194";
        break;
      default:
        $error=true;
    }

?>