 <!-- DataTales Example -->


     
      <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">clients we inserted</h6>
                                    
                                </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                         <tr>
                                            <th>client-id</th>
                                            <th>client</th>
                                            <th>name</th>
                                            <th>info</th>
                                            <th>Delete</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                             <th>client-id</th>
                                            <th>client</th>
                                            <th>name</th>
                                            <th>info</th>
                                            <th>Delete</th>
                                            </tr>
                                    </tfoot>
                                    <tbody>

                                        <?php
 {
    global $db;
    
    $get_ci = "select * from clients order by client_id DESC";
 $run_ci = mysqli_query($conn, $get_ci);
 
 while($row_ci=mysqli_fetch_array($run_ci))
 {
     $enq_pack_id = $row_ci['client_id'];
     $enq_pack_per = $row_ci['client_img'];
     $enq_pack_name = $row_ci['client_name'];
     $enq_pack_per1 = $row_ci['client_edu'];
    
          echo " 
                                        <tr>
                                        <td>$enq_pack_id</td>
                                        <td>
                                        <img src='../../assets/img/client/$enq_pack_per'  style='width:80px;height:80px;'></br>
                                        </td>
                                            <td>$enq_pack_name</td>
                                            
                                            <td> $enq_pack_per1    </td>
                                            
                                            <td><a href='delete_client.php?pk_id=$enq_pack_id'>delete</a></td>
                                           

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