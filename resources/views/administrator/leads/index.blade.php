<x-admin-layout>
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between gap-3">
            <div class="card-title mb-0 me-1">
                <h5 class="mb-1">{{ $leads->total() }} Leads found</h5>
            </div>
            <div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap">
                <a class="btn btn-danger" href="{{ route('admin-trash-leads') }}">
                    <span class="d-flex align-items-center gap-2">
                        <i class="icon-base bx bx-trash icon-sm"></i>
                        <span>Trash</span>
                    </span>
                </a>
            </div>
        </div>

        @if(session()->has('message'))
            <div class="mx-4 alert alert-success alert-dismissible" role="alert">
                {{ session()->get('message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="mx-4 alert alert-danger alert-dismissible" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card-body">
            <form method="GET" action="{{ route('admin-leads') }}" id="filterForm">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Mobile</th>
                                <th>Email</th>
                                <th>Lead Type</th>
                                <th>Source</th>
                                <th>City</th>
                                <th style="min-width: 120px;">CRM Status</th>
                                <th style="min-width: 120px;">OTP Status</th>
                                <th style="min-width: 120px;">WA Status</th>
                                <th>Created At</th>
                                <th style="min-width: 120px;" class="text-center">Actions</th>
                            </tr>
                            <tr class="table-light">
                                <td>
                                    <input type="text" name="name" class="form-control form-control-sm" placeholder="Search..." value="{{ request('name') }}">
                                </td>
                                <td>
                                    <input type="text" name="mobile" class="form-control form-control-sm" placeholder="Search..." value="{{ request('mobile') }}">
                                </td>
                                <td>
                                    <input type="text" name="email" class="form-control form-control-sm" placeholder="Search..." value="{{ request('email') }}">
                                </td>
                                <td>
                                    <input type="text" name="lead_type" class="form-control form-control-sm" placeholder="Search..." value="{{ request('lead_type') }}">
                                </td>
                                <td>
                                    <input type="text" name="utm_source" class="form-control form-control-sm" placeholder="Search..." value="{{ request('utm_source') }}">
                                </td>
                                <td>
                                    <input type="text" name="city" class="form-control form-control-sm" placeholder="Search..." value="{{ request('city') }}">
                                </td>
                                <td>
                                    <select name="crm_status" class="form-select form-select-sm" onchange="document.getElementById('filterForm').submit();">
                                        <option value="">All</option>
                                        <option value="1" {{ request('crm_status') === '1' ? 'selected' : '' }}>Success</option>
                                        <option value="0" {{ request('crm_status') === '0' ? 'selected' : '' }}>Pending</option>
                                    </select>
                                </td>
                                <td>
                                    <select name="otp_status" class="form-select form-select-sm" onchange="document.getElementById('filterForm').submit();">
                                        <option value="">All</option>
                                        <option value="1" {{ request('otp_status') === '1' ? 'selected' : '' }}>Verified</option>
                                        <option value="0" {{ request('otp_status') === '0' ? 'selected' : '' }}>Pending</option>
                                    </select>
                                </td>
                                <td>
                                    <select name="whatsapp_status" class="form-select form-select-sm" onchange="document.getElementById('filterForm').submit();">
                                        <option value="">All</option>
                                        <option value="1" {{ request('whatsapp_status') === '1' ? 'selected' : '' }}>Sent</option>
                                        <option value="0" {{ request('whatsapp_status') === '0' ? 'selected' : '' }}>Pending</option>
                                    </select>
                                </td>
                                <td></td>
                                <td class="text-center text-nowrap">
                                    <button type="submit" class="btn btn-sm btn-primary" title="Apply Filters">
                                        <i class="bx bx-filter-alt"></i>
                                    </button>
                                    <a href="{{ route('admin-leads') }}" class="btn btn-sm btn-secondary" title="Reset Filters">
                                        <i class="bx bx-refresh"></i>
                                    </a>
                                </td>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($leads as $lead)
                                <tr>
                                    <td><strong>{{ $lead->first_name }} {{ $lead->last_name }}</strong></td>
                                    <td>{{ $lead->mobile ?? '-' }}</td>
                                    <td>{{ $lead->email ?? '-' }}</td>
                                    <td><span class="badge bg-label-info">{{ $lead->lead_type ?? 'N/A' }}</span></td>
                                    <td>{{ $lead->utm_source ?? '-' }}</td>
                                    <td>{{ $lead->city ?? '-' }}</td>
                                    <td>
                                        @if($lead->crm_status == '1')
                                            <span class="badge bg-label-success">Success</span>
                                        @else
                                            <span class="badge bg-label-warning">Pending</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($lead->otp_status == '1')
                                            <span class="badge bg-label-success">Verified</span>
                                        @else
                                            <span class="badge bg-label-secondary">Pending</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($lead->whatsapp_status == '1')
                                            <span class="badge bg-label-success">Sent</span>
                                        @else
                                            <span class="badge bg-label-secondary">Pending</span>
                                        @endif
                                    </td>
                                    <td>{{ $lead->created_at ? $lead->created_at->format('d M Y, h:i A') : '-' }}</td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="{{ route('admin-view-lead', $lead->uuid) }}" class="btn btn-sm btn-icon btn-label-secondary" title="View Details">
                                                <i class="bx bx-show"></i>
                                            </a>
                                            <a href="{{ route('admin-edit-lead', $lead->uuid) }}" class="btn btn-sm btn-icon btn-label-primary" title="Edit Lead">
                                                <i class="bx bx-edit"></i>
                                            </a>
                                            <form action="{{ route('admin-delete-lead') }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this lead?')">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="uuid" value="{{ $lead->uuid }}">
                                                <button type="submit" class="btn btn-sm btn-icon btn-label-danger" title="Delete Lead">
                                                    <i class="bx bx-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center py-4 text-muted">No leads found matching the filters.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    {{ $leads->links() }}
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
