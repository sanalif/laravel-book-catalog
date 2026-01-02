<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Loan;

class Book extends Model
{
    protected $fillable = ['title','author','year','stock'];

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}

