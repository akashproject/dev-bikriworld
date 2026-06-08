<x-admin-layout>
	@if($products)
		<div class="card">
			@if ($errors->any())
				<div class="alert alert-danger">
					<ul>
						@foreach ($errors->all() as $error)
							<li>{{ $error }}</li>
						@endforeach
					</ul>
				</div>
			@endif
			@if(session()->has('message'))
				<div class="alert alert-success">
					{{ session()->get('message') }}
				</div>
			@endif
			<div class="card-header d-flex flex-wrap justify-content-between gap-3">
				<div class="card-title mb-0 me-1">
					<h5 class="mb-1"> {{ $products->total() }} Records found</h5>
				</div>
				<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap mb-3" >
					<div class="position-relative">
						@can('create')
						<a class="btn create-new btn-primary" href="{{ route('admin-add-product') }} ">
							<span>
								<span class="d-flex align-items-center gap-2">
									<i class="icon-base bx bx-plus icon-sm"></i> 
									<span class="d-none d-sm-inline-block">Add New Record</span>
								</span>
							</span>
						</a> 
						@endcan
						<a class="btn create-new btn-danger" href="{{ route('admin-trash-products') }} ">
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
							<th>Title</th>
							<th>Slug</th>
							<th>Sku</th>
							<th>Mrp</th>
							<th>Status</th>
							<th>Actions</th>
						</tr>
					</thead>

					<tbody>
						@foreach ($products as $value)
						<tr>
							<td>{{ $value->title }}</td>												
							<td>{{ $value->slug }}</td>									
							<td>{{ $value->sku }}</td>									
							<td>{{ $value->mrp }}</td>									
							<td>{{ ($value->status == "1")?'Active':'Deactive' }}</td>									
							<td>
								<div class="d-inline-block text-nowrap d-flex">
									<a href="#" target="_blank" class="btn btn-sm btn-icon">
										<i class="bx bx-show"></i>
									</a>
									@can('update')
									<a href="{{ route('admin-view-product',$value->uuid) }}" class="btn btn-sm btn-icon">
										<i class="bx bx-edit"></i>
									</a>
									@endcan
									@can('delete')
									<form action="{{ route('admin-delete-product') }}" method="POST" onsubmit="return confirm('Are you sure to delete this product?')">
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
				{{ $products->links() }}
			</div>
		</div>
	</div>
	@endif
</div>                   
</x-admin-layout>
