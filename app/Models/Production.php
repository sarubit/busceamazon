<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Production extends Model
{
    protected $fillable = ['production_type_id', 'title', 'slug', 'link', 'abstract', 'date'];

    public function type()
    {
        return $this->belongsTo(ProductionType::class);
    }

    public function authors()
    {
        return $this->belongsToMany(Author::class, 'production_has_authors');
    }

    public function academicDocument(): HasOne
    {
        return $this->hasOne(AcademicDocument::class);
    }

    public function conferenceArticle(): HasOne
    {
        return $this->hasOne(ConferenceArticle::class);
    }

    public function journalArticle(): HasOne
    {
        return $this->hasOne(JournalArticle::class);
    }

    public function softwarePatentRegistration(): HasOne
    {
        return $this->hasOne(SoftwarePatentRegistration::class);
    }

}
