@extends('layouts.app')

@section('title', 'Projects')

@section('content')
<section class="section">
    <h1 class="section-title">My Projects</h1>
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
