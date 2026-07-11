<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    protected $fillable = ['user_id', 'category_id', 'title', 'content', 'views', 'is_solved'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function answers(): HasMany { return $this->hasMany(Answer::class); }
    public function votes(): HasMany { return $this->hasMany(Vote::class, 'voteable_id')->where('voteable_type', 'question'); }

    public function incrementViews(): void { $this->increment('views'); }
    public function acceptedAnswer() { return $this->answers()->where('is_accepted', true)->first(); }
}