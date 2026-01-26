@extends('layout.main')

@section('title', 'Login — Michael Samuel Santosa')

@section('content')
<section id="about" style="display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 70vh;">
    <h2 style="color: #4ade80; margin-bottom: 2rem;">Admin Login</h2>
    
    <div style="background: #112240; padding: 2.5rem; border-radius: 12px; border: 1px solid #4ade80; width: 100%; max-width: 400px; box-shadow: 0 10px 30px -15px rgba(2,12,27,0.7);">
        
        <form action="{{ url('login') }}" method="POST">
            @csrf <div style="margin-bottom: 1.5rem;">
                <label style="color: #8892b0; display: block; margin-bottom: 0.5rem;">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required 
                       style="width: 100%; background: #0a192f; border: 1px solid #233554; color: #ccd6f6; padding: 12px; border-radius: 4px; outline: none;">
                </div>

            <div style="margin-bottom: 2rem;">
                <label style="color: #8892b0; display: block; margin-bottom: 0.5rem;">Password</label>
                <input type="password" name="password" required 
                       style="width: 100%; background: #0a192f; border: 1px solid #233554; color: #ccd6f6; padding: 12px; border-radius: 4px; outline: none;">
            </div>

            <button type="submit" class="cta" style="width: 100%; border: none; padding: 15px; font-weight: bold; cursor: pointer;">
                SIGN IN
            </button>
        </form>
        
    </div>
</section>
@endsection