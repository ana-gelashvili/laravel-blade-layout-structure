@extends('layouts.master')
@section('title', 'portfolio Page Title')
@section('styles')
    <link href="{{ asset('styles/portfolio.css') }}" rel="stylesheet" />
@endsection;
@section('main')
    <main>
        <p class="eyebrow">Work</p>
        <h1>Selected Projects</h1>
        <p class="page-sub">A curated selection of client work and personal builds.</p>

        <div class="filters">
            <button class="filter-btn active">All</button>
            <button class="filter-btn">Laravel</button>
            <button class="filter-btn">UI Design</button>
            <button class="filter-btn">Branding</button>
        </div>

        <div class="projects">

            <div class="project-card">
                <div class="project-thumb thumb-1">
                    <span>01</span>
                    <span class="project-year">2025</span>
                </div>
                <div class="project-body">
                    <div class="project-cat">Branding</div>
                    <h3>Kora — Brand Identity</h3>
                    <p>Full visual identity system for a wellness startup. Logo, typography, colour palette and
                        brand guidelines.</p>
                    <div class="project-footer">
                        <div class="project-tags">
                            <span class="ptag">Figma</span>
                            <span class="ptag">Branding</span>
                        </div>
                        <a href="#" class="project-link">View →</a>
                    </div>
                </div>
            </div>

            <div class="project-card">
                <div class="project-thumb thumb-2">
                    <span>02</span>
                    <span class="project-year">2025</span>
                </div>
                <div class="project-body">
                    <div class="project-cat">Laravel</div>
                    <h3>Shelf — E-Commerce Platform</h3>
                    <p>Laravel + Vue storefront with a custom admin panel, inventory management and Stripe
                        integration.</p>
                    <div class="project-footer">
                        <div class="project-tags">
                            <span class="ptag">Laravel</span>
                            <span class="ptag">Vue</span>
                            <span class="ptag">Stripe</span>
                        </div>
                        <a href="#" class="project-link">View →</a>
                    </div>
                </div>
            </div>

            <div class="project-card">
                <div class="project-thumb thumb-3">
                    <span>03</span>
                    <span class="project-year">2024</span>
                </div>
                <div class="project-body">
                    <div class="project-cat">UI Design</div>
                    <h3>Metric — Analytics Dashboard</h3>
                    <p>Data-rich SaaS dashboard with real-time charts, role-based access and a dark-first design
                        system.</p>
                    <div class="project-footer">
                        <div class="project-tags">
                            <span class="ptag">UI Design</span>
                            <span class="ptag">Figma</span>
                        </div>
                        <a href="#" class="project-link">View →</a>
                    </div>
                </div>
            </div>

            <div class="project-card">
                <div class="project-thumb thumb-4">
                    <span>04</span>
                    <span class="project-year">2024</span>
                </div>
                <div class="project-body">
                    <div class="project-cat">Laravel</div>
                    <h3>Draft — Publishing Platform</h3>
                    <p>Minimal blogging tool built with Laravel Blade, Alpine.js and a markdown-first editor.</p>
                    <div class="project-footer">
                        <div class="project-tags">
                            <span class="ptag">Blade</span>
                            <span class="ptag">Alpine</span>
                        </div>
                        <a href="#" class="project-link">View →</a>
                    </div>
                </div>
            </div>

        </div>
    </main>
@endsection;
