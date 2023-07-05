		<!--**********************************
            Content body start
        ***********************************-->
		<div class="content-body">
		  <!-- row -->
		  <div class="container-fluid">
		    <div class="row">
		      <div class="col-xl-12">
		        <?php
            if (isset($_SESSION['alert'])) {
              echo $_SESSION['alert'];
              unset($_SESSION['alert']);
            }
            ?>
		      </div>
		    </div>
		  </div>
		</div>
		<!--**********************************
            Content body end
        ***********************************-->