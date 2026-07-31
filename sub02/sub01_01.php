<?php
	$m1 = 2;
	$m2 = 1;
	$m3 = 1;

	include("../inc/top.php" );
	include("../inc/sub_top.php" );

	$code = "020101";
    include $boardDir . "/bbs_config.inc.php";
    include $boardDir . "/_header.php";
?>

			<div class="">
				<div class="pdinner">

					<?php
					switch ($mode) {
						case "view":
							include "$boardDir/view.php";
							break;
						case "write":
							include "$boardDir/write.php";
							break;
						case "list":
							include "$boardDir/list.php";
							break;
						case "list_dal":
							include "$boardDir/list_dal.php";
							break;
						case "edit":
							include "$boardDir/edit.php";
							break;
						case "check":   //비공개 게시판 사용시 
							include "$boardDir/bbs_check.php";
							break;
					}
					?>

				</div>
			</div>


		</div><!--subcon-->
	</div><!--subwrap-->

<? include("../inc/footer.php" )?>
