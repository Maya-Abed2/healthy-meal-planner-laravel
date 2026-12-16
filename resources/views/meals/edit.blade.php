<x-layout>
    <x-slot name="title">Edit Meal | Healthy Meal Planner</x-slot>
    <x-slot name="heading">Edit Meal: {{ $meal->name }}</x-slot>

    @if ($errors->any())
        <div style="background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; padding: 12px 16px; border-radius: 6px; margin-bottom: 16px;">
            <strong>Please fix the following errors:</strong>
            <ul style="margin: 6px 0 0 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('meals.update', $meal) }}" style="max-width: 540px;">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 14px;">
            <label for="name" style="display: block; font-weight: 600; margin-bottom: 6px;">Meal Name *</label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $meal->name) }}"
                required
                style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box;"
            >
            @error('name')
                <small style="color: #dc2626; font-size: 13px; display: block; margin-top: 4px;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom: 14px;">
            <label for="category" style="display: block; font-weight: 600; margin-bottom: 6px;">Category *</label>
            <select
                id="category"
                name="category"
                required
                style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box;"
            >
                <option value="">-- Choose Category --</option>
                @foreach (['Breakfast', 'Lunch', 'Dinner', 'Snack'] as $category)
                    <option value="{{ $category }}" @selected(old('category', $meal->category) === $category)>{{ $category }}</option>
                @endforeach
            </select>
            @error('category')
                <small style="color: #dc2626; font-size: 13px; display: block; margin-top: 4px;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom: 14px;">
            <label for="calories" style="display: block; font-weight: 600; margin-bottom: 6px;">Calories (kcal) *</label>
            <input
                id="calories"
                name="calories"
                type="number"
                value="{{ old('calories', $meal->calories) }}"
                required
                style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box;"
            >
            @error('calories')
                <small style="color: #dc2626; font-size: 13px; display: block; margin-top: 4px;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom: 14px;">
            <label for="protein" style="display: block; font-weight: 600; margin-bottom: 6px;">Protein (g)</label>
            <input
                id="protein"
                name="protein"
                type="number"
                step="0.1"
                value="{{ old('protein', $meal->protein) }}"
                style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box;"
            >
            @error('protein')
                <small style="color: #dc2626; font-size: 13px; display: block; margin-top: 4px;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom: 14px;">
            <label for="image" style="display: block; font-weight: 600; margin-bottom: 6px;">Image URL</label>
            <input
                id="image"
                name="image"
                type="url"
                value="{{ old('image', $meal->image) }}"
                placeholder="https://..."
                style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box;"
            >
            @error('image')
                <small style="color: #dc2626; font-size: 13px; display: block; margin-top: 4px;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom: 18px;">
            <label for="description" style="display: block; font-weight: 600; margin-bottom: 6px;">Description</label>
            <textarea
                id="description"
                name="description"
                rows="4"
                style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box;"
            >{{ old('description', $meal->description) }}</textarea>
            @error('description')
                <small style="color: #dc2626; font-size: 13px; display: block; margin-top: 4px;">{{ $message }}</small>
            @enderror
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" style="background: #004424; color: #fff; padding: 9px 16px; border-radius: 6px; font-weight: 600; border: none; cursor: pointer;">
                Update Meal
            </button>
            <a href="{{ route('meals.index') }}" style="background: #f1f3f5; color: #1f2937; padding: 9px 14px; border-radius: 6px; text-decoration: none; font-weight: 600; border: 1px solid #d1d5db;">
                Cancel
            </a>
        </div>
    </form>
</x-layout>