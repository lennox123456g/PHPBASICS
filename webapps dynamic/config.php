<?php
//has the databse passwords etc 
//we configure it in the index 
return[
    //database credentials
    'database' =>[
        'host' => 'local host',
        'port' => 3306 ,
        'dbname' => 'myapp',
        'charset' => 'utf8mb4'
    ],
    //third party apps and APIs  if needed
    'services'=> '' ,
    'prerender'=> [
        'token' =>'',
        'secret' => '',
    ],

];