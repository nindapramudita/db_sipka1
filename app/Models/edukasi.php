<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Edukasi extends Model
{
    protected $table = 'edukasis';

    protected $fillable = [
        'judul',
        'slug',
        'isi',
        'thumbnail',
        'kategori',
        'publish',
    ];

    // Buat slug otomatis bila perlu
    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug) && !empty($model->judul)) {
                $model->slug = Str::slug($model->judul) . '-' . Str::random(5);
            }
        });

        static::updating(function ($model) {
            if (empty($model->slug) && !empty($model->judul)) {
                $model->slug = Str::slug($model->judul) . '-' . Str::random(5);
            }
        });
        
    }
    
}
