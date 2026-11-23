<?php

namespace App\Http\Controllers\company;

use App\Http\Controllers\Controller;
use App\Models\company\company_sbu_levels;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;

class SbuLevelsController extends Controller
{
    public function index(Request $request)
    {
        $buID = $request->buId;
        $buname = $request->buname;

        return view('basic_settings.company.sbu.sbunew', compact('buname', 'buID'));
    }

    public function store(Request $request)
    {
        ini_set('memory_limit', '1024M');
        if ($request->hasFile('buLogo')) {
            $request_image = $request->file('buLogo');

            try {

                $image = Image::make($request_image);

                $image_path = public_path('/resources/images/companylogo/');
                if (! File::exists($image_path)) {
                    File::makeDirectory($image_path);
                }

                $image->resize(null, 512, function ($constraint) {
                    $constraint->aspectRatio();
                });

                $image_name = str_replace(' ', '', (now()->format('dmY-').time())).'.'.$request_image->getClientOriginalExtension();
                // dd($image_path.$image_name);
                $image->save($image_path.$image_name);

                $request->merge(['sbu_logo_path' => '/resources/images/companylogo/'.$image_name]);

                if (company_sbu_levels::create($request->all())) {
                    $notify = ['messege' => 'Image uploaded and save successfully.', 'alert-type' => 's'];

                    return redirect()->route('go_bulevel')->with($notify);
                }
            } catch (Exception $e) {
                $notify = [$e->getMessage() => 'Image not uploaded successfully.', 'alert-type' => 'e'];

                return back()->with($notify);
            }
        } else {

            if (company_sbu_levels::create($request->all())) {
                $notify = ['messege' => 'Saved successfully.', 'alert-type' => 's'];

                return redirect()->route('go_bulevel')->with($notify);
            }
        }
    }

    public function sbuLevelEdit($id)
    {
        $company_sbu_levels = company_sbu_levels::where('id', $id)->first();

        return view('basic_settings.company.sbu.edit_sbulevel', compact('company_sbu_levels'));
    }

    public function EditSave(Request $request)
    {
        ini_set('memory_limit', '1024M');

        if ($request->hasFile('buLogo')) {
            $request_image = $request->file('buLogo');

            $sbudata = company_sbu_levels::find($request->sbuID);
            if ($sbudata->sbu_logo_path) {
                $filePath = public_path().$sbudata->sbu_logo_path;
                File::delete($filePath);
            }

            try {

                $image = Image::make($request_image);
                $image_path = public_path('/resources/images/companylogo/');

                if (! File::exists($image_path)) {
                    File::makeDirectory($image_path);
                }

                $image_name = str_replace(' ', '', (now()->format('dmY-').time())).'.'.$request_image->getClientOriginalExtension();

                $image->resize(null, 512, function ($constraint) {
                    $constraint->aspectRatio();
                });

                $image->save($image_path.$image_name);

                company_sbu_levels::find($request->sbuID)->update(
                    [
                        'bu_id' => $request->bu_id ?? company_sbu_levels::find($request->sbuID)->bu_id,
                        'sbu_name' => $request->sbu_name,
                        'sbu_name_bn' => $request->sbu_name_bn,
                        'sbu_owner_name' => $request->sbu_owner_name,       
                        'sbu_owner_name_bn' => $request->sbu_owner_name_bn, 
                        'sbu_code' => $request->sbu_code,
                        'sbu_business_type' => $request->sbu_business_type,
                        'sbu_establishment' => $request->sbu_establishment,
                        'sbu_phone' => $request->sbu_phone,
                        'sbu_email' => $request->sbu_email,
                        'sbu_contact_name' => $request->sbu_contact_name,
                        'sbu_contact_designation' => $request->sbu_contact_designation,
                        'sbu_contact_mobile' => $request->sbu_contact_mobile,
                        'sbu_contact_email' => $request->sbu_contact_email,
                        'sbu_full_address' => $request->sbu_full_address,
                        'sbu_full_address_bn' => $request->sbu_full_address_bn,
                        'sbu_multi_org' => $request->sbu_multi_org,
                        'sbu_logo_path' => '/resources/images/companylogo/'.$image_name,
                    ]
                );
            } catch (Exception $e) {
                $notify = [$e->getMessage() => 'Image not uploaded successfully.', 'alert-type' => 'e'];

                return back()->with($notify);
            }

            $notify = ['messege' => 'Data Updated successfully', 'alert-type' => 's'];

            return redirect()->route('go_bulevel')->with($notify);

        } else {
            company_sbu_levels::find($request->sbuID)->update(
                [
                    'bu_id' => $request->bu_id ?? company_sbu_levels::find($request->sbuID)->bu_id,
                    'sbu_name' => $request->sbu_name,
                    'sbu_name_bn' => $request->sbu_name_bn,
                    'sbu_owner_name' => $request->sbu_owner_name,       
                    'sbu_owner_name_bn' => $request->sbu_owner_name_bn, 
                    'sbu_code' => $request->sbu_code,
                    'sbu_business_type' => $request->sbu_business_type,
                    'sbu_establishment' => $request->sbu_establishment,
                    'sbu_phone' => $request->sbu_phone,
                    'sbu_email' => $request->sbu_email,
                    'sbu_contact_name' => $request->sbu_contact_name,
                    'sbu_contact_designation' => $request->sbu_contact_designation,
                    'sbu_contact_mobile' => $request->sbu_contact_mobile,
                    'sbu_contact_email' => $request->sbu_contact_email,
                    'sbu_full_address' => $request->sbu_full_address,
                    'sbu_full_address_bn' => $request->sbu_full_address_bn,
                    'sbu_multi_org' => $request->sbu_multi_org,
                ]
            );
            $notify = ['messege' => 'Data Updated successfully', 'alert-type' => 's'];

            return redirect()->route('go_bulevel')->with($notify);
        }

    }

    public function del_sbu($id)
    {
        $sbudata = company_sbu_levels::find($id);

        if ($sbudata->sbu_logo_path) {
            $filePath = public_path().$sbudata->sbu_logo_path;
            File::delete($filePath);

            if ($sbudata->delete()) {
                $notify = ['messege' => 'Successfully Deleted', 'alert-type' => 's'];

                return back()->with($notify);
            } else {
                $notify = ['messege' => 'Not  Deleted Successfully', 'alert-type' => 'e'];

                return back()->with($notify);
            }

        } else {
            if ($sbudata->delete()) {
                $notify = ['messege' => 'Successfully Deleted', 'alert-type' => 's'];

                return back()->with($notify);
            } else {
                $notify = ['messege' => 'Not  Deleted Successfully', 'alert-type' => 'e'];

                return back()->with($notify);
            }
        }

    }
}
