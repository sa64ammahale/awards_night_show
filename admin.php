<?php
// Database Connection
require_once __DIR__ . '/config.php';

// Ensure folders exist
$folders = ['images', 'videos', 'songs'];
foreach($folders as $f) { if (!is_dir($f)) mkdir($f, 0777, true); }

// Handle Form Submission (Add)
if (isset($_POST['add_award'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $award = $conn->real_escape_string($_POST['award_title']);
    $desc = $conn->real_escape_string($_POST['description']);
    
    $photo = time() . "_" . $_FILES['photo']['name'];
    move_uploaded_file($_FILES['photo']['tmp_name'], "images/" . $photo);
    
    $video = "";
    if (!empty($_FILES['video']['name'])) {
        $video = time() . "_" . $_FILES['video']['name'];
        move_uploaded_file($_FILES['video']['tmp_name'], "videos/" . $video);
    }

    $song = "";
    if (!empty($_FILES['song']['name'])) {
        $song = time() . "_" . $_FILES['song']['name'];
        move_uploaded_file($_FILES['song']['tmp_name'], "songs/" . $song);
    }

    $sql = "INSERT INTO employee_awards (name, award_title, description, photo, video_url, song_url) 
            VALUES ('$name', '$award', '$desc', '$photo', '$video', '$song')";
    $conn->query($sql);
    header("Location: admin.php?status=added"); exit();
}

// Handle Update with File Cleanup
if (isset($_POST['update_award'])) {
    $id = (int)$_POST['emp_id'];
    $name = $conn->real_escape_string($_POST['name']);
    $award = $conn->real_escape_string($_POST['award_title']);
    $desc = $conn->real_escape_string($_POST['description']);
    
    // पुरानी फाइलों का नाम डेटाबेस से निकालें
    $old_data = $conn->query("SELECT photo, video_url, song_url FROM employee_awards WHERE id=$id")->fetch_assoc();

    $conn->query("UPDATE employee_awards SET name='$name', award_title='$award', description='$desc' WHERE id=$id");

    // Update Photo
    if (!empty($_FILES['photo']['name'])) {
        if(file_exists("images/".$old_data['photo'])) unlink("images/".$old_data['photo']); // पुरानी डिलीट करें
        $fn = time()."_".$_FILES['photo']['name'];
        move_uploaded_file($_FILES['photo']['tmp_name'], "images/".$fn);
        $conn->query("UPDATE employee_awards SET photo='$fn' WHERE id=$id");
    }

    // Update Video
    if (!empty($_FILES['video']['name'])) {
        if(!empty($old_data['video_url']) && file_exists("videos/".$old_data['video_url'])) unlink("videos/".$old_data['video_url']);
        $fn = time()."_".$_FILES['video']['name'];
        move_uploaded_file($_FILES['video']['tmp_name'], "videos/".$fn);
        $conn->query("UPDATE employee_awards SET video_url='$fn' WHERE id=$id");
    }

    // Update Song
    if (!empty($_FILES['song']['name'])) {
        if(!empty($old_data['song_url']) && file_exists("songs/".$old_data['song_url'])) unlink("songs/".$old_data['song_url']);
        $fn = time()."_".$_FILES['song']['name'];
        move_uploaded_file($_FILES['song']['tmp_name'], "songs/".$fn);
        $conn->query("UPDATE employee_awards SET song_url='$fn' WHERE id=$id");
    }

    header("Location: admin.php?status=updated"); exit();
}

// Handle Delete with File Cleanup
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // डेटा डिलीट करने से पहले फाइलों को डिलीट करें
    $old_data = $conn->query("SELECT photo, video_url, song_url FROM employee_awards WHERE id=$id")->fetch_assoc();
    if($old_data) {
        if(file_exists("images/".$old_data['photo'])) unlink("images/".$old_data['photo']);
        if(!empty($old_data['video_url']) && file_exists("videos/".$old_data['video_url'])) unlink("videos/".$old_data['video_url']);
        if(!empty($old_data['song_url']) && file_exists("songs/".$old_data['song_url'])) unlink("songs/".$old_data['song_url']);
    }

    $conn->query("DELETE FROM employee_awards WHERE id=$id");
    header("Location: admin.php?status=deleted"); exit();
}

$result = $conn->query("SELECT * FROM employee_awards ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Excellence 2025</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background: #f0f2f5; font-size: 14px; }
        .card { border: none; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .form-control { border-radius: 8px; font-size: 13px; }
        .btn { border-radius: 8px; font-weight: 600; }
        .table thead { background: #343a40; color: white; }
        .thumb { width: 40px; height: 40px; border-radius: 6px; object-fit: cover; }
        .status-alert { position: fixed; top: 20px; right: 20px; z-index: 1000; }
    </style>
</head>
<body>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 px-3">
        <h3 class="font-weight-bold"><i class="fas fa-trophy text-warning"></i> Award Manager</h3>
        <a href="index.php" class="btn btn-dark btn-sm"><i class="fas fa-eye"></i> View Wheel</a>
    </div>

    <div class="row">
        <div class="col-lg-3">
            <div class="card p-3 mb-4">
                <h6 class="font-weight-bold border-bottom pb-2">Add Entry</h6>
                <form action="admin.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group mb-2">
                        <label class="mb-1">Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Employee Name" required>
                    </div>
                    <div class="form-group mb-2">
                        <label class="mb-1">Award Title</label>
                        <input type="text" name="award_title" class="form-control" placeholder="e.g. Star Performer" required>
                    </div>
                    <div class="form-group mb-2">
                        <label class="mb-1">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="form-group mb-2">
                        <label class="mb-1">Photo (Required)</label>
                        <input type="file" name="photo" class="form-control-file" accept="image/*" required>
                    </div>
                    <div class="form-group mb-2">
                        <label class="mb-1">Video (Optional)</label>
                        <input type="file" name="video" class="form-control-file" accept="video/*">
                    </div>
                    <div class="form-group mb-3">
                        <label class="mb-1">Song (Winner Music)</label>
                        <input type="file" name="song" class="form-control-file" accept="audio/*">
                    </div>
                    <button type="submit" name="add_award" class="btn btn-primary btn-block">Save Entry</button>
                </form>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="card p-3">
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Media</th>
                                <th>Details</th>
                                <th>Award</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><img src="images/<?php echo $row['photo']; ?>" class="thumb"></td>
                                <td>
                                    <strong><?php echo $row['name']; ?></strong><br>
                                    <small class="text-muted">
                                        <?php echo ($row['video_url']) ? '<i class="fas fa-video"></i> ' : ''; ?>
                                        <?php echo ($row['song_url']) ? '<i class="fas fa-music"></i> ' : ''; ?>
                                    </small>
                                </td>
                                <td><?php echo $row['award_title']; ?></td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button class="btn btn-outline-info btn-sm edit-btn" 
                                            data-id="<?php echo $row['id']; ?>"
                                            data-name="<?php echo htmlspecialchars($row['name']); ?>"
                                            data-award="<?php echo htmlspecialchars($row['award_title']); ?>"
                                            data-desc="<?php echo htmlspecialchars($row['description']); ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="admin.php?delete=<?php echo $row['id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Delete?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="admin.php" method="POST" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header"><h6>Edit Award</h6></div>
            <div class="modal-body py-2">
                <input type="hidden" name="emp_id" id="edit_id">
                <div class="form-group mb-2"><label class="mb-0">Name</label><input type="text" name="name" id="edit_name" class="form-control form-control-sm" required></div>
                <div class="form-group mb-2"><label class="mb-0">Award</label><input type="text" name="award_title" id="edit_award" class="form-control form-control-sm" required></div>
                <div class="form-group mb-2"><label class="mb-0">Description</label><textarea name="description" id="edit_desc" class="form-control form-control-sm"></textarea></div>
                <div class="row">
                    <div class="col-4"><div class="form-group"><label class="small">Photo</label><input type="file" name="photo" class="form-control-file small"></div></div>
                    <div class="col-4"><div class="form-group"><label class="small">Video</label><input type="file" name="video" class="form-control-file small"></div></div>
                    <div class="col-4"><div class="form-group"><label class="small">Song</label><input type="file" name="song" class="form-control-file small"></div></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm" data-dismiss="modal">Close</button>
                <button type="submit" name="update_award" class="btn btn-primary btn-sm">Update</button>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
$('.edit-btn').click(function() {
    $('#edit_id').val($(this).data('id'));
    $('#edit_name').val($(this).data('name'));
    $('#edit_award').val($(this).data('award'));
    $('#edit_desc').val($(this).data('desc'));
    $('#editModal').modal('show');
});
</script>
</body>
</html>