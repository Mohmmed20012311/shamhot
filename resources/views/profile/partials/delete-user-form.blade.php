<section class="space-y-6">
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


        .modal-overlay {
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }

        .modal-overlay.show {
            opacity: 1;
            pointer-events: auto;
        }

        .modal-content {
            transform: scale(0.9);
            opacity: 0;
            transition: all 0.3s ease;
        }

        .modal-overlay.show .modal-content {
            transform: scale(1);
            opacity: 1;
        }

        .delete-button {
            transition: all 0.3s ease;
        }

        .delete-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(239, 68, 68, 0.4);
        }
    </style>
    <header>
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-dark">
                Delete Account
            </h2>
            <div class="w-10 h-10 rounded-full bg-error bg-opacity-20 flex items-center justify-center">
                <i class="fas fa-exclamation-triangle text-error"></i>
            </div>
        </div>

        <p class="mt-4 text-gray-600">
            Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.
        </p>
    </header>
    <button
    id="delete-account-btn"
    class="delete-button px-6 py-3 bg-error text-white font-medium rounded-lg hover:bg-red-700 transition duration-300 flex items-center justify-center space-x-2 w-full"
>
    <i class="fas fa-trash-alt"></i>
    <span>Delete Account</span>
</button>

<!-- Modal -->
<div id="modal-overlay" class="modal-overlay fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
    <div class="modal-content bg-white rounded-xl shadow-2xl max-w-md w-full overflow-hidden">
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold text-dark">
                    Confirm Account Deletion
                </h2>
                <button type="button" id="close-modal" class="text-gray-400 hover:text-gray-500">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <div class="bg-red-50 p-4 rounded-lg mb-4">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-400 text-xl mt-0.5"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-red-700">
                            Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-lock text-gray-400"></i>
                    </div>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        class="pl-10 w-full rounded-lg border-gray-300 bg-gray-50 border py-2.5 px-4 focus:outline-none focus:ring-2 focus:ring-error focus:border-transparent"
                        placeholder="Enter your password"
                        required
                    />
                </div>
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2 text-error" />
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <button
                    type="button"
                    id="cancel-button"
                    class="px-4 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition duration-300"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="px-4 py-2.5 bg-error text-white font-medium rounded-lg hover:bg-red-700 transition duration-300 flex items-center space-x-2"
                >
                    <i class="fas fa-trash-alt"></i>
                    <span>Delete Account</span>
                </button>
            </div>
        </form>
    </div>
</div>
</section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
const modalOverlay = document.getElementById('modal-overlay');
const deleteAccountBtn = document.getElementById('delete-account-btn');
const closeModal = document.getElementById('close-modal');
const cancelButton = document.getElementById('cancel-button');

// Open modal
deleteAccountBtn.addEventListener('click', function() {
    modalOverlay.classList.add('show');
    document.body.style.overflow = 'hidden'; // Prevent scrolling
});

// Close modal
function closeModalFunc() {
    modalOverlay.classList.remove('show');
    document.body.style.overflow = ''; // Re-enable scrolling
}

closeModal.addEventListener('click', closeModalFunc);
cancelButton.addEventListener('click', closeModalFunc);

// Close modal when clicking outside
modalOverlay.addEventListener('click', function(e) {
    if (e.target === modalOverlay) {
        closeModalFunc();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && modalOverlay.classList.contains('show')) {
        closeModalFunc();
    }
});

// Add focus styles to inputs
const passwordInput = document.getElementById('password');

passwordInput.addEventListener('focus', function() {
    this.parentElement.classList.add('ring-2', 'ring-error', 'ring-opacity-50');
    this.parentElement.classList.remove('border-gray-300');
});

