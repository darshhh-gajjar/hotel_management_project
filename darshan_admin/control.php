<?php

include_once('../hotel_website/model.php');
session_start();

class control extends model {

    function __construct() {

        parent::__construct();  

        // Default route
        $url = isset($_SERVER['PATH_INFO']) ? $_SERVER['PATH_INFO'] : '/dashboard';

        switch($url) {

            // -------------------------
            // DASHBOARD
            // -------------------------
            case '/dashboard':
                include_once('dashboard.php');
                break;

            // -------------------------
            // LOGIN PAGE
            // -------------------------
            case '/index':

                if (isset($_POST["submit"])) {

                    $email = $_POST["aemail"];
                    $password = md5($_POST["apassword"]);

                    $where = array(
                        "aemail" => $email,
                        "apassword" => $password
                    );

                    $run = $this->select_where("admin_login", $where);

                    if ($run->num_rows == 1) {

                        // CREATE LOGIN SESSION
                        $_SESSION["admin_login"] = $email;

                        echo "<script>alert('Login Successful'); window.location='dashboard';</script>";
                    } 
                    else {
                        echo "<script>alert('Invalid Email or Password');</script>";
                    }
                }

                include_once('index.php');
                break;

            // -------------------------
            // LOGOUT
            // -------------------------
            case '/logout':

                session_destroy();
                echo "<script>window.location='index';</script>";
                break;


            // -------------------------
            // ROOMS
            // -------------------------
            

              case '/edit_rooms':
				if(isset($_REQUEST['edit_room']))
				{
					$room_id=$_REQUEST['edit_room'];
					$where=array('room_id'=>$room_id);
					$res=$this->select_where('rooms',$where);
					$fetch=$res->fetch_object();  
					
					$old_image=$fetch->room_image;

					if(isset($_POST['update']))
					{
						
						$room_num=$_POST['room_num'];
					    $room_type=$_POST['room_type'];
						$room_price_per_night=$_POST['room_price_per_night'];
                        $room_status=$_POST['room_status'];
                        $room_description=$_POST['room_description'];
						if($_FILES['room_image']['size']>0)
						{
							$room_image=$_FILES['room_image']['name'];
							$path="assets/rooms/".$room_image;  // path where we upload img
							$dup_file1=$_FILES['room_image']['tmp_name']; // get duplicate file
							move_uploaded_file($dup_file1,$path); // move dupl image in path
							
							$arr=array("room_num"=>$room_num,"room_type"=>$room_type,"room_status"=>$room_status,"room_price_per_night"=>$room_price_per_night,"room_image"=>$room_image,"room_description"=>$room_description);
						
							$res=$this->update('rooms',$arr,$where);	
							if($res)
							{
								unlink('assets/rooms/'.$old_image);
								echo "<script>
									alert('Update Success');
									window.location='manage_rooms';
									</script>";
							}
						}
						else
						{
							$arr=array("room_num"=>$room_num,"room_type"=>$room_type,"room_status"=>$room_status,"room_price_per_night"=>$room_price_per_night,"room_description"=>$room_description);
							$res=$this->update('rooms',$arr,$where);	
							if($res)
							{
								echo "<script>
									alert('Update Success');
									window.location='manage_rooms';
									</script>";
							}
						}
						
						
						
					
					}
							
				}
				include_once('edit_rooms.php');
			break;




              case '/delete';
                   if(isset($_REQUEST['del_room']))
				{
					$room_id=$_REQUEST['del_room'];
					$where=array("room_id"=>$room_id);
					
					//get delete image after delete
					$res=$this->select_where('rooms',$where);
					$fetch=$res->fetch_object();
					$room_image=$fetch->room_image;
					
					$res=$this->delete('rooms',$where);
					if($res){
						
						unlink('assets/rooms/'.$room_image);
						echo "<script>
						alert('room Delete Success');
						window.location='manage_rooms';
						</script>";
					}
				}
                    break;
           
                    case '/status':
                        	if(isset($_REQUEST['room_status']))
				{
					$room_id=$_REQUEST['room_status'];
					$where=array("room_id"=>$room_id);
					$res=$this->select_where('rooms',$where);
					$fetch=$res->fetch_object();
					
					if($fetch->room_status=="Avilable")
					{
						$arr=array("room_status"=>"Booked");
						$res=$this->update('rooms',$arr,$where);	
						if($res)
						{
							echo "<script>
								alert('Status changed to booked Success');
								window.location='manage_rooms';
								</script>";
						}
					}
					else
					{
						$arr=array("room_status"=>"Avilable");
						$res=$this->update('rooms',$arr,$where);	
						if($res)
						{
							echo "<script>
								alert('Status Changed to available Success');
								window.location='manage_rooms';
								</script>";
						}
					}
					

                    



				}
                    break;



            case '/add_room':
                if(isset($_REQUEST['submit']))
				{
					
					$room_num=$_REQUEST['room_num'];
                    $room_type=$_REQUEST['room_type'];
                    $room_price_per_night=$_REQUEST['room_price_per_night'];
                    $room_status=$_REQUEST['room_status'];
					$room_description=$_REQUEST['room_description'];
                    $room_image=$_FILES['room_image']['name'];
					if($_FILES['room_image']['size']>0)
					{
						$path="assets/rooms/".$room_image;  // path where we upload img
						$dup_file1=$_FILES['room_image']['tmp_name']; // get duplicate file
						move_uploaded_file($dup_file1,$path); // move dupl image in path
					}


					$arr = array(
                       "room_num" => $room_num,
                       "room_type" => $room_type,
                       "room_price_per_night" => $room_price_per_night,
                       "room_status" => $room_status,
                       "room_description" => $room_description,
                       "room_image" => $room_image
                   );


					$run=$this->insert('rooms',$arr);
					if($run)
					{
						echo "Room Inserted Success";
					}
					else
					{
						echo "Not Success";
					}	
					
				}
                include_once('add_room.php');   
                break;

            case '/manage_rooms':
                $room_arr = $this->select('rooms');
                include_once('manage_rooms.php');
                break;

            // -------------------------
            // ORDERS
            // -------------------------
            case '/manage_orders':

                include_once('manage_orders.php');
                break;

            // -------------------------
            // CUSTOMERS
            // -------------------------
            case '/manage_customers':

                $cust_arr = $this->select('customers');
                include_once('manage_customers.php');
                break;

            // -------------------------
            // BOOKINGS
            // -------------------------
            case '/manage_bookings':

                $bk_arr = $this->select('booking');
                include_once('manage_bookings.php');
                break;

            // -------------------------
            // CONTACT
            // -------------------------
            case '/contact':
                $con_arr = $this->select('contact');
                include_once('contact.php');
                break;

        }
    }
}

$obj=new control;
?>
