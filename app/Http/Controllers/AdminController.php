<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        try {
            $admins = DB::table('admins')->get();
        } catch (\Exception $e) {
            $admins = collect([(object)['admin_id'=>1,'username'=>'admin','first_name'=>'System','last_name'=>'Admin']]);
        }
        return view('admins.index', compact('admins'));
    }
}