passwordInput.addEventListener('blur', function() {
    this.parentElement.classList.remove('ring-2', 'ring-error', 'ring-opacity-50');
    this.parentElement.classList.add('border-gray-300');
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


        .modal-overlay {
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }

        .modal-overlay.show {
            opacity: 1;
            pointer-events: auto;
        }

        .modal-content {
            transform: scale(0.9);
            opacity: 0;
            transition: all 0.3s ease;
        }

        .modal-overlay.show .modal-content {
            transform: scale(1);
            opacity: 1;
        }

        .delete-button {
            transition: all 0.3s ease;
        }

        .delete-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(239, 68, 68, 0.4);
        }
    </style>

    <div class="max-w-2xl w-full bg-white rounded-xl shadow-lg overflow-hidden p-8">
        <section class="space-y-6">
            <header>
                <div class="flex items-center justify-between">
                    <h2 class="text-2xl font-bold text-dark">
                        Delete Account
                    </h2>
                    <div class="w-10 h-10 rounded-full bg-error bg-opacity-20 flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-error"></i>
                    </div>
                </div>

                <p class="mt-4 text-gray-600">
                    Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.
                </p>
            </header>

            <button
                id="delete-account-btn"
                class="delete-button px-6 py-3 bg-error text-white font-medium rounded-lg hover:bg-red-700 transition duration-300 flex items-center justify-center space-x-2 w-full"
            >
                <i class="fas fa-trash-alt"></i>
                <span>Delete Account</span>
            </button>

            <!-- Modal -->
            <div id="modal-overlay" class="modal-overlay fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
                <div class="modal-content bg-white rounded-xl shadow-2xl max-w-md w-full overflow-hidden">
                    <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
                        @csrf
                        @method('delete')

                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-xl font-bold text-dark">
                                Confirm Account Deletion
                            </h2>
                            <button type="button" id="close-modal" class="text-gray-400 hover:text-gray-500">
                                <i class="fas fa-times text-xl"></i>
                            </button>
                        </div>

                        <div class="bg-red-50 p-4 rounded-lg mb-4">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-exclamation-circle text-red-400 text-xl mt-0.5"></i>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-red-700">
                                        Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-lock text-gray-400"></i>
                                </div>
                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    class="pl-10 w-full rounded-lg border-gray-300 bg-gray-50 border py-2.5 px-4 focus:outline-none focus:ring-2 focus:ring-error focus:border-transparent"
                                    placeholder="Enter your password"
                                    required
                                />
                            </div>
                            <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2 text-error" />
                        </div>

                        <div class="mt-6 flex justify-end space-x-3">
                            <button
                                type="button"
                                id="cancel-button"
                                class="px-4 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition duration-300"
                            >
                                Cancel
                            </button>

                            <button
                                type="submit"
                                class="px-4 py-2.5 bg-error text-white font-medium rounded-lg hover:bg-red-700 transition duration-300 flex items-center space-x-2"
                            >
                                <i class="fas fa-trash-alt"></i>
                                <span>Delete Account</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modalOverlay = document.getElementById('modal-overlay');
            const deleteAccountBtn = document.getElementById('delete-account-btn');
            const closeModal = document.getElementById('close-modal');
            const cancelButton = document.getElementById('cancel-button');

            // Open modal
            deleteAccountBtn.addEventListener('click', function() {
                modalOverlay.classList.add('show');
                document.body.style.overflow = 'hidden'; // Prevent scrolling
            });

            // Close modal
            function closeModalFunc() {
                modalOverlay.classList.remove('show');
                document.body.style.overflow = ''; // Re-enable scrolling
            }

            closeModal.addEventListener('click', closeModalFunc);
            cancelButton.addEventListener('click', closeModalFunc);

            // Close modal when clicking outside
            modalOverlay.addEventListener('click', function(e) {
                if (e.target === modalOverlay) {
                    closeModalFunc();
                }
            });

            // Close modal with Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && modalOverlay.classList.contains('show')) {
                    closeModalFunc();
                }
            });

            // Add focus styles to inputs
            const passwordInput = document.getElementById('password');

            passwordInput.addEventListener('focus', function() {
                this.parentElement.classList.add('ring-2', 'ring-error', 'ring-opacity-50');
                this.parentElement.classList.remove('border-gray-300');
            });

            passwordInput.addEventListener('blur', function() {
                this.parentElement.classList.remove('ring-2', 'ring-error', 'ring-opacity-50');
                this.parentElement.classList.add('border-gray-300');
            });
        });
    </script>
</section> --}}
