<?php
// Database Connection & Settings
require_once __DIR__ . '/config.php';

$appSettings = getAppSettings();
$companyName = $appSettings['company_name'];
$eventName   = $appSettings['event_name'];
$logoUrl     = getLogoUrl($appSettings);
$fullTitle   = getFullEventTitle($appSettings);

// Handle Brand / Event Settings Update
if (isset($_POST['save_settings'])) {
    $newLogo = $appSettings['logo'] ?? '';

    // Remove existing logo if requested
    if (!empty($_POST['remove_logo'])) {
        if ($newLogo !== '' && is_file(__DIR__ . '/images/' . basename($newLogo))) {
            unlink(__DIR__ . '/images/' . basename($newLogo));
        }
        $newLogo = '';
    }

    // Upload new logo if provided
    if (!empty($_FILES['brand_logo']['name']) && $_FILES['brand_logo']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['brand_logo']['name'], PATHINFO_EXTENSION));
        $allowedExts = ['png', 'jpg', 'jpeg', 'webp', 'svg', 'gif'];
        if (in_array($ext, $allowedExts, true)) {
            if (!is_dir(__DIR__ . '/images')) {
                mkdir(__DIR__ . '/images', 0777, true);
            }
            if ($newLogo !== '' && is_file(__DIR__ . '/images/' . basename($newLogo))) {
                unlink(__DIR__ . '/images/' . basename($newLogo));
            }
            $newLogo = 'brand_logo_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['brand_logo']['tmp_name'], __DIR__ . '/images/' . $newLogo);
        }
    }

    saveAppSettings([
        'company_name' => $_POST['company_name'] ?? '',
        'event_name'   => $_POST['event_name'] ?? 'UDAAN AWARDS 2026',
        'logo'         => $newLogo,
    ]);
    header("Location: admin.php?status=settings_saved");
    exit();
}

// Ensure folders exist
$folders = ['images', 'videos', 'songs'];
foreach ($folders as $f) {
    if (!is_dir($f)) {
        mkdir($f, 0777, true);
    }
}

// Helper for safe filename generation
function makeSafeFilename($originalName) {
    return time() . "_" . basename($originalName);
}

// Handle Form Submission (Add)
if (isset($_POST['add_award'])) {
    $name = $conn->real_escape_string(trim($_POST['name']));
    $award = $conn->real_escape_string(trim($_POST['award_title']));
    $desc = $conn->real_escape_string(trim($_POST['description']));

    $photo = makeSafeFilename($_FILES['photo']['name']);
    move_uploaded_file($_FILES['photo']['tmp_name'], "images/" . $photo);

    $video = "";
    if (!empty($_FILES['video']['name'])) {
        $video = makeSafeFilename($_FILES['video']['name']);
        move_uploaded_file($_FILES['video']['tmp_name'], "videos/" . $video);
    }

    $song = "";
    if (!empty($_FILES['song']['name'])) {
        $song = makeSafeFilename($_FILES['song']['name']);
        move_uploaded_file($_FILES['song']['tmp_name'], "songs/" . $song);
    }

    $photoEsc = $conn->real_escape_string($photo);
    $videoEsc = $conn->real_escape_string($video);
    $songEsc = $conn->real_escape_string($song);

    $sql = "INSERT INTO employee_awards (name, award_title, description, photo, video_url, song_url)
            VALUES ('$name', '$award', '$desc', '$photoEsc', '$videoEsc', '$songEsc')";
    $conn->query($sql);
    header("Location: admin.php?status=added");
    exit();
}

// Handle Update with File Cleanup
if (isset($_POST['update_award'])) {
    $id = (int)$_POST['emp_id'];
    $name = $conn->real_escape_string(trim($_POST['name']));
    $award = $conn->real_escape_string(trim($_POST['award_title']));
    $desc = $conn->real_escape_string(trim($_POST['description']));

    $old_data = $conn->query("SELECT photo, video_url, song_url FROM employee_awards WHERE id=$id")->fetch_assoc();

    $conn->query("UPDATE employee_awards SET name='$name', award_title='$award', description='$desc' WHERE id=$id");

    // Update Photo
    if (!empty($_FILES['photo']['name'])) {
        if ($old_data && !empty($old_data['photo']) && file_exists("images/" . basename($old_data['photo']))) {
            unlink("images/" . basename($old_data['photo']));
        }
        $fn = makeSafeFilename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], "images/" . $fn);
        $fnEsc = $conn->real_escape_string($fn);
        $conn->query("UPDATE employee_awards SET photo='$fnEsc' WHERE id=$id");
    }

    // Update Video
    if (!empty($_FILES['video']['name'])) {
        if ($old_data && !empty($old_data['video_url']) && file_exists("videos/" . basename($old_data['video_url']))) {
            unlink("videos/" . basename($old_data['video_url']));
        }
        $fn = makeSafeFilename($_FILES['video']['name']);
        move_uploaded_file($_FILES['video']['tmp_name'], "videos/" . $fn);
        $fnEsc = $conn->real_escape_string($fn);
        $conn->query("UPDATE employee_awards SET video_url='$fnEsc' WHERE id=$id");
    }

    // Update Song
    if (!empty($_FILES['song']['name'])) {
        if ($old_data && !empty($old_data['song_url']) && file_exists("songs/" . basename($old_data['song_url']))) {
            unlink("songs/" . basename($old_data['song_url']));
        }
        $fn = makeSafeFilename($_FILES['song']['name']);
        move_uploaded_file($_FILES['song']['tmp_name'], "songs/" . $fn);
        $fnEsc = $conn->real_escape_string($fn);
        $conn->query("UPDATE employee_awards SET song_url='$fnEsc' WHERE id=$id");
    }

    header("Location: admin.php?status=updated");
    exit();
}

