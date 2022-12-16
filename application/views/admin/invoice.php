<?php
$CI = &get_instance();
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                         <script>
                        function goBack() {
                            window.history.back();
                        }
                    </script>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                        <li class="breadcrumb-item active"><?=$page; ?></li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <?php
                    if (isset($_SESSION['alert'])) {
                        echo $_SESSION['alert'];
                        unset($_SESSION['alert']);
                    }
                    ?>
                </div>
            </div>

            <div class="row">

          
                    <div class="col-md-12 col-sm-12">
                        <div class="card card-outline card-warning">
                            <div class="card-header">
                                <h3 class="card-title">List</h3>
                              
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 table-responsive">
                                        <table id="example" class="table table-striped responsive-utilities jambo_table">
                                            <thead>
                                                <tr class="headings">
                                                    <th>No</th>
                                                    <th>Template Name</th>
                                                  
                                                    <th class=" no-link last"><span class="nobr">Action</span>
                                                    
                                                </th>
                                                
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                $all_invoices=$this->db->get('invoice_templates')->result();
                                                $code=$this->db->where('org_id',$_SESSION['orgid'])->get('orgs')->row('invoice_template');
                                                $c = 0;
                                                foreach ($all_invoices as $invoice) {
                                                    $c++;
                                                ?>
                                                    <tr class="even pointer">
                                                    <td><?php echo $c; ?></td>
                                                        <td><?php echo $invoice->invoice_name; ?></td>
                                                        <!-- <td><?php echo $nchi->narrative; ?></td> -->
                                                      
                                                      
                                                        <td class="a-right a-right ">
                                                        <a href="<?php echo site_url('sys/invoice_profile/' . $invoice->id); ?>" class="btn btn-xs btn-rgp" >View </a>
                                                      
                                                            <?php
                                                            if ($invoice->code == $code){ ?>
<span style="color:green">Default</span>
                                                           <?php }else{ ?>
                                                           
                                                                <a href='<?php echo site_url('sys/invoice_status/' . $invoice->id); ?>' class='btn btn-xs btn-rgp' >Make Default</a>
                                                         <?php }   ?>
                                                        </td>
                                                    </tr>
                                                <?php
                                                }
                                                ?>
                                            </tbody>

                                        </table>
                                    </div>
                                </div>
                            </div><!-- /.card-body -->
                        </div>

                    </div>
           

                <br />
                <br />
                <br />

            </div>


        </div>
        <!--/. container-fluid -->
    </section>
    <!-- /.content -->

</div>
<!-- /.content-wrapper -->


