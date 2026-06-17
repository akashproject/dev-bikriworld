<x-admin-layout>
	<div class="card">
		<form class="form-horizontal" method="post" action="{{ route('admin-save-import-'.$action) }}" enctype="multipart/form-data">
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
					<div class="col-md-7" >
						<div class="form-group row mb-2">
							<x-label for="file" value="{{ __('File') }}" />
							<div class="col-sm-9">
								<x-input type="file" name="file" id="file" placeholder="Enter File Here" :value="old('file')" required autofocus autocomplete="file" />
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="border-top">
				<div class="card-body">
					<button type="submit" class="btn btn-primary">Import</button>
				</div>
			</div>
		</form>
	</div>
</x-admin-layout>