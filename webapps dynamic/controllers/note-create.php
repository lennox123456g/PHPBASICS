<? php
$heading ='create';

if($_SERVER['REQUEST_METHOD']) === POST {
    $errors=[];
    if strlen($_POST[body] === 0){
        $errors['bodt'] ='A body is required ';

    }
    /*put these in the validator file 
    
    //to control the number of input characters 

    if (strlen ($_POAT ['body']) > 1000){
        $errors['body'] = 'The body can not be ,more than 1,000 characters'
    }


    //to make sure input is not empty
    if (empty($errors)){
        $db-> query('INSERT INTO notes(body,user_id) VALUES(:body, :user_id)',[
            'body' => $_POST['body'],
            'user_id ' => 1
        ]);

        require views.
    }

}
