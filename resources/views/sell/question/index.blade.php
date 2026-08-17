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
                        <li><a class="font-xs color-gray-500" href="#">Calculation</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Questions Multi-Step Form Section -->
        <section class="section-box shop-template mt-30 mb-50">
            <div class="container">
                <div class="row">
                    <!-- Left side: Questions Form (8 Cols) -->
                    <div class="col-lg-8">
                        <div class="questions-card">
                            <!-- Header with Device & Progress Bar -->
                            <div class="questions-header text-center mb-40">
                                <h3 class="color-brand-3 mb-10 question_set_title">{{ $questionSets->first()->name ?? 'Assess Your Device' }}</h3>
                                <p class="font-sm color-gray-500 mb-20">Please answer a few questions about your device to get an exact valuation.</p>
                                
                                <div class="step-progress-wrapper">
                                    <div class="step-text font-xs color-brand-3 mb-5">Step <span id="current-step-num">1</span> of {{ $questionSets->count() }}</div>
                                    <div class="progress-bar-container">
                                        <div class="progress-bar-fill" style="width: 0%;"></div>
                                    </div>
                                </div>
                            </div>

                            @if(session('error'))
                                <div class="alert alert-danger mb-20" role="alert">
                                    {{ session('error') }}
                                </div>
                            @endif

                            <!-- Error Alert -->
                            <div id="step-error-alert" class="alert alert-danger d-none mb-20" role="alert">
                                Please select at least one option to continue.
                            </div>

                            <!-- Multi-step Form Container -->
                            <form id="multi-step-questions-form" 
                                  action="{{ route('get-exact-price') }}" 
                                  method="GET"
                                  data-save-url="{{ route('save-question-answer') }}"
                                  data-exact-url="{{ route('get-exact-price') }}"
                                  data-logged-in="{{ Auth::check() ? 'true' : 'false' }}"
                                  data-csrf="{{ csrf_token() }}"
                                  data-has-error="{{ session('error') ? 'true' : 'false' }}">
                                <div class="steps-container">
                                    @foreach($questionSets as $index => $set)
                                        <div class="question-step d-none" data-step-index="{{ $index }}" data-set-id="{{ $set->id }}" data-set-title="{{ $set->name }}">
                                            <!-- @if($set->description)
                                                <div class="question-info mb-30 border-bottom pb-15">
                                                    <p class="font-sm color-gray-500">{!! $set->description !!}</p>
                                                </div>
                                            @endif -->

                                            <div class="questions-list">
                                                @foreach($set->questions as $question)
                                                    <div class="single-question-wrapper mb-40" data-question-id="{{ $question->id }}" data-question-type="{{ $question->type }}">
                                                        <h5 class="color-brand-3 font-md mb-15">{{ $question->name }}</h5>
                                                        <!-- @if($question->description)
                                                            <p class="font-xs color-gray-500 mb-15">{!! $question->description !!}</p>
                                                        @endif -->

                                                        <div class="options-grid">
                                                            @foreach($question->answers as $answer)
                                                                <label class="option-card" for="answer-{{ $answer->id }}">
                                                                    @if($question->type === 'radio')
                                                                        <input type="radio" 
                                                                               id="answer-{{ $answer->id }}" 
                                                                               name="question_{{ $question->id }}" 
                                                                               value="{{ $answer->id }}" 
                                                                               class="hidden-input"
                                                                               data-question-id="{{ $question->id }}"
                                                                               {{ (isset($device['question'][$question->id]) && in_array($answer->id, (array)$device['question'][$question->id])) ? 'checked' : '' }}>
                                                                    @else
                                                                        <input type="checkbox" 
                                                                               id="answer-{{ $answer->id }}" 
                                                                               name="question_{{ $question->id }}[]" 
                                                                               value="{{ $answer->id }}" 
                                                                               class="hidden-input"
                                                                               data-question-id="{{ $question->id }}"
                                                                               {{ (isset($device['question'][$question->id]) && in_array($answer->id, (array)$device['question'][$question->id])) ? 'checked' : '' }}>
                                                                    @endif

                                                                    <div class="option-inner">
                                                                        <div class="option-icon-wrapper">
                                                                            @if($answer->icon && file_exists(public_path($answer->icon)))
                                                                                <img src="{{ url($answer->icon) }}" alt="{{ $answer->name }}" class="option-icon">
                                                                            @else
                                                                                <!-- Premium Placeholder SVG Icon -->
                                                                                <svg class="placeholder-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                                                                </svg>
                                                                            @endif
                                                                        </div>
                                                                        <span class="option-title">{{ $answer->name }}</span>
                                                                        @if($answer->description)
                                                                            <span class="option-desc">{{ $answer->description }}</span>
                                                                        @endif
                                                                        <div class="check-badge">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                                                            </svg>
                                                                        </div>
                                                                    </div>
                                                                </label>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Form Actions Footer -->
                                <div class="form-actions-footer d-flex justify-content-between mt-40 pt-20 border-top">
                                    <button type="button" class="btn btn-secondary btn-back d-none">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="btn-icon">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                        </svg>
                                        Back
                                    </button>
                                    <button type="button" class="btn btn-buy ms-auto btn-next">
                                        Next
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="btn-icon-right">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Right side: Summary Widget Card (4 Cols) -->
                    <div class="col-lg-4 col-md-12 mt-30 mt-lg-0">
                        <div class="device-summary-widget">
                            <div class="widget-header text-center mb-25">
                                <div class="widget-device-img-wrapper mb-15">
                                    <img src="{{ url($deviceModel->item->featured_image ?? 'assets/frontend/images/placeholder.png') }}" 
                                         alt="{{ $deviceModel->title }}" 
                                         class="widget-device-img">
                                </div>
                                <h4 class="color-brand-3 font-md mb-5">{{ $deviceModel->title }}</h4>
                                @if(isset($device['configuration']))
                                    <div class="widget-config-badge font-xs">
                                        {{ is_array($device['configuration']['attributes'] ?? '') ? implode(' | ', $device['configuration']['attributes']) : ($device['configuration']['attributes'] ?? 'Standard') }}
                                    </div>
                                @endif
                            </div>
                            
                            <div class="widget-body">
                                <h5 class="color-brand-3 font-xs font-bold mb-15 pb-5 border-bottom">Selected Conditions</h5>
                                <div id="widget-conditions-list" class="widget-conditions-list">
                                    <div class="no-conditions-placeholder text-center py-20 color-gray-500 font-xs">
                                        No conditions selected yet.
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