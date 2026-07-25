<!-- Magnific Popup Modal: 2-Step Login & Registration with OTP -->
<div id="open-login-register-modal" class="white-popup mfp-hide">
  <div class="otp-modal-card">
    <!-- Header -->
    <div class="otp-modal-header text-center">
      <div class="otp-icon-wrap">
        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="otp-header-icon"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="m9 12 2 2 4-4"/></svg>
      </div>
      <h3 class="otp-modal-title" id="otp-modal-heading">Login / Register</h3>
      <p class="otp-modal-subtitle" id="otp-modal-subheading">Enter your mobile number to get started</p>
    </div>

    <!-- Alert / Notification message -->
    <div id="otp-modal-alert" class="otp-alert d-none" role="alert"></div>

    <!-- Form -->
    <form id="otp-login-form" autocomplete="off" onsubmit="return false;">
      @csrf

      <!-- STEP 1: Mobile & Name -->
      <div id="otp-step-1" class="otp-step-container">
        <!-- Mobile Input -->
        <div class="form-group mb-20">
          <label class="font-sm color-gray-900 font-bold mb-5" for="modal_mobile">Mobile Number <span class="text-danger">*</span></label>
          <div class="input-mobile-group">
            <span class="mobile-prefix">+91</span>
            <input type="tel" class="form-control input-styled" id="modal_mobile" name="mobile" placeholder="Enter 10-digit mobile number" maxlength="10" autocomplete="tel">
          </div>
        </div>

        <!-- Full Name Input (Initially Hidden, Appears if Mobile does NOT exist) -->
        <div class="form-group mb-20 d-none" id="modal_name_group">
          <label class="font-sm color-gray-900 font-bold mb-5" for="modal_name">Full Name <span class="text-danger">*</span></label>
          <div class="input-icon-group">
            <input type="text" class="form-control input-styled" id="modal_name" name="name" placeholder="Enter your full name" autocomplete="name">
          </div>
          <small class="text-muted mt-5 d-block font-xs"><i class="fa fa-info-circle"></i> Mobile number not found. Please provide your full name to create an account.</small>
        </div>

        <!-- Next Button -->
        <div class="form-group mt-25 mb-10">
          <button type="button" id="btn-otp-next" class="btn btn-brand-1 w-100 btn-otp-action">
            <span class="btn-text">Next</span>
            <span class="btn-spinner d-none"><i class="fa fa-spinner fa-spin"></i> Processing...</span>
          </button>
        </div>
      </div>

      <!-- STEP 2: OTP Field & Designer -->
      <div id="otp-step-2" class="otp-step-container d-none">
        <!-- Mobile Summary Badge -->
        <div class="mobile-summary-badge mb-20">
          <div>
            <span class="font-xs text-muted d-block">OTP sent to</span>
            <strong class="font-sm color-brand-3" id="display-otp-mobile">+91 ----------</strong>
          </div>
          <button type="button" id="btn-change-mobile" class="btn-link-edit font-xs">Change</button>
        </div>

        <!-- OTP Designer UI (4 Box Inputs) -->
        <div class="form-group mb-20 text-center">
          <label class="font-sm color-gray-900 font-bold mb-10 d-block">Enter 4-Digit OTP Code</label>
          <div class="otp-designer-wrap">
            <input type="text" class="otp-digit-box" maxlength="1" pattern="\d*" inputmode="numeric" data-index="0" autofocus>
            <input type="text" class="otp-digit-box" maxlength="1" pattern="\d*" inputmode="numeric" data-index="1">
            <input type="text" class="otp-digit-box" maxlength="1" pattern="\d*" inputmode="numeric" data-index="2">
            <input type="text" class="otp-digit-box" maxlength="1" pattern="\d*" inputmode="numeric" data-index="3">
          </div>
          <!-- Hidden input for jQuery Validator & form data -->
          <input type="hidden" id="modal_otp" name="otp" value="">
          <p class="font-xs text-muted mt-10">Default OTP for testing: <strong class="color-brand-1">1234</strong></p>
        </div>

        <!-- Submit Button -->
        <div class="form-group mt-25 mb-10">
          <button type="button" id="btn-otp-submit" class="btn btn-brand-1 w-100 btn-otp-action">
            <span class="btn-text">Submit & Verify</span>
            <span class="btn-spinner d-none"><i class="fa fa-spinner fa-spin"></i> Verifying...</span>
          </button>
        </div>

        <!-- Resend Link -->
        <div class="text-center mt-15">
          <button type="button" id="btn-resend-otp" class="btn-link-resend font-xs color-brand-2">Resend OTP</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Modal Custom Styles -->
