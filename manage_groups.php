<?php
session_start();
require_once('includes/config.php');
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

// Logic para sa Pag-Add og Group
if (isset($_POST['add'])) {
    $name   = mysqli_real_escape_string($con, $_POST['group-name']);
    $level  = (int)$_POST['group-level'];
    $status = (int)$_POST['status'];

    $sql = "CALL add_group('$name', $level, $status)";
    if (mysqli_query($con, $sql)) {
        $msg = "Group has been installed!";
    } else {
        $msg = "Error: Group Level already exists.";
    }
    mysqli_next_result($con);
}

$res_groups = mysqli_query($con, "CALL find_all('user_groups')");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Groups | Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include('sidebar_template.php'); ?>
       
    <div class="main">
        <div class="top-bar"><strong>Manage User Groups</strong></div>
        
        <div class="row mt-4">
            <div class="col-md-5">
                <div class="card p-4 shadow-sm">
                    <div class="text-center mb-3">
                        <h3>Add new user Group</h3>
                    </div>
                    <?php if(isset($msg)) echo "<div class='alert alert-info'>$msg</div>"; ?>
                    
                    <form method="post" action="" class="clearfix">
                        <div class="form-group mb-3">
                            <label for="name" class="control-label">Group Name</label>
                            <input type="text" class="form-control" name="group-name" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="level" class="control-label">Group Level</label>
                            <input type="number" class="form-control" name="group-level" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="status">Status</label>
                            <select class="form-control" name="status">
                                <option value="1">Active</option>
                                <option value="0">Deactive</option>
                            </select>
                        </div>
                        <div class="form-group clearfix">
                            <button type="submit" name="add" class="btn btn-info text-white">Update</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-7">
                <div class="card p-3 shadow-sm">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Group Name</th>
                                <th>Group Level</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($res_groups)): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['group_name']; ?></td>
                                <td><?php echo $row['group_level']; ?></td>
                                <td>
                                    <span class="badge <?php echo ($row['group_status'] == 1) ? 'bg-success' : 'bg-danger'; ?>">
                                        <?php echo ($row['group_status'] == 1) ? 'Active' : 'Deactive'; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="js/script.js"></script>
</body>
</html>