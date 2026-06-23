<x-admin-layout>
	@if($questions)
		<div class="card">
			<div class="card-header d-flex flex-wrap justify-content-between gap-3">
				<div class="card-title mb-0 me-1">
					<h5 class="mb-1"> {{ count($questions) }} Records found</h5>
				</div>
				<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap mb-3" >
					<div class="position-relative">
						@can('update')
						<form method="post" action="{{ route('admin-restore-all-questions') }}" onsubmit="return confirm('Are you sure to restore all questions?')">
							@csrf
							@method('put')
							<button type="submit" class="btn create-new btn-primary">
								<i class="bx bx-refresh"></i>
								<span>Restore All</span>
							</button>
						</form>
						@endcan
					</div>
				</div>
			</div>
			<div class="card-body">
				<div class="table-responsive">
					<table class="table table-striped">
						<thead>
							<tr>
								<th>Name</th>
								<th>Question Set</th>
								<th>Type</th>
								<th>Created At</th>
								<th>Actions</th>
							</tr>
						</thead>
						<tbody>
							@foreach($questions as $value)
							<tr>
								<td>{{ $value->name }}</td>
								<td>{{ $value->questionSet ? $value->questionSet->name : 'N/A' }}</td>
								<td><span class="badge bg-label-info">{{ $value->type }}</span></td>
								<td>{{ $value->created_at ? $value->created_at->format("d M, Y") : 'N/A' }}</td>
								<td>
									<div class="d-inline-block text-nowrap">
										@can('update')
										<form method="post" action="{{ route('admin-restore-question') }}" onsubmit="return confirm('Are you sure to restore this question?')">
											@csrf
											@method('put')
											<x-input type="hidden" name="uuid" value="{{ $value->uuid }}" />
											<button type="submit" class="btn btn-sm btn-icon delete-record">
												<i class="bx bx-refresh"></i>
											</button>
										</form>
										@endcan
									</div>
								</td>
							</tr>
							@endforeach
						</tbody>
					</table>
				</div>
			</div>
		</div>
	@endif
</x-admin-layout>
