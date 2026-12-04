<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Export Booking</title></head>
<body>
<h2>Data Booking</h2>
<table border="1" cellpadding="5" cellspacing="0" width="100%">
<tr><th>Kode</th><th>Penyewa</th><th>Kost</th><th>Kamar</th><th>Status</th><th>Total</th><th>Check-in</th></tr>
<?php $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr>
<td><?php echo e($b->booking_code); ?></td>
<td><?php echo e($b->user?->name); ?></td>
<td><?php echo e($b->room?->kost?->name); ?></td>
<td><?php echo e($b->room?->room_number); ?></td>
<td><?php echo e($b->status); ?></td>
<td><?php echo e($b->total_price); ?></td>
<td><?php echo e($b->check_in_date); ?></td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</table>
</body>
</html>
<?php /**PATH C:\Users\Lenovo\.gemini\antigravity\scratch\portal-kost\resources\views\admin\exports\bookings.blade.php ENDPATH**/ ?>