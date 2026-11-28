@extends('layouts.app')

@section('title', 'Masquevault Characters')
@section('meta_description', 'Princess meets, hero greetings, and themed walk-ons with costume vault IDs — Orlando hosts book entertainers who know the heat plan and photo queue.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Masquevault<br>Characters</h1>
        <p>Princess meets, hero greetings, and themed walk-ons with costume vault IDs — Orlando hosts book entertainers who know the heat plan and photo queue.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a character visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View appearance packages</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Masquevault books princess parties, hero meet-and-greets, themed walk-ons, grand-opening appearances, and dual-character packages across Central Florida.</p>
        <div class="grid-3">
            @foreach([
                ['princess-party','Princess Parties','Story time with vault-tagged looks.','https://images.unsplash.com/photo-1504196606672-aef5c9cefc92?auto=format&fit=crop&w=1600&q=80'],
                ['hero-meet','Hero Meet & Greets','High-energy greetings with heat plans.','https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=1600&q=80'],
                ['dual-package','Dual Packages','Two characters, one booking.','https://images.unsplash.com/photo-1533174072545-7a4b6ad7a6c3?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Central Florida hosts choose Masquevault</h2>
        <p class="lede">Costume chaos ends when vault tags, call times, and handler notes share one booking record.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Vault-tagged costumes</h3>
                <p>Every look has a tag, cleaning status, and handler note.</p>
            </div>
            <div class="panel">
                <h3>Heat-aware schedules</h3>
                <p>Breaks and shade stops are written before Florida midday calls.</p>
            </div>
            <div class="panel">
                <h3>ERP-run appearances</h3>
                <p>Deposits, travel buffers, and invoices stay visible.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Masquevault ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>28</strong> Weekend holds</div>
                    <div class="metric"><strong>$91k</strong> Pipeline</div>
                    <div class="metric"><strong>52</strong> Vault looks</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
