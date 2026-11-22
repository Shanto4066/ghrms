<?php

namespace App\Http\Controllers\company;

use App\Http\Controllers\Controller;
use App\Models\company\company_brand_levels;
use App\Models\company\company_bu_levels;
use App\Models\company\company_sbu_levels;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;

class BuLevelsController extends Controller
{
    public function index()
    {


        $company_bu_levels = company_bu_levels::get();
        $company_sbu_levels = company_sbu_levels::get();
        $company_brand_levels = company_brand_levels::get();

        $datas = [];
        foreach ($company_bu_levels as $company_bu_level) {

            $datas[] = ['id' => $company_bu_level->id, 'name' => $company_bu_level->bu_name, 'parent' => 0, 'level' => 1];
            foreach ($company_sbu_levels as $company_sbu_level) {
                if ($company_bu_level->id == $company_sbu_level->bu_id) {
                    $datas[] = ['id' => $company_sbu_level->id, 'name' => $company_sbu_level->sbu_name, 'parent' => $company_sbu_level->bu_id, 'level' => 2];
                    foreach ($company_brand_levels as $company_brand_level) {
                        if ($company_brand_level->sbu_id == $company_sbu_level->id) {
                            $datas[] = ['id' => $company_brand_level->id, 'name' => $company_brand_level->brand_name, 'parent' => $company_brand_level->sbu_id, 'level' => 3];
                        }
                    }
                }
            }
        }

        $patas = $datas;

        return view('basic_settings.company.bulevel', compact('company_bu_levels', 'company_sbu_levels', 'patas', 'company_brand_levels'));
    }

    public function create()
    {

        return view('basic_settings.company.bunew');
    }

    public function buLevelEdit($id)
    {
        $company_bu_levels = company_bu_levels::where('id', $id)->first();

        return view('basic_settings.company.edit_bulevel', compact('company_bu_levels'));
    }

