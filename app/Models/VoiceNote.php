<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VoiceNote extends Model
{
    protected $table = 'voice_notes';

    protected $fillable = ['transcript', 'seconds', 'typed_up', 'place'];

    protected $casts = ['typed_up' => 'boolean'];
}
