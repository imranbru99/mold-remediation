@extends('layouts.app')
@section('title', 'Contact SporeShield')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Tell us about the moisture issue — musty odor, visible growth, attic or crawlspace dampness, HVAC concerns, or post-leak cleanup. We’ll schedule an Atlanta inspection and start documentation for your project.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (404) 555-0192</p>
                <p><strong>Email:</strong> hello@sporeshieldremediation.com</p>
                <p><strong>Address:</strong> 920 Peachtree Street NE, Suite 310, Atlanta, GA 30309</p>
                <p><strong>Service area:</strong> Atlanta, GA &amp; metro</p>
                <p><strong>WhatsApp:</strong> <a href="https://wa.me/14045550192" target="_blank" rel="noopener">Chat now</a></p>
            </div>
        </div>
        <div class="panel">
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif
            <form class="stack" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div>
                    <label for="name">Name</label>
                    <input id="name" name="name" value="{{ old('name') }}" required>
                    @error('name')<small style="color:#b91c1c">{{ $message }}</small>@enderror
                </div>
                <div>
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                    @error('email')<small style="color:#b91c1c">{{ $message }}</small>@enderror
                </div>
                <div>
                    <label for="phone">Phone</label>
                    <input id="phone" name="phone" value="{{ old('phone') }}">
                </div>
                <div>
                    <label for="subject">Subject</label>
                    <input id="subject" name="subject" value="{{ old('subject') }}">
                </div>
                <div>
                    <label for="message">Message</label>
                    <textarea id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
                    @error('message')<small style="color:#b91c1c">{{ $message }}</small>@enderror
                </div>
                <button class="btn btn-primary" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
