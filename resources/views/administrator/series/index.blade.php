<x-admin-layout>
	@if($series)
		<div class="card">
			<div class="card-header d-flex flex-wrap justify-content-between gap-3">
				<div class="card-title mb-0 me-1">
					<h5 class="mb-1"> {{ count($series) }} Records found</h5>
				</div>
				<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap mb-3" >
					<div class="position-relative">
						@can('create')
						<a class="btn create-new btn-primary" href="{{ route('admin-add-series') }} ">
							<span>
								<span class="d-flex align-items-center gap-2">
									<i class="icon-base bx bx-plus icon-sm"></i> 
									<span class="d-none d-sm-inline-block">Add New Record</span>
								</span>
							</span>
						</a> 
						@endcan
						<a class="btn create-new btn-warning" href="{{ route('admin-import-series') }}">
							<span>
								<span class="d-flex align-items-center gap-2">
									<i class="icon-base bx bx-upload icon-sm"></i> 
									<span class="d-none d-sm-inline-block">Import CSV</span>
								</span>
							</span>
						</a>
						<a class="btn create-new btn-danger" href="{{ route('admin-trash-series') }} ">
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
					<div class="position-relative">
						<div class="input-group input-group-merge">
							<span class="input-group-text" id="basic-addon-search31"><i class="bx bx-search"></i></span>
							<input type="text" class="form-control" placeholder="Search..." aria-label="Search...">
						</div>
					</div>
				</div>
				<div class="table-responsive">
					<table id="" class="table table-striped">
						<thead>
							<tr>
								<th>Name</th>
								<th>Slug</th>
								<th>Status</th>
								<th>Created At</th>
								<th>Actions</th>
							</tr>
						</thead>
						<tbody>
							@foreach ($series as $value)
							<tr>
								<td>{{ $value->name }}</td>
								<td>{{ $value->slug }}</td>
								<td>{{ ($value->status == "1") ? 'Active' : 'Deactive' }}</td>
								<td>{{ $value->created_at->format("d M, Y") }}</td>
								<td>
									<div class="d-inline-block text-nowrap d-flex">
										@can('update')
										<a href="{{ route('admin-view-series', $value->uuid) }}" class="btn btn-sm btn-icon">
											<i class="bx bx-edit"></i>
										</a>
										@endcan
										@can('delete')
										<form action="{{ route('admin-delete-series') }}" method="POST" onsubmit="return confirm('Are you sure to delete this series?')">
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
			</div>
		</div>
	@endif
</div>                   
</x-admin-layout>
