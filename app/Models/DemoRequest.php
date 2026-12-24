<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemoRequest extends Model
{
    protected $fillable = ['name', 'email', 'company', 'role', 'plan_interest', 'message', 'status'];
}
