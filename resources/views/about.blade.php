<x-layout>
    <x-slot name="title">About Us | Healthy Meal Planner</x-slot>
    <x-slot name="heading">About Our Project & Team 🌱</x-slot>

    <div style="max-width: 1000px; margin: 0 auto; color: #2b2d42; font-family: inherit;">

       
        <div style="display: flex; flex-wrap: wrap; gap: 40px; align-items: center; margin-bottom: 50px;">
            <div style="flex: 1; min-width: 300px;">
                <span style="color: green; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; font-size: 13px;">Our Story & Vision</span>
                <h1 style="color: green; font-size: 3rem; margin: 10px 0 20px 0; font-weight: 700; line-height: 1.1;">
                    About Us
                </h1>
                <p style="font-size: 18px; color: #374151; line-height: 1.6; margin-bottom: 15px; font-weight: 500;">
                    We started this platform with a simple observation:
                </p>
                <div style="border-left: 4px solidgreen; padding-left: 15px; margin: 15px 0;">
                    <p style="font-size: 17px; color: #4b5563; line-height: 1.6; font-style: italic; margin: 0;">
                        "Most people today are trying to eat better, but they are more confused than ever."
                    </p>
                </div>
            </div>
            
            <div style="flex: 1; min-width: 280px; text-align: center;">
                <img src="https://images.unsplash.com/photo-1543353071-873f17a7a088?auto=format&fit=crop&w=600&q=80" alt="Healthy Food Bowl" style="width: 100%; max-height: 320px; object-fit: cover; border-radius: 12px; box-shadow: var(--shadow);">
            </div>
        </div>

      
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 20px; margin-bottom: 50px; background: #f8f9fa; padding: 30px; border-radius: 12px; border: 1px solid #e9ecef;">
            
            <div style="text-align: center; padding: 15px;">
                <div style="font-size: 28px; margin-bottom: 10px;">💡</div>
                <h4 style="color: orange; font-size: 16px; margin-bottom: 8px;">Everywhere you look</h4>
                <p style="font-size: 14px; color: #666; line-height: 1.5; margin: 0;">There is endless conflicting nutritional advice.</p>
            </div>

            <div style="text-align: center; padding: 15px;">
                <div style="font-size: 28px; margin-bottom: 10px;">🌾</div>
                <h4 style="color: red; font-size: 16px; margin-bottom: 8px;">Some say avoid carbs</h4>
                <p style="font-size: 14px; color: #666; line-height: 1.5; margin: 0;">While others say eat more of them for energy.</p>
            </div>

            <div style="text-align: center; padding: 15px;">
                <div style="font-size: 28px; margin-bottom: 10px;">🥑</div>
                <h4 style="color: brown; font-size: 16px; margin-bottom: 8px;">Some say fats are harmful</h4>
                <p style="font-size: 14px; color: #666; line-height: 1.5; margin: 0;">Others argue that healthy fats are essential.</p>
            </div>

            <div style="text-align: center; padding: 15px;">
                <div style="font-size: 28px; margin-bottom: 10px;">🥗</div>
                <h4 style="color: green; font-size: 16px; margin-bottom: 8px;">Conflicting snacking tips</h4>
                <p style="font-size: 14px; color: #666; line-height: 1.5; margin: 0;">One article tells you to snack, another to stop completely.</p>
            </div>

        </div>
        <div style="display: flex; flex-wrap: wrap; gap: 30px; align-items: center; background: linear-gradient(135deg, #f4f6f5, #e8f5e9); padding: 40px; border-radius: 12px; margin-bottom: 40px; border: 1px solid #c8e6c9;">
            <div style="flex: 1; min-width: 280px;">
                <h3 style="color: green; font-size: 22px; margin-top: 0; margin-bottom: 10px;">Over time, food stopped being simple.</h3>
                <p style="color: #555; line-height: 1.6; margin: 0; font-size: 15px;">
                    It became complicated, overwhelming, and stressful. Developed by <strong>Group 13</strong>, our web platform cuts through this confusion.
                </p>
            </div>
            <div style="flex: 1; min-width: 280px; border-left: 3px solid var(--primary-light); padding-left: 20px;">
                <h3 style="color: red; font-size: 24px; margin-top: 0; margin-bottom: 10px;">That is the gap we are here to solve.</h3>
                <p style="color: #555; line-height: 1.6; margin: 0; font-size: 15px;">
                    By organizing meals, tracking clear calories and proteins, and providing structured Laravel-powered tools to make healthy eating straightforward and enjoyable.
                </p>
            </div>
        </div>

    </div>
</x-layout>