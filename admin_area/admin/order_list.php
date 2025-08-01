
           <?php include('../../db/db.php'); ?> 
                <main>
                    <div class="container-fluid">
                        <h1 class="mt-4 text-danger">ORDER LIST </h1>
             


     
    
                        <div class="card-body ">
                            <div class="table-responsive">
                                <table  class="table table-bordered " id="dataTable" width="100%" cellspacing="0">
                                    <thead class="text-danger">
                                        <tr>
                                            <th>id</th>
                                            <th>product name</th>
                                            <th>qty</th>
                                            <th>total</th>
                                            <th>price</th>
                                            <th>customer name</th>
                                            <th>number</th>
                                            <th>address</th>
                                            <th>Date Of order</th>
                                            <th>status</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                             <th>id</th>
                                            <th>product name</th>
                                            <th>qty</th>
                                            <th>total</th>
                                            <th>price</th>
                                            <th>customer name</th>
                                            <th>number</th>
                                            <th>address</th>
                                            <th>date</th>
                                            
                                        </tr>
                                    </tfoot>
                                    <tbody>

                                        <?php
 {    
    global $db;
    
    $get_ci = "SELECT * FROM order_pro ORDER BY order_id DESC;";
 $run_ci = mysqli_query($conn, $get_ci);
 while($row_ci=mysqli_fetch_array($run_ci))
 {
     $order_id = $row_ci['order_id'];
     $prot_name = $row_ci['pro_name'];
     $pr_qty = $row_ci['pr_qty'];
        $total = $row_ci['total']; 
        $pr_price = $row_ci['pr_price'];
        $cust_name = $row_ci['cust_name'];
        $cust_number = $row_ci['cust_number'];
        $cust_addr = $row_ci['cust_addr'];
        $order_date = $row_ci['order_date'];
        $status = $row_ci['status'];

        

          echo " 
                                        <tr>
                                            <td>$order_id</td>
                                            <td>$prot_name</td>
                                            <td>$pr_qty</td>
                                            <td>$total</td>
                                            <td>$pr_price</td>
                                            <td>$cust_name</td>
                                            <td>$cust_number</td>
                                            <td>$cust_addr</td>
                                            <td>$order_date</td>
                                            <td>$status</td>

                                            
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
                        
                </main>
               