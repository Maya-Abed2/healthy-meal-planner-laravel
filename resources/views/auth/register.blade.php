<x-layout>
    <x-slot name="title">Create Account | Healthy Meal Planner</x-slot>
    <x-slot name="heading">Create an Account</x-slot>

    <div style="max-width: 440px; margin: 0 auto; background: #fff; border: 1px solid #e0e0e0; border-radius: 8px; padding: 24px; box-shadow: 0 2px 6px rgba(0,0,0,0.05);">
        @if ($errors->any())
            <div style="background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px;">
                <strong>Please fix the following errors:</strong>
                <ul style="margin: 6px 0 0 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.submit') }}">
            @csrf

            <div style="margin-bottom: 14px;">
                <label for="name" style="display: block; font-weight: 600; margin-bottom: 6px;">Full Name *</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    required
                    style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box;"
                >
                @error('name')
                    <small style="color: #dc2626; font-size: 13px; display: block; margin-top: 4px;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom: 14px;">
                <label for="email" style="display: block; font-weight: 600; margin-bottom: 6px;">Email Address *</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box;"
                >
                @error('email')
                    <small style="color: #dc2626; font-size: 13px; display: block; margin-top: 4px;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom: 14px;">
                <label for="password" style="display: block; font-weight: 600; margin-bottom: 6px;">Password (min 8 chars) *</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box;"
                >
                @error('password')
                    <small style="color: #dc2626; font-size: 13px; display: block; margin-top: 4px;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom: 18px;">
                <label for="password_confirmation" style="display: block; font-weight: 600; margin-bottom: 6px;">Confirm Password *</label>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    required
                    style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box;"
                >
            </div>

            <button type="submit" style="width: 100%; background: #004424; color: #fff; padding: 10px 16px; border-radius: 6px; font-weight: 600; border: none; cursor: pointer;">
                Sign Up
            </button>
        </form>

        <p style="margin-top: 16px; margin-bottom: 0; text-align: center; font-size: 14px; color: #555;">
            Already have an account?
            <a href="{{ route('login') }}" style="color: #004424; font-weight: 600; text-decoration: none;">Sign In</a>
        </p>
    </div>
</x-layout>