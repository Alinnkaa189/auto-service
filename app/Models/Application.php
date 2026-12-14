<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Builder;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'branch_id', 'service_id', 'master_id', 'car_id',
        'starts_at', 'payment_method', 'status', 'comment',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'status' => ApplicationStatus::class,
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function client(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
    public function master(): BelongsTo { return $this->belongsTo(User::class, 'master_id'); }
    public function branch(): BelongsTo { return $this->belongsTo(Branch::class); }
    public function service(): BelongsTo { return $this->belongsTo(Service::class); }
    public function car(): BelongsTo { return $this->belongsTo(Car::class); }
    public function review(): HasOne { return $this->hasOne(Review::class); }

    protected function startsAtFormatted(): Attribute
    {
        return Attribute::get(fn() => $this->starts_at?->format('d.m.Y H:i'));
    }

    public function scopeForMaster(Builder $query, int $masterId): Builder
    {
        return $query->where('master_id', $masterId);
    }

    public function scopeForClient(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByStatus(Builder $query, ?ApplicationStatus $status): Builder
    {
        return $status === null ? $query : $query->where('status', $status->value);
    }

    public function scopeBetweenDates(Builder $query, ?string $from, ?string $to): Builder
    {
        return $query
            ->when($from, fn (Builder $q) => $q->whereDate('starts_at', '>=', $from))
            ->when($to, fn (Builder $q) => $q->whereDate('starts_at', '<=', $to));
    }
}