<?php

namespace App\Http\Controllers;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function create(Application $application)
    {
        $this->authorize('review', $application);
        return view('reviews.create', compact('application'));
    }

    public function store(Request $request, Application $application)
    {
        $this->authorize('review', $application);

        if ($application->status !== ApplicationStatus::Completed) {
            return back()->withErrors(['review' => 'Отзыв можно оставить только по завершённой заявке.']);
        }
        if ($application->review()->exists()) {
            return back()->withErrors(['review' => 'Отзыв на эту заявку уже оставлен.']);
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'text' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'rating.required' => 'Поставьте оценку от 1 до 5.',
            'rating.between' => 'Оценка должна быть от 1 до 5.',
            'text.required' => 'Напишите текст отзыва.',
            'text.min' => 'Отзыв должен содержать не менее 10 символов.',
            'text.max' => 'Отзыв не должен быть длиннее 1000 символов.',
        ]);

        Review::create([
            'application_id' => $application->id,
            'user_id' => auth()->id(),
            'rating' => $validated['rating'],
            'text' => $validated['text'],
        ]);

        return redirect()->route('applications.index')->with('success', 'Спасибо за отзыв!');
    }
}