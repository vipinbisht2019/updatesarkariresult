<?php
include_once('include/database.php');

if(isset($_GET['id']) && !empty($_GET['id'])){
	 $sarkari_result_id = $_GET['id'];
} 

$host_name=$_SERVER['HTTP_HOST'];

$meta_keyword_content=mysqli_query($con,"select * from meta_keyword where id=2");
$row_meta_keyword=mysqli_fetch_array($meta_keyword_content);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Sarkari Result Details - Updatesarkariresult</title>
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
<div class="wholeleft" style="padding:0 1px;">
<br>
<?php 
$sarkari_results_content1=mysqli_query($con,"select * from sarkari_results where id='".$sarkari_result_id."' ");
$sarkari_results_num1=mysqli_num_rows($sarkari_results_content1);
if($sarkari_results_num1 > 0) {
$sarkari_results_row1=mysqli_fetch_array($sarkari_results_content1);
	
	if(empty($sarkari_results_row1['pdf']))
		{  ?>
	<center><img style="border:1px solid #f2f2f2" src="http://localhost/livegovjob/gallery/pdf/pdf-unavailable.png" height="320"></center>
	<?php } else {	 ?>
	
<iframe src="http://localhost/livegovjob/gallery/pdf/sarkari_results/<?php echo $sarkari_results_row1['pdf']; ?>" style="width:100%; height:700px;" frameborder="0"></iframe>

<?php } }  ?>

<style>
.searchWrapper{width:100%;height:40px;box-shadow:4px 4px 4px #ccc;}
.searchButton_SR{width:30%;display:inline-block;height:37px;font-weight:bold;background-color:#673AB7;color:#fff;border:2px solid #5c23bf;cursor:pointer;-webkit-appearance:none;-webkit-border-radius:0px;}
.searchButton_SR:hover{box-shadow:2px 2px 2px #bbb;background-color:#7850bf;}
.searchInput_SR{width:69%;height:37px;padding:4px;margin:0px;display:inline-block;text-align:center;}
input#scompany{border:1px solid #6d46b2;}
.srb_text_mob{display:none;}
.ui-front{z-index:100;}
.ui-autocomplete{position:absolute;top:0;left:0;cursor:default;}
.ui-menu{list-style:none;padding:2px;margin:0;display:block;outline:none;}
.ui-menu .ui-menu-item{margin:0;padding:0;width:100%;padding: 5px;
    cursor: pointer;}
 .ui-menu-item:hover{background-color:#eee;}
.ui-widget{font-size:1.1em;overflow-y: scroll;height:200px;}
.ui-widget-content{border:1px solid #aaaaaa;background:#ffffff;color:#222222;}
.aj_load{display:none;text-align:center;}
@media only screen and (max-width : 760px){
.searchWrapper{width:100%;padding:0px;height:50px;text-align:center;box-shadow:none;}
.searchInput_SR{width:65%;}
.searchButton_SR{width:100px;margin:7px auto;}
.srb_text_des{display:none;}
.srb_text_mob{display:block;}
}


.table_a {
    text-align: left;
    color: #376;
}
</style>

<div class="searchWrapper" style="display:none;">
<input type="text" class="searchInput_SR ui-autocomplete-input" placeholder="Filter by Company" id="scompany" aria-label="ressearch" autocomplete="off">
<button class="searchButton_SR" id="searchButton_SR"><span class="srb_text_des">SEARCH</span><span class="srb_text_mob">SEARCH </span></button>
<input type="hidden" id="hidden_comp">
</div>
<br><br>

<div class="table_title">Sarkari Result. Check Sarkari Results notification Updated on <?php echo date('d F Y'); ?> </div>
<table class="table" id="sarkari_table">
<tbody>
<tr><th>SARKARI RESULT <?php echo date('Y'); ?></th><th>POST NAME</th><th>CATEGORY</th><th>PUBLISHED DATE</th></tr>
<?php 
$sarkari_results_content2=mysqli_query($con,"select * from sarkari_results order by id desc limit 50");
$sarkari_results_num2=mysqli_num_rows($sarkari_results_content2);
if($sarkari_results_num2 > 0)
{
while($sarkari_results_row2=mysqli_fetch_array($sarkari_results_content2))  {
	$id2=$sarkari_results_row2['id'];
?>
<tr>
<td>
<h3 class="table_h3"><a class="table_a" href="http://localhost/updatesarkariresult/sarkari-results-details/<?php echo $id2; ?>" 
target="_blank" title="<?php echo $sarkari_results_row2['company']; ?>"><?php echo $sarkari_results_row2['company']; ?></a></h3>
</td>
<td><i class="fas fa-graduation-cap mob_nly " aria-hidden="true"></i><?php echo $sarkari_results_row2['post']; ?></td>
<td><i class="fas fa-suitcase mob_nly" aria-hidden="true"></i><?php echo $sarkari_results_row2['category']; ?> - <?php echo $sarkari_results_row2['state']; ?> </td>
<td><span class="pbdate"></span><?php echo $sarkari_results_row2['date']; ?></td>
</tr>
<?php } } 
	else { echo '<tr> <td colspan="4" style="color:#eb1414; font-size:18px;">No Jobs available in your search criteria. Find below other related jobs.</td></tr>'; 
	} ?>
</tbody>
</table>

</div>
</div>

<!--footer starts-->
<?php  include("include/footer_panel.php"); ?>
<!--footer ends-->

</body>
</html>