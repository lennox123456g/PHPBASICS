<?php
function dd($Value){
    echo "<pre>";
    var_dump($Value);
    echo"</pre>";

    die();
}




//a real better one
function urlis($Value){
     return $_SERVER['REQUEST_URI'] == '/' ? 'bg-gray-900 text-white': 'bg-gray-600';

}

//samething is the route is that ,let the backgroun dbe that,otherwise
//now we catch this and apply it in the ferfs for the particular styes we want it to work on,we may  ot need an echo
//the version below is for when we havent created the last function above /extrcated  which is loger and more boiler plate
//if ($_SERVER['REQUEST_URI'] == '/'){
 //   echo'bg -ray-9oo';
//}
//else {
//    echo 'text-gray=800'
//}
//bettre way to write teh function
//so in the body 1 line i used thi uri1('/') on the first  the function way and better way
//and this on the last if $_SERVER['REQUEST_URI'] == '/' ? 'bg-gray-900 text-white': 'bg-gray-600';
//the function is going to be used in all root php files ,,so to avoid repeating in each ,create a file with the function
//it is imlprorte is used in the other files at this level and the urli function is also added to the hrefs in the body
//it coulld be like helps in direct actuive navigatiom styling which is very vital logic
//for current page styling
/*function base_path($path){
    return BASE_PATH.$path;
}
now the base path for the view require 
function view($path){
   return base_path('views/'.$path); // viewes path
}