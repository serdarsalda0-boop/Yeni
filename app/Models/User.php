<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Model
{
    protected $fillable = ['username', 'email', 'password', 'bio', 'avatar_url', 'points', 'badge'];
    protected $hidden = ['password'];

    public function questions(): HasMany { return $this->hasMany(Question::class); }
    public function answers(): HasMany { return $this->hasMany(Answer::class); }
    public function comments(): HasMany { return $this->hasMany(Comment::class); }

    public function addPoints($amount): void
    {
        $this->increment('points', $amount);
        $this->updateBadge();
    }

    private function updateBadge(): void
    {
        $badge = match (true) {
            $this->points >= 1000 => 'Expert',
            $this->points >= 500 => 'Master',
            $this->points >= 100 => 'Advanced',
            $this->points >= 10 => 'Contributor',
            default => 'Beginner',
        };
        $this->update(['badge' => $badge]);
    }
}