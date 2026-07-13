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
				<li class="nav-item">
					<button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
						data-bs-target="#navs-pills-question-set" aria-controls="navs-pills-question-set"
						aria-selected="false">
						<i class="tf-icons bx bx-user"></i> Question Set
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
							<form id="bulk-update-configurations-form" method="POST" action="{{ route('admin-bulk-update-configurations') }}">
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
										<tbody id="configurations-table-body">
											<!-- Will be populated dynamically by JS -->
										</tbody>
									</table>
								</div>
								<div class="d-flex justify-content-between align-items-center flex-wrap px-4 py-2 border-top">
									<div id="pagination-info" class="text-muted small">Showing 0 to 0 of 0 entries</div>
									<nav aria-label="Page navigation">
										<ul id="pagination-links" class="pagination pagination-sm mb-0">
											<!-- Pagination buttons will be dynamically generated here -->
										</ul>
									</nav>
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
				<div class="tab-pane fade" id="navs-pills-question-set" role="tabpanel">
					<div class="row">
						<div class="col-md-12">
							<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 pb-2 border-bottom">
								<div>
									<h5 class="mb-1 text-primary">Question Set & Price Calculation Rules</h5>
									<small class="text-muted">Preserve multiple question set conditions and define operators/prices.</small>
								</div>
									<form action="{{ route('admin-delete-all-device-conditions') }}" method="POST" id="clear-conditions-form" onsubmit="return confirm('Are you sure you want to delete all saved conditions for the selected question set? This cannot be undone.');" class="d-inline">
										@csrf
										@method('DELETE')
										<input type="hidden" name="device_id" value="{{ $device->id }}">
										<input type="hidden" name="question_set_id" id="clear-question-set-id" value="{{ $device->question_set_id }}">
										<button type="submit" class="btn btn-danger btn-sm" id="clear-conditions-btn" style="display: none;">
											<i class="bx bx-trash icon-sm"></i>
											<span>Clear Question Set Conditions</span>
										</button>
									</form>
							</div>
							<form class="form-horizontal" method="post" action="{{ route('admin-assign-device-questions') }}">
								@csrf
								<input type="hidden" name="device_id" value="{{ $device->id }}">
								<div class="row">
									<div class="col-md-7">
										<div class="form-group row mb-2">
											<x-label for="question_set_id" value="{{ __('Question Set') }}" />
											<div class="col-sm-9">
												<x-select name="question_set_id" id="question_set_id" class="select2 form-control custom-select"
													style="width: 100%; height:36px;">
													<option value="">Select Question Set</option>
													@foreach($questionSets as $questionSet)
														<option value="{{ $questionSet->id }}" {{ ($questionSet->id == $device->question_set_id) ? 'selected' : '' }}> {{ $questionSet->name }} </option>
													@endforeach
												</x-select>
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
									</div>
								</div>
								<!-- Questions and Answers Table -->
								<div class="mt-4" id="questions-table-container" style="display: none;">
									<h5 class="mb-3 text-primary">Questions and Answers Settings</h5>
									<div class="table-responsive text-nowrap">
										<table class="table table-bordered table-striped align-middle" id="questions-answers-table">
											<thead>
												<tr>
													<th>Question</th>
													<th>Answer</th>
													<th style="width: 250px;">Operator</th>
													<th style="width: 200px;">Price</th>
												</tr>
											</thead>
											<tbody>
												<!-- Dynamic rows will be inserted here -->
											</tbody>
										</table>
									</div>
								</div>
								<div class="pt-3">
									<button type="submit" class="btn btn-primary">
										<i class="bx bx-save me-1"></i> Save Questions & Conditions
									</button>
								</div>
							</form>
						</div>
					</div>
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
		#questions-table-container {
			animation: fadeIn 0.4s ease-in-out;
		}
		@keyframes fadeIn {
			from { opacity: 0; transform: translateY(10px); }
			to { opacity: 1; transform: translateY(0); }
		}
		#questions-answers-table th {
			background: linear-gradient(135deg, #696cff 0%, #435971 100%);
			color: #fff;
			font-weight: 600;
			text-transform: uppercase;
			font-size: 0.85rem;
			letter-spacing: 0.5px;
		}
		#questions-answers-table tbody tr {
			transition: background-color 0.2s ease;
		}
		#questions-answers-table tbody tr:hover {
			background-color: rgba(105, 108, 255, 0.04) !important;
		}
		#questions-answers-table .form-select,
		#questions-answers-table .form-control {
			border-radius: 6px;
			border: 1px solid #d9dee3;
			transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
		}
		#questions-answers-table .form-select:focus,
		#questions-answers-table .form-control:focus {
			border-color: #696cff;
			box-shadow: 0 0 0.25rem rgba(105, 108, 255, 0.25);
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
			// Paginated configurations logic
			const configurations = @json($device->configurations).map((config, index) => {
				return {
					...config,
					originalIndex: index + 1
				};
			});
			const canDelete = @can('delete') true @else false @endcan;

			let currentPage = 1;
			const itemsPerPage = 50;

			const renderTable = (page) => {
				const tbody = jQuery('#configurations-table-body');
				tbody.empty();

				const start = (page - 1) * itemsPerPage;
				const end = start + itemsPerPage;
				const pageItems = configurations.slice(start, end);

				if (pageItems.length === 0) {
					tbody.append('<tr><td colspan="4" class="text-center">No configurations found.</td></tr>');
					return;
				}

				pageItems.forEach((config) => {
					let attrHtml = '';
					if (typeof config.attributes === 'object' && config.attributes !== null) {
						for (const [key, val] of Object.entries(config.attributes)) {
							attrHtml += `<span class="badge bg-label-primary me-1">${key}: ${val}</span>`;
						}
					} else {
						attrHtml = config.attributes || '';
					}

					let deleteBtnHtml = '';
					if (canDelete) {
						deleteBtnHtml = `
							<div class="d-inline-block text-nowrap d-flex">
								<button type="button"
									class="btn btn-sm btn-icon text-danger border-0 p-0"
									onclick="deleteConfiguration('${config.uuid}')"
									title="Delete Configuration">
									<i class="bx bx-trash"></i>
								</button>
							</div>
						`;
					}

					const row = `
						<tr>
							<td>
								<code>${config.originalIndex}</code>
							</td>
							<td>
								${attrHtml}
							</td>
							<td>
								<input type="number" class="form-control form-control-sm config-price-input"
									data-id="${config.id}" value="${config.price}"
									min="0" required style="width: 150px;">
							</td>
							<td>
								${deleteBtnHtml}
							</td>
						</tr>
					`;
					tbody.append(row);
				});

				renderPagination(configurations.length, page, itemsPerPage);
			};

			const renderPagination = (totalItems, currentPage, itemsPerPage) => {
				const totalPages = Math.ceil(totalItems / itemsPerPage);
				const container = jQuery('#pagination-links');
				const infoContainer = jQuery('#pagination-info');
				container.empty();

				if (totalItems === 0) {
					infoContainer.text('Showing 0 to 0 of 0 entries');
					return;
				}

				const startEntry = (currentPage - 1) * itemsPerPage + 1;
				const endEntry = Math.min(currentPage * itemsPerPage, totalItems);
				infoContainer.text(`Showing ${startEntry} to ${endEntry} of ${totalItems} entries`);

				if (totalPages <= 1) return;

				// Previous Button
				const prevClass = currentPage === 1 ? 'disabled' : '';
				container.append(`
					<li class="page-item ${prevClass}">
						<button type="button" class="page-link" onclick="changePage(${currentPage - 1})" aria-label="Previous">
							<span aria-hidden="true">&laquo;</span>
						</button>
					</li>
				`);

				// Page Numbers
				const windowSize = 2;
				let startPage = Math.max(1, currentPage - windowSize);
				let endPage = Math.min(totalPages, currentPage + windowSize);

				if (startPage > 1) {
					container.append(`
						<li class="page-item">
							<button type="button" class="page-link" onclick="changePage(1)">1</button>
						</li>
					`);
					if (startPage > 2) {
						container.append(`<li class="page-item disabled"><span class="page-link">...</span></li>`);
					}
				}

				for (let i = startPage; i <= endPage; i++) {
					const activeClass = i === currentPage ? 'active' : '';
					container.append(`
						<li class="page-item ${activeClass}">
							<button type="button" class="page-link" onclick="changePage(${i})">${i}</button>
						</li>
					`);
				}

				if (endPage < totalPages) {
					if (endPage < totalPages - 1) {
						container.append(`<li class="page-item disabled"><span class="page-link">...</span></li>`);
					}
					container.append(`
						<li class="page-item">
							<button type="button" class="page-link" onclick="changePage(${totalPages})">${totalPages}</button>
						</li>
					`);
				}

				// Next Button
				const nextClass = currentPage === totalPages ? 'disabled' : '';
				container.append(`
					<li class="page-item ${nextClass}">
						<button type="button" class="page-link" onclick="changePage(${currentPage + 1})" aria-label="Next">
							<span aria-hidden="true">&raquo;</span>
						</button>
					</li>
				`);
			};

			window.changePage = function(page) {
				const totalPages = Math.ceil(configurations.length / itemsPerPage);
				if (page < 1 || page > totalPages) return;
				currentPage = page;
				renderTable(currentPage);
			};

			// Handle input price change in memory array
			jQuery('#configurations-table').on('change input', '.config-price-input', function() {
				const id = jQuery(this).data('id');
				const val = parseInt(jQuery(this).val()) || 0;
				const config = configurations.find(c => c.id == id);
				if (config) {
					config.price = val;
				}
			});

			// Intercept Form Submit to append all configuration fields
			jQuery('#bulk-update-configurations-form').on('submit', function(e) {
				const form = this;
				// Remove any existing dynamic hidden inputs to avoid duplication
				jQuery(form).find('.dynamic-config-input').remove();

				// Append all configurations as hidden inputs
				configurations.forEach(config => {
					jQuery(form).append(`<input type="hidden" class="dynamic-config-input" name="configurations[${config.id}][id]" value="${config.id}">`);
					jQuery(form).append(`<input type="hidden" class="dynamic-config-input" name="configurations[${config.id}][price]" value="${config.price}">`);
				});
			});

			// Initial render
			if (configurations.length > 0) {
				renderTable(1);
			}

			// Question set selection logic
			const questionSetSelect = jQuery('#question_set_id');
			const tableContainer = jQuery('#questions-table-container');
			const tableBody = jQuery('#questions-answers-table tbody');
			const deviceId = '{{ $device->id }}';

			const loadQuestionsAndAnswers = (setId) => {
				if (!setId) {
					tableContainer.hide();
					tableBody.empty();
					jQuery('#clear-question-set-id').val('');
					jQuery('#clear-conditions-btn').hide();
					return;
				}

				jQuery('#clear-question-set-id').val(setId);
				jQuery('#clear-conditions-btn').show();

				jQuery.ajax({
					url: '{{ route("admin-get-questions-by-set-id") }}',
					type: 'POST',
					data: {
						_token: '{{ csrf_token() }}',
						question_set_id: setId,
						device_id: deviceId
					},
					success: function(response) {
						if (response.success) {
							tableBody.empty();
							if (response.questions.length === 0) {
								tableBody.append('<tr><td colspan="4" class="text-center">No questions found in this set.</td></tr>');
								tableContainer.show();
								return;
							}

							response.questions.forEach(function(question) {
								const answersCount = question.answers.length;
								if (answersCount === 0) {
									return;
								}

								question.answers.forEach(function(answer, index) {
									let row = '<tr>';
									
									if (index === 0) {
										row += `<td rowspan="${answersCount}" class="align-middle fw-semibold">${question.name}</td>`;
									}

									row += `<td class="align-middle">${answer.name}</td>`;

									const existingOp = answer.existing_condition ? answer.existing_condition.operator : '';
									row += `<td>
										<select name="conditions[${answer.id}][operator]" class="form-select form-select-sm">
											<option value="">Select Operator</option>
											<option value="+" ${existingOp === '+' ? 'selected' : ''}>Sum (+)</option>
											<option value="-" ${existingOp === '-' || existingOp === '-' ? 'selected' : ''}>Subtract (-)</option>
											<option value="*" ${existingOp === '*' ? 'selected' : ''}>Multiply (*)</option>
											<option value="/" ${existingOp === '/' || existingOp === '/' ? 'selected' : ''}>Divide (/)</option>
										</select>
									</td>`;

									const existingPrice = answer.existing_condition ? answer.existing_condition.price : '';
									row += `<td>
										<input type="number" name="conditions[${answer.id}][price]" class="form-control form-control-sm" value="${existingPrice}" placeholder="0.00" min="0" step="any">
									</td>`;

									row += '</tr>';
									tableBody.append(row);
								});
							});
							tableContainer.show();
						} else {
							alert('Failed to load questions: ' + response.message);
						}
					},
					error: function(xhr) {
						alert('An error occurred while loading questions.');
					}
				});
			};

			questionSetSelect.on('change', function() {
				loadQuestionsAndAnswers(jQuery(this).val());
			});

			if (questionSetSelect.val()) {
				loadQuestionsAndAnswers(questionSetSelect.val());
			}

			let currentSortCol = null;
			let currentSortOrder = 'asc'; // 'asc' or 'desc'

			jQuery('#configurations-table th.sortable').click(function() {
				const table = jQuery(this).closest('table');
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

				configurations.sort(function(a, b) {
					let valA, valB;

					if (colType === 'index') {
						valA = a.originalIndex;
						valB = b.originalIndex;
					} else if (colType === 'attributes') {
						valA = typeof a.attributes === 'object' ? JSON.stringify(a.attributes).toLowerCase() : String(a.attributes).toLowerCase();
						valB = typeof b.attributes === 'object' ? JSON.stringify(b.attributes).toLowerCase() : String(b.attributes).toLowerCase();
					} else if (colType === 'price') {
						valA = parseFloat(a.price) || 0;
						valB = parseFloat(b.price) || 0;
					}

					if (valA < valB) return currentSortOrder === 'asc' ? -1 : 1;
					if (valA > valB) return currentSortOrder === 'asc' ? 1 : -1;
					return 0;
				});

				// Re-render current page
				renderTable(currentPage);
			});
		});
	</script>
	@endsection
</x-admin-layout>