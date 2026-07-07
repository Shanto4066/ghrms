<?php

namespace App\Providers;

use App\Models\departments;
use App\Models\designations;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('*', function ($view) {
            if (! Auth::check()) {
                return;
            }

            $view->with(
                'designations',
                designations::forCurrentUser()
                    ->where('desig_status', 1)
                    ->orderBy('id', 'DESC')
                    ->get()
            );

            $view->with(
                'departments',
                departments::forCurrentUser()
                    ->where('depart_status', 1)
                    ->orderBy('id', 'DESC')
                    ->get()
            );
        });

        view()->share('emps', DB::table('emps')
            ->join('designations', 'emps.designation_id', '=', 'designations.id')
            ->where('status', 'Active')
            ->selectRaw('emps.*,designations.desig_name as emp_designation')
            ->get());


        view()->share('leave_types', DB::table('leave_types')->where('status', 1)->get());
        view()->share('office_locations', DB::table('branches')->where('status', 1)->get());
        view()->share('office_locations', DB::table('branches')->where('status', 1)->get());
        view()->share('allShifts', DB::table('add_shifts')->get());
        view()->share('notifications', DB::table('notifications')->where('is_read', 0));
        view()->share('notifications_details', DB::table('notifications as n')
            ->join('users as u', 'u.emp_id', '=', 'n.from_user')
            ->selectRaw('n.id,u.name,n.message,date_format(n.created_at,"%h:%i %p") time,n.is_read,route_type')
            ->orderByDesc('n.id'));
    }
}
