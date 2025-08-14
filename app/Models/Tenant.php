<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Tenancy\Tenant\Models\Concerns\IsTenant;

class Tenant extends Model
{
    use HasFactory, IsTenant;

    protected $fillable = ['name', 'domain', 'database'];
}
