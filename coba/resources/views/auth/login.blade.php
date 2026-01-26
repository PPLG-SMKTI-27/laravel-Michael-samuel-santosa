@extends('layout.main')

@section('title', 'Login')
@section('description', 'Login to access the site')

@section('content')
<div class="login-wrapper">
	<div class="login-card">
		<h1>Login</h1>

		@if($errors->any())
			<div class="error">{{ $errors->first() }}</div>
		@endif

		<form method="POST" action="{{ route('login.auth') }}">
			@csrf

			<div class="field">
				<span class="field-icon" aria-hidden>
					<!-- mail icon -->
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 6.5C3 5.119 4.119 4 5.5 4h13c1.381 0 2.5 1.119 2.5 2.5v11c0 1.381-1.119 2.5-2.5 2.5h-13C4.119 20 3 18.881 3 17.5v-11z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M21 6.5l-9 6-9-6" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</span>
				<input id="email" name="email" type="email" required autofocus placeholder="name@example.com" aria-label="Email" />
			</div>

			<div class="field">
				<span class="field-icon" aria-hidden>
					<!-- lock icon -->
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="11" width="18" height="10" rx="2" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M7 11V8a5 5 0 0110 0v3" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</span>
				<input id="password" name="password" type="password" required placeholder="••••••••" aria-label="Password" />
				<button type="button" class="toggle-password" aria-label="Show password">
					<!-- eye icon -->
					<svg class="eye-open" width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
					<svg class="eye-closed" width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="display:none"><path d="M17.94 17.94A10.94 10.94 0 0112 20c-6 0-10-7-10-7a21.6 21.6 0 015.06-5.7" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 1l22 22" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</button>
			</div>

			<div class="remember" style="margin-bottom:12px">
				<label><input type="checkbox" name="remember"> Remember me</label>
			</div>

			<div class="actions">
				<button type="submit" class="btn-primary">Login</button>
				<div class="links">
					<a href="#" class="link-forgot">Forgot password?</a>
					<a href="#" class="link-signup">Create account</a>
				</div>
			</div>
		</form>
	</div>
</div>
@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function(){
	const card = document.querySelector('.login-card');
	if(card) requestAnimationFrame(()=> card.classList.add('animate-in'));

	const form = document.querySelector('.login-card form');
	if(form){
		form.addEventListener('submit', function(e){
			const btn = form.querySelector('button[type="submit"]');
			if(btn){
				// prevent double submit
				if(btn.dataset.submitted) return e.preventDefault();
				btn.dataset.submitted = '1';

				// show subtle loading state
				card.classList.add('submitting');
				const spinner = document.createElement('span');
				spinner.className = 'btn-spinner';
				btn.appendChild(spinner);
			}
		});
	}
    
	// password toggle
	const toggle = document.querySelector('.toggle-password');
	if(toggle){
		toggle.addEventListener('click', function(){
			const pw = document.getElementById('password');
			if(!pw) return;
			const open = toggle.querySelector('.eye-open');
			const closed = toggle.querySelector('.eye-closed');
			if(pw.type === 'password'){
				pw.type = 'text';
				if(open) open.style.display = 'none';
				if(closed) closed.style.display = 'inline';
				toggle.setAttribute('aria-label','Hide password');
			} else {
				pw.type = 'password';
				if(open) open.style.display = 'inline';
				if(closed) closed.style.display = 'none';
				toggle.setAttribute('aria-label','Show password');
			}
		});
	}

	// focus first invalid field on native validation fail
	if(form){
		form.addEventListener('invalid', function(e){
			e.preventDefault();
			e.target.focus();
		}, true);
	}
});
</script>
@endsection
