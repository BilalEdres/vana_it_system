<?php
use App\Models\Employee;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('home');
});


Route::get('/email', function () {
    return view('email');
});


Route::get('/cilist', function () {
    return view('cilist', [
        'employee' => Employee::all()
    ]);
});

Route::get('/server', function () {
    return view('server');
});

Route::get('/report', function () {
    return view('report');
});

Route::get('/users/{id}', function ($id)  {

$user = Employee::find($id);
  

    return view('user',['user'=>$user]);
});

Route::get('/users', function () {
    return view('users', [
        'employee' =>Employee::all()
    ]);
});
