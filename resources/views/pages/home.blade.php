@extends('layouts.app')

@section('title', 'Twinbrook Junior College')
@section('meta_description', 'Twinbrook links two-year admissions, liberal arts and sciences blocks, CSU/UC transfer coaching, athletics eligibility, counseling desks, and summer bridge intensives on one ERP — so degree audits, roster holds, and coach notes stop living in separate spreadsheets.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Twinbrook<br>Junior College</h1>
        <p>Twinbrook links two-year admissions, liberal arts and sciences blocks, CSU/UC transfer coaching, athletics eligibility, counseling desks, and summer bridge intensives on one ERP — so degree audits, roster holds, and coach notes stop living in separate spreadsheets.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a transfer planning session</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse junior college pathways</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Twinbrook offers two-year admissions, liberal arts and sciences programs, CSU and UC transfer preparation, athletics and student life, counseling and wellness desks, and summer bridge intensives across Sacramento, Elk Grove, Roseville, Folsom & the Capital Region.</p>
        <div class="grid-3">
            @foreach([
                ['two-year-admissions','Two-Year Admissions','Orientation routing with transfer sightlines.','https://images.unsplash.com/photo-1434030214721-072634204663?auto=format&fit=crop&w=1600&q=80'],
                ['transfer-preparation','Transfer Preparation','CSU/UC milestone maps coaches share.','https://images.unsplash.com/photo-1524174226616-22c86f2dfbd6?auto=format&fit=crop&w=1600&q=80'],
                ['counseling-wellness','Counseling & Wellness','Counseling desks with athletics context.','https://images.unsplash.com/photo-1541332197863-1bdb4c7e7a02?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Capital Region students choose Twinbrook</h2>
        <p class="lede">A junior college that treats admissions, two-year programs, transfer prep, athletics, counseling, and bridge intensives as one student record — not six hallway flyers.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Two-year admissions with transfer sightlines</h3>
                <p>Advising packets show target universities before the first term schedule locks.</p>
            </div>
            <div class="panel">
                <h3>Programs tied to transfer audits</h3>
                <p>Faculty and transfer coaches share the same milestone map registrars use.</p>
            </div>
            <div class="panel">
                <h3>Counseling tied to athletics eligibility</h3>
                <p>Wellness referrals and roster compliance reference one ERP timeline.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Twinbrook ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>4,260</strong> Enrolled students</div>
                    <div class="metric"><strong>$6.1M</strong> Tuition pipeline</div>
                    <div class="metric"><strong>310</strong> Transfer plans active</div>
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
