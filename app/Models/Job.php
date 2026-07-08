<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Job extends Model
{
    /** @use HasFactory<\Database\Factories\JobFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'salary',
        'location',
        'schedule',
        'url',
        'featured'
    ];

    public function employer()
    {
        return $this->belongsTo(Employer::class);
    }

    public function tag(string $name)
    {
        $name = strtolower(Str::trim($name));

        // Create tag
        $tag = Tag::firstOrCreate(['name' => $name]);

        // Attach it to the job (pivot table)
        $this->tags()->attach($tag);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}