// Handle Song Download (forces download with clean filename)
if (isset($_GET['download_song'])) {
    $id = (int)$_GET['download_song'];
    $row = $conn->query("SELECT song_url FROM employee_awards WHERE id=$id")->fetch_assoc();
    if ($row && !empty($row['song_url'])) {
        $filename = basename($row['song_url']);
        $filepath = __DIR__ . "/songs/" . $filename;
        if (is_file($filepath)) {
            $cleanName = preg_replace('/^\d+_/', '', $filename);
            $mime = function_exists('mime_content_type') ? mime_content_type($filepath) : 'application/octet-stream';
            header('Content-Description: File Transfer');
            header('Content-Type: ' . $mime);
            header('Content-Disposition: attachment; filename="' . str_replace('"', '', $cleanName) . '"');
            header('Content-Length: ' . filesize($filepath));
            header('Cache-Control: no-cache, must-revalidate');
            readfile($filepath);
            exit();
        }
    }
    header("Location: admin.php?status=notfound");
    exit();
}

// Handle Delete with File Cleanup
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $old_data = $conn->query("SELECT photo, video_url, song_url FROM employee_awards WHERE id=$id")->fetch_assoc();
    if ($old_data) {
        if (!empty($old_data['photo']) && file_exists("images/" . basename($old_data['photo']))) {
            unlink("images/" . basename($old_data['photo']));
        }
        if (!empty($old_data['video_url']) && file_exists("videos/" . basename($old_data['video_url']))) {
            unlink("videos/" . basename($old_data['video_url']));
        }
        if (!empty($old_data['song_url']) && file_exists("songs/" . basename($old_data['song_url']))) {
            unlink("songs/" . basename($old_data['song_url']));
        }
    }

    $conn->query("DELETE FROM employee_awards WHERE id=$id");
    header("Location: admin.php?status=deleted");
    exit();
}

$result = $conn->query("SELECT * FROM employee_awards ORDER BY id DESC");
$rows = [];
$stats = ['total' => 0, 'video' => 0, 'song' => 0, 'missing_song' => 0];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
        $stats['total']++;
        if (!empty($row['video_url'])) $stats['video']++;
        if (!empty($row['song_url'])) $stats['song']++;
        else $stats['missing_song']++;
    }
}

