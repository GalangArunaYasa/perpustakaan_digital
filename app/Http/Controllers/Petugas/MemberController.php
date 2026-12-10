<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    
    public function index(){
        return view('petugas.member.index');
    }
    public function history(){
        return view('petugas.history.index');
    }
}
