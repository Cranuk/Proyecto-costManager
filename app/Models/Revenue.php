<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Revenue extends Model
{
    use HasFactory;

    protected $table = 'revenues';
    
    protected $fillable = [
        'category_id',
        'description',
        'amount',
        'revenue_date',
    ];

    protected function casts(): array
    {
        return [
            'revenue_date' => 'date',
        ];
    }

    public function category(){
        return $this->belongsTo(Category::class);
    }
}
