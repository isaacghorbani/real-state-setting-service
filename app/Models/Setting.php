<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Setting extends Model
{
    use HasFactory;
    public static $validations = [
        'value' => 'present',
        'key'=>'Required'
    ];
    protected $casts = [
        'value' => 'array'
    ];
    protected $fillable = ['value','key'];

    protected $hidden=[
        'id',
        'created_at',
    
    ];

    public function getRouteKeyName()
    {
        return 'key';
    }

    protected function serializeDate(\DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }
}
