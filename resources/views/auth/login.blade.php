<x-layout>
    <x-slot name="title">Login | Healthy Meal Planner</x-slot>
    <x-slot name="heading">Login</x-slot>

    <div style="max-width: 440px; margin: 0 auto; background: #fff; border: 1px solid #e0e0e0; border-radius: 8px; padding: 24px; box-shadow: 0 2px 6px rgba(0,0,0,0.05);">
        @if ($errors->any())
            <div style="background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px;">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <div style="margin-bottom: 14px;">
                <label for="email" style="display: block; font-weight: 600; margin-bottom: 6px;">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box;"
                >
            </div>

            <div style="margin-bottom: 18px;">
                <label for="password" style="display: block; font-weight: 600; margin-bottom: 6px;">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box;"
                >
            </div>
<p style="margin-top: 14px; margin-bottom: 0; text-align: center; font-size: 14px; color: #555;">
    Don't have an account?
    <a href="{{ route('register') }}" style="color: #004424; font-weight: 600; text-decoration: none;">Create Account</a>
</p>
            <button type="submit" style="width: 100%; background: #004424; color: #fff; padding: 10px 16px; border-radius: 6px; font-weight: 600; border: none; cursor: pointer;">
                Sign In
            </button>
        </form>

        
    </div>
</x-layout>