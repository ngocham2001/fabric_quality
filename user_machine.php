<?php 
    session_start() ;
    include_once '../define.php';
    include_once PATH_MAIN_FUNCTION.'/conn-login-logout.php';
    $permission=getpermission($_SESSION['user_info']['permission_id'],$conn);
    checkLAB($permission);
	/*  echo '<pre>';
	var_dump($_SESSION);
	echo '</pre>';  */
	
		
		//Get closing month/year
	/* $sqllastrecord="Select closingdate from closing WHERE level = '".$permission['level']."' and location= '".$_SESSION['user_info']['location']."' order by closingdate desc limit 1";
	$result=mysqli_query($conn_maintenance,$sqllastrecord) or die(mysqli_error($conn_maintenance));
	$set=mysqli_fetch_array($result,MYSQLI_ASSOC);
	$closingdate=$set['closingdate']; */
		
	
   /* $xhtmlSelectType='';
     $xhtmlSelectType.=  '<select name="select_CDno" class="input-sm" >
                            <option value="">Choose typemachine/ Chọn số tờ khai</option>';
        $query="SELECT distinct CD_No FROM `cus_gen_info`";
        $result=mysqli_query($conn_lab,$query) or die(mysqli_error($conn_lab));
        while($row=mysqli_fetch_assoc($result)){
            $xhtmlSelectType.= "<option value='$row[CD_No]'";
            $temp = isset($_POST['select_CDno']) ? $_POST['select_CDno'] : false;
            if($temp == $row['CD_No']){ $xhtmlSelectType.= "selected='selected'";}
            $xhtmlSelectType.= ">$row[CD_No]</option>";
        } 
    $xhtmlSelectType.='</select>'; */
	
    $xhtmlItem='';

    //Display items
	$xhtmlItem = '<table class="table table-hover scroll" >
                    <thead> 
                        <tr>  
							<th width = "50px">No</th> 
							<th width = "150px">User name</th> 
							<th width = "400px">Full name</th>
                            <th width = "150px">Machine no</th>  
                            <th width = "450px">Action</th>  
                        </tr>
                    </thead>
                    <tbody style="border:solid;">  ';
					
    $sql="SELECT `ID`, `u_name`, `fullname`, `machine_no` FROM `user_machine` order by ID asc";
    /* if(isset($_POST['search'])){
        $textcond=mysqli_real_escape_String($conn_lab,$_POST['textcond']);
        $CDno=mysqli_real_escape_String($conn_lab,$_POST['select_CDno']);
        if(!empty($CDno)) {$sql.=" and `CD_No` ='".$CDno."'";}
        if(!empty($textcond)) {
            $sql.="AND (upper(PO_No) LIKE '%".$textcond."%'
                        OR upper(`Quality_No`) LIKE '%".$textcond."%') ";}
    } */

	//echo $sql;
//echo $sql;
    $result=mysqli_query($conn_lab,$sql) or die('Could not select cus_gen_info table'.mysqli_error($conn_lab));
    $no=0;
	
    while ($set=mysqli_fetch_array($result,MYSQLI_ASSOC))  {
		$no++;
		$xhtmlItem.= '<tr>
						<td width = "50px">'.$no.'</td>
						<td width = "150px">'.$set['u_name'].'</td>
						<td width = "400px">'.$set['fullname'].'</td>
						<td width = "150px">'.$set['machine_no'].'</td>
						<td width = "450px"><a href = "#" onclick = "EditInfo(\''.$set['u_name'].'\',\''.$set['fullname'].'\','.$set['ID'].')"><img src="../img/edit-s.png" alt="Edit Roll Info."/></a> &emsp; <a href = "#" onclick = "delInfo('.$set['ID'].')"><img src="../img/del_item.jpg" alt="Delete"/></a></td>
				  </tr>';
    }
	
	//Chọn số tờ khai có sẵn khi nhập New CD:
	$sql = "select `u_name` from user_machine";
	$result=mysqli_query($conn_lab,$sql) or die(mysqli_error($conn_lab));
	$userArr = '(';
	while($row=mysqli_fetch_assoc($result)){
            $userArr.= "'".$row['u_name']."',";
    } 
	$userArr.= "'')";
	$xhtmlSelectUser =  '<select name="select_user" id="select_user" class="form-control" >
						<option value="">Choose username</option>';
	$query="SELECT concat(`fullname`,' - ',`uname`) as fullname ,uname FROM `logon` inner join `permission` on `logon`.`id` = `logon_id` where `permission`.`database` = 'LAB' and level = 'Officer' and uname not in ".$userArr;
	
	$result=mysqli_query($conn,$query) or die(mysqli_error($conn));
	while($row=mysqli_fetch_assoc($result)){
		$xhtmlSelectUser.= "<option value='".$row['uname']."'>".$row['fullname']."</option>";
	} 
    $xhtmlSelectUser.='</select>'; 
	
	
	/* if(isset($_POST['excel'])){
		$textcond=!empty($_POST['textcond'])?mysqli_real_escape_String($conn_lab,$_POST['textcond']):'';
		$typemachine=!empty($_POST['typemachine'])?mysqli_real_escape_String($conn_lab,$_POST['typemachine']):'';	
		header('location:M_Officer_functions/export_excel_sparepart_list.php?textcond='.$textcond.'&typemachine='.$typemachine);
	} */

