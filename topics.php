<?php include('db_connect.php');
include('header.php'); ?>

<div class="container-fluid">
	<style>
		input[type=checkbox] {
			-ms-transform: scale(1.5);
			-moz-transform: scale(1.5);
			-webkit-transform: scale(1.5);
			-o-transform: scale(1.5);
			transform: scale(1.5);
			padding: 10px;
		}

		.list-group-item+.list-group-item {
			border-top-width: 1px !important;
		}
	</style>

	<div class="col-lg-12">
		<div class="row mb-4 mt-4">
			<div class="col-md-12"></div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-header">
						<b>
							<?php
							if (isset($_GET['hashtag_id']) || strpos($_SERVER['HTTP_REFERER'], 'trending.php') !== false) {
								if (isset($_GET['hashtag_id'])) {
									$hashtag_id = $_GET['hashtag_id'];
									$result = $conn->query("SELECT name FROM hashtags WHERE id = $hashtag_id");
									$hashtag = $result->fetch_assoc();
									echo "Trending Topics Under #{$hashtag['name']}";
								} else {
									echo "Trending Topics";
								}
							} else {
								echo "All Topics";
							}
							?>
						</b>
						<span class="">
							<button class="btn btn-primary btn-block btn-sm col-sm-2 float-right" type="button" id="new_topic">
								<i class="fa fa-plus"></i> Create Topic
							</button>
						</span>
					</div>
					<div class="card-body">
						<ul class="w-100 list-group" id="topic-list">
							<?php
							$tag = $conn->query("SELECT * FROM categories order by name asc");
							while ($row = $tag->fetch_assoc()):
								$tags[$row['id']] = $row['name'];
							endwhile;

							// Check if coming from trending.php or using hashtag_id to filter topics
							if (isset($_GET['hashtag_id']) || strpos($_SERVER['HTTP_REFERER'], 'trending.php') !== false) {
								$hashtag_id = isset($_GET['hashtag_id']) ? $_GET['hashtag_id'] : null;
								$topic = $conn->query("SELECT t.*, u.name 
                                    FROM topics t 
                                    INNER JOIN users u ON u.id = t.user_id 
                                    INNER JOIN topic_hashtags th ON th.topic_id = t.id
                                    WHERE th.hashtag_id = $hashtag_id
                                    ORDER BY unix_timestamp(t.date_created) DESC
                                ");
							} else {
								// Get all topics (for "All Topics")
								$topic = $conn->query("SELECT t.*, u.name 
                                    FROM topics t 
                                    INNER JOIN users u ON u.id = t.user_id 
                                    ORDER BY unix_timestamp(t.date_created) DESC
                                ");
							}

							while ($row = $topic->fetch_assoc()):
								$trans = get_html_translation_table(HTML_ENTITIES, ENT_QUOTES);
								unset($trans["\""], $trans["<"], $trans[">"], $trans["<h2"]);
								$desc = strtr(html_entity_decode($row['content']), $trans);
								$desc = str_replace(array("<li>", "</li>"), array("", ","), $desc);

								// Counting views and comments
								$view = $conn->query("SELECT * FROM forum_views where topic_id=" . $row['id'])->num_rows;
								$comments = $conn->query("SELECT * FROM comments where topic_id=" . $row['id'])->num_rows;
								$replies = $conn->query("SELECT * FROM replies where comment_id in (SELECT id FROM comments where topic_id=" . $row['id'] . ")")->num_rows;
							?>
								<li class="list-group-item mb-5 min-h-[180px]">
									<div>
										<div class="dropleft float-right mr-4">
											<a class="text-dark" href="javascript:void(0)" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
												<span class="fa fa-ellipsis-v"></span>
											</a>
					
											<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
												<a class="dropdown-item edit_topic" data-id="<?php echo $row['id'] ?>" href="javascript:void(0)">Edit</a>
												<a class="dropdown-item delete_topic" data-id="<?php echo $row['id'] ?>" data-user-id="<?php echo $_SESSION["login_id"]; ?>" href="javascript:void(0)">Delete</a>
												<a class="dropdown-item report_topic" data-id="<?php echo $row['id'] ?>" data-user-id="<?php echo $_SESSION["login_id"]; ?>" href="javascript:void(0)">Report</a>
											</div>
										</div>
										<span class="float-right mr-4"><small><i>Created: <?php echo date('M d, Y h:i A', strtotime($row['date_created'])) ?></i></small></span>
										<a href="index.php?page=view_forum&id=<?php echo $row['id'] ?>" class="filter-text"><?php echo $row['title'] ?></a>
									</div>
									<hr>
									<p class="truncate filter-text"><?php echo strip_tags($desc) ?></p>
									<p class="row justify-content-left"><span class="badge badge-success text-white"><i>Posted By: <?php echo $row['name'] ?></i></span></p>
									<hr>
									<span class="float-left badge badge-secondary text-white"><?php echo number_format($view) ?> view/s</span>
									<span class="float-left badge badge-primary text-white ml-2"><i class="fa fa-comments"></i> <?php echo number_format($view) ?> comment/s <?php echo $replies > 0 ? " and " . number_format($replies) . ' replies' : '' ?> </span>
									<span class="float-right">
										<span>Tags: </span>
										<?php
										foreach (explode(",", $row['category_ids']) as $cat):
										?>
											<span class="badge badge-info text-white ml-2"><?php echo $tags[$cat] ?></span>
										<?php endforeach; ?>
									</span>
								</li>
							<?php endwhile; ?>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Report Topic Modal -->
<div class="modal fade" id="reportModal" tabindex="-1" aria-labelledby="reportModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="reportModalLabel">Report Topic</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form id="reportForm">
					<div class="mb-3">
						<label for="reportReason" class="form-label">Reason for Reporting</label>
						<select id="reportReason" class="form-select">
							<option value="Spam">Spam</option>
							<option value="Offensive Content">Offensive Content</option>
							<option value="False Information">False Information</option>
							<option value="Harassment">Harassment</option>
							<option value="Other">Other</option>
						</select>
					</div>
					<div class="mb-3" id="otherReasonDiv" style="display:none;">
						<label for="otherReason" class="form-label">Other Reason</label>
						<input type="text" class="form-control" id="otherReason" placeholder="Please specify">
					</div>
				</form>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" id="submitReport">Report</button>
			</div>
		</div>
	</div>
</div>

<script>
	$(document).ready(function() {
		$('#new_topic').click(function() {
			uni_modal("New Entry", "manage_topic.php", 'mid-large');
		});

		$('.edit_topic').click(function() {
			uni_modal("Edit Topic", "manage_topic.php?id=" + $(this).attr('data-id'), 'mid-large');
		});

		$('.delete_topic').click(function() {
			const topic_id = $(this).attr('data-id');
			const user_id = $(this).attr('data-user-id');
			console.log('Topic ID:', topic_id, 'User ID:', user_id);

			const confirmation = confirm('Are you sure you want to delete this topic?');
			if (confirmation) {
				$.ajax({
					url: 'ajax.php?action=delete_topic',
					method: 'POST',
					data: {
						id: topic_id,
						user_id: user_id // Sending the user_id to check ownership on the backend
					},
					success: function(response) {
						// Log the response to check if it's correctly formatted JSON
						console.log('Response from server:', response);
						try {
							const result = JSON.parse(response); // Parsing the JSON response
							if (result.status == 1) {
								alert('Topic deleted');
								location.reload(); // Reload the page to reflect the deletion
							} else {
								alert(result.message); // Display the message from the backend ( "You are not authorized")
							}
						} catch (error) {
							console.error('Error parsing JSON:', error);
							alert('There was an error with the response.');
						}
					},
					error: function() {
						alert('An error occurred while deleting the topic');
					}
				});
			}
		});


		// Report Topic Handling
		$('.report_topic').click(function() {
			const topic_id = $(this).attr('data-id');
			const user_id = $(this).attr('data-user-id');
			$('#reportModal').modal('show');

			$('#submitReport').data('topic-id', topic_id);
			$('#submitReport').data('user-id', user_id);
		});

		// Handling Reason Change
		$('#reportReason').change(function() {
			if ($(this).val() == 'Other') {
				$('#otherReasonDiv').show();
			} else {
				$('#otherReasonDiv').hide();
			}
		});

		$('#submitReport').click(function() {
			const reportReason = $('#reportReason').val();
			const otherReason = $('#otherReason').val();
			const topic_id = $(this).data('topic-id');
			const user_id = $(this).data('user-id'); 

			console.log(reportReason, otherReason, topic_id, user_id);

			$.ajax({
				url: 'userajax.php',
				method: 'POST',
				data: {
					action: 'report_topic',
					topic_id: topic_id,
					user_id: user_id,
					report_reason: reportReason,
					other_reason: otherReason
				},
				success: function(response) {
					const data = JSON.parse(response);
					if (data.status === 1) {
						alert('Topic reported successfully.');
						$('#reportModal').modal('hide');
					} else if (data.status === 2) {
						alert(data.message); // User has already reported this topic
					} else {
						alert('An error occurred while reporting the topic.');
					}
				},
				error: function() {
					alert('An error occurred while reporting the topic.');
				}
			});
		});

	});
</script>