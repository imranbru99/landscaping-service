@extends('layouts.app')

@section('title', 'Terraline Landscapes')
@section('meta_description', 'Design-build planting, hardscape, and seasonal care for Portland yards — rain-smart beds, clean edges, and ERP-tracked crews from sketch to first mow.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Terraline<br>Landscapes</h1>
        <p>Design-build planting, hardscape, and seasonal care for Portland yards — rain-smart beds, clean edges, and ERP-tracked crews from sketch to first mow.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a landscape consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View landscape services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Terraline provides landscape design consults, planting installs, hardscape builds, irrigation tweaks, seasonal maintenance, and drainage corrections across metro Portland.</p>
        <div class="grid-3">
            @foreach([
                ['landscape-design-consult','Landscape Design Consult','Rain-smart layouts matched to soil and sun.','https://images.unsplash.com/photo-1558904541-efa843a96f01?auto=format&fit=crop&w=1600&q=80'],
                ['planting-install','Planting Install','Beds and trees with PNW-aware soil prep.','https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1600&q=80'],
                ['hardscape-build','Hardscape Build','Patios and paths with durable base work.','https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland yards pick Terraline</h2>
        <p class="lede">Crews who plan drainage and native-friendly planting for PNW rain — not California plant lists pasted onto clay.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Rain-smart design</h3>
                <p>Beds and grades planned so winter rain leaves the patio, not the basement.</p>
            </div>
            <div class="panel">
                <h3>Hardscape that lasts</h3>
                <p>Patios and paths built with base work that survives freeze-thaw.</p>
            </div>
            <div class="panel">
                <h3>ERP-run seasons</h3>
                <p>Maintenance visits, plant material, and invoices stay on one client record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Terraline ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>26</strong> Active sites</div>
                    <div class="metric"><strong>$118k</strong> Pipeline</div>
                    <div class="metric"><strong>85</strong> Plant lots</div>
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
