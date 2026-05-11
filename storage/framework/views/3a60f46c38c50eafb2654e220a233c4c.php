

<!-- AMP Auto Ads Tag -->
<amp-auto-ads type="adsense"
        data-ad-client="ca-pub-7132655251537078">
</amp-auto-ads>

<!-- AdSense Script (for non-AMP pages, place in <head> or before ad code) -->
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-7132655251537078"
     crossorigin="anonymous"></script>

<style>
    /* Custom media query for screens exactly 375px wide */
    .box{width: 40%; height: 100vh; display: flex; flex-direction: column; justify-content: center; align-items: center;}

    @media (max-width: 375px) {
        #title {
            display: none !important;
        }
        .box{width: 2000%; height: 100vh; display: flex; flex-direction: column; justify-content: center; align-items: center;}
    }
    @media (min-width: 376px) and (max-width: 768px) {
        #title {
            display: none !important;
        }
        .box {
            width: 2000%; /* Slightly wider for tablets */
            height: auto;
            padding: 20px;
        }
    }

    /* Media query for screens between 769px and 1024px (small laptops) */
    @media (min-width: 769px) and (max-width: 1024px) {
        #title {
            display: none !important;
        }
        .box {
            width: 2000%;
            height: auto;
            padding: 40px;
        }
    }

    /* Media query for screens larger than 1024px (larger screens like desktops) */
    @media (min-width: 1025px) {
        .box {
            width: 40%; /* Default width for larger screens */
            height: 100vh; /* Full height */
            padding: 40px;
        }
    }
</style>

<?php $__env->startSection('content'); ?>
<div class="">
    <div class="card bg-transparent shadow-none border-0 text-white" style="margin-top:-300px;">
        <div class="card-body" id="title">
            <div class="">
                <h1 class="diffFont font-weight-bold" style="text-decoration: underline;">
                    <?php echo e($owner ? "{$owner->full_name}, {$owner->title}" : ''); ?>

                </h1>
                <h4 class="diffFont font-weight-bold "><?php echo e($owner ? "{$owner->specialty} / {$owner->specialty_fellowship}" : ''); ?></h4>
            </div>
            <div class="col-md-12">
                <?php if($owner): ?>
                    <?php $__currentLoopData = $owner?->clinic; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="card bg-transparent mb-0 border-0 shadow-none">
                            <div class="card-body py-1">
                                <span class="font-weight-bold"><?php echo e($item); ?></span><br>
                                <div class="ml-4">
                                    <span>Room <?php echo e($owner?->room_number[$index]); ?></span><br>
                                    <span><?php echo e($owner?->schedule[$index]); ?></span><br>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('contents'); ?>

<div class="bg-white box">
    <div class="text-center">
        <!-- Logo -->
        <img src="<?php echo e(asset('storage/' . $owner->left_logo)); ?>" alt="<?php echo e($owner->left_logo); ?>" width="100" height="100" class="rounded-circle">

        <!-- Title and Subtitle -->
        <h3 class="mt-3" style="font-style: italic;"><?php echo e(data_get($owner, 'tag-name')); ?></h3>
        <p style="font-weight: bold; color:<?php echo e($owner->background); ?>;">Electronic Medical Record Systems</p>
    </div>

    <!-- Google AdSense Code -->
    <div class="mb-3 text-center">
        <ins class="adsbygoogle"
             style="display:block"
             data-ad-client="ca-pub-xxxxxxxxxxxxxxxx"
             data-ad-slot="1234567890"
             data-ad-format="auto"></ins>
    </div>
    <script>
        (adsbygoogle = window.adsbygoogle || []).push({});
    </script>

    <!-- Login Form -->
    <div id="login-form" style="width: 90%; max-width: 400px; min-height: 300px; background-color:<?php echo e($owner->background); ?>; color: white;">
        <div class="card-body">
            <p class="diffFont font-weight-bold h4 py-3 text-center"><?php echo e(__('Sign in to Start your Session')); ?></p>

            <form action="<?php echo e(route('login')); ?>" method="POST" id="loginForm">
                <?php echo csrf_field(); ?>

                <!-- Username Input -->
                <div class="input-group my-3">
                    <input type="text" name="username" class="form-control <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="<?php echo e(__('Username')); ?>" required autofocus value="<?php echo e(old('username')); ?>">
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-user"></span>
                        </div>
                    </div>
                    <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="error invalid-feedback font-weight-bold">
                        <?php echo e($message); ?>

                    </span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Password Input -->
                <div class="input-group mb-4">
                    <input type="password" 
                           name="password" 
                           class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                           placeholder="<?php echo e(__('Password')); ?>" 
                           required 
                           id="passwordField" 
                           value="<?php echo e(old('password')); ?>">
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock" id="password-toggle-icon"></span>
                        </div>
                    </div>
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="error invalid-feedback font-weight-bold">
                        <?php echo e($message); ?>

                    </span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Submit Button -->
                <div class="row align-items-center justify-content-center">
                    <div class="col-12">
                       <button type="submit" class="btn btn-block border-light text-white"><?php echo e(__('Login')); ?></button> 
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Password Visibility Toggle
    document.getElementById('password-toggle-icon').addEventListener('click', function() {
        var passwordField = document.getElementById('passwordField');
        var icon = document.getElementById('password-toggle-icon');
        
        // Toggle password visibility
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            icon.classList.remove('fa-lock');
            icon.classList.add('fa-eye');
        } else {
            passwordField.type = 'password';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-lock');
        }
    });
</script>


<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/auth/login.blade.php ENDPATH**/ ?>