<?php




////Out put



echo letterCount("Hello apple pie").'<br /><br />';
//result Hello
echo letterCount("yes, i love php").'<br /><br />';
//result -1

$arr = array(3, -1, -1, 4, 3, -1);
$count = count($arr);
$max_sum = maxSubArraySum($arr, $count);

echo "Max contiguous sum is ".$max_sum.'<br /><br />'; //result 8


function maxSubArraySum($arr, $count)
{
    $max_so_far = PHP_INT_MIN;
    $max_ending_here = 0;
 
    for ($i = 0; $i < $count; $i++)
    {
        $max_ending_here = $max_ending_here + $arr[$i];
        if ($max_so_far < $max_ending_here){
            $max_so_far = $max_ending_here;
        }
 
        if ($max_ending_here < 0){
            $max_ending_here = 0;
        }
    }
    
    return $max_so_far;
}








function letterCount($str){

	//$arr = [];
	$str = strtolower($str);
    $arr = explode(" ", $str);
    //return count($arr);
    $count = 0;
    $word = "-1";

    for ($i=0; $i < sizeof($arr); $i++) { 
    	//echo strlen($arr[$i]);
		for ($j=0; $j < strlen($arr[$i]); $j++) { 

					$new_count = 0;

				for ($k= $j + 1; $k < strlen($arr[$i]); $k++) { 

						 if ($arr[$i][$j] === $arr[$i][$k]){

							$new_count += 1;


                 		}  

            		}

             		if ($new_count > $count) {
                			$count = $new_count;
                			$word = $arr[$i];
            }
			
	}		


}

    	

return $word;
    
}










































?>