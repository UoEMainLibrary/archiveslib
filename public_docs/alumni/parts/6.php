<?php 	 $view = $_GET['view'] ?? '';
   		 $subview = $_GET['subview'] ?? '';
		 $imgid = $_GET['id'] ?? null;
		 $year = $_GET['year'] ?? '';
		 $image = $_GET['image'] ?? '';
		 
	echo "<h2>".$pagetitle."</h2>";
	
	$sql_str="SELECT DISTINCT year FROM eua_students_ld WHERE year>0 ORDER BY year ASC";
	$yearsearch = mysqli_query($id_link, $sql_str) or die("Select Failed!");
	echo "<form action='".$_SERVER['PHP_SELF'] ."' method='GET'>";
	echo "<input type='hidden' name='view' value='ld'/>";
	echo "<input type='hidden' name='subview' value='year'/>";
	echo "<a href='".$_SERVER['PHP_SELF'] ."?view=ld'>Start</a> | Select year to view: ";
	echo "<select name='year'>";
	echo "<option value='".htmlspecialchars($year, ENT_QUOTES, 'UTF-8')."'>".htmlspecialchars($year, ENT_QUOTES, 'UTF-8')."</option>";
	while ($results = mysqli_fetch_array($yearsearch)) {	
		 echo "<option value='".htmlspecialchars($results['year'], ENT_QUOTES, 'UTF-8')."'>".htmlspecialchars($results['year'], ENT_QUOTES, 'UTF-8')."</option>";
		 }
	echo "</select>"; 
	echo "<input type='submit' value='Go'/>";
	echo "</form>";
	
	if ($subview === '' || $year === '') {
	
	echo "<p>Please select a year above to navigate to relevant page(s) for that year</p><hr />";
	include "info/6.php";
	}
	elseif ($subview === "year") {
		 
		 echo "<h3>Pages relating to the year ".htmlspecialchars($year, ENT_QUOTES, 'UTF-8')."</h3>";

		$year_escaped = mysqli_real_escape_string($id_link, $year);
		$sql_str="SELECT * FROM eua_students_ld WHERE year LIKE '$year_escaped'";

	$yearsearch = mysqli_query($id_link, $sql_str) or die("Select Failed!");
	
		echo "<ul>";
		while ($results = mysqli_fetch_array($yearsearch)) {		
		echo "<li><a href='".$_SERVER['PHP_SELF']."?view=ld&amp;subview=image&amp;image=".urlencode($results['image'])."&amp;year=".urlencode($year)."'>".htmlspecialchars($results['image'], ENT_QUOTES, 'UTF-8')."</a></li>";		
		}
		echo "</ul>";
		
	}
	elseif ($subview === "image") {
	
			 echo "<h3>Page relating to ".htmlspecialchars($year, ENT_QUOTES, 'UTF-8')."</h3>";

		
		echo "<img src='../dao/".htmlspecialchars($image, ENT_QUOTES, 'UTF-8').".jpg' />";
		
##		$next = $image+1;
##		$prev = $image-1;
		
##		echo "<div><a href='".$_SERVER['PHP_SELF']."?view=ld&amp;subview=image&amp;image=".$prev."&amp;year=0'>&lt;&lt;&lt;</a> | ".$next."</div>";
	echo "<table summary='' cellpadding='5' width='100%'><tr>";
		echo "<td valign='top' width='50%'><h3>All years on this page</h3>";
		
		$image_escaped = mysqli_real_escape_string($id_link, $image);
		$year_escaped = mysqli_real_escape_string($id_link, $year);
		$sql_str="SELECT year FROM eua_students_ld WHERE image='$image_escaped'";

	$yearsearch = mysqli_query($id_link, $sql_str) or die("Select Failed!");
	
		echo "<ul>";
		while ($results = mysqli_fetch_array($yearsearch)) {		
		echo "<li><a href='".$_SERVER['PHP_SELF']."?view=ld&amp;subview=year&amp;year=".urlencode($results['year'])."'>".htmlspecialchars($results['year'], ENT_QUOTES, 'UTF-8')."</a></li>";		
		}
		echo "</ul></td>";
		
				echo "<td valign='top' width='50%'><h3>All pages relating to ".htmlspecialchars($year, ENT_QUOTES, 'UTF-8')."</h3>";
		
		$sql_str="SELECT image FROM eua_students_ld WHERE year='$year_escaped'";

	$imagesearch = mysqli_query($id_link, $sql_str) or die("Select Failed!");
	
		echo "<ul>";
		while ($results = mysqli_fetch_array($imagesearch)) {		
		echo "<li><a href='".$_SERVER['PHP_SELF']."?view=ld&amp;subview=image&amp;image=".urlencode($results['image'])."&amp;year=".urlencode($year)."'>".htmlspecialchars($results['image'], ENT_QUOTES, 'UTF-8')."</a></li>";		
		}
		echo "</ul></td>";	
		echo "</tr></table>";		
	
	}
			
?>
