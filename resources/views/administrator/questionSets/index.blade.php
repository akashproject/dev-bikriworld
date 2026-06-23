<x-admin-layout>
	@if($questionSets)
		<div class="card">
			<div class="card-header d-flex flex-wrap justify-content-between gap-3">
				<div class="card-title mb-0 me-1">
					<h5 class="mb-1"> {{ count($questionSets) }} Records found</h5>
				</div>
				<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap mb-3" >
					<div class="position-relative">
						@can('create')
						<a class="btn create-new btn-primary" href="{{ route('admin-add-question-set') }}">
							<span>
								<span class="d-flex align-items-center gap-2">
									<i class="icon-base bx bx-plus icon-sm"></i> 
									<span class="d-none d-sm-inline-block">Add New Record</span>
								</span>
							</span>
						</a> 
						@endcan
						<a class="btn create-new btn-danger" href="{{ route('admin-trash-question-sets') }}">
							<span>
								<span class="d-flex align-items-center gap-2">
									<i class="icon-base bx bx-trash icon-sm"></i> 
									<span class="d-none d-sm-inline-block">Trash</span>
								</span>
							</span>
						</a> 
					</div>
				</div>
			</div>
			<div class="card-body">
				<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap mb-3" >
					<form method="GET" action="{{ route('admin-question-sets') }}" class="position-relative">
						<div class="input-group input-group-merge">
							<span class="input-group-text" id="basic-addon-search31"><i class="bx bx-search"></i></span>
							<input type="text" name="search" class="form-control" placeholder="Search..." aria-label="Search..." value="{{ request('search') }}">
						</div>
					</form>
				</div>
				<div class="table-responsive">
					<table class="table table-striped">
						<thead>
							<tr>
								<th>Name</th>
								<th>Excerpt</th>
								<th>Created At</th>
								<th>Actions</th>
							</tr>
						</thead>
						<tbody>
							@foreach ($questionSets as $value)
							<tr>
								<td>{{ $value->name }}</td>
								<td>{{ $value->excerpt }}</td>
								<td>{{ $value->created_at ? $value->created_at->format("d M, Y") : 'N/A' }}</td>
								<td>
									<div class="d-inline-block text-nowrap d-flex">
										@can('update')
										<a href="{{ route('admin-view-question-set', $value->uuid) }}" class="btn btn-sm btn-icon">
											<i class="bx bx-edit"></i>
										</a>
										@endcan
										@can('delete')
										<form action="{{ route('admin-delete-question-set') }}" method="POST" onsubmit="return confirm('Are you sure to delete this question set?')">
											@csrf
											@method('DELETE')
											<x-input type="hidden" name="uuid" :value="$value->uuid" />
											<button type="submit" class="btn btn-sm btn-icon">
												<i class="bx bx-trash"></i>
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
				<div class="d-flex justify-content-center mt-3">
					{{ $questionSets->links() }}
				</div>
			</div>
		</div>
	@endif
</x-admin-layout>
