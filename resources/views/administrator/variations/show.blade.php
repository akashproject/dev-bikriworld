<x-admin-layout>
	<div class="card">
		<form class="form-horizontal" method="post" action="{{ route('admin-update-variation') }}">
			@csrf
			@method('PUT')
			<x-input type="hidden" name="uuid" :value="$variation->uuid" />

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
								<x-input type="text" name="name" id="name" placeholder="Enter Name Here" :value="$variation->name" required autofocus autocomplete="name" />
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="configuration_id" value="{{ __('Configuration') }}" />
							<div class="col-sm-9">
								<x-select name="configuration_id" id="configuration_id" class="select2 form-control custom-select" style="width: 100%; height:36px;" required>
									<option value="">Select Configuration</option>
									@foreach($configurations as $configuration)
										<option value="{{ $configuration->id }}" {{ ($variation->configuration_id == $configuration->id) ? 'selected' : '' }}>{{ $configuration->name }}</option>
									@endforeach
								</x-select>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="border-top">
				<div class="card-body d-flex align-items-center gap-3">
					<button type="submit" class="btn btn-primary">Update</button>

					@can('delete')
					<form action="{{ route('admin-delete-variation') }}" method="POST" onsubmit="return confirm('Are you sure to delete this variation?')">
						@csrf
						@method('DELETE')
						<x-input type="hidden" name="uuid" :value="$variation->uuid" />
						<button type="submit" class="btn btn-danger">Delete</button>
					</form>
					@endcan

                    <a href="{{ route('admin-variations') }}" class="btn btn-secondary ms-2">Back</a>
				</div>
			</div>
		</form>
	</div>
</x-admin-layout>
