<x-admin-layout>
	<div class="card">
		<form class="form-horizontal" method="post" action="{{ route('admin-update-answer') }}" enctype="multipart/form-data">
			@csrf
			@method('PUT')
			<x-input type="hidden" name="uuid" :value="$answer->uuid" />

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
							<x-label for="question_id" value="{{ __('Question') }}" />
							<div class="col-sm-9">
								<select name="question_id" id="question_id" class="form-select select2" required>
									<option value="">Select Question</option>
									@foreach ($questions as $question)
										<option value="{{ $question->id }}" {{ $answer->question_id == $question->id ? 'selected' : '' }}>{{ $question->name }}</option>
									@endforeach
								</select>
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="name" value="{{ __('Name') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="name" id="name" placeholder="Enter Name Here" :value="$answer->name" required autofocus autocomplete="name" />
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="icon" value="{{ __('Icon') }}" />
							<div class="col-sm-9">
								@if($answer->icon)
									<div class="mb-2">
										@if(strpos($answer->icon, '/') !== false || strpos($answer->icon, '.') !== false)
											<img src="{{ url($answer->icon) }}" alt="icon" style="max-width: 100px; max-height: 100px; object-fit: contain;" class="d-block mb-1 border rounded p-1">
										@else
											<span class="badge bg-label-secondary"><i class="{{ $answer->icon }} me-1"></i> {{ $answer->icon }}</span>
										@endif
									</div>
								@endif
								<input type="file" name="icon" id="icon" class="form-control" accept="image/*" />
							</div>
						</div>
						
						<div class="form-group row mb-2">
							<x-label for="excerpt" value="{{ __('Excerpt') }}" />
							<div class="col-sm-9">
								<textarea name="excerpt" id="excerpt" class="form-control" rows="3" placeholder="Enter Excerpt Here">{{ $answer->excerpt }}</textarea>
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="description" value="{{ __('Description') }}" />
							<div class="col-sm-9">
								<textarea name="description" id="description" class="form-control editor" rows="6" placeholder="Enter Description Here">{{ $answer->description }}</textarea>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="border-top">
				<div class="card-body d-flex align-items-center gap-3">
					<button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('admin-answers') }}" class="btn btn-secondary">Back</a>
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
		});
	</script>
	@endsection
</x-admin-layout>
