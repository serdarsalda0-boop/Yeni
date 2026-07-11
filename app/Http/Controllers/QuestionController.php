<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuestionController extends Controller
{
    public function index(Request $request)
    {
        $query = Question::with(['user', 'category', 'answers'])
            ->orderBy('created_at', 'desc');

        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where('title', 'like', "%$search%")
                  ->orWhere('content', 'like', "%$search%");
        }

        $sort = $request->get('sort', 'newest');
        if ($sort === 'most-viewed') {
            $query->orderBy('views', 'desc');
        } elseif ($sort === 'most-answered') {
            $query->withCount('answers')->orderBy('answers_count', 'desc');
        } elseif ($sort === 'unanswered') {
            $query->whereDoesntHave('answers');
        }

        $questions = $query->paginate(15);
        $categories = Category::all();

        return view('questions.index', compact('questions', 'categories'));
    }

    public function create()
    {
        $this->authorize('create', Question::class);
        $categories = Category::all();
        return view('questions.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Question::class);

        $validated = $request->validate([
            'title' => 'required|min:10|max:255',
            'content' => 'required|min:20',
            'category_id' => 'required|exists:categories,id',
        ]);

        $question = Auth::user()->questions()->create($validated);

        return redirect("/questions/{$question->id}")
            ->with('success', 'Soru başarıyla oluşturuldu!');
    }

    public function show($id)
    {
        $question = Question::with(['user', 'category', 'answers.user.answers'])
            ->findOrFail($id);

        $question->incrementViews();

        $answers = $question->answers()
            ->orderBy('is_accepted', 'desc')
            ->orderBy('votes', 'desc')
            ->paginate(10);

        return view('questions.show', compact('question', 'answers'));
    }

    public function edit(Question $question)
    {
        $this->authorize('update', $question);
        $categories = Category::all();
        return view('questions.edit', compact('question', 'categories'));
    }

    public function update(Request $request, Question $question)
    {
        $this->authorize('update', $question);

        $validated = $request->validate([
            'title' => 'required|min:10|max:255',
            'content' => 'required|min:20',
            'category_id' => 'required|exists:categories,id',
        ]);

        $question->update($validated);

        return redirect("/questions/{$question->id}")
            ->with('success', 'Soru başarıyla güncellendi!');
    }

    public function destroy(Question $question)
    {
        $this->authorize('delete', $question);
        $question->delete();

        return redirect('/questions')
            ->with('success', 'Soru başarıyla silindi!');
    }
}