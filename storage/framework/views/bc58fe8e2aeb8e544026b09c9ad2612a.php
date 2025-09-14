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

        .envelope-animation {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-8px);
            }
        }

        .btn-primary {
            transition: all 0.3s ease;
        }

        .btn-primary:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.25);
        }

        .btn-primary:disabled {
            cursor: not-allowed;
            opacity: 0.7;
        }
    </style>
    </head>

    <body class="min-h-screen flex items-center justify-center p-5">
        <div class="w-full max-w-md bg-white rounded-xl shadow-lg overflow-hidden">
            <!-- Header -->
            <div class="bg-primary text-white py-6 px-6 text-center">
                <div
                    class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-3 envelope-animation">
                    <i class="fas fa-envelope text-white text-2xl"></i>
                </div>
                <h1 class="text-2xl font-bold mb-2">Verify Your Email</h1>
                <p class="opacity-90">We've sent a verification link to email</p>
            </div>

            <div class="px-6 py-6">
                <!-- Status Message -->
                <?php if(session('status') == 'verification-link-sent'): ?>
                    <div class="mb-6 bg-green-100 text-green-700 px-4 py-3 rounded-lg flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        A new verification link has been sent to your email address.
                    </div>
                <?php endif; ?>

                <!-- Error Message -->
                <?php if($errors->any()): ?>
                    <div class="mb-6 bg-red-100 text-red-700 px-4 py-3 rounded-lg flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <?php echo e($errors->first()); ?>

                    </div>
                <?php endif; ?>

                <div class="mb-6 text-gray-600 bg-blue-50 p-4 rounded-lg text-sm">
                    <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                    Before proceeding, please check your email for a verification link. If you did not receive the
                    email,
                </div>

                <div class="flex flex-col space-y-4">
                    <form method="POST" action="<?php echo e(route('verification.send')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit"
                            class="btn-primary w-full bg-primary hover:bg-primary-dark text-white font-medium py-3 px-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary flex items-center justify-center"
                            <i class="fas fa-paper-plane mr-2"></i>
                            Resend Verification Email
                        </button>
                    </form>



                    <div class="relative my-4">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-2 bg-white text-gray-500">Or</span>
                        </div>
                    </div>

                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit"
                            class="w-full text-gray-600 hover:text-gray-800 font-medium py-2 px-4 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-300 transition duration-150 flex items-center justify-center">
                            <i class="fas fa-sign-out-alt mr-2"></i>
                            Log Out
                        </button>
                    </form>
                </div>
            </div>

            <!-- Additional Help Section -->
            <div class="bg-gray-50 py-4 px-6 text-sm text-gray-600 border-t">
                <p class="font-medium mb-2"><i class="fas fa-question-circle text-primary mr-1"></i> Didn't receive the
                    email?</p>
                <ul class="list-disc pl-5 space-y-1">
                    <li>Check your spam or junk folder</li>
                    <li>Make sure you entered your email correctly</li>
                    <li>Wait a few minutes - it may take a while to arrive</li>
                </ul>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Add animation to the button when it's enabled
                const resendButton = document.querySelector('button[type="submit"]');

                if (resendButton) {
                    resendButton.addEventListener('mouseenter', function() {
                        if (!this.disabled) {
                            this.classList.add('hover:scale-105');
                        }
                    });

                    resendButton.addEventListener('mouseleave', function() {
                        this.classList.remove('hover:scale-105');
                    });
                }

                // Countdown timer for resend button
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
<?php /**PATH C:\xamppTest\htdocs\web\artical\resources\views/auth/verify-email.blade.php ENDPATH**/ ?>