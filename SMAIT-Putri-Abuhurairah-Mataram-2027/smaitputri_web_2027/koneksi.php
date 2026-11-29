<?php
declare(strict_types=1);
$configFile=__DIR__.'/config.php';
if(!is_file($configFile)){http_response_code(500);exit('Salin config.example.php menjadi config.php dan isi kredensial database.');}
$config=require $configFile;
date_default_timezone_set($config['timezone']??'Asia/Makassar');
try {
 $pdo=new PDO('mysql:host='.$config['db_host'].';dbname='.$config['db_name'].';charset=utf8mb4',$config['db_user'],$config['db_pass'],[
  PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false
 ]);
} catch(PDOException $e){error_log($e->getMessage());http_response_code(500);exit('Koneksi database gagal. Periksa config.php dan hak akses database hosting.');}
