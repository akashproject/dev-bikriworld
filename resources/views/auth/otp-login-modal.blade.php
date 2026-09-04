<!-- Modal 2-Step Login with OTP (Exact Design Structure from Template) -->
<div id="open-login-register-modal" class="modal-otp-wrapper mfp-hide">
  <div class="modal-otp-content">
    <button title="Close (Esc)" type="button" class="mfp-close">&times;</button>
    
    <!-- Modal Header -->
    <div class="modal-otp-header text-center">
      <div class="modal-otp-brand-icon mb-15">
        <span class="icon-shape"><img src="{{ url('assets/logo.webp') }}" alt="Bikri World" style="max-height:36px;"></span>
      </div>
      <h4 class="modal-otp-title color-brand-3 mb-5" id="modal-otp-main-title">Two-Step Verification Login</h4>
      <p class="font-sm color-gray-500 mb-20" id="modal-otp-main-desc">Secure account login with fast OTP code verification</p>

      <!-- Stepper Progress Indicator -->
      <div class="otp-stepper">
        <div class="stepper-step step-1 active" id="stepper-1">
          <div class="stepper-bubble"><span class="step-num">1</span><i class="fi-rs-check step-check"></i></div>
          <span class="stepper-label">Account Details</span>
        </div>
        <div class="stepper-line" id="stepper-line"></div>
        <div class="stepper-step step-2" id="stepper-2">
          <div class="stepper-bubble"><span class="step-num">2</span><i class="fi-rs-check step-check"></i></div>
          <span class="stepper-label">OTP Verification</span>
        </div>
      </div>
    </div>

    <!-- Alert / Message Container -->
    <div id="otp-modal-alert" class="alert d-none py-2 px-3 mb-15 font-xs text-center" role="alert"></div>

    <!-- Step 1: Login Credentials -->
    <div class="modal-otp-step-body" id="otp-step-1">
      <form id="form-step-1" onsubmit="return false;">
        @csrf
        <div class="form-group mb-20">
          <label class="form-label font-sm font-bold color-gray-900 mb-5" for="user-login-input">Mobile Number *</label>
          <div class="input-with-icon">
            <span class="input-icon"><i class="fi-rs-mobile font-lg"></i></span>
            <input class="form-control form-control-otp" id="user-login-input" name="mobile" type="text" placeholder="Enter 10-digit mobile number" maxlength="10" required>
          </div>
        </div>

        <!-- Full Name Input (Initially Hidden, Appears if Mobile does NOT exist) -->
        <div class="form-group mb-20 d-none" id="modal_name_group">
          <label class="form-label font-sm font-bold color-gray-900 mb-5" for="user-name-input">Full Name *</label>
          <div class="input-with-icon">
            <span class="input-icon"><i class="fi-rs-user font-lg"></i></span>
            <input class="form-control form-control-otp" id="user-name-input" name="name" type="text" placeholder="Enter your full name">
          </div>
        </div>

        <!-- Email Address Input (Initially Hidden, Required after Full Name if Mobile does NOT exist) -->
        <div class="form-group mb-20 d-none" id="modal_email_group">
          <label class="form-label font-sm font-bold color-gray-900 mb-5" for="user-email-input">Email Address *</label>
          <div class="input-with-icon">
            <span class="input-icon"><i class="fi-rs-envelope font-lg"></i></span>
            <input class="form-control form-control-otp" id="user-email-input" name="email" type="email" placeholder="Enter your email address">
          </div>
          <small class="text-muted mt-5 d-block font-xs"><i class="fi-rs-info"></i> Mobile number not registered. Please enter your full name and email to continue.</small>
        </div>

        <div class="form-group mb-15">
          <button type="button" class="btn btn-buy w-100 btn-send-otp-code" id="btn-request-otp">
            <span class="btn-text">Send OTP Verification Code</span>
            <span class="btn-spinner d-none"><i class="fa fa-spinner fa-spin"></i> Processing...</span>
            <i class="fi-rs-arrow-small-right font-lg ml-5 btn-icon"></i>
          </button>
        </div>
      </form>
    </div>

    <!-- Step 2: OTP Verification & OTP Designer Form -->
    <div class="modal-otp-step-body d-none" id="otp-step-2">
      <div class="otp-verification-card text-center">
        <div class="otp-sent-info mb-20">
          <div class="otp-icon-badge mb-10">
            <i class="fi-rs-lock font-xl color-brand-1"></i>
          </div>
          <p class="font-sm color-gray-600">Enter the 4-digit OTP code sent to:</p>
          <h6 class="font-md-bold color-gray-900" id="otp-target-display">+91 ----------</h6>
          <button type="button" class="btn-link font-xs color-brand-1 border-0 bg-transparent" id="btn-edit-contact"><i class="fi-rs-edit mr-3"></i>Change Number</button>
        </div>

        <!-- OTP Designer Box Inputs -->
        <div class="otp-designer-container mb-20">
          <div class="otp-inputs-wrapper d-flex justify-content-center" id="otp-digit-inputs">
            <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" class="otp-digit-field" data-index="0" autocomplete="off" placeholder="•">
            <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" class="otp-digit-field" data-index="1" autocomplete="off" placeholder="•">
            <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" class="otp-digit-field" data-index="2" autocomplete="off" placeholder="•">
            <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" class="otp-digit-field" data-index="3" autocomplete="off" placeholder="•">
          </div>
          <input type="hidden" id="modal_otp_val" name="otp" value="">
          <p class="font-xs color-gray-500 mt-10 mb-0">Default OTP for testing: <strong class="color-brand-1">1234</strong></p>
        </div>

        <!-- Countdown Timer & Resend Button -->
        <div class="otp-timer-resend-row d-flex align-items-center justify-content-between mb-25 p-3 rounded-3 bg-light">
          <span class="font-xs color-gray-600">
            <i class="fi-rs-clock mr-5 color-brand-1"></i>
            Resend in: <strong class="color-brand-1 font-sm-bold" id="otp-timer-counter">00:30</strong>
          </span>
          <button type="button" class="btn-resend-code font-xs font-bold border-0 bg-transparent" id="btn-trigger-resend" disabled>
            Resend OTP
          </button>
        </div>

        <!-- Buttons -->
        <button type="button" class="btn btn-buy w-100 btn-submit-verify" id="btn-verify-otp">
          <span class="btn-text">Verify &amp; Sign In</span>
          <span class="btn-spinner d-none"><i class="fa fa-spinner fa-spin"></i> Verifying...</span>
          <i class="fi-rs-check font-lg ml-5 btn-icon"></i>
        </button>
        <button type="button" class="btn btn-link font-xs color-gray-500 w-100 mt-10" id="btn-back-to-step-1">
          <i class="fi-rs-arrow-small-left mr-5"></i> Back to Step 1
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Corresponding CSS (Directly from Template style.css) -->
<style>
.modal-otp-wrapper {
  background: #ffffff;
  border-radius: 24px;
  padding: 35px 30px;
  max-width: 480px;
  margin: 40px auto;
  position: relative;
  box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
  overflow: hidden;
  border: 1px solid rgba(226, 232, 240, 0.8);
}

