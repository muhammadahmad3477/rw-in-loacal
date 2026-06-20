<?php

namespace App\Http\Controllers;
use App\Models\start;

use Illuminate\Http\Request;

class startController extends Controller
{
    //
    function first(Request $req)
    {
        $a=new start();
        $a->name=$req->name;
        $a->password=$req->password;
        $a->save();
        if($req)
            {
                echo "added";
            }
            else{
                echo "try again";
            }
    }
    // display function
    function display()
    {
        $dis=start::all();
        return view('display',['a'=>$dis]);
    }
    // delete method
    function delete($id)
    {
        $del=start::destroy($id);
       return redirect('dis');
    }
    // update method
    function update(Request $req,$id)
    {
        $u=start::find($id);
       return view('update',['r'=>$u]);
    }
    // update2 method
    function update2(Request $req,$id)
    {
        $uw=start::find($id);
        $uw->name=$req->name;
        $uw->password=$req->password;
       $uw->save();
       if($req)
        {
            return redirect('dis');
        }
        else{
            echo "unupdate";
        }
    }
}
