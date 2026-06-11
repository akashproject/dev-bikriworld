<x-admin-layout>
    <div class="row">
        <!-- Main Lead info -->
        <div class="col-xl-8 col-lg-7 col-md-7 order-0">
            <!-- Lead Card -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="user-info">
                            <h4 class="mb-2">{{ $lead->first_name }} {{ $lead->last_name }}</h4>
                            <span class="badge bg-label-info">{{ $lead->lead_type ?? 'N/A' }}</span>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin-edit-lead', $lead->uuid) }}" class="btn btn-primary btn-sm">
                                <i class="bx bx-edit me-1"></i> Edit Status
                            </a>
                            <a href="{{ route('admin-leads') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="bx bx-arrow-back me-1"></i> Back to List
                            </a>
                        </div>
                    </div>
                </div>
                <hr class="my-0">
                <div class="card-body">
                    <h5 class="pb-2 border-bottom mb-4 font-semibold">Lead Details</h5>
                    <div class="row">
                        <div class="col-sm-6 mb-3">
                            <div class="text-muted small">Mobile</div>
                            <div class="fw-bold">{{ $lead->mobile ?? '-' }}</div>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <div class="text-muted small">Email</div>
                            <div class="fw-bold">{{ $lead->email ?? '-' }}</div>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <div class="text-muted small">State</div>
                            <div class="fw-bold">{{ $lead->state_id ?? '-' }}</div>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <div class="text-muted small">City</div>
                            <div class="fw-bold">{{ $lead->city ?? '-' }}</div>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <div class="text-muted small">Pincode</div>
                            <div class="fw-bold">{{ $lead->pincode ?? '-' }}</div>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <div class="text-muted small">Store Area</div>
                            <div class="fw-bold">
                                @if($lead->store_area == '1')
                                    <span class="badge bg-label-success">Area 1</span>
                                @else
                                    <span class="badge bg-label-secondary">Area 0</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <div class="text-muted small">Reference Code</div>
                            <div class="fw-bold">{{ $lead->ref_code ?? '-' }}</div>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <div class="text-muted small">Source URL</div>
                            <div class="fw-bold">
                                @if($lead->source_url)
                                    <a href="{{ $lead->source_url }}" target="_blank" class="text-break">{{ $lead->source_url }}</a>
                                @else
                                    -
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- UTM & Campaign Details -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="pb-2 border-bottom mb-4">Marketing & Traffic Info (UTM)</h5>
                    <div class="row">
                        <div class="col-sm-4 mb-3">
                            <div class="text-muted small">UTM Source</div>
                            <div class="fw-bold text-primary">{{ $lead->utm_source ?? '-' }}</div>
                        </div>
                        <div class="col-sm-4 mb-3">
                            <div class="text-muted small">UTM Campaign</div>
                            <div class="fw-bold">{{ $lead->utm_campaign ?? '-' }}</div>
                        </div>
                        <div class="col-sm-4 mb-3">
                            <div class="text-muted small">UTM Device</div>
                            <div class="fw-bold">{{ $lead->utm_device ?? '-' }}</div>
                        </div>
                        <div class="col-sm-4 mb-3">
                            <div class="text-muted small">UTM Creative</div>
                            <div class="fw-bold">{{ $lead->utm_creative ?? '-' }}</div>
                        </div>
                        <div class="col-sm-4 mb-3">
                            <div class="text-muted small">UTM Ad Group</div>
                            <div class="fw-bold">{{ $lead->utm_adgroup ?? '-' }}</div>
                        </div>
                        <div class="col-sm-4 mb-3">
                            <div class="text-muted small">UTM Content</div>
                            <div class="fw-bold">{{ $lead->utm_content ?? '-' }}</div>
                        </div>
                        <div class="col-sm-4 mb-3">
                            <div class="text-muted small">UTM Ad Set</div>
                            <div class="fw-bold">{{ $lead->utm_adset ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Integration / Statuses -->
        <div class="col-xl-4 col-lg-5 col-md-5 order-1">
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="pb-2 border-bottom mb-4">Lead Status</h5>
                    <div class="info-container">
                        <ul class="list-unstyled mb-0">
                            <li class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-bold">CRM Status:</span>
                                @if($lead->crm_status == '1')
                                    <span class="badge bg-label-success">Sent / Success</span>
                                @else
                                    <span class="badge bg-label-warning">Pending</span>
                                @endif
                            </li>
                            <li class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-bold">OTP Status:</span>
                                @if($lead->otp_status == '1')
                                    <span class="badge bg-label-success">Verified</span>
                                @else
                                    <span class="badge bg-label-secondary">Pending / Unverified</span>
                                @endif
                            </li>
                            <li class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-bold">WhatsApp Status:</span>
                                @if($lead->whatsapp_status == '1')
                                    <span class="badge bg-label-success">Sent</span>
                                @else
                                    <span class="badge bg-label-secondary">Pending</span>
                                @endif
                            </li>
                            <li class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-bold">Created At:</span>
                                <span>{{ $lead->created_at ? $lead->created_at->format('d M Y, h:i A') : '-' }}</span>
                            </li>
                            <li class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-bold">Last Updated:</span>
                                <span>{{ $lead->updated_at ? $lead->updated_at->format('d M Y, h:i A') : '-' }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- CRM Response JSON -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="pb-2 border-bottom mb-4">CRM Response Log</h5>
                    @if($lead->crm_response)
                        @php
                            $jsonDecoded = json_decode($lead->crm_response, true);
                            $formattedResponse = $jsonDecoded ? json_encode($jsonDecoded, JSON_PRETTY_PRINT) : $lead->crm_response;
                        @endphp
                        <pre class="bg-dark text-white p-3 rounded small mb-0" style="max-height: 300px; overflow-y: auto;"><code>{{ $formattedResponse }}</code></pre>
                    @else
                        <span class="text-muted small">No CRM response log available.</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
