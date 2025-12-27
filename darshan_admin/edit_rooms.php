<?php
// assume $fetch data already loaded from database
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Room</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap (optional but recommended) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- White Pastel Theme CSS -->
    <style>
        body {
            background: linear-gradient(135deg, #f9fafb, #f1f5f9);
            font-family: 'Poppins', sans-serif;
        }

        main {
            background: #ffffff;
            border-radius: 16px;
            padding: 35px;
            margin-top: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
        }

        h1 {
            color: #334155;
            font-weight: 600;
            margin-bottom: 30px;
        }

        .form-label {
            color: #64748b;
            font-weight: 500;
        }

        .form-control {
            border-radius: 12px;
            padding: 10px 14px;
            border: 1px solid #e5e7eb;
            background-color: #f8fafc;
            transition: 0.3s ease;
        }

        .form-control:focus {
            border-color: #a5b4fc;
            background-color: #ffffff;
            box-shadow: 0 0 0 3px rgba(165, 180, 252, 0.3);
        }

        input[type="file"].form-control {
            padding: 8px;
        }

        img {
            margin-top: 12px;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            padding: 5px;
            background: #ffffff;
        }

        .btn-primary {
            background: linear-gradient(135deg, #c7d2fe, #a5b4fc);
            border: none;
            border-radius: 12px;
            padding: 10px 28px;
            font-weight: 500;
            color: #1e293b;
            transition: 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #a5b4fc, #818cf8);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(129, 140, 248, 0.35);
        }

        .btn-primary:active {
            transform: scale(0.97);
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row justify-content-center">
        <main class="col-md-8 col-lg-6">
            <h1 class="h3">Edit Room</h1>

            <form method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Room Number</label>
                    <input type="text" name="room_num"
                        value="<?php echo $fetch->room_num; ?>"
                        class="form-control"
                        placeholder="Room number">
                </div>

                <div class="mb-3">
                    <label class="form-label">Room Type</label>
                    <input type="text" name="room_type"
                        value="<?php echo $fetch->room_type; ?>"
                        class="form-control"
                        placeholder="Room type">
                </div>

                <div class="mb-3">
                    <label class="form-label">Price Per Night</label>
                    <input type="text" name="room_price_per_night"
                        value="<?php echo $fetch->room_price_per_night; ?>"
                        class="form-control"
                        placeholder="Price">
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <input type="text" name="room_status"
                        value="<?php echo $fetch->room_status; ?>"
                        class="form-control"
                        placeholder="Available / Booked">
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <input type="text" name="room_description"
                        value="<?php echo $fetch->room_description; ?>"
                        class="form-control"
                        placeholder="Room description">
                </div>

                <div class="mb-4">
                    <label class="form-label">Room Image</label>
                    <input type="file" name="room_image" class="form-control">
                    <img src="assets/rooms/<?php echo $fetch->room_image; ?>" width="120">
                </div>

                <button type="submit" name="update" class="btn btn-primary">
                    Update Room
                </button>

            </form>
        </main>
    </div>
</div>

</body>
</html>