<style>
  .white-popup {
    position: relative;
    background: #ffffff;
    padding: 32px 28px;
    width: 100%;
    max-width: 440px;
    margin: 40px auto;
    border-radius: 24px;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
    transition: all 0.3s ease;
  }
  .otp-modal-card {
    display: flex;
    flex-direction: column;
  }
  .otp-icon-wrap {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, #e0f2fe 0%, #dbeafe 100%);
    color: #0284c7;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px;
    box-shadow: 0 4px 12px rgba(2, 132, 199, 0.15);
  }
  .otp-modal-title {
    font-size: 22px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 6px;
  }
  .otp-modal-subtitle {
    font-size: 14px;
    color: #64748b;
    margin-bottom: 20px;
  }
  .input-mobile-group {
    display: flex;
    align-items: center;
    border: 1.5px solid #cbd5e1;
    border-radius: 12px;
    overflow: hidden;
    transition: border-color 0.2s ease;
  }
  .input-mobile-group:focus-within {
    border-color: #0284c7;
    box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.1);
  }
  .mobile-prefix {
    background: #f8fafc;
    color: #334155;
    font-weight: 600;
    font-size: 14px;
    padding: 12px 14px;
    border-right: 1.5px solid #cbd5e1;
  }
  .input-styled {
    border: none !important;
    padding: 12px 16px !important;
    font-size: 15px !important;
    color: #0f172a !important;
    width: 100%;
    outline: none !important;
    background: transparent !important;
    box-shadow: none !important;
  }
  #modal_name_group .input-styled {
    border: 1.5px solid #cbd5e1 !important;
    border-radius: 12px !important;
  }
  #modal_name_group .input-styled:focus {
    border-color: #0284c7 !important;
    box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.1) !important;
  }
  .btn-brand-1 {
    background: linear-gradient(135deg, #0284c7 0%, #2563eb 100%) !important;
    color: #ffffff !important;
    font-weight: 600 !important;
    border-radius: 12px !important;
    padding: 13px !important;
    font-size: 15px !important;
    border: none !important;
    transition: transform 0.15s ease, box-shadow 0.15s ease !important;
  }
  .btn-brand-1:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(37, 99, 235, 0.25) !important;
  }
  .otp-alert {
    padding: 10px 14px;
    border-radius: 10px;
    font-size: 13px;
    margin-bottom: 16px;
    text-align: center;
  }
  .otp-alert-danger {
    background-color: #fef2f2;
    color: #991b1b;
    border: 1px solid #fecaca;
  }
  .otp-alert-success {
    background-color: #f0fdf4;
    color: #166534;
    border: 1px solid #bbf7d0;
  }
  .otp-alert-info {
    background-color: #f0f9ff;
    color: #075985;
    border: 1px solid #bae6fd;
  }
  .mobile-summary-badge {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    padding: 10px 16px;
    border-radius: 12px;
  }
  .btn-link-edit {
    background: none;
    border: none;
    color: #0284c7;
    font-weight: 600;
    cursor: pointer;
    text-decoration: underline;
  }
  .btn-link-resend {
    background: none;
    border: none;
    font-weight: 600;
    cursor: pointer;
    text-decoration: underline;
  }
  /* OTP Designer Box inputs */
  .otp-designer-wrap {
    display: flex;
    gap: 12px;
    justify-content: center;
    margin: 12px 0;
  }
  .otp-digit-box {
    width: 52px;
    height: 58px;
    font-size: 24px;
    font-weight: 700;
    text-align: center;
    color: #0f172a;
    border: 2px solid #cbd5e1;
    border-radius: 12px;
    background: #f8fafc;
    outline: none;
    transition: all 0.2s ease;
  }
  .otp-digit-box:focus {
    border-color: #0284c7;
    background: #ffffff;
    box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.15);
    transform: scale(1.04);
  }
  label.error {
    color: #dc2626 !important;
    font-size: 12px !important;
    margin-top: 5px !important;
    display: block !important;
    font-weight: 500 !important;
  }
</style>

