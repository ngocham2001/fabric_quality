<?php 
    session_start() ;
    include_once '../define.php';
    include_once PATH_MAIN_FUNCTION.'/conn-login-logout.php';
    $permission=getpermission($_SESSION['user_info']['permission_id'],$conn);
    checkLAB($permission);
	/*  echo '<pre>';
	var_dump($_SESSION);
	echo '</pre>';  */
	//CHOOSE PRINTER
	$xhtmlSelectPrinter = '<select name="Printer_Select" id="Printer_Select" style = "width: 273px;" class="input-sm">
                            <option value="">Choose printer</option>';
	$sqllastrecord="Select printer_IP, machinename from machine_printer WHERE machinename is not null";
	$result=mysqli_query($conn_lab,$sqllastrecord) or die("Could not connect to data");
	while($set=mysqli_fetch_array($result,MYSQLI_ASSOC)){
		$xhtmlSelectPrinter.= "<option value='".$set['printer_IP']."'>".$set['machinename']."</option>";
	}
	$xhtmlSelectPrinter.= "</select>";
	
	
	$idCus = $_GET['idKey'];
	$sql="SELECT `ID`, `CD_No`, `PO_No`, `Quality_No`, `status` FROM `cus_gen_info` WHERE ID = ".$idCus;
			
	$result=mysqli_query($conn_lab,$sql) or die('Could not select cus_gen_info table'.mysqli_error($conn_lab));
	
    $set=mysqli_fetch_array($result,MYSQLI_ASSOC);
	
	$cdCond = $set['CD_No'];
	$poCond = $set['PO_No'];
	$quaCond = $set['Quality_No'];
	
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
					
    $sql="SELECT `ID`, `ID_CUS`, `rollNo`, `lotNo`, `supplierLength`, `machine_no`, `User_name`, `startTime`, `endTime`, `FinishDate`, `Mascot_Length`, `Width`, `Width_use`, `W_Fault`, `DF_Fault`, `LB_Fault`, `O_Fault`, `spots`, `hole`, `connecting`, `W_Fault_Point`, `DF_Fault_Point`, `LB_Fault_Point`, `O_Fault_Point`, `Total_Fault_Point`, `Total_F`, `Note`, `Accept`, `Reject`,`metSupplier`, `RejectInRoll`, `Recheck_confirm`, `Remark`, `Confirm`, `machine_speed`, `tension_level`,  	Divide_shade FROM `fab_gen_info` where id_cus = ".$idCus;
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
		$no++;
		$xhtmlItem.= '<tr>
				<td width = "30px">'.$no.'</td>
				<td width = "100px">Roll: '.$set['rollNo'].'<br/>Lot: '.$set['lotNo'].'<br/>';
				
		if(!empty($set['User_name'])){		
		$xhtmlItem.= 'Machine: '.$set['machine_no'].'<br/>Speed: '.$set['machine_speed'].'<br/>Tension: '.$set['tension_level'];}
		
		$xhtmlItem.='</td>
				<td width = "150px">Supplier: <span class = "error">'.$set['supplierLength'].'</span><br/> M(Supplier): <span class = "error">'.$set['metSupplier'].'</span><br/>';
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
			$xhtmlItem.= 	'Checking name: '.$set['User_name'];
		$xhtmlItem.= 	'</td>
						<td width = "30px" >';
		if($_SESSION['user_info']['permission_name'] =='Supervisor' && empty($set['User_name']))				
			$xhtmlItem.= '<a href="#" onclick = "delItem('.$set['ID'].','.$set['ID_CUS'].')"><img src="../img/del_item.jpg" alt="Del item"/></a>';			
		if($_SESSION['user_info']['permission_name'] =='Supervisor' && !empty($set['User_name']))
			$xhtmlItem.= '<a href="#" onclick = "EditItem('.$set['ID'].','.$set['ID_CUS'].')"><img src="../img/edit-s.png" alt="Edit item"/></a>
						<a href="#" onclick = "PrintItem('.$set['ID'].','.$set['ID_CUS'].')"><img src="../img/print.png" alt="Print"/></a>';			
		$xhtmlItem.= '</td></tr>';
    }
	
	//Chọn số tờ khai có sẵn khi nhập New CD:
	$xhtmlSelectCD =  '<select name="select_E_CDno" id="select_E_CDno" class="input-sm" >
                            <option value="">Choose CD no</option>';
        $query="SELECT distinct CD_No FROM `cus_gen_info` ";
        $result=mysqli_query($conn_lab,$query) or die(mysqli_error($conn_lab));
        while($row=mysqli_fetch_assoc($result)){
            $xhtmlSelectCD.= "<option value='".$row['CD_No']."'>".$row['CD_No']."</option>";
        } 
    $xhtmlSelectCD.='</select>'; 
	
	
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
					<small> 
						Custom Declare no: <?php if(isset($cdCond)) echo '<span class = "error">'.$cdCond.'</span>'; else echo '<span class = "error">Error!</span>';?> 
						&emsp; PO no: <?php if(isset($poCond)) echo '<span class = "error">'.$poCond.'</span>'; else echo '<span class = "error">Error!</span>'?> 
						&emsp; Quality - Color: <?php if(isset($quaCond)) echo '<span class = "error">'.$quaCond.'</span>'; else echo '<span class = "error">Error!</span>'?> 
					</small></h3>
					
                <form action="functions/excel_fabricInspectionRep.php" method="POST">
				
					<input type="hidden" name="cd_hidden" id="cd_hidden" value="<?php echo $cdCond; ?>"/>
					<input type="hidden" name="po_hidden" id="po_hidden" value="<?php echo $poCond; ?>"/>
					<input type="hidden" name="qua_hidden" id="qua_hidden" value="<?php echo $quaCond; ?>"/>
					<input type="hidden" name="idCusGen_hidden" id="idCusGen_hidden" value="<?php echo $idCus; ?>"/>
					
					<button type="submit" name="excel" id="excel" class="btn btn-primary">  Excel </button>
				</form>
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
			
			 <!-- *******Edit Item**************-->
			<div class="entry-form" id="Edit_form">
				<form action="functions/EditInspectionInfo.php" method="POST" name="edit_item" class="form-inline">
					<strong><p id="titleEditInspect"> </p></strong>
					<div  class = "error " id = "err_Edit_Mss"> </div>
					
					Mascot Length:&emsp; <input type="text"  id="Mascot_Length" name="Mascot_Length" style = "width:160px;"/>	
					Width: &emsp;Total: <input type="text" id="TotalWidth" name="TotalWidth" style = "width:75px;"/> Net: <input type="text" id="NetWidth" name="NetWidth" style = "width:72px;"/>
					<hr style="border-top: 1px solid #8c8b8b;">
					Weaving: &emsp;Fault: <input type="text" id="W_Fault" name="W_Fault"  style = "width:60px;"/> Point: <input type="text" id="W_Point" name="W_Point" style = "width:58px;"/>

					Dyeing: &emsp;Fault: <input type="text" id="D_Fault" name="D_Fault"  style = "width:60px;"/> Point: <input type="text" id="D_Point" name="D_Point" style = "width:67px;"/>
					
					Laminate: &emsp;Fault: <input type="text" id="L_Fault" name="L_Fault"  style = "width:50px;"/> Point: <input type="text" id="L_Point" name="L_Point" style = "width:63px;"/>
					
					Other: &emsp;Fault: <input type="text" id="O_Fault" name="O_Fault"  style = "width:60px;"/> Point: <input type="text" id="O_Point" name="O_Point" style = "width:75px;"/>
					<hr style="border-top: 1px solid #8c8b8b;">
					Spots: <input type="text" id="spots" name="spots"  style = "width:30px;"/> Hole: <input type="text" id="hole" name="hole" style = "width:35px;"/>  Connecting: <input type="text" id="connecting" name="connecting" style = "width:38px;"/>
					<hr style="border-top: 1px solid #8c8b8b;">
					Reject in Roll: <input type="text" id="RejectInRoll" name="RejectInRoll"  style = "width:50px;"/> &emsp; Reject: <input type="text" id="Reject" name="Reject" style = "width:62px;"/>
					<hr style="border-top: 1px solid #8c8b8b;">
					
					Speed machine: <input type="text" id="speed" name="speed"  style = "width:35px;"/> Tension level:  <input type="text" id="tension" name="tension"  style = "width:35px;"/>
					LAB cut: <input type="text" id="LABcut" name="LABcut"  style = "width:50px;"/> &emsp; met(Mascot): <input type="text" id="metMascot" name="metMascot"  style = "width:54px;"/>
					Remark:
					<textarea rows="3" class="form-control " id="note" placeholder="Note" name="note"></textarea>
					

					<input type="hidden" name="id_hidden_edit" id="id_hidden_edit" value=""/>
					<input type="hidden" name="id_Cus_hidden_edit" id="id_Cus_hidden_edit" value=""/>
					
					<input type="submit" value="Save Change" name="submitEdit" id="submitEdit" />
					<input type="button" value="Cancel" name="cancel_edit" id="cancel_edit"/> 
				</form>
			</div>
			
			<!--Print item -->
			
			<div class="entry-form" id="Selectprint_form">
				<form action="functions/PrintLabel_sup.php" method="POST" name="new_item" class="form-inline" id="new_user" >
					<strong><p id="titleEditReceiv"> </p></strong>
					<div  class = "error " id = "err_Mss_input"> </div>
					<?php echo $xhtmlSelectPrinter; ?>
					<input type="submit" value="Print" name="submit_Fabric" id="submit_Fabric" class = "btn btn-primary">
					<input type="button" value="Cancel" name="cancel_Print" id="cancel_Print" class = "btn btn-primary"/>
					<input type="hidden" name="id_hidden_print" id="id_hidden_print" value=""/>
					<input type="hidden" name="id_Cus_hidden_print" id="id_Cus_hidden_print" value=""/>
				</form>
		</div>	 
        <?php include_once 'html/emb_js.php';?>
					<?php include_once 'js/inspection_detail_LOT.js';?>

        
    </body>

</html>