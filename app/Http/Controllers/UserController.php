<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function changePassword(Request $request)
    {
        return view('users.change-password');
    }
 
    public function changePasswordSave(Request $request)
    {
        
        $this->validate($request, [
            'current_password' => 'required|string',
            'new_password' => 'required|confirmed|min:8|string'
        ]);
        $auth = Auth::user();
 
 // The passwords matches
        if (!Hash::check($request->get('current_password'), $auth->password)) 
        {
            return back()->with('error', "Current Password is Invalid");
        }
 
// Current password and new password same
        if (strcmp($request->get('current_password'), $request->new_password) == 0) 
        {
            return redirect()->back()->with("error", "New Password cannot be same as your current password.");
        }
 
        $user =  User::find($auth->id);
        $user->password =  Hash::make($request->new_password);
        $user->updated_by = Auth::user()->id;
        $user->save();
        return back()->with('success', "Password Changed Successfully");
    }
    public function update_profile(){
        $student = Student::where('user_id', Auth::user()->id)->first();
        return view('users.update_profile', compact('student'));
    }
    public function update(Request $request){
        try{
            $data = User::where('id', Auth::user()->id)->first();
            if (request()->hasFile('picture')) {
                $image = request()->picture;
                $email = Auth::user()->email;
                $id = Auth::user()->id;
                $time = strstr($email, '@', true);
                
                $image_name_pp = $id . $time . '.' . $image->getClientOriginalExtension();
        
                $file_path = public_path('profile_picture/'.$data['picture']);

                if(file_exists($file_path)) {
                    unlink($file_path);
                }
                $dir = 'profile_picture/';
                //move file
                $image->move($dir, $image_name_pp);
                $data->picture = $image_name_pp;
            }
            $data-> save();
            $st_mb = Student::where('user_id', Auth::user()->id)->first();
            $st_mb->st_mobile = $request->st_mobile;
            $st_mb->save();
            return redirect()->route('profile')->with('success', "Profile Picture updated Successfully");
        }
        
        catch(\Exception $e){
            return redirect()->route('profile')->with('fail', "Profile Picture updated Failed");
        }
    }
    
}