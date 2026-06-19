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
					<button type="button" class="nav-link active" role="tab" data-bs-toggle="tab"
						data-bs-target="#navs-pills-justified-home" aria-controls="navs-pills-justified-home"
						aria-selected="true">
						<i class="tf-icons bx bx-home"></i> Device Info
					</button>
				</li>
				<li class="nav-item">
					<button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
						data-bs-target="#navs-pills-justified-profile" aria-controls="navs-pills-justified-profile"
						aria-selected="false">
						<i class="tf-icons bx bx-user"></i> Variant Info
					</button>
				</li>
			</ul>
			<div class="tab-content">
				<div class="tab-pane fade show active" id="navs-pills-justified-home" role="tabpanel">
					<form class="form-horizontal" method="post" action="{{ route('admin-update-device') }}">
						@csrf
						@method('PUT')
						<div class="row">
							<div class="col-md-7">
								<div class="form-group row mb-2">
									<x-label for="item_id" value="{{ __('Item') }}" />
									<div class="col-sm-9">
										<x-select name="item_id" id="item_id" class="select2 form-control custom-select"
											style="width: 100%; height:36px;">
											<option value="">Select Item</option>
											@foreach($items as $item)
												<option value="{{ $item->id }}" {{ ($item->id == $device->item_id) ? 'selected' : '' }}> {{ $item->name }} </option>
											@endforeach
										</x-select>
									</div>
								</div>
								<div class="form-group row mb-2">
									<x-label for="title" value="{{ __('Title') }}" />
									<div class="col-sm-9">
										<x-input type="text" name="title" id="title" placeholder="Enter Title Here"
											:value="old('title', $device->title)" required autofocus
											autocomplete="title" />
									</div>
								</div>
								<div class="form-group row mb-2">
									<x-label for="slug" value="{{ __('Slug') }}" />
									<div class="col-sm-9">
										<x-input type="text" name="slug" id="slug" placeholder="Enter Slug Here"
											:value="old('slug', $device->slug)" required autofocus
											autocomplete="slug" />
									</div>
								</div>

								<div class="form-group row mb-2">
									<x-label for="excerpt" value="{{ __('Excerpt') }}" />
									<div class="col-sm-9">
										<x-textarea class="form-control editor" name="excerpt" id="excerpt"
											placeholder="Enter Excerpt Here"
											autofocus>{{ old('excerpt', $device->excerpt) }}</x-textarea>
									</div>
								</div>

								<div class="form-group row mb-2">
									<x-label for="description" value="{{ __('Description') }}" />
									<div class="col-sm-9">
										<x-textarea class="form-control editor" name="description" id="description"
											placeholder="Enter description Here"
											autofocus>{{ old('description', $device->description) }}</x-textarea>
									</div>
								</div>
								<div class="form-group row mb-2">
									<x-label for="max_price" value="{{ __('Max Price') }}" />
									<div class="col-sm-9">
										<x-input type="number" name="max_price" id="max_price" placeholder="Enter Mrp Here"
											:value="old('max_price', $device->max_price)" required autofocus autocomplete="max_price" />
									</div>
								</div>
							</div>
							<div class="col-md-5">
								<div class="form-group row mb-2">
									<x-label for="state" value="{{ __('Status') }}" />
									<div class="col-sm-9">
										<x-select name="status" id="status" class="select2 form-control custom-select"
											style="width: 100%; height:36px;">
											<option value="">Select Status</option>
											<option value="1" {{ ($device->status == '1') ? 'selected' : '' }}> Publish
											</option>
											<option value="0" {{ ($device->status == '0') ? 'selected' : '' }}> Private
											</option>
										</x-select>
									</div>
								</div>
								<div class="form-group row mb-2">
									<x-label for="featured_image" value="{{ __('Featured Image') }}" />
									<div class="col-sm-8 text-page">
										<a href="#imageBox" class="image-profile open-popup-link">
											<img src="{{ ($device->featured_image != null) ? url($device->featured_image) : 'https://dummyimage.com/150x150?text=Add%20Image' }}"
												alt="" style="width:100%">
											<x-input type="hidden" name="featured_image" id="featured_image"
												:value="old('featured_image', $device->featured_image)" />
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
											:value="old('title', $device->title)" autofocus autocomplete="title" />
									</div>
								</div>

								<div class="form-group row mb-2">
									<x-label for="meta_description" value="{{ __('Meta Description') }}" />
									<div class="col-sm-9">
										<x-textarea class="form-control" name="meta_description" id="meta_description"
											placeholder="Enter Meta Description Here">{{ old('meta_description', $device->meta_description) }}</x-textarea>
									</div>

								</div>

								<div class="form-group row mb-2">
									<x-label for="schema" value="{{ __('Schema Code') }}" />
									<div class="col-sm-9">
										<x-textarea class="form-control" name="schema" id="schema"
											placeholder="Enter Schema Code">{{ old('schema', $device->schema) }}</x-textarea>

									</div>

								</div>

								<div class="form-group row mb-2">
									<x-label for="utm_campaign" value="{{ __('Campaign') }}" />
									<div class="col-sm-9">
										<x-input type="text" name="utm_campaign" id="utm_campaign"
											placeholder="Enter Utm Campaign Here" :value="old('utm_campaign', $device->utm_campaign)" autofocus autocomplete="utm_campaign" />
									</div>
								</div>



								<div class="form-group row mb-2">
									<x-label for="utm_source" value="{{ __('Source') }}" />
									<div class="col-sm-9">
										<x-input type="text" name="utm_source" id="utm_source"
											placeholder="Enter Utm Source Here" :value="old('utm_source', $device->utm_source)" autofocus autocomplete="utm_source" />
									</div>

								</div>

								<div class="form-group row mb-2">
									<x-label for="lead_type" value="{{ __('Communication Medium') }}" />
									<div class="col-sm-9">
										<x-input type="text" name="lead_type" id="lead_type"
											placeholder="Enter Utm Campaign Here" :value="old('lead_type', $device->lead_type)" autofocus autocomplete="lead_type" />
									</div>
								</div>

								<div class="form-group row mb-2">
									<x-label for="robots" value="{{ __('Robots Content') }}" />
									<div class="col-sm-9">
										<x-input type="text" name="robots" id="robots"
											placeholder="Enter Robots Content Here" :value="old('robots', $device->robots)" autofocus autocomplete="robots" />
									</div>
								</div>
							</div>
						</div>
						<div class="border-top">
							<div class="">
								<x-input type="hidden" name="uuid" :value="$device->uuid" />
								<button type="submit" class="btn btn-primary">Update</button>
							</div>
						</div>
					</form>
				</div>
				<div class="tab-pane fade" id="navs-pills-justified-profile" role="tabpanel">
					<div class="card">
						@if($device->configurations && $device->configurations->count() > 0)
							<form method="POST" action="{{ route('admin-bulk-update-configurations') }}">
								@csrf
								@method('PUT')
								<div class="card-header d-flex flex-wrap justify-content-between gap-3">
									<div class="card-title mb-0 me-1">
										<h5 class="mb-1"> Existing Configurations </h5>
										<small class="text-muted">Edit configuration prices inline, then click Update
											All</small>
									</div>
									<div class="d-flex justify-content-md-end align-items-center gap-2 flex-wrap mb-3">
										<button type="submit" class="btn btn-primary">
											<span class="d-flex align-items-center gap-2">
												<i class="bx bx-save icon-sm"></i>
												<span class="d-none d-sm-inline-block">Update All</span>
											</span>
										</button>
										<button type="button" class="btn btn-danger" onclick="deleteAllConfigurations()">
											<span class="d-flex align-items-center gap-2">
												<i class="bx bx-trash icon-sm"></i>
												<span class="d-none d-sm-inline-block">Delete All</span>
											</span>
										</button>
									</div>
								</div>
								<div class="table-responsive text-nowrap mb-4">
									<table id="configurations-table" class="table table-striped table-bordered align-middle">
										<thead>
											<tr>
												<th class="sortable" data-sort="index" style="width: 50px; cursor: pointer;"># <i class="bx bx-sort text-muted ms-1"></i></th>
												<th class="sortable" data-sort="attributes" style="cursor: pointer;">Attributes <i class="bx bx-sort text-muted ms-1"></i></th>
												<th class="sortable" data-sort="price" style="cursor: pointer;">Price <i class="bx bx-sort text-muted ms-1"></i></th>
												<th style="width: 100px;">Actions</th>
											</tr>
										</thead>
										<tbody>
											@foreach($device->configurations as $configuration)
												<tr>
													<td>
														<code>{{ $loop->iteration }}</code>
														<input type="hidden" name="configurations[{{ $configuration->id }}][id]"
															value="{{ $configuration->id }}">
													</td>
													<td>
														@if(is_array($configuration->attributes))
															@foreach($configuration->attributes as $key => $val)
																<span class="badge bg-label-primary me-1">{{ $key }}: {{ $val }}</span>
															@endforeach
														@else
															{{ $configuration->attributes }}
														@endif
													</td>
													<td>
														<input type="number" name="configurations[{{ $configuration->id }}][price]"
															class="form-control form-control-sm" value="{{ $configuration->price }}"
															min="0" required style="width: 150px;">
													</td>
													<td>
														<div class="d-inline-block text-nowrap d-flex">
															@can('delete')
																<button type="button"
																	class="btn btn-sm btn-icon text-danger border-0 p-0"
																	onclick="deleteConfiguration('{{ $configuration->uuid }}')"
																	title="Delete Configuration">
																	<i class="bx bx-trash"></i>
																</button>
															@endcan
														</div>
													</td>
												</tr>
											@endforeach
										</tbody>
									</table>
								</div>
							</form>
						@else
							<div class="card-header">
								<h5 class="mb-1"> Existing Configurations </h5>
							</div>
							<div class="alert alert-info mx-4 mb-4">No configurations created yet for this device.</div>
						@endif

						<hr class="my-4">

						<div class="card-body">
							<h4 class="card-title mb-1">Generate Variants</h4>
							<p class="text-muted mb-4">Select the attributes and choose the variation values you
								want to combine. A variant will be generated for every combination of the selected
								values (default stock = 0).</p>

							<form class="form-horizontal" method="POST"
								action="{{ route('admin-generate-device-configurations') }}">
								@csrf
								<input type="hidden" name="device_id" value="{{ $device->id }}" />
								<div class="row">
									@foreach($attributes as $attribute)
										<div class="col-md-6 mb-3">
											<div class="card h-100 border p-3 shadow-none config-card">
												<div class="form-check form-switch mb-3">
													<input class="form-check-input config-toggle-btn" type="checkbox"
														name="attributes[]" value="{{ $attribute->id }}"
														id="attribute_{{ $attribute->id }}">
													<label class="form-check-label fw-bold text-primary"
														for="attribute_{{ $attribute->id }}">
														{{ $attribute->name }}
													</label>
												</div>
												<div class="variation-select-container" style="display: none;">
													<select name="attribute_variations[{{ $attribute->id }}][]"
														class="form-control select2-multi-generate" multiple="multiple"
														style="width: 100%;" disabled>
														@foreach($attribute->variations as $val)
															<option value="{{ $val->name }}">{{ $val->name }}</option>
														@endforeach
													</select>
													<small class="text-muted mt-1 d-block">Search and select one or more
														values.</small>
												</div>
											</div>
										</div>
									@endforeach
								</div>
								<div class="pt-3">
									<button type="submit" class="btn btn-success">
										<i class="bx bx-cog me-1"></i> Generate Combinations
									</button>
								</div>
							</form>
						</div>
					</div>

					<!-- Hidden Delete Form to avoid nested forms -->
					<form id="delete-configuration-form" action="{{ route('admin-delete-device-configuration') }}" method="POST"
						style="display: none;">
						@csrf
						@method('DELETE')
						<input type="hidden" name="uuid" id="delete-configuration-uuid">
					</form>
					<!-- Hidden Delete All Form -->
					<form id="delete-all-configurations-form" action="{{ route('admin-delete-all-device-configurations') }}"
						method="POST" style="display: none;">
						@csrf
						@method('DELETE')
						<input type="hidden" name="device_id" value="{{ $device->id }}">
					</form>

				</div>
			</div>
		</div>
	</div>

	@section('style')
	<style>
		th.sortable {
			user-select: none;
			transition: background-color 0.15s ease-in-out;
		}
		th.sortable:hover {
			background-color: rgba(67, 89, 113, 0.05) !important;
		}
	</style>
	@endsection

	@section('script')
	<script>
		const deleteConfiguration = (uuid) => {
			if (confirm('Are you sure you want to delete this configuration?')) {
				document.getElementById('delete-configuration-uuid').value = uuid;
				document.getElementById('delete-configuration-form').submit();
			}
		}

		jQuery(document).ready(function() {
			let currentSortCol = null;
			let currentSortOrder = 'asc'; // 'asc' or 'desc'

			jQuery('#configurations-table th.sortable').click(function() {
				const table = jQuery(this).closest('table');
				const tbody = table.find('tbody');
				const rows = tbody.find('tr').get();
				const colType = jQuery(this).data('sort');
				
				// Toggle sort order
				if (currentSortCol === colType) {
					currentSortOrder = currentSortOrder === 'asc' ? 'desc' : 'asc';
				} else {
					currentSortCol = colType;
					currentSortOrder = 'asc';
				}

				// Update indicators
				table.find('thead th i').removeClass('bx-sort-up bx-sort-down').addClass('bx-sort text-muted');
				const icon = jQuery(this).find('i');
				icon.removeClass('bx-sort text-muted');
				if (currentSortOrder === 'asc') {
					icon.addClass('bx-sort-up text-primary');
				} else {
					icon.addClass('bx-sort-down text-primary');
				}

				rows.sort(function(a, b) {
					let valA, valB;

					if (colType === 'index') {
						valA = parseInt(jQuery(a).find('td:eq(0) code').text().trim()) || 0;
						valB = parseInt(jQuery(b).find('td:eq(0) code').text().trim()) || 0;
					} else if (colType === 'attributes') {
						valA = jQuery(a).find('td:eq(1)').text().trim().toLowerCase();
						valB = jQuery(b).find('td:eq(1)').text().trim().toLowerCase();
					} else if (colType === 'price') {
						valA = parseFloat(jQuery(a).find('td:eq(2) input').val()) || 0;
						valB = parseFloat(jQuery(b).find('td:eq(2) input').val()) || 0;
					}

					if (valA < valB) return currentSortOrder === 'asc' ? -1 : 1;
					if (valA > valB) return currentSortOrder === 'asc' ? 1 : -1;
					return 0;
				});

				// Re-append sorted rows to tbody
				jQuery.each(rows, function(index, row) {
					tbody.append(row);
				});
			});
		});
	</script>
	@endsection
</x-admin-layout>