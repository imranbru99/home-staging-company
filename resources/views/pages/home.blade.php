@extends('layouts.app')

@section('title', 'Showframe Staging')
@section('meta_description', 'Nashville home staging with room plans, furniture inventory pulls, install crews, and de-stage windows — so listing day is production-ready.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Showframe<br>Staging</h1>
        <p>Nashville home staging with room plans, furniture inventory pulls, install crews, and de-stage windows — so listing day is production-ready.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a staging consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse staging services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Showframe delivers vacant staging, occupied edit staging, design consults, furniture rental packages, install day crews, and de-stage pickups across metro Nashville.</p>
        <div class="grid-3">
            @foreach([
                ['vacant-full-stage','Vacant Full Stage','Room plans and photo-ready installs.','https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=1600&q=80'],
                ['occupied-edit-stage','Occupied Edit','Keep/remove lists for live-in sellers.','https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1600&q=80'],
                ['de-stage-pickup','De-Stage Pickup','Inventory reconciled at listing end.','https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Nashville listings use Showframe</h2>
        <p class="lede">Stagers who publish room plans, SKU pulls, and install windows — tracked so agents know when photos can book.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Room plans first</h3>
                <p>Design tickets lock layouts before the truck rolls.</p>
            </div>
            <div class="panel">
                <h3>Inventory that matches</h3>
                <p>Furniture SKUs pull from stock so installs are not improvisation.</p>
            </div>
            <div class="panel">
                <h3>De-stage on calendar</h3>
                <p>End dates trigger pickup so rentals do not linger unpaid.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Showframe ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>16</strong> Homes staged</div>
                    <div class="metric"><strong>$48k</strong> Active rentals</div>
                    <div class="metric"><strong>9</strong> Installs/mo</div>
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
