@extends('layouts.master')
@section('title', 'contact Page Title')

@section('styles')
    <link href="{{ asset('styles/contact.css') }}" rel="stylesheet" />
@endsection;

@section('main')
    <main>
        <p class="eyebrow">Say hello</p>
        <h1>Get in Touch</h1>
        <p class="page-sub">Have a project idea or want to collaborate? I respond within 24 hours.</p>

        <div class="contact-layout">

            <!-- Form -->
            <form action="#" method="POST">

                <div class="form-row">
                    <div class="field">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" placeholder="John Doe">
                    </div>
                    <div class="field">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="john@example.com">
                    </div>
                </div>

                <div class="field">
                    <label for="subject">Subject</label>
                    <input type="text" id="subject" name="subject" placeholder="Project inquiry…">
                </div>

                <div class="field">
                    <label for="budget">Budget Range</label>
                    <select id="budget" name="budget">
                        <option value="" disabled selected>Select a range…</option>
                        <option>Under $1,000</option>
                        <option>$1,000 – $5,000</option>
                        <option>$5,000 – $10,000</option>
                        <option>$10,000+</option>
                    </select>
                </div>

                <div class="field">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" placeholder="Tell me about your project, timeline and goals…"></textarea>
                </div>

                <button type="submit" class="btn-send">Send Message →</button>

            </form>

            <!-- Info panel -->
            <div class="info-panel">

                <div class="info-item">
                    <div class="info-label">Status</div>
                    <div class="info-value">
                        <span class="status-dot"></span>Available for work
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Email</div>
                    <div class="info-value">
                        <a href="mailto:hello@alexmoreau.dev">hello@alexmoreau.dev</a>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Location</div>
                    <div class="info-value">Tbilisi, Georgia (GMT+4)</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Response Time</div>
                    <div class="info-value">Within 24 hours</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Preferred Projects</div>
                    <div class="info-value">Laravel apps, UI design, consulting</div>
                </div>

            </div>

        </div>
    </main>
@endsection;
