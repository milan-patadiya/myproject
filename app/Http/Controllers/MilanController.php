<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Milan;


class MilanController extends Controller
{
    public function index()
    {
        if(!session()->has('user_id'))
            {
                return redirect()->route('login');
            }
        $data = Milan::all();
        return view('user', compact('data'));
    }

    public function form()
    {
        return view('form');
    }

    public function insert(Request $req)
    {

        $req->validate([
            'name' => 'required|string|max:100',
            'address' => 'required|string',
            'city' => 'required',
            'image' => 'required|image|mimes:jpg,jpeg,png',
            'skills' => 'required',
            'gender' => 'required'
        ]);

        $skills = implode(',', $req->skills);

        $imagename = time() . '.' . $req->image->extension();
        $req->image->move(public_path('images'), $imagename);

        $m = new Milan();
        $m->name = $req->name;
        $m->address = $req->address;

        $m->city = $req->city;

        $m->skills = $skills;
        $m->gender = $req->gender;
        $m->image = $imagename;
        $m->save();

        return redirect()->route('data');
    }
    public function delete($id)
    {
        $data = Milan::find($id);
        $data->delete();
        return redirect()->route('data');
    }

    public function edit($id)
    {
        $data = Milan::find($id);
        return view('edit', compact('data'));
    }
    public function update(Request $req)
    {               $m=Milan::find($req->id);

        $sk = implode(',', $req->skills);
        if($req->hasFile('image')){
 $imagename = time() . '.' . $req->image->extension();
        $req->image->move(public_path('images'), $imagename);
        $m->image = $imagename;

        };
       
       
        $m->name = $req->name;
        $m->address = $req->address;

        $m->city = $req->city;

        $m->skills = $sk;
        $m->gender = $req->gender;
        
        $m->save();
        return redirect()->route('data');

    }
}
