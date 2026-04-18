<x-admin-layout>
	<div class="card">
		<form class="form-horizontal" method="post" action="{{ route('admin-create-variation') }}">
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
							<x-label for="name" value="{{ __('Name') }}" />
							<div class="col-sm-9">
								<x-input type="text" name="name" id="name" placeholder="Enter Name Here" :value="old('name')" required autofocus autocomplete="name" />
							</div>
						</div>

						<div class="form-group row mb-2">
							<x-label for="configuration_id" value="{{ __('Configuration') }}" />
							<div class="col-sm-9">
								<x-select name="configuration_id" id="configuration_id" class="select2 form-control custom-select" style="width: 100%; height:36px;" required>
									<option value="">Select Configuration</option>
									@foreach($configurations as $configuration)
										<option value="{{ $configuration->id }}">{{ $configuration->name }}</option>
									@endforeach
								</x-select>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="border-top">
				<div class="card-body">
					<button type="submit" class="btn btn-primary">Submit</button>
                    <a href="{{ route('admin-variations') }}" class="btn btn-secondary ms-2">Back</a>
				</div>
			</div>
		</form>
	</div>
</x-admin-layout>
