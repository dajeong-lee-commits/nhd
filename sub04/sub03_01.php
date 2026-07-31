<?php
$m1 = 4;
$m2 = 3;
$m3 = 1;

include("../inc/top.php");
include("../inc/sub_top.php");
?>

<div class="history">
	<div class="pdinner">
		<div class="history_filter">
			<label>
				<select id="historyYear">
					<option value="">연도</option>
					<option value="cont2026">2026</option>
					<option value="cont2025">2025</option>
					<option value="cont2024">2024</option>
					<option value="cont2023">2023</option>
					<option value="cont2022">2022</option>
					<option value="cont2021">2021</option>
					<option value="cont2020">2020</option>
					<option value="cont2019">2019</option>
					<option value="cont2018">2018</option>
					<option value="cont2017">2017</option>
					<option value="cont2016">2016</option>
				</select>
			</label>
			<label>
				<select id="historyCategory">
					<option value="">사업유형</option>
					<option value="노운기념전환홈">노운기념전환홈</option>
					<option value="혜임당 주거환경개선">혜임당 주거환경개선</option>
					<option value="지원사업">지원사업</option>
					<option value="대외협력사업">대외협력사업</option>
					<option value="전환코치양성">전환코치양성</option>
					<option value="업무협약">업무협약</option>
					<option value="외부지원사업">외부지원사업</option>
					<option value="장애인재활운동사업">장애인재활운동사업</option>
					<option value="사회복귀지원사업">사회복귀지원사업</option>
					<option value="운영">운영</option>
				</select>
			</label>
			<button type="button" id="historySearch">검색</button>
		</div>

		<div class="tabcontent" id="cont2026" style="display:block;">
			<div class="clearfix">
				<div class="w20 left"><h3 class="mb20">2026</h3></div>
				<div class="w80 right">
					<div class="month"><h5>8월</h5><ul>
						<li><span class="cate">[사회복귀지원사업]</span>사회복귀지원사업_어울림 세상 만들기 "멍:해(海) 척수장애인과 동행하는 바다"</li>
					</ul></div>
					<div class="month"><h5>5월</h5><ul>
						<li><span class="cate">[혜임당 주거환경개선]</span>혜임당 주거환경개선사업 13호</li>
						<li><span class="cate">[혜임당 주거환경개선]</span>혜임당 주거환경개선사업 12호</li>
					</ul></div>
					<div class="month"><h5>4월</h5><ul>
						<li><span class="cate">[사회복귀지원사업]</span>무브:온(Move On) 캠프 1기</li>
					</ul></div>
					<div class="month"><h5>3월</h5><ul>
						<li><span class="cate">[운영]</span>나눔으로행복한동행 정기총회</li>
						<li><span class="cate">[운영]</span>나눔으로행복한동행 후원회임명식</li>
					</ul></div>
					<div class="month"><h5>1월</h5><ul>
						<li><span class="cate">[운영]</span>나눔으로행복한동행 후원회위원회모임</li>
					</ul></div>
				</div>
			</div>
		</div>

		<div class="tabcontent" id="cont2025" style="display:block;">
			<div class="clearfix">
				<div class="w20 left"><h3 class="mb20">2025</h3></div>
				<div class="w80 right">
					<div class="month"><h5>12월</h5><ul>
						<li><span class="cate">[혜임당 주거환경개선]</span>혜임당 주거환경개선사업 11호</li>
						<li><span class="cate">[지원사업]</span>지원사업_러브뮤직문화공연단 공연봉사 지원금 후원</li>
						<li><span class="cate">[지원사업]</span>지원사업_부산장애인식개선센터 운영지원금 후원</li>
						<li><span class="cate">[운영]</span>나눔으로행복한동행 후원회위원회모임(12/24)</li>
					</ul></div>
					<div class="month"><h5>11월</h5><ul>
						<li><span class="cate">[운영]</span>나눔으로행복한동행 “후원회발족식 및 임원 취임식”(11/27)</li>
					</ul></div>
					<div class="month"><h5>10월</h5><ul>
						<li><span class="cate">[노운기념전환홈]</span>노운기념 전환홈 14호</li>
						<li><span class="cate">[혜임당 주거환경개선]</span>혜임당 주거환경개선사업 10호</li>
					</ul></div>
					<div class="month"><h5>9월</h5><ul>
						<li><span class="cate">[지원사업]</span>지원사업_부산장애인식개선센터 운영지원금 후원</li>
					</ul></div>
					<div class="month"><h5>8월</h5><ul>
						<li><span class="cate">[혜임당 주거환경개선]</span>혜임당 주거환경개선사업 9호</li>
						<li><span class="cate">[혜임당 주거환경개선]</span>혜임당 주거환경개선사업 8호</li>
					</ul></div>
					<div class="month"><h5>7월</h5><ul>
						<li><span class="cate">[장애인재활운동사업]</span>청봉기념 이룸재활센터 개소식</li>
						<li><span class="cate">[외부지원사업]</span>외부지원사업_장애인맞춤형 운동기구 및 부품지원사업 실시</li>
						<li><span class="cate">[노운기념전환홈]</span>노운기념 전환홈 13호</li>
					</ul></div>
					<div class="month"><h5>6월</h5><ul>
						<li><span class="cate">[노운기념전환홈]</span>노운기념 전환홈 12호</li>
						<li><span class="cate">[지원사업]</span>지원사업_부산장애인식개선센터 운영지원금 후원</li>
					</ul></div>
					<div class="month"><h5>4월</h5><ul>
						<li><span class="cate">[노운기념전환홈]</span>노운기념 전환홈 11호</li>
						<li><span class="cate">[외부지원사업]</span>외부지원사업_심쿵해 캠프 “사후간담회”</li>
						<li><span class="cate">[운영]</span>나눔으로행복한동행 정기총회</li>
					</ul></div>
					<div class="month"><h5>3월</h5><ul>
						<li><span class="cate">[노운기념전환홈]</span>노운기념 전환홈 10호</li>
						<li><span class="cate">[외부지원사업]</span>심쿵해 캠프 문화체험 “뮤지컬 관람”</li>
						<li><span class="cate">[외부지원사업]</span>심쿵해 캠프 문화체험 ‘“아쿠아리움”</li>
						<li><span class="cate">[지원사업]</span>지원사업_부산장애인식개선센터 운영지원금 후원</li>
					</ul></div>
					<div class="month"><h5>2월</h5><ul>
						<li><span class="cate">[노운기념전환홈]</span>노운기념 전환홈 9호</li>
						<li><span class="cate">[외부지원사업]</span>외부지원사업_심쿵해 캠프 “사전 간담회”</li>
						<li><span class="cate">[외부지원사업]</span>외부지원사업_심쿵해 캠프 “1박 2일”</li>
					</ul></div>
					<div class="month"><h5>1월</h5><ul>
						<li><span class="cate">[노운기념전환홈]</span>노운기념 전환홈 8호</li>
					</ul></div>
				</div>
			</div>
		</div>

		<div class="tabcontent" id="cont2024" style="display:block;">
			<div class="clearfix">
				<div class="w20 left"><h3 class="mb20">2024</h3></div>
				<div class="w80 right">
					<div class="month">
						<h5>12월</h5>
						<ul>
							<li><a href="" target="_blank" class="history_link"><span class="cate">[노운기념전환홈]</span>노운 기념 전환홈 7호<span class="arrow-icon"></span></a></li>
							<li><a href="" target="_blank" class="history_link"><span class="cate">[혜임당 주거환경개선]</span>혜임당 주거환경개선사업 7호<span class="arrow-icon"></span></a></li>
							<li><span class="cate">[지원사업]</span>부산장애인식개선교육센터 운영지원금 후원</li>
							<li><span class="cate">[지원사업]</span>러브뮤직문화공영단 공연봉사 지원금 후원</li>
						</ul>
					</div>
					<div class="month">
						<h5>11월</h5>
						<ul>
							<li><a href="" target="_blank" class="history_link"><span class="cate">[대외협력사업]</span>대외협력사업 가을 나들이 - "어울림 세상 만들기"<span class="arrow-icon"></span></a></li>
						</ul>
					</div>
					<div class="month">
						<h5>10월</h5>
						<ul>
							<li><span class="cate">[지원사업]</span>부산장애인식개선교육센터 운영지원금 후원</li>
							<li><a href="" target="_blank" class="history_link"><span class="cate">[노운기념전환홈]</span>노운 기념 전환홈 6호<span class="arrow-icon"></span></a></li>
						</ul>
					</div>
					<div class="month">
						<h5>9월</h5>
						<ul>
							<li><a href="" target="_blank" class="history_link"><span class="cate">[노운기념전환홈]</span>노운 기념 전환홈 5호<span class="arrow-icon"></span></a></li>
							<li><a href="" target="_blank" class="history_link"><span class="cate">[혜임당 주거환경개선]</span>혜임당 주거환경개선사업 6호<span class="arrow-icon"></span></a></li>
						</ul>
					</div>
					<div class="month">
						<h5>8월</h5>
						<ul>
							<li><a href="" target="_blank" class="history_link"><span class="cate">[혜임당 주거환경개선]</span>혜임당 주거환경개선사업 5호<span class="arrow-icon"></span></a></li>
							<li><a href="" target="_blank" class="history_link"><span class="cate">[혜임당 주거환경개선]</span>혜임당 주거환경개선사업 4호<span class="arrow-icon"></span></a></li>
						</ul>
					</div>
					<div class="month">
						<h5>6월</h5>
						<ul>
							<li><span class="cate">[지원사업]</span>부산장애인식개선교육센터 운영지원금 후원</li>
							<li><a href="" target="_blank" class="history_link"><span class="cate">[노운기념전환홈]</span>노운 기념 전환홈 4호<span class="arrow-icon"></span></a></li>
							<li><a href="" target="_blank" class="history_link"><span class="cate">[혜임당 주거환경개선]</span>혜임당 주거환경개선사업 3호<span class="arrow-icon"></span></a></li>
						</ul>
					</div>
					<div class="month">
						<h5>5월</h5>
						<ul>
							<li><a href="" target="_blank" class="history_link"><span class="cate">[노운기념전환홈]</span>노운 기념 전환홈 2호<span class="arrow-icon"></span></a></li>
							<li><a href="" target="_blank" class="history_link"><span class="cate">[노운기념전환홈]</span>노운 기념 전환홈 3호<span class="arrow-icon"></span></a></li>
						</ul>
					</div>
					<div class="month">
						<h5>4월</h5>
						<ul>
							<li><a href="" target="_blank" class="history_link"><span class="cate">[대외협력사업]</span>'장애인의 날' 행사 - 낱말퀴즈 및 사진전<span class="arrow-icon"></span></a></li>
							<li><a href="" target="_blank" class="history_link"><span class="cate">[혜임당 주거환경개선]</span>혜임당 주거환경개선사업 2호<span class="arrow-icon"></span></a></li>
							<li><span class="cate">[지원사업]</span>러브뮤직문화공연단 공연봉사 지원금 후원</li>
						</ul>
					</div>
					<div class="month">
						<h5>3월</h5>
						<ul>
							<li><a href="" target="_blank" class="history_link"><span class="cate">[대외협력사업]</span>대외협력사업 벚꽃 나들이 - "어울림 세상 만들기"<span class="arrow-icon"></span></a></li>
							<li><span class="cate">[혜임당 주거환경개선]</span>혜임당 주거개선환경사업 1호</li>
							<li><span class="cate">[지원사업]</span>부산장애인식개선교육센터 운영지원금 후원</li>
						</ul>
					</div>
					<div class="month">
						<h5>2월</h5>
						<ul>
							<li><a href="" target="_blank" class="history_link"><span class="cate">[노운기념전환홈]</span>노운 기념 전환홈 개소식<span class="arrow-icon"></span></a></li>
							<li><a href="" target="_blank" class="history_link"><span class="cate">[노운기념전환홈]</span>노운 기념 전환홈 1호<span class="arrow-icon"></span></a></li>
						</ul>
					</div>
					<div class="month">
						<h5>1월</h5>
						<ul>
							<li><a href="" target="_blank" class="history_link"><span class="cate">[전환코치양성]</span>전환코치 양성교육 실시<span class="arrow-icon"></span></a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>

		<div class="tabcontent" id="cont2023" style="display:block;">
			<div class="clearfix">
				<div class="w20 left"><h3 class="mb20">2023</h3></div>
				<div class="w80 right">
					<div class="month"><h5>10월</h5><ul>
						<li><span class="cate">[대외협력사업]</span>사랑의열매 지정기탁사업 지정</li>
						<li><span class="cate">[전환코치양성]</span>장애인식개선교육 『중도장애인의 사회복귀와 전환재활서비스 (박종균교수)』</li>
					</ul></div>
					<div class="month"><h5>9월</h5><ul>
						<li><span class="cate">[대외협력사업]</span>사랑의열매 지정기탁사업 "경기용휠체어 지원사업" 완료</li>
						<li><span class="cate">[대외협력사업]</span>대한좌식탁구연맹 좌식탁구대회 후원</li>
						<li><span class="cate">[대외협력사업]</span>일상홈 사업을 위한 고액후원자 감사행사</li>
					</ul></div>
					<div class="month"><h5>7월</h5><ul>
						<li><span class="cate">[혜임당 주거환경개선]</span>제 5회 23년도 주거환경개선사업 진행</li>
						<li><span class="cate">[지원사업]</span>부산장애인식개선교육센터 운영지원금 후원</li>
					</ul></div>
					<div class="month"><h5>6월</h5><ul>
						<li><span class="cate">[혜임당 주거환경개선]</span>일상속으로 주거환경개선사례집 발간</li>
						<li><span class="cate">[혜임당 주거환경개선]</span>제 4회 23년도 주거환경개선사업 진행</li>
					</ul></div>
					<div class="month"><h5>4월</h5><ul>
						<li><span class="cate">[지원사업]</span>장애인의 날 꿈사랑학교 교육지원금 후원</li>
						<li><span class="cate">[혜임당 주거환경개선]</span>제 3회 23년도 주거환경개선사업 진행</li>
						<li><span class="cate">[혜임당 주거환경개선]</span>제 2회 23년도 주거환경개선사업 진행</li>
						<li><span class="cate">[지원사업]</span>튀르키예,시리아 대지진 피해 지원 성금모금</li>
						<li><span class="cate">[지원사업]</span>장애인의 날 러브뮤직문화공연단 공연봉사 지원금 후원</li>
						<li><span class="cate">[지원사업]</span>장애인의 날 부산장애인식개선교육센터 운영지원금 후원</li>
					</ul></div>
					<div class="month"><h5>1월</h5><ul>
						<li><span class="cate">[혜임당 주거환경개선]</span>제 1회 23년도 주거환경개선사업 진행</li>
						<li><span class="cate">[대외협력사업]</span>사랑의열매 지정기탁사업 지정</li>
					</ul></div>
				</div>
			</div>
		</div>

		<div class="tabcontent" id="cont2022" style="display:block;">
			<div class="clearfix">
				<div class="w20 left"><h3 class="mb20">2022</h3></div>
				<div class="w80 right">
					<div class="month"><h5>12월</h5><ul>
						<li><span class="cate">[지원사업]</span>부산장애인식개선교육센터 운영지원금 후원</li>
						<li><span class="cate">[지원사업]</span>러브뮤직문화공연단 공연봉사 지원금 후원</li>
					</ul></div>
					<div class="month"><h5>11월</h5><ul>
						<li><span class="cate">[대외협력사업]</span>장애인식개선교육 『간호사의 나의 이야기 (강사: 한혜지)』</li>
					</ul></div>
					<div class="month"><h5>10월</h5><ul>
						<li><span class="cate">[혜임당 주거환경개선]</span>제 3회 22년도 주거환경개선사업 진행</li>
						<li><span class="cate">[혜임당 주거환경개선]</span>제 4회 22년도 주거환경개선사업 진행</li>
					</ul></div>
					<div class="month"><h5>9월</h5><ul>
						<li><span class="cate">[혜임당 주거환경개선]</span>제 2회 22년도 주거환경개선사업 진행</li>
					</ul></div>
					<div class="month"><h5>8월</h5><ul>
						<li><span class="cate">[지원사업]</span>장애와 함께하는 사람들의 꿈을 후원 - 개인후원사업</li>
						<li><span class="cate">[지원사업]</span>후원물품 '떡국 떡' 전달 - 해운대구장애인복지관</li>
						<li><span class="cate">[지원사업]</span>후원물품 '코로나희망케어박스' 전달 - 해운대장애인자립생활센터</li>
					</ul></div>
					<div class="month"><h5>7월</h5><ul>
						<li><span class="cate">[지원사업]</span>훈련기기 '트레드밀' 전달 - 부산장애인럭비협회</li>
					</ul></div>
					<div class="month"><h5>1월</h5><ul>
						<li><span class="cate">[혜임당 주거환경개선]</span>제 1회 22년도 주거환경개선사업 진행</li>
					</ul></div>
				</div>
			</div>
		</div>

		<div class="tabcontent" id="cont2021" style="display:block;">
			<div class="clearfix">
				<div class="w20 left"><h3 class="mb20">2021</h3></div>
				<div class="w80 right">
					<div class="month"><h5>11월</h5><ul>
						<li><span class="cate">[업무협약]</span>지역사회 자원연계를 위한 업무협약 - (사)쉼표</li>
						<li><span class="cate">[업무협약]</span>지역사회 자원연계를 위한 업무협약 - 동서대학교 미래커리어대학</li>
					</ul></div>
					<div class="month"><h5>10월</h5><ul>
						<li><span class="cate">[대외협력사업]</span>휠체어 사용자를 위한 상지운동메뉴얼 완본</li>
						<li><span class="cate">[대외협력사업]</span>장애인식개선 캠페인 『건강한 삶을 위한 장애인 스포츠 활동』</li>
					</ul></div>
					<div class="month"><h5>8월</h5><ul>
						<li><span class="cate">[대외협력사업]</span>간병인 및 보호자 대상 장애인식개선교육 『직업을 잡(JOB)아라!』</li>
					</ul></div>
					<div class="month"><h5>7월</h5><ul>
						<li><span class="cate">[대외협력사업]</span>지역사회 속 장애단체 방문 - 해운대지역사회재활센터</li>
						<li><span class="cate">[지원사업]</span>의료기기 '기립대' 전달 - 해운대구장애인자립생활지원센터</li>
					</ul></div>
					<div class="month"><h5>6월</h5><ul>
						<li><span class="cate">[혜임당 주거환경개선]</span>2회차 주거환경개선사업 진행</li>
						<li><span class="cate">[지원사업]</span>기획재정부 『공익법인(지정기부금단체)』 지정</li>
						<li><span class="cate">[업무협약]</span>지역사회 자원연계를 위한 업무협약 - 영화의 전당</li>
						<li><span class="cate">[대외협력사업]</span>장애인식개선교육 『다시 꾸는 꿈 (강원래)』</li>
					</ul></div>
					<div class="month"><h5>4월</h5><ul>
						<li><span class="cate">[대외협력사업]</span>지역사회연계를 위한 부산직업능률개발원 방문</li>
					</ul></div>
					<div class="month"><h5>2월</h5><ul>
						<li><span class="cate">[혜임당 주거환경개선]</span>신한은행과 함께하는 주거환경개선사업</li>
					</ul></div>
					<div class="month"><h5>1월</h5><ul>
						<li><span class="cate">[혜임당 주거환경개선]</span>1회차 주거환경개선사업 진행</li>
						<li><span class="cate">[대외협력사업]</span>장애인의 ‘삶의 질 향상’을 위한 3개팀 구성 (인식개선/일상속으로/사회속으로)</li>
					</ul></div>
				</div>
			</div>
		</div>

		<div class="tabcontent" id="cont2020" style="display:block;">
			<div class="clearfix">
				<div class="w20 left"><h3 class="mb20">2020</h3></div>
				<div class="w80 right">
					<div class="month"><h5>12월</h5><ul>
						<li><span class="cate">[혜임당 주거환경개선]</span>2020 일상속으로 사례집 완본</li>
						<li><span class="cate">[대외협력사업]</span>장애에 대한 올바른 이해를 위한 『우리가 몰랐던 이야기 Ⅲ』 발간</li>
					</ul></div>
					<div class="month"><h5>11월</h5><ul>
						<li><span class="cate">[혜임당 주거환경개선]</span>11회차 주거환경개선사업 진행</li>
						<li><span class="cate">[대외협력사업]</span>제1회 나행동배 좌식탁구대회 개최</li>
					</ul></div>
					<div class="month"><h5>10월</h5><ul>
						<li><span class="cate">[혜임당 주거환경개선]</span>10회차 주거환경개선사업 진행</li>
						<li><span class="cate">[대외협력사업]</span>장애인식개선을 위한 사진전 개최</li>
					</ul></div>
					<div class="month"><h5>9월</h5><ul>
						<li><span class="cate">[혜임당 주거환경개선]</span>9회차 주거환경개선사업 진행</li>
						<li><span class="cate">[지원사업]</span>부산장애인식개선교육센터 운영지원금 후원</li>
						<li><span class="cate">[지원사업]</span>코로나19로 운영 어려움을 맞은 '박애원 (정신장애요양시설)' 운영지원금 후원</li>
						<li><span class="cate">[지원사업]</span>독거중증장애인을 위한 생필품박스 전달 - 해운대구장애인자립생활지원센터</li>
						<li><span class="cate">[지원사업]</span>복지사각지대의 장애가정 재활치료지원사업 진행 - 해운대구장애인복지관</li>
						<li><span class="cate">[업무협약]</span>지역사회 자원연계를 위한 업무협약 - 부산장애인식개선교육센터</li>
					</ul></div>
					<div class="month"><h5>8월</h5><ul>
						<li><span class="cate">[대외협력사업]</span>코로나 19 극복을 위한 휠체어 세척행사 진행</li>
						<li><span class="cate">[대외협력사업]</span>휠체어 사용자를 위한 휠체어 관리교육 사업진행</li>
					</ul></div>
					<div class="month"><h5>7월</h5><ul>
						<li><span class="cate">[대외협력사업]</span>직장내 장애인식개선교육 - 해운대나눔과행복병원 경영기획팀</li>
					</ul></div>
					<div class="month"><h5>6월</h5><ul>
						<li><span class="cate">[대외협력사업]</span>사단법인 나눔으로행복한동행 설립 (설립일: 2020. 06. 02.)</li>
						<li><span class="cate">[업무협약]</span>지역사회 자원연계를 위한 업무협약 - 해운대나눔과행복병원</li>
						<li><span class="cate">[혜임당 주거환경개선]</span>8회차 주거환경개선사업 진행</li>
					</ul></div>
					<div class="month"><h5>1월</h5><ul>
						<li><span class="cate">[혜임당 주거환경개선]</span>7회차 주거환경개선사업 진행</li>
					</ul></div>
				</div>
			</div>
		</div>

		<div class="tabcontent" id="cont2019" style="display:block;">
			<div class="clearfix">
				<div class="w20 left"><h3 class="mb20">2019</h3></div>
				<div class="w80 right">
					<div class="month"><h5>12월</h5><ul>
						<li><span class="cate">[대외협력사업]</span>장애에 대한 올바른 이해를 위한 『우리가 몰랐던 이야기 Ⅱ』 발간</li>
						<li><span class="cate">[혜임당 주거환경개선]</span>2019 일상속으로 사례집 완본</li>
					</ul></div>
					<div class="month"><h5>8월</h5><ul>
						<li><span class="cate">[대외협력사업]</span>LOVE 토크콘서트 『장애인 삶과 나 (김종훈 울산장애인자립생활센터장)』</li>
					</ul></div>
					<div class="month"><h5>6월</h5><ul>
						<li><span class="cate">[대외협력사업]</span>지역사회속 장애단체 방문 - 해운대구장애인복지관</li>
						<li><span class="cate">[대외협력사업]</span>지역사회속 장애단체 방문 - 해운대구장애인자립생활센터</li>
					</ul></div>
					<div class="month"><h5>5월</h5><ul>
						<li><span class="cate">[혜임당 주거환경개선]</span>6회차 주거환경개선사업 진행</li>
					</ul></div>
					<div class="month"><h5>4월</h5><ul>
						<li><span class="cate">[대외협력사업]</span>장애인의날 기념 장애인식개선캠페인</li>
					</ul></div>
				</div>
			</div>
		</div>

		<div class="tabcontent" id="cont2018" style="display:block;">
			<div class="clearfix">
				<div class="w20 left"><h3 class="mb20">2018</h3></div>
				<div class="w80 right">
					<div class="month"><h5>12월</h5><ul>
						<li><span class="cate">[대외협력사업]</span>장애에 대한 올바른 이해를 위한 『우리가 몰랐던 이야기 Ⅰ』 발간</li>
					</ul></div>
					<div class="month"><h5>8월</h5><ul>
						<li><span class="cate">[대외협력사업]</span>장애인식개선교육 토크콘서트 『직업을 잡(JOB)아라!』</li>
					</ul></div>
					<div class="month"><h5>7월</h5><ul>
						<li><span class="cate">[혜임당 주거환경개선]</span>4회차 주거환경개선사업 진행</li>
						<li><span class="cate">[혜임당 주거환경개선]</span>5회차 주거환경개선사업 진행</li>
					</ul></div>
					<div class="month"><h5>6월</h5><ul>
						<li><span class="cate">[대외협력사업]</span>직장내 장애인식개선교육 - 해운대나눔과행복병원</li>
					</ul></div>
					<div class="month"><h5>4월</h5><ul>
						<li><span class="cate">[대외협력사업]</span>장애인의날 기념 장애인식개선캠페인</li>
					</ul></div>
					<div class="month"><h5>3월</h5><ul>
						<li><span class="cate">[대외협력사업]</span>찾아가는 보조기기 시연회 개최 [재활지원사업]</li>
					</ul></div>
					<div class="month"><h5>1월</h5><ul>
						<li><span class="cate">[대외협력사업]</span>장애인식개선교육 『하나 된 열정 (이남현 성악가)』</li>
						<li><span class="cate">[대외협력사업]</span>장애인식개선교육 『모두 함께하는 어울림 세상 (박영하 장애인식개선교육강사)』</li>
						<li><span class="cate">[혜임당 주거환경개선]</span>3회차 주거환경개선사업 진행</li>
					</ul></div>
				</div>
			</div>
		</div>

		<div class="tabcontent" id="cont2017" style="display:block;">
			<div class="clearfix">
				<div class="w20 left"><h3 class="mb20">2017</h3></div>
				<div class="w80 right">
					<div class="month"><h5>11월</h5><ul>
						<li><span class="cate">[대외협력사업]</span>지역사회와 함께하는 나들이 행사</li>
					</ul></div>
				</div>
			</div>
		</div>

		<div class="tabcontent" id="cont2016" style="display:block;">
			<div class="clearfix">
				<div class="w20 left"><h3 class="mb20">2016</h3></div>
				<div class="w80 right">
					<div class="month"><h5>11월</h5><ul>
						<li><span class="cate">[지원사업]</span>지역사회공헌위원회 『나눔으로행복한동행』 출범 (회장: 백선미)</li>
					</ul></div>
				</div>
			</div>
		</div>
		<p class="history_empty">해당 조건의 연혁이 없습니다.</p>
	</div>
