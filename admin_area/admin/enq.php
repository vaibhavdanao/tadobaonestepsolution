 <!-- DataTales Example -->


     
      <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">packaege enquiry</h6>
                                    
                                </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                         <tr>
                                            <th>Id</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Mobile</th>
                                            <th>Enquiry</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                              <th>Id</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Mobile</th>
                                            <th>Enquiry</th>
                                            <th>Date</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>

                                        <?php
 {
    global $db;
    
    $get_ci = "select * from enquiry order by enq_id DESC";
 $run_ci = mysqli_query($conn, $get_ci);
 
 while($row_ci=mysqli_fetch_array($run_ci))
 {
     $enq_pack_name = $row_ci['enq_id'];
     $enq_pack_per = $row_ci['enq_name'];
        $enq_phone = $row_ci['enq_mail'];
         $date_enq = $row_ci['enq_phone'];
          $enq_pack_add = $row_ci['enq_msg'];
          $pk_img = $row_ci['enq_date'];

          echo " 
                                        <tr>
                                        
                                            <td>$enq_pack_name</td>
                                            <td>$enq_pack_per</td>
                                            <td>$enq_phone</td>
                                            <td>$date_enq</td>
                                            <td>$enq_pack_add</td>
                                           <td>$pk_img</td>

                                        </tr>
";
}
}
                                        ?>
                                        
                                    </tbody>
                                </table>
                            </div>
                    
                </div>
                <!-- /.container-fluid -->