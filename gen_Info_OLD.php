<?php 
    session_start() ;
    include_once '../define.php';
    include_once PATH_MAIN_FUNCTION.'/conn-login-logout.php';
    $permission=getpermission($_SESSION['user_info']['permission_id'],$conn);
    checkLAB($permission);
	/* echo '<pre>';
	var_dump($_SESSION);
	echo '</pre>'; */
	
		
		//Get closing month/year
	/* $sqllastrecord="Select closingdate from closing WHERE level = '".$permission['level']."' and location= '".$_SESSION['user_info']['location']."' order by closingdate desc limit 1";
	$result=mysqli_query($conn_maintenance,$sqllastrecord) or die(mysqli_error($conn_maintenance));
	$set=mysqli_fetch_array($result,MYSQLI_ASSOC);
	$closingdate=$set['closingdate']; */
		
	
    $xhtmlSelectType='';
     $xhtmlSelectType.=  '<select name="select_CDno" class="input-sm" >
                            <option value="">Choose CD no/tờ khai</option>';
        $query="SELECT distinct CD_No FROM `cus_gen_info`";
        $result=mysqli_query($conn_lab,$query) or die(mysqli_error($conn_lab));
        while($row=mysqli_fetch_assoc($result)){
            $xhtmlSelectType.= "<option value='$row[CD_No]'";
            $temp = isset($_POST['select_CDno']) ? $_POST['select_CDno'] : false;
            if($temp == $row['CD_No']){ $xhtmlSelectType.= "selected='selected'";}
            $xhtmlSelectType.= ">$row[CD_No]</option>";
        } 
    $xhtmlSelectType.='</select>'; 
	
    $xhtmlItem='';

    //Display items
	$xhtmlItem = '<table class="table table-hover scroll" width="100%" >
                    <thead> 
                        <tr>  
							<th width="50px">No</th>
							<th width="25px"></th>
                            <th width="200px">Số tờ khai/<br/>CD No </th>  
                            <th width="100px">Số PO/<br/>PO No</th>  
                            <th width="250px">Chất lượng/<br/>Quality</th>  
                            <th width="80px">Roll no</th> 
                            <th width="100px">Batch no</th> 
                            <th width="100px">Supplier Length</th> 
                            <th width="150px">Note</th> 
							<th width="100px">Act</th>
                        </tr>
                    </thead>
                    <tbody style="border:solid;">  ';
					
    $sql="SELECT id,`CD_No`, `PO_No`, `Quality_No`, Scroll_no,Batch_no,Note,status, Supplier_length FROM `cus_gen_info`WHERE 1 ";
    if(isset($_POST['search'])){
        $textcond=mysqli_real_escape_String($conn_lab,$_POST['textcond']);
        $CDno=mysqli_real_escape_String($conn_lab,$_POST['select_CDno']);
        if(!empty($CDno)) {$sql.=" and `CD_No` ='".$CDno."'";}
        if(!empty($textcond)) {
            $sql.="AND (upper(PO_No) LIKE '%".$textcond."%'
                        OR upper(`Quality_No`) LIKE '%".$textcond."%') ";}
    }


    $sql.="group by CD_No,PO_No,Quality_No,ID ORDER BY ID DESC ";
	//echo $sql;
