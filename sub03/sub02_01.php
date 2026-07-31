<?php
	$m1 = 3;
	$m2 = 1;
	$m3 = 1;

	include("../inc/top.php" );
	include("../inc/sub_top.php" );
	// 후원자 카드 목록은 getDonorList()가 등급 탭 클릭에 맞춰 AJAX로 채운다.
?>
			<link rel="stylesheet" type="text/css" href="../plugin/litebox/litebox.css">
			<script type="text/javascript" src="../plugin/litebox/litebox.min.js"></script>

			<div class="honor_page">
				<div class="pdinner">
					<div class="bbs_cate honor_tab_wrap">
						<ul class="tabs covid_cate">
							<li class="tablinks on" onclick="openTab(event, 'honorIntro')" id="default"><a href="#n">후원 클럽 소개</a></li>
							<li class="tablinks" onclick="openTab(event, 'honorMember')"><a href="#n">후원자 예우</a></li>
						</ul>
					</div>

					<div class="tabcontent honor_tab_content split_page" id="honorIntro" style="display:block;">
						<div class="honor_intro_banner">
							<div class="honor_intro_banner_text">
								<h3>후원클럽 소개</h3>
								<p>나눔과 행복을 실천해주신<br>나행동 후원자 분들을 소개합니다.</p>
							</div>
						</div>

						<section class="split_block honor_process" aria-labelledby="honorProcessTitle">
							<div class="left">
								<h3 class="sec_tit" id="honorProcessTitle">후원 절차</h3>
							</div>
							<div class="right">
								<ol class="honor_process_list">
									<li><div class="honor_process_circle"><span class="material-symbols-outlined" aria-hidden="true">contract_edit</span><strong>맞춤 상담</strong></div></li>
									<li><div class="honor_process_circle"><span class="material-symbols-outlined" aria-hidden="true">forum</span><strong>후원분야 논의</strong></div></li>
									<li><div class="honor_process_circle"><span class="material-symbols-outlined" aria-hidden="true">volunteer_activism</span><strong>후원금 전달</strong></div></li>
									<li><div class="honor_process_circle"><span class="material-symbols-outlined" aria-hidden="true">how_to_reg</span><strong>클럽 등재</strong></div></li>
								</ol>
							</div>
						</section>

						<section class="split_block honor_benefit" aria-labelledby="honorBenefitTitle">
							<div class="left">
								<h3 class="sec_tit" id="honorBenefitTitle">후원자 등급별 예우 안내</h3>
							</div>
							<div class="right">
								<div class="honor_benefit_table">
									<table class="data_tbl">
										<caption>후원자 등급별 기준과 예우 안내</caption>
										<colgroup>
											<col class="honor_col_type">
											<col class="honor_col_group">
											<col class="honor_col_group">
											<col class="honor_col_item">
											<col class="honor_col_grade">
											<col class="honor_col_grade">
											<col class="honor_col_grade">
											<col class="honor_col_grade">
											<col class="honor_col_grade">
											<col class="honor_col_grade">
										</colgroup>
										<thead>
											<tr>
												<th scope="col" colspan="4">구분</th>
												<th scope="col">나눔</th>
												<th scope="col">동행</th>
												<th scope="col">행복</th>
												<th scope="col">아너스<br>동행</th>
												<th scope="col">하이클래스<br>동행</th>
												<th scope="col">노블레스<br>동행</th>
											</tr>
										</thead>
										<tbody>
										<tr><th scope="rowgroup" rowspan="3">기준</th><th scope="row" colspan="3">개인</th><td>10만원 이상</td><td>1천만원 이상</td><td>5천만원 이상</td><td>1억원 이상</td><td>3억원 이상</td><td>5억원 이상</td></tr>
										<tr><th scope="row" colspan="3">단체</th><td>100만원 이상</td><td>1천만원 이상</td><td>5천만원 이상</td><td>1억원 이상</td><td>3억원 이상</td><td>5억원 이상</td></tr>
										<tr><th scope="row" colspan="3">기관</th><td>-</td><td>-</td><td>5년</td><td>5년</td><td>5년</td><td>5년</td></tr>

										<tr><th scope="rowgroup" rowspan="22">예우</th><th scope="rowgroup" rowspan="5" colspan="2">웰컴</th><th scope="row">웰컴레터</th><td>●</td><td>●</td><td>●</td><td>●</td><td>●</td><td>●</td></tr>
										<tr><th scope="row">웰컴키트</th><td>●</td><td>●</td><td>●</td><td>●</td><td>●</td><td>●</td></tr>
										<tr><th scope="row">후원증서</th><td>●</td><td>●</td><td>●</td><td>●</td><td>●</td><td>●</td></tr>
										<tr><th scope="row">감사패</th><td>-</td><td>●</td><td>●</td><td>●</td><td>●</td><td>●</td></tr>
										<tr><th scope="row">전달식</th><td>-</td><td>●</td><td>●</td><td>●</td><td>●</td><td>●</td></tr>

										<tr><th scope="rowgroup" colspan="2">세제</th><th scope="row">세제혜택</th><td>●</td><td>●</td><td>●</td><td>●</td><td>●</td><td>●</td></tr>

										<tr><th scope="rowgroup" rowspan="3">소식</th><th scope="rowgroup" rowspan="2">정기</th><th scope="row">소식지</th><td>●</td><td>●</td><td>●</td><td>●</td><td>●</td><td>●</td></tr>
										<tr><th scope="row">보고서</th><td>●</td><td>●</td><td>●</td><td>●</td><td>●</td><td>●</td></tr>
										<tr><th scope="row">상시</th><th scope="row">SNS</th><td>●</td><td>●</td><td>●</td><td>●</td><td>●</td><td>●</td></tr>

										<tr><th scope="rowgroup" rowspan="3">명예</th><th scope="rowgroup" rowspan="3">명예의 전당</th><th scope="row">전자도너월</th><td>●</td><td>●</td><td>●</td><td>●</td><td>●</td><td>●</td></tr>
										<tr><th scope="row">도너월</th><td>-</td><td>●</td><td>●</td><td>-</td><td>-</td><td>-</td></tr>
										<tr><th scope="row">공간네이밍</th><td>-</td><td>-</td><td>-</td><td>-</td><td>●</td><td>●</td></tr>

										<tr><th scope="rowgroup" rowspan="7">의료<br>건강</th><th scope="rowgroup" rowspan="2">검진<br>감면</th><th scope="row">개인(배우자)</th><td>-</td><td>20%</td><td>30%</td><td>50%</td><td>100%</td><td>100%</td></tr>
										<tr><th scope="row">기간</th><td>-</td><td>1년</td><td>2년</td><td>5년</td><td>10년</td><td>평생</td></tr>
										<tr><th scope="rowgroup" rowspan="4">진료</th><th scope="row">감면율(비급여)</th><td>-</td><td>10%</td><td>20%</td><td>30%</td><td>50%</td><td>100%</td></tr>
										<tr><th scope="row">기간</th><td>-</td><td>3년</td><td>4년</td><td>5년</td><td>10년</td><td>평생</td></tr>
										<tr><th scope="row">진료예약상담</th><td>-</td><td>-</td><td>-</td><td>●</td><td>●</td><td>●</td></tr>
										<tr><th scope="row">응급상담</th><td>-</td><td>-</td><td>-</td><td>●</td><td>●</td><td>●</td></tr>
										<tr><th scope="row">관리</th><th scope="row">동행프로그램</th><td>-</td><td>-</td><td>-</td><td>●</td><td>●</td><td>●</td></tr>

										<tr><th scope="rowgroup" rowspan="3" colspan="2">참여<br>활동</th><th scope="row">기념행사</th><td>●</td><td>●</td><td>●</td><td>●</td><td>●</td><td>●</td></tr>
										<tr><th scope="row">캠페인</th><td>●</td><td>●</td><td>●</td><td>●</td><td>●</td><td>●</td></tr>
										<tr><th scope="row">후원자살롱</th><td>-</td><td>-</td><td>-</td><td>●</td><td>●</td><td>●</td></tr>
										</tbody>
									</table>
								</div>
							</div>
						</section>

						<section class="split_block honor_notice" aria-labelledby="honorNoticeTitle">
							<div class="left">
								<h3 class="sec_tit" id="honorNoticeTitle">안내사항</h3>
							</div>
							<div class="right">
								<div class="honor_notice_table">
									<table class="data_tbl">
										<caption>후원자 의료예우 안내사항</caption>
										<colgroup>
											<col class="honor_notice_col_label">
											<col class="honor_notice_col_desc">
										</colgroup>
										<tbody>
											<tr>
												<th scope="row">의료예우 적용 병원</th>
												<td>해운대나눔과행복병원</td>
											</tr>
											<tr>
												<th scope="row">개인 후원자 의료예우 적용 범위</th>
												<td>납입 완료일을 기준으로 본인 및 배우자 합산</td>
											</tr>
											<tr>
												<th scope="row">단체 후원자 의료예우 적용 범위</th>
												<td>납입 완료일을 기준으로 대표자가 추천한 단체 내 2인</td>
											</tr>
										</tbody>
									</table>
								</div>
							</div>
						</section>
					</div>

					<div class="tabcontent honor_tab_content split_page" id="honorMember" style="display:none;">
						<div class="honor_member_ready_hidden" aria-hidden="true">
						<div class="honor_visual">
							<div class="honor_visual_card">
								<div class="honor_visual_text">
									<h3>&#47749;&#50696;&#51032; &#51204;&#45817;</h3>
									<p>나눔의 가치를 실천해 주신 <br>후원자님의 아름다운 동행에 감사드립니다</p>
								</div>
								<div class="honor_visual_logo">
									<div class="honor_logo" aria-label="Honor Society">

						</div>
						</div>
					</div>
				</div>
			</div>

						<div class="bbs_cate honor_grade_tab_wrap">
							<ul class="tabs covid_cate honor_grade_tabs">
								<li class="honor_grade_tab on" data-target="honor_grade_noblesse" 
									data-grade="노블레스동행"><a href="#n">노블레스동행</a></li>
								<li class="honor_grade_tab" data-target="honor_grade_highclass"
									data-grade="하이클래스동행"><a href="#n">하이클래스동행</a></li>
								<li class="honor_grade_tab" data-target="honor_grade_honors"
									data-grade="아너스동행"><a href="#n">아너스동행</a></li>
								<li class="honor_grade_tab" data-target="honor_grade_happy"
									data-grade="행복"><a href="#n">행복</a></li>
								<li class="honor_grade_tab" data-target="honor_grade_donghaeng"
									data-grade="동행"><a href="#n">동행</a></li>
								<li class="honor_grade_tab" data-target="honor_grade_nanum"
									data-grade="나눔"><a href="#n">나눔</a></li>
							</ul>
						</div>

						<div class="honor_grade_group honor_grade_noblesse">
							<h4 class="honor_grade_title">노블레스동행</h4>
							<div class="honor_member_grid mb"></div>
							<div class="pageList"></div>
						</div>

						<div class="honor_grade_group honor_grade_highclass">
							<h4 class="honor_grade_title">하이클래스동행</h4>
							<div class="honor_member_grid mb"></div>
							<div class="pageList"></div>
						</div>

						<div class="honor_grade_group honor_grade_honors">
							<h4 class="honor_grade_title">아너스동행</h4>
							<div class="honor_member_grid mb"></div>
							<div class="pageList"></div>
						</div>

						<div class="honor_grade_group honor_grade_happy honor_grade_etc">
							<h4 class="honor_grade_title">행복</h4>
							<ul class="honor_etc_list mb"></ul>
							<div class="honor_member_grid"></div>
							<div class="pageList"></div>
						</div>

						<div class="honor_grade_group honor_grade_donghaeng honor_grade_etc">
							<h4 class="honor_grade_title">동행</h4>
							<ul class="honor_etc_list mb"></ul>
							<div class="honor_member_grid"></div>
							<div class="pageList"></div>
						</div>

						<div class="honor_grade_group honor_grade_nanum honor_grade_etc">
							<h4 class="honor_grade_title">나눔</h4>
							<ul class="honor_etc_list mb">
								<li><strong>김나눔</strong> <span>&#54980;&#50896;&#51088;&#45784;</span></li>
							</ul>
							<div class="honor_member_grid"></div>
							<div class="pageList"></div>
						</div>

					</div>
				</div>
			</div>

			<div class="honor_detail_holder" aria-hidden="true"></div>

			<script>
				$(function(){
					var $honorIntro = $('#honorIntro');
					var $honorMember = $('#honorMember');

					$honorIntro.find('.honor_intro_banner').after($honorMember.find('.honor_grade_tab_wrap, .honor_grade_group'));
					$honorMember.append($honorIntro.find('.honor_process, .honor_benefit, .honor_notice'));

					var $holder = $('.honor_detail_holder');
					var $gradeTabs = $('.honor_grade_tabs .honor_grade_tab');
					var $gradeGroups = $('.honor_grade_group');
					var honorPopupSeq = 0;

					$('.honor_benefit td').filter(function(){
						return $.trim($(this).text()) === '●';
					}).addClass('is-provided').attr('aria-label', '제공').empty();

					function getHonorRankLabel($card) {
						var $group = $card.closest('.honor_grade_group');

						if ($group.hasClass('honor_grade_noblesse')) return 'NOBLESSE DONGHAENG';
						if ($group.hasClass('honor_grade_highclass')) return 'HICLASS DONGHAENG';
						if ($group.hasClass('honor_grade_honors')) return 'HONORS DONGHAENG';

						return 'HONORS DONGHAENG';
					}

					function showHonorGrade(target, instant) {
						var $targetGroup = $('.' + target);

						if (!$targetGroup.length) {
							return;
						}

						$gradeGroups
							.not($targetGroup)
							.stop(true, true)
							.hide();

						$targetGroup.stop(true, true);

						$targetGroup.show();
						$gradeTabs.removeClass('on');
						$gradeTabs.filter('[data-target="' + target + '"]').addClass('on');
					}

					// 새로 렌더링된 카드들에 대해 상세 팝업(litebox)을 구성한다.
					function buildHonorPopups($cards) {
						$cards.each(function(){
							var $card = $(this);
							honorPopupSeq++;
							var popupId = 'honorMemberPopup' + honorPopupSeq;
							var photoSrc = $card.find('.photo img').attr('src');
							var photoAlt = $card.find('.photo img').attr('alt') || '';
							/* var memberNum = $.trim($card.data('memberNum2') || '');
							if (memberNum) memberNum += '호'; */
							var $name = $card.find('.name').clone();
							var hasDeadBadge = $name.find('.dead').length > 0;
							$name.find('span').remove();
							var memberName = $.trim($name.text());
							var deadBadge = '';
							if (hasDeadBadge || memberName.indexOf('故') !== -1) {
								deadBadge = '<span class="dead">故</span>';
								memberName = $.trim(memberName.replace(/故/g, ''));
							}
							var job = $.trim($card.data('job') || '') || '-';
							var branch = $.trim($card.data('branch') || '') || '-';
							var introText = $.trim($card.data('introText') || '') || '-';
							var introDetailText = $.trim($card.data('introDetailText') || '') || '-';
							var join_date = $.trim($card.data('join_date') || '') || '-';
							var rankLabel = getHonorRankLabel($card);

							if (!$card.parent().hasClass('honor_member_link')) {
								$card.wrap('<a href="#' + popupId + '" class="honor_member_link"></a>');
							}

							$holder.append(
								'<div id="' + popupId + '" class="honor_detail_source no-display">' +
									'<div class="honor_detail_pop honor_detail_pop_preview">' +
										'<div class="honor_detail_top">' +
											'<p class="honor_detail_quote">"' + introText + '"</p>' +
											'<div class="honor_logo" aria-label="Honor Society">' +
											'</div>' +
										'</div>' +
										'<div class="honor_detail_card">' +
											'<div class="honor_detail_photo"><img src="' + photoSrc + '" alt="' + photoAlt + '"></div>' +
											'<p class="honor_detail_rank_label">아너스 동행</p>' +
											'<div class="honor_detail_info">' +
												/* '<h5><strong>' + memberNum + '</strong></h5>' + */
												'<div class="honor_detail_rows">' +
													'<dl><dt>&#51060;&#47492;</dt><dd class="honor_detail_name">' + deadBadge + '<span>' + memberName + '</span>님</dd></dl>' +
													/* '<dl><dt>&#51649;&#50629;</dt><dd class="honor_job">' + job + '</dd></dl>' +
													'<dl><dt>&#51648;&#54924;</dt><dd class="honor_branch">' + branch + '</dd></dl>' + */
													'<dl><dt>&#44032;&#51077;&#51068;&#51088;</dt><dd class="honor_join_date">' + join_date + '</dd></dl>' +
													'<dl class="full"><dt>&#54924;&#50896;&#45784;&#51032; &#54620;&#47560;&#46356;</dt><dd class="honor_intro_text">"' + introDetailText + '"</dd></dl>' +
												'</div>' +
											'</div>' +
										'</div>' +
									'</div>' +
									'</div>'
								);

							$('#' + popupId).find('.honor_detail_rank_label').text(rankLabel);
						});

						$('.honor_member_link').liteBox({
							background: 'rgba(0,0,0,0.88)',
							revealSpeed: 250,
							callbackAfterOpen: function(){
								$('.litebox-overlay .honor_detail_pop').append($('.litebox-overlay .litebox-close'));
							}
						});
					}

					// 행복, 동행, 나눔 등급은 카드 대신 이름 목록(.honor_etc_list)으로 표시한다.
					function renderHonorEtcList($list, list) {
						$list.siblings('.honor_member_empty').remove();
						$list.empty();
						$list.show();

						if (!list.length) {
							$list.hide().after($('<p>').addClass('honor_member_empty').text('등록된 후원자가 없습니다.'));
							return;
						}

						list.forEach(function(item){
							console.log(item.company);
							var $li = $('<li>');
							$li.append($('<strong>').text(item.member_name));
							$li.append(' ');
							$li.append($('<span class="donor_title">').text('님'));
							if (item.company != null) {
								$li.append($('<span class="company">').text(item.company));
							}
							$list.append($li);
						});
					}

					// 등급 탭을 활성화하고, 해당 등급의 후원자 목록을 최초 1회만 AJAX로 불러온다.
					function loadHonorGrade($tab) {
						var grade = $tab.data('grade');
						var target = $tab.data('target');
						var $group = $('.' + target);
						var $grid = $group.find('.honor_member_grid');
						var $pageList = $group.find('.pageList');
						var isEtc = $group.hasClass('honor_grade_etc');
						var pageScale = isEtc ? 18 : 12; // 행복, 동행, 나눔 등급은 18건, 그 외 등급은 12건씩

						showHonorGrade(target);

						if ($group.data('loaded')) return;
						$group.data('loaded', true);

						if (isEtc) {
							getDonorList(grade, null, function(list){
								renderHonorEtcList($group.find('.honor_etc_list'), list);
							}, 1, $pageList, pageScale);
							return;
						}

						getDonorList(grade, $grid, function(){
							// 카드에 보이는 번호 배지를 순번("N호") 대신 실제 회원번호(member_num2)로 교체
							$grid.find('.honor_member_card').each(function(){
								var $numBadge = $(this).find('.num');
								var num2 = $.trim($(this).data('memberNum2') || '');
								$numBadge.text(num2 ? num2 + '호' : '');

								// 이름에 "故"가 있으면 분리해서 .dead 뱃지로 따로 표시
								var $nameEl = $(this).find('.name');
								var $textNodes = $nameEl.contents().filter(function(){ return this.nodeType === 3; });
								var nameText = $.trim($textNodes.text());
								if (nameText.indexOf('故') !== -1) {
									var cleanName = $.trim(nameText.replace(/故/g, ''));
									$textNodes.remove();
									$nameEl.prepend(document.createTextNode(cleanName));
									$nameEl.prepend('<span class="dead">故</span>');
								}
							});
							buildHonorPopups($grid.find('.honor_member_card'));
						}, 1, $pageList, pageScale);
					}

					$gradeTabs.on('click', function(e){
						e.preventDefault();
						loadHonorGrade($(this));
					});

					loadHonorGrade($gradeTabs.filter('.on').length ? $gradeTabs.filter('.on') : $gradeTabs.first());
				});
			</script>


		</div><!--subcon-->
	</div><!--subwrap-->

<? include("../inc/footer.php" )?>
