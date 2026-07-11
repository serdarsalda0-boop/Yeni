<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vote extends Model
{
    protected $fillable = ['user_id', 'voteable_id', 'voteable_type', 'vote_type'];
    public $timestamps = false;
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}