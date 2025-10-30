<?php $__env->startSection('content'); ?>
        <!-- Login Card -->
    <div class="w-full max-w-sm bg-white rounded-2xl shadow-lg p-8">
        <?php if(Session::has('success')): ?>
            <p class="bg-green-50 text-green-700 border-green-200 p-3 m-5"><?php echo e(Session::get('success')); ?></p>
        <?php endif; ?>

            <?php if(Session::has('error')): ?>
                <p class="bg-red-50 text-red-700 border-red-200 p-3 m-5"><?php echo e(Session::get('error')); ?></p>
            <?php endif; ?>

        <!-- Logo or Title -->
        <div class="text-center mb-6">
            <img src="https://dummyimage.com/80x80/4f46e5/ffffff&text=Logo" alt="Logo"
                 class="mx-auto w-20 h-20 rounded-full mb-2">
            <h1 class="text-2xl font-bold text-gray-800">Welcome Back</h1>
            <p class="text-sm text-gray-500">Sign in to continue</p>
        </div>

        <!-- Form -->
        <form action="<?php echo e(route('account.authenticate')); ?>" method="POST" class="space-y-5">
            <?php echo csrf_field(); ?>
            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg text-gray-800
                      focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p> <?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" id="password" name="password" value="<?php echo e(old('password')); ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg text-gray-800
                      focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p> <?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Remember Me + Forgot Password -->
            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center">
                    <input type="checkbox"
                           class="mr-2 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    Remember me
                </label>
                <a href="#" class="text-indigo-600 hover:underline">Forgot password?</a>
            </div>

            <!-- Login Button -->
            <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-200">
                Sign In
            </button>
        </form>

        <!-- Sign Up Link -->
        <p class="mt-6 text-center text-sm text-gray-600">
            Don’t have an account?
            <a href="<?php echo e(route('account.register')); ?>" class="text-indigo-600 hover:underline">Register</a>
        </p>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\xampp\htdocs\MMP\resources\views/login.blade.php ENDPATH**/ ?>