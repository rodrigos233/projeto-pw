<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Emprego extends Model
{
    use HasFactory;

    // The attributes that are mass assignable.
    protected $fillable = [
        'titulo',
        'localizacao',
        'setor',
        'habilitacoes',
        'descricao',
        'user_id',
    ];


    // Relationship to applications
    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    // Relationship to the recruiter (user)
    // Emprego.php (model)
    public function recruiter()
    {
        return $this->belongsTo(User::class, 'user_id');  // Assuming 'user_id' is the foreign key for the recruiter
    }
    // Emprego.php
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }



}
