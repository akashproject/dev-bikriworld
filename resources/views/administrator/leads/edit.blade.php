<x-admin-layout>
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Edit Lead: {{ $lead->first_name }} {{ $lead->last_name }}</h5>
            <a href="{{ route('admin-leads') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bx bx-arrow-back me-1"></i> Back to List
            </a>
        </div>

        @if(session()->has('error'))
            <div class="mx-4 alert alert-danger alert-dismissible" role="alert">
                {{ session()->get('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="mx-4 alert alert-danger alert-dismissible" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card-body">
            <form class="form-horizontal" method="POST" action="{{ route('admin-update-lead') }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="uuid" value="{{ $lead->uuid }}">

                <div class="row">
                    <!-- Left Column: Personal Information -->
                    <div class="col-md-6">
                        <h6 class="fw-semibold mb-3 text-primary">Personal Details</h6>
                        
                        <div class="row mb-3">
                            <label for="first_name" class="col-sm-3 col-form-label text-sm-end">First Name</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="first_name" id="first_name" value="{{ old('first_name', $lead->first_name) }}" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="last_name" class="col-sm-3 col-form-label text-sm-end">Last Name</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="last_name" id="last_name" value="{{ old('last_name', $lead->last_name) }}" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="mobile" class="col-sm-3 col-form-label text-sm-end">Mobile</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="mobile" id="mobile" value="{{ old('mobile', $lead->mobile) }}">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="email" class="col-sm-3 col-form-label text-sm-end">Email</label>
                            <div class="col-sm-9">
                                <input type="email" class="form-control" name="email" id="email" value="{{ old('email', $lead->email) }}">
                            </div>
                        </div>

                        <h6 class="fw-semibold my-4 text-primary">Location Details</h6>

                        <div class="row mb-3">
                            <label for="state_id" class="col-sm-3 col-form-label text-sm-end">State</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="state_id" id="state_id" value="{{ old('state_id', $lead->state_id) }}">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="city" class="col-sm-3 col-form-label text-sm-end">City</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="city" id="city" value="{{ old('city', $lead->city) }}">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="pincode" class="col-sm-3 col-form-label text-sm-end">Pincode</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="pincode" id="pincode" value="{{ old('pincode', $lead->pincode) }}">
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Settings & Statuses -->
                    <div class="col-md-6">
                        <h6 class="fw-semibold mb-3 text-primary">Lead Settings & Types</h6>

                        <div class="row mb-3">
                            <label for="lead_type" class="col-sm-3 col-form-label text-sm-end">Lead Type</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="lead_type" id="lead_type" value="{{ old('lead_type', $lead->lead_type) }}">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="store_area" class="col-sm-3 col-form-label text-sm-end">Store Area</label>
                            <div class="col-sm-9">
                                <select name="store_area" id="store_area" class="form-select" required>
                                    <option value="1" {{ old('store_area', $lead->store_area) == '1' ? 'selected' : '' }}>Area 1</option>
                                    <option value="0" {{ old('store_area', $lead->store_area) == '0' ? 'selected' : '' }}>Area 0</option>
                                </select>
                            </div>
                        </div>

                        <h6 class="fw-semibold my-4 text-primary">Integration Status</h6>

                        <div class="row mb-3">
                            <label for="crm_status" class="col-sm-3 col-form-label text-sm-end">CRM Status</label>
                            <div class="col-sm-9">
                                <select name="crm_status" id="crm_status" class="form-select" required>
                                    <option value="1" {{ old('crm_status', $lead->crm_status) == '1' ? 'selected' : '' }}>Success</option>
                                    <option value="0" {{ old('crm_status', $lead->crm_status) == '0' ? 'selected' : '' }}>Pending</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="otp_status" class="col-sm-3 col-form-label text-sm-end">OTP Status</label>
                            <div class="col-sm-9">
                                <select name="otp_status" id="otp_status" class="form-select" required>
                                    <option value="1" {{ old('otp_status', $lead->otp_status) == '1' ? 'selected' : '' }}>Verified</option>
                                    <option value="0" {{ old('otp_status', $lead->otp_status) == '0' ? 'selected' : '' }}>Pending</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="whatsapp_status" class="col-sm-3 col-form-label text-sm-end">WA Status</label>
                            <div class="col-sm-9">
                                <select name="whatsapp_status" id="whatsapp_status" class="form-select" required>
                                    <option value="1" {{ old('whatsapp_status', $lead->whatsapp_status) == '1' ? 'selected' : '' }}>Sent</option>
                                    <option value="0" {{ old('whatsapp_status', $lead->whatsapp_status) == '0' ? 'selected' : '' }}>Pending</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-sm-9 offset-sm-3 offset-md-2 offset-lg-1">
                        <button type="submit" class="btn btn-primary me-2">Save Changes</button>
                        <a href="{{ route('admin-leads') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
