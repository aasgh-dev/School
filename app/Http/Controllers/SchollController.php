<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SchollController extends Controller
{
    public function StudentInfo($name, $age, $score){
        return "Name is ". $name ." Ahmed Age is ". $age . " Years Degree is" . $age;
    }
}
