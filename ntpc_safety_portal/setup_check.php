<?php
require_once __DIR__ . '/config/app.php';

function checkStatus($ok, $warning = false)
{
    if ($ok) {
        return '<span class="check-ok">OK</span>';
    }
    if ($warning) {
        return '<span class="check-warning">Warning</span>';
    }
    return '<span class="check-error">Error</span>';
}

$requiredTables = ['roles','departments','users','safety_zones','zone_leaders','zone_eic','observation_categories','observation_statuses','safety_observations','observation_actions','safety_suggestions','near_miss_reports','notifications','audit_logs','app_settings'];
$uploadFolders = ['uploads','uploads/observations','uploads/actions','uploads/suggestions','uploads/near_miss'];
$importantFiles = ['config/database.php','config/database.example.php','database/infinityfree_import.sql','login.php','dashboard.php','includes/header.php','includes/sidebar.php','uploads/.htaccess'];
$scanFiles = ['config/database.php','config/constants.php','includes/functions.php','includes/header.php','includes/sidebar.php','login.php','dashboard.php'];
$localDbRefFound = [];
foreach ($scanFiles as $file) {
    $path = __DIR__ . '/' . $file;
    $pattern = '/local' . 'host|127\.0\.0\.1|root\s*[\'"]?\s*\)/i';
    if (is_file($path) && preg_match($pattern, file_get_contents($path))) {
        $localDbRefFound[] = $file;
    }
}

$pageTitle = 'Setup Check - ' . SITE_NAME;
require __DIR__ . '/includes/header.php';
?>
<h2>InfinityFree Setup Check</h2>
<?php if (!db()): ?><div class="notice-box">Database connection failed. Edit config/database.php with InfinityFree database details, then import database/infinityfree_import.sql in phpMyAdmin.</div><?php endif; ?>
<table class="detail-table" cellpadding="4" cellspacing="0">
<tr><td class="label-cell">PHP Version</td><td><?php echo e(PHP_VERSION); ?></td><td><?php echo checkStatus(version_compare(PHP_VERSION, '7.4.0', '>=')); ?></td></tr>
<tr><td class="label-cell">mysqli extension</td><td><?php echo extension_loaded('mysqli') ? 'Loaded' : 'Missing'; ?></td><td><?php echo checkStatus(extension_loaded('mysqli')); ?></td></tr>
<tr><td class="label-cell">pdo_mysql extension</td><td><?php echo extension_loaded('pdo_mysql') ? 'Loaded' : 'Not required'; ?></td><td><?php echo checkStatus(true, !extension_loaded('pdo_mysql')); ?></td></tr>
<tr><td class="label-cell">Session Status</td><td><?php echo e(session_status() === PHP_SESSION_ACTIVE ? 'Active' : 'Not Active'); ?></td><td><?php echo checkStatus(session_status() === PHP_SESSION_ACTIVE); ?></td></tr>
<tr><td class="label-cell">Database Connection</td><td><?php echo db() ? 'Connected' : e(dbConnectionError()); ?></td><td><?php echo checkStatus((bool)db()); ?></td></tr>
<tr><td class="label-cell">Database Name</td><td><?php echo e(DB_NAME); ?></td><td><?php echo checkStatus(DB_NAME !== 'if0_xxxxxxxx_ntpc_safety', DB_NAME === 'if0_xxxxxxxx_ntpc_safety'); ?></td></tr>
<tr><td class="label-cell">config/database.php</td><td><?php echo is_file(__DIR__ . '/config/database.php') ? 'Exists' : 'Missing'; ?></td><td><?php echo checkStatus(is_file(__DIR__ . '/config/database.php')); ?></td></tr>
<tr><td class="label-cell">BASE_URL / Detected Path</td><td><?php echo e(BASE_URL); ?></td><td><?php echo checkStatus(BASE_URL !== ''); ?></td></tr>
<tr><td class="label-cell">Max Upload Size</td><td><?php echo e((MAX_UPLOAD_SIZE / 1024 / 1024) . ' MB'); ?></td><td><?php echo checkStatus(MAX_UPLOAD_SIZE <= (2 * 1024 * 1024)); ?></td></tr>
<tr><td class="label-cell">Timezone</td><td><?php echo e(date_default_timezone_get()); ?></td><td><?php echo checkStatus(date_default_timezone_get() === DEFAULT_TIMEZONE); ?></td></tr>
<tr><td class="label-cell">Local DB References in Runtime Files</td><td><?php echo $localDbRefFound ? e(implode(', ', $localDbRefFound)) : 'None'; ?></td><td><?php echo checkStatus(!$localDbRefFound, (bool)$localDbRefFound); ?></td></tr>
</table>

<h3>Required Tables</h3>
<table class="data-table" cellpadding="3" cellspacing="0"><tr><th>Table</th><th>Status</th></tr>
<?php foreach ($requiredTables as $table): $ok = tableExists($table); ?><tr><td><?php echo e($table); ?></td><td><?php echo checkStatus($ok); ?></td></tr><?php endforeach; ?>
</table>

<h3>Upload Folders</h3>
<table class="data-table" cellpadding="3" cellspacing="0"><tr><th>Folder/File</th><th>Status</th></tr>
<?php foreach ($uploadFolders as $folder): $path=__DIR__ . '/' . $folder; $ok=is_dir($path) && is_writable($path); ?><tr><td><?php echo e($folder); ?></td><td><?php echo checkStatus($ok); ?></td></tr><?php endforeach; ?>
<tr><td>uploads/.htaccess</td><td><?php echo checkStatus(is_file(__DIR__ . '/uploads/.htaccess')); ?></td></tr>
<tr><td>uploads/index.html</td><td><?php echo checkStatus(is_file(__DIR__ . '/uploads/index.html')); ?></td></tr>
</table>

<h3>Important Files</h3>
<table class="data-table" cellpadding="3" cellspacing="0"><tr><th>File</th><th>Status</th></tr>
<?php foreach ($importantFiles as $file): $ok=is_file(__DIR__ . '/' . $file); ?><tr><td><?php echo e($file); ?></td><td><?php echo checkStatus($ok); ?></td></tr><?php endforeach; ?>
</table>

<h3>Next Steps for InfinityFree</h3>
<ol>
    <li>Create database in InfinityFree control panel.</li>
    <li>Import SQL from phpMyAdmin.</li>
    <li>Edit config/database.php with InfinityFree DB credentials.</li>
    <li>Upload project files to htdocs.</li>
    <li>Visit setup_check.php.</li>
    <li>Login with admin / password123.</li>
</ol>
<?php require __DIR__ . '/includes/footer.php'; ?>
