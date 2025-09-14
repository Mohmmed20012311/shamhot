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
    <title> Articles</title>

    <style>
        :root {
            --primary-color: #4a7c59;
            --secondary-color: #8d9f87;
            --accent-color: #d8e2dc;
            --text-color: #333333;
            --light-bg: #f8faf8;
        }

        .body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-color);
            line-height: 1.7;
        }

        .article-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2.5rem;
            box-shadow: 0 10px 30px rgba(74, 124, 89, 0.15);
        }

        .section-card {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2.5rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-left: 4px solid var(--primary-color);
        }

        .section-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
        }

        .section-header {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid var(--accent-color);
            position: relative;
        }

        .section-header::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 60px;
            height: 2px;
            background-color: var(--primary-color);
        }

        .description-item {
            padding: 1.5rem;
            margin-bottom: 1.25rem;
            border-radius: 10px;
            background-color: var(--light-bg);
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .description-item:hover {
            border-left-color: var(--primary-color);
            background-color: #eef5ed;
        }

        .description-icon {
            color: var(--primary-color);
            margin-right: 12px;
            font-size: 1.1rem;
        }

        .description-image {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            margin-top: 1.25rem;
        }

        .description-image:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .sidebar {
            background: linear-gradient(to bottom, var(--light-bg), #f1f7f0);
            border-radius: 12px;
            padding: 1.5rem;
            position: sticky;
            top: 2rem;
            height: fit-content;
            max-height: calc(100vh - 4rem);
            overflow-y: auto;
        }

        .sidebar-title {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid var(--accent-color);
            text-align: center;
        }

        .sidebar-link {
            display: block;
            padding: 0.875rem 1.25rem;
            margin-bottom: 0.5rem;
            border-radius: 8px;
            color: var(--text-color);
            transition: all 0.3s ease;
            position: relative;
        }

        .sidebar-link:hover {
            background-color: var(--accent-color);
            transform: translateX(5px);
            color: var(--primary-color);
        }

        .sidebar-link.active {
            background-color: var(--primary-color);
            color: white;
            font-weight: 600;
        }

        .sidebar-link.active::before {
            content: '';
            position: absolute;
            left: -8px;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 60%;
            background-color: var(--primary-color);
            border-radius: 2px;
        }

        .author-box {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            margin-top: 2rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .comment-section {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            margin-top: 3rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .comment-title {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .rating-stars {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin: 1rem 0;
        }

        .rating-stars input {
            display: none;
        }

        .rating-stars label {
            font-size: 1.5rem;
            color: #ddd;
            cursor: pointer;
            transition: color 0.2s;
        }

        .rating-stars input:checked~label {
            color: #ffc107;
        }

        .rating-stars label:hover,
        .rating-stars label:hover~label {
            color: #ffc107;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #3a6355;
            transform: translateY(-2px);
        }

        @media (max-width: 1024px) {
            .sidebar {
                position: static;
                margin-bottom: 2rem;
            }
        }

        /* Custom scrollbar for sidebar */
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: var(--secondary-color);
            border-radius: 10px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: var(--primary-color);
        }
    </style>


    <body class="bg-gray-50">
        <div class="container mx-auto px-20 py-8 ">
            <!-- Article Header -->
            <div class="article-header">
                <h1 style="font-size: 3.5rem;" class="text-xl font-bold mb-4"><?php echo e($articleData['title']); ?></h1>
                <div class="flex items-center text-lg">
                    <span class="mr-2">Published by:</span>
                    <span class="font-semibold"><?php echo e($articleData['author']); ?></span>
                </div>
            </div>

            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Main Content -->
                <div class="w-full lg:w-2/3">
                    <!-- Article Sections -->
                    <article class="space-y-8">
                        <?php $__currentLoopData = $articleData['sections']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <section id="section-<?php echo e($loop->index); ?>" class="section-card">
                                <h2 class="text-2xl font-bold section-header">
                                    <?php echo e($section['header']); ?>

                                </h2>
                                <div class="space-y-6">
                                    <?php $__currentLoopData = $section['descriptions']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $desc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="description-item">
                                            <div class="flex items-start">
                                                <span class="description-icon">
                                                    <i class="fas fa-chevron-circle-right"></i>
                                                </span>
                                                <div class="prose max-w-none">
                                                    <?php echo $desc['text'] ?? $desc; ?>

                                                </div>
                                            </div>

                                            <?php if(isset($desc['image']) && $desc['image']): ?>
                                                <div class="mt-6 ml-8">
                                                    <img src="<?php echo e($desc['image']); ?>" alt="Illustrative image"
                                                        class="description-image cursor-pointer w-full max-w-md mx-auto"
                                                        onclick="openImageModal('<?php echo e($desc['image']); ?>')">
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </section>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </article>
                    
                    <div class="comment-section">
                        <h3 class="comment-title">التعليقات السابقة</h3>

                        <?php if(count($articleData['comments']) > 0): ?>
                            <?php $__currentLoopData = $articleData['comments']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="bg-white rounded-xl p-5 mb-4 shadow-md border-r-4 border-green-600">
                                    <div class="flex items-center mb-3">
                                        <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($comment->name ?? 'مستخدم')); ?>&background=4a7c59&color=fff"
                                            alt="صورة المستخدم" class="w-10 h-10 rounded-full ml-3">
                                        <div>
                                            <div class="font-semibold text-green-700">
                                                <?php echo e($comment->name ?? 'مستخدم'); ?></div>
                                        </div>
                                    </div>

                                    <p class="text-gray-700 mb-2"><?php echo e($comment->comment); ?></p>

                                    <?php if($comment->value): ?>
                                        <div class="flex items-center text-yellow-400">
                                            <?php for($i = 0; $i < $comment->value; $i++): ?>
                                                <span>★</span>
                                            <?php endfor; ?>
                                            <span class="text-gray-600 text-sm mr-2">(<?php echo e($comment->value); ?>/5)</span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?>
                            <div class="text-center py-8 bg-gray-100 rounded-xl border-2 border-dashed border-gray-300">
                                <i class="fas fa-comment-slash text-4xl text-gray-400 mb-3"></i>
                                <h4 class="text-xl text-gray-600 mb-2">لا توجد تعليقات حتى الآن</h4>
                                <p class="text-gray-500">كن أول من يعلق على هذا المقال!</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Comment Section -->
                    <div class="comment-section">
                        <h3 class="comment-title">Share Your Thoughts</h3>
                        <!-- عرض رسائل النجاح أو الخطأ -->
                        <?php if(session('success')): ?>
                            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                                <?php echo e(session('success')); ?>

                            </div>
                        <?php endif; ?>

                        <?php if($errors->any()): ?>
                            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                                <ul>
                                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><?php echo e($error); ?></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form action="<?php echo e(route('comment')); ?>" method="POST" class="space-y-6">
                            <?php echo csrf_field(); ?> <!-- حماية CSRF -->
                            <input type="number" style="display: none" value="<?php echo e($articleData['id']); ?>"
                                name="artical_id">
                            <input type="number" style="display: none"
                                value=" <?php if(isset(Auth::user()->id)): ?> <?php echo e(Auth::user()->id); ?>

                            <?php else: ?>
                            0 <?php endif; ?>"
                                name="user_id">
                            <div>
                                <label for="comment" class="block text-sm font-medium text-gray-700 mb-2">Your
                                    Comment</label>
                                <textarea name="comment" id="comment" rows="5"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                                    placeholder="Share your thoughts about this article..."></textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Your Rating</label>
                                <div class="rating-stars">
                                    <input type="radio" id="star5" name="review" value="5" />
                                    <label for="star5">★</label>
                                    <input type="radio" id="star4" name="review" value="4" />
                                    <label for="star4">★</label>
                                    <input type="radio" id="star3" name="review" value="3" />
                                    <label for="star3">★</label>
                                    <input type="radio" id="star2" name="review" value="2" />
                                    <label for="star2">★</label>
                                    <input type="radio" id="star1" name="review" value="1" />
                                    <label for="star1">★</label>
                                </div>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn-primary">
                                    <i class="fas fa-paper-plane mr-2"></i> Submit Comment
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Sidebar Navigation -->
                <div class="w-full lg:w-1/3">
                    <div class="sidebar">
                        <h3 class="sidebar-title">Article Sections</h3>
                        <ul class="space-y-2">
                            <?php $__currentLoopData = $articleData['sections']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <a href="#section-<?php echo e($loop->index); ?>" class="sidebar-link"
                                        onclick="setActiveLink(this)">
                                        <i class="fas fa-bookmark mr-2"></i> <?php echo e($section['header']); ?>

                                    </a>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>

                        <div class="author-box">
                            <h4 class="font-semibold text-lg mb-2">About the Author</h4>
                            <p class="text-primary-color font-medium"><?php echo e($articleData['author']); ?></p>
                            <p class="text-sm text-gray-600 mt-2">Expert nutritionist with years of experience in
                                dietary planning and wellness coaching.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Image Modal -->
        <div id="imageModal"
            class="fixed inset-0 bg-black bg-opacity-80 flex items-center justify-center z-50 p-4 hidden">
            <div class="relative max-w-4xl w-full">
                <button onclick="closeImageModal()"
                    class="absolute -top-12 right-0 text-white text-3xl hover:text-primary-color">
                    <i class="fas fa-times-circle"></i>
                </button>
                <img id="modalImage" src="" class="max-h-[80vh] w-auto mx-auto rounded-lg"
                    alt="Enlarged image">
            </div>
        </div>

        <script>
            // Highlight active section in sidebar
            function setActiveLink(clickedLink) {
                document.querySelectorAll('.sidebar-link').forEach(link => {
                    link.classList.remove('active');
                });
                clickedLink.classList.add('active');
            }

            // Image modal functions
            function openImageModal(imageUrl) {
                document.getElementById('modalImage').src = imageUrl;
                document.getElementById('imageModal').classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }

            function closeImageModal() {
                document.getElementById('imageModal').classList.add('hidden');
                document.body.style.overflow = 'auto';
            }

            // Close modal when clicking outside the image
            document.getElementById('imageModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeImageModal();
                }
            });

            // Auto-update active link on scroll
            document.addEventListener('DOMContentLoaded', function() {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const id = entry.target.getAttribute('id');
                            const link = document.querySelector(`a[href="#${id}"]`);
                            if (link) {
                                document.querySelectorAll('.sidebar-link').forEach(item => {
                                    item.classList.remove('active');
                                });
                                link.classList.add('active');
                            }
                        }
                    });
                }, {
                    threshold: 0.5
                });

                document.querySelectorAll('.section-card').forEach(section => {
                    observer.observe(section);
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
<?php /**PATH C:\xamppTest\htdocs\web\artical\resources\views/art.blade.php ENDPATH**/ ?>