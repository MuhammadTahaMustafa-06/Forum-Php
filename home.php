<?php 
include 'db_connect.php';
?>
<!-- Home page code -->
<!-- Include Bootstrap and FontAwesome for modern UI -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

<style>
    /* Global styles for modern UI */
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f8f9fa;
        padding: 3rem;
    }

    .card {
        border-radius: 10px;
        overflow: hidden;
    }

    .card-body {
        padding: 1.5rem;
    }

    .summary_icon {
        font-size: 2rem;
        color: rgba(255, 255, 255, 0.8);
    }

    .float-right {
        position: absolute;
        top: 10px;
        right: 10px;
    }

    .bg-primary, .bg-info, .bg-warning {
        border-radius: 10px;
    }

    /* For the carousel */
    #imagesCarousel {
        height: 60vh;
        background: #000;
    }

    #imagesCarousel img {
        max-width: 100%;
        height: auto;
        margin: auto;
    }

    /* Tag section styling */
    .tags-card {
        margin-bottom: 20px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
    }

    .tags-card .card-body {
        background-color: #f1f3f5;
    }

    .tags-card p {
        font-size: 1.1rem;
    }

    /* Divider Styling */
    hr.divider {
        border: 1px solid #e0e0e0;
    }
    
    .tag-heading {
        font-size: 1.5rem;
        color: #007bff;
        margin-bottom: 1rem;
    }

</style>

<div class="container-fluid">
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h3>Welcome back, <?php echo $_SESSION['login_name']; ?>!</h3>
                    <hr>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="card text-white bg-primary mb-4">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <span class="summary_icon"><i class="fa fa-users"></i></span>
                                    <div class="text-center">
                                        <h4><b>
                                            <?php echo $conn->query("SELECT * FROM users")->num_rows; ?>
                                        </b></h4>
                                        <p><b>Users</b></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card text-white bg-info mb-4">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <span class="summary_icon"><i class="fa fa-comments"></i></span>
                                    <div class="text-center">
                                        <h4><b>
                                            <?php echo $conn->query("SELECT * FROM topics")->num_rows; ?>
                                        </b></h4>
                                        <p><b>Forum Topics</b></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card text-white bg-warning mb-4">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <span class="summary_icon"><i class="fa fa-tags"></i></span>
                                    <div class="text-center">
                                        <h4><b>
                                            <?php echo $conn->query("SELECT * FROM categories")->num_rows; ?>
                                        </b></h4>
                                        <p><b>Tags</b></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <hr class="divider">
                    <h4 class="tag-heading"><i class="fa fa-tags"></i> Tags</h4>
                    <div class="row">
                        <?php
                        $tags = $conn->query("SELECT * FROM categories ORDER BY name ASC");
                        while ($row = $tags->fetch_assoc()):
                        ?>
                            <div class="col-md-3">
                                <div class="card tags-card">
                                    <div class="card-body">
                                        <p>
                                            <i class="fa fa-tag text-primary"></i> <b><?php echo $row['name']; ?></b>
                                        </p>
                                        <hr class="divider">
                                        <p><small><i><?php echo $row['description']; ?></i></small></p>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $('#manage-records').submit(function(e){
        e.preventDefault()
        start_load()
        $.ajax({
            url: 'ajax.php?action=save_track',
            data: new FormData($(this)[0]),
            cache: false,
            contentType: false,
            processData: false,
            method: 'POST',
            type: 'POST',
            success: function(resp) {
                resp = JSON.parse(resp)
                if (resp.status == 1) {
                    alert_toast("Data successfully saved", 'success')
                    setTimeout(function() {
                        location.reload()
                    }, 800)
                }
            }
        })
    })

    $('#tracking_id').on('keypress', function(e) {
        if (e.which == 13) {
            get_person()
        }
    })

    $('#check').on('click', function(e) {
        get_person()
    })

    function get_person() {
        start_load()
        $.ajax({
            url: 'ajax.php?action=get_pdetails',
            method: "POST",
            data: { tracking_id: $('#tracking_id').val() },
            success: function(resp) {
                if (resp) {
                    resp = JSON.parse(resp)
                    if (resp.status == 1) {
                        $('#name').html(resp.name)
                        $('#address').html(resp.address)
                        $('[name="person_id"]').val(resp.id)
                        $('#details').show()
                        end_load()
                    } else if (resp.status == 2) {
                        alert_toast("Unknown tracking id.", 'danger');
                        end_load();
                    }
                }
            }
        })
    }
</script>
