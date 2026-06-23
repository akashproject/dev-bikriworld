<x-admin-layout>
	<div class="card">
		<form class="form-horizontal" method="post" action="{{ route('admin-create-answer') }}" enctype="multipart/form-data">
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
				@if(session()->has('error'))
					<div class="alert alert-danger">
						{{ session()->get('error') }}
					</div>
				@endif

				<h4 class="card-title">General Options</h4>

				<div class="row">
					<div class="col-md-7">
						<div class="form-group row mb-4">
							<x-label for="question_id" value="{{ __('Question') }}" />
							<div class="col-sm-9">
								<select name="question_id" id="question_id" class="form-select select2" required>
									<option value="">Select Question</option>
									@foreach ($questions as $question)
										<option value="{{ $question->id }}" {{ old('question_id') == $question->id ? 'selected' : '' }}>{{ $question->name }}</option>
									@endforeach
								</select>
							</div>
						</div>
					</div>
				</div>

				<hr class="my-4">

				<div class="d-flex justify-content-between align-items-center mb-3">
					<h4 class="card-title mb-0">Answers</h4>
					<button type="button" class="btn btn-success btn-sm" id="add-more-btn">
						<i class="bx bx-plus me-1"></i> Add Row
					</button>
				</div>

				<div class="table-responsive">
					<table class="table table-bordered align-middle" id="answers-table">
						<thead>
							<tr class="table-light">
								<th style="width: 25%;">Name <span class="text-danger">*</span></th>
								<th style="width: 20%;">Icon (Image file)</th>
								<th style="width: 25%;">Excerpt</th>
								<th style="width: 25%;">Description</th>
								<th style="width: 5%;" class="text-center">Action</th>
							</tr>
						</thead>
						<tbody>
							@if(old('answers') && is_array(old('answers')))
								@foreach(old('answers') as $index => $answer)
									<tr>
										<td>
											<input type="text" name="answers[{{ $index }}][name]" class="form-control" placeholder="Enter Name" value="{{ $answer['name'] ?? '' }}" required />
										</td>
										<td>
											<input type="file" name="answers[{{ $index }}][icon]" class="form-control" accept="image/*" />
										</td>
										<td>
											<textarea name="answers[{{ $index }}][excerpt]" class="form-control" rows="2" placeholder="Enter Excerpt">{{ $answer['excerpt'] ?? '' }}</textarea>
										</td>
										<td>
											<textarea name="answers[{{ $index }}][description]" class="form-control" rows="2" placeholder="Enter Description">{{ $answer['description'] ?? '' }}</textarea>
										</td>
										<td class="text-center">
											<button type="button" class="btn btn-danger btn-sm remove-row"><i class="bx bx-trash"></i></button>
										</td>
									</tr>
								@endforeach
							@else
								<tr>
									<td>
										<input type="text" name="answers[0][name]" class="form-control" placeholder="Enter Name" required />
									</td>
									<td>
										<input type="file" name="answers[0][icon]" class="form-control" accept="image/*" />
									</td>
									<td>
										<textarea name="answers[0][excerpt]" class="form-control" rows="2" placeholder="Enter Excerpt"></textarea>
									</td>
									<td>
										<textarea name="answers[0][description]" class="form-control" rows="2" placeholder="Enter Description"></textarea>
									</td>
									<td class="text-center">
										<button type="button" class="btn btn-danger btn-sm remove-row"><i class="bx bx-trash"></i></button>
									</td>
								</tr>
							@endif
						</tbody>
					</table>
				</div>
			</div>

			<div class="border-top">
				<div class="card-body">
					<button type="submit" class="btn btn-primary">Submit</button>
                    <a href="{{ route('admin-answers') }}" class="btn btn-secondary ms-2">Back</a>
				</div>
			</div>
		</form>
	</div>

	@section('script')
	<script>
		$(document).ready(function() {
			$('#question_id').select2({
				placeholder: "Select Question",
				allowClear: true,
				width: '100%'
			});

			let rowIndex = {{ old('answers') && is_array(old('answers')) ? count(old('answers')) : 1 }};

			$('#add-more-btn').on('click', function() {
				let newRow = `
					<tr>
						<td>
							<input type="text" name="answers[${rowIndex}][name]" class="form-control" placeholder="Enter Name" required />
						</td>
						<td>
							<input type="file" name="answers[${rowIndex}][icon]" class="form-control" accept="image/*" />
						</td>
						<td>
							<textarea name="answers[${rowIndex}][excerpt]" class="form-control" rows="2" placeholder="Enter Excerpt"></textarea>
						</td>
						<td>
							<textarea name="answers[${rowIndex}][description]" class="form-control" rows="2" placeholder="Enter Description"></textarea>
						</td>
						<td class="text-center">
							<button type="button" class="btn btn-danger btn-sm remove-row"><i class="bx bx-trash"></i></button>
						</td>
					</tr>
				`;
				$('#answers-table tbody').append(newRow);
				rowIndex++;
			});

			$(document).on('click', '.remove-row', function() {
				if ($('#answers-table tbody tr').length > 1) {
					$(this).closest('tr').remove();
				} else {
					alert('At least one answer row is required.');
				}
			});
		});
	</script>
	@endsection
</x-admin-layout>
