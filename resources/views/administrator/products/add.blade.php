<x-admin-layout>
	<div class="card">
		<form class="form-horizontal" method="post" action="{{ route('admin-create-product') }}">
			@csrf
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
					<div class="col-md-7" >
						<div class="form-group row mb-2">
							<x-label for="item_id" value="{{ __('Item') }}" />
							<div class="col-sm-9">
								<x-select name="item_id" id="item_id" class="select2 form-control custom-select" style="width: 100%; height:36px;">	
									<option value="">Select Item</option>
									@foreach($items as $item)
										<option value="{{ $item->id }}" > {{ $item->name }} </option>
									@endforeach
								</x-select>
							</div>
						</div>
						<div class="form-group row mb-2">
							<x-label for="title" value="{{ __('Title') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="title" id="title" placeholder="Enter Title Here" :value="old('title')" required autofocus autocomplete="title" />
							</div>
						</div>
						<div class="form-group row mb-2">
							<x-label for="slug" value="{{ __('Slug') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="slug" id="slug" placeholder="Enter Slug Here" :value="old('slug')" required autofocus autocomplete="slug" />
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="excerpt" value="{{ __('Excerpt') }}" />
							<div class="col-sm-9">
								<x-textarea class="form-control editor" name="excerpt" id="excerpt" placeholder="Enter Excerpt Here" :value="old('excerpt')" autofocus autocomplete="excerpt" ></x-textarea>
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="description" value="{{ __('Description') }}" />
							<div class="col-sm-9">
								<x-textarea class="form-control editor" name="description" id="description" placeholder="Enter description Here" :value="old('description')" autofocus autocomplete="description" ></x-textarea>
							</div>
						</div>
						<div class="form-group row mb-2">
							<x-label for="mrp" value="{{ __('mrp') }}" />
							<div class="col-sm-9">
								<x-input type="number" name="mrp" id="mrp" placeholder="Enter Mrp Here" :value="old('mrp')" required autofocus autocomplete="mrp" />
							</div>
						</div>
					</div>

					<div class="col-md-5">	
						<div class="form-group row mb-2">
							<x-label for="state" value="{{ __('Status') }}" />
							<div class="col-sm-9">
								<x-select name="status" id="status" class="select2 form-control custom-select" style="width: 100%; height:36px;">	
									<option value="">Select Status</option>
									<option value="1" > Publish</option>
									<option value="0" > Private </option>
								</x-select>
							</div>
						</div>
						<div class="form-group row mb-2">
							<x-label for="featured_image" value="{{ __('Featured Image') }}" />
							<div class="col-sm-8 text-page">
								<a href="#imageBox" class="image-profile open-popup-link">
									<img src="https://dummyimage.com/150x150?text=Add%20Image" alt="" style="width:100%">
									<x-input type="hidden" name="featured_image" id="featured_image" />	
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
								<x-input type="text" name="title" id="title" placeholder="Enter Title Here" :value="old('title')" autofocus autocomplete="title" />
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="meta_description" value="{{ __('Meta Description') }}" />
							<div class="col-sm-9">
								<x-textarea class="form-control" name="meta_description" id="meta_description" placeholder="Enter Meta Description Here" >{{ old('meta_description') }}</x-textarea>
							</div>

						</div>

						<div class="form-group row mb-2">
							<x-label for="schema" value="{{ __('Schema Code') }}" />
							<div class="col-sm-9">
								<x-textarea class="form-control" name="schema" id="schema" placeholder="Enter Schema Code" >{{ old('schema') }}</x-textarea>

							</div>

						</div>

						<div class="form-group row mb-2">
							<x-label for="utm_campaign" value="{{ __('Campaign') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="utm_campaign" id="utm_campaign" placeholder="Enter Utm Campaign Here" :value="old('utm_campaign','google_organic')" autofocus autocomplete="utm_campaign" />
							</div>
						</div>



						<div class="form-group row mb-2">
							<x-label for="utm_source" value="{{ __('Source') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="utm_source" id="utm_source" placeholder="Enter Utm Source Here" :value="old('utm_source','seo')" autofocus autocomplete="utm_source" />
							</div>

						</div>

						<div class="form-group row mb-2">
							<x-label for="lead_type" value="{{ __('Communication Medium') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="lead_type" id="lead_type" placeholder="Enter Utm Campaign Here" :value="old('lead_type','dm')" autofocus autocomplete="lead_type" />
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="robots" value="{{ __('Robots Content') }}" />
							<div class="col-sm-9">
							<x-input type="text" name="robots" id="robots" placeholder="Enter Ad Page Pincode Here" :value="old('robots','index, follow')" autofocus autocomplete="robots" />
							</div>
						</div>
					</div>
					<div class="col-md-5" >
				
					</div>
				</div>
			</div>
			<div class="border-top">
				<div class="card-body">
					<button type="submit" class="btn btn-primary">Submit</button>
				</div>
			</div>
		</form>
	</div>

	@section('script')
	<script>
		$(document).ready(function() {
			// Initialize Select2 searchable dropdown for Item selection
			$('#item_id').select2({
				placeholder: "Select Item",
				allowClear: true,
				width: '100%'
			});

			// Trigger event/functionality on item selection
			$('#item_id').on('change select2:select', function(e) {
				var selectedItemId = $(this).val();
				var selectedItemText = $(this).find("option:selected").text().trim();
				
				if (selectedItemId) {
					console.log("Item Selected ID:", selectedItemId);
					console.log("Item Selected Name:", selectedItemText);

					// Example: Auto-fill Title if empty when item is selected
					if ($('#title').val() === '') {
						$('#title').val(selectedItemText);
					}
				}
			});
		});
	</script>
	@endsection
</x-admin-layout>