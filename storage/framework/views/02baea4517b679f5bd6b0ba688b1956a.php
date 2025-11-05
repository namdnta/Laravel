<a href="<?php echo e($href); ?>" 
   class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all duration-200 group <?php echo e($active ?? false ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white'); ?>">
    <i class="<?php echo e($icon); ?> w-5 h-5 mr-3 <?php echo e($active ?? false ? 'text-white' : 'text-gray-400 group-hover:text-white'); ?>"></i>
    <span><?php echo e($title); ?></span>
</a><?php /**PATH D:\Nandita Meddina\Sekul\Laravel\laravel-project\resources\views/components/admin/sidelink.blade.php ENDPATH**/ ?>