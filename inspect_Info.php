<?php 
    session_start() ;
    include_once '../define.php';
    include_once PATH_MAIN_FUNCTION.'/conn-login-logout.php';
    $permission=getpermission($_SESSION['user_info']['permission_id'],$conn);
    checkLAB($permission);
	/*  echo '<pre>';
	var_dump($_SESSION);
	echo '</pre>';  */
	

	/* */
	
    $xhtmlItem='';

    //Display items
	$xhtmlItem = '<table class="table table-hover scroll" >
                    <thead> 
                        <tr>  
							<th width = "30px" >No</th>
							<th width = "120px" >Roll no<br/>/Lot no</th>
                            <th width = "150px" >Length<br/>A./Reject</th>  
                            <th width = "150px" >Width</th>  
                            <th width = "250px" >Fault/Point</th>  
                            <th width = "150px" >Fault Detail</th>  
                            <th width = "150px" >Divide shade</th>  
                            <th width = "170px" >Remark</th>  
							<th width = "30px" ></th>';  
                            
  $xhtmlItem.= '</tr>
						
                    </thead>
                    <tbody style="border:solid;">  ';
					
    $sql="SELECT `ID`, `ID_CUS`, `rollNo`, `lotNo`, `supplierLength`, `machine_no`, `User_name`, `startTime`, `endTime`, `FinishDate`, `Mascot_Length`, `Width`, `Width_use`, `W_Fault`, `DF_Fault`, `LB_Fault`, `O_Fault`, `spots`, `hole`, `connecting`, `W_Fault_Point`, `DF_Fault_Point`, `LB_Fault_Point`, `O_Fault_Point`, `Total_Fault_Point`, `Total_F`, `Note`, `Accept`, `Reject`, `RejectInRoll`, `Recheck_confirm`, `Remark`, `Confirm`, `machine_speed`, `tension_level`,  	Divide_shade FROM `fab_gen_info` where 1";
	if($_SESSION['user_info']['permission_name'] =='Officer') $sql.=" and user_name = '".$_SESSION['user_info']['fullname']."' ";
    /* if(isset($_POST['search'])){
        $textcond=mysqli_real_escape_String($conn_lab,$_POST['textcond']);
        $CDno=mysqli_real_escape_String($conn_lab,$_POST['select_CDno']);
        if(!empty($CDno)) {$sql.=" and `CD_No` ='".$CDno."'";}
        if(!empty($textcond)) {
            $sql.="AND (upper(PO_No) LIKE '%".$textcond."%'
                        OR upper(`Quality_No`) LIKE '%".$textcond."%') ";}
    } */


    $sql.=" ORDER BY fab_gen_info.`ID` ASC ";
	//echo $sql;
