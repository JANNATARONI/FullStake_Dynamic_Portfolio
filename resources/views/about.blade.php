@extends('layouts.app')

@section('title', 'About')

@section('content')
<section class="section">
    <h1 class="section-title">About {{ $profile->name }}</h1>

    <div class="about-grid">
        <div>
            <h2>Profile</h2>
            <p>{{ $profile->summary }}</p>

            <h2 style="margin-top:20px;">Contact</h2>
            <p><strong>Phone:</strong> {{ $profile->phone }}</p>
            <p><strong>Email:</strong> {{ $profile->email }}</p>
            <p><strong>Address:</strong> {{ $profile->address }}</p>
        </div>

        <div>
            <h2>Skills</h2>
            <ul class="skills-list">
                <li>Prototype Design</li>
                <li>Microsoft Office</li>
                <li>Web Design (Basic)</li>
                <li>Graphic Design (Canva)</li>
                <li>MySQL</li>
                <li>Communication & Team Work</li>
            </ul>
        </div>
    </div>
</section>

<section class="section">
    <h2 class="section-title">Education</h2>
    <ul class="skills-list">
        <li><strong>2022 – 2026:</strong> Daffodil International University – BSc in CSE (CGPA: 3.50)</li>
        <li><strong>2018 – 2020:</strong> BCIC College – HSC (GPA: 5.00)</li>
        <li><strong>2016 – 2018:</strong> Monipur High School – SSC (GPA: 5.00)</li>
    </ul>
</section>

<section class="section">
    <h2 class="section-title">Experience</h2>
    <ul class="skills-list">
        <li>Protocol member – Unveiling of the book “Life Struggle of Pathikrit Entrepreneur”</li>
        <li>Volunteer – Orientation Program Fall 24</li>
        <li>Session Analyst – DIU Job Utsob</li>
    </ul>
</section>

<section class="section">
    <h2 class="section-title">Programming Languages</h2>
    <ul class="skills-list">
        <li>C</li>
        <li>Java</li>
        <li>Python</li>
        <li>HTML & CSS</li>
    </ul>
</section>

<section class="section">
    <h2 class="section-title">Languages & Hobbies</h2>
    <ul class="skills-list">
        <li>English (Fluent), Bangla (Fluent), Hindi (Basics)</li>
        <li>Strategic Games, Reading Financial News, Volunteering, Exploring Fintech Apps</li>
    </ul>
</section>
@endsection
