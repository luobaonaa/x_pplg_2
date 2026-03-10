 <?php 
 // Array with names
 $a[] = "Aerizt";
 $a[] = "April";
 $a[] = "Bayu";
 $a[] = "Caroline";
 $a[] = "Dennis";
 $a[] = "Elfrida";
 $a[] = "Fenny";
 $a[] = "Ace";
 $a[] = "Freya";
 $a[] = "Jordan";
 $a[] = "Jill";
 $a[] = "Quin";
 $a[] = "Dharma";
 $a[] = "Nathan";
 $a[] = "Kendru";
 $a[] = "John";
 $a[] = "Ryo";
 $a[] = "Azira";
 $a[] = "Puspita";
 $a[] = "Monic";
 $a[] = "Effendy";
 $a[] = "Jo";
 $a[] = "Samuel";
 $a[] = "Jesselyn";
 $a[] = "Olivia";
 $a[] = "Vanencia";
 $a[] = "Kelly";
 $a[] = "Angel";
 $a[] = "Nicely";
 $a[] = "Revina";
 $a[] = "Felicia";
 $a[] = "Fel";

 // get the q parameter from URL
 $q = $_REQUEST["q"];

 $hint = "";

 // lookup all hints from array if $q is different from ""
 if ($q !== "") {
 $q = strtolower($q);
 $len=strlen($q);
 foreach($a as $name) {
 if (stristr($q, substr($name, 0, $len))) {
 if ($hint === "") {
 $hint = $name;
 } else {
 $hint .= ", $name";
 }
 }
 }
 }

 // Output "no suggestion" if no hint was found or output correct values
 echo $hint === "" ? "no suggestion" : $hint;

 ?>