
<nav id="sidebar" class="mx-lt-5 bg-dark">
    <!-- Sidebar content -->
</nav>
<style>
	/* Add some space above the sidebar */
	#sidebar {
		background: linear-gradient(135deg, #4e5b6e, #34495e) !important; /* Darker gradient */
		padding-top: 20px; /* Adds space above */
		margin-top: 65px;
		border-radius: 8px;
	}

	/* Styling the sidebar */
	#sidebar {
		width: 250px;
		position: fixed;
		top: 0;
		left: 0;
		bottom: 0;
		background-color: #2c3e50;
		color: #ecf0f1;
		box-shadow: 2px 0px 8px rgba(0, 0, 0, 0.4);
		transition: all 0.3s ease;
	}

	/* Sidebar list styling */
	.sidebar-list {
		list-style: none;
		padding: 0;
	}

	/* Navigation items */
	.sidebar-list a {
		display: flex;
		align-items: center;
		padding: 14px 25px;
		text-decoration: none;
		color: #000; /* Light color */
		font-size: 16px;
		transition: background-color 0.3s ease, padding-left 0.3s ease;
		border-bottom: 1px solid #34495e;
	}

	/* Hover effect for the items */
	.sidebar-list a:hover {
		background-color: #1abc9c; /* Lighter hover color */
		padding-left: 35px; /* Sliding effect */
	}

	/* Active state styling */
	.sidebar-list a.active {
		background-color: #3498db; /* Bright blue active color */
		font-weight: bold;
	}

	/* Icon field styling */
	.icon-field {
		margin-right: 15px; /* Add space between icon and text */
	}

	/* For the icons */
	.fa {
		font-size: 18px;
		color: #ecf0f1; /* Icon color */
		transition: color 0.3s ease;
	}

	/* Hover effect on icons */
	.sidebar-list a:hover .fa {
		color: #fff; /* Change icon color on hover */
	}

	/* Responsive sidebar: collapse the sidebar on smaller screens */
	@media (max-width: 768px) {
		#sidebar {
			width: 200px;
			font-size: 14px;
		}
		.sidebar-list a {
			padding: 12px 20px;
		}
	}
</style>

<nav id="sidebar" class="mx-lt-5 bg-dark">
	<div class="sidebar-list">
		<a href="index.php?page=home" class="nav-item nav-home"><span class="icon-field"><i class="fa fa-home"></i></span> Home</a>
		<a href="index.php?page=categories" class="nav-item nav-categories"><span class="icon-field"><i class="fa fa-tags"></i></span>Category/Tags</a>
		<a href="index.php?page=topics" class="nav-item nav-topics"><span class="icon-field"><i class="fa fa-comment"></i></span> Discussion</a>
		<a href="index.php?page=trending" class="nav-item nav-trending"><span class="icon-field"><i class="fa fa-bolt"></i></span>  Trending </a>
		<?php if ($_SESSION['login_type'] == 1): ?>
			<a href="index.php?page=users" class="nav-item nav-users"><span class="icon-field"><i class="fa fa-users"></i></span>Users</a>
		
			<a href="index.php?page=view_report" class="nav-item nav-users"><span class="icon-field"><i class="fa fa-flag"></i></span> Report</a>
		<?php endif; ?>
	</div>
</nav>
