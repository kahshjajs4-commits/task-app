<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Task extends Model
{
    use HasFactory;

    /**
     * الحقول المسموح تعبئتها
     */
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'status',
        'due_date',
    ];

    /**
     * تحويل التاريخ تلقائيًا
     */
    protected $casts = [
        'due_date' => 'date',
    ];

    /**
     * علاقة المهمة بالمستخدم
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * المهام غير المكتملة
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * المهام المكتملة
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
}