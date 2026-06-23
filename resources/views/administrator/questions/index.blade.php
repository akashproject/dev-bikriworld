<x-admin-layout>
	@if($questions)
		<div class="card">
			<div class="card-header d-flex flex-wrap justify-content-between gap-3">
				<div class="card-title mb-0 me-1">
					<h5 class="mb-1"> {{ count($questions) }} Records found</h5>
				</div>
				<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap mb-3" >
					<div class="position-relative">
						@can('create')
						<a class="btn create-new btn-primary" href="{{ route('admin-add-question') }}">
							<span>
								<span class="d-flex align-items-center gap-2">
									<i class="icon-base bx bx-plus icon-sm"></i> 
									<span class="d-none d-sm-inline-block">Add New Record</span>
								</span>
							</span>
						</a> 
						@endcan
						<a class="btn create-new btn-danger" href="{{ route('admin-trash-questions') }}">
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
				<div class="d-flex justify-content-between align-items-center gap-3 flex-wrap mb-3" >
					<div>
						<form method="GET" action="{{ route('admin-questions') }}" class="d-flex gap-2 align-items-center">
							<select name="set_id" class="form-select" onchange="this.form.submit()">
								<option value="">Filter by Question Set</option>
								@foreach ($questionSets as $set)
									<option value="{{ $set->id }}" {{ request('set_id') == $set->id ? 'selected' : '' }}>{{ $set->name }}</option>
								@endforeach
							</select>
							@if (request('search'))
								<input type="hidden" name="search" value="{{ request('search') }}">
							@endif
						</form>
					</div>
					<div>
						<form method="GET" action="{{ route('admin-questions') }}" class="position-relative">
							<div class="input-group input-group-merge">
								<span class="input-group-text" id="basic-addon-search31"><i class="bx bx-search"></i></span>
								<input type="text" name="search" class="form-control" placeholder="Search..." aria-label="Search..." value="{{ request('search') }}">
								@if (request('set_id'))
									<input type="hidden" name="set_id" value="{{ request('set_id') }}">
								@endif
							</div>
						</form>
					</div>
				</div>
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
							@foreach ($questions as $value)
							<tr>
								<td>{{ $value->name }}</td>
								<td>{{ $value->questionSet ? $value->questionSet->name : 'N/A' }}</td>
								<td><span class="badge bg-label-info">{{ $value->type }}</span></td>
								<td>{{ $value->created_at ? $value->created_at->format("d M, Y") : 'N/A' }}</td>
								<td>
									<div class="d-inline-block text-nowrap d-flex">
										@can('update')
										<a href="{{ route('admin-view-question', $value->uuid) }}" class="btn btn-sm btn-icon">
											<i class="bx bx-edit"></i>
										</a>
										@endcan
										@can('delete')
										<form action="{{ route('admin-delete-question') }}" method="POST" onsubmit="return confirm('Are you sure to delete this question?')">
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
					{{ $questions->links() }}
				</div>
			</div>
		</div>
	@endif
</x-admin-layout>
