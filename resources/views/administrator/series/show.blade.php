<x-admin-layout>
	<div class="card">
		<form class="form-horizontal" method="post" action="{{ route('admin-update-series') }}">
			@csrf
			@method('PUT')
			<x-input type="hidden" name="uuid" :value="$series->uuid" />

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
				@if(session()->has('error'))
					<div class="alert alert-danger">
						{{ session()->get('error') }}
					</div>
				@endif

				<h4 class="card-title">General Options</h4>

				<div class="row">
					<div class="col-md-7">
						<div class="form-group row mb-2">
							<x-label for="name" value="{{ __('Name') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="name" id="name" placeholder="Enter Name Here" :value="$series->name" required autofocus autocomplete="name" />
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="slug" value="{{ __('Slug') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="slug" id="slug" placeholder="Enter Slug Here" :value="$series->slug" required autofocus autocomplete="slug" />
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="excerpt" value="{{ __('Excerpt') }}" />
							<div class="col-sm-9">
								<x-textarea class="form-control editor" name="excerpt" id="excerpt" placeholder="Enter Excerpt Here" autofocus autocomplete="excerpt">{{ $series->excerpt }}</x-textarea>
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="description" value="{{ __('Description') }}" />
							<div class="col-sm-9">
								<x-textarea class="form-control editor" name="description" id="description" placeholder="Enter Description Here" autofocus autocomplete="description">{{ $series->description }}</x-textarea>
							</div>
						</div>
					</div>

					<div class="col-md-5">
						<div class="form-group row mb-2">
							<x-label for="category_id" value="{{ __('Category') }}" />
							<div class="col-sm-9">
								<x-select name="category_id" id="category_id" class="select2 form-control custom-select" style="width: 100%; height:36px;">
									<option value="">Select Category</option>
									@foreach($categories as $category)
										<option value="{{ $category->id }}" {{ ($series->category_id == $category->id) ? 'selected' : '' }}>{{ $category->name }}</option>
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
										<option value="{{ $brand->id }}" {{ ($series->brand_id == $brand->id) ? 'selected' : '' }}>{{ $brand->name }}</option>
									@endforeach
								</x-select>
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="status" value="{{ __('Status') }}" />
							<div class="col-sm-9">
								<x-select name="status" id="status" class="select2 form-control custom-select" style="width: 100%; height:36px;">
									<option value="">Select Status</option>
									<option value="1" {{ ($series->status == '1') ? 'selected' : '' }}>Publish</option>
									<option value="0" {{ ($series->status == '0') ? 'selected' : '' }}>Private</option>
								</x-select>
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="featured_image" value="{{ __('Featured Image') }}" />
							<div class="col-sm-8 text-page">
								<a href="#imageBox" class="image-profile open-popup-link">
									<img src="{{ isset($series->featured_image) ? getSizedImage('',$series->featured_image) : 'https://dummyimage.com/150x150?text=Add%20Image' }}" alt="" style="width:100%">
									<x-input type="hidden" name="featured_image" id="featured_image" :value="$series->featured_image" />
								</a>
								@if(isset($series->featured_image))
									<a href="javascript:void(0)" class="removeImage" style="color: #c90f0f;font-weight: 600;">Remove Image</a>
								@endif
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="banner_image" value="{{ __('Banner Image') }}" />
							<div class="col-sm-8 text-page">
								<a href="#imageBox" class="image-profile open-popup-link">
									<img src="{{ isset($series->banner_image) ? getSizedImage('',$series->banner_image) : 'https://dummyimage.com/150x150?text=Add%20Image' }}" alt="" style="width:100%">
									<x-input type="hidden" name="banner_image" id="banner_image" :value="$series->banner_image" />
								</a>
								@if(isset($series->banner_image))
									<a href="javascript:void(0)" class="removeImage" style="color: #c90f0f;font-weight: 600;">Remove Image</a>
								@endif
							</div>
						</div>
					</div>
				</div>

				<h4 class="card-title mt-3">Search Engine Options</h4>

				<div class="row">
					<div class="col-md-7">
						<div class="form-group row mb-2">
							<x-label for="meta_title" value="{{ __('Meta Title') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="meta_title" id="meta_title" placeholder="Enter Meta Title Here" :value="$series->meta_title" autofocus autocomplete="meta_title" />
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="meta_description" value="{{ __('Meta Description') }}" />
							<div class="col-sm-9">
								<x-textarea class="form-control" name="meta_description" id="meta_description" placeholder="Enter Meta Description Here">{{ $series->meta_description }}</x-textarea>
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="schema" value="{{ __('Schema Code') }}" />
							<div class="col-sm-9">
								<x-textarea class="form-control" name="schema" id="schema" placeholder="Enter Schema Code">{{ $series->schema }}</x-textarea>
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="utm_campaign" value="{{ __('Campaign') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="utm_campaign" id="utm_campaign" placeholder="Enter UTM Campaign" :value="$series->utm_campaign" autofocus autocomplete="utm_campaign" />
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="utm_source" value="{{ __('Source') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="utm_source" id="utm_source" placeholder="Enter UTM Source" :value="$series->utm_source" autofocus autocomplete="utm_source" />
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="lead_type" value="{{ __('Communication Medium') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="lead_type" id="lead_type" placeholder="Enter Lead Type" :value="$series->lead_type" autofocus autocomplete="lead_type" />
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="border-top">
				<div class="card-body d-flex align-items-center gap-3">
					<x-button class="btn btn-primary">
						{{ __('Update') }}
					</x-button>
				</div>
			</div>
		</form>
	</div>
</x-admin-layout>
