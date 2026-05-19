<?php 
    session_start() ;
    include_once '../define.php';
    include_once PATH_MAIN_FUNCTION.'/conn-login-logout.php';
    $_GET['p_id'] = base64_decode(urldecode($_GET['p'])); 
    $_SESSION['user_info']['permission_id'] = $_GET['p_id'];
	$permission=getpermission($_SESSION['user_info']['permission_id'],$conn);
	/*  echo '<pre>';
	print_r($permission);
	echo '</pre>'; */ 
	checkLAB($permission);
   /*  if( checkProcurement_Access($conn)==0){
		header ('location:'.PATH_MAIN_FUNCTION.'/logout');
		exit();
	}; */
	/* $res = mysqli_query($conn,"select `id`,`database`,`level`  from `permission` where `logon_id` = ".$_SESSION['user_info']['logon_id']." and `database` = 'Maintenance_mla'");
	if(mysqli_num_rows($res)==1){
		$rows=mysqli_fetch_array($res,MYSQLI_ASSOC);
		header ('location:'.URL_MAINTENANCE.'/index.php?p='.urlencode(base64_encode($rows['id'])));
	} */
	
	 /* echo '<pre>';
	print_r($_SESSION);
	echo '</pre>';  */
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
            <!-- CONTENT -->
			<div class = "container">
			             
                <div class="alert alert-danger alert-dismissable alert-nonedisplay" id="danger-alert" >
                    <i class="fa fa-check"></i>
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <b><span id="text-danger-message"></span></b>
                </div>
				<div class = "row text-center">
					
						<img src="../../img/Mascot logo pay-off 4f.jpg" alt="Center Align image in bootstrap" class="img-rounded mx-auto d-block">
						
				</div>
			</div>
        </div>
    <?php 	include_once 'html/emb_js.php';
		
	
	?>
          
    </body>

</html>