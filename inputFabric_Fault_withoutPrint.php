<?php 
    session_start() ;
    include_once '../define.php';
    include_once PATH_MAIN_FUNCTION.'/conn-login-logout.php';
    $permission=getpermission($_SESSION['user_info']['permission_id'],$conn);
    checkLAB($permission);
	date_default_timezone_set("Asia/Bangkok");
	/* echo '<pre>';
	print_r($_SESSION['user_info']['uname']);
	echo '</pre>';   */
	//Get machineNo:
	$sql = "Select machine_no from user_machine where u_name = '".$_SESSION['user_info']['uname']."'";
	//echo $sql;
	$result=mysqli_query($conn_lab,$sql) or die(mysqli_error($conn_lab));
	$row=mysqli_fetch_assoc($result);
	$machineNo = !empty($row['machine_no']) ? $row['machine_no']: '<span class = "error"> Error! </span>';
	
	
	
	$xhtmlSelectCD = '<input type="text" list="cdNo" name="select_CDno" id = "select_CDno" class="input-sm" autocomplete="off" >
							<datalist id="cdNo">
								<option value="">CD no</option>';
        $query="SELECT DISTINCT CD_No FROM `cus_gen_info` ";
        $result=mysqli_query($conn_lab,$query) or die(mysqli_error($conn_lab));
        while($row=mysqli_fetch_assoc($result)){
            $xhtmlSelectCD.= "<option value='$row[CD_No]'";
            $temp = isset($_SESSION['machine']['CDno']) ? $_SESSION['machine']['CDno'] : false;
            if($temp == $row['CD_No']){ $xhtmlSelectCD.= "selected='selected'";}
            $xhtmlSelectCD.= ">$row[CD_No]</option>";
        } 
    $xhtmlSelectCD.='</datalist>';
	
	$xhtmlSelectPO =  '<select name="select_POno" id = "select_POno" class="input-sm"  >
                            <option value="">PO no</option>
					  </select>';
	$xhtmlSelectQuaNo =  '<select name="select_Quano" id = "select_Quano" class="input-sm"  >
                            <option value="">Quality - Color</option>
					  </select>';
	$xhtmlSelectRollNo =  '<input type="text" list="rollNo" name="select_Rollno" id = "select_Rollno" class="input-sm" style = "width:80px" autocomplete="off" >
							<datalist id="rollNo">
								<option value="">Roll no</option>
							</datalist>';
	$xhtmlSelectBatch =  '<select name="select_Batch" id = "select_Batch" class="input-sm"  >
                            <option value="">Lot no</option>
					  </select>';
	
	$xhtmltension_level =  '<select name="tension_level" id = "tension_level" class="input-sm"  >
	 <option value="">Tension</option>';
	
	$xhtmlmachine_speed = '<select name="machine_speed" id = "machine_speed" class="input-sm"  >
                            <option value="">Machine speed</option>';
	for($i=1;$i<=9;$i++){
		
		$xhtmlmachine_speed.= '<option value="'.$i.'"';
		$xhtmltension_level .= '<option value="'.$i.'"';
		if (isset($_SESSION['machine']['speed']) && !empty($_SESSION['machine']['speed']) && $_SESSION['machine']['speed'] == $i){
			$xhtmlmachine_speed.= ' selected ';
		}
		
		if (isset($_SESSION['machine']['level']) && !empty($_SESSION['machine']['level']) && $_SESSION['machine']['level'] == $i){
			
			$xhtmltension_level .= ' selected ';
		}
		
		
		$xhtmlmachine_speed.= '>'.$i.'</option>';
		$xhtmltension_level .= '<option value="'.$i.'">'.$i.'</option>';
	
	}						
	$xhtmlmachine_speed.=  '</select>';
	$xhtmltension_level.= '</select>';
	
		
		//Get closing month/year
	/* $sqllastrecord="Select closingdate from closing WHERE level = '".$permission['level']."' and location= '".$_SESSION['user_info']['location']."' order by closingdate desc limit 1";
	$result=mysqli_query($conn_maintenance,$sqllastrecord) or die(mysqli_error($conn_maintenance));
	$set=mysqli_fetch_array($result,MYSQLI_ASSOC);
	$closingdate=$set['closingdate']; */
		
	
   /* $xhtmlSelectType='';
     $xhtmlSelectType.=  ' */
	
   

    //Display items
	
	
	
	if(isset($_POST['excel'])){
		$textcond=!empty($_POST['textcond'])?mysqli_real_escape_String($conn_lab,$_POST['textcond']):'';
		$typemachine=!empty($_POST['typemachine'])?mysqli_real_escape_String($conn_lab,$_POST['typemachine']):'';	
		header('location:M_Officer_functions/export_excel_sparepart_list.php?textcond='.$textcond.'&typemachine='.$typemachine);
	}


	
	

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
						<form action="" name="delete-item" method="POST">
							<input type="hidden" name="id_delete" id="id_delete" value=""/>
							<button type="button" id = "modal-submit" data-dismiss="modal">OK</button>
							
						</form>
						</div>
					</div>
				</div>
			</div>
            <!-- CONTENT -->
	
                
                
            <div class="container" style="padding-top:15px;">
                <div class="alert alert-success alert-dismissable alert-nonedisplay" id="success-alert">
                    <i class="fa fa-check"></i>
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <b><span id="text-success-message"></span></b>
                </div>
                
                <!--<div class="alert alert-warning alert-dismissable alert-nonedisplay" id="warning-alert" >
                    <i class="fa fa-check"></i>
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <b><span id="text-warning-message"></span></b>
                </div>
                
                <div class="alert alert-danger alert-dismissable alert-nonedisplay" id="danger-alert" >
                    <i class="fa fa-check"></i>
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <b><span id="text-danger-message"></span></b>
                </div>-->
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
						
							<button type="button" class="btn btn-default" data-dismiss="modal">OK</button>
						</div>
					</div>
				</div>
			</div>
			
                <!-- Data table -->
          

        <!-- *******Entry form**************-->
	<form action="functions/newInspection.php" method="POST" name="new_item" class="form-inline" id="new_user" >
		<div class="container">
			<h2>Inspection Information<br/> <small> </small></h2>
			<h5>
				Checking name: <small><?php echo $_SESSION['user_info']['fullname'];?></small>&emsp; / &emsp; Machine no: <small><?php echo $machineNo; ?></small>&emsp; / &emsp; Start: <small><?php echo date("H:i:s Y-m-d");?></small>
			</h5>
			<div id = "titleOfInspection">
				
			</div>
		</div>	
		<div class="container">
		<div  class = "error " id = "err_Mss"> </div>
		<br/>
		<div class = "row select_boxes">
			
			&emsp; <?php echo $xhtmlSelectCD; ?> &emsp; <?php  echo $xhtmlSelectPO;?> &emsp; <?php echo $xhtmlSelectQuaNo;?>  &emsp; <?php  echo $xhtmlSelectRollNo;?> &emsp; <?php  echo $xhtmlSelectBatch;?> 
			
		</div>
		<div id = "table_auto">
		<table  class="table borderless ">
			<!--<tr class = "rowheight">
				<td colspan = "2" >
					&emsp; 
					<input type="text"  id="startT" name="startT"  value = "" style = "width: 70px;" disabled />
					<input type="text"  id="startD" name="startD"  value = "<?php //echo date("");?>" style = "width: 80px;" disabled /> 
					
				</td>
				<td colspan = "3" class="text-right">
					Kết thúc/Finish: &emsp; 
					<input type="text" id="finishT" name="finishT" style = "width: 80px;" disabled />
					<input type="text" id="finishD" name="finishD" style = "width: 80px;"/>
				</td>
			</tr> -->
			
			<tr class = "rowheight">
				<td>
					<input type="hidden" id="Supplier_Length"  name="Supplier_Length" /> 
					<input type="hidden" id="IDCustom"  name="IDCustom" /> 
					<input type="hidden" id="ID_hidden"  name="ID_hidden" /> 
					<input type="hidden" id="QuaNo_hidden"  name="QuaNo_hidden" /> 
					<input type="hidden" id="machineNo"  name="machineNo" value = "<?php echo $machineNo; ?>"/> 
					<input type="hidden" id="start"  name="start" value = "<?php echo date("Y-m-d H:i:s");?>"/> 
					<input type="text" id="Mascot_Length" placeholder="MASCOT length" name="Mascot_Length" style = "width:120px;"  />
				</td>
				<td>
					<input type="text" id="Width" placeholder="Total Width" name="Width" style = "width:100px;"  />
				</td>
				<td>
					<input type="text" id="Width_use" placeholder="Net Width" name="Width_use" style = "width:100px;"  />
				</td>
				<td class="text-right">
					Lab cut:
				</td>
				<td >	
					<input type="text" id="Remark_S" placeholder="" name="Remark_S" style = "width:130px;" value = "0.2"/> 
				</td>
				<td>
					
				</td>
				
			</tr>
			<tr>
			<td colspan = "5" class = "noborder"><h5>Fault Info.</h5></td>
			</tr>
			<tr class = "rowheight">
				<td>
					<p><input type="button" class="btn btn-primary" value="+" name="W_Fault" id="W_Fault" style="width:70px; height: 50px;"/></p>
					<p><input type="button" class="btn btn-primary" value="-" name="W_Fault_sub" id="W_Fault_sub" style="width:70px; height: 50px;"/></p>
					<p class = "text-primary">Weaving</p>
					<input type="hidden" id="W_Fault_hidden"  name="W_Fault_hidden" /> 
					<!--<p>
						
						<input type="button" value="-" name="W_down" id="W_down" style="width:25px;" disabled />
						<input type="text"  id="W_Fault" name="W_Fault"  value="0" style="width:40px;" /> Fault &emsp; 
						<input type="button" value="+" name="W_up_points" id="W_up_points" style="width:25px;"/>
						<input type="button" value="-" name="W_down_points" id="W_down_points" style="width:25px;" disabled />
						<input type="text"  id="W_Fault_Point" name="W_Fault_Point"  value="0" style="width:40px;" /> Point
					</p>-->
				</td>
				<td>
					<p><input type="button" class="btn btn-success" value="+" name="DF_Fault" id="DF_Fault" style="width:70px; height: 50px;"/></p>
					<p><input type="button" class="btn btn-success" value="-" name="DF_Fault_sub" id="DF_Fault_sub" style="width:70px; height: 50px;"/></p>
					<p class = "text-success">Dyeing</p>
					<input type="hidden" id="DF_Fault_hidden"  name="DF_Fault_hidden" /> 
				</td>
				
					<!--<p></p>
					<p>
						<input type="button" value="+" name="DF_up" id="DF_up" style="width:25px;"/>
						<input type="button" value="-" name="DF_down" id="DF_down" style="width:25px;" disabled />
						<input type="text"  id="DF_Fault" name="DF_Fault"  value="0"  style="width:40px;" /> Fault &emsp;
						<input type="button" value="+" name="DF_up_points" id="DF_up_points" style="width:25px;"/>
						<input type="button" value="-" name="DF_down_points" id="DF_down_points" style="width:25px;" disabled />
						<input type="text"  id="DF_Fault_points" name="DF_Fault_points"  value="0"  style="width:40px;" /> Point
					</p>
					
				</td>-->
				<td>
					<p><input type="button" class="btn btn-info" value="+" name="LB_Fault" id="LB_Fault" style="width:70px; height: 50px;"/></p>
					<p><input type="button" class="btn btn-info" value="-" name="LB_Fault_sub" id="LB_Fault_sub" style="width:70px; height: 50px;"/></p>
					<p class = "text-info">Laminate</p>
					<input type="hidden" id="LB_Fault_hidden"  name="LB_Fault_hidden" />
					<!--<p>Laminate</p>
					<p>
						<input type="button" value="+" name="LB_up" id="LB_up" style="width:25px;"/>
						<input type="button" value="-" name="LB_down" id="LB_down" style="width:25px;" disabled />
						<input type="text"  id="LB_Fault" name="LB_Fault"   value="0"  style="width:40px;" /> Fault &emsp; 
						<input type="button" value="+" name="LB_up_points" id="LB_up_points" style="width:25px;"/>
						<input type="button" value="-" name="LB_down_points" id="LB_down_points" style="width:25px;" disabled />
						<input type="text"  id="LB_Fault_points" name="LB_Fault_points"   value="0"  style="width:40px;" /> Point
					</p> -->
				</td>
				<td>
					<p><input type="button" class="btn btn-warning" value="+" name="O_Fault" id="O_Fault" style="width:70px; height: 50px;"/></p>
					
					<p><input type="button" class="btn btn-warning" value="-" name="O_Fault_sub" id="O_Fault_sub" style="width:70px; height: 50px;"/></p>
					
					<p class = "text-warning">Other Fault</p>
					<input type="hidden" id="O_Fault_hidden"  name="O_Fault_hidden" />
					<!--<p>
						<input type="button" value="+" name="O_up" id="O_up" style="width:25px;"/>
						<input type="button" value="-" name="O_down" id="O_down" style="width:25px;" disabled />
						<input type="text"  id="O_Fault" name="O_Fault" value="0"  style="width:40px;" /> Fault &emsp; 
						<input type="button" value="+" name="O_up_points" id="O_up_points" style="width:25px;"/>
						<input type="button" value="-" name="O_down_points" id="O_down_points" style="width:25px;" disabled />
						<input type="text"  id="O_Fault_points" name="O_Fault_points" value="0"  style="width:40px;" /> Point
					</p> -->
				</td>
				<td class="text-right ">
					<p style = "padding-top: 20px;"><input type="text" id="Total_Fault" name="Total_Fault" style = "width:50px;" value="0" disabled /> Total fault</p>
					
					<input type="hidden" id="Total_Fault_hidden"  name="Total_Fault_hidden" />
				</td>
			</tr>
			<tr>
			<td colspan = "5" class = "noborder"><h5>Point Info.</h5></td>
			</tr>
			<tr class = "rowheight">
				<td>
					<p><input type="button" class="btn btn-primary" value="+" name="W_Fault_Point" id="W_Fault_Point" style="width:70px; height: 50px;"/></p>
					<p><input type="button" class="btn btn-primary" value="-" name="W_Fault_Point_sub" id="W_Fault_Point_sub" style="width:70px; height: 50px;"/></p>
					<p class = "text-primary">Weaving</p>
					<input type="hidden" id="W_Point_hidden"  name="W_Point_hidden" />
				</td>
				<td>
					<p><input type="button" class="btn btn-success" value="+" name="DF_Fault_points" id="DF_Fault_points" style="width:70px; height: 50px;"/></p>
					<p><input type="button" class="btn btn-success" value="-" name="DF_Fault_points_sub" id="DF_Fault_points_sub" style="width:70px; height: 50px;"/></p>
					<p class = "text-success">Dyeing</p>
					<input type="hidden" id="DF_Point_hidden"  name="DF_Point_hidden" />
				</td>
				<td>
					<p><input type="button" class="btn btn-info" value="+" name="LB_Fault_points" id="LB_Fault_points" style="width:70px; height: 50px;"/></p>
					<p><input type="button" class="btn btn-info" value="-" name="LB_Fault_points_sub" id="LB_Fault_points_sub" style="width:70px; height: 50px;"/></p>
					<p class = "text-info">Laminate</p>
					<input type="hidden" id="LB_Point_hidden"  name="LB_Point_hidden" />
				</td>
				<td>
					<p><input type="button" class="btn btn-warning" value="+" name="O_Fault_points" id="O_Fault_points" style="width:70px; height: 50px;"/></p>
					<p><input type="button" class="btn btn-warning" value="-" name="O_Fault_points_sub" id="O_Fault_points_sub" style="width:70px; height: 50px;"/></p>
					<p class = "text-warning">Other Fault</p>
					<input type="hidden" id="O_Point_hidden"  name="O_Point_hidden" />
				</td>
				<td class="text-right ">
					<p style = "padding-top: 20px;"><input type="text" id="Total_Fault_points" name="Total_Fault_points" style = "width:50px;" value="0" disabled /> Total Points</p>
					<input type="hidden" id="Total_Point_hidden"  name="Total_Point_hidden" />
				</td>
			</tr> 
			<tr>
				<td>
					<p><input type="button" class="btn btn-secondary" value="+" name="spots" id="spots" style="width:70px; height: 50px;"/></p>
					<p><input type="button" class="btn btn-secondary" value="-" name="spots_sub" id="spots_sub" style="width:70px; height: 50px;"/></p>
					<p class = "text-secondary">Spots</p>
					<input type="hidden" id="spots_hidden"  name="spots_hidden" />
				</td>
				<td>
					<p><input type="button" class="btn btn-dark" value="+" name="hole" id="hole" style="width:70px; height: 50px;"/></p>
					<p><input type="button" class="btn btn-dark" value="-" name="hole_sub" id="hole_sub" style="width:70px; height: 50px;"/></p>
					<p class = "text-dark">Hole</p>
					<input type="hidden" id="hole_hidden"  name="hole_hidden" />
				</td>
				<td>
					<p><input type="button" class="btn btn-light" value="+" name="connecting" id="connecting" style="width:70px; height: 50px;"/></p>
					<p><input type="button" class="btn btn-light" value="-" name="connecting_sub" id="connecting_sub" style="width:70px; height: 50px;"/></p>
					<p class = "text-light">Connecting</p>
					<input type="hidden" id="connecting_hidden"  name="connecting_hidden" />
				</td>
				
				<td colspan = "2" class="text-right">
					<p>Reject in Roll: <input type="text" id="RejectInRoll" name="RejectInRoll" style = "width:50px;" /> 
					</p>
					<p>
					Reject: <input type="text" id="Reject" name="Reject" style = "width:50px;" />
					</p>
				</td>			
			</tr>
			<!--
				<td colspan = "5">
					<p>
						<input type="button" value="+" name="S_up" id="S_up" style="width:25px;"/>
						<input type="button" value="-" name="S_down" id="S_down" style="width:25px;" disabled />
						<input type="text" id="spots" name="spots" value="0" style = "width:40px;" /> Spots
					</p>
					
					<p>
						<input type="button" value="+" name="H_up" id="H_up" style="width:25px;"/>
						<input type="button" value="-" name="H_down" id="H_down" style="width:25px;" disabled />
						<input type="text" id="hole" name="hole" value="0" style = "width:40px;" /> Hole
					</p>
					<p>
						<input type="button" value="+" name="C_up" id="C_up" style="width:25px;"/>
						<input type="button" value="-" name="C_down" id="C_down" style="width:25px;" disabled />
						<input type="text" id="connecting" name="connecting" value="0" style = "width:40px;" /> Connecting
					</p>

					
				</td>-->


			
			<tr class = "rowheight">
				<td colspan = "2">
					<?php echo $xhtmlmachine_speed;?>
				</td>
				<td colspan = "3">
					<?php echo $xhtmltension_level;?>
				
				</td>
			</tr>
			<tr class = "rowheight">
				<td colspan = "5">
					<p>Remark: </p>

					<textarea rows="1" class="form-control " id="note" placeholder="Note" name="note"></textarea>
					
					<h5>Confirm</h5>
					<p><div class = "error_show error" id="confirm"><i>Tôi xác nhận đã kiểm tra mặt phải của vải và cuộn đúng mặt phải vào bên trong của cuộn vải</i></div>	</p>
				</td>
			</tr>
			<tr class = "rowheight">
				<td colspan = "5">
					<!--<input type="submit" value="Print Result" name="submit_Print" id="submit_Print" /> &emsp;-->
					<a href="#" onclick = "choosePrinter()" class = "btn btn-primary">Save and Print</a>
					<input type="submit" value="Save and New" name="submit_Fabric" id="submit_Fabric" /> &emsp;
					<input type="submit" value="Save and Back to list" name="submit_back" id="submit_back" /> &emsp;
					<input type="submit" value="Cancel" name="cancel" id="cancel"/>
				</td>
			</tr>
		</table>
		</div>
			 
		
		</div>  
		
			
    </form>        
        <?php include_once 'html/emb_js.php';?>
					<?php include_once 'js/inputFabric_fault.js';?>

        
    </body>

</html>