<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    /** Pages linked from the footer and header; they can be edited but not deleted. */
    public const CORE = ['about', 'contact', 'shipping', 'size', 'faq', 'privacy', 'terms'];

    protected $guarded = [];

    public function getRouteKeyName(): string
    {
        return 'key';
    }

    public function isCore(): bool
    {
        return in_array($this->key, self::CORE, true);
    }
}