.modal-otp-wrapper button.mfp-close {
  top: 15px;
  right: 15px;
  width: 36px;
  height: 36px;
  line-height: 36px;
  border-radius: 50%;
  background: #f1f5f9;
  color: #64748b;
  font-size: 20px;
  opacity: 1;
  transition: all 0.2s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  font-family: inherit;
}
.modal-otp-wrapper button.mfp-close:hover {
  background: #e2e8f0;
  color: #0f172a;
  transform: rotate(90deg);
}

.modal-otp-brand-icon .icon-shape {
  width: 60px;
  height: 60px;
  background: linear-gradient(135deg, rgba(7, 109, 255, 0.1) 0%, rgba(0, 196, 255, 0.1) 100%);
  border-radius: 18px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  border: 1px solid rgba(7, 109, 255, 0.15);
}

/* Stepper Progress Bar */
.otp-stepper {
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  max-width: 280px;
  margin: 0 auto 10px auto;
}
.stepper-step {
  display: flex;
  flex-direction: column;
  align-items: center;
  z-index: 2;
}
.stepper-bubble {
  width: 32px;
  height: 32px;
  border-radius: 50%;
  background: #f1f5f9;
  color: #94a3b8;
  font-weight: 700;
  font-size: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 2px solid #e2e8f0;
  transition: all 0.3s ease;
}
.stepper-bubble .step-check {
  display: none;
  font-size: 12px;
}
.stepper-label {
  font-size: 11px;
  font-weight: 600;
  color: #94a3b8;
  margin-top: 5px;
  transition: all 0.3s ease;
}
.stepper-line {
  flex-grow: 1;
  height: 2px;
  background: #e2e8f0;
  margin: 0 10px;
  margin-bottom: 20px;
  position: relative;
  z-index: 1;
  transition: all 0.3s ease;
}

