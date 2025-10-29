<?php
if (! defined('BASEPATH')) exit('No direct script access allowed');


function IND_money_format($num){
	$num = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $num);
	return $num;
}

//Please write code above this
?>