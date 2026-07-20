<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Order extends Model
{
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function sumTotal()
    {
        return self::sum('total');
    }

    public static function sumTotalForYear($year = null)
    {
        $year = $year ?: Carbon::now()->year;
        return self::whereYear('created_at', $year)->sum('total');
    }
}
