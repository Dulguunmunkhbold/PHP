 <?php

     echo "This is index <br>";
     echo "file path  = " . __FILE__;
     $rootPath = str_replace('\\', '/', dirname(dirname(__FILE__)));
     echo "<br> rootPath = {$rootPath}";
     define("ROOT", $rootPath);
     require ROOT . "/inc/conf.php";
     require ROOT . "/inc/db.php";

     // FRONT CONTROLLER бусад скриптүүдийг URL хамааралж дуулна

     // RELATIVE path : users/home.php-ийг бичиж require хийх
     //  Дамжуулсан параметрийг home.php дотор хэвлэх
     // require('../pages/users/home.php');
 ?>

 <?php
     // echo __FILE__;
     // echo "<br>" . __DIR__ . '<br>';

     // // ABSOLUTE PATH: ашиглахын давуу тал
     // require (ROOT . "/pages/users/home.php");

     // echo "ROOT = " . ROOT;

     $page = @$_SERVER["REDIRECT_URL"];

     if (empty($page)) {
         require ROOT . '/pages' . '/home.php';
     } else {
         $script = ROOT . "/pages$page.php";
         echo $script;
         if (file_exists($script)) {
        require $script;
         } else {
        require ROOT . '/pages' . '/404.php';
         }
     }
     // $script =ROOT . '/pages'.  $_SERVER['REDIRECT_URL'] . '.php';
     // require($script);
     // echo "<br> script = " . $script;
     function redirect($url)
     {
         header("Location: $url");
         exit;
     }
     function dd($arr)
     {
         echo "<pre>";
         print_r($arr);
      //exit;
     } # dd-> debug die"

     // $_POSTоор өгөгдөл орж ирнэ
     // тэр өгөгдөл нь security  дайралт байж болох тул
     // энд security  хамгаалалт хийх хэрэгтэй
     function post($name, $length = null)
     {
         $value = $_POST[$name];

         // өгөгдлийг ариутгаж байна sanytize.
         // drop table '1 = 1' зэргээр сэжигтэй өгөгдлөөс хамгаалах
         // mусгай тэмдэгтүүдийг зүгээр л бичиглэл болгоно.
         $value = addslashes($value);

         if (! is_null($length) && mb_strlen($value) > $length) {
        $value = mb_substr($value, 0, $length);
        echo "security alert! :$name нь урт байна. ";
         }
    return $value;
 }