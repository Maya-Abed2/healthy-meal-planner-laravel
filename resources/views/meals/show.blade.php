<x-layout>
    <x-slot name="title">{{ $meal->name }} | Meal Details</x-slot>
    <x-slot name="heading">{{ $meal->name }}</x-slot>

    <div style="display: flex; flex-direction: column; gap: 30px; max-width: 900px; margin: 0 auto;">

        @if (session('success'))
            <div style="background: #dcfce7; color: #166534; border: 1px solid #86efac; padding: 12px 16px; border-radius: 8px; font-weight: 500;">
                {{ session('success') }}
            </div>
        @endif

        <div style="position: relative; border-radius: 12px; overflow: hidden; box-shadow: var(--shadow); background: #000;">
            <img
                src="{{ $meal->image ?: 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=800&q=80' }}"
                alt="{{ $meal->name }}"
                style="width: 100%; height: 400px; object-fit: cover; display: block; opacity: 0.95; transition: transform 0.3s ease;"
            >

            <div style="position: absolute; top: 20px; left: 20px; display: flex; gap: 10px;">
                <span style="background: var(--primary); color: green; padding: 6px 16px; border-radius: 20px; font-size: 14px; font-weight: 600; box-shadow: 0 2px 4px rgba(0,0,0,0.2);">
                    {{ $meal->category }}
                </span>

                <span style="background: var(--accent); color: #2b2d42; padding: 6px 16px; border-radius: 20px; font-size: 14px; font-weight: 700; box-shadow: 0 2px 4px rgba(0,0,0,0.2);">
                    @if ($meal->calories < 350)
                        Light & Low-Calorie
                    @else
                        High-Energy Meal
                    @endif
                </span>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
            <div style="background: #f8f9fa; padding: 20px; border-radius: 10px; border: 1px solid #e9ecef; text-align: center; border-bottom: 4px solid var(--primary);">
                <span style="display: block; color: #6c757d; font-size: 14px; margin-bottom: 5px; font-weight: 500;">Total Calories</span>
                <span style="color: #2b2d42; font-size: 24px; font-weight: 700;">{{ $meal->calories }} <small style="font-size: 14px; font-weight: normal;">kcal</small></span>
            </div>

            <div style="background: #f8f9fa; padding: 20px; border-radius: 10px; border: 1px solid #e9ecef; text-align: center; border-bottom: 4px solid var(--accent);">
                <span style="display: block; color: #6c757d; font-size: 14px; margin-bottom: 5px; font-weight: 500;">Protein Content</span>
                <span style="color: #2b2d42; font-size: 24px; font-weight: 700;">{{ $meal->protein !== null ? $meal->protein . 'g' : 'N/A' }}</span>
            </div>
        </div>

        <div style="background: #ffffff; padding: 25px; border-radius: 10px; border: 1px solid #e9ecef; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
            <h3 style="color: red; margin-top: 0; font-size: 20px; margin-bottom: 12px; border-bottom: 2px solid #f0f2f5; padding-bottom: 8px;">
                Ingredients & Description
            </h3>
            <p style="line-height: 1.8; color: #4b5563; font-size: 16px; margin: 0;">
                {{ $meal->description ?: 'No description available.' }}
            </p>
        </div>

        <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
            <a href="{{ route('meals.index') }}" style="display: inline-flex; align-items: center; gap: 8px; background: var(--primary); color: green; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; box-shadow: 0 4px 6px rgba(45, 106, 79, 0.2); transition: background 0.2s;">
                &larr; Back to Meals Menu
            </a>

            @if (auth()->check() && auth()->user()->isAdmin())
                <a href="{{ route('meals.edit', $meal) }}" style="display: inline-flex; align-items: center; gap: 8px; background: #004424; color: #fff; padding: 12px 20px; border-radius: 8px; text-decoration: none; font-weight: 600;">
                    Edit Meal
                </a>

                <form
                    method="POST"
                    action="{{ route('meals.destroy', $meal) }}"
                    style="display: inline;"
                    onsubmit="return confirm('Are you sure you want to delete this meal?');"
                >
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background: #dc2626; color: #fff; padding: 12px 20px; border-radius: 8px; font-weight: 600; border: none; cursor: pointer;">
                        Delete Meal
                    </button>
                </form>
            @endif
        </div>

    </div>
</x-layout>