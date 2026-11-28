@extends('layouts.app')

@section('title', 'Northspan Pain Clinic')
@section('meta_description', 'Function-first pain plans for Twin Cities adults — injections, PT coordination, and follow-ups measured against goals you can name.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Northspan<br>Pain Clinic</h1>
        <p>Function-first pain plans for Twin Cities adults — injections, PT coordination, and follow-ups measured against goals you can name.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a pain consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View pain services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Northspan offers pain consults, image-guided injections, nerve blocks, radiofrequency pathways, PT coordination, and medication stewardship plans across the Twin Cities.</p>
        <div class="grid-3">
            @foreach([
                ['pain-consult','Pain Consult','Function goals before procedures.','https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80'],
                ['image-guided-injection','Image-Guided Injection','Procedure days with clear recovery notes.','https://images.unsplash.com/photo-1559757175-5700dde675bc?auto=format&fit=crop&w=1600&q=80'],
                ['pt-coordination','PT Coordination','Shared metrics with rehab partners.','https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Twin Cities patients choose Northspan</h2>
        <p class="lede">Multimodal care with clear procedure days and rehab handoffs — not a waiting room that only counts refills.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Function goals first</h3>
                <p>We document walk distance, sleep, and work tasks before escalating procedures.</p>
            </div>
            <div class="panel">
                <h3>Procedure day rhythm</h3>
                <p>Tue/Thu blocks keep imaging, consent, and recovery notes on one timeline.</p>
            </div>
            <div class="panel">
                <h3>ERP-run inventory</h3>
                <p>Injectables and procedure kits track with invoices for transparent care costs.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Northspan ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>29</strong> Active plans</div>
                    <div class="metric"><strong>$205k</strong> Pipeline</div>
                    <div class="metric"><strong>18</strong> Proc slots</div>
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
