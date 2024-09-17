<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function index(){
        // $group = new Group();
        $name_cnt = "index";
        return view('home', ['name_cnt' => $name_cnt]);
    }

    public function store(){
        // $group = new Group();
        
        return "store";
    }


    public function delete($id_group){
        // $group = new Group();
        
        return "delete $id_group";
    }
}
