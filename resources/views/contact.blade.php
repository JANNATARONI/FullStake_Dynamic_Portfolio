@extends('layouts.app')

@section('title', 'Contact')

@section('content')
<section class="section">
    <h1 class="section-title">Contact Me</h1>

    <p>If you want to work with me or just say hi, feel free to send a message or use the contact information below.</p>

    <p><strong>Email:</strong> {{ $profile->email }} |
       <strong>Phone:</strong> {{ $profile->phone }}</p>

    @if (session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('contact.submit') }}" method="POST" class="contact-form">
        @csrf

        <div class="form-group">
            <label>Your Name</label>
            <input type="text" name="name">
        </div>

        <div class="form-group">
            <label>Your Email</label>
            <input type="email" name="email">
        </div>

        <div class="form-group">
            <label>Your Message</label>
            <textarea name="message" rows="4"></textarea>
        </div>

        <button type="submit" class="btn">Send Message</button>
    </form>
</section>
@endsection
