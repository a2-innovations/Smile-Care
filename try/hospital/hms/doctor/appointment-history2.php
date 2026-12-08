<?php 
session_start();
error_reporting(0);
include('include/config.php');

if(strlen($_SESSION['id']) == 0) {
    header('location:logout.php');
} else {

    if(isset($_GET['action'], $_GET['id']) && in_array($_GET['action'], array('cancel', 'approve'), true)) {
        $appointmentId = filter_var($_GET['id'], FILTER_VALIDATE_INT);
        $doctorId = (int) $_SESSION['id'];
        $newStatus = $_GET['action'] === 'approve' ? 2 : 0;
        $allowedStatuses = $_GET['action'] === 'approve' ? 'doctorStatus = 1' : 'doctorStatus IN (1, 2)';

        if($appointmentId && $doctorId > 0) {
            $statement = mysqli_prepare($con, "UPDATE appointment SET doctorStatus = ? WHERE id = ? AND doctorId = ? AND userStatus = 1 AND $allowedStatuses");
            if($statement) {
                mysqli_stmt_bind_param($statement, 'iii', $newStatus, $appointmentId, $doctorId);
                $updated = mysqli_stmt_execute($statement) && mysqli_stmt_affected_rows($statement) === 1;
                mysqli_stmt_close($statement);
                $_SESSION['msg'] = $updated
                    ? ($_GET['action'] === 'approve' ? "Appointment approved." : "Appointment canceled.")
                    : "Appointment was not changed. It may already have been updated.";
            } else {
                $_SESSION['msg'] = "Unable to update the appointment. Please try again.";
            }
        } else {
            $_SESSION['msg'] = "Invalid appointment.";
        }

        header('Location: appointment-history2.php');
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Doctor | Appointment History</title>
        
        <link href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
        <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
        <link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">
        <link href="vendor/animate.css/animate.min.css" rel="stylesheet" media="screen">
        <link href="vendor/perfect-scrollbar/perfect-scrollbar.min.css" rel="stylesheet" media="screen">
        <link href="vendor/switchery/switchery.min.css" rel="stylesheet" media="screen">
        <link href="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet" media="screen">
        <link href="vendor/select2/select2.min.css" rel="stylesheet" media="screen">
        <link href="vendor/bootstrap-datepicker/bootstrap-datepicker3.standalone.min.css" rel="stylesheet" media="screen">
        <link href="vendor/bootstrap-timepicker/bootstrap-timepicker.min.css" rel="stylesheet" media="screen">
        <link rel="stylesheet" href="assets/css/styles.css">
        <link rel="stylesheet" href="assets/css/plugins.css">
        <link rel="stylesheet" href="assets/css/themes/theme-1.css" id="skin_color" />
        <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=DM+Serif+Display&display=swap" rel="stylesheet">
        <link href="assets/css/portal-interface.css?v=20261206-2" rel="stylesheet">
    </head>
    <body>
        <div id="app">        
<?php include('include/sidebar.php');?>
            <div class="app-content">
                <?php include('include/header.php');?>
                <div class="main-content" >
                    <div class="wrap-content container" id="container">
                        <section id="page-title">
                            <div class="row">
                                <div class="col-sm-8">
                                    <p class="portal-eyebrow">Clinical workspace</p>
                                    <h1 class="mainTitle">Appointment History</h1>
                                    <p class="portal-subtitle">Review appointment requests and their latest status.</p>
                                </div>
                                <div class="col-sm-4 portal-main-action">
                                    <a class="portal-main-link" href="../../main.php"><i class="ti-arrow-left"></i> Go to Main</a>
                                </div>
                            </div>
                        </section>
                        <div class="container-fluid container-fullw bg-white">
                            <div class="row">
                                <div class="col-md-12">
                                    <p class="appointment-feedback"><?php echo htmlentities($_SESSION['msg']);?>
                                    <?php echo htmlentities($_SESSION['msg']="");?></p>    
                                    <table class="table table-hover" id="sample-table-1">
                                        <thead>
                                            <tr>
                                                <th class="center">#</th>
                                                <th class="hidden-xs">Patient  Name</th>
                                                <th>Specialization</th>
                                                <th>Consultancy Fee</th>
                                                <th>Appointment Date / Time </th>
                                                <th>Appointment Creation Date  </th>
                                                <th>Current Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
<?php
$sql = mysqli_query($con, "SELECT users.fullName as fname, appointment.* FROM appointment JOIN users ON users.id=appointment.userId WHERE appointment.doctorId='".$_SESSION['id']."'");
$cnt = 1;
while($row = mysqli_fetch_array($sql)) {
?>
                                            <tr>
                                                <td class="center"><?php echo $cnt;?>.</td>
                                                <td class="hidden-xs"><?php echo $row['fname'];?></td>
                                                <td><?php echo $row['doctorSpecialization'];?></td>
                                                <td><?php echo $row['consultancyFees'];?></td>
                                                <td><?php echo $row['appointmentDate'];?> / <?php echo $row['appointmentTime'];?></td>
                                                <td><?php echo $row['postingDate'];?></td>
                                                <td>
<?php
if($row['userStatus'] == 0 && $row['doctorStatus'] == 1) {
    echo '<span class="appointment-status status-canceled">Canceled by patient</span>';
} elseif($row['userStatus'] == 1 && $row['doctorStatus'] == 0) {
    echo '<span class="appointment-status status-canceled">Canceled by you</span>';
} elseif($row['userStatus'] == 1 && $row['doctorStatus'] == 2) {
    echo '<span class="appointment-status status-approved">Approved</span>';
} elseif($row['userStatus'] == 1 && $row['doctorStatus'] == 1) {
    echo '<span class="appointment-status status-pending">Pending</span>';
} else {
    echo '<span class="appointment-status status-canceled">Canceled</span>';
}
?>
                                                </td>
                                                <td>
<?php if($row['userStatus'] == 1 && $row['doctorStatus'] == 1) { ?>
                                                    <a class="appointment-action action-approve" href="?action=approve&amp;id=<?php echo (int) $row['id']; ?>">Approve</a>
                                                    <a class="appointment-action action-cancel" href="?action=cancel&amp;id=<?php echo (int) $row['id']; ?>" onclick="return confirm('Cancel this appointment?')">Cancel</a>
<?php } elseif($row['userStatus'] == 1 && $row['doctorStatus'] == 2) { ?>
                                                    <a class="appointment-action action-cancel" href="?action=cancel&amp;id=<?php echo (int) $row['id']; ?>" onclick="return confirm('Cancel this approved appointment?')">Cancel appointment</a>
<?php } else { ?>
                                                    <span class="appointment-action-disabled">No actions available</span>
<?php } ?>
                                                </td>

                                                
                                               
                                            </tr>
<?php 
    $cnt = $cnt + 1;
}
?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
<?php include('include/footer.php');?>
<?php include('include/setting.php');?>
        </div>
        <script src="vendor/jquery/jquery.min.js"></script>
        <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
        <script src="vendor/modernizr/modernizr.js"></script>
        <script src="vendor/jquery-cookie/jquery.cookie.js"></script>
        <script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
        <script src="vendor/switchery/switchery.min.js"></script>
        <script src="vendor/maskedinput/jquery.maskedinput.min.js"></script>
        <script src="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script>
        <script src="vendor/autosize/autosize.min.js"></script>
        <script src="vendor/selectFx/classie.js"></script>
        <script src="vendor/selectFx/selectFx.js"></script>
        <script src="vendor/select2/select2.min.js"></script>
        <script src="vendor/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
        <script src="vendor/bootstrap-timepicker/bootstrap-timepicker.min.js"></script>
        <script src="assets/js/main.js"></script>
        <script src="assets/js/form-elements.js"></script>
        <script>
            jQuery(document).ready(function() {
                Main.init();
                FormElements.init();
            });
        </script>
    </body>
</html>
<?php } ?>
