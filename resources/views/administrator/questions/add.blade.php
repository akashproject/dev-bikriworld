<x-admin-layout>
	<div class="card">
		<form class="form-horizontal" method="post" action="{{ route('admin-create-question') }}">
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
						<div class="form-group row mb-2">
							<x-label for="set_id" value="{{ __('Question Set') }}" />
							<div class="col-sm-9">
								<select name="set_id" id="set_id" class="form-select select2" required>
									<option value="">Select Question Set</option>
									@foreach ($questionSets as $set)
										<option value="{{ $set->id }}" {{ old('set_id') == $set->id ? 'selected' : '' }}>{{ $set->name }}</option>
									@endforeach
								</select>
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="name" value="{{ __('Name') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="name" id="name" placeholder="Enter Name Here" :value="old('name')" required autofocus autocomplete="name" />
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="type" value="{{ __('Question Type') }}" />
							<div class="col-sm-9">
								<select name="type" id="type" class="form-select" required>
									<option value="">Select Type</option>
									@foreach ($types as $type)
										<option value="{{ $type }}" {{ old('type') == $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
									@endforeach
								</select>
							</div>
						</div>
						
						<div class="form-group row mb-2">
							<x-label for="excerpt" value="{{ __('Excerpt') }}" />
							<div class="col-sm-9">
								<textarea name="excerpt" id="excerpt" class="form-control" rows="3" placeholder="Enter Excerpt Here">{{ old('excerpt') }}</textarea>
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="description" value="{{ __('Description') }}" />
							<div class="col-sm-9">
								<textarea name="description" id="description" class="form-control editor" rows="6" placeholder="Enter Description Here">{{ old('description') }}</textarea>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="border-top">
				<div class="card-body">
					<button type="submit" class="btn btn-primary">Submit</button>
                    <a href="{{ route('admin-questions') }}" class="btn btn-secondary ms-2">Back</a>
				</div>
			</div>
		</form>
	</div>
</x-admin-layout>
