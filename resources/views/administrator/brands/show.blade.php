<x-admin-layout>
	<div class="card">
		<form class="form-horizontal" method="post" action="{{ route('admin-update-brand') }}">
			@csrf
			@method('put')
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
				<div class="row">
					<div class="col-md-7">
						<div class="form-group row mb-2">
							<x-label for="name" value="{{ __('Name') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="name" id="name" placeholder="Enter Name Here"
									:value="old('name', $brand->name)" required autofocus autocomplete="name" />
							</div>
						</div>
						<div class="form-group row mb-2">
							<x-label for="slug" value="{{ __('Slug') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="slug" id="slug" placeholder="Enter Slug Here"
									:value="old('slug', $brand->slug)" required autofocus autocomplete="slug" />
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="excerpt" value="{{ __('Excerpt') }}" />
							<div class="col-sm-9">
								<x-textarea class="form-control editor" name="excerpt" id="excerpt"
									placeholder="Enter Excerpt Here" :value="old('excerpt', $brand->excerpt)" autofocus
									autocomplete="excerpt"></x-textarea>
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="description" value="{{ __('Description') }}" />
							<div class="col-sm-9">
								<x-textarea class="form-control editor" name="description" id="description"
									placeholder="Enter description Here" :value="old('description', $brand->description)" autofocus autocomplete="description"></x-textarea>
							</div>
						</div>
					</div>

					<div class="col-md-5">
						<div class="form-group row mb-2">
							<x-label for="category_id" value="{{ __('Category') }}" />
							<div class="col-sm-9">
								<x-select name="category_id[]" id="category_id"
									class="select2 form-control custom-select" style="width: 100%; height:100px;"
									multiple>
									<option value="">Select Category</option>
									@foreach($categories as $category)
										<option value="{{ $category->id }}" {{ (in_array($category->id, old('category_id', []))) ? 'selected' : '' }}> {{ $category->name }} </option>
									@endforeach
								</x-select>
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="enable_otp" value="{{ __('Enable OTP') }}" />
							<div class="col-sm-9">
								<x-select name="enable_otp" id="enable_otp" class="select2 form-control custom-select"
									style="width: 100%; height:36px;">
									<option value="">Enable Otp</option>
									<option value="1" {{ (old('enable_otp', $brand->enable_otp) == '1') ? 'selected' : '' }}> Yes</option>
									<option value="0" {{ (old('enable_otp', $brand->enable_otp) == '0') ? 'selected' : '' }}> No </option>
								</x-select>
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="state" value="{{ __('Status') }}" />
							<div class="col-sm-9">
								<x-select name="status" id="status" class="select2 form-control custom-select"
									style="width: 100%; height:36px;">
									<option value="">Select Status</option>
									<option value="1" {{ (old('status', $brand->status) == '1') ? 'selected' : '' }}>
										Publish</option>
									<option value="0" {{ (old('status', $brand->status) == '0') ? 'selected' : '' }}>
										Private </option>
								</x-select>
							</div>
						</div>
						<div class="form-group row mb-2">
							<x-label for="featured_image" value="{{ __('Featured Image') }}" />
							<div class="col-sm-8 text-page">
								<a href="#imageBox" class="image-profile open-popup-link">
									<img src="{{ ($brand->featured_image != null) ? url($brand->featured_image) : 'https://dummyimage.com/150x150?text=Add%20Image' }}"
										alt="" style="width:100%">
								</a>
							</div>
						</div>
					</div>
				</div>
				<h4 class="card-title"> Search Engine Options </h4>
				<div class="row">
					<div class="col-md-7">
						<div class="form-group row mb-2">
							<x-label for="title" value="{{ __('Title') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="title" id="title" placeholder="Enter Title Here"
									:value="old('title', $brand->title)" autofocus autocomplete="title" />
							</div>
						</div>
						<div class="form-group row mb-2">
							<x-label for="meta_description" value="{{ __('Meta Description') }}" />
							<div class="col-sm-9">
								<x-textarea class="form-control" name="meta_description" id="meta_description"
									placeholder="Enter Meta Description Here">{{ old('meta_description', $brand->meta_description) }}</x-textarea>
							</div>
						</div>
						<div class="form-group row mb-2">
							<x-label for="schema" value="{{ __('Schema Code') }}" />
							<div class="col-sm-9">
								<x-textarea class="form-control" name="schema" id="schema"
									placeholder="Enter Schema Code">{{ old('schema') }}</x-textarea>
							</div>
						</div>
						<div class="form-group row mb-2">
							<x-label for="utm_campaign" value="{{ __('Campaign') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="utm_campaign" id="utm_campaign"
									placeholder="Enter Utm Campaign Here" :value="old('utm_campaign', 'google_organic')"
									autofocus autocomplete="utm_campaign" />
							</div>
						</div>
						<div class="form-group row mb-2">
							<x-label for="utm_source" value="{{ __('Source') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="utm_source" id="utm_source"
									placeholder="Enter Utm Source Here" :value="old('utm_source', 'seo')" autofocus
									autocomplete="utm_source" />
							</div>

						</div>
						<div class="form-group row mb-2">
							<x-label for="lead_type" value="{{ __('Communication Medium') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="lead_type" id="lead_type"
									placeholder="Enter Utm Campaign Here" :value="old('lead_type', 'dm')" autofocus
									autocomplete="lead_type" />
							</div>
						</div>
						<div class="form-group row mb-2">
							<x-label for="robots" value="{{ __('Robots Content') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="robots" id="robots" placeholder="Enter Ad Page Pincode Here"
									:value="old('robots', 'index, follow')" autofocus autocomplete="robots" />
							</div>
						</div>
					</div>
					<div class="col-md-5">

					</div>
				</div>
			</div>
			<div class="border-top">
				<div class="card-body">
					<x-input type="hidden" name="uuid" value="{{ $brand->uuid }}" />
					<button type="submit" class="btn btn-primary">Submit</button>
				</div>
			</div>
		</form>
	</div>
</x-admin-layout>