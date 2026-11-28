@extends('layouts.app')

@section('title', 'Bitforge Tool Co')
@section('meta_description', 'Portland tool rental with saws, drills, and specialty kits — checkout photos, due dates, and invoices on one counter ERP.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Bitforge<br>Tool Co</h1>
        <p>Portland tool rental with saws, drills, and specialty kits — checkout photos, due dates, and invoices on one counter ERP.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Reserve tools</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See rental packages</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Bitforge rents power saws, drills, specialty demo tools, flooring kits, landscaping gear, and weekend DIY packages across Portland’s inner eastside.</p>
        <div class="grid-3">
            @foreach([
                ['power-tool-rental','Power Tool Rental','Saws and drills with counted batteries.','https://images.unsplash.com/photo-1572981779307-38b8cabb2407?auto=format&fit=crop&w=1600&q=80'],
                ['weekend-diy-package','Weekend DIY Package','Friday to Monday project bundles.','https://images.unsplash.com/photo-1504148455328-c376907d081c?auto=format&fit=crop&w=1600&q=80'],
                ['specialty-tool-rental','Specialty Tool Rental','Demo and tile tools by the day.','https://images.unsplash.com/photo-1530124566582-a618bc2615dc?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland rents Bitforge</h2>
        <p class="lede">A tool counter that treats blade kits, battery packs, and due times as one board — not a verbal promise at pickup.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Checkout photos every time</h3>
                <p>Condition notes protect you and the shop.</p>
            </div>
            <div class="panel">
                <h3>Kits that stay complete</h3>
                <p>Blades, bits, and batteries leave as a counted set.</p>
            </div>
            <div class="panel">
                <h3>ERP due board</h3>
                <p>Overdues, repairs, and holds share one view.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Bitforge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>540</strong> SKUs live</div>
                    <div class="metric"><strong>$31k</strong> Week rentals</div>
                    <div class="metric"><strong>48</strong> Pickups today</div>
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
