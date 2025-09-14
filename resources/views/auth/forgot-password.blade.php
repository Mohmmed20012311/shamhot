<x-guest-layout>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#698263',
                        'primary-dark': '#3a56d4',
                        secondary: '#f8f9fa',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            font-family: 'Inter', sans-serif;
        }

        .form-input:focus {
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
        }

        .card-shadow {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
    </style>

    <div class="w-full max-w-md bg-white rounded-xl card-shadow overflow-hidden">
        <!-- Header -->
        <div class="bg-primary text-white py-6 px-6 text-center">
            <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-key text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold mb-2">Reset Password</h1>
            <p class="opacity-90">We'll send you a link to reset your password</p>
        </div>

        <div class="px-6 py-6">
            <!-- Info Text -->
            <div class="mb-6 text-gray-600 bg-blue-50 p-4 rounded-lg text-sm">
                <i class="fas fa-info-circle text-blue-500 mr-1"></i>
                {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
            </div>

            <!-- Session Status -->
            <div class="auth-session-status mb-6 bg-green-100 text-green-700 px-4 py-3 rounded-lg" :status="session('status')">
                <!-- Session status message would appear here -->
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    <span>A password reset link has been sent to your email address.</span>
                </div>
            </div>

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <!-- Email Address -->
                <div class="mb-6">
                    <label for="email" class="block text-gray-700 font-medium mb-2">Email Address</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                        <input id="email" type="email" name="email" :value="old('email')" required autofocus
                            class="form-input block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition duration-150"
                            placeholder="Enter your email address">
                    </div>
                    <div class="input-error text-red-600 text-sm mt-2 flex items-center">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        <!-- Email error messages would appear here -->
                    </div>
                </div>

                <div class="flex items-center justify-between mt-6">
                    <a class="text-primary hover:text-primary-dark text-sm font-medium transition duration-150 flex items-center" href="{{ route('login') }}">
                        <i class="fas fa-arrow-left mr-1 text-xs"></i>
                        {{ __('Back to Login') }}
                    </a>

                    <button type="submit" class="bg-primary hover:bg-primary-dark text-white font-medium py-2 px-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition duration-150 flex items-center">
                        <i class="fas fa-paper-plane mr-2"></i>
                        {{ __('Send Reset Link') }}
                    </button>
                </div>
            </form>
        </div>

        <!-- Additional Help -->
        <div class="bg-gray-50 py-4 px-6 text-center text-sm text-gray-600 border-t">
            <p>Need help? <a href="#" class="text-primary hover:underline">Contact support</a></p>
        </div>
    </div>

    <script>
        // Simple validation feedback for demo purposes
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const emailInput = document.getElementById('email');

            // Hide status message after 5 seconds (for demo)
            const statusMessage = document.querySelector('.auth-session-status');
            if (statusMessage) {
                setTimeout(() => {
                    statusMessage.style.display = 'none';
                }, 5000);
            }

            form.addEventListener('submit', function(e) {
                let isValid = true;

                // Clear previous error styles
                document.querySelectorAll('.input-error').forEach(el => {
                    el.textContent = '';
                });

                emailInput.classList.remove('border-red-500');

                // Simple validation
                if (!emailInput.value) {
                    emailInput.classList.add('border-red-500');
                    emailInput.nextElementSibling.textContent = 'Email is required';
                    isValid = false;
                } else if (!/\S+@\S+\.\S+/.test(emailInput.value)) {
                    emailInput.classList.add('border-red-500');
                    emailInput.nextElementSibling.textContent = 'Email is invalid';
                    isValid = false;
                }

                if (!isValid) {
                    e.preventDefault();

                    // Show error message
                    const errorDiv = emailInput.nextElementSibling;
                    errorDiv.style.display = 'flex';
                } else {
                    // For demo purposes, show success message
                    const statusMessage = document.querySelector('.auth-session-status');
                    if (statusMessage) {
                        statusMessage.style.display = 'block';

                        // Hide the message after 5 seconds
                        setTimeout(() => {
                            statusMessage.style.display = 'none';
                        }, 5000);
                    }

                    // In a real application, we wouldn't prevent the form submission
                    // e.preventDefault();
                }
            });
        });
    </script>
</x-guest-layout>


