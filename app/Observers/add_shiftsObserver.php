<?php

namespace App\Observers;

use App\Models\add_shifts\add_shifts;

class add_shiftsObserver
{
    /**
     * Handle the add_shifts "created" event.
     *
     * @param  \App\Models\add_shifts  $add_shifts
     * @return void
     */
    public function created(add_shifts $add_shifts)
    {
        //
    }

    /**
     * Handle the add_shifts "updated" event.
     *
     * @param  \App\Models\add_shifts  $add_shifts
     * @return void
     */
    public function Saving(add_shifts $add_shifts)
    {

    }

    public function updated(add_shifts $add_shifts)
    {
        //
    }

    /**
     * Handle the add_shifts "deleted" event.
     *
     * @param  \App\Models\add_shifts  $add_shifts
     * @return void
     */
    public function deleted(add_shifts $add_shifts)
    {
        //
    }

    /**
     * Handle the add_shifts "restored" event.
     *
     * @param  \App\Models\add_shifts  $add_shifts
     * @return void
     */
    public function restored(add_shifts $add_shifts)
    {
        //
    }

    /**
     * Handle the add_shifts "force deleted" event.
     *
     * @param  \App\Models\add_shifts  $add_shifts
     * @return void
     */
    public function forceDeleted(add_shifts $add_shifts)
    {
        //
    }
}
