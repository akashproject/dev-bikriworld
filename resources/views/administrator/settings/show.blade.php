<x-admin-layout>
<div class="row">
	<div class="col-md-12">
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
			<div class="alert alert-success" role="alert">{{ session()->get('message') }}</div>
		@endif
		<form id="formAccountSettings" method="POST" action="{{ route('admin-save-settings') }}">
			@csrf
			<div class="nav-align-top mb-4">
				<ul class="nav nav-pills flex-column flex-md-row mb-3" role="tablist">
					<li class="nav-item">
						<button
							type="button"
							class="nav-link active"
							role="tab"
							data-bs-toggle="tab"
							data-bs-target="#navs-pills-justified-home"
							aria-controls="navs-pills-justified-home"
							aria-selected="true"
						>
							<i class="tf-icons bx bx-home"></i> General Settings
						</button>
					</li>
					<li class="nav-item">
						<button
							type="button"
							class="nav-link"
							role="tab"
							data-bs-toggle="tab"
							data-bs-target="#navs-pills-justified-profile"
							aria-controls="navs-pills-justified-profile"
							aria-selected="false"
						>
							<i class="tf-icons bx bx-user"></i> Contact Settings
						</button>
					</li>
					<li class="nav-item">
						<button
							type="button"
							class="nav-link"
							role="tab"
							data-bs-toggle="tab"
							data-bs-target="#navs-pills-justified-messages"
							aria-controls="navs-pills-justified-messages"
							aria-selected="false"
						>
							<i class="tf-icons bx bx-message-square"></i> Social Settings
						</button>
					</li>
					<li class="nav-item">
						<button
							type="button"
							class="nav-link"
							role="tab"
							data-bs-toggle="tab"
							data-bs-target="#payment_settings"
							aria-controls="payment_settings"
							aria-selected="false"
						>
							<i class="tf-icons bx bx-credit-card"></i> Payment Setting
						</button>
					</li>
					<li class="nav-item">
						<button
							type="button"
							class="nav-link"
							role="tab"
							data-bs-toggle="tab"
							data-bs-target="#navs-pills-justified-seo"
							aria-controls="navs-pills-justified-seo"
							aria-selected="false"
						>
							<i class="tf-icons bx bx-message-square"></i> SEO Settings
						</button>
					</li>
				</ul>
				<div class="tab-content">
					<div class="tab-pane fade show active" id="navs-pills-justified-home" role="tabpanel">
						<!-- Account -->
						<div class="card-body">
							<div class="d-flex align-items-start align-items-sm-center gap-4">
								<img
									src="../assets/img/avatars/1.png"
									alt="user-avatar"
									class="d-block rounded"
									height="100"
									width="100"
									id="uploadedAvatar"
								/>
								<div class="button-wrapper">
									<label for="header_logo" class="btn btn-primary me-2 mb-4" tabindex="0">
									<span class="d-none d-sm-block">Upload Header Logo</span>
									<i class="bx bx-upload d-block d-sm-none"></i>
									<x-input
										type="file"
										id="header_logo"
										name="header_logo"
										class="account-file-input"
										hidden
										accept="image/png, image/jpeg"
									/>
									</label>
									<p class="text-muted mb-0">Allowed JPG, GIF or PNG. Max size of 800K</p>
								</div>
							</div>
							<div class="d-flex align-items-start align-items-sm-center gap-4">
								<img
									src="../assets/img/avatars/1.png"
									alt="user-avatar"
									class="d-block rounded"
									height="100"
									width="100"
									id="uploadedAvatar"
								/>
								<div class="button-wrapper">
									<label for="footer_logo" class="btn btn-primary me-2 mb-4" tabindex="0">
									<span class="d-none d-sm-block">Upload Footer Logo</span>
									<i class="bx bx-upload d-block d-sm-none"></i>
									<x-input
										type="file"
										id="footer_logo"
										name="footer_logo"
										class="account-file-input"
										hidden
										accept="image/png, image/jpeg"
									/>
									</label>
									<p class="text-muted mb-0">Allowed JPG, GIF or PNG. Max size of 800K</p>
								</div>
							</div>
						</div>
						<hr class="my-0" />
						<div class="card-body">
							<div class="row">
								<div class="mb-3 col-12">
									<x-label for="web_title" value="{{ __('Website Title') }}" class="text-left"/>
									<x-input
										type="text"
										name="web_title"
										id="web_title" 
										value="{{ (isset($settings['web_title']))?$settings['web_title']:'Admin Panel | Laravel' }}"
										autofocus
									/>
								</div>
								<div class="mb-3 col-12">
									<x-label for="timezone" class="form-label" value="{{ __('Timezone') }}" class="text-left"/>
									<x-select name="timezone" id="timezone">
										@foreach($timezones as $timezone)
										<option value="{{$timezone->value}}" {{ (isset($settings["timezone"]) && $settings["timezone"] == $timezone->value)?"selected":"" }}> {{$timezone->name}}</option>
										@endforeach
									</x-select>
								</div>
								<div class="mb-3 col-12">
									<x-label for="enable_otp" class="form-label" value="{{ __('Enable Otp') }}" class="text-left"/>
									<x-select id="enable_otp" name="enable_otp">
										<option value="">Enable Otp</option>
										<option value="1" {{ (isset($settings["enable_otp"]) && $settings["enable_otp"] == "1")?"selected":"" }}> Yes</option>
										<option value="0" {{ (isset($settings["enable_otp"]) && $settings["enable_otp"] == "0")?"selected":"" }}> No </option>
									</x-select>
								</div>
								<div class="mb-3 col-12">
									<x-label for="pagination" class="form-label" value="{{ __('Pegination Count') }}" class="text-left" />
									<x-input
										type="number"
										name="pagination" 
										id="pagination"
										value="{{ (isset($settings['pagination']))?$settings['pagination']:'10' }}"
										autofocus
									/>
								</div>
								<div class="mb-3 col-12">
									<x-label for="razorpay_key" class="form-label" value="{{ __('Razorpay Key') }}" class="text-left" />
									<x-input
										
										type="text"
										name="razorpay_key" 
										id="razorpay_key"
										value="{{ (isset($settings['razorpay_key']))?$settings['razorpay_key']:'' }}"
										autofocus
									/>
								</div>
								<div class="mb-3 col-12">
									<x-label for="razorpay_secret" class="form-label" value="{{ __('Razorpay Secret') }}" class="text-left" />
									<x-input
										
										type="text"
										name="razorpay_secret"
										id="razorpay_secret" 
										value="{{ (isset($settings['razorpay_secret']))?$settings['razorpay_secret']:'' }}"
										autofocus
									/>
								</div>
								<div class="mb-3 col-12">
									<label for="footer_about" class="form-label">Footer About</label>
									<x-textarea
										name="footer_about"
										id="footer_about" 
										autofocus
									>{{ (isset($settings['footer_description']))?$settings['footer_about']:'' }}</x-textarea>
								</div>
								<div class="mb-3 col-12">
									<label for="footer_description" class="form-label">Footer Description</label>
									<x-textarea
										class="form-control editor"
										name="footer_description"
										id="footer_description" 
										autofocus
									>{{ (isset($settings['footer_description']))?$settings['footer_description']:'' }}</x-textarea>
								</div>
							</div>
						</div>
						<!-- /Account -->
					</div>
					<div class="tab-pane fade" id="navs-pills-justified-profile" role="tabpanel">
						<h5 class="card-header">Contact Information</h5>
						<div class="card-body">
							<div class="row">
								<div class="mb-3 col-md-6">
									<x-label for="mobile" class="form-label" value="{{ __('Mobile Number') }}" class="text-left" />
									<x-input
										type="text"
										name="mobile" id="mobile" value="{{ (isset($settings['mobile']))?$settings['mobile']:'' }}" 
										autofocus
									/>
								</div>
								<div class="mb-3 col-md-6">
									<x-label for="alternative_mobile" class="form-label" value="{{ __('Alternative Mobile Number') }}" class="text-left" />
									<x-input
										type="text"
										name="alternative_mobile" id="alternative_mobile" value="{{ (isset($settings['alternative_mobile']))?$settings['alternative_mobile']:'' }}" 
										autofocus
									/>
								</div>		
								<div class="mb-3 col-md-6">
									<x-label for="email" class="form-label" value="{{ __('Email Address') }}" class="text-left" />
									<x-input id="email"  type="email" name="email" :value="(isset($settings['email']))?$settings['email']:''" />
								</div>		
								<div class="mb-3 col-md-6">
									<x-label for="whatsapp" class="form-label" value="{{ __('Whatsapp Number') }}" class="text-left" />
									<x-input
										
										type="text"
										name="whatsapp" id="whatsapp" value="{{ (isset($settings['whatsapp']))?$settings['whatsapp']:'' }}" 
										autofocus
									/>
								</div>	
								<div class="mb-3 col-md-6">
									<x-label for="address" class="form-label" value="{{ __('Office Address') }}" class="text-left" />
									<x-input
										
										type="text"
										name="address" id="address" value="{{ (isset($settings['address']))?$settings['address']:'' }}" 
										autofocus
									/>
								</div>
								<div class="mb-3 col-md-6">
									<x-label for="gmap" class="form-label" value="{{ __('Office Google Map') }}" />
									<x-textarea
										name="gmap"
										id="gmap" 
										autofocus
									>{{ (isset($settings['gmap']))?$settings['gmap']:'' }}</x-textarea>
								</div>
							</div>
						</div>
                    </div>
					<div class="tab-pane fade" id="navs-pills-justified-messages" role="tabpanel">
						<div class="card-body">
							<div class="row">
								<div class="mb-3 col-md-6">
									<x-label for="facebook" value="{{ __('Facebook') }}" class="text-left" />
									<x-input
										type="text"
										name="facebook" id="facebook" placeholder="Enter Facebook Link Here" value="{{ (isset($settings['facebook']))?$settings['facebook']:'' }}" 
										autofocus
									/>
								</div>		
								<div class="mb-3 col-md-6">
									<x-label for="twitter" value="{{ __('Twitter') }}" />
									<x-input
										
										type="text"
										name="twitter" id="twitter" placeholder="Enter Twitter Link Here" value="{{ (isset($settings['twitter']))?$settings['twitter']:'' }}"
										autofocus
									/>
								</div>		
								<div class="mb-3 col-md-6">
									<x-label for="linkedin" value="{{ __('LinkedIn') }}" />
									<x-input
										
										type="text"
										name="linkedin" id="linkedin" placeholder="Enter Linkedin Link Here" value="{{ (isset($settings['linkedin']))?$settings['linkedin']:'' }}"
										autofocus
									/>
								</div>	
								<div class="mb-3 col-md-6">
									<x-label for="youtube" class="text-left" value="{{ __('Youtube') }}" />
									<x-input
										type="text"
										name="youtube" id="youtube" placeholder="Enter YouTube Link Here" value="{{ (isset($settings['youtube']))?$settings['youtube']:'' }}"
										autofocus
									/>
								</div>
							</div>
						</div>
					</div>
					<div class="tab-pane fade" id="payment_settings" role="tabpanel">
						<div class="card-body">
							<div class="row">
								<div class="mb-3 col-md-6">
									<x-label for="merchant_key" class="text-left" value="{{ __('Merchant Key') }}" />
									<x-input
										type="text"
										name="merchant_key"
										id="merchant_key"
										placeholder="Enter Merchant Key"
										value="{{ (isset($settings['merchant_key'])) ? $settings['merchant_key'] : '' }}"
										autofocus
									/>
								</div>
								<div class="mb-3 col-md-6">
									<x-label for="salt" class="text-left" value="{{ __('Salt') }}" />
									<x-input
										type="text"
										name="salt"
										id="salt"
										placeholder="Enter Salt"
										value="{{ (isset($settings['salt'])) ? $settings['salt'] : '' }}"
										autofocus
									/>
								</div>
								<div class="mb-3 col-md-6">
									<x-label for="client_id" class="text-left" value="{{ __('Client ID') }}" />
									<x-input
										type="text"
										name="client_id"
										id="client_id"
										placeholder="Enter Client ID"
										value="{{ (isset($settings['client_id'])) ? $settings['client_id'] : '' }}"
										autofocus
									/>
								</div>
								<div class="mb-3 col-md-6">
									<x-label for="client_secret" class="text-left" value="{{ __('Client Secret') }}" />
									<x-input
										type="text"
										name="client_secret"
										id="client_secret"
										placeholder="Enter Client Secret"
										value="{{ (isset($settings['client_secret'])) ? $settings['client_secret'] : '' }}"
										autofocus
									/>
								</div>
								<div class="mb-3 col-md-12">
									<x-label for="action_url" class="text-left" value="{{ __('Action URL') }}" />
									<x-input
										type="text"
										name="action_url"
										id="action_url"
										placeholder=""
										value="{{ (isset($settings['action_url'])) ? $settings['action_url'] : '' }}"
										autofocus
									/>
								</div>
							</div>
						</div>
					</div>
					<div class="tab-pane fade" id="navs-pills-justified-seo" role="tabpanel">
						<div class="card-body">
							<div class="row">
								<div class="mb-3 col-md-6">
									<x-label for="utm_campaign" class="text-left" value="{{ __('UTM Campaign') }}" />
									<x-input
										
										type="text"
										name="utm_campaign" id="utm_campaign" placeholder="Enter utm campaign Link Here" value="{{ (isset($settings['utm_campaign']))?$settings['utm_campaign']:'' }}" 
										autofocus
									/>
								</div>		
								<div class="mb-3 col-md-6">
									<x-label for="utm_source" class="text-left" value="{{ __('UTM Source') }}" />
									<x-input
										type="text"
										name="utm_source" id="utm_source" placeholder="Enter utm_source Link Here" value="{{ (isset($settings['utm_source']))?$settings['utm_source']:'' }}"
										autofocus
									/>
								</div>		
								<div class="mb-3 col-md-6">
									<x-label for="communication_medium" class="text-left" value="{{ __('Communication Medium') }}" />
									<x-input
										
										type="text"
										name="communication_medium" id="communication_medium" placeholder="Enter Communication medium Link Here" value="{{ (isset($settings['communication_medium']))?$settings['communication_medium']:'' }}"
										autofocus
									/>
								</div>	
								<div class="mb-3 col-md-6">
									<x-label for="schema" class="text-left" value="{{ __('Schema') }}" />
									<x-textarea
										name="schema" id="schema" 
										autofocus
									>{{ (isset($settings['schema']))?$settings['schema']:'' }}</x-textarea>
								</div>
							</div>
						</div>
					</div>
				</div>	
				<div class="mt-2">
					<button type="submit" class="btn btn-primary me-2">Save changes</button>
				</div>

			</div>
		</form>
	</div>
</div>
</x-admin-layout>