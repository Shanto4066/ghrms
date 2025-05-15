<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;

class ProfileController extends Controller
{
    public function index()
    {
        $me = Auth::user();

        return view('profile.profile',compact('me'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        // ini_set('memory_limit', '1024M');
        if ($request->hasFile('proimage')) {
            $request_image = $request->file('proimage');

            try {

                $image = Image::make($request_image);
                $image_path = public_path('/resources/images/userimages/');

                if (! File::exists($image_path)) {
                    File::makeDirectory($image_path);
                }

                $image_name = Auth::user()->username.'.'.$request_image->getClientOriginalExtension();

                $image->resize(null, 1000, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $image->save($image_path.$image_name);
                User::where('id', Auth::user()->id)->update([
                    'email' => $request->Office_Email,
                    // 'personal_email' => $request->personal_email,
                    'personal_mobile' => $request->personal_mobile,
                    'official_mobile' => $request->official_mobile,
                    // 'present_address' => $request->present_address,
                    // 'facebook_id' => $request->facebook_id,
                    'photo' => '/resources/images/userimages/'.$image_name,
                ]);
                $notify = ['messege' => 'Image uploaded and save successfully.', 'alert-type' => 's'];

                return back()->with($notify);
            } catch (Exception $e) {
                $notify = [$e->getMessage() => 'Image not uploaded successfully.', 'alert-type' => 'e'];

                return back()->with($notify);
            }
        } else {
            User::where('id', Auth::user()->id)->update([
                'email' => $request->Office_Email,
                // 'personal_email' => $request->personal_email,
                'personal_mobile' => $request->personal_mobile,
                'official_mobile' => $request->official_mobile,
                // 'present_address' => $request->present_address,
                // 'facebook_id' => $request->facebook_id,
            ]);
            $notify = ['messege' => 'Data save successfully.', 'alert-type' => 's'];

            return back()->with($notify);
        }

    }
}
