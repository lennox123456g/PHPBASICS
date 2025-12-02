<?php
$heading = 'Home';
//require "functions.php";
require "views/index.view.php";
//these are like controllers and any variable in the controller is seen in the views
//the functions is for the styling we want on a page given a particular route

require 'Database.php';
$config = require('config.php');
//this gets back whatever is returned for the config.php
$db = new Database($config);
$posts = $db -> query ("select * from posts") -> fetchAll();
dd($posts)
