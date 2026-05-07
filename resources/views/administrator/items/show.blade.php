<x-admin-layout>
	<div class="card">
		<form class="form-horizontal" method="post" action="{{ route('admin-update-item') }}" enctype="multipart/form-data">
			@csrf
			@method('PUT')
			<div class="card-body">
				<h4 class="card-title"> General Options </h4>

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

				<div class="row">
					<div class="col-md-7" >
						<div class="form-group row mb-2">
							<x-label for="name" value="{{ __('Name') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="name" id="name" placeholder="Enter Name Here" :value="$item->name" required autofocus />
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="slug" value="{{ __('Slug') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="slug" id="slug" placeholder="Enter Slug Here" :value="$item->slug" required autofocus />
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="excerpt" value="{{ __('Excerpt') }}" />
							<div class="col-sm-9">
								<x-textarea class="form-control editor" name="excerpt" id="excerpt" placeholder="Enter Excerpt Here" autofocus>{{ $item->excerpt }}</x-textarea>
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="description" value="{{ __('Description') }}" />
							<div class="col-sm-9">
								<x-textarea class="form-control editor" name="description" id="description" placeholder="Enter Description Here" autofocus>{{ $item->description }}</x-textarea>
							</div>
						</div>
					</div>

					<div class="col-md-5">
						<div class="form-group row mb-2">
							<x-label for="series_id" value="{{ __('Series') }}" />
							<div class="col-sm-9">
								<x-select name="series_id" id="series_id" class="select2 form-control custom-select" style="width: 100%; height:36px;">
									<option value="">Select Series</option>
									@foreach($series as $s)
										<option value="{{ $s->id }}" {{ ($s->id == $item->series_id) ? 'selected' : '' }}>{{ $s->name }}</option>
									@endforeach
								</x-select>
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="brand_id" value="{{ __('Brand') }}" />
							<div class="col-sm-9">
								<x-select name="brand_id" id="brand_id" class="select2 form-control custom-select" style="width: 100%; height:36px;">
									<option value="">Select Brand</option>
									@foreach($brands as $brand)
										<option value="{{ $brand->id }}" {{ ($brand->id == $item->brand_id) ? 'selected' : '' }}>{{ $brand->name }}</option>
									@endforeach
								</x-select>
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="category_id" value="{{ __('Category') }}" />
							<div class="col-sm-9">
								<x-select name="category_id" id="category_id" class="select2 form-control custom-select" style="width: 100%; height:36px;">
									<option value="">Select Category</option>
									@foreach($categories as $category)
										<option value="{{ $category->id }}" {{ ($category->id == $item->category_id) ? 'selected' : '' }}>{{ $category->name }}</option>
									@endforeach
								</x-select>
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="status" value="{{ __('Status') }}" />
							<div class="col-sm-9">
								<x-select name="status" id="status" class="select2 form-control custom-select" style="width: 100%; height:36px;">
									<option value="">Update Status</option>
									<option value="1" {{ ($item->status == '1') ? 'selected' : '' }}> Publish</option>
									<option value="0" {{ ($item->status == '0') ? 'selected' : '' }}> Private</option>
								</x-select>
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="featured_image" value="{{ __('Featured Image') }}" />
							<div class="col-sm-8 text-page">
								<a href="#imageBox" class="image-profile open-popup-link">
									<img src="{{ ($item->featured_image != null) ? url($item->featured_image) : 'https://dummyimage.com/150x150?text=Add%20Image' }}" alt="" style="width:100%">
								</a>
							</div>
						</div>
					</div>
				</div>

				<h4 class="card-title"> Search Engine Options </h4>
				<div class="row">
					<div class="col-md-7" >
						<div class="form-group row mb-2">
							<x-label for="title" value="{{ __('Title') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="title" id="title" placeholder="Enter Title Here" :value="$item->title" autofocus />
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="meta_description" value="{{ __('Meta Description') }}" />
							<div class="col-sm-9">
								<x-textarea class="form-control" name="meta_description" id="meta_description" placeholder="Enter Meta Description Here">{{ $item->meta_description }}</x-textarea>
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="schema" value="{{ __('Schema Code') }}" />
							<div class="col-sm-9">
								<x-textarea class="form-control" name="schema" id="schema" placeholder="Enter Schema Code">{{ $item->schema }}</x-textarea>
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="utm_campaign" value="{{ __('Campaign') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="utm_campaign" id="utm_campaign" placeholder="Enter Utm Campaign Here" :value="$item->utm_campaign" autofocus />
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="utm_source" value="{{ __('Source') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="utm_source" id="utm_source" placeholder="Enter Utm Source Here" :value="$item->utm_source" autofocus />
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="lead_type" value="{{ __('Communication Medium') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="lead_type" id="lead_type" placeholder="Enter Communication Medium Here" :value="$item->lead_type" autofocus />
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="robots" value="{{ __('Robots Content') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="robots" id="robots" placeholder="Enter Robots Content Here" :value="$item->robots" autofocus />
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="canonical" value="{{ __('Canonical URL') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="canonical" id="canonical" placeholder="Enter Canonical URL Here" :value="$item->canonical" autofocus />
							</div>
						</div>
					</div>
					<div class="col-md-5"></div>
				</div>
			</div>

			<div class="border-top">
				<div class="card-body">
					<x-input type="hidden" name="uuid" :value="$item->uuid" />
					<button type="submit" class="btn btn-primary">Update</button>
				</div>
			</div>
		</form>
	</div>
</x-admin-layout>
