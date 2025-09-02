<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compact Navbar</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        /* Compact Navbar Styling */
        .navbar {
            padding: 0.25rem 0.15rem;
        }

        .navbar .navbar-brand {
            font-size: 1.25rem;
            font-weight: bold;
            color: white;
        }

        .navbar .navbar-nav .nav-item .nav-link {
            color: white;
            padding: 6px 12px;
            transition: background-color 0.3s ease;
        }

        .navbar .navbar-nav .nav-item .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        /* Compact Search Bar Styling */
        #manage-search {
            display: flex;
            align-items: center;
            position: relative;
            max-width: 500px;
            width: 100%;
            background-color: white;
            border-radius: 30px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        #manage-search input {
            width: 100%;
            text-align: center;
            padding: 8px 35px 8px 12px;
            border: none;
            border-radius: 30px;
            font-size: 0.9rem;
            outline: none;
        }

        #manage-search input:focus {
            border-color: #66afe9;
            box-shadow: 0 0 8px rgba(102, 175, 233, 0.6);
        }

        #manage-search button {
            position: absolute;
            left: 10px;
            color: #007bff;
            font-size: 1rem;
            background: transparent;
            border: none;
            cursor: pointer;
        }

        #manage-search button:hover {
            color: #0056b3;
        }

        .dropdown-menu {
            display: none;
            border-radius: 8px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
            min-width: 150px;
            background-color: white;
            position: absolute;
            right: 0;
            margin-top: 0.5rem;
            z-index: 100;
        }

        .dropdown-menu .dropdown-item {
            color: #333;
            padding: 8px 12px;
        }

        .dropdown-menu .dropdown-item:hover {
            background-color: #f1f1f1;
        }

        .logo {
            margin: auto;
            font-size: 16px;
            background: white;
            padding: 5px 9px;
            border-radius: 50%;
            color: #000000b3;
        }

        @media (max-width: 767px) {
            .navbar .navbar-brand {
                font-size: 1rem;
            }

            #manage-search {
                max-width: 200px;
            }

            #manage-search input {
                padding: 8px 25px 8px 8px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar Section -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top bg-primary">
        <div class="container-fluid">
            <div class="flex justify-between items-center w-full py-2 px-4 bg-blue-600 shadow-md rounded-lg">
                <!-- Logo Section -->
                <div class="flex items-center space-x-2 text-white text-lg font-bold">
                    <i class="fa fa-bolt text-yellow-400"></i>
                    <large>FAST | CONNECT</large>
                </div>

                <!-- Search Form -->
                <div id="manage-search" class="relative w-1/3 flex items-center justify-center">
                    <form class="flex items-center w-full">
                        <input type="text" placeholder="Search here" id="find" class="w-full rounded-full py-2 px-4" value="<?php echo isset($_GET['keyword']) ? $_GET['keyword'] : ''; ?>">
                        <button type="submit" class="absolute left-3 text-blue-500">
                            <i class="fa fa-search"></i>
                        </button>
                    </form>
                </div>

                <!-- User Account Section -->
                <div class="text-white text-end">
                    <div class="dropdown relative">
                        <a href="#" class="text-white font-medium flex items-center space-x-2" id="account_settings" aria-haspopup="true" aria-expanded="false">
                            <span><?php echo isset($_SESSION['login_name']) ? $_SESSION['login_name'] : 'Guest'; ?></span>
                            <i class="fa fa-caret-down"></i>
                        </a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item flex items-center space-x-2 p-2 text-gray-700 hover:bg-blue-500 hover:text-white" href="javascript:void(0)" id="manage_my_account">
                                <i class="fa fa-cog"></i> <span style="text-align: left; font-size:15px;">Manage Account</span>
                                
                            </a>
                            <a class="dropdown-item flex items-center space-x-2 p-2 text-gray-700 hover:bg-blue-500 hover:text-white" href="ajax.php?action=logout">
                                <i class="fa fa-power-off"></i> <span>Logout</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Script for Search and Dropdown -->
    <script>
        // Toggle Dropdown Menu
        document.getElementById('account_settings').addEventListener('click', function() {
            const dropdownMenu = document.querySelector('.dropdown-menu');
            dropdownMenu.style.display = dropdownMenu.style.display === 'block' ? 'none' : 'block';
        });

        // Handle clicking "Manage Account"


        $('#manage_my_account').click(function(){
            uni_modal("Manage Account","manage_user.php?id=<?php echo $_SESSION['login_id'] ?>&mtype=own")
        })


        // Handle search submission
        document.getElementById('find').addEventListener('keypress', function(e) {
            if (e.which == 13) {
                e.preventDefault();
                location.href = "index.php?page=search&keyword=" + document.getElementById('find').value;
            }
        });
    </script>
</body>
</html>
