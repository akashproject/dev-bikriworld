<x-admin-layout>
	<div class="card">
		<form class="form-horizontal" method="post" action="{{ route('admin-save-import-cities') }}" enctype="multipart/form-data">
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
					<div class="col-md-7">
						<div class="form-group row mb-2">
							<x-label for="file" value="{{ __('CSV File') }}" />
							<div class="col-sm-9">
								<x-input type="file" name="file" id="file" required autofocus />
								<small class="text-muted">
									Expected columns: id, name, title, excerpt, description, category_id, brand_id, status, created_at, updated_at
								</small>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="border-top">
				<div class="card-body">
					<button type="submit" class="btn btn-primary">Import</button>
					<a href="{{ route('admin-series') }}" class="btn btn-secondary ms-2">Cancel</a>
				</div>
			</div>
		</form>
	</div>
</x-admin-layout>
