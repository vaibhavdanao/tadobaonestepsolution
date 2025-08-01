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
                                            <th>packege</th>
                                            <th>Name</th>
                                            <th>candidate</th>
                                            <th>Mobile</th>
                                            <th>date</th>
                                            <th>address</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                             <th>packege</th>
                                            <th>Name</th>
                                            <th>candidate</th>
                                            <th>Mobile</th>
                                            <th>date</th>
                                            <th>address</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>

                                        <?php
 {
    global $db;
    
    $get_ci = "select * from enq_pack order by enq_pack_id DESC";
 $run_ci = mysqli_query($conn, $get_ci);
 
 while($row_ci=mysqli_fetch_array($run_ci))
 {
     $enq_pack_name = $row_ci['enq_pack_name'];
     $enq_pack_per = $row_ci['enq_pack_per'];
        $enq_phone = $row_ci['enq_phone'];
         $date_enq = $row_ci['date_enq'];
          $enq_pack_add = $row_ci['enq_pack_add'];
          $pk_img = $row_ci['pk_img'];

          echo " 
                                        <tr>
                                        <td><img src='../../assets/img/packeges/$pk_img'  style='width:80px;height:80px;'></td>
                                            <td>$enq_pack_name</td>
                                            <td>$enq_pack_per</td>
                                            <td>$enq_phone</td>
                                            <td>$date_enq</td>
                                            <td>$enq_pack_add</td>
                                           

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