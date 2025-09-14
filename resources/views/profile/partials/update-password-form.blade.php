<section>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3B82F6',
                        secondary: '#6366F1',
                        success: '#10B981',
                        warning: '#F59E0B',
                        error: '#EF4444',
                        dark: '#1F2937',
                        light: '#F9FAFB'
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');


        .password-container {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #9CA3AF;
            transition: color 0.3s;
        }

        .toggle-password:hover {
            color: #4B5563;
        }

        .success-message {
            transition: all 0.5s ease;
        }

        input:focus {
            outline: none;
            ring: 2px;
        }
    </style>
    <header>
        <h2 class="text-lg font-medium ">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-sm ">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
        <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center">
            <i class="fas fa-lock text-white"></i>
        </div>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        <!-- Current Password -->
        <div>
            <label for="update_password_current_password" class="block text-sm font-medium text-gray-700 mb-1">Current Password</label>
            <div class="password-container relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-key text-gray-400"></i>
                </div>
                <input id="update_password_current_password" name="current_password" type="password" class="pl-10 pr-10 w-full rounded-lg border-gray-300 bg-gray-50 border py-2.5 px-4 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" autocomplete="current-password" />
                <span class="toggle-password" onclick="togglePassword('update_password_current_password')">
                    <i class="fas fa-eye"></i>
                </span>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2 text-error" />
        </div>

        <!-- New Password -->
        <div>
            <label for="update_password_password" class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
            <div class="password-container relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-lock text-gray-400"></i>
                </div>
                <input id="update_password_password" name="password" type="password" class="pl-10 pr-10 w-full rounded-lg border-gray-300 bg-gray-50 border py-2.5 px-4 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" autocomplete="new-password" />
                <span class="toggle-password" onclick="togglePassword('update_password_password')">
                    <i class="fas fa-eye"></i>
                </span>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2 text-error" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="update_password_password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
            <div class="password-container relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-lock text-gray-400"></i>
                </div>
                <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="pl-10 pr-10 w-full rounded-lg border-gray-300 bg-gray-50 border py-2.5 px-4 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" autocomplete="new-password" />
                <span class="toggle-password" onclick="togglePassword('update_password_password_confirmation')">
                    <i class="fas fa-eye"></i>
                </span>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2 text-error" />
        </div>

        <!-- Password Requirements -->
        <div class="p-4 bg-blue-50 rounded-lg">
            <h3 class="text-sm font-medium text-blue-800 mb-2">Password Requirements</h3>
            <ul class="text-xs text-blue-600 space-y-1">
                <li class="flex items-center"><i class="fas fa-check-circle mr-2 text-success"></i> Minimum 8 characters</li>
                <li class="flex items-center"><i class="fas fa-check-circle mr-2 text-success"></i> At least one uppercase letter</li>
                <li class="flex items-center"><i class="fas fa-check-circle mr-2 text-success"></i> At least one number</li>
                <li class="flex items-center"><i class="fas fa-check-circle mr-2 text-success"></i> At least one special character</li>
            </ul>
        </div>

        <!-- Save Button -->
        <div class="flex items-center gap-4 pt-4">
            <button type="submit" class="flex items-center justify-center px-5 py-2.5 bg-primary text-white font-medium rounded-lg hover:bg-blue-700 transition duration-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                <i class="fas fa-save mr-2"></i> {{ __('Save') }}
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="success-message text-sm text-green-600 flex items-center"
                >
                    <i class="fas fa-check-circle mr-1.5"></i> {{ __('Saved.') }}
                </p>
            @endif
        </div>
    </form>
    <script>
        function togglePassword(inputId) {
            const passwordInput = document.getElementById(inputId);
            const eyeIcon = passwordInput.nextElementSibling.querySelector('i');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }

        // Add interactive styling to password inputs
        document.querySelectorAll('.password-container input').forEach(input => {
            input.addEventListener('focus', () => {
                input.parentElement.classList.add('ring-2', 'ring-primary', 'ring-opacity-50');
                input.parentElement.classList.remove('border-gray-300');
            });

            input.addEventListener('blur', () => {
                input.parentElement.classList.remove('ring-2', 'ring-primary', 'ring-opacity-50');
                input.parentElement.classList.add('border-gray-300');
            });
        });
    </script>
</section>

