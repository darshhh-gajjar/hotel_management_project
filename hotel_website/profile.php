<?php
session_start();
include_once('header.php');
include_once('model.php');


// if(!isset($_SESSION['customer_id']))
// {
//     header("location:signup");
//     exit;
// }

$customer_id = $_SESSION['customer_id'];

$obj = new model();
$where = array("customer_id" => $customer_id);
$res = $obj->select_where('customers', $where);

if($res->num_rows == 1)
{
    $fetch = $res->fetch_object();
}
else
{
    echo "<script>alert('Profile not found');</script>";
    exit;
}
?>


<style>
    body {
        background: #f4f8f3;
        font-family: "Poppins", sans-serif;
    }

    .profile-card {
        background: #ffffff;
        border-radius: 18px;
        padding: 35px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    }

    .profile-header {
        text-align: center;
        margin-bottom: 25px;
    }

    .profile-avatar {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        background: #e8f5e9;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        font-weight: 700;
        color: #2e7d32;
        margin: auto;
        margin-bottom: 15px;
    }

    .profile-name {
        font-weight: 700;
        color: #2e7d32;
    }

    .profile-info {
        margin-top: 25px;
    }

    .info-item {
        display: flex;
        align-items: center;
        background: #f9fff8;
        padding: 12px 15px;
        border-radius: 12px;
        margin-bottom: 12px;
        border-left: 5px solid #4caf50;
    }

    .info-label {
        font-weight: 600;
        width: 90px;
        color: #2e7d32;
    }

    .info-value {
        color: #444;
    }

    .edit-btn {
        margin-top: 25px;
        text-align: center;
    }

    .btn-plant {
        background: #2e7d32;
        color: #fff;
        padding: 12px 30px;
        border-radius: 30px;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-plant:hover {
        background: #1b5e20;
        color: #fff;
    }
</style>

<!-- Breadcrumb -->
<div class="breadcrumb-option">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="breadcrumb__text">
                    <h2>My Profile</h2>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="breadcrumb__links">
                    <a href="index">Home</a>
                    <span>Profile</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Profile Section -->
<section class="spad">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="profile-card">

                    <!-- Avatar + Name -->
                    <div class="profile-header">
                        <div class="profile-avatar">
                            <?php echo strtoupper(substr($fetch->full_name,0,1)); ?>
                        </div>
                        <h3 class="profile-name"><?php echo $fetch->username; ?></h3>
                        <!-- <small class="text-muted">Name></small> -->
                    </div>

                    <!-- Info -->
                    <div class="profile-info">
                        <div class="info-item">
                            <div class="info-label">Email</div>
                            <div class="info-value"><?php echo $fetch->email; ?></div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Phone</div>
                            <div class="info-value"><?php echo $fetch->phone; ?></div>
                        </div>

                         <div class="col-lg-12 m-2">
								gender : <?php echo $fetch->gender; ?>
                                </div>

                        <div class="info-item">
                            <div class="info-label">Address</div>
                            <div class="info-value"><?php echo $fetch->address; ?></div>
                        </div>
                    </div>

                    <!-- Edit Button -->
                    <div class="edit-btn">
                        <a href="edit_profile?edit_cust=<?php echo $fetch->customer_id; ?>" class="btn btn-plant">
                            Edit Profile
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

