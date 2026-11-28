@extends('layouts.app')

@section('title', 'Brickember Pizza')
@section('meta_description', 'Brooklyn pies and slices with dough proofing, oven turns, and catering sheets in one ops stack — not a napkin tally by the peeler.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Brickember<br>Pizza</h1>
        <p>Brooklyn pies and slices with dough proofing, oven turns, and catering sheets in one ops stack — not a napkin tally by the peeler.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Order a catering sheet</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See pie menus</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Brickember serves whole pies, slice windows, Sicilian sheets, catering party trays, lunch specials, and gluten-conscious crust options across north Brooklyn.</p>
        <div class="grid-3">
            @foreach([
                ['whole-pies','Whole Pies','Queued against peel capacity.','https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&w=1600&q=80'],
                ['catering-trays','Catering Party Trays','Cut sheets with delivery windows.','https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=1600&q=80'],
                ['sicilian-sheets','Sicilian Sheets','Thick squares for share tables.','https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Brooklyn calls Brickember</h2>
        <p class="lede">A Bedford Ave shop that publishes dough counts and delivery zones before the dinner rush — so catering is not a surprise.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Dough math</h3>
                <p>Proofing batches and peel capacity sit on a schedule.</p>
            </div>
            <div class="panel">
                <h3>Delivery zones</h3>
                <p>Routes and cutoffs are written — not shouted across the counter.</p>
            </div>
            <div class="panel">
                <h3>ERP-run oven</h3>
                <p>Inventory, invoices, and catering jobs share one Filament record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Brickember ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>196</strong> Pies today</div>
                    <div class="metric"><strong>$63k</strong> Catering pipeline</div>
                    <div class="metric"><strong>18</strong> Deliveries out</div>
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
