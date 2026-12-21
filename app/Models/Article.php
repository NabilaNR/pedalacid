<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    public const SCENES = ['alps' => 'Mountains (Altitude)', 'city' => 'City at night (Nocturne)', 'coffee' => 'Coffee stop (Off Duty)', 'core' => 'Lime jersey (Core)'];

    protected $guarded = [];

    protected function casts(): array
    {
        return ['published_on' => 'date', 'is_published' => 'boolean'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true)->orderByDesc('published_on')->orderByDesc('id');
    }

    /** Body paragraphs (separated by a blank line). */
    public function paragraphs(): array
    {
        return array_values(array_filter(array_map('trim', preg_split("/\R\s*\R/", $this->body))));
    }

    public function dateLabel(): string
    {
        return $this->published_on->format('j M Y');
    }

    /** Collection whose products are shown under the article. */
    public function collectionKey(): string
    {
        return ['alps' => 'altitude', 'city' => 'nocturne', 'coffee' => 'offduty'][$this->scene] ?? 'core';
    }
}
