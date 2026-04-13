<x-admin-layout>
	<div class="card">
		<div class="card-header d-flex flex-wrap justify-content-between gap-3">
			<div class="card-title mb-0 me-1">
				<h5 class="mb-1"> {{ count($category) }} Records found</h5>
			</div>
			<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap mb-3" >
				<div class="dt-buttons btn-group flex-wrap mb-0">
					<a class="btn create-new btn-danger" href="{{ route('admin-trash-categories') }} ">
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
			<div class="card-body">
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
				<div class="row" >
					<div class="col-md-7" >
						<form class="form-horizontal" method="post" action="{{ route('admin-create-category') }}">
							@csrf
							<div class="form-group row mb-2">
								<x-label for="icon" value="{{ __('Icon') }}" />
								<div class="col-sm-9">
									<x-input type="text" name="icon" id="icon" placeholder="Enter Icon Here" :value="old('icon')" required autofocus autocomplete="icon" />
								</div>
							</div>
							<div class="form-group row mb-2">
								<x-label for="name" value="{{ __('Name') }}" />
								<div class="col-sm-9">
									<x-input type="text" name="name" id="name" placeholder="Enter Name Here" :value="old('name')" required autofocus autocomplete="name" />
								</div>
							</div>
														
							<div class="form-group row mb-2">
								<x-label for="slug" value="{{ __('Slug') }}" />
								<div class="col-sm-9">
									<x-input type="text" name="slug" id="slug" placeholder="Enter Slug Here" :value="old('slug')" required autofocus autocomplete="slug" />
								</div>
							</div>
							<div class="form-group row mb-2">
								<x-label for="title" value="{{ __('Title') }}" />
								<div class="col-sm-9">
									<x-input type="text" name="title" id="title" placeholder="Enter Title Here" :value="old('title')" autofocus autocomplete="title" />
								</div>
							</div>
							<div class="form-group row mb-2">
								<x-label for="excerpt" value="{{ __('Excerpt') }}" />
								<div class="col-sm-9">
									<x-input type="text" name="excerpt" id="excerpt" placeholder="Enter Excerpt Here" :value="old('excerpt')" autofocus autocomplete="excerpt" />
								</div>
							</div>

							<div class="form-group row mb-2">
								<x-label for="description" value="{{ __('Description') }}" />
								<div class="col-sm-9">
									<x-textarea class="form-control editor" name="description" id="description" placeholder="Enter description Here" :value="old('description')" autofocus autocomplete="description" ></x-textarea>
								</div>
							</div>
							<div class="form-group row mb-2">
								<x-label for="status" value="{{ __('Status') }}" />
								<div class="col-sm-9">
									<x-select name="status" id="status" class="select2 form-control custom-select" style="width: 100%; height:36px;">	
										<option value="">Update Status</option>
										<option value="1" > Publish</option>
										<option value="0" > Private </option>
									</x-select>
								</div>
							</div>
							<h4 class="card-title"> Search Engine Options </h4>
							<div class="form-group row mb-2">
								<x-label for="meta_title" value="{{ __('Meta Title') }}" />
								<div class="col-sm-9">
									<x-input type="text" class="form-control" name="meta_title" id="meta_title" placeholder="Meta Title Here" :value="old('meta_title')" autofocus autocomplete="meta_title" />
								</div>
							</div>
							<div class="form-group row mb-2">
								<x-label for="meta_description" value="{{ __('Meta Description') }}" />
								<div class="col-sm-9">
									<x-textarea class="form-control" name="meta_description" id="meta_description" placeholder="Enter Meta Description Here" ></x-textarea>
								</div>
							</div>
							<div class="form-group row mb-2">
								<x-label for="schema" value="{{ __('Schema Code') }}" />
								<div class="col-sm-9">
									<x-textarea class="form-control" name="schema" id="schema" placeholder="Enter Schema Code" ></x-textarea>
								</div>
							</div>
							<div class="form-group row mb-2">
								<x-label for="utm_campaign" value="{{ __('Campaign') }}" />
								<div class="col-sm-9">
									<x-input type="text" class="form-control" name="utm_campaign" id="utm_campaign" placeholder="Enter Utm Campaign Here" value="google_organic" autofocus autocomplete="utm_campaign" />
								</div>
							</div>

							<div class="form-group row mb-2">
								<x-label for="utm_source" value="{{ __('Source') }}" />
								<div class="col-sm-9">
									<x-input type="text" class="form-control" name="utm_source" id="utm_source" placeholder="Enter Utm Source Here" value="seo" autofocus autocomplete="utm_source" />
								</div>
							</div>
							<div class="form-group row mb-2">
								<x-label for="robots" value="{{ __('Robots Content') }}" />
								<div class="col-sm-9">
									<x-input type="text" class="form-control" name="robots" id="robots" value="index, follow" placeholder="Enter Center Pincode Here" value="no-index/no-follow" autofocus autocomplete="robots" />
								</div>
							</div>
							<div class="border-top">
								<div class="card-body">
									<button type="submit" class="btn btn-primary">Submit</button>
								</div>
							</div>
						</form>
					</div>
					<div class="col-md-5" >
						<div class="table-responsive">
							@if($category)
							<table id="zero_config" class="table table-striped table-bordered">
								<thead>
									<tr>
										<th>Name</th>
										<th>Slug</th>
										<th>Count</th>
									</tr>
								</thead>
								<tbody>
									@foreach ($category as $value)
									<tr>
										<td>{{ $value->name }}
											<div class="d-inline-block text-nowrap d-flex">
												<a href="#" class="btn btn-sm btn-icon">
													<i class="bx bx-show"></i>
												</a>
												@can('update')
												<a href="{{ route('admin-category',$value->uuid) }}" class="btn btn-sm btn-icon"><i class="bx bx-edit"></i></a>
												@endcan
												@can('delete')
												<form method="post" action="{{ route('admin-delete-category') }}" onsubmit="return confirm('Are you sure to delete this category?')">
													@csrf
													@method('delete')
													<x-input type="hidden" name="uuid" value="{{ $value->uuid }}" />
													<button type="submit" class="btn btn-sm btn-icon delete-record">
														<i class="bx bx-trash"></i>
													</button>
												</form>
												@endcan
											</div>
										</td>													
										<td>{{ $value->slug }}</td>
										<td>
										<a href="#" class="">4</a>
										</td>
									</tr>
									@endforeach							
								</tbody>
							</table>
							@endif
						</div>
					</div>
				</div>
			</div>
		</div>
	</div> 
</x-admin-layout>

