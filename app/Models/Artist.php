

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artist extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['firstname', 'lastname'];

    /**
     * The table associated with the model.
     */
    protected $table = 'artists';

    /**
     * Indicates if the model should be timestamped.
     */
    public $timestamps = false;
}
