<?php

namespace App\Http\Controllers\company;

use App\Http\Controllers\Controller;
use App\Models\company\company_brand_levels;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;

class BrandLevelsController extends Controller
{
    public function index(Request $request)
    {
        $sbuId = $request->sbuId;
        $sbuname = $request->sbuname;

        return view('basic_settings.company.brand.brandlevel', compact('sbuname', 'sbuId'));
    }

    public function store(Request $request)
    {
        ini_set('memory_limit', '1024M');
        // dd($request->all());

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

                $request->merge(['brand_logo_path' => '/resources/images/companylogo/'.$image_name]);

                if (company_brand_levels::create($request->all())) {
                    $notify = ['messege' => 'Image uploaded and save successfully.', 'alert-type' => 's'];

                    return redirect()->route('go_bulevel')->with($notify);
                }
            } catch (Exception $e) {
                $notify = [$e->getMessage() => 'Image not uploaded successfully.', 'alert-type' => 'e'];

                return back()->with($notify);
            }
        } else {
            // $request->merge(['brand_logo_path' => '/resources/images/companylogo/'.$image_name]);
            if (company_brand_levels::create($request->all())) {
                $notify = ['messege' => 'Saved successfully.', 'alert-type' => 's'];

                return redirect()->route('go_bulevel')->with($notify);
            }
        }
    }

    public function brandLevelEdit($id)
    {
        $company_brand_levels = company_brand_levels::where('id', $id)->first();

        return view('basic_settings.company.brand.brandLevelEdit', compact('company_brand_levels'));
    }

    public function EditSave(Request $request)
    {
        ini_set('memory_limit', '1024M');
        if ($request->hasFile('buLogo')) {
            $request_image = $request->file('buLogo');

            $sbudata = company_brand_levels::find($request->id);
            if ($sbudata->brand_logo_path) {
                $filePath = public_path().$sbudata->brand_logo_path;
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

                company_brand_levels::find($request->id)->update(
                    [
                        'sbu_id' => $request->sbu_id ?? company_brand_levels::find($request->id)->sbu_id,
                        'brand_name' => $request->brand_name,
                        'brand_name_bn' => $request->brand_name_bn,
                        'brand_owner_name' => $request->brand_owner_name,
                        'brand_owner_name_bn' => $request->brand_owner_name_bn,
                        'brand_code' => $request->brand_code,
                        'brand_business_type' => $request->brand_business_type,
                        'brand_establishment' => $request->brand_establishment,
                        'brand_phone' => $request->brand_phone,
                        'brand_email' => $request->brand_email,
                        'brand_contact_name' => $request->brand_contact_name,
                        'brand_contact_designation' => $request->brand_contact_designation,
                        'brand_contact_mobile' => $request->brand_contact_mobile,
                        'brand_contact_email' => $request->brand_contact_email,
                        'brand_full_address' => $request->brand_full_address,
                        'brand_full_address_bn' => $request->brand_full_address_bn,
                        'brand_logo_path' => '/resources/images/companylogo/'.$image_name,
                    ]
                );
            } catch (Exception $e) {
                $notify = [$e->getMessage() => 'Image not uploaded successfully.', 'alert-type' => 'e'];

                return back()->with($notify);
            }

            $notify = ['messege' => 'Data Updated successfully', 'alert-type' => 's'];

            return redirect()->route('go_bulevel')->with($notify);

        } else {
            company_brand_levels::find($request->id)->update(
                [
                    'sbu_id' => $request->sbu_id ?? company_brand_levels::find($request->id)->sbu_id,
                    'brand_name' => $request->brand_name,
                    'brand_name_bn' => $request->brand_name_bn,
                    'brand_owner_name' => $request->brand_owner_name,
                    'brand_owner_name_bn' => $request->brand_owner_name_bn,
                    'brand_code' => $request->brand_code,
                    'brand_business_type' => $request->brand_business_type,
                    'brand_establishment' => $request->brand_establishment,
                    'brand_phone' => $request->brand_phone,
                    'brand_email' => $request->brand_email,
                    'brand_contact_name' => $request->brand_contact_name,
                    'brand_contact_designation' => $request->brand_contact_designation,
                    'brand_contact_mobile' => $request->brand_contact_mobile,
                    'brand_contact_email' => $request->brand_contact_email,
                    'brand_full_address' => $request->brand_full_address,
                    'brand_full_address_bn' => $request->brand_full_address_bn,
                ]
            );
            $notify = ['messege' => 'Data Updated successfully', 'alert-type' => 's'];

            return redirect()->route('go_bulevel')->with($notify);
        }

    }

    public function del_brand($id)
    {
        $empdata = company_brand_levels::find($id);

        //delete main file
        if ($empdata->brand_logo_path) {
            $filePath = public_path().$empdata->brand_logo_path;
            File::delete($filePath);
        }

        $company_brand_levels = company_brand_levels::find($id);
        if ($company_brand_levels->delete()) {
            $notify = ['messege' => 'Successfully Deleted', 'alert-type' => 's'];

            return back()->with($notify);
        } else {
            $notify = ['messege' => 'Not  Deleted Successfully', 'alert-type' => 'e'];

            return back()->with($notify);
        }

    }
}
