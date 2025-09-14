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
    <?php $__env->startSection('title', 'Successful cases'); ?>
    <!-- Hero Section -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap');

        body {
            font-family: 'Tajawal', sans-serif;
            direction: ltr;
        }

        .experiment-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            background: white;
            border-radius: 16px;
            overflow: hidden;
            position: relative;
        }

        .experiment-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .experiment-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #FF9A8B 0%, #FF6A88 55%, #FF99AC 100%);
            z-index: 10;
        }

        .image-container {
            position: relative;
            overflow: hidden;
            height: 280px;
        }

        .experiment-image {
            transition: transform 0.7s ease;
            height: 100%;
            width: 100%;
            object-fit: cover;
        }

        .experiment-card:hover .experiment-image {
            transform: scale(1.1);
        }

        .overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.8) 0%, transparent 100%);
            padding: 30px 20px 20px;
            color: white;
            transform: translateY(100%);
            transition: transform 0.4s ease;
        }

        .experiment-card:hover .overlay {
            transform: translateY(0);
        }

        .stats-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%);
            color: white;
            padding: 8px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            z-index: 5;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .progress-ring {
            transform: rotate(-90deg);
        }

        .progress-ring__circle {
            transition: stroke-dashoffset 0.8s ease;
        }

        .see-more-btn {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            transition: all 0.3s ease;
        }

        .see-more-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(37, 117, 252, 0.3);
        }

        .empty-state {
            background: linear-gradient(135deg, #fdfcfb 0%, #e2d1c3 100%);
            border-radius: 16px;
        }
    </style>
    <!-- Main Content -->
    <div class="container mx-auto  p-22">
        <h2 class="text-4xl font-bold text-center text-gray-800 mb-4">تجارب النجاح</h2>
        <p class="text-center text-gray-600 mb-16 max-w-2xl mx-auto">قصص النجاح والإنجازات الملهمة لعملائنا الذين حققوا
            أهدافهم الصحية والجسدية</p>

        <div class="grid grid-cols-1  md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3 gap-8">
            <?php $__empty_1 = true; $__currentLoopData = $experiments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $experiment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="rounded-2xl shadow-lg experiment-card group">
                    <div class="image-container">
                        <span class="stats-badge">
                            <i class="fas fa-weight-scale ml-1"></i>
                            <?php echo e($experiment->from_num - $experiment->to_num); ?> كيلو
                        </span>
                        <img class="experiment-image" src="<?php echo e(url($experiment->image)); ?>" alt="<?php echo e($experiment->title); ?>"
                            loading="lazy">

                        <div class="overlay">
                            <h3 class="text-xl font-bold mb-2"><?php echo e($experiment->title); ?></h3>
                        </div>
                    </div>

                    <div class="p-5">
                        <h3 class="text-xl font-bold text-gray-800 mb-3"><?php echo e($experiment->title); ?></h3>

                        <div class="flex items-center justify-between mb-4">
                            <div class="text-center">
                                <div class="text-2xl font-bold text-blue-600"><?php echo e($experiment->from_num); ?></div>
                                <div class="text-sm text-gray-500">الوزن السابق</div>
                            </div>

                            <div class="relative w-16 h-16">
                                <svg class="progress-ring w-16 h-16" width="64" height="64">
                                    <circle class="progress-ring__circle" stroke="url(#gradient)" stroke-width="4"
                                        fill="transparent" r="28" cx="32" cy="32"
                                        stroke-dasharray="175.93"
                                        stroke-dashoffset="<?php echo e(175.93 - (($experiment->from_num - $experiment->to_num) / $experiment->from_num) * 175.93); ?>" />
                                    <defs>
                                        <linearGradient id="gradient" x1="0%" y1="0%" x2="100%"
                                            y2="0%">
                                            <stop offset="0%" stop-color="#43cea2" />
                                            <stop offset="100%" stop-color="#185a9d" />
                                        </linearGradient>
                                    </defs>
                                </svg>
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <span class="text-sm font-bold text-gray-700">
                                        <?php echo e(round((($experiment->from_num - $experiment->to_num) / $experiment->from_num) * 100)); ?>%
                                    </span>
                                </div>
                            </div>

                            <div class="text-center">
                                <div class="text-2xl font-bold text-green-600"><?php echo e($experiment->to_num); ?></div>
                                <div class="text-sm text-gray-500">الوزن الحالي</div>
                            </div>
                        </div>

                        <div class="text-center">
                            <span class="inline-block px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">
                                <i class="fas fa-trophy ml-1"></i>
                                نجح في خسارة <?php echo e($experiment->from_num - $experiment->to_num); ?> كيلو
                            </span>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-span-full empty-state p-12 text-center rounded-xl">
                    <div class="text-6xl text-gray-300 mb-6">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <h3 class="text-2xl font-medium text-gray-600 mb-2">لا توجد تجارب حالياً</h3>
                    <p class="text-gray-500">سيتم إضافة تجارب جديدة قريباً</p>
                </div>
            <?php endif; ?>
        </div>

        <?php if($experiments->count() > 0): ?>
            <div class="mt-16 text-center">
                <a href="#" class="see-more-btn inline-flex items-center px-6 py-3 text-white rounded-full">
                    <span>عرض المزيد من التجارب</span>
                    <i class="fas fa-arrow-left mr-2"></i>
                </a>
            </div>
        <?php endif; ?>
    </div>

</div>
<script>
    // Add animation to cards on page load
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.experiment-card');

        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px) rotate(2deg)';

            setTimeout(() => {
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0) rotate(0)';
            }, 150 * index);
        });
    });
</script>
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
<?php /**PATH C:\xamppTest\htdocs\web\artical\resources\views/experiment.blade.php ENDPATH**/ ?>