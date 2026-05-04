@extends('layouts.master')
@section('title', 'Home Page Title')
@section('styles')
    <link href="{{ asset('styles/home.css') }}" rel="stylesheet" />
@endsection;


@section('main')
    <main>
        <p class="eyebrow">Available for projects</p>
        <h1>Design that<br><em>thinks</em> &amp; builds.</h1>
        <p class="lead">I craft clean digital products — from concept to deployed Laravel application. Precision
            in every pixel, logic in every line.</p>

        <div class="cta-row">
            <a href="portfolio.html" class="btn btn-primary">View Work →</a>
            <a href="contact.html" class="btn btn-ghost">Get in Touch</a>
        </div>

        <hr class="sep">

        <div class="stats">
            <div class="stat">
                <div class="stat-n">38<span>+</span></div>
                <div class="stat-l">Projects</div>
            </div>
            <div class="stat">
                <div class="stat-n">5<span>yr</span></div>
                <div class="stat-l">Experience</div>
            </div>
            <div class="stat">
                <div class="stat-n">12<span>+</span></div>
                <div class="stat-l">Clients</div>
            </div>
        </div>

        <hr class="sep">

        <div class="services">
            <div class="service">
                <div class="service-icon">◈</div>
                <h3>UI Design</h3>
                <p>Wireframes, prototypes and polished interfaces in Figma.</p>
            </div>
            <div class="service">
                <div class="service-icon">◉</div>
                <h3>Laravel Dev</h3>
                <p>Full-stack web apps with Blade templating and REST APIs.</p>
            </div>
            <div class="service">
                <div class="service-icon">◎</div>
                <h3>Consulting</h3>
                <p>Code review, architecture planning and team mentoring.</p>
            </div>
        </div>
    </main>
@endsection;
