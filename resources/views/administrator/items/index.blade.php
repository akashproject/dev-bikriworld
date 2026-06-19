<x-admin-layout>
	@if($items)
		<div class="card">
			<div class="card-header d-flex flex-wrap justify-content-between gap-3">
				<div class="card-title mb-0 me-1">
					<h5 class="mb-1"> {{ $items->total() }} Records found</h5>
				</div>
				<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap mb-3" >
					<div class="position-relative">
						@can('create')
						<a class="btn create-new btn-primary" href="{{ route('admin-add-item') }} ">
							<span>
								<span class="d-flex align-items-center gap-2">
									<i class="icon-base bx bx-plus icon-sm"></i> 
									<span class="d-none d-sm-inline-block">Add New Record</span>
								</span>
							</span>
						</a> 
						@endcan
						<a class="btn create-new btn-danger" href="{{ route('admin-trash-items') }} ">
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
			<form method="GET" action="{{ route('admin-items') }}" class="mb-4">
				<div class="row g-3 align-items-end">
					<div class="col-md-3">
						<label for="search" class="form-label">Search</label>
						<div class="input-group input-group-merge">
							<span class="input-group-text" id="basic-addon-search31"><i class="bx bx-search"></i></span>
							<input type="text" name="search" id="search" class="form-control" placeholder="Search Name or Slug..." value="{{ request('search') }}">
						</div>
					</div>
					<div class="col-md-2">
						<label for="category_id" class="form-label">Category</label>
						<select name="category_id" id="category_id" class="form-select">
							<option value="">All Categories</option>
							@foreach($categories as $category)
								<option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
							@endforeach
						</select>
					</div>
					<div class="col-md-2">
						<label for="brand_id" class="form-label">Brand</label>
						<select name="brand_id" id="brand_id" class="form-select">
							<option value="">All Brands</option>
							@foreach($brands as $brand)
								<option value="{{ $brand->id }}" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
							@endforeach
						</select>
					</div>
					<div class="col-md-2">
						<label for="series_id" class="form-label">Series</label>
						<select name="series_id" id="series_id" class="form-select">
							<option value="">All Series</option>
							@foreach($series as $s)
								<option value="{{ $s->id }}" {{ request('series_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
							@endforeach
						</select>
					</div>
					<div class="col-md-1">
						<label for="status" class="form-label">Status</label>
						<select name="status" id="status" class="form-select">
							<option value="">All</option>
							<option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
							<option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Deactive</option>
						</select>
					</div>
					<div class="col-md-2 d-flex gap-2">
						<button type="submit" class="btn btn-primary w-100">Filter</button>
						<a href="{{ route('admin-items') }}" class="btn btn-outline-secondary w-100">Reset</a>
					</div>
				</div>
			</form>
			<div class="table-responsive">
				<table id="" class="table table-striped">
					<thead>
						<tr>
							<th>Name</th>
							<th>Series</th>
							<th>Brand</th>
							<th>Category</th>
							<th>Slug</th>
							<th>Status</th>
							<th>Created At</th>
							<th>Actions</th>
						</tr>
					</thead>

					<tbody>
						@foreach ($items as $value)
						<tr>
							<td>{{ $value->name }}</td>												
							<td>{{ $value->series->name ?? '-' }}</td>												
							<td>{{ $value->brand->name ?? '-' }}</td>												
							<td>{{ $value->category->name ?? '-' }}</td>												
							<td>{{ $value->slug }}</td>									
							<td>{{ ($value->status == "1")?'Active':'Deactive' }}</td>									
							<td>{{ $value->created_at->format("d M, Y") }}</td>									
							<td>
								<div class="d-inline-block text-nowrap d-flex">
									@can('update')
									<a href="{{ route('admin-show-item',$value->uuid) }}" class="btn btn-sm btn-icon">
										<i class="bx bx-edit"></i>
									</a>
									@endcan
									@can('delete')
									<form action="{{ route('admin-delete-item') }}" method="POST" onsubmit="return confirm('Are you sure to delete this item?')">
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
			<div class="mt-3">
				{{ $items->links() }}
			</div>
		</div>
	</div>
	@endif
</div>                   
</x-admin-layout>
