<?php 
include('db_connect.php');
if(isset($_GET['id'])){
$user = $conn->query("SELECT * FROM users where id =".$_GET['id']);
foreach($user->fetch_array() as $k =>$v){
	$meta[$k] = $v;
}
}
?>
<?php 
session_start();
include('db_connect.php');
?>
<!-- User management code -->
	<div class="container-fluid">
	<div id="msg"></div>
	
	<form action="" id="manage-user">	
		<input type="hidden" name="id" value="<?php echo isset($meta['id']) ? $meta['id']: '' ?>">
		<div class="form-group">
			<label for="name">Name</label>
			<input type="text" name="name" id="name" class="form-control" value="<?php echo isset($meta['name']) ? $meta['name']: '' ?>" required>
		</div>
		<div class="form-group">
			<label for="username">Username</label>
			<input type="text" name="username" id="username" class="form-control" value="<?php echo isset($meta['username']) ? $meta['username']: '' ?>" required  autocomplete="off">
		</div>
		<div class="form-group">
			<label for="password">Password</label>
			<input type="password" name="password" id="password" class="form-control" value="" autocomplete="off">
			<?php if(isset($meta['id'])): ?>
			<small><i>Leave this blank if you dont want to change the password.</i></small>
		<?php endif; ?>
		</div>
		<?php if(isset($meta['type']) && $meta['type'] == 3): ?>
			<input type="hidden" name="type" value="3">
		<?php else: ?>
		<?php if(!isset($_GET['mtype'])): ?>
		<div class="form-group">
			<label for="type">User Type</label>
			<select name="type" id="type" class="custom-select">
				<option value="2" <?php echo isset($meta['type']) && $meta['type'] == 2 ? 'selected': '' ?>>Staff</option>
				<option value="1" <?php echo isset($meta['type']) && $meta['type'] == 1 ? 'selected': '' ?>>Admin</option>
			</select>
		</div>
		<?php endif; ?>
		<?php endif; ?>

	</form>
</div>
<script>
	
	$('#manage-user').submit(function(e){
    e.preventDefault();  // Prevent the default form submission
    start_load();  // Assuming start_load() starts a loading animation

    // Log the form data that will be submitted
    const formData = $(this).serialize();
    console.log("Form Data being submitted:", formData);  // Log the serialized data

    $.ajax({
        url: 'ajax.php?action=save_user',  // URL of the server-side script to handle the request
        method: 'POST',  // HTTP method
        data: formData,  // The serialized form data
        success: function(resp){
            console.log("Server Response:", resp);  // Log the response from the server

            if(resp == 1){
                // If the response indicates success
                alert_toast("Data successfully saved", 'success');
                console.log("Data saved successfully");

                // Reload the page after 1.5 seconds
                setTimeout(function(){
                    location.reload();
                }, 1500);
            } else {
                // If the response indicates failure (e.g., username already exists)
                $('#msg').html('<div class="alert alert-danger">Username already exist</div>');
                console.log("Username already exists");
                end_load();  // Assuming end_load() ends the loading animation
            }
        },
        error: function(xhr, status, error) {
            // Log the error if the request fails
            console.error("AJAX Request failed:", status, error);
            $('#msg').html('<div class="alert alert-danger">An error occurred while processing the request.</div>');
            end_load();
        }
    });
});


</script>