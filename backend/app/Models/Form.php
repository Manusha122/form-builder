<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use MongoDB\Laravel\Eloquent\Model;

class Form extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'forms';

    protected $fillable = [
        'title',
        'fields'
    ];

    protected $casts = [
        '_id' => 'objectId',
        'fields' => 'array'
    ];

    protected $appends = [
        'id',
    ];

    protected $hidden = [
        '_id',
    ];

    public function submissions()
    {
        return $this->hasMany(Submission::class, 'form_id', '_id');
    }

    public function id(): Attribute
    {
        return Attribute::get(function () {
            $rawId = $this->getAttribute('_id');
            return is_object($rawId) ? (string) $rawId : (string) ($rawId ?? '');
        });
    }
}