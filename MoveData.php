<?php 
    session_start() ;
    include_once '../define.php';
    include_once PATH_MAIN_FUNCTION.'/conn-login-logout.php';
	$permission=getpermission($_SESSION['user_info']['permission_id'],$conn);
    checkLAB($permission);

	   /* echo "<pre>";
		print_r($_SESSION);
		echo "</pre>";   */
	$xhtmlSelectMonth=	'<select id="selectmonth" name="selectmonth">
							<option value="">-- Month --</option>';
	for($i=1;$i<=12;$i++){
		
		$xhtmlSelectMonth.="<option value='$i'";
		$temp = isset($_POST['selectmonth']) ? $_POST['selectmonth'] : false;
            if($temp == $i){ $xhtmlSelectMonth.= " selected='selected'";}
            $xhtmlSelectMonth.=">$i</option>";
	}
	$xhtmlSelectMonth.='</select>';

	$xhtmlSelectYear='<select name="year_Search" id="year_Search" >
							 <option value="">-- Year --</option>';	
	$sql="SELECT distinct year(startTime) as yearForRep FROM `fab_gen_info` WHERE startTime is not NULL and year(startTime)<=YEAR(CURDATE())-1 ";
	$result=mysqli_query($conn_lab,$sql) or die(mysqli_error($conn_lab));
	while($row=mysqli_fetch_array($result,MYSQLI_ASSOC)){
		if(!empty($row['yearForRep'])){
		$xhtmlSelectYear.= "<option value='$row[yearForRep]'";
		$temp = isset($_POST['year_Search']) ? $_POST['year_Search'] : false;
            if($temp == $row['yearForRep']){ $xhtmlSelectYear.= "selected='selected'";}
            $xhtmlSelectYear.= ">$row[yearForRep]</option>";
		}
	} 
    $xhtmlSelectYear.='</select>';
	
	
	
	$xhtmlButton='<a href="functions/export_excel_PRDetail_list.php?p='.urlencode(base64_encode($pr_no)).'" class="btn btn-primary" >Excel</a> &emsp;';
	$xhtmlContent=	'<table class="table table-hover scroll" >
						<thead> 
							<tr>  
								<th width="10px" >';
	if($_SESSION['user_info']['permission_name']=='Procurement' && $_SESSION['user_info']['procurement_receive']==1){
		$xhtmlContent.=	'<input type="checkbox" name="checkAll" id="checkAll"/>';
	}
								
	$xhtmlContent.=				'</th>
								<th width="30px">#</th>  
								<th width="460px"> Description</th>  
								<th width="60px">Unit</th>
								<th width="70px">Qty.</th>								
								<th width="100px">ETD</th>
								<th width="120px">Budget</th>
								<th width="100px">Note</th>
								<th width="170px">Act.</th>
							</tr>
						</thead>
						<tbody>';
		
	//Content from database;
	$PRdetail = array();
	$sql="select id,accountantcode, description, itemname, unit, qty,note, date_format( etd, '%m/%d/%Y' ) AS etd, budget_price, receiveby, divide_status, receivedate, status_delivery, qty_received, qty_received_receiver  from procurement_prdetail where pr_no='".$pr_no."' order by id asc";
	$result=mysqli_query($conn_procurement,$sql) or die(mysqli_error($conn_procurement));
	while($set=mysqli_fetch_array($result,MYSQLI_ASSOC)){
		$PRdetail[$set['id']]['acc'] = $set['accountantcode'];
		$PRdetail[$set['id']]['des'] = $set['description'];
		$PRdetail[$set['id']]['item'] = $set['itemname'];
		$PRdetail[$set['id']]['unit'] = $set['unit'];
		$PRdetail[$set['id']]['qty'] = $set['qty'];
		$PRdetail[$set['id']]['note'] = $set['note'];
		$PRdetail[$set['id']]['etd'] = $set['etd'];
		$PRdetail[$set['id']]['budget'] = $set['budget_price'];
		$PRdetail[$set['id']]['receiveby'] = $set['receiveby'];
		$PRdetail[$set['id']]['divide_status'] = $set['divide_status'];
		$PRdetail[$set['id']]['receivedate'] = $set['receivedate'];
		$PRdetail[$set['id']]['status_delivery'] = $set['status_delivery'];
		$PRdetail[$set['id']]['qty_received'] = $set['qty_received'];
		$PRdetail[$set['id']]['qty_received_receiver'] = $set['qty_received_receiver'];
		$PRdetail[$set['id']]['Deliveried_Qty'] = 0;
	}
	$sql="select id, prdetail_id, file_link from procurement_prdetail_attachfile where pr_no='".$pr_no."'";
	$result=mysqli_query($conn_procurement,$sql) or die(mysqli_error($conn_procurement));
	
	$AttItem=array();
	while($set=mysqli_fetch_array($result,MYSQLI_ASSOC)){
		$PRdetail[$set['prdetail_id']]['file_link'][$set['id']]=$set['file_link'];
	}
	//Get from Petty Cash:
	$sql="select procurement_pettycash.id, procurement_pettycash.id_prdetail, PCNo, sum(Deliveried_Qty) as Deliveried_Qty from procurement_pettycash inner join procurement_prdetail on id_prdetail = procurement_prdetail.id where pr_no='".$pr_no."' group by procurement_pettycash.id, procurement_pettycash.id_prdetail, PCNo";
	$result=mysqli_query($conn_procurement,$sql) or die(mysqli_error($conn_procurement));
	
	while($set=mysqli_fetch_array($result,MYSQLI_ASSOC)){
		$PRdetail[$set['id_prdetail']]['PC'][$set['id']]=$set['PCNo'];
		$PRdetail[$set['id_prdetail']]['Deliveried_Qty'] += $set['Deliveried_Qty'];
	}
	
	//Get from Contract:
	$sql="select id, contractno, id_prdetail from procurement_contractpr where pr_no='".$pr_no."' and contractno not like '%LPP%'";
	$result=mysqli_query($conn_procurement,$sql) or die(mysqli_error($conn_procurement));
	$contractnoTEMP = '';
	while($set=mysqli_fetch_array($result,MYSQLI_ASSOC)){
		$PRdetail[$set['id_prdetail']]['Contract'][$set['id']]=$set['contractno'];
		$contractnoTEMP.="'".$set['contractno']."',";
	}
	$contractCond = !empty($contractnoTEMP)?'('.substr($contractnoTEMP,0,-1).')':'';
	
	//Get Qty Deliveried from procurement_Contractdelivery:
	if(!empty($contractCond)){
		$sql="select prdetail_id, sum(Qty) as Deliveried_Qty from procurement_Contractdelivery where contractno in ".$contractCond." group by prdetail_id";
		$result=mysqli_query($conn_procurement,$sql) or die(mysqli_error($conn_procurement));
		while($set=mysqli_fetch_array($result,MYSQLI_ASSOC)){
			if(isset($PRdetail[$set['prdetail_id']]))
			$PRdetail[$set['prdetail_id']]['Deliveried_Qty'] += $set['Deliveried_Qty'];
		}
	}
	//Get from MR:
	$sql="select procurement_mr.id, procurement_mr.mrno, id_prdetail,qtydelivery from procurement_mr inner join procurement_mr_delivery on id_mr = procurement_mr.id where prno='".$pr_no."'";
	$result=mysqli_query($conn_procurement,$sql) or die(mysqli_error($conn_procurement));
	
	while($set=mysqli_fetch_array($result,MYSQLI_ASSOC)){
		$PRdetail[$set['id_prdetail']]['MR'][$set['id']]=$set['mrno'];
		$PRdetail[$set['id_prdetail']]['Deliveried_Qty'] += $set['qtydelivery'];
	}
