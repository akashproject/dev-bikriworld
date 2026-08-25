<x-guest-layout>

{{-- About Us page styles --}}
@push('styles')
    <link href="{{ url('assets/frontend/css/about-us.css') }}" rel="stylesheet">
@endpush

<div class="bw-about">

    {{-- Breadcrumb --}}
    <div class="bw-breadcrumb">
        <div class="container">
            <a href="/">Home</a>
            <span>&rsaquo;</span>
            <span>About Us</span>
        </div>
    </div>

    {{-- HERO --}}
    <section class="bw-hero">
        <div class="container" style="position:relative;z-index:1;">
            <div class="bw-hero-eyebrow">Our Story</div>
            <h1>India's Smartest<br><em>Buy &amp; Sell Marketplace</em></h1>
            <p class="bw-hero-sub">
                Bikriworld was built with one belief — that every product deserves a second life, and every person deserves a fair deal. No middlemen. No guesswork. Just simple, honest commerce.
            </p>
            <div class="bw-hero-actions">
                <a href="/sell" class="bw-btn-white">Start Selling Now</a>
                <a href="#our-story" class="bw-btn-outline">Read Our Story</a>
            </div>
        </div>
    </section>

    {{-- STATS BAR --}}
    <div class="container" style="padding-bottom: 60px;">
        <div class="bw-stats-bar">
            <div class="bw-stats-grid">
                <div class="bw-stat-item">
                    <div class="bw-stat-num">500K+</div>
                    <div class="bw-stat-label">Happy Users</div>
                </div>
                <div class="bw-stat-item">
                    <div class="bw-stat-num">1.2M</div>
                    <div class="bw-stat-label">Deals Completed</div>
                </div>
                <div class="bw-stat-item">
                    <div class="bw-stat-num">100+</div>
                    <div class="bw-stat-label">Cities Served</div>
                </div>
                <div class="bw-stat-item">
                    <div class="bw-stat-num">4.8 &#9733;</div>
                    <div class="bw-stat-label">App Rating</div>
                </div>
            </div>
        </div>
    </div>

    {{-- OUR STORY --}}
    <section class="bw-section" id="our-story">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="bw-story-img">
                        <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=900&q=80" alt="Bikriworld marketplace community" loading="lazy" />
                        <div class="bw-story-badge">
                            <div class="bw-story-badge-icon">&#128640;</div>
                            <div class="bw-story-badge-text">
                                <strong>Founded in 2022</strong>
                                <span>Changing the way India trades</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="bw-pill">Who We Are</div>
                    <h2 class="bw-section-title">We Started Small.<br>We Grew With You.</h2>
                    <div class="bw-story-content">
                        <p>Bikriworld started in a small office with a big problem in mind: <strong>why is buying and selling second-hand goods in India still so painful?</strong> Fake listings, no price transparency, zero buyer protection — we saw it all, and we decided to fix it.</p>
                        <p>We built a platform from the ground up that puts real people first. Every listing is verified. Every price is fair. Every transaction is protected. Today, over half a million users across 100+ cities trust Bikriworld for their everyday commerce needs.</p>
                        <ul class="bw-story-list">
                            <li><span class="bw-check-icon"><svg width="14" height="14" fill="white" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg></span>Verified seller profiles with trust scores</li>
                            <li><span class="bw-check-icon"><svg width="14" height="14" fill="white" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg></span>AI-powered price recommendations for fair value every time</li>
                            <li><span class="bw-check-icon"><svg width="14" height="14" fill="white" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg></span>Secure in-app messaging — your phone stays private</li>
                            <li><span class="bw-check-icon"><svg width="14" height="14" fill="white" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg></span>Free home pickup available for select categories</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- MISSION QUOTE --}}
    <div class="bw-mission">
        <div class="container">
            <blockquote>"Our mission is simple — make commerce human again. Give every buyer confidence, and every seller the price they deserve."</blockquote>
            <cite>— Akash, Founder &amp; CEO, Bikriworld</cite>
        </div>
    </div>

    {{-- HOW IT WORKS --}}
    <section class="bw-section bw-section-alt">
        <div class="container">
            <div class="text-center">
                <div class="bw-pill">Simplicity First</div>
                <h2 class="bw-section-title">How Bikriworld Works</h2>
                <p class="bw-section-sub mx-auto" style="max-width: 520px; text-align:center;">We stripped the complexity out of buying and selling. Here's how to get started in three steps.</p>
            </div>
            <div class="bw-steps">
                <div class="bw-step">
                    <div class="bw-step-icon">
                        <svg width="32" height="32" fill="none" stroke="#14b580" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><path stroke-linecap="round" d="M12 8v8M8 12h8"/></svg>
                    </div>
                    <div class="bw-step-num">01</div>
                    <h4>List Your Item</h4>
                    <p>Take a few photos, write a short description, and set your price. Our AI suggests the best price based on live market data. Done in under 3 minutes.</p>
                </div>
                <div class="bw-step">
                    <div class="bw-step-icon">
                        <svg width="32" height="32" fill="none" stroke="#14b580" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    </div>
                    <div class="bw-step-num">02</div>
                    <h4>Connect with Buyers</h4>
                    <p>Interested buyers reach out through our secure in-app chat. Your phone number stays private until you choose to share it. No spam, no pressure.</p>
                </div>
                <div class="bw-step">
                    <div class="bw-step-icon">
                        <svg width="32" height="32" fill="none" stroke="#14b580" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div class="bw-step-num">03</div>
                    <h4>Close the Deal</h4>
                    <p>Meet locally or opt for assisted delivery. Get paid instantly. Rate each other. The whole experience is built to feel trustworthy from hello to handshake.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CORE VALUES --}}
    <section class="bw-section">
        <div class="container">
            <div class="text-center">
                <div class="bw-pill">What Drives Us</div>
                <h2 class="bw-section-title">Our Core Values</h2>
                <p class="bw-section-sub mx-auto" style="max-width: 500px; text-align:center;">Everything we build and every decision we make flows from these principles.</p>
            </div>
            <div class="bw-values-grid">
                <div class="bw-value-card">
                    <div class="bw-value-icon">
                        <svg width="28" height="28" fill="none" stroke="#14b580" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h4>Trust Above Everything</h4>
                    <p>We verify every account, monitor every listing, and shield every transaction. Trust is not a feature — it's our foundation. Without it, we're nothing.</p>
                </div>
                <div class="bw-value-card">
                    <div class="bw-value-icon">
                        <svg width="28" height="28" fill="none" stroke="#14b580" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <h4>People Over Profit</h4>
                    <p>We measure success not in revenue metrics but in how many people we helped get a fair deal today. Community comes first, always.</p>
                </div>
                <div class="bw-value-card">
                    <div class="bw-value-icon">
                        <svg width="28" height="28" fill="none" stroke="#14b580" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h4>Relentless Simplicity</h4>
                    <p>If it isn't effortless, we redesign it. Every feature is tested against one standard: can a first-time user understand this in under 30 seconds?</p>
                </div>
                <div class="bw-value-card">
                    <div class="bw-value-icon">
                        <svg width="28" height="28" fill="none" stroke="#14b580" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h4>Sustainability Matters</h4>
                    <p>Every item resold is one less item in a landfill. We're proudly a circular-economy business, and we wear that badge with honour.</p>
                </div>
                <div class="bw-value-card">
                    <div class="bw-value-icon">
                        <svg width="28" height="28" fill="none" stroke="#14b580" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                    </div>
                    <h4>Innovation Daily</h4>
                    <p>We ship new features every sprint. Our engineers, designers, and support team work in harmony to make the product better than yesterday.</p>
                </div>
                <div class="bw-value-card">
                    <div class="bw-value-icon">
                        <svg width="28" height="28" fill="none" stroke="#14b580" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </div>
                    <h4>Made with Love</h4>
                    <p>Every support ticket is read by a real human. Every piece of feedback shapes our roadmap. Bikriworld isn't just a product — it's a passion.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- TEAM --}}
    <section class="bw-section bw-section-alt">
        <div class="container">
            <div class="text-center">
                <div class="bw-pill">The People</div>
                <h2 class="bw-section-title">Meet the Team</h2>
                <p class="bw-section-sub mx-auto" style="max-width: 480px; text-align:center;">A small but mighty crew of builders, designers, and dreamers on a mission to change how India trades.</p>
            </div>
            <div class="bw-team-grid">
                <div class="bw-team-card">
                    <div class="bw-team-avatar">
                        <img src="https://ui-avatars.com/api/?name=Akash+Sharma&background=14b580&color=fff&size=220" alt="Akash Sharma - Founder">
                    </div>
                    <h5>Akash Sharma</h5>
                    <span>Founder &amp; CEO</span>
                </div>
                <div class="bw-team-card">
                    <div class="bw-team-avatar">
                        <img src="https://ui-avatars.com/api/?name=Priya+Mehta&background=0f9669&color=fff&size=220" alt="Priya Mehta - CTO">
                    </div>
                    <h5>Priya Mehta</h5>
                    <span>Chief Technology Officer</span>
                </div>
                <div class="bw-team-card">
                    <div class="bw-team-avatar">
                        <img src="https://ui-avatars.com/api/?name=Rahul+Verma&background=1cc994&color=fff&size=220" alt="Rahul Verma - Design">
                    </div>
                    <h5>Rahul Verma</h5>
                    <span>Head of Product Design</span>
                </div>
                <div class="bw-team-card">
                    <div class="bw-team-avatar">
                        <img src="https://ui-avatars.com/api/?name=Sneha+Joshi&background=0aa875&color=fff&size=220" alt="Sneha Joshi - Operations">
                    </div>
                    <h5>Sneha Joshi</h5>
                    <span>VP of Operations</span>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <div class="bw-cta">
        <div class="container">
            <h2>Join Half a Million Smart Traders</h2>
            <p>Whether you're clearing out your home or hunting for a deal — Bikriworld is where smart buyers and sellers meet. Start today, it's completely free.</p>
            <div class="bw-cta-btns">
                <a href="/register" class="bw-cta-btn-primary">Create Free Account</a>
                <a href="/sell" class="bw-cta-btn-secondary">List an Item</a>
            </div>
        </div>
    </div>

</div>

</x-guest-layout>