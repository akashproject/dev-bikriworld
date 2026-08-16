<x-guest-layout>
    <main class="main">
        <!-- Breadcrumbs -->
        <div class="section-box">
            <div class="breadcrumbs-div">
                <div class="container">
                    <ul class="breadcrumb">
                        <li><a class="font-xs color-gray-1000" href="{{ url('/') }}">Home</a></li>
                        <li><a class="font-xs color-gray-500" href="#">Sell</a></li>
                        <li><a class="font-xs color-gray-500" href="#">{{ $deviceModel->title }}</a></li>
                        <li><a class="font-xs color-gray-500" href="#">Valuation Result</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Valuation Results Section -->
        <section class="section-box shop-template mt-30 mb-50">
            <div class="container">
                <div class="row">
                    <!-- Left side: Device Details & Condition Summary (8 Cols) -->
                    <div class="col-lg-8">
                        <div class="valuation-card">
                            <div class="d-flex align-items-center gap-4 mb-30 pb-20 border-bottom">
                                <div class="device-image-wrapper">
                                    <img src="{{ url($deviceModel->item->featured_image ?? 'assets/frontend/images/placeholder.png') }}" 
                                         alt="{{ $deviceModel->title }}" 
                                         class="device-img animate-pulse-slow">
                                </div>
                                <div>
                                    <span class="badge-exact font-xs mb-5">EXACT VALUATION</span>
                                    <h3 class="color-brand-3 font-xl mb-5">{{ $deviceModel->title }}</h3>
                                    @if(isset($device['configuration']))
                                        <div class="config-badge font-xs">
                                            {{ is_array($device['configuration']['attributes'] ?? '') ? implode(' | ', $device['configuration']['attributes']) : ($device['configuration']['attributes'] ?? 'Standard') }}
                                        </div>
                                    @endif
                                    
                                    <div class="static-features-row d-flex flex-wrap gap-2 mt-15 justify-content-center justify-content-md-start">
                                        <div class="feature-pill d-flex align-items-center gap-2">
                                            <div class="feature-pill-icon-wrapper fast-payment">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                                </svg>
                                            </div>
                                            <span class="font-xxs font-bold color-brand-3 text-uppercase">Fast Payment</span>
                                        </div>
                                        <div class="feature-pill d-flex align-items-center gap-2">
                                            <div class="feature-pill-icon-wrapper free-pickup">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10M21 16V10a1 1 0 00-1-1h-7m8 7H13" />
                                                </svg>
                                            </div>
                                            <span class="font-xxs font-bold color-brand-3 text-uppercase">Free Pickup</span>
                                        </div>
                                        <div class="feature-pill d-flex align-items-center gap-2">
                                            <div class="feature-pill-icon-wrapper safe-trust">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                                </svg>
                                            </div>
                                            <span class="font-xxs font-bold color-brand-3 text-uppercase">100% Safe</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Selected Responses Summary -->
                            <div class="reported-summary mb-25">
                                <h5 class="color-brand-3 font-xs font-bold mb-15">Device Condition Summary</h5>
                                <div class="summary-list">
                                    @forelse($selectedAnswers as $answer)
                                        <div class="summary-item">
                                            <span class="dot-indicator"></span>
                                            <div class="summary-item-text">
                                                <strong class="font-xs color-brand-3 d-block">{{ $answer->question->name ?? 'Question' }}</strong>
                                                <span class="font-xs color-gray-500">{{ $answer->name }}</span>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="summary-item">
                                            <span class="dot-indicator bg-success"></span>
                                            <div class="summary-item-text">
                                                <strong class="font-xs color-brand-3 d-block">Overall Condition</strong>
                                                <span class="font-xs color-gray-500">Perfect / No issues reported</span>
                                            </div>
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Re-evaluate Button -->
                            <div class="action-buttons">
                                <a href="{{ route('device-calculation') }}" class="btn btn-secondary py-15 font-sm font-semibold">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="btn-icon">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                    Re-evaluate
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Right side: Price Summary Widget (4 Cols) -->
                    <div class="col-lg-4 mt-30 mt-lg-0">
                        <div class="price-summary-widget">
                            <div>
                                <h4 class="color-brand-3 font-md mb-25 pb-10 border-bottom font-bold">Price Summary</h4>
                                
                                <div class="price-summary-details">
                                    <div class="d-flex justify-content-between mb-15 font-xs color-brand-3">
                                        <span>Device Price</span>
                                        <span class="font-semibold">₹{{ number_format($calculatedPrice + 100) }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-20 font-xs text-danger">
                                        <span>Processing Fee</span>
                                        <span class="font-semibold">- ₹100</span>
                                    </div>
                                    
                                    <div class="total-amount-box d-flex justify-content-between pt-15 border-top mb-30">
                                        <span class="font-sm font-bold color-brand-3">Total Amount</span>
                                        <div class="text-end">
                                            <span class="total-price-value font-md font-bold color-brand-3">₹{{ number_format($calculatedPrice) }}</span>
                                            <span class="d-block font-xxs color-gray-500 mt-5">Including all taxes</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <a href="{{ url('/') }}" class="btn btn-buy w-100 py-15 font-sm font-semibold justify-content-center">
                                Book Pickup
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="btn-icon-right">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="faq" class="section-box shop-template mt-30 mb-50">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="faq-wrapper">
                            <h3 class="color-brand-3 text-center mb-40 font-bold">Frequently Asked Questions</h3>
                            
                            <div class="faq-list">
                                <!-- FAQ Item 1 -->
                                <div class="faq-item-card">
                                    <div class="faq-item-question">
                                        <span>How is my device's exact value calculated?</span>
                                        <svg class="faq-arrow-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                    <div class="faq-item-answer">
                                        <p>The value is calculated using a dynamic pricing model based on the brand, configuration, functionality, and physical condition of the device you selected during the self-assessment.</p>
                                    </div>
                                </div>

                                <!-- FAQ Item 2 -->
                                <div class="faq-item-card">
                                    <div class="faq-item-question">
                                        <span>What is the processing fee of ₹100?</span>
                                        <svg class="faq-arrow-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                    <div class="faq-item-answer">
                                        <p>A processing fee of ₹100 is deducted to cover logistics, pickup agent coordination, and backend evaluation setup. This fee ensures we can provide doorstep pickup services.</p>
                                    </div>
                                </div>

                                <!-- FAQ Item 3 -->
                                <div class="faq-item-card">
                                    <div class="faq-item-question">
                                        <span>Is the doorstep pickup service really free?</span>
                                        <svg class="faq-arrow-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                    <div class="faq-item-answer">
                                        <p>Yes, doorstep pickup is completely free! The ₹100 processing fee covers all logistics so you do not have to pay anything extra to the agent at the time of pickup.</p>
                                    </div>
                                </div>

                                <!-- FAQ Item 4 -->
                                <div class="faq-item-card">
                                    <div class="faq-item-question">
                                        <span>When do I get paid for my device?</span>
                                        <svg class="faq-arrow-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                    <div class="faq-item-answer">
                                        <p>You get paid instantly at the time of pickup! Our pickup agent will physically verify the device and immediately initiate the transfer via UPI, Bank Transfer, or Cash depending on your preference.</p>
                                    </div>
                                </div>

                                <!-- FAQ Item 5 -->
                                <div class="faq-item-card">
                                    <div class="faq-item-question">
                                        <span>What happens if the pickup agent finds a discrepancy in my device's condition?</span>
                                        <svg class="faq-arrow-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                    <div class="faq-item-answer">
                                        <p>If the physical condition differs from your self-assessment, the agent will present a revised quote on the spot. You can choose to accept the new quote or cancel the pickup for free.</p>
                                    </div>
                                </div>

                                <!-- FAQ Item 6 -->
                                <div class="faq-item-card">
                                    <div class="faq-item-question">
                                        <span>Can I sell a device that doesn't turn on?</span>
                                        <svg class="faq-arrow-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                    <div class="faq-item-answer">
                                        <p>Yes, you can sell dead or non-functional devices! Make sure to mark the device condition accurately in the assessment form to get the correct scrap valuation.</p>
                                    </div>
                                </div>

                                <!-- FAQ Item 7 -->
                                <div class="faq-item-card">
                                    <div class="faq-item-question">
                                        <span>Is my personal data safe on the device?</span>
                                        <svg class="faq-arrow-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                    <div class="faq-item-answer">
                                        <p>Absolutely. We recommend that you factory reset your device and remove all personal accounts before pickup. Additionally, our processing centers perform data erasure sanitization.</p>
                                    </div>
                                </div>

                                <!-- FAQ Item 8 -->
                                <div class="faq-item-card">
                                    <div class="faq-item-question">
                                        <span>What documents do I need to hand over at pickup?</span>
                                        <svg class="faq-arrow-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                    <div class="faq-item-answer">
                                        <p>You will need to provide a government-approved Photo ID (e.g., Aadhaar Card, PAN Card, or Driving License) for safety and verification purposes.</p>
                                    </div>
                                </div>

                                <!-- FAQ Item 9 -->
                                <div class="faq-item-card">
                                    <div class="faq-item-question">
                                        <span>Can I change the pickup time or address after booking?</span>
                                        <svg class="faq-arrow-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                    <div class="faq-item-answer">
                                        <p>Yes, you can reschedule your booking or update the address by contacting our support team or through your customer dashboard panel before the agent is dispatched.</p>
                                    </div>
                                </div>

                                <!-- FAQ Item 10 -->
                                <div class="faq-item-card">
                                    <div class="faq-item-question">
                                        <span>Do I need to provide the original bill and box?</span>
                                        <svg class="faq-arrow-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                    <div class="faq-item-answer">
                                        <p>While providing the original bill, box, and accessories increases the valuation price of your device, they are not mandatory. You can still sell your device without them.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

</x-guest-layout>

