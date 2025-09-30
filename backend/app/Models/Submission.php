<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use MongoDB\Laravel\Eloquent\Model;

class Submission extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'submissions';

    protected $fillable = [
        'form_id',
        'data',
        'ip_address'
    ];

    protected $casts = [
        '_id' => 'objectId',
        'form_id' => 'objectId',
        'data' => 'array'
    ];

    protected $appends = [
        'id',
    ];

    protected $hidden = [
        '_id',
    ];

    public function form()
    {
        return $this->belongsTo(Form::class, 'form_id', '_id');
    }

    public function id(): Attribute
    {
        return Attribute::get(function () {
            $rawId = $this->getAttribute('_id');
            return is_object($rawId) ? (string) $rawId : (string) ($rawId ?? '');
        });
    }
}