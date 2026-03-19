<?php
include_once('include/database.php');

if(isset($_GET['state']) && !empty($_GET['state'])) {
	
	$get_state = $_GET['state'];
	$org_state=$get_state;
	 
	$states=str_replace("-"," ",$org_state);
	$new_state=$states;
}

$host_name=$_SERVER['HTTP_HOST'];

$meta_keyword_content=mysqli_query($con,"select * from meta_keyword where id=2");
$row_meta_keyword=mysqli_fetch_array($meta_keyword_content);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title><?php echo $new_state; ?> Sarkari Results</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="shortcut icon" type="image/x-icon" href="">
  <meta http-equiv="X-UA-Compatible" content="IE=Edge" />
  <meta name="description" content="<?php   if($host_name == "localhost") {
$site_name=$row_meta_keyword['description'];
$site_name2=str_replace("Livegovjob","Updatesarkariresult",$site_name);
$site_name3=str_replace("livegovjob","Updatesarkariresult",$site_name2);
echo str_replace("LIVEGOVJOB","UPDATESARKARIRESULT",$site_name3);
} elseif($host_name == "localhost2") {
$site_name=$row_meta_keyword['description'];
$site_name2=str_replace("Livegovjob","Updatesarkariresult",$site_name);
$site_name3=str_replace("livegovjob","Updatesarkariresult",$site_name2);
echo str_replace("LIVEGOVJOB","UPDATESARKARIRESULT",$site_name3);
}  else {
echo $site_name=$row_meta_keyword['description'];
}
?>" />
  <meta name="keywords" content="<?php  if($host_name == "localhost")  {
$site_name=$row_meta_keyword['keyword'];
$site_name2=str_replace("Livegovjob","Updatesarkariresult",$site_name);
$site_name3=str_replace("livegovjob","Updatesarkariresult",$site_name2);
echo str_replace("LIVEGOVJOB","UPDATESARKARIRESULT",$site_name3);
}  elseif($host_name == "localhost2")  {
$site_name=$row_meta_keyword['keyword'];
$site_name2=str_replace("Livegovjob","Updatesarkariresult",$site_name);
$site_name3=str_replace("livegovjob","Updatesarkariresult",$site_name2);
echo str_replace("LIVEGOVJOB","UPDATESARKARIRESULT",$site_name3);
}
else {
echo $site_name=$row_meta_keyword['keyword'];
} ?>" />
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" /> 
  
  <link rel="stylesheet" href="http://localhost/updatesarkariresult/gallery-css/bootstrap.css">
  <script src="http://localhost/updatesarkariresult/gallery-js/jquery.js"></script>
  <script src="http://localhost/updatesarkariresult/gallery-js/bootstrap.js"></script>
  
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
 
	<!--All stylesheet -->
   <link rel="stylesheet" href="http://localhost/updatesarkariresult/assets/css/style.css">
	<!-- footer css-->
   <link rel="stylesheet" href="http://localhost/updatesarkariresult/assets/css/footer.css"> 
</head>
<body>
<!--header starts-->
<?php  include_once('include/header_panel.php'); ?>
<!--header ends-->

<div id="maindiv">
<br>
<div id="tdleft">
<div class="wholeleft" style="padding:0 1px;">

<h1 class="heading-h1"><?php echo $new_state; ?> Sarkari Result</h1>
<p style="color: #767676;font-size: 12px;margin:0px;left:0;bottom:0;text-align:left;">Updatesarkariresult-Online</p>

<p style="color: #767676;font-size: 12px;margin:0px;left:0;bottom:0;text-align:left;">Last updated: <?php echo date('M j, Y'); ?> <?php echo date('h:i'); ?> IST</p>
<div class="page_desc"><?php echo $new_state; ?> Sarkari Result <?php echo date('Y'); ?>: Find all Sarkari Result <?php echo $new_state; ?> updated on <?php echo date('d.m.Y'); ?> for all Latest <?php echo $new_state; ?> Sarkari Exams <?php echo date('Y'); ?>, Latest Jobs <?php echo date('Y'); ?>, ongoing <?php echo $new_state; ?> exam Admit Card of SSC, Banking, Railway, Navy, Police, PSC &amp; Other <?php echo $new_state; ?> first on Updatesarkariresult, Instantly Check &amp; Know upcoming Sarkari Result <?php echo $new_state; ?> <?php echo date('Y'); ?> immediately here, Get direct official link for all latest <?php echo $new_state; ?> Sarkari Result now.</div>