//echo $sql;
    $result=mysqli_query($conn_lab,$sql) or die('Could not select cus_gen_info table'.mysqli_error($conn_lab));
    $no=0;
	
    while ($set=mysqli_fetch_array($result,MYSQLI_ASSOC))  {
		
		$sqlcusGen="SELECT `ID`, `CD_No`, `PO_No`, `Quality_No`, `status` FROM `cus_gen_info` WHERE ID = ".$set['ID_CUS'];
			
		$resultcusGen=mysqli_query($conn_lab,$sqlcusGen) or die('Could not select cus_gen_info table'.mysqli_error($conn_lab));
		
		$setcusGen=mysqli_fetch_array($resultcusGen,MYSQLI_ASSOC);
		
		$cdCond = $setcusGen['CD_No'];
		$poCond = $setcusGen['PO_No'];
		$quaCond = $setcusGen['Quality_No']; 
		$no++;
		$xhtmlItem.= '<tr>
				<td width = "30px">'.$no.'</td>
				<td width = "100px">Roll: '.$set['rollNo'].'<br/>Lot: '.$set['lotNo'].'<br/>';
				
		if(!empty($set['User_name'])){		
		$xhtmlItem.= 'Machine: '.$set['machine_no'].'<br/>Speed: '.$set['machine_speed'].'<br/>Tension: '.$set['tension_level'];}
		
		$xhtmlItem.='</td>
				<td width = "150px">Supplier: <span class = "error">'.$set['supplierLength'].'</span><br/>';
		if(!empty($set['User_name'])){
			$xhtmlItem.='MASCOT: <span class = "error">'.$set['Mascot_Length'].'</span>';
			if($set['supplierLength']>$set['Mascot_Length']){	
				$excess = $set['supplierLength']-$set['Mascot_Length'];
				$xhtmlItem.= '<br/><span class = "error">Missing: '.number_format($excess,2).'</span>';
			}
			elseif($set['supplierLength']<$set['Mascot_Length']){	
				$missing = $set['Mascot_Length']-$set['supplierLength'];
				$xhtmlItem.= '<br/><span class = "error">Excess: '.number_format($missing,2).'</span>';
			}
		
		$xhtmlItem.= 	'<br/>Reject in roll: <span class = "error">'.$set['RejectInRoll'].'</span><br/>Reject: <span class = "error">'.$set['Reject'].'</span><br/>Accept: <span class = "error">'.$set['Accept'].'</span>';	
	}	
	
		$xhtmlItem.= 	'</td>
						<td width = "150px">';
		if(!empty($set['User_name']))				
			$xhtmlItem.= 	'Total W.: '.$set['Width'].'<br/> Net width: '.$set['Width_use'];
						
		$xhtmlItem.= 	'</td>
		
						<td width = "250px">';
						
		if($set['W_Fault']>0 || $set['W_Fault_Point']>0)	$xhtmlItem.='<span class = "error">(Weaving)</span>&emsp;Fault: '.$set['W_Fault'].' / Point: '.$set['W_Fault_Point'];
		
		if($set['DF_Fault']>0 || $set['DF_Fault_Point']>0)	$xhtmlItem.='<span class = "error"><br/>(Dyeing)</span>&emsp;Fault: '.$set['DF_Fault'].' / Point: '.$set['DF_Fault_Point'];
		
		if($set['LB_Fault']>0 || $set['LB_Fault_Point']>0)	$xhtmlItem.='<span class = "error"><br/>(Laminate)</span>&emsp;Fault: '.$set['LB_Fault'].' / Point: '.$set['LB_Fault_Point'];
		
		if($set['O_Fault']>0 || $set['O_Fault_Point']>0)	$xhtmlItem.='<span class = "error"><br/>(Other)</span>&emsp;Fault: '.$set['O_Fault'].' / Point: '.$set['O_Fault_Point'];
		if($set['Total_F']>0 || $set['Total_Fault_Point']>0)
		$xhtmlItem.= '<span class = "error"><br/>(Total Fault: )</span>&emsp;'.$set['Total_F'].' / Total Point: '.$set['Total_Fault_Point'];
		
		$xhtmlItem.= 	'</td>
						 <td width = "120px">';
		if($set['spots']>0)	$xhtmlItem.= 'Spots: '.$set['spots'].'<br/';			
		if($set['hole']>0)	$xhtmlItem.= 'Hole: '.$set['hole'].'<br/';			
		if($set['connecting']>0) $xhtmlItem.= 'Connecting: '.$set['connecting'].'<br/';				
//`spots_F`, `hole_F`, `bigFB_F`, `smallFB_F`, `Connecting_F`, `Wrinkle_F`, `Total_F`, `Recheck_Confirm`, `Remark`
		$xhtmlItem.= 	'</td>
						<td width = "150px" >';
		if($_SESSION['user_info']['permission_name'] =='Officer')	
			$xhtmlItem.= $set['Divide_shade'];
		if($_SESSION['user_info']['permission_name'] =='Supervisor' && empty($set['Divide_shade']) && !empty($set['User_name']))
			$xhtmlItem.= '<a href="#" onclick="AddDivideShade('.$set['ID'].','.$set['ID_CUS'].')">Add Divide shade</a>';
		if($_SESSION['user_info']['permission_name'] =='Supervisor' && !empty($set['Divide_shade']))
		 $xhtmlItem.= $set['Divide_shade'].'<br/> <a href="#" onclick="EditDivideShade('.$set['ID'].','.$set['ID_CUS'].')">Edit</a>';
		$xhtmlItem.= 	'</td>
						<td width = "170px" >'.$set['Note'];
		if(!empty($set['User_name']))					
			$xhtmlItem.= 	'CD no: '.$cdCond.' <br/>PO no: '.$poCond.'<br/>Quality-Color: '.$quaCond;
		$xhtmlItem.= 	'</td>
						<td width = "30px" >';
		if($_SESSION['user_info']['permission_name'] =='Supervisor' && empty($set['User_name']))				
			$xhtmlItem.= '<a href="#" onclick = "delItem('.$set['ID'].','.$set['ID_CUS'].')"><img src="../img/del_item.jpg" alt="Del item"/></a>';			
		$xhtmlItem.= '</td></tr>';
    }
	
	
	
	//Chọn số tờ khai có sẵn khi nhập New CD:
	$xhtmlSelectCD =  '<select name="select_E_CDno" id="select_E_CDno" class="input-sm" >
                            <option value="">Choose CD no</option>';
        $query="SELECT distinct CD_No FROM `cus_gen_info`";
        $result=mysqli_query($conn_lab,$query) or die(mysqli_error($conn_lab));
        while($row=mysqli_fetch_assoc($result)){
            $xhtmlSelectCD.= "<option value='".$row['CD_No']."'>".$row['CD_No']."</option>";
        } 
    $xhtmlSelectCD.='</select>'; 
	
	
	if(isset($_POST['excel'])){
		$textcond=!empty($_POST['textcond'])?mysqli_real_escape_String($conn_lab,$_POST['textcond']):'';
		$typemachine=!empty($_POST['typemachine'])?mysqli_real_escape_String($conn_lab,$_POST['typemachine']):'';	
		header('location:M_Officer_functions/export_excel_sparepart_list.php?textcond='.$textcond.'&typemachine='.$typemachine);
	}
	
	if(isset($_POST['delete-submit'])){
		$idKey = $_POST['id_delete'];
		$idCus = $_POST['idCus_delete'];
		header('location:functions/delItemInFab.php?i='.$idKey.'&iC='.$idCus);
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
            <!-- CONTENT -->
            <div class="container">
                <h3>FABRIC INSPECTION INFORMATION <br/> 
					<small> Checking name: <?php echo $_SESSION['user_info']['fullname'];?> </small></h3>
			
                   <!-- <span class='pull-right'>
                        <?php
                           // echo $xhtmlSelectType;
                        ?>
                        <input type="text" name="textcond" <?php //if(!empty($_POST['textcond'])){echo "value=".$_POST['textcond'];} ?> size="30"/>
                        <button class="btn btn-default" type="submit" name="search">
                            <span class="glyphicon glyphicon-search"></span>
                        </button>
                        <!-- <button type="submit" name="search" value="Search"/> 
                    </span>
                -->
            </div>
                
                <!-- Message box -->
            <div class="container" style="padding-top:15px;">
                <div class="alert alert-success alert-dismissable alert-nonedisplay" id="success-alert">
                    <i class="fa fa-check"></i>
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <b><span id="text-success-message"></span></b>
                </div>
                
                <!-- <div class="alert alert-warning alert-dismissable alert-nonedisplay" id="warning-alert" >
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
						<form action="" name="delete-item" method="POST">
							<input type="hidden" name="id_delete" id="id_delete" value=""/>
							<input type="hidden" name="idCus_delete" id="idCus_delete" value=""/>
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
			<div class="entry-form" id="newissue-entryform">
				<form action="functions/addDivideShade.php" method="POST" name="new_item" class="form-inline" id="new_user">
					<strong><p id="titleEditReceiv"> </p></strong>
					<div  class = "error " id = "err_Mss"> </div>
					
					<input type="text" class="form-control " id="DivideShade" placeholder=	"Chia ánh màu" name="DivideShade" />	

					<input type="hidden" name="id_hidden" id="id_hidden" value=""/>
					<input type="hidden" name="id_Cus_hidden" id="id_Cus_hidden" value=""/>
					
					<input type="submit" value="Save" name="submit_entryform" id="submit_entryform" />
					<input type="button" value="Cancel" name="cancel" id="cancel"/> 
				</form>
			</div>      
        <?php include_once 'html/emb_js.php';?>
					<?php include_once 'js/inspection_detail_LOT.js';?>

        
    </body>

</html>