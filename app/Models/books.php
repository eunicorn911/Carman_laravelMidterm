<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class books extends Model
{
    use HasFactory, Notifiable;

    protected $fillable =['id', 'author_id', 'published_year'];

    public function authors()

    return asOne()


}
