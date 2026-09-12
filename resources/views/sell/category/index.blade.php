<x-guest-layout>
  <!-- Breadcrumb -->
  <div class="section-box">
    <div class="breadcrumbs-div">
      <div class="container">
        <ul class="breadcrumb">
          <li><a class="font-xs color-gray-1000" href="{{ route('website') }}">Home</a></li>
          <li><a class="font-xs color-gray-500" href="{{ route('selling-category') }}">Sell Used Devices</a></li>
          <li><span class="font-xs color-gray-500">Sell Old {{ $contentMain->name }}s</span></li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Category Switcher Pill Bar (Cashify-Inspired) -->
  @php
    $allCategories = function_exists('getCategories') ? getCategories() : [];
  @endphp
  @if(count($allCategories) > 1)
  <div class="section-box mt-10">
    <div class="container">
      <div class="bw-cat-switcher-wrapper">
        <div class="bw-cat-switcher">
          @foreach($allCategories as $cat)
            <a href="{{ route('sell-category-detail', $cat->slug) }}" 
               class="bw-cat-pill {{ $cat->slug == $contentMain->slug ? 'active' : '' }}">
              <span>{{ $cat->name }}</span>
            </a>
          @endforeach
        </div>
      </div>
    </div>
  </div>
  @endif

  <!-- Hero Section: Header & Live Search -->
  <section class="section-box pt-20 pb-20">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-8 col-md-12">
          <h2 class="color-brand-3 mb-10 font-3xl-bold">Sell Old {{ $contentMain->name }} </h2>
            <p class="font-md color-gray-500 mb-20">Select your brand or choose directly from popular top selling devices to get an instant valuation with free doorstep pickup.</p>
          
          <!-- Live Brand Search Box -->
          <div class="bw-cat-search-box">
            <span class="search-icon">
              <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8"/>
                <line x1="21" y1="21" x2="16.65" y2="16.65"/>
              </svg>
            </span>
            <input type="text" id="bwBrandSearchInput" placeholder="Search your {{ strtolower($contentMain->name) }} brand (e.g. Apple, Samsung...)" autocomplete="off">
          </div>

          <!-- Trust Badges Bar -->
          <div class="bw-cat-trust-bar">
            <div class="bw-trust-pill">
              <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
              <span>Maximum Value</span>
            </div>
            <div class="bw-trust-pill">
              <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
              <span>Safe &amp; Hassle-Free</span>
            </div>
            <div class="bw-trust-pill">
              <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13" rx="1"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
              <span>Free Doorstep Pickup</span>
            </div>
          </div>

        </div>
        <div class="col-lg-4 d-none d-lg-block text-end">
          <img src="{{ url('assets/frontend/images/page/homepage1/banner.png') }}" alt="Sell Old {{ $contentMain->name }}" style="max-height: 180px; object-fit: contain;">
        </div>
      </div>
    </div>
  </section>

  @if(count($brands) > 0 )
  <!-- Brand Grid Section -->
  <section class="section-box pt-20 pb-30">
    <div class="container">
      <div class="head-main border-bottom pb-15 mb-20 d-flex justify-content-between align-items-center">
        <div>
          <h4 class="color-brand-3 mb-0">Select Brand</h4>
          <p class="font-xs color-gray-500 mb-0">Choose your brand to see available models</p>
        </div>
        <span class="badge bg-light text-dark font-xs px-3 py-2 rounded-pill" id="bwBrandCountBadge">{{ count($brands) }} Brands</span>
      </div>

      <!-- Brand Grid -->
      <div class="brand-grid-container" id="bwBrandGridContainer">
        @foreach($brands as $brand)
        <div class="brand-grids" data-brand-name="{{ strtolower($brand->name) }}">
          <a href="{{ route('devices', $brand->slug) }}"> 
            <div class="brand-img-wrap">
              <img src="{{ ($brand->featured_image != null) ? url($brand->featured_image) : 'https://dummyimage.com/150x150?text='.urlencode($brand->name) }}" alt="{{ $brand->name }}" loading="lazy">
            </div>
            <div class="title-content text-center">
              <h3>{{ $brand->name }}</h3>
            </div>
          </a>
        </div>    
        @endforeach
        <div class="brand-grids" data-brand-name="more_brands">
          <a href="{{ route('sell-select-brands', $contentMain->slug) }}"> 
            <div class="title-content text-center">
              <h3>More {{ $contentMain->name }}s </h3>
            </div>
          </a>
        </div>  
      </div>

      <!-- No Brands Found Message (When Search has 0 results) -->
      <div id="bwNoBrandsFound" class="text-center py-5 d-none">
        <div style="font-size: 40px; margin-bottom: 10px;">🔍</div>
        <h5 class="color-brand-3 mb-5">No brands found</h5>
        <p class="font-sm color-gray-500 mb-15">We couldn't find any brand matching your search. Please check the spelling or browse from all brands.</p>
        <button type="button" class="btn btn-brand btn-small" id="bwResetBrandSearch">Clear Search</button>
      </div>

    </div>
  </section>
  @endif
  <!-- =========================================================
       TOP SELLING DEVICES SECTION (Random 20 Devices with "Sell Now" CTA)
       ========================================================= -->
  @php
    $deviceList = $topDevices ?? (\App\Models\Device::with('item')->where('status', '1')->inRandomOrder()->limit(20)->get());
  @endphp
  @if($deviceList && count($deviceList) > 0)
    <section class="section-box pt-30 pb-40 bg-gray-50">
      <div class="container">
        <div class="head-main border-bottom pb-15 mb-25 d-flex justify-content-between align-items-center">
          <div>
            <span class="badge bg-white text-success border px-3 py-1 rounded-pill font-xs font-bold mb-5">POPULAR BUYBACKS</span>
            <h3 class="color-brand-3 mb-0">Top Selling Devices</h3>
            <p class="font-sm color-gray-500 mb-0">Trending devices recently sold for highest cash value on Bikriworld</p>
          </div>
          <span class="badge bg-white text-dark border font-xs px-3 py-2 rounded-pill shadow-2xs">{{ count($deviceList) }} Hot Models</span>
        </div>

        <div class="list-products-5">
          @foreach($deviceList as $value)
            <div class="card-grid-style-3">
              <div class="card-grid-inner">
                <div class="image-box">
                  <a href="{{ route('device',$value->slug) }}">
                    <img src="{{ url($value->item->featured_image) }}" alt="{{ $value->title }}">
                  </a>
                </div>
                <a class="color-brand-3 font-sm-bold product-title" href="{{ route('device',$value->slug) }}">
                  {{ $value->title }}
                </a>
                <div class="price-info">
                  <strong class="font-lg-bold color-brand-3 price-main">₹{{ $value->max_price }}</strong>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  <!-- How Bikriworld Works (3 Steps) -->
  <section class="section-box pt-40 pb-50">
    <div class="container">
      <div class="text-center mb-35">
        <span class="badge bg-white text-primary border px-3 py-2 rounded-pill font-xs font-bold mb-10">SIMPLE 3-STEP PROCESS</span>
        <h3 class="color-brand-3">How Bikriworld Works</h3>
        <p class="font-md color-gray-500 mx-auto" style="max-width: 580px;">Sell your old {{ strtolower($contentMain->name) }} online from the comfort of your home in 3 easy steps.</p>
      </div>

      <div class="bw-steps-row">
        <!-- Step 1 -->
        <div class="bw-step-card">
          <div class="bw-step-num">01</div>
          <div class="bw-step-icon">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
              <rect x="2" y="3" width="20" height="14" rx="2" ry="2"/>
              <line x1="8" y1="21" x2="16" y2="21"/>
              <line x1="12" y1="17" x2="12" y2="21"/>
            </svg>
          </div>
          <h5>1. Check Price</h5>
          <p>Select your device and tell us about its current condition. Our automated pricing engine calculates the best market price for you instantly.</p>
        </div>

        <!-- Step 2 -->
        <div class="bw-step-card">
          <div class="bw-step-num">02</div>
          <div class="bw-step-icon">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
              <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
              <line x1="16" y1="2" x2="16" y2="6"/>
              <line x1="8" y1="2" x2="8" y2="6"/>
              <line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
          </div>
          <h5>2. Schedule Free Pickup</h5>
          <p>Book a free doorstep pickup from your home or work at a date and time slot that best suits your daily schedule.</p>
        </div>

        <!-- Step 3 -->
        <div class="bw-step-card">
          <div class="bw-step-num">03</div>
          <div class="bw-step-icon">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
              <line x1="12" y1="1" x2="12" y2="23"/>
              <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
            </svg>
          </div>
          <h5>3. Get Paid Instantly</h5>
          <p>Hand over your device to our verified executive and receive instant payment via UPI, Bank Transfer, or Cash right on the spot!</p>
        </div>
      </div>

    </div>
  </section>

  <!-- Why Us (6 Pillars inspired by Cashify) -->
  <section class="section-box pt-40 pb-50 bg-gray-50">
    <div class="container">
      <div class="head-main border-bottom pb-15 mb-30">
        <h3 class="color-brand-3 mb-5">Why Sell On Bikriworld?</h3>
        <p class="font-md color-gray-500">Discover why thousands of customers trust Bikriworld for selling their old gadgets.</p>
      </div>

      <div class="bw-why-grid">
        <!-- Pillar 1 -->
        <div class="bw-why-card">
          <div class="bw-why-icon">
            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          </div>
          <div class="bw-why-content">
            <h6>Best Prices Guarantee</h6>
            <p>Objective, data-driven algorithm gives you the highest resale value based on actual market demand.</p>
          </div>
        </div>

        <!-- Pillar 2 -->
        <div class="bw-why-card">
          <div class="bw-why-icon">
            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
          </div>
          <div class="bw-why-content">
            <h6>Instant Payment</h6>
            <p>Immediate money transfer directly to your UPI, Google Pay, PhonePe, or Bank Account before pickup ends.</p>
          </div>
        </div>

        <!-- Pillar 3 -->
        <div class="bw-why-card">
          <div class="bw-why-icon">
            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
          </div>
          <div class="bw-why-content">
            <h6>Free Doorstep Pickup</h6>
            <p>No travelling to crowded local markets. Our certified executive visits your doorstep completely free.</p>
          </div>
        </div>

        <!-- Pillar 4 -->
        <div class="bw-why-card">
          <div class="bw-why-icon">
            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
          </div>
          <div class="bw-why-content">
            <h6>100% Data Safety &amp; Privacy</h6>
            <p>Certified device wiping processes ensure all personal photos, accounts, and files are permanently erased.</p>
          </div>
        </div>

        <!-- Pillar 5 -->
        <div class="bw-why-card">
          <div class="bw-why-icon">
            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
          </div>
          <div class="bw-why-content">
            <h6>Valid Purchase Invoice</h6>
            <p>Official digital bill of sale generated for your transaction for legitimate ownership transfer and security.</p>
          </div>
        </div>

        <!-- Pillar 6 -->
        <div class="bw-why-card">
          <div class="bw-why-icon">
            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          </div>
          <div class="bw-why-content">
            <h6>All Conditions Accepted</h6>
            <p>Flawless, lightly used, scratched, or broken screen — we give fair valuations across all device conditions.</p>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Frequently Asked Questions (Interactive Accordion) -->
  <section class="section-box pt-40 pb-50">
    <div class="container">
      <div class="head-main border-bottom pb-15 mb-25">
        <h3 class="color-brand-3 mb-5">Frequently Asked Questions</h3>
        <p class="font-md color-gray-500">Got questions about selling your old {{ strtolower($contentMain->name) }}? We have answers.</p>
      </div>

      <div class="bw-faq-wrapper">
        <!-- FAQ 1 -->
        <div class="bw-faq-item active">
          <div class="bw-faq-question">
            <h6>How do I sell my old {{ strtolower($contentMain->name) }} on Bikriworld?</h6>
            <div class="bw-faq-toggle-icon">
              <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
            </div>
          </div>
          <div class="bw-faq-answer">
            Selling your device on Bikriworld is simple and fast. First, choose your brand and model from the list above. Answer a few quick questions regarding the physical and functional condition of your device to receive an instant price quote. If you agree with the quote, choose your preferred doorstep pickup slot. Our agent will verify the device at your location and transfer your payment immediately!
          </div>
        </div>

        <!-- FAQ 2 -->
        <div class="bw-faq-item">
          <div class="bw-faq-question">
            <h6>How is the price calculated for my device?</h6>
            <div class="bw-faq-toggle-icon">
              <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
            </div>
          </div>
          <div class="bw-faq-answer">
            Our proprietary valuation engine analyzes real-time market supply and demand, the age of your device, hardware condition, warranty status, and original accessories (such as bill, box, and charger) to provide you with the highest possible fair market price without bargaining.
          </div>
        </div>

        <!-- FAQ 3 -->
        <div class="bw-faq-item">
          <div class="bw-faq-question">
            <h6>When and how do I receive my payment?</h6>
            <div class="bw-faq-toggle-icon">
              <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
            </div>
          </div>
          <div class="bw-faq-answer">
            Payment is made instantly on the spot. As soon as our pickup technician verifies that the device matches the condition described online, the funds are immediately sent via your preferred mode: UPI (Google Pay, PhonePe, Paytm), Instant Bank Transfer (IMPS), or Cash.
          </div>
        </div>

        <!-- FAQ 4 -->
        <div class="bw-faq-item">
          <div class="bw-faq-question">
            <h6>Is doorstep pickup really 100% free?</h6>
            <div class="bw-faq-toggle-icon">
              <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
            </div>
          </div>
          <div class="bw-faq-answer">
            Yes! Doorstep pickup and evaluation are completely free. There are zero hidden fees, pickup fees, or convenience charges deducted from your final agreed payout.
          </div>
        </div>

        <!-- FAQ 5 -->
        <div class="bw-faq-item">
          <div class="bw-faq-question">
            <h6>Can I sell a phone with a broken screen or scratches?</h6>
            <div class="bw-faq-toggle-icon">
              <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
            </div>
          </div>
          <div class="bw-faq-answer">
            Absolutely. We buy phones and devices in almost any condition — from brand new to heavily used, with minor scratches, cracked screens, or faulty batteries. Just make sure to accurately specify the damage during the questionnaire so you get a precise quote.
          </div>
        </div>

        <!-- FAQ 6 -->
        <div class="bw-faq-item">
          <div class="bw-faq-question">
            <h6>What documents do I need during pickup?</h6>
            <div class="bw-faq-toggle-icon">
              <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
            </div>
          </div>
          <div class="bw-faq-answer">
            To prevent trading of stolen or unauthorized goods and ensure legal compliance, we require a valid government photo ID (such as Aadhaar Card, Driving License, or Voter ID) and, if available, the original purchase invoice.
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SEO / Informational Narrative (Cashify Inspired) -->
  <section class="section-box pt-30 pb-50 bg-gray-50">
    <div class="container">
      <div class="bw-seo-box">
        <h4>Sell Old {{ $contentMain->name }}s Online with Bikriworld – Fast, Safe &amp; Convenient</h4>
        <p>Are you looking to upgrade to the latest model or clear out unused gadgets at home? Bikriworld offers the easiest and most trusted platform to sell old {{ strtolower($contentMain->name) }}s in India. Instead of dealing with unreliable online classifieds or negotiating with local shopkeepers, get an instant quote online and enjoy free doorstep pickup with immediate cash payout.</p>
        
        <h4>Why Choose Bikriworld for Selling Used Devices?</h4>
        <ul>
          <li><strong>Instant &amp; Transparent Valuations:</strong> Powered by real-time market data to ensure you never leave money on the table.</li>
          <li><strong>Guaranteed Data Privacy:</strong> We prioritize your privacy with certified data sanitization standards to permanently erase all personal info.</li>
          <li><strong>Eco-Friendly Electronic Recycling:</strong> By selling your used electronics on Bikriworld, you extend device lifecycles and help reduce dangerous e-waste in our environment.</li>
        </ul>
        <p class="mb-0">Select your brand or model above, check your device price in under 60 seconds, and turn your old {{ strtolower($contentMain->name) }} into real cash today!</p>
