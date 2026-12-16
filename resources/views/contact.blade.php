<x-layout>
    <x-slot name="title">Contact Us | Healthy Meal Planner</x-slot>
    <x-slot name="heading">Get in Touch with Us 🌱</x-slot>

   
    <div style="background:  url('https://images.unsplash.com/photo-1498837167922-ddd27525d352?auto=format&fit=crop&w=1600&q=80'); background-size: cover; background-position: center; padding: 40px 20px; border-radius: 12px; max-width: 1000px; margin: 0 auto; color: #2b2d42; font-family: inherit;">

        
        <div style="text-align: center; max-width: 700px; margin: 0 auto 40px auto;">
            <span style="color: white; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; font-size: 13px;">We'd Love to Hear From You</span>
            <h1 style="color: white; font-size: 2.5rem; margin: 10px 0 15px 0; font-weight: 700;">
                Contact Us
            </h1>
            <p style="color: white; font-size: 16px; line-height: 1.6; margin: 0;">
                Have questions, nutritional suggestions, or feedback about our meal planner? Reach out to <strong>Group 13</strong> and we will get back to you!
            </p>
        </div>

       
        <div style="display: flex; flex-wrap: wrap; gap: 30px; align-items: stretch; margin-bottom: 20px;">
            
          
            <div style="flex: 1; min-width: 280px; background: #f8f9fa; padding: 30px; border-radius: 12px; border: 1px solid #e9ecef; box-shadow: var(--shadow); display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <h3 style="color:green; margin-top: 0; font-size: 20px; border-bottom: 2px solid var(--primary-light); padding-bottom: 10px; display: inline-block;">
                        Contact Information
                    </h3>
                    
                    <div style="margin-top: 25px; display: flex; flex-direction: column; gap: 20px;">
                        <div style="display: flex; align-items: flex-start; gap: 12px;">
                            <span style="font-size: 18px;">📧</span>
                            <div>
                                <strong style="display: block; color: var(--text-color); font-size: 14px;">Email Address</strong>
                                <span style="color: #555; font-size: 15px;">support@healthymealplanner.test</span>
                            </div>
                        </div>

                        <div style="display: flex; align-items: flex-start; gap: 12px;">
                            <span style="font-size: 18px;">📞</span>
                            <div>
                                <strong style="display: block; color: var(--text-color); font-size: 14px;">Phone Number</strong>
                                <span style="color: #555; font-size: 15px;">+962 7 9000 0000</span>
                            </div>
                        </div>

                        <div style="display: flex; align-items: flex-start; gap: 12px;">
                            <span style="font-size: 18px;">📍</span>
                            <div>
                                <strong style="display: block; color: var(--text-color); font-size: 14px;">Location</strong>
                                <span style="color: #555; font-size: 15px;">Al-Mafraq, Jordan (Group 13)</span>
                            </div>
                        </div>
                    </div>
                </div>

               
            </div>

        
            <div style="flex: 1.3; min-width: 280px; background: var(--white); padding: 30px; border-radius: 12px; border: 1px solid #e9ecef; box-shadow: var(--shadow);">
                <h3 style="color: orange; margin-top: 0; font-size: 20px; margin-bottom: 20px;">Send Us a Message</h3>
                
                <form action="#" method="GET" onsubmit="event.preventDefault(); alert('Thank you! Your message has been received');" style="display: flex; flex-direction: column; gap: 18px;">
                    <div>
                        <label style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px; color: #374151;">Your Name</label>
                        <input type="text" placeholder="Enter your full name" required style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-family: inherit; box-sizing: border-box; background: #fdfdfd;">
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px; color: #374151;">Email Address</label>
                        <input type="email" placeholder="you@example.com" required style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-family: inherit; box-sizing: border-box; background: #fdfdfd;">
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px; color: #374151;">Message</label>
                        <textarea rows="4" placeholder="Write your question or meal suggestion here..." required style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-family: inherit; resize: vertical; box-sizing: border-box; background: #fdfdfd;"></textarea>
                    </div>

                    <button type="submit" style="background: green; color: white; padding: 12px; border: none; border-radius: 8px; font-weight: 600; font-size: 15px; cursor: pointer; box-shadow: 0 4px 6px rgba(45, 106, 79, 0.2); transition: background 0.2s;" >
                        Send Message
                    </button>
                </form>
            </div>

        </div>

    </div>
</x-layout>