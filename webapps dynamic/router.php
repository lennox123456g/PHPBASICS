<?php
//this file was initially in index at this level
//this handles the current routing
//for parsing and routing
require "functions.php";
require "router.php;


//we can as well just use $urlis = parse_url($_SERVER ['REQUEST_URI])['path']
//we take this file to router.php

$urlis = $_SERVER['REQUEST_URI'];


//  require 'controllers/about.php'; with the about php here,you can remove the .php in the href in the body
//instead of repeating for everyroute,
//we can do associative arrays

$routes = [//these are listeneers for the uris
    '/' => 'controllers/index.php',
    '/about' => 'controllers/about.php',
    '/wego' => 'controllers/wego.php',
    '/notes' => 'controllers/wego.php',


]
    //aborting fuction
function abort(){
//aborting lines thses can be put in a function above and the function is jjust referenced here
   http_response_code(404);
   echo"Sorry. Not Found.";
   //or we can create a 404 page with a link that gets them back to the right page
   die();}

   //abort(); if put them in a function up


//put this in a function to control the routing
function routeToController($uri,$routes){
   if (array_key_exists(urlis,$routes)){
require $routes[$uri];
}else{
   //aborting lines thses can be put in a function above and the function is jjust referenced here
   http_response_code(404);
   echo"Sorry. Not Found.";
   //or we can create a 404 page with a link that gets them back to the right page
   die();
}}

//..we offer a status code incase one enter a key/page that doesnt exist where we use http respose code


//when you do thuis ,remove the one above
/*
if ($urlis === '/'){
    require 'controllers/index.php';
}else if  ($urlis === 'about'){
    require 'controllers/about.php';

}
else if  ($urlis === 'wego'){
    require 'controllers/wego.php';

}