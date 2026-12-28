<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'summary',
        'technologies',
        'project_url',
        'source_url',
    ];

    protected function casts(): array
    {
        return [
            'technologies' => 'array',
        ];
    }
}
