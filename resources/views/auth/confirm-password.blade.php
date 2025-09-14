<x-guest-layout>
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

            .security-icon {
                background: linear-gradient(135deg, #4361ee 0%, #3a56d4 100%);
            }
        </style>

        <div class="w-full max-w-md bg-white rounded-xl card-shadow overflow-hidden">
            <!-- Header -->
            <div class="bg-white py-6 px-6 text-center border-b">
                <div class="security-icon w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-lock text-white text-2xl"></i>
                </div>
                <h1 class="text-2xl font-bold text-gray-800 mb-2">Secure Area</h1>
                <p class="text-gray-600">Please confirm your password to continue</p>
            </div>

            <div class="px-6 py-6">
                <!-- Info Text -->
                <div class="mb-6 text-gray-600 bg-blue-50 p-4 rounded-lg text-sm">
                    <i class="fas fa-shield-alt text-blue-500 mr-2"></i>
                    {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
                </div>

                <form method="POST" action="{{ route('password.confirm') }}">
                    @csrf

                    <!-- Password -->
                    <div class="mb-6">
                        <label for="password" class="block text-gray-700 font-medium mb-2">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                class="form-input block w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition duration-150"
                                placeholder="Enter your password">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <i class="password-toggle fas fa-eye-slash text-gray-400" id="togglePassword"></i>
                            </div>
                        </div>
                        <div class="input-error text-red-600 text-sm mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            <!-- Password error messages would appear here -->
                        </div>
                    </div>

                    <div class="flex items-center justify-between mt-6">
                        <a class="text-primary hover:text-primary-dark text-sm font-medium transition duration-150 flex items-center" href="{{ url()->previous() }}">
                            <i class="fas fa-arrow-left mr-1 text-xs"></i>
                            {{ __('Go Back') }}
                        </a>

                        <button type="submit" class="bg-primary hover:bg-primary-dark text-white font-medium py-2 px-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition duration-150 flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            {{ __('Confirm') }}
                        </button>
                    </div>
                </form>
            </div>

            <!-- Additional Info -->
            <div class="bg-gray-50 py-4 px-6 text-center text-sm text-gray-600 border-t">
                <p class="flex items-center justify-center">
                    <i class="fas fa-info-circle mr-2 text-primary"></i>
                    For your security, please verify your identity
                </p>
            </div>
        </div>

        <script>
            // Password visibility toggle
            document.addEventListener('DOMContentLoaded', function() {
                const togglePassword = document.querySelector('#togglePassword');
                const password = document.querySelector('#password');

                togglePassword.addEventListener('click', function() {
                    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                    password.setAttribute('type', type);
                    this.classList.toggle('fa-eye');
                    this.classList.toggle('fa-eye-slash');
                });

                // Simple validation feedback for demo purposes
                const form = document.querySelector('form');

                form.addEventListener('submit', function(e) {
                    let isValid = true;

                    // Clear previous error styles
                    document.querySelectorAll('.input-error').forEach(el => {
                        el.textContent = '';
                    });

                    const passwordInput = document.getElementById('password');

                    // Simple validation
                    if (!passwordInput.value) {
                        passwordInput.classList.add('border-red-500');
                        passwordInput.nextElementSibling.textContent = 'Password is required';
                        isValid = false;
                    }

                    if (!isValid) {
                        e.preventDefault();

                        // Show error message
                        const errorDiv = passwordInput.nextElementSibling;
                        errorDiv.style.display = 'flex';
                    }
                });
            });
        </script>

</x-guest-layout>
