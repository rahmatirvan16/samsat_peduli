<?php $__env->startSection('title', 'Laporan'); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-foreground">Laporan</h2>
                <p class="text-sm text-muted-foreground mt-1">Ringkasan laporan berdasarkan periode</p>
            </div>
            <a href="<?php echo e(route('bpka.laporan.export', ['start_date' => $startDate, 'end_date' => $endDate])); ?>"
               class="inline-flex items-center gap-2 h-9 px-4 rounded-md border border-border bg-background text-sm font-medium hover:bg-accent transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Export CSV
            </a>
        </div>

        
        <div class="bg-background rounded-lg border border-border shadow-sm p-4">
            <form method="GET" action="<?php echo e(route('bpka.laporan')); ?>" class="flex flex-col sm:flex-row items-end gap-3">
                <div class="flex-1 w-full">
                    <label for="start_date" class="block text-sm font-medium text-foreground mb-1">Tanggal Mulai</label>
                    <input type="date"
                           name="start_date"
                           id="start_date"
                           value="<?php echo e($startDate); ?>"
                           class="w-full h-9 rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm focus:outline-none focus:ring-1 focus:ring-ring">
                </div>
                <div class="flex-1 w-full">
                    <label for="end_date" class="block text-sm font-medium text-foreground mb-1">Tanggal Akhir</label>
                    <input type="date"
                           name="end_date"
                           id="end_date"
                           value="<?php echo e($endDate); ?>"
                           class="w-full h-9 rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm focus:outline-none focus:ring-1 focus:ring-ring">
                </div>
                <button type="submit" class="h-9 px-4 rounded-md bg-primary text-primary-foreground text-sm font-medium hover:bg-primary/90 transition-colors">
                    Filter
                </button>
            </form>
        </div>

        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-background rounded-lg border border-border shadow-sm p-6">
                <p class="text-sm font-medium text-muted-foreground">Total WP Terverifikasi</p>
                <p class="text-3xl font-bold text-foreground mt-1"><?php echo e($totalWp); ?></p>
            </div>

            <div class="bg-background rounded-lg border border-border shadow-sm p-6">
                <p class="text-sm font-medium text-muted-foreground">Total Donasi Diterima</p>
                <p class="text-3xl font-bold text-green-600 mt-1">Rp <?php echo e(number_format($totalDonasi, 0, ',', '.')); ?></p>
            </div>

            <div class="bg-background rounded-lg border border-border shadow-sm p-6">
                <p class="text-sm font-medium text-muted-foreground">Total Pajak Lunas</p>
                <p class="text-3xl font-bold text-foreground mt-1"><?php echo e($totalPajakLunas); ?></p>
            </div>

            <div class="bg-background rounded-lg border border-border shadow-sm p-6">
                <p class="text-sm font-medium text-muted-foreground">Total Nominal Pajak Lunas</p>
                <p class="text-3xl font-bold text-primary mt-1">Rp <?php echo e(number_format($totalNominalPajak, 0, ',', '.')); ?></p>
            </div>
        </div>

        
        <div class="bg-background rounded-lg border border-border shadow-sm">
            <div class="px-6 py-4 border-b border-border">
                <h3 class="font-semibold text-foreground">Statistik Bulanan</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-border bg-muted/50">
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Bulan</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Total Pajak Lunas</th>
                            <th class="text-left px-4 py-3 font-medium text-muted-foreground">Total Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $monthlyStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-b border-border hover:bg-muted/30 transition-colors">
                                <td class="px-4 py-3"><?php echo e($stat->bulan); ?></td>
                                <td class="px-4 py-3"><?php echo e($stat->total_pajak); ?></td>
                                <td class="px-4 py-3 font-medium">Rp <?php echo e(number_format($stat->total_nominal, 0, ',', '.')); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="3" class="px-4 py-8 text-center text-muted-foreground">Tidak ada data untuk periode ini.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/bpka/laporan.blade.php ENDPATH**/ ?>