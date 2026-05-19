<?php 
    session_start() ;
    include_once '../define.php';
    include_once PATH_MAIN_FUNCTION.'/conn-login-logout.php';
    $permission=getpermission($_SESSION['user_info']['permission_id'],$conn);
   // checkIT($permission);
/*      echo '<pre>';
	print_r($permission);
    echo '</pre>'; 
	 */
	
	//Select Acc for new issue
	$xhtmlSelectEquipname='';
    $xhtmlSelectEquipname.=  '<select name="new_systemname" class="form-control " id="new_systemname" onchange="newSystemnameChangeHandler(this)">
                            <option value="">Equip name</option>';

    $xhtmlSelectEquipname.='</select>';
	//Select Department for new issue
	$xhtmlSelectdep =  '<select name="new_dept" class="form-control " id="new_dept" style="width:110px;"> <option value="">Department</option>;
                            <option value="ADM">ADM</option>;
                            <option value="WS">WS</option>;
                            <option value="LOG">LOG</option> </select> ';
	
	//Select email for receiver:
	$xhtmlSelectUser='';
    $xhtmlSelectUser.=  '<select name="officer" class="form-control " id="officer" style="width:130px;">
                            <option value="">Receiver</option>';
	$sql="SELECT `email_add`,fullname FROM `email_manage`";
	$result=mysqli_query($conn_it,$sql) or die(mysqli_error($conn_it));
	while($row=mysqli_fetch_assoc($result)){
		$xhtmlSelectUser.= "<option value='".$row['fullname']."'>".$row['email_add']."</option>";
	} 
    $xhtmlSelectUser.='</select>';
	
	//Select Acc for search box
	$xhtmlSearchAcc='';
    $xhtmlSearchAcc.=  '<select name="acccode_search" id="acccode_search" style="width:150px" class="input-sm">
                            <option value="">Choose Color Code</option>';
							
    $query=	"SELECT colorcode
			 FROM `cartridges_inf`";
    $result=mysqli_query($conn_it,$query) or die(mysqli_error($conn_it));
	while($row=mysqli_fetch_assoc($result)){
		$xhtmlSearchAcc.= "<option value='$row[colorcode]'";
		$temp = isset($_POST['acccode_search']) ? $_POST['acccode_search'] : false;
		if($temp == $row['colorcode']){ $xhtmlSearchAcc.= "selected='selected'";}
		$xhtmlSearchAcc.= ">$row[colorcode]</option>";
	} 
    $xhtmlSearchAcc.='</select>';
	
	
    $xhtmlItem='<table class="table table-hover scroll" >
                    <thead> 
                        <tr>  
                            <th width="190px" >Equip. name</th>  
                            <th width="150px">Color Code</th>  
                            <th width="100px">Rep. Date</th>  
                            <th width="100px">Page No</th>
                            <th width="80px">Dept.</th>  
                            <th width="250px">Receiver</th>  
							<th width="170px">Note</th>  
                    
                            <th width="80px">&nbsp;Action</th>  
                        </tr>
                    </thead>
                    <tbody style="border:solid;"> ';

	//Get closing month/year
	$sqllastrecord="Select closingdate from closing order by closingdate desc limit 1";
	$result=mysqli_query($conn_it,$sqllastrecord) or die(mysqli_error($conn_it));
	$set=mysqli_fetch_array($result,MYSQLI_ASSOC);
	$closingdate=$set['closingdate'];
	
	
    //Display items
	$sql=	"SELECT `cartridges_rep`.id,`systemname`, `Colorcode`, `serial`, `Replacedate`, `Location`, `Receive_Deli`, `Printingpage`, `cartridges_rep`.`Note`,fullname FROM `cartridges_rep` left join email_manage on receive_deli = email_add WHERE 1  ";
	if(isset($_POST['search'])){
		if(!empty($_POST['acccode_search'])) $sql.=	" AND colorcode ='".$_POST['acccode_search']."'";
		if(!empty($_POST['textcond'])) {
			$textcond = $_POST['textcond'];
				$sql.=	" AND (upper(`systemname`) LIKE '%".$textcond."%'
							OR upper(colorcode) LIKE '%".$textcond."%'
							OR upper(`serial`) LIKE '%".$textcond."%'
							OR upper(`location`) LIKE '%".$textcond."%'
							OR upper(`receive_deli`) LIKE '%".$textcond."%'
							OR upper(note) LIKE '%".$textcond."%')";}
	}

	$sql.=" ORDER BY Replacedate DESC";
	
    $result=mysqli_query($conn_it,$sql) or die('Could not select cartridges_rep table!'.mysqli_error($conn_it));
	
	if(mysqli_num_rows($result)>0){
		while ($set=mysqli_fetch_array($result,MYSQLI_ASSOC))  {
		
			$xhtmlItem.='<tr>
						 <td width="190px" >'.$set['systemname'].'</td>
						 <td width="150px"><a href="'.URL_IT.'/M_Officer_functions/spp_issuelistBycolorcode.php?colorcode='.urlencode(base64_encode($set['Colorcode'])).'"><strong>'.$set['Colorcode'].'</strong></a>';
			if(!empty($set['serial'])){
				$xhtmlItem.=' <br/>S: '.$set['serial'];
			}
			$xhtmlItem.='</td>
						 <td width="100px">'.$set['Replacedate'].'</td>
						 <td width="100px" align ="right">'.$set['Printingpage'].'</td>
						 <td width="80px">'.$set['Location'].'</td>
						 <td width="250">'.$set['Receive_Deli'].' - '.$set['fullname'].'</td>
						 <td width="170px">'.$set['Note'].'</td>
						 <td width="80px"> ';
			if($permission['level']=='Officer' && $closingdate<$set['Replacedate']) {$xhtmlItem.='<a href="#" onclick="editIssue('.$set['id'].',\'Edit\');">Edit</a> &thinsp; <a href="#" onclick="delIssue('.$set['id'].',\''.$set['serial'].'\',\''.$set['systemname'].'\');">Del</a> ';}
			$xhtmlItem.='</td></tr>';
			
		}
	$xhtmlItem.='</tbody></table>';
    }
	
	if(isset($_POST['excel'])){
		$textcond=!empty($_POST['textcond'])?mysqli_real_escape_String($conn_it,$_POST['textcond']):'';
		$acccond=!empty($_POST['acccode_search'])?mysqli_real_escape_String($conn_it,$_POST['acccode_search']):'';	
		header('location:M_Officer_functions/export_excel_cartridges_issue.php?textcond='.$textcond.'&acccond='.$acccond);
	}
	if(isset($_POST['print'])){
		$textcond=!empty($_POST['textcond'])?mysqli_real_escape_String($conn_it,$_POST['textcond']):'';
		$acccond=!empty($_POST['acccode_search'])?mysqli_real_escape_String($conn_it,$_POST['acccode_search']):'';	
		header('location:classes/tcpdf/examples/Cartridges_issue.php?textcond='.$textcond.'&acccond='.$acccond);
	} 
	if(isset($_POST['delete-submit'])) {
		$id_delete=$_POST['id_delete'];
		header('location:M_Officer_functions/cartridge_issue_delete.php?id_delete='.$id_delete);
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
                <h2>Cartridges Issue</h2>
                <form action="" method="POST" id="search_form">
                    
                    <?php if($permission['level']=='Officer'){ ?>
						<button type="button" name="add_new" id="add_new" class="btn btn-primary">  Issue </button>
					 <?php } ?>
					 <button type="submit" name="print" id="print" class="btn btn-primary">  Print </button>
					 <button type="submit" name="excel" id="excel" class="btn btn-primary">  Excel </button>
                    
                    <span class='pull-right'>
                        
                        <?php
                          echo $xhtmlSearchAcc;
                        ?>
                        <input type="text" name="textcond" id="textcond" <?php if(!empty($_POST['textcond'])){echo "value=".$_POST['textcond'];} ?> size="30"/>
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
                
                    <?php 
						echo $xhtmlItem;
					?>

                    </tbody>
                </table>                
            </div>  
		<!-- *******Entry form**************-->
        <div class="entry-form" id="newissue-entryform">
			<form action="M_Officer_functions/cartridge_new_issue.php" method="POST" name="new_item" class="form-inline" id="new_user">
				<strong><p id="titleEditIssue">New Issue </p></strong>
				<div id="addErrorInfo"></div>
				<input type="text" id="new_serial" class="form-control " placeholder="Serial no" name="new_serial" onchange="newSerialChangeHandler(this)"  style="width:130px;"  /> &emsp;
				
				<input type="text" class="form-control " placeholder="Colorcode" name="new_colorcode" id="new_colorcode" style="width:125px;"/>
				
				<input type="text" class="form-control " name="txt_systemname" id="txt_systemname"/>
				<?php echo $xhtmlSelectEquipname; ?>
				
				<input type="text" class="form-control " id="iss_date" placeholder="Issue date: YYYY-MM-DD" name="iss_date" style="width:153px;"/> &emsp;
				<?php echo $xhtmlSelectdep;?> 

				
				<input type="text" class="form-control " id="new_pageno" placeholder="Printing page" name="new_pageno" style="width:130px;"/> &emsp;
				
				<!--<input type="text"  id="officer" class="form-control " placeholder="Receiver" name="officer" style="width:130px;" />-->
				<?php echo  $xhtmlSelectUser; ?>
				<textarea rows="3" class="form-control " id="note" placeholder="Note" name="note"></textarea>
				
				<input type="hidden" name="typeentry_hidden" id="typeentry_hidden">
				<input type="hidden" name="id_hidden" id="id_hidden"><br/>
				
				<input type="hidden" name="closingdate" id="closingdate" value="<?php echo $closingdate;?>"/>
				
				<input type="submit" value="Save" name="submit_entryform" id="submit_entryform" />
				
				<input type="button" value="Cancel" name="cancelupload" id="cancel"/> 
			</form>
		</div>
          
         <!-- *******Entry form**************-->



		
        <?php include_once 'html/emb_js.php';?>
		<?php include_once 'js/cartridges_list_rep.js';?>

        
    </body>

</html>