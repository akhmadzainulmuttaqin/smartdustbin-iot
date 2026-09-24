@extends('layouts.app')
@section('title', 'SmartDustbin — Cleaner spaces, smarter management')
@section('content')
<div class="landing-page">
    <section class="landing-hero page-width">
        <div class="hero-copy">
            <span class="eyebrow"><span class="status-light"></span> IoT WASTE MANAGEMENT</span>
            <h1>Cleaner spaces.<br><em>Smarter</em> waste management.</h1>
            <p>Check bin fill levels, assign tasks and track collections in one place.</p>
            <div class="hero-actions"><a class="action-primary" href="{{ auth()->check() ? route('home') : route('register') }}">{{ auth()->check() ? 'Open dashboard' : 'Get started' }} <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a><a class="action-secondary" href="#cara-kerja">See how it works <i class="bi bi-arrow-down" aria-hidden="true"></i></a></div>
            <div class="hero-notes"><span><i class="bi bi-check-circle" aria-hidden="true"></i> Sensor monitoring</span><span><i class="bi bi-check-circle" aria-hidden="true"></i> Role-based access</span></div>
        </div>
        <div class="hero-visual">
            <div class="visual-caption"><span class="status-light"></span> SMART SPACES. BETTER LIVING.</div>
            <img class="hero-photo" src="{{ asset('images/mall-hero.jpg') }}" alt="Shopping mall interior with clean, well-maintained shared spaces" fetchpriority="high">
            <div class="visual-shade"></div>
            <div class="sensor-preview"><div class="preview-heading"><span class="preview-icon"><i class="bi bi-broadcast" aria-hidden="true"></i></span><div><strong>Capacity monitoring</strong><small>Sample sensor reading</small></div><span class="sample-badge">DEMO</span></div><div class="preview-reading"><span>Bin A · Ground floor</span><strong>64<small>%</small></strong></div><div class="capacity-track"><span></span></div><div class="preview-footer"><span><span class="status-light"></span> Moderate fill level</span><i class="bi bi-arrow-up-right" aria-hidden="true"></i></div></div>
            <div class="visual-bottom">Better care for every space.<span>01 / SMART ENVIRONMENT</span></div>
        </div>
    </section>
    <div class="capability-strip"><div class="page-width"><span>BUILT FOR DAILY OPERATIONS</span><strong><i class="bi bi-buildings" aria-hidden="true"></i> Site management</strong><strong><i class="bi bi-cpu" aria-hidden="true"></i> IoT sensors</strong><strong><i class="bi bi-people" aria-hidden="true"></i> Cleaning teams</strong><strong><i class="bi bi-bar-chart" aria-hidden="true"></i> Waste analytics</strong></div></div>
    <section id="ciri" class="page-width landing-section">
        <div class="section-heading"><div><span class="eyebrow">ONE SYSTEM, BETTER ORGANIZED</span><h2>Everything your<br>team needs.</h2></div><p>See bin readings, assigned tasks and completed collections.</p></div>
        <div class="feature-grid">
            @foreach([
                ['broadcast-pin', '01', 'Know the status of every bin', 'Check fill levels and device status by location to identify bins that need attention.'],
                ['clipboard-check', '02', 'Coordinate your team', 'Assign work to staff and track task progress to keep collections organized.'],
                ['bar-chart-line', '03', 'Understand your waste patterns', 'Use analytics, reports and collection history to plan your next steps.']
            ] as [$icon, $number, $title, $description])
                <article class="feature-card"><div class="feature-top"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i><span>{{ $number }}</span></div><h3>{{ $title }}</h3><p>{{ $description }}</p></article>
            @endforeach
        </div>
    </section>
    <section id="cara-kerja" class="workflow-section"><div class="page-width workflow-grid"><div><span class="eyebrow">FROM DATA TO ACTION</span><h2>A clear workflow.<br>Every day.</h2><p>Help your team see what needs cleaning and what is already done.</p><a class="text-action" href="{{ route('login') }}">Open your workspace <i class="bi bi-arrow-right" aria-hidden="true"></i></a></div><ol class="workflow-steps"><li><span>01</span><div><h3>Register & set up your workspace</h3><p>Choose your role, create an account and complete the setup steps.</p></div></li><li><span>02</span><div><h3>Monitor & assign tasks</h3><p>Manage devices and locations, then assign tasks to your team.</p></div></li><li><span>03</span><div><h3>Record & improve</h3><p>Staff update tasks and report issues while managers review the results.</p></div></li></ol></div></section>
    <section id="soalan" class="page-width landing-section faq-section"><div><span class="eyebrow">COMMON QUESTIONS</span><h2>Before you get started.</h2></div><div class="faq-list"><details><summary>Who can use this system?</summary><p>Company administrators manage devices, locations and tasks. Staff view their assignments, record completed work and report device issues.</p></details><details><summary>Do new accounts require approval?</summary><p>Yes. Accounts must complete the relevant setup or approval process before accessing the workspace.</p></details><details><summary>Are the sample readings on this page real data?</summary><p>No. DEMO readings are examples. Log in to see your company’s device data.</p></details></div></section>
    <section class="page-width"><div class="landing-cta"><div><span class="eyebrow">SMALL STEPS, MEANINGFUL CHANGE</span><h2>Better spaces<br>start here.</h2></div><a class="action-primary" href="{{ auth()->check() ? route('home') : route('register') }}">{{ auth()->check() ? 'Open dashboard' : 'Create account' }} <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a></div></section>
    <footer class="landing-footer page-width"><a class="brand-wordmark" href="{{ route('landing') }}"><i class="bi bi-recycle" aria-hidden="true"></i> SmartDustbin<span>IoT</span></a><p>&copy; {{ date('Y') }} SmartDustbin. For a cleaner environment.</p><a href="#main-content">Back to top <i class="bi bi-arrow-up" aria-hidden="true"></i></a></footer>
</div>
@endsection
