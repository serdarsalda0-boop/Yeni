<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Answer extends Model
{
    protected $fillable = ['question_id', 'user_id', 'content', 'is_accepted', 'votes'];

    public function question(): BelongsTo { return $this->belongsTo(Question::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function comments(): HasMany { return $this->hasMany(Comment::class); }
    public function votes(): HasMany { return $this->hasMany(Vote::class, 'voteable_id')->where('voteable_type', 'answer'); }

    public function accept(): void
    {
        $this->update(['is_accepted' => true]);
        $this->question()->update(['is_solved' => true]);
        $this->user()->addPoints(15);
    }

    public function addVote($amount): void
    {
        $this->increment('votes', $amount);
        $this->user()->addPoints($amount);
    }
}