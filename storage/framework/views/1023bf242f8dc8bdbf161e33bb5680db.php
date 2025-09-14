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
    <?php $__env->startSection('title', 'Home'); ?>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Base Styles */
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap');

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
        .text-content,
        .image-content {
            flex: 1 1 45%;
            min-width: 300px;
        }

        .conditions-list {
            columns: 1;
            column-gap: 30px;
            margin: 20px 0;
            padding: 0;
            list-style-position: inside;
        }

        .conditions-list li {
            margin-bottom: 10px;
            color: #333;
            break-inside: avoid;
            list-style: inside;
        }

        .experiment-info {
            padding: 20px;
            text-align: center;
            display: flex;
            margin: 0 !important;
            width: 360px !important;
            flex-direction: column;
            justify-content: center;
        }

        .experiment-title {
            font-size: 1.2rem;
            margin-bottom: 10px;
            color: #333;
            font-weight: 600;
        }

        .experiment-range {
            font-size: 1rem;
            color: #555;
            margin: 0;
        }

        .highlight {
            color: #658262;
            font-weight: bold;
        }

        .no-experiments {
            grid-column: 1 / -1;
            text-align: center;
            padding: 40px;
            color: #666;
        }
    </style>

    <body class="u-body  u-clearfix u-xl-mode">

        <section class="-lg -sm -xl -xs u-align-center u-clearfix u-container-align-center u-white u-section-1"
            src="" id="carousel_11b1">
            <img class="u-expanded-width u-image u-image-1"
                src=<?php echo e(url('image/home/female-hands-holding-bowl-vegan-salad-with-fresh-vegetables-top-view6-min.jpg')); ?>

                data-image-width="1980" data-image-height="1320">
            <div class="u-align-left u-container-align-center u-container-align-left u-container-style u-group u-group-1"
                data-animation-name="customAnimationIn" data-animation-duration="1500" data-animation-delay="500">
                <div class="u-container-layout u-valign-middle u-container-layout-1">
                    <h1 class="u-align-center u-text u-text-body-alt-color u-text-1" data-animation-name="flipIn"
                        data-animation-duration="1500" data-animation-direction="X" data-animation-delay="500">
                        Improve your life by using food and nutrition to manage your digestive health.</h1>
                    <p class="u-align-center u-large-text u-text u-text-body-alt-color u-text-variant u-text-2">

                        Choose health
                        
                    </p>
                    <a href="#Contact_Us"
                        class="u-active-white u-align-left u-border-2 u-border-active-white u-border-hover-white u-border-white u-btn u-btn-round u-button-style u-hover-white u-none u-radius u-text-active-palette-1-base u-text-hover-palette-1-base u-btn-2"
                        data-animation-name="" data-animation-duration="0" data-animation-delay="0"
                        data-animation-direction="">Contact Us</a>
                </div>
            </div>
            <div class="custom-expanded u-list u-list-1">
                <div class="u-repeater u-repeater-1">
                    <div class="u-container-align-center u-container-style u-list-item u-radius u-repeater-item u-shape-round u-white u-list-item-1"
                        data-animation-name="customAnimationIn" data-animation-duration="1500"
                        data-animation-delay="500">
                        <div class="u-container-layout u-similar-container u-valign-top u-container-layout-2">
                            <img alt="" class="u-expanded-width u-image u-image-round u-radius u-image-2"
                                data-image-width="1200" data-image-height="871"
                                src=<?php echo e(url('image/home/young-woman-making-salad-kitchen7.jpg')); ?>>
                            <h4 class="u-align-center u-text u-text-default u-text-3"> Cooking Coaching</h4>
                        </div>
                    </div>
                    <div class="u-container-align-center u-container-style u-list-item u-radius u-repeater-item u-shape-round u-white u-list-item-2"
                        data-animation-name="customAnimationIn" data-animation-duration="1500"
                        data-animation-delay="500">
                        <div class="u-container-layout u-similar-container u-valign-top u-container-layout-3">
                            <img alt="" class="u-expanded-width u-image u-image-round u-radius u-image-3"
                                data-image-width="1380" data-image-height="920"
                                src=<?php echo e(url('image/home/portrait-smiling-mother-daughter.jpg')); ?>>
                            <h4 class="u-align-center u-text u-text-default u-text-4"> Family Nutrition</h4>
                        </div>
                    </div>
                    <div class="u-container-align-center u-container-style u-list-item u-radius u-repeater-item u-shape-round u-white u-list-item-3"
                        data-animation-name="customAnimationIn" data-animation-duration="1500"
                        data-animation-delay="500">
                        <div class="u-container-layout u-similar-container u-valign-top u-container-layout-4">
                            <img alt="" class="u-expanded-width u-image u-image-round u-radius u-image-4"
                                data-image-width="1380" data-image-height="920"
                                src=<?php echo e(url('image/home/woman-holding-apple-cupcake_23-2.jpg')); ?>>
                            <h4 class="u-align-center u-text u-text-default u-text-5"> Weight Management</h4>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <section class="u-align-center u-clearfix u-container-align-center u-palette-1-light-2 u-section-2"
            id="carousel_0bab" data-animation-name="" data-animation-duration="0" data-animation-delay="0"
            data-animation-direction="">
            <div
                class="custom-expanded u-container-align-center u-container-style u-expanded-width-lg u-expanded-width-md u-expanded-width-sm u-expanded-width-xl u-group u-shape-rectangle u-white u-group-1">
                <div class="u-container-layout u-container-layout-1">
                    <h2 class="u-align-center u-text u-text-default u-text-1" data-animation-name="customAnimationIn"
                        data-animation-duration="1500"> Nutrition Cases</h2>
                </div>
            </div>
            <div class="u-list u-list-1">
                <div class="container mx-auto px-4">

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3 gap-8">
                        <?php $__empty_1 = true; $__currentLoopData = $experiments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $experiment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="experiment-card group">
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
                            <a href="<?php echo e(route('experiment')); ?>" class="see-more-btn inline-flex items-center px-6 py-3 text-white rounded-full">
                                <span>عرض المزيد من التجارب</span>
                                <i class="fas fa-arrow-left mr-2"></i>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>


        <section class="u-align-center u-clearfix u-container-align-center u-palette-1-light-2 u-section-3"
            id="carousel_1277">
            <div class="u-clearfix u-sheet u-valign-middle u-sheet-1">
                <h2 class="u-align-center u-text u-text-default u-text-1" data-animation-name="customAnimationIn"
                    data-animation-duration="1500" data-animation-delay="500"> Here's How Our Nutrition Works</h2>
                <p class="u-align-center u-text u-text-default u-text-2" data-animation-name="customAnimationIn"
                    data-animation-duration="1500" data-animation-delay="500"> Duis aute irure dolor in reprehenderit
                    in voluptate
                    velit esse cillum dolore </p>
                <div class="u-expanded-width u-list u-list-1">
                    <div class="u-repeater px-26 u-repeater-1">
                        <div class="u-align-left u-container-align-center u-container-align-left u-container-style u-list-item u-radius-20 u-repeater-item u-shape-round u-white u-list-item-1"
                            data-animation-name="customAnimationIn" data-animation-duration="1500"
                            data-animation-delay="0">
                            <div class="u-container-layout u-similar-container u-valign-top u-container-layout-1">
                                <div
                                    class="u-align-center u-container-align-center u-container-style u-group u-palette-1-light-2 u-radius-50 u-shape-round u-group-1">
                                    <div class="u-container-layout u-valign-middle">
                                        <h6 class="u-text u-text-palette-1-base u-text-3">1</h6>
                                    </div>
                                </div>
                                <h5 class="u-align-center u-text u-text-4"> Schedule an appointment</h5>
                                <p class="u-align-center u-text u-text-default u-text-5">Sample text. Click to select
                                    the text box. Click
                                    again or double click to start editing the text.</p>
                                <a href="#"
                                    class="u-active-palette-1-light-1 u-align-center u-border-2 u-border-palette-1-light-1 u-btn u-btn-round u-button-style u-hover-palette-1-light-1 u-none u-radius u-text-hover-white u-btn-1">more</a>
                            </div>
                        </div>
                        <div class="u-align-left u-container-align-center u-container-align-left u-container-style u-list-item u-radius-20 u-repeater-item u-shape-round u-video-cover u-white u-list-item-2"
                            data-animation-name="customAnimationIn" data-animation-duration="1500">
                            <div class="u-container-layout u-similar-container u-valign-top u-container-layout-3">
                                <div
                                    class="u-align-center u-container-align-center u-container-style u-group u-palette-1-light-2 u-radius-50 u-shape-round u-group-2">
                                    <div class="u-container-layout u-valign-middle">
                                        <h6 class="u-text u-text-default u-text-palette-1-base u-text-6">2</h6>
                                    </div>
                                </div>
                                <h5 class="u-align-center u-text u-text-7"> Get cover by insurance</h5>
                                <p class="u-align-center u-text u-text-default u-text-8">Sample text. Click to select
                                    the text box. Click
                                    again or double click to start editing the text.</p>
                                <a href="#"
                                    class="u-active-palette-1-light-1 u-align-center u-border-2 u-border-palette-1-light-1 u-btn u-btn-round u-button-style u-hover-palette-1-light-1 u-none u-radius u-text-hover-white u-btn-2">more</a>
                            </div>
                        </div>
                        <div class="u-align-left u-container-align-center u-container-align-left u-container-style u-list-item u-radius-20 u-repeater-item u-shape-round u-video-cover u-white u-list-item-3"
                            data-animation-name="customAnimationIn" data-animation-duration="1500">
                            <div class="u-container-layout u-similar-container u-valign-top u-container-layout-5">
                                <div
                                    class="u-align-center u-container-align-center u-container-style u-group u-palette-1-light-2 u-radius-50 u-shape-round u-group-3">
                                    <div class="u-container-layout u-valign-middle">
                                        <h6 class="u-text u-text-default u-text-palette-1-base u-text-9">3</h6>
                                    </div>
                                </div>
                                <h5 class="u-align-center u-text u-text-10"> Meet our Nutritionist</h5>
                                <p class="u-align-center u-text u-text-default u-text-11">Sample text. Click to select
                                    the text box. Click
                                    again or double click to start editing the text.</p>
                                <a href="#"
                                    class="u-active-palette-1-light-1 u-align-center u-border-2 u-border-palette-1-light-1 u-btn u-btn-round u-button-style u-hover-palette-1-light-1 u-none u-radius u-text-hover-white u-btn-3">more</a>
                            </div>
                        </div>
                        <div class="u-align-left u-container-align-center u-container-align-left u-container-style u-list-item u-radius-20 u-repeater-item u-shape-round u-video-cover u-white u-list-item-4"
                            data-animation-name="customAnimationIn" data-animation-duration="1500">
                            <div class="u-container-layout u-similar-container u-valign-top u-container-layout-7">
                                <div
                                    class="u-align-center u-container-align-center u-container-style u-group u-palette-1-light-2 u-radius-50 u-shape-round u-group-4">
                                    <div class="u-container-layout u-valign-middle">
                                        <h6 class="u-text u-text-default u-text-palette-1-base u-text-12">4</h6>
                                    </div>
                                </div>
                                <h5 class="u-align-center u-text u-text-13"> Get support</h5>
                                <p class="u-align-center u-text u-text-default u-text-14">Sample text. Click to select
                                    the text box. Click
                                    again or double click to start editing the text.</p>
                                <a href="#"
                                    class="u-active-palette-1-light-1 u-align-center u-border-2 u-border-palette-1-light-1 u-btn u-btn-round u-button-style u-hover-palette-1-light-1 u-none u-radius u-text-hover-white u-btn-4">more</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <section class="u-align-center u-clearfix u-container-align-center u-white u-section-4" id="carousel_ce6e ">
            <div id="Contact_Us" class="u-clearfix u-sheet u-valign-middle u-sheet-1">
                <div class="data-layout-selected u-clearfix u-expanded-width u-layout-wrap u-layout-wrap-1">
                    <div class="u-layout">
                        <div class="u-layout-row content-wrapper">
                            <div style="margin-left: 175px;"
                                class="u-container-style u-layout-cell u-palette-1-light-2 u-radius u-shape-round u-size-22-lg u-size-22-xl u-size-60-md u-size-60-sm u-size-60-xs u-layout-cell-1"
                                data-animation-name="customAnimationIn" data-animation-duration="1500">
                                <div style="width: 500px; background-color: white;" class="u-container-layout u-valign-middle  image-content">
                                    <img src="<?php echo e(url('image/home/cayla1-w6ftFbPCs9I-unsplash.jpg')); ?>"
                                        alt="Nutrition counseling session" loading="lazy">
                                </div>
                            </div>

                            <div class="u-container-align-center-lg u-container-align-center-xl u-container-align-left-md u-container-style u-layout-cell u-size-38-lg u-size-38-xl u-size-60-md u-size-60-sm u-size-60-xs u-layout-cell-2"
                                data-animation-name="customAnimationIn" data-animation-duration="1500"
                                data-animation-delay="500">
                                <div
                                    class="u-container-layout u-valign-middle-lg u-valign-middle-md u-valign-middle-xl u-container-layout-2 text-content">
                                    <div class="u-form u-form-1">
                                        <h2
                                            style="
                                        color: #aaae8e;
                                        font-size: 38px;
                                        letter-spacing: 1px;
                                        line-height: 1.4em;">
                                            <span
                                                style="margin: 0;
                                          padding: 0;
                                          border: 0;
                                          outline: 0;
                                          font-size: 100%;
                                          -ms-text-size-adjust: 100%;
                                          -webkit-text-size-adjust: 100%;
                                          vertical-align: baseline;
                                          background: transparent;">
                                                Healthy eating is important, but enjoying food is paramount.</span>
                                        </h2>

                                        <p>Every day we make decisions about what to eat. Many factors influence our
                                            food choices, including family, culture, time, money, knowledge and health.
                                            Choosing what to eat can be very challenging for people with
                                            gastrointestinal troubles. I specialize in providing personalized nutrition
                                            counseling to people with the following conditions:</p>

                                        <ul class="conditions-list">
                                            <li>Inflammatory bowel disease (IBD)</li>
                                            <li>Crohn's disease</li>
                                            <li>Ulcerative colitis</li>
                                            <li>Microscopic colitis</li>
                                            <li>Irritable bowel syndrome (IBS)</li>
                                            <li>Food intolerances and sensitivities</li>
                                            <li>Small intestinal bacterial overgrowth (SIBO)</li>
                                            <li>Gastroesophageal reflux disease (GERD)</li>
                                            <li>Bloating and abdominal distension</li>
                                            <li>Diarrhea and constipation</li>
                                            <li>Diverticulosis / diverticulitis</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        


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
<?php /**PATH C:\xamppTest\htdocs\web\artical\resources\views/welcome.blade.php ENDPATH**/ ?>