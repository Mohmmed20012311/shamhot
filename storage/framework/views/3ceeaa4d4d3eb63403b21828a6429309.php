<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <title> book an Appointment</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(120deg, #fdfbfb 0%, #ebedee 100%);
        }
        .select-arrow {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%230ea5e9'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 1.5em;
        }
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
    </style>
    <div class="container max-w-4xl mx-auto">
        <!-- Header -->
        <header class="text-center mb-10">
            <h1 class="text-3xl md:text-4xl font-bold mb-3">Nutrition & Dietetics Consultation</h1>
            <p class="text-gray-600 text-lg">Book your appointment with our expert nutrition doctors</p>
        </header>

        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Hero Section -->
            <div class="bg-gradient-to-r from-[#485a46] to-[#658262] text-white p-6 md:p-8 text-center">
                <div class="flex justify-center mb-4">
                    <div class="w-24 h-24 rounded-full bg-white/20 flex items-center justify-center">
                    </div>
                </div>
                <h2 class="text-2xl md:text-3xl font-bold mb-2">Book Your Appointment</h2>
                <p class="opacity-90">Select your country from the dropdown below to see booking details and prices</p>
            </div>

            <!-- Form Content -->
            <div class="p-6 md:p-8">
                <!-- Country Selection -->
                <div class="mb-8">
                    <label for="country" class="block text-gray-700 mb-2 font-medium">Select Your Country</label>
                    <div class="relative">
                        <select id="country" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 select-arrow appearance-none bg-white text-gray-700">
                            <option value="" selected disabled>-- Please select --</option>
                            <option value="egypt">Egypt</option>
                            <option value="other">Other Countries</option>
                        </select>
                        <i class="fas fa-globe-americas absolute right-3 top-3.5 text-blue-500"></i>
                    </div>
                </div>

                <!-- Dynamic Content -->
                <div id="egyptInfo" class="hidden">
                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg mb-6 card-hover">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <i class="fas fa-info-circle text-blue-500 text-xl mt-1"></i>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-lg font-medium text-blue-800">Booking in Egypt</h3>
                                <div class="mt-2 text-blue-700">
                                    <p class="flex justify-between mb-2">
                                        <span>Consultation Fee:</span>
                                        <span class="font-bold">1350 EGP + Transfer fees</span>
                                        <span>Duration:</span>
                                        <span class="font-bold">one month</span>
                                    </p>
                                    <p class="flex justify-between">
                                        <span>Consultation Fee:</span>
                                        <span class="font-bold">3000 EGP + Transfer fees</span>
                                        <span>Duration:</span>
                                        <span class="font-bold">three month</span>
                                    </p>
                                    <p class="flex justify-between">
                                        <span>details:</span>
                                        <span class="font-bold"> It will be a daily follow-up on WhatsApp, and it is necessary to check on the Zoom program.</span>
                                    </p>
                                    <p class="flex justify-between">
                                        <span class="font-bold"> But first, you talk to the doctor on WhatsApp and explain the situation to him, and he will accept first.</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="otherInfo" class="hidden">
                    <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-lg mb-6 card-hover">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <i class="fas fa-info-circle text-green-500 text-xl mt-1"></i>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-lg font-medium text-green-800">International Booking</h3>
                                <div class="mt-2 text-green-700">
                                    <p class="flex justify-between mb-2">
                                        <span>Consultation Fee:</span>
                                        <span class="font-bold">$120 OR 400 dirhams + Transfer fees</span>
                                        <span>Duration:</span>
                                        <span class="font-bold">one month</span>
                                    </p>
                                    <p class="flex justify-between">
                                        <span>Consultation Fee:</span>
                                        <span class="font-bold">$250 OR 800 dirhams + Transfer fees</span>
                                        <span>Duration:</span>
                                        <span class="font-bold">three month</span>
                                    </p>
                                    <p class="flex justify-between">
                                        <span>details:</span>
                                        <span class="font-bold"> It will be a daily follow-up on WhatsApp, and it is necessary to check on the Zoom program.</span>
                                    </p>
                                    <p class="flex justify-between">
                                        <span class="font-bold"> But first, you talk to the doctor on WhatsApp and explain the situation to him, and he will accept first.</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Booking Info -->
                <div class="bg-gray-50 p-4 rounded-lg mb-6">
                    <h3 class="text-lg font-medium text-gray-800 mb-3">What's included in your consultation:</h3>
                    <ul class="list-disc list-inside space-y-2 text-gray-600">
                        <li>Personalized nutrition assessment</li>
                        <li>Customized meal plan</li>
                        <li>Dietary recommendations based on your health goals</li>
                        <li>Follow-up support via WhatsApp</li>
                        <li>Recipe suggestions and shopping guide</li>
                    </ul>
                </div>

                <!-- Book Now Button -->
                <div class="text-center mt-8">
                    <button id="bookButton" class="bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-8 rounded-full text-lg transition duration-300 transform hover:scale-105 flex items-center justify-center mx-auto shadow-lg">
                        <i class="fab fa-whatsapp mr-2 text-xl"></i> book an Appointment
                    </button>
                </div>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const countrySelect = document.getElementById('country');
            const egyptInfo = document.getElementById('egyptInfo');
            const otherInfo = document.getElementById('otherInfo');
            const bookButton = document.getElementById('bookButton');

            countrySelect.addEventListener('change', function() {
                // Hide all info divs first
                egyptInfo.classList.add('hidden');
                otherInfo.classList.add('hidden');

                // Show the selected one
                if (this.value === 'egypt') {
                    egyptInfo.classList.remove('hidden');
                } else if (this.value === 'other') {
                    otherInfo.classList.remove('hidden');
                }
            });

            bookButton.addEventListener('click', function() {
                const country = countrySelect.value;

                if (!country) {
                    alert('Please select your country first.');
                    return;
                }

                let message = "Hello, I would like to book an appointment with the nutrition doctor. ";
                let num = "";

                if (country === 'egypt') {
                    message += "I'm from Egypt.";
                    num="+201014732180";
                } else {
                    message += "I'm from outside Egypt.";
                    num="+971566454428";
                }

                // Encode the message for URL
                const encodedMessage = encodeURIComponent(message);
                const encodednum = encodeURIComponent(num);

                // Open WhatsApp with the pre-filled message
                window.open(`https://wa.me/${encodednum}?text=${encodedMessage}`, '_blank');
            });
        });
    </script>
</body>


 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>

<?php /**PATH C:\xamppTest\htdocs\web\artical\resources\views/bookAppointment.blade.php ENDPATH**/ ?>