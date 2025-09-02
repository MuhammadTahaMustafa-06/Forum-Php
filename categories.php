<?php 
include('db_connect.php');
?>
<!-- Container -->

<!-- Container -->
<div class="container-fluid">
    <div class="row">
        <!-- FORM Panel -->
        <div class="col-md-12 col-lg-4 mb-4">
            <form action="" id="manage-category">
                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white">
                        <i class="fa fa-plus-circle"></i> Category Form
                    </div>
                    <div class="card-body">
                        <input type="hidden" name="id">
                        <div class="form-group">
                            <label for="name" class="control-label">Category Name</label>
                            <input type="text" class="form-control" name="name" id="name" placeholder="Enter category name" required>
                        </div>
                        <div class="form-group">
                            <label for="description" class="control-label">Category Description</label>
                            <textarea class="form-control" name="description" id="description" rows="4" placeholder="Enter category description" required></textarea>
                        </div>
                    </div>
                    <div class="card-footer text-center">
                        <button class="btn btn-success btn-sm col-sm-3" type="submit"><i class="fa fa-save"></i> Save</button>
                        <button class="btn btn-secondary btn-sm col-sm-3" type="button" onclick="$('#manage-category').get(0).reset()"><i class="fa fa-times-circle"></i> Cancel</button>
                    </div>
                </div>
            </form>
        </div>
        <!-- FORM Panel -->

        <!-- Table Panel -->
        <div class="col-md-12 col-lg-8">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <i class="fa fa-list"></i> Category List
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">Information</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $i = 1;
                            $category = $conn->query("SELECT * FROM categories order by name asc");
                            while($row=$category->fetch_assoc()): ?>
                                <tr>
                                    <td class="text-center"><?php echo $i++ ?></td>
                                    <td>
                                        <p><strong>Name:</strong> <?php echo $row['name'] ?></p>
                                        <p><strong>Description:</strong> 
                                            <span class="text-truncate" style="max-width: 250px;"><?php echo $row['description'] ?></span>
                                        </p>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-primary btn-sm edit_category" type="button" data-id="<?php echo $row['id'] ?>" data-name="<?php echo $row['name'] ?>" data-description="<?php echo $row['description'] ?>">
                                            <i class="fa fa-pencil-alt"></i> Edit
                                        </button>
                                        <button class="btn btn-danger btn-sm delete_category" type="button" data-id="<?php echo $row['id'] ?>">
                                            <i class="fa fa-trash-alt"></i> Delete
                                        </button>
                                        <!-- View Button -->
                                        <button class="btn btn-info btn-sm view_category" type="button" data-name="<?php echo $row['name'] ?>" data-description="<?php echo $row['description'] ?>" data-toggle="modal" data-target="#viewCategoryModal">
                                            <i class="fa fa-eye"></i> View
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- Table Panel -->
    </div>
</div>

<!-- View Category Modal -->
<div class="modal fade" id="viewCategoryModal" tabindex="-1" role="dialog" aria-labelledby="viewCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewCategoryModalLabel">Category Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <h6><strong>Name:</strong> <span id="modal-name"></span></h6>
                <p><strong>Description:</strong> <span id="modal-description"></span></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Custom Styles -->
<style>
    /* Global Styles */
    body {
        font-family: 'Arial', sans-serif;
    }

    .card {
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 30px;
    }

    .card-header {
        font-size: 1.25rem;
        font-weight: bold;
        border-bottom: 2px solid #f1f1f1;
    }

    .form-group label {
        font-weight: bold;
    }

    .form-control {
        border-radius: 4px;
        box-shadow: none;
        font-size: 1rem;
    }

    .table {
        font-size: 1rem;
    }

    .table td, .table th {
        padding: 10px;
        vertical-align: middle;
    }

    /* Truncate long descriptions with ellipsis */
    .text-truncate {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .btn {
        font-size: 0.875rem;
        border-radius: 20px;
        padding: 8px 16px;
        transition: background-color 0.3s;
    }

    .btn:hover {
        background-color: #0056b3;
    }

    .btn:focus {
        outline: none;
    }

    /* Responsiveness */
    @media (max-width: 768px) {
        .col-md-12 {
            width: 100%;
        }

        .col-lg-4, .col-lg-8 {
            width: 100%;
        }

        .btn {
            width: 100%;
            margin-bottom: 10px;
        }

        .table td, .table th {
            padding: 8px;
        }
    }

    @media (max-width: 576px) {
        .card {
            margin-bottom: 20px;
        }
    }
</style>

<!-- Scripts -->
<script>
    $('#manage-category').submit(function(e){
        e.preventDefault();
        start_load();
        $.ajax({
            url: 'ajax.php?action=save_category',
            data: new FormData($(this)[0]),
            cache: false,
            contentType: false,
            processData: false,
            method: 'POST',
            success:function(resp){
                if(resp == 1){
                    alert_toast("Data successfully added",'success');
                    setTimeout(function(){
                        location.reload();
                    }, 1500);
                }
                else if(resp == 2){
                    alert_toast("Data successfully updated",'success');
                    setTimeout(function(){
                        location.reload();
                    }, 1500);
                }
            }
        });
    });

    $('.edit_category').click(function(){
        start_load();
        var cat = $('#manage-category');
        cat.get(0).reset();
        cat.find("[name='id']").val($(this).attr('data-id'));
        cat.find("[name='name']").val($(this).attr('data-name'));
        cat.find("[name='description']").val($(this).attr('data-description'));
        end_load();
    });

    $('.delete_category').click(function(){
        _conf("Are you sure to delete this category?", "delete_category", [$(this).attr('data-id')]);
    });

    function delete_category($id){
        start_load();
        $.ajax({
            url: 'ajax.php?action=delete_category',
            method: 'POST',
            data: {id: $id},
            success:function(resp){
                if(resp == 1){
                    alert_toast("Data successfully deleted",'success');
                    setTimeout(function(){
                        location.reload();
                    }, 1500);
                }
            }
        });
    }

    // View Button: Load category details into the modal
    $('.view_category').click(function(){
        var name = $(this).attr('data-name');
        var description = $(this).attr('data-description');
        
        $('#modal-name').text(name);
        $('#modal-description').text(description);
    });

    $('table').dataTable();
</script>
