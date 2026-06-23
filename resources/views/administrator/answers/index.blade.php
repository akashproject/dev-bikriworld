<x-admin-layout>
	@if($answers)
		<div class="card">
			<div class="card-header d-flex flex-wrap justify-content-between gap-3">
				<div class="card-title mb-0 me-1">
					<h5 class="mb-1"> {{ count($answers) }} Records found</h5>
				</div>
				<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap mb-3" >
					<div class="position-relative">
						@can('create')
						<a class="btn create-new btn-primary" href="{{ route('admin-add-answer') }}">
							<span>
								<span class="d-flex align-items-center gap-2">
									<i class="icon-base bx bx-plus icon-sm"></i> 
									<span class="d-none d-sm-inline-block">Add New Record</span>
								</span>
							</span>
						</a> 
						@endcan
						<a class="btn create-new btn-danger" href="{{ route('admin-trash-answers') }}">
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
				<div class="d-flex justify-content-between align-items-center gap-3 flex-wrap mb-3" >
					<div>
						<form method="GET" action="{{ route('admin-answers') }}" class="d-flex gap-2 align-items-center">
							<select name="question_id" class="form-select select2" onchange="this.form.submit()">
								<option value="">Filter by Question</option>
								@foreach ($questions as $question)
									<option value="{{ $question->id }}" {{ request('question_id') == $question->id ? 'selected' : '' }}>{{ $question->name }}</option>
								@endforeach
							</select>
							@if (request('search'))
								<input type="hidden" name="search" value="{{ request('search') }}">
							@endif
						</form>
					</div>
					<div>
						<form method="GET" action="{{ route('admin-answers') }}" class="position-relative">
							<div class="input-group input-group-merge">
								<span class="input-group-text" id="basic-addon-search31"><i class="bx bx-search"></i></span>
								<input type="text" name="search" class="form-control" placeholder="Search..." aria-label="Search..." value="{{ request('search') }}">
								@if (request('question_id'))
									<input type="hidden" name="question_id" value="{{ request('question_id') }}">
								@endif
							</div>
						</form>
					</div>
				</div>
				<div class="table-responsive">
					<table class="table table-striped">
						<thead>
							<tr>
								<th>Name</th>
								<th>Question</th>
								<th>Icon</th>
								<th>Created At</th>
								<th>Actions</th>
							</tr>
						</thead>
						<tbody>
							@foreach ($answers as $value)
							<tr>
								<td>{{ $value->name }}</td>
								<td>{{ $value->question ? $value->question->name : 'N/A' }}</td>
								<td>
									@if($value->icon)
										@if(strpos($value->icon, '/') !== false || strpos($value->icon, '.') !== false)
											<img src="{{ url($value->icon) }}" alt="icon" style="width: 32px; height: 32px; object-fit: contain;" class="border rounded p-1">
										@else
											<span class="badge bg-label-secondary"><i class="{{ $value->icon }} me-1"></i> {{ $value->icon }}</span>
										@endif
									@else
										<span class="text-muted">None</span>
									@endif
								</td>
								<td>{{ $value->created_at ? $value->created_at->format("d M, Y") : 'N/A' }}</td>
								<td>
									<div class="d-inline-block text-nowrap d-flex">
										@can('update')
										<a href="{{ route('admin-view-answer', $value->uuid) }}" class="btn btn-sm btn-icon">
											<i class="bx bx-edit"></i>
										</a>
										@endcan
										@can('delete')
										<form action="{{ route('admin-delete-answer') }}" method="POST" onsubmit="return confirm('Are you sure to delete this answer?')">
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
				<div class="d-flex justify-content-center mt-3">
					{{ $answers->links() }}
				</div>
			</div>
		</div>
	@endif
</x-admin-layout>
