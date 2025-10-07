<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Users extends Model
{
    use HasFactory;

    protected $table = "users";

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];
    public $incrementing = false;


    public function ObtenerUsers()
    {
        return User::all();
    }
    public function ObtenerUsersPorId($id)
    {
        return User::find($id);
    }
}


