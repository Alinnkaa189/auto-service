<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;
    protected $fillable = ['application_id', 'user_id', 'rating', 'text'];
    protected $casts = ['rating' => 'integer'];
    public function application(): BelongsTo { return $this->belongsTo(Application::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}