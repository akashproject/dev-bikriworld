<x-admin-layout>
	<div class="card">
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
			<ul class="nav nav-pills flex-column flex-md-row mb-3" role="tablist">
				<li class="nav-item">
					<button
						type="button"
						class="nav-link active"
						role="tab"
						data-bs-toggle="tab"
						data-bs-target="#navs-pills-justified-home"
						aria-controls="navs-pills-justified-home"
						aria-selected="true"
					>
						<i class="tf-icons bx bx-home"></i> Product Info
					</button>
				</li>
				<li class="nav-item">
					<button
						type="button"
						class="nav-link"
						role="tab"
						data-bs-toggle="tab"
						data-bs-target="#navs-pills-justified-profile"
						aria-controls="navs-pills-justified-profile"
						aria-selected="false"
					>
						<i class="tf-icons bx bx-user"></i> Variant Info
					</button>
				</li>
			</ul>
			<div class="tab-content">
				<div class="tab-pane fade show active" id="navs-pills-justified-home" role="tabpanel">
					<form class="form-horizontal" method="post" action="{{ route('admin-update-product') }}">
						@csrf
						@method('PUT')
						<div class="row">
							<div class="col-md-7" >
								<div class="form-group row mb-2">
									<x-label for="item_id" value="{{ __('Item') }}" />
									<div class="col-sm-9">
										<x-select name="item_id" id="item_id" class="select2 form-control custom-select" style="width: 100%; height:36px;">	
											<option value="">Select Item</option>
											@foreach($items as $item)
												<option value="{{ $item->id }}" {{ ($item->id == $product->item_id) ? 'selected' : '' }}> {{ $item->name }} </option>
											@endforeach
										</x-select>
									</div>
								</div>
								<div class="form-group row mb-2">
									<x-label for="title" value="{{ __('Title') }}" />
									<div class="col-sm-9">
										<x-input type="text" name="title" id="title" placeholder="Enter Title Here" :value="old('title',$product->title)" required autofocus autocomplete="title" />
									</div>
								</div>
								<div class="form-group row mb-2">
									<x-label for="slug" value="{{ __('Slug') }}" />
									<div class="col-sm-9">
										<x-input type="text" name="slug" id="slug" placeholder="Enter Slug Here" :value="old('slug',$product->slug)" required autofocus autocomplete="slug" />
									</div>
								</div>

								<div class="form-group row mb-2">
									<x-label for="excerpt" value="{{ __('Excerpt') }}" />
									<div class="col-sm-9">
										<x-textarea class="form-control editor" name="excerpt" id="excerpt" placeholder="Enter Excerpt Here" autofocus >{{ old('excerpt',$product->excerpt) }}</x-textarea>
									</div>
								</div>

								<div class="form-group row mb-2">
									<x-label for="description" value="{{ __('Description') }}" />
									<div class="col-sm-9">
										<x-textarea class="form-control editor" name="description" id="description" placeholder="Enter description Here" autofocus >{{ old('description',$product->description) }}</x-textarea>
									</div>
								</div>
								<div class="form-group row mb-2">
									<x-label for="mrp" value="{{ __('mrp') }}" />
									<div class="col-sm-9">
										<x-input type="number" name="mrp" id="mrp" placeholder="Enter Mrp Here" :value="old('mrp',$product->mrp)" required autofocus autocomplete="mrp" />
									</div>
								</div>
							</div>
							<div class="col-md-5">	
								<div class="form-group row mb-2">
									<x-label for="state" value="{{ __('Status') }}" />
									<div class="col-sm-9">
										<x-select name="status" id="status" class="select2 form-control custom-select" style="width: 100%; height:36px;">	
											<option value="">Select Status</option>
											<option value="1" {{ ($product->status == '1') ? 'selected' : '' }}> Publish</option>
											<option value="0" {{ ($product->status == '0') ? 'selected' : '' }}> Private </option>
										</x-select>
									</div>
								</div>
								<div class="form-group row mb-2">
									<x-label for="featured_image" value="{{ __('Featured Image') }}" />
									<div class="col-sm-8 text-page">
										<a href="#imageBox" class="image-profile open-popup-link">
											<img src="{{ ($product->featured_image != null) ? url($product->featured_image) : 'https://dummyimage.com/150x150?text=Add%20Image' }}" alt="" style="width:100%">
											<x-input type="hidden" name="featured_image" id="featured_image" :value="old('featured_image',$product->featured_image)" />	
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
										<x-input type="text" name="title" id="title" placeholder="Enter Title Here" :value="old('title',$product->title)" autofocus autocomplete="title" />
									</div>
								</div>

								<div class="form-group row mb-2">
									<x-label for="meta_description" value="{{ __('Meta Description') }}" />
									<div class="col-sm-9">
										<x-textarea class="form-control" name="meta_description" id="meta_description" placeholder="Enter Meta Description Here" >{{ old('meta_description',$product->meta_description) }}</x-textarea>
									</div>

								</div>

								<div class="form-group row mb-2">
									<x-label for="schema" value="{{ __('Schema Code') }}" />
									<div class="col-sm-9">
										<x-textarea class="form-control" name="schema" id="schema" placeholder="Enter Schema Code" >{{ old('schema',$product->schema) }}</x-textarea>

									</div>

								</div>

								<div class="form-group row mb-2">
									<x-label for="utm_campaign" value="{{ __('Campaign') }}" />
									<div class="col-sm-9">
										<x-input type="text" name="utm_campaign" id="utm_campaign" placeholder="Enter Utm Campaign Here" :value="old('utm_campaign',$product->utm_campaign)" autofocus autocomplete="utm_campaign" />
									</div>
								</div>



								<div class="form-group row mb-2">
									<x-label for="utm_source" value="{{ __('Source') }}" />
									<div class="col-sm-9">
										<x-input type="text" name="utm_source" id="utm_source" placeholder="Enter Utm Source Here" :value="old('utm_source',$product->utm_source)" autofocus autocomplete="utm_source" />
									</div>

								</div>

								<div class="form-group row mb-2">
									<x-label for="lead_type" value="{{ __('Communication Medium') }}" />
									<div class="col-sm-9">
										<x-input type="text" name="lead_type" id="lead_type" placeholder="Enter Utm Campaign Here" :value="old('lead_type',$product->lead_type)" autofocus autocomplete="lead_type" />
									</div>
								</div>

								<div class="form-group row mb-2">
									<x-label for="robots" value="{{ __('Robots Content') }}" />
									<div class="col-sm-9">
									<x-input type="text" name="robots" id="robots" placeholder="Enter Robots Content Here" :value="old('robots',$product->robots)" autofocus autocomplete="robots" />
									</div>
								</div>
							</div>
						</div>
						<div class="border-top">
							<div class="">
								<x-input type="hidden" name="uuid" :value="$product->uuid" />
								<button type="submit" class="btn btn-primary">Update</button>
							</div>
						</div>
					</form>
				</div>
				<div class="tab-pane fade" id="navs-pills-justified-profile" role="tabpanel">
				<form class="form-horizontal" method="post" action="{{ route('admin-save-product-veriation') }}">
					@csrf
					<div id="product-variation-form">
						<div class="product-variation-row mb-3">
							<div class="row  mb-2">
								<div class="col-md-5">
									<div class="form-floating">
										<select name="configuration_id[]" id="configuration_id" class="form-control get-variations" onchange="getVariationsByConfigId(this.value)" required>
											<option value=""> Select Configuration </option>
											@foreach($configuration as $config)
											<option value="{{ $config->id }}">{{ $config->name }}</option>
											@endforeach
										</select>
										<x-label for="configuration_id" value="{{ __('Configuration') }}" />
									</div>
								</div>
								<div class="col-md-5">
									<div class="form-floating">
										<x-select name="variation_id[]" id="variation_id" class="form-control variation-select" required>
											<option value=""> Select Variation </option>
										</x-select>
										<x-label for="variation_id" value="{{ __('Variation') }}" />
									</div>
								</div>
								<div class="col-md-2">
									<div class="row mb-2">
										<button type="button" class="btn btn-primary addMoreVariation" onclick="addMoreVariation(this)">Add More</button>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-4">
									<div class="form-group row mb-2">
										<x-label for="price" value="{{ __('price') }}" />
										<div class="col-sm-9">
											<x-input type="number" name="price" id="price" placeholder="Enter price Here" :value="old('price',$product->price)" required autofocus autocomplete="price" />
										</div>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group row mb-2">
										<x-label for="quantity" value="{{ __('quantity') }}" />
										<div class="col-sm-9">
											<x-input type="number" name="quantity" id="quantity" placeholder="Enter quantity Here" :value="old('quantity',$product->quantity)" required autofocus autocomplete="quantity" />
										</div>
									</div>
								</div>
							</div>
							<div class="border-top">
								<div class="">
									<x-input type="hidden" name="id" :value="$product->id" />
									<button type="submit" class="btn btn-primary">Save</button>
								</div>
							</div>
						</div>
					</div>
				</form>
				</div>
			</div>
		</div>
	</div>
</x-admin-layout>
