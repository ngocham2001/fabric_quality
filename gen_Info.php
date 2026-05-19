<?php 
    session_start() ;
    include_once '../define.php';
    include_once PATH_MAIN_FUNCTION.'/conn-login-logout.php';
    $permission=getpermission($_SESSION['user_info']['permission_id'],$conn);
    checkLAB($permission);
	 /*  echo '<pre>';
	var_dump($_SESSION);
	echo '</pre>';  */
	 
	
    $xhtmlSelectType='';
     $xhtmlSelectType.=  '<select name="select_CDno" id="select_CDno" class="input-sm" >
                            <option value="">Choose CD no</option>';
        $query="SELECT distinct CD_No FROM `cus_gen_info`";
		if($_SESSION['user_info']['permission_name'] =='Officer'){
			$query = "SELECT distinct CD_No FROM `cus_gen_info` inner join `fab_gen_info` on `cus_gen_info`.id = ID_CUS WHERE user_name = '".$_SESSION['user_info']['fullname']."' ";
		}
        $result=mysqli_query($conn_lab,$query) or die(mysqli_error($conn_lab));
        while($row=mysqli_fetch_assoc($result)){
            $xhtmlSelectType.= "<option value='$row[CD_No]'";
            $temp = isset($_POST['select_CDno']) ? $_POST['select_CDno'] : false;
            if($temp == $row['CD_No']){ $xhtmlSelectType.= "selected='selected'";}
            $xhtmlSelectType.= ">$row[CD_No]</option>";
        } 
    $xhtmlSelectType.='</select>'; 
	
	 $xhtmlSelectUnit='';
     $xhtmlSelectUnit.=  '<select name="select_unit" id="select_unit"  class="input-sm" >
                            <option value="">Unit</option>
                            <option value="m">m</option>
                            <option value="Kg">Kg</option>
						</select>';
    $xhtmlItem='';

    //Display items
	$xhtmlItem = '<table class="table table-hover scroll" width="100%" >
                    <thead> 
                        <tr>  
							<th width="30px">No</th>
							<th width="70px"></th>
                            <th width="500px">CD no/PO no </th>  
                            <th width="150px">Quality</th>  
                            <th width="100px">Unit to Print</th>  
                            <th width="250px">Action</th> 
                        </tr>
                    </thead>
                    <tbody style="border:solid;">  ';
	if($_SESSION['user_info']['permission_name'] =='Officer'){
		$sql="SELECT `cus_gen_info`.ID, `CD_No`, `PO_No`, `Quality_No`, `UnittoPrint` FROM `cus_gen_info` inner join `fab_gen_info` on `cus_gen_info`.id = ID_CUS WHERE user_name = '".$_SESSION['user_info']['fullname']."' " ;
		if(isset($_POST['search'])){
			$textcond=mysqli_real_escape_String($conn_lab,$_POST['textcond']);
			$CDno=mysqli_real_escape_String($conn_lab,$_POST['select_CDno']);
			if(!empty($CDno)) {$sql.=" and `CD_No` ='".$CDno."'";}
			if(!empty($textcond)) {
				$sql.="AND (upper(PO_No) LIKE '%".$textcond."%'
							OR upper(`Quality_No`) LIKE '%".$textcond."%'
							OR upper(`CD_No`) LIKE '%".$textcond."%') ";}
		}
		

		$sql.="group by CD_No,PO_No,Quality_No ORDER BY `cus_gen_info`.ID DESC ";
	}	
	elseif($_SESSION['user_info']['permission_name'] =='Supervisor'){
		$sql="SELECT ID,`CD_No`, `PO_No`, `Quality_No`,`UnittoPrint`  FROM `cus_gen_info` WHERE 1 " ;
		if(isset($_POST['search'])){
			$textcond=mysqli_real_escape_String($conn_lab,$_POST['textcond']);
			$CDno=mysqli_real_escape_String($conn_lab,$_POST['select_CDno']);
			if(!empty($CDno)) {$sql.=" and `CD_No` ='".$CDno."'";}
			if(!empty($textcond)) {
				$sql.="AND (upper(PO_No) LIKE '%".$textcond."%'
							OR upper(`Quality_No`) LIKE '%".$textcond."%' 
							OR upper(`CD_No`) LIKE '%".$textcond."%') ";}
		}
		

		$sql.="group by CD_No,PO_No,Quality_No ORDER BY `cus_gen_info`.ID DESC ";
		//echo $sql;
	//echo $sql;
	}
	$result=mysqli_query($conn_lab,$sql) or die('Could not select cus_gen_info table'.mysqli_error($conn_lab));
	
	$ItemArr = array();
	while ($set=mysqli_fetch_array($result,MYSQLI_ASSOC))  {
		$ItemArr[$set['CD_No']][$set['PO_No']][$set['ID']]['QualityNo'] = $set['Quality_No'];
		$ItemArr[$set['CD_No']][$set['PO_No']][$set['ID']]['UnittoPrint'] = $set['UnittoPrint'];
	}
	$no=0;
		/* echo '<pre>';
		print_r($ItemArr);
		echo '</pre>';  */
	
	foreach($ItemArr as $cdKey => $cdVal){	//Số tờ khai
		$no++;$subno = 0;
		$xhtmlItem.= '<tr class = "expandheader_'.$cdKey.'">
						<td width="30px"><h5>'.$no.'</h5></td>
						<td width="70px"> <a href = "#"><span class="text-primary " onclick="show_hide_Detail(\'expandcontent_'.$cdKey.'\')"> +</span> </a></td>
						<td width="500px">'.$cdKey.'</td>
						<td width="150px"></td>
						<td width="100px"></td>
						<td width="250px"><a href = "functions/export_excel_allItem_byCD.php?id='.$cdKey.'"><img src="'.URL_APPLICATION.'/img/download.png"/></a></td> 
					  </tr>';
		foreach($cdVal as $poKey => $poVal){ //Số đơn hàng
			
			foreach($poVal as $idKey => $idVal){ //Số chất lượng
				$subno++;

					// if(empty($idVal['ScrollNo']) && empty($idVal['BatchNo'])){
						/*
				else{
					$no++;  = 0;
					$subno++;
					$xhtmlItem.= '<tr  class = "expandheader_'.$cdKey.'_'.$poKey.'_'.$quaKey.'">
									<td width="50px">'.$no.' </td>
									<td width="25px"> </td>
									<td width="300px">'.$cdKey.'</td>
									<td width="150px">'.$poKey.'</td>
									<td width="250px">'.$quaKey.'</td>
									
									<td width="100px"></td>
									<th width="350px"></th> 
								</tr>'; */
					//foreach ($quaVal as $idKey => $idVal){
						//echo 'Quality: '.$quaVal;
					$xhtmlItem.= '<tr class = "expandcontent_'.$cdKey.'">
									<td class="text-right">'.$subno.'</td>
									<td class="text-right">'.$poKey.'</td>
									<td><a href ="inspection_detail_LOT.php?idKey='.$idKey.'">'.$idVal['QualityNo'].'</a></td>
									<td></td>
									<td class="text-right">'.$idVal['UnittoPrint'].'</td>
									<td class="text-right" width="250px">';
					if($_SESSION['user_info']['permission_name'] =='Supervisor'){
						$xhtmlItem.= '<a href = "functions/excel_fabricInspectionRep.php?cd='.$cdKey.'&po='.$poKey.'&qua='.$idVal['QualityNo'].'&idCus='.$idKey.'"><img src="'.URL_APPLICATION.'/img/download.png"/></a> &emsp; <a href="#" onclick = "AddRoll('.$idKey.')"><img src="../img/plus.png" alt="Add item"/></a> &emsp; <a href="#" onclick = "ImportItem('.$idKey.')"><img src="../img/att.jpg" alt="Import item"/></a> &emsp; <a href="#" onclick = "EditInfo('.$idKey.')"><img src="../img/edit-s.png" alt="Edit Roll Info."/></a> &emsp; <a href="#" onclick = "delInfo('.$idKey.')"><img src="../img/del_item.jpg" alt="Del item"/></a>';
					}
					$xhtmlItem.= '</td> 
									</tr>';
					} 
				}
			}
		$xhtmlItem.='</tbody></table>';
			/* $xhtmlItem.= '<tr>
							<td width = "40px">'.$no.'</td>
							<td width = "150px">'.$set['CD_No'].'</td>
							<td width = "120px">'.$set['PO_No'].'</td>
							<td width = "150px">'.$set['Quality_No'].'</td>
							<td ></td>
						  </tr>'; */
		
    //} 
	
	//Chọn số tờ khai có sẵn khi nhập New CD:
	$xhtmlSelectCD =  '<select name="select_E_CDno" id="select_E_CDno" class="input-sm" >
                            <option value="">Choose CD no</option>';
        $query="SELECT distinct CD_No FROM `cus_gen_info`";
        $result=mysqli_query($conn_lab,$query) or die(mysqli_error($conn_lab));
        while($row=mysqli_fetch_assoc($result)){
            $xhtmlSelectCD.= "<option value='".$row['CD_No']."'>".$row['CD_No']."</option>";
        } 
    $xhtmlSelectCD.='</select>'; 
	
	if(isset($_POST['delete-submit'])){
		$idKey = $_POST['id_delete'];
		header('location:functions/delItemInGEN.php?i='.$idKey);
	}
	/* 
	if(isset($_POST['excel'])){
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
                <h2>GENERAL INFORMATION</h2>
                <form action="" method="POST">
                    <?php if($permission['level']=='Supervisor'){ ?>
                         <a href="#" class="btn btn-primary" onclick="entrydata();">New CD</a>
						 <a href="download/Template PackingList.xlsx" class="btn btn-primary">Get Template PackingList file</a>
                    <?php } ?>
					<!--<button type="submit" name="excel" id="excel" class="btn btn-primary">  Excel </button>-->
                    <span class='pull-right'>
                        <?php
                            echo $xhtmlSelectType;
                        ?>
                        <input type="text" name="textcond" <?php if(!empty($_POST['textcond'])){echo "value=".$_POST['textcond'];} ?> size="15"/>
                        <button class="btn btn-default" type="submit" name="search">
                            <span class="glyphicon glyphicon-search"></span>
                        </button>
                        <!-- <button type="submit" name="search" value="Search"/> -->
                    </span>
                </form>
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
							<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
							<button type="submit" class="btn " name="delete-submit" id="delete-submit">Delete</button>
						</form>
						</div>
					</div>
				</div>
			</div>
			
			<!--Import Item -->
			
			<div class="entry-form" id="uploadfile-form">
				<form action="functions/importItem.php" enctype="multipart/form-data" name="upload_file" method="POST">
								   
					<p><strong>Upload file: </strong></p>
					<p>
					<input type="file" name="choose_file" id="choose_file"/>
					<input type="hidden" name="idCus_hidden" id="idCus_hidden" value=""/>
					</p>
					<p>
					<input type="submit" value="Import Item" name="uploadfile" id="uploadfile"/>
					<input type="button" value="Cancel" name="cancelupload" id="cancelupload"/>
					</p>
				</form>
			</div>
			
			
                <!-- Data table -->
            <div class="container">	
				
					<?php echo $xhtmlItem; ?>
				 
            </div>  

        <!-- *******Entry form**************-->
			<div class="entry-form" id="newissue-entryform">
				<form action="functions/newCustomD.php" method="POST" name="new_item" class="form-inline" id="new_user">
					<strong><p id="titleEditReceiv"> </p></strong>
					<div  class = "error " id = "err_Mss"> </div>
					<input type="radio" name="choose_cd" id="choose_cd1" value="Exists CDNo"> <span class = "labelForRadio">Exist Custom &emsp;</span>
					
					<input type="radio" name="choose_cd" value="New CDNo" id="choose_cd2"> <span class = "labelForRadio">New Custom
					
					<br></span>

					<?php echo $xhtmlSelectCD;?>
					<input type="text" class="form-control " id="CDno" name="CDno"  placeholder = "Số tờ khai/CD no" />
					
					<input type="text" class="form-control " id="POno" placeholder=	"Số PO/PO no" name="POno" style = "width:100px;"/>	
					
					<input type="text" class="form-control " id="QuaNo" placeholder="Chất lượng/Quality" name="QuaNo" style = "width:100px;"/>		
					<input type="hidden" name="id_hidden" id="id_hidden" value=""/>
					<!--<input type="hidden" name="cdNo_hidden" id="cdNo_hidden" value=""/>
					<input type="hidden" name="poNo_hidden" id="poNo_hidden" value=""/>
					<input type="hidden" name="quaNo_hidden" id="quaNo_hidden" value=""/>-->
					<?php echo $xhtmlSelectUnit; ?><br/>
					<input type="submit" value="Save" name="submit_entryform" id="submit_entryform" />
					<input type="button" value="Cancel" name="cancelupload" id="cancel"/> 
				</form>
			</div>      
        <!-- *******Add item into FABRIC table**************-->
			<div class="entry-form" id="addNewroll">
				<form action="functions/newRoll.php" method="POST" name="newRoll" class="form-inline" id="newRoll">
					<h5> Add New item</h5><p id="newItemtitle"></p>
					<div  class = "error " id = "err_Mss"> </div>
			
					<input type="text" class="form-control " id="rollNo" name="rollNo"  placeholder = "Roll no" style = "width: 135px;" />
					
					<input type="text" class="form-control " id="lotNo" placeholder=	"Lot no" name="lotNo" style = "width: 135px;"/>	
					
					<input type="text" class="form-control " id="supplierLength" placeholder="Supplier Length" name="supplierLength" style = "width: 135px;"/>
					<input type="text" class="form-control " id="metSupplier" placeholder="Met Supplier" name="metSupplier" style = "width: 135px;"/>
					
					<input type="hidden" name="idforRoll_hidden" id="idforRoll_hidden" value=""/>
					<!--<input type="hidden" name="cdNo_hidden" id="cdNo_hidden" value=""/>
					<input type="hidden" name="poNo_hidden" id="poNo_hidden" value=""/>
					<input type="hidden" name="quaNo_hidden" id="quaNo_hidden" value=""/>-->
					
					<input type="submit" value="Save" name="submit_roll" id="submit_roll" />
					<input type="button" value="Cancel" name="cancelRoll" id="cancelRoll"/> 
				</form>
			</div>          
        <?php include_once 'html/emb_js.php';?>
					<?php include_once 'js/gen_info.js';?>

        
    </body>

</html>