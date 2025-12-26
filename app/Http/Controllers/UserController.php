<?php

namespace App\Http\Controllers;

use App\Models\Exhibit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function reg(Request $request) {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
        ],
        [
            'required' => 'Поле обязательно для заполения',
        ]);
        $path='';

        $user = new User();
        $user->surname=$request->surname;
        $user->name=$request->name;
        $user->login=$request->login;
        $user->email=$request->email;
        $user->password=md5($request->password);
        if($request->file('img')) {
            $path = $request->file('img')->store('public/img');
        }
        $user->img = '/storage/'.$path;

        $user->save();
        return redirect()->route('welcome');
    }

    public function auth(Request $request) {
        $request->validate([
            'login' => 'required',
            'password' => 'required',
        ],
        [
            'required' => 'Поле обязательно для заполнения'
        ]);

        $user = User::query()
            ->where('login', $request->login)
            ->where('password', md5($request->password))
            ->first();

        if($user) {
            Auth::login($user);
            return redirect()->route('welcome');
        } else {
            return redirect()->back();
        }
    }

    public function logout() {
        Auth::logout();
        return redirect()->route('authorization');
    }

    public function update(Request $request, User $user) {
        $path='';
        $user->surname = $request->surname;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->login = $request->login;
        $user->biography=$request->biography;
        if($request->file('img')) {
            $path = $request->file('img')->store('public/img');
        }
        $user->img = '/storage/'.$path;

        $user->update();
        return redirect()->route('user.profile');
    }

    public function role(User $user, Request $request) {
        $user->role = $request->role;
        $user->update();
        return redirect()->route('admin.index');
    }

    public function adminSorted(User $user, Request $request) {
        $query = User::query();

        if($request->role && $request->role !== 0) {
            $query = $query->where('role', $request->role);
        }
        $users = $query->paginate()->appends($request->query());
        return view('admin.index', ['users' => $users, 'exhibits' => Exhibit::all()]);

    }

    public function activate(User $user, Request $request) {
        $user->active = $request->active;
        $user->update();
        return redirect()->route('admin.index');
    }
}
