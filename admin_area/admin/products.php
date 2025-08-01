 <!-- DataTales Example -->


     
      <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">products we inserted</h6>
                                    
                                </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                         <tr>
                                            <th>products-id</th>
                                            <th>product</th>
                                            <th>name</th>
                                            <th>price</th>
                                            <th>Delete</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                             <th>products-id</th>
                                            <th>product</th>
                                            <th>name</th>
                                            <th>price</th>
                                            <th>Delete</th>
                                            </tr>
                                    </tfoot>
                                    <tbody>

                                        <?php
 {
    global $db;
    
    $get_ci = "select * from products order by pro_id DESC";
 $run_ci = mysqli_query($conn, $get_ci);
 
 while($row_ci=mysqli_fetch_array($run_ci))
 {
     $enq_pack_id = $row_ci['pro_id'];
     $enq_pack_per = $row_ci['pro_img'];
     $enq_pack_name = $row_ci['pro_name'];
     $enq_pack_per1 = $row_ci['pro_price'];
    
          echo " 
                                        <tr>
                                        <td>$enq_pack_id</td>
                                        <td>
                                        <img src='../../assets/img/products/$enq_pack_per'  style='width:80px;height:80px;'></br>
                                        </td>
                                            <td>$enq_pack_name</td>
                                            
                                            <td> $enq_pack_per1    </td>
                                            
                                            <td><a href='delete_products.php?pk_id=$enq_pack_id'>delete</a></td>
                                           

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