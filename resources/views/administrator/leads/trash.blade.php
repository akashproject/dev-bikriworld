<x-admin-layout>
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between gap-3">
            <div class="card-title mb-0 me-1">
                <h5 class="mb-1">{{ count($leads) }} Trashed Leads found</h5>
            </div>
            <div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap">
                <a href="{{ route('admin-leads') }}" class="btn btn-outline-secondary">
                    <i class="bx bx-arrow-back me-1"></i> Back to Leads
                </a>
                @if(count($leads) > 0)
                    <form method="POST" action="{{ route('admin-restore-all-leads') }}" onsubmit="return confirm('Are you sure you want to restore all leads?')">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-refresh me-1"></i> Restore All
                        </button>
                    </form>
                @endif
            </div>
        </div>

        @if(session()->has('message'))
            <div class="mx-4 alert alert-success alert-dismissible" role="alert">
                {{ session()->get('message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session()->has('error'))
            <div class="mx-4 alert alert-danger alert-dismissible" role="alert">
                {{ session()->get('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Mobile</th>
                            <th>Email</th>
                            <th>Lead Type</th>
                            <th>City</th>
                            <th>Deleted At</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($leads as $lead)
                            <tr>
                                <td><strong>{{ $lead->first_name }} {{ $lead->last_name }}</strong></td>
                                <td>{{ $lead->mobile ?? '-' }}</td>
                                <td>{{ $lead->email ?? '-' }}</td>
                                <td><span class="badge bg-label-info">{{ $lead->lead_type ?? 'N/A' }}</span></td>
                                <td>{{ $lead->city ?? '-' }}</td>
                                <td>{{ $lead->deleted_at ? $lead->deleted_at->format('d M Y, h:i A') : '-' }}</td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <form method="POST" action="{{ route('admin-restore-lead') }}" onsubmit="return confirm('Are you sure you want to restore this lead?')">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="uuid" value="{{ $lead->uuid }}">
                                            <button type="submit" class="btn btn-sm btn-icon btn-label-success" title="Restore Lead">
                                                <i class="bx bx-refresh"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Trash is empty.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-admin-layout>