//DISPLAY:
	$no=0;$receiveby=0; 
	foreach ($PRdetail as $idprKEY => $idprVAL){
		$no++;
		if(!empty($idprVAL['receiveby'])){ $receiveby++; }
		$budget=!empty($idprVAL['budget_price'])?number_format($idprVAL['budget_price'],2):'';
		$qty=is_int($idprVAL['qty'])?number_format($idprVAL['qty']):number_format($idprVAL['qty'],2);
		$xhtmlContent.=	'<tr>
							<td width="10px" >';
		if($_SESSION['user_info']['permission_name']=='Procurement' && $_SESSION['user_info']['procurement_receive']==1 && empty($idprVAL['receiveby'])){
			$xhtmlContent.=	'<input type="checkbox" name="checklist[]" value="'.$idprKEY.'" id="item-'.$idprKEY.'"/>';
		}					
		$xhtmlContent.=	'</td>
							<td width="30px">'.$no.'</td>
							<td width="460px">'.$idprVAL['des'].' - '.$idprVAL['item'];
		if (!empty($idprVAL['file_link'])){
			foreach($idprVAL['file_link'] as $file_key=>$file_val){
				$dem_file++;
				$xhtmlContent.=	'<br/><a href="'.$file_val.'">Information File: '.$dem_file.'</a>';
			}
		}
		$inPO = 0;
		if (isset($idprVAL['Contract'])){
			foreach ($idprVAL['Contract'] as $contract_key=>$contract_val){
				$inPO ++;
				$xhtmlContent.=	'<br/> In Contract: ';
				$xhtmlContent.=	'<a href = "P_Contract_DisplayItemInreport.php?Cno='.urlencode(base64_encode($contract_val)).'&v='.urlencode(base64_encode($idprKEY)).'">'.$contract_val.'</a> &nbsp; ';	
			}
		}
		if (isset($idprVAL['PC'])){
			$inPO ++;
			$xhtmlContent.=	'<br/> In Cash: ';
			foreach($idprVAL['PC'] as $pc_key=>$pcval){
				$xhtmlContent.=	'<a href = "P_pettycash_DisplayItemInreport.php?pcno='.urlencode(base64_encode($pcval)).'&v='.urlencode(base64_encode($idprKEY)).'">'.$pcval.'</a> &nbsp; ';
			}
		}
		if(isset($idprVAL['MR'])){
			$inPO ++;
			$xhtmlContent.=	'<br/> In MR: ';
			foreach($idprVAL['MR'] as $mr_key=>$mr_val){
				$xhtmlContent.=	'<a href = "P_MRContract_DisplayItemInreport.php?mn='.urlencode(base64_encode($mr_val)).'&v='.urlencode(base64_encode($idprKEY)).'">'.$mr_val.'</a> &nbsp; ';
			}
		}
		//-$idprVAL['qty']
		//$test = $idprVAL['Deliveried_Qty'];
		$xhtmlContent.=	'</td>
						<td width="70px">'.$idprVAL['unit'].'</td>
						<td width="70px" align="right">'.number_format($idprVAL['qty'],2).'</td>
						<td width="80px">'.$idprVAL['etd'].'</td>
						<td width="100px" align="right">'.number_format($idprVAL['budget'],2).'</td>
						<td width="100px">'.$idprVAL['note'].'</td>
						<td width="170px">';
							
			//Hiện biểu tượng Del item khi pr chưa được approve
		if(!empty($idprVAL['status_delivery'])){
			$statusFinish = substr($idprVAL['status_delivery'],0,6);
			if($statusFinish == 'Cancel'){
				$xhtmlContent.='<img src="'.URL_APPLICATION.'/img/canceled.jpg" alt="Canceled item"/>&emsp; ';
			}
			if($statusFinish == 'Finish'){
				$xhtmlContent.='<img src="'.URL_APPLICATION.'/img/complete.png" alt="Task Complete"/>';
			}
		}
		else{
			if($_SESSION['user_info']['permission_name']=='Procurement' && $_SESSION['user_info']['procurement_receive']==1 && !empty($idprVAL['receiveby'])){
				if($inPO == 0){
					$xhtmlContent.='<a href="#" onclick="deleteitem('.$idprKEY.')"><img src="'.URL_APPLICATION.'/img/del_item.jpg" alt="Delete item"/></a> &emsp; ';
				}
				$xhtmlContent.='<a href="#" onclick="Separateitem('.$idprKEY.')"><img src="'.URL_APPLICATION.'/img/divide.png" alt="Separate item"/></a> &emsp;<a href="#" onclick="SeparateManyItem('.$idprKEY.')"><img src="'.URL_APPLICATION.'/img/edit-s.png" alt="Separate item"/></a> &emsp; ';
				if($idprVAL['Deliveried_Qty'] == $idprVAL['qty']){
					$xhtmlContent.='<a href="#" onclick="SetFinish('.$idprKEY.')"><img src="'.URL_APPLICATION.'/img/setfinish.jpg" alt="Set Finish"/></a> &emsp; ';
				}	
			}
		}
				
		$xhtmlContent.='</td></tr>';
	}
		if($receiveby<$no){
			$xhtmlButton.=	'<a href="#"  onclick="additemfunction()" class="btn btn-primary" >Approval</a>';
		}
	$xhtmlContent.='</tbody></table>';
	
		
	
	//Approval items
	
	if(isset($_POST['submit_issue'])){
	
		$prdetail_id = $_POST['checklist'];
		$appdate = $_POST['appdate'];
		foreach($prdetail_id as $key => $value){
			//Update receiveby and receivedate
			$sqlupdate="UPDATE `procurement_prdetail` SET `Receiveby` = '".$_SESSION['user_info']['fullname']."', Receivedate = '".$appdate."' WHERE id=".$value;
			mysqli_query($conn_procurement,$sqlupdate) or die(mysqli_error($conn_procurement));
			
			//Insert into followup table		
			$sqlfollowup="INSERT INTO `followup`(`id`, `logon_id`, `uname`, `table`, `action`, `on`) VALUES (NULL,".$_SESSION['user_info']['logon_id'].",'".$_SESSION['user_info']['fullname']."','procurement_prdetail','Approval item in id:".$value." on ".$appdate."',CURRENT_TIMESTAMP())";
			mysqli_query($conn, $sqlfollowup) or die ("Could not connect to followup table! ". mysqli_error($conn));
			$_SESSION['procurement']['prlist_year'] = substr($pr_no,-4,4);
			header('location:P_pr_detail_list.php?fmess=3&p='.urlencode(base64_encode($pr_no)));
		}
		
	}
	//Delete item in pr
	
	if(isset($_POST['delete-submit'])) {
		$id_delete=$_POST['id_delete'];
		$submit_type=$_POST['submit_type'];
		if($submit_type == "Delete"){
			header('location:functions/P_delete_item_inPR.php?id_delete='.urlencode(base64_encode($id_delete)));
			exit();
		}
		if($submit_type == "Separate"){
			header('location:functions/P_separate_item_inPR.php?id_delete='.urlencode(base64_encode($id_delete)));
			exit();
		}
		if($submit_type == "Set Finish"){
			header('location:functions/P_set_Finishitem_inPR.php?id_delete='.urlencode(base64_encode($id_delete)));
			exit();
		}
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
                <h2>Purchasing Request <small><?php echo $pr_no;?></small></h2>
				<p>
					<form action="" method="POST">
					
						<span class='pull-right'>
						
						<?php echo $xhtmlSelectMonth ; ?>
						<?php echo $xhtmlSelectYear ; ?>
						<button class="btn btn-default" type="submit" name="search" id="search">
							<span class="glyphicon glyphicon-search"></span>
						</button>
						
						</span>
					</form>
				</p>
            </div>
                
                <!-- Message box -->
            <div class="container" style="padding-top:15px;">
                <div class="alert alert-success alert-dismissable alert-nonedisplay" id="success-alert">
                    <i class="fa fa-check"></i>
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <b><span id="text-success-message"></span></b>
                </div>
			</div>
			<div class="alert alert-danger alert-dismissable alert-nonedisplay" id="danger-alert" >
				<i class="fa fa-check"></i>
				<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
				<b><span id="text-danger-message"></span></b>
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
							<input type="hidden" name="submit_type" id="submit_type" value=""/>
							<button type="button" class="btn btn-default" id="cancelbutton" data-dismiss="modal">Cancel</button>
							<button type="submit" class="btn " name="delete-submit" id="delete-submit">Confirm</button>
						</form>
						</div>
					</div>
				</div>
			</div>
			
			
                <!-- Data table -->
			<form action="" name="approval" method="POST">	
			<div class="container">
			<?php 
				echo $xhtmlContent;
			?>

			</div>
			<!-- *******Entry form**************-->
			<div class="entry-form" id="approval-form">
				
					<label id="additem-label">Approval selected items</label><br/>
					<input type="text" name="appdate" id="appdate" placeholder="Approval date: YYYY-MM-DD"/>
					<input type="submit" value="Approval" name="submit_issue" id="submit_issue"/>
					<input type="button" value="Cancel" name="cancel" id="cancel"/>
				
			</div>
            </form>
          
			<!-- *******Entry form**************-->
			<div class="entry-form" id="separate-form">
				<form action="P_separate_many_item.php" name="approval" method="POST">	
					<label id="additem-label">Number items divide: </label><br/>
					<input type="text" name="numberOfItem" id="numberOfItem" placeholder="Number of items"/>
					<input type="hidden" name="id_to_separate" id="id_to_separate"/>
					<input type="submit" value="Separate" name="submit_separate" id="submit_separate"/>
					<input type="button" value="Cancel" name="cancel_separate" id="cancel_separate"/>
				</form>
			</div>
        <?php include_once 'html/emb_js.php';?>
		<?php include_once 'js/MoveData.js';?>

        
    </body>

</html>
