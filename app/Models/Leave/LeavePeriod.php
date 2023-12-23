<?php

namespace App\Models\Leave;

use App\Traits\CreatedUpdatedBy;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class LeavePeriod extends Model
{
    use HasFactory;
    use CreatedUpdatedBy;

    protected $fillable = ['from_date', 'to_date', 'status', 'created_by', 'updated_by'];

    // protected function from_date(): Attribute
    // {
    //     return Attribute::make(
    //         get: fn ($value) => date('d-M-Y', strtotime($value)),
    //         set: fn ($value) => date('Y-m-d', strtotime($value)),
    //     );
    // }

    // protected function to_date(): Attribute
    // {
    //     return Attribute::make(
    //         get: fn ($value) => date('d-M-Y', strtotime($value)),
    //         set: fn ($value) => date('Y-m-d', strtotime($value)),
    //     );
    // }

    // private function setfrom_date($value)
    // {
    //     $date_parts = explode('-', $value);
    //     $this->attributes['from_date'] = $date_parts[2].'-'.$date_parts[0].'-'.$date_parts[1];
    // }

    // private function setto_date($value)
    // {
    //     $date_parts = explode('-', $value);
    //     $this->attributes['to_date'] = $date_parts[2].'-'.$date_parts[0].'-'.$date_parts[1];
    // }

    // public function setfrom_dateAttribute($datas)
    // {
    //     // $this->attributes['from_date'] = Carbon::createFromFormat('d-M-Y', $datas)->format('Y-m-d');
    //     // $this->attributes['from_date'] = Carbon::createFromFormat('d-M-Y', $datas);
    //     // $this->attributes['from_date'] = Carbon::parse($datas)->format('Y-m-d');
    //     return $this->attributes['from_date'] = $datas->format('Y-m-d');
    // }

    // public function setto_dateAttribute($datas)
    // {
    //     // $this->attributes['to_date'] = Carbon::createFromFormat('d-M-Y', $datas)->format('Y-m-d');
    //     // $this->attributes['to_date'] = Carbon::createFromFormat('d-M-Y', $datas);
    //     // $this->attributes['to_date'] = Carbon::parse($datas)->format('Y-m-d');
    //     return $this->attributes['to_date'] = $datas->format('Y-m-d');
    // }

    // public function setto_dateAttribute($value)
    // {
    //     return $this->attributes['to_date'] = Carbon::createFromFormat('d-M-Y', $value)->format('Y-m-d');
    // }

    // protected $dates = ['from_date', 'to_date'];

    // protected $dateFormat = 'd-M-Y';

    protected $casts = [
        'from_date' => 'date:Y-m-d',
        'to_date' => 'date:Y-m-d',
    ];

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('d-M-Y');
    }
}
