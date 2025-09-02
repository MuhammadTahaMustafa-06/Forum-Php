<?php
session_start();
ini_set('display_errors', 1);
Class Action {
	private $db;

	public function __construct() {
		ob_start();
   	include 'db_connect.php';
    
    $this->db = $conn;
	}
	function __destruct() {
	    $this->db->close();
	    ob_end_flush();
	}

	function login(){
			extract($_POST);		
			$qry = $this->db->query("SELECT * FROM users where username = '".$username."' and password = '".md5($password)."' ");
			if($qry->num_rows > 0){
				foreach ($qry->fetch_array() as $key => $value) {
					if($key != 'passwors' && !is_numeric($key))
						$_SESSION['login_'.$key] = $value;
				}
					return 1;
			}else{
				return 3;
			}
	}
	function logout(){
		session_destroy();
		foreach ($_SESSION as $key => $value) {
			unset($_SESSION[$key]);
		}
		header("location:login.php");
	}
	function logout2(){
		session_destroy();
		foreach ($_SESSION as $key => $value) {
			unset($_SESSION[$key]);
		}
		header("location:../index.php");
	}
	function save_user(){
		extract($_POST);
		$data = " name = '$name' ";
		$data .= ", username = '$username' ";
		if(!empty($password))
			$data .= ", password = '".md5($password)."' ";
		$data .= ", type = '" . (!empty($type) ? $type : '2') . "' ";
	
		// Path to the log file
		$log_file = 'query_log.txt';
	
		// Check for existing username
		$chk_query = "SELECT * FROM users WHERE username = '$username' AND id != '$id'";
		file_put_contents($log_file, "Checking duplicate: $chk_query\n", FILE_APPEND); // Log the query
		$chk = $this->db->query($chk_query)->num_rows;
	
		if($chk > 0){
			return 2;
			exit;
		}
	
		// Insert or update user
		if(empty($id)){
			$save_query = "INSERT INTO users SET $data";
			file_put_contents($log_file, "Insert query: $save_query\n", FILE_APPEND); // Log the query
			$save = $this->db->query($save_query);
		}else{
			$save_query = "UPDATE users SET $data WHERE id = $id";
			file_put_contents($log_file, "Update query: $save_query\n", FILE_APPEND); // Log the query
			$save = $this->db->query($save_query);
		}
	
		if($save){
			return 1;
		}
	}
	
	function delete_user(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM users where id = ".$id);
		if($delete)
			return 1;
	}
	function signup(){
		extract($_POST);
		$data = " name = '".$firstname.' '.$lastname."' ";
		$data .= ", username = '$email' ";
		$data .= ", password = '".md5($password)."' ";
		$chk = $this->db->query("SELECT * FROM users where username = '$email' ")->num_rows;
		if($chk > 0){
			return 2;
			exit;
		}
			$save = $this->db->query("INSERT INTO users set ".$data);
		if($save){
			$uid = $this->db->insert_id;
			$data = '';
			foreach($_POST as $k => $v){
				if($k =='password')
					continue;
				if(empty($data) && !is_numeric($k) )
					$data = " $k = '$v' ";
				else
					$data .= ", $k = '$v' ";
			}
			if($_FILES['img']['tmp_name'] != ''){
							$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
							$move = move_uploaded_file($_FILES['img']['tmp_name'],'assets/uploads/'. $fname);
							$data .= ", avatar = '$fname' ";

			}
			$save_alumni = $this->db->query("INSERT INTO alumnus_bio set $data ");
			if($data){
				$aid = $this->db->insert_id;
				$this->db->query("UPDATE users set alumnus_id = $aid where id = $uid ");
				$login = $this->login2();
				if($login)
				return 1;
			}
		}
	}
	function update_account(){
		extract($_POST);
		$data = " name = '".$firstname.' '.$lastname."' ";
		$data .= ", username = '$email' ";
		if(!empty($password))
		$data .= ", password = '".md5($password)."' ";
		$chk = $this->db->query("SELECT * FROM users where username = '$email' and id != '{$_SESSION['login_id']}' ")->num_rows;
		if($chk > 0){
			return 2;
			exit;
		}
			$save = $this->db->query("UPDATE users set $data where id = '{$_SESSION['login_id']}' ");
		if($save){
			$data = '';
			foreach($_POST as $k => $v){
				if($k =='password')
					continue;
				if(empty($data) && !is_numeric($k) )
					$data = " $k = '$v' ";
				else
					$data .= ", $k = '$v' ";
			}
			if($_FILES['img']['tmp_name'] != ''){
							$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
							$move = move_uploaded_file($_FILES['img']['tmp_name'],'assets/uploads/'. $fname);
							$data .= ", avatar = '$fname' ";

			}
			$save_alumni = $this->db->query("UPDATE alumnus_bio set $data where id = '{$_SESSION['bio']['id']}' ");
			if($data){
				foreach ($_SESSION as $key => $value) {
					unset($_SESSION[$key]);
				}
				$login = $this->login2();
				if($login)
				return 1;
			}
		}
	}

	
	function save_category(){
		extract($_POST);
		$data = " name = '$name' ";
		$data .= ", description = '$description' ";
			if(empty($id)){
				$save = $this->db->query("INSERT INTO categories set $data");
			}else{
				$save = $this->db->query("UPDATE categories set $data where id = $id");
			}
		if($save)
			return 1;
	}
	function delete_category(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM categories where id = ".$id);
		if($delete){
			return 1;
		}
	}

	function save_topic(){
		extract($_POST);
		$data = " title = '$title' ";
		$data .= ", category_ids = '".(implode(",",$category_ids))."' ";
		$data .= ", content = '".htmlentities(str_replace("'","&#x2019;",$content))."' ";
	
		if(empty($id)){
			$data .= ", user_id = '{$_SESSION['login_id']}' ";
			$save = $this->db->query("INSERT INTO topics set ".$data);
			$topic_id = $this->db->insert_id;
		}else{
			$save = $this->db->query("UPDATE topics set ".$data." where id=".$id);
			$topic_id = $id;
		}
	
		if($save){
			// Extract hashtags from content
			preg_match_all('/#(\w+)/', $content, $hashtag_matches);
			
			if(!empty($hashtag_matches[1])){
				// Remove duplicate hashtags
				$hashtags = array_unique($hashtag_matches[1]);
				
				// Process each hashtag
				foreach($hashtags as $hashtag_name){
					// Check if hashtag exists, if not, insert it
					$hashtag_check = $this->db->query("SELECT id FROM hashtags WHERE name = '$hashtag_name'");
					
					if($hashtag_check->num_rows == 0){
						// Insert new hashtag
						$this->db->query("INSERT INTO hashtags (name) VALUES ('$hashtag_name')");
						$hashtag_id = $this->db->insert_id;
					} else {
						// Get existing hashtag ID
						$hashtag_row = $hashtag_check->fetch_assoc();
						$hashtag_id = $hashtag_row['id'];
					}
					
					// Link hashtag to topic
					$this->db->query("INSERT INTO topic_hashtags (topic_id, hashtag_id) VALUES ('$topic_id', '$hashtag_id')");
				}
			}
			
			return 1;
		}
		
		return 0;
	}
	function delete_topic($topic_id, $user_id) {
		// First, check if the logged-in user is the owner of the topic
		$check_owner_query = "SELECT user_id FROM topics WHERE id = ?";
		$stmt = $this->db->prepare($check_owner_query);
		$stmt->bind_param("i", $topic_id);
		$stmt->execute();
		$result = $stmt->get_result();
	
		// Check if the topic exists
		if ($result->num_rows == 0) {
			// Return a JSON response if topic not found
			echo json_encode(['status' => 0, 'message' => 'Topic not found.']);
			return;  // Exit the function after returning the response
		}
	
		// Fetch the user_id of the topic owner
		$topic_owner = $result->ffetch_assoc()['user_id'];
	
		// If the logged-in user is not the owner, deny deletion
		if ($topic_owner != $user_id) {
			// Return a JSON response if user is not authorized
			echo json_encode(['status' => 0, 'message' => 'You are not authorized to delete this topic.']);
			return;
		}
	
		// Proceed with deletion if the user is the owner
		$delete_query = "DELETE FROM topics WHERE id = ?";
		$stmt = $this->db->prepare($delete_query);
		$stmt->bind_param("i", $topic_id);
	
		if ($stmt->execute()) {
			// Return a success JSON response if deletion is successful
			echo json_encode(['status' => 1, 'message' => 'Topic deleted successfully.']);
		} else {
			// Return a failure JSON response if deletion fails
			echo json_encode(['status' => 0, 'message' => 'Failed to delete the topic.']);
		}
	}
		
	function save_comment(){
		extract($_POST);
		$data = " comment = '".htmlentities(str_replace("'","&#x2019;",$comment))."' ";

		if(empty($id)){
			$data .= ", topic_id = '$topic_id' ";
			$data .= ", user_id = '{$_SESSION['login_id']}' ";
			$save = $this->db->query("INSERT INTO comments set ".$data);
		}else{
			$save = $this->db->query("UPDATE comments set ".$data." where id=".$id);
		}
		if($save)
			return 1;
	}
	function delete_comment(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM comments where id = ".$id);
		if($delete){
			return 1;
		}
	}
	function save_reply(){
		extract($_POST);
		$data = " reply = '".htmlentities(str_replace("'","&#x2019;",$reply))."' ";

		if(empty($id)){
			$data .= ", comment_id = '$comment_id' ";
			$data .= ", user_id = '{$_SESSION['login_id']}' ";
			$save = $this->db->query("INSERT INTO replies set ".$data);
		}else{
			$save = $this->db->query("UPDATE replies set ".$data." where id=".$id);
		}
		if($save)
			return 1;
	}
	function delete_reply(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM replies where id = ".$id);
		if($delete){
			return 1;
		}
	}
	function search(){
		extract($_POST);
		$data = array();
		$tag = $this->db->query("SELECT * FROM categories order by name asc");
		while($row= $tag->fetch_assoc()):
			$tags[$row['id']] = $row['name'];
		endwhile;
		$ts = $this->db->query("SELECT * FROM categories where name like '%{$keyword}%' ");
		$tsearch = '';
		while($row= $ts->fetch_assoc()):
			$tsearch .=" or concat('[',REPLACE(t.category_ids,',','],['),']') like '%[{$row['id']}]%' ";
		endwhile;
		// echo "SELECT t.*,u.name FROM topics t inner join users u on u.id = t.user_id where t.title LIKE '%{$keyword}%' or content LIKE '%{$keyword}%' $tsearch order by unix_timestamp(t.date_created) desc";
		$topic = $this->db->query("SELECT t.*,u.name FROM topics t inner join users u on u.id = t.user_id where t.title LIKE '%{$keyword}%' or content LIKE '%{$keyword}%' $tsearch order by unix_timestamp(t.date_created) desc");
		while($row= $topic->fetch_assoc()):
			$trans = get_html_translation_table(HTML_ENTITIES,ENT_QUOTES);
	        unset($trans["\""], $trans["<"], $trans[">"], $trans["<h2"]);
	        $desc = strtr(html_entity_decode($row['content']),$trans);
	        $row['desc']=strip_tags(str_replace(array("<li>","</li>"), array("",","), $desc));
	        $row['view'] = $this->db->query("SELECT * FROM forum_views where topic_id=".$row['id'])->num_rows;
	        $row['comments'] = $this->db->query("SELECT * FROM comments where topic_id=".$row['id'])->num_rows;
	        $row['replies'] = $this->db->query("SELECT * FROM replies where comment_id in (SELECT id FROM comments where topic_id=".$row['id'].")")->num_rows;
	        $row['tags'] = array();
	        foreach(explode(",",$row['category_ids']) as $cat):
	        	$row['tags'][]= $tags[$cat];
			endforeach;
			$row['created'] = date('M d, Y h:i A',strtotime($row['date_created']));
			$row['posted'] = ucwords($row['name']);
	        $data[]= $row;
		endwhile;
		return json_encode($data);
	}
}