<?php $this->load->view('admin/header'); ?>
<html>

<head>
    <title>Table</title>
</head>

<body>

    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <!-- Content wrapper -->
        <div class="content-wrapper">
            <!-- Content -->
            <div class="container-xxl flex-grow-1 container-p-y">

                <!-- Select -->
                <div class="card">
                    <h5 class="card-header text-center text-md-start pb-md-0">Select</h5>
                    <div class="card-datatable dataTable_select text-nowrap">
                        <table class="dt-select-table table table-bordered">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>Name</th>
                                    <th>Position</th>
                                    <th>Email</th>
                                    <th>City</th>
                                    <th>Date</th>
                                    <th>Salary</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
                <!--/ Select -->

            </div>
            <!-- / Content -->




            <?php $this->load->view('admin/footer'); ?>

            <div class="content-backdrop fade"></div>
        </div>
        <!-- Content wrapper -->
    </div>
    <!-- / Layout page -->
    </div>

    </div>
    <!-- / Layout wrapper -->

    <!-- Vendors JS -->
    <script src="<?php echo base_url(); ?>/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js"></script>



    <!-- Page JS -->
    <script src="<?php echo base_url(); ?>/assets/js/tables-datatables-extensions.js"></script>

</body>

</html>