    public function store(Request $request)
    {
        ini_set('memory_limit', '1024M');
        if ($request->buID == '0') {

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

                    $image_name = str_replace(' ', '', (now()->format('dmY-') . time())) . '.' . $request_image->getClientOriginalExtension();
                    // dd($image_path.$image_name);
                    $image->save($image_path . $image_name);

                    $request->merge(['bu_logo_path' => '/resources/images/companylogo/' . $image_name]);

                    if (company_bu_levels::create($request->all())) {
                        $notify = ['messege' => 'Image uploaded and save successfully.', 'alert-type' => 's'];

                        return redirect()->route('go_bulevel')->with($notify);
                    }
                } catch (Exception $e) {
                    $notify = [$e->getMessage() => 'Image not uploaded successfully.', 'alert-type' => 'e'];

                    return back()->with($notify);
                }
            } else {

                if (company_bu_levels::create($request->all())) {
                    $notify = ['messege' => 'Saved successfully.', 'alert-type' => 's'];

                    return redirect()->route('go_bulevel')->with($notify);
                }
            }
        } else {
            if ($request->hasFile('buLogo')) {
                $request_image = $request->file('buLogo');

                $empdata = company_bu_levels::find($request->buID);
                $filePath = public_path() . $empdata->bu_logo_path;
                File::delete($filePath);
                try {

                    $image = Image::make($request_image);
                    $image_path = public_path('/resources/images/companylogo/');

                    if (! File::exists($image_path)) {
                        File::makeDirectory($image_path);
                    }

                    $image_name = str_replace(' ', '', (now()->format('dmY-') . time())) . '.' . $request_image->getClientOriginalExtension();

                    $image->resize(null, 512, function ($constraint) {
                        $constraint->aspectRatio();
                    });

                    $image->save($image_path . $image_name);

                    company_bu_levels::find($request->buID)->update(
                        [
                            'bu_name' => $request->bu_name,
                            'bu_name_bn' => $request->bu_name_bn,
                            'bu_owner_name' => $request->bu_owner_name,
                            'bu_owner_name_bn' => $request->bu_owner_name_bn,
                            'bu_code' => $request->bu_code,
                            'bu_business_type' => $request->bu_business_type,
                            'bu_establishment' => $request->bu_establishment,
                            'bu_phone' => $request->bu_phone,
                            'bu_email' => $request->bu_email,
                            'bu_contact_name' => $request->bu_contact_name,
                            'bu_contact_designation' => $request->bu_contact_designation,
                            'bu_contact_mobile' => $request->bu_contact_mobile,
                            'bu_contact_email' => $request->bu_contact_email,
                            'bu_full_address' => $request->bu_full_address,
                            'bu_full_address_bn' => $request->bu_full_address_bn,
                            'bu_multi_org' => $request->bu_multi_org,
                            'bu_logo_path' => $image_path . $image_name,
                        ]
                    );
                } catch (Exception $e) {
                    $notify = [$e->getMessage() => 'Image not uploaded successfully.', 'alert-type' => 'e'];

                    return back()->with($notify);
                }
            } else {

                company_bu_levels::find($request->buID)->update(
                    [
                        'bu_name' => $request->bu_name,
                        'bu_name_bn' => $request->bu_name_bn,
                        'bu_owner_name' => $request->bu_owner_name,
                        'bu_owner_name_bn' => $request->bu_owner_name_bn,
                        'bu_code' => $request->bu_code,
                        'bu_business_type' => $request->bu_business_type,
                        'bu_establishment' => $request->bu_establishment,
                        'bu_phone' => $request->bu_phone,
                        'bu_email' => $request->bu_email,
                        'bu_contact_name' => $request->bu_contact_name,
                        'bu_contact_designation' => $request->bu_contact_designation,
                        'bu_contact_mobile' => $request->bu_contact_mobile,
                        'bu_contact_email' => $request->bu_contact_email,
                        'bu_full_address' => $request->bu_full_address,
                        'bu_full_address_bn' => $request->bu_full_address_bn,
                        'bu_multi_org' => $request->bu_multi_org,
                    ]
                );

                $notify = ['messege' => 'Data save successfully.', 'alert-type' => 's'];

                return back()->with($notify);
            }
        }
    }

    public function EditSave(Request $request)
    {
        ini_set('memory_limit', '1024M');
        if ($request->hasFile('buLogo')) {
            $request_image = $request->file('buLogo');

            $empdata = company_bu_levels::find($request->buID);
            $filePath = public_path() . $empdata->bu_logo_path;
            File::delete($filePath);

            try {

                $image = Image::make($request_image);
                $image_path = public_path('/resources/images/companylogo/');

                if (! File::exists($image_path)) {
                    File::makeDirectory($image_path);
                }

                $image_name = str_replace(' ', '', (now()->format('dmY-') . time())) . '.' . $request_image->getClientOriginalExtension();

                $image->resize(null, 512, function ($constraint) {
                    $constraint->aspectRatio();
                });

                $image->save($image_path . $image_name);

                company_bu_levels::find($request->buID)->update(
                    [
                        'bu_name' => $request->bu_name,
                        'bu_name_bn' => $request->bu_name_bn,
                        'bu_owner_name' => $request->bu_owner_name,
                        'bu_owner_name_bn' => $request->bu_owner_name_bn,
                        'bu_code' => $request->bu_code,
                        'bu_business_type' => $request->bu_business_type,
                        'bu_establishment' => $request->bu_establishment,
                        'bu_phone' => $request->bu_phone,
                        'bu_email' => $request->bu_email,
                        'bu_contact_name' => $request->bu_contact_name,
                        'bu_contact_designation' => $request->bu_contact_designation,
                        'bu_contact_mobile' => $request->bu_contact_mobile,
                        'bu_contact_email' => $request->bu_contact_email,
                        'bu_full_address' => $request->bu_full_address,
                        'bu_full_address_bn' => $request->bu_full_address_bn,
                        'bu_multi_org' => $request->bu_multi_org,
                        'bu_logo_path' => '/resources/images/companylogo/' . $image_name,
                    ]
                );
            } catch (Exception $e) {
                $notify = [$e->getMessage() => 'Image not uploaded successfully.', 'alert-type' => 'e'];

                return back()->with($notify);
            }

            $notify = ['messege' => 'Data Updated successfully', 'alert-type' => 's'];

            return redirect()->route('go_bulevel')->with($notify);
        } else {
            company_bu_levels::find($request->buID)->update(
                [
                    'bu_name' => $request->bu_name,
                    'bu_name_bn' => $request->bu_name_bn,
                    'bu_owner_name' => $request->bu_owner_name,
                    'bu_owner_name_bn' => $request->bu_owner_name_bn,
                    'bu_code' => $request->bu_code,
                    'bu_business_type' => $request->bu_business_type,
                    'bu_establishment' => $request->bu_establishment,
                    'bu_phone' => $request->bu_phone,
                    'bu_email' => $request->bu_email,
                    'bu_contact_name' => $request->bu_contact_name,
                    'bu_contact_designation' => $request->bu_contact_designation,
                    'bu_contact_mobile' => $request->bu_contact_mobile,
                    'bu_contact_email' => $request->bu_contact_email,
                    'bu_full_address' => $request->bu_full_address,
                    'bu_full_address_bn' => $request->bu_full_address_bn,
                    'bu_multi_org' => $request->bu_multi_org,
                ]
            );
            $notify = ['messege' => 'Data Updated successfully', 'alert-type' => 's'];

            return redirect()->route('go_bulevel')->with($notify);
        }
    }

    public function del_bu($id)
    {
        $empdata = company_bu_levels::find($id);
        $sbudata = company_sbu_levels::where('bu_id', $id)->get();

        //delete main file
        if ($empdata->bu_logo_path) {
            $filePath = public_path() . $empdata->bu_logo_path;
            File::delete($filePath);
        }

        //delete all image from sbu
        foreach ($sbudata as $sbu) {
            if ($sbu->sbu_logo_path) {
                $filePath = public_path() . $sbu->sbu_logo_path;
                File::delete($filePath);
            }
        }

        $company_bu_levels = company_bu_levels::find($id);
        if ($company_bu_levels->delete()) {
            $notify = ['messege' => 'Successfully Deleted', 'alert-type' => 's'];

            return back()->with($notify);
        } else {
            $notify = ['messege' => 'Not  Deleted Successfully', 'alert-type' => 'e'];

            return back()->with($notify);
        }
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'company_type' => 'required|in:bu,sbu,bo',
            'company_id'   => 'required|integer',
            'status'       => 'required|in:Active,Inactive',
        ]);

        switch ($request->company_type) {
            case 'bu':
                company_bu_levels::where('id', $request->company_id)->update(['status' => $request->status]);
                break;
            case 'sbu':
                company_sbu_levels::where('id', $request->company_id)->update(['status' => $request->status]);
                break;
            case 'bo':
                company_brand_levels::where('id', $request->company_id)->update(['status' => $request->status]);
                break;
        }

        return redirect()->route('go_bulevel')->with([
            'messege' => 'Company status updated successfully.',
            'alert-type' => 's'
        ]);
    }
}
