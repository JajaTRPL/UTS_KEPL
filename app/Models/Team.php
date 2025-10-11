<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Team extends Model {

    use HasFactory;

    protected $table = 'teams_crud';

    protected $fillable = ['name','description'];
}
