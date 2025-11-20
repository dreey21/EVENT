<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('We\'ve sent a 6-digit verification code to') }} <strong>{{ $user->email }}</strong>.
        {{ __('Please enter the code below to log in.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Display CSRF errors -->
    @if($errors->has('csrf'))
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
            {{ __('Your session has expired. Please try again.') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.verify-otp.post') }}" id="otp-form">
        @csrf
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- OTP Input -->
        <div>
            <x-input-label for="otp" :value="__('Verification Code')" />
            <x-text-input id="otp" 
                          class="block mt-1 w-full text-center text-2xl font-mono tracking-widest" 
                          type="text" 
                          name="otp" 
                          maxlength="6" 
                          pattern="[0-9]{6}"
                          placeholder="000000"
                          required 
                          autofocus 
                          autocomplete="off" />
            <x-input-error :messages="$errors->get('otp')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-6">
            <div class="flex flex-col space-y-2">
                <button type="button" 
                        onclick="resendOtp()"
                        id="resend-btn"
                        class="underline text-sm text-blue-600 hover:text-blue-800 focus:text-blue-800 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                    {{ __('Resend code') }}
                </button>
                
                <a class="underline text-sm text-blue-600 hover:text-blue-800 focus:text-blue-800 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200" 
                   href="{{ route('login') }}">
                    {{ __('Back to login') }}
                </a>
            </div>

            <x-primary-button id="submit-btn" class="ml-4">
                {{ __('Verify and Log In') }}
            </x-primary-button>
        </div>
    </form>

    <!-- Hidden form for resending OTP -->
    <form method="POST" action="{{ route('login.resend-otp') }}" id="resend-form" style="display: none;">
        @csrf
        <meta name="csrf-token" content="{{ csrf_token() }}">
    </form>

    <script>
        let autoSubmitEnabled = true;

        // Function to refresh CSRF token
        async function refreshCsrfToken() {
            try {
                const response = await fetch('{{ route("login.verify-otp") }}');
                const html = await response.text();
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newToken = doc.querySelector('meta[name="csrf-token"]').getAttribute('content');
                
                // Update all CSRF tokens
                document.querySelector('input[name="_token"]').value = newToken;
                document.querySelector('#resend-form input[name="_token"]').value = newToken;
                document.querySelector('meta[name="csrf-token"]').setAttribute('content', newToken);
                
                console.log('CSRF token refreshed');
            } catch (error) {
                console.error('Failed to refresh CSRF token:', error);
            }
        }

        // Function to disable button with loading state
        function setButtonLoading(button, loadingText, disabled = true) {
            button.disabled = disabled;
            button.textContent = loadingText;
            if (disabled) {
                button.classList.add('opacity-50', 'cursor-not-allowed');
            }
        }

        // Function to restore button to normal state
        function restoreButton(button, originalText) {
            button.disabled = false;
            button.textContent = originalText;
            button.classList.remove('opacity-50', 'cursor-not-allowed');
        }

        // Auto-focus and format OTP input
        document.getElementById('otp').addEventListener('input', function(e) {
            this.value = this.value.replace(/\D/g, ''); // Only allow digits
            
            if (this.value.length === 6 && autoSubmitEnabled) {
                autoSubmitEnabled = false; // Prevent multiple submissions
                const submitBtn = document.getElementById('submit-btn');
                setButtonLoading(submitBtn, 'Verifying...');
                
                // Refresh CSRF token before submission
                refreshCsrfToken().then(() => {
                    setTimeout(() => {
                        this.form.submit();
                    }, 500);
                }).catch(() => {
                    // Restore button if CSRF refresh fails
                    restoreButton(submitBtn, 'Verify and Log In');
                    autoSubmitEnabled = true;
                });
            }
        });

        // Auto-submit on paste
        document.getElementById('otp').addEventListener('paste', function(e) {
            setTimeout(() => {
                if (this.value.length === 6 && autoSubmitEnabled) {
                    autoSubmitEnabled = false;
                    const submitBtn = document.getElementById('submit-btn');
                    setButtonLoading(submitBtn, 'Verifying...');
                    
                    refreshCsrfToken().then(() => {
                        setTimeout(() => {
                            this.form.submit();
                        }, 500);
                    }).catch(() => {
                        // Restore button if CSRF refresh fails
                        restoreButton(submitBtn, 'Verify and Log In');
                        autoSubmitEnabled = true;
                    });
                }
            }, 100);
        });

        // Function to resend OTP
        function resendOtp() {
            const btn = document.getElementById('resend-btn');
            const originalText = btn.textContent;
            setButtonLoading(btn, 'Sending...');
            
            // Refresh CSRF token before resending
            refreshCsrfToken().then(() => {
                setTimeout(() => {
                    document.getElementById('resend-form').submit();
                }, 500);
            }).catch(() => {
                // Restore button if CSRF refresh fails
                restoreButton(btn, originalText);
            });
        }

        // Handle form submission errors
        document.getElementById('otp-form').addEventListener('submit', function(e) {
            const submitBtn = document.getElementById('submit-btn');
            if (!submitBtn.disabled) {
                setButtonLoading(submitBtn, 'Verifying...');
            }
        });

        // Re-enable auto-submit if user clears the input
        document.getElementById('otp').addEventListener('focus', function(e) {
            if (this.value.length < 6) {
                autoSubmitEnabled = true;
                const submitBtn = document.getElementById('submit-btn');
                restoreButton(submitBtn, 'Verify and Log In');
            }
        });

        // Re-enable resend button after page errors (if user stays on same page)
        window.addEventListener('load', function() {
            const resendBtn = document.getElementById('resend-btn');
            if (resendBtn.disabled) {
                setTimeout(() => {
                    restoreButton(resendBtn, '{{ __("Resend code") }}');
                }, 2000);
            }
        });

        // Refresh CSRF token every 10 minutes
        setInterval(refreshCsrfToken, 600000);
    </script>
</x-guest-layout>