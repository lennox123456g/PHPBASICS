<?php

//this handles the current routing
require "functions.php";
require "router.php";
require "Database.php";
$config = require('config.php');
$db = new Database($config['database']);

//to avaoid sql injection
$id = $GET['id'];
//query brought here
$query= "select * from posts where id=? ";
$posts = $db -> query($query,[$id]) -> fetchAll();
//the id is for binding with the params in the database to avoid sql injection
dd($posts);


/*class Person{
    public $name; 
    public $age;

    public function breathe(){
        echo "breathing"
    }
}

$person = new Person();

$person -> name = 'John Doe';
$person -> age = 25

dd($person -> age );//even when we put name or breathing
/*we can as well just use $urlis = parse_url($_SERVER ['REQUEST_URI])['path']
//we take this file to router.php

$urlis = $_SERVER['REQUEST_URI'];

if ($urlis === '/'){
    require 'controllers/index.php';
}else if  ($urlis === 'about'){
    require 'controllers/about.php';

}
else if  ($urlis === 'wego'){
    require 'controllers/wego.php';

}
//  require 'controllers/about.php'; with the about php here,you can remove the .php in the href in the body
//instead of repeating for everyroute,
//we can do associative arrays

/*$routes = [
    '/' => 'controllers/index.php',
    '/about' => 'controllers/about.php',
    '/wego' => 'controllers/wego.php',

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

..we offer a status code incase one enter a key/page that doesnt exist where we use http respose code


when you do thuis ,remove the one above

//
class Database{
}
///incae we want to change the requiores 