<!-- Modal JavaScript Logic -->
<script>
  document.addEventListener('DOMContentLoaded', function() {
    if (typeof jQuery === 'undefined') return;
    var $ = jQuery;

    // 1. Initialize Magnific Popup for Login/Register triggers
    $('.open-login-register-modal').magnificPopup({
      type: 'inline',
      preloader: false,
      focus: '#modal_mobile',
      callbacks: {
        open: function() {
          resetOtpForm();
        }
      }
    });

    // Helper: Show Alert inside modal
    function showAlert(msg, type) {
      var $alert = $('#otp-modal-alert');
      $alert.removeClass('d-none otp-alert-danger otp-alert-success otp-alert-info')
            .addClass('otp-alert-' + type)
            .html(msg);
    }

    function hideAlert() {
      $('#otp-modal-alert').addClass('d-none').html('');
    }

    // Helper: Reset Form state
    function resetOtpForm() {
      hideAlert();
      $('#otp-step-1').removeClass('d-none');
      $('#otp-step-2').addClass('d-none');
      $('#modal_name_group').addClass('d-none');
      $('#modal_name').val('');
      $('#modal_mobile').val('');
      $('.otp-digit-box').val('');
      $('#modal_otp').val('');
      $('#otp-modal-heading').text('Login / Register');
      $('#otp-modal-subheading').text('Enter your mobile number to get started');
      if ($('#otp-login-form').validate) {
        $('#otp-login-form').validate().resetForm();
      }
    }

    // Custom 10-digit validation rule for jQuery validator if available
    if ($.validator) {
      $.validator.addMethod("mobileIN", function(value, element) {
        return this.optional(element) || /^[6-9]\d{9}$/.test(value);
      }, "Please enter a valid 10-digit mobile number.");

      $('#otp-login-form').validate({
        rules: {
          mobile: {
            required: true,
            digits: true,
            mobileIN: true
          },
          name: {
            required: function() {
              return !$('#modal_name_group').hasClass('d-none');
            },
            minlength: 2
          },
          otp: {
            required: function() {
              return !$('#otp-step-2').hasClass('d-none');
            },
            digits: true,
            minlength: 4,
            maxlength: 4
          }
        },
        messages: {
          mobile: {
            required: "Mobile number is required.",
            digits: "Please enter digits only."
          },
          name: {
            required: "Full name is required for registration.",
            minlength: "Name must be at least 2 characters."
          },
          otp: {
            required: "Please enter the 4-digit OTP.",
            minlength: "OTP must be 4 digits.",
            maxlength: "OTP must be 4 digits."
          }
        },
        errorPlacement: function(error, element) {
          if (element.attr("name") === "mobile") {
            error.insertAfter(element.closest('.input-mobile-group'));
          } else {
            error.insertAfter(element);
          }
        }
      });
    }

    // 2. STEP 1: Click Next Button Logic
    $('#btn-otp-next').on('click', function(e) {
      e.preventDefault();
      hideAlert();

      // Run jQuery validator check on Step 1 fields
      if ($.validator && !$('#otp-login-form').valid()) {
        return false;
      }

      var mobileVal = $('#modal_mobile').val().trim();
      var nameVal = $('#modal_name').val().trim();

      if (!mobileVal || mobileVal.length !== 10) {
        showAlert('Please enter a valid 10-digit mobile number.', 'danger');
        return false;
      }

      var $btn = $(this);
      $btn.prop('disabled', true).find('.btn-text').addClass('d-none');
      $btn.find('.btn-spinner').removeClass('d-none');

      // AJAX call to sendOtp
      $.ajax({
        url: "{{ route('send-otp') }}",
        type: 'POST',
        data: {
          _token: "{{ csrf_token() }}",
          mobile: mobileVal,
          name: nameVal
        },
        dataType: 'json',
        success: function(res) {
          $btn.prop('disabled', false).find('.btn-text').removeClass('d-none');
          $btn.find('.btn-spinner').addClass('d-none');

          if (res.success) {
            // Case A: Mobile does NOT exist and Name is not provided yet
            if (res.exists === false && !nameVal) {
              $('#modal_name_group').removeClass('d-none').hide().slideDown(200);
              $('#modal_name').focus();
              showAlert('Mobile number not found. Please enter your Full Name to register.', 'info');
              return;
            }

            // Case B: Mobile exists OR Name is provided -> Go to Step 2
            $('#display-otp-mobile').text('+91 ' + mobileVal);
            $('#otp-step-1').addClass('d-none');
            $('#otp-step-2').removeClass('d-none');
            $('#otp-modal-heading').text('Verify OTP');
            $('#otp-modal-subheading').text('Enter the verification code sent to your mobile');
            showAlert(res.message || 'OTP sent! Use default OTP: 1234', 'success');

            // Focus first OTP box
            setTimeout(function() {
              $('.otp-digit-box').first().focus();
            }, 200);
          } else {
            showAlert(res.message || 'An error occurred. Please try again.', 'danger');
          }
        },
        error: function(xhr) {
          $btn.prop('disabled', false).find('.btn-text').removeClass('d-none');
          $btn.find('.btn-spinner').addClass('d-none');

          var msg = 'Failed to send OTP. Please check your inputs.';
          if (xhr.responseJSON && xhr.responseJSON.message) {
            msg = xhr.responseJSON.message;
          }
          showAlert(msg, 'danger');
        }
      });
    });

    // 3. OTP Designer Inputs Functionality (Auto-tabbing, Backspace & Paste handling)
    $('.otp-digit-box').on('keyup input', function(e) {
      var $this = $(this);
      var val = $this.val().replace(/[^0-9]/g, '');
      $this.val(val);

      var index = parseInt($this.data('index'));

      if (val.length === 1 && index < 3) {
        $('.otp-digit-box').eq(index + 1).focus();
      }

      updateCombinedOtp();
    });

    $('.otp-digit-box').on('keydown', function(e) {
      var $this = $(this);
      var index = parseInt($this.data('index'));

      if (e.key === 'Backspace' && $this.val() === '' && index > 0) {
        $('.otp-digit-box').eq(index - 1).focus();
      }
    });

    // Paste handling for 4-digit code
    $('.otp-digit-box').first().on('paste', function(e) {
      var clipboardData = (e.originalEvent || e).clipboardData.getData('text');
      if (clipboardData) {
        var digits = clipboardData.replace(/[^0-9]/g, '').substr(0, 4).split('');
        if (digits.length > 0) {
          e.preventDefault();
          $('.otp-digit-box').each(function(i) {
            if (digits[i]) {
              $(this).val(digits[i]);
            }
          });
          updateCombinedOtp();
          $('.otp-digit-box').eq(Math.min(digits.length, 3)).focus();
        }
      }
    });

    function updateCombinedOtp() {
      var combined = '';
      $('.otp-digit-box').each(function() {
        combined += $(this).val();
      });
      $('#modal_otp').val(combined);
    }

    // 4. Change Mobile button (Return to Step 1)
    $('#btn-change-mobile').on('click', function() {
      hideAlert();
      $('#otp-step-2').addClass('d-none');
      $('#otp-step-1').removeClass('d-none');
      $('#otp-modal-heading').text('Login / Register');
      $('#otp-modal-subheading').text('Enter your mobile number to get started');
      $('#modal_mobile').focus();
    });

    // 5. Resend OTP button
    $('#btn-resend-otp').on('click', function(e) {
      e.preventDefault();
      $('#btn-otp-next').trigger('click');
    });

    // 6. STEP 2: Submit & Verify OTP Button
    $('#btn-otp-submit').on('click', function(e) {
      e.preventDefault();
      hideAlert();

      updateCombinedOtp();
      var otpVal = $('#modal_otp').val().trim();
      var mobileVal = $('#modal_mobile').val().trim();
      var nameVal = $('#modal_name').val().trim();

      if (otpVal.length !== 4) {
        showAlert('Please enter complete 4-digit OTP.', 'danger');
        return false;
      }

      var $btn = $(this);
      $btn.prop('disabled', true).find('.btn-text').addClass('d-none');
      $btn.find('.btn-spinner').removeClass('d-none');

      $.ajax({
        url: "{{ route('verify-otp') }}",
        type: 'POST',
        data: {
          _token: "{{ csrf_token() }}",
          mobile: mobileVal,
          otp: otpVal,
          name: nameVal
        },
        dataType: 'json',
        success: function(res) {
          $btn.prop('disabled', false).find('.btn-text').removeClass('d-none');
          $btn.find('.btn-spinner').addClass('d-none');

          if (res.success) {
            showAlert(res.message || 'Verification successful! Logging in...', 'success');
            setTimeout(function() {
              window.location.href = res.redirect_url || "{{ route('website') }}";
            }, 800);
          } else {
            showAlert(res.message || 'Invalid OTP code. Please enter 1234.', 'danger');
          }
        },
        error: function(xhr) {
          $btn.prop('disabled', false).find('.btn-text').removeClass('d-none');
          $btn.find('.btn-spinner').addClass('d-none');

          var msg = 'Invalid OTP. Please check and enter 1234.';
          if (xhr.responseJSON && xhr.responseJSON.message) {
            msg = xhr.responseJSON.message;
          }
          showAlert(msg, 'danger');
        }
      });
    });
  });
</script>