y Electronic Recycling:</strong> By selling your used electronics on Bikriworld, you extend device lifecycles and help reduce dangerous e-waste in our environment.</li>
        </ul>
        <p class="mb-0">Select your brand above, check your device price in under 60 seconds, and turn your old {{ strtolower($contentMain->name) }} into real cash today!</p>
ling your used electronics on Bikriworld, you extend device lifecycles and help reduce dangerous e-waste in our environment.</li>
        </ul>
        <p class="mb-0">Select your brand above, check your device price in under 60 seconds, and turn your old {{ strtolower($contentMain->name) }} into real cash today!</p>
      </div>
    </div>
  </section>

  <!-- Client-Side Scripts for Instant Search and FAQ Accordion -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // 1. Live Brand Search Filter
      const searchInput = document.getElementById('bwBrandSearchInput');
      const brandCards = document.querySelectorAll('#bwBrandGridContainer .brand-grids');
      const noBrandsFound = document.getElementById('bwNoBrandsFound');
      const brandCountBadge = document.getElementById('bwBrandCountBadge');
      const resetBtn = document.getElementById('bwResetBrandSearch');

      if (searchInput) {
        searchInput.addEventListener('input', function () {
          const query = this.value.trim().toLowerCase();
          let visibleCount = 0;

          brandCards.forEach(function (card) {
            const brandName = card.getAttribute('data-brand-name') || '';
            if (query === '' || brandName.includes(query)) {
              card.style.display = '';
              visibleCount++;
            } else {
              card.style.display = 'none';
            }
          });

          // Toggle empty state
          if (visibleCount === 0) {
            noBrandsFound.classList.remove('d-none');
          } else {
            noBrandsFound.classList.add('d-none');
          }

          // Update count badge
          if (brandCountBadge) {
            brandCountBadge.textContent = visibleCount + (visibleCount === 1 ? ' Brand' : ' Brands');
          }
        });

        if (resetBtn) {
          resetBtn.addEventListener('click', function () {
            searchInput.value = '';
            searchInput.dispatchEvent(new Event('input'));
            searchInput.focus();
          });
        }
      }

      // 2. Interactive FAQ Accordion
      const faqItems = document.querySelectorAll('.bw-faq-item');
      faqItems.forEach(function (item) {
        const question = item.querySelector('.bw-faq-question');
        if (question) {
          question.addEventListener('click', function () {
            const isOpen = item.classList.contains('active');
            // Close all
            faqItems.forEach(function (other) {
              other.classList.remove('active');
            });
            // Toggle clicked
            if (!isOpen) {
              item.classList.add('active');
            }
          });
        }
      });
    });
  </script>
</x-guest-layout>