</div>

<script>
$(function(){
	var $year = $('#historyYear');
	var $category = $('#historyCategory');
	var $search = $('#historySearch');
	var $panels = $('#sub .history .tabcontent');
	var $empty = $('#sub .history .history_empty');

	$('#sub .history .history_filter select').each(function(){
		var $select = $(this);
		var $label = $select.closest('label');
		var $custom = $('<div class="custom_select" />');
		var $button = $('<button type="button" class="custom_select_btn" aria-haspopup="listbox" aria-expanded="false" />');
		var $list = $('<ul class="custom_select_list" role="listbox" />');

		$select.find('option').each(function(){
			var $option = $(this);
			var $item = $('<li />');
			var $optionButton = $('<button type="button" role="option" />')
				.text($option.text())
				.attr('data-value', $option.val());

			if ($option.is(':selected')) {
				$optionButton.attr('aria-selected', 'true');
			}

			$item.append($optionButton);
			$list.append($item);
		});

		function syncCustomSelect(){
			var selectedText = $select.find('option:selected').text();
			var selectedValue = $select.val();

			$button.text(selectedText);
			$list.find('button').each(function(){
				$(this).attr('aria-selected', $(this).attr('data-value') === selectedValue ? 'true' : 'false');
			});
		}

		$button.on('click', function(){
			var isOpen = $custom.hasClass('is-open');

			$('.custom_select.is-open').removeClass('is-open').find('.custom_select_btn').attr('aria-expanded', 'false');
			$custom.toggleClass('is-open', !isOpen);
			$button.attr('aria-expanded', !isOpen ? 'true' : 'false');
		});

		$list.on('click', 'button', function(){
			$select.val($(this).attr('data-value')).trigger('change');
			syncCustomSelect();
			$custom.removeClass('is-open');
			$button.attr('aria-expanded', 'false');
		});

		$select.on('change', syncCustomSelect);
		$custom.append($button, $list);
		$label.append($custom);
		$label.addClass('has_custom_select');
		syncCustomSelect();
	});

	$(document).on('click', function(e){
		if ($(e.target).closest('.custom_select').length) {
			return;
		}

		$('.custom_select.is-open').removeClass('is-open').find('.custom_select_btn').attr('aria-expanded', 'false');
	});

	$panels.find('.cate').each(function(){
		var $cate = $(this);
		var name = $.trim($cate.text()).replace(/^\[/, '').replace(/\]$/, '');
		var categoryIndex = $category.find('option').filter(function(){
			return $(this).val() === name;
		}).index();

		$cate.text(name);
		if (categoryIndex > 0) {
			$cate.addClass('cate-' + categoryIndex);
		}
	});

	function filterHistory(){
		var panelId = $year.val();
		var category = $category.val();
		var $targetPanels = panelId ? $('#' + panelId) : $panels;

		$panels.hide();
		$targetPanels.show();

		$panels.find('.month, li').show();
		$panels.removeClass('is-visible is-last-visible');
		$targetPanels.find('.month').each(function(){
			var $month = $(this);
			var visibleCount = 0;

			$month.find('li').each(function(){
				var $item = $(this);
				var cate = $.trim($item.find('.cate').first().text()).replace(/^\[/, '').replace(/\]$/, '');
				var matched = !category || cate === category;

				$item.toggle(matched);
				if (matched) {
					visibleCount++;
				}
			});

			$month.toggle(visibleCount > 0);
		});

		$targetPanels.filter(function(){
			return $(this).find('.month:visible').length > 0;
		}).addClass('is-visible').last().addClass('is-last-visible');
		$empty.toggle($targetPanels.find('.month:visible').length === 0);
	}

	$search.on('click', filterHistory);
	filterHistory();
});
</script>

</div><!--subcon-->
</div><!--subwrap-->

<? include("../inc/footer.php") ?>
