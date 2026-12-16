<x-layout>

    <!-- Hero Section -->

    <div style="position: relative; background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://images.unsplash.com/photo-1490645935967-10de6ba17061?q=80&w=1153&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'); background-size: cover; background-position: center; border-radius: 7px; padding: 40px; color: white; text-align: center; margin-bottom: 50px; box-shadow: var(--shadow); min-height: 70vh; display: flex; flex-direction: column; justify-content: center; align-items: center;">

        <h2 style="font-size: 32px; font-weight: 700; margin-top: 0; margin-bottom: 15px; text-shadow: 0 2px 4px rgba(0,0,0,0.3);">
            Eat Well Without the Extra Work
        </h2>

        <p style="font-size: 18px; line-height: 1.6; max-width: 700px; margin: 0 auto 25px auto; text-shadow: 0 1px 3px rgba(0,0,0,0.3);">
            Your ultimate guide to planning healthy meals, tracking calories, and achieving your nutritional goals with delicious and balanced recipes tailored for your lifestyle.
        </p>

        <a href="/meals" style="display: inline-block; background: var(--accent); color: #2b2d42; padding: 12px 30px; border-radius: 8px; text-decoration: none; font-weight: 700; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2); transition: background 0.2s;">
            Explore Meals Menu
        </a>

    </div>


    <h3 style="color: var(--primary); font-size: 22px; margin-bottom: 25px; text-align: center;">Why Choose Our Planner?</h3>

    <!-- informations about the meals -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px;">


        <div style="background: #ffffff; border-radius: 10px; overflow: hidden; border: 1px solid #e9ecef; box-shadow: 0 2px 4px rgba(0,0,0,0.03);">
            <img src="https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=600&q=80" alt="Fresh Salad" style="width: 100%; height: 160px; object-fit: cover;">
            <div style="padding: 10px;">
                <h4 style="margin: 0 0 10px 0; color: green; font-size: 18px;">Fresh & Balanced</h4>
                <p style="margin: 0; color: #6c757d; font-size: 14px; line-height: 1.5;">
                    Carefully curated recipes packed with nutrients, proteins, and wholesome ingredients to keep you energized.
                </p>
            </div>
        </div>


        <div style="background: #ffffff; border-radius: 10px; overflow: hidden; border: 1px solid #e9ecef; box-shadow: 0 2px 4px rgba(0,0,0,0.03);">
            <img src="https://images.unsplash.com/photo-1498837167922-ddd27525d352?auto=format&fit=crop&w=600&q=80" alt="Healthy Ingredients" style="width: 100%; height: 160px; object-fit: cover;">
            <div style="padding: 10px;">
                <h4 style="margin: 0 0 10px 0; color: green;  font-size: 18px;">Calorie Conscious</h4>
                <p style="margin: 0; color: #6c757d; font-size: 14px; line-height: 1.5;">
                    Easily track calories and macronutrients for every meal to stay right on track with your fitness and health goals.
                </p>
            </div>
        </div>


        <div style="background: #ffffff; border-radius: 10px; overflow: hidden; border: 1px solid #e9ecef; box-shadow: 0 2px 4px rgba(0,0,0,0.03);">
            <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=600&q=80" alt="Meal Planning" style="width: 100%; height: 160px; object-fit: cover;">
            <div style="padding: 10px;">
                <h4 style="margin: 0 0 10px 0; color: green; font-size: 18px;">Daily Inspiration</h4>
                <p style="margin: 0; color: #6c757d; font-size: 14px; line-height: 1.5;">
                    Discover delicious breakfast, lunch, and dinner options designed to make healthy eating enjoyable and simple.
                </p>
            </div>
        </div>


        <div style="background: #ffffff; border-radius: 10px; overflow: hidden; border: 1px solid #e9ecef; box-shadow: 0 2px 4px rgba(0,0,0,0.03);">
            <img src="https://images.unsplash.com/photo-1473093295043-cdd812d0e601?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D" alt="Meal Planning" style="width: 100%; height: 160px; object-fit: cover;">
            <div style="padding: 10px;">
                <h4 style="margin: 0 0 10px 0; color: green; font-size: 18px;">So Yummy meals</h4>
                <p style="margin: 0; color: #6c757d; font-size: 14px; line-height: 1.5;">
                    Discover delicious Pastas.
                </p>
            </div>
        </div>

    </div>
<!-- informations about the website -->
    <div style="background-color:#c2ffd1; display: flex; justify-content: space-between; align-items: center; padding: 40px; border-radius: 10px; margin-top: 50px; box-shadow: var(--shadow); gap: 5px;">
        <div style="text-align: center; padding: 10px; ">
            <span style="font-size: large;">💚</span>
            <h5>Healthy & Delicious</h5>
            <p>Enjoy nutritious and tasty meals that support your health and wellness goals.</p>
        </div>
        <div style="text-align: center; padding: 10px;border-left: 2px solid green;">
            <span style="font-size: large;">🚛</span>
            <h5>Fast Delivery</h5>
            <p>Get your meals delivered quickly and safely to your doorstep.</p>
        </div>
        <div style="text-align: center; padding: 10px;border-left: 2px solid green;">
            <span style="font-size: large;">📱</span>
            <h5>Easy to Use</h5>
            <p>Our platform is user-friendly and designed for a seamless meal planning experience.</p>
        </div>
    </div>
</x-layout>