<x-layout>
    <x-slot name="title">Meals Menu | Healthy Meal Planner</x-slot>
    <x-slot name="heading">Healthy Meals Menu</x-slot>

    @if (session('success'))
        <div style="background: #dcfce7; color: #166534; border: 1px solid #86efac; padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; font-weight: 500;">
            {{ session('success') }}
        </div>
    @endif

    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
        <p style="margin: 0;">Explore our curated selection of <strong>{{ $meals->count() }}</strong> nutritious meals:</p>

        @if (auth()->check() && auth()->user()->isAdmin())
            <a href="{{ route('meals.create') }}" style="background: #004424; color: #fff; padding: 8px 14px; border-radius: 6px; text-decoration: none; font-size: 14px; font-weight: 600;">
                + Add New Meal
            </a>
        @endif
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 20px;">
        @forelse ($meals as $meal)
            <div style="border: 1px solid #e0e0e0; border-radius: 8px; overflow: hidden; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.04); display: flex; flex-direction: column;">
                <img
                    src="{{ $meal->image ?: 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=600&q=80' }}"
                    alt="{{ $meal->name }}"
                    style="width: 100%; height: 160px; object-fit: cover;"
                >

                <div style="padding: 15px; flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <span style="background: #d8f3dc; color: #1b4332; padding: 3px 8px; border-radius: 12px; font-size: 12px; font-weight: bold;">
                            {{ $meal->category }}
                        </span>

                        <h3 style="margin: 10px 0 8px 0; font-size: 18px;">
                            <a href="{{ route('meals.show', $meal) }}" style="color: #2d6a4f; text-decoration: none;">
                                {{ $meal->name }}
                            </a>
                        </h3>

                        <p style="margin: 0; font-size: 14px; color: #555;">
                            Calories: <strong>{{ $meal->calories }} kcal</strong> | Protein: <strong>{{ $meal->protein !== null ? $meal->protein . 'g' : 'N/A' }}</strong>
                        </p>
                    </div>

                    <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-top: 14px; padding-top: 10px; border-top: 1px solid #f0f0f0;">
                        <a href="{{ route('meals.show', $meal) }}" style="background: #f1f3f5; color: #1f2937; padding: 6px 10px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600; border: 1px solid #d1d5db;">
                            Details
                        </a>

                        @if (auth()->check() && auth()->user()->isAdmin())
                            <a href="{{ route('meals.edit', $meal) }}" style="background: #f1f3f5; color: #1f2937; padding: 6px 10px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600; border: 1px solid #d1d5db;">
                                Edit
                            </a>
                            <form
                                method="POST"
                                action="{{ route('meals.destroy', $meal) }}"
                                style="display: inline;"
                                onsubmit="return confirm('Are you sure you want to delete this meal?');"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: #dc2626; color: #fff; padding: 6px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; border: none; cursor: pointer;">
                                    Delete
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p>No meals available at the moment.</p>
        @endforelse
    </div>
</x-layout>