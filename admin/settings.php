<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdmin();

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<div class="container-fluid">
    <div class="mb-4">
        <h2 class="fw-bold"><i class="fas fa-cog me-2 text-secondary"></i> System Settings</h2>
        <p class="text-muted">Simamia mipangilio ya mfumo, usalama, na hifadhi ya data (Backups).</p>
    </div>

    <div class="row g-4">
        <!-- Maintenance & Security -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-tools me-2 text-primary"></i> Maintenance & Backup</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-4">Pakua nakala kamili ya database kwa ajili ya usalama wa data zako.</p>
                    <div class="d-grid gap-3">
                        <a href="<?php echo BASE_URL; ?>reports/index.php?export=db_backup" class="btn btn-warning py-3 fw-bold text-dark shadow-sm">
                            <i class="fas fa-database me-2"></i> DOWNLOAD FULL DATABASE BACKUP
                        </a>
                        <div class="p-3 bg-light rounded border small text-muted">
                            <i class="fas fa-info-circle me-2"></i> Inapendekezwa kufanya backup kila mwisho wa wiki ili kuzuia upotevu wa data.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Monitoring -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-eye me-2 text-success"></i> System Monitoring</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-4">Fuatilia kila tukio linalofanyika kwenye mfumo kupitia daftari la ukaguzi.</p>
                    <div class="d-grid">
                        <a href="logs.php" class="btn btn-outline-primary py-3 fw-bold">
                            <i class="fas fa-clipboard-list me-2"></i> VIEW SYSTEM AUDIT LOGS
                        </a>
                    </div>
                    <div class="mt-4">
                        <h6 class="fw-bold small mb-2 text-uppercase">System Status</h6>
                        <ul class="list-group list-group-flush border rounded overflow-hidden">
                            <li class="list-group-item d-flex justify-content-between align-items-center small">
                                Database Status
                                <span class="badge bg-success">Online</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center small">
                                Storage Space
                                <span class="badge bg-primary">Available</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center small">
                                System Version
                                <span class="badge bg-secondary">v1.2.0-SIDO</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Global Constants Display -->
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-info-circle me-2 text-info"></i> Environment Information</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="text-muted x-small d-block text-uppercase fw-bold">Application Name</label>
                            <span class="small fw-bold"><?php echo APP_NAME; ?></span>
                        </div>
                        <div class="col-md-3">
                            <label class="text-muted x-small d-block text-uppercase fw-bold">Default Currency</label>
                            <span class="small fw-bold"><?php echo CURRENCY; ?></span>
                        </div>
                        <div class="col-md-3">
                            <label class="text-muted x-small d-block text-uppercase fw-bold">Base URL</label>
                            <code class="x-small"><?php echo BASE_URL; ?></code>
                        </div>
                        <div class="col-md-3">
                            <label class="text-muted x-small d-block text-uppercase fw-bold">Upload Directory</label>
                            <code class="x-small">/uploads/</code>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