?>
<!DOCTYPE html>
<html>
    <head>
        <?php include_once'html/headertitle.php';?>
    </head>
    <body>
        <div class="container">
            <!-- NAVBAR -->
            <nav class="navbar navbar-default">
                <div class="container-fluid">
                	<!--LEFT NAVBAR -->
                    <div class="navbar-header">
                        <?php include_once 'html/topmenu-left.php'; ?>
                    </div>
                  	<!--RIGHT NAVBAR -->
                    <div id="navbar" class="navbar-collapse collapse">
                        <?php include_once 'html/topmenu-right.php';  ?>
                    </div><!--/.nav-collapse -->
                </div><!--/.container-fluid -->
            </nav>
        </div>
            <!-- CONTENT -->
            <div class="container">
                <h2>USER and MACHINE INFORMATION <br/> <small> </small></h2>
              
                    <?php if($permission['level']=='Supervisor'){ ?>
                         <a onclick="entrydata()" class="btn btn-primary">New user - machine</a>
                    <?php } ?>
					

            </div>
                
                <!-- Message box -->
            <div class="container" style="padding-top:15px;">
                <div class="alert alert-success alert-dismissable alert-nonedisplay" id="success-alert">
                    <i class="fa fa-check"></i>
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <b><span id="text-success-message"></span></b>
                </div>
                
                <div class="alert alert-warning alert-dismissable alert-nonedisplay" id="warning-alert" >
                    <i class="fa fa-check"></i>
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <b><span id="text-warning-message"></span></b>
                </div>
                
                <div class="alert alert-danger alert-dismissable alert-nonedisplay" id="danger-alert" >
                    <i class="fa fa-check"></i>
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <b><span id="text-danger-message"></span></b>
                </div>
			</div>

			<!-- Confirm Delete -->
			
			<div class="modal fade" id="modal-confirmDelete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header ">
							<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
							<h3 class="modal-title" id="myModalLabel">
								<i class="glyphicon glyphicon-exclamation-sign"></i> 
								<span id="modal-header-text"></span>
							</h3>
						</div>
						<div class="modal-body">
							
						</div>
						<div class="modal-footer">
						<form action="functions/deleteuser_machine.php" name="delete-item" method="POST">
							<input type="hidden" name="id_delete" id="id_delete" value=""/>
							<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
							<button type="submit" class="btn " name="delete-submit" id="delete-submit">Delete</button>
							
							
						</form>
						</div>
					</div>
				</div>
			</div>
			
                <!-- Data table -->
            <div class="container">		
                 <?php echo $xhtmlItem; ?>
            </div>  

        <!-- *******Entry form**************-->
	<form action="functions/newuser_machine.php" method="POST" name="new_item" class="form-inline" id="new_user">
		<div class="entry-form" id="newissue-entryform">
			<strong><p id="titleEditReceiv" >New User and machine</p></strong>
			<div  class = "error " id = "err_Mss"> </div>
			<!--`Roll_no`, `Lot`, `Supplier_Length`, `Mascot_Length`, `Width`, `Note`, `Accept`, `Reject` -->
			<?php echo $xhtmlSelectUser;?>
			<input type="text"  id="machineNo" name="machineNo"  placeholder = "Machine No" class="form-control"/>
			<p>
			<input type="hidden" id="id_hidden"  name="id_hidden" /> 
			<input type="hidden" id="IDCustom"  name="IDCustom" /> 
			<input type="submit" value="Save" name="submit_entryform" id="submit_entryform" class="form-control"/>
			<input type="button" value="Cancel" name="cancel" id="cancel" class="form-control"/> 
			</p>
		
		</div>  
    </form>        
        <?php include_once 'html/emb_js.php';?>
					<?php include_once 'js/user_machine.js';?>

        
    </body>

</html>