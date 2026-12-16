<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use Illuminate\Http\Request;

class MealController extends Controller
{
    public function index()
    {
        $meals = Meal::latest()->get();

        return view('meals.index', compact('meals'));
    }

    public function create()
    {
        $this->ensureAdmin();

        return view('meals.create');
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'in:Breakfast,Lunch,Dinner,Snack'],
            'calories' => ['required', 'integer', 'min:1', 'max:5000'],
            'protein' => ['nullable', 'numeric', 'min:0', 'max:500'],
            'image' => ['nullable', 'url', 'max:500'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        Meal::create($validated);

        return redirect()
            ->route('meals.index')
            ->with('success', 'Meal added successfully.');
    }

    public function show(Meal $meal)
    {
        return view('meals.show', compact('meal'));
    }

    public function edit(Meal $meal)
    {
        $this->ensureAdmin();

        return view('meals.edit', compact('meal'));
    }

    public function update(Request $request, Meal $meal)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'in:Breakfast,Lunch,Dinner,Snack'],
            'calories' => ['required', 'integer', 'min:1', 'max:5000'],
            'protein' => ['nullable', 'numeric', 'min:0', 'max:500'],
            'image' => ['nullable', 'url', 'max:500'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $meal->update($validated);

        return redirect()
            ->route('meals.index')
            ->with('success', 'Meal updated successfully.');
    }

    public function destroy(Meal $meal)
    {
        $this->ensureAdmin();

        $meal->delete();

        return redirect()
            ->route('meals.index')
            ->with('success', 'Meal deleted successfully.');
    }

    private function ensureAdmin(): void
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403, 'Only admins can manage meals.');
        }
    }
}