$status = $_GET['status'] ?? '';
$statusMap = [
    'added' => ['icon' => 'fa-check-circle', 'text' => 'Award entry added successfully!', 'type' => 'success'],
    'updated' => ['icon' => 'fa-check-circle', 'text' => 'Award entry updated successfully!', 'type' => 'info'],
    'deleted' => ['icon' => 'fa-trash-alt', 'text' => 'Award entry deleted.', 'type' => 'danger'],
    'notfound' => ['icon' => 'fa-exclamation-circle', 'text' => 'Song file not found on server.', 'type' => 'danger'],
    'settings_saved' => ['icon' => 'fa-check-circle', 'text' => 'Brand settings updated across the project!', 'type' => 'success'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Award Manager — <?php echo htmlspecialchars($fullTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-base: #09090d;
            --bg-card: #121218;
            --bg-input: #1a1a22;
            --border-subtle: rgba(255, 255, 255, 0.08);
            --gold: #d4af37;
            --gold-bright: #f5dc84;
            --gold-soft: rgba(212, 175, 55, 0.14);
            --gold-border: rgba(212, 175, 55, 0.32);
            --text-primary: #f6f2e9;
            --text-muted: #989284;
            --success: #38b87c;
            --info: #4ea8de;
            --danger: #e05252;
        }

        * { box-sizing: border-box; }

        body {
            background: var(--bg-base);
            background-image: radial-gradient(circle at 85% 0%, rgba(212, 175, 55, 0.09), transparent 40%);
            color: var(--text-primary);
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        /* Header */
        .admin-header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(10, 10, 14, 0.88);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(212, 175, 55, 0.18);
            padding: 14px 28px;
        }

        .brand-logo {
            height: 38px;
            width: auto;
            filter: drop-shadow(0 0 8px rgba(212, 175, 55, 0.4));
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.45rem;
            font-weight: 700;
            margin: 0;
            color: var(--gold-bright);
            line-height: 1.1;
        }

        .page-subtitle {
            font-size: 0.72rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1.4px;
        }

        /* Buttons */
        .btn-gold {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
            font-size: 0.86rem;
            color: #141006;
            background: linear-gradient(135deg, var(--gold-bright) 0%, var(--gold) 100%);
            box-shadow: 0 6px 18px rgba(212, 175, 55, 0.25);
            transition: all 0.2s ease;
            text-decoration: none !important;
            cursor: pointer;
        }

        .btn-gold:hover {
            transform: translateY(-1px);
            filter: brightness(1.06);
            color: #141006;
            box-shadow: 0 8px 22px rgba(212, 175, 55, 0.35);
        }

        .btn-ghost {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            border-radius: 10px;
            padding: 8px 14px;
            font-size: 0.82rem;
            font-weight: 500;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--border-subtle);
            color: var(--text-primary);
            transition: all 0.2s ease;
            cursor: pointer;
            text-decoration: none !important;
        }

        .btn-ghost:hover {
            background: var(--gold-soft);
            border-color: var(--gold-border);
            color: var(--gold-bright);
        }

        /* KPI Cards */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 24px;
        }

        .kpi-card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            padding: 16px 18px;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .kpi-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }

        .kpi-icon.gold { background: var(--gold-soft); color: var(--gold-bright); border: 1px solid var(--gold-border); }
        .kpi-icon.info { background: rgba(78, 168, 222, 0.14); color: #7cc4fa; border: 1px solid rgba(78, 168, 222, 0.3); }
        .kpi-icon.success { background: rgba(56, 184, 124, 0.14); color: #6ee7b7; border: 1px solid rgba(56, 184, 124, 0.3); }
        .kpi-icon.warn { background: rgba(245, 158, 11, 0.14); color: #fcd34d; border: 1px solid rgba(245, 158, 11, 0.3); }

        .kpi-val {
            font-size: 1.55rem;
            font-weight: 700;
            line-height: 1.1;
            color: #fff;
        }

        .kpi-label {
            font-size: 0.74rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        /* Panels */
        .panel-card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
        }

        .panel-card-sticky {
            position: sticky;
            top: 90px;
        }

        .panel-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border-subtle);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .panel-title {
            margin: 0;
            font-size: 1rem;
            font-weight: 600;
            color: var(--gold-bright);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .panel-body { padding: 20px; }

        /* Form Elements */
        .form-group label {
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--text-muted);
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            background: var(--bg-input);
            border: 1px solid var(--border-subtle);
            color: var(--text-primary);
            border-radius: 10px;
            font-size: 0.88rem;
            padding: 10px 12px;
            height: auto;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control:focus {
            background: var(--bg-input);
            border-color: var(--gold);
            color: #fff;
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.16);
        }

        .form-control::placeholder { color: #666155; }

        /* Custom File Picker */
        .file-box {
            position: relative;
            background: var(--bg-input);
            border: 1px dashed rgba(212, 175, 55, 0.35);
            border-radius: 10px;
            padding: 10px 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .file-box:hover {
            border-color: var(--gold);
            background: rgba(212, 175, 55, 0.06);
        }

        .file-box input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }

        .file-box-icon {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: var(--gold-soft);
            color: var(--gold-bright);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .file-box-text {
            min-width: 0;
            flex: 1;
            font-size: 0.8rem;
            color: var(--text-muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .file-box-text strong {
            color: var(--text-primary);
            font-weight: 500;
            display: block;
            font-size: 0.82rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .photo-preview-wrap {
            display: none;
            margin-bottom: 12px;
            align-items: center;
            gap: 12px;
            padding: 8px 10px;
            border-radius: 10px;
            background: rgba(212, 175, 55, 0.08);
            border: 1px solid var(--gold-border);
        }

        .photo-preview-wrap.show { display: flex; }

        .photo-preview-img {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--gold);
        }

        /* Toolbar & Filters */
        .search-wrap {
            position: relative;
            flex: 1;
            max-width: 280px;
        }

        .search-wrap i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 0.82rem;
        }

        .search-input {
            padding-left: 34px !important;
            height: 36px !important;
            font-size: 0.82rem !important;
        }

        .filter-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .filter-pill {
            padding: 6px 12px;
            border-radius: 999px;
            border: 1px solid var(--border-subtle);
            background: transparent;
            color: var(--text-muted);
            font-size: 0.76rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .filter-pill:hover {
            color: var(--text-primary);
            border-color: var(--gold-border);
        }

        .filter-pill.active {
            background: var(--gold-soft);
            border-color: var(--gold);
            color: var(--gold-bright);
        }

        /* Table */
        .table-custom {
            margin: 0;
            color: var(--text-primary);
        }

        .table-custom thead th {
            border-top: none;
            border-bottom: 1px solid var(--border-subtle);
            background: rgba(255, 255, 255, 0.02);
            color: var(--text-muted);
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.9px;
            padding: 12px 18px;
        }

        .table-custom tbody td {
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            vertical-align: middle;
            padding: 12px 18px;
        }

        .table-custom tbody tr {
            transition: background 0.15s ease;
        }

        .table-custom tbody tr:hover {
            background: rgba(212, 175, 55, 0.045);
        }

        .avatar-thumb {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--gold-border);
            background: #1f1f29;
            flex-shrink: 0;
        }

        .nominee-name {
            font-weight: 600;
            font-size: 0.92rem;
            color: #fff;
            margin-bottom: 2px;
        }

        .nominee-desc {
            font-size: 0.76rem;
            color: var(--text-muted);
            max-width: 280px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .award-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 11px;
            border-radius: 8px;
            background: var(--gold-soft);
            border: 1px solid rgba(212, 175, 55, 0.24);
            color: var(--gold-bright);
            font-size: 0.8rem;
            font-weight: 500;
        }

        .media-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 500;
            margin-right: 4px;
            margin-bottom: 2px;
        }

        .media-pill.video { background: rgba(78, 168, 222, 0.14); color: #7cc4fa; }
        .media-pill.song { background: rgba(56, 184, 124, 0.14); color: #6ee7b7; }
        .media-pill.none { background: rgba(255, 255, 255, 0.05); color: var(--text-muted); }

        .btn-icon-action {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: 1px solid var(--border-subtle);
            background: rgba(255, 255, 255, 0.03);
            color: var(--text-muted);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .btn-icon-action.play:hover,
        .btn-icon-action.play.playing {
            border-color: var(--gold);
            background: var(--gold-soft);
            color: var(--gold-bright);
        }

        .btn-icon-action.download:hover {
            border-color: rgba(56, 184, 124, 0.5);
            background: rgba(56, 184, 124, 0.16);
            color: #6ee7b7;
        }

        .btn-icon-action.edit:hover {
            border-color: rgba(78, 168, 222, 0.5);
            background: rgba(78, 168, 222, 0.16);
            color: #7cc4fa;
        }

        .btn-icon-action.delete:hover {
            border-color: rgba(224, 82, 82, 0.5);
            background: rgba(224, 82, 82, 0.16);
            color: #ff9c9c;
        }

        .empty-table-state {
            text-align: center;
            padding: 46px 20px;
            color: var(--text-muted);
        }

        /* Modals */
        .modal-content {
            background: #13131a;
            border: 1px solid var(--gold-border);
            border-radius: 18px;
            color: var(--text-primary);
            box-shadow: 0 24px 70px rgba(0, 0, 0, 0.75);
        }

        .modal-header {
            border-bottom: 1px solid var(--border-subtle);
            padding: 16px 22px;
        }

        .modal-footer {
            border-top: 1px solid var(--border-subtle);
            padding: 14px 22px;
        }

        .modal-title {
            font-family: 'Playfair Display', serif;
            color: var(--gold-bright);
            font-size: 1.25rem;
        }

        /* Toast */
        .status-toast {
            position: fixed;
            top: 84px;
            right: 24px;
            z-index: 1100;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 18px;
            border-radius: 12px;
            background: #16161f;
            border: 1px solid var(--gold-border);
            color: var(--text-primary);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.6);
            font-size: 0.86rem;
            font-weight: 500;
            animation: slideInToast 0.35s ease;
        }

        .status-toast.success { border-color: rgba(56, 184, 124, 0.5); }
        .status-toast.success i { color: #6ee7b7; }
        .status-toast.info { border-color: rgba(78, 168, 222, 0.5); }
        .status-toast.info i { color: #7cc4fa; }
        .status-toast.danger { border-color: rgba(224, 82, 82, 0.5); }
        .status-toast.danger i { color: #ff9c9c; }

        @keyframes slideInToast {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @media (max-width: 991px) {
            .kpi-grid { grid-template-columns: repeat(2, 1fr); }
            .panel-card-sticky { position: static; margin-bottom: 20px; }
        }

        @media (max-width: 576px) {
            .admin-header { padding: 12px 16px; }
            .kpi-grid { grid-template-columns: 1fr 1fr; gap: 10px; }
            .search-wrap { max-width: 100%; }
        }
    </style>
</head>
<body>

<?php if (isset($statusMap[$status])): $s = $statusMap[$status]; ?>
<div class="status-toast <?php echo $s['type']; ?>" id="statusToast">
    <i class="fas <?php echo $s['icon']; ?>"></i>
    <span><?php echo htmlspecialchars($s['text'], ENT_QUOTES, 'UTF-8'); ?></span>
</div>
<?php endif; ?>

<!-- Header -->
<header class="admin-header">
    <div class="d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center" style="gap:14px;">
            <?php if ($logoUrl !== ''): ?>
            <img src="<?php echo htmlspecialchars($logoUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($companyName !== '' ? $companyName . ' Logo' : 'Event Logo', ENT_QUOTES, 'UTF-8'); ?>" class="brand-logo" onerror="this.style.display='none'">
            <?php endif; ?>
            <div>
                <h1 class="page-title">Award Manager</h1>
                <div class="page-subtitle"><?php echo htmlspecialchars($fullTitle, ENT_QUOTES, 'UTF-8'); ?></div>
            </div>
        </div>
        <div class="d-flex align-items-center" style="gap:10px;">
            <button type="button" class="btn-ghost" data-toggle="modal" data-target="#settingsModal">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </button>
            <a href="index.php" class="btn-gold">
                <i class="fas fa-film"></i>
                <span>Launch Stage Reel</span>
            </a>
        </div>
    </div>
</header>

<main class="container-fluid py-4 px-lg-4">
    <!-- KPI Summary -->
    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-icon gold"><i class="fas fa-users"></i></div>
            <div>
                <div class="kpi-val"><?php echo $stats['total']; ?></div>
                <div class="kpi-label">Total Nominees</div>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon info"><i class="fas fa-video"></i></div>
            <div>
                <div class="kpi-val"><?php echo $stats['video']; ?></div>
                <div class="kpi-label">With Video</div>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon success"><i class="fas fa-music"></i></div>
            <div>
                <div class="kpi-val"><?php echo $stats['song']; ?></div>
                <div class="kpi-label">With Song</div>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon warn"><i class="fas fa-exclamation-circle"></i></div>
            <div>
                <div class="kpi-val"><?php echo $stats['missing_song']; ?></div>
                <div class="kpi-label">Missing Song</div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Add New Entry Form -->
        <div class="col-lg-4 col-xl-3 mb-4">
            <div class="panel-card panel-card-sticky">
                <div class="panel-header">
                    <h2 class="panel-title"><i class="fas fa-plus-circle"></i> Add Nominee</h2>
                </div>
                <div class="panel-body">
                    <form action="admin.php" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="addName">Employee Name</label>
                            <input type="text" id="addName" name="name" class="form-control" placeholder="e.g. Aarav Sharma" required>
                        </div>

                        <div class="form-group">
                            <label for="addAward">Award Title</label>
                            <input type="text" id="addAward" name="award_title" class="form-control" placeholder="e.g. Star Performer" required>
                        </div>

                        <div class="form-group">
                            <label for="addDesc">Description / Citation</label>
                            <textarea id="addDesc" name="description" class="form-control" rows="3" placeholder="Short congratulatory note shown on reveal…"></textarea>
                        </div>

                        <div class="form-group">
                            <label>Photo <span style="color:var(--gold-bright);">*</span></label>
                            <div class="photo-preview-wrap" id="addPhotoPreviewWrap">
                                <img src="" alt="Preview" class="photo-preview-img" id="addPhotoPreview">
                                <div class="small" style="color:var(--gold-bright);">Photo ready to upload</div>
                            </div>
                            <div class="file-box">
                                <div class="file-box-icon"><i class="fas fa-image"></i></div>
                                <div class="file-box-text">
                                    <strong id="addPhotoLabel">Choose photo</strong>
                                    <span>JPG, PNG, WEBP</span>
                                </div>
                                <input type="file" name="photo" id="addPhotoInput" accept="image/*" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Video (Optional)</label>
                            <div class="file-box">
                                <div class="file-box-icon"><i class="fas fa-video"></i></div>
                                <div class="file-box-text">
                                    <strong id="addVideoLabel">Attach clip</strong>
                                    <span>MP4, WEBM</span>
                                </div>
                                <input type="file" name="video" id="addVideoInput" accept="video/*">
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label>Winner Song (Optional)</label>
                            <div class="file-box">
                                <div class="file-box-icon"><i class="fas fa-music"></i></div>
                                <div class="file-box-text">
                                    <strong id="addSongLabel">Attach audio track</strong>
                                    <span>MP3, WAV, M4A</span>
                                </div>
                                <input type="file" name="song" id="addSongInput" accept="audio/*">
                            </div>
                        </div>

                        <button type="submit" name="add_award" class="btn-gold w-100">
                            <i class="fas fa-save"></i> Save Entry
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Nominees Table -->
        <div class="col-lg-8 col-xl-9">
            <div class="panel-card">
                <div class="panel-header flex-wrap">
                    <h2 class="panel-title">
                        <i class="fas fa-list"></i> Nominees
                        <span class="badge ml-1" style="background:var(--gold-soft); color:var(--gold-bright); border:1px solid var(--gold-border);" id="visibleCount"><?php echo count($rows); ?></span>
                    </h2>

                    <div class="d-flex align-items-center flex-wrap" style="gap:10px;">
                        <div class="filter-pills">
                            <button type="button" class="filter-pill active" data-filter="all">All</button>
                            <button type="button" class="filter-pill" data-filter="video">Has Video</button>
                            <button type="button" class="filter-pill" data-filter="song">Has Song</button>
                            <button type="button" class="filter-pill" data-filter="no-song">Missing Song</button>
                        </div>
                        <div class="search-wrap">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchInput" class="form-control search-input" placeholder="Search name or award…">
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-custom" id="nomineesTable">
                        <thead>
                            <tr>
                                <th>Nominee</th>
                                <th>Award</th>
                                <th>Media</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $row):
                                $hasVideo = !empty($row['video_url']);
                                $hasSong = !empty($row['song_url']);
                                $photoUrl = 'images/' . rawurlencode($row['photo']);
                            ?>
                            <tr
                                data-search="<?php echo htmlspecialchars(strtolower($row['name'] . ' ' . $row['award_title'] . ' ' . $row['description']), ENT_QUOTES, 'UTF-8'); ?>"
                                data-video="<?php echo $hasVideo ? '1' : '0'; ?>"
                                data-song="<?php echo $hasSong ? '1' : '0'; ?>"
                            >
                                <td>
                                    <div class="d-flex align-items-center" style="gap:12px;">
                                        <img src="<?php echo htmlspecialchars($photoUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="" class="avatar-thumb" onerror="this.style.opacity='0.35'">
                                        <div>
                                            <div class="nominee-name"><?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?></div>
                                            <div class="nominee-desc" title="<?php echo htmlspecialchars($row['description'], ENT_QUOTES, 'UTF-8'); ?>">
                                                <?php echo $row['description'] !== '' ? htmlspecialchars($row['description'], ENT_QUOTES, 'UTF-8') : 'No description added'; ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="award-chip">
                                        <i class="fas fa-trophy" style="font-size:0.7rem;"></i>
                                        <?php echo htmlspecialchars($row['award_title'], ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($hasVideo): ?>
                                        <span class="media-pill video"><i class="fas fa-video"></i> Video</span>
                                    <?php endif; ?>
                                    <?php if ($hasSong): ?>
                                        <span class="media-pill song"><i class="fas fa-music"></i> Song</span>
                                    <?php endif; ?>
                                    <?php if (!$hasVideo && !$hasSong): ?>
                                        <span class="media-pill none">Photo only</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-right">
                                    <div class="d-inline-flex" style="gap:6px;">
                                        <?php if ($hasSong):
                                            $songUrl = 'songs/' . rawurlencode($row['song_url']);
                                        ?>
                                        <button type="button" class="btn-icon-action play play-song-btn" title="Play song" aria-label="Play song"
                                            data-src="<?php echo htmlspecialchars($songUrl, ENT_QUOTES, 'UTF-8'); ?>"
                                            data-name="<?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?>">
                                            <i class="fas fa-play"></i>
                                        </button>
                                        <a href="admin.php?download_song=<?php echo (int)$row['id']; ?>" class="btn-icon-action download" title="Download song" aria-label="Download song" style="text-decoration:none;">
                                            <i class="fas fa-download"></i>
                                        </a>
                                        <?php endif; ?>
                                        <button type="button" class="btn-icon-action edit edit-btn" title="Edit"
                                            data-id="<?php echo (int)$row['id']; ?>"
                                            data-name="<?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                            data-award="<?php echo htmlspecialchars($row['award_title'], ENT_QUOTES, 'UTF-8'); ?>"
                                            data-desc="<?php echo htmlspecialchars($row['description'], ENT_QUOTES, 'UTF-8'); ?>"
                                            data-photo="<?php echo htmlspecialchars($photoUrl, ENT_QUOTES, 'UTF-8'); ?>"
                                            data-video="<?php echo htmlspecialchars($row['video_url'], ENT_QUOTES, 'UTF-8'); ?>"
                                            data-song="<?php echo htmlspecialchars($row['song_url'], ENT_QUOTES, 'UTF-8'); ?>">
                                            <i class="fas fa-pen"></i>
                                        </button>
                                        <button type="button" class="btn-icon-action delete delete-btn" title="Delete"
                                            data-id="<?php echo (int)$row['id']; ?>"
                                            data-name="<?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                            data-photo="<?php echo htmlspecialchars($photoUrl, ENT_QUOTES, 'UTF-8'); ?>">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div class="empty-table-state <?php echo count($rows) > 0 ? 'd-none' : ''; ?>" id="emptyTableState">
                        <i class="fas fa-search mb-2" style="font-size:1.8rem; opacity:0.4;"></i>
                        <div class="font-weight-semibold" style="color:var(--text-primary);">No matching nominees</div>
                        <div class="small">Try a different search or filter, or add a new entry on the left.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="admin.php" method="POST" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit mr-2"></i>Edit Award Entry</h5>
                <button type="button" class="close text-light" data-dismiss="modal" aria-label="Close"><span>&times;</span></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" name="emp_id" id="edit_id">

                <div class="d-flex align-items-center mb-3" style="gap:14px;">
                    <img src="" alt="" id="edit_photo_preview" class="avatar-thumb" style="width:60px; height:60px;">
                    <div>
                        <div class="font-weight-semibold" id="edit_preview_name" style="color:#fff;"></div>
                        <div class="small" style="color:var(--text-muted);">Leave media fields blank to keep existing files.</div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="edit_name">Employee Name</label>
                    <input type="text" name="name" id="edit_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="edit_award">Award Title</label>
                    <input type="text" name="award_title" id="edit_award" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="edit_desc">Description</label>
                    <textarea name="description" id="edit_desc" class="form-control" rows="3"></textarea>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-2 mb-md-0">
                        <label class="small text-muted d-block mb-1">Replace Photo</label>
                        <div class="file-box py-2 px-2">
                            <div class="file-box-text text-center"><strong id="editPhotoLabel">Choose</strong></div>
                            <input type="file" name="photo" id="editPhotoInput" accept="image/*">
                        </div>
                    </div>
                    <div class="col-md-4 mb-2 mb-md-0">
                        <label class="small text-muted d-block mb-1">Replace Video</label>
                        <div class="file-box py-2 px-2">
                            <div class="file-box-text text-center"><strong id="editVideoLabel">Choose</strong></div>
                            <input type="file" name="video" id="editVideoInput" accept="video/*">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="small text-muted d-block mb-1">Replace Song</label>
                        <div class="file-box py-2 px-2">
                            <div class="file-box-text text-center"><strong id="editSongLabel">Choose</strong></div>
                            <input type="file" name="song" id="editSongInput" accept="audio/*">
                        </div>
                    </div>
                </div>
                <div class="mt-2 small" id="editCurrentMedia" style="color:var(--text-muted);"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-ghost" data-dismiss="modal">Cancel</button>
                <button type="submit" name="update_award" class="btn-gold">
                    <i class="fas fa-check"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Brand & Event Settings Modal -->
<div class="modal fade" id="settingsModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="admin.php" method="POST" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-cog mr-2"></i>Brand &amp; Event Settings</h5>
                <button type="button" class="close text-light" data-dismiss="modal" aria-label="Close"><span>&times;</span></button>
            </div>
            <div class="modal-body p-4">
                <div class="form-group">
                    <label for="settingCompanyName">Company / Brand Name</label>
                    <input type="text" id="settingCompanyName" name="company_name" class="form-control"
                           placeholder="e.g. Acme Corp (leave blank to hide)"
                           value="<?php echo htmlspecialchars($companyName, ENT_QUOTES, 'UTF-8'); ?>"
                           maxlength="80">
                    <small class="form-text mt-1" style="color:var(--text-muted);">
                        Displayed in page titles, header eyebrow (<em>&ldquo;Brand Presents&rdquo;</em>), and the Award Manager subtitle.
                    </small>
                </div>
                <div class="form-group">
                    <label for="settingEventName">Event Name</label>
                    <input type="text" id="settingEventName" name="event_name" class="form-control"
                           placeholder="e.g. UDAAN AWARDS 2026"
                           value="<?php echo htmlspecialchars($eventName, ENT_QUOTES, 'UTF-8'); ?>"
                           maxlength="80" required>
                </div>
                <div class="form-group mb-0">
                    <label>Company / Brand Logo</label>
                    <div class="photo-preview-wrap <?php echo $logoUrl !== '' ? 'show' : ''; ?>" id="settingLogoPreviewWrap">
                        <img src="<?php echo htmlspecialchars($logoUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="Logo Preview" class="photo-preview-img" id="settingLogoPreview" style="border-radius:10px; object-fit:contain; background:#0d0d13; padding:4px;">
                        <div class="small" style="flex:1; color:var(--gold-bright);">Current logo</div>
                        <?php if ($logoUrl !== ''): ?>
                        <label class="mb-0 small d-inline-flex align-items-center" style="gap:5px; color:#ff9c9c; text-transform:none; letter-spacing:0; cursor:pointer;">
                            <input type="checkbox" name="remove_logo" value="1"> Remove
                        </label>
                        <?php endif; ?>
                    </div>
                    <div class="file-box">
                        <div class="file-box-icon"><i class="fas fa-image"></i></div>
                        <div class="file-box-text">
                            <strong id="settingLogoLabel">Upload logo</strong>
                            <span>PNG, JPG, WEBP, SVG (transparent PNG recommended)</span>
                        </div>
                        <input type="file" name="brand_logo" id="settingLogoInput" accept="image/*">
                    </div>
                </div>

                <hr style="border-color: var(--border-subtle); margin: 20px 0 16px;">
                <div class="d-flex align-items-center justify-content-between p-3" style="background: rgba(224, 82, 82, 0.08); border: 1px solid rgba(224, 82, 82, 0.28); border-radius: 12px; gap: 12px;">
                    <div>
                        <div class="font-weight-semibold" style="color: #ffb3b3; font-size: 0.86rem;">Reset Local Awards</div>
                        <div class="small" style="color: var(--text-muted);">Clears saved winner history in this browser (<span id="adminSavedCount">0</span> crowned).</div>
                    </div>
                    <button type="button" class="btn-ghost" id="adminResetAwardsBtn" style="border-color: rgba(224, 82, 82, 0.45); color: #ff9c9c; white-space: nowrap;">
                        <i class="fas fa-redo"></i> Start Fresh
                    </button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-ghost" data-dismiss="modal">Cancel</button>
                <button type="submit" name="save_settings" class="btn-gold">
                    <i class="fas fa-save"></i> Save Settings
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Reset Local Awards Confirmation Modal -->
<div class="modal fade" id="resetLocalModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content p-4 text-center">
            <div class="mb-3" style="font-size:2rem; color:#ff9c9c;"><i class="fas fa-redo"></i></div>
            <h5 class="font-weight-bold mb-2">Start Fresh?</h5>
            <p class="small mb-4" style="color:var(--text-muted);">This clears all locally stored award winners in this browser so every nominee returns to the stage reel. Your database entries will stay safe.</p>
            <div class="d-flex" style="gap:10px;">
                <button type="button" class="btn-ghost flex-fill" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn flex-fill" id="confirmResetLocalBtn" style="background:var(--danger); color:#fff; border-radius:10px; font-weight:600; font-size:0.84rem;">Reset</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content p-4 text-center">
            <img src="" alt="" id="delete_photo" class="avatar-thumb mx-auto mb-3" style="width:64px; height:64px; border-color:rgba(224,82,82,0.5);">
            <h5 class="font-weight-bold mb-1">Delete Entry?</h5>
            <p class="small mb-4" style="color:var(--text-muted);">Remove <strong id="delete_name" style="color:#fff;"></strong> and their uploaded media files?</p>
            <div class="d-flex" style="gap:10px;">
                <button type="button" class="btn-ghost flex-fill" data-dismiss="modal">Cancel</button>
                <a href="#" id="confirmDeleteLink" class="btn flex-fill" style="background:var(--danger); color:#fff; border-radius:10px; font-weight:600; font-size:0.84rem; display:inline-flex; align-items:center; justify-content:center;">Delete</a>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Auto-dismiss status toast
const statusToast = document.getElementById('statusToast');
if (statusToast) {
    setTimeout(() => {
        statusToast.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
        statusToast.style.opacity = '0';
        statusToast.style.transform = 'translateX(20px)';
        setTimeout(() => statusToast.remove(), 420);
    }, 3200);
}

// File label & preview helpers
function bindFileInput(inputId, labelId, previewImgId, previewWrapId) {
    const input = document.getElementById(inputId);
    const label = document.getElementById(labelId);
    if (!input || !label) return;
    input.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            label.textContent = this.files[0].name;
            if (previewImgId) {
                const reader = new FileReader();
                reader.onload = e => {
                    document.getElementById(previewImgId).src = e.target.result;
                    if (previewWrapId) document.getElementById(previewWrapId).classList.add('show');
                };
                reader.readAsDataURL(this.files[0]);
            }
        }
    });
}

bindFileInput('addPhotoInput', 'addPhotoLabel', 'addPhotoPreview', 'addPhotoPreviewWrap');
bindFileInput('addVideoInput', 'addVideoLabel');
bindFileInput('addSongInput', 'addSongLabel');
bindFileInput('editPhotoInput', 'editPhotoLabel', 'edit_photo_preview');
bindFileInput('editVideoInput', 'editVideoLabel');
bindFileInput('editSongInput', 'editSongLabel');
bindFileInput('settingLogoInput', 'settingLogoLabel', 'settingLogoPreview', 'settingLogoPreviewWrap');

// Edit Modal
$('.edit-btn').on('click', function () {
    const $b = $(this);
    $('#edit_id').val($b.data('id'));
    $('#edit_name').val($b.data('name'));
    $('#edit_award').val($b.data('award'));
    $('#edit_desc').val($b.data('desc'));
    $('#edit_preview_name').text($b.data('name'));
    $('#edit_photo_preview').attr('src', $b.data('photo'));

    $('#editPhotoLabel').text('Choose');
    $('#editVideoLabel').text('Choose');
    $('#editSongLabel').text('Choose');

    const mediaNotes = [];
    if ($b.data('video')) mediaNotes.push('<i class="fas fa-video text-info mr-1"></i>Video attached');
    if ($b.data('song')) {
        const songSrc = 'songs/' + encodeURIComponent($b.data('song')).replace(/%2F/g, '/');
        const dlUrl = 'admin.php?download_song=' + encodeURIComponent($b.data('id'));
        mediaNotes.push(
            '<i class="fas fa-music text-success mr-1"></i>Song attached (' +
            '<a href="#" class="play-song-btn" data-src="' + songSrc + '" style="color:var(--gold-bright); text-decoration:underline;"><i class="fas fa-play mr-1" style="font-size:0.65rem;"></i><span>Play</span></a>' +
            ' &nbsp;·&nbsp; ' +
            '<a href="' + dlUrl + '" style="color:#6ee7b7; text-decoration:underline;">Download</a>)'
        );
    }
    $('#editCurrentMedia').html(mediaNotes.length ? mediaNotes.join(' &nbsp;·&nbsp; ') : 'Currently photo only');

    $('#editModal').modal('show');
});

// Shared inline audio player for Play/Pause buttons
const previewAudio = new Audio();
let activePlaySrc = null;

function resetPlayButtons() {
    $('.play-song-btn').each(function () {
        const $el = $(this);
        $el.removeClass('playing').attr('title', 'Play song');
        if ($el.hasClass('btn-icon-action')) {
            $el.find('i').attr('class', 'fas fa-play');
        } else {
            $el.find('i').attr('class', 'fas fa-play mr-1');
            $el.find('span').text('Play');
        }
    });
}

function setActivePlayButtons(src) {
    $('.play-song-btn').each(function () {
        const $el = $(this);
        if ($el.data('src') === src) {
            $el.addClass('playing').attr('title', 'Pause song');
            if ($el.hasClass('btn-icon-action')) {
                $el.find('i').attr('class', 'fas fa-pause');
            } else {
                $el.find('i').attr('class', 'fas fa-pause mr-1');
                $el.find('span').text('Pause');
            }
        }
    });
}

$(document).on('click', '.play-song-btn', function (e) {
    e.preventDefault();
    const src = $(this).data('src');
    if (!src) return;

    if (activePlaySrc === src && !previewAudio.paused) {
        previewAudio.pause();
        resetPlayButtons();
        return;
    }

    resetPlayButtons();
    if (activePlaySrc !== src) {
        previewAudio.src = src;
        activePlaySrc = src;
    }
    previewAudio.play().then(() => {
        setActivePlayButtons(src);
    }).catch(() => {
        resetPlayButtons();
    });
});

previewAudio.addEventListener('ended', () => {
    resetPlayButtons();
});

// Delete Confirmation Modal
$('.delete-btn').on('click', function () {
    const $b = $(this);
    $('#delete_name').text($b.data('name'));
    $('#delete_photo').attr('src', $b.data('photo'));
    $('#confirmDeleteLink').attr('href', 'admin.php?delete=' + encodeURIComponent($b.data('id')));
    $('#deleteModal').modal('show');
});

// Search & Filter
let activeFilter = 'all';
function applyFilters() {
    const q = ($('#searchInput').val() || '').trim().toLowerCase();
    let visible = 0;

    $('#nomineesTable tbody tr').each(function () {
        const $row = $(this);
        const text = String($row.data('search') || '');
        const hasVideo = String($row.data('video')) === '1';
        const hasSong = String($row.data('song')) === '1';

        const matchesSearch = q === '' || text.includes(q);
        const matchesFilter =
            activeFilter === 'all' ||
            (activeFilter === 'video' && hasVideo) ||
            (activeFilter === 'song' && hasSong) ||
            (activeFilter === 'no-song' && !hasSong);

        const show = matchesSearch && matchesFilter;
        $row.toggle(show);
        if (show) visible++;
    });

    $('#visibleCount').text(visible);
    $('#emptyTableState').toggleClass('d-none', visible > 0);
}

$('#searchInput').on('input', applyFilters);
$('.filter-pill').on('click', function () {
    $('.filter-pill').removeClass('active');
    $(this).addClass('active');
    activeFilter = $(this).data('filter');
    applyFilters();
});

// Local Awards Reset (Settings Modal)
function updateAdminSavedCount() {
    let count = 0;
    try {
        const stored = JSON.parse(localStorage.getItem('winners') || '[]');
        if (Array.isArray(stored)) count = stored.length;
    } catch (e) {}
    $('#adminSavedCount').text(count);
    $('#adminResetAwardsBtn').prop('disabled', count === 0).css('opacity', count === 0 ? 0.45 : 1);
}

$('#settingsModal').on('show.bs.modal', updateAdminSavedCount);
$('#adminResetAwardsBtn').on('click', function () {
    $('#settingsModal').modal('hide');
    $('#resetLocalModal').modal('show');
});
$('#confirmResetLocalBtn').on('click', function () {
    localStorage.removeItem('winners');
    $('#resetLocalModal').modal('hide');
    updateAdminSavedCount();
    const toast = $('<div class="status-toast success"><i class="fas fa-check-circle"></i><span>Local awards cleared — ready to start fresh!</span></div>');
    $('body').append(toast);
    setTimeout(() => {
        toast.css({ transition: 'opacity 0.4s ease, transform 0.4s ease', opacity: 0, transform: 'translateX(20px)' });
        setTimeout(() => toast.remove(), 420);
    }, 3000);
});
</script>
</body>
</html>
