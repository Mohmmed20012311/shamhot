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

        .checkbox:checked {
            background-color: #4361ee;
            border-color: #4361ee;
        }

        .form-input:focus {
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
        }
    </style>
            <!-- Session Status -->


            <div class="w-full max-w-md bg-white rounded-xl shadow-lg overflow-hidden">
                <!-- Header -->
                <div class="bg-primary text-white py-8 px-6 text-center">
                    <h1 class="text-2xl font-bold mb-2">Welcome Back</h1>
                    <p class="opacity-90">Sign in to continue to your account</p>
                </div>

                <!-- Session Status -->
                <div class="mb-4 px-6 pt-6">
                    <div class="auth-session-status bg-green-100 text-green-700 px-4 py-3 rounded-lg" :status="session('status')">
                        <!-- Session status message would appear here -->
                    </div>
                </div>

                <form method="POST" action="<?php echo e(route('login')); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="px-6 pb-6">
                        <!-- Email Address -->
                        <div class="mb-5">
                            <label for="email" class="block text-gray-700 font-medium mb-2">Email</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-envelope text-gray-400"></i>
                                </div>
                                <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                                    class="form-input block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition duration-150">
                            </div>

                        </div>

                        <!-- Password -->
                        <div class="mb-5">
                            <label for="password" class="block text-gray-700 font-medium mb-2">Password</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-lock text-gray-400"></i>
                                </div>
                                <input id="password" type="password" name="password" required autocomplete="current-password"
                                    class="form-input block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-primary transition duration-150">
                            </div>
                           
                        </div>

                        <!-- Remember Me -->
                        <div class="flex items-center mb-5">
                            <label for="remember_me" class="inline-flex items-center">
                                <input id="remember_me" type="checkbox" class="rounded checkbox checkbox-primary border-gray-300 text-primary shadow-sm focus:ring-primary" name="remember">
                                <span class="ml-2 text-gray-700"><?php echo e(__('Remember me')); ?></span>
                            </label>
                        </div>

                        <div class="flex items-center justify-between mt-6">
                            <?php if(Route::has('password.request')): ?>
                                <a class="text-primary hover:text-primary-dark text-sm font-medium transition duration-150" href="<?php echo e(route('password.request')); ?>">
                                    <?php echo e(__('Forgot your password?')); ?>

                                </a>
                            <?php endif; ?>

                            <button type="submit" class="bg-primary hover:bg-primary-dark text-white font-medium py-2 px-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition duration-150">
                                <?php echo e(__('Log in')); ?>

                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <script>
                // Simple validation feedback for demo purposes
                document.addEventListener('DOMContentLoaded', function() {
                    const form = document.querySelector('form');
                    const emailInput = document.getElementById('email');
                    const passwordInput = document.getElementById('password');

                    form.addEventListener('submit', function(e) {
                        let isValid = true;

                        // Clear previous error styles
                        document.querySelectorAll('.input-error').forEach(el => {
                            el.textContent = '';
                        });

                        emailInput.classList.remove('border-red-500');
                        passwordInput.classList.remove('border-red-500');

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
                            passwordInput.nextElementSibling.textContent = 'Password is required';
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

<?php /**PATH C:\xamppTest\htdocs\web\artical\resources\views/auth/login.blade.php ENDPATH**/ ?>