<div style="text-align:center">
<a style="color:#376;text-decoration: none;font-size: 19px;font-weight: bold;" href="http://localhost/updatesarkariresult/govt-jobs">** Government Jobs **</a> </div>
<br>

<div class="table_title">Latest <?php echo $new_state; ?> Sarkari Result <?php echo date('Y'); ?> updated daily </div>
<table class="table" id="sarkari_table">
<tbody>
<tr><th>SARKARI RESULT <?php echo date('Y'); ?></th><th>POST NAME</th><th>CATEGORY</th><th>PUBLISHED DATE</th></tr>
<?php 
$sarkari_results_content1=mysqli_query($con,"select * from sarkari_results where state='".$new_state."' order by id asc limit 30");
$sarkari_results_num1=mysqli_num_rows($sarkari_results_content1);
if($sarkari_results_num1 > 0)
{
while($sarkari_results_row1=mysqli_fetch_array($sarkari_results_content1))  {
	$id1=$sarkari_results_row1['id'];
?>
<tr>
<td>
<h3 class="table_h3"><a class="table_a" href="http://localhost/updatesarkariresult/sarkari-results-details/<?php echo $id1; ?>" 
target="_blank" title="<?php echo $sarkari_results_row1['company']; ?>"><?php echo $sarkari_results_row1['company']; ?></a></h3>
</td>
<td><i class="fas fa-graduation-cap mob_nly " aria-hidden="true"></i><?php echo $sarkari_results_row1['post']; ?></td>
<td><i class="fas fa-suitcase mob_nly" aria-hidden="true"></i><?php echo $sarkari_results_row1['category']; ?> - <?php echo $sarkari_results_row1['state']; ?> </td>
<td><span class="pbdate"></span><?php echo $sarkari_results_row1['date']; ?></td>
</tr>
<?php } } 
	else { echo '<tr> <td colspan="4" style="color:#eb1414; font-size:18px;">No Jobs available in your search criteria. Find below other related jobs.</td></tr>'; 
	} ?>
</tbody>
</table>

<h2 class="search_wWrapH2">
State Sarkari Result Notification <?php echo date('d.m.Y'); ?></h2>
<table class="search_wWrap" cellpadding="10">
<tbody>
<tr>
<th class="search_wWrapth">State Name</th>
<th class="search_wWrapth text-align-center">State Sarkari Result Link</th>
</tr>
<?php 
$sarkari_results_content2=mysqli_query($con,"select * from sarkari_results group by state ");
$sarkari_results_num2=mysqli_num_rows($sarkari_results_content2);
if($sarkari_results_num2 > 0)
{
while($sarkari_results_row2=mysqli_fetch_array($sarkari_results_content2))
{
	$states=$sarkari_results_row2['state'];
	$org_state=str_replace(" ","-",$states);
?>
<tr>
<td class="search_wWraptr text-align-left"><?php echo $sarkari_results_row2['state']; ?></td>
<td class="search_wWraptr text-align-center"><a href="http://localhost/updatesarkariresult/sarkari-results-state/<?php echo $org_state; ?>" title="<?php echo $sarkari_results_row2['state']; ?> sarkari Result" target="_blank"><u><?php echo $sarkari_results_row2['state']; ?> sarkari Result</u></a></td>
</tr>
<?php } } 
else { echo '<tr> <td colspan="2" style="color:#eb1414; font-size:18px;">No Jobs available in your search criteria. Find below other related jobs.</td></tr>'; 
 } ?>
</tbody>
</table>
<br>

<div id="jobs_right2" style="width:100%;margin-top:8px;">
<h2 class="article_head">Government Sector related Jobs</h2>
<div class="bdr p10px">
<?php 
$govt_content_jobs=mysqli_query($con,"select * from job_category where menu_id=1  order by job_name asc");
while($govt_rows_jobs=mysqli_fetch_array($govt_content_jobs))
{
?>
<a href="http://localhost/updatesarkariresult/govt-jobs/<?php echo $govt_rows_jobs['job_link']; ?>-<?php echo $govt_rows_jobs['id']; ?>" title="<?php echo $govt_rows_jobs['job_title']; ?>" target="_blank" class="atag" style="color:#E7580A;"><?php echo $govt_rows_jobs['job_title']; ?></a>
<?php  } ?>
</div>
</div>

