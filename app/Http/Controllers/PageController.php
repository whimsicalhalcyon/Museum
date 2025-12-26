<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Exhibit;
use App\Models\Image;
use App\Models\Report;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function welcome(){
        $exhibits = Exhibit::all();
        $users = User::all();
        $images = Image::all();
        return view('welcome', ['memories' => $exhibits, 'users' => $users, 'images' => $images]);
    }

    public function registration(){
        return view('registration');
    }
    public function authorization(){
        return view('authorization');
    }

    public function profile(){
        $user = User::query()->where('id', Auth::id())->first();
        $exhibits = Exhibit::query()->where('user_id', Auth::id())->get();
        $comment = Comment::query()->where('user_id', Auth::id())->get();
        $images = Image::query()->orderBy('created_at', 'desc')->limit(3)->get();
        $tags = Tag::query()->where('user_id', Auth::id())->first();
        return view('user.profile', ['user' => $user, 'memories' => $exhibits, 'comments' => $comment, 'images' => $images, 'tags' => $tags]);
    }

    public function panel(){
        $exhibits = Exhibit::all();
        $users = User::all();
        if (Auth::user()->role  == 'admin') {
            return view('panel', ['exhibits' => $exhibits, 'users' => $users]);
        } else {
            return view('panel', ['exhibits' => $exhibits, 'users' => $users]);
        }
    }

    public function report(Exhibit $exhibit){
        $reports = Report::query()->where('user_id', Auth::id())->get();
        return view('user.report', [ 'reports' => $reports, 'exhibit' => $exhibit]);
    }

    public function admin(){
        $users = User::all();
        $exhibits = Exhibit::all();
        $reports = Report::all();

        return view('admin.index', ['users' => $users, 'exhibits' => $exhibits, 'reports' => $reports]);
    }
    public function chronometer(){
        $exhibits = Exhibit::all();
        $users = User::all();
        $images = Image::all();

        return view('chronometer', ['memories' => $exhibits, 'images'=>$images, 'users' => $users]);
    }

    public function room(){
        $exhibits = Exhibit::all();
        $images = Image::query()->orderBy('created_at', 'desc')->limit(3)->get();

        return view('room', ['memories' => $exhibits, 'images'=>$images]);
    }

    public function chest(){
        $random = Exhibit::query()->inRandomOrder()->first();
        $images = Image::query()->orderBy('created_at', 'desc')->limit(3)->get();

        //dd($random);
        return view('chest', ['memory' => $random, 'images'=>$images]);
    }

    public function account(User $user){
        $exhibits = Exhibit::query()->where('user_id', $user->id)->get();
        $images = Image::all();
        return view('account', ['memories' => $exhibits, 'user' => $user, 'images' => $images]);
    }

}
