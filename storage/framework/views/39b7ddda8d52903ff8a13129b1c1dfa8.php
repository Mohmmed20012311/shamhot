<?php if (isset($component)) { $__componentOriginal69dc84650370d1d4dc1b42d016d7226b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b = $attributes; } ?>
<?php $component = App\View\Components\GuestLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('guest-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\GuestLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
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

        .password-strength {
            height: 4px;
            transition: all 0.3s ease;
        }
    </style>
    <div class="w-full max-w-md bg-white rounded-xl card-shadow overflow-hidden">
        <!-- Header -->
        <div class="bg-white py-6 px-6 text-center border-b">
            <div class="security-icon w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-key text-white text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Reset Password</h1>
            <p class="text-gray-600">Create a new password for your account</p>
        </div>

        <div class="px-6 py-6">
            <form method="POST" action="<?php echo e(route('password.store')); ?>">
                <?php echo csrf_field(); ?>

                <!-- Password Reset Token -->
                <input type="hidden" name="token" value="<?php echo e($request->route('token')); ?>">

                <!-- Email Address -->
                <div class="mb-5">
                    <label for="email" class="block text-gray-700 font-medium mb-2">Email Address</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                        <input id="email" type="email" name="email" :value="old('email', $request->email)"
                            required autofocus autocomplete="username"
                            class="form-input block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition duration-150"
                            placeholder="Enter your email">
                    </div>
                    <div class="input-error text-red-600 text-sm mt-2 flex items-center">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        <!-- Email error messages would appear here -->
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-5">
                    <label for="password" class="block text-gray-700 font-medium mb-2">New Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input id="password" type="password" name="password" required autocomplete="new-password"
                            class="form-input block w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition duration-150"
                            placeholder="Create a new password">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <i class="password-toggle fas fa-eye-slash text-gray-400" id="togglePassword"></i>
                        </div>
                    </div>

                    <!-- Password Strength Meter -->
                    <div class="mt-2">
                        <div class="flex space-x-1 mb-1">
                            <div class="password-strength w-1/4 bg-gray-200 rounded" id="strength-1"></div>
                            <div class="password-strength w-1/4 bg-gray-200 rounded" id="strength-2"></div>
                            <div class="password-strength w-1/4 bg-gray-200 rounded" id="strength-3"></div>
                            <div class="password-strength w-1/4 bg-gray-200 rounded" id="strength-4"></div>
                        </div>
                        <p class="text-xs text-gray-500" id="password-strength-text">Password strength</p>
                    </div>

                    <div class="input-error text-red-600 text-sm mt-2 flex items-center">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        <!-- Password error messages would appear here -->
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="mb-6">
                    <label for="password_confirmation" class="block text-gray-700 font-medium mb-2">Confirm New
                        Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input id="password_confirmation" type="password" name="password_confirmation" required
                            autocomplete="new-password"
                            class="form-input block w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition duration-150"
                            placeholder="Confirm your new password">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <i class="password-toggle fas fa-eye-slash text-gray-400"
                                id="togglePasswordConfirmation"></i>
                        </div>
                    </div>
                    <div class="input-error text-red-600 text-sm mt-2 flex items-center">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        <!-- Confirm password error messages would appear here -->
                    </div>
                </div>

                <div class="flex items-center justify-end mt-6">
                    <button type="submit"
                        class="bg-primary hover:bg-primary-dark text-white font-medium py-2 px-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition duration-150 flex items-center">
                        <i class="fas fa-sync-alt mr-2"></i>
                        <?php echo e(__('Reset Password')); ?>

                    </button>
                </div>
            </form>
        </div>

        <!-- Password Tips -->
        <div class="bg-gray-50 py-4 px-6 text-sm text-gray-600 border-t">
            <p class="font-medium mb-1"><i class="fas fa-lightbulb text-yellow-500 mr-1"></i> Password Tips:</p>
            <ul class="list-disc pl-5 space-y-1">
                <li>Use at least 8 characters</li>
                <li>Include numbers, symbols, and upper/lowercase letters</li>
                <li>Avoid common words or patterns</li>
            </ul>
        </div>
    </div>

    <script>
        // Password visibility toggle
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.querySelector('#togglePassword');
            const togglePasswordConfirmation = document.querySelector('#togglePasswordConfirmation');
            const password = document.querySelector('#password');
            const passwordConfirmation = document.querySelector('#password_confirmation');

            togglePassword.addEventListener('click', function() {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });

            togglePasswordConfirmation.addEventListener('click', function() {
                const type = passwordConfirmation.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordConfirmation.setAttribute('type', type);
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });

            // Password strength meter
            password.addEventListener('input', function() {
                const strengthBars = [
                    document.getElementById('strength-1'),
                    document.getElementById('strength-2'),
                    document.getElementById('strength-3'),
                    document.getElementById('strength-4')
                ];

                const strengthText = document.getElementById('password-strength-text');
                const value = password.value;
                let strength = 0;

                // Reset styles
                strengthBars.forEach(bar => {
                    bar.style.backgroundColor = '#e5e7eb';
                });

                // Check password strength
                if (value.length > 0) {
                    if (value.length >= 8) strength++;
                    if (/[A-Z]/.test(value)) strength++;
                    if (/[0-9]/.test(value)) strength++;
                    if (/[^A-Za-z0-9]/.test(value)) strength++;

                    // Update strength meter
                    for (let i = 0; i < strength; i++) {
                        if (i === 0) strengthBars[i].style.backgroundColor = '#ef4444';
                        if (i === 1) strengthBars[i].style.backgroundColor = '#f59e0b';
                        if (i === 2) strengthBars[i].style.backgroundColor = '#84cc16';
                        if (i === 3) strengthBars[i].style.backgroundColor = '#22c55e';
                    }

                    // Update strength text
                    const strengthLabels = ['Very Weak', 'Weak', 'Medium', 'Strong'];
                    strengthText.textContent = strengthLabels[strength - 1] || 'Very Weak';
                    strengthText.className = 'text-xs ' +
                        (strength === 1 ? 'text-red-600' :
                            strength === 2 ? 'text-amber-600' :
                            strength === 3 ? 'text-lime-600' :
                            strength === 4 ? 'text-green-600' : 'text-gray-500');
                } else {
                    strengthText.textContent = 'Password strength';
                    strengthText.className = 'text-xs text-gray-500';
                }
            });

            // Simple validation feedback for demo purposes
            const form = document.querySelector('form');

            form.addEventListener('submit', function(e) {
                let isValid = true;

                // Clear previous error styles
                document.querySelectorAll('.input-error').forEach(el => {
                    el.textContent = '';
                });

                const emailInput = document.getElementById('email');
                const passwordInput = document.getElementById('password');
                const passwordConfirmationInput = document.getElementById('password_confirmation');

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

                if (!passwordInput.value) {
                    passwordInput.classList.add('border-red-500');
                    passwordInput.nextElementSibling.nextElementSibling.textContent =
                    'Password is required';
                    isValid = false;
                } else if (passwordInput.value.length < 8) {
                    passwordInput.classList.add('border-red-500');
                    passwordInput.nextElementSibling.nextElementSibling.textContent =
                        'Password must be at least 8 characters';
                    isValid = false;
                }

                if (passwordInput.value !== passwordConfirmationInput.value) {
                    passwordConfirmationInput.classList.add('border-red-500');
                    passwordConfirmationInput.nextElementSibling.textContent = 'Passwords do not match';
                    isValid = false;
                }

                if (!isValid) {
                    e.preventDefault();
                }
            });
        });
    </script>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $attributes = $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $component = $__componentOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php /**PATH C:\xamppTest\htdocs\web\artical\resources\views/auth/reset-password.blade.php ENDPATH**/ ?>