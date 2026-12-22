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

<div>
    <p> ABSOLUTE PATH: ашиглахын давуу тал <br>Хэрэв relative path ашиглачихсан байхад файлыг өөр байранд аваачвал өнөөх
        path маань ажиллахгүй</p>
</div>
<?php
    // echo __FILE__;
    // echo "<br>" . __DIR__ . '<br>';

    // // ABSOLUTE PATH: ашиглахын давуу тал
    // require (ROOT . "/pages/users/home.php");

    // echo "ROOT = " . ROOT;

    // dd($_SERVER);
    echo "=======================<br>";
    //echo dd($_SERVER);
    echo "=======================<br>";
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

    function dd($arr)
    {
    echo "<pre>";
    print_r($arr);
      //exit;
} # dd-> debug die"