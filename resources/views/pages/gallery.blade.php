@extends('layouts.master')
@section('title', 'gallery Page Title')
@section('styles')
    <link href="{{ asset('styles/gallery.css') }}" rel="stylesheet" />
@endsection;
@section('main')
    <main>
        <p class="eyebrow">Visual</p>
        <h1>Gallery</h1>
        <p class="page-sub">Screenshots, mockups and design explorations.</p>

        <div class="filters">
            <button class="filter-btn active">All</button>
            <button class="filter-btn">UI Shots</button>
            <button class="filter-btn">Photography</button>
            <button class="filter-btn">Sketches</button>
        </div>

        <div class="gallery">

            <div class="gallery-item gi-tall">
                <div class="g-bg g1">I</div>
                <div class="g-overlay">
                    <div class="g-cat">UI Shots</div>
                    <div class="g-title">Dashboard Concept</div>
                    <div class="g-year">2025</div>
                </div>
            </div>

            <div class="gallery-item">
                <div class="g-bg g2">II</div>
                <div class="g-overlay">
                    <div class="g-cat">Photography</div>
                    <div class="g-title">Old Town, Tbilisi</div>
                    <div class="g-year">2025</div>
                </div>
            </div>

            <div class="gallery-item">
                <div class="g-bg g3">III</div>
                <div class="g-overlay">
                    <div class="g-cat">UI Shots</div>
                    <div class="g-title">Mobile Onboarding</div>
                    <div class="g-year">2025</div>
                </div>
            </div>

            <div class="gallery-item gi-wide">
                <div class="g-bg g4">IV</div>
                <div class="g-overlay">
                    <div class="g-cat">Sketches</div>
                    <div class="g-title">Wireframe Study — Navigation Patterns</div>
                    <div class="g-year">2024</div>
                </div>
            </div>

            <div class="gallery-item">
                <div class="g-bg g5">V</div>
                <div class="g-overlay">
                    <div class="g-cat">Photography</div>
                    <div class="g-title">Narikala Fortress</div>
                    <div class="g-year">2024</div>
                </div>
            </div>

            <div class="gallery-item">
                <div class="g-bg g6">VI</div>
                <div class="g-overlay">
                    <div class="g-cat">UI Shots</div>
                    <div class="g-title">Form Component Set</div>
                    <div class="g-year">2026</div>
                </div>
            </div>

            <div class="gallery-item">
                <div class="g-bg g7">VII</div>
                <div class="g-overlay">
                    <div class="g-cat">Sketches</div>
                    <div class="g-title">Layout Explorations</div>
                    <div class="g-year">2024</div>
                </div>
            </div>

        </div>
    </main>
@endsection;