/* Active / Completed Stepper States */
.stepper-step.active .stepper-bubble {
  background: #fdc040;
  color: #0f172a;
  border-color: #fdc040;
  box-shadow: 0 0 0 4px rgba(253, 192, 64, 0.2);
}
.stepper-step.active .stepper-label {
  color: #0f172a;
}
.stepper-step.completed .stepper-bubble {
  background: #10b981;
  color: #ffffff;
  border-color: #10b981;
}
.stepper-step.completed .stepper-bubble .step-num {
  display: none;
}
.stepper-step.completed .stepper-bubble .step-check {
  display: inline-block;
}
.stepper-line.active {
  background: #10b981;
}

/* Input with icon */
.input-with-icon {
  position: relative;
}
.input-with-icon .input-icon {
  position: absolute;
  left: 15px;
  top: 50%;
  transform: translateY(-50%);
  color: #94a3b8;
  pointer-events: none;
  display: flex;
  align-items: center;
}
.form-control-otp {
  padding-left: 45px !important;
  height: 48px;
  border-radius: 12px;
  border: 1.5px solid #e2e8f0;
  font-size: 14px;
  transition: all 0.2s ease;
}
.form-control-otp:focus {
  border-color: #fdc040;
  box-shadow: 0 0 0 3px rgba(253, 192, 64, 0.15);
  background: #ffffff;
}

/* OTP Designer Input Fields */
.otp-designer-container {
  background: #f8fafc;
  border-radius: 16px;
  padding: 20px 15px;
  border: 1px solid #f1f5f9;
}
.otp-inputs-wrapper {
  gap: 10px;
  align-items: center;
}
.otp-digit-field {
  width: 52px;
  height: 58px;
  border-radius: 12px;
  border: 2px solid #cbd5e1;
  background: #ffffff;
  font-size: 24px;
  font-weight: 700;
  color: #0f172a;
  text-align: center;
  outline: none;
  transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
}
.otp-digit-field:focus {
  border-color: #fdc040;
  box-shadow: 0 0 0 4px rgba(253, 192, 64, 0.25);
  transform: translateY(-2px);
}
.otp-digit-field.filled {
  border-color: #10b981;
  background: #f0fdf4;
  color: #065f46;
}
.otp-digit-field.error {
  border-color: #ef4444;
  background: #fef2f2;
  color: #991b1b;
  animation: shakeOTP 0.4s ease;
}

@keyframes shakeOTP {
  0%, 100% { transform: translateX(0); }
  20%, 60% { transform: translateX(-4px); }
  40%, 80% { transform: translateX(4px); }
}

