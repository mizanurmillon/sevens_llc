<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'id'            => 'integer',
        'user_id'       => 'integer',
        'category_id'   => 'integer',
        'logo_included' => 'boolean',
        'label'         => 'boolean',
        'reoccurring'   => 'boolean',
        'quantity'      => 'integer',
    ];

    protected $hidden = [
        'status',
        'created_at',
        'updated_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function order_invoice()
    {
        return $this->hasOne(OrderInvoice::class);
    }

}
