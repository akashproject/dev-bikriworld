<x-admin-layout>
	<div class="card">
		<form class="form-horizontal" method="post" action="{{ route('admin-update-question-set') }}">
			@csrf
			@method('PUT')
			<x-input type="hidden" name="uuid" :value="$questionSet->uuid" />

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
								<x-input type="text" name="name" id="name" placeholder="Enter Name Here" :value="$questionSet->name" required autofocus autocomplete="name" />
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="excerpt" value="{{ __('Excerpt') }}" />
							<div class="col-sm-9">
								<textarea name="excerpt" id="excerpt" class="form-control" rows="3" placeholder="Enter Excerpt Here">{{ $questionSet->excerpt }}</textarea>
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="description" value="{{ __('Description') }}" />
							<div class="col-sm-9">
								<textarea name="description" id="description" class="form-control editor" rows="6" placeholder="Enter Description Here">{{ $questionSet->description }}</textarea>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="border-top">
				<div class="card-body d-flex align-items-center gap-3">
					<button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('admin-question-sets') }}" class="btn btn-secondary">Back</a>
				</div>
			</div>
		</form>
	</div>
</x-admin-layout>
