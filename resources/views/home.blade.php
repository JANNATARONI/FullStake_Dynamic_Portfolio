@extends('layouts.app')

@section('title', 'Home')

@section('content')
<section class="hero">
    <div class="hero-content">

        <div class="hero-left">
            <h1>Hello, I’m <span class="highlight">{{ $profile->name }}</span></h1>

            <p class="subtitle">
                {{ $profile->title }}
            </p>

            <p>
                {{ $profile->summary }}
            </p>

            <a href="{{ route('projects') }}" class="btn">View My Projects</a>
        </div>

        <div class="hero-right">
            @if($profile->image)
                <img src="{{ asset($profile->image) }}" alt="{{ $profile->name }}" class="profile-img">
            @endif
        </div>

    </div>
</section>

<section class="section">
    <h2 class="section-title">Featured Projects</h2>
    <div class="grid">
        @foreach($projects as $project)
            <div class="card">
                <h3>{{ $project->title }}</h3>
                <p>{{ $project->description }}</p>
                <p class="tech">{{ $project->tech }}</p>

                @if($project->link)
                    <p><a href="{{ $project->link }}" target="_blank">View Project</a></p>
                @endif
            </div>
        @endforeach
    </div>
</section>
@endsection