<div class="bottom_content_wrap">
<h2><b><?php echo $new_state; ?> Sarkari Result <?php echo date('Y'); ?></b><br></h2>
<h2><b>Latest <?php echo $new_state; ?> Sarkari Result <?php echo date('Y'); ?> Online</b></h2>
<p>With number of Job openings and the recruitment process going on, the results of the Sarkari Jobs of various sectors are published on a daily basis. In the wide pool of results from different sectors, it gets tedious to look for the exact Exam result you are looking for and that is why we are here. Our <?php echo $new_state; ?> Exam Result <?php echo date('Y'); ?> page specially designed for result of <?php echo $new_state; ?> will help you get the exact result you are looking for because nothing gets missed here.</p>

<h2><b>How to Check the <?php echo $new_state; ?> Sarkari Result <?php echo date('Y'); ?> Instantly through Updatesarkariresult</b></h2>
<p>Are you looking for <?php echo $new_state; ?> Sarkari Result <?php echo date('Y'); ?>? Get the entire updates on daily basis of All <?php echo $new_state; ?> Sarkari Results <?php echo date('Y'); ?> in this page. Our <?php echo $new_state; ?> Sarkari Result <?php echo date('Y'); ?> page is solely dedicated for all Exam Result of Central and State sarkar for the state of <?php echo $new_state; ?>. Complete Information pertaining to result published by Central and State Sarkar, Bank Jobs, and Other Government jobs in <?php echo $new_state; ?> are instantly updated in our page.</p>

<h2><b>Upcoming Information Available in <?php echo $new_state; ?> Sarkari Result <?php echo date('Y'); ?> page</b></h2>
<p>Your <?php echo $new_state; ?> Sarkari Result is just one click away - get details on official link of the particular Result, the post name of your job, date the result was published, and the company name. Also, find the Updates on Latest Exam results, Exam Notifications,&nbsp;Interview Schedules, Interview Result, Exam Date Reminders, Admit Card/Call Letters, Online Application Form, Eligibility Criteria, Score Card, Cut Off Marks, Counselling of all the <?php echo $new_state; ?> Recruitment.</p>

<h2><b>Check the Latest <?php echo $new_state; ?> Sarkari Result <?php echo date('Y'); ?> for Free - Sarkariresult</b></h2>
<p>Many candidates who are waiting for their Exam Result are often misled with the result publication date or the official link to check the result or the exact interview dates, etc. At our page, you are never misguided. We provide you the exact and reliable information you are looking for about the <?php echo $new_state; ?> Sarkari Result <?php echo date('Y'); ?> and you can check the result for free at our page. We never charge our candidates to check the results.</p>

<h2><b>Why Updatesarkariresult for latest <?php echo $new_state; ?> Sarkari Result <?php echo date('Y'); ?>?</b></h2>
<p>Check out for the Latest <?php echo $new_state; ?> Sarkari Result in <?php echo $new_state; ?> <?php echo date('Y'); ?> including all the Central and State Govt Companies. Updatesarkariresult is the one stop place for all latest <?php echo $new_state; ?> Sarkari Result 2018 notification across various industries and sectors within India. Updatesarkariresult ensures that all new upcoming Exam Result <?php echo date('Y'); ?> in <?php echo $new_state; ?> gets notified to all our visitors. We ensure that none of the <?php echo $new_state; ?> Sarkari Result get missed out in our website which makes our page more reliable.</p>

<h2><b><?php echo $new_state; ?> Sarkari Result <?php echo date('Y'); ?> get latest notifications and updates instantly</b></h2>
<p>The exam result and other notifications related to Govt jobs are posted right away once the official notification has been given. The latest news are updated in the first rows followed by latest news given date wise. As we post the exam result with the details of the published date, it will help the candidates to have exact follow up of their results. Candidates sometimes go around browsing for official links to get the exact result but sometimes don’t find the correct data and often misled. But here at <?php echo $new_state; ?> Sarkari Result <?php echo date('Y'); ?> we give the exact official links to check the results more precisely.</p>

</div>

</div>
</div>
<?php  include("include/rightside_panel1.php"); ?>
</div>
<!--footer starts-->
<?php  include("include/footer_panel.php"); ?>
<!--footer ends-->
</body>
</html>