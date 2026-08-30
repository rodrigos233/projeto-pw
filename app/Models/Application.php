<?php

// In app/Models/Application.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'emprego_id',
        'cover_letter',
    ];

    public function emprego()
    {
        return $this->belongsTo(Emprego::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
