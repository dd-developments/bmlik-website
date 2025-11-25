<?php

namespace App\Models;

use Database\Factories\DossierFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dossier extends Model
{
    /** @use HasFactory<DossierFactory> */
    use HasFactory;
    protected $fillable = ['title','slug','pdf_path','thumb_path','excerpt','source','published_at'];
    protected $casts = ['published_at'=>'date'];
    public function getUrlAttribute(): string {
        return $this->pdf_path; // extern of Storage::url(...)
    }
}