/* Timer and Resend */
.btn-resend-code {
  color: #fdc040;
  cursor: pointer;
  transition: all 0.2s ease;
}
.btn-resend-code:hover:not(:disabled) {
  text-decoration: underline;
  color: #e5a720;
}
.btn-resend-code:disabled {
  color: #94a3b8;
  cursor: not-allowed;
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
    var timerInterval = null;
    var isLoggedIn = {{ Auth::check() ? 'true' : 'false' }};

    function openNonCloseableLoginModal() {
      $.magnificPopup.open({
        items: {
          src: '#open-login-register-modal',
          type: 'inline'
        },
        modal: true,
        closeOnBgClick: false,
        enableEscapeKey: false,
        showCloseBtn: false,
        callbacks: {
          open: function() {
            resetOtpModal();
            this.content.find('.mfp-close').hide();
          },
          close: function() {
            clearInterval(timerInterval);
          }
        }
      });
    }

    // 1. Magnific Popup initialization (Standard closeable)
    $('.open-login-register-modal').magnificPopup({
      type: 'inline',
      preloader: false,
      focus: '#user-login-input',
      callbacks: {
        open: function() {
          resetOtpModal();
        },
        close: function() {
          clearInterval(timerInterval);
        }
      }
    });

    // 2. Direct hit to cart page (without login)
    if (!isLoggedIn && (window.location.pathname.endsWith('/cart') || window.location.pathname.includes('/cart'))) {
      sessionStorage.setItem('post_login_redirect', window.location.href);
      openNonCloseableLoginModal();
    }

    // 3. Click interceptor for cart links
    $(document).on('click', 'a', function(e) {
      if (!isLoggedIn) {
        var href = $(this).attr('href');
        if (href && (href.indexOf('cart') !== -1 || href.indexOf('/cart') !== -1)) {
          if (href.indexOf('javascript:') === -1 && href !== '#') {
            e.preventDefault();
            sessionStorage.setItem('post_login_redirect', this.href);
            openNonCloseableLoginModal();
          }
        }
      }
    });

    function showAlert(msg, type) {
      var $alert = $('#otp-modal-alert');
      $alert.removeClass('d-none alert-danger alert-success alert-info')
            .addClass('alert-' + type)
            .html(msg);
    }

    function hideAlert() {
      $('#otp-modal-alert').addClass('d-none').html('');
    }

    function resetOtpModal() {
      hideAlert();
      clearInterval(timerInterval);

      // Reset Step visibility
      $('#otp-step-1').removeClass('d-none');
      $('#otp-step-2').addClass('d-none');

      // Reset Stepper states
      $('#stepper-1').attr('class', 'stepper-step step-1 active');
      $('#stepper-line').attr('class', 'stepper-line');
      $('#stepper-2').attr('class', 'stepper-step step-2');

      // Reset Fields
      $('#modal_name_group').addClass('d-none');
      $('#modal_email_group').addClass('d-none');
      $('#user-name-input').val('');
      $('#user-email-input').val('');
      $('#user-login-input').val('');
      $('.otp-digit-field').val('').removeClass('filled error');
      $('#modal_otp_val').val('');

      if ($('#form-step-1').validate) {
        $('#form-step-1').validate().resetForm();
      }
    }

    // Timer logic for Resend OTP
    function startResendTimer() {
      clearInterval(timerInterval);
      var timeLeft = 30;
      var $timerDisplay = $('#otp-timer-counter');
      var $btnResend = $('#btn-trigger-resend');

      $btnResend.prop('disabled', true);
      $timerDisplay.text('00:30');

      timerInterval = setInterval(function() {
        timeLeft--;
        var secStr = timeLeft < 10 ? '0' + timeLeft : timeLeft;
        $timerDisplay.text('00:' + secStr);

        if (timeLeft <= 0) {
          clearInterval(timerInterval);
          $timerDisplay.text('00:00');
          $btnResend.prop('disabled', false);
        }
      }, 1000);
    }

    // jQuery Validator
    if ($.validator) {
      $.validator.addMethod("mobileIN", function(value, element) {
        return this.optional(element) || /^[6-9]\d{9}$/.test(value);
      }, "Please enter a valid 10-digit mobile number.");

      $('#form-step-1').validate({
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
          email: {
            required: function() {
              return !$('#modal_email_group').hasClass('d-none');
            },
            email: true
          }
        },
        messages: {
          mobile: {
            required: "Mobile number is required.",
            digits: "Please enter 10 digits."
          },
          name: {
            required: "Full name is required for registration.",
            minlength: "Name must be at least 2 characters."
          },
          email: {
            required: "Email address is required for registration.",
            email: "Please enter a valid email address."
          }
        }
      });
    }

    // STEP 1: Click Send OTP
    $('#btn-request-otp').on('click', function(e) {
      e.preventDefault();
      hideAlert();

      if ($.validator && !$('#form-step-1').valid()) {
        return false;
      }

      var mobileVal = $('#user-login-input').val().trim();
      var nameVal = $('#user-name-input').val().trim();
      var emailVal = $('#user-email-input').val().trim();

      if (!mobileVal || mobileVal.length !== 10) {
        showAlert('Please enter a valid 10-digit mobile number.', 'danger');
        return false;
      }

      if (!$('#modal_email_group').hasClass('d-none')) {
        if (!nameVal) {
          showAlert('Please enter your Full Name.', 'danger');
          $('#user-name-input').focus();
          return false;
        }
        if (!emailVal) {
          showAlert('Please enter your Email Address.', 'danger');
          $('#user-email-input').focus();
          return false;
        }
        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(emailVal)) {
          showAlert('Please enter a valid Email Address.', 'danger');
          $('#user-email-input').focus();
          return false;
        }
      }

      var $btn = $(this);
      $btn.prop('disabled', true).find('.btn-text').addClass('d-none');
      $btn.find('.btn-icon').addClass('d-none');
      $btn.find('.btn-spinner').removeClass('d-none');

      $.ajax({
        url: "{{ route('send-otp') }}",
        type: 'POST',
        data: {
          _token: "{{ csrf_token() }}",
          mobile: mobileVal,
          name: nameVal,
          email: emailVal
        },
        dataType: 'json',
        success: function(res) {
          $btn.prop('disabled', false).find('.btn-text').removeClass('d-none');
          $btn.find('.btn-icon').removeClass('d-none');
          $btn.find('.btn-spinner').addClass('d-none');

          if (res.success) {
            // Mobile does not exist & Name/Email not filled yet
            if (res.exists === false && (!nameVal || !emailVal)) {
              $('#modal_name_group').removeClass('d-none').hide().slideDown(200);
              $('#modal_email_group').removeClass('d-none').hide().slideDown(200);
              if (!nameVal) {
                $('#user-name-input').focus();
              } else {
                $('#user-email-input').focus();
              }
              showAlert('Mobile number not registered. Please enter your Full Name and Email Address to continue.', 'info');
              return;
            }

            // Mobile exists OR Name filled -> Advance to Step 2
            $('#otp-target-display').text('+91 ' + mobileVal);
            $('#otp-step-1').addClass('d-none');
            $('#otp-step-2').removeClass('d-none');

            // Update Stepper
            $('#stepper-1').attr('class', 'stepper-step step-1 completed');
            $('#stepper-line').attr('class', 'stepper-line active');
            $('#stepper-2').attr('class', 'stepper-step step-2 active');

            showAlert(res.message || 'OTP sent! Default OTP: 1234', 'success');
            startResendTimer();

            setTimeout(function() {
              $('.otp-digit-field').first().focus();
            }, 200);
          } else {
            showAlert(res.message || 'An error occurred.', 'danger');
          }
        },
        error: function(xhr) {
          $btn.prop('disabled', false).find('.btn-text').removeClass('d-none');
          $btn.find('.btn-icon').removeClass('d-none');
          $btn.find('.btn-spinner').addClass('d-none');

          var msg = 'Failed to send OTP. Please try again.';
          if (xhr.responseJSON && xhr.responseJSON.message) {
            msg = xhr.responseJSON.message;
          }
          showAlert(msg, 'danger');
        }
      });
    });

    // STEP 2: OTP Designer Box inputs (Auto-tab, Backspace, Paste)
    $('.otp-digit-field').on('keyup input', function(e) {
      var $this = $(this);
      var val = $this.val().replace(/[^0-9]/g, '');
      $this.val(val);

      if (val.length === 1) {
        $this.addClass('filled');
        var index = parseInt($this.data('index'));
        if (index < 3) {
          $('.otp-digit-field').eq(index + 1).focus();
        }
      } else {
        $this.removeClass('filled');
      }

      updateCombinedOtp();
    });

    $('.otp-digit-field').on('keydown', function(e) {
      var $this = $(this);
      var index = parseInt($this.data('index'));

      if (e.key === 'Backspace' && $this.val() === '' && index > 0) {
        $('.otp-digit-field').eq(index - 1).focus();
      }
    });

    $('.otp-digit-field').first().on('paste', function(e) {
      var clipboardData = (e.originalEvent || e).clipboardData.getData('text');
      if (clipboardData) {
        var digits = clipboardData.replace(/[^0-9]/g, '').substr(0, 4).split('');
        if (digits.length > 0) {
          e.preventDefault();
          $('.otp-digit-field').each(function(i) {
            if (digits[i]) {
              $(this).val(digits[i]).addClass('filled');
            }
          });
          updateCombinedOtp();
          $('.otp-digit-field').eq(Math.min(digits.length, 3)).focus();
        }
      }
    });

    function updateCombinedOtp() {
      var combined = '';
      $('.otp-digit-field').each(function() {
        combined += $(this).val();
      });
      $('#modal_otp_val').val(combined);
    }

    // Back to Step 1
    $('#btn-back-to-step-1, #btn-edit-contact').on('click', function() {
      hideAlert();
      $('#otp-step-2').addClass('d-none');
      $('#otp-step-1').removeClass('d-none');

      $('#stepper-1').attr('class', 'stepper-step step-1 active');
      $('#stepper-line').attr('class', 'stepper-line');
      $('#stepper-2').attr('class', 'stepper-step step-2');

      $('#user-login-input').focus();
    });

    // Trigger Resend
    $('#btn-trigger-resend').on('click', function(e) {
      e.preventDefault();
      $('#btn-request-otp').trigger('click');
    });

    // STEP 2: Verify OTP
    $('#btn-verify-otp').on('click', function(e) {
      e.preventDefault();
      hideAlert();

      updateCombinedOtp();
      var otpVal = $('#modal_otp_val').val().trim();
      var mobileVal = $('#user-login-input').val().trim();
      var nameVal = $('#user-name-input').val().trim();
      var emailVal = $('#user-email-input').val().trim();

      if (otpVal.length !== 4) {
        $('.otp-digit-field').addClass('error');
        setTimeout(function() {
          $('.otp-digit-field').removeClass('error');
        }, 500);
        showAlert('Please enter complete 4-digit OTP code.', 'danger');
        return false;
      }

      var $btn = $(this);
      $btn.prop('disabled', true).find('.btn-text').addClass('d-none');
      $btn.find('.btn-icon').addClass('d-none');
      $btn.find('.btn-spinner').removeClass('d-none');

      $.ajax({
        url: "{{ route('verify-otp') }}",
        type: 'POST',
        data: {
          _token: "{{ csrf_token() }}",
          mobile: mobileVal,
          otp: otpVal,
          name: nameVal,
          email: emailVal
        },
        dataType: 'json',
        success: function(res) {
          $btn.prop('disabled', false).find('.btn-text').removeClass('d-none');
          $btn.find('.btn-icon').removeClass('d-none');
          $btn.find('.btn-spinner').addClass('d-none');

          if (res.success) {
            showAlert(res.message || 'Verification successful! Logging in...', 'success');
            setTimeout(function() {
              var redirectUrl = sessionStorage.getItem('post_login_redirect');
              if (redirectUrl) {
                sessionStorage.removeItem('post_login_redirect');
                window.location.href = redirectUrl;
              } else {
                window.location.reload();
              }
            }, 800);
          } else {
            $('.otp-digit-field').addClass('error');
            setTimeout(function() {
              $('.otp-digit-field').removeClass('error');
            }, 500);
            showAlert(res.message || 'Invalid OTP code. Use 1234.', 'danger');
          }
        },
        error: function(xhr) {
          $btn.prop('disabled', false).find('.btn-text').removeClass('d-none');
          $btn.find('.btn-icon').removeClass('d-none');
          $btn.find('.btn-spinner').addClass('d-none');

          var msg = 'Invalid OTP. Please enter 1234.';
          if (xhr.responseJSON && xhr.responseJSON.message) {
            msg = xhr.responseJSON.message;
          }
          showAlert(msg, 'danger');
        }
      });
    });
  });
</script>
