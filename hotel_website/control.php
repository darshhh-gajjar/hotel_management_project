<?php
session_start();
include_once('model.php');

class control extends model {

    function __construct() {
        model::__construct();
        $url = $_SERVER['PATH_INFO'];

        switch($url) {

            // 🏠 Frontend Pages
                 case '/edit_profile':

                if (isset($_REQUEST['edit_cust'])) {
                    $customer_id = $_REQUEST['edit_cust'];

                    $where = array('customer_id' => $customer_id);
                    $res = $this->select_where('customers', $where);

                    $fetch = $res->fetch_object();

                    if (isset($_REQUEST['submit'])) {
                        $customer_id = $_REQUEST['edit_cust'];

                        $arr = array(
                            "full_name" => $_REQUEST['full_name'],
                            "username" => $_REQUEST['username'],
                            "email" => $_REQUEST['email'],
                            "phone" => $_REQUEST['phone'],
                            "gender" => $_REQUEST['gender'],
                            "address" => $_REQUEST['address']
                        );

                        $where = array("customer_id" => $customer_id);

                        $res = $this->update('customers', $arr, $where);

                        if ($res) {
                            echo "<script>
                                alert('Profile Updated Successfully');
                                window.location='profile';
                            </script>";
                                        }
                    }

                    include_once('edit-profile.php');
                    break;




                }


                include_once('edit_profile.php');
                break;

			case '/profile':
                $where=array('customer_id'=>$_SESSION['customer_id']);
                $res = $this->select_where('customers', $where);
                $fetch = $res->fetch_object();
                include_once('profile.php');
                break;




            case '/index':
                include_once('index.php');
                break;

            case '/about':
                include_once('about.php');
                break;

            case '/amenities':
                include_once('amenities.php');
                break;

            // 🏨 Booking Page
            case '/booking':
                if (isset($_POST['Submit'])) {
                    $arrival_date = $_POST['arrival_date'];
                    $departure_date = $_POST['departure_date'];
                    $guest_count = $_POST['guest_count'];
                    $room_count = $_POST['room_count'];
                    $accommodation_type = $_POST['accommodation_type'];
                    $total_cost = $_POST['total_cost'];
                    $primary_guest = $_POST['primary_guest'];
                    $contact_email = $_POST['contact_email'];
                    $contact_phone = $_POST['contact_phone'];

                    $arr = array(
                        "arrival_date" => $arrival_date,
                        "departure_date" => $departure_date,
                        "guest_count" => $guest_count,
                        "room_count" => $room_count,
                        "accommodation_type" => $accommodation_type,
                        "total_cost" => $total_cost,
                        "primary_guest" => $primary_guest,
                        "contact_email" => $contact_email,
                        "contact_phone" => $contact_phone
                    );

                    $run = $this->insert('booking', $arr);

                    if ($run) {
                        echo "<script>alert('Booking Successful!');</script>";
                    } else {
                        echo "<script>alert('Booking Failed! Please try again.');</script>";
                    }
                }
                include_once('booking.php');
                break;



            case '/contact':

                if (isset($_REQUEST['submit'])) {

                    $data = array(
                        "name"    => $_REQUEST['name'],
                        "email"   => $_REQUEST['email'],
                        "subject" => $_REQUEST['subject'],
                        "message" => $_REQUEST['message'],
                        "submitted_at" => date('Y-m-d H:i:s')
                    );

                    $run = $this->insert("contact", $data);

                    echo $run 
                        ? "<script>alert('Message Sent');</script>"
                        : "<script>alert('Error Sending Message');</script>";
                }

                include_once('contact.php');
            break;


            case '/gallery':
                include_once('gallery.php');
                break;

            case '/location':
                include_once('location.php');
                break;

            case '/restaurant':
                include_once('restaurant.php');
                break;

            case '/room-details':
                include_once('room-details.php');
                break;

            case '/events':
                include_once('events.php');
                break;

            case '/rooms':
                $room_arr=$this->select('rooms');
				
				if(isset($_REQUEST['submit']))
				{
					$room_id=$_REQUEST['room_id'];
					$where=array('room_id'=>$room_id);
					$res=$this->select_where('rooms',$where);
					while($fetch=$res->fetch_object())           // fetch all data which query generate
					{
						$room_arr[]=$fetch;
					}
				}
				else
				{
					$room_arr=$this->select('rooms');
				}
                include_once('rooms.php');
                break;

            // SIGNUP (LOGIN PAGE)
            case "/signup":

                if (isset($_POST["submit"])) {

                    $email = $_POST["email"];
                    $password = md5($_POST["password"]);

                    $where = array(
                        "email" => $email,
                        "password" => $password
                    );

                    $run = $this->select_where("customers", $where);
                    $chk = $run->num_rows;

                    if ($chk == 1) {
                        $fetch = $run->fetch_object();

                     
                        $_SESSION['username'] = $fetch->full_name;
                        $_SESSION['customer_id'] = $fetch->customer_id;

                        echo "<script>
                            alert('Login Success');
                            window.location='index';
                        </script>";
                    } else {
                        echo "<script>alert('Login Failed');</script>";
                    }
                }

                include_once("signup.php");
            break;


            case '/cust_logout':
                unset($_SESSION['username']);
                unset($_SESSION['customer_id']);
                echo "<script>
                    alert('Logout Success');
                    window.location='index';
                </script>";
            break;


            // REGISTER (DATABASE INSERT)
            case "/register":

                if (isset($_POST["submit"])) {

                    $arr = array(
                        "full_name" => $_POST["full_name"],
                        "username"  => $_POST["username"],
                        "email"     => $_POST["email"],
                        "phone"     => $_POST["phone"],
                        "gender"    => $_POST["gender"],
                        "address"   => $_POST["address"],
                        "password"  => md5($_POST["password"])
                    );

                    $run = $this->insert("customers", $arr);

                    // FIXED: insert() does NOT return num_rows
                    if ($run) {
                        echo "<script>
                            alert('Register Successful! Please login.');
                            window.location='signup';
                        </script>";
                    } else {
                        echo "<script>alert('Register Failed');</script>";
                    }
                }

                include_once("register.php");
            break;
        }
    }
}

$obj = new control;
?>
