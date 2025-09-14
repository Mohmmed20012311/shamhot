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


        .file-input-container {
            position: relative;
            overflow: hidden;
            display: inline-block;
            cursor: pointer;
        }

        .file-input-container input[type="file"] {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            cursor: pointer;
        }

        .profile-image-preview {
            transition: all 0.3s ease;
        }

        .profile-image-preview:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        .success-message {
            transition: all 0.5s ease;
        }
    </style>
    <header>
        <h2 class="text-lg font-medium ">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm ">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>


    <form method="post" action="{{ route('profile.update') }}" class="space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <!-- Profile Image Upload -->
        <div class="space-y-4">
            <label class="block text-sm font-medium text-gray-700">Profile Image</label>

            <div class="flex items-center space-x-6">
                <div class="shrink-0">
                    <img id='preview_img' onerror="this.src='{{ asset('storage/image/default-profile.png') }}'" class="profile-image-preview h-20 w-20 object-cover rounded-full border-2 border-gray-300" src="{{old('image', asset('storage/' . $user->image))}}" alt="profile image" />
                </div>

                <label class="file-input-container">
                    <div class="px-4 py-2.5 bg-primary text-white text-sm font-medium rounded-lg cursor-pointer hover:bg-blue-700 transition duration-300 flex items-center">
                        <i class="fas fa-cloud-upload-alt mr-2"></i>
                        Upload new image
                    </div>
                    <input id="image" name="image" type="file" class="hidden" onchange="previewImage(this)" />
                </label>
            </div>
            <p class="text-xs text-gray-500">PNG, JPG up to 2MB</p>
            <x-input-error class="mt-2" :messages="$errors->get('image')" />
        </div>

        <!-- Name Field -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-user text-gray-400"></i>
                </div>
                <input id="name" name="name" type="text" class="pl-10 w-full rounded-lg border-gray-300 bg-gray-50 border py-2 px-4 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" value="{{old('name', $user->name)}}" required autofocus autocomplete="name" />
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <!-- Email Field -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-envelope text-gray-400"></i>
                </div>
                <input id="email" name="email" type="email" class="pl-10 w-full rounded-lg border-gray-300 bg-gray-50 border py-2 px-4 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" value="{{old('email', $user->email)}}" required autocomplete="username" />
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-4 p-3 bg-yellow-50 rounded-lg border border-yellow-200">
                    <p class="text-sm text-yellow-800">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="ml-1 font-medium text-yellow-900 underline hover:text-yellow-800">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm font-medium text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <!-- Save Button -->
        <div class="flex items-center gap-4 pt-4">
            <button type="submit" class="flex items-center justify-center px-5 py-2.5 bg-primary text-white font-medium rounded-lg hover:bg-blue-700 transition duration-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                <i class="fas fa-save mr-2"></i> {{ __('Save') }}
            </button>

            @if (session('status') === 'profile-updated')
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
        function previewImage(input) {
            const preview = document.getElementById('preview_img');
            const file = input.files[0];

            if (file) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                }

                reader.readAsDataURL(file);
            }
        }

        // Add some interactive styling to form inputs
        document.querySelectorAll('input').forEach(input => {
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

