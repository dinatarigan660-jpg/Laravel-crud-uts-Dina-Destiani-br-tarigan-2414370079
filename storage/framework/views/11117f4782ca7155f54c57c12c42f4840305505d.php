<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa - Dina Destiani br Tarigan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .main-card { border: none; border-radius: 15px; overflow: hidden; }
        .header-biru { 
            background-color: #a05e07; 
            color: white; 
            padding: 20px;
            text-align: center;
        }
        .btn-tambah { background-color: #ac490f; color: white; border: none; border-radius: 8px; }
        .btn-tambah:hover { background-color: #b44f0c; color: white; }
        .status-badge { background-color: #e0f7fa; color: #b85f0c; border-radius: 20px; padding: 5px 15px; font-size: 13px; }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="card main-card shadow-sm">
        <div class="header-biru">
            <h2 class="fw-bold mb-0">🌹 Daftar Mahasiswa 🌹</h2>
        </div>

        <div class="card-body p-4">
            <button class="btn btn-tambah fw-bold mb-4 px-4">Tambah Data</button>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="text-secondary">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>NIM</th>
                            <th>Jurusan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $mahasiswa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($key + 1); ?></td>
                            <td class="fw-bold"><?php echo e($m->nama); ?></td>
                            <td><?php echo e($m->nim); ?></td>
                            <td><?php echo e($m->jurusan); ?></td>
                            <td><span class="status-badge">● <?php echo e($m->status); ?></span></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html><?php /**PATH C:\xampp\htdocs\tugas-marcel-final\resources\views/index.blade.php ENDPATH**/ ?>