{{-- <section>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3B82F6',
                        secondary: '#6366F1',
                        success: '#10B981',
                        warning: '#F59E0B',
                        error: '#EF4444',
                        dark: '#1F2937',
                        light: '#F9FAFB'
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');


        .password-container {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #9CA3AF;
            transition: color 0.3s;
        }

        .toggle-password:hover {
            color: #4B5563;
        }

        .success-message {
            transition: all 0.5s ease;
        }

        input:focus {
            outline: none;
            ring: 2px;
        }
    </style>

    <div class="max-w-md w-full bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="p-8">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-dark">Update Password</h2>
                <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center">
                    <i class="fas fa-lock text-white"></i>
                </div>
            </div>

            <p class="text-gray-600 mb-8">
                Ensure your account is using a long, random password to stay secure.
            </p>

            <form method="post" action="{{ route('password.update') }}" class="space-y-6">
                @csrf
                @method('put')

                <!-- Current Password -->
                <div>
                    <label for="update_password_current_password" class="block text-sm font-medium text-gray-700 mb-1">Current Password</label>
                    <div class="password-container relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-key text-gray-400"></i>
                        </div>
                        <input id="update_password_current_password" name="current_password" type="password" class="pl-10 pr-10 w-full rounded-lg border-gray-300 bg-gray-50 border py-2.5 px-4 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" autocomplete="current-password" />
                        <span class="toggle-password" onclick="togglePassword('update_password_current_password')">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                    <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2 text-error" />
                </div>

                <!-- New Password -->
                <div>
                    <label for="update_password_password" class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                    <div class="password-container relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input id="update_password_password" name="password" type="password" class="pl-10 pr-10 w-full rounded-lg border-gray-300 bg-gray-50 border py-2.5 px-4 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" autocomplete="new-password" />
                        <span class="toggle-password" onclick="togglePassword('update_password_password')">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                    <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2 text-error" />
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="update_password_password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                    <div class="password-container relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="pl-10 pr-10 w-full rounded-lg border-gray-300 bg-gray-50 border py-2.5 px-4 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" autocomplete="new-password" />
                        <span class="toggle-password" onclick="togglePassword('update_password_password_confirmation')">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                    <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2 text-error" />
                </div>

                <!-- Password Requirements -->
                <div class="p-4 bg-blue-50 rounded-lg">
                    <h3 class="text-sm font-medium text-blue-800 mb-2">Password Requirements</h3>
                    <ul class="text-xs text-blue-600 space-y-1">
                        <li class="flex items-center"><i class="fas fa-check-circle mr-2 text-success"></i> Minimum 8 characters</li>
                        <li class="flex items-center"><i class="fas fa-check-circle mr-2 text-success"></i> At least one uppercase letter</li>
                        <li class="flex items-center"><i class="fas fa-check-circle mr-2 text-success"></i> At least one number</li>
                        <li class="flex items-center"><i class="fas fa-check-circle mr-2 text-success"></i> At least one special character</li>
                    </ul>
                </div>

                <!-- Save Button -->
                <div class="flex items-center gap-4 pt-4">
                    <button type="submit" class="flex items-center justify-center px-5 py-2.5 bg-primary text-white font-medium rounded-lg hover:bg-blue-700 transition duration-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                        <i class="fas fa-save mr-2"></i> {{ __('Save') }}
                    </button>

                    @if (session('status') === 'password-updated')
                        <p
                            x-data="{ show: true }"
                            x-show="show"
                            x-transition
                            x-init="setTimeout(() => show = false, 2000)"
                            class="success-message text-sm text-green-600 flex items-center"
                        >
                            <i class="fas fa-check-circle mr-1.5"></i> {{ __('Saved.') }}
                        </p>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePassword(inputId) {
            const passwordInput = document.getElementById(inputId);
            const eyeIcon = passwordInput.nextElementSibling.querySelector('i');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }

        // Add interactive styling to password inputs
        document.querySelectorAll('.password-container input').forEach(input => {
            input.addEventListener('focus', () => {
                input.parentElement.classList.add('ring-2', 'ring-primary', 'ring-opacity-50');
                input.parentElement.classList.remove('border-gray-300');
            });

            input.addEventListener('blur', () => {
                input.parentElement.classList.remove('ring-2', 'ring-primary', 'ring-opacity-50');
                input.parentElement.classList.add('border-gray-300');
            });
        });
    </script>

</section> --}}