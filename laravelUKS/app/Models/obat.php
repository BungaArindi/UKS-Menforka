<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class obat extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'image',
        'category',
        'unit',
        'stock_current',
        'exp_date',
        'notes' // <-- Kolom 'notes' harus ada di sini
    ];
}