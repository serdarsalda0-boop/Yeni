<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnswerController extends Controller
{
    public function store(Request $request, Question $question)
    {
        $this->authorize('create', Answer::class);

        $validated = $request->validate([
            'content' => 'required|min:20',
        ]);

        $answer = $question->answers()->create([
            'user_id' => Auth::id(),
            'content' => $validated['content'],
        ]);

        Auth::user()->addPoints(5);

        return back()->with('success', 'Cevap başarıyla eklendi!');
    }

    public function update(Request $request, Answer $answer)
    {
        $this->authorize('update', $answer);

        $validated = $request->validate([
            'content' => 'required|min:20',
        ]);

        $answer->update($validated);

        return back()->with('success', 'Cevap başarıyla güncellendi!');
    }

    public function destroy(Answer $answer)
    {
        $this->authorize('delete', $answer);
        $question = $answer->question;

        $answer->delete();

        return back()->with('success', 'Cevap başarıyla silindi!');
    }

    public function accept(Answer $answer)
    {
        $this->authorize('update', $answer->question);

        $answer->accept();

        return back()->with('success', 'Cevap kabul edildi!');
    }

    public function vote(Request $request, Answer $answer)
    {
        $voteType = $request->input('vote_type');

        $existingVote = Auth::user()->votes()
            ->where('voteable_id', $answer->id)
            ->where('voteable_type', 'answer')
            ->first();

        if ($existingVote) {
            if ($existingVote->vote_type === $voteType) {
                $amount = $voteType === 'like' ? -1 : 1;
                $existingVote->delete();
                $answer->addVote($amount);
            } else {
                $oldAmount = $existingVote->vote_type === 'like' ? -1 : 1;
                $newAmount = $voteType === 'like' ? 1 : -1;
                $existingVote->update(['vote_type' => $voteType]);
                $answer->addVote($oldAmount + $newAmount);
            }
        } else {
            Auth::user()->votes()->create([
                'voteable_id' => $answer->id,
                'voteable_type' => 'answer',
                'vote_type' => $voteType,
            ]);
            $amount = $voteType === 'like' ? 1 : -1;
            $answer->addVote($amount);
        }

        return back();
    }
}