<?php
	$m1 = 10;
	$m2 = 5;
	$m3 = 1;

	include("../inc/top.php" );
	include("../inc/sub_top.php" );
?>

			<div class="sitemap">
				<div class="pdinner">

					<ul>
						<?
							$siteMenuDepth1 = array(1, 2, 3, 4, 10);
							foreach ($siteMenuDepth1 as $depth1) {
								if (empty($mTitle[$depth1][0][0])) {
									continue;
								}
						?>
							<li>
								<h1><?=$mTitle[$depth1][0][0]?></h1>
								<div class="sub">
									<dl>
										<?
											for ($depth2 = 1; $depth2 < count($mTitle[$depth1]); $depth2++) {
												if (empty($mTitle[$depth1][$depth2][0])) {
													continue;
												}
										?>
											<dd><a href="<?=$mLink[$depth1][$depth2][0]?>"<?=menu_link_target_attrs($depth1, $depth2, 0)?>><?=$mTitle[$depth1][$depth2][0]?></a></dd>
										<? } ?>
									</dl>
								</div>
							</li>
						<? } ?>
					</ul>

				</div>
			</div>


		</div><!--subcon-->
	</div><!--subwrap-->

<? include("../inc/footer.php" )?>
