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
    <?php $__env->startSection('title', 'about us'); ?>
    <!-- Hero Section -->
    <div class="px-10">
    <section class="py-16 bg-[#f0fcf4] text-[#658262]">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">About Dr. Walid Shamhot</h1>
            <p class="text-xl max-w-3xl mx-auto">A specialized nutritionist, one of the top five in the Middle East, with over 10 years of experience helping clients achieve their health goals through personalized nutrition plans.</p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-12">
        <!-- Doctor Profile -->
        <div class="flex flex-col md:flex-row gap-12 mb-16 items-center">
            <div class="md:w-1/3">
                <div class="   flex items-center justify-center ">
                    <img class="rounded-2xl shadow-lg" src="<?php echo e(url('image/aboutUS.jpg')); ?>" alt="">
                </div>
            </div>
            <div class="md:w-2/3">
                <h2 class="text-3xl font-bold text-[#658262] mb-4">Dr. Walid Shamhot</h2>
                <p class="text-[#658262] text-xl mb-6">Clinical Nutrition Specialist and One of the top 5 in the middle east</p>
                <p class="text-lg leading-relaxed mb-4">Dr. Walid Shamhot is a renowned nutrition specialist with a passion for helping people transform their lives through proper nutrition. With a Doctorate in Nutritional Sciences and multiple certifications in dietetics and sports nutrition, Dr. Shamhot brings a scientific yet practical approach to nutrition counseling.</p>
                <p class="text-lg leading-relaxed mb-6">His philosophy centers on creating sustainable eating habits rather than restrictive diets, ensuring long-term health benefits for his clients. He believes that nutrition should be personalized, enjoyable, and aligned with each individual's lifestyle and goals.</p>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="flex items-center">
                        <div class="bg-green-100 w-10 h-10 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-graduation-cap "></i>
                        </div>
                        <span>Pennnsylvania Master degree in clinical nutrition</span>
                    </div>
                    <div class="flex items-center">
                        <div class="bg-green-100 w-10 h-10 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-award text-[#658262]"></i>
                        </div>
                        <span>Master of Therapeutic Nutrition</span>
                    </div>
                    <div class="flex items-center">
                        <div class="bg-green-100 w-10 h-10 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-dumbbell text-[#658262]"></i>
                        </div>
                        <span>Scope International Nutrition Accreditation</span>
                    </div>
                    <div class="flex items-center">
                        <div class="bg-green-100 w-10 h-10 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-heart text-[#658262]"></i>
                        </div>
                        <span>American board in clinical nutrition</span>
                    </div>
                    <div class="flex items-center">
                        <div class="bg-green-100 w-10 h-10 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-dumbbell text-[#658262]"></i>
                        </div>
                        <span>Stanford University Certified in Pediatric Nutrition</span>
                    </div>

                </div>
            </div>
        </div>

        <!-- Mission & Approach -->
        <div class="grid md:grid-cols-2 gap-12 mb-16">
            <div>
                <h2 class="text-3xl font-bold text-[#658262] mb-6">My Mission</h2>
                <p class="text-lg leading-relaxed mb-4">To empower individuals to take control of their health through evidence-based nutritional guidance, personalized meal planning, and ongoing support. I believe that proper nutrition is the foundation of overall wellness and can prevent and manage various health conditions.</p>
                <p class="text-lg leading-relaxed">My goal is to help clients develop a positive relationship with food, understand their nutritional needs, and make sustainable changes that lead to lifelong health benefits.</p>
            </div>
            <div>
                <h2 class="text-3xl font-bold text-[#658262] mb-6">My Approach</h2>
                <p class="text-lg leading-relaxed mb-4">I take a comprehensive and personalized approach to nutrition counseling. Each client receives an individualized plan based on their unique health status, goals, preferences, and lifestyle.</p>
                <p class="text-lg leading-relaxed">Rather than promoting fad diets or quick fixes, I focus on science-backed nutritional strategies that promote sustainable health improvements. My approach combines the latest nutritional research with practical, real-world application.</p>
            </div>
        </div>

        <!-- Services -->
        <div class="mb-16">
            <h2 class="text-3xl font-bold text-center text-[#658262] mb-12">Specialized Services</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white rounded-xl shadow-lg p-6 transition-transform duration-300 hover:scale-105">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-4 mx-auto">
                        <i class="fas fa-weight text-2xl text-[#658262]"></i>
                    </div>
                    <h3 class="text-xl font-bold text-center mb-3">Weight Management</h3>
                    <p class="text-gray-600 text-center">Personalized plans for healthy weight loss or gain based on your body type and metabolism.</p>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 transition-transform duration-300 hover:scale-105">
                    <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mb-4 mx-auto">
                        <i class="fas fa-running text-2xl text-amber-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-center mb-3">Sports Nutrition</h3>
                    <p class="text-gray-600 text-center">Optimize athletic performance with nutrition plans designed for athletes and active individuals.</p>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6 transition-transform duration-300 hover:scale-105">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-4 mx-auto">
                        <i class="fas fa-heartbeat text-2xl text-blue-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-center mb-3">Medical Nutrition Therapy</h3>
                    <p class="text-gray-600 text-center">Specialized diets for managing diabetes, heart disease, gastrointestinal disorders, and other conditions.</p>
                </div>
            </div>
        </div>

        <!-- Methodology -->
        <div class="bg-green-50 rounded-2xl p-8 mb-16">
            <h2 class="text-3xl font-bold text-center text-[#658262] mb-12">My Methodology</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-20 h-20 mx-auto bg-green-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-user-check text-3xl text-[#658262]"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Comprehensive Assessment</h3>
                    <p class="text-gray-700">In-depth evaluation of your health history, dietary habits, lifestyle, and goals to create a personalized plan.</p>
                </div>

                <div class="text-center">
                    <div class="w-20 h-20 mx-auto bg-green-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-chart-line text-3xl text-[#658262]"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Ongoing Monitoring</h3>
                    <p class="text-gray-700">Regular follow-ups and adjustments to your plan based on your progress and changing needs.</p>
                </div>

                <div class="text-center">
                    <div class="w-20 h-20 mx-auto bg-green-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-graduation-cap text-3xl text-[#658262]"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Education & Empowerment</h3>
                    <p class="text-gray-700">Teaching you the principles of nutrition so you can make informed choices for lifelong health.</p>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="text-center bg-[#f0fcf4] text-[#658262] rounded-2xl p-12 mb-16">
            <h2 class="text-3xl font-bold mb-6">Ready to Start Your Health Journey?</h2>
            <p class="text-xl mb-8">Schedule a consultation with Dr. Walid Shamhot and get a personalized nutrition plan designed for your specific needs and goals</p>
            <a href="<?php echo e(route('bookAppointment')); ?>"><button class=" bg-[#fff4c7] hover:bg-customGreenLight text-white font-bold py-5 px-10 rounded-xl shadow-lg button-hover text-xl mb-14 relative overflow-hidden group">
                <div class="absolute inset-0 w-3 h-3 bg-white rounded-full opacity-10 group-hover:scale-150 transition-all duration-500 transform" style="top: 50%; left: 50%; transform: translate(-50%, -50%);"></div>
                <i class="fas fa-calendar-check mr-3"></i>book now
            </button>
        </a>
    </div>

</div>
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
<?php /**PATH C:\xamppTest\htdocs\web\artical\resources\views/aboutUs.blade.php ENDPATH**/ ?>