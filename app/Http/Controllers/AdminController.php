<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    //
    public function index()
    {
        return view('adminView/index');
    }

    public function Error404()
    {
        return view('adminView/Error404');
    }
    public function blank()
    {
        return view('adminView/blank');
    }
    public function buttons()
    {
        return view('adminView/buttons');
    }
    public function cards()
    {
        return view('adminView/cards');
    }
    public function charts()
    {
        return view('adminView/charts');
    }
    public function forgot_Password()
    {
        return view('adminView/forgot_password');
    }
    public function loginAdmin()
    {
        return view('adminView.loginAdmin');
    }
    public function register()
    {
        return view('adminView/register');
    }
    public function tables()
    {
        return view('adminView/tables');
    }
    public function utilities_animation()
    {
        return view('adminView/utilities_animation');
    }
    public function utilities_border()
    {
        return view('adminView/utilities_border');
    }
    public function utilities_color()
    {
        return view('adminView/utilities_color');
    }
    public function utilities_other()
    {
        return view('adminView/utilities_other');
    }
}
