<x-admin-layout>
	<div class="card">
		<div class="card-header d-flex flex-wrap justify-content-between gap-3">
			<div class="card-title mb-0 me-1">
				<h5 class="mb-1"> {{ count($category) }} Records found</h5>
			</div>
			<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap mb-3" >
				<div class="dt-buttons btn-group flex-wrap mb-0">
					@can('update')
					<form method="post" action="{{ route('admin-restore-all-category') }}" onsubmit="return confirm('Are you sure to restore all categories?')">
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
						@foreach ($category as $value)
						<tr>
							<td>{{ $value->name }}</td>													
							<td>{{ $value->slug }}</td>									
							<td>{{ ($value->status == "1")?'Active':'Deactive' }}</td>									
							<td>{{ $value->created_at->format("d M, Y") }}</td>									
							<td>
								<div class="d-inline-block text-nowrap">
									@can('update')
									<form method="post" action="{{ route('admin-restore-category') }}" onsubmit="return confirm('Are you sure to restore this category?')">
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
</x-admin-layout>



