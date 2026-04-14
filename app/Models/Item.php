<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    // 1. TAMBAHKAN BARIS INI UNTUK MENGATASI ERROR:
    protected $fillable = [
        'category_id',
        'name',
        'total',
        'repair'
    ];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function lendings() {
        return $this->belongsToMany(Lending::class, 'lending_items')
                    ->withPivot('total_borrowed', 'returned_good', 'returned_damaged');
    }

    public function getLendingTotalAttribute() {
        return $this->lendings()->whereNull('return_date')->sum('lending_items.total_borrowed');
    }

    public function getAvailableAttribute() {
        return $this->total - $this->repair - $this->lending_total;
    }
}
