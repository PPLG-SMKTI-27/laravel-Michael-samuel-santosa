@extends('layouts.app')
@extends('layout.main')

@section('content')
<section style="display: flex; justify-content: center; align-items: center; min-height: 80vh;">
    <div style="background: #112240; padding: 40px; border-radius: 15px; border: 1px solid #4ade80; width: 100%; max-width: 400px;">
        <h2 style="color: #4ade80; text-align: center; margin-bottom: 30px;">Admin Login</h2>
        
        <form action="/login" method="POST">
            @csrf <div style="margin-bottom: 20px;">
                <label style="color: #8892b0; display: block; margin-bottom: 8px;">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required 
                       style="width: 100%; padding: 12px; background: #0a192f; border: 1px solid #233554; color: white; border-radius: 5px;">
                </div>

            <div style="margin-bottom: 30px;">
                <label style="color: #8892b0; display: block; margin-bottom: 8px;">Password</label>
                <input type="password" name="password" required 
                       style="width: 100%; padding: 12px; background: #0a192f; border: 1px solid #233554; color: white; border-radius: 5px;">
            </div>

            <button type="submit" class="cta" style="width: 100%; border: none; padding: 15px; cursor: pointer; font-weight: bold;">
                LOGIN
            </button>
        </form>
    </div>
</section>
@endsection