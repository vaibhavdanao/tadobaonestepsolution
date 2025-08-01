 <!-- DataTales Example -->


     
      <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">packaege we inserted</h6>
                                    
                                </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                         <tr>
                                            <th>packege</th>
                                            <th>packege-ID</th>
                                            <th>pk detail</th>
                                            <th>Delete</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                             <th>packege</th>
                                            <th>packege-ID</th>
                                            <th>pk detail</th>
                                            <th>Delete</th>
                                            </tr>
                                    </tfoot>
                                    <tbody>

                                        <?php
 {
    global $db;
    
    $get_ci = "select * from packeges order by pk_id DESC";
 $run_ci = mysqli_query($conn, $get_ci);
 
 while($row_ci=mysqli_fetch_array($run_ci))
 {
     $enq_pack_name = $row_ci['pk_id'];
     $enq_pack_per = $row_ci['pk_img'];
     $enq_pack_per1 = $row_ci['pk_img1'];
     $enq_pack_per2 = $row_ci['pk_img2'];
     $enq_pack_per3 = $row_ci['pk_img3'];
     $enq_pack_per4 = $row_ci['pk_img4'];
        $enq_phone = $row_ci['pk_detail'];
        $enq_phone2 = $row_ci['detail_2'];
        $enq_phone3 = $row_ci['detail_3'];
        $enq_phone4 = $row_ci['detail_4'];
      

          echo " 
                                        <tr>
                                        <td>
                                        <img src='../../assets/img/packeges/$enq_pack_per'  style='width:80px;height:80px;'></br>
                                        <img src='../../assets/img/packeges/$enq_pack_per1'  style='width:80px;height:80px;'></br>
                                        <img src='../../assets/img/packeges/$enq_pack_per2'  style='width:80px;height:80px;'></br>
                                        <img src='../../assets/img/packeges/$enq_pack_per3'  style='width:80px;height:80px;'></br>
                                        <img src='../../assets/img/packeges/$enq_pack_per4'  style='width:80px;height:80px;'>


                                        </td>
                                            <td>$enq_pack_name</td>
                                            
                                            <td>
                                            $enq_phone</br>
                                            $enq_phone2</br>
                                            $enq_phone3</br>
                                            $enq_phone4

                                            </td>
                                            
                                            <td><a href='delete_packege.php?pk_id=$enq_pack_name'>delete</a></td>
                                           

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