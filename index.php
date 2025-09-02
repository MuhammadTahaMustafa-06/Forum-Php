
<!DOCTYPE html>
<html lang="en">
<?php 
session_start(); // Start the session
if(!isset($_SESSION['login_id'])) {
    header('location:login.php');
}
include('./header.php');
?>
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>FAST | CONNECT </title>

  <?php
  if(!isset($_SESSION['login_id']))
    header('location:login.php');
  include('./header.php');
  ?>

  <!-- Custom Styles -->
  <style>
    body {
      background: #f4f4f4; /* Lighter background for better contrast */
      font-family: Arial, sans-serif;
    }
    
    /* Styling for the Topic List */
    .topic-list {
      margin-top: 20px;
      padding: 20px;
      background-color: #fff;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      border-radius: 8px;
      transition: all 0.3s ease-in-out;
    }

    .topic-item {
      display: flex;
      justify-content: space-between;
      padding: 15px;
      border-bottom: 1px solid #eee;
      cursor: pointer;
    }

    .topic-item:hover {
      background-color: #f1f1f1;
    }

    .topic-item .topic-title {
      font-weight: bold;
      color: #333;
      font-size: 1.2em;
    }

    .topic-item .topic-meta {
      color: #777;
      font-size: 0.9em;
    }

    /* Add Hover Effect on Topic List */
    .topic-list .topic-item:hover {
      background-color: #f0f0f0;
      transform: scale(1.02);
    }

    /* Scroll-to-top Button */
    .back-to-top {
      position: fixed;
      bottom: 20px;
      right: 20px;
      background-color: #007bff;
      color: white;
      padding: 10px;
      border-radius: 50%;
      font-size: 20px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      display: none;
      cursor: pointer;
      z-index: 9999;
    }

    .back-to-top:hover {
      background-color: #0056b3;
    }

    /* Modal improvements */
    .modal-dialog.large {
      width: 80% !important;
      max-width: unset;
    }

    .modal-dialog.mid-large {
      width: 50% !important;
      max-width: unset;
    }

    #viewer_modal .btn-close {
      position: absolute;
      top: 10px;
      right: 10px;
      background: none;
      color: white;
      border: none;
      font-size: 28px;
    }

    #viewer_modal .modal-content {
      background: black;
      border: unset;
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    #viewer_modal img, #viewer_modal video {
      max-width: 100%;
      max-height: 100%;
    }
  </style>
</head>

<body>
  <?php include 'topbar.php' ?>
  <?php include 'navbar.php' ?>

  <div class="toast" id="alert_toast" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="toast-body text-white"></div>
  </div>

  <main id="view-panel">
    <?php $page = isset($_GET['page']) ? $_GET['page'] :'home'; ?>
    <?php include $page.'.php' ?>
  </main>

  <!-- Scroll to Top Button -->
  <a href="#" class="back-to-top"><i class="icofont-simple-up"></i></a>

  <div id="preloader"></div>

  <!-- Modal for Confirmation -->
  <div class="modal fade" id="confirm_modal" role='dialog'>
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Confirmation</h5>
        </div>
        <div class="modal-body">
          <div id="delete_content"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" id='confirm'>Continue</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal for General Views -->
  <div class="modal fade" id="uni_modal" role='dialog'>
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"></h5>
        </div>
        <div class="modal-body"></div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" id='submit' onclick="$('#uni_modal form').submit()">Save</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal for Viewer -->
  <div class="modal fade" id="viewer_modal" role='dialog'>
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <button type="button" class="btn-close" data-dismiss="modal"><span class="fa fa-times"></span></button>
        <img src="" alt="">
      </div>
    </div>
  </div>

  <script>
    // Scroll to Top Functionality
    $(window).scroll(function () {
      if ($(this).scrollTop() > 100) {
        $('.back-to-top').fadeIn();
      } else {
        $('.back-to-top').fadeOut();
      }
    });

    $('.back-to-top').click(function () {
      $('html, body').animate({ scrollTop: 0 }, 500);
      return false;
    });

    window.start_load = function() {
      $('body').prepend('<di id="preloader2"></di>')
    }

    window.end_load = function() {
      $('#preloader2').fadeOut('fast', function() {
        $(this).remove();
      })
    }

    window.viewer_modal = function($src = '') {
      start_load()
      var t = $src.split('.')
      t = t[1]
      if (t == 'mp4') {
        var view = $("<video src='" + $src + "' controls autoplay></video>")
      } else {
        var view = $("<img src='" + $src + "' />")
      }
      $('#viewer_modal .modal-content video,#viewer_modal .modal-content img').remove()
      $('#viewer_modal .modal-content').append(view)
      $('#viewer_modal').modal({
        show: true,
        backdrop: 'static',
        keyboard: false,
        focus: true
      })
      end_load()
    }

    window.uni_modal = function($title = '', $url = '', $size = "") {
      start_load()
      $.ajax({
        url: $url,
        error: err => {
          console.log()
          alert("An error occured")
        },
        success: function(resp) {
          if (resp) {
            $('#uni_modal .modal-title').html($title)
            $('#uni_modal .modal-body').html(resp)
            if ($size != '') {
              $('#uni_modal .modal-dialog').addClass($size)
            } else {
              $('#uni_modal .modal-dialog').removeAttr("class").addClass("modal-dialog modal-md")
            }
            $('#uni_modal').modal({
              show: true,
              backdrop: 'static',
              keyboard: false,
              focus: true
            })
            end_load()
          }
        }
      })
    }

    window._conf = function($msg = '', $func = '', $params = []) {
      $('#confirm_modal #confirm').attr('onclick', $func + "(" + $params.join(',') + ")")
      $('#confirm_modal .modal-body').html($msg)
      $('#confirm_modal').modal('show')
    }

    window.alert_toast = function($msg = 'TEST', $bg = 'success') {
      $('#alert_toast').removeClass('bg-success')
      $('#alert_toast').removeClass('bg-danger')
      $('#alert_toast').removeClass('bg-info')
      $('#alert_toast').removeClass('bg-warning')

      if ($bg == 'success') $('#alert_toast').addClass('bg-success')
      if ($bg == 'danger') $('#alert_toast').addClass('bg-danger')
      if ($bg == 'info') $('#alert_toast').addClass('bg-info')
      if ($bg == 'warning') $('#alert_toast').addClass('bg-warning')

      $('#alert_toast .toast-body').html($msg)
      $('#alert_toast').toast({ delay: 3000 }).toast('show');
    }

    $(document).ready(function() {
      $('#preloader').fadeOut('fast', function() {
        $(this).remove();
      })
    })
  </script>

</body>
</html>
