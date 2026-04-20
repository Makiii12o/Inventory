<?php
session_start();
require_once('includes/config.php');
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

if (isset($_POST['add_user'])) {
    $name     = mysqli_real_escape_string($con, $_POST['full-name']);
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = hash('sha256', $_POST['password']); 
    $level    = (int)$_POST['level'];
    $status   = 1; 

    // CALL Stored Procedure
    $sql = "CALL add_user('$name', '$username', '$password', $level, $status, '', '', '', '1')";
    
    if (mysqli_query($con, $sql)) {
        $msg = "User created successfully!";
    } else {
        $msg = "Error: " . mysqli_error($con);
    }
    while(mysqli_more_results($con) && mysqli_next_result($con)); 
}

// 1. Fetch Groups para sa Dropdown (Siguroha nga dili kini Stored Proc para dali ra i-loop)
$res_groups = mysqli_query($con, "SELECT group_name, group_level FROM user_groups WHERE group_status='1'");
$groups_list = mysqli_fetch_all($res_groups, MYSQLI_ASSOC);
while(mysqli_more_results($con) && mysqli_next_result($con)); 

// 2. Fetch Users via Stored Procedure
$res_users = mysqli_query($con, "CALL find_all_user()");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users | Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include('sidebar_template.php'); ?>

    <div class="main">
        <div class="top-bar p-3 bg-light border-bottom"><strong>User Management</strong></div>

        <div class="container-fluid mt-4">
            <div class="row">
                <div class="col-md-4">
                    <div class="card p-4 shadow-sm border-0">
                        <div class="mb-3">
                            <i class="fa fa-user-plus text-danger"></i> <strong>Add New User</strong>
                        </div>
                        <?php if(isset($msg)) echo "<div class='alert alert-info'>$msg</div>"; ?>
                        
                        <form method="post" action="">
                            <div class="mb-2">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" name="full-name" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" name="username" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">User Role</label>
                                <select class="form-select" name="level">
                                    <?php foreach($groups_list as $g): ?>
                                        <option value="<?php echo $g['group_level']; ?>"><?php echo $g['group_name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <button type="submit" name="add_user" class="btn btn-danger w-100">Create Account</button>
                        </form>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card p-3 shadow-sm border-0">
                        <table class="table table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Username</th>
                                    <th>Role</th>
                                    <th class="text-center">Status</th>
                                    <th>Last Login</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($res_users): ?>
                                    <?php while($user = mysqli_fetch_assoc($res_users)): ?>
                                    <tr>
                                        <td><?php echo $user['name']; ?></td>
                                        <td><?php echo $user['username']; ?></td>
                                        <td><span class="text-muted"><?php echo $user['group_name']; ?></span></td>
                                        <td class="text-center">
                                            <span class="badge <?php echo ($user['status'] == 1) ? 'bg-success' : 'bg-danger'; ?>">
                                                <?php echo ($user['status'] == 1) ? 'Active' : 'Deactive'; ?>
                                            </span>
                                        </td>
                                        <td><small><?php echo $user['last_login'] ? $user['last_login'] : 'Never'; ?></small></td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>