//echo $sql;
    $result=mysqli_query($conn_lab,$sql) or die('Could not select cus_gen_info table'.mysqli_error($conn_lab));
    $no=0;
	$ItemArr = array();
    while ($set=mysqli_fetch_array($result,MYSQLI_ASSOC))  {
		$ItemArr[$set['CD_No']][$set['PO_No']][$set['Quality_No']][$set['id']]['ScrollNo'] =  $set['Scroll_no'];
		$ItemArr[$set['CD_No']][$set['PO_No']][$set['Quality_No']][$set['id']]['BatchNo'] =  $set['Batch_no'];
		$ItemArr[$set['CD_No']][$set['PO_No']][$set['Quality_No']][$set['id']]['Note'] =  $set['Note'];
		$ItemArr[$set['CD_No']][$set['PO_No']][$set['Quality_No']][$set['id']]['Supplier_length'] =  $set['Supplier_length'];
		$ItemArr[$set['CD_No']][$set['PO_No']][$set['Quality_No']][$set['id']]['status'] =  $set['status'];
		
	}
	/*  echo '<pre>';
	print_r($ItemArr);
	echo '</pre>';  */
	foreach($ItemArr as $cdKey => $cdVal)
		foreach($cdVal as $poKey => $poVal)
			foreach($poVal as $quaKey => $quaVal)
				if(count($quaVal) ==0){
					$no++;
					//if(empty($idVal['ScrollNo']) && empty($idVal['BatchNo'])){
						$xhtmlItem.= '<tr>
										<td width="50px">'.$no.'</td>
										<td width="25px"></td>
										<td width="200px">'.$cdKey.'</td>
										<td width="100px">'.$poKey.'</td>
										<td width="250px">'.$quaKey.'</td>
										<td width="80px"></td>
										<td width="100px"></td>
										<td width="100px"></td>
										<td width="150px"></td>
										<td width="100px"><a href="#" onclick = "AddRoll(\''.$cdKey.'\',\''.$poKey.'\',\''.$quaKey.'\')"> &emsp; <img src="../img/plus.png" alt="Add Roll"> </a><a href="#" onclick = "EditGen(\''.$cdKey.'\',\''.$poKey.'\',\''.$quaKey.'\')"><img src="../img/edit-s.png" alt="Edit Roll Info."></a></td>
									  </tr>';
				}
				else{
					$no++; $subno = 0;
					$subno++;
					$xhtmlItem.= '<tr onclick="show_hide_Detail(\'expandcontent_'.$cdKey.'_'.$poKey.'_'.$quaKey.'\')" class = "expandheader_'.$cdKey.'_'.$poKey.'_'.$quaKey.'">
									<td width="50px">'.$no.' </td>
									<td width="25px"> <span class="text-primary"> +</span> </td>
									<td width="200px">'.$cdKey.'</td>
									<td width="100px">'.$poKey.'</td>
									<td width="250px">'.$quaKey.'</td>
									<td width="80px"></td>
									<td width="100px"></td>
									<td width="100px"></td>
									<td width="150px"></td>
									<td width="100px"><a href="#" onclick = "AddRoll(\''.$cdKey.'\',\''.$poKey.'\',\''.$quaKey.'\')"><img src="../img/plus.png" alt="Add Roll"></a>&emsp;<a href="#" onclick = "EditGen(\''.$cdKey.'\',\''.$poKey.'\',\''.$quaKey.'\')"><img src="../img/edit-s.png" alt="Edit Gen Info Info."></a></td>
								</tr>';
					foreach ($quaVal as $idKey => $idVal){
						$xhtmlItem.= '<tr class = "expandcontent_'.$cdKey.'_'.$poKey.'_'.$quaKey.'"><td width="50px"></td>
									<td colspan = "2">';
						if($idVal['status'] == 'used'){
							$xhtmlItem.= '<a href = "#">Inspection information</a>';
						}			
						$xhtmlItem.= '</td>
									<td width="100px"></td>
									<td width="250px"></td>
									<td width="80px">'.$idVal['ScrollNo'].'</td>
									<td width="100px">'.$idVal['BatchNo'].'</td>
									<td width="100px">'.$idVal['Supplier_length'].'</td>
									<td width="150px">'.$idVal['Note'].'</td>
									<td width="100px"> <a href="#" onclick = "EditInfo('.$idKey.')"><img src="../img/edit-s.png" alt="Edit Roll Info."></a>';
						if(empty($idVal['status'] )){
							$xhtmlItem.= '&emsp; <a href="#" onclick = "DelRoll('.$idKey.')"><img src="../img/del_item.jpg" alt="Del Roll"></a>';
						}			
									
						$xhtmlItem.= '</td>
								</tr>';
					} 
				}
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
                            <option value="">Choose typemachine/ Chọn số tờ khai</option>';
        $query="SELECT distinct CD_No FROM `cus_gen_info`";
        $result=mysqli_query($conn_lab,$query) or die(mysqli_error($conn_lab));
        while($row=mysqli_fetch_assoc($result)){
            $xhtmlSelectCD.= "<option value='".$row['CD_No']."'>".$row['CD_No']."</option>";
        } 
    $xhtmlSelectCD.='</select>'; 
	
	if(isset($_POST['delete-submit'])){
		$idKey = $_POST['id_delete'];
		header('location:functions/delRoll.php?i='.$idKey);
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
					
					<input type="text" class="form-control " id="POno" placeholder=	"Số PO/PO no" name="POno" />	
					
					<input type="text" class="form-control " id="QuaNo" placeholder="Chất lượng/Quality" name="QuaNo"/>
					
					<input type="text" class="form-control " id="RollNo" placeholder="Số cuộn/Roll no" name="RollNo"/>
					
					<input type="text" class="form-control " id="BatchNo" placeholder="Số lô nhuộm/Batch no" name="BatchNo"/>
					
					<input type="text" class="form-control " id="Supplier_Length" placeholder="Độ dài NCC/Supplier Length" name="Supplier_Length"/>
					
					<textarea rows="3" class="form-control " id="note" placeholder="Note" name="note"></textarea>
					
					<input type="hidden" name="id_hidden" id="id_hidden" value=""/>
					<input type="hidden" name="cdNo_hidden" id="cdNo_hidden" value=""/>
					<input type="hidden" name="poNo_hidden" id="poNo_hidden" value=""/>
					<input type="hidden" name="quaNo_hidden" id="quaNo_hidden" value=""/>
					
					<input type="submit" value="Save" name="submit_entryform" id="submit_entryform" />
					<input type="button" value="Cancel" name="cancelupload" id="cancel"/> 
				</form>
			</div>      
            
        <?php include_once 'html/emb_js.php';?>
					<?php include_once 'js/gen_info.js';?>

        
    </body>

</html>