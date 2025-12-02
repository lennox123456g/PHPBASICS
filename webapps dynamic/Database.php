<?php
//this is an alternative to the next one
//it can further be eased using __construct
class Database{
    public function __construct($config,$username ='root',$password='')//pushed up dynamic data
    {
        
    }(){
        $dsn = 'mysql:'. http_build_query($config,'$username','password');
        //pass to pdo
        $pdo= new PDO($dsn);//data source naem which is a string the declare database
        

    }
    public function query($query,$params =[]){
        //prepare a new query
        $statement = $this-> connection ->($query,$params);
        //mysql executing the query
        $statement -> execute($params);//this is where we bind parameters from but we make them dynamic
        //fetch results
        return $statement -> fetchAll(PDO:: FETCH_ASSOC);//WE are fetching as an associative array
        //now arranging the results in a list
        //look at making the password and username dynamic  9n the futire there is a way to do oit 

    }

}
$db = new Database();
$posts = $db -> query();
foreach($posts as $post){
    echo "<li>" .$post['title']. "<li>";
}

/*connect to my sql database using PHP Database object 
//create a new instance of the PDO first
$dsn = "mysql:host=localhost;port=3306;dmname=myapp;charset=utf8mb4";
//pass to pdo
$pdo= new PDO($dsn);//data source naem which is a string the declare database
//prepare a new query
$statement = $pdo -> prepare("select * fro posts");
//mysql executing the query
$statement -> execute();
//fetch results
$posts = $statement -> fetchAll(PDO:: FETCH_ASSOC);//WE are fetching as an associative array
//now arranging the results in a list

foreach($posts as $post){
    echo "<li>" .$post['title']. "<li>";
}


//more oraganised version
//it can further be eased using __construct
class Database{
    public function query(){
        $dsn = "mysql:host=localhost;port=3306;dmname=myapp;charset=utf8mb4";
        //pass to pdo
        $pdo= new PDO($dsn);//data source naem which is a string the declare database
        //prepare a new query
        $statement = $pdo -> prepare("select * fro posts");
        //mysql executing the query
        $statement -> execute();
        //fetch results
        return $statement -> fetchAll(PDO:: FETCH_ASSOC);//WE are fetching as an associative array
        //now arranging the results in a list

    }
}
$db = new Database();
$posts = $db -> query();
foreach($posts as $post){
    echo "<li>" .$post['title']. "<li>";
}
