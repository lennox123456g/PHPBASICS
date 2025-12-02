<?php
class Validator
{
    //validator for user input which is public static function
    //not using any state 
    public function string($value, $min =1 , $max=INF){
        $value = trim($value)
        return strlen($value) >= $min &&  strlen($value) =< $max;
        
    }

    //spublic static function for the email validadtor
    //also not using any state 
    public static function email($value){
        filter_var($value ,FILTER_VALIDATE_EMAIL);

    }
}