<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Superstar extends Model
{
    use HasFactory;

    protected $fillable = [
        'ring_name',
        'real_name',
        'brand_id',
        'height',
        'weight',
        'finisher',
        'biography',
        'status'
    ];

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function getHeightInFeetAttribute()
    {
        if (!$this->height) return null;
        $totalInches = $this->height / 2.54;
        $feet = floor($totalInches / 12);
        $inches = round($totalInches % 12);
        return "{$feet}'{$inches}\"";
    }

    public function getWeightInPoundsAttribute()
    {
        if (!$this->weight) return null;
        return round($this->weight * 2.20462);
    }
}