<?php
include_once('include/database.php');

$host_name=$_SERVER['HTTP_HOST'];
$menubar_content2=mysqli_query($con,"select * from menubar where id=2 ");
$row_menubar2=mysqli_fetch_array($menubar_content2);

$meta_keyword_content=mysqli_query($con,"select * from meta_keyword where id=2");
$row_meta_keyword=mysqli_fetch_array($meta_keyword_content);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title><?php echo $row_menubar2['heading']; ?> - Updatesarkariresult</title>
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
<h1 class="heading-h1"><?php echo $row_menubar2['heading']; ?></h1>
<p style="color: #767676;font-size: 12px;margin:0px;left:0;bottom:0;text-align:left;">Updatesarkariresult-Online</p>

<p style="color: #767676;font-size: 12px;margin:0px;left:0;bottom:0;text-align:left;">Last updated: <?php echo date('M j, Y'); ?> <?php echo $row_menubar2['time']; ?> IST</p>
<div class="page_desc"><?php if($host_name == "localhost") {
$site_name=$row_menubar2['top_paragraph'];
$site_name2=str_replace("Livegovjob","Updatesarkariresult",$site_name);
$site_name3=str_replace("livegovjob","Updatesarkariresult",$site_name2);
echo str_replace("LIVEGOVJOB","UPDATESARKARIRESULT",$site_name3);
 }  elseif($host_name == "localhost2") {
$site_name=$row_menubar2['top_paragraph'];
$site_name2=str_replace("Livegovjob","Updatesarkariresult",$site_name);
$site_name3=str_replace("livegovjob","Updatesarkariresult",$site_name2);
echo str_replace("LIVEGOVJOB","UPDATESARKARIRESULT",$site_name3);
 }   else  {
echo $site_name=$row_menubar2['top_paragraph'];
}  ?></div>
<div style="text-align:center"><a style="color:#376;text-decoration: none;font-size: 19px;font-weight: bold;" 
href="http://localhost/updatesarkariresult/govt-jobs">** Government Jobs **</a> </div>
<br>

<div class="table_title">Sarkari Result. Check Sarkari Results notification Updated on <?php echo date('d F Y'); ?> </div>
<table class="table" id="sarkari_table">
<tbody>
<tr><th>SARKARI RESULT <?php echo date('Y'); ?></th><th>POST NAME</th><th>CATEGORY</th><th>PUBLISHED DATE</th></tr>
<?php
        if (isset($_GET['pageno'])) {
            $pageno = $_GET['pageno'];
        } else {
            $pageno = 1;
        }
        $no_of_records_per_page = 30;
        $offset = ($pageno-1) * $no_of_records_per_page;

		$total_pages_sql = "SELECT COUNT(*) FROM sarkari_results";
        $result = mysqli_query($con,$total_pages_sql);
        $total_rows = mysqli_fetch_array($result)[0];
		$total_pages = ceil($total_rows / $no_of_records_per_page);
?>
<?php 
$sarkari_results_content1=mysqli_query($con,"select * from sarkari_results order by id asc LIMIT $offset, $no_of_records_per_page ");
$sarkari_results_num1=mysqli_num_rows($sarkari_results_content1);
if($sarkari_results_num1 > 0) {
while($sarkari_results_row1=mysqli_fetch_array($sarkari_results_content1)) {
	$id1=$sarkari_results_row1['id'];
?>
<tr>
<td>
<h3 class="table_h3"><a class="table_a" href="http://localhost/updatesarkariresult/sarkari-results-details/<?php echo $id1; ?>" 
target="_blank" title="<?php echo $sarkari_results_row1['company']; ?>"><?php echo $sarkari_results_row1['company']; ?></a></h3>
</td>
<td><i class="fas fa-graduation-cap mob_nly fa-ico" aria-hidden="true"></i><?php echo $sarkari_results_row1['post']; ?></td>
<td><i class="fas fa-suitcase mob_nly fa-ico" aria-hidden="true"></i><?php echo $sarkari_results_row1['category']; ?> - <?php echo $sarkari_results_row1['state']; ?> </td>
<td><span class="lstdate"></span><?php echo $sarkari_results_row1['date']; ?></td>
</tr>
<?php } } 
	else { echo '<tr> <td colspan="4" style="color:#eb1414; font-size:18px;">No Jobs available in your search criteria. Find below other related jobs.</td></tr>'; 
	} ?>
</tbody>
</table>

<center>
	<ul class="pagination" >
        <li><a class="first-last" href="http://localhost/updatesarkariresult/sarkari-results/1">First</a></li>
        <li class="<?php if($pageno <= 1){ echo 'disabled'; } ?>">
          <a class="prev-next" href="<?php if($pageno <= 1){ echo ''; } else { echo "http://localhost/updatesarkariresult/sarkari-results/".($pageno - 1); } ?>">Prev</a>
        </li>
			
        <li class="<?php if($pageno >= $total_pages){ echo 'disabled'; } ?>">
        <a class="prev-next" href="<?php if($pageno >= $total_pages){ echo ''; } else { echo "http://localhost/updatesarkariresult/sarkari-results/".($pageno + 1); } ?>">Next</a>
        </li>
        <li><a class="first-last" href="http://localhost/updatesarkariresult/sarkari-results/<?php echo $total_pages; ?>">Last</a></li>
    </ul>
</center>
<br>

<h2 class="search_wWrapH2">
State Sarkari Result Notification <?php echo date('d.m.Y'); ?></h2>
<table class="search_wWrap" cellpadding="10">
<tbody>
<tr>
<th class="search_wWrapth">State Name</th>
<th class="search_wWrapth text-align-center">State Sarkari Result Link</th>
</tr>
<?php 
$sarkari_results_content2=mysqli_query($con,"select * from sarkari_results group by state");
$sarkari_results_num2=mysqli_num_rows($sarkari_results_content2);
if($sarkari_results_num2 > 0)
{
while($sarkari_results_row2=mysqli_fetch_array($sarkari_results_content2)) {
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
while($govt_rows_jobs=mysqli_fetch_array($govt_content_jobs))  {
?>
<a href="http://localhost/updatesarkariresult/govt-jobs/<?php echo $govt_rows_jobs['job_link']; ?>-<?php echo $govt_rows_jobs['id']; ?>" title="<?php echo $govt_rows_jobs['job_title']; ?>" target="_blank" class="atag" style="color:#E7580A;"><?php echo $govt_rows_jobs['job_title']; ?></a>
<?php  } ?>
</div>

</div>
<div>
	<span style="font-weight:bold;color: brown;">Tags: </span><span style="color:green;font-weight: 200;">Sarkari Result, Sarkariresult, Sarkari Result <?php echo date('Y'); ?>, Sarkari Results, Sarkari Naukri Result</span>
</div>

<div class="bottom_content_wrap">
<?php if($host_name == "localhost") {
$site_name=$row_menubar2['bottom_paragraph'];
$site_name2=str_replace("Livegovjob","Updatesarkariresult",$site_name);
$site_name3=str_replace("livegovjob","Updatesarkariresult",$site_name2);
echo str_replace("LIVEGOVJOB","UPDATESARKARIRESULT",$site_name3);
 }  elseif($host_name == "localhost2") {
$site_name=$row_menubar2['bottom_paragraph'];
$site_name2=str_replace("Livegovjob","Updatesarkariresult",$site_name);
$site_name3=str_replace("livegovjob","Updatesarkariresult",$site_name2);
echo str_replace("LIVEGOVJOB","UPDATESARKARIRESULT",$site_name3);
 }   else  {
echo $site_name=$row_menubar2['bottom_paragraph'];
}  ?>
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